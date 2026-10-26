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
     * Display the SMTP, Gmail & Email Template Configuration Dashboard
     */
    public function index()
    {
        $settings = [
            'mail_mailer' => SiteSetting::get('mail_mailer', env('MAIL_MAILER', 'smtp')),
            'mail_host' => SiteSetting::get('mail_host', SiteSetting::get('smtp_host', env('MAIL_HOST', 'smtp.gmail.com'))),
            'mail_port' => SiteSetting::get('mail_port', SiteSetting::get('smtp_port', env('MAIL_PORT', '587'))),
            'mail_username' => SiteSetting::get('mail_username', SiteSetting::get('smtp_username', env('MAIL_USERNAME', 'rouhithmini1@gmail.com'))),
            'mail_password' => SiteSetting::get('mail_password', SiteSetting::get('smtp_password', env('MAIL_PASSWORD', 'ucwttfofmlvjauxk'))),
            'mail_encryption' => SiteSetting::get('mail_encryption', SiteSetting::get('smtp_encryption', env('MAIL_ENCRYPTION', 'tls'))),
            'mail_from_address' => SiteSetting::get('mail_from_address', env('MAIL_FROM_ADDRESS', 'rouhithmini1@gmail.com')),
            'mail_from_name' => SiteSetting::get('mail_from_name', env('MAIL_FROM_NAME', 'Morning-IT')),
            'brevo_api_key' => SiteSetting::get('brevo_api_key', env('BREVO_API_KEY', '')),
            'mail_provider' => SiteSetting::get('mail_provider', 'smtp'),
            'otp_expiry_seconds' => SiteSetting::get('otp_expiry_seconds', 60),

            // Dynamic Email Template Customization Fields
            'otp_email_subject' => SiteSetting::get('otp_email_subject', '🔐 {otp} হলো আপনার {app_name} পাসওয়ার্ড রিসেট OTP কোড (মেয়াদ ১ মিনিট)'),
            'otp_email_heading' => SiteSetting::get('otp_email_heading', 'INSTITUTIONAL SECURITY & VERIFICATION'),
            'otp_email_greeting' => SiteSetting::get('otp_email_greeting', 'আপনার {app_name} অ্যাকাউন্টের পাসওয়ার্ড রিসেট করার জন্য একটি অনুরোধ এসেছে। নিচে আপনার ওয়ান-টাইম পাসওয়ার্ড (OTP) কোডটি প্রদান করা হলো:'),
            'otp_email_security_notice' => SiteSetting::get('otp_email_security_notice', "• এই ওটিপি কোডটি কারো সাথে শেয়ার করবেন না। {app_name} কর্তৃপক্ষ কখনোই আপনার কোড বা পাসওয়ার্ড জানতে চাইবে না。\n• আপনি যদি পাসওয়ার্ড রিসেটের অনুরোধ না করে থাকেন, তবে দ্রুত আমাদের হেল্পলাইনে যোগাযোগ করুন।"),
            'otp_email_footer_contact' => SiteSetting::get('otp_email_footer_contact', 'চাঁপাইনবাবগঞ্জ সদর, রাজশাহী বিভাগ, বাংলাদেশ • হটলাইন: 01707-240307'),
        ];

        return view('admin.mail.index', compact('settings'));
    }

    /**
     * Update SMTP, Gmail & Email Template settings in database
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
            'otp_email_subject' => 'nullable|string|max:255',
            'otp_email_heading' => 'nullable|string|max:255',
            'otp_email_greeting' => 'nullable|string|max:1000',
            'otp_email_security_notice' => 'nullable|string|max:2000',
            'otp_email_footer_contact' => 'nullable|string|max:500',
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

        // Core Mail & SMTP Settings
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

        // Mirror to smtp_* keys for backward compatibility
        SiteSetting::set('smtp_host', $host, 'mail');
        SiteSetting::set('smtp_port', $port, 'mail');
        SiteSetting::set('smtp_username', $username, 'mail');
        SiteSetting::set('smtp_password', $password, 'mail');
        SiteSetting::set('smtp_encryption', $encryption, 'mail');

        // Email Template Customization Fields
        if ($request->has('otp_email_subject')) {
            SiteSetting::set('otp_email_subject', trim($request->otp_email_subject), 'mail');
        }
        if ($request->has('otp_email_heading')) {
            SiteSetting::set('otp_email_heading', trim($request->otp_email_heading), 'mail');
        }
        if ($request->has('otp_email_greeting')) {
            SiteSetting::set('otp_email_greeting', trim($request->otp_email_greeting), 'mail');
        }
        if ($request->has('otp_email_security_notice')) {
            SiteSetting::set('otp_email_security_notice', trim($request->otp_email_security_notice), 'mail');
        }
        if ($request->has('otp_email_footer_contact')) {
            SiteSetting::set('otp_email_footer_contact', trim($request->otp_email_footer_contact), 'mail');
        }

        return back()->with('success', 'মেইল সার্ভার ক্রেডেনশিয়াল ও ইমেইল টেমপ্লেট সফলভাবে ডাটাবেজে সংরক্ষিত হয়েছে! সার্ভারে তাৎক্ষণিকভাবে এই নতুন সেটিংস কার্যকর হয়েছে।');
    }

    /**
     * Send a standard test email to verify SMTP connection
     */
    public function sendTest(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        $testEmail = trim($request->test_email);

        $host = trim($request->input('mail_host', SiteSetting::get('mail_host', env('MAIL_HOST', 'smtp.gmail.com'))));
        $port = (int)$request->input('mail_port', SiteSetting::get('mail_port', env('MAIL_PORT', 587)));
        $username = trim($request->input('mail_username', SiteSetting::get('mail_username', env('MAIL_USERNAME', 'rouhithmini1@gmail.com'))));
        $password = trim($request->input('mail_password', SiteSetting::get('mail_password', env('MAIL_PASSWORD', 'ucwttfofmlvjauxk'))));
        $encryption = $request->input('mail_encryption', SiteSetting::get('mail_encryption', env('MAIL_ENCRYPTION', 'tls')));
        $fromAddress = trim($request->input('mail_from_address', SiteSetting::get('mail_from_address', env('MAIL_FROM_ADDRESS', 'rouhithmini1@gmail.com'))));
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
                        <h1 style="color: #E11D74; margin: 0; font-size: 24px; font-weight: 800;">' . htmlspecialchars($fromName) . '</h1>
                        <p style="color: #64748b; margin: 4px 0 0 0; font-size: 14px;">Institutional Portal & Skill Development</p>
                    </div>
                    <div style="background: #fdf2f8; border-left: 4px solid #E11D74; padding: 16px; border-radius: 6px; margin-bottom: 20px;">
                        <h3 style="color: #9d174d; margin: 0 0 8px 0; font-size: 16px;">🎉 SMTP সংযোগ সফল হয়েছে!</h3>
                        <p style="color: #475569; margin: 0; font-size: 14px; line-height: 1.5;">আপনার অ্যাডমিন প্যানেল ও মেইল সার্ভারের মধ্যে সফলভাবে ইমেইল প্রেরণ সংযোগ স্থাপিত হয়েছে।</p>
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
                        ->subject('✅ Morning-IT: SMTP Test Email (' . now()->format('h:i A') . ')');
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
     * Send a real test OTP email using the exact custom template and active mailer.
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
