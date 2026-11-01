<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\SiteSetting;
use Cloudinary\Cloudinary;
use Cloudinary\Configuration\Configuration;

class CloudStorageService
{
    /**
     * Cached Cloudinary instance.
     */
    protected static ?Cloudinary $cloudinaryClient = null;

    /**
     * Retrieve Cloudinary credentials from database SiteSetting (Admin UI override) or fallback to .env/config.
     */
    public static function getCredentials(): array
    {
        $url = null;
        $cloudName = null;
        $apiKey = null;
        $apiSecret = null;
        $folder = null;
        $secure = null;

        // 1. Check database SiteSetting first (Allows Admin Panel configuration without modifying .env)
        if (class_exists(SiteSetting::class)) {
            $url = SiteSetting::get('cloudinary_url', null);
            $cloudName = SiteSetting::get('cloudinary_cloud_name', null);
            $apiKey = SiteSetting::get('cloudinary_api_key', null);
            $apiSecret = SiteSetting::get('cloudinary_api_secret', null);
            $folder = SiteSetting::get('cloudinary_folder', null);
            $secure = SiteSetting::get('cloudinary_secure', null);
        }

        // 2. Fallback to .env / config if not stored in SiteSetting
        $url = $url ?: (config('cloudinary.cloud_url') ?: env('CLOUDINARY_URL'));
        $cloudName = $cloudName ?: (config('cloudinary.cloud_name') ?: env('CLOUDINARY_CLOUD_NAME'));
        $apiKey = $apiKey ?: (config('cloudinary.api_key') ?: env('CLOUDINARY_API_KEY'));
        $apiSecret = $apiSecret ?: (config('cloudinary.api_secret') ?: env('CLOUDINARY_API_SECRET'));
        $folder = $folder ?: (config('cloudinary.folder') ?: env('CLOUDINARY_FOLDER', 'morning_it'));
        $secure = $secure !== null ? (bool)$secure : (bool)env('CLOUDINARY_SECURE', true);

        // 3. If CLOUDINARY_URL connection string is provided, auto-parse missing components
        if (!empty($url) && (empty($cloudName) || empty($apiKey) || empty($apiSecret))) {
            $parsed = self::parseCloudinaryUrl($url);
            if ($parsed) {
                $cloudName = $cloudName ?: $parsed['cloud_name'];
                $apiKey = $apiKey ?: $parsed['api_key'];
                $apiSecret = $apiSecret ?: $parsed['api_secret'];
            }
        }

        return [
            'url' => $url,
            'cloud_name' => $cloudName,
            'api_key' => $apiKey,
            'api_secret' => $apiSecret,
            'secure' => (bool)$secure,
            'folder' => $folder ?: 'morning_it',
            'is_database_override' => class_exists(SiteSetting::class) && !empty(SiteSetting::get('cloudinary_cloud_name', null)),
        ];
    }

    /**
     * Parse a Cloudinary connection URL: cloudinary://<api_key>:<api_secret>@<cloud_name>
     */
    public static function parseCloudinaryUrl(?string $url): ?array
    {
        if (empty($url)) {
            return null;
        }

        $url = trim($url);
        if (preg_match('#^cloudinary://([^:]+):([^@]+)@([^/?]+)#i', $url, $matches)) {
            return [
                'api_key' => trim($matches[1]),
                'api_secret' => trim($matches[2]),
                'cloud_name' => trim($matches[3]),
            ];
        }

        return null;
    }

    /**
     * Reset cached Cloudinary client instance (forces client re-instantiation on credentials change).
     */
    public static function resetClient(): void
    {
        self::$cloudinaryClient = null;
    }

    /**
     * Mask API Key or Secret for safe UI presentation.
     */
    public static function maskKey(?string $value, int $visibleStart = 4, int $visibleEnd = 4): string
    {
        if (empty($value)) {
            return '';
        }

        $length = strlen($value);
        if ($length <= ($visibleStart + $visibleEnd)) {
            return str_repeat('*', $length);
        }

        return substr($value, 0, $visibleStart) . str_repeat('*', max(6, $length - ($visibleStart + $visibleEnd))) . substr($value, -$visibleEnd);
    }

