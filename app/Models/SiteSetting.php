<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    /**
     * Get a setting by key with a fallback default.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        $setting = self::where('key', $key)->first();
        return $setting && $setting->value !== null && $setting->value !== '' ? $setting->value : $default;
    }

    /**
     * Get a JSON-decoded array setting by key.
     */
    public static function getJson(string $key, array $default = []): array
    {
        $val = self::get($key);
        if (!$val) {
            return $default;
        }
        $decoded = json_decode($val, true);
        return is_array($decoded) ? $decoded : $default;
    }

    /**
     * Set a setting value (auto-encodes array to JSON).
     */
    public static function set(string $key, $value, string $group = 'general'): self
    {
        if (is_array($value)) {
            $value = json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        return self::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
    }

    /**
     * Resolve a playable video URL with local-file existence guard so broken / missing uploads
     * fall back cleanly to the bundled sample MP4 asset instead of showing "Unable to play media".
     */
    public static function resolvePlayableVideoUrl(
        string $key = 'scholarship_media_video',
        string $fallback = '/videos/sample-course-motion.mp4'
    ): string {
        $raw = trim((string) self::get($key, $fallback));
        if ($raw === '') {
            return asset(ltrim($fallback, '/'));
        }

        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            $parsedPath = parse_url($raw, PHP_URL_PATH);
            $host = parse_url($raw, PHP_URL_HOST);
            $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
            if ($parsedPath && $host && $appHost && strcasecmp($host, $appHost) === 0) {
                $localCandidate = ltrim($parsedPath, '/');
                if (!file_exists(public_path($localCandidate))) {
                    return asset(ltrim($fallback, '/'));
                }
            }
            return $raw;
        }

        $cleanRelative = ltrim(explode('?', $raw)[0], '/');
        if (file_exists(public_path($cleanRelative))) {
            return asset($cleanRelative);
        }

        return asset(ltrim($fallback, '/'));
    }
}
