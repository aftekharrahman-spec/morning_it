<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlatformReview extends Model
{
    use HasFactory;

    protected $table = 'platform_reviews';

    protected $fillable = [
        'platform',
        'reviewer_name',
        'reviewer_avatar',
        'reviewer_title',
        'rating',
        'review_text',
        'review_date',
        'review_url',
        'is_active',
        'is_featured',
        'order',
    ];

    protected $casts = [
        'rating' => 'float',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Scope for active reviews.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope by platform.
     */
    public function scopePlatform($query, string $platform)
    {
        return $query->where('platform', strtolower($platform));
    }

    /**
     * Human-friendly platform display name.
     */
    public function getPlatformLabelAttribute(): string
    {
        return match (strtolower($this->platform)) {
            'google' => 'Google Business',
            'facebook' => 'Facebook',
            'trustpilot' => 'Trustpilot',
            default => ucfirst($this->platform),
        };
    }

    /**
     * Get avatar URL or clean initials avatar fallback.
     */
    public function getAvatarUrlAttribute(): string
    {
        if (!empty($this->reviewer_avatar)) {
            if (str_starts_with($this->reviewer_avatar, 'http://') || str_starts_with($this->reviewer_avatar, 'https://')) {
                return $this->reviewer_avatar;
            }
            return asset(ltrim($this->reviewer_avatar, '/'));
        }

        // Clean SVG/UI-Avatar placeholder using reviewer's name
        $name = urlencode($this->reviewer_name ?? 'User');
        $bg = match (strtolower($this->platform)) {
            'google' => '4285F4',
            'facebook' => '1877F2',
            'trustpilot' => '00B67A',
            default => 'E11D74',
        };
        return "https://ui-avatars.com/api/?name={$name}&background={$bg}&color=ffffff&bold=true&rounded=true&size=128";
    }
}
