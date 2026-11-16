<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'instructor_id',
        'thumbnail',
        'short_description',
        'full_curriculum',
        'duration_weeks',
        'price',
        'discount_price',
        'badge',
        'rating',
        'reviews_count',
        'total_lessons',
        'total_students',
        'is_featured',
        'status',
        'admin_notes',
        'is_published',
        'affiliate_commission_type',
        'affiliate_commission_rate',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'rating' => 'float',
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'duration_weeks' => 'integer',
        'total_lessons' => 'integer',
        'total_students' => 'integer',
        'affiliate_commission_rate' => 'decimal:2',
    ];

    /**
     * Get course thumbnail full URL with robust fallback
     */
    public function getThumbnailUrlAttribute(): string
    {
        if (empty($this->thumbnail)) {
            return asset('images/banner.jpg');
        }

        if (str_starts_with($this->thumbnail, 'http://') || str_starts_with($this->thumbnail, 'https://')) {
            return $this->thumbnail;
        }

        if (str_starts_with($this->thumbnail, 'uploads/') || str_starts_with($this->thumbnail, 'images/')) {
            return asset(ltrim($this->thumbnail, '/'));
        }

        return asset('uploads/courses/' . ltrim($this->thumbnail, '/'));
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved')->where('is_published', true);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function liveClasses()
    {
        return $this->hasMany(LiveClass::class, 'course_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'course_id');
    }

    /**
     * Get the authoritative enrolled/trained student count shown on public cards.
     */
    public function getDisplayStudentsCountAttribute(): int
    {
        $approvedCount = $this->relationLoaded('enrollments')
            ? $this->enrollments->where('status', 'approved')->count()
            : $this->enrollments()->where('status', 'approved')->count();

        return max((int) $this->total_students, $approvedCount);
    }

    /**
     * Decode curriculum if JSON or return structured array.
     */
    public function getCurriculumArrayAttribute(): array
    {
        $decoded = json_decode($this->full_curriculum, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        // Return fallback formatted lines
        return array_map('trim', explode("\n", $this->full_curriculum));
    }

    /**
     * Calculate affiliate commission for a given sale price.
     * Supports course-specific overrides (percentage or fixed amount)
     * and falls back to system global setting.
     */
    public function calculateAffiliateCommission(float $salePrice): array
    {
        $type = $this->affiliate_commission_type ?: 'default';
        $rate = $this->affiliate_commission_rate !== null ? (float)$this->affiliate_commission_rate : null;

        if ($type === 'percent' && $rate !== null) {
            $amount = round(($salePrice * $rate) / 100, 2);
            return [
                'type' => 'percent',
                'rate' => $rate,
                'amount' => $amount,
                'label' => "{$rate}% (Course Custom)"
            ];
        }

        if ($type === 'fixed' && $rate !== null) {
            $amount = round($rate, 2);
            return [
                'type' => 'fixed',
                'rate' => $rate,
                'amount' => $amount,
                'label' => "৳" . number_format($rate, 2) . " (Fixed Custom)"
            ];
        }

        // Global default fallback
        $globalPercent = (float)\App\Models\SiteSetting::get('affiliate_course_commission_percent', '10.00');
        $amount = round(($salePrice * $globalPercent) / 100, 2);

        return [
            'type' => 'default',
            'rate' => $globalPercent,
            'amount' => $amount,
            'label' => "{$globalPercent}% (Global Default)"
        ];
    }
}
