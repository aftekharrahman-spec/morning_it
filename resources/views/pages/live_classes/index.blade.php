@extends('layouts.app')

@section('title', 'Free Seminars & Masterclasses (১০০% ফ্রি সেমিনার) — Morning-IT')
@section('meta_description', 'মর্নিং-আইটি আয়োজিত ফ্রি ফ্রিল্যান্সিং সেমিনার ও ক্যারিয়ার গাইডলাইন সেশন। সরাসরি Google Meet বা ক্যাম্পাসে অংশ নিন সম্পূর্ণ ফ্রিতে।')

@section('content')
@php
    $heroBadge = \App\Models\SiteSetting::get('seminars_hero_badge', '১০০% ফ্রি ক্যারিয়ার সেমিনার ও গাইডলাইন সেশন');
    $heroTitle = \App\Models\SiteSetting::get('seminars_hero_title', 'Free Seminars & Live Masterclasses');
    $heroSubtitle = \App\Models\SiteSetting::get('seminars_hero_subtitle', 'কোনো প্রকার কোর্স ফি ছাড়া সরাসরি ইন্ডাস্ট্রি এক্সপার্ট স্পিকার ও সিনিয়র মেন্টরদের সাথে সংযুক্ত হয়ে আন্তর্জাতিক ফ্রিল্যান্সিং ক্যারিয়ারের সঠিক রোডম্যাপ ও মার্কেটপ্লেস টিপস গ্রহণ করুন।');
