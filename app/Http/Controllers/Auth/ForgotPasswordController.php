<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use Exception;

class ForgotPasswordController extends Controller
{
    /**
     * Display the form to request a password reset link.
     */
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send a reset link to the given user.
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
            // Give a helpful message
            return back()->withErrors(['email' => 'এই ইমেইল এড্রেস দিয়ে কোনো অ্যাকাউন্ট পাওয়া যায়নি।']);
        }

        // Generate a cryptographically secure token
        $token = Str::random(64);

        // Store or update in password_reset_tokens table
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => $token,
                'created_at' => Carbon::now(),
            ]
        );

        $resetUrl = route('password.reset', ['token' => $token, 'email' => $email]);

        // Dispatch password reset email
        try {
            Mail::html('
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="utf-8">
                    <title>Password Reset Request — Morning-IT</title>
                </head>
                <body style="font-family: \'Hind Siliguri\', Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 30px 15px; color: #1e293b;">
                    <div style="max-width: 540px; margin: 0 auto; background: #ffffff; border-radius: 20px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                        <div style="background: linear-gradient(135deg, #0A1128 0%, #141E38 100%); padding: 30px 20px; text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 26px; font-weight: 900; letter-spacing: 0.5px;">Morning-IT</h1>
                            <p style="color: #f472b6; margin: 6px 0 0 0; font-size: 13px; font-weight: 700; text-transform: uppercase;">পাসওয়ার্ড রিসেট রিকোয়েস্ট</p>
                        </div>
                        <div style="padding: 30px 25px;">
                            <h2 style="font-size: 18px; font-weight: 800; color: #0f172a; margin-top: 0;">প্রিয় ' . htmlspecialchars($user->name) . ',</h2>
                            <p style="font-size: 14px; line-height: 1.6; color: #475569;">
                                আপনার Morning-IT অ্যাকাউন্টের পাসওয়ার্ড রিসেট করার জন্য একটি অনুরোধ এসেছে। পাসওয়ার্ড পরিবর্তন করতে নিচের বাটনে ক্লিক করুন:
                            </p>
                            <div style="text-align: center; margin: 30px 0;">
                                <a href="' . $resetUrl . '" style="background: linear-gradient(to right, #E11D74, #C51162); color: #ffffff; text-decoration: none; padding: 14px 32px; border-radius: 50px; font-weight: 800; font-size: 15px; display: inline-block; box-shadow: 0 4px 15px rgba(225, 29, 116, 0.35);">
                                    পাসওয়ার্ড রিসেট করুন
                                </a>
                            </div>
                            <p style="font-size: 13px; line-height: 1.6; color: #64748b;">
                                এই লিংকটির মেয়াদ থাকবে আগামী <strong>৬০ মিনিট</strong> পর্যন্ত। আপনি যদি পাসওয়ার্ড রিসেটের অনুরোধ না করে থাকেন, তবে কোনো পদক্ষেপ নেওয়ার প্রয়োজন নেই—আপনার অ্যাকাউন্ট নিরাপদ আছে।
                            </p>
                            <div style="margin-top: 25px; padding-top: 20px; border-top: 1px solid #f1f5f9; font-size: 12px; color: #94a3b8; word-break: break-all;">
                                বাটন কাজ না করলে এই লিংকে ক্লিক করুন:<br>
                                <a href="' . $resetUrl . '" style="color: #E11D74; text-decoration: underline;">' . $resetUrl . '</a>
                            </div>
                        </div>
                        <div style="background: #f8fafc; padding: 15px 20px; text-align: center; border-top: 1px solid #e2e8f0; font-size: 12px; color: #64748b;">
                            © ' . date('Y') . ' Morning-IT Institutional Portal. All rights reserved.
                        </div>
                    </div>
                </body>
                </html>
            ', function ($message) use ($email, $user) {
                $message->to($email, $user->name)
                        ->subject('পাসওয়ার্ড রিসেট নির্দেশনা — Morning-IT');
            });

            return back()->with('status', 'পাসওয়ার্ড রিসেট লিংক আপনার ইমেইলে (' . $email . ') সফলভাবে পাঠানো হয়েছে! ইনবক্স অথবা স্প্যাম ফোল্ডার চেক করুন।');
        } catch (Exception $e) {
            return back()->withErrors([
                'email' => 'ইমেইল পাঠাতে সমস্যা হচ্ছে (' . $e->getMessage() . ')। অনুগ্রহ করে নিশ্চিত করুন অ্যাডমিন প্যানেল থেকে সঠিক SMTP কনফিগার করা আছে, অথবা সরাসরি অ্যাডমিনের সাথে যোগাযোগ করুন।'
            ]);
        }
    }
}
