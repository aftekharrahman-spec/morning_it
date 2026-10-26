<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\User;
use App\Models\PasswordResetOtp;

class ResetPasswordController extends Controller
{
    /**
     * Display the password reset view for the given verified OTP token.
     */
    public function showResetForm(Request $request, $token = null)
    {
        $token = $token ?? $request->token;
        $email = trim(strtolower($request->email ?? ''));

        // 1. Verify token in password_reset_otps
        $validOtp = PasswordResetOtp::where('email', $email)
            ->where('token', $token)
            ->where('is_verified', true)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        // 2. Fallback check in password_reset_tokens
        if (!$validOtp) {
            $legacy = DB::table('password_reset_tokens')
                ->where('email', $email)
                ->where('token', $token)
                ->first();

            if (!$legacy || Carbon::parse($legacy->created_at)->addMinutes(15)->isPast()) {
                return redirect()->route('password.request')->withErrors([
                    'email' => 'পাসওয়ার্ড রিসেট টোকেনটি অবৈধ অথবা মেয়াদ শেষ হয়ে গেছে। অনুগ্রহ করে আবার ওটিপি কোড রিকোয়েস্ট করুন।'
                ]);
            }
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    /**
     * Reset the user's password securely.
     */
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'token.required' => 'পাসওয়ার্ড রিসেট টোকেন পাওয়া যায়নি।',
            'email.required' => 'ইমেইল এড্রেস প্রদান করুন।',
            'password.required' => 'নতুন পাসওয়ার্ড প্রদান করুন।',
            'password.min' => 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।',
            'password.confirmed' => 'পাসওয়ার্ড নিশ্চিতকরণ মেলেনি।',
        ]);

        $email = trim(strtolower($request->email));

        // Verify valid verified OTP record
        $validOtp = PasswordResetOtp::where('email', $email)
            ->where('token', $request->token)
            ->where('is_verified', true)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$validOtp) {
            $legacy = DB::table('password_reset_tokens')
                ->where('email', $email)
                ->where('token', $request->token)
                ->first();

            if (!$legacy || Carbon::parse($legacy->created_at)->addMinutes(15)->isPast()) {
                return redirect()->route('password.request')->withErrors([
                    'email' => 'পাসওয়ার্ড রিসেটের সেশনের মেয়াদ শেষ হয়ে গেছে। অনুগ্রহ করে নতুন করে ওটিপি রিকোয়েস্ট করুন।'
                ]);
            }
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('password.request')->withErrors(['email' => 'ব্যবহারকারী অ্যাকাউন্ট পাওয়া যায়নি।']);
        }

        // Update user password with secure bcrypt/argon hash
        $user->password = Hash::make($request->password);
        $user->save();

        // Invalidate all tokens for this email
        PasswordResetOtp::where('email', $email)->delete();
        DB::table('password_reset_tokens')->where('email', $email)->delete();
        session()->forget('password_reset_email');

        return redirect()->route('login')->with(
            'success',
            'আপনার পাসওয়ার্ড সফলভাবে পরিবর্তিত হয়েছে! এখন নতুন পাসওয়ার্ড দিয়ে সিস্টেমে লগইন করুন।'
        );
    }
}
