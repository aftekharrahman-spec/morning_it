<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Course;
use App\Models\LiveClass;
use App\Models\MicroJob;
use App\Models\JobSubmission;
use App\Models\Wallet;
use App\Models\PayoutRequest;
use App\Models\Notice;
use App\Models\Testimonial;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admins & Instructors
        $admin = User::firstOrCreate(
            ['email' => 'admin@morning-it.com'],
            [
                'name' => 'Morning-IT Director & Lead Consultant',
                'phone' => '+880 1700-000000',
                'role' => 'admin',
                'password' => Hash::make('password123'),
                'headline' => 'Founder & Lead Tech Director, Morning-IT (Chapainawabganj)',
                'bio' => 'Dedicated to decentralizing IT employment and mentoring young talents across Chapainawabganj and Rajshahi division into global freelancing careers.',
                'is_active' => true,
            ]
        );

        $leadMentor = User::where('role', 'instructor')->first() ?? User::firstOrCreate(
            ['email' => 'mentor.panel@morning-it.com'],
            [
                'name' => 'Engr. Mahfuzur Rahman & Mentor Panel',
                'phone' => '+880 1799-887766',
                'role' => 'instructor',
                'password' => Hash::make('password123'),
                'headline' => 'Chief Technology Officer & Lead Freelancing Strategist',
                'bio' => 'Senior Mentor Board at Morning-IT combining 10+ years of full-stack design, marketing, audio/video production, and marketplace mastery.',
                'is_active' => true,
            ]
        );

        // 2. Create Demo Students
        $student1 = User::firstOrCreate(
            ['email' => 'student@morning-it.com'],
            [
                'name' => 'Mahmudul Hasan (Chapai)',
                'phone' => '+880 1811-998877',
                'role' => 'student',
                'password' => Hash::make('password123'),
                'headline' => 'All In One Freelancing Trainee @ Morning-IT',
                'bio' => 'Enrolled student at Morning-IT Chapainawabganj center, practicing live client projects and building international portfolio.',
                'is_active' => true,
            ]
        );

        $student2 = User::firstOrCreate(
            ['email' => 'farhana.chapai@gmail.com'],
            [
                'name' => 'Farhana Akther',
                'phone' => '+880 1912-334455',
                'role' => 'student',
                'password' => Hash::make('password123'),
                'headline' => 'All In One Freelancer & Designer',
                'bio' => 'Morning-IT student running live graphic and marketing campaigns.',
                'is_active' => true,
            ]
        );

        // 3. Seed Wallets
        $wallet1 = $student1->getOrCreateWallet();
        $wallet1->balance = 450.00;
        $wallet1->pending_balance = 75.00;
        $wallet1->total_withdrawn = 1200.00;
        $wallet1->save();

        // 4. Delete Old Courses & Create ONLY THE SINGLE "All In One Freelancing Course"
        $curriculum = json_encode([
            [
                'title' => 'মডিউল ১: লোগো ডিজাইন ও ব্র্যান্ড আইডেন্টিটি (Logo Design & Brand Identity)',
                'topics' => [
                    'ভেক্টর আর্ট ও অ্যাডোবি ইলাস্ট্রেটর ফান্ডামেন্টালস',
                    'লোগো টাইপোগ্রাফি, গ্রিড সিস্টেম ও জ্যামিতিক কনসেপ্ট মেকিং',
                    'মডার্ন মিনিমালিস্ট, অ্যাবস্ট্রাক্ট ও লেটারমার্ক লোগো ডিজাইন',
                    'ফুল ব্র্যান্ড আইডেন্টিটি কিট, স্টেশনারি ও মকআপ প্রেজেন্টেশন',
                    'ক্লায়েন্ট ফাইল ডেলিভারি (AI, EPS, SVG, PNG) ও লাইসেন্সিং গাইড'
                ]
            ],
            [
                'title' => 'মডিউল ২: প্রফেশনাল গ্রাফিক ও UI/UX ডিজাইন (Graphic & UI/UX Design)',
                'topics' => [
                    'অ্যাডোবি ফটোশপ: প্রফেশনাল ফটো ম্যানিপুলেশন ও রিটাচিং',
                    'সোশ্যাল মিডিয়া অ্যাড ক্রিয়েটিভস ও ক্যারোসেল ব্যানার ডিজাইন',
                    'প্রিন্ট মিডিয়া ডিজাইন (ফ্লায়ার, ব্রোশার, বিলবোর্ড ও প্যাকেজিং)',
                    'ফিগমা (Figma) দিয়ে আধুনিক মোবাইল অ্যাপ ও ওয়েব UI/UX ওয়্যারফ্রেমিং',
                    'Behance ও Dribbble-এ আন্তর্জাতিক মানের পোর্টফোলিও সেটআপ'
                ]
            ],
            [
                'title' => 'মডিউল ৩: ডিজিটাল মার্কেটিং, SEO ও পেইড পারফরম্যান্স অ্যাডস (Digital Marketing & Ads)',
                'topics' => [
                    'কীওয়ার্ড রিসার্চ, সার্চ ইন্টেন্ট অ্যানালাইসিস ও কম্পিটিটর অডিট',
                    'টেকনিক্যাল ও অন-পেজ এসইও (On-Page SEO) র‍্যাংকিং স্ট্র্যাটেজি',
                    'মেটা অ্যাডস ম্যানেজার (Facebook/Instagram Ads, Pixel, Custom Audience Funnels)',
                    'গুগল সার্চ ও ডিসপ্লে অ্যাডস ক্যাম্পেইন ম্যানেজমেন্ট',
                    'লোকাল বিজনেস এসইও (Google Maps) ও লিড জেনারেশন অটোমেশন'
                ]
            ],
            [
                'title' => 'মডিউল ৪: কমার্শিয়াল ভিডিও এডিটিং ও মোশন গ্রাফিক্স (Video Editing & Motion Graphics)',
                'topics' => [
                    'অ্যাডোবি প্রিমিয়ার প্রো: টাইমলাইন কাটিং, স্টোরিটেলিং ও কালার গ্রেডিং',
                    'হাই-রিটেনশন শর্ট-ফর্ম এডিটিং (YouTube Shorts, Instagram Reels, TikTok)',
                    'অ্যাডোবি আফটার ইফেক্টস: মোশন টাইপোগ্রাফি, লোয়ার থার্ডস ও ইন্ট্রো-আউট্রো',
                    'ভিজ্যুয়াল সাউন্ড ইফেক্টস, গ্রিনস্ক্রিন ক্রোমা কি ও ট্রানজিশন',
                    'ইউটিউব ফুল ভিডিও এডিটিং ওয়ার্কফ্লো ও ক্লায়েন্ট শো-রিল'
                ]
            ],
            [
                'title' => 'মডিউল ৫: প্রফেশনাল ভয়েস ওভার ও অডিও ইঞ্জিনিয়ারিং (Voice Over & Audio Production)',
                'topics' => [
                    'ভয়েস মডুলেশন, ব্রিদিং কন্ট্রোল ও ডিকশন ট্রেইনিং',
                    'অ্যাডোবি অডিশন: ব্যাকগ্রাউন্ড নয়েজ রিমুভাল ও ক্রিস্টাল ক্লিয়ার অডিও প্রসেসিং',
                    'কমার্শিয়াল অ্যাড, কার্টুন, অডিওবুক ও ইউটিউব স্ক্রিপ্ট ডাবিং',
                    'AI ভয়েস ও স্টুডিও কোয়ালিটি মাইক্রোফোন সেটআপ',
                    'ভয়েসওভার মার্কেটপ্লেসে গিগ তৈরি ও অডিও স্যাম্পল প্রজেক্ট'
                ]
            ],
            [
                'title' => 'মডিউল ৬: বেসিক ও স্পোকেন ইংলিশ ফর ফ্রিল্যান্সিং (Basic English & Client Communication)',
                'topics' => [
                    'ফ্রিল্যান্সিংয়ের জন্য প্রয়োজনীয় বেসিক ও প্র্যাকটিক্যাল স্পোকেন ইংলিশ',
                    'বিদেশি ক্লায়েন্টদের সাথে মেসেজিং, ইমেইল এটিকেট ও প্রপোজাল রাইটিং',
                    'Zoom ও Google Meet-এ লাইভ ক্লায়েন্ট ইন্টারভিউ ও মিটিং প্র্যাকটিস',
                    'প্রজেক্ট নেগোসিয়েশন, প্রাইসিং হ্যান্ডলিং ও অর্ডার কমপ্লিশন ট্যাক্টিকস',
                    'ক্লায়েন্ট ফিডব্যাক ও ফাইভ-স্টার রিভিউ আদায়ের কমিউনিকেশন মেথড'
                ]
            ],
            [
                'title' => 'মডিউল ৭: আন্তর্জাতিক মার্কেটপ্লেস ও ডিরেক্ট ক্লায়েন্ট অ্যাকুইজিশন (Marketplace Mastery)',
                'topics' => [
                    'Upwork প্রফেশনাল প্রোফাইল ক্রিয়েশন ও হাই-কনভার্টিং কভার লেটার রাইটিং',
                    'Fiverr অ্যাকাউন্ট সেটআপ, কীওয়ার্ড রিচ গিগ র‍্যাংকিং ও বায়ার রিকোয়েস্ট',
                    'LinkedIn, Twitter ও Cold Email-এর মাধ্যমে সরাসরি বিদেশি ক্লায়েন্ট ধরা',
                    'ব্যাংক অ্যাকাউন্ট, Payoneer ও লোকাল ব্যাংক পেমেন্ট উইথড্রয়াল',
                    'টপ-রেটেড ফ্রিল্যান্সার হওয়ার সিক্রেট গাইডলাইন'
                ]
            ],
            [
                'title' => 'মডিউল ৮: লাইভ এজেন্সি ইন্টার্নশিপ ও লাইফলং ল্যাব সাপোর্ট (Internship & Lab Access)',
                'topics' => [
                    'মর্নিং-আইটি এজেন্সির রিয়েল ক্লায়েন্ট প্রজেক্টে ইন্টার্নশিপ সুবিধা',
                    'চাঁপাইনবাবগঞ্জ সদর ল্যাবে ফ্রি হাই-স্পেক কম্পিউটার ও ওয়াইফাই এক্সেস',
                    'সরাসরি মেন্টরদের সাথে বসে লাইভ প্রবলেম সলভিং ও অর্ডার সাপোর্ট',
                    'কোর্স সমাপনী প্রাতিষ্ঠানিক সার্টিফিকেট প্রদান ও লাইফলং কমিউনিটি'
                ]
            ]
        ], JSON_UNESCAPED_UNICODE);

        Course::where('slug', '!=', 'all-in-one-freelancing-course')->delete();

        $singleCourse = Course::updateOrCreate(
            ['slug' => 'all-in-one-freelancing-course'],
            [
                'title' => 'All In One Freelancing Course (অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স)',
                'slug' => 'all-in-one-freelancing-course',
                'category' => 'All In One Freelancing Mastercourse',
                'instructor_id' => $leadMentor->id,
                'thumbnail' => 'images/course-graphic-design-3d.jpg',
                'short_description' => 'লোগো ডিজাইন, গ্রাফিক ও UI ডিজাইন, ডিজিটাল মার্কেটিং, কমার্শিয়াল ভিডিও এডিটিং, প্রফেশনাল ভয়েস ওভার এবং বেসিক ও স্পোকেন ইংলিশ—সবকিছু একটি সম্পূর্ণ কমপ্লিট অল-ইন-ওয়ান মাস্টারকোর্সে।',
                'full_curriculum' => $curriculum,
                'duration_weeks' => 52,
                'price' => 21000.00,
                'discount_price' => 21000.00,
                'badge' => '🔥 ফ্ল্যাগশিপ অল-ইন-ওয়ান মাস্টারকোর্স',
                'total_lessons' => 60,
                'total_students' => 1850,
                'is_featured' => true,
            ]
        );

        // 5. Initialize Live Classes & Seminars Table (Empty for Admin Creation)
        LiveClass::truncate();

        // 6. Seed Site Settings
        \App\Models\SiteSetting::set('minimum_payout_amount', '200.00');
        \App\Models\SiteSetting::set('smtp_host', 'smtp-relay.brevo.com');
        \App\Models\SiteSetting::set('smtp_port', '587');
        \App\Models\SiteSetting::set('smtp_username', 'c01013001@smtp-brevo.com');
        \App\Models\SiteSetting::set('smtp_password', 'xsmtpsib-c17caa4673ea7f58d9da274ef7e450d7a6fe1f483965649a2e9902a462a02db5-ANyT5PwMyNC3MV0c');
        \App\Models\SiteSetting::set('smtp_encryption', 'tls');
        \App\Models\SiteSetting::set('mail_host', 'smtp-relay.brevo.com');
        \App\Models\SiteSetting::set('mail_port', '587');
        \App\Models\SiteSetting::set('mail_username', 'c01013001@smtp-brevo.com');
        \App\Models\SiteSetting::set('mail_password', 'xsmtpsib-c17caa4673ea7f58d9da274ef7e450d7a6fe1f483965649a2e9902a462a02db5-ANyT5PwMyNC3MV0c');
        \App\Models\SiteSetting::set('mail_encryption', 'tls');
        \App\Models\SiteSetting::set('mail_from_address', 'aftekharrahman@gmail.com');
        \App\Models\SiteSetting::set('mail_from_name', 'Morning-IT');

        // 7. Seed Sample Micro-Jobs
        MicroJob::firstOrCreate(
            ['title' => 'Morning-IT অফিসিয়াল ফেসবুক পেইজে লাইক ও ফলো করুন'],
            [
                'category' => 'facebook',
                'reward_amount' => 20.00,
                'currency' => 'BDT',
                'total_slots' => 200,
                'completed_slots' => 48,
                'instructions' => "১. টার্গেট লিংকে ক্লিক করে আমাদের ফেসবুক অফিসিয়াল পেইজে প্রবেশ করুন।\n২. পেইজে Like ও Follow দিন।\n৩. আপনার ফেসবুক প্রোফাইল নাম ও স্ক্রিনশট প্রুফ হিসেবে জমা দিন।",
                'proof_required' => 'ফেসবুক প্রোফাইল নাম ও লাইক দেওয়া স্ক্রিনশট',
                'target_url' => 'https://facebook.com/morningit',
                'timer_seconds' => 0,
                'estimated_minutes' => 2,
                'badge' => '⚡ Instant Pay',
                'status' => 'active',
            ]
        );

        MicroJob::firstOrCreate(
            ['title' => 'Morning-IT ইউটিউব চ্যানেল সাবস্ক্রাইব ও ভিডিও ওয়াচ করুন'],
            [
                'category' => 'youtube',
                'reward_amount' => 25.00,
                'currency' => 'BDT',
                'total_slots' => 150,
                'completed_slots' => 35,
                'instructions' => "১. ইউটিউব লিংকে গিয়ে চ্যানেলটি Subscribe করুন এবং বেল আইকন চাপুন।\n২. লেটেস্ট ভিডিওটি অন্তত ২ মিনিট দেখুন ও সুন্দর কমেন্ট করুন।\n৩. সাবস্ক্রাইব ও কমেন্টের স্ক্রিনশট জমা দিন।",
                'proof_required' => 'ইউটিউব চ্যানেল নাম ও সাবস্ক্রিপশন স্ক্রিনশট',
                'target_url' => 'https://youtube.com/@morningit',
                'timer_seconds' => 0,
                'estimated_minutes' => 3,
                'badge' => '🔥 Hot Task',
                'status' => 'active',
            ]
        );

        MicroJob::firstOrCreate(
            ['title' => 'Morning-IT গুগল ম্যাপসে ৫-স্টার পজিটিভ রিভিউ দিন'],
            [
                'category' => 'review',
                'reward_amount' => 50.00,
                'currency' => 'BDT',
                'total_slots' => 100,
                'completed_slots' => 22,
                'instructions' => "১. লিংকে গিয়ে আমাদের চাঁপাইনবাবগঞ্জ সেন্টারের জন্য ৫-স্টার রেটিং ও ভালো রিভিউ লিখুন।\n২. আপনার গুগল একাউন্টের নাম ও রিভিউয়ের স্ক্রিনশট দিন।",
                'proof_required' => 'গুগল একাউন্ট নাম ও রিভিউ স্ক্রিনশট',
                'target_url' => 'https://maps.google.com',
                'timer_seconds' => 0,
                'estimated_minutes' => 2,
                'badge' => '💰 High Reward',
                'status' => 'active',
            ]
        );

        MicroJob::firstOrCreate(
            ['title' => 'Morning-IT ব্লগ আর্টিকেল রিডিং ও নলেজ ভেরিফিকেশন'],
            [
                'category' => 'blog_read',
                'reward_amount' => 15.00,
                'currency' => 'BDT',
                'total_slots' => 300,
                'completed_slots' => 88,
                'instructions' => "১. সম্পূর্ণ ব্লগ টিউটোরিয়াল মনোযোগ সহকারে পড়ুন।\n২. কাজের প্রমাণ হিসেবে পেইজ থেকে প্রয়োজনীয় অংশ বা স্ক্রিনশট নিন।\n৩. প্রুফ টেক্সটে সারাংশ লিখুন বা স্ক্রিনশট আপলোড করুন।",
                'proof_required' => 'পেইজ ভিজিট / রিডিংয়ের প্রুফ সারাংশ বা স্ক্রিনশট',
                'target_url' => 'https://morning-it.com/blog',
                'timer_seconds' => 0,
                'estimated_minutes' => 2,
                'badge' => '📖 Blog Read',
                'status' => 'active',
            ]
        );
    }
}
