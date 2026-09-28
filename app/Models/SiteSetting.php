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
}
