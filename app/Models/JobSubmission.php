<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class JobSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'user_id',
        'proof_text',
        'proof_link',
        'deliverable_url',
        'storage_disk',
        'file_type',
        'proof_data',
        'screenshot_path',
        'submitted_ip',
        'status',
        'admin_feedback',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'proof_data' => 'array',
        'reviewed_at' => 'datetime',
    ];

    /**
     * Get the visual preview URL (image, video, or rasterized PSD preview)
     */
    public function getPreviewUrlAttribute(): ?string
    {
        // 1. Check proof_data for structured preview file
        if (!empty($this->proof_data['preview_file']['preview_url'])) {
            return $this->proof_data['preview_file']['preview_url'];
        }
        if (!empty($this->proof_data['preview_file']['url'])) {
            return $this->proof_data['preview_file']['url'];
        }
        if (!empty($this->proof_data['preview_file']['path'])) {
            return \App\Services\CloudStorageService::getUrl(
                $this->proof_data['preview_file']['path'], 
                $this->proof_data['preview_file']['disk'] ?? $this->storage_disk
            );
        }

        // 2. If source_file has a visual preview (e.g. Cloudinary JPG rendering of a PSD or video poster)
        if (!empty($this->proof_data['source_file']['preview_url'])) {
            return $this->proof_data['source_file']['preview_url'];
        }
        if (!empty($this->proof_data['source_file']['url']) && in_array(strtolower($this->proof_data['source_file']['extension'] ?? ''), ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'])) {
            return $this->proof_data['source_file']['url'];
        }

        // 3. Check screenshot_path
        if ($this->screenshot_path) {
            return \App\Services\CloudStorageService::getUrl($this->screenshot_path, $this->storage_disk);
        }

        // 4. Deliverable url if direct image/video
        if ($this->deliverable_url && in_array($this->file_type, ['image', 'video'])) {
            return $this->deliverable_url;
        }

        return null;
    }

    /**
     * Get the source / raw deliverable file download URL (e.g. secure download route or Cloudinary CDN link)
     */
    public function getSourceDownloadUrlAttribute(): ?string
    {
        if (!$this->hasDownloadableFile()) {
            return null;
        }

        if (auth()->check()) {
            if (auth()->user()->isAdmin() || auth()->user()->isManager()) {
                return route('admin.submissions.download', $this->id);
            }
            if ($this->user_id === auth()->id()) {
                return route('student.submissions.download', $this->id);
            }
        }

        return $this->getDirectAttachmentUrl();
    }

    /**
     * Get the direct attachment URL (fallback for direct CDN/storage access)
     */
    public function getDirectAttachmentUrl(): ?string
    {
        // 1. Structured source file deliverable (PSD, AI, ZIP, RAR, etc.)
        if (!empty($this->proof_data['source_file']['download_url'])) {
            return \App\Services\CloudStorageService::getAttachmentUrl($this->proof_data['source_file']['download_url']);
        }
        if (!empty($this->proof_data['source_file']['url'])) {
            return \App\Services\CloudStorageService::getAttachmentUrl($this->proof_data['source_file']['url']);
        }
        if (!empty($this->proof_data['source_file']['path'])) {
            $url = \App\Services\CloudStorageService::getUrl(
                $this->proof_data['source_file']['path'],
                $this->proof_data['source_file']['disk'] ?? $this->storage_disk
            );
            return \App\Services\CloudStorageService::getAttachmentUrl($url);
        }

        // 2. Structured preview file (when student submitted an image/file as work)
        if (!empty($this->proof_data['preview_file']['download_url'])) {
            return \App\Services\CloudStorageService::getAttachmentUrl($this->proof_data['preview_file']['download_url']);
        }
        if (!empty($this->proof_data['preview_file']['url'])) {
            return \App\Services\CloudStorageService::getAttachmentUrl($this->proof_data['preview_file']['url']);
        }
        if (!empty($this->proof_data['preview_file']['path'])) {
            $url = \App\Services\CloudStorageService::getUrl(
                $this->proof_data['preview_file']['path'],
                $this->proof_data['preview_file']['disk'] ?? $this->storage_disk
            );
            return \App\Services\CloudStorageService::getAttachmentUrl($url);
        }

        // 3. Stored screenshot path
        if ($this->screenshot_path) {
            $url = \App\Services\CloudStorageService::getUrl($this->screenshot_path, $this->storage_disk);
            return \App\Services\CloudStorageService::getAttachmentUrl($url);
        }

        // 4. Stored deliverable URL - ONLY if it's an uploaded file on Cloudinary or local storage
        if ($this->deliverable_url) {
            // NEVER return external website links (like proof_link) as a downloadable file
            if ($this->proof_link && trim($this->deliverable_url) === trim($this->proof_link)) {
                return null;
            }
            if (str_contains($this->deliverable_url, 'res.cloudinary.com')) {
                return \App\Services\CloudStorageService::getAttachmentUrl($this->deliverable_url);
            }
            if (str_contains($this->deliverable_url, '/storage/')) {
                return $this->deliverable_url;
            }
        }

        return null;
    }

    /**
     * Check if submission has an actual downloadable deliverable file.
     */
    public function hasDownloadableFile(): bool
    {
        return !empty($this->proof_data['source_file']) 
            || !empty($this->proof_data['preview_file']) 
            || !empty($this->screenshot_path)
            || (!empty($this->deliverable_url) && $this->deliverable_url !== $this->proof_link);
    }

    public function getHasDownloadableFileAttribute(): bool
    {
        return $this->hasDownloadableFile();
    }

    /**
     * Get a human-readable label for the file download button.
     */
    public function getDownloadFileLabelAttribute(): string
    {
        if (!empty($this->proof_data['source_original_name'])) {
            return $this->proof_data['source_original_name'];
        }
        if (!empty($this->proof_data['source_file']['original_name'])) {
            return $this->proof_data['source_file']['original_name'];
        }
        if (!empty($this->proof_data['preview_file']['original_name'])) {
            return $this->proof_data['preview_file']['original_name'];
        }

        $ext = strtolower($this->proof_data['source_file']['extension'] 
            ?? ($this->proof_data['preview_file']['extension'] 
            ?? ($this->file_type ?? '')));

        if ($ext && !in_array($ext, ['link', 'text'])) {
            return strtoupper($ext) . ' প্রজেক্ট ফাইল ডাউনলোড';
        }

        return 'ডাউনলোড ফাইল';
    }

    /**
     * Get formatted file size for the downloadable file.
     */
    public function getDownloadFileSizeAttribute(): ?string
    {
        return $this->proof_data['source_size_formatted'] 
            ?? ($this->proof_data['source_file']['size_formatted'] 
            ?? ($this->proof_data['preview_file']['size_formatted'] ?? null));
    }

    /**
     * Check if submission has a video deliverable
     */
    public function isVideoSubmission(): bool
    {
        return $this->file_type === 'video'
            || !empty($this->proof_data['preview_file']['is_video'])
            || !empty($this->proof_data['source_file']['is_video'])
            || Str::endsWith(strtolower((string)$this->screenshot_path), ['.mp4', '.mov', '.webm', '.avi', '.mkv']);
    }

    public function getIsVideoSubmissionAttribute(): bool
    {
        return $this->isVideoSubmission();
    }

    /**
     * Check if submission has a raw project archive (ZIP/RAR/AI/PSD)
     */
    public function hasSourceArchive(): bool
    {
        return !empty($this->proof_data['source_file']) 
            || !empty($this->deliverable_url);
    }

    public function getHasSourceArchiveAttribute(): bool
    {
        return $this->hasSourceArchive();
    }

    public function job()
    {
        return $this->belongsTo(MicroJob::class, 'job_id');
    }

    public function microJob()
    {
        return $this->belongsTo(MicroJob::class, 'job_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function getJobAttribute()
    {
        if ($this->relationLoaded('job')) {
            return $this->getRelation('job');
        }
        if ($this->relationLoaded('microJob')) {
            return $this->getRelation('microJob');
        }
        return $this->getRelationshipFromMethod('job');
    }

    public function getMicroJobAttribute()
    {
        if ($this->relationLoaded('microJob')) {
            return $this->getRelation('microJob');
        }
        if ($this->relationLoaded('job')) {
            return $this->getRelation('job');
        }
        return $this->getRelationshipFromMethod('microJob');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-amber-50 text-amber-700 border-amber-200',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'approved' => 'অনুমোদিত (Approved & Paid)',
            'rejected' => 'বাতিল (Needs Revision)',
            default => 'পর্যালোচনাধীন (Under Review)',
        };
    }
}
