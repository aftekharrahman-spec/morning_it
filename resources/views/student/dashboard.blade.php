<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F8FAFC]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Dashboard — Morning-IT</title>
    <!-- Favicon (Morning-IT Official M Mark) -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=2">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">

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
<body class="h-full antialiased text-slate-800" x-data="{ sidebarOpen: false, submitModalOpen: false, selectedJobId: null, selectedJobTitle: '' }">

<div class="min-h-screen flex flex-col lg:flex-row p-3 sm:p-5 gap-4 sm:gap-5">

    <!-- 1. Left Sidebar Navigation (Matching Admin Portal Navy & Hot Pink Brand Aesthetic) -->
    @include('student.partials.sidebar')

    <!-- 2. Main Content Area -->
    <main class="flex-1 flex flex-col space-y-5 sm:space-y-6 min-w-0 w-full">
        
        <!-- Top App Bar & Profile Panel -->
        @include('student.partials.topbar', ['pageTitle' => 'Overview Dashboard'])

        <!-- Dashboard Body -->
        <div class="space-y-6">
            
            <!-- Dashboard Title & Quick Actions Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-sm">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-pink-100 text-pink-800 uppercase tracking-wider">Student Console</span>
                        <span class="text-xs text-slate-400 font-bold">•</span>
                        <span class="text-xs text-slate-500 font-medium">Session 2026-27</span>
                    </div>
                    <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">
                        স্বাগতম, {{ $user->name }}!
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500">
                        আপনার চলমান কোর্স, লাইভ ক্লাসের সময়সূচি, মাইক্রো জব টাস্ক এবং উপার্জিত রিওয়ার্ড ব্যালেন্স।
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    @if($hasApprovedAdmission)
                    <a href="{{ route('student.tasks') }}" class="px-5 py-3 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-xs shadow-lg shadow-pink-500/25 transition-all transform hover:scale-105 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>টাস্ক প্রুফ জমা দিন</span>
                    </a>
                    
                    @if($nextLiveClass)
                    <a href="{{ route('live-classes.join', $nextLiveClass->id) }}" target="_blank" class="px-5 py-3 rounded-2xl bg-[#0A1128] hover:bg-slate-800 text-white font-black text-xs shadow-md transition-all flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        <span>লাইভ ক্লাস জয়েন</span>
                    </a>
                    @endif
                    @else
                    <button type="button" @click="alert('আপনার কোর্স ভর্তি এখনো অ্যাডমিন ভেরিফিকেশনে রয়েছে। অ্যাডমিন অনুমোদন (Approve) করার পর লাইভ ক্লাস এবং মাইক্রো জব উন্মুক্ত হবে।')"
                            class="px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-500 font-bold text-xs flex items-center gap-2 transition-all cursor-not-allowed border border-slate-200">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>এক্সেস সংরক্ষিত (ভেরিফিকেশন পেন্ডিং)</span>
                    </button>
                    @endif
                </div>
            </div>

            <!-- Admission & Verification Status Banner (If Not Approved) -->
            @if(!$hasApprovedAdmission)
                @if($admissionStatus === 'pending')
                    <!-- 1. Admission Pending Verification Notice Box -->
                    <div class="p-6 sm:p-7 rounded-3xl bg-gradient-to-br from-amber-500/10 via-amber-50/50 to-orange-50/30 border-2 border-amber-300 shadow-sm space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5">
                                <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center font-black shadow-lg shadow-amber-500/30 shrink-0">
                                    <svg class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                </div>
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-heading font-black text-lg text-slate-900">কোর্স ভর্তি ও পেমেন্ট যাচাই প্রক্রিয়াধীন</h3>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-amber-200 text-amber-900 border border-amber-300">Pending Verification</span>
                                    </div>
                                    <p class="text-xs text-slate-600 font-medium">অ্যাডমিন প্যানেলে আপনার পেমেন্ট পর্যালোচনায় রয়েছে। অনুমোদন (Approve) করার পর সম্পূর্ণ সাইট এক্সেস খুলে যাবে।</p>
                                </div>
                            </div>

                            @php 
                                $siteWa = \App\Models\SiteSetting::get('site_whatsapp', '+8801700000000');
                                $cleanWa = preg_replace('/[^0-9]/', '', $siteWa);
                            @endphp
                            <div class="flex items-center gap-2">
                                <a href="https://wa.me/{{ $cleanWa }}" target="_blank"
                                   class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center gap-1.5 shadow-md shadow-emerald-600/20 transition-all">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.699c.983.54 1.776.84 2.802.84 3.18 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.774-5.766z"/></svg>
                                    <span>জরুরি যোগাযোগ (WhatsApp)</span>
                                </a>
                            </div>
                        </div>

                        @if($latestEnrollment)
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 bg-white/90 p-4 rounded-2xl border border-amber-200 text-xs">
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 block uppercase">কোর্সের নাম</span>
                                <span class="font-bold text-slate-800">{{ $latestEnrollment->course->title ?? 'অল-ইন-ওয়ান ফ্রিল্যান্সিং কোর্স' }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 block uppercase">পেমেন্ট মাধ্যম</span>
                                <span class="font-bold text-slate-800 uppercase">{{ $latestEnrollment->payment_method ?? 'bKash / Nagad' }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 block uppercase">কোর্স ফি</span>
                                <span class="font-bold text-pink-600 font-mono">৳ {{ number_format($latestEnrollment->amount, 0) }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 block uppercase">TxID / রিকোয়েস্ট আইডি</span>
                                <span class="font-mono text-slate-700 font-bold">{{ $latestEnrollment->transaction_id ?? 'N/A' }}</span>
                            </div>
                        </div>
                        @endif

                        <div class="text-xs text-amber-900 bg-amber-100/70 p-3 rounded-xl border border-amber-200 flex items-start gap-2">
                            <svg class="w-4 h-4 text-amber-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <span><strong>সুরক্ষিত এক্সেস কন্ট্রোল:</strong> আপনার পেমেন্ট ভেরিফিকেশন সম্পন্ন না হওয়া পর্যন্ত লাইভ ক্লাসের গুগল মিট লিংক এবং পেইড মাইক্রো জব প্যানেল সাময়িকভাবে লক থাকবে। অ্যাডমিন প্যানেল থেকে <strong>[Approve]</strong> করার সাথে সাথেই আপনার ফুল সাইট এক্সেস খুলে যাবে।</span>
                        </div>
                    </div>
                @elseif($admissionStatus === 'rejected')
                    <!-- 2. Admission Rejected Box -->
                    <div class="p-6 rounded-3xl bg-rose-50 border-2 border-rose-300 shadow-sm space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-rose-600 text-white flex items-center justify-center font-bold shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </div>
                            <div>
                                <h3 class="font-heading font-black text-base text-rose-950">ভর্তি আবেদন বাতিল (Rejected) করা হয়েছে</h3>
                                <p class="text-xs text-rose-700 font-medium">কারণ: {{ $latestEnrollment->notes ?? 'পেমেন্ট ভেরিফিকেশন সফল হয়নি।' }}</p>
                            </div>
                        </div>
                        <div class="pt-2">
                            <a href="{{ route('courses.index') }}" class="inline-flex px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs transition-colors">
                                সঠিক তথ্যে পুনরায় ভর্তি আবেদন করুন →
                            </a>
                        </div>
                    </div>
                @else
                    <!-- 3. Account Registered & Pending Approval Box -->
                    <div class="p-6 sm:p-7 rounded-3xl bg-gradient-to-br from-amber-500/10 via-amber-50/50 to-orange-50/30 border-2 border-amber-300 shadow-sm space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5">
                                <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center font-black shadow-lg shadow-amber-500/30 shrink-0">
                                    <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-heading font-black text-lg text-slate-900">অ্যাকাউন্ট অনুমোদন অপেক্ষমাণ (Pending Admin Approval)</h3>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-amber-200 text-amber-900 border border-amber-300">Awaiting Approval</span>
                                    </div>
                                    <p class="text-xs text-slate-600 font-medium">আপনার শিক্ষার্থী অ্যাকাউন্টটি রেজিস্ট্রেশন সম্পন্ন হয়েছে। অ্যাডমিন প্যানেল থেকে আপনার অ্যাকাউন্টটি যাচাই ও অনুমোদন (Approve) করার সাথে সাথেই মাইক্রো জব, লাইভ ক্লাস ও ওয়ালেট ফিচারগুলো সম্পূর্ণ আনলক হয়ে যাবে।</p>
                                </div>
                            </div>

                            @php 
                                $siteWa = \App\Models\SiteSetting::get('site_whatsapp', '+8801700000000');
                                $cleanWa = preg_replace('/[^0-9]/', '', $siteWa);
                            @endphp
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="https://wa.me/{{ $cleanWa }}" target="_blank"
                                   class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center gap-1.5 shadow-md shadow-emerald-600/20 transition-all">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.699c.983.54 1.776.84 2.802.84 3.18 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.774-5.766z"/></svg>
                                    <span>জরুরি যোগাযোগ (WhatsApp)</span>
                                </a>
                            </div>
                        </div>

                        <div class="text-xs text-amber-900 bg-amber-100/70 p-3.5 rounded-2xl border border-amber-200 flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-amber-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span><strong>এক্সেস নোটিশ:</strong> অনুমোদন পেন্ডিং থাকা অবস্থায় আপনি ড্যাশবোর্ড ও প্রোফাইল দেখতে পাবেন। অ্যাডমিন অনুমোদন দিলে মাইক্রো জব টাস্ক প্রুফ সাবমিশন ও লাইভ ক্লাসের লিঙ্ক স্বয়ংক্রিয়ভাবে সক্রিয় হবে।</span>
                        </div>
                    </div>
                @endif
            @endif

            <!-- Row 1: 4 Core Stat Cards (Matching Admin Portal Navy & Vibrant Gradient System) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                
                <!-- Card 1: Total Wallet Balance (Hot Pink & Dark Navy Theme) -->
                <div class="p-6 rounded-3xl bg-gradient-to-br from-slate-900 via-[#141E38] to-slate-950 text-white space-y-3 shadow-xl relative overflow-hidden group">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-black uppercase tracking-wider text-pink-400 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <span>ওয়ালেট ব্যালেন্স</span>
                        </span>
                        @if($hasApprovedAdmission)
                        <a href="{{ route('student.wallet') }}" class="w-8 h-8 rounded-xl bg-white/10 hover:bg-pink-500 text-white flex items-center justify-center transition-colors text-xs font-bold" title="উইথড্র রিকোয়েস্ট করুন">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        @else
                        <span class="w-8 h-8 rounded-xl bg-white/10 text-amber-300 flex items-center justify-center text-xs font-bold cursor-not-allowed" title="ভর্তি অনুমোদন প্রয়োজন">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </span>
                        @endif
                    </div>
                    <p class="font-heading font-black text-3xl sm:text-4xl text-white font-mono">
                        ৳ {{ number_format($wallet->balance, 2) }}
                    </p>
                    <div class="flex items-center justify-between text-[11px] text-slate-300 pt-1 border-t border-white/10">
                        <span>মোট উইথড্রয়েবল আয়</span>
                        @if($hasApprovedAdmission)
                        <a href="{{ route('student.wallet') }}" class="text-pink-400 font-bold hover:underline">উইথড্র →</a>
                        @else
                        <span class="text-amber-400 text-[10px] font-bold">ভেরিফিকেশন আবশ্যক</span>
                        @endif
                    </div>
                </div>

                <!-- Card 2: Running Micro Jobs -->
                <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 space-y-3 shadow-sm hover:border-pink-300 hover:shadow-md transition-all group">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-500 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                            <span>চলমান মাইক্রো জব</span>
                        </span>
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                    </div>
                    <p class="font-heading font-black text-3xl sm:text-4xl text-slate-950 font-mono">{{ $runningCount }}</p>
                    <p class="text-[11px] text-slate-400">সহজ টাস্ক সম্পন্ন করে আয় করুন</p>
                </div>

                <!-- Card 3: Completed & Approved Tasks -->
                <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 space-y-3 shadow-sm hover:border-emerald-300 hover:shadow-md transition-all group">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-500 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>অনুমোদিত সাবমিশন</span>
                        </span>
                        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                    </div>
                    <p class="font-heading font-black text-3xl sm:text-4xl text-slate-950 font-mono">{{ $completedCount }}</p>
                    <p class="text-[11px] text-emerald-600 font-bold">মেন্টর কর্তৃক ভেরিফাইড ও পেইড</p>
                </div>

                <!-- Card 4: Pending Review Proofs -->
                <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 space-y-3 shadow-sm hover:border-amber-300 hover:shadow-md transition-all group">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-500 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            <span>ভেরিফিকেশনে পেন্ডিং</span>
                        </span>
                        <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                    <p class="font-heading font-black text-3xl sm:text-4xl text-slate-950 font-mono">{{ $pendingCount }}</p>
                    <p class="text-[11px] text-amber-600 font-bold">মডারেশনে আছে (খুব দ্রুত চেক হবে)</p>
                </div>

            </div>

            <!-- Row 2: Live Interactive Class Session + Live Micro-Jobs Feed (Core Information Hub) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                
                <!-- Left: Live Class & Meeting Hub (7 Cols) -->
                <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border-2 border-slate-200/90 shadow-sm space-y-6">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-pink-500 to-rose-600 text-white flex items-center justify-center font-bold shadow-md shadow-pink-500/25">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <h3 class="font-heading font-black text-lg text-slate-950">লাইভ ইন্টারঅ্যাক্টিভ ক্লাস হাব</h3>
                                <p class="text-xs text-slate-500">Google Meet সরাসরি প্রশ্নোত্তর ও স্ক্রিনশেয়ারিং সেশন</p>
                            </div>
                        </div>

                        @if($hasApprovedAdmission)
                        <a href="{{ route('student.live-classes') }}" class="text-xs font-black text-[#E11D74] hover:underline flex items-center gap-1">
                            <span>সকল ক্লাস →</span>
                        </a>
                        @else
                        <span class="text-xs font-bold text-amber-600 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-xl flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            ভেরিফিকেশন পেন্ডিং
                        </span>
                        @endif
                    </div>

                    @if($nextLiveClass)
                    <!-- Next Active Class Banner -->
                    <div class="p-6 rounded-3xl bg-gradient-to-br from-[#0A1128] via-[#141E38] to-[#0A1128] text-white space-y-4 relative overflow-hidden border border-pink-500/30 shadow-lg">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 text-xs font-black uppercase tracking-wider">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                                <span>পরবর্তী নির্ধারিত ক্লাস</span>
                            </span>
                            <span class="text-xs text-slate-300 font-mono font-bold">{{ $nextLiveClass->batch_name ?? 'Batch All-Star' }}</span>
                        </div>

                        <div class="space-y-1.5">
                            <h4 class="font-heading font-black text-xl sm:text-2xl text-white leading-snug">
                                {{ $nextLiveClass->title }}
                            </h4>
                            <p class="text-xs text-slate-300 leading-relaxed">
                                {{ $nextLiveClass->description ?? 'প্রজেক্ট প্র্যাকটিস, ক্লায়েন্ট কমিউনিকেশন ও মার্কেটপ্লেস প্রবলেম সলভিং লাইভ সেশন।' }}
                            </p>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-2 text-xs border-t border-white/10">
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold uppercase">তারিখ ও সময়</span>
                                <strong class="text-white font-mono font-bold">{{ $nextLiveClass->start_at->format('d M, Y (h:i A)') }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold uppercase">মেন্টর / ট্রেইনার</span>
                                <strong class="text-pink-300 font-bold">{{ $nextLiveClass->instructor_name ?? 'Morning-IT Faculty' }}</strong>
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <span class="text-slate-400 block text-[10px] font-bold uppercase">ক্লাস মাধ্যম</span>
                                <strong class="text-emerald-400 font-bold">Google Meet Live</strong>
                            </div>
                        </div>

                        <div class="pt-2">
                            @if($hasApprovedAdmission)
                            <a href="{{ route('live-classes.join', $nextLiveClass->id) }}" target="_blank"
                               class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-xs sm:text-sm text-center flex items-center justify-center gap-2 shadow-xl shadow-pink-500/30 transition-all transform hover:scale-[1.02]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                <span>Google Meet ক্লাসে যোগ দিন (1-Click Join)</span>
                            </a>
                            @else
                            <div class="p-3.5 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-200 text-xs font-semibold text-center flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                <span>অ্যাডমিন কোর্স ভর্তি অনুমোদন করার সাথে সাথে ক্লাসের লিংক সক্রিয় হবে</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    @else
                    <div class="p-8 text-center bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200 space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-pink-50 text-[#E11D74] flex items-center justify-center mx-auto">
                            <svg class="w-6 h-6 text-[#E11D74]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <p class="text-slate-800 font-bold text-sm">বর্তমানে কোনো শিডিউল করা লাইভ ক্লাস নেই</p>
                        <p class="text-xs text-slate-400">নতুন ক্লাসের সময়সূচি নির্ধারিত হলে এখানে নোটিফিকেশন পাবেন।</p>
                    </div>
                    @endif

                    <!-- List of Upcoming 3 Sessions -->
                    @if(count($liveClasses) > 0)
                    <div class="space-y-3 pt-2">
                        <h4 class="text-xs font-black uppercase text-slate-400 tracking-wider">আসন্ন অন্যান্য ক্লাস সূচি:</h4>
                        <div class="space-y-2.5">
                            @foreach($liveClasses->take(3) as $lc)
                            <div class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70 hover:bg-slate-100/80 transition-colors">
                                <div class="space-y-0.5 max-w-[280px]">
                                    <h5 class="font-bold text-xs text-slate-900 truncate">{{ $lc->title }}</h5>
                                    <p class="text-[11px] text-slate-500">{{ $lc->instructor_name }} • <span class="font-mono text-pink-600 font-bold">{{ $lc->start_at->format('d M, h:i A') }}</span></p>
                                </div>
                                @if($hasApprovedAdmission)
                                <a href="{{ route('live-classes.join', $lc->id) }}" target="_blank" class="px-3.5 py-1.5 rounded-xl bg-white border border-slate-200 hover:border-pink-500 hover:text-pink-600 text-xs font-bold transition-colors">
                                    জয়েন লিংক →
                                </a>
                                @else
                                <span class="px-3.5 py-1.5 rounded-xl bg-slate-100 text-slate-400 text-xs font-bold flex items-center gap-1 cursor-not-allowed">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    লক করা
                                </span>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                </div>

                <!-- Right: Active Micro Jobs / Earning Opportunities (5 Cols) -->
                <div class="lg:col-span-5 bg-white rounded-3xl p-6 sm:p-7 border-2 border-slate-200/90 shadow-sm space-y-6">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-emerald-500 to-teal-600 text-white flex items-center justify-center font-bold shadow-md shadow-emerald-500/25">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <div>
                                <h3 class="font-heading font-black text-lg text-slate-950">মাইক্রো জব ও টাস্ক</h3>
                                <p class="text-xs text-slate-500">কাজ করুন এবং ওয়ালেটে টাকা আয় করুন</p>
                            </div>
                        </div>

                        @if($hasApprovedAdmission)
                        <a href="{{ route('student.tasks') }}" class="text-xs font-black text-[#E11D74] hover:underline">
                            সকল কাজ →
                        </a>
                        @else
                        <span class="text-xs font-bold text-amber-600 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-xl flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            ভেরিফিকেশন পেন্ডিং
                        </span>
                        @endif
                    </div>

                    <div class="space-y-3">
                        @forelse($availableTasks->take(4) as $task)
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 hover:border-pink-300 hover:bg-white hover:shadow-md transition-all space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="space-y-1">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-pink-100 text-pink-800">
                                        {{ $task->category }}
                                    </span>
                                    <h4 class="font-heading font-bold text-xs sm:text-sm text-slate-900 leading-snug">
                                        {{ $task->title }}
                                    </h4>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="font-heading font-black text-sm sm:text-base text-emerald-600 font-mono block">
                                        ৳ {{ number_format($task->reward_amount, 2) }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 font-bold">প্রতি সাবমিশন</span>
                                </div>
                            </div>

                            <p class="text-[11px] text-slate-500 line-clamp-2 leading-relaxed">
                                {{ $task->instructions }}
                            </p>

                            <div class="pt-1 flex items-center justify-between border-t border-slate-100">
                                <span class="text-[10px] text-slate-400 font-bold">
                                    স্লট বাকি: {{ max(0, $task->total_slots - $task->completed_slots) }} টি
                                </span>
                                @if($hasApprovedAdmission)
                                <a href="{{ route('student.tasks') }}" class="px-3 py-1.5 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-[11px] shadow-sm transition-all">
                                    কাজটি করুন →
                                </a>
                                @else
                                <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-400 font-bold text-[11px] flex items-center gap-1 cursor-not-allowed">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    লক করা
                                </span>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="p-8 text-center bg-slate-50 rounded-2xl text-slate-400 text-xs">
                            বর্তমানে নতুন কোনো মাইক্রো জব নেই। দ্রুত নতুন কাজ যুক্ত করা হবে।
                        </div>
                        @endforelse
                    </div>

                    @if($hasApprovedAdmission)
                    <a href="{{ route('student.tasks') }}" class="w-full py-3 rounded-2xl bg-slate-100 hover:bg-pink-50 hover:text-pink-600 text-slate-700 font-extrabold text-xs text-center block transition-all">
                        + সকল মাইক্রো জব এক্সপ্লোর করুন ({{ count($availableTasks) }} টি কাজ)
                    </a>
                    @else
                    <div class="w-full py-3 rounded-2xl bg-slate-50 border border-slate-200 text-slate-400 font-bold text-xs text-center flex items-center justify-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        ভর্তি অনুমোদন সম্পন্ন হলে মাইক্রো জব উন্মুক্ত হবে
                    </div>
                    @endif
                </div>

            </div>

            <!-- Row 3: Recent Submissions History & Course Info -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                
                <!-- Left: Recent Submissions Tracker (7 Cols) -->
                <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border-2 border-slate-200/90 shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="font-heading font-black text-lg text-slate-950">আমার সাম্প্রতিক সাবমিশন হিস্টোরি</h3>
                            <p class="text-xs text-slate-500">জমা দেওয়া প্রুফ ও রিওয়ার্ড অনুমোদনের লাইভ স্ট্যাটাস</p>
                        </div>
                        <a href="{{ route('student.submissions') }}" class="text-xs font-black text-[#E11D74] hover:underline">
                            সকল সাবমিশন →
                        </a>
                    </div>

                    @if(count($mySubmissions) > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-100 text-[11px] font-black text-slate-400 uppercase tracking-wider">
                                    <th class="py-2.5 px-3">টাস্ক শিরোনাম</th>
                                    <th class="py-2.5 px-3">তারিখ</th>
                                    <th class="py-2.5 px-3">রিওয়ার্ড</th>
                                    <th class="py-2.5 px-3 text-right">স্ট্যাটাস</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs font-medium">
                                @foreach($mySubmissions->take(5) as $sub)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-3 px-3">
                                        <p class="font-bold text-slate-900 truncate max-w-[200px]">{{ ($sub->microJob ?? $sub->job)?->title ?? 'Micro Task #' . $sub->job_id }}</p>
                                        <span class="text-[10px] text-slate-400">{{ ($sub->microJob ?? $sub->job)?->category ?? 'General' }}</span>
                                    </td>
                                    <td class="py-3 px-3 text-slate-500 font-mono text-[11px]">
                                        {{ $sub->created_at->format('d M, h:i A') }}
                                    </td>
                                    <td class="py-3 px-3 font-mono font-bold text-emerald-600">
                                        ৳ {{ number_format($sub->earned_amount ?? (($sub->microJob ?? $sub->job)?->reward_amount ?? 0), 2) }}
                                    </td>
                                    <td class="py-3 px-3 text-right">
                                        @if($sub->status === 'approved')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                <span>অনুমোদিত</span>
                                            </span>
                                        @elseif($sub->status === 'rejected')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-rose-50 text-rose-700 border border-rose-200">
                                                <span>বাতিল</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-50 text-amber-700 border border-amber-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                <span>মডারেশনে আছে</span>
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="p-8 text-center bg-slate-50 rounded-2xl text-slate-400 text-xs">
                        আপনি এখনও কোনো মাইক্রো জব টাস্ক সাবমিট করেননি।
                    </div>
                    @endif
                </div>

                <!-- Right: Academic Course & Lab Track (5 Cols) -->
                <div class="lg:col-span-5 bg-white rounded-3xl p-6 sm:p-7 border-2 border-slate-200/90 shadow-sm space-y-4">
                    <div class="border-b border-slate-100 pb-4">
                        <h3 class="font-heading font-black text-lg text-slate-950">আমার কোর্স ও ল্যাব ইনফরমেশন</h3>
                        <p class="text-xs text-slate-500">অফলাইন ক্যাম্পাস ও অনলাইন কারিকুলাম ট্র্যাকার</p>
                    </div>

                    <!-- Enrolled Program Card -->
                    <div class="p-5 rounded-2xl bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 text-white space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-pink-500/20 text-pink-300 border border-pink-500/40">
                                ১২ মাস মাস্টারকোর্স
                            </span>
                            <span class="text-xs text-emerald-400 font-bold">ভর্তি নিশ্চিত</span>
                        </div>
                        <h4 class="font-heading font-black text-base text-white">
                            All In One Freelancing Course
                        </h4>
                        <p class="text-xs text-slate-300 leading-relaxed">
                            চাঁপাইনবাবগঞ্জ সদর ল্যাব ওয়ার্কস্টেশন এক্সেস ও লাইভ গুগল মিট সাপোর্ট।
                        </p>
                        
                        <div class="grid grid-cols-3 gap-2 pt-2 border-t border-white/10 text-center text-xs">
                            <div class="p-2 rounded-xl bg-white/5">
                                <span class="text-slate-400 block text-[9px]">সময়কাল</span>
                                <strong class="font-bold text-white">১ বছর</strong>
                            </div>
                            <div class="p-2 rounded-xl bg-white/5">
                                <span class="text-slate-400 block text-[9px]">কোর স্কিল</span>
                                <strong class="font-bold text-pink-400">৬টি ট্র্যাক</strong>
                            </div>
                            <div class="p-2 rounded-xl bg-white/5">
                                <span class="text-slate-400 block text-[9px]">সাপোর্ট</span>
                                <strong class="font-bold text-emerald-400">২৪/৭ লাইফটাইম</strong>
                            </div>
                        </div>
                    </div>

                    <!-- 6 Major Modules Tags -->
                    <div class="space-y-2 pt-1">
                        <span class="text-[11px] font-black uppercase text-slate-400 tracking-wider block">অন্তর্ভুক্ত স্কিল মডিউল:</span>
                        <div class="flex flex-wrap gap-1.5 text-xs font-bold text-slate-700">
                            <span class="px-3 py-1 rounded-xl bg-pink-50 text-pink-800 border border-pink-200">লোগো ডিজাইন</span>
                            <span class="px-3 py-1 rounded-xl bg-blue-50 text-blue-800 border border-blue-200">গ্রাফিক ও UI</span>
                            <span class="px-3 py-1 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200">ডিজিটাল মার্কেটিং</span>
                            <span class="px-3 py-1 rounded-xl bg-purple-50 text-purple-800 border border-purple-200">ভিডিও এডিটিং</span>
                            <span class="px-3 py-1 rounded-xl bg-amber-50 text-amber-800 border border-amber-200">ভয়েস ওভার</span>
                            <span class="px-3 py-1 rounded-xl bg-teal-50 text-teal-800 border border-teal-200">স্পোকেন ইংলিশ</span>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Row 4: My Invoices & Receipts (আমার ইনভয়েস ও অফিসিয়াল রসিদ সমূহ) -->
            <div class="rounded-3xl bg-white p-6 sm:p-8 border-2 border-slate-200/90 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#E11D74] to-[#C51162] text-white flex items-center justify-center shrink-0 shadow-md shadow-pink-500/25">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-heading font-black text-lg text-slate-950">আমার ইনভয়েস ও মানি রিসিট (Invoices & Receipts)</h3>
                            <p class="text-xs text-slate-500">আপনার পরিশোধিত কোর্স ফি ও অনলাইন পেমেন্টের অফিসিয়াল ডিজিটাল রসিদ।</p>
                        </div>
                    </div>
                </div>

                @if(isset($myInvoices) && $myInvoices->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-[11px] font-black text-slate-400 uppercase tracking-wider">
                                <th class="py-2.5 px-3">ইনভয়েস নং</th>
                                <th class="py-2.5 px-3">কোর্স / বিবরণ</th>
                                <th class="py-2.5 px-3">তারিখ</th>
                                <th class="py-2.5 px-3">পরিমাণ</th>
                                <th class="py-2.5 px-3 text-center">স্ট্যাটাস</th>
                                <th class="py-2.5 px-3 text-right">ডাউনলোড / ভিউ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @foreach($myInvoices as $inv)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-3.5 px-3 font-mono font-bold text-[#E11D74]">
                                    {{ $inv->invoice_no }}
                                </td>
                                <td class="py-3.5 px-3">
                                    <p class="font-bold text-slate-900">{{ $inv->course->title ?? 'Course Admission' }}</p>
                                    <span class="text-[10px] text-slate-400 font-mono">Trx: {{ $inv->transaction_id ?? 'VERIFIED' }}</span>
                                </td>
                                <td class="py-3.5 px-3 font-mono text-slate-500">
                                    {{ ($inv->payment_date ?? $inv->created_at)->format('d M Y') }}
                                </td>
                                <td class="py-3.5 px-3 font-bold font-mono text-slate-950">
                                    ৳ {{ number_format($inv->amount, 2) }}
                                </td>
                                <td class="py-3.5 px-3 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase {{ $inv->status === 'paid' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $inv->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-3 text-right">
                                    <a href="{{ route('invoices.show', $inv->invoice_no) }}" target="_blank"
                                       class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-slate-900 hover:bg-[#E11D74] text-white font-bold text-[11px] transition-colors shadow-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <span>রসিদ দেখুন</span>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-6 text-slate-400 text-xs bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                    <p>আপনার কোনো ইনভয়েস রসিদ এখনো সংরক্ষিত নেই। কোর্স পেমেন্ট সম্পন্ন হলে এখানে অটোমেটিক যুক্ত হবে।</p>
                </div>
                @endif
            </div>

        </div>

    </main>

</div>

</body>
</html>
