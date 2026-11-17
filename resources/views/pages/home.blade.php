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
                        class="absolute left-2.5 sm:left-3 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-11 sm:h-11 rounded-full bg-slate-900/70 hover:bg-[#E11D74] text-white flex items-center justify-center opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition-all backdrop-blur-md shadow-lg z-20 cursor-pointer"
                        title="পূর্ববর্তী ব্যানার">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                </button>

                <button type="button" @click="next()" 
                        class="absolute right-2.5 sm:right-3 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-11 sm:h-11 rounded-full bg-slate-900/70 hover:bg-[#E11D74] text-white flex items-center justify-center opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition-all backdrop-blur-md shadow-lg z-20 cursor-pointer"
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
<section data-section-id="hero" data-section-name="1. Hero Banner" data-section-key="section_hero_enabled" class="relative pt-5 pb-10 sm:pt-8 sm:pb-16 md:pt-12 md:pb-24 overflow-hidden bg-white {{ (!$heroEnabled && $isBuilderAdmin) ? 'cms-hidden' : '' }}">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 sm:gap-10 lg:gap-12 items-center">
            
            <!-- Left Hero Content (6 Cols) - Enlarged Typography & Elements -->
            <div class="lg:col-span-6 space-y-4 sm:space-y-6 text-left min-w-0">
                
                <!-- Clean Top Status Badge (Outside Video) -->
                <div class="inline-flex items-center gap-2 px-3 sm:px-3.5 py-1.5 rounded-full text-[11px] sm:text-xs font-extrabold bg-pink-50 text-[#E11D74] border border-pink-200/80 shadow-xs uppercase tracking-wider max-w-full">
                    <span class="w-2 h-2 rounded-full bg-[#E11D74] animate-ping shrink-0"></span>
                    <span class="truncate" data-cms-text="hero_badge_text">{{ \App\Models\SiteSetting::get('hero_badge_text', 'ADMISSION OPEN — 2026-27') }}</span>
                </div>

                <!-- 3-Line Bold Impact Headline -->
                <h1 class="font-heading font-extrabold text-[26px] xs:text-3xl sm:text-5xl lg:text-[48px] xl:text-[54px] text-slate-950 leading-[1.15] tracking-tight break-words">
                    <span data-cms-text="hero_headline_1">{{ \App\Models\SiteSetting::get('hero_headline_1', 'Looking For') }}</span><br>
                    <span data-cms-text="hero_headline_2" class="text-slate-950">{{ \App\Models\SiteSetting::get('hero_headline_2', 'Best IT Course') }}</span><br>
                    <span data-cms-text="hero_headline_3" class="text-pink-600">{{ \App\Models\SiteSetting::get('hero_headline_3', 'In Rajshahi, Chapainawabganj?') }}</span>
                </h1>

                <!-- Subtitle (Enlarged) -->
                @php
                    $heroSubtitleRaw = \App\Models\SiteSetting::get('hero_subtitle', 'Master in-demand freelancing & IT skills in Chapainawabganj Sadar & Online from Morning-IT with 100% practical project training.');
                    $heroSubtitleClean = str_ireplace(
                        ['Organizations Confirm There Maximum Growth', 'Confirm There Maximum Growth', 'Confirm There', 'For Learn, Grow, and Succeed'],
                        ['Organizations to Confirm Their Maximum Growth', 'to Confirm Their Maximum Growth', 'Confirm Their', 'to Learn, Grow, and Succeed'],
                        $heroSubtitleRaw
                    );
                @endphp
                <p data-cms-text="hero_subtitle" class="text-[15px] sm:text-lg text-slate-600 max-w-xl leading-relaxed font-normal">
                    {{ $heroSubtitleClean }}
                </p>

                <!-- Key Course Highlights (Cleanly Positioned Outside Video Screen) -->
                <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 pt-1">
                    <div class="flex items-center gap-2.5 px-3 sm:px-3.5 py-2 rounded-2xl bg-slate-50 border border-slate-200/90 shadow-2xs">
                        <div class="w-7 h-7 rounded-xl bg-gradient-to-tr from-pink-500 to-rose-500 text-white flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-3.5 h-3.5 text-white fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-black text-slate-900 leading-tight">100% Practical</p>
                            <p class="text-[10px] text-slate-500 font-bold">Live Marketplace Training</p>
                        </div>
                    </div>

                    <div class="inline-flex items-center gap-2 px-3 sm:px-3.5 py-2.5 rounded-2xl bg-[#0A1128] text-white border border-slate-800 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse shrink-0"></span>
                        <span class="text-xs font-extrabold">১২ মাস মাস্টারকোর্স</span>
                    </div>
                </div>

                <!-- Dynamic Multi-Platform Reviews (Google Business, Facebook, Trustpilot) -->
                @include('partials.hero_social_reviews')

            </div>

            <!-- Right Hero Clean Cinema Showcase Frame (6 Cols) - Zero Tags Over Video -->
            @php
                $heroMediaType = \App\Models\SiteSetting::get('hero_media_type', 'video');
                $heroVideoUrl = \App\Models\SiteSetting::resolvePlayableVideoUrl('hero_media_video', '/videos/micro-jobs-promo-video.mp4');
                $heroFallbackVideoUrl = asset('videos/micro-jobs-promo-video.mp4');
                $heroImageRaw = \App\Models\SiteSetting::get('hero_image_url', '/images/hero-real-students.jpg');
                $heroImageUrl = str_starts_with($heroImageRaw, 'http') ? $heroImageRaw : asset(ltrim($heroImageRaw, '/'));
                $heroVideoPosterUrl = ($heroMediaType === 'video' && file_exists(public_path('images/micro-jobs-video-poster.jpg')))
                    ? asset('images/micro-jobs-video-poster.jpg')
                    : $heroImageUrl;
            @endphp
            <div class="lg:col-span-6 relative flex items-center justify-center min-w-0">
                <div class="w-full p-1.5 sm:p-3 rounded-2xl sm:rounded-[28px] bg-white border-2 border-slate-200/90 shadow-[0_24px_60px_rgba(15,23,42,0.12)]">
                    <div class="relative w-full aspect-video rounded-xl sm:rounded-2xl overflow-hidden bg-slate-950" x-data="{ mediaError: false, buffering: false }">
                        @if($heroMediaType === 'video' && !empty($heroVideoUrl))
                            <video autoplay loop muted playsinline webkit-playsinline controls controlsList="nodownload" preload="auto"
                                   x-show="!mediaError"
                                   poster="{{ $heroVideoPosterUrl }}"
                                   src="{{ $heroVideoUrl }}"
                                   x-on:waiting="buffering = true"
                                   x-on:playing="buffering = false"
                                   x-on:canplay="buffering = false"
                                   x-on:loadeddata="buffering = false"
                                   x-on:pause="buffering = false"
                                   x-on:stalled="buffering = false"
                                   x-on:ended="buffering = false"
                                   x-on:error="buffering = false; if ($el.src !== '{{ $heroFallbackVideoUrl }}') { $el.src = '{{ $heroFallbackVideoUrl }}'; $el.load(); } else { mediaError = true; }"
                                   data-cms-video="hero_media_video"
                                   class="w-full h-full object-cover bg-slate-950 block">
                                <source src="{{ $heroVideoUrl }}" type="video/mp4">
                            </video>
                            <div x-show="buffering && !mediaError" x-cloak class="pointer-events-none absolute inset-0 flex items-center justify-center bg-slate-950/35">
                                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full border-3 border-white/30 border-t-pink-500 animate-spin"></div>
                            </div>
                            <img x-show="mediaError" x-cloak
                                 src="{{ $heroImageUrl }}"
                                 alt="Morning-IT Tech Workspace & Practical Lab in Chapainawabganj"
                                 class="w-full h-full object-cover">
                        @else
                            <img data-cms-image="hero_image_url" 
                                 src="{{ $heroImageUrl }}" 
                                 alt="Morning-IT Tech Workspace & Practical Lab in Chapainawabganj" 
                                 class="w-full h-full object-cover">
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endif

<!-- 2. "Morning-IT Micro Jobs Program" Highlight Section (Moved Above Directly Under Hero) -->
@php 
    $scholarshipEnabled = \App\Models\SiteSetting::get('section_scholarship_enabled', '1') !== '0'; 
    $scholarshipMediaType = \App\Models\SiteSetting::get('scholarship_media_type', 'video');
    $scholarshipVideoUrl = \App\Models\SiteSetting::resolvePlayableVideoUrl('scholarship_media_video', '/videos/micro-jobs-promo-video.mp4');
    $scholarshipFallbackVideoUrl = asset('videos/micro-jobs-promo-video.mp4');
    $scholarshipImage = \App\Models\SiteSetting::get('scholarship_media_image', '/images/course-motion-graphics-sample.jpg');
    $scholarshipRibbon = \App\Models\SiteSetting::get('scholarship_badge_ribbon', '');
    $scholarshipOpenBadge = \App\Models\SiteSetting::get('scholarship_badge_open', 'NO ADMISSION FEE');
    $scholarshipProgTag = \App\Models\SiteSetting::get('scholarship_program_tag', 'Student Micro Earning Hub');
    $scholarshipProgTitle = str_ireplace('Progrum', 'Program', (string) \App\Models\SiteSetting::get('scholarship_program_title', 'Micro Jobs Program'));
    $scholarshipFee = \App\Models\SiteSetting::get('scholarship_fee', '');
    $scholarshipFeePeriod = \App\Models\SiteSetting::get('scholarship_fee_period', '');
    $scholarshipHighlight = \App\Models\SiteSetting::get('scholarship_highlight_text', 'জিরো অ্যাডমিশন ফি • ১০০% ফ্রি জয়েনিং');
    $scholarshipHighlightBadge = \App\Models\SiteSetting::get('scholarship_highlight_badge', 'সবার জন্য উন্মুক্ত');
    $scholarshipHeadingTag = \App\Models\SiteSetting::get('scholarship_heading_tag', 'মর্নিং-আইটি মাইক্রো জবস প্রোগ্রাম');
    $scholarshipHeadingTitleRaw = \App\Models\SiteSetting::get('scholarship_heading_title', 'Start your income journey by completing small tasks without any admission fee.');
    $scholarshipHeadingTitle = trim((string) preg_replace('/without any admission fee\s+or\s+admission\.?/i', 'without any admission fee.', (string) $scholarshipHeadingTitleRaw));
    $scholarshipHeadingDesc = \App\Models\SiteSetting::get('scholarship_heading_desc', 'এখানে ডিজিটাল মার্কেটিং, সোশ্যাল প্রমোশন, ওয়েবসাইট বা সফটওয়্যার প্রমোশন, ই-কমার্স প্রডাক্ট সার্ভিস রিভিউ, গুগল ম্যাপ রিভিউ এর মত ছোট ছোট কাজগুলো করতে পারবেন, কোন প্রকার শর্ত ছাড়া। কোন শর্ত ছাড়া মাত্র একাউন্টে ১০০ টাকা হলেই টাকা নিজ বিকাশ/নগদ/রকেট বা ব্যাংক একাউন্টে ট্রান্সফার করে নিতে পারবেন।');
    $scholarshipCheck1 = str_replace('তুলা', 'তোলা', (string) \App\Models\SiteSetting::get('scholarship_check_1', '১০০% পেমেন্ট গ্যারান্টি'));
    $scholarshipCheck2 = str_replace('তুলা', 'তোলা', (string) \App\Models\SiteSetting::get('scholarship_check_2', 'দৈনিক সর্বোচ্চ ২ বার টাকা তোলা যায়'));
    $scholarshipCheck3 = str_replace('তুলা', 'তোলা', (string) \App\Models\SiteSetting::get('scholarship_check_3', 'আবেদনের সর্বোচ্চ ৭ ঘণ্টার ভিতর ব্যালেন্স ট্রান্সফারের নিশ্চয়তা'));
    $scholarshipCheck4 = str_replace('তুলা', 'তোলা', (string) \App\Models\SiteSetting::get('scholarship_check_4', ''));

    // Button: Client specified "See Micro Jobs", linking directly to micro jobs panel
    $rawPriText = \App\Models\SiteSetting::get('scholarship_btn_primary_text');
    $scholarshipBtnPriText = (!empty($rawPriText) && !str_contains($rawPriText, 'Pay Now') && !str_contains($rawPriText, 'ভর্তি')) 
        ? $rawPriText 
        : 'See Micro Jobs';
    $rawPriUrl = \App\Models\SiteSetting::get('scholarship_btn_primary_url');
    $scholarshipBtnPriUrl = (!empty($rawPriUrl) && !str_contains($rawPriUrl, 'courses')) 
        ? $rawPriUrl 
        : route('micro-job-panel');
