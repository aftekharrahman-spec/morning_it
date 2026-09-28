<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Exception;

class NidVerificationService
{
    /**
     * Maximum concurrent Python OCR processes allowed simultaneously.
     * Prevents CPU overload and memory crashes under high concurrent traffic.
     */
    const MAX_CONCURRENT_WORKERS = 4;

    /**
     * Verify NID Front and Back images via the local Python OCR & Barcode engine.
     *
     * @param UploadedFile $frontFile
     * @param UploadedFile $backFile
     * @param string|null $formDob
     * @return array
     */
    public static function verify(UploadedFile $frontFile, UploadedFile $backFile, ?string $formDob = null, array $clientData = []): array
    {
        // Prevent 30s timeout under heavy OCR processing
        if (function_exists('ini_set')) {
            @ini_set('max_execution_time', '180');
        }
        if (function_exists('set_time_limit')) {
            @set_time_limit(180);
        }

        // 1. MIME and Size validation
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($frontFile->getMimeType(), $allowedMimes)) {
            return [
                'success' => false,
                'message' => 'NID Front side image must be a JPG, PNG, or WEBP photo.',
                'errors' => ['Front card image format invalid.'],
            ];
        }

        if (!in_array($backFile->getMimeType(), $allowedMimes)) {
            return [
                'success' => false,
                'message' => 'NID Back side image must be a JPG, PNG, or WEBP photo.',
                'errors' => ['Back card image format invalid.'],
            ];
        }

        // 2. Ensure temp directory exists
        $tempDir = storage_path('app/temp_nid');
        if (!File::exists($tempDir)) {
            File::makeDirectory($tempDir, 0755, true);
        }

        // Clean up any temp files older than 30 minutes
        self::cleanupOldTempFiles($tempDir, 1800);

        // 3. Save uploaded files temporarily
        $uuid = uniqid('nid_', true);
        $frontExt = $frontFile->getClientOriginalExtension() ?: 'jpg';
        $backExt = $backFile->getClientOriginalExtension() ?: 'jpg';

        $frontFileName = "{$uuid}_front.{$frontExt}";
        $backFileName = "{$uuid}_back.{$backExt}";

        $frontFile->move($tempDir, $frontFileName);
        $backFile->move($tempDir, $backFileName);

        $frontFullPath = $tempDir . DIRECTORY_SEPARATOR . $frontFileName;
        $backFullPath = $tempDir . DIRECTORY_SEPARATOR . $backFileName;

        // 4. Hash-Based Instant Caching
        // If the exact same front + back + DOB combo was already verified, return verified instantly!
        $frontHash = @md5_file($frontFullPath);
        $backHash = @md5_file($backFullPath);
        $dobHash = md5(trim((string)$formDob));
        $cacheKey = "nid_verify_cache_v2_{$frontHash}_{$backHash}_{$dobHash}";

        if ($frontHash && $backHash && Cache::has($cacheKey)) {
            $cached = Cache::get($cacheKey);
            if (!empty($cached['is_verified']) && !empty($cached['extracted_data']['smart_nid_no'])) {
                Log::info("NID Verification served from instant cache [{$cacheKey}]");
                $extractedData = $cached['extracted_data'];
                $token = self::createVerificationToken(
                    $extractedData,
                    $frontFileName,
                    $backFileName,
                    $formDob
                );
                return [
                    'success' => true,
                    'status' => 'VERIFIED',
                    'message' => 'জাতীয় পরিচয়পত্র (NID) সফলভাবে যাচাই করা হয়েছে!',
                    'extracted_data' => $extractedData,
                    'verification_details' => $cached['verification_details'] ?? [],
                    'verification_token' => $token,
                    'result' => $cached['result'] ?? [],
                    'cached' => true,
                ];
            }
        }

        // 5. Concurrency Limiter & Queue Protection
        // Under high traffic (100 - 1,000 users), cap concurrent Python OCR processes to MAX_CONCURRENT_WORKERS.
        $maxWorkers = (int) env('NID_MAX_CONCURRENT_WORKERS', self::MAX_CONCURRENT_WORKERS);
        $waitedSeconds = 0;
        $acquired = false;

