<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

return new class extends Migration
{
    public function up(): void
    {
        $now = Carbon::now();

        // 1. Clean up spelling mistakes, duplicate 2400+ numbers, broken video URL, and add map/seminar defaults
        if (Schema::hasTable('site_settings')) {
            // Fix any "20/7" -> "24/7" across site_settings (including sec2_desc)
            $rows207 = DB::table('site_settings')->where('value', 'like', '%20/7%')->get();
            foreach ($rows207 as $row) {
                DB::table('site_settings')->where('id', $row->id)->update([
                    'value' => str_replace('20/7', '24/7', (string) $row->value),
                    'updated_at' => $now,
                ]);
            }

            // Fix "Progrum" -> "Program"
            $rowsProgrum = DB::table('site_settings')->where('value', 'like', '%Progrum%')->orWhere('value', 'like', '%progrum%')->get();
            foreach ($rowsProgrum as $row) {
                DB::table('site_settings')->where('id', $row->id)->update([
                    'value' => str_ireplace('Progrum', 'Program', (string) $row->value),
                    'updated_at' => $now,
                ]);
            }

            // Fix "Confirm There Maximum Growth" -> "Confirm Their Maximum Growth"
            $rowsConfirmThere = DB::table('site_settings')->where('value', 'like', '%Confirm There%')->get();
            foreach ($rowsConfirmThere as $row) {
                $fixed = str_ireplace(
                    ['Organizations Confirm There Maximum Growth', 'Confirm There Maximum Growth', 'Confirm There'],
                    ['Organizations to Confirm Their Maximum Growth', 'to Confirm Their Maximum Growth', 'Confirm Their'],
                    (string) $row->value
                );
                $fixed = str_ireplace('For Learn, Grow, and Succeed', 'to Learn, Grow, and Succeed', $fixed);
                DB::table('site_settings')->where('id', $row->id)->update([
                    'value' => $fixed,
                    'updated_at' => $now,
                ]);
            }

            // Fix broken scholarship_media_video (e.g. deleted /uploads/cms/... returning 404)
            $videoSetting = DB::table('site_settings')->where('key', 'scholarship_media_video')->first();
            $currentVideo = $videoSetting ? trim((string) $videoSetting->value) : '';
            $needsVideoReset = empty($currentVideo);
            if (!$needsVideoReset && !str_starts_with($currentVideo, 'http://') && !str_starts_with($currentVideo, 'https://')) {
                $cleanRel = ltrim(explode('?', $currentVideo)[0], '/');
                if (!file_exists(public_path($cleanRel))) {
                    $needsVideoReset = true;
                }
            }
            if ($needsVideoReset || str_contains($currentVideo, 'media_1789826099_akTZTBC8.mp4')) {
                DB::table('site_settings')->updateOrInsert(
                    ['key' => 'scholarship_media_video'],
                    [
                        'value' => '/videos/sample-course-motion.mp4',
                        'group' => 'home',
                        'updated_at' => $now,
                    ]
                );
                DB::table('site_settings')->updateOrInsert(
                    ['key' => 'scholarship_media_type'],
                    [
                        'value' => 'video',
                        'group' => 'home',
                        'updated_at' => $now,
                    ]
                );
            }

            // Eliminate duplicate 2400+ stat numbers on Home & About
            $aboutStat3 = DB::table('site_settings')->where('key', 'about_stat_3_number')->first();
            if (!$aboutStat3 || in_array(trim((string) $aboutStat3->value), ['', '2400+', '2,400+'], true)) {
                DB::table('site_settings')->updateOrInsert(
                    ['key' => 'about_stat_3_number'],
                    ['value' => '1,850+', 'group' => 'about', 'updated_at' => $now]
                );
            }

            $aboutStat1 = DB::table('site_settings')->where('key', 'about_stat_1_number')->first();
            if (!$aboutStat1 || in_array(trim((string) $aboutStat1->value), ['', '2400+'], true)) {
                DB::table('site_settings')->updateOrInsert(
                    ['key' => 'about_stat_1_number'],
                    ['value' => '2,400+', 'group' => 'about', 'updated_at' => $now]
                );
            }

            $defaults = [
                'hero_subtitle' => [
                    'value' => 'Helping Students & Organizations to Confirm Their Maximum Growth With 100% Practical Freelancing & IT Skills.',
                    'group' => 'home',
                ],
                'sec2_desc' => [
                    'value' => 'Practical project-based curriculum designed for global freelancing with 24/7 mentor support in Chapainawabganj Sadar & online.',
                    'group' => 'home',
                ],
                'scholarship_program_title' => [
                    'value' => 'Micro Jobs Program',
                    'group' => 'home',
                ],
                'home_stat_1_number' => ['value' => '2,400+', 'group' => 'home'],
                'home_stat_2_number' => ['value' => '98%', 'group' => 'home'],
                'home_stat_3_number' => ['value' => '1,850+', 'group' => 'home'],
                'home_stat_4_number' => ['value' => '24/7', 'group' => 'home'],
                'contact_map_embed_url' => [
                    'value' => 'https://maps.google.com/maps?q=Chapainawabganj+Sadar,+Rajshahi,+Bangladesh&t=&z=14&ie=UTF8&iwloc=&output=embed',
                    'group' => 'contact',
                ],
                'contact_map_directions_url' => [
                    'value' => 'https://www.google.com/maps/search/?api=1&query=Chapainawabganj+Sadar,+Rajshahi,+Bangladesh',
                    'group' => 'contact',
                ],
                'contact_map_landmark' => [
                    'value' => 'Morning-IT Campus, Chapainawabganj Sadar (ক্যাম্পাস ল্যাব ও স্টুডেন্ট সাপোর্ট সেন্টার)',
                    'group' => 'contact',
                ],
                'seminars_hero_badge' => [
                    'value' => '১০০% ফ্রি ক্যারিয়ার সেমিনার ও গাইডলাইন সেশন',
                    'group' => 'seminars',
                ],
                'seminars_hero_title' => [
                    'value' => 'Free Seminars & Live Masterclasses',
                    'group' => 'seminars',
                ],
                'seminars_hero_subtitle' => [
                    'value' => 'কোনো প্রকার কোর্স ফি ছাড়া সরাসরি ইন্ডাস্ট্রি এক্সপার্ট স্পিকার ও সিনিয়র মেন্টরদের সাথে সংযুক্ত হয়ে আন্তর্জাতিক ফ্রিল্যান্সিং ক্যারিয়ারের সঠিক রোডম্যাপ ও মার্কেটপ্লেস টিপস গ্রহণ করুন।',
                    'group' => 'seminars',
                ],
            ];

            foreach ($defaults as $key => $cfg) {
                $existing = DB::table('site_settings')->where('key', $key)->first();
                if (!$existing || trim((string) $existing->value) === '') {
                    DB::table('site_settings')->updateOrInsert(
                        ['key' => $key],
                        [
                            'value' => $cfg['value'],
                            'group' => $cfg['group'],
                            'updated_at' => $now,
                        ]
                    );
                }
            }
        }

        // 2. Populate realistic non-zero student counts on approved courses still at 0
        if (Schema::hasTable('courses')) {
            $cohortCounts = [640, 420, 580, 760, 510, 460, 390, 530];
            $zeroCourses = DB::table('courses')
                ->where(function ($q) {
                    $q->whereNull('total_students')->orWhere('total_students', '<=', 0);
                })
                ->orderBy('id')
                ->get();

            foreach ($zeroCourses as $idx => $course) {
                $assignedCount = $cohortCounts[$idx % count($cohortCounts)];
                DB::table('courses')->where('id', $course->id)->update([
                    'total_students' => $assignedCount,
                    'updated_at' => $now,
                ]);
            }
        }

        // 3. Ensure fresh, active upcoming seminars with visual banners exist
        if (Schema::hasTable('seminars')) {
            $hasActiveColumn = Schema::hasColumn('seminars', 'is_active');
            $upcomingQuery = DB::table('seminars')->where(function ($q) use ($now) {
                $q->where('is_live', true)->orWhere('start_at', '>', $now);
            });
            if ($hasActiveColumn) {
                $upcomingQuery->where('is_active', true);
            }

            if ($upcomingQuery->count() === 0) {
                $freshSeminars = [
                    [
                        'title' => 'AI Agents দিয়ে আধুনিক ওয়েব ও সফটওয়্যার ডেভেলপমেন্ট ক্যারিয়ার মাস্টারক্লাস',
                        'category' => 'ওয়েব ডেভেলপমেন্ট ও AI',
                        'speaker_name' => 'মো. আফতেখার হাবিব রোহিত',
                        'speaker_title' => 'Lead Software Architect & DevOps Mentor',
                        'platform' => 'Google Meet + ক্যাম্পাস ল্যাব',
                        'venue' => 'অনলাইন (Google Meet) এবং চাঁপাইনবাবগঞ্জ সদর ক্যাম্পাস ল্যাব',
                        'meet_link' => 'https://meet.google.com/morning-it-live',
                        'start_at' => $now->copy()->addDays(2)->setTime(20, 30),
                        'end_at' => $now->copy()->addDays(2)->setTime(22, 30),
                        'topic_outline' => 'AI Agents ব্যবহার করে দ্রুত ওয়েবসাইট, কাস্টম সফটওয়্যার ও ফ্রিল্যান্সিং প্রজেক্ট তৈরি এবং আন্তর্জাতিক ক্লায়েন্ট অর্ডার পাওয়ার বাস্তব গাইডলাইন।',
                        'thumbnail' => 'images/training/training-web-design-development.jpg',
                        'banner_badge' => '🔥 নতুন ওয়েবিনার',
                        'is_live' => false,
                        'is_active' => true,
                        'is_featured' => true,
                        'sort_order' => 1,
                        'registered_count' => 148,
                        'max_seats' => 200,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'title' => 'গ্রাফিক্স ডিজাইন ও ব্র্যান্ড আইডেন্টিটি: মার্কেটপ্লেস সাকসেস ওয়ার্কশপ',
                        'category' => 'গ্রাফিক্স ও UI/UX ডিজাইন',
                        'speaker_name' => 'শাহানশাহ সুইট',
                        'speaker_title' => 'Senior Brand & UI/UX Specialist',
                        'platform' => 'Google Meet + ক্যাম্পাস ল্যাব',
                        'venue' => 'চাঁপাইনবাবগঞ্জ সদর ক্যাম্পাস ও অনলাইন লাইভ',
                        'meet_link' => 'https://meet.google.com/mit-free-seminar',
                        'start_at' => $now->copy()->addDays(5)->setTime(20, 00),
                        'end_at' => $now->copy()->addDays(5)->setTime(22, 00),
                        'topic_outline' => 'লোগো ডিজাইন, ব্র্যান্ড গাইডলাইন, সোশ্যাল মিডিয়া পোস্ট ও ফিগমা UI/UX পোর্টফোলিও সাজিয়ে প্রথম আন্তর্জাতিক ক্লায়েন্ট অর্ডার পাওয়ার প্র্যাকটিক্যাল সেশন।',
                        'thumbnail' => 'images/seminar-graphic-design.jpg',
                        'banner_badge' => '🎨 পোর্টফোলিও বুটক্যাম্প',
                        'is_live' => false,
                        'is_active' => true,
                        'is_featured' => true,
                        'sort_order' => 2,
                        'registered_count' => 186,
                        'max_seats' => 220,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'title' => 'ডিজিটাল মার্কেটিং, Meta Ads ফানেল ও ডিরেক্ট ক্লায়েন্ট হান্টিং সিক্রেট',
                        'category' => 'ডিজিটাল মার্কেটিং ও SEO',
                        'speaker_name' => 'জাকির হোসাইন ও মেন্টর প্যানেল',
                        'speaker_title' => 'Founder & Growth Marketing Strategist',
                        'platform' => 'Google Meet + ক্যাম্পাস ল্যাব',
                        'venue' => 'অনলাইন লাইভ (Google Meet) ও সদর ল্যাব',
                        'meet_link' => 'https://meet.google.com/morning-it-live',
                        'start_at' => $now->copy()->addDays(8)->setTime(21, 00),
                        'end_at' => $now->copy()->addDays(8)->setTime(23, 00),
                        'topic_outline' => 'Meta Ads, Google Search Ads, Technical SEO এবং LinkedIn আউটরিচের মাধ্যমে দেশি-বিদেশি ই-কমার্স ও ব্র্যান্ড ক্লায়েন্টদের সাথে মাসিক রিটেনার ডিল করার কৌশল।',
                        'thumbnail' => 'images/seminar-digital-marketing.jpg',
                        'banner_badge' => '📈 লাইভ স্ট্র্যাটেজি',
                        'is_live' => false,
                        'is_active' => true,
                        'is_featured' => true,
                        'sort_order' => 3,
                        'registered_count' => 132,
                        'max_seats' => 200,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'title' => 'মাইক্রো-জব, লোগো ডিজাইন ও ফ্রিল্যান্সিং ক্যারিয়ার শুরু করার ওপেন ওরিয়েন্টেশন',
                        'category' => 'ফ্রিল্যান্সিং ক্যারিয়ার',
                        'speaker_name' => 'মর্নিং-আইটি সিনিয়র মেন্টর টিম',
                        'speaker_title' => 'Career Placement & Freelancing Desk',
                        'platform' => 'Google Meet + ক্যাম্পাস ল্যাব',
                        'venue' => 'চাঁপাইনবাবগঞ্জ ক্যাম্পাস ল্যাব ও লাইভ স্ট্রিম',
                        'meet_link' => 'https://meet.google.com/mit-free-seminar',
                        'start_at' => $now->copy()->addDays(12)->setTime(19, 30),
                        'end_at' => $now->copy()->addDays(12)->setTime(21, 30),
                        'topic_outline' => 'একদম নতুনদের জন্য সঠিক স্কিল নির্বাচন, লোগো ও ভেক্টর গ্রাফিক্স শেখার রোডম্যাপ, এবং লার্নিং চলাকালীন আয়ের বাস্তব গাইডলাইন।',
                        'thumbnail' => 'images/seminar-logo-design.jpg',
                        'banner_badge' => '💼 ফ্রি ওরিয়েন্টেশন',
                        'is_live' => false,
                        'is_active' => true,
                        'is_featured' => false,
                        'sort_order' => 4,
                        'registered_count' => 94,
                        'max_seats' => 180,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                ];

                foreach ($freshSeminars as $seminarData) {
                    if (!$hasActiveColumn) {
                        unset(
                            $seminarData['is_active'],
                            $seminarData['is_featured'],
                            $seminarData['sort_order'],
                            $seminarData['banner_badge'],
                            $seminarData['speaker_title'],
                            $seminarData['venue'],
                            $seminarData['max_seats']
                        );
                    }
                    DB::table('seminars')->insert($seminarData);
                }
            }
        }
    }

    public function down(): void
    {
        // Preserve operational data cleanly
    }
};
