<?php

use App\Models\BlogCategory;
use Carbon\Carbon;
use Database\Seeders\BlogPostSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = Carbon::now();

        // 1. Seed the 6 course- and reel-aligned practical Blog Posts from PDF Section 4
        if (Schema::hasTable('blog_categories')) {
            foreach ([
                'ফ্রিল্যান্সিং ও মার্কেটপ্লেস',
                'গ্রাফিক ও UI ডিজাইন',
                'লোগো ও ব্র্যান্ডিং',
                'ক্লায়েন্ট কমিউনিকেশন',
                'AI ও প্রোডাক্টিভিটি',
            ] as $catName) {
                BlogCategory::findOrCreateByName($catName, true);
            }
        }

        if (Schema::hasTable('blog_posts')) {
            foreach (BlogPostSeeder::getPdfTutorialArticles() as $article) {
                $existing = DB::table('blog_posts')->where('slug', $article['slug'])->first();
                if ($existing) {
                    DB::table('blog_posts')
                        ->where('slug', $article['slug'])
                        ->update([
                            'title' => $article['title'],
                            'category' => $article['category'],
                            'author' => $article['author'],
                            'read_time' => $article['read_time'],
                            'thumbnail' => $article['thumbnail'],
                            'excerpt' => $article['excerpt'],
                            'content' => $article['content'],
                            'is_published' => true,
                            'updated_at' => $now,
                        ]);
                } else {
                    DB::table('blog_posts')->insert($article);
                }
            }
        }

        // 2. Retire stale October 2026 seminars from public view and add PDF Section 5 Seminar Topics
        if (Schema::hasTable('seminars')) {
            $hasActiveColumn = Schema::hasColumn('seminars', 'is_active');
            $hasFeaturedColumn = Schema::hasColumn('seminars', 'is_featured');
            $hasSortColumn = Schema::hasColumn('seminars', 'sort_order');
            $hasBannerBadge = Schema::hasColumn('seminars', 'banner_badge');
            $hasSpeakerTitle = Schema::hasColumn('seminars', 'speaker_title');
            $hasVenue = Schema::hasColumn('seminars', 'venue');
            $hasMaxSeats = Schema::hasColumn('seminars', 'max_seats');

            // Hide legacy October seminars (e.g. Oct 2) so public page stays fresh & upcoming
            if ($hasActiveColumn) {
                DB::table('seminars')
                    ->where('start_at', '<', '2026-11-01 00:00:00')
                    ->update([
                        'is_active' => false,
                        'is_live' => false,
                        'is_featured' => false,
                        'updated_at' => $now,
                    ]);
            }

            $baseFriday = $now->copy()->next(Carbon::FRIDAY)->setTime(20, 0);

            $pdfSeminars = [
                [
                    'title' => 'ফ্রিল্যান্সিং শুরু করার আগে যা জানা দরকার',
                    'category' => 'ফ্রিল্যান্সিং ক্যারিয়ার',
                    'speaker_name' => 'Aftekhar Habib',
                    'speaker_title' => 'Founder & Principal Mentor, Morning-IT',
                    'platform' => 'Google Meet & Office Lab',
                    'venue' => 'অনলাইন (Google Meet) + চাঁপাইনবাবগঞ্জ অফিস ল্যাব',
                    'meet_link' => 'https://meet.google.com/mit-freelancing-qa',
                    'start_at' => $baseFriday->copy(),
                    'end_at' => $baseFriday->copy()->addHour(), // 1 hour session + Live Q&A
                    'topic_outline' => 'ফ্রিল্যান্সিং শুরু করার আগে সঠিক স্কিল নির্বাচন, মার্কেটপ্লেস গাইডলাইন, কম্পিউটার/ইন্টারনেট প্রস্তুতি এবং ১ ঘণ্টার সরাসরি প্রশ্নোত্তর পর্ব (Live Q&A)।',
                    'thumbnail' => 'images/morning-it-training-lab-banner.jpg',
                    'banner_badge' => 'Free + 1 Hour Live Q&A',
                    'is_live' => false,
                    'is_active' => true,
                    'is_featured' => true,
                    'sort_order' => 1,
                    'max_seats' => 300,
                    'registered_count' => 86,
                ],
                [
                    'title' => 'লোগো ডিজাইন দিয়ে প্রথম ইনকাম (Live Demo)',
                    'category' => 'লোগো ডিজাইন ও ব্র্যান্ডিং',
                    'speaker_name' => 'Senior Brand Designer, Morning-IT',
                    'speaker_title' => 'Lead Brand Identity Mentor',
                    'platform' => 'Google Meet & Office Lab',
                    'venue' => 'অনলাইন + Morning-IT ক্রিয়েটিভ ল্যাব',
                    'meet_link' => 'https://meet.google.com/mit-logo-income-demo',
                    'start_at' => $baseFriday->copy()->addDays(3)->setTime(20, 0),
                    'end_at' => $baseFriday->copy()->addDays(3)->setTime(21, 30),
                    'topic_outline' => 'জিরো থেকে একটি মিনিমালিস্ট লোগো কনসেপ্ট তৈরি, ভেক্টর গ্রিড ও ব্র্যান্ড প্রেজেন্টেশনসহ মার্কেটপ্লেসে প্রথম অর্ডার পাওয়ার লাইভ ডেমো সেশন।',
                    'thumbnail' => 'images/seminar-logo-design.jpg',
                    'banner_badge' => 'Live Demo Class',
                    'is_live' => false,
                    'is_active' => true,
                    'is_featured' => true,
                    'sort_order' => 2,
                    'max_seats' => 250,
                    'registered_count' => 72,
                ],
                [
                    'title' => 'ভর্তি-পূর্ব ফ্রি ক্লাস: Photoshop-এ গোল্ড টেক্সট ইফেক্ট',
                    'category' => 'গ্রাফিক্স ও UI/UX ডিজাইন',
                    'speaker_name' => 'Creative Design Faculty, Morning-IT',
                    'speaker_title' => 'Senior Graphics & Photoshop Trainer',
                    'platform' => 'Google Meet Live',
                    'venue' => 'অনলাইন (Google Meet) — ফ্রি এডমিশন প্রিভিউ',
                    'meet_link' => 'https://meet.google.com/mit-photoshop-gold-effect',
                    'start_at' => $baseFriday->copy()->addDays(6)->setTime(20, 0),
                    'end_at' => $baseFriday->copy()->addDays(6)->setTime(21, 30),
                    'topic_outline' => 'প্রফেশনাল মেটালিক গোল্ড টেক্সট ইফেক্ট, লেয়ার স্টাইল, বেভেল ও এমবস, গ্র্যাডিয়েন্ট ওভারলে এবং রিয়েল-ওয়ার্ল্ড ডিজাইন প্র্যাকটিস—আমাদের পপুলার রিলস টপিকের লাইভ ক্লাস।',
                    'thumbnail' => 'images/seminar-graphic-design.jpg',
                    'banner_badge' => 'Pre-Admission Free Class',
                    'is_live' => false,
                    'is_active' => true,
                    'is_featured' => true,
                    'sort_order' => 3,
                    'max_seats' => 250,
                    'registered_count' => 94,
                ],
            ];

            foreach ($pdfSeminars as $item) {
                $payload = [
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'speaker_name' => $item['speaker_name'],
                    'platform' => $item['platform'],
                    'meet_link' => $item['meet_link'],
                    'start_at' => $item['start_at'],
                    'end_at' => $item['end_at'],
                    'topic_outline' => $item['topic_outline'],
                    'thumbnail' => $item['thumbnail'],
                    'is_live' => $item['is_live'],
                    'registered_count' => $item['registered_count'],
                    'updated_at' => $now,
                ];

                if ($hasActiveColumn) {
                    $payload['is_active'] = $item['is_active'];
                }
                if ($hasFeaturedColumn) {
                    $payload['is_featured'] = $item['is_featured'];
                }
                if ($hasSortColumn) {
                    $payload['sort_order'] = $item['sort_order'];
                }
                if ($hasBannerBadge) {
                    $payload['banner_badge'] = $item['banner_badge'];
                }
                if ($hasSpeakerTitle) {
                    $payload['speaker_title'] = $item['speaker_title'];
                }
                if ($hasVenue) {
                    $payload['venue'] = $item['venue'];
                }
                if ($hasMaxSeats) {
                    $payload['max_seats'] = $item['max_seats'];
                }

                $exists = DB::table('seminars')->where('title', $item['title'])->first();
                if ($exists) {
                    DB::table('seminars')->where('id', $exists->id)->update($payload);
                } else {
                    $payload['created_at'] = $now;
                    DB::table('seminars')->insert($payload);
                }
            }
        }
    }

    public function down(): void
    {
        // Keep user/CMS content intact safely
    }
};
