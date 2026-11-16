@extends('layouts.app')

@section('title', 'All In One Freelancing Course (২১,০০০ টাকা) — Morning-IT')
@section('meta_description', 'মর্নিং-আইটি অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স: লোগো ডিজাইন, গ্রাফিক্স ডিজাইন, ডিজিটাল মার্কেটিং, ভিডিও এডিটিং, ভয়েস ওভার ও ক্লায়েন্ট কমিউনিকেশনের জন্য বেসিক ইংলিশের সম্পূর্ণ প্র্যাকটিক্যাল কোর্স।')

@section('content')
<div class="space-y-16 pb-28" x-data="{ showAdmissionModal: false, openModule: 1 }" x-init="@if(session('success') || session('error')) showAdmissionModal = true @endif">

    <!-- 1. HERO MASTER BANNER FOR THE ALL-IN-ONE COURSE -->
    <section class="relative pt-12 pb-20 md:pt-16 md:pb-28 overflow-hidden bg-gradient-to-br from-[#0A1128] via-[#141E38] to-[#0A1128] text-white">
        <!-- Ambient Glowing Background Orbs -->
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-pink-600/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-amber-500/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left Hero Details (7 Cols) -->
                <div class="lg:col-span-7 space-y-6 text-left">
                    
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-pink-500/20 border border-pink-500/40 text-pink-300 text-xs font-black uppercase tracking-wider shadow-lg">
                        <svg class="w-3.5 h-3.5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span>ফ্ল্যাগশিপ অল-ইন-ওয়ান মাস্টারকোর্স • সরাসরি ভর্তি চলছে</span>
                    </div>

                    <h1 class="font-heading font-black text-3xl sm:text-5xl lg:text-[52px] text-white leading-[1.15] tracking-tight">
                        All In One Freelancing Course <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-400 via-rose-300 to-amber-300">
                            (অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স)
                        </span>
                    </h1>

                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-2xl font-normal">
                        লোগো ডিজাইন, গ্রাফিক্স ডিজাইন, ডিজিটাল মার্কেটিং, কমার্শিয়াল ভিডিও এডিটিং, প্রফেশনাল ভয়েস ওভার এবং ক্লায়েন্ট কমিউনিকেশনের জন্য বেসিক ও স্পোকেন ইংলিশ—সবকিছু একটি সম্পূর্ণ কমপ্লিট মাস্টারকোর্সে।
                    </p>

                    <!-- Key Highlighting Tags -->
                    <div class="flex flex-wrap gap-2.5 pt-1">
                        <span class="px-3.5 py-1.5 rounded-xl bg-white/10 border border-white/15 text-xs font-bold text-slate-200 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                            <span>লোগো ও ব্র্যান্ডিং</span>
                        </span>
                        <span class="px-3.5 py-1.5 rounded-xl bg-white/10 border border-white/15 text-xs font-bold text-slate-200 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>গ্রাফিক ও UI/UX</span>
                        </span>
                        <span class="px-3.5 py-1.5 rounded-xl bg-white/10 border border-white/15 text-xs font-bold text-slate-200 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            <span>ডিজিটাল মার্কেটিং</span>
                        </span>
                        <span class="px-3.5 py-1.5 rounded-xl bg-white/10 border border-white/15 text-xs font-bold text-slate-200 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <span>ভিডিও এডিটিং</span>
                        </span>
                        <span class="px-3.5 py-1.5 rounded-xl bg-white/10 border border-white/15 text-xs font-bold text-slate-200 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                            <span>ভয়েস ওভার</span>
                        </span>
                        <span class="px-3.5 py-1.5 rounded-xl bg-white/10 border border-white/15 text-xs font-bold text-slate-200 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            <span>বেসিক ইংলিশ</span>
                        </span>
                    </div>

                    <!-- Price & CTA Bar -->
                    <div class="p-6 rounded-3xl bg-white/10 border border-white/15 backdrop-blur-md flex flex-col sm:flex-row sm:items-center justify-between gap-6 shadow-2xl">
                        <div>
                            <span class="text-xs text-slate-300 uppercase tracking-wider font-bold block">সম্পূর্ণ কোর্স ফি (Full Course Fee):</span>
                            <div class="flex items-baseline gap-2 mt-1">
                                <span class="font-heading font-black text-4xl sm:text-5xl text-[#FFB800] tracking-tight">৳ ২১,০০০</span>
                                <span class="text-xs text-slate-300 font-bold">/ ১২ মাস (১ বছর সম্পূর্ণ কোর্স)</span>
                            </div>
                            <span class="text-[11px] text-emerald-400 font-bold flex items-center gap-1 mt-0.5">
                                <svg class="w-3 h-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>ল্যাব এক্সেস ও লাইফলং মেন্টর সাপোর্ট অন্তর্ভুক্ত</span>
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button type="button" @click="showAdmissionModal = true" class="px-8 py-4 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-sm shadow-xl shadow-pink-500/30 transition-all hover:scale-105 cursor-pointer">
                                Pay Now (ভর্তি হন) →
                            </button>
                            <a href="#curriculum" class="px-6 py-4 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs border border-white/20 transition-all">
                                সিলেবাস দেখুন
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Right Visual Course Showcase Card (5 Cols) -->
                <div class="lg:col-span-5">
                    <div class="p-6 sm:p-8 rounded-3xl bg-white text-slate-950 border-2 border-slate-200 shadow-2xl space-y-6 relative overflow-hidden">
                        <div class="absolute top-0 inset-x-0 h-2 bg-gradient-to-r from-pink-500 via-amber-400 to-emerald-500"></div>

                        <div class="p-2 rounded-2xl bg-slate-950 border border-slate-200 shadow-lg">
                            <div class="rounded-xl overflow-hidden aspect-video relative bg-slate-950" x-data="{ mediaError: false }">
                                @php
                                    $courseMediaUrl = \App\Models\SiteSetting::resolvePlayableVideoUrl('scholarship_media_video', '/videos/micro-jobs-promo-video.mp4');
                                    $courseFallbackUrl = asset('videos/micro-jobs-promo-video.mp4');
                                    $courseImg = \App\Models\SiteSetting::get('scholarship_media_image', '/images/micro-jobs-video-poster.jpg');
                                    $coursePosterUrl = file_exists(public_path('images/micro-jobs-video-poster.jpg'))
                                        ? asset('images/micro-jobs-video-poster.jpg')
                                        : asset(ltrim($courseImg, '/'));
                                    $courseMediaType = \App\Models\SiteSetting::get('scholarship_media_type', 'video');
                                @endphp
                                @if($courseMediaType === 'video' && !empty($courseMediaUrl))
                                    <video autoplay loop muted playsinline controls controlsList="nodownload" preload="metadata" x-show="!mediaError"
                                           poster="{{ $coursePosterUrl }}"
                                           src="{{ $courseMediaUrl }}"
                                           x-on:error="if ($el.src !== '{{ $courseFallbackUrl }}') { $el.src = '{{ $courseFallbackUrl }}'; $el.load(); } else { mediaError = true; }"
                                           class="w-full h-full object-cover">
                                        <source src="{{ $courseMediaUrl }}" type="video/mp4">
                                    </video>
                                    <img x-show="mediaError" x-cloak src="{{ asset(ltrim($courseImg, '/')) }}" alt="All In One Freelancing Course" class="w-full h-full object-cover">
                                @else
                                    <img src="{{ asset(ltrim($courseImg, '/')) }}" alt="All In One Freelancing Course" class="w-full h-full object-cover">
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-slate-50 border border-slate-200/80 text-xs font-bold text-slate-700">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-amber-400 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span>4.9 Rating</span>
                            </div>
                            <span class="text-slate-500">২,৪০০+ সফল শিক্ষার্থী</span>
                        </div>

                        <div class="space-y-3">
                            <h3 class="font-heading font-black text-xl text-slate-950">কোর্সের প্রধান বৈশিষ্ট্যসমূহ:</h3>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                                <li class="flex items-center gap-2.5">
                                    <span class="w-5 h-5 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center font-bold text-xs shrink-0">
                                        <svg class="w-3 h-3 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    <span>কোর্সের সর্বমোট সময়কাল: <strong>১২ মাস (১ বছর সম্পূর্ণ মাস্টারকোর্স)</strong></span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <span class="w-5 h-5 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center font-bold text-xs shrink-0">
                                        <svg class="w-3 h-3 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    <span><strong>৬টি মেজর ফ্রিল্যান্সিং স্কিল</strong> একটি কোর্সে কমপ্লিট</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <span class="w-5 h-5 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center font-bold text-xs shrink-0">
                                        <svg class="w-3 h-3 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    <span>চাঁপাইনবাবগঞ্জ সদর ল্যাবে <strong>ফিজিক্যাল কম্পিউটার ও ওয়াইফাই</strong></span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <span class="w-5 h-5 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center font-bold text-xs shrink-0">
                                        <svg class="w-3 h-3 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    <span>দূরবর্তী শিক্ষার্থীদের জন্য <strong>Google Meet লাইভ ক্লাস</strong></span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <span class="w-5 h-5 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center font-bold text-xs shrink-0">
                                        <svg class="w-3 h-3 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    <span>বিদেশি ক্লায়েন্ট কমিউনিকেশন ও <strong>স্পোকেন ইংলিশ ট্রেইনিং</strong></span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <span class="w-5 h-5 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center font-bold text-xs shrink-0">
                                        <svg class="w-3 h-3 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    <span>Upwork ও Fiverr-এ <strong>ডিরেক্ট অর্ডার ও পেমেন্ট সাপোর্ট</strong></span>
                                </li>
                            </ul>
                        </div>

                        <div class="pt-2">
                            <button type="button" @click="showAdmissionModal = true" class="w-full py-4 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-black text-sm text-center block shadow-lg shadow-pink-500/25 transition-all cursor-pointer">
                                Pay Now (ফি ৳ ২১,০০০)
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 2. THE 6 MAJOR SKILL DOMAINS INCLUDED IN THIS COURSE -->
    <section class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center max-w-3xl mx-auto space-y-3">
            <span class="px-4 py-1.5 rounded-full bg-pink-50 text-pink-700 text-xs font-black uppercase tracking-wider border border-pink-200">
                WHAT YOU WILL LEARN (৬-ইন-১ কমপ্লিট স্কিলসেট)
            </span>
            <h2 class="font-heading font-black text-3xl sm:text-4xl text-slate-950">
                এই একটি কোর্সে আপনি যা যা শিখবেন
            </h2>
            <p class="text-xs sm:text-sm text-slate-600">
                আন্তর্জাতিক ফ্রিল্যান্সিং মার্কেটপ্লেসে টিকে থাকতে ও উচ্চ আয়ের ক্যারিয়ার গড়তে প্রয়োজনীয় সব স্কিল এক প্ল্যাটফর্মে সাজানো হয়েছে।
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Skill 1: Logo Design -->
            <div class="p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm hover:shadow-2xl hover:border-pink-400 transition-all space-y-5 relative overflow-hidden group">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-pink-600 to-rose-500 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-pink-500/25 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-heading font-black text-xl text-slate-950">১. লোগো ও ব্র্যান্ড আইডেন্টিটি</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        ভেক্টর লোগো ডিজাইন, কালার সাইকোলজি, টাইপোগ্রাফি, ব্র্যান্ড গাইডলাইন ও স্টাইল গাইড তৈরি।
                    </p>
                </div>
                <ul class="text-xs text-slate-500 space-y-2 pt-2 border-t border-slate-100 font-medium">
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Adobe Illustrator মাস্টারি</span>
                    </li>
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>মিনিমালিস্ট ও মাসকট লোগো</span>
                    </li>
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>ক্লায়েন্ট প্রেজেন্টেশন ও মকআপ</span>
                    </li>
                </ul>
            </div>

            <!-- Skill 2: Graphic & UI/UX -->
            <div class="p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm hover:shadow-2xl hover:border-pink-400 transition-all space-y-5 relative overflow-hidden group">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-purple-600 to-indigo-500 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-purple-500/25 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-heading font-black text-xl text-slate-950">২. গ্রাফিক ও UI/UX ডিজাইন</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        ফটোশপ ও ফিগমা দিয়ে ব্যানার, ফ্লায়ার, সোশ্যাল মিডিয়া পোস্ট, ওয়েব ও মোবাইল অ্যাপ ইন্টারফেস ডিজাইন।
                    </p>
                </div>
                <ul class="text-xs text-slate-500 space-y-2 pt-2 border-t border-slate-100 font-medium">
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Figma & Adobe Photoshop</span>
                    </li>
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>সোশ্যাল মিডিয়া অ্যাড ক্রিয়েটিভ</span>
                    </li>
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>ওয়্যারফ্রেমিং ও হাই-ফিডেলিটি UI</span>
                    </li>
                </ul>
            </div>

            <!-- Skill 3: Digital Marketing -->
            <div class="p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm hover:shadow-2xl hover:border-pink-400 transition-all space-y-5 relative overflow-hidden group">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-blue-600 to-cyan-500 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-blue-500/25 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-heading font-black text-xl text-slate-950">৩. ডিজিটাল মার্কেটিং ও অ্যাডস</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        ফেসবুক ও ইনস্টাগ্রাম (মেটা) অ্যাডস ম্যানেজার, গুগল সার্চ ও ডিসপ্লে অ্যাডস, সেলস ফানেল এবং লিড জেনারেশন।
                    </p>
                </div>
                <ul class="text-xs text-slate-500 space-y-2 pt-2 border-t border-slate-100 font-medium">
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Meta Ads & Pixel ট্র্যাকিং</span>
                    </li>
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Google Ads & YouTube Ads</span>
                    </li>
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>টার্গেটেড রিটার্গেটিং ক্যাম্পেইন</span>
                    </li>
                </ul>
            </div>

            <!-- Skill 4: Video Editing -->
            <div class="p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm hover:shadow-2xl hover:border-pink-400 transition-all space-y-5 relative overflow-hidden group">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-rose-600 to-red-500 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-rose-500/25 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-heading font-black text-xl text-slate-950">৪. কমার্শিয়াল ভিডিও এডিটিং</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        ইউটিউব ভিডিও, টিকটক ও রিলস এডিটিং, কালার গ্রেডিং, সাউন্ড ডিজাইন এবং প্রিমিয়ার প্রো ও ক্যাপকাট মাস্টারি।
                    </p>
                </div>
                <ul class="text-xs text-slate-500 space-y-2 pt-2 border-t border-slate-100 font-medium">
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Adobe Premiere Pro</span>
                    </li>
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>শর্ট-ফর্ম কনটেন্ট (Reels/Shorts)</span>
                    </li>
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>মোশন গ্রাফিক্স ও টাইটেল অ্যানিমেশন</span>
                    </li>
                </ul>
            </div>

            <!-- Skill 5: Voice Over -->
            <div class="p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm hover:shadow-2xl hover:border-pink-400 transition-all space-y-5 relative overflow-hidden group">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-amber-600 to-yellow-500 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-amber-500/25 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-heading font-black text-xl text-slate-950">৫. প্রফেশনাল ভয়েস ওভার</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        ভয়েস মডুলেশন, ব্রিদিং ও ডিকশন, অ্যাডোবি অডিশনে ব্যাকগ্রাউন্ড নয়েজ রিমুভাল, স্টুডিও অডিও মাস্টারিং ও কমার্শিয়াল অ্যাড ডাবিং।
                    </p>
                </div>
                <ul class="text-xs text-slate-500 space-y-2 pt-2 border-t border-slate-100 font-medium">
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>মাইক্রোফোন সেটআপ ও রেকর্ডিং</span>
                    </li>
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Adobe Audition সাউন্ড ক্লিনিং</span>
                    </li>
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>কমার্শিয়াল অ্যাড ও স্টোরিটেলিং</span>
                    </li>
                </ul>
            </div>

            <!-- Skill 6: English & Client Communication -->
            <div class="p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm hover:shadow-2xl hover:border-pink-400 transition-all space-y-5 relative overflow-hidden group">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-emerald-500/25 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-heading font-black text-xl text-slate-950">৬. ক্লায়েন্ট ইংলিশ ও মার্কেটপ্লেস</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        বিদেশি ক্লায়েন্টদের সাথে চ্যাটিং, উইনিং প্রপোজাল রাইটিং, জুম/মিট ইন্টারভিউ হ্যান্ডলিং এবং Upwork/Fiverr অ্যাকাউন্ট সাকসেস।
                    </p>
                </div>
                <ul class="text-xs text-slate-500 space-y-2 pt-2 border-t border-slate-100 font-medium">
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>ফ্রিল্যান্সিং স্পোকেন ইংলিশ</span>
                    </li>
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Upwork & Fiverr গিগ র‍্যাংকিং</span>
                    </li>
                    <li class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>পেমেন্ট উইথড্রয়াল ও চুক্তি ব্যবস্থাপনা</span>
                    </li>
                </ul>
            </div>

        </div>
    </section>

    <!-- ALL COURSES CATALOG SECTION (DYNAMIC INSTRUCTOR COURSES) -->
    <section id="all-courses" class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-slate-200 pb-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-pink-50 border border-pink-200 text-pink-700 text-xs font-black uppercase">
                    <span>🎓 ক্যারিয়ার-ওরিয়েন্টেড প্রোগ্রামসমূহ</span>
                </div>
                <h2 class="font-heading font-black text-3xl sm:text-4xl text-slate-950">
                    আমাদের সকল প্রফেশনাল কোর্সসমূহ
                </h2>
                <p class="text-xs sm:text-sm text-slate-500">
                    অভিজ্ঞ শিক্ষক ও মেন্টর প্যানেল দ্বারা পরিচালিত প্র্যাকটিক্যাল কোর্সসমূহ থেকে আপনার পছন্দের কোর্সটি বেছে নিন।
                </p>
            </div>

            <!-- Category Filter Pills -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 max-w-full">
                <a href="{{ route('courses.index', ['category' => 'all']) }}#all-courses" 
                   class="px-4 py-2 rounded-2xl text-xs font-bold whitespace-nowrap transition-all {{ ($category ?? 'all') === 'all' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    সকল কোর্স ({{ $totalAvailable }})
                </a>
                @if(isset($categories))
                @foreach($categories as $cat)
                <a href="{{ route('courses.index', ['category' => $cat]) }}#all-courses" 
                   class="px-4 py-2 rounded-2xl text-xs font-bold whitespace-nowrap transition-all {{ ($category ?? '') === $cat ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    {{ $cat }}
                </a>
                @endforeach
                @endif
            </div>
        </div>

        <!-- Dynamic Course Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($courses as $c)
            <div class="bg-white rounded-3xl border-2 border-slate-200/90 shadow-sm overflow-hidden flex flex-col justify-between hover:border-pink-300 hover:shadow-xl transition-all group">
                <div>
                    <!-- Thumbnail -->
                    <div class="relative aspect-video bg-slate-900 overflow-hidden">
                        <img src="{{ $c->thumbnail ? (str_starts_with($c->thumbnail, 'http') ? $c->thumbnail : asset($c->thumbnail)) : asset('images/banner.jpg') }}" 
                             alt="{{ $c->title }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>

                        <div class="absolute top-3.5 left-3.5 flex items-center gap-1.5 flex-wrap">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-white/95 text-slate-900 shadow-sm backdrop-blur-sm">
                                {{ $c->category }}
                            </span>
                            @if($c->badge)
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-[#E11D74] text-white shadow-sm">
                                {{ $c->badge }}
                            </span>
                            @endif
                        </div>

                        <!-- Price Pill -->
                        <div class="absolute bottom-3 right-3 text-right">
                            @if($c->discount_price && $c->discount_price < $c->price)
                                <div class="text-[10px] text-slate-300 line-through">৳ {{ number_format($c->price, 0) }}</div>
                                <div class="font-mono font-black text-lg text-[#FFB800]">৳ {{ number_format($c->discount_price, 0) }}</div>
                            @else
                                <div class="font-mono font-black text-lg text-white">৳ {{ number_format($c->price, 0) }}</div>
                            @endif
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="p-6 space-y-3.5">
                        <h3 class="font-heading font-black text-lg text-slate-900 group-hover:text-pink-600 transition-colors line-clamp-2 leading-snug">
                            <a href="{{ route('courses.show', $c->slug) }}">
                                {{ $c->title }}
                            </a>
                        </h3>

                        <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                            {{ $c->short_description }}
                        </p>

                        <!-- Instructor Chip -->
                        <div class="flex items-center gap-2.5 pt-2 border-t border-slate-100 text-xs">
                            <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-purple-700 to-[#E11D74] text-white font-extrabold flex items-center justify-center shrink-0 text-xs">
                                {{ substr($c->instructor->name ?? 'M', 0, 1) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-slate-900 text-xs truncate">{{ $c->instructor->name ?? 'Morning IT Faculty' }}</p>
                                <p class="text-[10px] text-purple-700 font-medium truncate">{{ $c->instructor->headline ?? 'Senior Mentor' }}</p>
                            </div>
                        </div>

                        <!-- Meta Specs -->
                        @php $enrolledTotal = $c->display_students_count; @endphp
                        <div class="flex items-center justify-between text-[11px] font-mono text-slate-500 bg-slate-50 p-2.5 rounded-2xl">
                            <span>📚 {{ $c->total_lessons }} টি পাঠ</span>
                            <span>⏳ {{ $c->duration_weeks }} সপ্তাহ</span>
                            <span>👥 {{ $enrolledTotal > 0 ? number_format($enrolledTotal) . '+ স্টুডেন্ট' : 'ভর্তি চলছে (নতুন ব্যাচ)' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="p-6 pt-0">
                    <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                        <a href="{{ route('courses.show', $c->slug) }}" 
                           class="flex-1 py-3 px-4 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs text-center transition-all shadow-sm">
                            বিস্তারিত ও কারিকুলাম →
                        </a>
                        <button type="button" @click="showAdmissionModal = true" 
                                class="px-4 py-3 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:opacity-95 text-white font-black text-xs transition-all shadow-sm">
                            ভর্তি হন
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full py-16 text-center bg-white rounded-3xl border border-slate-200">
                <p class="text-slate-400 font-bold">এই ক্যাটাগরিতে বর্তমানে কোনো কোর্স পাওয়া যায়নি।</p>
            </div>
            @endforelse
        </div>

        @if($courses->hasPages())
        <div class="pt-4">
            {{ $courses->links() }}
        </div>
        @endif
    </section>

    <!-- 3. DETAILED CURRICULUM ACCORDION -->
    <section id="curriculum" class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center space-y-3">
            <span class="px-4 py-1.5 rounded-full bg-slate-100 text-slate-800 text-xs font-black uppercase tracking-wider">
                COMPREHENSIVE SYLLABUS
            </span>
            <h2 class="font-heading font-black text-3xl sm:text-4xl text-slate-950">
                কোর্স মডিউল ও ক্লাস প্ল্যান (১২ মাস / ৫২ সপ্তাহ)
            </h2>
            <p class="text-xs sm:text-sm text-slate-600">
                প্রতিটি মডিউলে রয়েছে হ্যান্ডস-অন লাইভ ক্লাস, ল্যাব প্র্যাকটিস ও হোম অ্যাসাইনমেন্ট।
            </p>
        </div>

        <div class="space-y-4">
            
            <!-- Module 1 -->
            <div class="bg-white rounded-3xl border-2 border-slate-200/90 shadow-sm overflow-hidden">
                <button type="button" @click="openModule = (openModule === 1 ? null : 1)" class="w-full p-6 text-left flex items-center justify-between gap-4 bg-slate-50/60 hover:bg-slate-100 transition-colors">
                    <div class="flex items-center gap-3.5">
                        <span class="w-9 h-9 rounded-2xl bg-pink-600 text-white font-black text-xs flex items-center justify-center">০১</span>
                        <h4 class="font-heading font-black text-base sm:text-lg text-slate-950">মডিউল ১: ভেক্টর গ্রাফিক্স ও লোগো ডিজাইন ফাউন্ডেশন</h4>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 transform transition-transform" :class="openModule === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="openModule === 1" class="p-6 space-y-2.5 text-xs sm:text-sm text-slate-700 border-t border-slate-100">
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>অ্যাডোবি ইলাস্ট্রেটর ফান্ডামেন্টালস: পেন টুল ও শেপবিল্ডার মাস্টারি</span></p>
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>লোগো টাইপোলজি: মোনোগ্রাম, ওয়ার্ডমার্ক, অ্যাবস্ট্রাক্ট ও মাসকট ডিজাইন</span></p>
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>কালার হারমনি, গ্রিড সিস্টেম ও গোল্ডেন রেশিও কনসেপ্ট</span></p>
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>প্রিন্ট ও ডিজিটাল ফরম্যাটের জন্য ফাইনাল ফাইল ডেলিভারি (AI, EPS, SVG, PNG)</span></p>
                </div>
            </div>

            <!-- Module 2 -->
            <div class="bg-white rounded-3xl border-2 border-slate-200/90 shadow-sm overflow-hidden">
                <button type="button" @click="openModule = (openModule === 2 ? null : 2)" class="w-full p-6 text-left flex items-center justify-between gap-4 bg-slate-50/60 hover:bg-slate-100 transition-colors">
                    <div class="flex items-center gap-3.5">
                        <span class="w-9 h-9 rounded-2xl bg-purple-600 text-white font-black text-xs flex items-center justify-center">০২</span>
                        <h4 class="font-heading font-black text-base sm:text-lg text-slate-950">মডিউল ২: অ্যাডভান্সড ফটো ম্যানিপুলেশন ও মার্কেটিং ক্রিয়েটিভ</h4>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 transform transition-transform" :class="openModule === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="openModule === 2" class="p-6 space-y-2.5 text-xs sm:text-sm text-slate-700 border-t border-slate-100">
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>অ্যাডোবি ফটোশপ: লেয়ার মাস্কিং, ব্লেন্ডিং মোড ও কালার গ্রেডিং</span></p>
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>ই-কমার্স প্রোডাক্ট রিটাচিং, শ্যাডো ক্রিয়েশন ও প্যাকেজিং মকআপ</span></p>
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>হাই-কনভার্টিং সোশ্যাল মিডিয়া অ্যাড ব্যানার ডিজাইন</span></p>
                </div>
            </div>

            <!-- Module 3 -->
            <div class="bg-white rounded-3xl border-2 border-slate-200/90 shadow-sm overflow-hidden">
                <button type="button" @click="openModule = (openModule === 3 ? null : 3)" class="w-full p-6 text-left flex items-center justify-between gap-4 bg-slate-50/60 hover:bg-slate-100 transition-colors">
                    <div class="flex items-center gap-3.5">
                        <span class="w-9 h-9 rounded-2xl bg-indigo-600 text-white font-black text-xs flex items-center justify-center">০৩</span>
                        <h4 class="font-heading font-black text-base sm:text-lg text-slate-950">মডিউল ৩: Figma UI/UX ডিজাইন ও ল্যান্ডিং পেজ ইন্টারফেস</h4>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 transform transition-transform" :class="openModule === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="openModule === 3" class="p-6 space-y-2.5 text-xs sm:text-sm text-slate-700 border-t border-slate-100">
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>ফিগমা অটো-লেআউট, কম্পোনেন্টস ও ভ্যারিয়েন্টস মাস্টারি</span></p>
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>আধুনিক হাই-কনভার্টিং ল্যান্ডিং পেজ ও মোবাইল স্ক্রিন ডিজাইন</span></p>
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>প্রোটোটাইপিং, মাইক্রো-ইন্টারেকশন ও ডেভেলপার হ্যান্ডঅফ</span></p>
                </div>
            </div>

            <!-- Module 4 -->
            <div class="bg-white rounded-3xl border-2 border-slate-200/90 shadow-sm overflow-hidden">
                <button type="button" @click="openModule = (openModule === 4 ? null : 4)" class="w-full p-6 text-left flex items-center justify-between gap-4 bg-slate-50/60 hover:bg-slate-100 transition-colors">
                    <div class="flex items-center gap-3.5">
                        <span class="w-9 h-9 rounded-2xl bg-blue-600 text-white font-black text-xs flex items-center justify-center">০৪</span>
                        <h4 class="font-heading font-black text-base sm:text-lg text-slate-950">মডিউল ৪: ডিজিটাল মার্কেটিং, মেটা ও গুগল অ্যাডস ক্যাম্পেইন</h4>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 transform transition-transform" :class="openModule === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="openModule === 4" class="p-6 space-y-2.5 text-xs sm:text-sm text-slate-700 border-t border-slate-100">
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>Meta Ads Manager সেটআপ, পিক্সেল ইভেন্ট ও অডিয়েন্স টার্গেটিং</span></p>
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>গুগল সার্চ, ডিসপ্লে ও ইউটিউব ভিডিও অ্যাড স্ট্র্যাটেজি</span></p>
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>রিটার্গেটিং ফানেল ও ROAS (Return On Ad Spend) অপ্টিমাইজেশন</span></p>
                </div>
            </div>

            <!-- Module 5 -->
            <div class="bg-white rounded-3xl border-2 border-slate-200/90 shadow-sm overflow-hidden">
                <button type="button" @click="openModule = (openModule === 5 ? null : 5)" class="w-full p-6 text-left flex items-center justify-between gap-4 bg-slate-50/60 hover:bg-slate-100 transition-colors">
                    <div class="flex items-center gap-3.5">
                        <span class="w-9 h-9 rounded-2xl bg-rose-600 text-white font-black text-xs flex items-center justify-center">০৫</span>
                        <h4 class="font-heading font-black text-base sm:text-lg text-slate-950">মডিউল ৫: প্রিমিয়ার প্রো ভিডিও এডিটিং ও রিলস প্রোডাকশন</h4>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 transform transition-transform" :class="openModule === 5 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="openModule === 5" class="p-6 space-y-2.5 text-xs sm:text-sm text-slate-700 border-t border-slate-100">
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>Adobe Premiere Pro: কাট, ট্রানজিশন, B-Roll সিঙ্ক ও পেসিং</span></p>
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>সোশ্যাল মিডিয়া শর্টস ও রিলসের জন্য ক্যাপশন ও সাউন্ড এফেক্টস</span></p>
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>কালার কারেকশন, LUTs ও এক্সপোর্ট ফরম্যাট সেটিংস</span></p>
                </div>
            </div>

            <!-- Module 6 -->
            <div class="bg-white rounded-3xl border-2 border-slate-200/90 shadow-sm overflow-hidden">
                <button type="button" @click="openModule = (openModule === 6 ? null : 6)" class="w-full p-6 text-left flex items-center justify-between gap-4 bg-slate-50/60 hover:bg-slate-100 transition-colors">
                    <div class="flex items-center gap-3.5">
                        <span class="w-9 h-9 rounded-2xl bg-emerald-600 text-white font-black text-xs flex items-center justify-center">০৬</span>
                        <h4 class="font-heading font-black text-base sm:text-lg text-slate-950">মডিউল ৬: ভয়েস ওভার ও অডিও পোস্ট-প্রোডাকশন</h4>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 transform transition-transform" :class="openModule === 6 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="openModule === 6" class="p-6 space-y-2.5 text-xs sm:text-sm text-slate-700 border-t border-slate-100">
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>হোম ও স্টুডিও সেটআপে ক্লিন ভয়েস রেকর্ডিং টেকনিক</span></p>
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>Adobe Audition: নয়েজ রিডাকশন, ইকুয়ালাইজার ও কম্প্রেসর</span></p>
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>কমার্শিয়াল বিজ্ঞাপনের ভয়েসওভার ও ব্যাকগ্রাউন্ড মিউজিক মিক্সিং</span></p>
                </div>
            </div>

            <!-- Module 7 & 8 -->
            <div class="bg-white rounded-3xl border-2 border-slate-200/90 shadow-sm overflow-hidden">
                <button type="button" @click="openModule = (openModule === 7 ? null : 7)" class="w-full p-6 text-left flex items-center justify-between gap-4 bg-slate-50/60 hover:bg-slate-100 transition-colors">
                    <div class="flex items-center gap-3.5">
                        <span class="w-9 h-9 rounded-2xl bg-slate-900 text-[#FFB800] font-black text-xs flex items-center justify-center">০৭</span>
                        <h4 class="font-heading font-black text-base sm:text-lg text-slate-950">মডিউল ৭ ও ৮: ক্লায়েন্ট ইংলিশ, Upwork/Fiverr ও লাইভ ইন্টার্নশিপ</h4>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 transform transition-transform" :class="openModule === 7 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="openModule === 7" class="p-6 space-y-2.5 text-xs sm:text-sm text-slate-700 border-t border-slate-100">
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>ফ্রিল্যান্সিংয়ের জন্য প্রয়োজনীয় বেসিক ও প্র্যাকটিক্যাল স্পোকেন ইংলিশ</span></p>
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>বিদেশি ক্লায়েন্টদের সাথে চ্যাট, মিটিং ও প্রপোজাল রাইটিং কৌশল</span></p>
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>Upwork ও Fiverr প্রফেশনাল প্রোফাইল সেটআপ ও গিগ র‍্যাংকিং সিক্রেট</span></p>
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>Payoneer ও লোকাল ব্যাংক পেমেন্ট উইথড্রয়াল সেটআপ</span></p>
                    <p class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg><span>মর্নিং-আইটি এজেন্সির রিয়েল ক্লায়েন্ট প্রজেক্টে ইন্টার্নশিপ সুবিধা</span></p>
                </div>
            </div>

        </div>

        <!-- Syllabus Bottom Action Banner -->
        <div class="p-8 sm:p-10 rounded-3xl bg-gradient-to-r from-slate-900 to-[#141E38] text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="space-y-1 text-center sm:text-left">
                <h4 class="font-heading font-black text-xl text-white">সম্পূর্ণ সিলেবাসটি ১ বছরের মাস্টারকোর্সে সাজানো</h4>
                <p class="text-xs text-slate-400">ল্যাব সাপোর্ট, ফিজিক্যাল কম্পিউটার ও লাইফলং মেন্টরশিপ সহ মোট কোর্স ফি ৳ ২১,০০০।</p>
            </div>
            <button type="button" @click="showAdmissionModal = true" class="px-8 py-4 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-black text-xs sm:text-sm shrink-0 shadow-lg shadow-pink-500/30 transition-all hover:scale-105 cursor-pointer">
                Pay Now (ভর্তি আবেদন করুন) →
            </button>
        </div>
    </section>

    <!-- 4. PERSISTENT FLOATING BOTTOM ACTION BAR (ACCESSIBLE FROM ANYWHERE ON PAGE) -->
    <div class="fixed bottom-0 inset-x-0 z-40 bg-slate-950/95 backdrop-blur-md border-t border-slate-800 p-3 sm:p-4 shadow-2xl text-white">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping shrink-0"></span>
                <div class="text-center sm:text-left">
                    <h4 class="font-heading font-black text-xs sm:text-sm text-white leading-tight">All In One Freelancing Course (১২ মাস মাস্টারকোর্স)</h4>
                    <p class="text-[10px] sm:text-xs text-slate-400">কোর্স ফি: <strong class="text-[#FFB800] font-heading font-bold">৳ ২১,০০০</strong> • সরাসরি ভর্তি চলছে</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5 w-full sm:w-auto justify-center sm:justify-end">
                <a href="https://wa.me/8801707240307" target="_blank" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center gap-1.5 shrink-0 transition-colors">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    <span>WhatsApp</span>
                </a>
                <button type="button" @click="showAdmissionModal = true" 
                        class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#E11D74] to-[#FFB800] hover:brightness-110 text-white font-black text-xs shadow-lg shadow-pink-500/25 shrink-0 transition-all transform hover:scale-105 cursor-pointer">
                    Pay Now (ভর্তি আবেদন করুন) →
                </button>
            </div>
        </div>
    </div>

    <!-- 5. GLOBAL INTERACTIVE ADMISSION MODAL (POPUPS ON CLICK FROM ANYWHERE ON PAGE) -->
    <div x-show="showAdmissionModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-4 sm:p-6"
         style="display: none;"
         @keydown.escape.window="showAdmissionModal = false">
        
        <div class="relative w-full max-w-xl bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xl space-y-6 text-left my-8"
             @click.away="showAdmissionModal = false"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4">
             
            <!-- Close Button -->
            <button type="button" @click="showAdmissionModal = false" 
                    class="absolute top-5 right-5 w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center text-sm font-bold transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <!-- Modal Header -->
            <div class="space-y-1.5 pr-8">
                <span class="px-3 py-1 rounded-full bg-pink-100 text-pink-700 text-[10px] font-black uppercase tracking-wider inline-block">
                    ONLINE ADMISSION
                </span>
                <h3 class="font-heading font-black text-2xl text-slate-950 leading-tight">
                    অল ইন ওয়ান ফ্রিল্যান্সিং কোর্সে ভর্তি আবেদন
                </h3>
                <p class="text-xs text-slate-500">
                    কোর্স ফি: <strong class="text-pink-600 font-bold">৳ ২১,০০০ (১২ মাস সম্পূর্ণ কোর্স)</strong> • অনলাইন পেমেন্টে তাৎক্ষণিক ভর্তি কনফার্ম হবে।
                </p>
            </div>

            <!-- Payment Methods Strip -->
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <span class="text-[11px] font-bold text-slate-700">সমর্থিত পেমেন্ট:</span>
                <div class="flex flex-wrap items-center gap-1.5 font-bold text-[10px]">
                    <span class="px-2 py-0.5 rounded-lg bg-pink-50 text-pink-700 border border-pink-200">বিকাশ (bKash)</span>
                    <span class="px-2 py-0.5 rounded-lg bg-orange-50 text-orange-700 border border-orange-200">নগদ (Nagad)</span>
                    <span class="px-2 py-0.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200">বাংলা QR</span>
                    <span class="px-2 py-0.5 rounded-lg bg-teal-50 text-teal-800 border border-teal-200">ইসলামী ব্যাংক</span>
                    <span class="px-2 py-0.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200">ব্যাংক এশিয়া</span>
                </div>
            </div>

            @if(session('success'))
            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-xs font-bold text-center">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-300 text-rose-900 text-xs font-bold text-center">
                {{ session('error') }}
            </div>
            @endif

            <!-- 100% Online Checkout Form -->
            <form action="{{ route('uddoktapay.initiate', 'all-in-one-freelancing-course') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-800">শিক্ষার্থীর পূর্ণ নাম (Full Name) *</label>
                        <input type="text" name="name" value="{{ auth()->user()->name ?? '' }}" required 
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-800">ফোন / হোয়াটসঅ্যাপ নম্বর *</label>
                        <input type="text" name="phone" value="{{ auth()->user()->phone ?? '' }}" required 
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-800">ইমেইল এড্রেস (Email Address) *</label>
                    <input type="email" name="email" value="{{ auth()->user()->email ?? '' }}" required 
                           class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">
                </div>

                <!-- Pay Now Button -->
                <button type="submit" 
                        class="w-full py-4 px-6 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-sm shadow-xl shadow-pink-500/25 hover:scale-[1.01] transition-all flex items-center justify-center gap-2 cursor-pointer">
                    <span>Pay Now (ফি ৳ ২১,০০০ পরিশোধ করুন) →</span>
                </button>
            </form>

            <div class="text-center text-[11px] text-slate-400 font-medium flex items-center justify-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                <span>নিরাপদ SSL গেটওয়ে • ভর্তির তথ্যের জন্য WhatsApp: <a href="https://wa.me/8801707240307" target="_blank" class="text-pink-600 font-bold hover:underline">01707240307</a></span>
            </div>

        </div>
    </div>

</div>
@endsection
