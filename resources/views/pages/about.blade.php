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
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6 max-w-4xl mx-auto pt-4">
            <div class="p-6 bg-slate-50/80 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
                <p class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-950 font-mono" data-cms-text="about_stat_1_number">{{ \App\Models\SiteSetting::get('about_stat_1_number', '2400+') }}</p>
                <p class="text-xs text-slate-500 font-bold mt-1" data-cms-text="about_stat_1_label">{{ \App\Models\SiteSetting::get('about_stat_1_label', 'Students Trained') }}</p>
            </div>
            <div class="p-6 bg-slate-50/80 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
                <p class="font-heading font-extrabold text-3xl sm:text-4xl text-pink-600 font-mono" data-cms-text="about_stat_2_number">{{ \App\Models\SiteSetting::get('about_stat_2_number', '98%') }}</p>
                <p class="text-xs text-slate-500 font-bold mt-1" data-cms-text="about_stat_2_label">{{ \App\Models\SiteSetting::get('about_stat_2_label', 'Placement Success') }}</p>
            </div>
            <div class="p-6 bg-slate-50/80 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
                <p class="font-heading font-extrabold text-3xl sm:text-4xl text-amber-500 font-mono" data-cms-text="about_stat_3_number">{{ \App\Models\SiteSetting::get('about_stat_3_number', '2400+') }}</p>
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

<!-- 6. "Subscribe Our Newsletter" (Golden Card matching whole site) -->
@php $newsletterEnabled = \App\Models\SiteSetting::get('about_newsletter_enabled', '1') !== '0'; @endphp
@if($newsletterEnabled || $isBuilderAdmin)
<section data-section-id="about_newsletter" data-section-name="6. Subscribe Newsletter" data-section-key="about_newsletter_enabled" class="py-16 md:py-20 bg-white {{ !$newsletterEnabled ? 'cms-hidden' : '' }}">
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
