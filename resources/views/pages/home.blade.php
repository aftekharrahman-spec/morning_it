@extends('layouts.app')

@section('title', 'Morning-IT — Looking For Best IT Course in Rajshahi, Chapainawabganj?')
@section('meta_description', 'Morning-IT is the leading IT training institute & digital solutions firm in Rajshahi & Chapainawabganj. Master Web Development, Digital Marketing, Graphic Design, Video Editing, and Office Computing with live & on-campus mentorship.')

@section('content')
<!-- 0. Promotional Top Banner Slider / Showcase -->
@php
    $promoSectionEnabled = \App\Models\SiteSetting::get('promo_banner_enabled', '1') !== '0';
    $promotionalBanners = $promoSectionEnabled 
        ? \App\Models\PromotionalBanner::active()->ordered()->get() 
        : collect();
@endphp

@if($promotionalBanners->count() > 0)
<section data-section-id="promotional_banners" class="pt-4 sm:pt-6 pb-2 bg-white">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        
        @if($promotionalBanners->count() === 1)
            @php $singleBanner = $promotionalBanners->first(); @endphp
            <div class="relative w-full rounded-2xl sm:rounded-3xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group border border-slate-200/80 bg-slate-900">
                <a href="{{ route('banner.click', $singleBanner->id) }}" target="{{ $singleBanner->target ?? '_self' }}" class="block relative w-full overflow-hidden">
                    <picture>
                        @if(!empty($singleBanner->mobile_image_url))
                        <source media="(max-width: 640px)" srcset="{{ $singleBanner->mobile_image_asset_url }}">
                        @endif
                        <img src="{{ $singleBanner->image_asset_url }}" 
                             alt="{{ $singleBanner->title ?? 'Morning-IT Special Promotional Banner' }}" 
                             class="w-full h-auto max-h-[360px] sm:max-h-[400px] object-cover group-hover:scale-[1.015] transition-transform duration-500">
                    </picture>

                    @if(!empty($singleBanner->badge_text))
                    <div class="absolute top-3 left-3 sm:top-5 sm:left-5 z-10 pointer-events-none">
                        <span class="px-3 py-1 rounded-full text-[10px] sm:text-xs font-black bg-[#E11D74] text-white shadow-lg uppercase tracking-wider flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-white animate-ping"></span>
                            <span>{{ $singleBanner->badge_text }}</span>
                        </span>
                    </div>
                    @endif
                </a>
            </div>
        @else
            <!-- Multi-Banner Carousel / Slider with Alpine.js -->
            <div x-data="{
                    active: 0,
                    total: {{ $promotionalBanners->count() }},
                    autoplayTimer: null,
                    touchStartX: 0,
                    touchEndX: 0,
                    startAutoplay() {
                        this.stopAutoplay();
                        this.autoplayTimer = setInterval(() => {
                            this.next();
                        }, 5000);
                    },
                    stopAutoplay() {
                        if (this.autoplayTimer) {
                            clearInterval(this.autoplayTimer);
                            this.autoplayTimer = null;
                        }
                    },
                    next() {
                        this.active = (this.active + 1) % this.total;
                    },
                    prev() {
                        this.active = (this.active - 1 + this.total) % this.total;
                    },
                    handleTouchStart(e) {
                        this.touchStartX = e.changedTouches[0].screenX;
                    },
                    handleTouchEnd(e) {
                        this.touchEndX = e.changedTouches[0].screenX;
                        if (this.touchStartX - this.touchEndX > 50) this.next();
                        if (this.touchEndX - this.touchStartX > 50) this.prev();
                    }
                 }" 
                 x-init="startAutoplay()" 
                 @mouseenter="stopAutoplay()" 
                 @mouseleave="startAutoplay()"
                 @touchstart="handleTouchStart($event)"
                 @touchend="handleTouchEnd($event)"
                 class="relative w-full rounded-2xl sm:rounded-3xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 border border-slate-200/80 bg-slate-900 group">
                
                <!-- Horizontal Slide Track (Smooth Left-to-Right / Right-to-Left Slide, No Glitch, No Vertical Jump) -->
                <div class="flex w-full transition-transform duration-700 ease-[cubic-bezier(0.25,1,0.5,1)] will-change-transform"
                     :style="`transform: translateX(-${active * 100}%);`">
                    @foreach($promotionalBanners as $index => $banner)
                    <div class="w-full shrink-0 relative select-none">
                        <a href="{{ route('banner.click', $banner->id) }}" target="{{ $banner->target ?? '_self' }}" class="block relative w-full overflow-hidden">
                            <picture>
                                @if(!empty($banner->mobile_image_url))
                                <source media="(max-width: 640px)" srcset="{{ $banner->mobile_image_asset_url }}">
                                @endif
                                <img src="{{ $banner->image_asset_url }}" 
                                     alt="{{ $banner->title ?? 'Morning-IT Promotional Banner' }}" 
                                     class="w-full h-auto max-h-[360px] sm:max-h-[400px] object-cover group-hover:scale-[1.015] transition-transform duration-500 block">
                            </picture>

                            @if(!empty($banner->badge_text))
                            <div class="absolute top-3 left-3 sm:top-5 sm:left-5 z-10 pointer-events-none">
                                <span class="px-3 py-1 rounded-full text-[10px] sm:text-xs font-black bg-[#E11D74] text-white shadow-lg uppercase tracking-wider flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-ping"></span>
                                    <span>{{ $banner->badge_text }}</span>
                                </span>
                            </div>
                            @endif
                        </a>
                    </div>
                    @endforeach
                </div>

                <!-- Carousel Controls (Previous / Next Arrows) -->
                <button type="button" @click="prev()" 
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-slate-900/60 hover:bg-[#E11D74] text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all backdrop-blur-md shadow-lg z-20 cursor-pointer"
                        title="পূর্ববর্তী ব্যানার">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                </button>

                <button type="button" @click="next()" 
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-slate-900/60 hover:bg-[#E11D74] text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all backdrop-blur-md shadow-lg z-20 cursor-pointer"
                        title="পরবর্তী ব্যানার">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </button>

                <!-- Indicator Dots -->
                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex items-center gap-1.5 sm:gap-2 z-20 bg-slate-950/40 backdrop-blur-md px-3 py-1.5 rounded-full border border-white/10">
                    @foreach($promotionalBanners as $dotIndex => $banner)
                    <button type="button" @click="active = {{ $dotIndex }}" 
                            :class="active === {{ $dotIndex }} ? 'w-6 bg-[#E11D74]' : 'w-2 bg-white/60 hover:bg-white'" 
                            class="h-2 rounded-full transition-all duration-300 cursor-pointer" 
                            title="Slide {{ $dotIndex + 1 }}"></button>
                    @endforeach
                </div>

            </div>
        @endif

    </div>
</section>
@endif

<!-- 1. Hero Section (Looking For Best IT Course in Rajshahi, Chapainawabganj?) -->
@php
    $heroEnabled = \App\Models\SiteSetting::get('section_hero_enabled', '1') !== '0';
    $isBuilderAdmin = auth()->check() && (auth()->user()->isAdmin() || in_array(auth()->user()->role, ['admin', 'superadmin'])) && request()->has('editor');
@endphp
@if($heroEnabled || $isBuilderAdmin)
<section data-section-id="hero" data-section-name="1. Hero Banner" data-section-key="section_hero_enabled" class="relative pt-8 pb-16 md:pt-12 md:pb-24 overflow-hidden bg-white {{ (!$heroEnabled && $isBuilderAdmin) ? 'cms-hidden' : '' }}">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            
            <!-- Left Hero Content (6 Cols) - Enlarged Typography & Elements -->
            <div class="lg:col-span-6 space-y-7 text-left">
                
                <!-- 3-Line Bold Impact Headline -->
                <h1 class="font-heading font-extrabold text-4xl sm:text-5xl lg:text-[48px] xl:text-[54px] text-slate-950 leading-[1.12] tracking-tight">
                    <span data-cms-text="hero_headline_1">{{ \App\Models\SiteSetting::get('hero_headline_1', 'Looking For') }}</span><br>
                    <span data-cms-text="hero_headline_2" class="text-slate-950">{{ \App\Models\SiteSetting::get('hero_headline_2', 'Best IT Course') }}</span><br>
                    <span data-cms-text="hero_headline_3" class="text-pink-600">{{ \App\Models\SiteSetting::get('hero_headline_3', 'In Rajshahi, Chapainawabganj?') }}</span>
                </h1>

                <!-- Subtitle (Enlarged) -->
                <p data-cms-text="hero_subtitle" class="text-base sm:text-lg text-slate-600 max-w-xl leading-relaxed font-normal">
                    {{ \App\Models\SiteSetting::get('hero_subtitle', 'Master in-demand freelancing & IT skills in Chapainawabganj Sadar & Online from Morning-IT with 100% practical project training.') }}
                </p>

                <!-- Search Input Bar with Yellow Search Button (Larger & Taller) -->
                <div class="pt-2">
                    <form action="{{ route('courses.index') }}" method="GET" class="flex items-center bg-white rounded-full p-2 border-2 border-slate-200 shadow-xl max-w-lg focus-within:border-pink-500 transition-all">
                        <input type="text" name="search" 
                               class="w-full pl-6 pr-3 py-3 text-sm sm:text-base text-slate-800 bg-transparent outline-none">
                        
                        <button type="submit" class="w-12 h-12 rounded-full bg-[#FFB800] hover:bg-[#FFC727] text-slate-950 flex items-center justify-center font-bold shrink-0 shadow-md transition-transform hover:scale-105">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </button>
                    </form>
                </div>

                <!-- Dynamic Multi-Platform Reviews (Google Business, Facebook, Trustpilot) -->
                @include('partials.hero_social_reviews')

            </div>

            <!-- Right Hero Wide Landscape Photo (6 Cols) - High-End Real Workspace Visual -->
            <div class="lg:col-span-6 relative flex items-center justify-center">
                <div class="relative w-full rounded-3xl overflow-hidden shadow-2xl border border-slate-200 group shimmer-card">
                    <img data-cms-image="hero_image_url" 
                         src="{{ asset(ltrim(\App\Models\SiteSetting::get('hero_image_url', '/images/hero-real-students.jpg'), '/')) }}" 
                         alt="Morning-IT Tech Workspace & Practical Lab in Chapainawabganj" 
                         class="w-full h-[360px] sm:h-[420px] lg:h-[450px] object-cover group-hover:scale-105 transition-transform duration-700">
                    
                    <!-- Top Admission Badge -->
                    <div class="absolute top-5 left-5">
                        <span class="px-4 py-1.5 rounded-full text-xs font-extrabold bg-[#E11D74] text-white shadow-xl uppercase tracking-wider flex items-center gap-2 glow-breathe">
                            <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                            <span data-cms-text="hero_badge_text">{{ \App\Models\SiteSetting::get('hero_badge_text', 'ADMISSION OPEN — 2026-27') }}</span>
                        </span>
                    </div>

                    <!-- Floating Ambient Live Stats Pill 1 -->
                    <div class="absolute bottom-5 left-5 hidden sm:flex items-center gap-2.5 px-4 py-2.5 rounded-2xl bg-white/95 backdrop-blur-md border border-white/40 shadow-2xl animate-float">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-pink-500 to-rose-500 text-white flex items-center justify-center text-sm font-black shadow-md">
                            <svg class="w-4 h-4 text-white fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-black text-slate-900 leading-tight">100% Practical</p>
                            <p class="text-[10px] text-slate-500 font-bold">Live Marketplace Training</p>
                        </div>
                    </div>

                    <!-- Floating Ambient Live Stats Pill 2 -->
                    <div class="absolute top-5 right-5 hidden sm:flex items-center gap-2 px-3.5 py-2 rounded-2xl bg-[#0A1128]/90 text-white backdrop-blur-md border border-white/20 shadow-2xl animate-float-reverse">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="text-[11px] font-extrabold">১২ মাস মাস্টারকোর্স</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endif

<!-- 2. "We are Providing Offline & Online Courses" Card Section -->
@php $labEnabled = \App\Models\SiteSetting::get('section_lab_enabled', '1') !== '0'; @endphp
@if($labEnabled || $isBuilderAdmin)
<section data-section-id="lab" data-section-name="2. Lab & Workstations" data-section-key="section_lab_enabled" class="py-6 bg-white {{ !$labEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/90 shadow-[0_4px_30px_rgba(0,0,0,0.04)]">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                
                <!-- Left Authentic Real Computer Training Lab Photo -->
                <div class="lg:col-span-5 relative rounded-2xl overflow-hidden shadow-lg border border-slate-200 group">
                    <img data-cms-image="sec2_image_url" src="{{ asset(ltrim(\App\Models\SiteSetting::get('sec2_image_url', 'images/offline-class.jpg'), '/')) }}" alt="Morning-IT Offline Classroom Computer Lab in Chapainawabganj" class="w-full h-[260px] sm:h-[300px] object-cover group-hover:scale-105 transition-transform duration-500">
                </div>

                <!-- Right Content & Stats -->
                <div class="lg:col-span-7 space-y-4">
                    <h2 data-cms-text="sec2_title" class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900">
                        {{ \App\Models\SiteSetting::get('sec2_title', 'We are Providing Offline & Online Courses') }}
                    </h2>

                    <p data-cms-text="sec2_desc" class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                        {{ \App\Models\SiteSetting::get('sec2_desc', 'Practical project-based curriculum designed for global freelancing. Attend live Google Meet classes or sit at our modern computer lab in Chapainawabganj Sadar with 1-on-1 mentor guidance.') }}
                    </p>

                    <!-- 4 Counter Stats -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-2 border-t border-slate-100">
                        <div>
                            <p class="font-heading font-black text-2xl text-slate-900">2400+</p>
                            <p class="text-xs text-slate-500 font-medium">Students Trained</p>
                        </div>
                        <div>
                            <p class="font-heading font-black text-2xl text-orange-600">98%</p>
                            <p class="text-xs text-slate-500 font-medium">Placement Rate</p>
                        </div>
                        <div>
                            <p class="font-heading font-black text-2xl text-slate-900">2400+</p>
                            <p class="text-xs text-slate-500 font-medium">Successful Graduates</p>
                        </div>
                        <div>
                            <p class="font-heading font-black text-2xl text-emerald-600">24/7</p>
                            <p class="text-xs text-slate-500 font-medium">Mentor Support</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>
@endif

<!-- 3. "Explore All-In-One Skills" Section (Dynamic Skill Modules) -->
@php 
    $catEnabled = \App\Models\SiteSetting::get('section_categories_enabled', '1') !== '0'; 
    $coreSkillsBadge = \App\Models\SiteSetting::get('core_skills_badge', '৬-ইন-১ ফ্ল্যাগশিপ প্রোগ্রাম');
    $coreSkillsTitle = \App\Models\SiteSetting::get('core_skills_title', 'যে ৬টি স্কিল আপনি শিখবেন');
    $coreSkillsDesc = \App\Models\SiteSetting::get('core_skills_desc', 'ফ্রিল্যান্সিং মার্কেটপ্লেসে সফল ক্যারিয়ার গড়তে প্রয়োজনীয় সব মেজর স্কিল একটি পরিপূর্ণ কোর্সে সাজানো হয়েছে।');
    $coreSkillsBtnText = \App\Models\SiteSetting::get('core_skills_btn_text', 'সিলেবাস ও বিস্তারিত দেখুন →');
    $coreSkillsBtnUrl = \App\Models\SiteSetting::get('core_skills_btn_url', route('courses.show', 'all-in-one-freelancing-course'));

    $skillsJson = \App\Models\SiteSetting::get('core_skills_list');
    $skillsList = $skillsJson ? json_decode($skillsJson, true) : null;
    if (empty($skillsList) || !is_array($skillsList)) {
        $skillsList = [
            ['title' => 'লোগো ডিজাইন', 'subtitle' => 'Illustrator, Vector Logo', 'icon' => 'logo', 'color' => 'pink', 'url' => route('courses.show', 'all-in-one-freelancing-course')],
            ['title' => 'গ্রাফিক ও UI ডিজাইন', 'subtitle' => 'Photoshop, Figma UI', 'icon' => 'design', 'color' => 'blue', 'url' => route('courses.show', 'all-in-one-freelancing-course')],
            ['title' => 'ডিজিটাল মার্কেটিং', 'subtitle' => 'SEO, Meta & Google Ads', 'icon' => 'marketing', 'color' => 'emerald', 'url' => route('courses.show', 'all-in-one-freelancing-course')],
            ['title' => 'ভিডিও এডিটিং', 'subtitle' => 'Premiere Pro, After Effects', 'icon' => 'video', 'color' => 'purple', 'url' => route('courses.show', 'all-in-one-freelancing-course')],
            ['title' => 'ভয়েস ওভার ও অডিও', 'subtitle' => 'Audition, Script Dubbing', 'icon' => 'audio', 'color' => 'amber', 'url' => route('courses.show', 'all-in-one-freelancing-course')],
            ['title' => 'বেসিক ও স্পোকেন ইংলিশ', 'subtitle' => 'Client Communication', 'icon' => 'english', 'color' => 'green', 'url' => route('courses.show', 'all-in-one-freelancing-course')],
        ];
    }

    $colorStyles = [
        'pink' => ['card' => 'bg-[#FFF1F2] border-pink-100 hover:border-pink-300', 'icon_bg' => 'bg-gradient-to-tr from-pink-500 to-rose-600 shadow-pink-500/30', 'text_hover' => 'group-hover:text-pink-600'],
        'blue' => ['card' => 'bg-[#EFF6FF] border-blue-100 hover:border-blue-300', 'icon_bg' => 'bg-gradient-to-tr from-blue-500 to-indigo-600 shadow-blue-500/30', 'text_hover' => 'group-hover:text-blue-600'],
        'emerald' => ['card' => 'bg-[#ECFDF5] border-emerald-100 hover:border-emerald-300', 'icon_bg' => 'bg-gradient-to-tr from-emerald-500 to-teal-600 shadow-emerald-500/30', 'text_hover' => 'group-hover:text-emerald-600'],
        'purple' => ['card' => 'bg-[#FAF5FF] border-purple-100 hover:border-purple-300', 'icon_bg' => 'bg-gradient-to-tr from-purple-500 to-violet-600 shadow-purple-500/30', 'text_hover' => 'group-hover:text-purple-600'],
        'amber' => ['card' => 'bg-[#FFF7ED] border-amber-100 hover:border-amber-300', 'icon_bg' => 'bg-gradient-to-tr from-amber-500 to-orange-600 shadow-amber-500/30', 'text_hover' => 'group-hover:text-amber-600'],
        'green' => ['card' => 'bg-[#F0FDF4] border-green-100 hover:border-green-300', 'icon_bg' => 'bg-gradient-to-tr from-teal-500 to-emerald-600 shadow-teal-500/30', 'text_hover' => 'group-hover:text-green-600'],
        'indigo' => ['card' => 'bg-[#EEF2FF] border-indigo-100 hover:border-indigo-300', 'icon_bg' => 'bg-gradient-to-tr from-indigo-500 to-blue-600 shadow-indigo-500/30', 'text_hover' => 'group-hover:text-indigo-600'],
        'rose' => ['card' => 'bg-[#FFF1F2] border-rose-100 hover:border-rose-300', 'icon_bg' => 'bg-gradient-to-tr from-rose-500 to-pink-600 shadow-rose-500/30', 'text_hover' => 'group-hover:text-rose-600'],
        'cyan' => ['card' => 'bg-[#ECFEFF] border-cyan-100 hover:border-cyan-300', 'icon_bg' => 'bg-gradient-to-tr from-cyan-500 to-teal-600 shadow-cyan-500/30', 'text_hover' => 'group-hover:text-cyan-600'],
        'orange' => ['card' => 'bg-[#FFF7ED] border-orange-100 hover:border-orange-300', 'icon_bg' => 'bg-gradient-to-tr from-orange-500 to-red-600 shadow-orange-500/30', 'text_hover' => 'group-hover:text-orange-600'],
    ];
@endphp
@if($catEnabled || $isBuilderAdmin)
<section data-section-id="categories" data-section-name="3. 6 Core Skill Tracks" data-section-key="section_categories_enabled" class="py-20 bg-white {{ !$catEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            
            <!-- Left Info & Button (4 Cols) -->
            <div class="lg:col-span-4 space-y-4 text-left">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-pink-50 text-pink-700 text-xs font-bold border border-pink-200"
                     data-cms-text="core_skills_badge">
                    <span>{{ $coreSkillsBadge }}</span>
                </div>
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 leading-tight"
                    data-cms-text="core_skills_title">
                    {{ $coreSkillsTitle }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed"
                   data-cms-text="core_skills_desc">
                    {{ $coreSkillsDesc }}
                </p>

                <div class="pt-2">
                    <a href="{{ $coreSkillsBtnUrl }}" 
                       class="inline-block px-8 py-3.5 rounded-full bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-lg shadow-pink-500/25 transition-all transform hover:scale-105"
                       data-cms-text="core_skills_btn_text">
                        {{ $coreSkillsBtnText }}
                    </a>
                </div>
            </div>

            <!-- Right Skill Tiles Grid (8 Cols) -->
            <div class="lg:col-span-8 grid grid-cols-2 sm:grid-cols-3 gap-4 sm:gap-6">
                
                @foreach($skillsList as $idx => $skill)
                @php
                    $colorKey = $skill['color'] ?? 'pink';
                    $style = $colorStyles[$colorKey] ?? $colorStyles['pink'];
                    $iconKey = $skill['icon'] ?? 'logo';
                    $targetUrl = !empty($skill['url']) ? $skill['url'] : route('courses.show', 'all-in-one-freelancing-course');
                @endphp
                <a href="{{ $targetUrl }}" 
                   class="p-6 rounded-3xl {{ $style['card'] }} border hover:shadow-xl transition-all flex flex-col justify-between space-y-3 group">
                    <div class="w-12 h-12 rounded-2xl {{ $style['icon_bg'] }} text-white flex items-center justify-center group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300">
                        @if($iconKey === 'logo')
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                        @elseif($iconKey === 'design')
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        @elseif($iconKey === 'marketing')
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        @elseif($iconKey === 'video')
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        @elseif($iconKey === 'audio')
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                        @elseif($iconKey === 'english')
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        @elseif($iconKey === 'code')
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                        @elseif($iconKey === 'laptop')
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        @elseif($iconKey === 'mobile')
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        @elseif($iconKey === 'ai')
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        @elseif($iconKey === 'cyber')
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        @else
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        @endif
                    </div>
                    <div>
                        <h3 class="font-heading font-black text-sm sm:text-base text-slate-900 {{ $style['text_hover'] }} transition-colors">{{ $skill['title'] ?? 'Skill Title' }}</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $skill['subtitle'] ?? '' }}</p>
                    </div>
                </a>
                @endforeach

            </div>

        </div>
    </div>
</section>
@endif

<!-- 4. "Student Feedback" Section (4 Video Preview Cards) -->
@php $feedbackEnabled = \App\Models\SiteSetting::get('section_feedback_enabled', '0') === '1'; @endphp
@if($feedbackEnabled)
<section data-section-id="feedback" data-section-name="4. Student Feedback" data-section-key="section_feedback_enabled" class="py-16 bg-[#FAFAFC] border-t border-slate-100">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <div class="flex items-center justify-between">
            <div>
                <h2 data-cms-text="sec_feedback_title" class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900">
                    {{ \App\Models\SiteSetting::get('sec_feedback_title', 'Student Feedback') }}
                </h2>
                <p data-cms-text="sec_feedback_desc" class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    {{ \App\Models\SiteSetting::get('sec_feedback_desc', 'Real video feedback from our graduates in Chapainawabganj') }}
                </p>
            </div>

            <a href="{{ route('courses.index') }}" class="px-5 py-2 rounded-full bg-[#E11D74] hover:bg-[#C51162] text-white font-bold text-xs transition-colors">
                Explore Courses →
            </a>
        </div>

        <!-- 4 Student Video Cards Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6">
            
            <!-- Video 1 -->
            <div class="relative rounded-2xl overflow-hidden shadow-md border border-slate-200 group cursor-pointer aspect-[3/4]" @click="videoModal = true">
                <img data-cms-image="feedback_1_img" src="{{ asset(ltrim(\App\Models\SiteSetting::get('feedback_1_img', 'images/feedback-1.jpg'), '/')) }}" alt="Student Feedback" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-11 h-11 rounded-full bg-[#FFB800] text-black flex items-center justify-center font-bold shadow-lg group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </div>
                </div>
                <div class="absolute bottom-3 left-3 right-3 text-white">
                    <p data-cms-text="feedback_1_name" class="font-bold text-xs leading-tight">{{ \App\Models\SiteSetting::get('feedback_1_name', 'Jannatul Ferdous') }}</p>
                    <p data-cms-text="feedback_1_role" class="text-[10px] text-slate-300">{{ \App\Models\SiteSetting::get('feedback_1_role', 'SEO & Digital Marketing') }}</p>
                </div>
            </div>

            <!-- Video 2 -->
            <div class="relative rounded-2xl overflow-hidden shadow-md border border-slate-200 group cursor-pointer aspect-[3/4]" @click="videoModal = true">
                <img data-cms-image="feedback_2_img" src="{{ asset(ltrim(\App\Models\SiteSetting::get('feedback_2_img', 'images/feedback-2.jpg'), '/')) }}" alt="Student Feedback" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-11 h-11 rounded-full bg-[#FFB800] text-black flex items-center justify-center font-bold shadow-lg group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </div>
                </div>
                <div class="absolute bottom-3 left-3 right-3 text-white">
                    <p data-cms-text="feedback_2_name" class="font-bold text-xs leading-tight">{{ \App\Models\SiteSetting::get('feedback_2_name', 'Tanvir Ahmed') }}</p>
                    <p data-cms-text="feedback_2_role" class="text-[10px] text-slate-300">{{ \App\Models\SiteSetting::get('feedback_2_role', 'Upwork Web Developer') }}</p>
                </div>
            </div>

            <!-- Video 3 -->
            <div class="relative rounded-2xl overflow-hidden shadow-md border border-slate-200 group cursor-pointer aspect-[3/4]" @click="videoModal = true">
                <img data-cms-image="feedback_3_img" src="{{ asset(ltrim(\App\Models\SiteSetting::get('feedback_3_img', 'images/feedback-3.jpg'), '/')) }}" alt="Student Feedback" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-11 h-11 rounded-full bg-[#FFB800] text-black flex items-center justify-center font-bold shadow-lg group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </div>
                </div>
                <div class="absolute bottom-3 left-3 right-3 text-white">
                    <p data-cms-text="feedback_3_name" class="font-bold text-xs leading-tight">{{ \App\Models\SiteSetting::get('feedback_3_name', 'Nusrat Jahan') }}</p>
                    <p data-cms-text="feedback_3_role" class="text-[10px] text-slate-300">{{ \App\Models\SiteSetting::get('feedback_3_role', 'Fiverr UI/UX Designer') }}</p>
                </div>
            </div>

            <!-- Video 4 -->
            <div class="relative rounded-2xl overflow-hidden shadow-md border border-slate-200 group cursor-pointer aspect-[3/4]" @click="videoModal = true">
                <img data-cms-image="feedback_4_img" src="{{ asset(ltrim(\App\Models\SiteSetting::get('feedback_4_img', 'images/feedback-4.jpg'), '/')) }}" alt="Student Feedback" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-11 h-11 rounded-full bg-[#FFB800] text-black flex items-center justify-center font-bold shadow-lg group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </div>
                </div>
                <div class="absolute bottom-3 left-3 right-3 text-white">
                    <p data-cms-text="feedback_4_name" class="font-bold text-xs leading-tight">{{ \App\Models\SiteSetting::get('feedback_4_name', 'Rakibul Hasan') }}</p>
                    <p data-cms-text="feedback_4_role" class="text-[10px] text-slate-300">{{ \App\Models\SiteSetting::get('feedback_4_role', 'Video Editor & Motion') }}</p>
                </div>
            </div>

        </div>

    </div>
</section>
@endif

<!-- 5. "Popular Courses" Section (Spotlighting the Flagship All In One Freelancing Course) -->
@php $popularEnabled = \App\Models\SiteSetting::get('section_popular_courses_enabled', '1') !== '0'; @endphp
@if($popularEnabled || $isBuilderAdmin)
<section data-section-id="popular_courses" data-section-name="5. All In One Course Spotlight" data-section-key="section_popular_courses_enabled" class="py-20 bg-[#0A1128] text-white {{ !$popularEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <div class="text-center space-y-3 max-w-2xl mx-auto">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-pink-500/20 border border-pink-500/40 text-pink-300 text-xs font-black uppercase tracking-wider">
                <svg class="w-3.5 h-3.5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span>MORNING-IT FLAGSHIP CAREER PROGRAM</span>
            </div>
            <h2 class="font-heading font-black text-3xl sm:text-4xl text-white">
                All In One Freelancing Course (অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স)
            </h2>
            <p class="text-xs sm:text-sm text-slate-300">
                লোগো ডিজাইন, গ্রাফিক্স ডিজাইন, ডিজিটাল মার্কেটিং, ভিডিও এডিটিং, ভয়েস ওভার এবং ক্লায়েন্ট কমিউনিকেশনের জন্য বেসিক ইংলিশ—সবকিছু একটি সম্পূর্ণ কমপ্লিট কোর্সে।
            </p>
        </div>

        <!-- Flagship Hero Card for All In One Course -->
        <div class="p-8 sm:p-12 rounded-3xl bg-white/5 border-2 border-white/10 backdrop-blur-md shadow-2xl space-y-10 shimmer-card interactive-card">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <!-- Left Details (7 Cols) -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="px-3.5 py-1.5 rounded-full bg-pink-500 text-white text-xs font-black shadow-md glow-breathe" data-cms-text="flagship_badge_admission">
                            {{ \App\Models\SiteSetting::get('flagship_badge_admission', 'সরাসরি ভর্তি চলছে') }}
                        </span>
                        <span class="px-3.5 py-1.5 rounded-full bg-[#FFB800] text-slate-950 text-xs font-black shadow-md" data-cms-text="flagship_badge_duration">
                            {{ \App\Models\SiteSetting::get('flagship_badge_duration', '১ বছর (১২ মাস)') }}
                        </span>
                        <span class="px-3.5 py-1.5 rounded-full bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 text-xs font-bold flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-emerald-400 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span data-cms-text="flagship_badge_rating">{{ \App\Models\SiteSetting::get('flagship_badge_rating', '4.9 (২,৪০০+ সফল শিক্ষার্থী)') }}</span>
                        </span>
                    </div>

                    <h3 class="font-heading font-black text-2xl sm:text-3xl text-white leading-tight" data-cms-text="flagship_skills_title">
                        {{ \App\Models\SiteSetting::get('flagship_skills_title', '৬টি হাই-ইনকাম স্কিল + আন্তর্জাতিক মার্কেটপ্লেস ও ডিরেক্ট ক্লায়েন্ট অনবোর্ডিং') }}
                    </h3>

                    <!-- Dynamic Domain Chips (Populated dynamically from SiteSetting / Admin CMS) -->
                    @php
                        $rawSkills = \App\Models\SiteSetting::getJson('flagship_skills_list', []);
                        if (empty($rawSkills)) {
                            $rawSkills = [
                                [
                                    'title' => \App\Models\SiteSetting::get('flagship_skill_1_title', 'লোগো ও ব্র্যান্ড আইডেন্টিটি'),
                                    'desc' => \App\Models\SiteSetting::get('flagship_skill_1_desc', 'Adobe Illustrator, Vector Crafting'),
                                    'icon' => 'logo',
                                    'color' => 'pink'
                                ],
                                [
                                    'title' => \App\Models\SiteSetting::get('flagship_skill_2_title', 'গ্রাফিক ডিজাইন ও UI/UX'),
                                    'desc' => \App\Models\SiteSetting::get('flagship_skill_2_desc', 'Photoshop, Figma, Brand Assets'),
                                    'icon' => 'design',
                                    'color' => 'blue'
                                ],
                                [
                                    'title' => \App\Models\SiteSetting::get('flagship_skill_3_title', 'ডিজিটাল মার্কেটিং ও অ্যাডস'),
                                    'desc' => \App\Models\SiteSetting::get('flagship_skill_3_desc', 'Meta Ads, Google Ads, SEO Funnel'),
                                    'icon' => 'marketing',
                                    'color' => 'emerald'
                                ],
                                [
                                    'title' => \App\Models\SiteSetting::get('flagship_skill_4_title', 'ভিডিও এডিটিং ও মোশন'),
                                    'desc' => \App\Models\SiteSetting::get('flagship_skill_4_desc', 'Premiere Pro, After Effects, Reels'),
                                    'icon' => 'video',
                                    'color' => 'purple'
                                ],
                                [
                                    'title' => \App\Models\SiteSetting::get('flagship_skill_5_title', 'ভয়েস ওভার ও অডিও প্রোডাকশন'),
                                    'desc' => \App\Models\SiteSetting::get('flagship_skill_5_desc', 'Adobe Audition, Commercial Dubbing'),
                                    'icon' => 'audio',
                                    'color' => 'amber'
                                ],
                                [
                                    'title' => \App\Models\SiteSetting::get('flagship_skill_6_title', 'বেসিক ও স্পোকেন ইংলিশ'),
                                    'desc' => \App\Models\SiteSetting::get('flagship_skill_6_desc', 'Client Communication, Proposal Writing'),
                                    'icon' => 'english',
                                    'color' => 'green'
                                ]
                            ];
                        }
                    @endphp

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        @foreach($rawSkills as $idx => $skill)
                        @php
                            $sTitle = $skill['title'] ?? 'স্কিল নাম';
                            $sDesc = $skill['subtitle'] ?? ($skill['desc'] ?? '');
                            $sIcon = $skill['icon'] ?? 'design';
                            $sColor = $skill['color'] ?? 'pink';

                            $iconColorClass = match($sColor) {
                                'blue' => 'text-blue-400',
                                'emerald' => 'text-emerald-400',
                                'purple' => 'text-purple-400',
                                'amber' => 'text-amber-400',
                                'green' => 'text-green-400',
                                'indigo' => 'text-indigo-400',
                                'rose' => 'text-rose-400',
                                'cyan' => 'text-cyan-400',
                                default => 'text-pink-400',
                            };
                        @endphp
                        <div class="p-3.5 rounded-2xl bg-white/10 border border-white/10 flex items-center gap-3 hover:bg-white/15 transition-all group">
                            <div class="{{ $iconColorClass }} shrink-0 group-hover:scale-110 transition-transform">
                                @if($sIcon === 'logo')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                                @elseif($sIcon === 'design')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                @elseif($sIcon === 'marketing')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                @elseif($sIcon === 'video')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                @elseif($sIcon === 'audio')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                                @elseif($sIcon === 'english')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                @elseif($sIcon === 'web')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                                @elseif($sIcon === 'ai')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                @elseif($sIcon === 'star')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                @else
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <strong class="text-white block font-bold truncate">{{ $sTitle }}</strong>
                                <span class="text-[11px] text-slate-300 block truncate">{{ $sDesc }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Price & CTA Bar -->
                    <div class="p-6 rounded-2xl bg-gradient-to-r from-pink-600/30 via-slate-900 to-amber-500/20 border border-white/15 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <span class="text-[11px] text-slate-300 uppercase tracking-wider font-bold block">সম্পূর্ণ কোর্স ফি (Full Program Fee):</span>
                            <div class="flex items-baseline gap-2">
                                <span class="font-heading font-black text-3xl sm:text-4xl text-[#FFB800] tracking-tight" data-cms-text="flagship_fee">{{ \App\Models\SiteSetting::get('flagship_fee', '৳ ২১,০০০') }}</span>
                                <span class="text-xs text-slate-300" data-cms-text="flagship_fee_duration">{{ \App\Models\SiteSetting::get('flagship_fee_duration', '/ ১২ মাস (১ বছর সম্পূর্ণ কোর্স)') }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <a href="{{ route('courses.index') }}#enrollNow" class="px-8 py-4 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-xs sm:text-sm shadow-xl shadow-pink-500/30 transition-all hover:scale-105 glow-breathe">
                                <span data-cms-text="flagship_cta_text">{{ \App\Models\SiteSetting::get('flagship_cta_text', 'Pay Now (ফি ৳ ২১,০০০) →') }}</span>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Right Visual Banner Card (5 Cols) / Dynamic Slideshow -->
                @php
                    $rawSlides = \App\Models\SiteSetting::get('flagship_slides', null);
                    $slidesList = [];
                    if ($rawSlides) {
                        $decoded = json_decode($rawSlides, true);
                        if (is_array($decoded) && count($decoded) > 0) {
                            $slidesList = array_values(array_filter($decoded));
                        }
                    }
                    if (empty($slidesList)) {
                        $flagshipImg = \App\Models\SiteSetting::get('flagship_image_url', '/images/course-graphic-design-3d.jpg');
                        $slidesList = [$flagshipImg];
                    }
                    $slideshowInterval = (int) \App\Models\SiteSetting::get('flagship_slideshow_interval', '4000');
                    if ($slideshowInterval < 2000) $slideshowInterval = 4000;
                @endphp
                <div class="lg:col-span-5"
                     x-data="{
                         activeSlide: 0,
                         totalSlides: {{ count($slidesList) }},
                         timer: null,
                         start() {
                             if (this.totalSlides > 1) {
                                 this.timer = setInterval(() => {
                                     this.next();
                                 }, {{ $slideshowInterval }});
                             }
                         },
                         stop() {
                             if (this.timer) clearInterval(this.timer);
                         },
                         next() {
                             this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                         },
                         prev() {
                             this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
                         },
                         goTo(idx) {
                             this.activeSlide = idx;
                         }
                     }"
                     x-init="start()"
                     @mouseenter="stop()"
                     @mouseleave="start()">
                    
                    <div class="rounded-3xl overflow-hidden shadow-2xl border-2 border-white/20 bg-slate-950 group relative h-80 sm:h-96">
                        @foreach($slidesList as $idx => $slideImg)
                        @php
                            $slideSrc = (str_starts_with($slideImg, 'http') || str_starts_with($slideImg, '/')) ? $slideImg : asset($slideImg);
                        @endphp
                        <div x-show="activeSlide === {{ $idx }}"
                             x-transition:enter="transition ease-out duration-700"
                             x-transition:enter-start="opacity-0 scale-105"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-500 absolute inset-0"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="w-full h-full absolute inset-0">
                            <img src="{{ $slideSrc }}" alt="All In One Freelancing Course - Slide {{ $idx + 1 }}" data-cms-img="flagship_image_url" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        </div>
                        @endforeach

                        <!-- Gradient Overlay & Texts -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent flex flex-col justify-end p-6 z-10 pointer-events-none">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs font-black text-pink-400 uppercase tracking-wider pointer-events-auto" data-cms-text="flagship_image_badge">{{ \App\Models\SiteSetting::get('flagship_image_badge', 'CHAPAINAWABGANJ CAMPUS + ONLINE LIVE') }}</span>
                                @if(count($slidesList) > 1)
                                <span class="px-2.5 py-0.5 rounded-full bg-black/60 backdrop-blur-md text-[10px] font-mono font-bold text-white/90 border border-white/20">
                                    <span x-text="activeSlide + 1"></span> / {{ count($slidesList) }}
                                </span>
                                @endif
                            </div>
                            <h4 class="font-heading font-black text-xl text-white pointer-events-auto" data-cms-text="flagship_image_title">{{ \App\Models\SiteSetting::get('flagship_image_title', 'মর্নিং-আইটি সদর ল্যাব ও লাইভ মেন্টরশিপ') }}</h4>
                            <p class="text-xs text-slate-300 mt-1 pointer-events-auto" data-cms-text="flagship_image_desc">{{ \App\Models\SiteSetting::get('flagship_image_desc', 'ফ্রি কম্পিউটার স্টেশন, দ্রুতগতির ইন্টারনেট ও আজীবন সাপোর্ট।') }}</p>
                        </div>

                        <!-- Left & Right Arrow Controls (Visible on hover if > 1 slide) -->
                        @if(count($slidesList) > 1)
                        <button type="button" @click.stop="prev()" aria-label="Previous Slide"
                                class="absolute left-3.5 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-black/50 hover:bg-[#E11D74] text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all backdrop-blur-md border border-white/20 shadow-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button type="button" @click.stop="next()" aria-label="Next Slide"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-black/50 hover:bg-[#E11D74] text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all backdrop-blur-md border border-white/20 shadow-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </button>

                        <!-- Bottom Dots Indicator -->
                        <div class="absolute bottom-2.5 left-1/2 -translate-x-1/2 z-20 flex items-center gap-1.5">
                            @foreach($slidesList as $idx => $s)
                            <button type="button" @click.stop="goTo({{ $idx }})" aria-label="Go to slide {{ $idx + 1 }}"
                                    class="h-1.5 rounded-full transition-all duration-300"
                                    :class="activeSlide === {{ $idx }} ? 'w-6 bg-pink-500 shadow-md shadow-pink-500/50' : 'w-2 bg-white/50 hover:bg-white'"></button>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>
@endif

<!-- 6. FREE UPCOMING SEMINARS & WORKSHOPS (Dynamic from LiveClass Database) -->
@php 
    $seminarsEnabled = \App\Models\SiteSetting::get('section_seminars_enabled', '1') !== '0'; 
    $displaySeminars = $upcomingLiveClasses ?? \App\Models\LiveClass::orderBy('is_live', 'desc')->orderBy('start_at', 'asc')->take(6)->get();
@endphp
@if($seminarsEnabled || $isBuilderAdmin)
<section data-section-id="seminars" data-section-name="6. Free Seminars" data-section-key="section_seminars_enabled" class="py-20 md:py-24 bg-white border-t border-slate-100 {{ !$seminarsEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-extrabold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    <span>লাইভ সেমিনার ও ওয়ার্কশপ</span>
                </div>
                <h2 data-cms-text="sec_seminars_title" class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900">
                    {{ \App\Models\SiteSetting::get('sec_seminars_title', 'Free Online & Campus Seminars') }}
                </h2>
                <p data-cms-text="sec_seminars_desc" class="text-xs sm:text-sm text-slate-500">
                    {{ \App\Models\SiteSetting::get('sec_seminars_desc', 'গুগল মিট এবং চাঁপাইনবাবগঞ্জ সদর ল্যাবে ফ্রি রেজিস্ট্রেশন করে অংশগ্রহণ করুন') }}
                </p>
            </div>

            <a href="{{ route('live-classes.index') }}" class="px-6 py-3 rounded-full bg-slate-900 hover:bg-pink-600 text-white font-bold text-xs transition-colors self-start sm:self-auto shadow-sm">
                View All Seminars →
            </a>
        </div>

        @if($displaySeminars->isNotEmpty())
        <!-- Dynamic Seminar Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($displaySeminars as $seminar)
            <div class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-md hover:shadow-xl transition-all flex flex-col justify-between group">
                <div>
                    <div class="relative h-56 overflow-hidden bg-slate-950">
                        @php
                            $thumb = asset('images/seminar-digital-marketing.jpg');
                            if (stripos($seminar->title, 'logo') !== false || stripos($seminar->category, 'লোগো') !== false) {
                                $thumb = asset('images/seminar-logo-design.jpg');
                            } elseif (stripos($seminar->title, 'graphic') !== false || stripos($seminar->category, 'গ্রাফিক') !== false) {
                                $thumb = asset('images/seminar-graphic-design.jpg');
                            } elseif (stripos($seminar->title, 'video') !== false || stripos($seminar->category, 'ভিডিও') !== false) {
                                $thumb = asset('images/feedback-4.jpg');
                            } elseif (stripos($seminar->title, 'web') !== false || stripos($seminar->category, 'ওয়েব') !== false) {
                                $thumb = asset('images/course-full-stack-web-3d.jpg');
                            }
                        @endphp
                        <img src="{{ $thumb }}" alt="{{ $seminar->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @if($seminar->is_live)
                        <div class="absolute top-4 left-4 bg-rose-600 text-white text-[11px] font-black px-3 py-1 rounded-full shadow-lg flex items-center gap-1.5 animate-pulse">
                            <span class="w-2 h-2 rounded-full bg-white"></span>
                            <span>LIVE NOW</span>
                        </div>
                        @else
                        <div class="absolute top-4 left-4 bg-black/70 backdrop-blur-sm text-white text-[11px] font-bold px-3 py-1 rounded-full border border-white/20">
                            {{ $seminar->category ?: 'Free Seminar' }}
                        </div>
                        @endif
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="flex items-center justify-between text-xs">
                            <span class="inline-flex items-center gap-1.5 text-emerald-600 font-bold">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                <span>{{ $seminar->platform ?: 'Google Meet Live' }}</span>
                            </span>
                            <span class="text-slate-400 font-medium">
                                {{ $seminar->start_at ? \Carbon\Carbon::parse($seminar->start_at)->format('d M, h:i A') : 'শীঘ্রই আসছে' }}
                            </span>
                        </div>
                        <h3 class="font-heading font-bold text-lg text-slate-900 leading-snug">
                            {{ $seminar->title }}
                        </h3>
                        <p class="text-xs text-slate-600 line-clamp-2">
                            {{ $seminar->topic_outline ?: 'ফ্রিল্যান্সিং ক্যারিয়ার, স্কিল ডেভেলপমেন্ট ও সরাসরি মেন্টরশিপ গাইডলাইন ফ্রি সেমিনার।' }}
                        </p>
                        <p class="text-[11px] text-pink-600 font-semibold">
                            স্পিকার: <strong class="text-slate-900">{{ $seminar->instructor_name ?: 'Morning-IT Faculty' }}</strong>
                        </p>
                    </div>
                </div>
                <div class="p-6 pt-0">
                    <a href="{{ route('seminars.join', $seminar->id) }}" target="_blank" class="block w-full py-3.5 rounded-full bg-[#10B981] hover:bg-emerald-700 text-white font-bold text-xs text-center shadow-md transition-all">
                        ফ্রি রেজিস্ট্রেশন করুন (Join Live) →
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <!-- Sleek Empty State When No Seminars are Scheduled -->
        <div class="p-10 sm:p-14 rounded-3xl bg-slate-50 border-2 border-dashed border-slate-200 text-center space-y-4 max-w-3xl mx-auto">
            <div class="w-16 h-16 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center mx-auto shadow-sm">
                <svg class="w-8 h-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
            </div>
            <div class="space-y-1">
                <h3 class="font-heading font-extrabold text-xl sm:text-2xl text-slate-900">
                    বর্তমানে কোনো নির্ধারিত ফ্রি সেমিনার নেই
                </h3>
                <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto">
                    খুব শীঘ্রই আমাদের নতুন লাইভ ক্যারিয়ার ওয়ার্কশপ ও সেমিনারের সময়সূচি ঘোষণা করা হবে।
                </p>
            </div>
            <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('courses.index') }}" class="px-6 py-3 rounded-full bg-[#0A1128] hover:bg-pink-600 text-white font-bold text-xs transition-colors shadow-sm">
                    কোর্সসমূহ দেখুন →
                </a>
                <a href="{{ \App\Models\SiteSetting::get('social_whatsapp', 'https://wa.me/8801707240307') }}" target="_blank" class="px-6 py-3 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-colors shadow-sm flex items-center gap-2">
                    <span>হোয়াটসঅ্যাপে আপডেট পান (+880 1707-240307)</span>
                </a>
            </div>
        </div>
        @endif

    </div>
</section>
@endif

<!-- 7. "Student Success Stories" Video Showcase -->
@php $successEnabled = \App\Models\SiteSetting::get('section_success_enabled', '0') === '1'; @endphp
@if($successEnabled)
<section data-section-id="success" data-section-name="7. Success Stories" data-section-key="section_success_enabled" class="py-16 bg-[#FAFAFC] border-t border-slate-100" x-data="{ activeTab: 'all' }">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <div class="text-center space-y-2 max-w-xl mx-auto">
            <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900">
                Success Story
            </h2>
            <p class="text-xs sm:text-sm text-slate-500">
                Inspiring journeys of students who achieved financial freedom with Morning-IT
            </p>
        </div>

        <!-- Filter Tabs -->
        <div class="flex flex-wrap items-center justify-center gap-2">
            <button @click="activeTab = 'all'" :class="activeTab === 'all' ? 'bg-pink-600 text-white' : 'bg-white text-slate-700 border border-slate-200'" class="px-4 py-1.5 rounded-full text-xs font-bold transition-colors">
                All
            </button>
            <button @click="activeTab = 'web'" :class="activeTab === 'web' ? 'bg-pink-600 text-white' : 'bg-white text-slate-700 border border-slate-200'" class="px-4 py-1.5 rounded-full text-xs font-bold transition-colors">
                Web Development
            </button>
            <button @click="activeTab = 'marketing'" :class="activeTab === 'marketing' ? 'bg-pink-600 text-white' : 'bg-white text-slate-700 border border-slate-200'" class="px-4 py-1.5 rounded-full text-xs font-bold transition-colors">
                Digital Marketing
            </button>
            <button @click="activeTab = 'design'" :class="activeTab === 'design' ? 'bg-pink-600 text-white' : 'bg-white text-slate-700 border border-slate-200'" class="px-4 py-1.5 rounded-full text-xs font-bold transition-colors">
                Graphic Design
            </button>
        </div>

        <!-- 3 Success Story Video Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
            
            <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-md group cursor-pointer" @click="videoModal = true">
                <div class="relative h-48 bg-slate-900">
                    <img src="{{ asset('images/feedback-2.jpg') }}" alt="Success" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                        <div class="w-12 h-12 rounded-full bg-[#FFB800] text-black flex items-center justify-center font-bold shadow-lg">
                            <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    </div>
                </div>
                <div class="p-4 space-y-1">
                    <span class="text-[10px] font-bold text-pink-600 uppercase">Upwork Success</span>
                    <h4 class="font-bold text-sm text-slate-900">How Tanvir Earns $1,400/mo on Upwork from Chapainawabganj</h4>
                </div>
            </div>

            <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-md group cursor-pointer" @click="videoModal = true">
                <div class="relative h-48 bg-slate-900">
                    <img src="{{ asset('images/feedback-1.jpg') }}" alt="Success" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                        <div class="w-12 h-12 rounded-full bg-[#FFB800] text-black flex items-center justify-center font-bold shadow-lg">
                            <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    </div>
                </div>
                <div class="p-4 space-y-1">
                    <span class="text-[10px] font-bold text-pink-600 uppercase">Agency Growth</span>
                    <h4 class="font-bold text-sm text-slate-900">Jannatul Manages Digital Ads for 4 E-Commerce Brands</h4>
                </div>
            </div>

            <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-md group cursor-pointer" @click="videoModal = true">
                <div class="relative h-48 bg-slate-900">
                    <img src="{{ asset('images/feedback-4.jpg') }}" alt="Success" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                        <div class="w-12 h-12 rounded-full bg-[#FFB800] text-black flex items-center justify-center font-bold shadow-lg">
                            <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    </div>
                </div>
                <div class="p-4 space-y-1">
                    <span class="text-[10px] font-bold text-pink-600 uppercase">Fiverr Level 2</span>
                    <h4 class="font-bold text-sm text-slate-900">Rakibul's Journey: From Beginner to Level 2 Video Editor</h4>
                </div>
            </div>

        </div>

    </div>
</section>
@endif

<!-- 8. "Admission is going on" Wave Banner -->
@php $bannerEnabled = \App\Models\SiteSetting::get('section_admission_banner_enabled', '1') !== '0'; @endphp
@if($bannerEnabled || $isBuilderAdmin)
<section data-section-id="admission_banner" data-section-name="8. Admission Wave Banner" data-section-key="section_admission_banner_enabled" class="py-20 md:py-24 bg-[#0A1128] text-white relative overflow-hidden {{ !$bannerEnabled ? 'cms-hidden' : '' }}">
    
    <!-- Decorative Subtle Wave Line at Bottom -->
    <div class="absolute bottom-0 inset-x-0 pointer-events-none opacity-25">
        <svg class="w-full h-16 sm:h-20 text-white/30" viewBox="0 0 1440 80" fill="none" preserveAspectRatio="none">
            <path d="M0 40 C 360 80, 720 0, 1080 50 C 1260 70, 1380 30, 1440 40" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            <path d="M0 60 C 400 20, 800 75, 1200 30 C 1320 15, 1400 45, 1440 55" stroke="currentColor" stroke-width="1" stroke-linecap="round" opacity="0.6"/>
        </svg>
    </div>

    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6 relative z-10">
        <h2 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white tracking-tight">
            Admission is going on
        </h2>
        <p class="text-xs sm:text-sm text-slate-300 max-w-lg mx-auto leading-relaxed">
            Enroll now for offline lab stations in Chapainawabganj Sadar or live interactive online classes with special scholarship.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-4 pt-3">
            <a href="{{ route('courses.index') }}" class="px-8 py-3.5 rounded-full bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-lg shadow-pink-500/30 transition-all transform hover:scale-105">
                Apply Online
            </a>
            <a href="{{ route('contact') }}" class="px-8 py-3.5 rounded-full bg-white/10 border border-white/20 hover:bg-white/20 text-white font-bold text-xs transition-all">
                Contact Campus
            </a>
        </div>
    </div>
</section>
@endif

<!-- 9. "Blog" Tech Articles Section -->
@php $blogEnabled = \App\Models\SiteSetting::get('section_blog_enabled', '1') !== '0'; @endphp
@if($blogEnabled || $isBuilderAdmin)
<section data-section-id="blog" data-section-name="9. Blog Articles" data-section-key="section_blog_enabled" class="py-16 bg-white {{ !$blogEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <div class="flex items-center justify-between">
            <div>
                <h2 data-cms-text="sec_blog_title" class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900">
                    {{ \App\Models\SiteSetting::get('sec_blog_title', 'Blog & Knowledge Base') }}
                </h2>
                <p data-cms-text="sec_blog_desc" class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    {{ \App\Models\SiteSetting::get('sec_blog_desc', 'অল-ইন-ওয়ান ফ্রিল্যান্সিং কোর্সের স্কিল গাইডলাইন, মার্কেটপ্লেস স্ট্র্যাটেজি ও টিউটোরিয়াল') }}
                </p>
            </div>

            <a href="{{ route('blog.index') }}" class="px-5 py-2 rounded-full bg-[#E11D74] hover:bg-[#C51162] text-white font-bold text-xs transition-colors shadow-sm">
                View All Articles →
            </a>
        </div>

        <!-- 3 Dynamic Blog Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
                $postsToDisplay = isset($latestBlogPosts) && $latestBlogPosts->count() > 0 
                    ? $latestBlogPosts 
                    : \App\Models\BlogPost::where('is_published', true)->orderBy('created_at', 'desc')->orderBy('id', 'desc')->take(3)->get();
            @endphp

            @forelse($postsToDisplay as $post)
            @php
                $catColor = match(trim($post->category)) {
                    'লোগো ও ব্র্যান্ডিং' => 'bg-pink-50 text-pink-700',
                    'ডিজিটাল মার্কেটিং' => 'bg-emerald-50 text-emerald-700',
                    'ভিডিও এডিটিং' => 'bg-amber-50 text-amber-800',
                    'UI/UX ও গ্রাফিক্স' => 'bg-purple-50 text-purple-700',
                    'মার্কেটপ্লেস ও ক্যারিয়ার' => 'bg-blue-50 text-blue-700',
                    default => 'bg-pink-50 text-pink-700'
                };
            @endphp
            <a href="{{ route('blog.show', $post->slug) }}" class="bg-white rounded-3xl border-2 border-slate-200/90 overflow-hidden shadow-sm hover:shadow-xl hover:border-pink-400 transition-all flex flex-col justify-between group p-5 space-y-4">
                <div class="space-y-3">
                    <div class="h-48 rounded-2xl overflow-hidden bg-slate-950">
                        <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <span class="inline-block px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $catColor }}">
                        {{ $post->category }}
                    </span>
                    <h4 class="font-heading font-extrabold text-base text-slate-950 group-hover:text-pink-600 transition-colors leading-snug line-clamp-2">
                        {{ $post->title }}
                    </h4>
                    <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                        {{ $post->excerpt }}
                    </p>
                </div>
                <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                    <span>{{ $post->read_time }}</span>
                    <span class="font-bold text-pink-600 group-hover:translate-x-1 transition-transform">পড়ুন →</span>
                </div>
            </a>
            @empty
            <div class="col-span-3 text-center py-12 bg-white rounded-3xl border border-slate-200 text-slate-400">
                <p class="text-sm font-semibold">কোনো ব্লগ পোস্ট পাওয়া যায়নি।</p>
            </div>
            @endforelse
        </div>

    </div>
</section>
@endif

<!-- 10. "Working With" / Corporate Partners & Global Marketplaces (Enlarged & Full Color) -->
@php 
    $partnersEnabled = \App\Models\SiteSetting::get('section_partners_enabled', '1') !== '0'; 
    $partnersTitle = \App\Models\SiteSetting::get('partners_title', 'Working With');
    $partnersSubtitle = \App\Models\SiteSetting::get('partners_subtitle', 'Trusted by international freelancing marketplaces, tech platforms & partner networks');
    $rawPartners = \App\Models\SiteSetting::get('partners_list');
    $partnersList = !empty($rawPartners) ? json_decode($rawPartners, true) : null;
    if (empty($partnersList) || !is_array($partnersList)) {
        $partnersList = [
            ['name' => 'Mitlance', 'badge' => 'Our Platform', 'badge_color' => 'indigo', 'preset' => 'mitlance', 'logo_url' => '/images/mitlance-logo.png', 'url' => 'https://mitlance.com'],
            ['name' => 'Upwork', 'badge' => '', 'badge_color' => 'emerald', 'preset' => 'upwork', 'logo_url' => '', 'url' => 'https://www.upwork.com'],
            ['name' => 'fiverr.', 'badge' => '', 'badge_color' => 'emerald', 'preset' => 'fiverr', 'logo_url' => '', 'url' => 'https://www.fiverr.com'],
            ['name' => 'Freelancer', 'badge' => '', 'badge_color' => 'cyan', 'preset' => 'freelancer', 'logo_url' => '', 'url' => 'https://www.freelancer.com'],
            ['name' => 'Meta', 'badge' => '', 'badge_color' => 'blue', 'preset' => 'meta', 'logo_url' => '', 'url' => 'https://www.meta.com'],
            ['name' => 'Google Ads', 'badge' => '', 'badge_color' => 'amber', 'preset' => 'google_ads', 'logo_url' => '', 'url' => 'https://ads.google.com'],
            ['name' => 'YouTube', 'badge' => '', 'badge_color' => 'red', 'preset' => 'youtube', 'logo_url' => '', 'url' => 'https://www.youtube.com'],
        ];
    }
    $partnerCount = count($partnersList);
@endphp
@if($partnersEnabled || $isBuilderAdmin)
<section data-section-id="partners" data-section-name="10. Partner Marketplaces" data-section-key="section_partners_enabled" class="py-16 md:py-20 bg-slate-50/70 border-t border-slate-200/80 {{ !$partnersEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-10">
        <div class="space-y-2 max-w-xl mx-auto">
            <h3 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900" data-cms-text="partners_title">
                {{ $partnersTitle }}
            </h3>
            <p class="text-xs sm:text-sm text-slate-500" data-cms-text="partners_subtitle">
                {{ $partnersSubtitle }}
            </p>
        </div>

        <!-- Large Colorful Marketplaces Grid with Fixed Frame & Dynamic Flow -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 @if($partnerCount <= 4) lg:grid-cols-{{ max($partnerCount, 2) }} @elseif($partnerCount <= 6) lg:grid-cols-{{ $partnerCount }} @elseif($partnerCount == 7) lg:grid-cols-7 @elseif($partnerCount == 8) lg:grid-cols-4 xl:grid-cols-8 @else lg:grid-cols-4 xl:grid-cols-6 @endif gap-3.5 sm:gap-4 items-stretch max-w-7xl mx-auto">
            
            @foreach($partnersList as $partner)
                @php
                    $pName = $partner['name'] ?? 'Partner';
                    $pBadge = trim($partner['badge'] ?? '');
                    $bColor = $partner['badge_color'] ?? 'indigo';
                    $pPreset = $partner['preset'] ?? 'custom';
                    $pLogoUrl = trim($partner['logo_url'] ?? '');
                    $pUrl = !empty($partner['url']) ? $partner['url'] : '#';
                    
                    $badgeBg = match($bColor) {
                        'pink' => 'bg-pink-600',
                        'emerald' => 'bg-emerald-600',
                        'cyan' => 'bg-cyan-600',
                        'amber' => 'bg-amber-600',
                        'blue' => 'bg-blue-600',
                        'red' => 'bg-red-600',
                        default => 'bg-indigo-600',
                    };
                    $cardBorder = !empty($pBadge) ? 'border-2 border-indigo-200 hover:border-indigo-600' : 'border border-slate-200 hover:border-slate-400';
                @endphp

                <a href="{{ $pUrl }}" target="_blank" rel="noopener noreferrer" 
                   class="w-full h-16 sm:h-[72px] px-3 sm:px-4 py-3 rounded-2xl bg-white {{ $cardBorder }} shadow-sm hover:shadow-xl transition-all transform hover:-translate-y-1 flex items-center justify-center gap-1.5 sm:gap-2 group relative text-center">
                    
                    @if(!empty($pBadge))
                        <span class="absolute -top-2.5 px-2.5 py-0.5 rounded-full {{ $badgeBg }} text-white text-[8px] sm:text-[9px] font-black uppercase tracking-wider shadow-sm z-10 whitespace-nowrap">
                            {{ $pBadge }}
                        </span>
                    @endif

                    @php
                        $normName = strtolower(trim($pName));
                        $isMitlance = $pPreset === 'mitlance' || str_contains($normName, 'mitlance');
                        $isUpwork = $pPreset === 'upwork' || str_contains($normName, 'upwork');
                        $isFiverr = $pPreset === 'fiverr' || str_contains($normName, 'fiverr');
                        $isFreelancer = $pPreset === 'freelancer' || str_contains($normName, 'freelancer');
                        $isGuru = $pPreset === 'guru' || str_contains($normName, 'guru');
                        $isShutterstock = $pPreset === 'shutterstock' || str_contains($normName, 'shutterstock') || str_contains($normName, 'shutter');
                        $isGoogle = $pPreset === 'google' || $pPreset === 'google_ads' || str_contains($normName, 'google');
                        $isYoutube = $pPreset === 'youtube' || str_contains($normName, 'youtube');
                        $isMeta = $pPreset === 'meta' || str_contains($normName, 'meta') || str_contains($normName, 'facebook');
                        $isLinkedin = $pPreset === 'linkedin' || str_contains($normName, 'linkedin');
                        $isGithub = $pPreset === 'github' || str_contains($normName, 'github');
                        $isEnvato = $pPreset === 'envato' || str_contains($normName, 'envato') || str_contains($normName, 'themeforest');
                        $isBehance = $pPreset === 'behance' || str_contains($normName, 'behance');
                        $isDribbble = $pPreset === 'dribbble' || str_contains($normName, 'dribbble');
                    @endphp

                    {{-- 1. If direct image logo is provided and preset is not an inline SVG --}}
                    @if(!empty($pLogoUrl) && $pPreset === 'custom')
                        <img src="{{ \Illuminate\Support\Str::startsWith($pLogoUrl, ['http://', 'https://']) ? $pLogoUrl : asset(ltrim($pLogoUrl, '/')) }}" 
                             alt="{{ $pName }}" 
                             class="max-h-7 max-w-[125px] w-auto object-contain group-hover:scale-105 transition-transform"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="hidden items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-pink-500"></span>
                            <span class="font-heading font-bold text-xs sm:text-sm text-slate-800 tracking-tight">{{ $pName }}</span>
                        </div>

                    {{-- 2. Presets & Smart Brand Logo Fallbacks (100% Vector SVGs, Safe Everywhere) --}}
                    @elseif($isMitlance)
                        <img src="{{ asset('images/mitlance-logo.png') }}" 
                             alt="Mitlance" 
                             class="max-h-7 max-w-[125px] w-auto object-contain group-hover:scale-105 transition-transform"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="hidden items-center gap-1.5">
                            <span class="w-6 h-6 rounded-lg bg-indigo-600 text-white font-extrabold flex items-center justify-center text-xs shadow-sm">M</span>
                            <span class="font-heading font-black text-sm text-indigo-700 tracking-tight">Mitlance</span>
                        </div>

                    @elseif($isUpwork)
                        <div class="flex items-center gap-1.5 sm:gap-2">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-[#14A800] shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M18.561 13.158c-1.102 0-2.135-.467-3.074-1.227l.228-1.076.008-.042c.207-1.143.849-3.06 2.839-3.06 1.492 0 2.703 1.212 2.703 2.703-.001 1.489-1.212 2.702-2.704 2.702zm0-8.14c-2.539 0-4.51 1.649-5.31 4.366-1.22-1.834-2.148-4.036-2.687-5.892H7.828v7.195c0 1.961-1.591 3.552-3.552 3.552s-3.552-1.591-3.552-3.552V3.492H0v7.195c0 3.468 2.808 6.277 6.277 6.277s6.277-2.809 6.277-6.277c0-.285-.02-.566-.059-.842.842.848 1.838 1.482 3.018 1.821l-1.637 7.726h2.797l1.096-5.169c.264.048.536.075.815.075 3.031 0 5.488-2.457 5.488-5.488 0-3.031-2.457-5.488-5.511-5.488z"/>
                            </svg>
                            <span class="font-heading font-extrabold text-sm sm:text-base text-[#14A800] tracking-tight">Upwork</span>
                        </div>

                    @elseif($isFiverr)
                        <div class="flex items-center gap-1.5">
                            <span class="font-heading font-black text-lg sm:text-xl text-slate-900 tracking-tight">fiverr<span class="text-[#1DBF73] text-2xl leading-none font-bold">.</span></span>
                        </div>

                    @elseif($isFreelancer)
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#29B2FE] shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M14.076 0L8.797 4.966l4.237 3.322L14.076 0zm-5.016.942L0 9.42l7.24 1.258 1.82-9.736zm5.836 8.356L10.37 12.35l4.894 11.65 8.736-14.702h-9.098v-.002zm-6.666 4.02L.812 11.758l7.228 10.984.186-9.424z"/>
                            </svg>
                            <span class="font-heading font-extrabold text-xs sm:text-sm text-[#29B2FE] tracking-tight">Freelancer</span>
                        </div>

                    @elseif($isGuru)
                        <div class="flex items-center gap-1.5">
                            <div class="w-5 h-5 sm:w-6 sm:h-6 rounded-md bg-gradient-to-tr from-[#11314C] to-[#2581CE] text-white flex items-center justify-center font-black text-xs shadow-sm">
                                G
                            </div>
                            <span class="font-heading font-black text-sm sm:text-base text-[#11314C] tracking-tight">guru<span class="text-[#2581CE] text-xs font-bold">.com</span></span>
                        </div>

                    @elseif($isShutterstock)
                        <div class="flex items-center gap-1.5">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-[#EE2B24] shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm0 4.8a7.2 7.2 0 1 1 0 14.4 7.2 7.2 0 0 1 0-14.4zm-1.8 3.6a3.6 3.6 0 0 0-3.6 3.6h2.4a1.2 1.2 0 0 1 1.2-1.2V8.4zm3.6 1.2a1.2 1.2 0 0 1 1.2 1.2h2.4a3.6 3.6 0 0 0-3.6-3.6v2.4zm-1.8 4.8a1.2 1.2 0 0 1-1.2-1.2H7.8a3.6 3.6 0 0 0 3.6 3.6v-2.4zm2.4 1.2a3.6 3.6 0 0 0 3.6-3.6h-2.4a1.2 1.2 0 0 1-1.2 1.2v2.4z"/>
                            </svg>
                            <span class="font-heading font-extrabold text-xs sm:text-sm text-slate-900 tracking-tight">shutterstock</span>
                        </div>

                    @elseif($isGoogle)
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 shrink-0" viewBox="0 0 24 24">
                                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.33 24 12 24z"/>
                                <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 10.04 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/>
                                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
                            </svg>
                            <span class="font-heading font-extrabold text-xs sm:text-sm text-slate-800 tracking-tight">{{ $pName }}</span>
                        </div>

                    @elseif($isYoutube)
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#FF0000] shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                            <span class="font-heading font-extrabold text-xs sm:text-sm text-[#FF0000] tracking-tight">YouTube</span>
                        </div>

                    @elseif($isMeta)
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 shrink-0" viewBox="0 0 24 24" fill="none">
                                <path fill="url(#metaGradient-{{ $loop->index }})" d="M12.001 7.37c-1.922 0-3.606 1.156-4.636 2.871C6.35 8.543 4.676 7.37 2.754 7.37 1.233 7.37 0 8.604 0 10.125c0 3.23 3.393 6.505 6.786 6.505 1.94 0 3.633-1.18 4.66-2.916 1.026 1.737 2.72 2.916 4.66 2.916 3.393 0 6.786-3.275 6.786-6.505 0-1.521-1.233-2.755-2.754-2.755-1.922 0-3.596 1.173-4.61 2.871-1.03-1.715-2.714-2.871-4.527-2.871zm-5.215 7.15c-2.186 0-4.678-2.316-4.678-4.395 0-.37.3-.67.67-.67 1.348 0 2.68 1.05 3.528 2.477.172.29.324.588.455.89-.001.597.025 1.698.025 1.698zm10.428 0s.026-1.101.025-1.698c.131-.302.283-.6.455-.89.848-1.427 2.18-2.477 3.528-2.477.37 0 .67.3.67.67 0 2.079-2.492 4.395-4.678 4.395z"/>
                                <defs>
                                    <linearGradient id="metaGradient-{{ $loop->index }}" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#0064E0"/>
                                        <stop offset="50%" stop-color="#0081FB"/>
                                        <stop offset="100%" stop-color="#0064E0"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                            <span class="font-heading font-extrabold text-xs sm:text-sm text-[#0064E0] tracking-tight">Meta</span>
                        </div>

                    @elseif($isLinkedin)
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#0A66C2] shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>
                            </svg>
                            <span class="font-heading font-bold text-xs sm:text-sm text-[#0A66C2] tracking-tight">{{ $pName }}</span>
                        </div>

                    @elseif($isGithub)
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-slate-900 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2A10 10 0 0 0 2 12c0 4.42 2.87 8.17 6.84 9.5.5.08.66-.23.66-.5v-1.69c-2.77.6-3.36-1.34-3.36-1.34-.46-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.6.07-.6 1 .07 1.53 1.03 1.53 1.03.87 1.52 2.34 1.07 2.91.83.1-.65.35-1.09.63-1.34-2.22-.25-4.55-1.11-4.55-4.92 0-1.11.38-2 1.03-2.71-.1-.25-.45-1.29.1-2.64 0 0 .84-.27 2.75 1.02.79-.22 1.65-.33 2.5-.33.85 0 1.71.11 2.5.33 1.91-1.29 2.75-1.02 2.75-1.02.55 1.35.2 2.39.1 2.64.65.71 1.03 1.6 1.03 2.71 0 3.82-2.34 4.66-4.57 4.91.36.31.69.92.69 1.85V21c0 .27.16.59.67.5C19.14 20.16 22 16.42 22 12A10 10 0 0 0 12 2z"/>
                            </svg>
                            <span class="font-heading font-bold text-xs sm:text-sm text-slate-900 tracking-tight">{{ $pName }}</span>
                        </div>

                    @elseif($isEnvato)
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#82B541] shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M20.5 3.5c-.8-.8-2-.8-3 .1L8.8 12.3c-.6.6-1.5.6-2.1 0L4.5 10c-.9-.9-2.3-.9-3.2 0s-.9 2.3 0 3.2l3.4 3.4c1.8 1.8 4.7 1.8 6.4 0l9.4-9.4c1.2-1.1 1.2-2.9 0-3.7z"/>
                            </svg>
                            <span class="font-heading font-bold text-xs sm:text-sm text-[#82B541] tracking-tight">{{ $pName }}</span>
                        </div>

                    @elseif($isBehance)
                        <div class="flex items-center gap-1">
                            <span class="font-heading font-black text-base sm:text-lg text-[#053EFF] tracking-tight">Bē</span>
                            <span class="font-heading font-extrabold text-xs sm:text-sm text-slate-800 tracking-tight">{{ $pName }}</span>
                        </div>

                    @elseif($isDribbble)
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#EA4C89] shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm9.89 10.85a9.98 9.98 0 0 1-5.18 8.8 18.06 18.06 0 0 1-2.91-6.19 19.5 19.5 0 0 0 8.09-2.61zm-1.63-2.36a17.65 17.65 0 0 1-7.14 2.29c-.31-.69-.64-1.39-1-2.09a18.23 18.23 0 0 1 7.23-2.88 10.02 10.02 0 0 1 .91 2.68zM12 2.05c2.4 0 4.61.85 6.34 2.27a20.08 20.08 0 0 0-6.66 2.65 42.6 42.6 0 0 0-3.69-4.37c1.25-.36 2.6-.55 4.01-.55zM6.16 3.63a43.6 43.6 0 0 1 3.73 4.39 19.98 19.98 0 0 1-7.16 2.08 9.95 9.95 0 0 1 3.43-6.47zM2.05 12c0-.28.02-.55.05-.83a17.9 17.9 0 0 0 7.39-2.13c.35.73.68 1.46 1 2.18-2.69.83-5.46 2.4-7.58 4.79-.54-1.21-.86-2.57-.86-4.01zm2.34 5.48c1.88-2.14 4.36-3.56 6.78-4.32.74 1.94 1.34 3.99 1.76 6.13-3.67 1.09-7.07-.1-8.54-1.81z"/>
                            </svg>
                            <span class="font-heading font-extrabold text-xs sm:text-sm text-[#EA4C89] tracking-tight">{{ $pName }}</span>
                        </div>

                    @else
                        <div class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-pink-500"></span>
                            <span class="font-heading font-bold text-xs sm:text-sm text-slate-800 tracking-tight">{{ $pName }}</span>
                        </div>
                    @endif

                </a>
            @endforeach

        </div>
    </div>
</section>
@endif

<!-- 11. "Special Course Discount & Admission Scholarship" Showcase -->
@php 
    $scholarshipEnabled = \App\Models\SiteSetting::get('section_scholarship_enabled', '1') !== '0'; 
    $scholarshipMediaType = \App\Models\SiteSetting::get('scholarship_media_type', 'video');
    $scholarshipVideo = \App\Models\SiteSetting::get('scholarship_media_video', '/videos/sample-course-motion.mp4');
    $scholarshipImage = \App\Models\SiteSetting::get('scholarship_media_image', '/images/course-motion-graphics-sample.jpg');
    $scholarshipRibbon = \App\Models\SiteSetting::get('scholarship_badge_ribbon', 'SPECIAL ADMISSION');
    $scholarshipOpenBadge = \App\Models\SiteSetting::get('scholarship_badge_open', 'ADMISSION OPEN');
    $scholarshipProgTag = \App\Models\SiteSetting::get('scholarship_program_tag', 'Flagship Master Program');
    $scholarshipProgTitle = \App\Models\SiteSetting::get('scholarship_program_title', 'All In One Freelancing Course (৬-ইন-১)');
    $scholarshipFee = \App\Models\SiteSetting::get('scholarship_fee', '৳ ২১,০০০');
    $scholarshipFeePeriod = \App\Models\SiteSetting::get('scholarship_fee_period', '/ ১ বছর সম্পূর্ণ কোর্স');
    $scholarshipHighlight = \App\Models\SiteSetting::get('scholarship_highlight_text', 'ল্যাব + অনলাইন লাইভ + মেন্টরশিপ');
    $scholarshipHighlightBadge = \App\Models\SiteSetting::get('scholarship_highlight_badge', 'ভর্তি চলছে');
    $scholarshipHeadingTag = \App\Models\SiteSetting::get('scholarship_heading_tag', 'মর্নিং-আইটি ফ্ল্যাগশিপ ক্যারিয়ার প্রোগ্রাম');
    $scholarshipHeadingTitle = \App\Models\SiteSetting::get('scholarship_heading_title', 'একটি কমপ্লিট কোর্সেই শিখুন ফ্রিল্যান্সিংয়ের টপ ৬টি স্কিল');
    $scholarshipHeadingDesc = \App\Models\SiteSetting::get('scholarship_heading_desc', 'লোগো ডিজাইন, গ্রাফিক্স ডিজাইন, ডিজিটাল মার্কেটিং, ভিডিও এডিটিং, ভয়েস ওভার এবং ক্লায়েন্ট কমিউনিকেশনের জন্য বেসিক ইংলিশের সম্পূর্ণ প্র্যাকটিক্যাল কোর্স।');
    $scholarshipCheck1 = \App\Models\SiteSetting::get('scholarship_check_1', '১০০% প্র্যাকটিক্যাল লাইভ প্রজেক্ট');
    $scholarshipCheck2 = \App\Models\SiteSetting::get('scholarship_check_2', 'দৈনিক ল্যাব স্টেশন ও ওয়াইফাই এক্সেস');
    $scholarshipCheck3 = \App\Models\SiteSetting::get('scholarship_check_3', '১-টু-১ ডিরেক্ট মেন্টর সাপোর্ট');
    $scholarshipCheck4 = \App\Models\SiteSetting::get('scholarship_check_4', 'ভেরিফাইড ইনস্টিটিউট সার্টিফিকেট');
    $scholarshipBtnPriText = \App\Models\SiteSetting::get('scholarship_btn_primary_text', 'Pay Now (ভর্তি হন) →');
    $scholarshipBtnPriUrl = \App\Models\SiteSetting::get('scholarship_btn_primary_url', route('courses.index') . '#enrollNow');
    $scholarshipBtnSecText = \App\Models\SiteSetting::get('scholarship_btn_secondary_text', 'সিলেবাস ও বিস্তারিত দেখুন');
    $scholarshipBtnSecUrl = \App\Models\SiteSetting::get('scholarship_btn_secondary_url', route('courses.index'));
@endphp
@if($scholarshipEnabled || $isBuilderAdmin)
<section data-section-id="scholarship" data-section-name="11. Scholarship Offer" data-section-key="section_scholarship_enabled" class="py-16 bg-[#FAFAFC] border-t border-slate-200/80 {{ !$scholarshipEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200 shadow-xl relative overflow-hidden">
            
            <!-- Top Right Ribbon -->
            <div class="absolute -right-12 top-7 bg-gradient-to-r from-pink-600 to-rose-600 text-white font-extrabold text-[10px] uppercase tracking-widest py-1.5 px-14 rotate-45 shadow-md"
                 data-cms-text="scholarship_badge_ribbon">
                {{ $scholarshipRibbon }}
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                
                <!-- Left Course Spotlight Visual (5 Cols) -->
                <div class="lg:col-span-5 flex justify-center">
                    <div class="w-full max-w-[360px] bg-slate-900 rounded-3xl overflow-hidden shadow-2xl border-2 border-slate-800 flex flex-col justify-between group">
                        
                        <!-- Course Banner Media: Image or Motion Video -->
                        <div class="relative h-44 overflow-hidden bg-slate-950">
                            @if($scholarshipMediaType === 'video' && !empty($scholarshipVideo))
                                <video autoplay loop muted playsinline 
                                       poster="{{ asset($scholarshipImage) }}" 
                                       class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                       data-cms-video="scholarship_media_video">
                                    <source src="{{ asset($scholarshipVideo) }}" type="video/mp4">
                                    <img src="{{ asset($scholarshipImage) }}" alt="Course Spotlight" class="w-full h-full object-cover">
                                </video>
                                <div class="absolute bottom-2.5 right-2.5 bg-black/60 backdrop-blur-md text-white font-bold text-[9px] px-2 py-0.5 rounded-md flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-pink-500 animate-pulse"></span>
                                    <span>Motion Video</span>
                                </div>
                            @else
                                <img src="{{ asset($scholarshipImage) }}" 
                                     alt="All In One Freelancing Course" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                     data-cms-img="scholarship_media_image">
                            @endif

                            <div class="absolute top-3 left-3 bg-pink-600 text-white font-extrabold text-[10px] uppercase px-3 py-1 rounded-full shadow-md"
                                 data-cms-text="scholarship_badge_open">
                                {{ $scholarshipOpenBadge }}
                            </div>
                        </div>

                        <!-- Course Info & Coupon Box -->
                        <div class="p-6 bg-white space-y-4 text-slate-800">
                            <div>
                                <span class="text-[10px] font-bold text-pink-600 uppercase tracking-wider block"
                                      data-cms-text="scholarship_program_tag">{{ $scholarshipProgTag }}</span>
                                <h4 class="font-heading font-extrabold text-base text-slate-900 leading-snug"
                                    data-cms-text="scholarship_program_title">{{ $scholarshipProgTitle }}</h4>
                            </div>

                            <!-- Pricing -->
                            <div class="flex items-baseline gap-3">
                                <span class="font-heading text-3xl font-black text-slate-950 tracking-tight"
                                      data-cms-text="scholarship_fee">{{ $scholarshipFee }}</span>
                                <span class="text-xs text-slate-500 font-bold"
                                      data-cms-text="scholarship_fee_period">{{ $scholarshipFeePeriod }}</span>
                            </div>

                            <!-- Highlights -->
                            <div class="p-3 bg-slate-50 rounded-2xl border border-dashed border-pink-300 text-xs font-bold text-pink-700 flex items-center justify-between">
                                <span data-cms-text="scholarship_highlight_text">{{ $scholarshipHighlight }}</span>
                                <span class="text-[10px] bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-md"
                                      data-cms-text="scholarship_highlight_badge">{{ $scholarshipHighlightBadge }}</span>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Right Offer Details & CTA (7 Cols) -->
                <div class="lg:col-span-7 space-y-6 text-left">
                    <div class="space-y-2">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-pink-50 text-pink-700 text-xs font-bold uppercase tracking-wider">
                            <svg class="w-3.5 h-3.5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
                            <span data-cms-text="scholarship_heading_tag">{{ $scholarshipHeadingTag }}</span>
                        </span>
                        <h3 class="font-heading font-extrabold text-2xl sm:text-4xl text-slate-900 leading-tight"
                            data-cms-text="scholarship_heading_title">
                            {{ $scholarshipHeadingTitle }}
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed"
                           data-cms-text="scholarship_heading_desc">
                            {{ $scholarshipHeadingDesc }}
                        </p>
                    </div>

                    <!-- Checklist -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-slate-700">
                        <div class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-xs">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span data-cms-text="scholarship_check_1">{{ $scholarshipCheck1 }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-xs">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span data-cms-text="scholarship_check_2">{{ $scholarshipCheck2 }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-xs">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span data-cms-text="scholarship_check_3">{{ $scholarshipCheck3 }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-xs">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span data-cms-text="scholarship_check_4">{{ $scholarshipCheck4 }}</span>
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ $scholarshipBtnPriUrl }}" 
                           class="px-8 py-3.5 rounded-full bg-[#E11D74] hover:bg-[#C51162] text-white font-bold text-xs shadow-lg shadow-pink-500/25 transition-all transform hover:scale-105"
                           data-cms-text="scholarship_btn_primary_text">
                            {{ $scholarshipBtnPriText }}
                        </a>

                        <a href="{{ $scholarshipBtnSecUrl }}" 
                           class="px-6 py-3.5 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition-colors"
                           data-cms-text="scholarship_btn_secondary_text">
                            {{ $scholarshipBtnSecText }}
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endif

<!-- 13. "Subscribe Our Newsletter" (Vibrant Golden Amber Card) -->
@php $newsletterEnabled = \App\Models\SiteSetting::get('section_newsletter_enabled', '1') !== '0'; @endphp
@if($newsletterEnabled || $isBuilderAdmin)
<section data-section-id="newsletter" data-section-name="12. Newsletter Box" data-section-key="section_newsletter_enabled" class="py-16 md:py-20 bg-white {{ !$newsletterEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-[#FFB800] rounded-3xl p-8 sm:p-12 text-slate-950 shadow-xl text-center space-y-5">
            
            <div class="w-12 h-12 rounded-full bg-black/10 text-slate-950 flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>

            <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-950">
                Subscribe Our Newsletter
            </h3>

            <p class="text-xs sm:text-sm text-slate-900 max-w-md mx-auto">
                Stay updated with new course circulars, free weekly webinars, and scholarship announcements.
            </p>

            <div class="pt-2 max-w-md mx-auto" x-data="{ email: '', loading: false, message: '', success: false }">
                <form @submit.prevent="
                    if(!email) return;
                    loading = true;
                    fetch('{{ route('newsletter.subscribe') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ email: email })
                    })
                    .then(res => res.json())
                    .then(data => {
                        loading = false;
                        message = data.message;
                        success = data.success;
                        if(data.success && !data.already) email = '';
                    })
                    .catch(() => {
                        loading = false;
                        message = 'সাবস্ক্রিপশন সম্পন্ন করতে ব্যর্থ হয়েছে। পুনরায় চেষ্টা করুন।';
                        success = false;
                    })
                " class="flex items-center bg-white rounded-full p-1.5 shadow-md">
                    <input type="email" x-model="email" required 
                           class="w-full pl-5 pr-2 py-2 text-xs sm:text-sm text-slate-800 bg-transparent outline-none">
                    <button type="submit" :disabled="loading" class="px-6 py-2.5 rounded-full bg-[#0A1128] hover:bg-pink-600 text-white font-bold text-xs shrink-0 transition-colors flex items-center gap-1.5">
                        <span x-show="loading" class="animate-spin text-xs">
                            <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        </span>
                        <span x-text="loading ? 'অপেক্ষা করুন...' : 'Subscribe'">Subscribe</span>
                    </button>
                </form>
                <div x-show="message" x-cloak class="mt-2.5 text-xs font-bold transition-all" :class="success ? 'text-slate-900 bg-white/60 py-1.5 px-3 rounded-full' : 'text-red-700 bg-red-100/80 py-1.5 px-3 rounded-full'" x-text="message"></div>
            </div>

        </div>
    </div>
</section>
@endif
@endsection
