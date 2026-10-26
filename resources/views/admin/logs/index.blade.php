@extends('layouts.admin')

@section('title', 'System Logs & Real-Time Monitor — Morning-IT Admin')

@section('content')
<div class="space-y-6" x-data="{ 
    tab: '{{ $tab }}',
    autoRefresh: false,
    refreshInterval: null,
    toggleAutoRefresh() {
        this.autoRefresh = !this.autoRefresh;
        if (this.autoRefresh) {
            this.refreshInterval = setInterval(() => {
                window.location.reload();
            }, 10000); // refresh every 10 seconds
        } else {
            clearInterval(this.refreshInterval);
        }
    }
}">

    <!-- Top Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-slate-900 to-slate-800 text-white flex items-center justify-center shadow-lg shadow-slate-900/20">
                <svg class="w-7 h-7 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-xl md:text-2xl font-black text-slate-800 font-heading">সিস্টেম ও লাইভ সিকিউরিটি লগস</h1>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-black bg-emerald-100 text-emerald-800">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>{{ $liveVisitorsCount }} Active Live</span>
                    </span>
                </div>
                <p class="text-xs md:text-sm text-slate-500 mt-0.5">
                    কে কোন আইপি ও ডিভাইস থেকে লগইন করছে, বর্তমানে ওয়েবসাইটে লাইভ কারা ভিজিট করছে এবং সফটওয়্যারের যাবতীয় অডিট লগ রিয়েল-টাইমে মনিটর করুন।
                </p>
            </div>
        </div>

        <!-- Quick Actions (Auto-Refresh, Export & Prune) -->
        <div class="flex flex-wrap items-center gap-3">
            <!-- Auto-Refresh Toggle Button -->
            <button type="button" @click="toggleAutoRefresh()" 
                    :class="autoRefresh ? 'bg-emerald-50 text-emerald-700 border-emerald-300 ring-2 ring-emerald-400/20' : 'bg-slate-100 text-slate-700 border-slate-200'"
                    class="px-3.5 py-2.5 rounded-2xl border text-xs font-bold transition-all flex items-center gap-2 shadow-xs">
                <span class="w-2 h-2 rounded-full" :class="autoRefresh ? 'bg-emerald-500 animate-ping' : 'bg-slate-400'"></span>
                <span x-text="autoRefresh ? 'Auto-Refresh: ON (10s)' : 'Auto-Refresh: OFF'"></span>
            </button>

            <!-- Export CSV Dropdown -->
            <div class="relative" x-data="{ open: false }">
                <button type="button" @click="open = !open" 
                        class="px-4 py-2.5 rounded-2xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 font-bold text-xs flex items-center gap-2 transition-all shadow-xs">
                    <svg class="w-4 h-4 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>CSV ডাউনলোড</span>
                    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" @click.outside="open = false" x-transition 
                     class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 text-xs">
                    <a href="{{ route('admin.logs.export', ['type' => 'auth']) }}" class="block px-4 py-2 text-slate-700 hover:bg-pink-50 hover:text-pink-600 font-bold">
                        🔐 লগইন লগ CSV
                    </a>
                    <a href="{{ route('admin.logs.export', ['type' => 'live']) }}" class="block px-4 py-2 text-slate-700 hover:bg-pink-50 hover:text-pink-600 font-bold">
                        🌐 লাইভ ভিজিটর CSV
                    </a>
                    <a href="{{ route('admin.logs.export', ['type' => 'all']) }}" class="block px-4 py-2 text-slate-700 hover:bg-pink-50 hover:text-pink-600 font-bold">
                        📋 সর্বমোট অডিট লগ CSV
                    </a>
                </div>
            </div>

            <!-- Prune Old Logs Form -->
            <form action="{{ route('admin.logs.prune') }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত যে ৩০ দিনের পুরাতন সমস্ত ট্রাফিক ও হিস্টোরি লগ মুছে ডাটাবেজ অপ্টিমাইজ করতে চান?');">
                @csrf
                <input type="hidden" name="days" value="30">
                <button type="submit" class="px-3.5 py-2.5 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition-colors flex items-center gap-1.5" title="Clean logs older than 30 days">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>ক্লিন লগস</span>
                </button>
            </form>
        </div>
    </div>

    <!-- 4 Key Analytics Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        
        <!-- 1. Live Active Visitors -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm relative overflow-hidden group hover:border-emerald-300 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black uppercase text-slate-400 tracking-wider">রিয়েল-টাইম লাইভ ভিজিটর</span>
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-3xl sm:text-4xl font-black text-emerald-600 font-heading">{{ $liveVisitorsCount }}</span>
                <span class="text-xs font-bold text-slate-400">জন এই মুহূর্তে সক্রিয়</span>
            </div>
            <div class="mt-2 text-[11px] text-slate-500 font-medium flex items-center gap-1">
                <svg class="w-3.5 h-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <span>গত ৫ মিনিটে পেজ ব্রাউজিং করছেন</span>
            </div>
        </div>

        <!-- 2. Active Logged-In Students/Users -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm relative overflow-hidden group hover:border-pink-300 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black uppercase text-slate-400 tracking-wider">অনলাইন শিক্ষার্থী ও ইউজার</span>
                <div class="w-8 h-8 rounded-xl bg-pink-100 text-pink-600 flex items-center justify-center font-black text-xs">
                    {{ $activeStudentsCount }}
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-3xl sm:text-4xl font-black text-[#E11D74] font-heading">{{ $activeStudentsCount }}</span>
                <span class="text-xs font-bold text-slate-400">জন লগইন অবস্থায়</span>
            </div>
            <div class="mt-2 text-[11px] text-slate-500 font-medium">
                <span>গত ১৫ মিনিটে সক্রিয় ড্যাশবোর্ড ট্রেইনি</span>
            </div>
        </div>

        <!-- 3. Successful Logins Today -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm relative overflow-hidden group hover:border-blue-300 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black uppercase text-slate-400 tracking-wider">আজকের সফল লগইন</span>
                <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-black text-xs">
                    ✓
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-3xl sm:text-4xl font-black text-slate-800 font-heading">{{ $todayLoginsCount }}</span>
                <span class="text-xs font-bold text-slate-400">বার লগইন হয়েছে</span>
            </div>
            <div class="mt-2 text-[11px] text-slate-500 font-medium">
                <span>আজ রাত ১২:০০ থেকে বর্তমান সময় পর্যন্ত</span>
            </div>
        </div>

        <!-- 4. Failed Login Attempts -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm relative overflow-hidden group hover:border-rose-300 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black uppercase text-slate-400 tracking-wider">ফেইল্ড লগইন চেষ্টা</span>
                <div class="w-8 h-8 rounded-xl {{ $todayFailedLoginsCount > 0 ? 'bg-rose-100 text-rose-600 animate-pulse' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center font-black text-xs">
                    !
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-3xl sm:text-4xl font-black {{ $todayFailedLoginsCount > 0 ? 'text-rose-600' : 'text-slate-800' }} font-heading">{{ $todayFailedLoginsCount }}</span>
                <span class="text-xs font-bold text-slate-400">ব্যর্থ চেষ্টা</span>
            </div>
            <div class="mt-2 text-[11px] {{ $todayFailedLoginsCount > 0 ? 'text-rose-600 font-bold' : 'text-slate-500 font-medium' }}">
                <span>{{ $todayFailedLoginsCount > 0 ? '⚠️ সিকিউরিটি অডিট চেক করুন' : 'কোনো সন্দেহভাজন অ্যাটেম্পট নেই' }}</span>
            </div>
        </div>

    </div>

    <!-- Real-time Popular Visited Pages & Device Distribution -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Left: Most Visited Pages Right Now -->
        <div class="lg:col-span-8 bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-pink-500"></span>
                    <h2 class="text-xs font-black uppercase text-slate-700 tracking-wider">জনপ্রিয় ও সক্রিয় পেজসমূহ (Top Active Pages)</h2>
                </div>
                <span class="text-[11px] font-bold text-slate-400">গত ২৪ ঘণ্টার ট্রাফিক</span>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($topPages as $page)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div class="min-w-0 flex-1">
                            <span class="text-xs font-black text-slate-800 block truncate">{{ $page->page_title ?: 'Morning-IT Page' }}</span>
                            <a href="{{ $page->url }}" target="_blank" class="text-[11px] text-pink-600 hover:underline truncate block">
                                {{ $page->url }}
                            </a>
                        </div>
                        <div class="text-right shrink-0 flex items-center gap-4">
                            <div>
                                <span class="text-xs font-black text-slate-800">{{ $page->total_hits }}</span>
                                <span class="text-[10px] text-slate-400 block">ভিউ</span>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-slate-600">{{ $page->unique_visitors }}</span>
                                <span class="text-[10px] text-slate-400 block">ইউনিক</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-6 text-center text-xs text-slate-400">
                        এখনও পর্যাপ্ত ট্রাফিক ডাটা জমা হয়নি।
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right: Device Breakdown Percentage -->
        <div class="lg:col-span-4 bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="text-xs font-black uppercase text-slate-700 tracking-wider">ভিজিটর ডিভাইস অনুপাত</h2>
                <span class="text-[11px] font-bold text-slate-400">আজকের ট্রাফিক</span>
            </div>

            <div class="space-y-4 pt-1">
                <!-- Desktop -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-slate-700 flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>Desktop / Laptop</span>
                        </span>
                        <span class="text-slate-900 font-extrabold">{{ $devicePercentages['Desktop'] }}%</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-[#E11D74] rounded-full" style="width: {{ $devicePercentages['Desktop'] }}%"></div>
                    </div>
                </div>

                <!-- Mobile -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-slate-700 flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            <span>Mobile Phone</span>
                        </span>
                        <span class="text-slate-900 font-extrabold">{{ $devicePercentages['Mobile'] }}%</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-indigo-500 rounded-full" style="width: {{ $devicePercentages['Mobile'] }}%"></div>
                    </div>
                </div>

                <!-- Tablet -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-slate-700 flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            <span>Tablet</span>
                        </span>
                        <span class="text-slate-900 font-extrabold">{{ $devicePercentages['Tablet'] }}%</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-amber-500 rounded-full" style="width: {{ $devicePercentages['Tablet'] }}%"></div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-400 font-medium">
                    <span>আজকের সর্বমোট পেজভিউ: <strong class="text-slate-700">{{ number_format($todayTotalHits) }}</strong> টি</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Navigation Tabs & Search Filter Form -->
    <div class="space-y-4">
        
        <!-- Tabs Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-2">
            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                <a href="{{ route('admin.logs.index', ['tab' => 'live']) }}" 
                   class="px-4 py-2.5 rounded-2xl text-xs font-black transition-all shrink-0 flex items-center gap-2 {{ $tab === 'live' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 {{ $liveVisitorsCount > 0 ? 'animate-pulse' : '' }}"></span>
                    <span>১. লাইভ ভিজিটর মনিটর (Live Stream)</span>
                </a>

                <a href="{{ route('admin.logs.index', ['tab' => 'auth']) }}" 
                   class="px-4 py-2.5 rounded-2xl text-xs font-black transition-all shrink-0 flex items-center gap-2 {{ $tab === 'auth' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <span>২. লগইন ও সিকিউরিটি লগ (Auth Logs)</span>
                </a>

                <a href="{{ route('admin.logs.index', ['tab' => 'all']) }}" 
                   class="px-4 py-2.5 rounded-2xl text-xs font-black transition-all shrink-0 flex items-center gap-2 {{ $tab === 'all' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                    <span>৩. সম্পূর্ণ সিস্টেম অডিট লগ (All Events)</span>
                </a>
            </div>

            <!-- Total Results Counter -->
            <span class="text-xs font-bold text-slate-400 shrink-0">
                @if($tab === 'live')
                    মোট রেকর্ড: {{ $liveVisitors->total() }} টি
                @elseif($tab === 'auth')
                    মোট লগ: {{ $authLogs->total() }} টি
                @else
                    মোট ইভেন্ট: {{ $systemLogs->total() }} টি
                @endif
            </span>
        </div>

        <!-- Filter Form -->
        <form method="GET" action="{{ route('admin.logs.index') }}" class="bg-white p-4 rounded-3xl border border-slate-100 shadow-sm flex flex-wrap items-center gap-3">
            <input type="hidden" name="tab" value="{{ $tab }}">

            <div class="flex-1 min-w-[200px] relative">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="আইপি, নাম, ইমেইল, অথবা পেজ URL দিয়ে খুঁজুন..." 
                       class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-pink-500">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            @if($tab !== 'live')
            <select name="status" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 focus:border-pink-500 focus:outline-none">
                <option value="">সকল স্ট্যাটাস</option>
                <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>✓ সফল (Success)</option>
                <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>✕ ব্যর্থ (Failed)</option>
                <option value="warning" {{ request('status') === 'warning' ? 'selected' : '' }}>⚠️ সতর্কতা (Warning)</option>
            </select>

            <select name="date" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 focus:border-pink-500 focus:outline-none">
                <option value="today" {{ request('date', 'today') === 'today' ? 'selected' : '' }}>আজকের (Today)</option>
                <option value="7days" {{ request('date') === '7days' ? 'selected' : '' }}>বিগত ৭ দিন</option>
                <option value="30days" {{ request('date') === '30days' ? 'selected' : '' }}>বিগত ৩০ দিন</option>
                <option value="all" {{ request('date') === 'all' ? 'selected' : '' }}>সর্বকালের (All Time)</option>
            </select>
            @endif

            <select name="device" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 focus:border-pink-500 focus:outline-none">
                <option value="">সকল ডিভাইস</option>
                <option value="Desktop" {{ request('device') === 'Desktop' ? 'selected' : '' }}>Desktop</option>
                <option value="Mobile" {{ request('device') === 'Mobile' ? 'selected' : '' }}>Mobile</option>
                <option value="Tablet" {{ request('device') === 'Tablet' ? 'selected' : '' }}>Tablet</option>
            </select>

            <button type="submit" class="px-5 py-2 rounded-xl bg-slate-900 hover:bg-[#E11D74] text-white font-bold text-xs transition-colors shadow-xs">
                ফিল্টার প্রয়োগ
            </button>

            @if(request()->anyFilled(['search', 'status', 'device']) || (request('date') && request('date') !== 'today'))
                <a href="{{ route('admin.logs.index', ['tab' => $tab]) }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs transition-colors">
                    রিসেট
                </a>
            @endif
        </form>

    </div>

    <!-- TAB 1: LIVE REAL-TIME VISITORS TABLE -->
    @if($tab === 'live')
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
                <h3 class="text-sm font-bold text-slate-800">রিয়েল-টাইম লাইভ ট্রাফিক স্ট্রিম</h3>
            </div>
            <span class="text-xs text-slate-400">প্রতি ৫ সেকেন্ড পর পর ভিজিটর স্টেট আপডেট হয়</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50/80 text-[11px] font-black uppercase text-slate-400 border-b border-slate-100 tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">স্ট্যাটাস</th>
                        <th class="py-3.5 px-4">ভিজিটর / ব্যবহারকারী</th>
                        <th class="py-3.5 px-4">বর্তমানে কোন পেজে আছেন</th>
                        <th class="py-3.5 px-4">আইপি ও অবস্থান</th>
                        <th class="py-3.5 px-4">ডিভাইস ও ব্রাউজার</th>
                        <th class="py-3.5 px-4">রেফারার</th>
                        <th class="py-3.5 px-4">হিটস</th>
                        <th class="py-3.5 px-4">সর্বশেষ সক্রিয়</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($liveVisitors as $visitor)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <!-- Status Beacon -->
                            <td class="py-3 px-4">
                                @if($visitor->is_active_now)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                                        <span>Live</span>
                                    </span>
                                @elseif($visitor->is_idle)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                        <span>Idle (<15m)</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-500">
                                        Left
                                    </span>
                                @endif
                            </td>

                            <!-- User Info -->
                            <td class="py-3 px-4">
                                @if($visitor->user_id)
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-full bg-pink-100 text-[#E11D74] font-black text-xs flex items-center justify-center shrink-0">
                                            {{ mb_substr($visitor->user_name ?: 'U', 0, 1) }}
                                        </div>
                                        <div>
                                            <span class="font-extrabold text-slate-800 block">{{ $visitor->user_name }}</span>
                                            <span class="text-[10px] text-slate-400 font-mono">{{ $visitor->user_email }}</span>
                                        </div>
                                    </div>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-bold text-[11px]">
                                        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        <span>Guest Visitor</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Current URL / Page -->
                            <td class="py-3 px-4 max-w-xs">
                                <span class="font-bold text-slate-800 block truncate" title="{{ $visitor->page_title }}">{{ $visitor->page_title ?: 'Site Page' }}</span>
                                <a href="{{ $visitor->url }}" target="_blank" class="text-[10px] text-pink-600 hover:underline truncate block" title="{{ $visitor->url }}">
                                    {{ $visitor->url }}
                                </a>
                            </td>

                            <!-- IP & Location -->
                            <td class="py-3 px-4">
                                <span class="font-mono font-bold text-slate-700 block text-[11px]">{{ $visitor->ip_address }}</span>
                                <span class="text-[10px] text-slate-400">{{ $visitor->location ?: 'Bangladesh' }}</span>
                            </td>

                            <!-- Device & Browser -->
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-800 block text-[11px]">{{ $visitor->browser }} on {{ $visitor->platform }}</span>
                                <span class="text-[10px] text-slate-400 font-medium">{{ $visitor->device }}</span>
                            </td>

                            <!-- Referrer -->
                            <td class="py-3 px-4 max-w-[150px] truncate text-[11px] text-slate-500" title="{{ $visitor->referrer }}">
                                {{ $visitor->referrer ? parse_url($visitor->referrer, PHP_URL_HOST) ?? 'Direct Visit' : 'Direct / Organic' }}
                            </td>

                            <!-- Hits -->
                            <td class="py-3 px-4 font-mono font-bold text-slate-700">
                                {{ $visitor->hits_count }}
                            </td>

                            <!-- Last Active -->
                            <td class="py-3 px-4 text-slate-500 font-medium">
                                {{ $visitor->last_activity_at ? $visitor->last_activity_at->diffForHumans() : 'Just now' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-xs text-slate-400">
                                কোনো লাইভ ভিজিটর পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $liveVisitors->links() }}
        </div>
    </div>
    @endif

    <!-- TAB 2: AUTHENTICATION / LOGIN AUDIT LOGS -->
    @if($tab === 'auth')
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">লগইন হিস্টোরি ও সিকিউরিটি ভেরিফিকেশন লগস</h3>
            <span class="text-xs text-slate-400">কে কখন কোন আইপি থেকে লগইন করেছে তার সার্বিক রেকর্ড</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50/80 text-[11px] font-black uppercase text-slate-400 border-b border-slate-100 tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">সময়</th>
                        <th class="py-3.5 px-4">স্ট্যাটাস</th>
                        <th class="py-3.5 px-4">ইভেন্ট ও অ্যাকশন</th>
                        <th class="py-3.5 px-4">ইউজার তথ্য</th>
                        <th class="py-3.5 px-4">আইপি ও অবস্থান</th>
                        <th class="py-3.5 px-4">ডিভাইস ও ব্রাউজার</th>
                        <th class="py-3.5 px-4">বিস্তারিত নোট</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($authLogs as $log)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <!-- Time -->
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-800 block text-[11px]">{{ $log->created_at->format('d M, Y h:i:s A') }}</span>
                                <span class="text-[10px] text-slate-400">{{ $log->created_at->diffForHumans() }}</span>
                            </td>

                            <!-- Status -->
                            <td class="py-3 px-4">
                                @if($log->status === 'success')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800">
                                        ✓ Success
                                    </span>
                                @elseif($log->status === 'failed')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-rose-100 text-rose-800">
                                        ✕ Failed
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800">
                                        {{ ucfirst($log->status) }}
                                    </span>
                                @endif
                            </td>

                            <!-- Event Action -->
                            <td class="py-3 px-4">
                                <span class="font-extrabold text-slate-800 block">{{ $log->action }}</span>
                                <span class="text-[10px] font-mono text-slate-400">{{ $log->event_type }}</span>
                            </td>

                            <!-- User Info -->
                            <td class="py-3 px-4">
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-bold text-slate-800">{{ $log->user_name ?: 'Unknown' }}</span>
                                        @if($log->user_role)
                                            <span class="px-1.5 py-0.2 rounded text-[9px] font-black uppercase {{ $log->user_role === 'admin' ? 'bg-pink-100 text-pink-700' : 'bg-slate-100 text-slate-600' }}">
                                                {{ $log->user_role }}
                                            </span>
                                        @endif
                                    </div>
                                    <span class="text-[10px] text-slate-500 font-mono block">{{ $log->user_email ?: 'N/A' }}</span>
                                </div>
                            </td>

                            <!-- IP & Location -->
                            <td class="py-3 px-4">
                                <span class="font-mono font-bold text-slate-800 block text-[11px]">{{ $log->ip_address }}</span>
                                <span class="text-[10px] text-slate-400">{{ $log->location ?: 'Bangladesh' }}</span>
                            </td>

                            <!-- Device & Browser -->
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-800 block text-[11px]">{{ $log->browser }} on {{ $log->platform }}</span>
                                <span class="text-[10px] text-slate-400 font-medium">{{ $log->device }}</span>
                            </td>

                            <!-- Description -->
                            <td class="py-3 px-4 text-slate-600 max-w-xs">
                                <p class="text-[11px] leading-relaxed">{{ $log->description }}</p>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-xs text-slate-400">
                                কোনো লগইন রেকর্ড পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $authLogs->links() }}
        </div>
    </div>
    @endif

    <!-- TAB 3: ALL SYSTEM ACTIVITY LOGS -->
    @if($tab === 'all')
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">সার্বিক সিস্টেম ও সিকিউরিটি অডিট ট্রেল</h3>
            <span class="text-xs text-slate-400">অ্যাপ্লিকেশনের প্রতিটি পরিবর্তন ও অ্যাক্টিভিটি</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50/80 text-[11px] font-black uppercase text-slate-400 border-b border-slate-100 tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">সময়</th>
                        <th class="py-3.5 px-4">অ্যাকশন</th>
                        <th class="py-3.5 px-4">ব্যবহারকারী</th>
                        <th class="py-3.5 px-4">আইপি অ্যাড্রেস</th>
                        <th class="py-3.5 px-4">ডিভাইস / ওএস</th>
                        <th class="py-3.5 px-4">ইউআরএল / এন্ডপয়েন্ট</th>
                        <th class="py-3.5 px-4">বিবরণ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($systemLogs as $sLog)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-800 block text-[11px]">{{ $sLog->created_at->format('d M, Y h:i A') }}</span>
                                <span class="text-[10px] text-slate-400">{{ $sLog->created_at->diffForHumans() }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-extrabold text-slate-800 block">{{ $sLog->action }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $sLog->event_type }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-800 block">{{ $sLog->user_name ?: 'System' }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $sLog->user_email ?: 'N/A' }}</span>
                            </td>
                            <td class="py-3 px-4 font-mono font-bold text-slate-700">
                                {{ $sLog->ip_address }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-700">{{ $sLog->browser }}</span>
                                <span class="text-[10px] text-slate-400 block">{{ $sLog->platform }} ({{ $sLog->device }})</span>
                            </td>
                            <td class="py-3 px-4 max-w-[180px] truncate font-mono text-[10px] text-slate-500">
                                {{ $sLog->url }}
                            </td>
                            <td class="py-3 px-4 max-w-xs text-[11px] text-slate-600">
                                {{ $sLog->description }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-xs text-slate-400">
                                কোনো অডিট রেকর্ড পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $systemLogs->links() }}
        </div>
    </div>
    @endif

</div>
@endsection
