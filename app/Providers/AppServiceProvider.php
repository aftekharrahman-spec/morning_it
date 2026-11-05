<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\LiveClass;
use App\Models\Notice;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Services\PushNotificationSender::class,
            \App\Services\MinishlinkPushNotificationSender::class,
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Enforce HTTPS scheme in production or when served behind SSL reverse proxies / Cloudflare
        if ($this->app->environment('production') || request()->isSecure() || request()->header('X-Forwarded-Proto') === 'https') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Dynamically override Mail configuration from SiteSetting if available
        try {
            if (Schema::hasTable('site_settings')) {
                $mailMailer = \App\Models\SiteSetting::get('mail_mailer', env('MAIL_MAILER', 'smtp'));
                $mailHost = \App\Models\SiteSetting::get('mail_host', env('MAIL_HOST', 'smtp.gmail.com'));
                $mailPort = \App\Models\SiteSetting::get('mail_port', env('MAIL_PORT', 587));
                $mailUsername = \App\Models\SiteSetting::get('mail_username', env('MAIL_USERNAME', 'rouhithmini1@gmail.com'));
                $mailPassword = \App\Models\SiteSetting::get('mail_password', env('MAIL_PASSWORD', 'ucwttfofmlvjauxk'));
                $mailEncryption = \App\Models\SiteSetting::get('mail_encryption', env('MAIL_ENCRYPTION', 'tls'));
                $mailFromAddress = \App\Models\SiteSetting::get('mail_from_address', env('MAIL_FROM_ADDRESS', 'rouhithmini1@gmail.com'));
                $mailFromName = \App\Models\SiteSetting::get('mail_from_name', env('MAIL_FROM_NAME', 'Morning-IT'));

                if ($mailHost) {
                    config([
                        'mail.default' => $mailMailer ?: 'smtp',
                        'mail.mailers.smtp.host' => $mailHost,
                        'mail.mailers.smtp.port' => (int)($mailPort ?: 587),
                        'mail.mailers.smtp.username' => $mailUsername,
                        'mail.mailers.smtp.password' => $mailPassword,
                        'mail.mailers.smtp.encryption' => ($mailEncryption === 'none' || $mailEncryption === 'null' || empty($mailEncryption)) ? null : $mailEncryption,
                        'mail.from.address' => $mailFromAddress ?: ($mailUsername ?: 'support@mitlance.org'),
                        'mail.from.name' => $mailFromName ?: 'Morning-IT',
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // Ignore during migrations or CLI setup
        }

        // Share global current active live class and latest notice with views if database is ready
        View::composer('*', function ($view) {
            try {
                if (Schema::hasTable('live_classes')) {
                    $activeLiveClass = LiveClass::where('is_live', true)
                        ->orWhere(function ($q) {
                            $q->where('start_at', '<=', now())
                              ->where('end_at', '>=', now());
                        })
                        ->orderBy('start_at', 'asc')
                        ->first();

                    $upcomingLiveClass = LiveClass::where('start_at', '>', now())
                        ->orderBy('start_at', 'asc')
                        ->first();

                    $view->with('globalActiveLiveClass', $activeLiveClass ?? $upcomingLiveClass);
                }

                if (Schema::hasTable('notices')) {
                    $latestPinnedNotice = Notice::where('is_pinned', true)
                        ->latest()
                        ->first() ?? Notice::latest()->first();

                    $view->with('globalLatestNotice', $latestPinnedNotice);
                }
            } catch (\Throwable $e) {
                // Ignore during migrations or before db setup
            }
        });
    }
}