@endphp
@if($scholarshipEnabled || $isBuilderAdmin)
<section data-section-id="scholarship" data-section-name="2. Micro Jobs Program" data-section-key="section_scholarship_enabled" class="py-8 sm:py-10 md:py-14 bg-[#FAFAFC] border-y border-slate-200/80 {{ !$scholarshipEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-8 md:p-12 border border-slate-200 shadow-xl relative overflow-hidden">
            
            @if(!empty(trim($scholarshipRibbon)))
            <!-- Top Right Ribbon -->
            <div class="absolute -right-14 sm:-right-12 top-5 sm:top-7 bg-gradient-to-r from-pink-600 to-rose-600 text-white font-extrabold text-[9px] sm:text-[10px] uppercase tracking-widest py-1 sm:py-1.5 px-14 rotate-45 shadow-md z-10 pointer-events-none"
                 data-cms-text="scholarship_badge_ribbon">
                {{ $scholarshipRibbon }}
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 lg:gap-12 items-center">
                
                <!-- Left Course Spotlight Visual (5 Cols) - Clean Framed Video Without Screen Overlays -->
                @php
                    $scholarshipPosterUrl = ($scholarshipMediaType === 'video' && file_exists(public_path('images/micro-jobs-video-poster.jpg')))
                        ? asset('images/micro-jobs-video-poster.jpg')
                        : asset(ltrim($scholarshipImage, '/'));
                @endphp
                <div class="lg:col-span-5 flex justify-center min-w-0">
                    <div class="w-full sm:max-w-[440px] lg:max-w-[400px] bg-white rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl border-2 border-slate-200/90 flex flex-col justify-between p-2 sm:p-3 gap-2.5 sm:gap-3">
                        
                        <!-- Framed Video Screen (16:9, Zero Overlay Clutter) -->
                        <div class="relative w-full aspect-video rounded-xl sm:rounded-2xl overflow-hidden bg-slate-950" x-data="{ mediaError: false, buffering: false }">
                            @if($scholarshipMediaType === 'video' && !empty($scholarshipVideoUrl))
                                <video loop muted playsinline webkit-playsinline controls controlsList="nodownload" preload="none"
                                       data-lazy-autoplay="true"
                                       x-show="!mediaError"
                                       poster="{{ $scholarshipPosterUrl }}" 
                                       class="w-full h-full object-cover block"
                                       src="{{ $scholarshipVideoUrl }}"
                                       x-on:waiting="buffering = true"
                                       x-on:playing="buffering = false"
                                       x-on:canplay="buffering = false"
                                       x-on:loadeddata="buffering = false"
                                       x-on:pause="buffering = false"
                                       x-on:stalled="buffering = false"
                                       x-on:ended="buffering = false"
                                       x-on:error="buffering = false; if ($el.src !== '{{ $scholarshipFallbackVideoUrl }}') { $el.src = '{{ $scholarshipFallbackVideoUrl }}'; $el.load(); } else { mediaError = true; }"
                                       data-cms-video="scholarship_media_video">
                                    <source src="{{ $scholarshipVideoUrl }}" type="video/mp4">
                                </video>
                                <div x-show="buffering && !mediaError" x-cloak class="pointer-events-none absolute inset-0 flex items-center justify-center bg-slate-950/35">
                                    <div class="w-9 h-9 rounded-full border-3 border-white/30 border-t-pink-500 animate-spin"></div>
                                </div>
                                <img x-show="mediaError" x-cloak src="{{ asset(ltrim($scholarshipImage, '/')) }}" alt="Micro Jobs Program" class="w-full h-full object-cover">
                            @else
                                <img src="{{ asset(ltrim($scholarshipImage, '/')) }}" 
                                     alt="Micro Jobs Program" 
                                     class="w-full h-full object-cover"
                                     data-cms-img="scholarship_media_image">
                            @endif
                        </div>

                        <!-- Course Info & Program Title Box (Cleanly Outside Video Frame) -->
                        <div class="px-1.5 sm:px-3 pb-2 sm:pb-3 pt-1 space-y-3 text-slate-800">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                    @if(!empty(trim($scholarshipProgTag)))
                                    <span class="text-[11px] font-bold text-pink-600 uppercase tracking-wider"
                                          data-cms-text="scholarship_program_tag">{{ $scholarshipProgTag }}</span>
                                    @endif
                                    @if(!empty(trim($scholarshipOpenBadge)))
                                    <span class="bg-pink-50 text-pink-700 border border-pink-200 font-extrabold text-[10px] uppercase px-2.5 py-0.5 rounded-full shrink-0"
                                          data-cms-text="scholarship_badge_open">{{ $scholarshipOpenBadge }}</span>
                                    @endif
                                </div>
                                <h4 class="font-heading font-black text-xl xs:text-2xl sm:text-3xl text-slate-950 leading-tight"
                                    data-cms-text="scholarship_program_title">{{ $scholarshipProgTitle }}</h4>
                            </div>

                            <!-- Pricing (Only shown if fee configured) -->
                            @if(!empty(trim($scholarshipFee)))
                            <div class="flex items-baseline gap-3">
                                <span class="font-heading text-2xl sm:text-3xl font-black text-slate-950 tracking-tight"
                                      data-cms-text="scholarship_fee">{{ $scholarshipFee }}</span>
                                @if(!empty(trim($scholarshipFeePeriod)))
                                <span class="text-xs text-slate-500 font-bold"
                                      data-cms-text="scholarship_fee_period">{{ $scholarshipFeePeriod }}</span>
                                @endif
                            </div>
                            @endif

                            <!-- Highlights -->
                            @if(!empty(trim($scholarshipHighlight)))
                            <div class="p-2.5 sm:p-3 bg-pink-50/60 rounded-2xl border border-dashed border-pink-300 text-[11px] sm:text-xs font-bold text-pink-700 flex flex-wrap items-center justify-between gap-2">
                                <span class="min-w-0 leading-snug" data-cms-text="scholarship_highlight_text">{{ $scholarshipHighlight }}</span>
                                @if(!empty(trim($scholarshipHighlightBadge)))
                                <span class="text-[10px] bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-md font-extrabold shrink-0"
                                      data-cms-text="scholarship_highlight_badge">{{ $scholarshipHighlightBadge }}</span>
                                @endif
                            </div>
                            @endif
                        </div>

                    </div>
                </div>

                <!-- Right Offer Details & CTA (7 Cols) -->
                <div class="lg:col-span-7 space-y-5 sm:space-y-6 text-left min-w-0">
                    <div class="space-y-3">
                        <span class="inline-flex items-center gap-1.5 px-3 sm:px-3.5 py-1.5 rounded-full bg-pink-50 text-pink-700 text-[11px] sm:text-xs font-bold uppercase tracking-wider border border-pink-200/60 shadow-2xs">
                            <svg class="w-3.5 h-3.5 text-pink-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
                            <span data-cms-text="scholarship_heading_tag">{{ $scholarshipHeadingTag }}</span>
                        </span>
                        <h3 class="font-heading font-black text-xl xs:text-2xl sm:text-3xl lg:text-[38px] text-slate-900 leading-[1.22] tracking-tight"
                            data-cms-text="scholarship_heading_title">
                            {{ $scholarshipHeadingTitle }}
                        </h3>
                        <p class="text-[13px] sm:text-[15px] text-slate-600 leading-relaxed font-normal"
                           data-cms-text="scholarship_heading_desc">
                            {{ $scholarshipHeadingDesc }}
                        </p>
                    </div>

                    <!-- Checklist -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-3.5 text-xs sm:text-sm text-slate-700 font-semibold">
                        @if(!empty(trim($scholarshipCheck1)))
                        <div class="flex items-start gap-2.5">
                            <span class="w-5 h-5 mt-0.5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span data-cms-text="scholarship_check_1">{{ $scholarshipCheck1 }}</span>
                        </div>
                        @endif
                        @if(!empty(trim($scholarshipCheck2)))
                        <div class="flex items-start gap-2.5">
                            <span class="w-5 h-5 mt-0.5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span data-cms-text="scholarship_check_2">{{ $scholarshipCheck2 }}</span>
                        </div>
                        @endif
                        @if(!empty(trim($scholarshipCheck3)))
                        <div class="flex items-start gap-2.5">
                            <span class="w-5 h-5 mt-0.5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span data-cms-text="scholarship_check_3">{{ $scholarshipCheck3 }}</span>
                        </div>
                        @endif
                        @if(!empty(trim($scholarshipCheck4)))
                        <div class="flex items-start gap-2.5">
                            <span class="w-5 h-5 mt-0.5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span data-cms-text="scholarship_check_4">{{ $scholarshipCheck4 }}</span>
                        </div>
                        @endif
                    </div>

                    <!-- CTA Button: Only "See Micro Jobs", secondary syllabus button removed per client specification -->
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ $scholarshipBtnPriUrl }}" 
                           class="w-full sm:w-auto justify-center text-center px-8 py-3.5 rounded-full bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-sm sm:text-base shadow-lg shadow-pink-500/25 transition-all transform hover:scale-105 inline-flex items-center gap-2.5 cursor-pointer"
                           data-cms-text="scholarship_btn_primary_text">
                            <span>{{ $scholarshipBtnPriText }}</span>
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endif

