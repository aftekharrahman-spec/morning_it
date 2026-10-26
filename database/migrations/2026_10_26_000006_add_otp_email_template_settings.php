<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\SiteSetting;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $templates = [
            'otp_email_subject' => '🔐 {otp} হলো আপনার {app_name} পাসওয়ার্ড রিসেট OTP কোড (মেয়াদ ১ মিনিট)',
            'otp_email_heading' => 'INSTITUTIONAL SECURITY & VERIFICATION',
            'otp_email_greeting' => 'আপনার {app_name} অ্যাকাউন্টের পাসওয়ার্ড রিসেট করার জন্য একটি অনুরোধ এসেছে। নিচে আপনার ওয়ান-টাইম পাসওয়ার্ড (OTP) কোডটি প্রদান করা হলো:',
            'otp_email_security_notice' => "• এই ওটিপি কোডটি কারো সাথে শেয়ার করবেন না। {app_name} কর্তৃপক্ষ কখনোই আপনার কোড বা পাসওয়ার্ড জানতে চাইবে না。\n• আপনি যদি পাসওয়ার্ড রিসেটের অনুরোধ না করে থাকেন, তবে দ্রুত আমাদের হেল্পলাইনে যোগাযোগ করুন।",
            'otp_email_footer_contact' => 'চাঁপাইনবাবগঞ্জ সদর, রাজশাহী বিভাগ, বাংলাদেশ • হটলাইন: 01707-240307',
        ];

        foreach ($templates as $key => $val) {
            if (!SiteSetting::where('key', $key)->exists()) {
                SiteSetting::set($key, $val, 'mail');
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        SiteSetting::whereIn('key', [
            'otp_email_subject',
            'otp_email_heading',
            'otp_email_greeting',
            'otp_email_security_notice',
            'otp_email_footer_contact'
        ])->delete();
    }
};
