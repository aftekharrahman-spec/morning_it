<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\LiveVisitor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuditLoggerService
{
    /**
     * Log Authentication & Security Events (Logins, Logouts, Password Resets).
     */
    public static function logAuth(string $action, ?User $user, Request $request, string $status = 'success', ?string $description = null, array $metadata = []): ?AuditLog
    {
        try {
            $ip = $request->ip();
            $ua = $request->userAgent() ?? '';
            $parsed = self::parseUserAgent($ua);
            $location = self::detectLocation($request, $ip);

            $userName = $user ? $user->name : ($request->input('email') ?? 'Guest');
            $userEmail = $user ? $user->email : $request->input('email');
            $userRole = $user ? $user->role : 'guest';

            $eventType = match ($action) {
                'login' => 'auth.login',
                'login_failed', 'login_blocked' => 'auth.failed',
                'logout' => 'auth.logout',
                'password_reset', 'password_reset_request' => 'auth.password_reset',
                default => 'auth.action',
            };

            return AuditLog::create([
                'user_id' => $user?->id,
                'user_name' => $userName,
                'user_email' => $userEmail,
                'user_role' => $userRole,
                'event_type' => $eventType,
                'action' => ucfirst(str_replace('_', ' ', $action)),
                'description' => $description ?: ucfirst(str_replace('_', ' ', $action)) . ' attempt',
                'ip_address' => $ip,
                'location' => $location,
                'device' => $parsed['device'],
                'browser' => $parsed['browser'],
                'platform' => $parsed['platform'],
                'user_agent' => Str::limit($ua, 500),
                'url' => $request->fullUrl(),
                'status' => $status,
                'metadata' => $metadata,
            ]);
        } catch (\Throwable $e) {
            // Fail silently to never break authentication flow
            report($e);
            return null;
        }
    }

    /**
     * Log General System Activity (e.g. Gig updated, Training page updated, Invoices).
     */
    public static function logSystem(string $action, ?User $user, Request $request, string $status = 'info', ?string $description = null, array $metadata = []): ?AuditLog
    {
        try {
            $ip = $request->ip();
            $ua = $request->userAgent() ?? '';
            $parsed = self::parseUserAgent($ua);
            $location = self::detectLocation($request, $ip);

            return AuditLog::create([
                'user_id' => $user?->id,
                'user_name' => $user?->name ?? 'System',
                'user_email' => $user?->email,
                'user_role' => $user?->role ?? 'system',
                'event_type' => 'system.action',
                'action' => ucfirst(str_replace('_', ' ', $action)),
                'description' => $description,
                'ip_address' => $ip,
                'location' => $location,
                'device' => $parsed['device'],
                'browser' => $parsed['browser'],
                'platform' => $parsed['platform'],
                'user_agent' => Str::limit($ua, 500),
                'url' => $request->fullUrl(),
                'status' => $status,
                'metadata' => $metadata,
            ]);
        } catch (\Throwable $e) {
            report($e);
            return null;
        }
    }

    /**
     * Record or update live visitor activity in real time.
     */
    public static function recordLiveVisit(Request $request): void
    {
        try {
            // Exclude static assets & webhook endpoints
            $path = ltrim($request->path(), '/');
            if (
                preg_match('/\.(css|js|jpg|jpeg|png|gif|svg|webp|ico|woff|woff2|ttf|eot|mp4|webm)$/i', $path) ||
                str_starts_with($path, 'api/') ||
                str_starts_with($path, 'storage/') ||
                str_starts_with($path, 'livewire/') ||
                str_starts_with($path, '_debugbar')
            ) {
                return;
            }

            // Exclude common search engine crawlers/bots from live human visitor count
            $ua = $request->userAgent() ?? '';
            if (preg_match('/(Googlebot|bingbot|Baiduspider|YandexBot|AhrefsBot|SemrushBot|DotBot|MJ12bot)/i', $ua)) {
                return;
            }

            $sessionId = $request->hasSession() ? $request->session()->getId() : md5($request->ip() . $ua);
            if (!$sessionId) {
                $sessionId = md5($request->ip());
            }

            $user = Auth::user();
            $ip = $request->ip();
            $parsed = self::parseUserAgent($ua);
            $location = self::detectLocation($request, $ip);
            $pageTitle = self::guessPageTitle($request);
            $referrer = Str::limit($request->header('referer'), 450);

            $visitor = LiveVisitor::where('session_id', $sessionId)
                ->where('last_activity_at', '>=', now()->subHours(2))
                ->first();

            if ($visitor) {
                $visitor->url = Str::limit($request->fullUrl(), 490);
                $visitor->page_title = $pageTitle;
                if ($referrer && empty($visitor->referrer)) {
                    $visitor->referrer = $referrer;
                }
                if ($user) {
                    $visitor->user_id = $user->id;
                    $visitor->user_name = $user->name;
                    $visitor->user_email = $user->email;
                    $visitor->user_role = $user->role;
                }
                $visitor->hits_count = $visitor->hits_count + 1;
                $visitor->last_activity_at = now();
                $visitor->save();
            } else {
                LiveVisitor::create([
                    'session_id' => $sessionId,
                    'user_id' => $user?->id,
                    'user_name' => $user?->name,
                    'user_email' => $user?->email,
                    'user_role' => $user?->role ?? 'guest',
                    'ip_address' => $ip,
                    'url' => Str::limit($request->fullUrl(), 490),
                    'page_title' => $pageTitle,
                    'referrer' => $referrer,
                    'device' => $parsed['device'],
                    'browser' => $parsed['browser'],
                    'platform' => $parsed['platform'],
                    'location' => $location,
                    'hits_count' => 1,
                    'first_seen_at' => now(),
                    'last_activity_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /**
     * Fast, lightweight User-Agent Parser (Device, Browser, Platform).
     */
    public static function parseUserAgent(string $ua): array
    {
        $device = 'Desktop';
        if (preg_match('/(tablet|ipad|playbook|silk)|(android(?!.*mobi))/i', $ua)) {
            $device = 'Tablet';
        } elseif (preg_match('/Mobile|Android|iP(hone|od)|IEMobile|BlackBerry|Kindle|NetFront|Silk-Accelerated/i', $ua)) {
            $device = 'Mobile';
        }

        // Platform / OS
        $platform = 'Unknown OS';
        if (preg_match('/windows|win32/i', $ua)) {
            $platform = 'Windows';
        } elseif (preg_match('/macintosh|mac os x/i', $ua)) {
            $platform = 'macOS';
        } elseif (preg_match('/iphone|ipad|ipod/i', $ua)) {
            $platform = 'iOS';
        } elseif (preg_match('/android/i', $ua)) {
            $platform = 'Android';
        } elseif (preg_match('/linux/i', $ua)) {
            $platform = 'Linux';
        }

        // Browser
        $browser = 'Other';
        if (preg_match('/edg/i', $ua)) {
            $browser = 'Edge';
        } elseif (preg_match('/chrome|crios/i', $ua) && !preg_match('/opr|opera/i', $ua)) {
            $browser = 'Chrome';
        } elseif (preg_match('/firefox|fxios/i', $ua)) {
            $browser = 'Firefox';
        } elseif (preg_match('/safari/i', $ua) && !preg_match('/chrome|crios/i', $ua)) {
            $browser = 'Safari';
        } elseif (preg_match('/opr|opera/i', $ua)) {
            $browser = 'Opera';
        } elseif (preg_match('/samsungbrowser/i', $ua)) {
            $browser = 'Samsung';
        }

        return [
            'device' => $device,
            'platform' => $platform,
            'browser' => $browser,
        ];
    }

    /**
     * Detect country/location from headers or IP.
     */
    public static function detectLocation(Request $request, ?string $ip): string
    {
        // 1. Check Cloudflare Country Header
        $cfCountry = $request->header('CF-IPCountry');
        if ($cfCountry && strlen($cfCountry) === 2) {
            return match (strtoupper($cfCountry)) {
                'BD' => 'Bangladesh (BD)',
                'US' => 'United States (US)',
                'GB' => 'United Kingdom (UK)',
                'IN' => 'India (IN)',
                'CA' => 'Canada (CA)',
                'AE' => 'UAE (AE)',
                'SA' => 'Saudi Arabia (SA)',
                'MY' => 'Malaysia (MY)',
                default => strtoupper($cfCountry),
            };
        }

        // 2. Check Localhost / Private IPs
        if (!$ip || in_array($ip, ['127.0.0.1', '::1'])) {
            return 'Localhost / Dev';
        }
        if (preg_match('/^(10\.|192\.168\.|172\.(1[6-9]|2[0-9]|3[0-1])\.)/', $ip)) {
            return 'Private LAN';
        }

        return 'Bangladesh (ISP)';
    }

    /**
     * Generate user-friendly page title from URL/Route.
     */
    public static function guessPageTitle(Request $request): string
    {
        $path = trim($request->path(), '/');
        if ($path === '' || $path === '/') {
            return 'Home Page (মূল পাতা)';
        }

        return match (true) {
            $path === 'training' => 'Professional Training Page',
            $path === 'services' => 'Agency Services Catalog',
            $path === 'courses' => 'Course Catalog',
            str_starts_with($path, 'courses/') => 'Course Detail View',
            $path === 'about-us' || $path === 'about' => 'About Us Page',
            $path === 'contact' => 'Contact Page',
            $path === 'micro-job-panel' => 'Micro-Job Task Panel',
            $path === 'seminars' => 'Live Seminars Hub',
            str_starts_with($path, 'admin/agency-services') => 'Admin: Agency Services',
            str_starts_with($path, 'admin/training-page') => 'Admin: Training Page Manager',
            str_starts_with($path, 'admin/logs') => 'Admin: Logs & Security Monitor',
            str_starts_with($path, 'admin/') => 'Admin Panel Dashboard',
            str_starts_with($path, 'student/') => 'Student Portal Dashboard',
            str_starts_with($path, 'instructor/') => 'Instructor Portal Dashboard',
            $path === 'login' => 'User Login Portal',
            $path === 'register' => 'Student Registration',
            default => '/' . Str::limit($path, 40),
        };
    }
}