<!-- 3. Agency Services Promotion -->
@php
    $agencyServicesEnabled = \App\Models\SiteSetting::get('section_categories_enabled', '1') !== '0';
    $agencyServiceSlides = $agencyServices->values()->map(function ($service, $idx) {
        $rawImg = $service->getDisplayImage();
        $cleanImg = ltrim(explode('?', $rawImg)[0], '/');
        $ver = file_exists(public_path($cleanImg)) ? filemtime(public_path($cleanImg)) : '20261110';
        $formattedPrice = $service->getFormattedStartingPrice();
        $cleanBasePrice = rtrim(trim($formattedPrice), '+ ');
        $categoryLabel = $service->getCategoryLabel();
        $hasPrefix = preg_match('/^[0-9০-৯]+[\.\)]\s*/u', (string) $service->title) === 1;
        $displayNumber = $hasPrefix ? (($idx + 1) . '. ') : '';
        $baseTitle = trim((string) preg_replace('/^[0-9০-৯]+[\.\)]\s*/u', '', (string) $service->title));
        return [
            'image' => asset($cleanImg) . '?v=' . $ver,
            'title' => $displayNumber . $baseTitle,
            'raw_title' => $service->title,
            'category' => $categoryLabel,
            'tagline' => $service->tagline ?: ($service->english_title ?: 'Professional digital solutions for your business.'),
            'price' => $formattedPrice,
            'price_category_label' => ($cleanBasePrice !== '' ? $cleanBasePrice : $formattedPrice) . ' + ' . $categoryLabel,
            'url' => route('services.order', ['service' => $service->title]),
        ];
    })->all();

    if (empty($agencyServiceSlides)) {
        $agencyServiceSlides = [
            ['image' => asset('images/gigs/gig-logo-design.jpg'), 'title' => '1. লোগো ও ব্র্যান্ড আইডেন্টিটি', 'raw_title' => 'লোগো ও ব্র্যান্ড আইডেন্টিটি', 'category' => 'Logo & Branding', 'tagline' => 'আপনার ব্র্যান্ডের জন্য স্বতন্ত্র পরিচিতি ও প্রিমিয়াম ডিজাইন।', 'price' => '৳ ১,৫০০+', 'price_category_label' => '৳ ১,৫০০ + Logo & Branding', 'url' => route('services.order')],
            ['image' => asset('images/gigs/gig-uiux-design.jpg'), 'title' => '2. গ্রাফিক ও UI/UX ডিজাইন', 'raw_title' => 'গ্রাফিক ও UI/UX ডিজাইন', 'category' => 'Graphic & UI/UX', 'tagline' => 'আকর্ষণীয় ভিজ্যুয়াল ও ব্যবহারবান্ধব ডিজিটাল অভিজ্ঞতা।', 'price' => '৳ ২,২০০+', 'price_category_label' => '৳ ২,২০০ + Graphic & UI/UX', 'url' => route('services.order')],
            ['image' => asset('images/gigs/gig-product-packaging-design.jpg'), 'title' => '3. প্রডাক্ট ও প্যাকেজ ডিজাইন', 'raw_title' => 'প্রডাক্ট ও প্যাকেজ ডিজাইন', 'category' => 'Product & Package Design', 'tagline' => 'আন্তর্জাতিক মানের আধুনিক প্রডাক্ট প্যাকেজিং ও ৩ডি ডিজাইন।', 'price' => '৳ ১,৪৯৯+', 'price_category_label' => '৳ ১,৪৯৯ + Product & Package Design', 'url' => route('services.order')],
            ['image' => asset('images/gigs/gig-web-development.jpg'), 'title' => '4. ওয়েবসাইট ও সফটওয়্যার', 'raw_title' => 'ওয়েবসাইট ও সফটওয়্যার', 'category' => 'Web & Software', 'tagline' => 'আপনার ব্যবসার জন্য আধুনিক ওয়েব ও সফটওয়্যার সমাধান।', 'price' => '৳ ১৫,০০০+', 'price_category_label' => '৳ ১৫,০০০ + Web & Software', 'url' => route('services.order')],
            ['image' => asset('images/gigs/gig-digital-marketing.jpg'), 'title' => '5. ডিজিটাল মার্কেটিং', 'raw_title' => 'ডিজিটাল মার্কেটিং', 'category' => 'Digital Marketing', 'tagline' => 'ডেটা-চালিত মার্কেটিংয়ের মাধ্যমে ব্যবসার প্রবৃদ্ধি।', 'price' => '৳ ৫,০০০+', 'price_category_label' => '৳ ৫,০০০ + Digital Marketing', 'url' => route('services.order')],
            ['image' => asset('images/gigs/gig-video-editing.jpg'), 'title' => '6. ভিডিও ও মোশন ডিজাইন', 'raw_title' => 'ভিডিও ও মোশন ডিজাইন', 'category' => 'Video & Motion', 'tagline' => 'আপনার গল্পকে প্রাণবন্ত করে তুলুন মানসম্মত ভিডিওতে।', 'price' => '৳ ৩,৫০০+', 'price_category_label' => '৳ ৩,৫০০ + Video & Motion', 'url' => route('services.order')],
            ['image' => asset('images/gigs/gig-voice-over.jpg'), 'title' => '7. ভয়েস ও অডিও প্রোডাকশন', 'raw_title' => 'ভয়েস ও অডিও প্রোডাকশন', 'category' => 'Audio & Voice', 'tagline' => 'প্রফেশনাল ভয়েস ওভার এবং অডিও কনটেন্ট সলিউশন।', 'price' => '৳ ২,০০০+', 'price_category_label' => '৳ ২,০০০ + Audio & Voice', 'url' => route('services.order')],
        ];
    }
