<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use App\Services\BrevoMailService;
use Illuminate\Support\Facades\Mail;
use Exception;

class AdminMailController extends Controller
{
    /**
     * Display the SMTP & Brevo Mail configuration dashboard
     */
    public function index()
    {
        $settings = [
            'mail_mailer' => SiteSetting::get('mail_mailer', env('MAIL_MAILER', 'smtp')),
            'mail_host' => SiteSetting::get('mail_host', SiteSetting::get('smtp_host', env('MAIL_HOST', 'smtp-relay.brevo.com'))),
            'mail_port' => SiteSetting::get('mail_port', SiteSetting::get('smtp_port', env('MAIL_PORT', '587'))),
            'mail_username' => SiteSetting::get('mail_username', SiteSetting::get('smtp_username', env('MAIL_USERNAME', 'b75ed7001@smtp-brevo.com'))),
            'mail_password' => SiteSetting::get('mail_password', SiteSetting::get('smtp_password', env('MAIL_PASSWORD', 'bskDbwdDmMw8avw'))),
            'mail_encryption' => SiteSetting::get('mail_encryption', SiteSetting::get('smtp_encryption', env('MAIL_ENCRYPTION', 'tls'))),
            'mail_from_address' => SiteSetting::get('mail_from_address', env('MAIL_FROM_ADDRESS', 'b75ed7001@smtp-brevo.com')),
            'mail_from_name' => SiteSetting::get('mail_from_name', env('MAIL_FROM_NAME', 'Morning-IT')),
            'brevo_api_key' => SiteSetting::get('brevo_api_key', env('BREVO_API_KEY', '')),
            'mail_provider' => SiteSetting::get('mail_provider', 'smtp'),
            'otp_expiry_seconds' => SiteSetting::get('otp_expiry_seconds', 60),
        ];

        return view('admin.mail.index', compact('settings'));
    }

    /**
     * Update SMTP, Brevo & Email settings in site_settings
     */
    public function update(Request $request)
    {
        $request->validate([
            'mail_mailer' => 'required|string|in:smtp,sendmail,log',
            'mail_host' => 'required|string',
            'mail_port' => 'required|numeric',
            'mail_username' => 'nullable|string',
            'mail_password' => 'nullable|string',
            'mail_encryption' => 'required|string|in:tls,ssl,none',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required|string|max:100',
            'brevo_api_key' => 'nullable|string',
            'mail_provider' => 'nullable|string|in:smtp,brevo_api,auto',
            'otp_expiry_seconds' => 'nullable|integer|min:30|max:300',
        ]);

        $host = trim($request->mail_host);
        $port = trim($request->mail_port);
        $username = trim($request->mail_username ?? '');
        $password = trim($request->mail_password ?? '');
        $encryption = $request->mail_encryption;
        $fromAddress = trim($request->mail_from_address);
        $fromName = trim($request->mail_from_name);
        $brevoApiKey = trim($request->brevo_api_key ?? '');
        $provider = $request->input('mail_provider', 'smtp');
        $otpExpiry = (int)$request->input('otp_expiry_seconds', 60);

        // Save mail_* keys
        SiteSetting::set('mail_mailer', $request->mail_mailer, 'mail');
        SiteSetting::set('mail_host', $host, 'mail');
        SiteSetting::set('mail_port', $port, 'mail');
        SiteSetting::set('mail_username', $username, 'mail');
        SiteSetting::set('mail_password', $password, 'mail');
        SiteSetting::set('mail_encryption', $encryption, 'mail');
        SiteSetting::set('mail_from_address', $fromAddress, 'mail');
        SiteSetting::set('mail_from_name', $fromName, 'mail');
        SiteSetting::set('brevo_api_key', $brevoApiKey, 'mail');
        SiteSetting::set('mail_provider', $provider, 'mail');
        SiteSetting::set('otp_expiry_seconds', $otpExpiry, 'mail');

        // Mirror to smtp_* keys for legacy backward compatibility
        SiteSetting::set('smtp_host', $host, 'mail');
        SiteSetting::set('smtp_port', $port, 'mail');
        SiteSetting::set('smtp_username', $username, 'mail');
        SiteSetting::set('smtp_password', $password, 'mail');
        SiteSetting::set('smtp_encryption', $encryption, 'mail');

        return back()->with('success', 'SMTP ও Brevo ইমেইল কনফিগারেশন সফলভাবে ডাটাবেজে সংরক্ষিত হয়েছে! সার্ভারে এই নতুন সেটিংস কার্যকর করা হয়েছে।');
    }

