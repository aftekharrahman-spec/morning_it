<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'author',
        'read_time',
        'thumbnail',
        'excerpt',
        'content',
        'is_published',
        'published_at',
        'views_count',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'views_count' => 'integer',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'views_count' => 'integer',
        ];
    }

    /**
     * Get thumbnail full URL or fallback
     */
    public function getThumbnailUrlAttribute(): string
    {
        if (empty($this->thumbnail)) {
            return asset('images/course-graphic-design-3d.jpg');
        }

        if (str_starts_with($this->thumbnail, 'http://') || str_starts_with($this->thumbnail, 'https://')) {
            return $this->thumbnail;
        }

        if (str_starts_with($this->thumbnail, 'uploads/') || str_starts_with($this->thumbnail, 'images/')) {
            return asset($this->thumbnail);
        }

        return asset('uploads/blogs/' . ltrim($this->thumbnail, '/'));
    }

    /**
     * Preset fixed categories (default baseline)
     */
    public const DEFAULT_CATEGORIES = [
        'লোগো ও ব্র্যান্ডিং',
        'ডিজিটাল মার্কেটিং',
        'ভিডিও এডিটিং',
        'UI/UX ও গ্রাফিক্স',
        'মার্কেটপ্লেস ও ক্যারিয়ার',
        'ভয়েস ওভার ও অডিও',
        'টিউটোরিয়াল ও টিপস',
    ];

    /**
     * Get all categories (default presets + custom admin added + existing in posts)
     */
    public static function getAllCategories(): array
    {
        $defaults = self::DEFAULT_CATEGORIES;
        $custom = SiteSetting::getJson('blog_custom_categories', []);
        $existing = static::distinct()->whereNotNull('category')->pluck('category')->toArray();

        $all = [];
        // 1. Add defaults first (guaranteed fixed presets)
        foreach ($defaults as $cat) {
            $cat = trim($cat);
            if (!empty($cat) && !isset($all[$cat])) {
                $all[$cat] = [
                    'name' => $cat,
                    'is_default' => true,
                ];
            }
        }

        // 2. Add custom admin added and database existing categories
        foreach (array_merge($custom, $existing) as $cat) {
            $cat = trim($cat);
            if (!empty($cat) && !isset($all[$cat])) {
                $all[$cat] = [
                    'name' => $cat,
                    'is_default' => false,
                ];
            }
        }

        return array_values($all);
    }

    /**
     * Add a custom category permanently
     */
    public static function addCustomCategory(string $category): bool
    {
        $category = trim($category);
        if (empty($category)) {
            return false;
        }

        $custom = SiteSetting::getJson('blog_custom_categories', []);

        if (!in_array($category, self::DEFAULT_CATEGORIES) && !in_array($category, $custom)) {
            $custom[] = $category;
            SiteSetting::set('blog_custom_categories', array_values($custom), 'blog');
        }

        return true;
    }

    /**
     * Remove a custom category
     */
    public static function removeCustomCategory(string $category): bool
    {
        $category = trim($category);
        if (in_array($category, self::DEFAULT_CATEGORIES)) {
            return false; // Preset defaults are protected
        }

        $custom = SiteSetting::getJson('blog_custom_categories', []);
        $filtered = array_values(array_filter($custom, fn($c) => $c !== $category));
        SiteSetting::set('blog_custom_categories', $filtered, 'blog');

        return true;
    }

    /**
     * Generate unique slug from title
     */
    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        if (empty($baseSlug)) {
            $baseSlug = 'article-' . time();
        }

        $slug = $baseSlug;
        $count = 1;

        while (static::where('slug', $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$baseSlug}-{$count}";
            $count++;
        }

        return $slug;
    }
}
