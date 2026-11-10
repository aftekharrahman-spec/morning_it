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

    public function microJobs()
    {
        return $this->hasMany(MicroJob::class);
    }

    public function blogReadingSessions()
    {
        return $this->hasMany(BlogReadingSession::class);
    }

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
            return asset('images/blogs/blog-graphic-design.jpg');
        }

        if (str_starts_with($this->thumbnail, 'http://') || str_starts_with($this->thumbnail, 'https://')) {
            return $this->thumbnail;
        }

        $clean = ltrim($this->thumbnail, '/');
        if (str_starts_with($clean, 'uploads/') || str_starts_with($clean, 'images/')) {
            return asset($clean);
        }

        return asset('uploads/blogs/' . $clean);
    }

    /**
     * Preset fixed categories (default baseline)
     */
    public const DEFAULT_CATEGORIES = [
        'গ্রাফিক ও UI ডিজাইন',
        'ডিজিটাল মার্কেটিং',
        'ওয়েব ডিজাইন ও ডেভেলপমেন্ট',
        'লোগো ও ব্র্যান্ডিং',
        'ভিডিও এডিটিং',
        'মার্কেটপ্লেস ও ক্যারিয়ার',
        'ভয়েস ওভার ও অডিও',
        'টিউটোরিয়াল ও টিপস',
    ];

    /**
     * Get all categories (from blog_categories table + any unique categories from existing posts)
     */
    public static function getAllCategories(): array
    {
        // 1. Get all categories from database table
        $dbCategories = BlogCategory::getFormattedCategories();
        $all = [];

        foreach ($dbCategories as $cat) {
            $all[$cat['name']] = $cat;
        }

        // 2. Ensure default constants are present
        foreach (self::DEFAULT_CATEGORIES as $defaultName) {
            $defaultName = trim($defaultName);
            if (!isset($all[$defaultName])) {
                $created = BlogCategory::findOrCreateByName($defaultName, true);
                $all[$defaultName] = [
                    'id' => $created->id,
                    'name' => $created->name,
                    'slug' => $created->slug,
                    'is_default' => true,
                ];
            }
        }

        // 3. Ensure any categories used in existing posts are included
        $existing = static::distinct()->whereNotNull('category')->pluck('category')->toArray();
        foreach ($existing as $existingName) {
            $existingName = trim($existingName);
            if (!empty($existingName) && !isset($all[$existingName])) {
                $created = BlogCategory::findOrCreateByName($existingName, false);
                $all[$existingName] = [
                    'id' => $created->id,
                    'name' => $created->name,
                    'slug' => $created->slug,
                    'is_default' => false,
                ];
            }
        }

        return array_values($all);
    }

    /**
     * Add a custom category permanently to database
     */
    public static function addCustomCategory(string $category): bool
    {
        $category = trim($category);
        if (empty($category)) {
            return false;
        }

        $isDefault = in_array($category, self::DEFAULT_CATEGORIES);
        BlogCategory::findOrCreateByName($category, $isDefault);

        // Keep SiteSetting synchronized as backup
        $custom = SiteSetting::getJson('blog_custom_categories', []);
        if (!$isDefault && !in_array($category, $custom)) {
            $custom[] = $category;
            SiteSetting::set('blog_custom_categories', array_values($custom), 'blog');
        }

        return true;
    }

    /**
     * Remove a custom category from database
     */
    public static function removeCustomCategory(string $category): bool
    {
        $category = trim($category);
        if (in_array($category, self::DEFAULT_CATEGORIES)) {
            return false; // Preset defaults are protected
        }

        $record = BlogCategory::where('name', $category)->first();
        if ($record && !$record->is_default) {
            $record->delete();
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
