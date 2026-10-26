<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class SecurityUploadService
{
    /**
     * Complete blocklist of dangerous extensions that could lead to RCE,
     * script execution, or server configuration alteration.
     */
    public const DANGEROUS_EXTENSIONS = [
        'php', 'php3', 'php4', 'php5', 'php7', 'phtml', 'phar', 'phps',
        'exe', 'bat', 'cmd', 'sh', 'bash', 'bin', 'dll', 'so', 'vbs', 'vbe',
        'js', 'jse', 'wsf', 'wsh', 'msc', 'cgi', 'pl', 'py', 'asp', 'aspx',
        'jsp', 'htaccess', 'htpasswd', 'env', 'ini', 'conf', 'blade.php'
    ];

    /**
     * Verify whether an SVG file contains any embedded scripts, XSS payloads,
     * external entities, or dangerous DOM event attributes.
     */
    public static function isSafeSvg(UploadedFile|string $fileOrPath): bool
    {
        $path = $fileOrPath instanceof UploadedFile ? $fileOrPath->getRealPath() : $fileOrPath;
        if (!file_exists($path)) {
            return false;
        }

        $content = @file_get_contents($path, false, null, 0, 1000000); // 1MB scan limit
        if ($content === false || empty($content)) {
            return false;
        }

        // Must contain valid SVG tag opening
        if (!preg_match('/<svg[\s>]/i', $content)) {
            return false;
        }

        // Patterns for XSS vectors in SVG
        $maliciousPatterns = [
            '/<script\b/i',
            '/<\/script>/i',
            '/javascript\s*:/i',
            '/data\s*:\s*text\/html/i',
            '/vbscript\s*:/i',
            '/onload\s*=/i',
            '/onerror\s*=/i',
            '/onclick\s*=/i',
            '/onmouseover\s*=/i',
            '/onfocus\s*=/i',
            '/xlink:href\s*=\s*["\']\s*javascript:/i',
            '/href\s*=\s*["\']\s*javascript:/i',
            '/<iframe\b/i',
            '/<object\b/i',
            '/<embed\b/i',
            '/<foreignObject\b/i',
            '/<!ENTITY/i',
        ];

        foreach ($maliciousPatterns as $pattern) {
            if (preg_match($pattern, $content)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Validate an uploaded file against an allowed extensions list,
     * verify SVG safety if applicable, and block all dangerous extensions.
     *
     * @return array{safe: bool, error: ?string, extension: string}
     */
    public static function inspectUploadedFile(UploadedFile $file, array $allowedExtensions = []): array
    {
        $rawExt = strtolower($file->getClientOriginalExtension() ?: ($file->extension() ?: 'bin'));
        $mime = strtolower($file->getMimeType() ?: '');

        // 1. Absolute Blocklist Check
        if (in_array($rawExt, self::DANGEROUS_EXTENSIONS, true)) {
            return [
                'safe' => false,
                'error' => 'নিরাপত্তাজনিত কারণে এই ধরনের এক্সিকিউটেবল ফাইল আপলোড করা সম্পূর্ণ নিষিদ্ধ।',
                'extension' => $rawExt,
            ];
        }

        // 2. Allowed Extensions Whitelist Check
        if (!empty($allowedExtensions)) {
            $allowedLower = array_map('strtolower', $allowedExtensions);
            if (!in_array($rawExt, $allowedLower, true)) {
                return [
                    'safe' => false,
                    'error' => 'অনুমোদিত ফাইল ফরম্যাট: ' . strtoupper(implode(', ', $allowedLower)) . '।',
                    'extension' => $rawExt,
                ];
            }
        }

        // 3. Stored XSS Defense on SVG
        if ($rawExt === 'svg' || str_contains($mime, 'svg')) {
            if (!self::isSafeSvg($file)) {
                return [
                    'safe' => false,
                    'error' => 'নিরাপত্তাজনিত কারণে স্ক্রিপ্ট বা ক্ষতিকর কোডযুক্ত SVG ফাইল গ্রহণ করা যাবে না।',
                    'extension' => $rawExt,
                ];
            }
        }

        // 4. Double-extension spoofing check (e.g., shell.php.jpg)
        $clientName = strtolower($file->getClientOriginalName());
        $parts = explode('.', $clientName);
        if (count($parts) > 2) {
            array_pop($parts); // remove last extension
            $innerExt = end($parts);
            if (in_array($innerExt, self::DANGEROUS_EXTENSIONS, true)) {
                return [
                    'safe' => false,
                    'error' => 'সন্দেহজনক ডাবল এক্সটেনশন যুক্ত ফাইল আপলোড নিষিদ্ধ।',
                    'extension' => $rawExt,
                ];
            }
        }

        return [
            'safe' => true,
            'error' => null,
            'extension' => $rawExt,
        ];
    }
}
