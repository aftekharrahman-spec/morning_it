<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seminar extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'speaker_name',
        'platform',
        'meet_link',
        'start_at',
        'end_at',
        'topic_outline',
        'thumbnail',
        'recording_url',
        'is_live',
        'registered_count',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'is_live' => 'boolean',
        'registered_count' => 'integer',
    ];

    /**
     * Compute current operational status: live, upcoming, starting_soon, past
     */
    public function getComputedStatusAttribute(): string
    {
        if ($this->is_live) {
            return 'live';
        }

        $now = now();
        if ($this->start_at && $this->end_at && $this->start_at->isPast() && $this->end_at->isFuture()) {
            return 'live';
        }

        if ($this->start_at && $this->start_at->isFuture()) {
            if ($now->diffInMinutes($this->start_at, false) <= 30) {
                return 'starting_soon';
            }
            return 'upcoming';
        }

        return 'past';
    }

    /**
     * Compatibility alias for speaker_name
     */
    public function getInstructorNameAttribute(): string
    {
        return $this->speaker_name ?: 'জাকির হোসাইন ও মেন্টর প্যানেল';
    }

    /**
     * Get the resolved public thumbnail URL with smart fallback
     */
    public function getThumbnailUrlAttribute(): string
    {
        if (!empty($this->thumbnail)) {
            $path = trim($this->thumbnail);

            // 1. External URL
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            // 2. Direct public uploads or images
            if (str_starts_with($path, 'uploads/') || str_starts_with($path, 'images/')) {
                return asset($path);
            }

            // 3. Storage link
            if (str_starts_with($path, 'storage/') || str_starts_with($path, '/storage/')) {
                return asset(ltrim($path, '/'));
            }

            // 4. Check if AWS S3 path or CloudStorageService
            if (class_exists(\App\Services\CloudStorageService::class)) {
                return \App\Services\CloudStorageService::getUrl($path, 's3');
            }

            return asset(ltrim($path, '/'));
        }

        // Smart Category & Keyword Based Fallback
        $titleLower = mb_strtolower($this->title . ' ' . $this->category);
        
        if (str_contains($titleLower, 'logo') || str_contains($titleLower, 'লোগো')) {
            return asset('images/seminar-logo-design.jpg');
        }

        if (str_contains($titleLower, 'graphic') || str_contains($titleLower, 'গ্রাফিক') || str_contains($titleLower, 'গ্রাফিক্স') || str_contains($titleLower, 'ui') || str_contains($titleLower, 'design') || str_contains($titleLower, 'ডিজাইন')) {
            return asset('images/seminar-graphic-design.jpg');
        }

        if (str_contains($titleLower, 'video') || str_contains($titleLower, 'ভিডিও') || str_contains($titleLower, 'motion') || str_contains($titleLower, 'মোশন') || str_contains($titleLower, 'animation') || str_contains($titleLower, '3d')) {
            return asset('images/course-graphic-design-3d.jpg');
        }

        if (str_contains($titleLower, 'market') || str_contains($titleLower, 'মার্কেটিং') || str_contains($titleLower, 'seo') || str_contains($titleLower, 'digital') || str_contains($titleLower, 'ডিজিটাল')) {
            return asset('images/seminar-digital-marketing.jpg');
        }

        // Freelancing & General default
        return asset('images/seminar-logo-design.jpg');
    }
}
