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
        string $fallback = '/videos/micro-jobs-promo-video.mp4'
    ): string {
        $resolvedFallback = file_exists(public_path(ltrim($fallback, '/')))
            ? $fallback
            : '/videos/sample-course-motion.mp4';

        $versionedLocalUrl = static function (string $relativePath): string {
            $clean = ltrim(explode('?', $relativePath)[0], '/');
            $abs = public_path($clean);
            if (!file_exists($abs)) {
                return asset($clean);
            }
            $ver = @filesize($abs) ?: @filemtime($abs);
            return $ver ? asset($clean) . '?v=' . $ver : asset($clean);
        };

        $raw = trim((string) self::get($key, $resolvedFallback));
        if ($raw === '') {
            return $versionedLocalUrl($resolvedFallback);
        }

        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            $parsedPath = parse_url($raw, PHP_URL_PATH);
            $host = parse_url($raw, PHP_URL_HOST);
            $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
            if ($parsedPath && $host && $appHost && strcasecmp($host, $appHost) === 0) {
                $localCandidate = ltrim($parsedPath, '/');
                if (!file_exists(public_path($localCandidate))) {
                    return $versionedLocalUrl($resolvedFallback);
                }
            }
            return $raw;
        }

        $cleanRelative = ltrim(explode('?', $raw)[0], '/');
        if (file_exists(public_path($cleanRelative))) {
            return $versionedLocalUrl($cleanRelative);
        }

        return $versionedLocalUrl($resolvedFallback);
    }

    /**
     * Validate that a pasted embed URL uses HTTP(S) on an official Google Maps host.
     */
    public static function isSafeGoogleMapsUrl(?string $url): bool
    {
        $url = trim((string) $url);
        if ($url === '' || (!str_starts_with($url, 'https://') && !str_starts_with($url, 'http://'))) {
            return false;
        }
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        return $host !== '' && (bool) preg_match('/^(?:www\.|maps\.)?google\.[a-z.]{2,}$/', $host);
    }

    /**
     * Normalize any admin map input (<iframe ...>, share link, @lat,lng URL, coordinates, or text address)
     * into a safe Google Maps embed URL, directions URL, coordinates, zoom, and map type.
     */
    public static function normalizeCampusMapLocation(array $input): array
    {
        $zoom = max(10, min(20, (int) ($input['zoom'] ?? 15)));
        $mapType = (($input['map_type'] ?? 'roadmap') === 'satellite') ? 'satellite' : 'roadmap';
        $googleType = $mapType === 'satellite' ? 'k' : 'm';
        $mode = (string) ($input['mode'] ?? 'auto');

        $rawInput = trim((string) ($input['raw_input'] ?? ($input['embed_url'] ?? '')));
        $query = trim((string) ($input['query'] ?? ''));

        $latRaw = $input['latitude'] ?? null;
        $lngRaw = $input['longitude'] ?? null;
        $lat = ($latRaw !== null && $latRaw !== '' && is_numeric($latRaw) && (float) $latRaw >= -90 && (float) $latRaw <= 90)
            ? number_format((float) $latRaw, 6, '.', '')
            : null;
        $lng = ($lngRaw !== null && $lngRaw !== '' && is_numeric($lngRaw) && (float) $lngRaw >= -180 && (float) $lngRaw <= 180)
            ? number_format((float) $lngRaw, 6, '.', '')
            : null;

        // 1. Extract src if full <iframe ...>...</iframe> HTML snippet was pasted
        if ($rawInput !== '' && preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $rawInput, $m)) {
            $rawInput = trim(html_entity_decode($m[1], ENT_QUOTES, 'UTF-8'));
        }

        // 2. Parse coordinates / query / zoom from raw input (share URL, plain coords, or place string)
        if ($rawInput !== '') {
            if (preg_match('/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)(?:,(\d+(?:\.\d+)?)z)?/', $rawInput, $m)) {
                if ($mode !== 'coordinates' || $lat === null || $lng === null) {
                    $lat = number_format((float) $m[1], 6, '.', '');
                    $lng = number_format((float) $m[2], 6, '.', '');
                }
                if (!empty($m[3]) && ($mode === 'auto' || empty($input['zoom']))) {
                    $zoom = max(10, min(20, (int) round((float) $m[3])));
                }
            } elseif (preg_match('/^\s*(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)\s*$/', $rawInput, $m)) {
                $lat = number_format((float) $m[1], 6, '.', '');
                $lng = number_format((float) $m[2], 6, '.', '');
            } elseif (self::isSafeGoogleMapsUrl($rawInput)) {
                $parsedQueryStr = (string) parse_url($rawInput, PHP_URL_QUERY);
                parse_str($parsedQueryStr, $qs);
                $qCandidate = trim((string) ($qs['q'] ?? ($qs['query'] ?? ($qs['destination'] ?? ''))));
                if ($qCandidate !== '') {
                    if (preg_match('/^\s*(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)\s*$/', $qCandidate, $cm)) {
                        if ($lat === null || $lng === null) {
                            $lat = number_format((float) $cm[1], 6, '.', '');
                            $lng = number_format((float) $cm[2], 6, '.', '');
                        }
                    } elseif ($query === '') {
                        $query = $qCandidate;
                    }
                } elseif (preg_match('#/maps/place/([^/@]+)#', (string) parse_url($rawInput, PHP_URL_PATH), $pm) && $query === '') {
                    $query = urldecode(str_replace('+', ' ', $pm[1]));
                }
                if (!empty($qs['z']) && ($mode === 'auto' || empty($input['zoom']))) {
                    $zoom = max(10, min(20, (int) $qs['z']));
                }
            } elseif (!str_starts_with($rawInput, 'http://') && !str_starts_with($rawInput, 'https://') && $query === '') {
                $query = $rawInput;
            }
        }

        if ($query !== '' && preg_match('/^\s*(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)\s*$/', $query, $qm)) {
            $lat = number_format((float) $qm[1], 6, '.', '');
            $lng = number_format((float) $qm[2], 6, '.', '');
        }

        // 3. Build guaranteed-embeddable Google Maps iframe URL & Directions link
        $isAlreadyEmbed = self::isSafeGoogleMapsUrl($rawInput)
            && (str_contains($rawInput, '/maps/embed') || str_contains($rawInput, 'output=embed'));

        if ($mode === 'coordinates' && $lat !== null && $lng !== null) {
            $embedUrl = "https://maps.google.com/maps?q={$lat},{$lng}&t={$googleType}&z={$zoom}&ie=UTF8&iwloc=B&output=embed";
            $directionsUrl = "https://www.google.com/maps/dir/?api=1&destination={$lat},{$lng}";
            if ($query === '') {
                $query = "{$lat}, {$lng}";
            }
        } elseif ($mode === 'query' && $query !== '') {
            $encoded = urlencode($query);
            $embedUrl = "https://maps.google.com/maps?q={$encoded}&t={$googleType}&z={$zoom}&ie=UTF8&iwloc=&output=embed";
            $directionsUrl = "https://www.google.com/maps/search/?api=1&query={$encoded}";
        } elseif ($isAlreadyEmbed) {
            $embedUrl = $rawInput;
            $directionsUrl = ($lat !== null && $lng !== null)
                ? "https://www.google.com/maps/dir/?api=1&destination={$lat},{$lng}"
                : ($query !== ''
                    ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($query)
                    : 'https://www.google.com/maps/search/?api=1&query=Chapainawabganj+Sadar,+Rajshahi,+Bangladesh');
        } elseif ($lat !== null && $lng !== null && ($mode !== 'query' || $query === '')) {
            $embedUrl = "https://maps.google.com/maps?q={$lat},{$lng}&t={$googleType}&z={$zoom}&ie=UTF8&iwloc=B&output=embed";
            $directionsUrl = "https://www.google.com/maps/dir/?api=1&destination={$lat},{$lng}";
            if ($query === '') {
                $query = "{$lat}, {$lng}";
            }
        } else {
            $finalQuery = $query !== '' ? $query : 'Chapainawabganj Sadar, Rajshahi, Bangladesh';
            $encoded = urlencode($finalQuery);
            $embedUrl = "https://maps.google.com/maps?q={$encoded}&t={$googleType}&z={$zoom}&ie=UTF8&iwloc=&output=embed";
            $directionsUrl = "https://www.google.com/maps/search/?api=1&query={$encoded}";
            $query = $finalQuery;
        }

        // Preserve explicit valid Directions URL override when provided
        $explicitDirections = trim((string) ($input['directions_url'] ?? ''));
        if ($mode === 'auto' && self::isSafeGoogleMapsUrl($explicitDirections)) {
            $directionsUrl = $explicitDirections;
        }

        return [
            'embed_url' => $embedUrl,
            'directions_url' => $directionsUrl,
            'latitude' => $lat ?? '24.596500',
            'longitude' => $lng ?? '88.277500',
            'query' => $query !== '' ? $query : 'Chapainawabganj Sadar, Rajshahi, Bangladesh',
            'zoom' => $zoom,
            'map_type' => $mapType,
        ];
    }

    /**
     * Resolve complete Campus Map configuration in a single database query.
     */
    public static function resolveCampusMapConfig(): array
    {
        $keys = [
            'contact_map_enabled',
            'contact_map_badge',
            'contact_map_title',
            'contact_map_landmark',
            'contact_map_hours',
            'contact_map_btn_text',
            'contact_map_query',
            'contact_map_lat',
            'contact_map_lng',
            'contact_map_zoom',
            'contact_map_type',
            'contact_map_embed_url',
            'contact_map_directions_url',
            'site_address',
            'site_phone',
        ];

        $vals = self::whereIn('key', $keys)->pluck('value', 'key');
        $getVal = static fn (string $k, string $default = ''): string =>
            isset($vals[$k]) && trim((string) $vals[$k]) !== '' ? (string) $vals[$k] : $default;

        $normalized = self::normalizeCampusMapLocation([
            'raw_input' => $getVal('contact_map_embed_url'),
            'directions_url' => $getVal('contact_map_directions_url'),
            'query' => $getVal('contact_map_query', 'Chapainawabganj Sadar, Rajshahi, Bangladesh'),
            'latitude' => $getVal('contact_map_lat', '24.596500'),
            'longitude' => $getVal('contact_map_lng', '88.277500'),
            'zoom' => (int) $getVal('contact_map_zoom', '15'),
            'map_type' => $getVal('contact_map_type', 'roadmap'),
            'mode' => 'auto',
        ]);

        return [
            'enabled' => ($vals['contact_map_enabled'] ?? '1') !== '0',
            'badge' => $getVal('contact_map_badge', 'CAMPUS MAP & LOCATION'),
            'title' => $getVal('contact_map_title', 'সরাসরি আমাদের ক্যাম্পাস ভিজিট করুন'),
            'landmark' => $getVal('contact_map_landmark', 'Morning-IT Campus, Chapainawabganj Sadar (ক্যাম্পাস ল্যাব ও স্টুডেন্ট সাপোর্ট সেন্টার)'),
            'address' => $getVal('site_address', 'Morning-IT Campus, Chapainawabganj Sadar, Rajshahi Division, Bangladesh'),
            'hours' => $getVal('contact_map_hours', 'ভিজিটিং আওয়ার: শনি – বৃহস্পতি (সকাল ৯:০০ – রাত ৯:০০)'),
            'phone' => $getVal('site_phone', '+880 1707-240307'),
            'btn_text' => $getVal('contact_map_btn_text', 'গুগল ম্যাপে ডিরেকশন দেখুন ↗'),
            'query' => $normalized['query'],
            'latitude' => $normalized['latitude'],
            'longitude' => $normalized['longitude'],
            'zoom' => $normalized['zoom'],
            'map_type' => $normalized['map_type'],
            'embed_url' => $normalized['embed_url'],
            'directions_url' => $normalized['directions_url'],
        ];
    }
}
