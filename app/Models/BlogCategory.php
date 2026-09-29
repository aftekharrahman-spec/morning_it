<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogCategory extends Model
{
    use HasFactory;

    protected $table = 'blog_categories';

    protected $fillable = [
        'name',
        'slug',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    /**
     * Get or create a category by name safely
     */
    public static function findOrCreateByName(string $name, bool $isDefault = false): self
    {
        $name = trim($name);
        $slug = Str::slug($name);
        if (empty($slug)) {
            $slug = 'cat-' . substr(md5($name), 0, 10);
        }

        return self::firstOrCreate(
            ['name' => $name],
            [
                'slug' => $slug,
                'is_default' => $isDefault,
            ]
        );
    }

    /**
     * Get all categories formatted for UI
     */
    public static function getFormattedCategories(): array
    {
        $categories = self::orderBy('is_default', 'desc')
            ->orderBy('name', 'asc')
            ->get();

        return $categories->map(function ($cat) {
            return [
                'id' => $cat->id,
                'name' => $cat->name,
                'slug' => $cat->slug,
                'is_default' => (bool)$cat->is_default,
            ];
        })->values()->toArray();
    }
}