    /**
     * Send a test email to verify SMTP connection
     */
    public function sendTest(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        $testEmail = trim($request->test_email);

        // Dynamically configure mail from latest inputs or database
        $host = trim($request->input('mail_host', SiteSetting::get('mail_host', env('MAIL_HOST', 'smtp-relay.brevo.com'))));
        $port = (int)$request->input('mail_port', SiteSetting::get('mail_port', env('MAIL_PORT', 587)));
        $username = trim($request->input('mail_username', SiteSetting::get('mail_username', env('MAIL_USERNAME', 'b75ed7001@smtp-brevo.com'))));
        $password = trim($request->input('mail_password', SiteSetting::get('mail_password', env('MAIL_PASSWORD', 'bskDbwdDmMw8avw'))));
        $encryption = $request->input('mail_encryption', SiteSetting::get('mail_encryption', env('MAIL_ENCRYPTION', 'tls')));
        $fromAddress = trim($request->input('mail_from_address', SiteSetting::get('mail_from_address', env('MAIL_FROM_ADDRESS', 'b75ed7001@smtp-brevo.com'))));
        $fromName = trim($request->input('mail_from_name', SiteSetting::get('mail_from_name', env('MAIL_FROM_NAME', 'Morning-IT'))));

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => $host,
            'mail.mailers.smtp.port' => $port,
            'mail.mailers.smtp.username' => $username,
            'mail.mailers.smtp.password' => $password,
            'mail.mailers.smtp.encryption' => ($encryption === 'none' || empty($encryption)) ? null : $encryption,
            'mail.from.address' => $fromAddress ?: $username,
            'mail.from.name' => $fromName ?: 'Morning-IT',
        ]);

        try {
            Mail::html('
                <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 24px; border: 1px solid #e2e8f0; border-radius: 12px; background: #ffffff;">
                    <div style="text-align: center; margin-bottom: 20px;">
                        <h1 style="color: #E11D74; margin: 0; font-size: 24px; font-weight: 800;">Morning-IT</h1>
                        <p style="color: #64748b; margin: 4px 0 0 0; font-size: 14px;">Institutional Portal & Skill Development</p>
                    </div>
                    <div style="background: #fdf2f8; border-left: 4px solid #E11D74; padding: 16px; border-radius: 6px; margin-bottom: 20px;">
                        <h3 style="color: #9d174d; margin: 0 0 8px 0; font-size: 16px;">🎉 Brevo SMTP সংযোগ সফল হয়েছে!</h3>
                        <p style="color: #475569; margin: 0; font-size: 14px; line-height: 1.5;">আপনার অ্যাডমিন প্যানেল ও Brevo SMTP সার্ভারের মধ্যে সফলভাবে ইমেইল প্রেরণ সংযোগ স্থাপিত হয়েছে।</p>
                    </div>
                    <table style="width: 100%; border-collapse: collapse; font-size: 13px; color: #334155; margin-bottom: 20px;">
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 8px 0; font-weight: bold;">SMTP Host:</td>
                            <td style="padding: 8px 0; text-align: right;">' . htmlspecialchars($host) . '</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 8px 0; font-weight: bold;">Port / Encryption:</td>
                            <td style="padding: 8px 0; text-align: right;">' . $port . ' (' . strtoupper($encryption) . ')</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 8px 0; font-weight: bold;">Sender Email:</td>
                            <td style="padding: 8px 0; text-align: right;">' . htmlspecialchars($fromAddress) . '</td>
                        </tr>
                        <tr>
                            <td style="padding: 8px 0; font-weight: bold;">Test Time:</td>
                            <td style="padding: 8px 0; text-align: right;">' . now()->format('d M Y, h:i A') . '</td>
                        </tr>
                    </table>
                    <div style="text-align: center; color: #94a3b8; font-size: 12px; border-top: 1px solid #f1f5f9; padding-top: 16px;">
                        &copy; ' . date('Y') . ' Morning-IT (mitlance.org). All rights reserved.
                    </div>
                </div>
            ', function ($message) use ($testEmail, $fromAddress, $fromName) {
                $message->to($testEmail)
                        ->from($fromAddress, $fromName)
                        ->subject('✅ Morning-IT: Brevo SMTP Test Email (' . now()->format('h:i A') . ')');
            });

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "টেস্ট ইমেইল সফলভাবে পাঠানো হয়েছে: {$testEmail}"
                ]);
            }

            return back()->with('success', "টেস্ট ইমেইল সফলভাবে {$testEmail} ঠিকানায় পাঠানো হয়েছে!");
        } catch (Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'ইমেইল পাঠাতে ত্রুটি হয়েছে: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'ইমেইল পাঠাতে ব্যর্থ: ' . $e->getMessage());
        }
    }

    /**
     * Send a real test OTP email using the exact template and Brevo service.
     */
    public function sendTestOtp(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        $testEmail = trim($request->test_email);
        $sampleOtp = sprintf('%06d', random_int(100000, 999999));

        $result = BrevoMailService::sendOtpEmail($testEmail, 'Admin Preview', $sampleOtp, 60);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => $result['success'],
                'message' => $result['success']
                    ? "সফল! ৬-সংখ্যার প্রিভিউ ওটিপি ({$sampleOtp}) ইমেইল {$testEmail} এ পাঠানো হয়েছে [প্রোভাইডার: {$result['provider']}]।"
                    : "ওটিপি ইমেইল পাঠাতে ত্রুটি: " . $result['message'],
                'otp' => $sampleOtp,
                'provider' => $result['provider'] ?? 'Unknown',
            ], $result['success'] ? 200 : 500);
        }

        if ($result['success']) {
            return back()->with('success', "সফল! প্রিভিউ ওটিপি ({$sampleOtp}) ইমেইল {$testEmail} ঠিকানায় পাঠানো হয়েছে।");
        }

        return back()->with('error', "ওটিপি পাঠাতে ব্যর্থ: " . $result['message']);
    }
}
