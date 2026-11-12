<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminTrainingPageController extends Controller
{
    /**
     * Display the Training Page customizer / modification dashboard.
     */
    public function index(Request $request)
    {
        $courses = Course::orderBy('is_featured', 'desc')->orderBy('price', 'desc')->get();
        $settings = SiteSetting::where('group', 'training_page')->pluck('value', 'key');

        return view('admin.training.index', compact('courses', 'settings'));
    }

    /**
     * Update training page settings and handle media uploads.
     */
    public function update(Request $request)
    {
        $group = 'training_page';

        // 1. Text & Config Settings
        $textKeys = [
            'training_hero_badge',
            'training_hero_title',
            'training_hero_subtitle',
            'training_hero_cta_1_text',
            'training_hero_cta_1_url',
            'training_hero_cta_2_text',
            'training_hero_cta_2_url',
            'training_hero_video_url',
            'training_hero_slides',
            'training_hero_slideshow_interval',
            'training_stat_1_number',
            'training_stat_1_label',
            'training_stat_2_number',
            'training_stat_2_label',
            'training_stat_3_number',
            'training_stat_3_label',
            'training_stat_4_number',
            'training_stat_4_label',
            'training_featured_course_id',
            'training_spotlight_badge',
            'training_spotlight_headline',
            'training_spotlight_pitch',
            'training_spotlight_modules_enabled',
            'training_spotlight_slides',
            'training_spotlight_slideshow_interval',
            'training_features_title',
            'training_features_subtitle',
            'training_lab_title',
            'training_lab_subtitle',
            'training_lab_address',
            'training_lab_hours',
            'training_contact_phone',
            'training_contact_whatsapp',
            'training_contact_email',
            'training_counseling_title',
            'training_counseling_desc',
            'training_catalog_title',
            'training_catalog_subtitle',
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

        foreach ($textKeys as $key) {
            if ($request->has($key)) {
                SiteSetting::set($key, $request->input($key), $group);
            }
        }

        // Sync Live Class to LiveClass model if provided
        if ($request->has('training_live_class_link') || $request->has('training_live_class_status')) {
            $liveStatus = $request->input('training_live_class_status', 'ongoing');
            $isLive = ($liveStatus === 'ongoing');
            $link = $request->input('training_live_class_link', 'https://meet.google.com/morning-it-live');
            $topic = $request->input('training_live_class_topic', 'ফ্রিল্যান্সিং মাস্টারক্লাস ও লাইভ প্রজেক্ট ওয়ার্কশপ');
            $instructor = $request->input('training_live_class_instructor', 'স্যুট আহমেদ');
            $platform = $request->input('training_live_class_platform', 'Google Meet');

            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('live_classes')) {
                    \App\Models\LiveClass::updateOrCreate(
                        ['category' => 'Training Live Class'],
                        [
                            'title' => $topic,
                            'topic_outline' => $topic,
                            'instructor_name' => $instructor,
                            'meet_link' => $link,
                            'platform' => $platform,
                            'start_at' => now(),
                            'end_at' => now()->addHours(2),
                            'is_live' => $isLive,
                        ]
                    );
                }
            } catch (\Throwable $e) {
                // Fail-safe
            }
        }

        // 2. Validate & Handle File Uploads
        $request->validate([
            'training_hero_banner_file' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif,svg|max:8192',
            'training_lab_image_file' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif,svg|max:8192',
            'training_spotlight_image_file' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif,svg|max:8192',
        ]);

        $uploadDir = public_path('uploads/training');
        if (!File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true, true);
        }

        // Hero Banner File
        if ($request->hasFile('training_hero_banner_file')) {
            $file = $request->file('training_hero_banner_file');
            $inspection = \App\Services\SecurityUploadService::inspectUploadedFile($file, ['jpeg', 'png', 'jpg', 'webp', 'gif', 'svg']);
            if ($inspection['safe']) {
                $filename = 'hero_' . time() . '_' . Str::random(6) . '.' . $inspection['extension'];
                $file->move($uploadDir, $filename);
                SiteSetting::set('training_hero_banner', '/uploads/training/' . $filename, $group);
            }
        } elseif ($request->filled('training_hero_banner_url')) {
            SiteSetting::set('training_hero_banner', $request->input('training_hero_banner_url'), $group);
        }

        // Lab Image File
        if ($request->hasFile('training_lab_image_file')) {
            $file = $request->file('training_lab_image_file');
            $inspection = \App\Services\SecurityUploadService::inspectUploadedFile($file, ['jpeg', 'png', 'jpg', 'webp', 'gif', 'svg']);
            if ($inspection['safe']) {
                $filename = 'lab_' . time() . '_' . Str::random(6) . '.' . $inspection['extension'];
                $file->move($uploadDir, $filename);
                SiteSetting::set('training_lab_image', '/uploads/training/' . $filename, $group);
            }
        } elseif ($request->filled('training_lab_image_url')) {
            SiteSetting::set('training_lab_image', $request->input('training_lab_image_url'), $group);
        }

        // Spotlight Image File
        if ($request->hasFile('training_spotlight_image_file')) {
            $file = $request->file('training_spotlight_image_file');
            $inspection = \App\Services\SecurityUploadService::inspectUploadedFile($file, ['jpeg', 'png', 'jpg', 'webp', 'gif', 'svg']);
            if ($inspection['safe']) {
                $filename = 'spotlight_' . time() . '_' . Str::random(6) . '.' . $inspection['extension'];
                $file->move($uploadDir, $filename);
                $uploadedUrl = '/uploads/training/' . $filename;
                SiteSetting::set('training_spotlight_image', $uploadedUrl, $group);

                $existingSlides = json_decode(SiteSetting::get('training_spotlight_slides', '[]'), true);
                if (!is_array($existingSlides) || empty($existingSlides)) {
                    $existingSlides = [
                        '/images/graphic-design-brand-identity-training.jpg',
                        '/images/training-uiux-design-banner.jpg',
                    ];
                }
                if (!in_array($uploadedUrl, $existingSlides, true)) {
                    $existingSlides[] = $uploadedUrl;
                    SiteSetting::set('training_spotlight_slides', json_encode(array_values($existingSlides)), $group);
                }
            }
        } elseif ($request->filled('training_spotlight_image_url')) {
            SiteSetting::set('training_spotlight_image', $request->input('training_spotlight_image_url'), $group);
        }

        // 3. Structured Data: Features (6 Pillars)
        if ($request->has('features') && is_array($request->input('features'))) {
            $features = array_values($request->input('features'));
            SiteSetting::set('training_features_items', json_encode($features, JSON_UNESCAPED_UNICODE), $group);
        }

        // 4. Structured Data: Spotlight Perks
        if ($request->has('perks') && is_array($request->input('perks'))) {
            $perks = array_filter(array_map('trim', $request->input('perks')));
            SiteSetting::set('training_spotlight_perks', json_encode(array_values($perks), JSON_UNESCAPED_UNICODE), $group);
        }

        // 5. Structured Data: FAQs
        if ($request->has('faqs') && is_array($request->input('faqs'))) {
            $faqs = array_values($request->input('faqs'));
            SiteSetting::set('training_faqs', json_encode($faqs, JSON_UNESCAPED_UNICODE), $group);
        }

        return redirect()->route('admin.training-page.index')
            ->with('success', 'ট্রেনিং পেজের সমস্ত কন্টেন্ট ও ইমেজ সফলভাবে আপডেট করা হয়েছে! পরিবর্তনগুলো লাইভ পেজে প্রতিফলিত হচ্ছে।');
    }

    /**
     * Reset training settings to high-converting default values.
     */
    public function resetDefaults()
    {
        $group = 'training_page';

        $defaults = [
            'training_hero_badge' => '🎯 প্রাতিষ্ঠানিক ফ্রিল্যান্সিং ও আইটি ক্যারিয়ার ট্রেনিং ২০২৬-২৭',
            'training_hero_title' => 'শুধু কোর্স নয়, প্র্যাকটিক্যাল ল্যাব, লাইভ প্রজেক্ট ও রিয়েল ক্যারিয়ার ট্রেইনিং',
            'training_hero_subtitle' => 'চাঁপাইনবাবগঞ্জ সদর ল্যাবে অফলাইন সরাসরি ক্লাস অথবা ঘরে বসে দেশসেরা লাইভ অনলাইন ট্রেনিং। রিয়েল ক্লায়েন্ট প্রজেক্ট ও ১০০% প্র্যাকটিক্যাল মেন্টরশিপের মাধ্যমে গড়ে তুলুন আপনার আন্তর্জাতিক ফ্রিল্যান্সিং ভবিষ্যৎ।',
            'training_hero_banner' => '/images/morning-it-training-lab-banner.jpg',
            'training_hero_slides' => json_encode([
                '/images/morning-it-training-lab-banner.jpg',
                '/images/training/training-graphic-design-admission-open.jpg',
                '/images/training/training-video-editing.jpg',
                '/images/training/training-digital-marketing-growth.jpg',
                '/images/training/training-web-design-development.jpg',
                '/images/training/training-graphic-design-brand-identity.jpg',
            ]),
            'training_hero_slideshow_interval' => '4000',
            'training_hero_video_url' => '',
            'training_hero_cta_1_text' => 'ফ্ল্যাগশিপ মাস্টারকোর্স দেখুন ↓',
            'training_hero_cta_1_url' => '#flagship_mastercourse',
            'training_hero_cta_2_text' => 'ফ্রি কাউন্সেলিং ও ল্যাব বুকিং',
            'training_hero_cta_2_url' => '#counseling',
            'training_stat_1_number' => '১,৮৫০+',
            'training_stat_1_label' => 'সফল গ্র্যাজুয়েট',
            'training_stat_2_number' => '৳ ২১,০০০',
            'training_stat_2_label' => 'ফ্ল্যাগশিপ ১ বছর মেয়াদী ট্র্যাক',
            'training_stat_3_number' => '১০০%',
            'training_stat_3_label' => 'প্র্যাকটিক্যাল ল্যাব ও লাইভ প্রজেক্ট',
            'training_stat_4_number' => '২৪/৭',
            'training_stat_4_label' => 'লাইফলং মেন্টর সাপোর্ট',
            'training_featured_course_id' => '1',
            'training_spotlight_badge' => '🔥 ফ্ল্যাগশিপ অল-ইন-ওয়ান মাস্টারকোর্স',
            'training_spotlight_headline' => 'কমপ্লিট ১ বছর মেয়াদী ক্যারিয়ার ডেভেলপমেন্ট প্রোগ্রাম (৳ ২১,০০০)',
            'training_spotlight_pitch' => 'ডিজাইন, ডিজিটাল মার্কেটিং, ভিডিও এডিটিং, অডিও প্রোডাকশন, স্পোকেন ইংলিশ ও মার্কেটপ্লেস মাস্টারি — একটি কোর্সেই সবগুলো প্রয়োজনীয় ফ্রিল্যান্সিং স্কিল এবং মর্নিং-আইটি এজেন্সির লাইভ প্রজেক্টে পেইড ইন্টার্নশিপ।',
            'training_spotlight_modules_enabled' => '1',
            'training_spotlight_image' => '/images/graphic-design-brand-identity-training.jpg',
            'training_spotlight_slides' => json_encode([
                '/images/graphic-design-brand-identity-training.jpg',
                '/images/training-uiux-design-banner.jpg',
            ]),
            'training_spotlight_slideshow_interval' => '4000',
            'training_spotlight_perks' => json_encode([
                'সপ্তাহে ৩ দিন সরাসরি ল্যাবে ক্লাস + আনলিমিটেড প্র্যাকটিস টাইম',
                'প্রত্যেক শিক্ষার্থীর জন্য ব্যক্তিগত হাই-কনফিগ পিসি সুবিধা',
                'লাইভ ক্লায়েন্ট অর্ডারে কাজ করার প্র্যাকটিক্যাল এজেন্সি ইন্টার্নশিপ',
                'Upwork, Fiverr এবং ডিরেক্ট ক্লায়েন্ট হান্টিং মেথডোলজি',
                'কোর্স শেষে ভেরিফায়েবল প্রাতিষ্ঠানিক সার্টিফিকেট ও রিকমেন্ডেশন লেটার',
                'লাইফটাইম সাপোর্ট কমিউনিটি ও সিনিয়র মেন্টরদের ডিরেক্ট মনিটরিং'
            ], JSON_UNESCAPED_UNICODE),
            'training_features_title' => 'আমাদের ট্রেনিং-এ কী কী শিখানো হয় ও স্পেশাল সুবিধা',
            'training_features_subtitle' => 'থিওরি নয়, শতভাগ প্র্যাকটিক্যাল ও আন্তর্জাতিক মার্কেটপ্লেস ফোকাসড ক্যারিয়ার গাইডলাইন',
            'training_features_items' => json_encode([
                [
                    'icon' => 'desktop',
                    'title' => 'হ্যান্ডস-অন সফটওয়্যার ও স্কিল মাস্টারি',
                    'badge' => 'SOFTWARE MASTERY',
                    'description' => 'Adobe Illustrator, Photoshop, Premiere Pro, After Effects, Figma, Audition ও Office স্যুট-এর একদম জিরো থেকে প্রো লেভেল।'
                ],
                [
                    'icon' => 'briefcase',
                    'title' => 'রিয়েল ক্লায়েন্ট লাইভ প্রজেক্ট',
                    'badge' => 'LIVE CLIENT WORK',
                    'description' => 'ডামি প্রজেক্ট নয়, মর্নিং-আইটি এজেন্সির সক্রিয় আন্তর্জাতিক ক্লায়েন্টদের অর্ডারে কাজ করে পোর্টফোলিও তৈরি করার সুযোগ।'
                ],
                [
                    'icon' => 'globe',
                    'title' => 'মার্কেটপ্লেস ও ডিরেক্ট ক্লায়েন্ট হান্টিং',
                    'badge' => 'MARKETPLACE CRACKING',
                    'description' => 'Fiverr গিগ র‍্যাংকিং, Upwork কভার লেটার ও LinkedIn কোল্ড ইমেইলে বিদেশি ক্লায়েন্ট সংগ্রহের কার্যকরী টেকনিক।'
                ],
                [
                    'icon' => 'chat',
                    'title' => 'বেসিক ও স্পোকেন ইংলিশ ফর ফ্রিল্যান্সিং',
                    'badge' => 'SPOKEN ENGLISH',
                    'description' => 'বিদেশি ক্লায়েন্টদের সাথে Zoom কলে সরাসরি কথা বলা, প্রজেক্ট নেগোসিয়েশন এবং প্রফেশনাল ইমেইল চ্যাটিং ট্রেনিং।'
                ],
                [
                    'icon' => 'building',
                    'title' => 'হাই-স্পেক ল্যাব ও অফলাইন ওয়ার্কস্টেশন',
                    'badge' => 'FREE LAB ACCESS',
                    'description' => 'চাঁপাইনবাবগঞ্জ সদরে অবস্থিত সম্পূর্ণ শীতাতপ নিয়ন্ত্রিত আধুনিক ল্যাবে হাই-স্পিড ওয়াইফাই ও ব্যক্তিগত পিসি সুবিধা।'
                ],
                [
                    'icon' => 'academic-cap',
                    'title' => 'লাইফটাইম ল্যাব সাপোর্ট ও ইন্টার্নশিপ',
                    'badge' => 'LIFETIME BACKUP',
                    'description' => 'কোর্স শেষ হলেও আপনার পথচলা শেষ নয়; যতদিন না আপনি সফল হচ্ছেন, ততদিন আমাদের ল্যাব ও মেন্টর সাপোর্ট উন্মুক্ত।'
                ]
            ], JSON_UNESCAPED_UNICODE),
            'training_lab_title' => 'চাঁপাইনবাবগঞ্জ সদরে আমাদের স্টেট-অব-দ্য-আর্ট টেক ল্যাব',
            'training_lab_subtitle' => 'যাদের নিজস্ব ল্যাপটপ বা কম্পিউটার নেই, তাদের জন্য আমাদের রয়েছে ডেডিকেটেড কম্পিউটার ল্যাব ও সার্বক্ষণিক মেন্টর উপস্থিতি।',
            'training_lab_image' => '/images/offline-class.jpg',
            'training_lab_address' => 'মর্নিং-আইটি কমপ্লেক্স, চাঁপাইনবাবগঞ্জ সদর, রাজশাহী বিভাগ',
            'training_lab_hours' => 'সকাল ৯:০০ টা - রাত ৮:০০ টা (শনিবার - বৃহস্পতিবার)',
            'training_contact_phone' => '01707-240307',
            'training_contact_whatsapp' => '8801707240307',
            'training_contact_email' => 'support@morning-it.com',
            'training_counseling_title' => 'আপনার ক্যারিয়ারের জন্য কোন কোর্সটি সঠিক?',
            'training_counseling_desc' => 'আমাদের সিনিয়র ক্যারিয়ার কাউন্সেলরদের সাথে কথা বলে জেনে নিন আপনার ব্যাকগ্রাউন্ড ও লক্ষ্য অনুযায়ী সবচেয়ে লাভজনক ফ্রিল্যান্সিং ট্র্যাক।',
            'training_catalog_title' => 'আমাদের সকল প্রফেশনাল ট্রেনিং ও কোর্স ট্র্যাক',
            'training_catalog_subtitle' => 'আপনার পছন্দমতো নির্দিষ্ট স্কিলে বিশেষজ্ঞ হতে বেছে নিন আমাদের স্পেশালাইজড শর্ট ও অ্যাডভান্সড কোর্সগুলো',
            'training_live_class_enabled' => '1',
            'training_live_class_status' => 'ongoing',
            'training_live_class_link' => 'https://meet.google.com/morning-it-live',
            'training_live_class_topic' => 'ফ্রিল্যান্সিং মাস্টারক্লাস ও লাইভ প্রজেক্ট ওয়ার্কশপ: মার্কেটপ্লেস ও ডিরেক্ট বায়ার হান্টিং',
            'training_live_class_batch' => 'ফ্ল্যাগশিপ অল-ইন-ওয়ান মাস্টারকোর্স ব্যাচ ২০২৬-২৭',
            'training_live_class_instructor' => 'স্যুট আহমেদ (Lead Mentor) ও সিনিয়র ট্রেইনার বোর্ড',
            'training_live_class_schedule' => 'আজ রাত ৯:০০ টা (লাইভ অনলাইন সেশন)',
            'training_live_class_notice' => 'ক্লাস শুরুর ৫ মিনিট পূর্বে গুগল মিট লিংকে প্রবেশ করে ‘Ask to Join’ দিন। ক্লাসরুমে মাইক্রোফোন মিউট রাখুন এবং যেকোনো প্রশ্ন চ্যাটবক্সে করুন।',
            'training_live_class_platform' => 'Google Meet',
            'training_faqs' => json_encode([
                [
                    'q' => 'আমি একদম নতুন, কম্পিউটার সম্পর্কে তেমন জ্ঞান নেই। আমি কি ট্রেনিং করতে পারবো?',
                    'a' => 'অবশ্যই! আমাদের ট্রেনিং প্রোগ্রামগুলো একদম জিরো লেভেল থেকে শুরু হয়। প্রথম দিকে কম্পিউটার ফান্ডামেন্টালস ও বেসিক থেকে শুরু করে ধাপে ধাপে অ্যাডভান্সড লেভেলে নিয়ে যাওয়া হয়।'
                ],
                [
                    'q' => 'আমার নিজস্ব ল্যাপটপ বা কম্পিউটার নেই। আমি কি ল্যাবে প্র্যাকটিস করতে পারবো?',
                    'a' => 'হ্যাঁ, আমাদের চাঁপাইনবাবগঞ্জ সদর ক্যাম্পাসে রয়েছে সম্পূর্ণ শীতাতপ নিয়ন্ত্রিত হাই-কনফিগারেশন কম্পিউটার ল্যাব। সকাল থেকে রাত পর্যন্ত যে কেউ ল্যাবে এসে প্র্যাকটিস করতে পারবেন সম্পূর্ণ বিনামূল্যে।'
                ],
                [
                    'q' => 'কোর্স শেষে আয়ের নিশ্চয়তা বা ইন্টার্নশিপ কীভাবে দেওয়া হয়?',
                    'a' => 'আমাদের মর্নিং-আইটি একটি প্রতিষ্ঠিত ডিজিটাল এজেন্সি। যারা কোর্সে ভালো পারফর্ম করে, তাদেরকে সরাসরি আমাদের এজেন্সির রিয়েল ক্লায়েন্ট প্রজেক্টে ইন্টার্নশিপ দেওয়া হয় এবং মার্কেটপ্লেসে কাজ পাওয়ার আগ পর্যন্ত সার্বক্ষণিক মেন্টর সাপোর্ট দেওয়া হয়।'
                ],
                [
                    'q' => 'অনলাইনে কি ট্রেনিং করা যাবে?',
                    'a' => 'হ্যাঁ, আপনি বাংলাদেশের যেকোনো প্রান্ত বা বিদেশ থেকেও আমাদের লাইভ ইন্টারেক্টিভ অনলাইন ব্যাচে অংশ নিতে পারবেন। প্রতিটি ক্লাসের রেকর্ডিং এবং ডেডিকেটেড স্টুডেন্ট সাপোর্ট ফোরাম পাবেন।'
                ],
                [
                    'q' => 'কোর্সের পেমেন্ট কি কিস্তিতে বা অনলাইনে দেওয়া যায়?',
                    'a' => 'হ্যাঁ, বিকাশ, নগদ, রকেট, কার্ড এবং কিস্তির (Installment) সুবিধায় খুব সহজেই ভর্তি হওয়া যায়।'
                ]
            ], JSON_UNESCAPED_UNICODE)
        ];

        foreach ($defaults as $k => $v) {
            SiteSetting::set($k, $v, $group);
        }

        return redirect()->route('admin.training-page.index')
            ->with('success', 'ট্রেনিং পেজের ডিফল্ট সেটিংস সফলভাবে রিস্টোর করা হয়েছে!');
    }
}
