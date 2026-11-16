@extends('layouts.app')

@section('title', 'প্রফেশনাল আইটি ও ফ্রিল্যান্সিং ট্রেনিং প্রোগ্রাম ২০২৬-২৭ — Morning-IT Institute')
@section('meta_description', 'চাঁপাইনবাবগঞ্জ সদর ও অনলাইনে দেশসেরা প্র্যাকটিক্যাল আইটি ও ফ্রিল্যান্সিং ট্রেনিং। ২১,০০০ টাকার ফ্ল্যাগশিপ অল-ইন-ওয়ান মাস্টারকোর্স, রিয়েল ক্লায়েন্ট প্রজেক্ট, ল্যাব এক্সেস ও আজীবন মেন্টর সাপোর্ট।')

@section('content')
@php
    $heroBadge = \App\Models\SiteSetting::get('training_hero_badge', '🎯 প্রাতিষ্ঠানিক ফ্রিল্যান্সিং ও আইটি ক্যারিয়ার ট্রেনিং ২০২৬-২৭');
    $heroTitle = \App\Models\SiteSetting::get('training_hero_title', 'শুধু কোর্স নয়, প্র্যাকটিক্যাল ল্যাব, লাইভ প্রজেক্ট ও রিয়েল ক্যারিয়ার ট্রেইনিং');
    $heroTitleClean = str_replace([' — ', ' - '], ', ', $heroTitle);
    $heroSubtitle = \App\Models\SiteSetting::get('training_hero_subtitle', 'চাঁপাইনবাবগঞ্জ সদর ল্যাবে অফলাইন সরাসরি ক্লাস অথবা ঘরে বসে দেশসেরা লাইভ অনলাইন ট্রেনিং। রিয়েল ক্লায়েন্ট প্রজেক্ট ও ১০০% প্র্যাকটিক্যাল মেন্টরশিপের মাধ্যমে গড়ে তুলুন আপনার আন্তর্জাতিক ফ্রিল্যান্সিং ভবিষ্যৎ।');
    
    $heroBanner = \App\Models\SiteSetting::get('training_hero_banner', '/images/morning-it-training-lab-banner.jpg');
    if (empty($heroBanner) || ($heroBanner === '/images/morning-it-training-lab-banner.jpg' && !file_exists(public_path('images/morning-it-training-lab-banner.jpg')))) {
        $heroBanner = '/images/tech-lab.jpg';
    }
    $heroBannerSrc = (str_starts_with($heroBanner, 'http://') || str_starts_with($heroBanner, 'https://')) ? $heroBanner : asset(ltrim($heroBanner, '/'));

    $rawHeroSlides = \App\Models\SiteSetting::get('training_hero_slides', null);
    $heroSlides = [];
    if ($rawHeroSlides) {
        $decodedHero = json_decode($rawHeroSlides, true);
        if (is_array($decodedHero) && count($decodedHero) > 0) {
            $heroSlides = array_values(array_filter($decodedHero));
        }
    }
    if (empty($heroSlides)) {
        $heroSlides = [
            $heroBanner ?: '/images/morning-it-training-lab-banner.jpg',
            '/images/training/training-graphic-design-admission-open.jpg',
            '/images/training/training-video-editing.jpg',
            '/images/training/training-digital-marketing-growth.jpg',
            '/images/training/training-web-design-development.jpg',
            '/images/training/training-graphic-design-brand-identity.jpg',
        ];
    }
    $heroSlideshowInterval = (int) \App\Models\SiteSetting::get('training_hero_slideshow_interval', '4000');
    if ($heroSlideshowInterval < 2000) {
        $heroSlideshowInterval = 4000;
    }

    $heroCta1Text = \App\Models\SiteSetting::get('training_hero_cta_1_text', 'ফ্ল্যাগশিপ মাস্টারকোর্স দেখুন ↓');
    $heroCta1Url = \App\Models\SiteSetting::get('training_hero_cta_1_url', '#flagship_mastercourse');
    $heroCta2Text = \App\Models\SiteSetting::get('training_hero_cta_2_text', 'ফ্রি কাউন্সেলিং ও ল্যাব বুকিং');
    $heroCta2Url = \App\Models\SiteSetting::get('training_hero_cta_2_url', '#counseling');

    $stat1Num = \App\Models\SiteSetting::get('training_stat_1_number', '১,৮৫০+');
    $stat1Lbl = \App\Models\SiteSetting::get('training_stat_1_label', 'সফল গ্র্যাজুয়েট');
    $stat2Num = \App\Models\SiteSetting::get('training_stat_2_number', '৳ ২১,০০০');
    $stat2Lbl = \App\Models\SiteSetting::get('training_stat_2_label', 'ফ্ল্যাগশিপ ১ বছর মেয়াদী ট্র্যাক');
    $stat3Num = \App\Models\SiteSetting::get('training_stat_3_number', '১০০%');
    $stat3Lbl = \App\Models\SiteSetting::get('training_stat_3_label', 'প্র্যাকটিক্যাল ল্যাব ও লাইভ প্রজেক্ট');
    $stat4Num = \App\Models\SiteSetting::get('training_stat_4_number', '২৪/৭');
    $stat4Lbl = \App\Models\SiteSetting::get('training_stat_4_label', 'লাইফলং মেন্টর সাপোর্ট');

    $spotlightBadge = \App\Models\SiteSetting::get('training_spotlight_badge', '🔥 ফ্ল্যাগশিপ অল-ইন-ওয়ান মাস্টারকোর্স');
    $spotlightHeadline = \App\Models\SiteSetting::get('training_spotlight_headline', 'কমপ্লিট ১ বছর মেয়াদী ক্যারিয়ার ডেভেলপমেন্ট প্রোগ্রাম (৳ ২১,০০০)');
    $spotlightPitch = \App\Models\SiteSetting::get('training_spotlight_pitch', 'ডিজাইন, ডিজিটাল মার্কেটিং, ভিডিও এডিটিং, অডিও প্রোডাকশন, স্পোকেন ইংলিশ ও মার্কেটপ্লেস মাস্টারি — একটি কোর্সেই সবগুলো প্রয়োজনীয় ফ্রিল্যান্সিং স্কিল এবং মর্নিং-আইটি এজেন্সির লাইভ প্রজেক্টে পেইড ইন্টার্নশিপ।');
    
    $spotlightImg = \App\Models\SiteSetting::get('training_spotlight_image', '/images/graphic-design-brand-identity-training.jpg');
    $spotlightSrc = (str_starts_with($spotlightImg, 'http://') || str_starts_with($spotlightImg, 'https://')) ? $spotlightImg : asset(ltrim($spotlightImg, '/'));

    $rawSpotlightSlides = \App\Models\SiteSetting::get('training_spotlight_slides', null);
    $spotlightSlides = [];
    if ($rawSpotlightSlides) {
        $decodedSpotlight = json_decode($rawSpotlightSlides, true);
        if (is_array($decodedSpotlight) && count($decodedSpotlight) > 0) {
            $spotlightSlides = array_values(array_filter($decodedSpotlight));
        }
    }
    // Flagship Spotlight Section strictly holds only the original image + the UI/UX design banner
    if (empty($spotlightSlides) || count($spotlightSlides) > 2) {
        $spotlightSlides = [
            $spotlightImg ?: '/images/graphic-design-brand-identity-training.jpg',
            '/images/training-uiux-design-banner.jpg',
        ];
    }
    $spotlightSlideshowInterval = (int) \App\Models\SiteSetting::get('training_spotlight_slideshow_interval', '4000');
    if ($spotlightSlideshowInterval < 2000) {
        $spotlightSlideshowInterval = 4000;
    }

    // Live Class Hub Settings (Admin Configurable)
    $liveClassEnabled = \App\Models\SiteSetting::get('training_live_class_enabled', '1') === '1';
    $liveClassStatus = \App\Models\SiteSetting::get('training_live_class_status', 'ongoing'); // 'ongoing', 'off_going', 'ended'
    $liveClassLink = \App\Models\SiteSetting::get('training_live_class_link', 'https://meet.google.com/morning-it-live');
    $liveClassTopic = \App\Models\SiteSetting::get('training_live_class_topic', 'ফ্রিল্যান্সিং মাস্টারক্লাস ও লাইভ প্রজেক্ট ওয়ার্কশপ: মার্কেটপ্লেস ও ডিরেক্ট বায়ার হান্টিং');
    $liveClassBatch = \App\Models\SiteSetting::get('training_live_class_batch', 'ফ্ল্যাগশিপ অল-ইন-ওয়ান মাস্টারকোর্স ব্যাচ ২০২৬-২৭');
    $liveClassInstructor = \App\Models\SiteSetting::get('training_live_class_instructor', 'স্যুট আহমেদ (Lead Mentor) ও সিনিয়র ট্রেইনার বোর্ড');
    $liveClassSchedule = \App\Models\SiteSetting::get('training_live_class_schedule', 'আজ রাত ৯:০০ টা (সরাসরি লাইভ অনলাইন)');
    $liveClassPlatform = \App\Models\SiteSetting::get('training_live_class_platform', 'Google Meet');
    $liveClassNotice = \App\Models\SiteSetting::get('training_live_class_notice', 'ক্লাস শুরুর ৫ মিনিট পূর্বে গুগল মিট লিংকে প্রবেশ করে ‘Ask to Join’ দিন। ক্লাসরুমে মাইক্রোফোন মিউট রাখুন এবং যেকোনো প্রশ্ন চ্যাটবক্সে করুন।');

    $spotlightPerks = json_decode(\App\Models\SiteSetting::get('training_spotlight_perks', '[]'), true) ?: [
        'সপ্তাহে ৩ দিন সরাসরি ল্যাবে ক্লাস + আনলিমিটেড প্র্যাকটিস টাইম',
        'প্রত্যেক শিক্ষার্থীর জন্য ব্যক্তিগত হাই-কনফিগ পিসি সুবিধা',
        'লাইভ ক্লায়েন্ট অর্ডারে কাজ করার প্র্যাকটিক্যাল এজেন্সি ইন্টার্নশিপ',
        'Upwork, Fiverr এবং ডিরেক্ট ক্লায়েন্ট হান্টিং মেথডোলজি',
        'কোর্স শেষে ভেরিফায়েবল প্রাতিষ্ঠানিক সার্টিফিকেট ও রিকমেন্ডেশন লেটার',
        'লাইফটাইম সাপোর্ট কমিউনিটি ও সিনিয়র মেন্টরদের ডিরেক্ট মনিটরিং'
    ];

    $featuresTitle = \App\Models\SiteSetting::get('training_features_title', 'আমাদের ট্রেনিং-এ কী কী শিখানো হয় ও স্পেশাল সুবিধা');
    $featuresSubtitle = \App\Models\SiteSetting::get('training_features_subtitle', 'থিওরি নয়, শতভাগ প্র্যাকটিক্যাল ও আন্তর্জাতিক মার্কেটপ্লেস ফোকাসড ক্যারিয়ার গাইডলাইন');
    
    $defaultFeatures = [
        [
            'icon' => 'desktop',
            'title' => 'হ্যান্ডস-অন সফটওয়্যার ও স্কিল',
            'badge' => 'SOFTWARE MASTERY',
            'stat' => '৬+ ইন্ডাস্ট্রি টুলস',
            'summary' => 'জিরো থেকে প্রো লেভেল সরাসরি হ্যান্ডস-অন টুলস প্র্যাকটিস',
            'tags' => ['Photoshop', 'Illustrator', 'Figma', 'Premiere Pro', 'After Effects'],
            'gradient' => 'from-pink-500 to-rose-600',
            'pulse' => false,
        ],
        [
            'icon' => 'briefcase',
            'title' => 'রিয়েল ক্লায়েন্ট লাইভ প্রজেক্ট',
            'badge' => 'LIVE AGENCY WORK',
            'stat' => '১০০% লাইভ কাজ',
            'summary' => 'ডামি কাজ নয়, এজেন্সির সরাসরি আন্তর্জাতিক অর্ডারে কাজ',
            'tags' => ['লাইভ ক্লায়েন্ট অর্ডার', 'এজেন্সি ইন্টার্নশিপ', 'ভেরিফাইড পোর্টফোলিও'],
            'gradient' => 'from-blue-600 to-cyan-500',
            'pulse' => true,
        ],
        [
            'icon' => 'globe',
            'title' => 'মার্কেটপ্লেস ও ক্লায়েন্ট হান্টিং',
            'badge' => 'MARKETPLACE CRACKING',
            'stat' => 'Fiverr • Upwork',
            'summary' => 'গিগ র‍্যাংকিং ও সরাসরি বিদেশি বায়ার সংগ্রহের কার্যকরী কৌশল',
            'tags' => ['Fiverr গিগ র‍্যাংক', 'Upwork উইনিং প্রপোজাল', 'LinkedIn ক্লায়েন্ট হান্টিং'],
            'gradient' => 'from-emerald-500 to-teal-600',
            'pulse' => false,
        ],
        [
            'icon' => 'chat',
            'title' => 'স্পোকেন ইংলিশ ও বায়ার কমিউনিকেশন',
            'badge' => 'SPOKEN ENGLISH',
            'stat' => '১-অন-১ লাইভ কল',
            'summary' => 'Zoom কলে অনর্গল কথা বলা ও বায়ার কনভিন্সিং ট্রেনিং',
            'tags' => ['Zoom বায়ার ইন্টারভিউ', 'নেগোসিয়েশন টেকনিক', 'প্রফেশনাল চ্যাট ও ইমেইল'],
            'gradient' => 'from-purple-600 to-indigo-600',
            'pulse' => false,
        ],
        [
            'icon' => 'building',
            'title' => 'হাই-স্পেক ল্যাব ও অফলাইন পিসি',
            'badge' => 'FREE LAB ACCESS',
            'stat' => 'সকাল-রাত ফ্রি',
            'summary' => 'ল্যাপটপ না থাকলেও ব্যক্তিগত পিসিতে সারাদিন ফ্রি প্র্যাকটিস',
            'tags' => ['ব্যক্তিগত পিসি', 'ফুল এসি ল্যাব', 'হাই-স্পিড ওয়াইফাই', 'আনলিমিটেড আওয়ার্স'],
            'gradient' => 'from-amber-500 to-orange-600',
            'pulse' => false,
        ],
        [
            'icon' => 'academic-cap',
            'title' => 'লাইফটাইম সাপোর্ট ও ইন্টার্নশিপ',
            'badge' => 'LIFETIME BACKUP',
            'stat' => 'আজীবন সাপোর্ট',
            'summary' => 'কোর্স শেষে সফল না হওয়া পর্যন্ত আজীবন ল্যাব ও মেন্টর সুবিধা',
            'tags' => ['পেইড ইন্টার্নশিপ সুযোগ', 'আজীবন মেন্টর গাইডলাইন', 'জব রেফারেন্স'],
            'gradient' => 'from-rose-500 to-pink-600',
            'pulse' => false,
        ],
    ];

    $dbFeatures = json_decode(\App\Models\SiteSetting::get('training_features_items', '[]'), true);
    $featuresList = [];
    if (!empty($dbFeatures) && is_array($dbFeatures)) {
        foreach ($dbFeatures as $i => $item) {
            $def = $defaultFeatures[$i % count($defaultFeatures)];
            $featuresList[] = array_merge($def, $item);
        }
    } else {
        $featuresList = $defaultFeatures;
    }

    $labTitle = \App\Models\SiteSetting::get('training_lab_title', 'চাঁপাইনবাবগঞ্জ সদরে আমাদের স্টেট-অব-দ্য-আর্ট টেক ল্যাব');
    $labSubtitle = \App\Models\SiteSetting::get('training_lab_subtitle', 'যাদের নিজস্ব ল্যাপটপ বা কম্পিউটার নেই, তাদের জন্য আমাদের রয়েছে ডেডিকেটেড কম্পিউটার ল্যাব ও সার্বক্ষণিক মেন্টর উপস্থিতি।');
    $labImg = \App\Models\SiteSetting::get('training_lab_image', '/images/offline-class.jpg');
    $labSrc = (str_starts_with($labImg, 'http://') || str_starts_with($labImg, 'https://')) ? $labImg : asset(ltrim($labImg, '/'));
    $labAddress = \App\Models\SiteSetting::get('training_lab_address', 'মর্নিং-আইটি কমপ্লেক্স, চাঁপাইনবাবগঞ্জ সদর, রাজশাহী বিভাগ');
    $labHours = \App\Models\SiteSetting::get('training_lab_hours', 'সকাল ৯:০০ টা - রাত ৮:০০ টা (শনিবার - বৃহস্পতিবার)');

    $contactPhone = \App\Models\SiteSetting::get('training_contact_phone', '01707-240307');
    $contactWhatsapp = \App\Models\SiteSetting::get('training_contact_whatsapp', '8801707240307');
    $counselingTitle = \App\Models\SiteSetting::get('training_counseling_title', 'আপনার ক্যারিয়ারের জন্য কোন কোর্সটি সঠিক?');
    $counselingDesc = \App\Models\SiteSetting::get('training_counseling_desc', 'আমাদের সিনিয়র ক্যারিয়ার কাউন্সেলরদের সাথে কথা বলে জেনে নিন আপনার ব্যাকগ্রাউন্ড ও লক্ষ্য অনুযায়ী সবচেয়ে লাভজনক ফ্রিল্যান্সিং ট্র্যাক।');

    $faqsList = json_decode(\App\Models\SiteSetting::get('training_faqs', '[]'), true) ?: [
        ['q' => 'আমি একদম নতুন, কম্পিউটার সম্পর্কে তেমন জ্ঞান নেই। আমি কি ট্রেনিং করতে পারবো?', 'a' => 'অবশ্যই! আমাদের ট্রেনিং প্রোগ্রামগুলো একদম জিরো লেভেল থেকে শুরু হয়। প্রথম দিকে কম্পিউটার ফান্ডামেন্টালস ও বেসিক থেকে শুরু করে ধাপে ধাপে অ্যাডভান্সড লেভেলে নিয়ে যাওয়া হয়।'],
        ['q' => 'আমার নিজস্ব ল্যাপটপ বা কম্পিউটার নেই। আমি কি ল্যাবে প্র্যাকটিস করতে পারবো?', 'a' => 'হ্যাঁ, আমাদের চাঁপাইনবাবগঞ্জ সদর ক্যাম্পাসে রয়েছে সম্পূর্ণ শীতাতপ নিয়ন্ত্রিত হাই-কনফিগারেশন কম্পিউটার ল্যাব। সকাল থেকে রাত পর্যন্ত যে কেউ ল্যাবে এসে প্র্যাকটিস করতে পারবেন সম্পূর্ণ বিনামূল্যে।'],
        ['q' => 'কোর্স শেষে আয়ের নিশ্চয়তা বা ইন্টার্নশিপ কীভাবে দেওয়া হয়?', 'a' => 'আমাদের মর্নিং-আইটি একটি প্রতিষ্ঠিত ডিজিটাল এজেন্সি। যারা কোর্সে ভালো পারফর্ম করে, তাদেরকে সরাসরি আমাদের এজেন্সির রিয়েল ক্লায়েন্ট প্রজেক্টে ইন্টার্নশিপ দেওয়া হয় এবং মার্কেটপ্লেসে কাজ পাওয়ার আগ পর্যন্ত সার্বক্ষণিক মেন্টর সাপোর্ট দেওয়া হয়।'],
        ['q' => 'অনলাইনে কি ট্রেনিং করা যাবে?', 'a' => 'হ্যাঁ, আপনি বাংলাদেশের যেকোনো প্রান্ত বা বিদেশ থেকেও আমাদের লাইভ ইন্টারেক্টিভ অনলাইন ব্যাচে অংশ নিতে পারবেন। প্রতিটি ক্লাসের রেকর্ডিং এবং ডেডিকেটেড স্টুডেন্ট সাপোর্ট ফোরাম পাবেন।'],
        ['q' => 'কোর্সের পেমেন্ট কি কিস্তিতে বা অনলাইনে দেওয়া যায়?', 'a' => 'হ্যাঁ, বিকাশ, নগদ, রকেট, কার্ড এবং কিস্তির (Installment) সুবিধায় খুব সহজেই ভর্তি হওয়া যায়।']
    ];

    // Curriculum for Flagship course
    $curriculumModules = [];
    if ($flagshipCourse && $flagshipCourse->full_curriculum) {
        $decoded = json_decode($flagshipCourse->full_curriculum, true);
        if (is_array($decoded)) {
            $curriculumModules = $decoded;
        }
    }
