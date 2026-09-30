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
     * Get the visual preview URL (image / video preview)
     */
    public function getPreviewUrlAttribute(): ?string
    {
        // 1. Check proof_data for structured preview
        if (!empty($this->proof_data['preview_file']['url'])) {
            return $this->proof_data['preview_file']['url'];
        }
        if (!empty($this->proof_data['preview_file']['path'])) {
            return \App\Services\CloudStorageService::getUrl(
                $this->proof_data['preview_file']['path'], 
                $this->proof_data['preview_file']['disk'] ?? $this->storage_disk
            );
        }

        // 2. Check screenshot_path
        if ($this->screenshot_path) {
            return \App\Services\CloudStorageService::getUrl($this->screenshot_path, $this->storage_disk);
        }

        // 3. Deliverable url if direct image/video
        if ($this->deliverable_url && in_array($this->file_type, ['image', 'video'])) {
            return $this->deliverable_url;
        }

        return null;
    }

    /**
     * Get the source / raw deliverable file download URL (e.g. S3 pre-signed link for ZIP/PSD)
     */
    public function getSourceDownloadUrlAttribute(): ?string
    {
        // 1. Check proof_data for structured source file
        if (!empty($this->proof_data['source_file']['path'])) {
            return \App\Services\CloudStorageService::getUrl(
                $this->proof_data['source_file']['path'],
                $this->proof_data['source_file']['disk'] ?? $this->storage_disk,
                120 // 2 hours valid
            );
        }
        if (!empty($this->proof_data['source_file']['url'])) {
            return $this->proof_data['source_file']['url'];
        }

        // 2. Deliverable URL
        if ($this->deliverable_url) {
            return $this->deliverable_url;
        }

        // 3. Fallback to screenshot path
        return $this->preview_url;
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
