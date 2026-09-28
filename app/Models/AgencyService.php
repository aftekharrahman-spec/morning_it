<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AgencyService extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'english_title',
        'slug',
        'badge_text',
        'badge_color',
        'icon_key',
        'tagline',
        'description',
        'features',
        'starting_price',
        'rating',
        'reviews_count',
        'sort_order',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'rating' => 'float',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($service) {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->english_title ?: $service->title) . '-' . Str::random(4);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Badge styles matching color scheme.
     */
    public function getBadgeClass(): string
    {
        return match ($this->badge_color) {
            'purple' => 'bg-purple-50 text-purple-700 border-purple-200',
            'blue' => 'bg-blue-50 text-blue-700 border-blue-200',
            'rose' => 'bg-rose-50 text-rose-700 border-rose-200',
            'amber' => 'bg-amber-50 text-amber-800 border-amber-200',
            'emerald' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'indigo' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            default => 'bg-pink-50 text-pink-700 border-pink-200',
        };
    }

    /**
     * Card top gradient bar.
     */
    public function getGradientBarClass(): string
    {
        return match ($this->badge_color) {
            'purple' => 'from-purple-500 via-indigo-600 to-purple-600',
            'blue' => 'from-blue-600 via-indigo-600 to-cyan-500',
            'rose' => 'from-rose-500 via-pink-600 to-red-500',
            'amber' => 'from-amber-400 via-orange-500 to-amber-600',
            'emerald' => 'from-emerald-500 via-teal-500 to-cyan-500',
            'indigo' => 'from-indigo-600 via-blue-600 to-indigo-700',
            default => 'from-pink-500 via-rose-500 to-pink-600',
        };
    }

    /**
     * Icon container gradient.
     */
    public function getIconGradientClass(): string
    {
        return match ($this->badge_color) {
            'purple' => 'from-purple-600 to-indigo-500 text-white shadow-purple-500/25',
            'blue' => 'from-blue-600 via-indigo-600 to-cyan-500 text-white shadow-blue-500/30',
            'rose' => 'from-rose-600 to-red-500 text-white shadow-rose-500/25',
            'amber' => 'from-amber-500 via-orange-500 to-amber-600 text-white shadow-amber-500/25',
            'emerald' => 'from-emerald-600 to-teal-600 text-white shadow-emerald-500/25',
            'indigo' => 'from-indigo-600 to-blue-600 text-white shadow-indigo-500/25',
            default => 'from-pink-600 to-rose-500 text-white shadow-pink-500/25',
        };
    }

    /**
     * SVG icon representation.
     */
    public function renderIcon(): string
    {
        return match ($this->icon_key) {
            'web' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>',
            'design' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>',
            'marketing' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>',
            'video' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>',
            'audio' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>',
            'content' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
            default => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>',
        };
    }
}