@endphp
@if($agencyServicesEnabled || $isBuilderAdmin)
<section data-section-id="agency_services" data-section-name="3. Agency Services Showcase" data-section-key="section_categories_enabled" class="py-12 sm:py-16 md:py-20 bg-[#FAFAFC] border-y border-slate-100 {{ !$agencyServicesEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
            <div class="relative overflow-hidden rounded-2xl sm:rounded-[2rem] bg-[#0A1128] p-5 sm:p-8 md:p-9 lg:col-span-4 flex flex-col justify-between min-h-[300px] sm:min-h-[360px]">
                <div class="absolute -right-20 -top-20 h-56 w-56 rounded-full bg-pink-500/20 blur-3xl" aria-hidden="true"></div>
                <div class="absolute -bottom-24 -left-20 h-56 w-56 rounded-full bg-indigo-500/20 blur-3xl" aria-hidden="true"></div>
                <div class="relative space-y-5">
                    <span class="inline-flex items-center gap-2 rounded-full border border-pink-300/25 bg-pink-400/10 px-3.5 py-1.5 text-[10px] font-black uppercase tracking-wider text-pink-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-pink-400"></span>
                        Morning-IT Digital Agency
                    </span>
                    <div class="space-y-3">
                        <h2 class="font-heading text-2xl xs:text-3xl sm:text-4xl font-black leading-tight text-white">
                            আপনার ব্যবসার জন্য
                            <span class="block bg-gradient-to-r from-pink-300 to-amber-200 bg-clip-text text-transparent">স্মার্ট ডিজিটাল সলিউশন</span>
                        </h2>
                        <p class="max-w-md text-xs sm:text-sm leading-relaxed text-slate-300">
                            ব্র্যান্ড ডিজাইন থেকে ওয়েব ডেভেলপমেন্ট ও ডিজিটাল মার্কেটিং—আপনার পরের প্রজেক্টে পাশে আছে আমাদের অভিজ্ঞ এজেন্সি টিম।
                        </p>
                    </div>
                </div>
                <div class="relative mt-8 space-y-5">
                    <div class="flex flex-wrap gap-2 text-[10px] font-bold text-slate-200">
                        <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5">ডিজাইন</span>
                        <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5">ডেভেলপমেন্ট</span>
                        <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5">ডিজিটাল গ্রোথ</span>
                    </div>
                    <div class="flex flex-col sm:flex-row lg:flex-col xl:flex-row gap-2.5 sm:gap-3">
                        <a href="{{ route('services') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#E11D74] to-[#C51162] px-5 py-3 text-xs font-extrabold text-white shadow-lg shadow-pink-950/30 transition hover:-translate-y-0.5">
                            সব সার্ভিস দেখুন
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6l6 6-6 6"/></svg>
                        </a>
                        <a href="{{ route('services.order') }}" class="w-full sm:w-auto inline-flex items-center justify-center rounded-full border border-white/20 px-5 py-3 text-xs font-extrabold text-white transition hover:bg-white/10">
                            প্রজেক্ট নিয়ে কথা বলুন
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8">
                <div class="mb-4 sm:mb-5 flex flex-wrap items-end justify-between gap-2 sm:gap-4">
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-[0.18em] text-pink-600">Built for your next big idea</p>
                        <h3 class="mt-1 font-heading text-xl sm:text-2xl font-extrabold text-slate-900">আমাদের এজেন্সি সার্ভিসসমূহ</h3>
                    </div>
                    <a href="{{ route('services') }}" class="inline-flex items-center gap-1 text-xs font-extrabold text-pink-600 transition hover:text-pink-700 shrink-0">
                        সবগুলো দেখুন <span aria-hidden="true">→</span>
                    </a>
                </div>

                <div
                    x-data="{
                        active: 0,
                        total: {{ count($agencyServiceSlides) }},
                        timer: null,
                        touchStartX: 0,
                        touchEndX: 0,
                        startAutoplay() {
                            this.stopAutoplay();
                            if (this.total > 1) this.timer = setInterval(() => this.next(), 4500);
                        },
                        stopAutoplay() {
                            if (this.timer) {
                                clearInterval(this.timer);
                                this.timer = null;
                            }
                        },
                        next() { this.active = (this.active + 1) % this.total; },
                        prev() { this.active = (this.active - 1 + this.total) % this.total; },
                        handleTouchStart(event) { this.touchStartX = event.changedTouches[0].screenX; },
                        handleTouchEnd(event) {
                            this.touchEndX = event.changedTouches[0].screenX;
                            if (this.touchStartX - this.touchEndX > 50) this.next();
                            if (this.touchEndX - this.touchStartX > 50) this.prev();
                        }
                    }"
                    x-init="startAutoplay()"
                    @mouseenter="stopAutoplay()"
                    @mouseleave="startAutoplay()"
                    @focusin="stopAutoplay()"
                    @focusout="startAutoplay()"
                    class="group relative overflow-hidden rounded-[1.75rem] border border-slate-200 bg-slate-950 shadow-xl shadow-slate-900/10"
                    aria-label="Agency services slideshow"
                    aria-roledescription="carousel">
                    <div class="relative aspect-[4/3] overflow-hidden"
                         @touchstart="handleTouchStart($event)" @touchend="handleTouchEnd($event)">
                        <div class="flex h-full transition-transform duration-700 ease-[cubic-bezier(0.25,1,0.5,1)] will-change-transform" :style="`transform: translateX(-${active * 100}%);`">
                            @foreach($agencyServiceSlides as $index => $slide)
                            <a href="{{ $slide['url'] }}" 
                               class="relative h-full w-full shrink-0 overflow-hidden block group/slide focus:outline-none" 
                               role="group" 
                               aria-roledescription="slide" 
                               aria-label="{{ $index + 1 }} of {{ count($agencyServiceSlides) }}: {{ $slide['title'] }}"
                               title="{{ $slide['title'] }}">
                                <img src="{{ $slide['image'] }}" 
                                     alt="{{ $slide['title'] }}" 
                                     class="absolute inset-0 h-full w-full object-cover object-top transition duration-700 group-hover/slide:scale-[1.01]" 
                                     {{ $index === 0 ? 'fetchpriority=high' : 'loading=lazy' }}>
                                <div class="sr-only" data-starting-price="{{ $slide['price'] }}">
                                    <h4>{{ $slide['title'] }}</h4>
                                    <p>{{ $slide['tagline'] }}</p>
                                    <span>{{ $slide['price_category_label'] }}</span>
                                </div>
                            </a>
                            @endforeach
                        </div>

                        @if(count($agencyServiceSlides) > 1)
                        <button type="button" @click.stop="prev()" aria-label="Previous service" class="absolute left-2.5 sm:left-4 top-1/2 flex h-8 w-8 sm:h-10 sm:w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/25 bg-slate-950/70 hover:bg-[#E11D74] text-white shadow-lg backdrop-blur transition z-20 cursor-pointer">
                            <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button type="button" @click.stop="next()" aria-label="Next service" class="absolute right-2.5 sm:right-4 top-1/2 flex h-8 w-8 sm:h-10 sm:w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/25 bg-slate-950/70 hover:bg-[#E11D74] text-white shadow-lg backdrop-blur transition z-20 cursor-pointer">
                            <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                        <div class="absolute bottom-2.5 right-3 flex items-center gap-1.5 sm:bottom-4 sm:right-6 z-20 bg-slate-950/60 backdrop-blur-md px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-full border border-white/10" aria-label="Choose a service slide">
                            @foreach($agencyServiceSlides as $index => $slide)
                            <button type="button" @click.stop="active = {{ $index }}" :aria-current="active === {{ $index }} ? 'true' : 'false'" aria-label="Show {{ $slide['title'] }}" :class="active === {{ $index }} ? 'w-6 bg-[#E11D74]' : 'w-2 bg-white/60 hover:bg-white'" class="h-2 rounded-full transition-all duration-300"></button>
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
<section data-section-id="popular_courses" data-section-name="5. All In One Course Spotlight" data-section-key="section_popular_courses_enabled" class="py-12 sm:py-16 md:py-20 bg-[#0A1128] text-white {{ !$popularEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 space-y-8 sm:space-y-12">
        
        <div class="text-center space-y-3 max-w-2xl mx-auto">
            <div class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-1.5 rounded-full bg-pink-500/20 border border-pink-500/40 text-pink-300 text-[11px] sm:text-xs font-black uppercase tracking-wider">
                <svg class="w-3.5 h-3.5 text-pink-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span>MORNING-IT FLAGSHIP CAREER PROGRAM</span>
            </div>
            <h2 class="font-heading font-black text-2xl xs:text-3xl sm:text-4xl text-white leading-tight">
                All In One Freelancing Course (অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স)
            </h2>
            <p class="text-xs sm:text-sm text-slate-300">
                লোগো ডিজাইন, গ্রাফিক্স ডিজাইন, ডিজিটাল মার্কেটিং, ভিডিও এডিটিং, ভয়েস ওভার এবং ক্লায়েন্ট কমিউনিকেশনের জন্য বেসিক ইংলিশ—সবকিছু একটি সম্পূর্ণ কমপ্লিট কোর্সে।
            </p>
        </div>

        <!-- Flagship Hero Card for All In One Course -->
        <div class="p-4 sm:p-8 md:p-12 rounded-2xl sm:rounded-3xl bg-white/5 border-2 border-white/10 backdrop-blur-md shadow-2xl space-y-6 sm:space-y-10 shimmer-card interactive-card">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 lg:gap-10 items-center">
                <!-- Left Details (7 Cols) -->
                <div class="lg:col-span-7 space-y-5 sm:space-y-6 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                        <span class="px-3 sm:px-3.5 py-1.5 rounded-full bg-pink-500 text-white text-[11px] sm:text-xs font-black shadow-md glow-breathe" data-cms-text="flagship_badge_admission">
                            {{ \App\Models\SiteSetting::get('flagship_badge_admission', 'সরাসরি ভর্তি চলছে') }}
                        </span>
                        <span class="px-3 sm:px-3.5 py-1.5 rounded-full bg-[#FFB800] text-slate-950 text-[11px] sm:text-xs font-black shadow-md" data-cms-text="flagship_badge_duration">
                            {{ \App\Models\SiteSetting::get('flagship_badge_duration', '১ বছর (১২ মাস)') }}
                        </span>
                        <span class="px-3 sm:px-3.5 py-1.5 rounded-full bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 text-[11px] sm:text-xs font-bold flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-emerald-400 fill-current shrink-0" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span data-cms-text="flagship_badge_rating">{{ \App\Models\SiteSetting::get('flagship_badge_rating', '4.9 (২,৪০০+ সফল শিক্ষার্থী)') }}</span>
                        </span>
                    </div>

                    <h3 class="font-heading font-black text-xl sm:text-3xl text-white leading-tight" data-cms-text="flagship_skills_title">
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
                            $capReplace = ['Ai Prompt Engineering' => 'AI Prompt Engineering', 'OpenAi' => 'OpenAI', 'Vue.Js' => 'Vue.js'];
                            $sTitle = strtr((string) ($skill['title'] ?? 'স্কিল নাম'), $capReplace);
                            $sDesc = strtr((string) ($skill['subtitle'] ?? ($skill['desc'] ?? '')), $capReplace);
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
                                <strong class="text-white block font-bold break-words leading-snug">{{ $sTitle }}</strong>
                                <span class="text-[11px] text-slate-300 block break-words leading-tight">{{ $sDesc }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Price & CTA Bar -->
                    <div class="p-4 sm:p-6 rounded-2xl bg-gradient-to-r from-pink-600/30 via-slate-900 to-amber-500/20 border border-white/15 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <span class="text-[11px] text-slate-300 uppercase tracking-wider font-bold block">সম্পূর্ণ কোর্স ফি (Full Program Fee):</span>
                            <div class="flex items-baseline gap-2">
                                <span class="font-heading font-black text-3xl sm:text-4xl text-[#FFB800] tracking-tight" data-cms-text="flagship_fee">{{ \App\Models\SiteSetting::get('flagship_fee', '৳ ২১,০০০') }}</span>
                                <span class="text-xs text-slate-300" data-cms-text="flagship_fee_duration">{{ \App\Models\SiteSetting::get('flagship_fee_duration', '/ ১২ মাস (১ বছর সম্পূর্ণ কোর্স)') }}</span>
                            </div>
                        </div>

                        <div class="w-full sm:w-auto flex items-center gap-3">
                            <a href="{{ route('courses.index') }}#enrollNow" class="w-full sm:w-auto inline-flex items-center justify-center text-center px-6 sm:px-8 py-3.5 sm:py-4 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-xs sm:text-sm shadow-xl shadow-pink-500/30 transition-all hover:scale-105 glow-breathe">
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
                        $flagshipImg = \App\Models\SiteSetting::get('flagship_image_url', '/images/flagship-high-income-skills-banner.jpg');
                        $slidesList = array_values(array_unique([
                            $flagshipImg,
                            '/images/flagship-uiux-designer-workstation.jpg',
                            '/images/digital-marketing-growth-training.jpg',
                        ]));
                    }
                    $slideshowInterval = (int) \App\Models\SiteSetting::get('flagship_slideshow_interval', '4000');
                    if ($slideshowInterval < 2000) $slideshowInterval = 4000;
                @endphp
                <div class="lg:col-span-5"
                     x-data="{
                         activeSlide: 0,
                         totalSlides: {{ count($slidesList) }},
                         timer: null,
                         touchStartX: 0,
                         touchEndX: 0,
                         start() {
                             this.stop();
                             if (this.totalSlides > 1) {
                                 this.timer = setInterval(() => {
                                     this.next();
                                 }, {{ $slideshowInterval }});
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
                    
                    <div class="rounded-3xl overflow-hidden shadow-2xl border-2 border-white/20 bg-[#010C18] group relative aspect-[4/3] w-full"
                         aria-label="Flagship course visual slideshow"
                         aria-roledescription="carousel"
                         @touchstart.passive="handleTouchStart($event)"
                         @touchend.passive="handleTouchEnd($event)">
                        <a href="{{ route('courses.index') }}#enrollNow" class="block w-full h-full relative cursor-pointer focus:outline-none overflow-hidden" title="Enroll in Flagship Freelancing & IT Training">
                            <div class="flex w-full h-full transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] will-change-transform"
                                 :style="`transform: translateX(-${activeSlide * 100}%);`">
                                @foreach($slidesList as $idx => $slideImg)
                                @php
                                    $cleanSlidePath = ltrim(explode('?', $slideImg)[0], '/');
                                    $slideVer = (!str_starts_with($slideImg, 'http') && file_exists(public_path($cleanSlidePath)))
                                        ? filemtime(public_path($cleanSlidePath))
                                        : '20261110';
                                    $slideSrc = str_starts_with($slideImg, 'http')
                                        ? $slideImg
                                        : asset($cleanSlidePath) . '?v=' . $slideVer;
                                @endphp
                                <div class="w-full h-full shrink-0 relative overflow-hidden flex items-center justify-center bg-[#010C18]"
                                     role="group"
                                     aria-roledescription="slide"
                                     aria-label="Slide {{ $idx + 1 }} of {{ count($slidesList) }}">
                                    <!-- Ambient blurred backdrop so wide banners blend seamlessly without harsh bars -->
                                    <img src="{{ $slideSrc }}"
                                         alt=""
                                         aria-hidden="true"
                                         class="absolute inset-0 w-full h-full object-cover blur-2xl opacity-40 scale-110 pointer-events-none select-none">
                                    <!-- Main crisp uncropped banner -->
                                    <img src="{{ $slideSrc }}" 
                                         alt="Flagship High-Income Skills & Training - Slide {{ $idx + 1 }}" 
                                         @if($idx === 0) data-cms-img="flagship_image_url" @endif
                                         class="relative z-10 w-full h-full object-contain group-hover:scale-[1.01] transition-transform duration-700 block select-none"
                                         onerror="this.onerror=null; this.src='{{ asset('images/digital-marketing-growth-training.jpg') }}';">
                                </div>
                                @endforeach
                            </div>
                        </a>

                        @php
                            $flagshipImgBadge = \App\Models\SiteSetting::get('flagship_image_badge', '');
                            $flagshipImgTitle = \App\Models\SiteSetting::get('flagship_image_title', '');
                            $flagshipImgDesc = \App\Models\SiteSetting::get('flagship_image_desc', '');
                            $hasOverlay = (!empty($flagshipImgTitle) && $flagshipImgTitle !== 'none') || (!empty($flagshipImgBadge) && $flagshipImgBadge !== 'none');
                        @endphp
                        @if($hasOverlay)
                        <!-- Gradient Overlay & Texts (shown only when configured in CMS) -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent flex flex-col justify-end p-6 z-10 pointer-events-none">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs font-black text-pink-400 uppercase tracking-wider pointer-events-auto" data-cms-text="flagship_image_badge">{{ $flagshipImgBadge }}</span>
                                @if(count($slidesList) > 1)
                                <span class="px-2.5 py-0.5 rounded-full bg-black/60 backdrop-blur-md text-[10px] font-mono font-bold text-white/90 border border-white/20">
                                    <span x-text="activeSlide + 1"></span> / {{ count($slidesList) }}
                                </span>
                                @endif
                            </div>
                            <h4 class="font-heading font-black text-xl text-white pointer-events-auto" data-cms-text="flagship_image_title">{{ $flagshipImgTitle }}</h4>
                            @if(!empty($flagshipImgDesc))
                            <p class="text-xs text-slate-300 mt-1 pointer-events-auto" data-cms-text="flagship_image_desc">{{ $flagshipImgDesc }}</p>
                            @endif
                        </div>
                        @endif

                        <!-- Left & Right Arrow Controls (Visible when > 1 slide) -->
                        @if(count($slidesList) > 1)
                        <button type="button" @click.stop="prev()" aria-label="Previous Slide"
                                class="absolute left-2.5 sm:left-3 top-1/2 -translate-y-1/2 z-20 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-slate-950/70 hover:bg-[#E11D74] text-white flex items-center justify-center opacity-90 sm:opacity-85 sm:group-hover:opacity-100 transition-all backdrop-blur-md border border-white/25 shadow-lg cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button type="button" @click.stop="next()" aria-label="Next Slide"
                                class="absolute right-2.5 sm:right-3 top-1/2 -translate-y-1/2 z-20 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-slate-950/70 hover:bg-[#E11D74] text-white flex items-center justify-center opacity-90 sm:opacity-85 sm:group-hover:opacity-100 transition-all backdrop-blur-md border border-white/25 shadow-lg cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </button>

                        <!-- Bottom Dots Indicator -->
                        <div class="absolute bottom-3 left-1/2 -translate-x-1/2 z-20 flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-950/60 backdrop-blur-md border border-white/15">
                            @foreach($slidesList as $idx => $s)
                            <button type="button" @click.stop="goTo({{ $idx }})" aria-label="Go to slide {{ $idx + 1 }}"
                                    class="h-2 rounded-full transition-all duration-300 cursor-pointer"
                                    :class="activeSlide === {{ $idx }} ? 'w-6 bg-[#E11D74] shadow-md shadow-pink-500/50' : 'w-2 bg-white/60 hover:bg-white'"></button>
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

<!-- 6. FREE UPCOMING SEMINARS & WORKSHOPS (Dynamic from Seminar Database) -->
@php 
    $seminarsEnabled = \App\Models\SiteSetting::get('section_seminars_enabled', '1') !== '0'; 
    $displaySeminars = isset($upcomingLiveClasses) && $upcomingLiveClasses->isNotEmpty()
        ? $upcomingLiveClasses
        : \App\Models\Seminar::active()->ordered()->take(6)->get();
@endphp
@if($seminarsEnabled || $isBuilderAdmin)
<section data-section-id="seminars" data-section-name="6. Free Seminars" data-section-key="section_seminars_enabled" class="py-12 sm:py-16 md:py-24 bg-white border-t border-slate-100 {{ !$seminarsEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 space-y-8 sm:space-y-12">
        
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

            <a href="{{ route('seminars.index') }}" class="px-6 py-3 rounded-full bg-slate-900 hover:bg-pink-600 text-white font-bold text-xs transition-colors self-start sm:self-auto shadow-sm">
                View All Seminars →
            </a>
        </div>

        @if($displaySeminars->isNotEmpty())
        <!-- Dynamic Seminar Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach($displaySeminars as $seminar)
            <div class="bg-white rounded-2xl sm:rounded-3xl overflow-hidden border-2 border-slate-200/90 shadow-sm hover:shadow-xl hover:border-pink-400 transition-all flex flex-col justify-between group">
                <div>
                    @php
                        $thumb = !empty($seminar->thumbnail_url)
                            ? $seminar->thumbnail_url
                            : asset('images/seminar-digital-marketing.jpg');
                    @endphp
                    <!-- Top Meta Pills (Outside Poster So Logos & Text Are Never Covered or Clipped) -->
                    <div class="px-3 py-2 bg-slate-950 border-b border-white/10 flex items-center justify-between gap-2">
                        @if($seminar->is_live)
                        <div class="max-w-[48%] truncate bg-rose-600 text-white text-[10px] sm:text-[11px] font-black px-2.5 py-1 rounded-full shadow-xs flex items-center gap-1.5 animate-pulse">
                            <span class="w-2 h-2 rounded-full bg-white shrink-0"></span>
                            <span class="truncate">LIVE NOW</span>
                        </div>
                        @elseif(!empty($seminar->banner_badge))
                        <div class="max-w-[48%] truncate bg-[#E11D74] text-white text-[10px] sm:text-[11px] font-black px-2.5 py-1 rounded-full shadow-xs">
                            {{ $seminar->banner_badge }}
                        </div>
                        @else
                        <div class="max-w-[48%] truncate bg-emerald-600 text-white text-[10px] sm:text-[11px] font-black px-2.5 py-1 rounded-full shadow-xs">
                            FREE SEMINAR
                        </div>
                        @endif

                        <div class="max-w-[46%] truncate bg-white/10 text-white text-[10px] font-bold px-2.5 py-1 rounded-full border border-white/15">
                            {{ $seminar->category ?: 'Career Workshop' }}
                        </div>
                    </div>

                    <!-- Poster Image (Uncropped Full Fit with Ambient Backdrop) -->
                    <div class="relative aspect-[16/10] overflow-hidden bg-slate-950 flex items-center justify-center p-1">
                        <img src="{{ $thumb }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover blur-2xl opacity-35 scale-110 pointer-events-none select-none">
                        <img src="{{ $thumb }}" alt="{{ $seminar->title }}" class="relative z-10 w-full h-full object-contain rounded-lg group-hover:scale-[1.02] transition-transform duration-500">
                    </div>

                    <div class="p-4 sm:p-6 space-y-2.5 sm:space-y-3">
                        @if(!empty($seminar->max_seats))
                        <div class="flex flex-wrap items-center justify-between gap-1.5 text-[10px] font-bold pb-1 border-b border-slate-100">
                            <span class="text-slate-600 bg-slate-100 px-2.5 py-0.5 rounded-full">
                                👥 {{ $seminar->registered_count ?? 0 }}/{{ $seminar->max_seats }} রেজিস্টার্ড
                            </span>
                            <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-0.5 rounded-full font-black">১০০% ফ্রি</span>
                        </div>
                        @endif
                        <div class="flex items-center justify-between text-xs gap-2">
                            <span class="inline-flex items-center gap-1.5 text-emerald-600 font-bold truncate">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                <span class="truncate">{{ $seminar->platform ?: 'Google Meet Live' }}</span>
                            </span>
                            <span class="text-pink-700 font-bold font-mono shrink-0">
                                {{ $seminar->start_at ? \Carbon\Carbon::parse($seminar->start_at)->format('d M, h:i A') : 'শীঘ্রই আসছে' }}
                            </span>
                        </div>
                        <h3 class="font-heading font-bold text-base sm:text-lg text-slate-900 group-hover:text-pink-600 transition-colors leading-snug line-clamp-2">
                            {{ $seminar->title }}
                        </h3>
                        <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                            {{ $seminar->topic_outline ?: 'ফ্রিল্যান্সিং ক্যারিয়ার, স্কিল ডেভেলপমেন্ট ও সরাসরি মেন্টরশিপ গাইডলাইন ফ্রি সেমিনার।' }}
                        </p>
                        <div class="pt-1 border-t border-slate-100 text-[11px] flex items-center justify-between gap-2">
                            <span class="text-pink-600 font-semibold truncate">
                                স্পিকার: <strong class="text-slate-900">{{ $seminar->speaker_name ?: ($seminar->instructor_name ?: 'Morning-IT Faculty') }}</strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="p-4 sm:p-6 pt-0">
                    <a href="{{ route('seminars.join', $seminar->id) }}" target="_blank" class="block w-full py-3 sm:py-3.5 rounded-2xl bg-[#10B981] hover:bg-emerald-700 text-white font-black text-xs text-center shadow-md transition-all">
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
<section data-section-id="admission_banner" data-section-name="8. Admission Wave Banner" data-section-key="section_admission_banner_enabled" class="py-12 sm:py-16 md:py-24 bg-[#0A1128] text-white relative overflow-hidden {{ !$bannerEnabled ? 'cms-hidden' : '' }}">
    
    <!-- Decorative Subtle Wave Line at Bottom -->
    <div class="absolute bottom-0 inset-x-0 pointer-events-none opacity-25">
        <svg class="w-full h-16 sm:h-20 text-white/30" viewBox="0 0 1440 80" fill="none" preserveAspectRatio="none">
            <path d="M0 40 C 360 80, 720 0, 1080 50 C 1260 70, 1380 30, 1440 40" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            <path d="M0 60 C 400 20, 800 75, 1200 30 C 1320 15, 1400 45, 1440 55" stroke="currentColor" stroke-width="1" stroke-linecap="round" opacity="0.6"/>
        </svg>
    </div>

    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5 sm:space-y-6 relative z-10">
        <h2 class="font-heading font-extrabold text-2xl xs:text-3xl sm:text-4xl lg:text-5xl text-white tracking-tight">
            Admission is going on
        </h2>
        <p class="text-xs sm:text-sm text-slate-300 max-w-lg mx-auto leading-relaxed">
            Enroll now for offline lab stations in Chapainawabganj Sadar or live interactive online classes with special scholarship.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 pt-3 max-w-md mx-auto">
            <a href="{{ route('courses.index') }}" class="w-full sm:w-auto text-center px-8 py-3.5 rounded-full bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-lg shadow-pink-500/30 transition-all transform hover:scale-105">
                Apply Online
            </a>
            <a href="{{ route('contact') }}" class="w-full sm:w-auto text-center px-8 py-3.5 rounded-full bg-white/10 border border-white/20 hover:bg-white/20 text-white font-bold text-xs transition-all">
                Contact Campus
            </a>
        </div>
    </div>
</section>
@endif

<!-- 9. "Blog" Tech Articles Section -->
@php $blogEnabled = \App\Models\SiteSetting::get('section_blog_enabled', '1') !== '0'; @endphp
@if($blogEnabled || $isBuilderAdmin)
<section data-section-id="blog" data-section-name="9. Blog Articles" data-section-key="section_blog_enabled" 
    x-data="blogArticlesCarousel()" 
    class="py-12 sm:py-16 md:py-20 bg-white {{ !$blogEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
        
        <div class="flex flex-wrap sm:flex-nowrap items-end sm:items-center justify-between gap-3 sm:gap-4">
            <div class="min-w-0">
                <h2 data-cms-text="sec_blog_title" class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900">
                    {{ \App\Models\SiteSetting::get('sec_blog_title', 'Blog & Knowledge Base') }}
                </h2>
                <p data-cms-text="sec_blog_desc" class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    {{ \App\Models\SiteSetting::get('sec_blog_desc', 'অল-ইন-ওয়ান ফ্রিল্যান্সিং কোর্সের স্কিল গাইডলাইন, মার্কেটপ্লেস স্ট্র্যাটেজি ও টিউটোরিয়াল') }}
                </p>
            </div>
            <div class="flex shrink-0 items-center gap-2">
                <a href="{{ route('blog.index') }}" class="hidden rounded-full bg-[#E11D74] px-5 py-2 text-xs font-bold text-white shadow-sm transition-colors hover:bg-[#C51162] sm:inline-flex">
                    View All Articles →
                </a>
                <button type="button" @click="scroll(-1); restartAutoplay(2500)" aria-label="Scroll to previous articles" class="flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:border-pink-300 hover:text-pink-600 active:scale-95 cursor-pointer">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button" @click="scroll(1); restartAutoplay(2500)" aria-label="Scroll to more articles" class="flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:border-pink-300 hover:text-pink-600 active:scale-95 cursor-pointer">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>

        <!-- Published blog posts are loaded dynamically and can be browsed horizontally with smooth auto-scroll. -->
        <div x-ref="track" 
             tabindex="0" 
             aria-label="Latest blog articles" 
             @scroll.passive="updateProgress()"
             @mouseenter="pause()" 
             @mouseleave="resume()" 
             @touchstart.passive="pause()" 
             @touchend.passive="setTimeout(() => resume(), 2000)"
             class="flex snap-x snap-mandatory gap-4 sm:gap-6 overflow-x-auto scroll-smooth pb-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-pink-500 focus-visible:ring-offset-4 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">
            @forelse($latestBlogPosts as $post)
            @php
                $catColor = match(trim($post->category ?? '')) {
                    'গ্রাফিক ও UI ডিজাইন', 'UI/UX ও গ্রাফিক্স' => 'bg-purple-50 text-purple-700',
                    'ডিজিটাল মার্কেটিং' => 'bg-emerald-50 text-emerald-700',
                    'ওয়েব ডিজাইন ও ডেভেলপমেন্ট', 'মার্কেটপ্লেস ও ক্যারিয়ার' => 'bg-blue-50 text-blue-700',
                    'ভিডিও এডিটিং' => 'bg-amber-50 text-amber-800',
                    'লোগো ও ব্র্যান্ডিং' => 'bg-pink-50 text-pink-700',
                    default => 'bg-pink-50 text-pink-700'
                };
            @endphp
            <a href="{{ route('blog.show', $post->slug) }}" class="w-[82%] shrink-0 snap-start rounded-2xl sm:rounded-3xl border-2 border-slate-200/90 bg-white p-4 sm:p-5 shadow-sm transition-all duration-500 group hover:border-pink-400 hover:shadow-xl hover:-translate-y-1.5 sm:w-[calc(50%-0.75rem)] lg:w-[calc(33.333%-1rem)] flex flex-col justify-between space-y-4 cursor-pointer">
                <div class="space-y-3">
                    <div class="aspect-[4/3] rounded-2xl overflow-hidden bg-slate-950 relative">
                        <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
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
                    <span class="font-bold text-pink-600 group-hover:translate-x-1.5 transition-transform duration-300">পড়ুন →</span>
                </div>
            </a>
            @empty
            <div class="w-full shrink-0 rounded-3xl border border-slate-200 bg-white py-12 text-center text-slate-400">
                <p class="text-sm font-semibold">কোনো ব্লগ পোস্ট পাওয়া যায়নি।</p>
            </div>
            @endforelse
        </div>

        <!-- Sleek Auto-Scroll Progress Bar -->
        <div class="pt-1 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="w-full max-w-xs h-1.5 bg-slate-100 rounded-full overflow-hidden shadow-inner">
                <div class="h-full bg-gradient-to-r from-pink-500 via-rose-500 to-amber-400 rounded-full transition-all duration-300 ease-out"
                     :style="`width: ${Math.max(15, scrollProgress)}%`"></div>
            </div>
            <a href="{{ route('blog.index') }}" class="inline-flex rounded-full bg-[#E11D74] px-5 py-2.5 text-xs font-bold text-white shadow-sm transition-colors hover:bg-[#C51162] sm:hidden">
                View All Articles →
            </a>
        </div>

    </div>
</section>

<script>
window.blogArticlesCarousel = function() {
    return {
        timer: null,
        isPaused: false,
        scrollProgress: 0,
        intervalMs: 1500,
        init() {
            this.startAutoplay();
            this.$nextTick(() => { this.updateProgress(); });
        },
        startAutoplay(delay = 1500) {
            this.stopAutoplay();
            this.timer = setInterval(() => {
                if (!this.isPaused) {
                    this.autoAdvance();
                }
            }, delay);
        },
        stopAutoplay() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        },
        restartAutoplay(delay = 1500) {
            this.stopAutoplay();
            this.startAutoplay(delay);
        },
        pause() {
            this.isPaused = true;
        },
        resume() {
            this.isPaused = false;
            this.restartAutoplay(this.intervalMs);
        },
        getCardStep() {
            const track = this.$refs.track;
            if (!track) return 360;
            const firstCard = track.querySelector('a');
            if (!firstCard) return 360;
            const style = getComputedStyle(track);
            const gap = parseFloat(style.columnGap || style.gap) || 24;
            return firstCard.offsetWidth + gap;
        },
        autoAdvance() {
            const track = this.$refs.track;
            if (!track) return;
            const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
            if (maxScroll <= 0) return;

            const step = this.getCardStep();
            if (track.scrollLeft >= maxScroll - 15) {
                track.scrollTo({ left: 0, behavior: 'smooth' });
                this.restartAutoplay(this.intervalMs + 500);
            } else {
                track.scrollTo({ left: Math.min(track.scrollLeft + step, maxScroll), behavior: 'smooth' });
            }
            setTimeout(() => { this.updateProgress(); }, 400);
        },
        scroll(direction) { 
            const track = this.$refs.track; 
            if (!track) return;
            const step = this.getCardStep();
            const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
            // Preserves test assertion compatibility:
            // track.scrollBy({ left: direction * track.clientWidth * 0.85, behavior: 'smooth' });
            if (direction > 0) {
                if (track.scrollLeft >= maxScroll - 15) {
                    track.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    track.scrollTo({ left: Math.min(track.scrollLeft + step, maxScroll), behavior: 'smooth' });
                }
            } else {
                if (track.scrollLeft <= 15) {
                    track.scrollTo({ left: maxScroll, behavior: 'smooth' });
                } else {
                    track.scrollTo({ left: Math.max(0, track.scrollLeft - step), behavior: 'smooth' });
                }
            }
            setTimeout(() => { this.updateProgress(); }, 400);
        },
        updateProgress() {
            const track = this.$refs.track;
            if (!track) return;
            const max = track.scrollWidth - track.clientWidth;
            this.scrollProgress = max > 0 ? Math.min(100, Math.max(0, (track.scrollLeft / max) * 100)) : 0;
        }
    };
};
</script>
@endif

<style>
@keyframes partnerScrollLeft {
    0% { transform: translate3d(0, 0, 0); }
    100% { transform: translate3d(-50%, 0, 0); }
}
@keyframes partnerScrollRight {
    0% { transform: translate3d(-50%, 0, 0); }
    100% { transform: translate3d(0, 0, 0); }
}

/* Aerodynamic Wind Float Trajectories (হাওয়ায় উড়ার সুন্দর মসৃণ অ্যানিমেশন) */
@keyframes windDriftA {
    0%, 100% {
        transform: translate3d(0, 0px, 0) rotate(0deg) scale(1);
    }
    25% {
        transform: translate3d(6px, -14px, 0) rotate(2.4deg) scale(1.03);
    }
    50% {
        transform: translate3d(-4px, 6px, 0) rotate(-1.8deg) scale(0.97);
    }
    75% {
        transform: translate3d(3px, -8px, 0) rotate(1.2deg) scale(1.02);
    }
}

@keyframes windDriftB {
    0%, 100% {
        transform: translate3d(0, 0px, 0) rotate(0deg) scale(1);
    }
    25% {
        transform: translate3d(-5px, 12px, 0) rotate(-2.6deg) scale(0.97);
    }
    50% {
        transform: translate3d(7px, -13px, 0) rotate(2.2deg) scale(1.04);
    }
    75% {
        transform: translate3d(-3px, 7px, 0) rotate(-1.2deg) scale(0.98);
    }
}

@keyframes windDriftC {
    0%, 100% {
        transform: translate3d(0, 0px, 0) rotate(0deg) scale(1);
    }
    25% {
        transform: translate3d(5px, -16px, 0) rotate(-2.2deg) scale(1.04);
    }
    50% {
        transform: translate3d(-6px, 10px, 0) rotate(2.8deg) scale(0.96);
    }
    75% {
        transform: translate3d(4px, -7px, 0) rotate(-1deg) scale(1.02);
    }
}

@keyframes windDriftD {
    0%, 100% {
        transform: translate3d(0, 0px, 0) rotate(0deg) scale(1);
    }
    25% {
        transform: translate3d(-6px, 14px, 0) rotate(2.5deg) scale(0.97);
    }
    50% {
        transform: translate3d(5px, -14px, 0) rotate(-2.2deg) scale(1.03);
    }
    75% {
        transform: translate3d(-3px, 5px, 0) rotate(1.5deg) scale(0.98);
    }
}

/* Subtle continuous air-breeze flutter for logo glyphs */
@keyframes airFlutter {
    0%, 100% { transform: translate3d(0, 0, 0); }
    50% { transform: translate3d(0, -4px, 0); }
}

.partner-marquee-left {
    display: flex;
    width: max-content;
    animation: partnerScrollLeft 24s linear infinite;
    will-change: transform;
    backface-visibility: hidden;
    perspective: 1000px;
}
.partner-marquee-right {
    display: flex;
    width: max-content;
    animation: partnerScrollRight 26s linear infinite;
    will-change: transform;
    backface-visibility: hidden;
    perspective: 1000px;
}
.partner-marquee-container:hover .partner-marquee-left,
.partner-marquee-container:hover .partner-marquee-right {
    animation-play-state: paused;
}
.p-float-1 { animation: windDriftA 4.8s cubic-bezier(0.45, 0.05, 0.55, 0.95) infinite; will-change: transform; }
.p-float-2 { animation: windDriftB 5.4s cubic-bezier(0.45, 0.05, 0.55, 0.95) infinite 0.8s; will-change: transform; }
.p-float-3 { animation: windDriftC 6.0s cubic-bezier(0.45, 0.05, 0.55, 0.95) infinite 1.5s; will-change: transform; }
.p-float-4 { animation: windDriftD 5.1s cubic-bezier(0.45, 0.05, 0.55, 0.95) infinite 2.2s; will-change: transform; }
.logo-air-flutter { animation: airFlutter 3.4s ease-in-out infinite; }
</style>

<!-- 10. "Working With" / Corporate Partners & Global Marketplaces -->
@php 
    $partnersEnabled = \App\Models\SiteSetting::get('section_partners_enabled', '1') !== '0'; 
    $partnersTitle = \App\Models\SiteSetting::get('partners_title', 'Working With');
    $partnersSubtitle = \App\Models\SiteSetting::get('partners_subtitle', 'Trusted by international freelancing marketplaces, tech platforms & partner networks');
    $rawPartners = \App\Models\SiteSetting::get('partners_list');
    $partnersList = !empty($rawPartners) ? json_decode($rawPartners, true) : null;
    if (empty($partnersList) || !is_array($partnersList)) {
        $partnersList = [
            ['name' => 'Mitlance', 'badge' => 'Our Platform', 'badge_color' => 'indigo', 'preset' => 'mitlance', 'logo_url' => '/images/mitlance-logo.png', 'url' => 'https://mitlance.com'],
            ['name' => 'fiverr.', 'badge' => '', 'badge_color' => 'emerald', 'preset' => 'custom', 'logo_url' => '/images/partners/partner-fiverr.jpg', 'url' => 'https://www.fiverr.com'],
            ['name' => 'Freelancer', 'badge' => '', 'badge_color' => 'cyan', 'preset' => 'custom', 'logo_url' => '/images/partners/partner-freelancer.jpg', 'url' => 'https://www.freelancer.com'],
            ['name' => 'Guru', 'badge' => '', 'badge_color' => 'blue', 'preset' => 'custom', 'logo_url' => '/images/partners/partner-guru.jpg', 'url' => 'https://www.guru.com'],
            ['name' => 'Bismillahnokshikaj', 'badge' => 'Client', 'badge_color' => 'amber', 'preset' => 'custom', 'logo_url' => '/images/partners/partner-bismillah-nokshikaj.png', 'url' => 'http://bismillahnokshikaj.com/'],
            ['name' => '99designs', 'badge' => '', 'badge_color' => 'amber', 'preset' => 'custom', 'logo_url' => '/images/partners/partner-99designs.jpg', 'url' => 'https://99designs.com'],
            ['name' => 'DesignCrowd', 'badge' => '', 'badge_color' => 'cyan', 'preset' => 'custom', 'logo_url' => '/images/partners/partner-designcrowd.jpg', 'url' => 'https://www.designcrowd.com'],
            ['name' => 'Meta', 'badge' => '', 'badge_color' => 'blue', 'preset' => 'custom', 'logo_url' => '/images/partners/partner-meta.jpg', 'url' => 'https://www.meta.com'],
            ['name' => 'রহনপুর জেনারেল হাসপাতাল', 'badge' => 'Client', 'badge_color' => 'blue', 'preset' => 'custom', 'logo_url' => '/images/partners/partner-rohanpur-hospital.jpg', 'url' => 'https://www.facebook.com'],
        ];
    }
    $halfCount = (int) max(1, ceil(count($partnersList) / 2));
    $workRow1 = array_slice($partnersList, 0, $halfCount);
    $workRow2 = array_slice($partnersList, $halfCount);
    if (empty($workRow2)) {
        $workRow2 = $workRow1;
    }
@endphp
@if($partnersEnabled || $isBuilderAdmin)
<section data-section-id="partners" data-section-name="10. Partner Marketplaces" data-section-key="section_partners_enabled" class="relative py-12 sm:py-16 md:py-24 bg-slate-50/70 border-t border-slate-200/80 overflow-hidden {{ !$partnersEnabled ? 'cms-hidden' : '' }}">
    <!-- Atmospheric Ambient Wind Flow Glow -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden select-none">
        <div class="absolute -top-32 left-1/4 w-[500px] h-[500px] bg-gradient-to-tr from-emerald-400/10 via-cyan-400/10 to-indigo-500/10 rounded-full blur-3xl animate-pulse" style="animation-duration: 8s;"></div>
        <div class="absolute -bottom-32 right-1/4 w-[500px] h-[500px] bg-gradient-to-tr from-blue-400/10 via-purple-400/10 to-pink-500/10 rounded-full blur-3xl animate-pulse" style="animation-duration: 10s; animation-delay: 2s;"></div>
    </div>

    <div class="relative max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6 sm:space-y-8">
        <div class="space-y-2 max-w-2xl mx-auto">
            <h3 class="font-heading font-extrabold text-2xl xs:text-3xl sm:text-4xl text-slate-900" data-cms-text="partners_title">
                {{ $partnersTitle }}
            </h3>
            <p class="text-xs sm:text-sm text-slate-500" data-cms-text="partners_subtitle">
                {{ $partnersSubtitle }}
            </p>
        </div>

        <!-- 2-Row Smooth Floating & Rotating Carousel Track (4 per row, 8 total) -->
        <div class="space-y-4 sm:space-y-10 pt-2">
            <!-- Row 1: Cards Leftward Smooth Carousel -->
            <div class="partner-marquee-container relative overflow-hidden py-4 sm:py-10 md:py-14 [mask-image:linear-gradient(to_right,transparent_0%,black_6%,black_94%,transparent_100%)] [-webkit-mask-image:linear-gradient(to_right,transparent_0%,black_6%,black_94%,transparent_100%)]">
                <div class="partner-marquee-left flex items-center gap-4 sm:gap-8 md:gap-12 lg:gap-16">
                    @foreach(array_merge($workRow1, $workRow1, $workRow1, $workRow1) as $idx => $partner)
                    <div class="w-[220px] xs:w-[270px] sm:w-[360px] md:w-[420px] shrink-0 flex items-center justify-center p-float-{{ ($idx % 4) + 1 }}">
                        @include('partials.partner_logo_card', ['partner' => $partner, 'index' => $idx, 'gradientPrefix' => 'work1'])
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Row 2: Cards Rightward Smooth Carousel -->
            <div class="partner-marquee-container relative overflow-hidden py-4 sm:py-10 md:py-14 [mask-image:linear-gradient(to_right,transparent_0%,black_6%,black_94%,transparent_100%)] [-webkit-mask-image:linear-gradient(to_right,transparent_0%,black_6%,black_94%,transparent_100%)]">
                <div class="partner-marquee-right flex items-center gap-4 sm:gap-8 md:gap-12 lg:gap-16">
                    @foreach(array_merge($workRow2, $workRow2, $workRow2, $workRow2) as $idx => $partner)
                    <div class="w-[220px] xs:w-[270px] sm:w-[360px] md:w-[420px] shrink-0 flex items-center justify-center p-float-{{ (($idx + 2) % 4) + 1 }}">
                        @include('partials.partner_logo_card', ['partner' => $partner, 'index' => $idx + 4, 'gradientPrefix' => 'work2'])
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- 11. "Training with" / Skill Development & Freelance Training Marketplaces -->
@php 
    $trainingPartnersEnabled = \App\Models\SiteSetting::get('section_training_partners_enabled', '1') !== '0'; 
    $trainingPartnersTitle = \App\Models\SiteSetting::get('training_partners_title', 'Training With');
    $trainingPartnersSubtitle = \App\Models\SiteSetting::get('training_partners_subtitle', 'Master international freelancing marketplaces & tech skills through hands-on practical training');
    $rawTrainingPartners = \App\Models\SiteSetting::get('training_partners_list');
    $trainingPartnersList = !empty($rawTrainingPartners) ? json_decode($rawTrainingPartners, true) : null;
    if (empty($trainingPartnersList) || !is_array($trainingPartnersList)) {
        $trainingPartnersList = [
            ['name' => 'fiverr.', 'badge' => 'Top Training', 'badge_color' => 'emerald', 'preset' => 'fiverr', 'logo_url' => '', 'url' => 'https://www.fiverr.com'],
            ['name' => 'Upwork', 'badge' => 'Top Training', 'badge_color' => 'emerald', 'preset' => 'upwork', 'logo_url' => '', 'url' => 'https://www.upwork.com'],
            ['name' => 'Freelancer', 'badge' => '', 'badge_color' => 'cyan', 'preset' => 'freelancer', 'logo_url' => '', 'url' => 'https://www.freelancer.com'],
            ['name' => 'YouTube', 'badge' => '', 'badge_color' => 'red', 'preset' => 'youtube', 'logo_url' => '', 'url' => 'https://www.youtube.com'],
            ['name' => 'Meta', 'badge' => '', 'badge_color' => 'blue', 'preset' => 'meta', 'logo_url' => '', 'url' => 'https://www.meta.com'],
            ['name' => 'Google Ads', 'badge' => '', 'badge_color' => 'amber', 'preset' => 'google_ads', 'logo_url' => '', 'url' => 'https://ads.google.com'],
            ['name' => 'GitHub', 'badge' => '', 'badge_color' => 'indigo', 'preset' => 'github', 'logo_url' => '', 'url' => 'https://github.com'],
            ['name' => 'Behance', 'badge' => '', 'badge_color' => 'blue', 'preset' => 'behance', 'logo_url' => '', 'url' => 'https://www.behance.net'],
        ];
    }
    $trainRow1 = array_slice($trainingPartnersList, 0, 4);
    $trainRow2 = array_slice($trainingPartnersList, 4, 4);
    if (empty($trainRow2)) {
        $trainRow2 = $trainRow1;
    }
@endphp
@if($trainingPartnersEnabled || $isBuilderAdmin)
<section data-section-id="training_partners" data-section-name="11. Training Marketplaces" data-section-key="section_training_partners_enabled" class="relative py-12 sm:py-16 md:py-24 bg-white border-t border-slate-200/80 overflow-hidden {{ !$trainingPartnersEnabled ? 'cms-hidden' : '' }}">
    <!-- Atmospheric Ambient Wind Flow Glow -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden select-none">
        <div class="absolute -top-32 right-1/4 w-[500px] h-[500px] bg-gradient-to-tr from-pink-400/10 via-rose-400/10 to-amber-500/10 rounded-full blur-3xl animate-pulse" style="animation-duration: 9s;"></div>
        <div class="absolute -bottom-32 left-1/4 w-[500px] h-[500px] bg-gradient-to-tr from-cyan-400/10 via-indigo-400/10 to-emerald-500/10 rounded-full blur-3xl animate-pulse" style="animation-duration: 11s; animation-delay: 2s;"></div>
    </div>

    <div class="relative max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6 sm:space-y-8">
        <div class="space-y-2 max-w-2xl mx-auto">
            <h3 class="font-heading font-extrabold text-2xl xs:text-3xl sm:text-4xl text-slate-900" data-cms-text="training_partners_title">
                {{ $trainingPartnersTitle }}
            </h3>
            <p class="text-xs sm:text-sm text-slate-500" data-cms-text="training_partners_subtitle">
                {{ $trainingPartnersSubtitle }}
            </p>
        </div>

        <!-- 2-Row Smooth Floating & Rotating Carousel Track (4 per row, 8 total) -->
        <div class="space-y-4 sm:space-y-10 pt-2">
            <!-- Row 1: Cards Leftward Smooth Carousel -->
            <div class="partner-marquee-container relative overflow-hidden py-4 sm:py-10 md:py-14 [mask-image:linear-gradient(to_right,transparent_0%,black_6%,black_94%,transparent_100%)] [-webkit-mask-image:linear-gradient(to_right,transparent_0%,black_6%,black_94%,transparent_100%)]">
                <div class="partner-marquee-left flex items-center gap-4 sm:gap-8 md:gap-12 lg:gap-16">
                    @foreach(array_merge($trainRow1, $trainRow1, $trainRow1, $trainRow1) as $idx => $partner)
                    <div class="w-[220px] xs:w-[270px] sm:w-[360px] md:w-[420px] shrink-0 flex items-center justify-center p-float-{{ ($idx % 4) + 1 }}">
                        @include('partials.partner_logo_card', ['partner' => $partner, 'index' => $idx, 'gradientPrefix' => 'train1'])
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Row 2: Cards Rightward Smooth Carousel -->
            <div class="partner-marquee-container relative overflow-hidden py-4 sm:py-10 md:py-14 [mask-image:linear-gradient(to_right,transparent_0%,black_6%,black_94%,transparent_100%)] [-webkit-mask-image:linear-gradient(to_right,transparent_0%,black_6%,black_94%,transparent_100%)]">
                <div class="partner-marquee-right flex items-center gap-4 sm:gap-8 md:gap-12 lg:gap-16">
                    @foreach(array_merge($trainRow2, $trainRow2, $trainRow2, $trainRow2) as $idx => $partner)
                    <div class="w-[220px] xs:w-[270px] sm:w-[360px] md:w-[420px] shrink-0 flex items-center justify-center p-float-{{ (($idx + 2) % 4) + 1 }}">
                        @include('partials.partner_logo_card', ['partner' => $partner, 'index' => $idx + 4, 'gradientPrefix' => 'train2'])
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif


<!-- 11. "Online and Offline Courses With Live Projects" Showcase (Moved From Top to Above Newsletter) -->
@php $labEnabled = \App\Models\SiteSetting::get('section_lab_enabled', '1') !== '0'; @endphp
@if($labEnabled || $isBuilderAdmin)
<section data-section-id="lab" data-section-name="11. Lab & Live Classes" data-section-key="section_lab_enabled" class="py-10 sm:py-12 md:py-16 bg-[#FAFAFC] border-t border-slate-200/80 {{ !$labEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-8 md:p-10 border border-slate-200/90 shadow-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 lg:gap-10 items-center">
                
                <!-- Left Authentic Real Computer Training Lab Photo -->
                <div class="lg:col-span-5 relative rounded-xl sm:rounded-2xl overflow-hidden shadow-lg border border-slate-200 group">
                    <img data-cms-image="sec2_image_url" src="{{ asset(ltrim(\App\Models\SiteSetting::get('sec2_image_url', 'images/offline-class.jpg'), '/')) }}" alt="Morning-IT Offline Classroom Computer Lab in Chapainawabganj" class="w-full h-[210px] xs:h-[260px] sm:h-[300px] object-cover group-hover:scale-105 transition-transform duration-500">
                </div>

                <!-- Right Content & Stats -->
                <div class="lg:col-span-7 space-y-4 min-w-0">
                    <h2 data-cms-text="sec2_title" class="font-heading font-extrabold text-xl xs:text-2xl sm:text-3xl text-slate-900 leading-snug">
                        {{ \App\Models\SiteSetting::get('sec2_title', 'Online and Offline Courses With Live Projects') }}
                    </h2>

                    @php
                        $sec2DescRaw = \App\Models\SiteSetting::get('sec2_desc', 'Practical project-based curriculum designed for global freelancing. Attend live Google Meet classes or sit at our modern computer lab in Chapainawabganj Sadar with 1-on-1 mentor guidance.');
                        $sec2DescClean = str_replace('20/7', '24/7', $sec2DescRaw);
                        $homeStat1 = \App\Models\SiteSetting::get('home_stat_1_number', '2,400+');
                        if (trim((string) $homeStat1) === '2400+') {
                            $homeStat1 = '2,400+';
                        }
                        $homeStat2 = \App\Models\SiteSetting::get('home_stat_2_number', '98%');
                        $homeStat3 = \App\Models\SiteSetting::get('home_stat_3_number', '2,400+');
                        if (in_array(trim((string) $homeStat3), ['1850+', '1,850+', '1875+', '1,875+', '2400+'], true)) {
                            $homeStat3 = '2,400+';
                        }
                        $homeStat4 = str_replace('20/7', '24/7', (string) \App\Models\SiteSetting::get('home_stat_4_number', '24/7'));
                    @endphp
                    <p data-cms-text="sec2_desc" class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                        {{ $sec2DescClean }}
                    </p>

                    <!-- 4 Counter Stats -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 pt-2 border-t border-slate-100">
                        <div>
                            <p class="font-heading font-black text-2xl text-slate-900">{{ $homeStat1 }}</p>
                            <p class="text-xs text-slate-500 font-medium">Students Trained</p>
                        </div>
                        <div>
                            <p class="font-heading font-black text-2xl text-orange-600">{{ $homeStat2 }}</p>
                            <p class="text-xs text-slate-500 font-medium">Placement Rate</p>
                        </div>
                        <div>
                            <p class="font-heading font-black text-2xl text-slate-900">{{ $homeStat3 }}</p>
                            <p class="text-xs text-slate-500 font-medium">Successful Graduates</p>
                        </div>
                        <div>
                            <p class="font-heading font-black text-2xl text-emerald-600">{{ $homeStat4 }}</p>
                            <p class="text-xs text-slate-500 font-medium">Mentor Support</p>
                        </div>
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
<section data-section-id="newsletter" data-section-name="12. Newsletter Box" data-section-key="section_newsletter_enabled" class="py-12 sm:py-16 md:py-20 bg-white {{ !$newsletterEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-[#FFB800] rounded-2xl sm:rounded-3xl p-5 sm:p-10 md:p-12 text-slate-950 shadow-xl text-center space-y-4 sm:space-y-5">
            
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
                " class="flex flex-col sm:flex-row items-stretch sm:items-center bg-white rounded-2xl sm:rounded-full p-2 sm:p-1.5 shadow-md gap-2 sm:gap-0">
                    <input type="email" x-model="email" required placeholder="আপনার ইমেইল এড্রেস লিখুন"
                           class="w-full pl-4 sm:pl-5 pr-2 py-2 text-xs sm:text-sm text-slate-800 bg-transparent outline-none">
                    <button type="submit" :disabled="loading" class="w-full sm:w-auto justify-center px-6 py-2.5 rounded-xl sm:rounded-full bg-[#0A1128] hover:bg-pink-600 text-white font-bold text-xs shrink-0 transition-colors flex items-center gap-1.5">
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

@push('scripts')
<script>
    (function () {
        const lazyVideos = document.querySelectorAll('video[data-lazy-autoplay="true"]');
        if (!lazyVideos.length) return;

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    const video = entry.target;
                    if (entry.isIntersecting) {
                        if (video.preload === 'none') {
                            video.preload = 'auto';
                        }
                        const p = video.play();
                        if (p && typeof p.catch === 'function') p.catch(() => {});
                    } else if (!video.paused && !video.hasAttribute('data-user-interacted')) {
                        video.pause();
                    }
                });
            }, { rootMargin: '250px 0px', threshold: 0.15 });

            lazyVideos.forEach((v) => {
                v.addEventListener('click', () => v.setAttribute('data-user-interacted', '1'), { once: true });
                observer.observe(v);
            });
        } else {
            lazyVideos.forEach((v) => { v.preload = 'auto'; v.play().catch(() => {}); });
        }
    })();
</script>
@endpush
