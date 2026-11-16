@extends('layouts.app')

@section('title', 'About Us — Morning-IT Training Institute & Digital Services Firm (Chapainawabganj)')
@section('meta_description', 'Learn about Morning-IT, the premier IT training institute and digital solutions agency in Chapainawabganj, Bangladesh, bridging the digital skills gap and decentralizing tech employment.')

@section('content')
<!-- 1. Hero Section -->
@php
    $heroEnabled = \App\Models\SiteSetting::get('about_hero_enabled', '1') !== '0';
    $isBuilderAdmin = auth()->check() && (auth()->user()->isAdmin() || in_array(auth()->user()->role, ['admin', 'superadmin'])) && request()->has('editor');
@endphp
@if($heroEnabled || $isBuilderAdmin)
<section data-section-id="about_hero" data-section-name="1. About Us Hero" data-section-key="about_hero_enabled" class="relative py-20 md:py-24 overflow-hidden bg-white border-b border-slate-100 {{ (!$heroEnabled && $isBuilderAdmin) ? 'cms-hidden' : '' }}">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
        
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-pink-50 border border-pink-200 text-pink-600 text-xs font-extrabold shadow-sm">
            <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <span data-cms-text="about_hero_badge">{{ \App\Models\SiteSetting::get('about_hero_badge', 'ABOUT MORNING-IT') }}</span>
        </div>

        <h1 class="font-heading font-extrabold text-4xl sm:text-5xl lg:text-[54px] text-slate-950 tracking-tight leading-[1.15] max-w-4xl mx-auto">
            <span data-cms-text="about_hero_title">{{ \App\Models\SiteSetting::get('about_hero_title', 'Empowering Next-Gen Tech Talent in') }}</span> <br class="hidden sm:inline"><span class="text-pink-600" data-cms-text="about_hero_title_highlight">{{ \App\Models\SiteSetting::get('about_hero_title_highlight', 'Chapainawabganj') }}</span>
        </h1>

        <p class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto leading-relaxed" data-cms-text="about_hero_subtitle">
            {{ \App\Models\SiteSetting::get('about_hero_subtitle', 'Morning-IT is a premier IT training institute & digital agency providing hands-on project mentoring, international freelancing training, and digital solutions.') }}
        </p>

        <!-- 4 Impact Counters -->
        @php
            $aboutStat1 = \App\Models\SiteSetting::get('about_stat_1_number', '2,400+');
            $aboutStat3 = \App\Models\SiteSetting::get('about_stat_3_number', '2,400+');
            if (in_array(trim((string) $aboutStat3), ['1850+', '1,850+', '1875+', '1,875+', '2400+'], true)) {
                $aboutStat3 = '2,400+';
            }
        @endphp
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6 max-w-4xl mx-auto pt-4">
            <div class="p-6 bg-slate-50/80 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
                <p class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-950 font-mono" data-cms-text="about_stat_1_number">{{ $aboutStat1 }}</p>
                <p class="text-xs text-slate-500 font-bold mt-1" data-cms-text="about_stat_1_label">{{ \App\Models\SiteSetting::get('about_stat_1_label', 'Students Trained') }}</p>
            </div>
            <div class="p-6 bg-slate-50/80 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
                <p class="font-heading font-extrabold text-3xl sm:text-4xl text-pink-600 font-mono" data-cms-text="about_stat_2_number">{{ \App\Models\SiteSetting::get('about_stat_2_number', '98%') }}</p>
                <p class="text-xs text-slate-500 font-bold mt-1" data-cms-text="about_stat_2_label">{{ \App\Models\SiteSetting::get('about_stat_2_label', 'Placement Success') }}</p>
            </div>
            <div class="p-6 bg-slate-50/80 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
                <p class="font-heading font-extrabold text-3xl sm:text-4xl text-amber-500 font-mono" data-cms-text="about_stat_3_number">{{ $aboutStat3 }}</p>
                <p class="text-xs text-slate-500 font-bold mt-1" data-cms-text="about_stat_3_label">{{ \App\Models\SiteSetting::get('about_stat_3_label', 'Successful Graduates') }}</p>
            </div>
            <div class="p-6 bg-slate-50/80 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
                <p class="font-heading font-extrabold text-3xl sm:text-4xl text-emerald-600 font-mono" data-cms-text="about_stat_4_number">{{ \App\Models\SiteSetting::get('about_stat_4_number', '24/7') }}</p>
                <p class="text-xs text-slate-500 font-bold mt-1" data-cms-text="about_stat_4_label">{{ \App\Models\SiteSetting::get('about_stat_4_label', 'Mentor Support') }}</p>
            </div>
        </div>

    </div>
</section>
@endif

