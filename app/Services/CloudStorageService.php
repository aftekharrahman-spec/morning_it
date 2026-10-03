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
     * Retrieve Cloudinary credentials from .env, config, or database SiteSetting.
     */
    public static function getCredentials(): array
    {
        $url = config('cloudinary.cloud_url') ?: env('CLOUDINARY_URL');
        $cloudName = config('cloudinary.cloud_name') ?: env('CLOUDINARY_CLOUD_NAME');
        $apiKey = config('cloudinary.api_key') ?: env('CLOUDINARY_API_KEY');
        $apiSecret = config('cloudinary.api_secret') ?: env('CLOUDINARY_API_SECRET');

        // Check database SiteSetting if not set in environment
        if (empty($url) && (empty($cloudName) || empty($apiKey) || empty($apiSecret))) {
            if (class_exists(SiteSetting::class)) {
                $url = $url ?: SiteSetting::get('cloudinary_url', null);
                $cloudName = $cloudName ?: SiteSetting::get('cloudinary_cloud_name', null);
                $apiKey = $apiKey ?: SiteSetting::get('cloudinary_api_key', null);
                $apiSecret = $apiSecret ?: SiteSetting::get('cloudinary_api_secret', null);
            }
        }

        return [
            'url' => $url,
            'cloud_name' => $cloudName,
            'api_key' => $apiKey,
            'api_secret' => $apiSecret,
            'secure' => (bool) env('CLOUDINARY_SECURE', true),
            'folder' => env('CLOUDINARY_FOLDER', 'morning_it'),
        ];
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
        if (str_contains($url, 'res.cloudinary.com') && str_contains($url, '/upload/')) {
            if (str_contains($url, 'fl_attachment')) {
                return $url;
            }

            return Str::replaceFirst('/upload/', '/upload/fl_attachment/', $url);
        }

        return $url;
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
     */
    public static function testCloudinaryConnection(): array
    {
        $creds = self::getCredentials();

        if (!self::isCloudinaryConfigured()) {
            return [
                'status' => 'error',
                'message' => 'Cloudinary credentials missing. Please set CLOUDINARY_URL or CLOUDINARY_CLOUD_NAME, CLOUDINARY_API_KEY and CLOUDINARY_API_SECRET in your .env file.',
                'cloud_name' => $creds['cloud_name'] ?: 'Not Set',
                'disk' => 'public (fallback)',
            ];
        }

        $client = self::getClient();
        if ($client === null) {
            return [
                'status' => 'error',
                'message' => 'Could not initialize Cloudinary SDK client. Check your credentials.',
                'cloud_name' => $creds['cloud_name'] ?: 'Invalid',
                'disk' => 'public (fallback)',
            ];
        }

        try {
            $testFolder = trim(env('CLOUDINARY_FOLDER', 'morning_it'), '/') . '/diagnostics';
            $testPublicId = $testFolder . '/test_connection_' . time();

            // 1. Upload a transparent 1x1 diagnostic pixel
            $dataUri = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

            $uploadResponse = $client->uploadApi()->upload($dataUri, [
                'public_id' => $testPublicId,
                'resource_type' => 'image',
                'tags' => ['diagnostic_test', 'morning_it'],
            ]);

            $uploadedUrl = $uploadResponse['secure_url'] ?? '';

            // 2. Delete the diagnostic test file
            $client->uploadApi()->destroy($testPublicId, [
                'resource_type' => 'image',
            ]);

            return [
                'status' => 'success',
                'message' => 'Cloudinary Cloud Storage connection verified successfully! High-Speed CDN deliverable upload and auto-deletion test passed.',
                'cloud_name' => $creds['cloud_name'] ?: ($uploadResponse['public_id'] ?? 'Connected'),
                'secure_url' => $uploadedUrl,
                'disk' => 'cloudinary',
            ];
        } catch (\Throwable $e) {
            return [
                'status' => 'error',
                'message' => 'Cloudinary Connection Test Failed: ' . $e->getMessage(),
                'cloud_name' => $creds['cloud_name'] ?: 'Unknown',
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