    /**
     * Check if Cloudinary cloud storage is fully configured.
     */
    public static function isCloudinaryConfigured(): bool
    {
        $creds = self::getCredentials();

        if (!empty($creds['url'])) {
            return true;
        }

        return !empty($creds['cloud_name']) && !empty($creds['api_key']) && !empty($creds['api_secret']);
    }

    /**
     * Legacy alias for backward compatibility.
     */
    public static function isS3Configured(): bool
    {
        return false;
    }

    /**
     * Determine active storage disk: 'cloudinary' or local 'public' fallback.
     */
    public static function getActiveDisk(): string
    {
        return self::isCloudinaryConfigured() ? 'cloudinary' : 'public';
    }

    /**
     * Get or initialize Cloudinary client instance.
     */
    public static function getClient(): ?Cloudinary
    {
        if (self::$cloudinaryClient !== null) {
            return self::$cloudinaryClient;
        }

        $creds = self::getCredentials();

        try {
            if (!empty($creds['url'])) {
                self::$cloudinaryClient = new Cloudinary($creds['url']);
            } elseif (!empty($creds['cloud_name']) && !empty($creds['api_key']) && !empty($creds['api_secret'])) {
                self::$cloudinaryClient = new Cloudinary([
                    'cloud' => [
                        'cloud_name' => $creds['cloud_name'],
                        'api_key' => $creds['api_key'],
                        'api_secret' => $creds['api_secret'],
                    ],
                    'url' => [
                        'secure' => $creds['secure'] ?? true,
                    ],
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Cloudinary client initialization failed: ' . $e->getMessage());
            return null;
        }

        return self::$cloudinaryClient;
    }

    /**
     * Store an uploaded deliverable or preview file into Cloudinary (or fallback public disk).
     *
     * @param UploadedFile $file
     * @param string $subFolder e.g. 'microjobs/15/user_42'
     * @param string $prefix    e.g. 'preview', 'source', 'proof'
     * @return array Detailed metadata array
     */
    public static function uploadDeliverable(
        UploadedFile $file, 
        string $subFolder = 'microjobs', 
        string $prefix = 'deliverable',
        array $metadata = []
    ): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $cleanName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $timestamp = time();
        $random = Str::random(6);

        // Resolve uploader user information (from parameter or current auth)
        $user = $metadata['user'] ?? auth()->user();
        $userId = $user?->id ?? ($metadata['user_id'] ?? null);
        $userName = $user?->name ?? ($metadata['user_name'] ?? 'User');
        $userEmail = $user?->email ?? ($metadata['user_email'] ?? 'student@morning-it.com');
        $userPhone = $user?->phone ?? ($user?->whatsapp ?? ($metadata['user_phone'] ?? ''));

        // Resolve job information
        $job = $metadata['job'] ?? null;
        $jobId = $job?->id ?? ($metadata['job_id'] ?? null);
        $jobTitle = $job?->title ?? ($metadata['job_title'] ?? null);

        // Generate user-prefixed filename for crystal-clear identification in storage
        $userTag = $userId ? "u{$userId}_" : "";
        $filename = "{$userTag}{$prefix}_{$timestamp}_{$random}_{$cleanName}.{$extension}";

        $isVideo = in_array($extension, ['mp4', 'mov', 'webm', 'mkv', 'avi', '3gp']);
        $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg']);
        $isVector = in_array($extension, ['ai', 'psd', 'eps', 'svg', 'cdr', 'fig', 'xd']);
        $isSourceArchive = in_array($extension, ['zip', 'rar', '7z', 'tar', 'gz']);
        $sizeBytes = $file->getSize() ?: 0;

        $disk = self::getActiveDisk();
        $client = ($disk === 'cloudinary') ? self::getClient() : null;

        if ($client !== null) {
            try {
                // Determine Cloudinary resource_type:
                // - 'image' for images & PSDs (Cloudinary renders PSD layers into preview thumbnails!)
                // - 'video' for video formats
                // - 'raw' for zip, rar, ai, eps, and general project binaries
                $resourceType = 'auto';
                if ($isVideo) {
                    $resourceType = 'video';
                } elseif ($isImage) {
                    $resourceType = 'image';
                } else {
                    // For PSD, AI, EPS, ZIP, RAR, 7Z and all project deliverables, store as 'raw'
                    // This guarantees 100% byte fidelity without image decoder crashes
                    $resourceType = 'raw';
                }

                $baseFolder = trim(env('CLOUDINARY_FOLDER', 'morning_it'), '/');
                $targetFolder = $baseFolder . '/' . trim($subFolder, '/');

                // For raw files, keep extension in public_id so Cloudinary CDN delivers exact filename
                $filePublicId = ($resourceType === 'raw')
                    ? "{$userTag}{$prefix}_{$timestamp}_{$random}_{$cleanName}.{$extension}"
                    : "{$userTag}{$prefix}_{$timestamp}_{$random}_{$cleanName}";

                $publicId = "{$targetFolder}/{$filePublicId}";

                // Sanitize helper to avoid pipe or equals characters breaking Cloudinary serialization
                $cleanContext = function($val) {
                    return Str::limit(str_replace(['|', '=', "\r", "\n"], ['-', '-', ' ', ' '], (string)$val), 150, '');
                };

                // Structured Custom Metadata (Context) for Cloudinary Console Assets & Details tab
                $cloudinaryContext = [
                    'uploaded_by' => $cleanContext("{$userName} ({$userEmail})"),
                    'user_id' => (string)($userId ?? 'guest'),
                    'user_name' => $cleanContext($userName),
                    'user_email' => $cleanContext($userEmail),
                    'original_filename' => $cleanContext($file->getClientOriginalName()),
                    'uploaded_at' => now()->format('Y-m-d H:i:s T'),
                    'file_type' => $extension,
                ];

                if (!empty($userPhone)) {
                    $cloudinaryContext['user_phone'] = $cleanContext($userPhone);
                }
                if (!empty($jobId)) {
                    $cloudinaryContext['job_id'] = (string)$jobId;
                }
                if (!empty($jobTitle)) {
                    $cloudinaryContext['job_title'] = $cleanContext($jobTitle);
                }
                if (!empty($metadata['purpose'])) {
                    $cloudinaryContext['purpose'] = $cleanContext($metadata['purpose']);
                }

                // Cloudinary Tags for instant Media Library search & filter
                $cloudinaryTags = [
                    'morning_it',
                    'microjob',
                ];
                if ($userId) {
                    $cloudinaryTags[] = "user_{$userId}";
                    $userSlug = Str::slug($userName, '_');
                    if ($userSlug) {
                        $cloudinaryTags[] = "u_" . Str::limit($userSlug, 25, '');
                    }
                }
                if ($jobId) {
                    $cloudinaryTags[] = "job_{$jobId}";
                }
                if ($extension) {
                    $cloudinaryTags[] = "ext_{$extension}";
                }
                if ($isVideo) {
                    $cloudinaryTags[] = 'video';
                } elseif ($isImage) {
                    $cloudinaryTags[] = 'image';
                } elseif ($isVector) {
                    $cloudinaryTags[] = 'vector_deliverable';
                } elseif ($isSourceArchive) {
                    $cloudinaryTags[] = 'archive_zip';
                }
                if (!empty($metadata['extra_tags']) && is_array($metadata['extra_tags'])) {
                    $cloudinaryTags = array_merge($cloudinaryTags, $metadata['extra_tags']);
                }

                // Display Name shown in Cloudinary Assets UI
                $displayName = $userId
                    ? "[User #{$userId}: {$userName}] - " . Str::limit($file->getClientOriginalName(), 60, '')
                    : Str::limit($file->getClientOriginalName(), 80, '');

                $uploadOptions = [
                    'folder' => $targetFolder,
                    'asset_folder' => $targetFolder,
                    'public_id' => $filePublicId,
                    'display_name' => $displayName,
                    'resource_type' => $resourceType,
                    'tags' => array_values(array_unique($cloudinaryTags)),
                    'context' => $cloudinaryContext,
                    'use_filename' => true,
                    'unique_filename' => true,
                    'overwrite' => true,
                ];

                $response = $client->uploadApi()->upload($file->getRealPath(), $uploadOptions);

                $secureUrl = $response['secure_url'] ?? ($response['url'] ?? '');
                $actualPublicId = $response['public_id'] ?? $publicId;
                $cloudFormat = $response['format'] ?? $extension;

                // Smart preview & download URLs
                $previewUrl = $secureUrl;

                // For PSD: Cloudinary can render a web-viewable JPG/PNG raster while preserving PSD download
                if ($extension === 'psd') {
                    $previewUrl = preg_replace('/\.psd(\?.*)?$/i', '.jpg', $secureUrl);
                    if ($previewUrl === $secureUrl) {
                        // If no extension in URL, append extension transformation
                        $previewUrl = Str::replaceLast('/upload/', '/upload/f_jpg/', $secureUrl);
                    }
                }

                // For videos: generate poster preview image
                if ($isVideo) {
                    $previewUrl = preg_replace('/\.(mp4|mov|webm|mkv|avi)(\?.*)?$/i', '.jpg', $secureUrl);
                    if ($previewUrl === $secureUrl) {
                        $previewUrl = Str::replaceLast('/upload/', '/upload/so_0,f_jpg/', $secureUrl);
                    }
                }

                // Force attachment download header for direct file download
                $downloadUrl = self::getAttachmentUrl($secureUrl, $file->getClientOriginalName());

                return [
                    'disk' => 'cloudinary',
                    'path' => $actualPublicId,
                    'public_id' => $actualPublicId,
                    'url' => $secureUrl,
                    'preview_url' => $previewUrl,
                    'download_url' => $downloadUrl,
                    'filename' => $filename,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getClientMimeType() ?: $file->getMimeType(),
                    'extension' => $extension,
                    'size_bytes' => $sizeBytes,
                    'size_formatted' => self::formatBytes($sizeBytes),
                    'resource_type' => $resourceType,
                    'cloud_format' => $cloudFormat,
                    'is_video' => $isVideo,
                    'is_image' => $isImage,
                    'is_source_archive' => $isSourceArchive,
                    'is_vector' => $isVector,
                    'created_at' => now()->toIso8601String(),
                    'uploader' => [
                        'user_id' => $userId,
                        'user_name' => $userName,
                        'user_email' => $userEmail,
                        'user_phone' => $userPhone,
                        'job_id' => $jobId,
                        'job_title' => $jobTitle,
                    ],
                    'cloudinary_tags' => array_values(array_unique($cloudinaryTags)),
                    'cloudinary_context' => $cloudinaryContext,
                ];
            } catch (\Throwable $e) {
                Log::warning("Cloudinary upload failed for {$filename}: " . $e->getMessage() . ". Falling back to local public disk.");
                $disk = 'public';
            }
        }

        // Local public storage fallback
        $cleanFolder = trim($subFolder, '/');
        $fullPath = $cleanFolder ? "{$cleanFolder}/{$filename}" : $filename;

        Storage::disk('public')->putFileAs($cleanFolder, $file, $filename);

        // On cPanel/shared hosts where symlinks are disabled or broken, also ensure the file is present in public/storage
        try {
            $publicDir = public_path('storage/' . $cleanFolder);
            if (!is_link(public_path('storage'))) {
                if (!is_dir($publicDir)) {
                    @mkdir($publicDir, 0755, true);
                }
                @copy(storage_path('app/public/' . $fullPath), $publicDir . '/' . $filename);
            }
        } catch (\Throwable $e) {
            // Ignore if copy fails
        }

        $localUrl = asset("storage/{$fullPath}");

        return [
            'disk' => 'public',
            'path' => $fullPath,
            'public_id' => $fullPath,
            'url' => $localUrl,
            'preview_url' => $localUrl,
            'download_url' => $localUrl,
            'filename' => $filename,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType() ?: $file->getMimeType(),
            'extension' => $extension,
            'size_bytes' => $sizeBytes,
            'size_formatted' => self::formatBytes($sizeBytes),
            'resource_type' => $isVideo ? 'video' : ($isImage ? 'image' : 'raw'),
            'cloud_format' => $extension,
            'is_video' => $isVideo,
            'is_image' => $isImage,
            'is_source_archive' => $isSourceArchive,
            'is_vector' => $isVector,
            'created_at' => now()->toIso8601String(),
            'uploader' => [
                'user_id' => $userId,
                'user_name' => $userName,
                'user_email' => $userEmail,
                'user_phone' => $userPhone,
                'job_id' => $jobId,
                'job_title' => $jobTitle,
            ],
        ];
    }

    /**
     * Generate appropriate public or secure deliverable URL.
     */
    public static function getUrl(string $path, ?string $disk = null, int $expiresMinutes = 60): string
    {
        if (empty($path)) {
            return '';
        }

        // Already full URL
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $disk = $disk ?: self::getActiveDisk();

        // If Cloudinary disk
        if ($disk === 'cloudinary') {
            $client = self::getClient();
            $cloudName = self::getCredentials()['cloud_name'];
            if (!empty($cloudName)) {
                $cleanPath = ltrim($path, '/');
                return "https://res.cloudinary.com/{$cloudName}/image/upload/{$cleanPath}";
            }
        }

        // Local public storage
        $cleanPath = ltrim($path, '/');
        while (preg_match('#^storage/#i', $cleanPath)) {
            $cleanPath = preg_replace('#^storage/#i', '', $cleanPath);
            $cleanPath = ltrim($cleanPath, '/');
        }

        return asset("storage/{$cleanPath}");
    }

    /**
     * Convert any Cloudinary or stored asset URL into a force-download attachment URL.
     */
    public static function getAttachmentUrl(?string $url, ?string $filename = null): ?string
    {
        if (empty($url)) {
            return null;
        }

        // If it's a Cloudinary asset URL
        if (str_contains($url, 'res.cloudinary.com')) {
            // NEVER add fl_attachment to raw assets! Cloudinary returns 400 Bad Request for raw transformations
            if (str_contains($url, '/raw/upload/')) {
                return str_replace('/raw/upload/fl_attachment/', '/raw/upload/', $url);
            }

            if (str_contains($url, '/upload/')) {
                if (str_contains($url, 'fl_attachment')) {
                    return $url;
                }

                return Str::replaceFirst('/upload/', '/upload/fl_attachment/', $url);
            }
        }

        return $url;
    }

    /**
     * Map common deliverable file extensions to their official MIME type.
     */
    public static function getMimeForExtension(?string $ext): string
    {
        $ext = strtolower(trim((string)$ext, '. '));
        return match ($ext) {
            'ai', 'eps' => 'application/postscript',
            'psd' => 'image/vnd.adobe.photoshop',
            'zip' => 'application/zip',
            'rar' => 'application/x-rar-compressed',
            '7z' => 'application/x-7z-compressed',
            'tar' => 'application/x-tar',
            'gz' => 'application/gzip',
            'pdf' => 'application/pdf',
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'mp4' => 'video/mp4',
            'mov' => 'video/quicktime',
            'webm' => 'video/webm',
            'txt' => 'text/plain',
            default => 'application/octet-stream',
        };
    }

    /**
     * Stream or download a job submission deliverable file with guaranteed reliability,
     * checking across local storage paths and streaming remote Cloudinary assets.
     */
    public static function downloadDeliverable(\App\Models\JobSubmission $submission)
    {
        $sourceMeta = $submission->proof_data['source_file'] ?? null;
        $previewMeta = $submission->proof_data['preview_file'] ?? null;

        // Resolve original filename with extension
        $originalName = $submission->proof_data['source_original_name'] 
            ?? ($sourceMeta['original_name'] 
            ?? ($previewMeta['original_name'] 
            ?? ($submission->download_file_label ?: 'deliverable')));

        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $storedExt = strtolower($sourceMeta['extension'] ?? ($previewMeta['extension'] ?? ''));

        if (empty($ext) && !empty($storedExt)) {
            $originalName .= '.' . $storedExt;
            $ext = $storedExt;
        }

        $safeFilename = str_replace(['"', "'", "\r", "\n", ';', '/', '\\'], '_', $originalName);
        $mimeType = self::getMimeForExtension($ext);

        // Candidate paths on filesystem
        $candidatePaths = array_filter([
            $sourceMeta['path'] ?? null,
            $previewMeta['path'] ?? null,
            $submission->screenshot_path ?? null,
        ]);

        // Candidate URLs
        $candidateUrls = array_filter([
            $sourceMeta['download_url'] ?? null,
            $sourceMeta['url'] ?? null,
            $previewMeta['download_url'] ?? null,
            $previewMeta['url'] ?? null,
            $submission->deliverable_url ?? null,
        ]);

        // 1. Check local filesystem paths first (Bypasses web server symlink issues completely)
        foreach ($candidatePaths as $relPath) {
            $cleanRelPath = ltrim(preg_replace('#^/?storage/#i', '', $relPath), '/');

            $possiblePaths = [
                storage_path('app/public/' . $cleanRelPath),
                storage_path('app/' . $cleanRelPath),
                public_path('storage/' . $cleanRelPath),
                public_path('uploads/' . $cleanRelPath),
                public_path($cleanRelPath),
                storage_path('app/public/microjobs/' . $cleanRelPath),
            ];

            foreach ($possiblePaths as $filePath) {
                if (file_exists($filePath) && is_file($filePath)) {
                    $detectedMime = @mime_content_type($filePath) ?: $mimeType;
                    return response()->download($filePath, $safeFilename, [
                        'Content-Type' => $detectedMime,
                        'Content-Disposition' => 'attachment; filename="' . $safeFilename . '"',
                        'Cache-Control' => 'no-store, no-cache, must-revalidate',
                        'Pragma' => 'no-cache',
                    ]);
                }
            }
        }

        // Also check if any candidate URL has a local storage path on the server
        foreach ($candidateUrls as $url) {
            if (str_contains($url, '/storage/')) {
                $cleanRelPath = ltrim(parse_url($url, PHP_URL_PATH), '/');
                $cleanRelPath = ltrim(preg_replace('#^/?storage/#i', '', $cleanRelPath), '/');

                $possiblePaths = [
                    storage_path('app/public/' . $cleanRelPath),
                    storage_path('app/' . $cleanRelPath),
                    public_path('storage/' . $cleanRelPath),
                    public_path('uploads/' . $cleanRelPath),
                ];

                foreach ($possiblePaths as $filePath) {
                    if (file_exists($filePath) && is_file($filePath)) {
                        $detectedMime = @mime_content_type($filePath) ?: $mimeType;
                        return response()->download($filePath, $safeFilename, [
                            'Content-Type' => $detectedMime,
                            'Content-Disposition' => 'attachment; filename="' . $safeFilename . '"',
                            'Cache-Control' => 'no-store, no-cache, must-revalidate',
                            'Pragma' => 'no-cache',
                        ]);
                    }
                }
            }
        }

        // 2. Check Cloudinary or Remote URL (Stream directly from remote storage to client)
        foreach ($candidateUrls as $url) {
            if (Str::startsWith($url, ['http://', 'https://'])) {
                // Ignore external web links like youtube/facebook proof links
                if ($submission->proof_link && trim($url) === trim($submission->proof_link)) {
                    continue;
                }

                $fetchUrl = $url;
                if (str_contains($fetchUrl, 'res.cloudinary.com')) {
                    // Strip fl_attachment from raw URLs because Cloudinary throws 400 for raw transformations
                    if (str_contains($fetchUrl, '/raw/upload/')) {
                        $fetchUrl = str_replace('/raw/upload/fl_attachment/', '/raw/upload/', $fetchUrl);
                    } elseif (!str_contains($fetchUrl, 'fl_attachment') && str_contains($fetchUrl, '/upload/')) {
                        // For images/videos, fl_attachment is valid and forces download
                        $fetchUrl = Str::replaceFirst('/upload/', '/upload/fl_attachment/', $fetchUrl);
                    }
                }

                try {
                    $streamContext = stream_context_create([
                        'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
                        'http' => [
                            'timeout' => 60,
                            'follow_location' => 1,
                            'user_agent' => 'Mozilla/5.0 Morning-IT Deliverable Engine',
                        ],
                    ]);

                    $stream = @fopen($fetchUrl, 'rb', false, $streamContext);
                    if ($stream) {
                        return response()->streamDownload(function () use ($stream) {
                            fpassthru($stream);
                            @fclose($stream);
                        }, $safeFilename, [
                            'Content-Type' => $mimeType,
                            'Content-Disposition' => 'attachment; filename="' . $safeFilename . '"',
                            'Cache-Control' => 'no-store, no-cache, must-revalidate',
                            'Pragma' => 'no-cache',
                        ]);
                    }
                } catch (\Throwable $e) {
                    Log::warning("Remote deliverable stream failed for sub #{$submission->id}: " . $e->getMessage());
                }

                return redirect()->away($fetchUrl);
            }
        }

        return back()->with('error', 'দুঃখিত, সাবমিশন ফাইলটি সার্ভার বা ক্লাউড স্টোরেজে খুঁজে পাওয়া যায়নি।');
    }

    /**
     * Delete a stored deliverable file (from Cloudinary or local fallback).
     */
    public static function deleteDeliverable(string $path, ?string $disk = null, ?string $resourceType = null): bool
    {
        if (empty($path)) {
            return false;
        }

        $disk = $disk ?: self::getActiveDisk();

        // If path looks like Cloudinary or disk is cloudinary
        if ($disk === 'cloudinary' || str_contains($path, 'morning_it/')) {
            $client = self::getClient();
            if ($client !== null) {
                try {
                    $cleanId = $path;
                    // If full URL was passed, extract public_id
                    if (str_contains($cleanId, 'res.cloudinary.com')) {
                        if (preg_match('#/upload/(?:v\d+/)?([^?#]+)#', $cleanId, $m)) {
                            $cleanId = $m[1];
                        }
                    }

                    if ($resourceType) {
                        $res = $client->uploadApi()->destroy($cleanId, ['resource_type' => $resourceType]);
                        if (($res['result'] ?? '') === 'ok') {
                            return true;
                        }
                    }

                    // Try image first
                    $res = $client->uploadApi()->destroy($cleanId, ['resource_type' => 'image']);
                    if (($res['result'] ?? '') === 'ok') {
                        return true;
                    }

                    // Try raw
                    $res = $client->uploadApi()->destroy($cleanId, ['resource_type' => 'raw']);
                    if (($res['result'] ?? '') === 'ok') {
                        return true;
                    }

                    // Try video
                    $res = $client->uploadApi()->destroy($cleanId, ['resource_type' => 'video']);
                    if (($res['result'] ?? '') === 'ok') {
                        return true;
                    }
                } catch (\Throwable $e) {
                    Log::warning("Failed to delete Cloudinary asset {$path}: " . $e->getMessage());
                }
            }
            return false;
        }

        try {
            if (Storage::disk('public')->exists($path)) {
                return Storage::disk('public')->delete($path);
            }
            if (file_exists(public_path($path))) {
                return @unlink(public_path($path));
            }
        } catch (\Throwable $e) {
            Log::warning("Failed to delete local deliverable: {$path}. " . $e->getMessage());
        }

        return false;
    }

    /**
     * Delete all stored files (Cloudinary or local) associated with a JobSubmission.
     */
    public static function deleteSubmissionFiles(\App\Models\JobSubmission $submission): void
    {
        $proofData = is_array($submission->proof_data) ? $submission->proof_data : json_decode($submission->proof_data ?? '[]', true);

        // 1. Delete preview file
        if (!empty($proofData['preview_file']['public_id']) || !empty($proofData['preview_file']['path'])) {
            $pId = $proofData['preview_file']['public_id'] ?? $proofData['preview_file']['path'];
            $disk = $proofData['preview_file']['disk'] ?? $submission->storage_disk;
            $resType = $proofData['preview_file']['resource_type'] ?? null;
            self::deleteDeliverable($pId, $disk, $resType);
        }

        // 2. Delete source deliverable file
        if (!empty($proofData['source_file']['public_id']) || !empty($proofData['source_file']['path'])) {
            $sId = $proofData['source_file']['public_id'] ?? $proofData['source_file']['path'];
            $disk = $proofData['source_file']['disk'] ?? $submission->storage_disk;
            $resType = $proofData['source_file']['resource_type'] ?? null;
            self::deleteDeliverable($sId, $disk, $resType);
        }

        // 3. Fallback for legacy screenshot_path
        if (!empty($submission->screenshot_path)) {
            self::deleteDeliverable($submission->screenshot_path, $submission->storage_disk);
        }
    }

    /**
     * Test connectivity to Cloudinary with diagnostic Upload and Delete operations.
     * Supports testing active credentials or custom runtime parameters.
     */
    public static function testCloudinaryConnection(?array $customCreds = null): array
    {
        $startTime = microtime(true);

        if ($customCreds !== null) {
            $creds = $customCreds;
            // Parse if URL provided
            if (!empty($creds['url']) && (empty($creds['cloud_name']) || empty($creds['api_key']) || empty($creds['api_secret']))) {
                $parsed = self::parseCloudinaryUrl($creds['url']);
                if ($parsed) {
                    $creds['cloud_name'] = $creds['cloud_name'] ?? $parsed['cloud_name'];
                    $creds['api_key'] = $creds['api_key'] ?? $parsed['api_key'];
                    $creds['api_secret'] = $creds['api_secret'] ?? $parsed['api_secret'];
                }
            }
            $creds['folder'] = $creds['folder'] ?? 'morning_it';
            $creds['secure'] = $creds['secure'] ?? true;
        } else {
            $creds = self::getCredentials();
        }

        if (empty($creds['url']) && (empty($creds['cloud_name']) || empty($creds['api_key']) || empty($creds['api_secret']))) {
            return [
                'status' => 'error',
                'success' => false,
                'latency_ms' => 0,
                'message' => 'Cloudinary credentials missing. Please provide CLOUDINARY_URL or Cloud Name, API Key, and API Secret.',
                'cloud_name' => $creds['cloud_name'] ?? 'Not Set',
                'disk' => 'public (fallback)',
            ];
        }

        try {
            $testClient = null;
            if (!empty($creds['url'])) {
                $testClient = new Cloudinary($creds['url']);
            } else {
                $testClient = new Cloudinary([
                    'cloud' => [
                        'cloud_name' => $creds['cloud_name'],
                        'api_key' => $creds['api_key'],
                        'api_secret' => $creds['api_secret'],
                    ],
                    'url' => [
                        'secure' => (bool)($creds['secure'] ?? true),
                    ],
                ]);
            }

            $testFolder = trim($creds['folder'] ?? 'morning_it', '/') . '/diagnostics';
            $testPublicId = $testFolder . '/test_connection_' . time();

            // 1. Upload a transparent 1x1 diagnostic pixel
            $dataUri = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

            $uploadResponse = $testClient->uploadApi()->upload($dataUri, [
                'public_id' => $testPublicId,
                'resource_type' => 'image',
                'tags' => ['diagnostic_test', 'morning_it'],
            ]);

            $uploadedUrl = $uploadResponse['secure_url'] ?? '';

            // 2. Delete the diagnostic test file
            $testClient->uploadApi()->destroy($testPublicId, [
                'resource_type' => 'image',
            ]);

            $latencyMs = (int) round((microtime(true) - $startTime) * 1000);

            return [
                'status' => 'success',
                'success' => true,
                'latency_ms' => $latencyMs,
                'message' => "Cloudinary সংযোগ সফল! Latency: {$latencyMs}ms | টেস্ট ফাইল আপলোড ও অটো-ডিলিট সফলভাবে সম্পন্ন হয়েছে।",
                'cloud_name' => $creds['cloud_name'] ?? ($uploadResponse['public_id'] ?? 'Connected'),
                'api_key_masked' => self::maskKey($creds['api_key'] ?? ''),
                'folder' => $creds['folder'] ?? 'morning_it',
                'secure_url' => $uploadedUrl,
                'disk' => 'cloudinary',
            ];
        } catch (\Throwable $e) {
            $latencyMs = (int) round((microtime(true) - $startTime) * 1000);
            return [
                'status' => 'error',
                'success' => false,
                'latency_ms' => $latencyMs,
                'message' => 'Cloudinary সংযোগ ব্যর্থ হয়েছে: ' . $e->getMessage(),
                'cloud_name' => $creds['cloud_name'] ?? 'Unknown',
                'disk' => 'public (fallback)',
            ];
        }
    }

    /**
     * Legacy alias for backward compatibility.
     */
    public static function testS3Connection(): array
    {
        return self::testCloudinaryConnection();
    }

    /**
     * Format byte sizes into readable string.
     */
    public static function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
