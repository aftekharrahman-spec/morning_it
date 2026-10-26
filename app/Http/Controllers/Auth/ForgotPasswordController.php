<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Models\PasswordResetOtp;
use App\Services\BrevoMailService;
use Exception;

class ForgotPasswordController extends Controller
{
    /**
     * Display the form to request a password reset OTP.
     */
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Generate secure 6-digit OTP and send via Brevo with strict 1-minute expiration.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'আপনার ইমেইল এড্রেস প্রদান করুন।',
            'email.email' => 'একটি সঠিক ইমেইল এড্রেস প্রদান করুন।',
        ]);

        $email = trim(strtolower($request->email));
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'এই ইমেইল এড্রেস দিয়ে কোনো অ্যাকাউন্ট পাওয়া যায়নি।'])->withInput();
        }

        // Anti-spam flood protection: minimum 15 seconds between new requests
        $recentOtp = PasswordResetOtp::where('email', $email)
            ->where('created_at', '>', Carbon::now()->subSeconds(15))
            ->first();

        if ($recentOtp) {
            $wait = 15 - Carbon::now()->diffInSeconds($recentOtp->created_at);
            return back()->withErrors([
                'email' => "অনুগ্রহ করে আরও {$wait} সেকেন্ড অপেক্ষা করে পুনরায় চেষ্টা করুন।"
            ])->withInput();
        }

        // Invalidate any previous unverified OTPs for this email
        PasswordResetOtp::where('email', $email)->where('is_verified', false)->delete();

        // Generate cryptographically secure 6-digit OTP
        $otp = sprintf('%06d', random_int(100000, 999999));

        // Strict 1 minute (60 seconds) validity on server
        $expiresAt = Carbon::now()->addSeconds(60);

        PasswordResetOtp::create([
            'email' => $email,
            'otp' => $otp,
            'token' => null,
            'attempts' => 0,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string)$request->userAgent(), 0, 255),
            'is_verified' => false,
            'expires_at' => $expiresAt,
        ]);

        // Dispatch email via Brevo
        $sendResult = BrevoMailService::sendOtpEmail($email, $user->name, $otp, 60);

        if (!$sendResult['success']) {
            return back()->withErrors([
                'email' => 'ইমেইল পাঠাতে সমস্যা হচ্ছে (' . $sendResult['message'] . ')। অ্যাডমিন প্যানেল থেকে SMTP বা Brevo কনফিগারেশন যাচাই করুন।'
            ])->withInput();
        }

        session(['password_reset_email' => $email]);

        return redirect()->route('password.otp.verify', ['email' => $email])
            ->with('status', 'আপনার ইমেইলে (' . BrevoMailService::maskEmail($email) . ') একটি ৬-সংখ্যার OTP কোড পাঠানো হয়েছে। কোডটির মেয়াদ মাত্র ১ মিনিট (৬০ সেকেন্ড)।');
    }

    /**
     * Show the OTP verification form with a live 60-second countdown.
     */
    public function showVerifyForm(Request $request)
    {
        $email = trim(strtolower($request->query('email') ?? session('password_reset_email') ?? ''));

        if (empty($email)) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'পাসওয়ার্ড রিসেট করতে প্রথমে আপনার ইমেইল এড্রেস লিখুন।']);
        }

        $otpRecord = PasswordResetOtp::where('email', $email)
            ->where('is_verified', false)
            ->latest('id')
            ->first();

        if (!$otpRecord) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'কোনো সক্রিয় ওটিপি পাওয়া যায়নি। অনুগ্রহ করে নতুন করে ওটিপি রিকোয়েস্ট করুন।']);
        }

        $remainingSeconds = $otpRecord->remaining_seconds;
        $isExpired = $otpRecord->isExpired();
        $maskedEmail = BrevoMailService::maskEmail($email);

        return view('auth.verify-otp', compact('email', 'maskedEmail', 'remainingSeconds', 'isExpired'));
    }

    /**
     * Verify the entered 6-digit OTP code with strict rate-limiting and timing check.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string|size:6',
        ], [
            'email.required' => 'ইমেইল এড্রেস প্রয়োজন।',
            'otp.required' => '৬-সংখ্যার ওটিপি কোডটি প্রদান করুন।',
            'otp.size' => 'ওটিপি কোডটি অবশ্যই ৬ সংখ্যার হতে হবে।',
        ]);

        $email = trim(strtolower($request->email));
        $otpInput = trim($request->otp);

        $otpRecord = PasswordResetOtp::where('email', $email)
            ->where('is_verified', false)
            ->latest('id')
            ->first();

        if (!$otpRecord) {
            return back()->withErrors([
                'otp' => 'কোনো সক্রিয় ওটিপি কোড পাওয়া যায়নি। অনুগ্রহ করে নতুন করে ওটিপি চেয়ে নিন।'
            ])->withInput();
        }

        // Brute force protection: max 3 attempts
        if ($otpRecord->attempts >= 3) {
            $otpRecord->delete();
            return back()->withErrors([
                'otp' => 'অতিরিক্ত ৩ বার ভুল ওটিপি দেওয়ার কারণে কোডটি বাতিল করা হয়েছে। নতুন ওটিপি কোড পাঠান।'
            ])->withInput();
        }

        // Strict 1-minute expiration check on server
        if ($otpRecord->isExpired()) {
            $otpRecord->delete();
            return back()->withErrors([
                'otp' => 'আপনার ওটিপি কোডটির মেয়াদ (১ মিনিট) শেষ হয়ে গেছে! অনুগ্রহ করে নিচের "নতুন ওটিপি পাঠান" বাটনে ক্লিক করুন।'
            ])->withInput();
        }

        // Constant-time secure comparison to prevent timing attacks
        if (!hash_equals((string)$otpRecord->otp, (string)$otpInput)) {
            $otpRecord->increment('attempts');
            $remainingTries = 3 - $otpRecord->attempts;

            if ($remainingTries <= 0) {
                $otpRecord->delete();
                return back()->withErrors([
                    'otp' => 'ভুল ওটিপি কোড! সর্বোচ্চ ৩ বার ভুল করায় কোডটি বাতিল করা হয়েছে। অনুগ্রহ করে পুনরায় ওটিপি রিকোয়েস্ট করুন।'
                ])->withInput();
            }

            return back()->withErrors([
                'otp' => "প্রদত্ত ওটিপি কোডটি ভুল! আর {$remainingTries} বার চেষ্টা করার সুযোগ আছে।"
            ])->withInput();
        }

        // OTP is verified successfully!
        // Issue a single-use 64-char token with 10 minutes window for the password form
        $token = Str::random(64);

        $otpRecord->update([
            'token' => $token,
            'is_verified' => true,
            'verified_at' => Carbon::now(),
            'expires_at' => Carbon::now()->addMinutes(10),
        ]);

        // Keep fallback sync with password_reset_tokens table
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => $token,
                'created_at' => Carbon::now(),
            ]
        );

        return redirect()->route('password.reset', ['token' => $token, 'email' => $email])
            ->with('status', 'ওটিপি কোড সফলভাবে যাচাই করা হয়েছে! এবার আপনার অ্যাকাউন্টের জন্য নতুন পাসওয়ার্ড নির্ধারণ করুন।');
    }

    /**
     * Resend a fresh 6-digit OTP code (strictly 1-minute valid).
     */
    public function resendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = trim(strtolower($request->email));
        $user = User::where('email', $email)->first();

        if (!$user) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'ব্যবহারকারী পাওয়া যায়নি।'], 404);
            }
            return redirect()->route('password.request')->withErrors(['email' => 'ব্যবহারকারী পাওয়া যায়নি।']);
        }

        // Anti-spam cooldown: only allow resend if previous OTP is expired OR at least 25 seconds elapsed
        $latest = PasswordResetOtp::where('email', $email)->latest('id')->first();
        if ($latest && !$latest->isExpired() && Carbon::now()->diffInSeconds($latest->created_at) < 25) {
            $wait = 25 - Carbon::now()->diffInSeconds($latest->created_at);
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => "অনুগ্রহ করে আরও {$wait} সেকেন্ড অপেক্ষা করুন।"
                ], 429);
            }
            return back()->withErrors(['otp' => "অনুগ্রহ করে আরও {$wait} সেকেন্ড অপেক্ষা করুন।"]);
        }

        // Delete existing unverified OTPs
        PasswordResetOtp::where('email', $email)->where('is_verified', false)->delete();

        // Generate fresh OTP with strict 60s validity
        $otp = sprintf('%06d', random_int(100000, 999999));
        $expiresAt = Carbon::now()->addSeconds(60);

        PasswordResetOtp::create([
            'email' => $email,
            'otp' => $otp,
            'token' => null,
            'attempts' => 0,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string)$request->userAgent(), 0, 255),
            'is_verified' => false,
            'expires_at' => $expiresAt,
        ]);

        $sendResult = BrevoMailService::sendOtpEmail($email, $user->name, $otp, 60);

        if (!$sendResult['success']) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'ইমেইল পাঠাতে ব্যর্থ: ' . $sendResult['message']
                ], 500);
            }
            return back()->withErrors(['otp' => 'ইমেইল পাঠাতে সমস্যা হয়েছে: ' . $sendResult['message']]);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'নতুন ওটিপি কোড সফলভাবে পাঠানো হয়েছে (মেয়াদ ৬০ সেকেন্ড)।',
                'remaining_seconds' => 60,
            ]);
        }

        return redirect()->route('password.otp.verify', ['email' => $email])
            ->with('status', 'নতুন ওটিপি কোড সফলভাবে পাঠানো হয়েছে! ইনবক্স অথবা স্প্যাম ফোল্ডার চেক করুন। মেয়াদ ৬০ সেকেন্ড।');
    }
}
