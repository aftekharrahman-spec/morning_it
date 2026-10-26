@extends('layouts.app')

@section('title', 'Agency & Digital Services — Morning-IT Digital Agency (Chapainawabganj)')
@section('meta_description', 'মর্নিং-আইটি ডিজিটাল এজেন্সি: লোগো ডিজাইন, গ্রাফিক ও UI/UX, ডিজিটাল মার্কেটিং, ভিডিও এডিটিং, ভয়েস ওভার এবং বিজনেস ইংলিশ কনটেন্ট সলিউশন। যেকোনো সার্ভিসের জন্য সরাসরি ইনকোয়ারি করুন।')

@section('content')
<div x-data="{ 
    selectedService: 'লোগো ও ব্র্যান্ড আইডেন্টিটি (Logo Design & Brand Identity)',
    setService(name) {
        this.selectedService = name;
        const el = document.getElementById('consultation');
        if(el) {
            el.scrollIntoView({ behavior: 'smooth' });
        }
    }
}">

    <!-- 1. Hero Section -->
    @php
        $heroEnabled = \App\Models\SiteSetting::get('services_hero_enabled', '1') !== '0';
        $isBuilderAdmin = auth()->check() && (auth()->user()->isAdmin() || in_array(auth()->user()->role, ['admin', 'superadmin'])) && request()->has('editor');
    @endphp
    @if($heroEnabled || $isBuilderAdmin)
    <section data-section-id="services_hero" data-section-name="1. Services Hero & Counters" data-section-key="services_hero_enabled" class="relative py-12 md:py-20 overflow-hidden bg-white border-b border-slate-100 {{ (!$heroEnabled && $isBuilderAdmin) ? 'cms-hidden' : '' }}">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            
            @php
                $cta1Text = \App\Models\SiteSetting::get('services_hero_cta_1_text', 'সার্ভিসসমূহ দেখুন ↓');
                $cta1Url = \App\Models\SiteSetting::get('services_hero_cta_1_url', '#services_grid');
                $cta2Text = \App\Models\SiteSetting::get('services_hero_cta_2_text', 'সরাসরি ইনকোয়ারি পাঠান →');
                $cta2Url = \App\Models\SiteSetting::get('services_hero_cta_2_url', '#consultation');
                $consultationCtaText = \App\Models\SiteSetting::get('services_hero_consultation_cta_text', 'Book Free Consultation');
                $consultationCtaUrl = \App\Models\SiteSetting::get('services_hero_consultation_cta_url') ?: route('services.order');

                // Media Showcase Settings (Controlled via Admin Panel)
                $mediaType = \App\Models\SiteSetting::get('services_hero_media_type', 'slider');
                $videoUrl = \App\Models\SiteSetting::get('services_hero_video_url', '/videos/sample-course-motion.mp4');
                $videoPoster = \App\Models\SiteSetting::get('services_hero_video_poster', '/images/course-motion-graphics-sample.jpg');
                $videoBadge = \App\Models\SiteSetting::get('services_hero_video_badge', '🎥 CREATIVE SHOWREEL 2026-27');
                $slideInterval = (int) \App\Models\SiteSetting::get('services_hero_slideshow_interval', '4000');
                if ($slideInterval < 2000) $slideInterval = 4000;

                // 6 Core Agency Service Slides (Directly based on services, dynamically customizable)
                $serviceShowcaseSlides = [
                    [
                        'image' => asset(ltrim(\App\Models\SiteSetting::get('services_hero_slide_1_image', 'images/seminar-logo-design.jpg'), '/')),
                        'badge' => \App\Models\SiteSetting::get('services_hero_slide_1_badge', '১. ব্র্যান্ডিং সলিউশন'),
                        'title' => \App\Models\SiteSetting::get('services_hero_slide_1_title', 'লোগো ও ব্র্যান্ড আইডেন্টিটি ডিজাইন'),
                        'tagline' => \App\Models\SiteSetting::get('services_hero_slide_1_tagline', 'ইউনিক ভেক্টর লোগো, ব্র্যান্ড কালার প্যালেট ও কমপ্লিট স্টাইল গাইডলাইন'),
                        'price' => \App\Models\SiteSetting::get('services_hero_slide_1_price', '৳ ৩,০০০+'),
                    ],
                    [
                        'image' => asset(ltrim(\App\Models\SiteSetting::get('services_hero_slide_2_image', 'images/course-graphic-design-3d.jpg'), '/')),
                        'badge' => \App\Models\SiteSetting::get('services_hero_slide_2_badge', '২. গ্রাফিক ও UI/UX'),
                        'title' => \App\Models\SiteSetting::get('services_hero_slide_2_title', 'গ্রাফিক ডিজাইন ও UI/UX ইন্টারফেস'),
                        'tagline' => \App\Models\SiteSetting::get('services_hero_slide_2_tagline', 'Figma ওয়েবসাইট ও অ্যাপ UI, সোশ্যাল মিডিয়া ব্যানার ও ৩D মকআপ প্রেজেন্টেশন'),
                        'price' => \App\Models\SiteSetting::get('services_hero_slide_2_price', '৳ ২,৫০০+'),
                    ],
                    [
                        'image' => asset(ltrim(\App\Models\SiteSetting::get('services_hero_slide_3_image', 'uploads/banners/morning-it-webdev-banner.webp'), '/')),
                        'badge' => \App\Models\SiteSetting::get('services_hero_slide_3_badge', '৩. MOST POPULAR'),
                        'title' => \App\Models\SiteSetting::get('services_hero_slide_3_title', 'ওয়েবসাইট ও কাস্টম সফটওয়্যার ডেভেলপমেন্ট'),
                        'tagline' => \App\Models\SiteSetting::get('services_hero_slide_3_tagline', 'ফাস্ট-লোডিং রেসপন্সিভ ইকমার্স ও বিজনেস ফুল-স্ট্যাক ওয়েব অ্যাপ্লিকেশন'),
                        'price' => \App\Models\SiteSetting::get('services_hero_slide_3_price', '৳ ১০,০০০+'),
                    ],
                    [
                        'image' => asset(ltrim(\App\Models\SiteSetting::get('services_hero_slide_4_image', 'images/course-motion-graphics-sample.jpg'), '/')),
                        'badge' => \App\Models\SiteSetting::get('services_hero_slide_4_badge', '৪. ভিডিও প্রোডাকশন'),
                        'title' => \App\Models\SiteSetting::get('services_hero_slide_4_title', 'মোশন গ্রাফিক্স ও কমার্শিয়াল ভিডিও'),
                        'tagline' => \App\Models\SiteSetting::get('services_hero_slide_4_tagline', 'সোশ্যাল মিডিয়া প্রোমো রিলস, কমার্শিয়াল বিজ্ঞাপন ও ভিডিও এডিটিং'),
                        'price' => \App\Models\SiteSetting::get('services_hero_slide_4_price', '৳ ২,০০০+'),
                    ],
                    [
                        'image' => asset(ltrim(\App\Models\SiteSetting::get('services_hero_slide_5_image', 'images/seminar-digital-marketing.jpg'), '/')),
                        'badge' => \App\Models\SiteSetting::get('services_hero_slide_5_badge', '৫. গ্রোথ ও আরওআই'),
                        'title' => \App\Models\SiteSetting::get('services_hero_slide_5_title', 'ডিজিটাল মার্কেটিং ও ব্র্যান্ড গ্রোথ'),
                        'tagline' => \App\Models\SiteSetting::get('services_hero_slide_5_tagline', 'টার্গেটেড সোশ্যাল মিডিয়া বুস্টিং, ফেসবুক/গুগল ক্যাম্পেইন ও সেলস ফানেল'),
                        'price' => \App\Models\SiteSetting::get('services_hero_slide_5_price', '৳ ৫,০০০+'),
                    ],
                    [
                        'image' => asset(ltrim(\App\Models\SiteSetting::get('services_hero_slide_6_image', 'images/agency-team.jpg'), '/')),
                        'badge' => \App\Models\SiteSetting::get('services_hero_slide_6_badge', '৬. ডেডিকেটেড এজেন্সি'),
                        'title' => \App\Models\SiteSetting::get('services_hero_slide_6_title', 'ফুল-সার্ভিস ক্রিয়েটিভ ডিজিটাল এজেন্সি'),
                        'tagline' => \App\Models\SiteSetting::get('services_hero_slide_6_tagline', 'আন্তর্জাতিক ও দেশীয় প্রতিষ্ঠানের সম্পূর্ণ ডিজিটাল সমাধানের নির্ভরযোগ্য পার্টনার'),
                        'price' => \App\Models\SiteSetting::get('services_hero_slide_6_price', 'কাস্টম প্যাকেজ'),
                    ],
                ];
            @endphp

            <!-- 2-Column Hero Grid: Left Content + Right Visual Box -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                
                <!-- Left Column: Content & Buttons (7 Cols) -->
                <div class="lg:col-span-7 space-y-6 text-left">
                    
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-pink-50 border border-pink-200 text-pink-600 text-xs font-extrabold shadow-sm">
                        <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <span data-cms-text="services_hero_badge">{{ \App\Models\SiteSetting::get('services_hero_badge', 'MORNING-IT DIGITAL AGENCY & CREATIVE FIRM') }}</span>
                    </div>

                    <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-slate-950 tracking-tight leading-[1.15]">
                        <span data-cms-text="services_hero_title_prefix">{{ \App\Models\SiteSetting::get('services_hero_title_prefix', 'বিজনেস গ্রোথের জন্য প্রিমিয়াম') }}</span> <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#E11D74] via-rose-600 to-[#FFB800]" data-cms-text="services_hero_title_highlight">
                            {{ \App\Models\SiteSetting::get('services_hero_title_highlight', 'স্পেশালাইজড ক্রিয়েটিভ সার্ভিস') }}
                        </span>
                    </h1>

                    <p class="text-sm sm:text-base text-slate-600 max-w-xl leading-relaxed" data-cms-text="services_hero_subtitle">
                        {{ \App\Models\SiteSetting::get('services_hero_subtitle', 'ব্র্যান্ডের লোগো, ব্যানার, সোশ্যাল মিডিয়া পোস্ট ডিজাইন ও UI/UX থেকে শুরু করে যে কোন ধরনের ওয়েবসাইট, সফটওয়্যার, ডিজিটাল মার্কেটিং, কমার্শিয়াল ভিডিও, ভয়েস ওভার এবং আন্তর্জাতিক বিজনেস কনটেন্ট—আপনার ব্যবসার সব ডিজিটাল সমাধান এক ছাদের নিচে।') }}
                    </p>

                    <!-- CTA Buttons (Aligned Left on Desktop, Center on Mobile) -->
                    <div class="flex flex-wrap items-center justify-start gap-3 sm:gap-4 pt-2">
                        <a href="{{ $cta1Url }}" class="px-7 py-3.5 sm:px-8 sm:py-4 rounded-full bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs sm:text-sm shadow-xl shadow-pink-500/30 hover:scale-105 transition-all text-center">
                            {{ $cta1Text }}
                        </a>
                        <a href="{{ $cta2Url }}" class="px-7 py-3.5 sm:px-8 sm:py-4 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs sm:text-sm shadow-sm transition-all text-center">
                            {{ $cta2Text }}
                        </a>
                        <a href="{{ $consultationCtaUrl }}" class="px-6 py-3.5 sm:px-7 sm:py-4 rounded-full bg-gradient-to-r from-[#FFB800] to-[#F37021] hover:from-[#F37021] hover:to-[#FFB800] text-white font-extrabold text-xs sm:text-sm shadow-lg shadow-amber-500/30 hover:scale-105 transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M8 2v2h1v2.5a6.5 6.5 0 1 0 6 0V4h1V2H8zm4 6a4.5 4.5 0 1 1 0 9 4.5 4.5 0 0 1 0-9zm-6.5 9.5A2.5 2.5 0 0 0 3 20v1h18v-1a2.5 2.5 0 0 0-2.5-2.5H12a7 7 0 0 1-6.5-1z"/></svg>
                            <span>{{ $consultationCtaText }}</span>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Visual Box (Service Image Scroller or Motion Video) (5 Cols) -->
                <div class="lg:col-span-5 w-full">
                    <div x-data="{
                            active: 0,
                            total: {{ count($serviceShowcaseSlides) }},
                            mediaMode: '{{ $mediaType }}',
                            currentView: '{{ $mediaType === 'video' ? 'video' : 'slider' }}',
                            timer: null,
                            touchStartX: 0,
                            touchEndX: 0,
                            startAutoplay() {
                                this.stopAutoplay();
                                if (this.currentView === 'slider' && this.total > 1) {
                                    this.timer = setInterval(() => {
                                        this.next();
                                    }, {{ $slideInterval }});
                                }
                            },
                            stopAutoplay() {
                                if (this.timer) {
                                    clearInterval(this.timer);
                                    this.timer = null;
                                }
                            },
                            next() {
                                this.active = (this.active + 1) % this.total;
                            },
                            prev() {
                                this.active = (this.active - 1 + this.total) % this.total;
                            },
                            setMode(mode) {
                                this.currentView = mode;
                                if (mode === 'slider') {
                                    this.startAutoplay();
                                } else {
                                    this.stopAutoplay();
                                }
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
                         class="relative w-full rounded-3xl overflow-hidden shadow-2xl border-2 border-slate-200/90 bg-slate-950 group">
                        
                        <!-- Glow Accent Behind -->
                        <div class="absolute -inset-1 bg-gradient-to-r from-pink-500/20 via-orange-500/20 to-amber-500/20 rounded-[2rem] blur-xl opacity-70 group-hover:opacity-100 transition-opacity pointer-events-none"></div>

                        <!-- Top Switcher Bar (If admin configured 'both' mode) -->
                        <template x-if="mediaMode === 'both'">
                            <div class="absolute top-3 right-3 z-30 flex items-center gap-1 bg-black/60 backdrop-blur-md p-1 rounded-full border border-white/20">
                                <button type="button" @click="setMode('slider')" 
                                        :class="currentView === 'slider' ? 'bg-[#E11D74] text-white shadow-sm' : 'text-slate-300 hover:text-white'"
                                        class="px-2.5 py-1 rounded-full text-[10px] font-bold transition-all flex items-center gap-1">
                                    <span>🖼️ সার্ভিস গ্যালারি</span>
                                </button>
                                <button type="button" @click="setMode('video')" 
                                        :class="currentView === 'video' ? 'bg-[#E11D74] text-white shadow-sm' : 'text-slate-300 hover:text-white'"
                                        class="px-2.5 py-1 rounded-full text-[10px] font-bold transition-all flex items-center gap-1">
                                    <span>🎬 মোশন ভিডিও</span>
                                </button>
                            </div>
                        </template>

                        <!-- Content Area: Image Slider vs Motion Video -->
                        <div class="relative w-full aspect-[4/3] sm:aspect-[16/10] md:aspect-[4/3] lg:aspect-[16/11] overflow-hidden">
                            
                            <!-- 1. Motion Video Player -->
                            <div x-show="currentView === 'video'" class="w-full h-full relative overflow-hidden bg-black">
                                <video autoplay loop muted playsinline poster="{{ asset(ltrim($videoPoster, '/')) }}" class="w-full h-full object-cover">
                                    <source src="{{ asset(ltrim($videoUrl, '/')) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-black/30 pointer-events-none"></div>
                                
                                <div class="absolute top-4 left-4 z-20 pointer-events-none">
                                    <span class="px-3 py-1 rounded-full text-[10px] sm:text-xs font-black bg-[#E11D74] text-white shadow-lg uppercase tracking-wider flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-ping"></span>
                                        <span>{{ $videoBadge }}</span>
                                    </span>
                                </div>

                                <div class="absolute bottom-4 left-4 right-4 z-20 text-white pointer-events-none">
                                    <p class="font-heading font-black text-sm sm:text-base text-white">Morning-IT Creative Agency Reel</p>
                                    <p class="text-[11px] text-slate-300">হাই-ইমপ্যাক্ট ভিজ্যুয়াল ও মোশন গ্রাফিক্স প্রোডাকশন</p>
                                </div>
                            </div>

                            <!-- 2. Service Image Scroller (Horizontal Smooth Slide Track) -->
                            <div x-show="currentView === 'slider'" 
                                 @touchstart="handleTouchStart($event)"
                                 @touchend="handleTouchEnd($event)"
                                 class="w-full h-full relative overflow-hidden">
                                
                                <div class="flex w-full h-full transition-transform duration-700 ease-[cubic-bezier(0.25,1,0.5,1)] will-change-transform"
                                     :style="`transform: translateX(-${active * 100}%);`">
                                    @foreach($serviceShowcaseSlides as $idx => $slide)
                                    <div class="w-full h-full shrink-0 relative overflow-hidden select-none">
                                        <img src="{{ $slide['image'] }}" 
                                             alt="{{ $slide['title'] }}" 
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                        
                                        <!-- Gradient Dark Vignette -->
                                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/40 to-slate-950/15 pointer-events-none"></div>
                                        
                                        <!-- Top Badge -->
                                        <div class="absolute top-4 left-4 z-10 pointer-events-none">
                                            <span class="px-3 py-1 rounded-full text-[10px] sm:text-xs font-black bg-[#E11D74] text-white shadow-lg uppercase tracking-wider">
                                                {{ $slide['badge'] }}
                                            </span>
                                        </div>

                                        <!-- Bottom Content Overlay -->
                                        <div class="absolute bottom-0 inset-x-0 p-5 sm:p-6 z-10 text-white space-y-1">
                                            <div class="flex items-center justify-between gap-2">
                                                <h3 class="font-heading font-black text-sm sm:text-base md:text-lg text-white">
                                                    {{ $slide['title'] }}
                                                </h3>
                                                <span class="text-[10px] sm:text-xs font-mono font-black text-amber-300 bg-amber-400/20 px-2.5 py-0.5 rounded-lg border border-amber-400/30 shrink-0">
                                                    {{ $slide['price'] }}
                                                </span>
                                            </div>
                                            <p class="text-[11px] sm:text-xs text-slate-300 font-medium line-clamp-2 sm:line-clamp-1">
                                                {{ $slide['tagline'] }}
                                            </p>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>

                                <!-- Slider Prev/Next Arrow Buttons -->
                                <button type="button" @click="prev()" 
                                        class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-slate-900/70 hover:bg-[#E11D74] text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all backdrop-blur-md shadow-lg z-20 cursor-pointer"
                                        title="পূর্ববর্তী সার্ভিস">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                </button>

                                <button type="button" @click="next()" 
                                        class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-slate-900/70 hover:bg-[#E11D74] text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all backdrop-blur-md shadow-lg z-20 cursor-pointer"
                                        title="পরবর্তী সার্ভিস">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </button>

                                <!-- Slider Indicator Dots -->
                                <div class="absolute top-4 right-4 flex items-center gap-1.5 z-20 bg-slate-950/50 backdrop-blur-md px-2.5 py-1 rounded-full border border-white/10"
                                     x-show="mediaMode !== 'both'">
                                    @foreach($serviceShowcaseSlides as $dotIdx => $s)
                                    <button type="button" @click="active = {{ $dotIdx }}" 
                                            :class="active === {{ $dotIdx }} ? 'w-5 bg-[#E11D74]' : 'w-1.5 bg-white/50 hover:bg-white'" 
                                            class="h-1.5 rounded-full transition-all duration-300 cursor-pointer" 
                                            title="Slide {{ $dotIdx + 1 }}"></button>
                                    @endforeach
                                </div>

                            </div>

                        </div>

                    </div>
                </div>

            </div>

            <!-- 4 Impact Counters -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6 pt-10 border-t border-slate-100">
                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all text-center">
                    <p class="font-heading font-black text-3xl sm:text-4xl text-slate-950" data-cms-text="services_stat_1_number">{{ \App\Models\SiteSetting::get('services_stat_1_number', '৩৫০+') }}</p>
                    <p class="text-xs text-slate-500 font-semibold mt-1" data-cms-text="services_stat_1_label">{{ \App\Models\SiteSetting::get('services_stat_1_label', 'প্রজেক্ট সম্পন্ন') }}</p>
                </div>
                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all text-center">
                    <p class="font-heading font-black text-3xl sm:text-4xl text-pink-600" data-cms-text="services_stat_2_number">{{ \App\Models\SiteSetting::get('services_stat_2_number', '১০০%') }}</p>
                    <p class="text-xs text-slate-500 font-semibold mt-1" data-cms-text="services_stat_2_label">{{ \App\Models\SiteSetting::get('services_stat_2_label', 'কাস্টম কোয়ালিটি গ্যারান্টি') }}</p>
                </div>
                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all text-center">
                    <p class="font-heading font-black text-3xl sm:text-4xl text-amber-500 flex items-center justify-center gap-1">
                        <span data-cms-text="services_stat_3_number">{{ \App\Models\SiteSetting::get('services_stat_3_number', '৪.৯') }}</span>
                        <svg class="w-6 h-6 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </p>
                    <p class="text-xs text-slate-500 font-semibold mt-1" data-cms-text="services_stat_3_label">{{ \App\Models\SiteSetting::get('services_stat_3_label', 'ক্লায়েন্ট সন্তুষ্টি') }}</p>
                </div>
                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all text-center">
                    <p class="font-heading font-black text-3xl sm:text-4xl text-emerald-600" data-cms-text="services_stat_4_number">{{ \App\Models\SiteSetting::get('services_stat_4_number', '২৪/৭') }}</p>
                    <p class="text-xs text-slate-500 font-semibold mt-1" data-cms-text="services_stat_4_label">{{ \App\Models\SiteSetting::get('services_stat_4_label', 'সরাসরি এজেন্সি সাপোর্ট') }}</p>
                </div>
            </div>

        </div>
    </section>
    @endif

    <!-- 2. Core Agency Gigs Showcase (Fiverr-Style Visual Cards) -->
    @php $gridEnabled = \App\Models\SiteSetting::get('services_grid_enabled', '1') !== '0'; @endphp
    @if($gridEnabled || $isBuilderAdmin)
    <section id="services_grid" data-section-id="services_grid" data-section-name="2. Fiverr-Style Agency Gigs" data-section-key="services_grid_enabled" 
             x-data="{
                 activeCategory: 'all',
                 previewModal: false,
                 previewGig: null,
                 openPreview(gig) {
                     this.previewGig = gig;
                     this.previewModal = true;
                 }
             }"
             class="py-20 md:py-24 bg-[#FAFAFC] border-b border-slate-200/80 {{ !$gridEnabled ? 'cms-hidden' : '' }}">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            
            @php
                $activeServices = isset($services) && $services->count() > 0 
                    ? $services 
                    : \App\Models\AgencyService::active()->get();
            @endphp

            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto space-y-3.5">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-pink-50 border border-pink-200 text-pink-600 text-[11px] font-extrabold uppercase tracking-wider shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-pink-500 animate-pulse"></span>
                    <span>PRO AGENCY GIG CATALOG & PORTFOLIO</span>
                </div>
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-950 tracking-tight">
                    আমাদের স্পেশালাইজড এজেন্সি গিগ ও সার্ভিসসমূহ
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-2xl mx-auto">
                    আন্তর্জাতিক মার্কেটপ্লেসের মতো বাস্তব কাজের প্রিভিউ দেখে সরাসরি আপনার পছন্দের সার্ভিস সিলেক্ট করুন। টপ-রেটেড কোয়ালিটি, দ্রুত ডেলিভারি ও শতভাগ ক্লায়েন্ট সন্তুষ্টির নিশ্চয়তা।
                </p>

                @auth
                @if(auth()->user()->isAdmin() || in_array(auth()->user()->role, ['admin', 'superadmin']))
                <div class="pt-1">
                    <a href="{{ route('admin.agency-services.index') }}" target="_blank"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-900 hover:bg-pink-600 text-white text-xs font-bold transition-all shadow-md hover:scale-105">
                        <svg class="w-3.5 h-3.5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        <span>⚙️ অ্যাডমিন প্যানেল থেকে গিগ ম্যানেজ করুন ({{ count($activeServices) }}টি গিগ লাইভ)</span>
                    </a>
                </div>
                @endif
                @endauth
            </div>

            <!-- Fiverr Category Filter Tabs -->
            <div class="flex items-center justify-start sm:justify-center overflow-x-auto pb-2 scrollbar-none gap-2">
                <button type="button" @click="activeCategory = 'all'"
                        :class="activeCategory === 'all' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25 border-[#E11D74]' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'"
                        class="px-4 py-2 rounded-full text-xs font-extrabold border transition-all shrink-0 cursor-pointer flex items-center gap-1.5">
                    <span>✨ সকল গিগ (All)</span>
                </button>

                <button type="button" @click="activeCategory = 'branding'"
                        :class="activeCategory === 'branding' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25 border-[#E11D74]' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'"
                        class="px-4 py-2 rounded-full text-xs font-extrabold border transition-all shrink-0 cursor-pointer flex items-center gap-1.5">
                    <span>🎨 লোগো ও ব্র্যান্ডিং</span>
                </button>

                <button type="button" @click="activeCategory = 'uiux'"
                        :class="activeCategory === 'uiux' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25 border-[#E11D74]' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'"
                        class="px-4 py-2 rounded-full text-xs font-extrabold border transition-all shrink-0 cursor-pointer flex items-center gap-1.5">
                    <span>📱 গ্রাফিক ও UI/UX</span>
                </button>

                <button type="button" @click="activeCategory = 'web'"
                        :class="activeCategory === 'web' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25 border-[#E11D74]' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'"
                        class="px-4 py-2 rounded-full text-xs font-extrabold border transition-all shrink-0 cursor-pointer flex items-center gap-1.5">
                    <span>💻 ওয়েব ও সফটওয়্যার</span>
                </button>

                <button type="button" @click="activeCategory = 'marketing'"
                        :class="activeCategory === 'marketing' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25 border-[#E11D74]' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'"
                        class="px-4 py-2 rounded-full text-xs font-extrabold border transition-all shrink-0 cursor-pointer flex items-center gap-1.5">
                    <span>📈 ডিজিটাল মার্কেটিং</span>
                </button>

                <button type="button" @click="activeCategory = 'video'"
                        :class="activeCategory === 'video' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25 border-[#E11D74]' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'"
                        class="px-4 py-2 rounded-full text-xs font-extrabold border transition-all shrink-0 cursor-pointer flex items-center gap-1.5">
                    <span>🎬 ভিডিও এডিটিং</span>
                </button>

                <button type="button" @click="activeCategory = 'audio'"
                        :class="activeCategory === 'audio' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25 border-[#E11D74]' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'"
                        class="px-4 py-2 rounded-full text-xs font-extrabold border transition-all shrink-0 cursor-pointer flex items-center gap-1.5">
                    <span>🎙️ ভয়েস ওভার</span>
                </button>

                <button type="button" @click="activeCategory = 'content'"
                        :class="activeCategory === 'content' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25 border-[#E11D74]' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'"
                        class="px-4 py-2 rounded-full text-xs font-extrabold border transition-all shrink-0 cursor-pointer flex items-center gap-1.5">
                    <span>✍️ কনটেন্ট রাইটিং</span>
                </button>
            </div>

            <!-- Fiverr Gigs Grid (3 Columns) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($activeServices as $srv)
                <div x-show="activeCategory === 'all' || activeCategory === '{{ $srv->category }}'"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     id="gig-{{ $srv->id }}"
                     class="bg-white rounded-3xl border {{ $srv->is_featured ? 'border-2 border-pink-400 shadow-xl shadow-pink-500/10' : 'border-slate-200/90 shadow-sm' }} hover:shadow-2xl hover:border-pink-300 transition-all duration-300 flex flex-col justify-between overflow-hidden group">
                    
                    <!-- Top Section: Image Mockup & Visual Badges -->
                    <div class="relative w-full aspect-[16/9] overflow-hidden bg-slate-900 cursor-pointer"
                         @click="openPreview({{ json_encode($srv) }})">
                        <img src="{{ $srv->getDisplayImage() }}" 
                             alt="{{ $srv->title }}" 
                             class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 ease-out">
                        
                        <!-- Dark Vignette Gradient -->
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-slate-950/30 group-hover:from-slate-950/90 transition-opacity"></div>

                        <!-- Top-Left Badge: Seller Level or Featured -->
                        <div class="absolute top-3 left-3 z-10 flex items-center gap-1.5">
                            @if($srv->is_featured)
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black bg-gradient-to-r from-[#E11D74] to-[#C51162] text-white shadow-md uppercase tracking-wider flex items-center gap-1">
                                    <svg class="w-3 h-3 text-amber-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <span>POPULAR</span>
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black {{ $srv->getSellerBadgeClass() }} shadow-sm uppercase tracking-wider">
                                    {{ $srv->seller_level ?: 'Top Rated Agency' }}
                                </span>
                            @endif
                        </div>

                        <!-- Top-Right: Category Label -->
                        <div class="absolute top-3 right-3 z-10">
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-black bg-white/90 backdrop-blur-md text-slate-800 shadow-sm border border-white/50">
                                {{ $srv->getCategoryLabel() }}
                            </span>
                        </div>

                        <!-- Bottom Overlays: Delivery Time + Orders in Queue -->
                        <div class="absolute bottom-3 inset-x-3 z-10 flex items-center justify-between text-white text-[11px] font-bold">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-black/60 backdrop-blur-md border border-white/10">
                                <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/></svg>
                                <span>{{ $srv->delivery_time ?: '২-৩ দিন' }}</span>
                            </span>

                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-black/60 backdrop-blur-md border border-white/10 text-slate-200">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span>{{ $srv->orders_in_queue ?: 3 }} orders in queue</span>
                            </span>
                        </div>

                        <!-- Hover Overlay Quick View Hint -->
                        <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center pointer-events-none">
                            <span class="px-4 py-2 rounded-full bg-white text-slate-900 text-xs font-black shadow-xl transform translate-y-2 group-hover:translate-y-0 transition-transform flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <span>কাজের বিস্তারিত প্রিভিউ দেখুন</span>
                            </span>
                        </div>
                    </div>

                    <!-- Middle Section: Seller Identity & Gig Title -->
                    <div class="p-6 space-y-4">
                        
                        <!-- Seller Header Row -->
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <div class="relative">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-pink-600 to-rose-500 text-white flex items-center justify-center font-black text-xs shadow-sm">
                                        M
                                    </div>
                                    <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-emerald-500 ring-2 ring-white"></span>
                                </div>
                                <div>
                                    <div class="flex items-center gap-1">
                                        <span class="font-extrabold text-xs text-slate-900">Morning-IT Agency</span>
                                        <svg class="w-3.5 h-3.5 text-blue-500 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    </div>
                                    <span class="text-[10px] text-slate-400 font-semibold">{{ $srv->seller_level ?: 'Top Rated Agency' }}</span>
                                </div>
                            </div>

                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $srv->getBadgeClass() }}">
                                {{ $srv->badge_text ?: 'স্পেশালাইজড' }}
                            </span>
                        </div>

                        <!-- Gig Headline ("I will...") -->
                        <div>
                            <a href="{{ route('services.order', ['service' => $srv->title]) }}" 
                               class="block font-heading font-extrabold text-sm sm:text-[15px] text-slate-900 group-hover:text-pink-600 transition-colors line-clamp-2 leading-snug">
                                {{ $srv->getDisplayGigTitle() }}
                            </a>
                            <p class="text-[11px] font-bold text-pink-600 mt-1 flex items-center gap-1">
                                <span>✦ {{ $srv->title }}</span>
                            </p>
                        </div>

                        <!-- Brief Tagline -->
                        <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                            {{ $srv->tagline }}
                        </p>

                        <!-- Deliverables / Feature Chips -->
                        @if($srv->features && count($srv->features) > 0)
                        <div class="space-y-1.5 pt-1">
                            @foreach(array_slice($srv->features, 0, 3) as $feat)
                            <div class="flex items-center gap-2 text-[11px] text-slate-700 font-medium">
                                <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                    <svg class="w-3 h-3 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span class="truncate">{{ $feat }}</span>
                            </div>
                            @endforeach
                        </div>
                        @endif

                        <!-- Rating & Review Row -->
                        <div class="flex items-center justify-between pt-2">
                            <div class="flex items-center gap-1.5">
                                <div class="flex items-center text-amber-400 gap-0.5">
                                    <svg class="w-4 h-4 fill-current text-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                </div>
                                <span class="text-xs font-black text-slate-900">{{ number_format((float)($srv->rating ?? 5.0), 1) }}</span>
                                <span class="text-[11px] text-slate-500 font-semibold">({{ $srv->reviews_count ?? '২৮+ রিভিউ' }})</span>
                            </div>

                            <span class="inline-flex items-center gap-1 text-[10px] font-black text-emerald-700 bg-emerald-50 border border-emerald-200/80 px-2 py-0.5 rounded-full">
                                <svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                <span>১০০% স্যাটিসফাইড</span>
                            </span>
                        </div>

                    </div>

                    <!-- Bottom Bar: Price & Order Action -->
                    <div class="p-5 pt-3 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between gap-3 mt-auto">
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">STARTING AT</p>
                            <p class="text-base font-black text-slate-950 font-mono">
                                {{ $srv->starting_price ?: '৳ ২,৫০০+' }}
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="button" @click="openPreview({{ json_encode($srv) }})"
                                    class="p-2.5 rounded-xl bg-white hover:bg-slate-200 text-slate-700 border border-slate-200 transition-colors shadow-xs"
                                    title="কুইক প্রিভিউ">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>

                            <a href="{{ route('services.order', ['service' => $srv->title]) }}"
                               class="px-4 py-2.5 rounded-xl {{ $srv->is_featured ? 'bg-[#E11D74] hover:bg-[#C51162] shadow-md shadow-pink-500/25' : 'bg-slate-900 hover:bg-[#E11D74]' }} text-white font-extrabold text-xs transition-all flex items-center gap-1.5 group/btn">
                                <span>অর্ডার করুন</span>
                                <span class="group-hover/btn:translate-x-1 transition-transform">→</span>
                            </a>
                        </div>
                    </div>

                </div>
                @empty
                <div class="col-span-3 text-center py-16 bg-white rounded-3xl border border-slate-200 p-8 text-slate-500 text-sm">
                    <p class="font-bold text-slate-700 text-base">শীঘ্রই নতুন গিগ ও সার্ভিস ক্যাটালগ যুক্ত হচ্ছে।</p>
                    <p class="text-xs text-slate-400 mt-1">অ্যাডমিন প্যানেল থেকে খুব সহজেই নতুন গিগ যোগ করতে পারেন।</p>
                </div>
                @endforelse
            </div>

        </div>

        <!-- QUICK PREVIEW MODAL (Alpine.js) -->
        <div x-show="previewModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
            <div @click.away="previewModal = false" class="bg-white rounded-3xl max-w-3xl w-full p-6 sm:p-8 border border-slate-200 shadow-2xl space-y-6 max-h-[92vh] overflow-y-auto">
                <template x-if="previewGig">
                    <div class="space-y-6">
                        <!-- Modal Top Header -->
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-3">
                                <span class="px-3 py-1 rounded-full text-xs font-black bg-pink-100 text-pink-700" x-text="previewGig.category ? previewGig.category.toUpperCase() : 'AGENCY GIG'"></span>
                                <span class="text-xs text-slate-400 font-bold" x-text="'ID #' + previewGig.id"></span>
                            </div>
                            <button @click="previewModal = false" type="button" class="text-slate-400 hover:text-slate-700 text-2xl font-black">&times;</button>
                        </div>

                        <!-- 16:9 Cover Image -->
                        <div class="w-full aspect-[16/9] rounded-2xl overflow-hidden bg-slate-950 shadow-lg relative">
                            <img :src="previewGig.image_url || '/images/gigs/gig-logo-design.jpg'" :alt="previewGig.title" class="w-full h-full object-cover">
                            <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-white text-xs font-bold bg-black/60 backdrop-blur-md px-3 py-1.5 rounded-xl border border-white/10">
                                <span x-text="'⚡ ডেলিভারি টাইম: ' + (previewGig.delivery_time || '২-৩ দিন')"></span>
                                <span x-text="'রিভিশন: ' + (previewGig.revisions || 'আনলিমিটেড')"></span>
                            </div>
                        </div>

                        <!-- Gig Titles -->
                        <div class="space-y-2">
                            <h3 class="font-heading font-black text-xl sm:text-2xl text-slate-950" x-text="previewGig.gig_title || previewGig.title"></h3>
                            <p class="text-sm font-bold text-pink-600" x-text="previewGig.title + (previewGig.english_title ? ' (' + previewGig.english_title + ')' : '')"></p>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed pt-2" x-text="previewGig.tagline"></p>
                        </div>

                        <!-- Deliverables Checklist -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                            <p class="font-extrabold text-xs text-slate-800 uppercase tracking-wider">এই গিগে আপনি যা যা পাবেন (Deliverables):</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-slate-700">
                                <template x-for="(feat, idx) in (previewGig.features || [])" :key="idx">
                                    <div class="flex items-center gap-2">
                                        <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                            <svg class="w-3 h-3 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        </span>
                                        <span x-text="feat" class="font-medium"></span>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Footer Pricing & Order CTA -->
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-slate-100">
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold uppercase">মূল্য শুরু</span>
                                <p class="text-2xl font-black text-pink-600 font-mono" x-text="previewGig.starting_price || '৳ ২,৫০০+'"></p>
                            </div>

                            <div class="flex items-center gap-3 w-full sm:w-auto">
                                <button @click="previewModal = false" type="button" class="flex-1 sm:flex-initial px-4 py-3 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200 text-xs">
                                    বন্ধ করুন
                                </button>
                                <a :href="'{{ url('services/order') }}?service=' + encodeURIComponent(previewGig.title)"
                                   class="flex-1 sm:flex-initial px-6 py-3 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-black text-xs shadow-lg shadow-pink-500/25 transition-all text-center">
                                    সার্ভিসটি এখনি অর্ডার করুন →
                                </a>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

    </section>
    @endif


    <!-- 3. Why Choose Morning-IT Agency -->
    <section class="py-20 md:py-24 bg-white border-b border-slate-100">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <div class="lg:col-span-6 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-pink-50 border border-pink-200 text-pink-600 text-[11px] font-extrabold uppercase tracking-wider">
                        <span>THE MORNING-IT ADVANTAGE</span>
                    </div>

                    <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-950 leading-tight">
                        কেন আপনার প্রজেক্টের জন্য মর্নিং-আইটি এজেন্সিকে বেছে নেবেন?
                    </h2>

                    <p class="text-sm text-slate-600 leading-relaxed">
                        আমরা শুধু সেবা প্রদান করি না, আপনার ব্যবসার লক্ষ্য বুঝে সর্বোচ্চ কনভার্সন নিশ্চিত করার লক্ষ্যে ডেডিকেটেড টিম হিসেবে কাজ করি।
                    </p>

                    <div class="space-y-4 pt-2">
                        <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="w-10 h-10 rounded-xl bg-pink-100 text-pink-700 flex items-center justify-center text-lg shrink-0 font-bold">
                                <svg class="w-5 h-5 text-pink-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-slate-900">দক্ষ প্রফেশনাল টিম ও ইন-হাউস রিসোর্স</h4>
                                <p class="text-xs text-slate-500 mt-0.5">প্রতিটি ডিপার্টমেন্টে অভিজ্ঞ স্পেশালিস্টদের মাধ্যমে নিখুঁত ডেলিভারি নিশ্চিত করা হয়।</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg shrink-0 font-bold">
                                <svg class="w-5 h-5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-slate-900">সরাসরি লোকাল একাউন্টেবিলিটি ও সাপোর্ট</h4>
                                <p class="text-xs text-slate-500 mt-0.5">চাঁপাইনবাবগঞ্জ সদরে সরাসরি ক্যাম্পাসে বসে আলোচনা কিংবা অনলাইনে ইনস্ট্যান্ট WhatsApp সাপোর্ট।</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg shrink-0 font-bold">
                                <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-slate-900">দ্রুত ডেলিভারি ও আনলিমিটেড রিভিশন সহায়তা</h4>
                                <p class="text-xs text-slate-500 mt-0.5">নির্দিষ্ট ডেডলাইনের মধ্যে সর্বোচ্চ মান বজায় রেখে প্রজেক্ট ডেলিভারি নিশ্চিত করা হয়।</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Visual Card -->
                <div class="lg:col-span-6">
                    <div class="p-8 sm:p-10 rounded-3xl bg-gradient-to-br from-[#0A1128] via-[#141E38] to-[#0A1128] text-white shadow-2xl space-y-6 relative overflow-hidden">
                        <div class="space-y-3">
                            <span class="px-3.5 py-1 rounded-full text-xs font-extrabold bg-[#FFB800] text-slate-950 inline-block shadow-md">
                                DIRECT AGENCY ASSISTANCE
                            </span>
                            <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-white">
                                আপনার প্রজেক্ট নিয়ে সরাসরি কথা বলতে চান?
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                                আমাদের সিনিয়র ডিজিটাল এজেন্টস এবং ডিজাইনারদের সাথে সরাসরি ফোন অথবা হোয়াটসঅ্যাপে কথা বলে আপনার বাজেট অনুযায়ী কাস্টম কোটেশন নিন।
                            </p>
                        </div>

                        <div class="p-6 rounded-2xl bg-white/10 border border-white/15 space-y-2.5">
                            <p class="text-xs text-slate-300 font-semibold uppercase tracking-wider">সরাসরি যোগাযোগ ও হটলাইন:</p>
                            <p class="font-heading font-extrabold text-2xl sm:text-3xl text-[#FFB800] font-mono">01707240307</p>
                            <p class="text-xs text-slate-300">অফিস: মর্নিং-আইটি সেন্টার, চাঁপাইনবাবগঞ্জ সদর</p>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <a href="{{ $consultationCtaUrl }}" class="flex-1 py-4 rounded-2xl bg-gradient-to-r from-[#FFB800] to-[#F37021] hover:from-[#F37021] hover:to-[#FFB800] text-white font-extrabold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-lg shadow-amber-500/30 transition-all">
                                <span>{{ $consultationCtaText }}</span>
                            </a>
                            <a href="#consultation" class="flex-1 py-4 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-xl shadow-pink-500/30 transition-all">
                                <span>ইনকোয়ারি ফর্ম পূরণ করুন ↓</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- 4. Project Consultation Request & Inquiry Form -->
    @php $consultationEnabled = \App\Models\SiteSetting::get('services_consultation_enabled', '1') !== '0'; @endphp
    @if($consultationEnabled || $isBuilderAdmin)
    <section id="consultation" data-section-id="services_consultation" data-section-name="4. Free Quote Proposal Form" data-section-key="services_consultation_enabled" class="py-20 md:py-24 bg-[#FAFAFC] border-b border-slate-200/80 {{ !$consultationEnabled ? 'cms-hidden' : '' }}">
        <div class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white rounded-3xl p-8 sm:p-12 border-2 border-slate-200/90 shadow-2xl space-y-8">
                
                <div class="text-center space-y-2">
                    <span class="px-4 py-1.5 rounded-full bg-pink-100 text-pink-700 text-xs font-black uppercase tracking-wider inline-block">
                        AGENCY SERVICE INQUIRY
                    </span>
                    <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-950">
                        সার্ভিস ইনকোয়ারি ও ফ্রি প্রজেক্ট কোটেশন
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 max-w-lg mx-auto leading-relaxed">
                        নিচের ফর্মে আপনার কাঙ্ক্ষিত সার্ভিস ও প্রজেক্টের বিবরণ লিখে পাঠিয়ে দিন। আমাদের টিম ২৪ ঘণ্টার মধ্যে যোগাযোগ করবে।
                    </p>
                </div>

                @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold text-center">
                    {{ session('success') }}
                </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="subject" value="Agency Services Consultation & Quote Inquiry">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-700">আপনার নাম (Your Name) *</label>
                            <input type="text" name="name" value="{{ auth()->user()->name ?? '' }}" required 
                                   class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm text-slate-800 focus:bg-white focus:border-pink-500 outline-none transition-all">
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-700">ব্যবসা / প্রতিষ্ঠানের নাম (Business Name)</label>
                            <input type="text" name="company" 
                                   class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm text-slate-800 focus:bg-white focus:border-pink-500 outline-none transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-700">ফোন / হোয়াটসঅ্যাপ নম্বর (Phone/WhatsApp) *</label>
                            <input type="text" name="phone" value="{{ auth()->user()->phone ?? '' }}" required 
                                   class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm text-slate-800 focus:bg-white focus:border-pink-500 outline-none transition-all">
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-700">ইমেইল এড্রেস (Email Address) *</label>
                            <input type="email" name="email" value="{{ auth()->user()->email ?? '' }}" required 
                                   class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm text-slate-800 focus:bg-white focus:border-pink-500 outline-none transition-all">
                        </div>
                    </div>

                    <!-- Selected Service Dropdown -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-700">কাঙ্ক্ষিত সার্ভিস নির্বাচন করুন (Select Service) *</label>
                        <select name="service" x-model="selectedService" class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-800 focus:bg-white focus:border-pink-500 outline-none transition-all">
                            <option value="লোগো ও ব্র্যান্ড আইডেন্টিটি (Logo Design & Brand Identity)">১. লোগো ও ব্র্যান্ড আইডেন্টিটি ডিজাইন (Logo Design & Brand Identity)</option>
                            <option value="গ্রাফিক ও UI/UX ডিজাইন (Graphic & UI/UX Design)">২. গ্রাফিক ডিজাইন ও UI/UX ইন্টারফেস (Graphic Design & UI/UX Design)</option>
                            <option value="ডিজিটাল মার্কেটিং ও অ্যাডস (Digital Marketing & Performance Ads)">৩. ডিজিটাল মার্কেটিং ও মেটা/গুগল অ্যাডস (Digital Marketing & Performance Ads)</option>
                            <option value="ভিডিও এডিটিং ও মোশন (Video Editing & Motion Graphics)">৪. কমার্শিয়াল ভিডিও এডিটিং ও মোশন (Commercial Video & Motion)</option>
                            <option value="ভয়েস ওভার ও অডিও (Voice Over & Audio Production)">৫. প্রফেশনাল ভয়েস ওভার ও অডিও প্রোডাকশন (Voice Over & Audio Production)</option>
                            <option value="ক্লায়েন্ট ইংলিশ ও কনটেন্ট (Client English & Business Content)">৬. ক্লায়েন্ট ইংলিশ ও বিজনেস কনটেন্ট রাইটিং (Client English & Content Solutions)</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-700">প্রজেক্টের প্রয়োজনীয়তা ও বিস্তারিত বিবরণ (Project Details) *</label>
                        <textarea name="message" rows="4" required 
                                  class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm text-slate-800 focus:bg-white focus:border-pink-500 outline-none transition-all"></textarea>
                    </div>

                    <button type="submit" class="w-full py-4 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-black text-sm shadow-xl shadow-pink-500/30 hover:scale-[1.01] transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        <span>Submit Service Inquiry (ইনকোয়ারি জমা দিন)</span>
                    </button>
                </form>

                <div class="text-center text-xs text-slate-400 font-medium pt-2 flex items-center justify-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <span>আপনার তথ্যের পূর্ণ গোপনীয়তা বজায় রাখা হবে • দ্রুত রেসপন্সের জন্য সরাসরি অর্ডার পেজে ক্লিক করুন: <a href="{{ $consultationCtaUrl }}" class="text-pink-600 font-bold hover:underline">{{ $consultationCtaText }}</a></span>
                </div>

            </div>

        </div>
    </section>
    @endif

    <!-- 5. Subscribe Our Newsletter -->
    @php $newsletterEnabled = \App\Models\SiteSetting::get('services_newsletter_enabled', '1') !== '0'; @endphp
    @if($newsletterEnabled || $isBuilderAdmin)
    <section data-section-id="services_newsletter" data-section-name="5. Subscribe Newsletter" data-section-key="services_newsletter_enabled" class="py-16 md:py-20 bg-white {{ !$newsletterEnabled ? 'cms-hidden' : '' }}">
        <div class="max-w-[1100px] mx-auto px-4 sm:px-6 lg:px-8">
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
                    Stay updated with agency offers, tech insights, and digital growth tips.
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

</div>
@endsection