<!-- 2. Mission, Vision & Motto (3 Clean Visual Cards) -->
@php $missionEnabled = \App\Models\SiteSetting::get('about_mission_vision_enabled', '1') !== '0'; @endphp
@if($missionEnabled || $isBuilderAdmin)
<section data-section-id="about_mission" data-section-name="2. Mission, Vision & Motto" data-section-key="about_mission_vision_enabled" class="py-16 md:py-20 bg-[#FAFAFC] border-b border-slate-200/80 {{ !$missionEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
            
            <!-- Mission Card -->
            <div class="p-7 sm:p-8 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-xl hover:border-pink-300 transition-all space-y-4 relative overflow-hidden group">
                <div class="w-12 h-12 rounded-2xl bg-pink-100 text-pink-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138z"/>
                    </svg>
                </div>
                <h3 class="font-heading font-extrabold text-xl text-slate-900 group-hover:text-pink-600 transition-colors">Our Mission</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed" data-cms-text="about_mission">
                    {{ \App\Models\SiteSetting::get('about_mission', 'To bridge the regional digital skills gap and build top-rated freelance talent and IT solutions for growing businesses.') }}
                </p>
            </div>

            <!-- Vision Card -->
            <div class="p-7 sm:p-8 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-xl hover:border-amber-300 transition-all space-y-4 relative overflow-hidden group">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </div>
                <h3 class="font-heading font-extrabold text-xl text-slate-900 group-hover:text-amber-600 transition-colors">Our Vision</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed" data-cms-text="about_vision">
                    {{ \App\Models\SiteSetting::get('about_vision', 'Decentralizing tech employment so students and professionals in Chapainawabganj can earn high incomes from home.') }}
                </p>
            </div>

            <!-- Motto Card -->
            <div class="p-7 sm:p-8 rounded-3xl bg-[#0A1128] text-white shadow-xl hover:shadow-2xl transition-all space-y-4 relative overflow-hidden group">
                <div class="w-12 h-12 rounded-2xl bg-white/10 text-[#FFB800] flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                    </svg>
                </div>
                <h3 class="font-heading font-extrabold text-xl text-white">The Core Motto</h3>
                <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">
                    <strong class="text-[#FFB800] block text-sm font-bold mb-0.5" data-cms-text="about_motto">"{{ \App\Models\SiteSetting::get('about_motto', "IT'S NOT OVER TILL IT'S OVER") }}"</strong>
                    Lifelong mentorship, practical competence, and sustainable financial freedom.
                </p>
            </div>

        </div>

    </div>
</section>
@endif