@endphp
<div class="space-y-12 pb-24 bg-white">

    <!-- 1. Hero Master Banner -->
    <section class="relative pt-12 pb-16 md:pt-16 md:pb-20 overflow-hidden bg-slate-50/80 border-b border-slate-200/80">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
            
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-pink-50 border border-pink-200 text-pink-600 text-xs font-black shadow-sm uppercase tracking-wider">
                <span class="w-2.5 h-2.5 rounded-full bg-pink-600 animate-pulse"></span>
                <span>{{ $heroBadge }}</span>
            </div>

            <h1 class="font-heading font-black text-3xl sm:text-5xl lg:text-[48px] text-slate-950 tracking-tight leading-tight max-w-4xl mx-auto">
                {{ $heroTitle }}
            </h1>

            <p class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto leading-relaxed">
                {{ $heroSubtitle }}
            </p>

            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <span class="px-3.5 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 shadow-sm flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>সবার জন্য উন্মুক্ত (Open for All)</span>
                </span>
                <span class="px-3.5 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 shadow-sm flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>কোনো রেজিস্ট্রেশন ফি নেই</span>
                </span>
                <span class="px-3.5 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 shadow-sm flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>সরাসরি প্রশ্নোত্তর ও লাইভ গাইডলাইন</span>
                </span>
            </div>

        </div>
    </section>

    <!-- 2. Active Live Seminar Broadcast (If Live Right Now) -->
    @if($activeLiveNow)
    <section class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-gradient-to-r from-[#0A1128] via-rose-950 to-[#0A1128] text-white shadow-2xl overflow-hidden border border-rose-500/30 grid grid-cols-1 lg:grid-cols-12 items-center">
            <div class="lg:col-span-5 aspect-video lg:aspect-auto lg:h-full relative overflow-hidden bg-slate-900">
                <img src="{{ !empty($activeLiveNow->thumbnail_url) ? $activeLiveNow->thumbnail_url : asset('images/seminar-graphic-design.jpg') }}"
                     alt="{{ $activeLiveNow->title }}"
                     class="w-full h-full object-cover">
                <span class="absolute top-4 left-4 inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-black bg-rose-600 text-white shadow-lg">
                    <span class="w-2.5 h-2.5 rounded-full bg-white animate-ping"></span>
                    LIVE BROADCASTING NOW
                </span>
            </div>

            <div class="lg:col-span-7 p-6 sm:p-10 space-y-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-bold text-pink-200 bg-white/10 px-3 py-1 rounded-full border border-white/20">
                        {{ $activeLiveNow->category }}
                    </span>
                    @if(!empty($activeLiveNow->venue))
                    <span class="text-xs font-medium text-slate-300">{{ $activeLiveNow->venue }}</span>
                    @endif
                </div>

                <h2 class="font-heading font-black text-2xl sm:text-3xl text-white leading-snug">
                    {{ $activeLiveNow->title }}
                </h2>

                <p class="text-xs sm:text-sm text-slate-300 font-medium">
                    স্পিকার: <strong class="text-white">{{ $activeLiveNow->speaker_name ?? $activeLiveNow->instructor_name }}</strong> • মাধ্যম: <strong class="text-amber-300">{{ $activeLiveNow->platform }}</strong>
                </p>

                <div class="pt-2">
                    <a href="{{ route('seminars.join', $activeLiveNow->id) }}" target="_blank"
                       class="inline-flex items-center justify-center gap-2.5 px-8 py-4 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-sm shadow-2xl hover:scale-[1.02] transition-all">
                        <svg class="w-5 h-5 text-white animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        <span>সরাসরি ফ্রি সেমিনারে যুক্ত হন (Join Live) →</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- 3. Seminars Filter Tabs, Category Bar & Cards Grid -->
    <section class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('seminars.index', ['tab' => 'all', 'category' => $category]) }}" 
                   class="px-5 py-2.5 rounded-2xl text-xs font-black transition-all {{ $tab === 'all' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    সকল সেমিনার ({{ $tabCounts['all'] ?? count($classes) }})
                </a>
                <a href="{{ route('seminars.index', ['tab' => 'today', 'category' => $category]) }}" 
                   class="px-5 py-2.5 rounded-2xl text-xs font-black transition-all {{ $tab === 'today' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    আজকের সেমিনার ({{ $tabCounts['today'] ?? 0 }})
                </a>
                <a href="{{ route('seminars.index', ['tab' => 'upcoming', 'category' => $category]) }}" 
                   class="px-5 py-2.5 rounded-2xl text-xs font-black transition-all {{ $tab === 'upcoming' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    আসন্ন সেমিনার ({{ $tabCounts['upcoming'] ?? 0 }})
                </a>
                <a href="{{ route('seminars.index', ['tab' => 'past', 'category' => $category]) }}" 
                   class="px-5 py-2.5 rounded-2xl text-xs font-black transition-all {{ $tab === 'past' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    রেকর্ডেড / পূর্ববর্তী ({{ $tabCounts['past'] ?? 0 }})
                </a>
            </div>

            <span class="text-xs font-black text-slate-500">
                মোট {{ count($classes) }} টি ফ্রি সেমিনার প্রদর্শিত হচ্ছে
            </span>
        </div>

        <!-- Category Filter Pills -->
        @if(isset($categories) && count($categories) > 1)
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            @foreach($categories as $cat)
            @php
                $isAllCat = $cat === 'All Categories';
                $catParam = $isAllCat ? 'all' : $cat;
                $activeCat = ($category === $catParam) || ($isAllCat && ($category === 'all' || empty($category)));
            @endphp
            <a href="{{ route('seminars.index', ['tab' => $tab, 'category' => $catParam]) }}"
               class="px-4 py-1.5 rounded-full text-xs font-bold whitespace-nowrap border transition-all {{ $activeCat ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:border-pink-300 hover:text-pink-600' }}">
                {{ $cat }}
            </a>
            @endforeach
        </div>
        @endif

        <!-- 3-Column Modern Seminars Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($classes as $lc)
            @php
                $thumb = !empty($lc->thumbnail_url) ? $lc->thumbnail_url : asset('images/seminar-logo-design.jpg');
                $seatsPercent = (!empty($lc->max_seats) && $lc->max_seats > 0)
                    ? min(100, (int) round((($lc->registered_count ?? 0) / $lc->max_seats) * 100))
                    : null;
            @endphp
            <div class="bg-white rounded-3xl border-2 border-slate-200/90 overflow-hidden shadow-sm hover:shadow-2xl hover:border-pink-400 transition-all flex flex-col justify-between group">
                
                <div>
                    <!-- Top Thumbnail Poster Banner (100% Uncropped Full Fit) -->
                    <div class="relative aspect-[16/10] bg-slate-950 overflow-hidden flex items-center justify-center p-1.5">
                        <img src="{{ $thumb }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover blur-2xl opacity-35 scale-110 pointer-events-none select-none">
                        <img src="{{ $thumb }}" alt="{{ $lc->title }}" class="relative z-10 w-full h-full object-contain rounded-xl group-hover:scale-[1.02] transition-transform duration-500">
                    </div>

                    <!-- Card Body -->
                    <div class="p-6 sm:p-7 space-y-4">
                        <!-- Clean Status & Category Pills (Positioned Outside Poster Art) -->
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @if($lc->is_live)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black bg-rose-600 text-white shadow-xs animate-pulse">
                                        <span class="w-2 h-2 rounded-full bg-white"></span>
                                        LIVE NOW
                                    </span>
                                @elseif($lc->start_at && $lc->start_at > now() && $lc->start_at <= now()->addDay())
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[10px] font-black bg-amber-500 text-slate-950 shadow-xs">
                                        <span>STARTING SOON</span>
                                    </span>
                                @elseif($lc->start_at && $lc->start_at > now())
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black bg-pink-600 text-white shadow-xs inline-flex items-center gap-1">
                                        <span>UPCOMING</span>
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black bg-slate-800 text-slate-200 shadow-xs inline-flex items-center gap-1">
                                        <span>FREE REPLAY</span>
                                    </span>
                                @endif

                                @if(!empty($lc->banner_badge))
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-pink-50 text-pink-700 border border-pink-200">
                                        {{ $lc->banner_badge }}
                                    </span>
                                @endif
                            </div>

                            <span class="px-3 py-1 rounded-full text-[10px] font-black bg-slate-900 text-white">
                                {{ $lc->category }}
                            </span>
                        </div>

                        <div class="space-y-2">
                            <h3 class="font-heading font-black text-lg sm:text-xl text-slate-950 leading-snug group-hover:text-pink-600 transition-colors">
                                {{ $lc->title }}
                            </h3>
                            <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                {{ $lc->topic_outline ?: 'ফ্রিল্যান্সিং ক্যারিয়ার, স্কিল ডেভেলপমেন্ট ও সরাসরি মেন্টরশিপ গাইডলাইন ফ্রি সেমিনার।' }}
                            </p>
                        </div>

                        <!-- Speaker & Platform Details -->
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-1.5 text-xs">
                            <div class="flex items-start gap-2">
                                <span class="font-bold text-slate-500 shrink-0">স্পিকার:</span>
                                <div>
                                    <strong class="text-slate-900 font-black block">{{ $lc->speaker_name ?: ($lc->instructor_name ?: 'জাকির হোসাইন ও মেন্টর প্যানেল') }}</strong>
                                    @if(!empty($lc->speaker_title))
                                    <span class="text-[11px] text-slate-500">{{ $lc->speaker_title }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-slate-500">তারিখ ও সময়:</span>
                                <span class="text-pink-700 font-bold font-mono">{{ \Carbon\Carbon::parse($lc->start_at)->format('d M, Y • h:i A') }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-slate-500">প্ল্যাটফর্ম / স্থান:</span>
                                <span class="text-slate-700 font-medium">{{ $lc->venue ?: $lc->platform }}</span>
                            </div>
                        </div>

                        @if($seatsPercent !== null)
                        <div class="space-y-1">
                            <div class="flex items-center justify-between text-[11px] font-bold">
                                <span class="text-slate-500">অংশগ্রহণকারী: <strong class="text-slate-900">{{ $lc->registered_count }}/{{ $lc->max_seats }}</strong></span>
                                <span class="text-emerald-600">ফ্রি সিট</span>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-[#E11D74] to-[#FFB800]" style="width: {{ $seatsPercent }}%"></div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Card Footer Action -->
                <div class="p-6 sm:p-7 pt-0">
                    @if($lc->is_live)
                        <a href="{{ route('seminars.join', $lc->id) }}" target="_blank"
                           class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-xs text-center shadow-lg shadow-pink-500/25 transition-all flex items-center justify-center gap-2 hover:scale-[1.02]">
                            <svg class="w-4 h-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            <span>সরাসরি লাইভ সেমিনারে যোগ দিন (Free) →</span>
                        </a>
                    @elseif(!empty($lc->recording_url) && $lc->computed_status === 'past')
                        <a href="{{ $lc->recording_url }}" target="_blank"
                           class="w-full py-3.5 rounded-2xl bg-slate-900 hover:bg-pink-600 text-white font-black text-xs text-center shadow-md transition-all flex items-center justify-center gap-2">
                            <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            <span>ফ্রি রেকর্ড ভিডিও দেখুন →</span>
                        </a>
                    @else
                        <a href="{{ route('seminars.join', $lc->id) }}" target="_blank"
                           class="w-full py-3.5 rounded-2xl bg-slate-900 hover:bg-pink-600 text-white font-black text-xs text-center shadow-md transition-all flex items-center justify-center gap-2">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>ফ্রি আসন বুক ও জয়েন লিংক (Google Meet) →</span>
                        </a>
                    @endif
                </div>

            </div>
            @empty
            <div class="col-span-full py-16 text-center space-y-3 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
                <div class="w-16 h-16 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center mx-auto shadow-sm">
                    <svg class="w-8 h-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                </div>
                <h4 class="font-heading font-black text-base text-slate-800">এই ক্যাটাগরিতে বর্তমানে কোনো সেমিনার নেই</h4>
                <p class="text-xs text-slate-500">শীঘ্রই নতুন সেমিনার আয়োজন করা হবে। চোখ রাখুন মর্নিং-আইটি অফিসিয়াল প্ল্যাটফর্মে।</p>
            </div>
            @endforelse
        </div>

    </section>

</div>
@endsection
