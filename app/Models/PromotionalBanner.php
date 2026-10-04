<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromotionalBanner extends Model
{
    use HasFactory;

    protected $table = 'promotional_banners';

    protected $fillable = [
        'title',
        'subtitle',
        'badge_text',
        'image_url',
        'mobile_image_url',
        'link_url',
        'button_text',
        'target',
        'is_active',
        'sort_order',
        'start_date',
        'end_date',
        'clicks_count',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'clicks_count' => 'integer',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    /**
     * Scope for active banners within schedule (if scheduled).
     */
    public function scopeActive($query)
    {
        $now = now();

        return $query->where('is_active', true)
            ->where(function ($q) use ($now) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $now);
            });
    }

    /**
     * Scope for ordered banners.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'desc');
    }

    /**
     * Full URL for desktop banner image.
     */
    public function getImageAssetUrlAttribute(): string
    {
        if (empty($this->image_url)) {
            return asset('images/hero-real-students.jpg');
        }

        if (str_starts_with($this->image_url, 'http://') || str_starts_with($this->image_url, 'https://')) {
            return $this->image_url;
        }

        return asset(ltrim($this->image_url, '/'));
    }

    /**
     * Full URL for mobile banner image (falls back to desktop banner if null).
     */
    public function getMobileImageAssetUrlAttribute(): string
    {
        if (!empty($this->mobile_image_url)) {
            if (str_starts_with($this->mobile_image_url, 'http://') || str_starts_with($this->mobile_image_url, 'https://')) {
                return $this->mobile_image_url;
            }
            return asset(ltrim($this->mobile_image_url, '/'));
        }

        return $this->image_asset_url;
    }

    /**
     * Resolved click redirect URL.
     */
    public function getResolvedLinkUrlAttribute(): string
    {
        if (empty($this->link_url)) {
            return route('courses.index');
        }

        if (str_starts_with($this->link_url, 'http://') || str_starts_with($this->link_url, 'https://')) {
            return $this->link_url;
        }

        if (str_starts_with($this->link_url, '/')) {
            return url($this->link_url);
        }

        return url('/' . $this->link_url);
    }
}
