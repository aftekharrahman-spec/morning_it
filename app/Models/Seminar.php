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
        'speaker_title',
        'platform',
        'venue',
        'meet_link',
        'start_at',
        'end_at',
        'topic_outline',
        'thumbnail',
        'banner_badge',
        'recording_url',
        'is_live',
        'is_active',
        'is_featured',
        'sort_order',
        'registered_count',
        'max_seats',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'is_live' => 'boolean',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
        'registered_count' => 'integer',
        'max_seats' => 'integer',
    ];

    /**
     * Scope: only active/published seminars.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: ordered by live state, featured priority, custom sort order, then upcoming start time.
     */
    public function scopeOrdered($query)
    {
        return $query->orderByDesc('is_live')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('start_at', 'asc');
    }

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

    protected $appends = ['thumbnail_url'];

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

            // 2. Direct public uploads or images (verified on disk so dead paths fall back cleanly)
            $cleanRel = ltrim(explode('?', $path)[0], '/');
            if ((str_starts_with($cleanRel, 'uploads/') || str_starts_with($cleanRel, 'images/')) && file_exists(public_path($cleanRel))) {
                return asset($cleanRel);
            }

            // 3. Storage link
            if (str_starts_with($cleanRel, 'storage/') && file_exists(public_path($cleanRel))) {
                return asset($cleanRel);
            }

            // 4. Check CloudStorageService or CDN if not purely a missing public upload
            if (!str_starts_with($cleanRel, 'uploads/') && !str_starts_with($cleanRel, 'images/') && class_exists(\App\Services\CloudStorageService::class)) {
                return \App\Services\CloudStorageService::getUrl($path);
            }
        }

        // Smart Category & Keyword Based Fallback
        $titleLower = mb_strtolower($this->title . ' ' . $this->category);

        if (str_contains($titleLower, 'web') || str_contains($titleLower, 'ওয়েব') || str_contains($titleLower, 'software') || str_contains($titleLower, 'সফটওয়্যার') || str_contains($titleLower, 'ai')) {
            return asset('images/training/training-web-design-development.jpg');
        }

        if (str_contains($titleLower, 'logo') || str_contains($titleLower, 'লোগো')) {
            return asset('images/seminar-logo-design.jpg');
        }

        if (str_contains($titleLower, 'graphic') || str_contains($titleLower, 'গ্রাফিক') || str_contains($titleLower, 'গ্রাফিক্স') || str_contains($titleLower, 'ui') || str_contains($titleLower, 'design') || str_contains($titleLower, 'ডিজাইন')) {
            return asset('images/seminar-graphic-design.jpg');
        }

        if (str_contains($titleLower, 'video') || str_contains($titleLower, 'ভিডিও') || str_contains($titleLower, 'motion') || str_contains($titleLower, 'মোশন') || str_contains($titleLower, 'animation') || str_contains($titleLower, '3d')) {
            return asset('images/training/training-video-editing.jpg');
        }

        if (str_contains($titleLower, 'market') || str_contains($titleLower, 'মার্কেটিং') || str_contains($titleLower, 'seo') || str_contains($titleLower, 'digital') || str_contains($titleLower, 'ডিজিটাল')) {
            return asset('images/seminar-digital-marketing.jpg');
        }

        // Freelancing & General default
        return asset('images/seminar-logo-design.jpg');
    }
}
