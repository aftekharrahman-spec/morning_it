<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\SiteSetting;

class CloudStorageService
{
    /**
     * Determine the active storage disk for student deliverables.
     * Uses 's3' if credentials are set, otherwise gracefully falls back to 'public'.
     */
    public static function getActiveDisk(): string
    {
        $hasKey = !empty(config('filesystems.disks.s3.key')) || !empty(env('AWS_ACCESS_KEY_ID'));
        $hasSecret = !empty(config('filesystems.disks.s3.secret')) || !empty(env('AWS_SECRET_ACCESS_KEY'));
        $hasBucket = !empty(config('filesystems.disks.s3.bucket')) || !empty(env('AWS_BUCKET'));

        if ($hasKey && $hasSecret && $hasBucket) {
            return 's3';
        }

        return 'public';
    }

    /**
     * Check if AWS S3 is fully configured and ready.
     */
    public static function isS3Configured(): bool
    {
        return self::getActiveDisk() === 's3';
    }

    /**
     * Store an uploaded deliverable or preview file into AWS S3 (or fallback disk).
     *
     * @param UploadedFile $file
     * @param string $folder  e.g. 'microjobs/15/user_42'
     * @param string $prefix  e.g. 'preview', 'source', 'proof'
     * @return array  Detailed metadata array
     */
    public static function uploadDeliverable(UploadedFile $file, string $folder = 'microjobs', string $prefix = 'deliverable'): array
    {
        $disk = self::getActiveDisk();
        $extension = strtolower($file->getClientOriginalExtension());
        $cleanName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $timestamp = time();
        $random = Str::random(6);
        $filename = "{$prefix}_{$timestamp}_{$random}_{$cleanName}.{$extension}";

        // Normalize folder
        $cleanFolder = trim($folder, '/');
        $fullPath = $cleanFolder ? "{$cleanFolder}/{$filename}" : $filename;

        // Store file with visibility
        $visibility = ($disk === 's3' && in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'mp4', 'mov', 'webm'])) 
            ? 'public' 
            : 'private';

        try {
            Storage::disk($disk)->putFileAs($cleanFolder, $file, $filename, $visibility);
        } catch (\Throwable $e) {
            // If S3 fails unexpectedly, attempt safe local fallback
            if ($disk === 's3') {
                \Log::warning("AWS S3 upload failed for {$filename}: " . $e->getMessage() . ". Falling back to public disk.");
                $disk = 'public';
                Storage::disk('public')->putFileAs($cleanFolder, $file, $filename);
            } else {
                throw $e;
            }
        }

        $sizeBytes = $file->getSize();

        return [
            'disk' => $disk,
            'path' => $fullPath,
            'filename' => $filename,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType() ?: $file->getMimeType(),
            'extension' => $extension,
            'size_bytes' => $sizeBytes,
            'size_formatted' => self::formatBytes($sizeBytes),
            'url' => self::getUrl($fullPath, $disk),
            'is_video' => in_array($extension, ['mp4', 'mov', 'webm', 'mkv', 'avi']),
            'is_image' => in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg']),
            'is_source_archive' => in_array($extension, ['zip', 'rar', '7z', 'tar', 'gz']),
            'is_vector' => in_array($extension, ['ai', 'psd', 'eps', 'svg', 'cdr', 'fig', 'xd']),
            'created_at' => now()->toIso8601String(),
        ];
    }

    /**
     * Generate appropriate public or secure pre-signed download URL.
     *
     * @param string $path
     * @param string|null $disk
     * @param int $expiresMinutes  Valid duration for private files
     * @return string
     */
    public static function getUrl(string $path, ?string $disk = null, int $expiresMinutes = 60): string
    {
        $disk = $disk ?: self::getActiveDisk();

        if (empty($path)) {
            return '';
        }

        // If already full HTTP URL
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        // Clean redundant storage prefixes and leading slashes
        $cleanPath = ltrim($path, '/');
        while (preg_match('#^storage/#i', $cleanPath)) {
            $cleanPath = preg_replace('#^storage/#i', '', $cleanPath);
            $cleanPath = ltrim($cleanPath, '/');
        }

        if ($disk === 's3') {
            try {
                $ext = strtolower(pathinfo($cleanPath, PATHINFO_EXTENSION));
                // If it's a private source file (ZIP/AI/PSD) or video, issue secure temporary URL
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                    return Storage::disk('s3')->temporaryUrl($cleanPath, now()->addMinutes($expiresMinutes));
                }
                return Storage::disk('s3')->url($cleanPath);
            } catch (\Throwable $e) {
                return Storage::disk('s3')->url($cleanPath);
            }
        }

        // Local public storage: always produces clean /storage/{cleanPath}
        return asset("storage/{$cleanPath}");
    }

    /**
     * Delete a stored deliverable file.
     */
    public static function deleteDeliverable(string $path, ?string $disk = null): bool
    {
        $disk = $disk ?: self::getActiveDisk();
        
        try {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->delete($path);
            }
        } catch (\Throwable $e) {
            \Log::warning("Failed to delete deliverable from {$disk}: {$path}. " . $e->getMessage());
        }

        return false;
    }

    /**
     * Test connectivity to AWS S3 bucket with Put, Get & Delete operations.
     */
    public static function testS3Connection(): array
    {
        $key = config('filesystems.disks.s3.key') ?: env('AWS_ACCESS_KEY_ID');
        $secret = config('filesystems.disks.s3.secret') ?: env('AWS_SECRET_ACCESS_KEY');
        $bucket = config('filesystems.disks.s3.bucket') ?: env('AWS_BUCKET');
        $region = config('filesystems.disks.s3.region') ?: env('AWS_DEFAULT_REGION', 'us-east-1');

        if (empty($key) || empty($secret) || empty($bucket)) {
            return [
                'status' => 'error',
                'message' => 'AWS credentials are incomplete. Please set AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, and AWS_BUCKET in .env.',
                'bucket' => $bucket ?: 'Not Set',
                'region' => $region,
                'disk' => 'public (fallback)',
            ];
        }

        try {
            $testFilename = 'diagnostics/test_s3_' . time() . '.txt';
            $testContent = 'Morning-IT AWS S3 Cloud Storage Diagnostic Test at ' . now()->toDateTimeString();

            // 1. Put
            Storage::disk('s3')->put($testFilename, $testContent);

            // 2. Read
            $readContent = Storage::disk('s3')->get($testFilename);

            // 3. Delete
            Storage::disk('s3')->delete($testFilename);

            if ($readContent !== $testContent) {
                return [
                    'status' => 'error',
                    'message' => 'S3 Write succeeded but verification read mismatch.',
                    'bucket' => $bucket,
                    'region' => $region,
                ];
            }

            return [
                'status' => 'success',
                'message' => 'Amazon AWS S3 Bucket connection verified successfully! Put, Get & Delete operations passed.',
                'bucket' => $bucket,
                'region' => $region,
                'disk' => 's3',
            ];
        } catch (\Throwable $e) {
            return [
                'status' => 'error',
                'message' => 'AWS S3 Connection Failed: ' . $e->getMessage(),
                'bucket' => $bucket,
                'region' => $region,
                'disk' => 'public (fallback)',
            ];
        }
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