<!-- 3. Physical Lab & Campus Showcase -->
@php $campusEnabled = \App\Models\SiteSetting::get('about_campus_enabled', '1') !== '0'; @endphp
@if($campusEnabled || $isBuilderAdmin)
<section data-section-id="about_campus" data-section-name="3. Campus Lab & Facilities" data-section-key="about_campus_enabled" class="py-16 md:py-20 bg-white border-b border-slate-200/80 {{ !$campusEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            
            <!-- Left Authentic Lab Photo -->
            @php
                $campusImg = \App\Models\SiteSetting::get('about_campus_image', '/images/offline-class.jpg');
                $campusImgUrl = str_starts_with($campusImg, 'http') ? $campusImg : asset(ltrim($campusImg, '/'));
            @endphp
            <div class="lg:col-span-5 relative rounded-3xl overflow-hidden shadow-2xl border border-slate-200 group">
                <img src="{{ $campusImgUrl }}" alt="Morning-IT Computer Training Lab in Chapainawabganj" data-cms-image="about_campus_image" class="w-full h-[300px] sm:h-[360px] object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute top-4 left-4">
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-pink-600 text-white shadow-md" data-cms-text="about_campus_badge">
                        {{ \App\Models\SiteSetting::get('about_campus_badge', 'CAMPUS LAB FACILITY') }}
                    </span>
                </div>
            </div>

            <!-- Right Campus Highlights -->
            <div class="lg:col-span-7 space-y-6">
                <div class="space-y-2">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-pink-600 block" data-cms-text="about_campus_tag">
                        {{ \App\Models\SiteSetting::get('about_campus_tag', 'CAMPUS & INFRASTRUCTURE') }}
                    </span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-slate-950 leading-tight" data-cms-text="about_campus_title">
                        {{ \App\Models\SiteSetting::get('about_campus_title', 'Modern Practical Computer Lab in Chapainawabganj Sadar') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed" data-cms-text="about_campus_desc">
                        {{ \App\Models\SiteSetting::get('about_campus_desc', 'Equipped with high-spec workstations, dual fiber broadband, and dedicated mentor desks for live hands-on practice.') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-pink-100 text-pink-600 flex items-center justify-center shrink-0 font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-xs sm:text-sm text-slate-900" data-cms-text="about_campus_feat_1_title">{{ \App\Models\SiteSetting::get('about_campus_feat_1_title', 'Individual High-Spec PCs') }}</h4>
                            <p class="text-[11px] text-slate-500" data-cms-text="about_campus_feat_1_desc">{{ \App\Models\SiteSetting::get('about_campus_feat_1_desc', 'Dedicated machine per student') }}</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-xs sm:text-sm text-slate-900" data-cms-text="about_campus_feat_2_title">{{ \App\Models\SiteSetting::get('about_campus_feat_2_title', '24/7 Power & Dual Fiber') }}</h4>
                            <p class="text-[11px] text-slate-500" data-cms-text="about_campus_feat_2_desc">{{ \App\Models\SiteSetting::get('about_campus_feat_2_desc', 'Zero interruption in classes') }}</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0 font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-xs sm:text-sm text-slate-900" data-cms-text="about_campus_feat_3_title">{{ \App\Models\SiteSetting::get('about_campus_feat_3_title', '1-on-1 Mentor Desk') }}</h4>
                            <p class="text-[11px] text-slate-500" data-cms-text="about_campus_feat_3_desc">{{ \App\Models\SiteSetting::get('about_campus_feat_3_desc', 'Live offline problem-solving') }}</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-xs sm:text-sm text-slate-900" data-cms-text="about_campus_feat_4_title">{{ \App\Models\SiteSetting::get('about_campus_feat_4_title', 'Live Google Meet Hub') }}</h4>
                            <p class="text-[11px] text-slate-500" data-cms-text="about_campus_feat_4_desc">{{ \App\Models\SiteSetting::get('about_campus_feat_4_desc', 'Simultaneous remote sessions') }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>
@endif

<!-- 4. Why Morning-IT? (Visual, Concise 4 Pillars — NO Walls of Text) -->
@php $pillarsEnabled = \App\Models\SiteSetting::get('about_pillars_enabled', '1') !== '0'; @endphp
@if($pillarsEnabled || $isBuilderAdmin)
<section data-section-id="about_pillars" data-section-name="4. 4 Core Pillars" data-section-key="about_pillars_enabled" class="py-16 md:py-20 bg-[#FAFAFC] border-b border-slate-200/80 {{ !$pillarsEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-[11px] font-extrabold uppercase tracking-wider text-pink-600 block">
                WHY CHOOSE US
            </span>
            <h2 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-slate-950">
                What Makes Morning-IT Different?
            </h2>
            <p class="text-xs sm:text-sm text-slate-500">
                Our proven framework for transforming beginners into high-earning professionals.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Pillar 1: Hands-on Projects -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-xl hover:border-pink-300 transition-all space-y-3 relative overflow-hidden group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-pink-600 to-rose-500 text-white flex items-center justify-center shadow-md shadow-pink-500/20 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                    </svg>
                </div>
                <h3 class="font-heading font-extrabold text-base text-slate-900 group-hover:text-pink-600 transition-colors">
                    100% Practical Projects
                </h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Build real websites, brand guides, and live ad campaigns for your portfolio before graduating.
                </p>
            </div>

            <!-- Pillar 2: Marketplace Onboarding -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-xl hover:border-blue-300 transition-all space-y-3 relative overflow-hidden group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-600 to-cyan-500 text-white flex items-center justify-center shadow-md shadow-blue-500/20 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                    </svg>
                </div>
                <h3 class="font-heading font-extrabold text-base text-slate-900 group-hover:text-blue-600 transition-colors">
                    Global Marketplace
                </h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Step-by-step training on Upwork proposals, Fiverr gig ranking, and international client communication.
                </p>
            </div>

            <!-- Pillar 3: Agency Internships -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-xl hover:border-emerald-300 transition-all space-y-3 relative overflow-hidden group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white flex items-center justify-center shadow-md shadow-emerald-500/20 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="font-heading font-extrabold text-base text-slate-900 group-hover:text-emerald-600 transition-colors">
                    Live Agency Projects
                </h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Top performers get internship opportunities to work directly with Morning-IT’s commercial digital agency.
                </p>
            </div>

            <!-- Pillar 4: Lifetime Support -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-xl hover:border-purple-300 transition-all space-y-3 relative overflow-hidden group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-purple-600 to-violet-500 text-white flex items-center justify-center shadow-md shadow-purple-500/20 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h3 class="font-heading font-extrabold text-base text-slate-900 group-hover:text-purple-600 transition-colors">
                    Lifelong Mentorship
                </h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Free offline lab access, order troubleshooting, and active community mentorship even after course completion.
                </p>
            </div>

        </div>

    </div>
</section>
@endif

<!-- 5. Executive Leadership Statement (Clean & Compact) -->
@php $directorEnabled = \App\Models\SiteSetting::get('about_director_enabled', '1') !== '0'; @endphp
@if($directorEnabled || $isBuilderAdmin)
<section data-section-id="about_director" data-section-name="5. Founder & Director Statement" data-section-key="about_director_enabled" class="py-16 md:py-20 bg-white border-b border-slate-200/80 {{ !$directorEnabled ? 'cms-hidden' : '' }}">
    <div class="max-w-[1100px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="p-8 sm:p-10 rounded-3xl bg-slate-50 border-2 border-slate-200/90 flex flex-col sm:flex-row items-center gap-8 shadow-sm">
            
            <div class="shrink-0 text-center space-y-1">
                <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-[#0A1128] via-[#141E38] to-[#0A1128] text-[#FFB800] border-2 border-pink-500 shadow-lg mx-auto flex items-center justify-center font-heading font-black text-2xl tracking-widest">
                    ZH
                </div>
                <h4 class="font-heading font-black text-base text-slate-950 pt-2">জাকির হোসাইন</h4>
                <p class="text-xs text-[#E11D74] font-extrabold">Founder & Executive Director</p>
                <p class="text-[11px] text-slate-500 font-semibold">Morning-IT</p>
            </div>

            <div class="space-y-3 text-center sm:text-left">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-pink-100 text-pink-700 text-xs font-black">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    <span>FOUNDER'S STATEMENT</span>
                </div>
                <p class="text-sm sm:text-base text-slate-800 font-medium italic leading-relaxed">
                    "আমরা মর্নিং-আইটি প্রতিষ্ঠা করেছি যাতে মেধা কখনো ভৌগোলিক সীমাবদ্ধতার কারণে আটকে না থাকে। চাঁপাইনবাবগঞ্জ সদর ল্যাব ও দূরবর্তী শিক্ষার্থীদের জন্য আধুনিক প্র্যাকটিক্যাল স্কিল ট্রেইনিং এবং লাইভ মার্কেটপ্লেস মেন্টরশিপের মাধ্যমে আমরা আন্তর্জাতিক ফ্রিল্যান্সিং ক্যারিয়ার গড়ে তুলছি।"
                </p>
                <p class="text-xs text-slate-500 font-semibold">
                    — <strong class="text-slate-900">জাকির হোসাইন</strong> (ফাউন্ডার ও এক্সিকিউটিভ ডিরেক্টর, Morning-IT) • <span class="text-pink-600 font-black">It's not over till it's over!</span>
                </p>
            </div>

        </div>
    </div>
</section>
@endif

<!-- 6. Comprehensive FAQ & Knowledge Guide Section (সাধারণ জিজ্ঞাসা ও উত্তর) -->
@php
    $faqEnabled = \App\Models\SiteSetting::get('about_faq_enabled', '1') !== '0';
    $faqs = [
        [
            'id' => 1,
            'num' => '০১',
            'category' => 'general',
            'category_name' => 'পরিচিতি ও সাধারণ',
            'question' => 'MorningIT কী?',
            'answer' => 'MorningIT একটি আইটি ট্রেনিং ও ডিজিটাল সার্ভিস প্রদানের বিশ্বস্ত প্রতিষ্ঠান, যেখানে বিভিন্ন বিষয়ে বা সেক্টরে দক্ষতা উন্নয়নের মাধ্যমে ফ্রিল্যান্সিং এবং চাকুরীর জন্য উপযুক্ত করে গড়েতোলা হয়, সেইসাথে ওয়েব ডেভেলপমেন্ট, অ্যাপ ডেভেলপমেন্ট, ডিজিটাল মার্কেটিং এবং গ্রাফিক্স ডিজাইন, লোকাল ও ইন্টারন্যাশনাল ব্র্যান্ডিং, ভিডিও এডিটিং, যেকোন প্রচারনার জন্য অডিও বা ভয়েস রেকর্ডিং এর মত প্রায় সকল ডিজিটাল সেবা প্রদান করা হয়।',
            'note' => null,
        ],
        [
            'id' => 2,
            'num' => '০২',
            'category' => 'services',
            'category_name' => 'ডিজিটাল সেবা',
            'question' => 'MorningIT কী কী সেবা প্রদান করে?',
            'answer' => 'আমরা গ্রাফিক ডিজাইন, ওয়েবসাইট ডিজাইন ও ডেভেলপমেন্ট, মোবাইল অ্যাপ ডেভেলপমেন্ট, ডিজিটাল মার্কেটিং, SEO, সোশ্যাল মিডিয়া ম্যানেজমেন্ট, ভিডিও এডিটিং এবং আইটি প্রশিক্ষণ সেবা প্রদান করি।',
            'note' => null,
        ],
        [
            'id' => 3,
            'num' => '০৩',
            'category' => 'courses',
            'category_name' => 'কোর্স ও প্রশিক্ষণ',
            'question' => 'MorningIT-এর ট্রেনিং কোর্সগুলো কার জন্য?',
            'answer' => 'আমাদের কোর্সগুলো শিক্ষার্থী, চাকরিপ্রার্থী, চাকুরিজীবী, ফ্রিল্যান্সার, গৃহিনী, অবসর প্রাপ্ত শিক্ষক ও অন্যান্য শ্রেণী পেশার মানুষ, আধা শিক্ষিত বা অল্প শিক্ষিত ব্যক্তি, উদ্যোক্তা এবং ডিজিটাল স্কিল অর্জনে আগ্রহী সকলের জন্য উপযোগী।',
            'note' => null,
        ],
        [
            'id' => 4,
            'num' => '০৪',
            'category' => 'courses',
            'category_name' => 'কোর্স ও প্রশিক্ষণ',
            'question' => 'নতুনরা কি MorningIT-এর কোর্সে ভর্তি হতে পারবে?',
            'answer' => 'হ্যাঁ। আমাদের যে কোন কোর্সই শুরু করার পূর্বে 1st সপ্তাহে প্রত্যেকটা Skill এর উপর রিসার্চকরা, তার অতীত, বর্তমান, ভবিষ্যৎ নিয়ে আলোচনা বা কনসালটেন্সি করানো হয়। যেখানে একজন শিক্ষার্থী জানতে পারে একটা বিষয়ে দক্ষতা অর্জনের পর সেটা দিয়ে কোন কোন মার্কেটপ্লেসে কিভাবে কাজ করতে পারবে, জবের কোন সেক্টরে আবেদন করতে পারবে, ভবিষ্যৎ Ai এর সাথে কম্বিনেশনের মাধ্যমে নিজেকে যোগ্যতার আরও উচ্চ শিখরে নিয়ে যেতে পারবে সকল কিছু।',
            'note' => null,
        ],
        [
            'id' => 5,
            'num' => '০৫',
            'category' => 'courses',
            'category_name' => 'কোর্স ও প্রশিক্ষণ',
            'question' => 'MorningIT-এ কোন কোন আইটি কোর্স বা Skill শেখানো হয়?',
            'answer' => 'গ্রাফিক ডিজাইন, ওয়েব ডিজাইন-ডেভেলপমেন্ট, ডিজিটাল মার্কেটিং, ভিডিও এডিটিং, UI/UX ডিজাইন, ফ্রিল্যান্সিং এবং অন্যান্য প্রযুক্তি-ভিত্তিক কোর্স শেখানো হয়।',
            'note' => null,
        ],
        [
            'id' => 6,
            'num' => '০৬',
            'category' => 'courses',
            'category_name' => 'কোর্স ও প্রশিক্ষণ',
            'question' => 'MorningIT-এর কোর্সগুলো কি অনলাইন?',
            'answer' => 'হ্যাঁ। অনলাইন ক্লাসের মাধ্যমে দেশের যেকোনো স্থান থেকে অংশগ্রহণ করা যায়।',
            'note' => 'তবে অফলাইন ক্লাশেরও ব্যবস্থা আছে।',
        ],
        [
            'id' => 7,
            'num' => '০৭',
            'category' => 'courses',
            'category_name' => 'কোর্স ও প্রশিক্ষণ',
            'question' => 'কোর্স শেষে কি সার্টিফিকেট দেওয়া হয়?',
            'answer' => 'না। কোন শিক্ষা সার্টিফিকেট দেওয়া হয় না, তবে বাস্তব কাজের অভিজ্ঞতার ভিত্তিতে একটা অভিজ্ঞতার সনদ প্রদান করা হয়।',
            'note' => null,
        ],
        [
            'id' => 8,
            'num' => '০৮',
            'category' => 'courses',
            'category_name' => 'কোর্স ও প্রশিক্ষণ',
            'question' => 'MorningIT কি ফ্রিল্যান্সিং শেখায়?',
            'answer' => 'হ্যাঁ। শুধু স্কিল নয়, ফ্রিল্যান্সিং মার্কেটপ্লেসে কাজ পাওয়া, প্রোফাইল তৈরি এবং ক্লায়েন্ট কমিউনিকেশন ও ম্যানেজমেন্ট সম্পর্কেও গাইডলাইন দেওয়ার পাশাপাশি সরাসরি যে কোন সমস্যায় সহযোগিতার ব্যাবস্থা আমরা রেখেছি।',
            'note' => null,
        ],
        [
            'id' => 9,
            'num' => '০৯',
            'category' => 'courses',
            'category_name' => 'কোর্স ও প্রশিক্ষণ',
            'question' => 'MorningIT থেকে শেখার পর কি অনলাইনে আয় করা সম্ভব?',
            'answer' => 'অবশ্যই! সঠিকভাবে স্কিল অর্জন এবং নিয়মিত অনুশীলনের মাধ্যমে সকল শিক্ষার্থীই ফ্রিল্যান্সিং ও রিমোট জবের সুযোগ তৈরি করতে সক্ষম হয়।',
            'note' => null,
        ],
        [
            'id' => 10,
            'num' => '১০',
            'category' => 'courses',
            'category_name' => 'কোর্স ও প্রশিক্ষণ',
            'question' => 'MorningIT-এর প্রশিক্ষকদের অভিজ্ঞতা কেমন?',
            'answer' => 'আমাদের প্রশিক্ষকরা বাস্তব প্রজেক্টে কাজের সাথে সরাসরি যুক্ত এবং দীর্ঘ অভিজ্ঞতা সম্পন্ন এবং ইন্ডাস্ট্রি-রিলেটেড জ্ঞানসম্পন্ন।',
            'note' => null,
        ],
        [
            'id' => 11,
            'num' => '১১',
            'category' => 'services',
            'category_name' => 'ডিজিটাল সেবা',
            'question' => 'MorningIT কী ধরনের ওয়েবসাইট বা অ্যাপ্লিকেশন তৈরি করে?',
            'answer' => 'ব্যবসায়িক ওয়েবসাইট, ই-কমার্স ওয়েবসাইট, হসপিটাল ম্যানেজমেন্ট, পোর্টফোলিও ওয়েবসাইট, নিউজ পোর্টাল, শিক্ষা প্রতিষ্ঠানভিত্তিক ওয়েবসাইট এবং কাস্টম ওয়েব অ্যাপ্লিকেশন তৈরি করা হয়।',
            'note' => null,
        ],
        [
            'id' => 12,
            'num' => '১২',
            'category' => 'services',
            'category_name' => 'ডিজিটাল সেবা',
            'question' => 'একটি ওয়েবসাইট তৈরি করতে কত সময় লাগে?',
            'answer' => 'প্রজেক্টের ও ব্যবসার জটিলতা এবং আপনার চাহিদা অনুযায়ী সাধারণত কয়েক দিন থেকে কয়েক সপ্তাহ সময় লাগতে পারে।',
            'note' => null,
        ],
        [
            'id' => 13,
            'num' => '১৩',
            'category' => 'services',
            'category_name' => 'ডিজিটাল সেবা',
            'question' => 'MorningIT কি ডোমেইন ও হোস্টিং সাপোর্ট দেয়?',
            'answer' => 'হ্যাঁ। প্রয়োজনে ডোমেইন, হোস্টিং এবং ওয়েবসাইট সেটআপ সংক্রান্ত সহায়তা প্রদান করা হয়।',
            'note' => 'ডোমেইন বা হোস্টিং বিক্রি করে না, শুধু সেটআপ করতে সহায়তা করে।',
        ],
        [
            'id' => 14,
            'num' => '১৪',
            'category' => 'services',
            'category_name' => 'ডিজিটাল সেবা',
            'question' => 'MorningIT কি মোবাইল অ্যাপ ডেভেলপমেন্ট করে?',
            'answer' => 'হ্যাঁ। Android ও iOS প্ল্যাটফর্মের জন্য কাস্টম মোবাইল অ্যাপ ডেভেলপমেন্ট সেবা প্রদান করা হয়।',
            'note' => null,
        ],
        [
            'id' => 15,
            'num' => '১৫',
            'category' => 'services',
            'category_name' => 'ডিজিটাল সেবা',
            'question' => 'অ্যাপ ডেভেলপমেন্টের আগে কীভাবে পরামর্শ নিতে পারি?',
            'answer' => 'আপনার প্রজেক্টের ধারণা আমাদের সাথে সরাসরি অফিসে এসে বা অনলাইনে গ্রুপ কলে এক্সপার্টদের সাথে শেয়ার করলে আমরা প্রয়োজনীয় ফিচার, বাজেট এবং সময়সীমা সম্পর্কে পরামর্শ দিতে পারি।',
            'note' => null,
        ],
        [
            'id' => 16,
            'num' => '১৬',
            'category' => 'marketing',
            'category_name' => 'মার্কেটিং ও এসইও',
            'question' => 'MorningIT কি ডিজিটাল মার্কেটিং সেবা দেয়?',
            'answer' => 'হ্যাঁ। Facebook Marketing, Google Ads, SEO, GEO, Content Marketing এবং Social Media Management সেবা প্রদান করা হয়।',
            'note' => null,
        ],
        [
            'id' => 17,
            'num' => '১৭',
            'category' => 'marketing',
            'category_name' => 'মার্কেটিং ও এসইও',
            'question' => 'SEO কী এবং এটি কেন গুরুত্বপূর্ণ?',
            'answer' => 'SEO (Search Engine Optimization) একটি প্রক্রিয়া যা আপনার ওয়েবসাইটকে Google ও অন্যান্য সার্চ ইঞ্জিনে ভালো অবস্থানে আনতে সহায়তা করে।',
            'note' => null,
        ],
        [
            'id' => 18,
            'num' => '১৮',
            'category' => 'marketing',
            'category_name' => 'মার্কেটিং ও এসইও',
            'question' => 'MorningIT কি ছোট ব্যবসার জন্য ডিজিটাল সলিউশন দেয়?',
            'answer' => 'হ্যাঁ। স্টার্টআপ, SME এবং স্থানীয় ব্যবসার জন্য কাস্টমাইজড ডিজিটাল সলিউশন প্রদান করা হয়।',
            'note' => null,
        ],
        [
            'id' => 19,
            'num' => '১৯',
            'category' => 'general',
            'category_name' => 'পরিচিতি ও সাধারণ',
            'question' => 'MorningIT-এর সাথে কাজ শুরু করতে কী করতে হবে?',
            'answer' => 'ওয়েবসাইটের যোগাযোগ ফর্ম পূরণ করুন অথবা সরাসরি আমাদের সাথে যোগাযোগ করে আপনার প্রয়োজনীয়তা জানাতে পারেন।',
            'note' => null,
        ],
        [
            'id' => 20,
            'num' => '২০',
            'category' => 'general',
            'category_name' => 'পরিচিতি ও সাধারণ',
            'question' => 'কেন MorningIT বেছে নেব?',
            'answer' => 'অভিজ্ঞ টিম, বাস্তবমুখী প্রশিক্ষণ, সরাসরি ক্লায়েন্টের কাজ চলমান অবস্থায় পাশে বসে বা অনলাইনে দেখে শিখার সুযোগ, মানসম্মত সেবা, ক্লায়েন্ট সাপোর্ট এবং দীর্ঘমেয়াদী ডিজিটাল গ্রোথের প্রতি আমাদের প্রতিশ্রুতিই আমাদের আলাদা করে।',
            'note' => null,
        ],
    ];
@endphp
@if($faqEnabled || $isBuilderAdmin)
<section data-section-id="about_faq" data-section-name="6. FAQ & Knowledge Guide" data-section-key="about_faq_enabled" 
         class="py-12 sm:py-16 md:py-24 bg-gradient-to-b from-[#F8FAFC] via-white to-[#F8FAFC] border-b border-slate-200/80 relative overflow-hidden {{ !$faqEnabled ? 'cms-hidden' : '' }}"
         x-data="{
             activeAccordion: 1,
             selectedCategory: 'all',
             searchQuery: '',
             toggle(id) {
                 this.activeAccordion = this.activeAccordion === id ? null : id;
             },
             matches(item) {
                 const catMatch = this.selectedCategory === 'all' || item.category === this.selectedCategory;
                 if (!catMatch) return false;
                 if (!this.searchQuery.trim()) return true;
                 const q = this.searchQuery.toLowerCase();
                 return item.question.toLowerCase().includes(q) || item.answer.toLowerCase().includes(q) || (item.note && item.note.toLowerCase().includes(q));
             }
         }">
    
    <!-- Decorative Ambient Glow Background -->
    <div class="absolute top-1/4 -left-48 w-72 sm:w-96 h-72 sm:h-96 bg-pink-500/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 -right-48 w-72 sm:w-96 h-72 sm:h-96 bg-amber-500/5 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-[1360px] mx-auto px-3.5 sm:px-6 lg:px-8 relative space-y-8 sm:space-y-12">
        
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto space-y-3 sm:space-y-4">
            <div class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-1 sm:py-1.5 rounded-full bg-pink-50 border border-pink-200 text-pink-600 text-[11px] sm:text-xs font-extrabold shadow-sm">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-pink-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="tracking-wide">সাধারণ জিজ্ঞাসা ও উত্তর • FAQs</span>
            </div>

            <h2 class="font-heading font-extrabold text-2xl sm:text-3xl md:text-4xl lg:text-5xl text-slate-950 tracking-tight leading-[1.2]">
                সাধারণ জিজ্ঞাসা ও তার উত্তর <br class="hidden sm:inline">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-600 via-rose-500 to-amber-500">কাস্টমার ও শিক্ষার্থীদের জন্য পূর্ণাঙ্গ গাইড</span>
            </h2>

            <p class="text-xs sm:text-sm md:text-base text-slate-600 leading-relaxed max-w-2xl mx-auto px-2 sm:px-0">
                কাস্টমার ও শিক্ষার্থীদের সাধারণ জিজ্ঞাসা, সেবা, কোর্স ও প্রয়োজনীয় তথ্যের সহজ উত্তর জানুন। আপনার গুরুত্বপূর্ণ প্রশ্নের সমাধান ও বিস্তারিত তথ্য এক জায়গায়।
            </p>

            <!-- Search & Interactive Filter Bar -->
            <div class="pt-1 sm:pt-2 max-w-xl mx-auto px-1 sm:px-0">
                <div class="relative flex items-center">
                    <div class="absolute inset-y-0 left-0 pl-3.5 sm:pl-4 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" 
                           x-model="searchQuery" 
                           placeholder="যেকোনো প্রশ্ন বা তথ্যের কি-ওয়ার্ড দিয়ে খুঁজুন..." 
                           class="w-full pl-9 sm:pl-11 pr-9 sm:pr-10 py-2.5 sm:py-3.5 bg-white rounded-xl sm:rounded-2xl border border-slate-200/90 shadow-sm focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-slate-800 text-xs sm:text-sm placeholder-slate-400 transition-all outline-none">
                    <button x-show="searchQuery" 
                            x-cloak 
                            @click="searchQuery = ''" 
                            class="absolute inset-y-0 right-0 pr-3 sm:pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <!-- Category Filter Tabs (Swipeable on Mobile, Centered on Desktop) -->
            <div class="w-full overflow-x-auto py-1.5 px-1 -mx-3.5 sm:mx-0 sm:px-0" style="scrollbar-width: none; -ms-overflow-style: none;">
                <div class="flex items-center sm:justify-center gap-1.5 sm:gap-2 min-w-max px-3 sm:px-0">
                    <button @click="selectedCategory = 'all'" 
                            :class="selectedCategory === 'all' ? 'bg-[#0A1128] text-white shadow-md shadow-slate-950/20 font-bold' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200 font-semibold'"
                            class="px-3 sm:px-4 py-1.5 sm:py-2 rounded-xl text-[11px] sm:text-xs transition-all shrink-0 flex items-center gap-1.5">
                        <span>🌟 সবগুলো (২০)</span>
                    </button>
                    <button @click="selectedCategory = 'courses'" 
                            :class="selectedCategory === 'courses' ? 'bg-pink-600 text-white shadow-md shadow-pink-600/20 font-bold' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200 font-semibold'"
                            class="px-3 sm:px-4 py-1.5 sm:py-2 rounded-xl text-[11px] sm:text-xs transition-all shrink-0 flex items-center gap-1.5">
                        <span>🎓 কোর্স ও প্রশিক্ষণ</span>
                    </button>
                    <button @click="selectedCategory = 'services'" 
                            :class="selectedCategory === 'services' ? 'bg-pink-600 text-white shadow-md shadow-pink-600/20 font-bold' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200 font-semibold'"
                            class="px-3 sm:px-4 py-1.5 sm:py-2 rounded-xl text-[11px] sm:text-xs transition-all shrink-0 flex items-center gap-1.5">
                        <span>💻 ডিজিটাল সেবা ও ডেভ</span>
                    </button>
                    <button @click="selectedCategory = 'marketing'" 
                            :class="selectedCategory === 'marketing' ? 'bg-pink-600 text-white shadow-md shadow-pink-600/20 font-bold' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200 font-semibold'"
                            class="px-3 sm:px-4 py-1.5 sm:py-2 rounded-xl text-[11px] sm:text-xs transition-all shrink-0 flex items-center gap-1.5">
                        <span>📈 মার্কেটিং ও এসইও</span>
                    </button>
                    <button @click="selectedCategory = 'general'" 
                            :class="selectedCategory === 'general' ? 'bg-pink-600 text-white shadow-md shadow-pink-600/20 font-bold' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200 font-semibold'"
                            class="px-3 sm:px-4 py-1.5 sm:py-2 rounded-xl text-[11px] sm:text-xs transition-all shrink-0 flex items-center gap-1.5">
                        <span>🏢 MorningIT পরিচিতি</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- FAQ Accordion Grid (1 Column on Mobile, 2 Columns on Desktop) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3.5 sm:gap-5 items-start">
            
            @foreach($faqs as $item)
            <div x-show="matches({{ json_encode($item) }})" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 transform scale-98"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 class="rounded-2xl sm:rounded-3xl border transition-all duration-200 overflow-hidden group"
                 :class="activeAccordion === {{ $item['id'] }} ? 'bg-white border-pink-300 ring-2 ring-pink-500/10 shadow-lg shadow-pink-500/5' : 'bg-white/95 hover:bg-white border-slate-200/90 hover:border-pink-200 shadow-sm hover:shadow-md'">
                
                <!-- Question Toggle Button -->
                <button @click="toggle({{ $item['id'] }})" 
                        type="button"
                        class="w-full p-4 sm:p-5 lg:p-6 text-left flex items-start justify-between gap-3 sm:gap-4 focus:outline-none transition-colors">
                    
                    <div class="flex items-start gap-3 sm:gap-4 flex-1 min-w-0">
                        <!-- Number & Category Badge -->
                        <div class="shrink-0 flex flex-col items-center pt-0.5">
                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg sm:rounded-xl font-mono text-[11px] sm:text-xs font-black flex items-center justify-center transition-colors shrink-0"
                                  :class="activeAccordion === {{ $item['id'] }} ? 'bg-pink-600 text-white shadow-md shadow-pink-500/30' : 'bg-slate-100 text-slate-600 group-hover:bg-pink-50 group-hover:text-pink-600'">
                                {{ $item['num'] }}
                            </span>
                        </div>

                        <!-- Question Text & Category Tag -->
                        <div class="space-y-1 sm:space-y-1.5 pt-0.5 flex-1 min-w-0">
                            <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap">
                                <span class="px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold uppercase tracking-wider shrink-0"
                                      :class="{
                                          'bg-pink-100 text-pink-700': '{{ $item['category'] }}' === 'courses',
                                          'bg-blue-100 text-blue-700': '{{ $item['category'] }}' === 'services',
                                          'bg-emerald-100 text-emerald-700': '{{ $item['category'] }}' === 'marketing',
                                          'bg-amber-100 text-amber-800': '{{ $item['category'] }}' === 'general'
                                      }">
                                    {{ $item['category_name'] }}
                                </span>
                            </div>

                            <h3 class="font-heading font-extrabold text-sm sm:text-base lg:text-[17px] text-slate-900 group-hover:text-pink-600 transition-colors leading-snug break-words">
                                {{ $item['question'] }}
                            </h3>
                        </div>
                    </div>

                    <!-- Animated Accordion Indicator Icon -->
                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg sm:rounded-xl flex items-center justify-center shrink-0 transition-transform duration-300 mt-0.5"
                         :class="activeAccordion === {{ $item['id'] }} ? 'rotate-180 bg-pink-100 text-pink-600' : 'bg-slate-100 text-slate-400 group-hover:text-slate-600'">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </button>

                <!-- Collapsible Answer Panel -->
                <div x-show="activeAccordion === {{ $item['id'] }}" 
                     x-cloak
                     x-transition:enter="transition-all ease-out duration-250"
                     x-transition:enter-start="opacity-0 max-h-0"
                     x-transition:enter-end="opacity-100 max-h-[800px]"
                     x-transition:leave="transition-all ease-in duration-200"
                     x-transition:leave-start="opacity-100 max-h-[800px]"
                     x-transition:leave-end="opacity-0 max-h-0"
                     class="px-4 sm:px-5 lg:px-6 pb-4 sm:pb-5 lg:pb-6 pt-1 text-slate-600 border-t border-slate-100/90 space-y-3">
                    
                    <p class="text-xs sm:text-sm md:text-base leading-relaxed text-slate-700">
                        {{ $item['answer'] }}
                    </p>

                    @if(!empty($item['note']))
                    <div class="flex items-start sm:items-center gap-2 p-2.5 sm:p-3 rounded-xl sm:rounded-2xl bg-amber-50/90 border border-amber-200 text-amber-900 text-[11px] sm:text-xs md:text-sm font-semibold">
                        <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5 sm:mt-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="leading-relaxed">{{ $item['note'] }}</span>
                    </div>
                    @endif
                </div>

            </div>
            @endforeach

        </div>

        <!-- Need Help / Questions Not Answered Bottom Card (Fully Mobile Optimized) -->
        <div class="p-5 sm:p-8 md:p-10 rounded-2xl sm:rounded-3xl bg-gradient-to-br from-[#0A1128] via-[#141E38] to-[#0A1128] text-white shadow-2xl relative overflow-hidden flex flex-col md:flex-row items-stretch md:items-center justify-between gap-5 sm:gap-6 border border-slate-800">
            <div class="space-y-2 text-center md:text-left">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-pink-500/20 text-pink-300 text-[11px] sm:text-xs font-black">
                    <span class="w-2 h-2 rounded-full bg-pink-500 animate-ping"></span>
                    <span>২৪/৭ সরাসরি পরামর্শ ও সহযোগিতা</span>
                </span>
                <h3 class="font-heading font-black text-xl sm:text-2xl md:text-3xl text-white">
                    আপনার নির্দিষ্ট প্রশ্নের উত্তর পাননি?
                </h3>
                <p class="text-xs sm:text-sm text-slate-300 max-w-xl leading-relaxed mx-auto md:mx-0">
                    আমাদের ক্যারিয়ার কাউন্সেলর ও এক্সপার্ট ডেভেলপমেন্ট টিম যেকোনো কোর্স সিলেবাস ও ক্লায়েন্ট সার্ভিসের বিস্তারিত জানাতে সার্বক্ষণিক প্রস্তুত।
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3 shrink-0">
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\SiteSetting::get('site_whatsapp', '8801707240307')) }}" 
                   target="_blank"
                   class="w-full sm:w-auto px-4 sm:px-5 py-3 rounded-xl sm:rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs shadow-lg shadow-emerald-600/30 hover:scale-[1.02] sm:hover:scale-105 transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.275.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/></svg>
                    <span>হোয়াটসঅ্যাপে চ্যাট</span>
                </a>
                
                <a href="tel:{{ \App\Models\SiteSetting::get('site_phone', '+880 1707-240307') }}" 
                   class="w-full sm:w-auto px-4 sm:px-5 py-3 rounded-xl sm:rounded-2xl bg-white hover:bg-slate-100 text-slate-950 font-extrabold text-xs shadow-lg hover:scale-[1.02] sm:hover:scale-105 transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-pink-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>সরাসরি কল করুন</span>
                </a>

                <a href="{{ route('contact') }}" 
                   class="w-full sm:w-auto px-4 sm:px-5 py-3 rounded-xl sm:rounded-2xl bg-white/10 hover:bg-white/20 text-white font-extrabold text-xs border border-white/20 transition-all flex items-center justify-center gap-1.5">
                    <span>যোগাযোগ ফর্ম</span>
                    <span>→</span>
                </a>
            </div>
        </div>

    </div>
</section>
@endif

<!-- 7. "Subscribe Our Newsletter" (Golden Card matching whole site) -->
@php $newsletterEnabled = \App\Models\SiteSetting::get('about_newsletter_enabled', '1') !== '0'; @endphp
@if($newsletterEnabled || $isBuilderAdmin)
<section data-section-id="about_newsletter" data-section-name="7. Subscribe Newsletter" data-section-key="about_newsletter_enabled" class="py-16 md:py-20 bg-white {{ !$newsletterEnabled ? 'cms-hidden' : '' }}">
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
                        <svg x-show="loading" class="w-3.5 h-3.5 animate-spin text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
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
