@extends('layouts.app')

@section('title', 'প্রফেশনাল আইটি ও ফ্রিল্যান্সিং ট্রেনিং প্রোগ্রাম ২০২৬-২৭ — Morning-IT Institute')
@section('meta_description', 'চাঁপাইনবাবগঞ্জ সদর ও অনলাইনে দেশসেরা প্র্যাকটিক্যাল আইটি ও ফ্রিল্যান্সিং ট্রেনিং। ২১,০০০ টাকার ফ্ল্যাগশিপ অল-ইন-ওয়ান মাস্টারকোর্স, রিয়েল ক্লায়েন্ট প্রজেক্ট, ল্যাব এক্সেস ও আজীবন মেন্টর সাপোর্ট।')

@section('content')
@php
    $heroBadge = \App\Models\SiteSetting::get('training_hero_badge', '🎯 প্রাতিষ্ঠানিক ফ্রিল্যান্সিং ও আইটি ক্যারিয়ার ট্রেনিং ২০২৬-২৭');
    $heroTitle = \App\Models\SiteSetting::get('training_hero_title', 'শুধু কোর্স নয় — প্র্যাকটিক্যাল ল্যাব, লাইভ প্রজেক্ট ও রিয়েল ক্যারিয়ার ট্রেইনিং');
    $heroSubtitle = \App\Models\SiteSetting::get('training_hero_subtitle', 'চাঁপাইনবাবগঞ্জ সদর ল্যাবে অফলাইন সরাসরি ক্লাস অথবা ঘরে বসে দেশসেরা লাইভ অনলাইন ট্রেনিং। রিয়েল ক্লায়েন্ট প্রজেক্ট ও ১০০% প্র্যাকটিক্যাল মেন্টরশিপের মাধ্যমে গড়ে তুলুন আপনার আন্তর্জাতিক ফ্রিল্যান্সিং ভবিষ্যৎ।');
    
    $heroBanner = \App\Models\SiteSetting::get('training_hero_banner', '/images/bangladeshi-tech-lab.jpg');
    if (empty($heroBanner) || ($heroBanner === '/images/bangladeshi-tech-lab.jpg' && !file_exists(public_path('images/bangladeshi-tech-lab.jpg')))) {
        $heroBanner = '/images/tech-lab.jpg';
    }
    $heroBannerSrc = (str_starts_with($heroBanner, 'http://') || str_starts_with($heroBanner, 'https://')) ? $heroBanner : asset(ltrim($heroBanner, '/'));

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
    
    $spotlightImg = \App\Models\SiteSetting::get('training_spotlight_image', '/images/training-flagship-showcase.jpg');
    $spotlightSrc = (str_starts_with($spotlightImg, 'http://') || str_starts_with($spotlightImg, 'https://')) ? $spotlightImg : asset(ltrim($spotlightImg, '/'));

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
    
    $featuresList = json_decode(\App\Models\SiteSetting::get('training_features_items', '[]'), true) ?: [
        ['icon' => 'desktop', 'title' => 'হ্যান্ডস-অন সফটওয়্যার ও স্কিল মাস্টারি', 'badge' => 'SOFTWARE MASTERY', 'description' => 'Adobe Illustrator, Photoshop, Premiere Pro, After Effects, Figma, Audition ও Office স্যুট-এর একদম জিরো থেকে প্রো লেভেল।'],
        ['icon' => 'briefcase', 'title' => 'রিয়েল ক্লায়েন্ট লাইভ প্রজেক্ট', 'badge' => 'LIVE CLIENT WORK', 'description' => 'ডামি প্রজেক্ট নয়, মর্নিং-আইটি এজেন্সির সক্রিয় আন্তর্জাতিক ক্লায়েন্টদের অর্ডারে কাজ করে পোর্টফোলিও তৈরি করার সুযোগ।'],
        ['icon' => 'globe', 'title' => 'মার্কেটপ্লেস ও ডিরেক্ট ক্লায়েন্ট হান্টিং', 'badge' => 'MARKETPLACE CRACKING', 'description' => 'Fiverr গিগ র‍্যাংকিং, Upwork কভার লেটার ও LinkedIn কোল্ড ইমেইলে বিদেশি ক্লায়েন্ট সংগ্রহের কার্যকরী টেকনিক।'],
        ['icon' => 'chat', 'title' => 'বেসিক ও স্পোকেন ইংলিশ ফর ফ্রিল্যান্সিং', 'badge' => 'SPOKEN ENGLISH', 'description' => 'বিদেশি ক্লায়েন্টদের সাথে Zoom কলে সরাসরি কথা বলা, প্রজেক্ট নেগোসিয়েশন এবং প্রফেশনাল ইমেইল চ্যাটিং ট্রেনিং।'],
        ['icon' => 'building', 'title' => 'হাই-স্পেক ল্যাব ও অফলাইন ওয়ার্কস্টেশন', 'badge' => 'FREE LAB ACCESS', 'description' => 'চাঁপাইনবাবগঞ্জ সদরে অবস্থিত সম্পূর্ণ শীতাতপ নিয়ন্ত্রিত আধুনিক ল্যাবে হাই-স্পিড ওয়াইফাই ও ব্যক্তিগত পিসি সুবিধা।'],
        ['icon' => 'academic-cap', 'title' => 'লাইফটাইম ল্যাব সাপোর্ট ও ইন্টার্নশিপ', 'badge' => 'LIFETIME BACKUP', 'description' => 'কোর্স শেষ হলেও আপনার পথচলা শেষ নয়; যতদিন না আপনি সফল হচ্ছেন, ততদিন আমাদের ল্যাব ও মেন্টর সাপোর্ট উন্মুক্ত।']
    ];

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
            
            <!-- Breadcrumbs -->
            <div class="flex items-center gap-2 text-xs font-bold text-slate-500 mb-6">
                <a href="{{ route('home') }}" class="hover:text-pink-600 transition-colors">Home</a>
                <span>/</span>
                <span class="text-pink-600">Professional Training</span>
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
                        {{ $heroTitle }}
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

                <!-- Right: Visual Hero Media Showcase -->
                <div class="lg:col-span-5 relative">
                    <div class="relative mx-auto max-w-lg lg:max-w-none">
                        <!-- Decorative Backdrop Ring -->
                        <div class="absolute -inset-1.5 bg-gradient-to-tr from-pink-500 via-rose-500 to-indigo-600 rounded-3xl blur-lg opacity-30 group-hover:opacity-60 transition duration-1000"></div>

                        <div class="relative bg-white rounded-3xl overflow-hidden shadow-2xl border-2 border-white/80">
                            <img src="{{ $heroBannerSrc }}" alt="Morning-IT Training Lab & Students" class="w-full h-80 sm:h-96 object-cover transform hover:scale-102 transition duration-500" onerror="this.onerror=null; this.src='{{ asset('images/tech-lab.jpg') }}';">

                            <!-- Floating Bottom Glass Overlay -->
                            <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-slate-950/90 via-slate-900/60 to-transparent p-6 text-white">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-pink-500 text-white uppercase tracking-wider">
                                            LIVE LAB ENVIRONMENT
                                        </span>
                                        <h3 class="text-base font-black mt-1 font-heading text-white">মর্নিং-আইটি সদর ক্যাম্পাস ও ডিজিটাল ল্যাব</h3>
                                        <p class="text-xs text-slate-300">হ্যান্ডস-অন প্র্যাকটিস ও ১০০% সরাসরি গাইডলাইন</p>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <div class="w-10 h-10 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 text-pink-400">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Stat Badge 1 (Top Left) -->
                        <div class="absolute -top-4 -left-4 sm:-top-6 sm:-left-6 bg-white/95 backdrop-blur-md p-3.5 rounded-2xl shadow-xl border border-slate-100 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow-md shadow-amber-500/25">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            </div>
                            <div>
                                <span class="text-xs font-black text-slate-800 block">৪.৯ ★ রেটিং</span>
                                <span class="text-[10px] font-bold text-slate-500">২,৪০০+ রিভিউ</span>
                            </div>
                        </div>

                        <!-- Floating Stat Badge 2 (Bottom Right) -->
                        <div class="absolute -bottom-4 -right-4 sm:-bottom-6 sm:-right-6 bg-white/95 backdrop-blur-md p-3.5 rounded-2xl shadow-xl border border-slate-100 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center shadow-md shadow-emerald-500/25">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <span class="text-xs font-black text-slate-800 block">ইন্টার্নশিপ সুবিধা</span>
                                <span class="text-[10px] font-bold text-slate-500">মর্নিং-আইটি এজেন্সিতে</span>
                            </div>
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

                    <!-- Right: Visual Showcase & Lab Video/Card -->
                    <div class="lg:col-span-5">
                        <div class="relative bg-slate-800/80 rounded-3xl p-4 sm:p-5 border border-white/10 shadow-2xl overflow-hidden group">
                            
                            <!-- Top Card Status -->
                            <div class="mb-3.5 px-0.5 flex items-center justify-between">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-amber-400/10 text-amber-400 border border-amber-400/25 text-xs font-black">
                                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                                    <span>১ বছর কমপ্লিট গাইডলাইন</span>
                                </span>
                                <span class="text-xs font-bold text-emerald-400 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                    <span>ভর্তি চলছে • সীমিত আসন</span>
                                </span>
                            </div>

                            <!-- Showcase Image Container (Zero crop, full rectangular display) -->
                            <div class="relative overflow-hidden rounded-2xl border border-white/15 bg-slate-950/60 shadow-xl">
                                <img src="{{ $spotlightSrc }}" 
                                     alt="{{ $flagshipCourse->title }}" 
                                     class="w-full h-auto block rounded-2xl transform group-hover:scale-[1.02] transition-transform duration-500 select-none" 
                                     onerror="this.onerror=null; this.src='{{ asset('images/training-flagship-showcase.jpg') }}';">
                            </div>

                            <!-- Bottom Card Info -->
                            <div class="mt-4 p-3 bg-white/5 rounded-xl border border-white/10 flex items-center justify-between text-xs text-slate-300">
                                <div>
                                    <span class="block font-bold text-white">ইনস্ট্রাক্টর প্যানেল:</span>
                                    <span class="text-[11px] text-slate-400">মর্নিং-আইটি সিনিয়র মেন্টর বোর্ড</span>
                                </div>
                                <div class="text-right">
                                    <span class="block font-bold text-emerald-400">প্র্যাকটিক্যাল ট্রেনিং</span>
                                    <span class="text-[11px] text-slate-400">লাইভ ল্যাব + সাপোর্ট</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 8-MODULE INTERACTIVE ACCORDION (Curriculum Breakdown) -->
                @if(count($curriculumModules) > 0)
                <div class="mt-12 pt-10 border-t border-white/10">
                    <div class="text-center max-w-2xl mx-auto mb-8">
                        <span class="text-xs font-black uppercase text-amber-400 tracking-wider">সিলেবাস এক্সপ্লোরার</span>
                        <h4 class="text-xl sm:text-2xl font-black text-white mt-1 font-heading">
                            ৮টি পাওয়ারফুল মডিউল — কী কী শিখবেন ভেতরে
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

    <!-- 3. WHAT WE TEACH & WHY TRAIN WITH US (6 PILLARS) -->
    <section class="py-16 md:py-24 bg-[#FAFAFA] border-b border-slate-100">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-14">
                <span class="px-3.5 py-1 rounded-full text-xs font-black bg-pink-100 text-[#E11D74] border border-pink-200">
                    💡 প্র্যাকটিক্যাল প্রশিক্ষণ মেথডোলজি
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-slate-900 font-heading">
                    {{ $featuresTitle }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                    {{ $featuresSubtitle }}
                </p>
            </div>

            <!-- 6 Glassmorphic Feature Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @foreach($featuresList as $fIdx => $feat)
                    <div class="bg-white p-7 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:border-pink-300 transition-all duration-300 flex flex-col justify-between group transform hover:-translate-y-1">
                        <div class="space-y-4">
                            <!-- Icon & Tag -->
                            <div class="flex items-center justify-between">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-pink-50 to-rose-100 group-hover:from-[#E11D74] group-hover:to-pink-500 text-pink-600 group-hover:text-white flex items-center justify-center transition-all duration-300 shadow-sm">
                                    @if(($feat['icon'] ?? '') === 'briefcase')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    @elseif(($feat['icon'] ?? '') === 'globe')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @elseif(($feat['icon'] ?? '') === 'chat')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                    @elseif(($feat['icon'] ?? '') === 'building')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    @elseif(($feat['icon'] ?? '') === 'academic-cap')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                                    @else
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    @endif
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-slate-100 text-slate-600 tracking-wider">
                                    {{ $feat['badge'] ?? 'PILLAR ' . ($fIdx + 1) }}
                                </span>
                            </div>

                            <h3 class="text-base sm:text-lg font-black text-slate-900 font-heading">
                                {{ $feat['title'] }}
                            </h3>

                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                                {{ $feat['description'] }}
                            </p>
                        </div>

                        <div class="pt-5 mt-5 border-t border-slate-100 flex items-center gap-1.5 text-xs font-bold text-pink-600">
                            <span>প্র্যাকটিক্যাল ট্রেনিং মডিউল</span>
                            <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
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

    <!-- 6. STUDENT REVIEWS & TESTIMONIALS -->
    @if(isset($reviews) && $reviews->count() > 0)
    <section class="py-16 md:py-24 bg-white border-b border-slate-100">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="px-3 py-1 rounded-full text-xs font-black bg-pink-100 text-[#E11D74]">
                    ⭐ শিক্ষার্থীদের বাস্তব অভিজ্ঞতা
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2 font-heading">
                    আমাদের শিক্ষার্থীদের সাফল্য ও ফিডব্যাক
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">গুগল, ফেসবুক ও সরাসরি রিভিউ থেকে নেওয়া শিক্ষার্থীদের অভিমত।</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($reviews as $rev)
                    <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-1 text-amber-400">
                                    @for($i = 0; $i < ($rev->rating ?? 5); $i++)
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white text-slate-600 border border-slate-200">
                                    {{ $rev->platform_source ?? 'Verified Student' }}
                                </span>
                            </div>

                            <p class="text-xs text-slate-700 leading-relaxed italic">
                                "{{ $rev->review_text }}"
                            </p>
                        </div>

                        <div class="pt-4 mt-4 border-t border-slate-200 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-pink-100 text-pink-700 font-black text-xs flex items-center justify-center shrink-0">
                                {{ mb_substr($rev->author_name ?? 'S', 0, 1) }}
                            </div>
                            <div>
                                <span class="text-xs font-bold text-slate-900 block">{{ $rev->author_name }}</span>
                                <span class="text-[10px] text-slate-500">{{ $rev->author_designation ?? 'Morning-IT Trainee' }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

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
