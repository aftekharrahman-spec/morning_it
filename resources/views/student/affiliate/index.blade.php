<!DOCTYPE html>
<html lang="bn" class="h-full bg-[#F8FAFC]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>অ্যাফিলিয়েট ও পার্টনারশিপ হাব — Morning-IT</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=2">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/morning-theme.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Hind Siliguri', 'Plus Jakarta Sans', 'Noto Sans Bengali', sans-serif; -webkit-font-smoothing: antialiased; }
        h1, h2, h3, h4, h5, h6, .font-heading { font-family: 'Outfit', 'Hind Siliguri', 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="h-full antialiased text-slate-800" x-data="{ sidebarOpen: false, activeTab: 'course_commissions', copiedMain: false, copiedCourse: false, copiedDirect: null }">

<div class="min-h-screen flex flex-col lg:flex-row p-3 sm:p-5 gap-4 sm:gap-5">

    <!-- Left Sidebar -->
    @include('student.partials.sidebar')

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col space-y-5 sm:space-y-6 min-w-0 w-full">
        
        <!-- Top App Bar & Profile Panel -->
        @include('student.partials.topbar', ['pageTitle' => 'Affiliate & Agency Leads'])

        <!-- Header Banner -->
        <header class="bg-gradient-to-r from-slate-900 via-slate-800 to-pink-950 rounded-3xl p-6 sm:p-8 text-white border border-slate-800 shadow-xl relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-pink-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-2 max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-black bg-pink-500/20 text-pink-300 border border-pink-500/30">
                        <span class="w-2 h-2 rounded-full bg-pink-400 animate-pulse"></span>
                        <span>Official Morning-IT Partner & Affiliate Engine</span>
                    </div>
                    <h1 class="font-heading font-black text-2xl sm:text-4xl text-white tracking-tight">
                        অ্যাফিলিয়েট ও ক্লায়েন্ট রেফারেল হাব
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        কোর্স রেফার করে প্রতি সফল ভর্তিতে <strong class="text-pink-400 font-bold">{{ $stats['default_commission_rate'] }}% ক্যাশ কমিশন</strong> আয় করুন। এছাড়াও বাইরের কোনো কোম্পানি বা ক্লায়েন্টের প্রজেক্ট ডিল নিয়ে আসলে অ্যাডমিন আপনার অ্যাকাউন্টে সরাসরি প্রজেক্ট কমিশন ট্রান্সফার করবে!
                    </p>
                </div>

                <!-- Wallet Snapshot -->
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/15 flex flex-col sm:flex-row sm:items-center gap-4 shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-tr from-[#E11D74] to-[#C51162] text-white flex items-center justify-center shadow-lg shadow-pink-500/25 shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase tracking-wider text-slate-300 font-bold block">উত্তোলনযোগ্য ওয়ালেট ব্যালেন্স</span>
                            <div class="font-mono font-black text-2xl text-emerald-400">৳ {{ number_format($stats['wallet_balance'], 2) }}</div>
                        </div>
                    </div>
                    <a href="{{ route('student.wallet') }}" class="px-4 py-2 rounded-xl bg-gradient-to-r from-pink-500 to-rose-600 hover:from-pink-600 hover:to-rose-700 text-white font-black text-xs shadow-md transition-all text-center flex items-center justify-center gap-1.5 whitespace-nowrap">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>টাকা উত্তোলন (Payout) →</span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Alerts -->
        @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-xs sm:text-sm font-black flex items-center gap-3 shadow-sm">
            <div class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        @if(isset($errors) && $errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border-2 border-rose-300 text-rose-900 text-xs sm:text-sm font-bold space-y-1">
            <p class="font-black">অনুগ্রহ করে নিচের তথ্যগুলো সঠিকভাবে প্রদান করুন:</p>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- 4 KPI Metrics Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Metric 1: Total Referrals -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-sm relative overflow-hidden group hover:border-pink-300 transition-all">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-slate-500">মোট রেফারেল</span>
                    <div class="w-8 h-8 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center font-bold text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                </div>
                <div class="font-mono font-black text-2xl sm:text-3xl text-slate-900">{{ $stats['total_referrals'] }} <span class="text-xs font-normal text-slate-400">জন</span></div>
                <p class="text-[11px] text-slate-400 mt-1">আপনার লিংক দিয়ে সাইনআপ করেছে</p>
            </div>

            <!-- Metric 2: Enrolled Courses -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-sm relative overflow-hidden group hover:border-pink-300 transition-all">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-slate-500">কোর্সে সফল ভর্তি</span>
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="font-mono font-black text-2xl sm:text-3xl text-emerald-600">{{ $stats['total_enrolled'] }} <span class="text-xs font-normal text-slate-400">টি কোর্স</span></div>
                <p class="text-[11px] text-slate-400 mt-1">অ্যাপ্রুভড কোর্স ভর্তি কনভার্সন</p>
            </div>

            <!-- Metric 3: Client Deals Submitted -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-sm relative overflow-hidden group hover:border-pink-300 transition-all">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-slate-500">ক্লায়েন্ট প্রজেক্ট লিড</span>
                    <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                </div>
                <div class="font-mono font-black text-2xl sm:text-3xl text-blue-600">{{ $stats['total_leads'] }} <span class="text-xs font-normal text-slate-400">টি লিড</span></div>
                <p class="text-[11px] text-slate-400 mt-1">সফল ডিল: <strong>{{ $stats['closed_leads'] }} টি</strong></p>
            </div>

            <!-- Metric 4: Total Commission Earned -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-sm relative overflow-hidden group hover:border-pink-300 transition-all">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-slate-500">মোট উপার্জিত কমিশন</span>
                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="font-mono font-black text-2xl sm:text-3xl text-emerald-600">৳ {{ number_format($stats['total_earned'], 0) }}</div>
                <p class="text-[11px] text-slate-400 mt-1">সব রেফারেল থেকে মোট আয়</p>
            </div>
        </div>

        <!-- Affiliate Links Card (Share & Copy) -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                <div class="space-y-1">
                    <h2 class="font-heading font-black text-lg text-slate-900 flex items-center gap-2">
                        <span>🔗 আপনার ইউনিক অ্যাফিলিয়েট রেফারেল লিঙ্ক ও কোড</span>
                    </h2>
                    <p class="text-xs text-slate-500">এই লিঙ্ক বা কোড শেয়ার করুন। ভিজিটর এই লিঙ্কে ক্লিক করে ৩০ দিনের মধ্যে কোর্স ভর্তি হলে আপনি কমিশন পাবেন।</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-500">রেফারেল কোড:</span>
                    <span class="font-mono font-black text-sm px-3 py-1 rounded-xl bg-pink-50 text-pink-700 border border-pink-200 select-all">{{ $affiliateCode }}</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Main Website Link -->
                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200/80 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-700">১. মেইন ওয়েবসাইট রেফারেল লিঙ্ক:</span>
                        <span class="text-[10px] font-bold text-pink-600 bg-pink-50 px-2 py-0.5 rounded">হোমপেজ ল্যান্ডিং</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="text" readonly value="{{ $affiliateLink }}" id="aff_link_main" class="flex-1 bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-mono text-slate-600 select-all outline-none focus:ring-1 focus:ring-pink-500">
                        <button type="button" 
                                @click="navigator.clipboard.writeText('{{ $affiliateLink }}'); copiedMain = true; setTimeout(() => copiedMain = false, 2000)" 
                                class="px-3.5 py-2 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-bold text-xs transition-colors shrink-0 flex items-center gap-1">
                            <span x-show="!copiedMain">কপি করুন</span>
                            <span x-show="copiedMain" x-cloak>কপি হয়েছে! ✓</span>
                        </button>
                    </div>
                </div>

                <!-- Course Page Direct Link -->
                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200/80 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-700">২. অল-ইন-ওয়ান কোর্স ডিরেক্ট লিঙ্ক:</span>
                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">ডিরেক্ট অ্যাডমিশন</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="text" readonly value="{{ $courseAffiliateLink }}" id="aff_link_course" class="flex-1 bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-mono text-slate-600 select-all outline-none focus:ring-1 focus:ring-pink-500">
                        <button type="button" 
                                @click="navigator.clipboard.writeText('{{ $courseAffiliateLink }}'); copiedCourse = true; setTimeout(() => copiedCourse = false, 2000)" 
                                class="px-3.5 py-2 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-bold text-xs transition-colors shrink-0 flex items-center gap-1">
                            <span x-show="!copiedCourse">কপি করুন</span>
                            <span x-show="copiedCourse" x-cloak>কপি হয়েছে! ✓</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- 1-Click Social Share Buttons -->
            @php
                $shareText = rawurlencode("মর্নিং-আইটি (Morning-IT) অল-ইন-ওয়ান ফ্রিল্যান্সিং কোর্সে ভর্তি চলছে! লোগো ডিজাইন, ওয়েব ডেভেলপমেন্ট, মেটা অ্যাডস ও ভিডিও এডিটিং সহ কমপ্লিট ক্যারিয়ার গাইডলাইন: " . $courseAffiliateLink);
                $whatsappUrl = "https://wa.me/?text=" . $shareText;
                $facebookUrl = "https://www.facebook.com/sharer/sharer.php?u=" . rawurlencode($courseAffiliateLink);
            @endphp
            <div class="flex flex-wrap items-center gap-3 pt-2">
                <span class="text-xs font-bold text-slate-500">সরাসরি শেয়ার করুন:</span>
                <a href="{{ $whatsappUrl }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span>WhatsApp-এ শেয়ার করুন</span>
                </a>
                <a href="{{ $facebookUrl }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    <span>Facebook-এ শেয়ার করুন</span>
                </a>
            </div>
        </div>

        <!-- Tabs Navigation -->
        <div class="flex items-center gap-2 border-b border-slate-200 overflow-x-auto pb-1">
            <button type="button" 
                    @click="activeTab = 'course_commissions'" 
                    :class="activeTab === 'course_commissions' ? 'border-[#E11D74] text-[#E11D74] font-black' : 'border-transparent text-slate-500 hover:text-slate-800 font-bold'"
                    class="py-3 px-4 border-b-2 text-sm flex items-center gap-2 whitespace-nowrap transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <span>🎓 কোর্স কমিশন রেট ও ডিরেক্ট লিংক</span>
            </button>

            <button type="button" 
                    @click="activeTab = 'clicks_telemetry'" 
                    :class="activeTab === 'clicks_telemetry' ? 'border-[#E11D74] text-[#E11D74] font-black' : 'border-transparent text-slate-500 hover:text-slate-800 font-bold'"
                    class="py-3 px-4 border-b-2 text-sm flex items-center gap-2 whitespace-nowrap transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/></svg>
                <span>📊 লিংক ট্র্যাকিং ও ক্লিকস ({{ $stats['total_clicks'] }})</span>
            </button>

            <button type="button" 
                    @click="activeTab = 'leads_form'" 
                    :class="activeTab === 'leads_form' ? 'border-[#E11D74] text-[#E11D74] font-black' : 'border-transparent text-slate-500 hover:text-slate-800 font-bold'"
                    class="py-3 px-4 border-b-2 text-sm flex items-center gap-2 whitespace-nowrap transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>💼 ক্লায়েন্ট প্রজেক্ট রেফারেল</span>
            </button>

            <button type="button" 
                    @click="activeTab = 'my_leads'" 
                    :class="activeTab === 'my_leads' ? 'border-[#E11D74] text-[#E11D74] font-black' : 'border-transparent text-slate-500 hover:text-slate-800 font-bold'"
                    class="py-3 px-4 border-b-2 text-sm flex items-center gap-2 whitespace-nowrap transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span>আমার ক্লায়েন্ট ডিল ({{ $stats['total_leads'] }})</span>
            </button>

            <button type="button" 
                    @click="activeTab = 'commissions'" 
                    :class="activeTab === 'commissions' ? 'border-[#E11D74] text-[#E11D74] font-black' : 'border-transparent text-slate-500 hover:text-slate-800 font-bold'"
                    class="py-3 px-4 border-b-2 text-sm flex items-center gap-2 whitespace-nowrap transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>কমিশন হিস্ট্রি</span>
            </button>
        </div>

        <!-- TAB: Course Commissions & Specific Links -->
        <div x-show="activeTab === 'course_commissions'" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
            <div class="space-y-1">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-black uppercase bg-pink-50 text-pink-700 border border-pink-200">
                    <span>🎯 কোর্সভিত্তিক ক্যাশ কমিশন রেট</span>
                </div>
                <h3 class="font-heading font-black text-xl sm:text-2xl text-slate-950">
                    কোর্স রেফারেল কমিশন পলিসি ও ডিরেক্ট শেয়ারিং লিংক
                </h3>
                <p class="text-xs sm:text-sm text-slate-500">
                    প্রতিটি কোর্সে শিক্ষার্থী ভর্তি করাতে পারলে আপনি নির্দিষ্ট হারে সরাসরি ওয়ালেটে টাকা পাবেন। নিচের যেকোনো কোর্সের সরাসরি রেফারেল লিংক কপি করে ফেসবুক বা সোশ্যাল মিডিয়ায় শেয়ার করুন!
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($courses as $course)
                @php
                    $salePrice = (float)($course->discount_price ?? $course->price ?? 0);
                    $calc = $course->calculateAffiliateCommission($salePrice);
                    $directUrl = url('/courses/' . $course->slug . '?ref=' . $affiliateCode);
                @endphp
                <div class="p-5 rounded-3xl border border-slate-200 hover:border-pink-300 hover:shadow-md transition-all bg-slate-50/50 flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[10px] font-black uppercase px-2.5 py-0.5 rounded-full bg-pink-100 text-pink-800">
                                {{ $course->category ?? 'Freelancing' }}
                            </span>
                            @if($course->affiliate_commission_type === 'percent')
                            <span class="text-xs font-black text-purple-700 bg-purple-50 border border-purple-200 px-2.5 py-0.5 rounded-full">
                                {{ (float)$course->affiliate_commission_rate }}% কমিশন
                            </span>
                            @elseif($course->affiliate_commission_type === 'fixed')
                            <span class="text-xs font-black text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full">
                                ফিক্সড ৳ {{ number_format((float)$course->affiliate_commission_rate, 0) }}
                            </span>
                            @else
                            <span class="text-xs font-bold text-slate-600 bg-white border border-slate-200 px-2.5 py-0.5 rounded-full">
                                ডিফল্ট ({{ $stats['default_commission_rate'] }}%)
                            </span>
                            @endif
                        </div>

                        <h4 class="font-heading font-black text-base text-slate-900 leading-snug">{{ $course->title }}</h4>
                        
                        <div class="flex items-center gap-3 mt-2 text-xs font-mono">
                            <div>কোর্স ফি: <strong class="text-slate-900">৳ {{ number_format($salePrice, 0) }}</strong></div>
                            <div class="text-slate-400">•</div>
                            <div>আপনার আয়: <strong class="text-emerald-600 font-black">+ ৳ {{ number_format($calc['amount'], 2) }}</strong></div>
                        </div>
                    </div>

                    <!-- Direct Course Link Input & Copy -->
                    <div class="space-y-1.5 pt-3 border-t border-slate-200/80">
                        <span class="text-[10px] font-bold uppercase text-slate-400">কোর্সের সরাসরি রেফারেল লিংক:</span>
                        <div class="flex items-center gap-2">
                            <input type="text" readonly value="{{ $directUrl }}" 
                                   class="flex-1 px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-mono text-slate-600 truncate focus:outline-none select-all">
                            <button type="button" 
                                    @click="
                                        navigator.clipboard.writeText('{{ $directUrl }}');
                                        copiedDirect = {{ $course->id }};
                                        setTimeout(() => copiedDirect = null, 2500);
                                    "
                                    class="px-3.5 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shrink-0 transition-colors shadow-sm">
                                <span x-show="copiedDirect !== {{ $course->id }}">কপি</span>
                                <span x-show="copiedDirect === {{ $course->id }}" class="text-emerald-300 font-black">কপি হয়েছে ✓</span>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- TAB: Clicks & Telemetry -->
        <div x-show="activeTab === 'clicks_telemetry'" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
            <div class="space-y-1">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-black uppercase bg-blue-50 text-blue-700 border border-blue-200">
                    <span>📡 রিয়েল-টাইম রেফারেল ট্র্যাকিং</span>
                </div>
                <h3 class="font-heading font-black text-xl sm:text-2xl text-slate-950">
                    আপনার রেফারেল লিংক ক্লিক ও কুকি ট্র্যাকিং স্ট্যাটাস
                </h3>
                <p class="text-xs sm:text-sm text-slate-500">
                    কেউ আপনার লিংকে ক্লিক করলে ৩০ দিন পর্যন্ত সিস্টেম তাকে ট্র্যাক করে রাখে। এই ৩০ দিনের মধ্যে সে সাইনআপ বা কোর্স ভর্তি সম্পন্ন করলে স্বয়ংক্রিয়ভাবে কমিশন আপনার ওয়ালেটে জমা হবে।
                </p>
            </div>

            <!-- Sub Metrics -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                    <span class="text-xs font-bold text-slate-500 block mb-1">মোট লিংক ক্লিক</span>
                    <div class="font-mono font-black text-2xl text-slate-900">{{ $stats['total_clicks'] }} বার</div>
                </div>
                <div class="p-4 rounded-2xl bg-blue-50/50 border border-blue-200">
                    <span class="text-xs font-bold text-blue-700 block mb-1">সক্রিয় কুকি ট্র্যাকিং</span>
                    <div class="font-mono font-black text-2xl text-blue-600">{{ $stats['active_clicks'] }} টি</div>
                </div>
                <div class="p-4 rounded-2xl bg-emerald-50/50 border border-emerald-200">
                    <span class="text-xs font-bold text-emerald-700 block mb-1">সফল কোর্স এনরোল</span>
                    <div class="font-mono font-black text-2xl text-emerald-600">{{ $stats['converted_clicks'] }} টি</div>
                </div>
                <div class="p-4 rounded-2xl bg-purple-50/50 border border-purple-200">
                    <span class="text-xs font-bold text-purple-700 block mb-1">কনভার্শন রেট</span>
                    <div class="font-mono font-black text-2xl text-purple-600">{{ $stats['click_conversion_rate'] }}%</div>
                </div>
            </div>

            <!-- Recent Clicks Table -->
            <div class="overflow-x-auto -mx-6 sm:-mx-8">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-y border-slate-200 text-slate-600 font-extrabold uppercase text-[11px] tracking-wider">
                            <th class="py-3 px-6">ডিভাইস</th>
                            <th class="py-3 px-4">টার্গেট লিংক</th>
                            <th class="py-3 px-4">ক্লিকের সময়</th>
                            <th class="py-3 px-4">কুকি এক্সপায়ারি</th>
                            <th class="py-3 px-6 text-right">স্ট্যাটাস</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($recentClicks as $click)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-6 whitespace-nowrap">
                                <span class="font-bold text-slate-800">{{ $click->device_type }}</span>
                            </td>
                            <td class="py-3.5 px-4 max-w-xs truncate font-mono text-xs text-blue-600">
                                {{ $click->target_url }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap font-mono text-xs text-slate-500">
                                {{ $click->clicked_at ? $click->clicked_at->format('d M, h:i A') : '—' }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if($click->is_expired)
                                <span class="text-xs text-slate-400 font-bold">মেয়াদ শেষ</span>
                                @else
                                <span class="text-xs font-black text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full">
                                    {{ $click->time_remaining }}
                                </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-6 text-right whitespace-nowrap">
                                @if($click->is_converted)
                                <span class="px-2.5 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-800 border border-emerald-300">
                                    কোর্স ভর্তি সম্পন্ন ✓ (+ ৳ {{ number_format($click->commission_amount, 0) }})
                                </span>
                                @elseif(!$click->is_expired)
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-300">
                                    ট্র্যাকিং সক্রিয়
                                </span>
                                @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-500">
                                    মেয়াদ শেষ
                                </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-slate-400 text-xs">
                                আপনার রেফারেল লিংকে এখনও কোনো ক্লিক আসেনি। সোশ্যাল মিডিয়ায় লিংকটি শেয়ার করুন!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 1: Submit Client Project Lead Form -->
        <div x-show="activeTab === 'leads_form'" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
            <div class="space-y-1">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-black uppercase bg-pink-50 text-pink-700 border border-pink-200">
                    <span>💼 ক্লায়েন্টের কাজ আনুন ও হ্যান্ডসাম কমিশন পান</span>
                </div>
                <h3 class="font-heading font-black text-xl sm:text-2xl text-slate-950">
                    বাইরের কোনো ক্লায়েন্ট প্রজেক্ট বা কাজের লিড রেফার করুন
                </h3>
                <p class="text-xs sm:text-sm text-slate-500">
                    আপনার পরিচিত কোনো ব্যবসায়ী, প্রতিষ্ঠান বা ক্লায়েন্টের যদি লোগো, ওয়েবসাইট, ডিজিটাল মার্কেটিং বা ভিডিও এডিটিংয়ের কাজ থাকে, নিচে তার তথ্য সাবমিট করুন। মর্নিং-আইটি এজেন্সির এক্সপার্ট টিম ক্লায়েন্টের সাথে প্রজেক্ট নিয়ে কথা বলবে এবং ডিল কনফার্ম হলেই আপনার ওয়ালেটে কমিশন ট্রান্সফার করা হবে।
                </p>
            </div>

            <form method="POST" action="{{ route('student.affiliate.lead.submit') }}" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Client Name -->
                    <div>
                        <label for="client_name" class="block text-xs font-bold text-slate-700 mb-1.5">
                            ক্লায়েন্টের নাম বা প্রতিষ্ঠানের নাম <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="client_name" id="client_name" required value="{{ old('client_name') }}"
                               placeholder="যেমন: মোঃ রফিকুল ইসলাম / মেঘনা এন্টারপ্রাইজ"
                               class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500">
                    </div>

                    <!-- Client Phone / WhatsApp -->
                    <div>
                        <label for="client_phone" class="block text-xs font-bold text-slate-700 mb-1.5">
                            ক্লায়েন্টের মোবাইল বা হোয়াটসঅ্যাপ নাম্বার <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="client_phone" id="client_phone" required value="{{ old('client_phone') }}"
                               placeholder="যেমন: 01700000000"
                               class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500">
                    </div>

                    <!-- Service Type -->
                    <div>
                        <label for="service_type" class="block text-xs font-bold text-slate-700 mb-1.5">
                            কাজের ধরন বা সার্ভিস ক্যাটাগরি <span class="text-rose-500">*</span>
                        </label>
                        <select name="service_type" id="service_type" required
                                class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500 bg-white">
                            @foreach($services as $serv)
                            <option value="{{ $serv }}" {{ old('service_type') === $serv ? 'selected' : '' }}>{{ $serv }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Estimated Budget -->
                    <div>
                        <label for="estimated_budget" class="block text-xs font-bold text-slate-700 mb-1.5">
                            ক্লায়েন্টের আনুমানিক বাজেট (টাকা ৳)
                        </label>
                        <input type="number" name="estimated_budget" id="estimated_budget" value="{{ old('estimated_budget') }}"
                               placeholder="যেমন: 15000"
                               class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500 font-mono">
                    </div>
                </div>

                <!-- Project Title -->
                <div>
                    <label for="project_title" class="block text-xs font-bold text-slate-700 mb-1.5">
                        প্রজেক্টের শিরোনাম বা কাজের সারসংক্ষেপ <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="project_title" id="project_title" required value="{{ old('project_title') }}"
                           placeholder="যেমন: নতুন রেস্টুরেন্টের জন্য প্রিমিয়াম লোগো ও সোশ্যাল ব্যানার প্যাকেজ"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500">
                </div>

                <!-- Project Description -->
                <div>
                    <label for="project_description" class="block text-xs font-bold text-slate-700 mb-1.5">
                        কাজের বিস্তারিত বিবরণ ও ক্লায়েন্টের চাহিদা <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="project_description" id="project_description" rows="4" required
                              placeholder="ক্লায়েন্টের কাজ সম্পর্কে যা যা জানা আছে সংক্ষেপে লিখুন (যেমন: কী কী কাজ প্রয়োজন, ডেলিভারি ডেট ইত্যাদি)..."
                              class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500">{{ old('project_description') }}</textarea>
                </div>

                <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>লিড সাবমিটের পর মর্নিং-আইটি এজেন্সির ম্যানেজমেন্ট টিম সরাসরি ডিল পরিচালনা করবে।</span>
                    </div>

                    <button type="submit" class="px-8 py-3.5 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-extrabold text-sm shadow-lg shadow-pink-500/25 transition-all text-center">
                        🚀 ক্লায়েন্ট প্রজেক্ট লিড সাবমিট করুন
                    </button>
                </div>
            </form>
        </div>

        <!-- TAB 2: My Submitted Client Deals Table -->
        <div x-show="activeTab === 'my_leads'" x-cloak class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden space-y-4 p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="font-heading font-black text-lg text-slate-900">আমার সাবমিট করা প্রজেক্ট ডিল ও কাজের স্ট্যাটাস</h3>
                    <p class="text-xs text-slate-500">আপনার রেফার করা কাজের অগ্রগতি এবং অ্যাডমিন কর্তৃক ধার্যকৃত কমিশন দেখুন।</p>
                </div>
            </div>

            <div class="overflow-x-auto -mx-6">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-y border-slate-200 text-slate-600 font-extrabold uppercase text-[11px] tracking-wider">
                            <th class="py-3.5 px-6">প্রজেক্ট ও ক্লায়েন্ট</th>
                            <th class="py-3.5 px-4">কাজের ধরন</th>
                            <th class="py-3.5 px-4">আনুমানিক বাজেট</th>
                            <th class="py-3.5 px-4">ডিল ভ্যালু</th>
                            <th class="py-3.5 px-4">আপনার কমিশন</th>
                            <th class="py-3.5 px-4">স্ট্যাটাস</th>
                            <th class="py-3.5 px-6">অ্যাডমিন নোট</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($leads as $lead)
                        @php $badge = $lead->status_badge; @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-900 line-clamp-1">{{ $lead->project_title }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">
                                    ক্লায়েন্ট: <strong class="text-slate-700">{{ $lead->client_name }}</strong> ({{ $lead->client_phone }})
                                </div>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="text-xs text-slate-700">{{ $lead->service_type }}</span>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap font-mono text-slate-600">
                                ৳ {{ number_format($lead->estimated_budget, 0) }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap font-mono font-bold text-slate-900">
                                {{ $lead->deal_amount ? '৳ ' . number_format($lead->deal_amount, 0) : '—' }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap font-mono font-extrabold text-emerald-600">
                                {{ $lead->commission_amount > 0 ? '৳ ' . number_format($lead->commission_amount, 0) : 'চূড়ান্ত হওয়ার পর' }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-black border {{ $badge['bg'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-xs text-slate-500 max-w-xs truncate">
                                {{ $lead->admin_notes ?: 'এখনও কোনো নোট নেই।' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-slate-400 text-xs">
                                আপনি এখনও কোনো ক্লায়েন্ট প্রজেক্ট লিড সাবমিট করেননি। উপরের ফর্ম থেকে ক্লায়েন্টের কাজের বিবরণ দিন!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($leads->hasPages())
            <div class="pt-4 border-t border-slate-100">
                {{ $leads->links() }}
            </div>
            @endif
        </div>

        <!-- TAB 3: Commission Earnings History -->
        <div x-show="activeTab === 'commissions'" x-cloak class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden space-y-4 p-6">
            <div>
                <h3 class="font-heading font-black text-lg text-slate-900">আমার কমিশন আয়ের হিস্ট্রি ও ওয়ালেট ক্রেডিট লগ</h3>
                <p class="text-xs text-slate-500">কোর্স রেফারেল ও ক্লায়েন্ট প্রজেক্ট থেকে আপনার অ্যাকাউন্টে জমা হওয়া প্রতিটি কমিশনের তালিকা।</p>
            </div>

            <div class="overflow-x-auto -mx-6">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-y border-slate-200 text-slate-600 font-extrabold uppercase text-[11px] tracking-wider">
                            <th class="py-3.5 px-6">উৎস (Source)</th>
                            <th class="py-3.5 px-4">বিবরণ</th>
                            <th class="py-3.5 px-4">মোট সেলস/ডিল</th>
                            <th class="py-3.5 px-4">কমিশন রেট</th>
                            <th class="py-3.5 px-4">অর্জিত কমিশন</th>
                            <th class="py-3.5 px-4">ওয়ালেট স্ট্যাটাস</th>
                            <th class="py-3.5 px-6">তারিখ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($commissions as $comm)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-6 whitespace-nowrap">
                                @if($comm->source_type === 'course_admission')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-black bg-pink-50 text-pink-700 border border-pink-200">
                                    🎓 কোর্স ভর্তি রেফারেল
                                </span>
                                @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-black bg-blue-50 text-blue-700 border border-blue-200">
                                    💼 ক্লায়েন্ট প্রজেক্ট ডিল
                                </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-xs text-slate-700">
                                {{ $comm->notes }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap font-mono text-slate-700">
                                ৳ {{ number_format($comm->sale_amount, 0) }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap font-mono text-slate-600">
                                {{ number_format($comm->commission_rate, 1) }}%
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap font-mono font-black text-emerald-600 text-sm">
                                + ৳ {{ number_format($comm->commission_amount, 2) }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 border border-emerald-300">
                                    ওয়ালেটে জমা হয়েছে ✓
                                </span>
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap text-xs text-slate-400 font-mono">
                                {{ $comm->created_at->format('d M, Y') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-slate-400 text-xs">
                                এখনও কোনো কমিশন রেকর্ড জমা হয়নি। আপনার রেফারেল লিংক শেয়ার করুন অথবা ক্লায়েন্ট প্রজেক্ট সাবমিট করুন!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

</body>
</html>