        while ($waitedSeconds < 6) {
            $currentActive = (int) Cache::get('nid_active_workers', 0);
            if ($currentActive < $maxWorkers) {
                $newCount = Cache::increment('nid_active_workers');
                if ($newCount <= $maxWorkers) {
                    $acquired = true;
                    break;
                } else {
                    Cache::decrement('nid_active_workers');
                }
            }
            usleep(250000); // Wait 250ms before checking slot again
            $waitedSeconds += 0.25;
        }

        if (!$acquired) {
            return [
                'success' => false,
                'status' => 'SERVER_BUSY',
                'message' => 'সার্ভারে বর্তমানে প্রচুর ভেরিফিকেশন রিকোয়েস্ট প্রক্রিয়াধীন রয়েছে। অনুগ্রহ করে কয়েক সেকেন্ড পর পুনরায় চেষ্টা করুন।',
                'errors' => ['সার্ভারে অতিরিক্ত চাপের কারণে রিকোয়েস্ট কিউতে অপেক্ষা শেষ হয়েছে। দয়া করে আবার চেষ্টা করুন।'],
            ];
        }

        try {
            // 6. Resolve Python executable and Environment
            $pyEnv = self::resolvePythonBinaryAndEnv();
            $pythonBinary = $pyEnv['binary'];
            $envVars = $pyEnv['env'];

            $scriptPath = base_path('app/Services/NidVerification/nid_verifier.py');

            if (!File::exists($scriptPath)) {
                return [
                    'success' => false,
                    'message' => 'NID verification script not found on server.',
                    'errors' => ['Missing nid_verifier.py script.'],
                ];
            }

            // 7. Security Handshake & Context
            $clientIp = request()->ip() ?? '127.0.0.1';
            $timestamp = time();
            $hmacSecret = config('app.key') ?: 'morning_it_nid_secret_2026';
            $hmacToken = hash_hmac('sha256', "{$frontFullPath}:{$backFullPath}:{$clientIp}:{$timestamp}", $hmacSecret);

            // Execute Python Verification Engine
            $cmd = [
                $pythonBinary,
                $scriptPath,
                '--front',
                $frontFullPath,
                '--back',
                $backFullPath,
                '--client-ip',
                $clientIp,
                '--timestamp',
                (string)$timestamp,
                '--hmac-token',
                $hmacToken,
            ];

            if (!empty($formDob)) {
                $cmd[] = '--dob';
                $cmd[] = trim($formDob);
            }

            $output = '';
            $errorOutput = '';
            $exitCode = 0;
            $jsonResult = null;

            $parseJson = function ($raw) {
                if (empty($raw)) return null;
                if (preg_match('/\{[\s\S]*\}/', $raw, $matches)) {
                    $res = json_decode($matches[0], true);
                    if (is_array($res)) return $res;
                }
                $res = json_decode($raw, true);
                return is_array($res) ? $res : null;
            };

            // Method 1: Proven native exec() runner (Identical to check_server.php which succeeds on Hostinger)
            if (function_exists('set_time_limit')) {
                @set_time_limit(180);
            }
            if (function_exists('exec')) {
                $envPrefix = '';
                if (PHP_OS_FAMILY !== 'Windows') {
                    $envPrefix = 'OPENBLAS_NUM_THREADS=1 OMP_NUM_THREADS=1 MKL_NUM_THREADS=1 NUMEXPR_NUM_THREADS=1 ';
                    if (!empty($envVars['PYTHONPATH'])) {
                        $envPrefix .= "PYTHONPATH=" . escapeshellarg($envVars['PYTHONPATH']) . " ";
                    }
                    if (!empty($envVars['HOME'])) {
                        $envPrefix .= "HOME=" . escapeshellarg($envVars['HOME']) . " ";
                    }
                }
                $commandStr = $envPrefix . escapeshellarg($cmd[0]) . ' ' . implode(' ', array_map('escapeshellarg', array_slice($cmd, 1))) . ' 2>&1';
                $outputLines = [];
                @exec($commandStr, $outputLines, $exitCode);
                $execOutput = trim(implode("\n", $outputLines));
                if (!empty($execOutput)) {
                    $output = $execOutput;
                    $jsonResult = $parseJson($execOutput);
                }
            }

            // Method 2: Symfony Process fallback if exec() did not produce JSON
            if (!$jsonResult && function_exists('proc_open')) {
                try {
                    $process = new Process($cmd, null, !empty($envVars) ? $envVars : null);
                    $process->setTimeout(90);
                    $process->run();
                    $procOutput = trim($process->getOutput());
                    $errorOutput = trim($process->getErrorOutput());
                    $exitCode = $process->getExitCode();
                    if (!empty($procOutput)) {
                        $output = $procOutput;
                        $jsonResult = $parseJson($procOutput);
                    }
                } catch (\Throwable $procEx) {
                    Log::warning("proc_open failed, attempting fallback: " . $procEx->getMessage());
                }
            }

            if (is_array($jsonResult)) {
                // Python OCR Engine executed successfully
                $isVerified = !empty($jsonResult['is_verified']) && !empty($jsonResult['is_authentic_nid']);
                if (!$isVerified) {
                    $errList = $jsonResult['errors'] ?? ['Verification checks failed.'];
                    $errMsg = !empty($errList[0]) ? $errList[0] : 'NID verification failed.';
                    return [
                        'success' => false,
                        'status' => $jsonResult['status'] ?? 'REJECTED',
                        'message' => $errMsg,
                        'errors' => $errList,
                        'result' => $jsonResult,
                    ];
                }
                $extractedData = $jsonResult['extracted_data'] ?? [];
            } else {
                Log::error("NID Python execution failed or returned invalid JSON. Output: {$output} | Error: {$errorOutput}");
                $detailErr = !empty($errorOutput) ? $errorOutput : (!empty($output) ? $output : 'সার্ভার থেকে কোনো আউটপুট পাওয়া যায়নি');
                
                return [
                    'success' => false,
                    'status' => 'PYTHON_ERROR',
                    'message' => 'এনআইডি কার্ড থেকে টেক্সট এক্সট্র্যাক্ট করতে ব্যর্থ হয়েছে: ' . $detailErr,
                    'errors' => [$detailErr],
                ];
            }

            // 8. Cache the verified result for 24 hours
            $extractedData = $jsonResult['extracted_data'] ?? [];
            if ($frontHash && $backHash && !empty($extractedData['smart_nid_no'])) {
                Cache::put($cacheKey, [
                    'is_verified' => true,
                    'extracted_data' => $extractedData,
                    'verification_details' => $jsonResult['verification_details'] ?? [],
                    'result' => $jsonResult,
                ], 86400);
            }

            // 9. Generate cryptographically signed verification token
            $token = self::createVerificationToken(
                $extractedData,
                $frontFileName,
                $backFileName,
                $formDob
            );

            return [
                'success' => true,
                'status' => 'VERIFIED',
                'message' => 'জাতীয় পরিচয়পত্র (NID) সফলভাবে যাচাই করা হয়েছে!',
                'extracted_data' => $extractedData,
                'verification_details' => $jsonResult['verification_details'] ?? [],
                'verification_token' => $token,
                'result' => $jsonResult,
            ];

        } catch (Exception $e) {
            Log::error("NID Verification Exception: " . $e->getMessage());
            return [
                'success' => false,
                'status' => 'REJECTED (System error)',
                'message' => 'এনআইডি যাচাই প্রক্রিয়া চলাকালীন সার্ভারে ত্রুটি হয়েছে: ' . $e->getMessage(),
                'errors' => [$e->getMessage()],
            ];
        } finally {
            if ($acquired) {
                $rem = Cache::decrement('nid_active_workers');
                if ($rem < 0) {
                    Cache::put('nid_active_workers', 0, 3600);
                }
            }
        }
    }

    /**
     * Resolve Python executable binary and environment variables.
     * Checks .env, virtualenvs in user home and project, Alt-python, and system binaries.
     * Probes candidates to ensure rapidocr_onnxruntime and zxingcpp are available.
     */
    public static function resolvePythonBinaryAndEnv(): array
    {
        $userHome = getenv('HOME') ?: (isset($_SERVER['HOME']) ? $_SERVER['HOME'] : '');
        if (empty($userHome) && preg_match('#^(/home/[^/]+)#', base_path(), $hm)) {
            $userHome = $hm[1];
        }

        $envVars = self::buildPythonEnv($userHome);

        // 1. If explicit env variable is set and file exists, use it immediately!
        $explicitBinary = env('PYTHON_BINARY');
        if (!empty($explicitBinary) && (PHP_OS_FAMILY === 'Windows' || @file_exists($explicitBinary))) {
            return [
                'binary' => $explicitBinary,
                'env' => $envVars,
                'ready' => true,
            ];
        }

        // 2. Direct check for ~/nid_env/bin/python3 (Primary SSH Virtual Environment)
        if (!empty($userHome) && @file_exists("{$userHome}/nid_env/bin/python3")) {
            return [
                'binary' => "{$userHome}/nid_env/bin/python3",
                'env' => $envVars,
                'ready' => true,
            ];
        }

        // 3. Check cached discovered binary (cached for 24 hours)
        $cacheKey = 'nid_python_binary_v8';
        if (Cache::has($cacheKey)) {
            $cached = Cache::get($cacheKey);
            if (!empty($cached['binary']) && !empty($cached['ready']) && (PHP_OS_FAMILY === 'Windows' || @file_exists($cached['binary']))) {
                return $cached;
            }
        }

        $candidates = [];

        // 1. Virtual environments in user home or project (HIGHEST PRIORITY - Where SSH packages live)
        if (!empty($userHome)) {
            $candidates[] = "{$userHome}/nid_env/bin/python3";
            $candidates[] = "{$userHome}/nid_env/bin/python";
            $candidates[] = "{$userHome}/.venv/bin/python3";
            $candidates[] = "{$userHome}/.venv/bin/python";
            $candidates[] = "{$userHome}/venv/bin/python3";
            $candidates[] = "{$userHome}/venv/bin/python";
        }
        $candidates[] = base_path('nid_env/bin/python3');
        $candidates[] = base_path('nid_env/bin/python');
        $candidates[] = base_path('venv/bin/python3');
        $candidates[] = base_path('venv/bin/python');

        // 2. Explicitly configured binary via .env
        $explicitBinary = env('PYTHON_BINARY');
        if (!empty($explicitBinary) && !in_array($explicitBinary, $candidates)) {
            $candidates[] = $explicitBinary;
        }

        // CloudLinux virtualenvs
        if (!empty($userHome)) {
            $clVenvs = @glob("{$userHome}/virtualenv/*/*/bin/python3");
            if ($clVenvs) {
                foreach ($clVenvs as $cv) {
                    $candidates[] = $cv;
                }
            }
        }

        // OS Specific Candidate Priorities:
        // On Windows: 'python' MUST come before 'python3' (to bypass Windows Store empty stub)
        if (PHP_OS_FAMILY === 'Windows') {
            $candidates[] = 'python';
            $candidates[] = 'python3';
        } else {
            // Linux: Alt-python binaries on CloudLinux / Hostinger
            $candidates[] = '/opt/alt/python312/bin/python3';
            $candidates[] = '/opt/alt/python311/bin/python3';
            $candidates[] = '/opt/alt/python310/bin/python3';
            $candidates[] = '/opt/alt/python39/bin/python3';

            // Standard system binaries
            $candidates[] = '/usr/bin/python3';
            $candidates[] = '/usr/local/bin/python3';
            $candidates[] = 'python3';
            $candidates[] = 'python';
        }

        $bestBinary = (PHP_OS_FAMILY === 'Windows') ? 'python' : 'python3';
        $foundWorking = false;

        // Probe candidates to find the one with OCR packages
        $probeScript = "import os\nos.environ['OPENBLAS_NUM_THREADS']='1'\nos.environ['OMP_NUM_THREADS']='1'\ntry:\n import rapidocr_onnxruntime, zxingcpp, PIL\n print('READY_FOR_NID')\nexcept Exception as e:\n print('FAIL:' + str(e))";

        foreach ($candidates as $cand) {
            if (!in_array($cand, ['python3', 'python']) && !@file_exists($cand)) {
                continue;
            }

            $output = '';
            if (function_exists('proc_open')) {
                try {
                    $proc = new Process([$cand, '-c', $probeScript], null, !empty($envVars) ? $envVars : null);
                    $proc->setTimeout(20);
                    $proc->run();
                    $output = trim($proc->getOutput());
                } catch (\Throwable $t) {
                    $output = '';
                }
            }
            if (empty($output) && function_exists('exec')) {
                $prefix = '';
                if (PHP_OS_FAMILY !== 'Windows') {
                    $prefix = 'OPENBLAS_NUM_THREADS=1 OMP_NUM_THREADS=1 MKL_NUM_THREADS=1 NUMEXPR_NUM_THREADS=1 ';
                    if (!empty($envVars['PYTHONPATH'])) {
                        $prefix .= "PYTHONPATH=" . escapeshellarg($envVars['PYTHONPATH']) . " ";
                    }
                    if (!empty($envVars['HOME'])) {
                        $prefix .= "HOME=" . escapeshellarg($envVars['HOME']) . " ";
                    }
                }
                $lines = [];
                @exec($prefix . escapeshellarg($cand) . " -c " . escapeshellarg($probeScript) . " 2>&1", $lines);
                $output = trim(implode("\n", $lines));
            }

            if (str_contains($output, 'READY_FOR_NID')) {
                $bestBinary = $cand;
                $foundWorking = true;
                break;
            }
        }

        $result = [
            'binary' => $bestBinary,
            'env' => $envVars,
            'ready' => $foundWorking,
        ];

        if ($foundWorking) {
            Cache::put($cacheKey, $result, 86400);
            Log::info("NID Verification: Selected active Python engine at: {$bestBinary}");
        }

        return $result;
    }

    /**
     * Build environment variables array for Python execution.
     */
    public static function buildPythonEnv(?string $userHome = null): array
    {
        if (empty($userHome)) {
            $userHome = getenv('HOME') ?: (isset($_SERVER['HOME']) ? $_SERVER['HOME'] : '');
            if (empty($userHome) && preg_match('#^(/home/[^/]+)#', base_path(), $hm)) {
                $userHome = $hm[1];
            }
        }

        $envVars = [
            'OPENBLAS_NUM_THREADS' => '1',
            'OMP_NUM_THREADS' => '1',
            'MKL_NUM_THREADS' => '1',
            'NUMEXPR_NUM_THREADS' => '1',
            'VECLIB_MAXIMUM_THREADS' => '1',
            'CV_NUM_THREADS' => '1',
            'PYTHONIOENCODING' => 'utf-8',
            'PYTHONUNBUFFERED' => '1',
        ];

        if (!empty($userHome)) {
            $envVars['HOME'] = $userHome;
            $paths = [
                "{$userHome}/nid_env/lib64/python3.11/site-packages",
                "{$userHome}/nid_env/lib/python3.11/site-packages",
                "{$userHome}/nid_env/lib64/python3.12/site-packages",
                "{$userHome}/nid_env/lib/python3.12/site-packages",
                "{$userHome}/nid_env/lib64/python3.10/site-packages",
                "{$userHome}/nid_env/lib/python3.10/site-packages",
                "{$userHome}/.local/lib/python3.11/site-packages",
                "{$userHome}/.local/lib/python3.12/site-packages",
                "{$userHome}/.local/lib/python3.10/site-packages",
                "{$userHome}/.local/lib/python3.9/site-packages",
                "{$userHome}/.local/lib/python3.13/site-packages",
            ];
            $envVars['PYTHONPATH'] = implode(':', $paths);
        }

        return $envVars;
    }

    /**
     * Helper to extract 4-digit birth year from DOB string.
     */
    public static function extractBirthYear(?string $dob): ?string
    {
        $comp = self::parseDobComponents($dob);
        return $comp ? (string)$comp['year'] : null;
    }

    /**
     * Parses day, month, year, and ISO format from any DOB string.
     */
    public static function parseDobComponents(?string $dob): ?array
    {
        if (empty($dob)) return null;
        $s = trim($dob);

        $monthMap = [
            'jan' => 1, 'january' => 1,
            'feb' => 2, 'february' => 2,
            'mar' => 3, 'march' => 3,
            'apr' => 4, 'april' => 4,
            'may' => 5,
            'jun' => 6, 'june' => 6,
            'jul' => 7, 'july' => 7,
            'aug' => 8, 'august' => 8,
            'sep' => 9, 'september' => 9,
            'oct' => 10, 'october' => 10,
            'nov' => 11, 'november' => 11,
            'dec' => 12, 'december' => 12,
        ];

        // 1. Text like "04 Nov 2003"
        if (preg_match('/(\d{1,2})\s+([A-Za-z]{3,9})\s+(\d{4})/', $s, $m)) {
            $d = (int)$m[1];
            $monKey = strtolower($m[2]);
            $mon = $monthMap[$monKey] ?? null;
            $y = (int)$m[3];
            if ($mon) {
                return [
                    'day' => $d,
                    'month' => $mon,
                    'year' => $y,
                    'iso' => sprintf('%04d-%02d-%02d', $y, $mon, $d),
                ];
            }
        }

        // 2. YYYY-MM-DD
        if (preg_match('/^(\d{4})[-\/\.](\d{1,2})[-\/\.](\d{1,2})$/', $s, $m)) {
            $y = (int)$m[1];
            $mon = (int)$m[2];
            $d = (int)$m[3];
            return [
                'day' => $d,
                'month' => $mon,
                'year' => $y,
                'iso' => sprintf('%04d-%02d-%02d', $y, $mon, $d),
            ];
        }

        // 3. DD-MM-YYYY or DD/MM/YYYY
        if (preg_match('/^(\d{1,2})[-\/\.](\d{1,2})[-\/\.](\d{4})$/', $s, $m)) {
            $part1 = (int)$m[1];
            $part2 = (int)$m[2];
            $y = (int)$m[3];
            $d = $part1;
            $mon = $part2;
            if ($mon > 12 && $d <= 12) {
                $tmp = $d; $d = $mon; $mon = $tmp;
            }
            return [
                'day' => $d,
                'month' => $mon,
                'year' => $y,
                'iso' => sprintf('%04d-%02d-%02d', $y, $mon, $d),
            ];
        }

        // 4. Fallback year only
        if (preg_match('/\b(19\d{2}|20\d{2})\b/', $s, $m)) {
            return [
                'day' => null,
                'month' => null,
                'year' => (int)$m[1],
                'iso' => null,
            ];
        }

        return null;
    }

    /**
     * Strict comparison of two DOB strings across day, month, and year.
     * Supports both direct match and Day/Month transposition caused by browser locale
     * (e.g. DD-MM entered into an MM-DD datepicker: Day 04, Month 11 vs Day 11, Month 04).
     */
    public static function doDobsMatch(?string $dob1, ?string $dob2): bool
    {
        if (empty($dob1) || empty($dob2)) return false;
        $c1 = self::parseDobComponents($dob1);
        $c2 = self::parseDobComponents($dob2);
        if (!$c1 || !$c2) return false;

        if ($c1['year'] !== $c2['year']) return false;

        // Both day & month present: check direct match or transposed match
        if (!empty($c1['day']) && !empty($c1['month']) && !empty($c2['day']) && !empty($c2['month'])) {
            $direct = ($c1['day'] === $c2['day'] && $c1['month'] === $c2['month']);
            $transposed = ($c1['day'] === $c2['month'] && $c1['month'] === $c2['day']);
            return ($direct || $transposed);
        }

        // Only month present
        if (!empty($c1['month']) && !empty($c2['month'])) {
            return ($c1['month'] === $c2['month']);
        }

        return true;
    }

    /**
     * Create an HMAC-signed token carrying the verified NID payload and temp file identifiers.
     */
    public static function createVerificationToken(array $extractedData, string $frontTemp, string $backTemp, ?string $formDob = null): string
    {
        $cardDob = $extractedData['dob'] ?? null;
        $cardDobIso = $extractedData['dob_iso'] ?? null;

        $payload = [
            'data' => $extractedData,
            'front_temp' => $frontTemp,
            'back_temp' => $backTemp,
            'nid_dob' => $cardDob,
            'nid_dob_iso' => $cardDobIso,
            'form_dob' => $formDob,
            'barcode_year' => $extractedData['barcode_year'] ?? ($extractedData['birth_year'] ?? null),
            'front_dob_year' => $extractedData['front_dob_year'] ?? null,
            'form_birth_year' => self::extractBirthYear($formDob),
            'expires_at' => time() + 3600, // Valid for 1 hour
            'issued_at' => time(),
        ];

        $json = json_encode($payload);
        $signature = hash_hmac('sha256', $json, config('app.key'));

        return base64_encode(json_encode([
            'payload' => $payload,
            'sig' => $signature,
        ]));
    }

    /**
     * Validate and decode an HMAC-signed verification token.
     */
    public static function validateToken(?string $tokenString): ?array
    {
        if (empty($tokenString)) {
            return null;
        }

        try {
            $decoded = json_decode(base64_decode($tokenString), true);
            if (!isset($decoded['payload']) || !isset($decoded['sig'])) {
                return null;
            }

            $payload = $decoded['payload'];
            $sig = $decoded['sig'];

            $expectedSig = hash_hmac('sha256', json_encode($payload), config('app.key'));
            if (!hash_equals($expectedSig, $sig)) {
                return null; // Tampered token
            }

            if (isset($payload['expires_at']) && time() > $payload['expires_at']) {
                return null; // Expired token
            }

            return $payload;
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Move verified temporary files into persistent, optimized storage for user record.
     * Raw 5MB-10MB mobile uploads are compressed into lightweight WebP format (~80KB),
     * preventing storage bloat and ensuring instant loading in Admin panel.
     */
    public static function finalizeStorage(string $frontTemp, string $backTemp, int $userId): array
    {
        $tempDir = storage_path('app/temp_nid');
        $targetDir = storage_path('app/nid_documents');

        if (!File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $sourceFront = $tempDir . DIRECTORY_SEPARATOR . $frontTemp;
        $sourceBack = $tempDir . DIRECTORY_SEPARATOR . $backTemp;

        // Use modern, lightweight webp format if GD supports it, else jpg
        $useWebp = function_exists('imagewebp');
        $targetExt = $useWebp ? 'webp' : 'jpg';

        $timestamp = time();
        $destFrontName = "user_{$userId}_nid_front_{$timestamp}.{$targetExt}";
        $destBackName = "user_{$userId}_nid_back_{$timestamp}.{$targetExt}";

        $destFrontPath = $targetDir . DIRECTORY_SEPARATOR . $destFrontName;
        $destBackPath = $targetDir . DIRECTORY_SEPARATOR . $destBackName;

        $savedFront = null;
        $savedBack = null;

        if (File::exists($sourceFront)) {
            $ok = self::compressAndSaveImage($sourceFront, $destFrontPath, 1280, 82);
            if ($ok && File::exists($destFrontPath)) {
                $savedFront = "nid_documents/{$destFrontName}";
                @unlink($sourceFront); // Remove raw temp file to save space
            } else {
                File::copy($sourceFront, $destFrontPath);
                $savedFront = "nid_documents/{$destFrontName}";
                @unlink($sourceFront);
            }
        }

        if (File::exists($sourceBack)) {
            $ok = self::compressAndSaveImage($sourceBack, $destBackPath, 1280, 82);
            if ($ok && File::exists($destBackPath)) {
                $savedBack = "nid_documents/{$destBackName}";
                @unlink($sourceBack); // Remove raw temp file to save space
            } else {
                File::copy($sourceBack, $destBackPath);
                $savedBack = "nid_documents/{$destBackName}";
                @unlink($sourceBack);
            }
        }

        return [
            'front_path' => $savedFront,
            'back_path' => $savedBack,
        ];
    }

    /**
     * Compress and optimize an image to high-efficiency WebP/JPEG format.
     * Scales down large camera/mobile uploads (e.g. 5MB-15MB) to max 1280px dimension,
     * maintaining crisp text/barcode readability while reducing file size by 90-95% (~60KB - 120KB).
     *
     * @param string $sourcePath
     * @param string $targetPath
     * @param int $maxDim
     * @param int $quality
     * @return bool
     */
    public static function compressAndSaveImage(string $sourcePath, string $targetPath, int $maxDim = 1280, int $quality = 82): bool
    {
        if (!file_exists($sourcePath)) {
            return false;
        }

        $imageInfo = @getimagesize($sourcePath);
        if (!$imageInfo) {
            return @copy($sourcePath, $targetPath);
        }

        $mime = $imageInfo['mime'];
        $srcWidth = $imageInfo[0];
        $srcHeight = $imageInfo[1];

        $srcImage = null;
        switch ($mime) {
            case 'image/jpeg':
                $srcImage = @imagecreatefromjpeg($sourcePath);
                break;
            case 'image/png':
                $srcImage = @imagecreatefrompng($sourcePath);
                break;
            case 'image/webp':
                if (function_exists('imagecreatefromwebp')) {
                    $srcImage = @imagecreatefromwebp($sourcePath);
                }
                break;
        }

        if (!$srcImage) {
            return @copy($sourcePath, $targetPath);
        }

        // Fix EXIF orientation if JPEG
        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($sourcePath);
            if (!empty($exif['Orientation'])) {
                switch ($exif['Orientation']) {
                    case 3:
                        $srcImage = imagerotate($srcImage, 180, 0);
                        break;
                    case 6:
                        $srcImage = imagerotate($srcImage, -90, 0);
                        $tmp = $srcWidth; $srcWidth = $srcHeight; $srcHeight = $tmp;
                        break;
                    case 8:
                        $srcImage = imagerotate($srcImage, 90, 0);
                        $tmp = $srcWidth; $srcWidth = $srcHeight; $srcHeight = $tmp;
                        break;
                }
            }
        }

        // Calculate scaled dimensions (never upscale)
        $ratio = min($maxDim / max($srcWidth, 1), $maxDim / max($srcHeight, 1), 1.0);
        $newWidth = (int) round($srcWidth * $ratio);
        $newHeight = (int) round($srcHeight * $ratio);

        $dstImage = imagecreatetruecolor($newWidth, $newHeight);

        // Preserve transparency or smooth blending
        imagealphablending($dstImage, false);
        imagesavealpha($dstImage, true);

        imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $srcWidth, $srcHeight);

        $saved = false;
        $ext = strtolower(pathinfo($targetPath, PATHINFO_EXTENSION));

        if ($ext === 'webp' && function_exists('imagewebp')) {
            $saved = imagewebp($dstImage, $targetPath, $quality);
        } else {
            $saved = imagejpeg($dstImage, $targetPath, $quality);
        }

        imagedestroy($srcImage);
        imagedestroy($dstImage);

        return $saved;
    }

    /**
     * Cleanup old temporary files.
     */
    private static function cleanupOldTempFiles(string $dir, int $maxAgeSeconds = 7200): void
    {
        if (!File::isDirectory($dir)) {
            return;
        }

        $files = File::files($dir);
        $now = time();

        foreach ($files as $file) {
            if ($now - $file->getMTime() > $maxAgeSeconds) {
                @unlink($file->getRealPath());
            }
        }
    }
}
