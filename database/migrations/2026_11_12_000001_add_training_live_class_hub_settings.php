<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations to add Live Class hub configuration to site settings.
     */
    public function up(): void
    {
        if (!Schema::hasTable('site_settings')) {
            return;
        }

        $now = Carbon::now();

        $liveSettings = [
            'training_live_class_enabled' => '1',
            'training_live_class_status' => 'ongoing', // ongoing, off_going, ended
            'training_live_class_link' => 'https://meet.google.com/morning-it-live',
            'training_live_class_topic' => 'ফ্রিল্যান্সিং মাস্টারক্লাস ও লাইভ প্রজেক্ট ওয়ার্কশপ: মার্কেটপ্লেস ও ডিরেক্ট বায়ার হান্টিং',
            'training_live_class_batch' => 'ফ্ল্যাগশিপ অল-ইন-ওয়ান মাস্টারকোর্স ব্যাচ ২০২৬-২৭',
            'training_live_class_instructor' => 'স্যুট আহমেদ (Lead Mentor) ও সিনিয়র ট্রেইনার বোর্ড',
            'training_live_class_schedule' => 'আজ রাত ৯:০০ টা (সরাসরি লাইভ অনলাইন সেশন)',
            'training_live_class_notice' => 'ক্লাস শুরুর ৫ মিনিট পূর্বে গুগল মিট লিংকে প্রবেশ করে ‘Ask to Join’ দিন। ক্লাসরুমে মাইক্রোফোন মিউট রাখুন এবং যেকোনো প্রশ্ন চ্যাটবক্সে করুন।',
            'training_live_class_platform' => 'Google Meet',
        ];

        foreach ($liveSettings as $key => $val) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => $val,
                    'group' => 'training_page',
                    'updated_at' => $now,
                ]
            );
        }

        // Also ensure a corresponding LiveClass record exists for platform-wide sync
        if (Schema::hasTable('live_classes')) {
            DB::table('live_classes')->updateOrInsert(
                ['category' => 'Training Live Class'],
                [
                    'title' => 'ফ্রিল্যান্সিং মাস্টারক্লাস ও লাইভ প্রজেক্ট ওয়ার্কশপ: মার্কেটপ্লেস ও ডিরেক্ট বায়ার হান্টিং',
                    'topic_outline' => 'মার্কেটপ্লেস গিগ অপটিমাইজেশন, লাইভ ক্লায়েন্ট কমিউনিকেশন ও পোর্টফোলিও রিভিউ',
                    'instructor_name' => 'স্যুট আহমেদ',
                    'meet_link' => 'https://meet.google.com/morning-it-live',
                    'platform' => 'Google Meet',
                    'start_at' => $now,
                    'end_at' => $now->copy()->addHours(2),
                    'is_live' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('site_settings')) {
            return;
        }

        $keys = [
            'training_live_class_enabled',
            'training_live_class_status',
            'training_live_class_link',
            'training_live_class_topic',
            'training_live_class_batch',
            'training_live_class_instructor',
            'training_live_class_schedule',
            'training_live_class_notice',
            'training_live_class_platform',
        ];

        DB::table('site_settings')->whereIn('key', $keys)->delete();
    }
};