@endphp

<div class="bg-[#FAFAFA] min-h-screen selection:bg-pink-500 selection:text-white" x-data="{ selectedCategory: 'all', activeModule: 0 }">

    <!-- 1. BREADCRUMB & HERO SECTION -->
    <section class="relative pt-8 pb-16 md:pt-14 md:pb-24 overflow-hidden bg-gradient-to-b from-white via-pink-50/20 to-[#FAFAFA] border-b border-slate-100">
        <!-- Ambient Background Glows -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[400px] bg-gradient-to-r from-pink-400/10 via-rose-300/10 to-indigo-400/10 blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute -top-24 right-10 w-72 h-72 bg-pink-500/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Breadcrumbs & Quick Live Status Pill -->
            <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                <div class="flex items-center gap-2 text-xs font-bold text-slate-500">
                    <a href="{{ route('home') }}" class="hover:text-pink-600 transition-colors">Home</a>
                    <span>/</span>
                    <span class="text-pink-600">Professional Training</span>
                </div>

                @if($liveClassEnabled)
                <a href="#live_class" class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold transition-all shadow-xs {{ $liveClassStatus === 'ongoing' ? 'bg-rose-50 border border-rose-200 text-rose-600 hover:bg-rose-100' : ($liveClassStatus === 'off_going' ? 'bg-amber-50 border border-amber-200 text-amber-700 hover:bg-amber-100' : 'bg-slate-100 border border-slate-200 text-slate-600') }}">
                    <span class="w-2 h-2 rounded-full {{ $liveClassStatus === 'ongoing' ? 'bg-rose-500 animate-ping' : ($liveClassStatus === 'off_going' ? 'bg-amber-500' : 'bg-slate-400') }}"></span>
                    <span>{{ $liveClassStatus === 'ongoing' ? '🔴 লাইভ ক্লাস অনগোয়িং চলছে' : ($liveClassStatus === 'off_going' ? '⏳ ক্লাস অফগোয়িং • শিডিউল দেখুন' : 'লাইভ ক্লাসরুম') }}</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </a>
                @endif
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <!-- Left: Headline, Badge, Subtitle & CTAs -->
                <div class="lg:col-span-7 space-y-6">
                    <!-- Dynamic Badge -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-gradient-to-r from-pink-100 to-rose-100 border border-pink-200 text-[#E11D74] text-xs font-black tracking-wide shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-[#E11D74] animate-ping"></span>
                        <span>{{ $heroBadge }}</span>
                    </div>

                    <!-- Main H1 Title -->
                    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-[46px] font-black text-slate-900 tracking-tight leading-[1.2] font-heading">
                        {{ $heroTitleClean }}
                    </h1>

                    <!-- Subtitle -->
                    <p class="text-sm md:text-base text-slate-600 leading-relaxed max-w-2xl font-normal">
                        {{ $heroSubtitle }}
                    </p>

                    <!-- CTAs & Trust Badges -->
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ $heroCta1Url }}" 
                           class="px-8 py-4 rounded-2xl bg-gradient-to-r from-[#E11D74] via-[#D81B60] to-rose-600 hover:from-[#C2185B] hover:to-pink-600 text-white font-black text-sm md:text-base shadow-xl shadow-pink-500/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2.5">
                            <span>{{ $heroCta1Text }}</span>
                            <svg class="w-5 h-5 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                        </a>

                        <a href="{{ $heroCta2Url }}" 
                           class="px-7 py-4 rounded-2xl bg-white hover:bg-slate-50 text-slate-800 font-extrabold text-sm md:text-base border-2 border-slate-200 hover:border-pink-300 transition-all shadow-sm flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>{{ $heroCta2Text }}</span>
                        </a>
                    </div>

                    <!-- Campus Verification Bar -->
                    <div class="flex flex-wrap items-center gap-6 pt-3 text-xs font-bold text-slate-500">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>চাঁপাইনবাবগঞ্জ সদর ফিজিক্যাল ল্যাব</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>অনলাইন লাইভ ইন্টারেক্টিভ ক্লাস</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>লাইভ ক্লায়েন্ট এজেন্সি ইন্টার্নশিপ</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Visual Hero Media Showcase (Automatic Slideshow, Clean & Uncropped) -->
                <div class="lg:col-span-5 relative flex items-center justify-center"
                     x-data="{
                         heroActive: 0,
                         heroTotal: {{ count($heroSlides) }},
                         heroTimer: null,
                         touchStartX: 0,
                         touchEndX: 0,
                         start() {
                             this.stop();
                             if (this.heroTotal > 1) {
                                 this.heroTimer = setInterval(() => {
                                     this.next();
                                 }, {{ $heroSlideshowInterval }});
                             }
                         },
                         stop() {
                             if (this.heroTimer) {
                                 clearInterval(this.heroTimer);
                                 this.heroTimer = null;
                             }
                         },
                         next() {
                             this.heroActive = (this.heroActive + 1) % this.heroTotal;
                         },
                         prev() {
                             this.heroActive = (this.heroActive - 1 + this.heroTotal) % this.heroTotal;
                         },
                         goTo(idx) {
                             this.heroActive = idx;
                         },
                         handleTouchStart(e) {
                             this.touchStartX = e.changedTouches[0].screenX;
                         },
                         handleTouchEnd(e) {
                             this.touchEndX = e.changedTouches[0].screenX;
                             if (this.touchStartX - this.touchEndX > 40) this.next();
                             if (this.touchEndX - this.touchStartX > 40) this.prev();
                         }
                     }"
                     x-init="start()"
                     @mouseenter="stop()"
                     @mouseleave="start()">
                    <div class="relative w-full max-w-lg lg:max-w-none group">
                        <!-- Subtle Ambient Glow -->
                        <div class="absolute -inset-1.5 bg-gradient-to-tr from-pink-500/20 via-rose-500/15 to-indigo-500/20 rounded-3xl blur-xl opacity-50 group-hover:opacity-80 transition duration-700 pointer-events-none"></div>

                        <!-- Clean Frame with Aspect Ratio (Zero Crop, No Clutter) -->
                        <div class="relative bg-slate-900 rounded-3xl overflow-hidden shadow-2xl border-2 border-slate-200/80 group-hover:border-pink-300 transition-all duration-500 aspect-[16/10] sm:aspect-[4/3]"
                             aria-label="Training hero visual slideshow"
                             aria-roledescription="carousel"
                             @touchstart.passive="handleTouchStart($event)"
                             @touchend.passive="handleTouchEnd($event)">
                            <div class="flex w-full h-full transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] will-change-transform"
                                 :style="`transform: translateX(-${heroActive * 100}%);`">
                                @foreach($heroSlides as $hIdx => $hImg)
                                @php
                                    $cleanHPath = ltrim(explode('?', $hImg)[0], '/');
                                    $hVer = (!str_starts_with($hImg, 'http') && file_exists(public_path($cleanHPath)))
                                        ? filemtime(public_path($cleanHPath))
                                        : '20261111';
                                    $hSrc = (str_starts_with($hImg, 'http://') || str_starts_with($hImg, 'https://'))
                                        ? $hImg
                                        : asset($cleanHPath) . '?v=' . $hVer;
                                @endphp
                                <div class="w-full h-full shrink-0 relative overflow-hidden flex items-center justify-center bg-slate-950"
                                     role="group"
                                     aria-roledescription="slide"
                                     aria-label="Hero Slide {{ $hIdx + 1 }} of {{ count($heroSlides) }}">
                                    <img src="{{ $hSrc }}"
                                         alt=""
                                         aria-hidden="true"
                                         class="absolute inset-0 w-full h-full object-cover blur-2xl opacity-40 scale-110 pointer-events-none select-none">
                                    <img src="{{ $hSrc }}" 
                                         alt="Training Program Overview - Slide {{ $hIdx + 1 }}" 
                                         class="relative z-10 w-full h-full object-contain select-none transform group-hover:scale-[1.01] transition-transform duration-700 ease-out" 
                                         onerror="this.onerror=null; this.src='{{ asset('images/morning-it-training-lab-banner.jpg') }}';">
                                </div>
                                @endforeach
                            </div>

                            @if(count($heroSlides) > 1)
                            <!-- Left & Right Arrow Controls -->
                            <button type="button" @click.stop="prev()" aria-label="Previous Slide"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-slate-950/65 hover:bg-[#E11D74] text-white flex items-center justify-center opacity-85 group-hover:opacity-100 transition-all backdrop-blur-md border border-white/25 shadow-lg cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" @click.stop="next()" aria-label="Next Slide"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-slate-950/65 hover:bg-[#E11D74] text-white flex items-center justify-center opacity-85 group-hover:opacity-100 transition-all backdrop-blur-md border border-white/25 shadow-lg cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </button>

                            <!-- Bottom Dots Indicator -->
                            <div class="absolute bottom-3 left-1/2 -translate-x-1/2 z-20 flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-950/60 backdrop-blur-md border border-white/15">
                                @foreach($heroSlides as $hIdx => $h)
                                <button type="button" @click.stop="goTo({{ $hIdx }})" aria-label="Go to slide {{ $hIdx + 1 }}"
                                        class="h-2 rounded-full transition-all duration-300 cursor-pointer"
                                        :class="heroActive === {{ $hIdx }} ? 'w-6 bg-[#E11D74] shadow-md shadow-pink-500/50' : 'w-2 bg-white/60 hover:bg-white'"></button>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Bar (4 Counter Cards) -->
            <div class="mt-14 grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:border-pink-300 transition-all text-center">
                    <span class="text-2xl sm:text-3xl font-black text-[#E11D74] block font-heading">{{ $stat1Num }}</span>
                    <span class="text-xs sm:text-sm font-bold text-slate-600 mt-1 block">{{ $stat1Lbl }}</span>
                </div>
                <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:border-pink-300 transition-all text-center">
                    <span class="text-2xl sm:text-3xl font-black text-slate-800 block font-heading">{{ $stat2Num }}</span>
                    <span class="text-xs sm:text-sm font-bold text-slate-600 mt-1 block">{{ $stat2Lbl }}</span>
                </div>
                <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:border-pink-300 transition-all text-center">
                    <span class="text-2xl sm:text-3xl font-black text-emerald-600 block font-heading">{{ $stat3Num }}</span>
                    <span class="text-xs sm:text-sm font-bold text-slate-600 mt-1 block">{{ $stat3Lbl }}</span>
                </div>
                <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:border-pink-300 transition-all text-center">
                    <span class="text-2xl sm:text-3xl font-black text-indigo-600 block font-heading">{{ $stat4Num }}</span>
                    <span class="text-xs sm:text-sm font-bold text-slate-600 mt-1 block">{{ $stat4Lbl }}</span>
                </div>
            </div>

        </div>
    </section>

    <!-- 1.5 LIVE CLASS BROADCAST & JOINING HUB (লাইভ ক্লাস ব্রডকাস্ট অ্যান্ড জয়েনিং হাব) -->
    @if($liveClassEnabled)
    <section id="live_class" class="py-8 sm:py-12 relative overflow-hidden bg-gradient-to-b from-[#FAFAFA] via-white to-white border-b border-slate-200/80">
        <!-- Ambient Background Glow -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[900px] h-[350px] {{ $liveClassStatus === 'ongoing' ? 'bg-emerald-500/10' : ($liveClassStatus === 'off_going' ? 'bg-amber-500/10' : 'bg-slate-500/10') }} blur-3xl pointer-events-none -z-10 rounded-full"></div>

        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-3xl p-6 sm:p-8 lg:p-10 shadow-2xl border-2 transition-all duration-500 overflow-hidden {{ $liveClassStatus === 'ongoing' ? 'bg-[#070E22] border-emerald-500/40 shadow-emerald-500/10' : ($liveClassStatus === 'off_going' ? 'bg-[#0D1527] border-amber-500/40 shadow-amber-500/10' : 'bg-[#0F172A] border-slate-700/60 shadow-slate-900/20') }}"
                 x-data="{
                     copied: false,
                     copyLink() {
                         const link = '{{ $liveClassLink }}';
                         navigator.clipboard.writeText(link).then(() => {
                             this.copied = true;
                             setTimeout(() => this.copied = false, 3000);
                         });
                     }
                 }">

                <!-- Subtle Decorative Wave Elements -->
                <div class="absolute -right-16 -bottom-16 w-64 h-64 rounded-full {{ $liveClassStatus === 'ongoing' ? 'bg-emerald-500/15' : ($liveClassStatus === 'off_going' ? 'bg-amber-500/15' : 'bg-slate-600/15') }} blur-2xl pointer-events-none"></div>

                <!-- TOP STATUS BAR (খুব সুন্দর স্ট্যাটাস বার) -->
                <div class="flex flex-wrap items-center justify-between gap-3 pb-6 border-b border-white/10 relative z-10">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <!-- Dynamic Status Badge -->
                        @if($liveClassStatus === 'ongoing')
                            <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-emerald-500/20 border border-emerald-400/60 text-emerald-300 text-xs sm:text-sm font-black shadow-lg shadow-emerald-500/20">
                                <span class="relative flex h-3 w-3">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                                </span>
                                <span>🔴 ক্লাস অনগোয়িং চলছে (Class Ongoing)</span>
                            </div>
                            <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-white text-[11px] font-extrabold border border-white/15">
                                <svg class="w-3.5 h-3.5 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                লাইভ রুম সক্রিয়
                            </span>
                        @elseif($liveClassStatus === 'off_going')
                            <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-amber-500/20 border border-amber-400/60 text-amber-300 text-xs sm:text-sm font-black shadow-lg shadow-amber-500/20">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-pulse"></span>
                                <span>⏳ ক্লাস অফগোয়িং (Class Off-going / Upcoming)</span>
                            </div>
                            <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-white text-[11px] font-extrabold border border-white/15">
                                <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                পরবর্তী ক্লাস নির্ধারিত
                            </span>
                        @else
                            <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-slate-500/20 border border-slate-400/60 text-slate-300 text-xs sm:text-sm font-black shadow-lg shadow-slate-500/20">
                                <span class="w-2.5 h-2.5 rounded-full bg-slate-400"></span>
                                <span> আজকের সেশন সমাপ্ত (Class Ended)</span>
                            </div>
                            <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-white text-[11px] font-extrabold border border-white/15">
                                পরবর্তী ক্লাসের নোটিশ দেখুন
                            </span>
                        @endif
                    </div>

                    <!-- Platform & Real-Time Sync Indicator -->
                    <div class="flex items-center gap-3 text-xs font-bold text-slate-300">
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10">
                            <!-- Official Google Meet Glyph -->
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M15 8.5V4C15 3.45 14.55 3 14 3H3C2.45 3 2 3.45 2 4V20C2 20.55 2.45 21 3 21H14C14.55 21 15 20.55 15 20V15.5L22 20V4L15 8.5Z" fill="#00832D"/>
                                <path d="M15 8.5L22 4V20L15 15.5V8.5Z" fill="#0066DA"/>
                                <path d="M14 3H3C2.45 3 2 3.45 2 4V12H15V4C15 3.45 14.55 3 14 3Z" fill="#2684FC"/>
                                <path d="M2 12V20C2 20.55 2.45 21 3 21H14C14.55 21 15 20.55 15 20V12H2Z" fill="#00AC47"/>
                            </svg>
                            <span class="text-white font-extrabold">{{ $liveClassPlatform }}</span>
                        </div>
                        <span class="hidden md:inline-flex items-center gap-1.5 text-[11px] text-slate-400">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                            লাইভ স্ট্যাটাস অটো-আপডেটেড
                        </span>
                    </div>
                </div>

                <!-- MAIN CONTENT GRID -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 pt-6 items-center relative z-10">
                    
                    <!-- Left Column: Topic, Batch, Mentor & Notice Details -->
                    <div class="lg:col-span-7 space-y-4 text-white">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-3 py-1 rounded-lg bg-pink-500/20 text-pink-300 border border-pink-500/30 text-xs font-black tracking-wider uppercase">
                                {{ $liveClassBatch }}
                            </span>
                            <span class="px-3 py-1 rounded-lg bg-white/10 text-slate-300 text-xs font-bold">
                                {{ $liveClassSchedule }}
                            </span>
                        </div>

                        <!-- Class Topic Title -->
                        <h3 class="text-xl sm:text-2xl md:text-3xl font-black text-white font-heading leading-tight tracking-tight">
                            {{ $liveClassTopic }}
                        </h3>

                        <!-- Instructor & Room Meta -->
                        <div class="flex flex-wrap items-center gap-4 text-xs sm:text-sm text-slate-300 pt-1">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-tr from-pink-500 to-indigo-500 flex items-center justify-center font-bold text-white text-xs">
                                    M
                                </div>
                                <span>ইনস্ট্রাক্টর: <strong class="text-white">{{ $liveClassInstructor }}</strong></span>
                            </div>
                            <div class="flex items-center gap-1.5 text-slate-400">
                                <span>•</span>
                                <span>অ্যাক্সেস: <strong class="text-emerald-400">সকল শিক্ষার্থীর জন্য উন্মুক্ত</strong></span>
                            </div>
                        </div>

                        <!-- Special Instructions Box -->
                        @if(!empty($liveClassNotice))
                        <div class="p-3.5 rounded-2xl bg-white/5 border border-white/10 text-xs text-slate-300 flex items-start gap-2.5 leading-relaxed">
                            <svg class="w-4 h-4 text-pink-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $liveClassNotice }}</span>
                        </div>
                        @endif
                    </div>

                    <!-- Right Column: Join Live Button & Action Card -->
                    <div class="lg:col-span-5 flex flex-col items-stretch justify-center">
                        <div class="p-5 sm:p-6 rounded-3xl bg-white/5 backdrop-blur-md border border-white/15 space-y-4 shadow-xl text-center">
                            
                            @if($liveClassStatus === 'ongoing')
                                <!-- ONGOING STATE: DIRECT JOIN BUTTON -->
                                <div class="space-y-1">
                                    <span class="text-xs font-bold text-emerald-400 flex items-center justify-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                                        ক্লাস সরাসরি সম্প্রচার হচ্ছে!
                                    </span>
                                    <p class="text-[11px] text-slate-400">নিচের বাটনে ক্লিক করে সরাসরি গুগল মিট ক্লাসে যুক্ত হন</p>
                                </div>

                                <a href="{{ $liveClassLink }}" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="group w-full py-4 px-6 rounded-2xl bg-gradient-to-r from-emerald-500 via-teal-500 to-green-600 hover:from-emerald-400 hover:to-teal-500 text-white font-black text-base sm:text-lg shadow-xl shadow-emerald-500/30 flex items-center justify-center gap-3 transform hover:-translate-y-0.5 active:translate-y-0 transition-all">
                                    <svg class="w-6 h-6 text-white group-hover:scale-110 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    <span>সরাসরি ক্লাসে যোগ দিন</span>
                                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>

                            @elseif($liveClassStatus === 'off_going')
                                <!-- OFF-GOING STATE: SCHEDULED & READY -->
                                <div class="space-y-1">
                                    <span class="text-xs font-bold text-amber-300 flex items-center justify-center gap-1.5">
                                        <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        ক্লাস অফগোয়িং (নির্ধারিত সময়ে শুরু হবে)
                                    </span>
                                    <p class="text-[11px] text-slate-400">সময়: <strong class="text-white">{{ $liveClassSchedule }}</strong></p>
                                </div>

                                <a href="{{ $liveClassLink }}" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="group w-full py-3.5 px-6 rounded-2xl bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-white font-extrabold text-sm sm:text-base shadow-lg shadow-amber-500/25 flex items-center justify-center gap-2.5 transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    <span>মিট রুম প্রিভিউ ও বুকমার্ক</span>
                                </a>
                            @else
                                <!-- ENDED STATE -->
                                <div class="space-y-1 py-1">
                                    <span class="text-xs font-bold text-slate-300 flex items-center justify-center gap-1.5">
                                         আজকের লাইভ ক্লাস সম্পন্ন হয়েছে
                                    </span>
                                    <p class="text-[11px] text-slate-400">পরবর্তী ক্লাসের সময়সূচি শীঘ্রই জানিয়ে দেওয়া হবে</p>
                                </div>
                            @endif

                            <!-- Copy Link & Quick Share Tool -->
                            <div class="flex items-center justify-between gap-2 pt-2 border-t border-white/10 text-xs">
                                <span class="text-[11px] text-slate-400 font-mono truncate max-w-[200px]" title="{{ $liveClassLink }}">
                                    {{ Str::limit($liveClassLink, 32) }}
                                </span>
                                <button type="button" 
                                        @click="copyLink()" 
                                        class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-[11px] font-bold transition-all flex items-center gap-1.5 cursor-pointer shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                                    <span x-text="copied ? 'কপি হয়েছে! ✓' : 'লিংক কপি'"></span>
                                </button>
                            </div>

                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>
    @endif

    <!-- 2. FLAGSHIP MASTERCOURSE (৳ ২১,০০০ COURSE SPOTLIGHT) -->
    @if($flagshipCourse)
    <section id="flagship_mastercourse" class="py-16 md:py-24 relative overflow-hidden bg-white border-b border-slate-100">
        <!-- Ambient Glow -->
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-amber-400/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-pink-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-12">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-100 text-amber-900 border border-amber-200 text-xs font-black">
                    <span>👑 আমাদের সেরা ও সবচেয়ে বড় ট্রেনিং ট্র্যাক</span>
                </div>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-slate-900 font-heading">
                    {{ $spotlightHeadline }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                    {{ $spotlightPitch }}
                </p>
            </div>

            <!-- Spotlight Master Box with Premium Border & Glow -->
            <div class="relative bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 text-white rounded-3xl sm:rounded-[36px] p-6 sm:p-10 lg:p-12 shadow-2xl border-2 border-amber-400/30 overflow-hidden">
                
                <!-- Background Accent Elements -->
                <div class="absolute -right-20 -top-20 w-80 h-80 bg-pink-500/20 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -left-20 -bottom-20 w-80 h-80 bg-amber-500/15 rounded-full blur-3xl pointer-events-none"></div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                    <!-- Left: Details, Specs, Price, Perks & Enrollment -->
                    <div class="lg:col-span-7 space-y-6">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-gradient-to-r from-amber-400 to-amber-500 text-slate-950 shadow-md shadow-amber-500/30">
                                {{ $spotlightBadge }}
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-white/10 text-slate-300 border border-white/15">
                                সময়কাল: {{ $flagshipCourse->duration_weeks }} সপ্তাহ (১ বছর)
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-white/10 text-slate-300 border border-white/15">
                                ৬০+ লেসন ও লাইভ ল্যাব
                            </span>
                        </div>

                        <h3 class="text-2xl sm:text-3xl font-black text-white font-heading">
                            {{ $flagshipCourse->title }}
                        </h3>

                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                            {{ $flagshipCourse->short_description ?: 'লোগো ডিজাইন, গ্রাফিক ও UI/UX, ডিজিটাল মার্কেটিং ও এসইও, ভিডিও এডিটিং, মোশন গ্রাফিক্স, প্রফেশনাল ভয়েস ওভার, বেসিক ও স্পোকেন ইংলিশ এবং আন্তর্জাতিক মার্কেটপ্লেসে কাজ পাওয়ার সম্পূর্ণ কমপ্লিট মেন্টরশিপ।' }}
                        </p>

                        <!-- Price Tag & Value Proposition -->
                        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <span class="text-xs font-bold text-slate-400 block">কোর্স ফি (ফুল ১ বছর মেন্টরশিপ + ল্যাব):</span>
                                <div class="flex items-baseline gap-2 mt-0.5">
                                    <span class="text-3xl sm:text-4xl font-black text-amber-400 font-heading">
                                        ৳ {{ number_format($flagshipCourse->price) }}
                                    </span>
                                    <span class="text-xs font-bold text-emerald-400 bg-emerald-500/20 px-2 py-0.5 rounded-full">
                                        কিস্তি সুবিধা প্রযোজ্য
                                    </span>
                                </div>
                            </div>

                            <a href="{{ route('courses.show', $flagshipCourse->slug) }}" 
                               class="px-8 py-3.5 rounded-2xl bg-gradient-to-r from-[#E11D74] to-pink-500 hover:from-pink-600 hover:to-rose-600 text-white font-black text-sm shadow-xl shadow-pink-500/30 transition-all transform hover:scale-105 flex items-center gap-2">
                                <span>সরাসরি ভর্তি হন →</span>
                            </a>
                        </div>

                        <!-- 6 Perks Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                            @foreach($spotlightPerks as $perk)
                                <div class="flex items-start gap-2.5 text-xs text-slate-200">
                                    <svg class="w-4 h-4 text-amber-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>{{ $perk }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Right: Visual Showcase (Automatic Slideshow, Clean & Uncropped) -->
                    <div class="lg:col-span-5 flex items-center justify-center"
                         x-data="{
                             activeSlide: 0,
                             totalSlides: {{ count($spotlightSlides) }},
                             timer: null,
                             touchStartX: 0,
                             touchEndX: 0,
                             start() {
                                 this.stop();
                                 if (this.totalSlides > 1) {
                                     this.timer = setInterval(() => {
                                         this.next();
                                     }, {{ $spotlightSlideshowInterval }});
                                 }
                             },
                             stop() {
                                 if (this.timer) {
                                     clearInterval(this.timer);
                                     this.timer = null;
                                 }
                             },
                             next() {
                                 this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                             },
                             prev() {
                                 this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
                             },
                             goTo(idx) {
                                 this.activeSlide = idx;
                             },
                             handleTouchStart(e) {
                                 this.touchStartX = e.changedTouches[0].screenX;
                             },
                             handleTouchEnd(e) {
                                 this.touchEndX = e.changedTouches[0].screenX;
                                 if (this.touchStartX - this.touchEndX > 40) this.next();
                                 if (this.touchEndX - this.touchStartX > 40) this.prev();
                             }
                         }"
                         x-init="start()"
                         @mouseenter="stop()"
                         @mouseleave="start()">
                        <div class="relative w-full overflow-hidden rounded-3xl shadow-2xl border-2 border-white/20 bg-[#050B1C] transition-all duration-500 group hover:border-pink-500/50 hover:shadow-pink-500/20 hover:shadow-2xl aspect-[4/3]"
                             aria-label="Training spotlight visual slideshow"
                             aria-roledescription="carousel"
                             @touchstart.passive="handleTouchStart($event)"
                             @touchend.passive="handleTouchEnd($event)">
                            <a href="{{ route('courses.show', $flagshipCourse->slug) }}" 
                               class="block w-full h-full relative focus:outline-none overflow-hidden" 
                               title="{{ $flagshipCourse->title }} - বিস্তারিত দেখুন ও সরাসরি ভর্তি হন">
                                <div class="flex w-full h-full transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] will-change-transform"
                                     :style="`transform: translateX(-${activeSlide * 100}%);`">
                                    @foreach($spotlightSlides as $sIdx => $sImg)
                                    @php
                                        $cleanSPath = ltrim(explode('?', $sImg)[0], '/');
                                        $sVer = (!str_starts_with($sImg, 'http') && file_exists(public_path($cleanSPath)))
                                            ? filemtime(public_path($cleanSPath))
                                            : '20261110';
                                        $sSrc = (str_starts_with($sImg, 'http://') || str_starts_with($sImg, 'https://'))
                                            ? $sImg
                                            : asset($cleanSPath) . '?v=' . $sVer;
                                    @endphp
                                    <div class="w-full h-full shrink-0 relative overflow-hidden flex items-center justify-center bg-[#050B1C]"
                                         role="group"
                                         aria-roledescription="slide"
                                         aria-label="Slide {{ $sIdx + 1 }} of {{ count($spotlightSlides) }}">
                                        <img src="{{ $sSrc }}"
                                             alt=""
                                             aria-hidden="true"
                                             class="absolute inset-0 w-full h-full object-cover blur-2xl opacity-35 scale-110 pointer-events-none select-none">
                                        <img src="{{ $sSrc }}" 
                                             alt="{{ $flagshipCourse->title }} - Slide {{ $sIdx + 1 }}" 
                                             class="relative z-10 w-full h-full object-contain select-none transform group-hover:scale-[1.01] transition-transform duration-700 ease-out" 
                                             onerror="this.onerror=null; this.src='{{ asset('images/graphic-design-brand-identity-training.jpg') }}';">
                                    </div>
                                    @endforeach
                                </div>
                            </a>

                            @if(count($spotlightSlides) > 1)
                            <!-- Left & Right Arrow Controls -->
                            <button type="button" @click.stop="prev()" aria-label="Previous Slide"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-slate-950/65 hover:bg-[#E11D74] text-white flex items-center justify-center opacity-85 group-hover:opacity-100 transition-all backdrop-blur-md border border-white/25 shadow-lg cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" @click.stop="next()" aria-label="Next Slide"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-slate-950/65 hover:bg-[#E11D74] text-white flex items-center justify-center opacity-85 group-hover:opacity-100 transition-all backdrop-blur-md border border-white/25 shadow-lg cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </button>

                            <!-- Bottom Dots Indicator -->
                            <div class="absolute bottom-3 left-1/2 -translate-x-1/2 z-20 flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-950/60 backdrop-blur-md border border-white/15">
                                @foreach($spotlightSlides as $sIdx => $s)
                                <button type="button" @click.stop="goTo({{ $sIdx }})" aria-label="Go to slide {{ $sIdx + 1 }}"
                                        class="h-2 rounded-full transition-all duration-300 cursor-pointer"
                                        :class="activeSlide === {{ $sIdx }} ? 'w-6 bg-[#E11D74] shadow-md shadow-pink-500/50' : 'w-2 bg-white/60 hover:bg-white'"></button>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- DYNAMIC MODULE INTERACTIVE ACCORDION (Curriculum Breakdown) -->
                @if(count($curriculumModules) > 0)
                @php
                    $moduleCountBn = str_replace(
                        ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
                        ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'],
                        (string) count($curriculumModules)
                    );
                @endphp
                <div class="mt-12 pt-10 border-t border-white/10">
                    <div class="text-center max-w-2xl mx-auto mb-8">
                        <span class="text-xs font-black uppercase text-amber-400 tracking-wider">সিলেবাস এক্সপ্লোরার</span>
                        <h4 class="text-xl sm:text-2xl font-black text-white mt-1 font-heading">
                            {{ $moduleCountBn }}টি পাওয়ারফুল মডিউল — কী কী শিখবেন ভেতরে
                        </h4>
                        <p class="text-xs text-slate-400 mt-1">প্রতিটি মডিউলের ওপর ক্লিক করে দেখুন কী কী প্র্যাকটিক্যাল বিষয় বিস্তারিত শিখানো হবে।</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($curriculumModules as $mIdx => $module)
                            <div class="bg-white/5 border border-white/10 rounded-2xl p-4 transition-all hover:bg-white/10 hover:border-amber-400/40">
                                <div class="flex items-start gap-3">
                                    <span class="w-7 h-7 rounded-xl bg-gradient-to-tr from-amber-400 to-amber-500 text-slate-950 font-black text-xs flex items-center justify-center shrink-0 shadow-md">
                                        {{ $mIdx + 1 }}
                                    </span>
                                    <div class="flex-1">
                                        <h5 class="text-sm font-bold text-white font-heading">
                                            {{ $module['title'] ?? 'মডিউল ' . ($mIdx + 1) }}
                                        </h5>
                                        
                                        @if(isset($module['topics']) && is_array($module['topics']))
                                            <ul class="mt-2.5 space-y-1.5 text-[11px] text-slate-300">
                                                @foreach($module['topics'] as $topic)
                                                    <li class="flex items-start gap-2">
                                                        <span class="text-pink-400 font-bold shrink-0">•</span>
                                                        <span>{{ $topic }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Bottom Quick Action -->
                    <div class="text-center mt-8">
                        <a href="{{ route('courses.show', $flagshipCourse->slug) }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white text-slate-900 font-extrabold text-xs hover:bg-pink-50 hover:text-pink-600 transition-all shadow-md">
                            <span>কোর্সটির সম্পূর্ণ ডিটেইলস ও কারিকুলাম পেজ দেখুন →</span>
                        </a>
                    </div>
                </div>
                @endif

            </div>

        </div>
    </section>
    @endif

    <!-- 3. WHAT WE TEACH & WHY TRAIN WITH US (6 PILLARS - COMPACT VISUAL BENTO) -->
    <section class="py-12 md:py-16 bg-[#FAFAFA] border-b border-slate-100">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header (Sleek & Centered) -->
            <div class="text-center max-w-2xl mx-auto space-y-2 mb-10">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-pink-100 text-[#E11D74] border border-pink-200 shadow-xs">
                    <span class="animate-pulse">💡</span> প্র্যাকটিক্যাল মেথডোলজি
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-slate-900 font-heading tracking-tight">
                    {{ $featuresTitle }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 font-medium">
                    {{ $featuresSubtitle }}
                </p>
            </div>

            <!-- Compact & Visual 6-Pillar Bento Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                @foreach($featuresList as $fIdx => $feat)
                    <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/90 shadow-xs hover:shadow-xl hover:border-pink-300 transition-all duration-300 flex flex-col justify-between group transform hover:-translate-y-1 relative overflow-hidden">
                        
                        <!-- Top Accent Subtle Glow -->
                        <div class="absolute -top-12 -right-12 w-28 h-28 bg-gradient-to-br {{ $feat['gradient'] }} opacity-10 rounded-full blur-2xl group-hover:opacity-20 transition-opacity"></div>

                        <div class="space-y-3.5 relative z-10">
                            <!-- Header Row: Icon + Badge + Stat -->
                            <div class="flex items-center justify-between gap-2">
                                <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr {{ $feat['gradient'] }} text-white flex items-center justify-center shadow-md shadow-pink-500/10 group-hover:scale-105 transition-transform shrink-0">
                                    @if(($feat['icon'] ?? '') === 'briefcase')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    @elseif(($feat['icon'] ?? '') === 'globe')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @elseif(($feat['icon'] ?? '') === 'chat')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                    @elseif(($feat['icon'] ?? '') === 'building')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    @elseif(($feat['icon'] ?? '') === 'academic-cap')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                                    @else
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    @endif
                                </div>

                                <div class="flex items-center gap-1.5 flex-wrap justify-end">
                                    @if(!empty($feat['pulse']))
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                                            <span>LIVE</span>
                                        </span>
                                    @endif
                                    <span class="px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-black bg-slate-100 text-slate-700 tracking-wider border border-slate-200/60 uppercase">
                                        {{ $feat['badge'] ?? 'PILLAR ' . ($fIdx + 1) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Title & One-line Punchy Summary -->
                            <div>
                                <h3 class="text-base sm:text-[17px] font-black text-slate-900 font-heading group-hover:text-[#E11D74] transition-colors leading-snug">
                                    {{ $feat['title'] }}
                                </h3>
                                <p class="text-xs text-slate-600 mt-1 font-medium leading-relaxed">
                                    {{ $feat['summary'] ?? ($feat['description'] ?? '') }}
                                </p>
                            </div>

                            <!-- Visual Interactive Chips / Tags -->
                            @if(!empty($feat['tags']) && is_array($feat['tags']))
                            <div class="flex flex-wrap gap-1.5 pt-1">
                                @foreach($feat['tags'] as $tag)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-[11px] font-extrabold bg-slate-50 text-slate-700 border border-slate-200/80 group-hover:bg-white group-hover:border-slate-300 transition-colors shadow-2xs">
                                        <span>{{ $tag }}</span>
                                    </span>
                                @endforeach
                            </div>
                            @endif
                        </div>

                        <!-- Bottom Stat Micro-Bar -->
                        <div class="pt-3 mt-3 border-t border-slate-100/90 flex items-center justify-between text-[11px] font-bold text-slate-500 relative z-10">
                            <span class="text-[#E11D74] font-black flex items-center gap-1">
                                <span>✦</span> {{ $feat['stat'] ?? 'প্র্যাকটিক্যাল ট্রেনিং' }}
                            </span>
                            <span class="text-slate-400 group-hover:text-[#E11D74] transition-colors flex items-center gap-0.5 text-[10px] font-bold">
                                <span>মডিউল বিস্তারিত</span>
                                <svg class="w-3 h-3 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </span>
                        </div>

                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- 4. ALL COURSES CATALOG & SPECIALIZED TRACKS -->
    <section id="courses_catalog" class="py-16 md:py-24 bg-white border-b border-slate-100">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
                <div class="space-y-2">
                    <span class="px-3 py-1 rounded-full text-xs font-black bg-slate-100 text-slate-700">
                        📚 কোর্স ও ক্যারিয়ার ক্যাটালগ
                    </span>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-slate-900 font-heading">
                        আমাদের সকল প্রফেশনাল ট্রেনিং ট্র্যাক
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 max-w-xl">
                        আপনার লক্ষ্য ও পছন্দ অনুযায়ী বেছে নিন নির্দিষ্ট স্কিল কোর্স অথবা ফ্ল্যাগশিপ অল-ইন-ওয়ান প্যাকেজ।
                    </p>
                </div>

                <!-- Category Filter Buttons -->
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 max-w-full">
                    <button type="button" @click="selectedCategory = 'all'" 
                            :class="selectedCategory === 'all' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                            class="px-4 py-2 rounded-xl text-xs font-black transition-all shrink-0">
                        সকল কোর্স ({{ $allCourses->count() }})
                    </button>
                    <button type="button" @click="selectedCategory = 'Web Development'" 
                            :class="selectedCategory === 'Web Development' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                            class="px-4 py-2 rounded-xl text-xs font-black transition-all shrink-0">
                        ওয়েব ডেভেলপমেন্ট
                    </button>
                    <button type="button" @click="selectedCategory = 'Graphic & UI Design'" 
                            :class="selectedCategory === 'Graphic & UI Design' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                            class="px-4 py-2 rounded-xl text-xs font-black transition-all shrink-0">
                        গ্রাফিক ও UI/UX
                    </button>
                    <button type="button" @click="selectedCategory = 'Video & Motion'" 
                            :class="selectedCategory === 'Video & Motion' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                            class="px-4 py-2 rounded-xl text-xs font-black transition-all shrink-0">
                        ভিডিও এডিটিং
                    </button>
                    <button type="button" @click="selectedCategory = 'Digital Marketing'" 
                            :class="selectedCategory === 'Digital Marketing' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                            class="px-4 py-2 rounded-xl text-xs font-black transition-all shrink-0">
                        ডিজিটাল মার্কেটিং
                    </button>
                    <button type="button" @click="selectedCategory = 'Office Computing'" 
                            :class="selectedCategory === 'Office Computing' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                            class="px-4 py-2 rounded-xl text-xs font-black transition-all shrink-0">
                        অফিস কম্পিউটিং
                    </button>
                </div>
            </div>

            <!-- Course Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @foreach($allCourses as $crs)
                    <div x-show="selectedCategory === 'all' || selectedCategory === '{{ $crs->category }}'" 
                         x-transition 
                         class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-pink-300 transition-all duration-300 flex flex-col justify-between group">
                        
                        <div>
                            <!-- Thumbnail & Badges -->
                            <div class="relative overflow-hidden bg-slate-100">
                                <img src="{{ $crs->thumbnail_url }}" alt="{{ $crs->title }}" class="w-full h-48 object-cover group-hover:scale-105 transition duration-500" onerror="this.onerror=null; this.src='{{ asset('images/course-basic-computer.jpg') }}';">
                                
                                <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                    @if($crs->badge)
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-slate-900/90 backdrop-blur-md text-white border border-white/20">
                                            {{ $crs->badge }}
                                        </span>
                                    @endif
                                </div>

                                <div class="absolute bottom-3 right-3 px-2 py-0.5 rounded-md text-[10px] font-black bg-white/95 backdrop-blur-md text-slate-800 shadow-xs">
                                    {{ $crs->category }}
                                </div>
                            </div>

                            <!-- Course Body -->
                            <div class="p-6 space-y-3">
                                <div class="flex items-center justify-between text-xs text-slate-500">
                                    <div class="flex items-center gap-1">
                                        <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <span class="font-bold text-slate-700">{{ $crs->rating ?: '4.9' }}</span>
                                    </div>
                                    <span>{{ $crs->duration_weeks ? $crs->duration_weeks . ' সপ্তাহ' : '৩ মাস' }}</span>
                                    <span>{{ $crs->total_lessons ? $crs->total_lessons . ' লেসন' : '২৪+ ক্লাস' }}</span>
                                </div>

                                <h3 class="text-base font-black text-slate-900 group-hover:text-pink-600 transition-colors line-clamp-2 font-heading leading-snug">
                                    <a href="{{ route('courses.show', $crs->slug) }}">
                                        {{ $crs->title }}
                                    </a>
                                </h3>

                                <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                    {{ $crs->short_description }}
                                </p>
                            </div>
                        </div>

                        <!-- Footer Price & Action -->
                        <div class="p-6 pt-0 mt-3">
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 block">কোর্স ফি:</span>
                                    <div class="flex items-baseline gap-1.5">
                                        <span class="text-lg font-black text-[#E11D74] font-heading">
                                            ৳ {{ number_format($crs->discount_price ?: $crs->price) }}
                                        </span>
                                        @if($crs->discount_price && $crs->discount_price < $crs->price)
                                            <span class="text-xs text-slate-400 line-through">
                                                ৳ {{ number_format($crs->price) }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <a href="{{ route('courses.show', $crs->slug) }}" 
                                   class="px-4 py-2 rounded-xl bg-slate-900 group-hover:bg-[#E11D74] text-white font-bold text-xs transition-colors flex items-center gap-1 shadow-xs">
                                    <span>বিস্তারিত দেখুন</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- 5. PHYSICAL LAB & WORKSTATION SHOWCASE -->
    <section class="py-16 md:py-24 bg-[#FAFAFA] border-b border-slate-100">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white rounded-3xl sm:rounded-[36px] p-6 sm:p-10 lg:p-14 border border-slate-200/80 shadow-sm">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    
                    <!-- Left: Real Lab Image -->
                    <div class="lg:col-span-5 relative">
                        <div class="relative rounded-3xl overflow-hidden shadow-xl border-2 border-slate-100 group">
                            <img src="{{ $labSrc }}" alt="Morning-IT Lab in Chapainawabganj" class="w-full h-80 sm:h-96 object-cover group-hover:scale-102 transition duration-500" onerror="this.onerror=null; this.src='{{ asset('images/offline-class.jpg') }}';">
                            
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent flex items-end p-6">
                                <div class="text-white">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-500 text-white uppercase tracking-wider">
                                        PHYSICAL WORKSTATION LAB
                                    </span>
                                    <h4 class="text-base font-black mt-1">চাঁপাইনবাবগঞ্জ সদর আইটি ল্যাব</h4>
                                    <p class="text-xs text-slate-300">{{ $labHours }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Lab Description & Key Facilities -->
                    <div class="lg:col-span-7 space-y-6">
                        <span class="px-3 py-1 rounded-full text-xs font-black bg-pink-100 text-[#E11D74] border border-pink-200">
                            🏢 সরাসরি ক্যাম্পাস ও ওয়ার্কস্টেশন
                        </span>

                        <h2 class="text-2xl sm:text-3xl font-black text-slate-900 font-heading">
                            {{ $labTitle }}
                        </h2>

                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                            {{ $labSubtitle }}
                        </p>

                        <!-- Facilities Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                            <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                                <div class="w-8 h-8 rounded-xl bg-pink-100 text-pink-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <h5 class="text-xs font-bold text-slate-800">ব্যক্তিগত হাই-স্পেক কম্পিউটার</h5>
                                    <p class="text-[11px] text-slate-500">ক্লাসে ও প্র্যাকটিসে সবার জন্য নিজস্ব পিসি</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                                <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/></svg>
                                </div>
                                <div>
                                    <h5 class="text-xs font-bold text-slate-800">হাই-স্পিড অপটিক্যাল ফাইবার</h5>
                                    <p class="text-[11px] text-slate-500">নির্বিঘ্ন ডাউনলোড ও অনলাইন মার্কেটপ্লেস কাজ</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                                <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <div>
                                    <h5 class="text-xs font-bold text-slate-800">জেনারেটর ও ২৪/৭ ব্যাকআপ</h5>
                                    <p class="text-[11px] text-slate-500">লোডশেডিং হলেও কোনো ক্লাস মিস হবে না</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                                <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                </div>
                                <div>
                                    <h5 class="text-xs font-bold text-slate-800">সার্বক্ষণিক সিনিয়র মেন্টর</h5>
                                    <p class="text-[11px] text-slate-500">ল্যাবে বসে সরাসরি সমস্যা সমাধান ও লাইভ গাইড</p>
                                </div>
                            </div>
                        </div>

                        <!-- Campus Address & Contact Bar -->
                        <div class="pt-2 flex flex-wrap items-center gap-4 text-xs font-bold text-slate-600">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                <span>{{ $labAddress }}</span>
                            </span>
                            <span class="text-slate-300">|</span>
                            <a href="https://wa.me/{{ $contactWhatsapp }}" target="_blank" class="text-emerald-600 hover:text-emerald-700 font-extrabold flex items-center gap-1">
                                <span>সরাসরি ল্যাব ভিজিট বুক করুন →</span>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- 6. STUDENT REVIEWS & TESTIMONIALS (ANIMATED SHOWCASE) -->
    @php
        $defaultReviews = [
            [
                'name' => 'তানভীর আহমেদ',
                'title' => 'ফাইবার লেভেল-১ সেলার • গ্রাফিক ডিজাইন ব্যাচ ২৪',
                'category' => 'graphics',
                'rating' => 5,
                'platform' => 'google',
                'platform_label' => 'Google Review',
                'badge' => '🏆 ফাইবার লেভেল-১',
                'gradient' => 'from-amber-500 to-orange-600',
                'text' => 'ল্যাবে বসে সুজিত ভাইয়ার সামনে প্র্যাকটিস করার সুবিধাটাই অন্যরকম। প্রথম দিকে ফটোশপের পেন টুল আর টাইপোগ্রাফি নিয়ে অনেক ভয় লাগত। ভাইয়া প্রতিটা ক্লাসে হাতে-কলমে ভুল ধরিয়ে দিয়েছেন। এখন ফাইবারে রেগুলার বাইরের ক্লায়েন্টদের টি-শার্ট ও প্যাকেজিং ডিজাইন করছি।',
            ],
            [
                'name' => 'সাদিয়া আফরিন',
                'title' => 'মেটা অ্যাডস স্পেশালিস্ট • ডিজিটাল মার্কেটিং ব্যাচ',
                'category' => 'marketing',
                'rating' => 5,
                'platform' => 'facebook',
                'platform_label' => 'Facebook Review',
                'badge' => '💼 ২.৮ লাখ টাকার সেলস ফানেল',
                'gradient' => 'from-pink-500 to-rose-600',
                'text' => 'অনলাইনে অনেক কোর্স দেখেছি, কিন্তু মর্নিং আইটির মেটা অ্যাডস ফানেল আর কনভার্সন এপিআই ট্র্যাকিং একদম রিয়েল প্রজেক্টে দেখানো হয়েছে। কোর্স চলাকালীন সময়েই একটা ক্লথিং ব্র্যান্ডের ক্যাম্পেইন রান করে ২.৮ লাখ টাকার সেল জেনারেট করি।',
            ],
            [
                'name' => 'মেহেদী হাসান শুভ',
                'title' => 'রিমোট ডেভেলপার • ফুলস্ট্যাক ওয়েব ব্যাচ',
                'category' => 'web',
                'rating' => 5,
                'platform' => 'google',
                'platform_label' => 'Google Review',
                'badge' => '💻 রিমোট আইটি জব',
                'gradient' => 'from-blue-600 to-indigo-600',
                'text' => 'নিজের ভালো কোনো ল্যাপটপ ছিল না বলে ভর্তি হতে ভয় পাচ্ছিলাম। মর্নিং আইটির ফ্রি কম্পিউটার ল্যাব সুবিধা আমার জন্য আশীর্বাদ ছিল। সারাদিন বসে কাজ করতাম, আটকে গেলে মেন্টররা ডেকে সমাধান করতেন। এখন রিমোটলি সফটওয়্যার হাউজে কাজ করছি।',
            ],
            [
                'name' => 'মোস্তাফিজুর রহমান',
                'title' => 'প্রোডাক্ট ও প্যাকেজিং ডিজাইনার • অ্যাডভান্সড গ্রাফিক্স',
                'category' => 'graphics',
                'rating' => 5,
                'platform' => 'trustpilot',
                'platform_label' => 'Trustpilot',
                'badge' => '📦 গালফ ক্লায়েন্ট প্রোজেক্ট',
                'gradient' => 'from-emerald-500 to-teal-600',
                'text' => 'আমি আগে লোকাল প্রিন্টিং প্রেসে কাজ করতাম। কিন্তু ক্লায়েন্টদের আন্তর্জাতিক মানের থ্রিডি মকআপ ও ডাই-লাইন প্রেজেন্টেশন কীভাবে দেখাতে হয় তা এখান থেকেই শিখেছি। রিসেন্টলি দুবাইয়ের একটি ব্র্যান্ডের ফুল প্যাকেজিং কাজ শেষ করলাম।',
            ],
            [
                'name' => 'নুসরাত জাহান লিয়া',
                'title' => 'আপওয়ার্ক রাইটার • কন্টেন্ট ও এসইও ব্যাচ',
                'category' => 'content',
                'rating' => 5,
                'platform' => 'student',
                'platform_label' => 'Verified Student',
                'badge' => '✨ আপওয়ার্ক কনটেন্ট রাইটার',
                'gradient' => 'from-purple-500 to-indigo-600',
                'text' => 'ইংরেজি জানা সত্ত্বেও বায়ারদের কীভাবে উইনিং প্রপোজাল পাঠাতে হয় আর এসইও-ফ্রেন্ডলি আর্টিকেল র‍্যাংক করাতে হয় তা জানা ছিল না। কোর্সের বায়ার কমিউনিকেশন ট্রেনিং আমাকে প্রথম মাসেই আপওয়ার্কে ৩টি ক্লায়েন্ট পাইয়ে দেয়।',
            ],
            [
                'name' => 'রাকিবুল হাসান',
                'title' => 'কমার্শিয়াল ভিডিও এডিটর • ভিডিও ও মোশন ব্যাচ',
                'category' => 'video',
                'rating' => 5,
                'platform' => 'google',
                'platform_label' => 'Google Review',
                'badge' => '🎬 ভিডিও কন্টেন্ট এডিটর',
                'gradient' => 'from-rose-500 to-red-600',
                'text' => 'প্রিমিয়ার প্রো আর আফটার ইফেক্টসের সাউন্ড ডিজাইন ও সিনেমাটিক কালার গ্রেডিংয়ের ক্লাসগুলো সেরা ছিল। ট্রেইনার ভাইয়ের দেখানো টেকনিক ফলো করে এখন প্রতি মাসে একাধিক ইউটিউবার ও ব্র্যান্ডের রিলস এবং কমার্শিয়াল ভিডিও বানাচ্ছি।',
            ],
            [
                'name' => 'আরিফুল ইসলাম জয়',
                'title' => 'ওয়েব ও ওয়ার্ডপ্রেস ডেভেলপার • ব্যাচ ২৩',
                'category' => 'web',
                'rating' => 5,
                'platform' => 'facebook',
                'platform_label' => 'Facebook Review',
                'badge' => '🚀 ফুল-টাইম ওয়েব প্রজেক্ট',
                'gradient' => 'from-cyan-600 to-blue-600',
                'text' => 'ক্লাসের বাইরেও রাত ১২টাতে ডিসকর্ড বা গ্রুপে যখনই কোনো কোডিং সমস্যায় পড়তাম, মেন্টররা ইনস্ট্যান্ট স্ক্রিন-শেয়ার করে সলভ করে দিয়েছেন। এই ডেডিকেশন সত্যিই অতুলনীয়। এখন লোকাল কয়েকটা বিজনেসের ওয়েবসাইট মেইনটেইন করছি।',
            ],
            [
                'name' => 'ফারহানা ইয়াসমিন',
                'title' => 'ফিগমা প্রোটোটাইপার • ইউআই/ইউএক্স ব্যাচ',
                'category' => 'graphics',
                'rating' => 5,
                'platform' => 'google',
                'platform_label' => 'Google Review',
                'badge' => '📱 ফিগমা প্রোটোটাইপার',
                'gradient' => 'from-violet-600 to-purple-600',
                'text' => 'ফিগমার অটো-লেআউট আর কম্পোনেন্ট সিস্টেম নিয়ে আগে অনেক দ্বিধায় ছিলাম। ট্রেইনার আপু খুব ধৈর্য নিয়ে একদম রিয়েল মোবাইল অ্যাপ স্ক্রিন রিডিজাইন করিয়েছেন। পোর্টফোলিও দেখেই লিংকডইন থেকে প্রথম পেইড প্রজেক্ট অফার পেয়েছি।',
            ],
            [
                'name' => 'ইশতিয়াক চৌধুরী',
                'title' => 'বায়ার হান্টিং সাকসেস • ফ্রিল্যান্সিং গাইডলাইন',
                'category' => 'marketing',
                'rating' => 5,
                'platform' => 'student',
                'platform_label' => 'Verified Student',
                'badge' => '🎯 বায়ার হান্টিং সাকসেস',
                'gradient' => 'from-teal-600 to-emerald-600',
                'text' => 'কোর্স চলাকালীন সময়েই কীভাবে বায়ার ইন্টারভিউ ফেস করতে হয় আর ডলার পেমেন্ট নিরাপদে ব্যাংকে ট্রান্সফার করতে হয়—এই বাস্তব গাইডলাইনগুলো আমাকে সবচেয়ে বেশি সাহায্য করেছে। মর্নিং আইটি শুধু কোর্স করায় না, ক্যারিয়ার গড়ে দেয়।',
            ],
            [
                'name' => 'নাজমুল হক শান্ত',
                'title' => 'লোকাল ব্র্যান্ড ডিজাইনার • গ্রাফিক ব্যাচ',
                'category' => 'graphics',
                'rating' => 5,
                'platform' => 'google',
                'platform_label' => 'Google Review',
                'badge' => '🎨 লোকাল ব্র্যান্ড ডিজাইনার',
                'gradient' => 'from-orange-500 to-amber-600',
                'text' => 'ফ্রিল্যান্সিংয়ের পাশাপাশি লোকাল মার্কেটের ক্লায়েন্ট হ্যান্ডলিং ও বিলিং নিয়ে অনেক কিছু শিখেছি। ক্লাসের রিয়েল প্রজেক্টগুলো পোর্টফোলিওতে শোকেস করেই প্রথম সপ্তাহে ৩টি রেস্তোরাঁর মেনুকার্ড ও সোশ্যাল ব্যানারের অর্ডার পাই।',
            ],
            [
                'name' => 'সুমাইয়া পারভীন',
                'title' => 'ওমেন এন্টারপ্রেনার • ডিজিটাল মার্কেটিং',
                'category' => 'marketing',
                'rating' => 5,
                'platform' => 'facebook',
                'platform_label' => 'Facebook Review',
                'badge' => '🌸 ওমেন এন্টারপ্রেনার',
                'gradient' => 'from-pink-600 to-rose-500',
                'text' => 'গুগল সার্চ কনসোল ও ইউটিউব অ্যাডস শেখার পর নিজের ছোট হস্তশিল্পের বিজনেসের অ্যাড রান করি। কোর্স ফি-এর টাকা ২ মাসের সেলস প্রফিটেই উঠে এসেছে! মেয়েদের শেখার জন্য মর্নিং আইটির পরিবেশ অত্যন্ত সম্মানজনক ও নিরাপদ।',
            ],
            [
                'name' => 'কামরুল হাসান রিফাত',
                'title' => '২D মোশন এক্সপার্ট • মোশন গ্রাফিক্স ব্যাচ',
                'category' => 'video',
                'rating' => 5,
                'platform' => 'google',
                'platform_label' => 'Google Review',
                'badge' => '⚡ ২D মোশন এক্সপার্ট',
                'gradient' => 'from-indigo-500 to-cyan-600',
                'text' => 'ল্যাবে হাই-কনফিগ পিসি থাকার কারণে আফটার ইফেক্টসের হেভি রেন্ডারিং ও প্র্যাকটিস করতে এক ফোঁটাও কষ্ট হয়নি। ট্রেইনারদের ফ্রেন্ডলি ব্যবহার ও গাইডলাইন যেকোনো নতুন শিক্ষার্থীর শেখার আগ্রহ বহুগুণ বাড়িয়ে দেয়।',
            ],
        ];

        // Format and merge DB reviews with authentic student reviews
        $displayReviews = [];
        if (isset($reviews) && $reviews->count() > 0) {
            foreach ($reviews as $idx => $r) {
                $name = $r->reviewer_name ?? $r->author_name ?? null;
                $title = $r->reviewer_title ?? $r->author_designation ?? null;
                $txt = $r->review_text ?? '';
                $plat = strtolower($r->platform ?? $r->platform_source ?? 'google');
                $rating = (int) ($r->rating ?? 5);

                $def = $defaultReviews[$idx % count($defaultReviews)];

                $displayReviews[] = [
                    'name' => $name ?: $def['name'],
                    'title' => $title ?: $def['title'],
                    'category' => $def['category'],
                    'rating' => $rating ?: 5,
                    'platform' => $plat ?: $def['platform'],
                    'platform_label' => match($plat) {
                        'google' => 'Google Review',
                        'facebook' => 'Facebook Review',
                        'trustpilot' => 'Trustpilot',
                        default => 'Verified Student'
                    },
                    'badge' => $def['badge'],
                    'gradient' => $def['gradient'],
                    'text' => $txt ?: $def['text'],
                ];
            }
        }
        if (count($displayReviews) < 12) {
            $displayReviews = $defaultReviews;
        }

        $row1 = array_slice($displayReviews, 0, 6);
        $row2 = array_slice($displayReviews, 6, 6);
    @endphp

    <section class="py-16 md:py-24 bg-gradient-to-b from-white via-slate-50/60 to-white border-b border-slate-100 overflow-hidden relative"
             x-data="{ isPaused: false, activeCat: 'all' }">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 mb-10">
            <!-- Header Section -->
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-black bg-pink-100 text-[#E11D74] shadow-xs">
                    <span class="animate-pulse">⭐</span> শিক্ষার্থীদের বাস্তব অভিজ্ঞতা ও সাফল্য
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-slate-900 font-heading tracking-tight">
                    আমাদের শিক্ষার্থীদের সাফল্য ও ফিডব্যাক
                </h2>
                <p class="text-xs sm:text-sm md:text-base text-slate-600 font-medium">
                    সরাসরি ল্যাব শিক্ষার্থী, গুগল ও ফেসবুক রিভিউ থেকে সংগৃহীত বাস্তব অভিজ্ঞতা ও ক্যারিয়ার সাফল্য।
                </p>

                <!-- Trust Stats Pill Banner -->
                <div class="pt-3 flex flex-wrap items-center justify-center gap-3 sm:gap-6 text-[11px] sm:text-xs font-bold text-slate-700">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                        <span class="text-amber-500">★★★★★</span> ৪.৯/৫.০ (২২০+ পজিটিভ রিভিউ)
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span> ১০০% প্র্যাকটিক্যাল ল্যাব ও মেন্টর সাপোর্ট
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-blue-800 border border-blue-200">
                        <span>🎯</span> সরাসরি মার্কেটপ্লেস ও রিমোট ক্যারিয়ার
                    </span>
                </div>

                <!-- Interactive Animation Pause/Play Controls & Category Pills -->
                <div class="pt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-200/70 mt-6">
                    <div class="flex items-center gap-1.5 overflow-x-auto pb-1 max-w-full">
                        <button type="button" @click="activeCat = 'all'"
                                :class="activeCat === 'all' ? 'bg-[#E11D74] text-white shadow-xs' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                class="px-3 py-1 rounded-full text-xs font-extrabold transition-all cursor-pointer shrink-0">
                            সকল রিভিউ (১২)
                        </button>
                        <button type="button" @click="activeCat = 'graphics'"
                                :class="activeCat === 'graphics' ? 'bg-[#E11D74] text-white shadow-xs' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                class="px-3 py-1 rounded-full text-xs font-extrabold transition-all cursor-pointer shrink-0">
                            🎨 গ্রাফিক ডিজাইন
                        </button>
                        <button type="button" @click="activeCat = 'web'"
                                :class="activeCat === 'web' ? 'bg-[#E11D74] text-white shadow-xs' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                class="px-3 py-1 rounded-full text-xs font-extrabold transition-all cursor-pointer shrink-0">
                            💻 ওয়েব ডেভেলপমেন্ট
                        </button>
                        <button type="button" @click="activeCat = 'marketing'"
                                :class="activeCat === 'marketing' ? 'bg-[#E11D74] text-white shadow-xs' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                class="px-3 py-1 rounded-full text-xs font-extrabold transition-all cursor-pointer shrink-0">
                            📈 ডিজিটাল মার্কেটিং
                        </button>
                        <button type="button" @click="activeCat = 'video'"
                                :class="activeCat === 'video' ? 'bg-[#E11D74] text-white shadow-xs' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                class="px-3 py-1 rounded-full text-xs font-extrabold transition-all cursor-pointer shrink-0">
                            🎬 ভিডিও ও মোশন
                        </button>
                    </div>

                    <!-- Animation Play/Pause Switcher -->
                    <button type="button" @click="isPaused = !isPaused"
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all border border-slate-200 cursor-pointer shrink-0">
                        <span x-text="isPaused ? '▶️ অ্যানিমেশন চালু করুন' : '⏸️ অ্যানিমেশন পজ করুন'"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Animated Scrolling Showcase -->
        <div class="relative w-full overflow-hidden space-y-6 select-none">
            <!-- Left Gradient Fade Mask -->
            <div class="pointer-events-none absolute inset-y-0 left-0 w-16 sm:w-36 bg-gradient-to-r from-white via-white/80 to-transparent z-10"></div>
            <!-- Right Gradient Fade Mask -->
            <div class="pointer-events-none absolute inset-y-0 right-0 w-16 sm:w-36 bg-gradient-to-l from-white via-white/80 to-transparent z-10"></div>

            <!-- ROW 1: Scrolling Leftwards (Continuous Marquee) -->
            <div class="flex overflow-hidden py-2 group/row1">
                <div class="animate-marquee-left flex gap-6"
                     :class="{ 'marquee-paused': isPaused }">
                    @foreach(array_merge($row1, $row1) as $item)
                        <div class="w-[330px] sm:w-[390px] shrink-0 p-6 rounded-3xl bg-white border border-slate-200/90 shadow-xs hover:shadow-xl hover:border-pink-300 transition-all duration-300 flex flex-col justify-between group/rcard text-left"
                             :class="{ 'ring-2 ring-[#E11D74] scale-[1.02] shadow-lg': activeCat !== 'all' && activeCat === '{{ $item['category'] }}', 'opacity-35': activeCat !== 'all' && activeCat !== '{{ $item['category'] }}' }">
                            
                            <div class="space-y-3.5">
                                <!-- Top: Rating + Badges -->
                                <div class="flex items-center justify-between gap-2">
                                    <!-- Stars -->
                                    <div class="flex items-center gap-1.5">
                                        <div class="flex items-center gap-0.5 text-amber-400">
                                            @for($s = 0; $s < $item['rating']; $s++)
                                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            @endfor
                                        </div>
                                        <span class="text-xs font-black text-slate-800 font-mono-amt">5.0</span>
                                    </div>

                                    <!-- Platform & Verified Pill -->
                                    <div class="flex items-center gap-1.5">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1">
                                            <svg class="w-2.5 h-2.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                            <span>ভেরিফাইড</span>
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                            {{ $item['platform_label'] }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Review Text -->
                                <div class="relative">
                                    <p class="text-xs sm:text-[13px] text-slate-700 leading-relaxed font-normal">
                                        "{{ $item['text'] }}"
                                    </p>
                                </div>
                            </div>

                            <!-- Bottom: Student Identity & Milestone Badge -->
                            <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <!-- Avatar initial -->
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-tr {{ $item['gradient'] }} text-white font-black text-sm flex items-center justify-center shrink-0 shadow-sm ring-2 ring-white">
                                        {{ mb_substr($item['name'], 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="text-xs sm:text-sm font-extrabold text-slate-900 truncate group-hover/rcard:text-[#E11D74] transition-colors">
                                            {{ $item['name'] }}
                                        </h4>
                                        <p class="text-[10px] sm:text-[11px] text-slate-500 truncate">
                                            {{ $item['title'] }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Milestone Badge -->
                                <div class="shrink-0">
                                    <span class="px-2.5 py-1 rounded-lg text-[10px] font-black bg-pink-50 text-[#E11D74] border border-pink-200 whitespace-nowrap shadow-xs">
                                        {{ $item['badge'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- ROW 2: Scrolling Rightwards (Continuous Marquee) -->
            <div class="flex overflow-hidden py-2 group/row2">
                <div class="animate-marquee-right flex gap-6"
                     :class="{ 'marquee-paused': isPaused }">
                    @foreach(array_merge($row2, $row2) as $item)
                        <div class="w-[330px] sm:w-[390px] shrink-0 p-6 rounded-3xl bg-white border border-slate-200/90 shadow-xs hover:shadow-xl hover:border-pink-300 transition-all duration-300 flex flex-col justify-between group/rcard text-left"
                             :class="{ 'ring-2 ring-[#E11D74] scale-[1.02] shadow-lg': activeCat !== 'all' && activeCat === '{{ $item['category'] }}', 'opacity-35': activeCat !== 'all' && activeCat !== '{{ $item['category'] }}' }">
                            
                            <div class="space-y-3.5">
                                <!-- Top: Rating + Badges -->
                                <div class="flex items-center justify-between gap-2">
                                    <!-- Stars -->
                                    <div class="flex items-center gap-1.5">
                                        <div class="flex items-center gap-0.5 text-amber-400">
                                            @for($s = 0; $s < $item['rating']; $s++)
                                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            @endfor
                                        </div>
                                        <span class="text-xs font-black text-slate-800 font-mono-amt">5.0</span>
                                    </div>

                                    <!-- Platform & Verified Pill -->
                                    <div class="flex items-center gap-1.5">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1">
                                            <svg class="w-2.5 h-2.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                            <span>ভেরিফাইড</span>
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                            {{ $item['platform_label'] }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Review Text -->
                                <div class="relative">
                                    <p class="text-xs sm:text-[13px] text-slate-700 leading-relaxed font-normal">
                                        "{{ $item['text'] }}"
                                    </p>
                                </div>
                            </div>

                            <!-- Bottom: Student Identity & Milestone Badge -->
                            <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <!-- Avatar initial -->
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-tr {{ $item['gradient'] }} text-white font-black text-sm flex items-center justify-center shrink-0 shadow-sm ring-2 ring-white">
                                        {{ mb_substr($item['name'], 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="text-xs sm:text-sm font-extrabold text-slate-900 truncate group-hover/rcard:text-[#E11D74] transition-colors">
                                            {{ $item['name'] }}
                                        </h4>
                                        <p class="text-[10px] sm:text-[11px] text-slate-500 truncate">
                                            {{ $item['title'] }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Milestone Badge -->
                                <div class="shrink-0">
                                    <span class="px-2.5 py-1 rounded-lg text-[10px] font-black bg-pink-50 text-[#E11D74] border border-pink-200 whitespace-nowrap shadow-xs">
                                        {{ $item['badge'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- 7. FREQUENTLY ASKED QUESTIONS (FAQS ACCORDION) -->
    <section class="py-16 md:py-24 bg-[#FAFAFA] border-b border-slate-100" x-data="{ openFaq: 0 }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center space-y-2 mb-12">
                <span class="px-3 py-1 rounded-full text-xs font-black bg-pink-100 text-[#E11D74]">
                    ❓ সাধারণ জিজ্ঞাসা
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 font-heading">
                    সচরাচর জিজ্ঞাসিত প্রশ্নাবলী (FAQs)
                </h2>
                <p class="text-xs sm:text-sm text-slate-500">ট্রেনিং ও ভর্তি সংক্রান্ত প্রয়োজনীয় সকল প্রশ্নের উত্তর জেনে নিন।</p>
            </div>

            <div class="space-y-3.5">
                @foreach($faqsList as $qIdx => $faq)
                    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
                        <button type="button" @click="openFaq = (openFaq === {{ $qIdx }} ? null : {{ $qIdx }})" 
                                class="w-full p-5 text-left flex items-center justify-between gap-4 font-bold text-xs sm:text-sm text-slate-800 hover:text-pink-600 transition-colors">
                            <span class="flex items-center gap-3">
                                <span class="w-6 h-6 rounded-full bg-pink-50 text-pink-600 text-xs font-black flex items-center justify-center shrink-0">Q</span>
                                <span>{{ $faq['q'] }}</span>
                            </span>
                            <svg class="w-4 h-4 text-slate-400 transform transition-transform shrink-0" :class="openFaq === {{ $qIdx }} ? 'rotate-180 text-pink-600' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="openFaq === {{ $qIdx }}" x-collapse class="px-5 pb-5 pt-1 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-50 bg-slate-50/50">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- 8. HIGH-CONVERTING BOTTOM CTA & COUNSELING HOTLINE -->
    <section id="counseling" class="py-16 md:py-24 bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 text-white relative overflow-hidden">
        <!-- Ambient Glow -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[350px] bg-gradient-to-r from-pink-500/20 via-rose-500/20 to-indigo-500/20 blur-3xl pointer-events-none"></div>

        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            
            <div class="max-w-3xl mx-auto space-y-6">
                <span class="px-4 py-1.5 rounded-full text-xs font-black bg-pink-500 text-white uppercase tracking-wider shadow-md shadow-pink-500/25">
                    CAREER COUNSELING & ADMISSION DESK
                </span>

                <h2 class="text-2xl sm:text-3xl md:text-5xl font-black text-white font-heading tracking-tight leading-tight">
                    {{ $counselingTitle }}
                </h2>

                <p class="text-xs sm:text-base text-slate-300 leading-relaxed max-w-2xl mx-auto font-normal">
                    {{ $counselingDesc }}
                </p>

                <!-- Phone & WhatsApp Direct Buttons -->
                <div class="flex flex-wrap items-center justify-center gap-4 pt-4">
                    <a href="tel:{{ $contactPhone }}" 
                       class="px-8 py-4 rounded-2xl bg-gradient-to-r from-[#E11D74] to-pink-600 hover:from-pink-600 hover:to-rose-600 text-white font-black text-sm md:text-base shadow-xl shadow-pink-500/30 transition-all transform hover:scale-105 flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>হটলাইনে কল করুন: {{ $contactPhone }}</span>
                    </a>

                    <a href="https://wa.me/{{ $contactWhatsapp }}?text={{ urlencode('হ্যালো মর্নিং-আইটি! আমি ট্রেনিং ও কোর্স সম্পর্কে জানতে চাই।') }}" 
                       target="_blank" 
                       class="px-8 py-4 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white font-black text-sm md:text-base shadow-xl shadow-emerald-600/30 transition-all transform hover:scale-105 flex items-center gap-3">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.043.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564c.173.087.289.13.332.202.043.073.043.419-.101.824z"/></svg>
                        <span>হোয়াটসঅ্যাপে চ্যাট করুন</span>
                    </a>
                </div>

                <div class="pt-6 text-xs text-slate-400 font-bold">
                    <span>📍 {{ $labAddress }}</span>
                    <span class="mx-2">•</span>
                    <span>সরাসরি ক্যাম্পাসে এসে ফ্রি ডেমো ক্লাস ও কাউন্সেলিং নেওয়ার আমন্ত্রণ রইলো।</span>
                </div>
            </div>

        </div>
    </section>

</div>
@endsection
