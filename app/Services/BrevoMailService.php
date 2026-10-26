<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class BrevoMailService
{
    /**
     * Get active mail configuration values from database or environment.
     */
    public static function getConfig(): array
    {
        $host = SiteSetting::get('mail_host', SiteSetting::get('smtp_host', env('MAIL_HOST', 'smtp.gmail.com')));
        $port = (int)SiteSetting::get('mail_port', SiteSetting::get('smtp_port', env('MAIL_PORT', 587)));
        $username = SiteSetting::get('mail_username', SiteSetting::get('smtp_username', env('MAIL_USERNAME', 'rouhithmini1@gmail.com')));
        $password = SiteSetting::get('mail_password', SiteSetting::get('smtp_password', env('MAIL_PASSWORD', 'ucwttfofmlvjauxk')));
        $encryption = SiteSetting::get('mail_encryption', SiteSetting::get('smtp_encryption', env('MAIL_ENCRYPTION', 'tls')));
        $fromAddress = SiteSetting::get('mail_from_address', env('MAIL_FROM_ADDRESS', 'rouhithmini1@gmail.com'));
        $fromName = SiteSetting::get('mail_from_name', env('MAIL_FROM_NAME', 'Morning-IT'));
        $brevoApiKey = SiteSetting::get('brevo_api_key', env('BREVO_API_KEY', ''));
        $provider = SiteSetting::get('mail_provider', 'smtp'); // 'smtp', 'brevo_api', 'auto'

        return [
            'host' => trim($host ?: 'smtp.gmail.com'),
            'port' => $port ?: 587,
            'username' => trim($username),
            'password' => trim($password),
            'encryption' => ($encryption === 'none' || empty($encryption)) ? null : $encryption,
            'from_address' => trim($fromAddress ?: 'rouhithmini1@gmail.com'),
            'from_name' => trim($fromName ?: 'Morning-IT'),
            'brevo_api_key' => trim($brevoApiKey),
            'provider' => $provider,
        ];
    }

    /**
     * Send email via Brevo REST API, Google SMTP, or Custom SMTP Relay.
     *
     * @return array ['success' => bool, 'message' => string, 'provider' => string]
     */
    public static function sendEmail(string $toEmail, string $toName, string $subject, string $htmlContent): array
    {
        $config = self::getConfig();
        $toEmail = trim($toEmail);
        $toName = trim($toName) ?: 'User';

        // 1. Try Brevo REST API if configured or explicitly selected
        if (!empty($config['brevo_api_key']) && ($config['provider'] === 'brevo_api' || $config['provider'] === 'auto')) {
            try {
                $response = Http::withoutVerifying()->withHeaders([
                    'api-key' => $config['brevo_api_key'],
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])->timeout(10)->post('https://api.brevo.com/v3/smtp/email', [
                    'sender' => [
                        'name' => $config['from_name'],
                        'email' => $config['from_address'],
                    ],
                    'to' => [
                        [
                            'email' => $toEmail,
                            'name' => $toName,
                        ]
                    ],
                    'subject' => $subject,
                    'htmlContent' => $htmlContent,
                ]);

                if ($response->successful()) {
                    return [
                        'success' => true,
                        'message' => 'ইমেইল সফলভাবে প্রেরিত হয়েছে (Brevo REST API)।',
                        'provider' => 'Brevo REST API v3',
                        'message_id' => $response->json('messageId'),
                    ];
                }

                Log::warning('Brevo REST API returned non-200: ' . $response->body());
            } catch (Exception $e) {
                Log::error('Brevo REST API error: ' . $e->getMessage());
                // Fall back to SMTP below
            }
        }

        // 2. High-Speed SMTP (Google Gmail / Brevo SMTP Relay / Hostinger Webmail)
        try {
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.host' => $config['host'],
                'mail.mailers.smtp.port' => $config['port'],
                'mail.mailers.smtp.username' => $config['username'],
                'mail.mailers.smtp.password' => $config['password'],
                'mail.mailers.smtp.encryption' => $config['encryption'],
                'mail.from.address' => $config['from_address'],
                'mail.from.name' => $config['from_name'],
            ]);

            Mail::html($htmlContent, function ($message) use ($toEmail, $toName, $subject, $config) {
                $message->to($toEmail, $toName)
                        ->from($config['from_address'], $config['from_name'])
                        ->subject($subject);
            });

            $providerName = str_contains($config['host'], 'gmail') ? 'Google Gmail SMTP' : (str_contains($config['host'], 'brevo') ? 'Brevo SMTP Relay' : 'Custom SMTP');

            return [
                'success' => true,
                'message' => 'ইমেইল সফলভাবে প্রেরিত হয়েছে (' . $providerName . ')।',
                'provider' => $providerName,
            ];
        } catch (Exception $e) {
            Log::error('SMTP Relay failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'ইমেইল প্রেরণে ত্রুটি: ' . $e->getMessage(),
                'provider' => 'SMTP Relay',
            ];
        }
    }

    /**
     * Send password reset OTP email with dynamic customizable template settings.
     */
    public static function sendOtpEmail(string $email, string $name, string $otp, int $expiresInSeconds = 60): array
    {
        $appName = SiteSetting::get('mail_from_name', env('MAIL_FROM_NAME', 'Morning-IT'));
        $subjectTemplate = SiteSetting::get('otp_email_subject', "🔐 {otp} হলো আপনার {app_name} পাসওয়ার্ড রিসেট OTP কোড (মেয়াদ ১ মিনিট)");
        
        $subject = str_replace(
            ['{otp}', '{app_name}', '{name}', '{expire_seconds}'],
            [$otp, $appName, $name, $expiresInSeconds],
            $subjectTemplate
        );

        $html = self::buildOtpEmailHtml($name, $otp, $expiresInSeconds, $email);

        return self::sendEmail($email, $name, $subject, $html);
    }

    /**
     * Render the responsive HTML email template for Password Reset OTP with dynamic admin customizations.
     */
    public static function buildOtpEmailHtml(string $name, string $otp, int $expiresInSeconds, string $email): string
    {
        $expireSecondsText = "{$expiresInSeconds} সেকেন্ড (" . ceil($expiresInSeconds / 60) . " মিনিট)";
        $appName = SiteSetting::get('mail_from_name', env('MAIL_FROM_NAME', 'Morning-IT'));
        $currentYear = date('Y');
        $maskedEmail = self::maskEmail($email);
        $requestTime = now()->timezone('Asia/Dhaka')->format('d M Y, h:i A');

        // Dynamic Customizable Text Settings from Admin Panel
        $headerBadge = SiteSetting::get('otp_email_heading', 'INSTITUTIONAL SECURITY & VERIFICATION');
        $greetingTemplate = SiteSetting::get('otp_email_greeting', "আপনার <strong>{app_name}</strong> অ্যাকাউন্টের পাসওয়ার্ড রিসেট করার জন্য একটি অনুরোধ এসেছে। নিচে আপনার ওয়ান-টাইম পাসওয়ার্ড (OTP) কোডটি প্রদান করা হলো:");
        $greetingText = str_replace(['{name}', '{app_name}'], [$name, $appName], $greetingTemplate);

        $securityNoticeTemplate = SiteSetting::get('otp_email_security_notice', "• এই ওটিপি কোডটি কারো সাথে শেয়ার করবেন না। {app_name} কর্তৃপক্ষ কখনোই আপনার কোড বা পাসওয়ার্ড জানতে চাইবে না。<br>• আপনি যদি পাসওয়ার্ড রিসেটের অনুরোধ না করে থাকেন, তবে দ্রুত আমাদের হেল্পলাইনে যোগাযোগ করুন।");
        $securityNotice = nl2br(str_replace('{app_name}', $appName, $securityNoticeTemplate));

        $footerContact = SiteSetting::get('otp_email_footer_contact', 'চাঁপাইনবাবগঞ্জ সদর, রাজশাহী বিভাগ, বাংলাদেশ • হটলাইন: 01707-240307');

        return <<<HTML
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>পাসওয়ার্ড রিসেট ওটিপি — {$appName}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #0A1128; font-family: -apple-system, BlinkMacSystemFont, 'Hind Siliguri', 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased; color: #1e293b;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #0A1128; padding: 40px 15px;">
        <tr>
            <td align="center">
                
                <!-- Main Container -->
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 560px; background-color: #ffffff; border-radius: 24px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4); border: 1px solid rgba(255, 255, 255, 0.1);">
                    
                    <!-- Top Gradient Brand Bar -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #0A1128 0%, #1e1b4b 50%, #0A1128 100%); padding: 36px 30px; text-align: center; border-bottom: 3px solid #E11D74;">
                            <div style="display: inline-block; padding: 10px 22px; background: rgba(255, 255, 255, 0.08); border-radius: 50px; border: 1px solid rgba(255, 255, 255, 0.15); margin-bottom: 12px;">
                                <span style="font-size: 22px; font-weight: 900; color: #ffffff; letter-spacing: 1px; font-family: 'Outfit', Arial, sans-serif;">
                                    {$appName}
                                </span>
                            </div>
                            <p style="margin: 0; color: #f472b6; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px;">
                                {$headerBadge}
                            </p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 40px 32px 30px 32px;">
                            
                            <!-- Greeting -->
                            <h2 style="margin: 0 0 12px 0; color: #0f172a; font-size: 20px; font-weight: 800; line-height: 1.3;">
                                প্রিয় {$name},
                            </h2>

                            <p style="margin: 0 0 24px 0; color: #475569; font-size: 14px; line-height: 1.7;">
                                {$greetingText}
                            </p>

                            <!-- GIANT 6-DIGIT OTP BOX -->
                            <div style="background: linear-gradient(135deg, #fdf2f8 0%, #fce7f3 100%); border: 2px dashed #E11D74; border-radius: 20px; padding: 24px 20px; text-align: center; margin: 28px 0;">
                                <span style="display: block; font-size: 11px; font-weight: 800; color: #be185d; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 8px;">
                                    আপনার ওয়ান-টাইম ওটিপি কোড (OTP Code)
                                </span>
                                
                                <div style="font-size: 40px; font-weight: 900; letter-spacing: 10px; color: #E11D74; font-family: 'Courier New', Courier, monospace; line-height: 1; padding: 6px 0;">
                                    {$otp}
                                </div>
                            </div>

                            <!-- 1 MINUTE URGENT EXPIRY BADGE -->
                            <div style="background: #fff1f2; border: 1px solid #fecdd3; border-radius: 14px; padding: 14px 18px; margin: 24px 0; display: table; width: 100%; box-sizing: border-box;">
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                    <tr>
                                        <td width="28" valign="top" style="font-size: 18px; line-height: 1;">
                                            ⏰
                                        </td>
                                        <td style="font-size: 13px; line-height: 1.5; color: #9f1239; font-weight: 700;">
                                            মেয়াদের সতর্কতা: এই ওটিপি কোডটি শুধুমাত্র আগামী <u>{$expireSecondsText}</u> পর্যন্ত সক্রিয় থাকবে। ১ মিনিট অতিবাহিত হলে সার্ভারে কোডটি অচল হয়ে যাবে।
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <!-- Security Checklist -->
                            <div style="background: #f8fafc; border-radius: 14px; padding: 16px 20px; margin: 24px 0; border: 1px solid #e2e8f0; font-size: 12px; line-height: 1.6; color: #64748b;">
                                <strong style="color: #334155; display: block; margin-bottom: 4px;">🛡️ নিরাপত্তা সতর্কতা (Security Guidelines):</strong>
                                {$securityNotice}
                            </div>

                            <!-- Request Details -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="font-size: 11px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 16px;">
                                <tr>
                                    <td>রিকোয়েস্ট টাইম: {$requestTime}</td>
                                    <td align="right">অ্যাকাউন্ট: {$maskedEmail}</td>
                                </tr>
                            </table>

                        </td>
                    </tr>

                    <!-- Institutional Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 24px 30px; text-align: center; border-top: 1px solid #e2e8f0;">
                            <p style="margin: 0 0 6px 0; font-size: 12px; font-weight: 800; color: #334155;">
                                {$appName} Institutional Portal
                            </p>
                            <p style="margin: 0 0 10px 0; font-size: 11px; color: #64748b; line-height: 1.5;">
                                {$footerContact}
                            </p>
                            <p style="margin: 0; font-size: 10px; color: #94a3b8;">
                                © {$currentYear} {$appName} (mitlance.org). All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>
</body>
</html>
HTML;
    }

    /**
     * Helper to mask email address for security display (e.g. j***n@gmail.com).
     */
    public static function maskEmail(string $email): string
    {
        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return $email;
        }

        $name = $parts[0];
        $domain = $parts[1];

        if (strlen($name) <= 2) {
            $maskedName = substr($name, 0, 1) . '*';
        } else {
            $maskedName = substr($name, 0, 1) . str_repeat('*', min(4, strlen($name) - 2)) . substr($name, -1);
        }

        return $maskedName . '@' . $domain;
    }
}
