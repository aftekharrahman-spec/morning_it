@extends('layouts.admin')

@section('title', 'Affiliates & Client Leads — Morning-IT Admin')

@section('content')
<div class="space-y-6" x-data="{ 
    payModal: false, 
    activeLead: null, 
    dealAmount: 0, 
    commissionAmount: 0,
    calculateCommission() {
        this.commissionAmount = Math.round((this.dealAmount * 10) / 100);
    },
    courseModal: false,
    selectedCourse: null,
    commissionType: 'default',
    commissionRate: '',
    openCourseModal(course) {
        this.selectedCourse = course;
        this.commissionType = course.affiliate_commission_type || 'default';
        this.commissionRate = course.affiliate_commission_rate !== null ? course.affiliate_commission_rate : '';
        this.courseModal = true;
    }
}">

    <!-- Top Header & Filter Pills -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">
                <span>Admin</span>
                <span>/</span>
                <span class="text-pink-600">Affiliate & Partner Leads</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-900 tracking-tight">
                অ্যাফিলিয়েট ও ক্লায়েন্ট প্রজেক্ট লিড ম্যানেজমেন্ট
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                শিক্ষার্থীদের আনা ক্লায়েন্টের কাজের ডিল পরিচালনা করুন এবং সফল প্রজেক্টের কমিশন সরাসরি শিক্ষার্থীর ওয়ালেটে পে করুন।
            </p>
        </div>

        <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
            <a href="{{ route('admin.affiliates.index', ['status' => 'all']) }}" 
               class="px-4 py-2 rounded-2xl text-xs font-bold whitespace-nowrap {{ request('status') === 'all' || !request('status') ? 'bg-[#0A1128] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition-all">
                সকল লিড ({{ $stats['total_leads'] }})
            </a>
            <a href="{{ route('admin.affiliates.index', ['status' => 'pending']) }}" 
               class="px-4 py-2 rounded-2xl text-xs font-bold whitespace-nowrap {{ request('status') === 'pending' ? 'bg-amber-500 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-amber-50 hover:text-amber-700' }} transition-all">
                পেন্ডিং ({{ $stats['pending_leads'] }})
            </a>
            <a href="{{ route('admin.affiliates.index', ['status' => 'in_progress']) }}" 
               class="px-4 py-2 rounded-2xl text-xs font-bold whitespace-nowrap {{ request('status') === 'in_progress' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-blue-50 hover:text-blue-700' }} transition-all">
                চলমান ডিল ({{ $stats['in_progress_leads'] }})
            </a>
            <a href="{{ route('admin.affiliates.index', ['status' => 'completed_paid']) }}" 
               class="px-4 py-2 rounded-2xl text-xs font-bold whitespace-nowrap {{ request('status') === 'completed_paid' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }} transition-all">
                সম্পন্ন ও পেইড ({{ $stats['completed_deals'] }})
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-xs font-extrabold flex items-center gap-2 shadow-sm">
        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('info'))
    <div class="p-4 rounded-2xl bg-blue-50 border-2 border-blue-300 text-blue-900 text-xs font-extrabold flex items-center gap-2 shadow-sm">
        <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>{{ session('info') }}</span>
    </div>
    @endif

    <!-- 4 KPI Metrics Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-500 block mb-1">মোট সাবমিট করা লিড</span>
            <div class="font-mono font-black text-2xl text-slate-900">{{ $stats['total_leads'] }} টি</div>
            <p class="text-[11px] text-slate-400 mt-1">শিক্ষার্থীদের আনা ক্লায়েন্টের কাজ</p>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-500 block mb-1">পেন্ডিং ডিল আলোচনা</span>
            <div class="font-mono font-black text-2xl text-amber-600">{{ $stats['pending_leads'] }} টি</div>
            <p class="text-[11px] text-slate-400 mt-1">রিভিউ ও ডিল ফাইনাল করা বাকি</p>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-500 block mb-1">মোট সম্পন্ন প্রজেক্ট ভলিউম</span>
            <div class="font-mono font-black text-2xl text-blue-600">৳ {{ number_format($stats['total_deal_volume'], 0) }}</div>
            <p class="text-[11px] text-slate-400 mt-1">সফল ডিলের ক্লায়েন্ট ইনভয়েস ভ্যালু</p>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-500 block mb-1">মোট পেইড অ্যাফিলিয়েট কমিশন</span>
            <div class="font-mono font-black text-2xl text-emerald-600">৳ {{ number_format($stats['total_paid_commissions'], 0) }}</div>
            <p class="text-[11px] text-slate-400 mt-1">শিক্ষার্থীদের ওয়ালেটে পে করা হয়েছে</p>
        </div>
    </div>

    <!-- Course Commission Rates & Global Policy Management Hub -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden p-6 space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-2.5 h-2.5 rounded-full bg-pink-500 animate-pulse"></span>
                    <span class="text-[11px] font-black uppercase tracking-wider text-pink-600">Dynamic Commission Controller</span>
                </div>
                <h3 class="font-heading font-black text-xl text-slate-900">কোর্স ভিত্তিক রেফারেল কমিশন পলিসি ও রেট কনফিগারেশন</h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    প্রতিটি কোর্সে রেফার করলে কত শতাংশ (%) বা নির্দিষ্ট কত টাকা (৳) ওয়ালেটে অটো যোগ হবে তা অ্যাডমিন এখান থেকে সরাসরি ফিক্স করতে পারবেন।
                </p>
            </div>

            <!-- Global Default Rate Form -->
            <form method="POST" action="{{ route('admin.affiliates.settings') }}" class="flex items-center gap-2 bg-slate-50 p-2.5 rounded-2xl border border-slate-200 shrink-0">
                @csrf
                <div class="text-xs font-bold text-slate-700 whitespace-nowrap pl-2">গ্লোবাল ডিফল্ট:</div>
                <div class="relative">
                    <input type="number" step="0.5" min="1" max="100" name="affiliate_course_commission_percent" 
                           value="{{ old('affiliate_course_commission_percent', $currentCommissionPercent) }}" 
                           class="w-24 px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-mono font-black text-slate-900 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500 text-right pr-6 bg-white">
                    <span class="absolute right-2.5 top-1.5 text-xs text-slate-400 font-bold">%</span>
                </div>
                <button type="submit" class="px-4 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-sm transition-all">
                    আপডেট
                </button>
            </form>
        </div>

        <!-- Course Table -->
        <div class="overflow-x-auto -mx-6">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50 border-y border-slate-200 text-slate-600 font-extrabold uppercase text-[11px] tracking-wider">
                        <th class="py-3.5 px-6">কোর্সের নাম ও বিবরণ</th>
                        <th class="py-3.5 px-4">কোর্সের মূল্য (Fee)</th>
                        <th class="py-3.5 px-4">সক্রিয় কমিশন পলিসি</th>
                        <th class="py-3.5 px-4">রেফারেলের সম্ভাব্য আয় (Per Sale)</th>
                        <th class="py-3.5 px-6 text-right">অ্যাডমিন অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($courses as $course)
                    @php
                        $effectivePrice = (float) ($course->discount_price ?? $course->price ?? 0);
                        $calc = $course->calculateAffiliateCommission($effectivePrice);
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <!-- Course Info -->
                        <td class="py-4 px-6">
                            <div class="font-bold text-slate-900 text-sm">{{ $course->title }}</div>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-[10px] font-black uppercase px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $course->category ?? 'Mastercourse' }}</span>
                                <span class="text-[11px] text-slate-400 font-mono">Slug: {{ $course->slug }}</span>
                            </div>
                        </td>

                        <!-- Course Fee -->
                        <td class="py-4 px-4 whitespace-nowrap font-mono">
                            @if($course->discount_price && $course->discount_price < $course->price)
                            <div class="font-black text-slate-900 text-sm">৳ {{ number_format($course->discount_price, 0) }}</div>
                            <del class="text-[11px] text-slate-400">৳ {{ number_format($course->price, 0) }}</del>
                            @else
                            <div class="font-black text-slate-900 text-sm">৳ {{ number_format($course->price, 0) }}</div>
                            @endif
                        </td>

                        <!-- Policy Type Badge -->
                        <td class="py-4 px-4 whitespace-nowrap">
                            @if($course->affiliate_commission_type === 'percent')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-purple-50 text-purple-700 border border-purple-200">
                                <svg class="w-3.5 h-3.5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                                <span>কাস্টম {{ (float)$course->affiliate_commission_rate }}% কমিশন</span>
                            </span>
                            @elseif($course->affiliate_commission_type === 'fixed')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>ফিক্সড ৳ {{ number_format((float)$course->affiliate_commission_rate, 0) }} কমিশন</span>
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                <span>গ্লোবাল ডিফল্ট ({{ $currentCommissionPercent }}%)</span>
                            </span>
                            @endif
                        </td>

                        <!-- Calculated Commission Amount -->
                        <td class="py-4 px-4 whitespace-nowrap font-mono">
                            <div class="font-black text-emerald-600 text-base">
                                + ৳ {{ number_format($calc['amount'], 2) }}
                            </div>
                            <span class="text-[10px] text-slate-400">{{ $calc['label'] }}</span>
                        </td>

                        <!-- Action Button -->
                        <td class="py-4 px-6 text-right whitespace-nowrap">
                            <button type="button" 
                                    @click="openCourseModal({{ json_encode($course) }})" 
                                    class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-sm flex items-center gap-1.5 ml-auto transition-all">
                                <svg class="w-3.5 h-3.5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                <span>কমিশন রেট পরিবর্তন</span>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-10 text-slate-400 text-xs">
                            কোনো কোর্স পাওয়া যায়নি।
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Live Referral Link Telemetry & Tracking Center -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden p-6 space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-[11px] font-black uppercase tracking-wider text-emerald-600">Live Telemetry & Tracking Engine</span>
                </div>
                <h3 class="font-heading font-black text-xl text-slate-900">লাইভ রেফারেল লিংক ট্র্যাকিং ও এনরোলমেন্ট স্ট্যাটাস</h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    কে কোন লিংকে রেফার করেছে, কোন ডিভাইস থেকে ভিজিট হয়েছে, ৩০ দিনের কুকির মেয়াদ কখন শেষ হবে এবং কেউ কোর্স এনরোল করেছে কিনা তা রিয়েল-টাইমে দেখুন।
                </p>
            </div>

            <!-- Filter Badges -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
                <a href="{{ route('admin.affiliates.index', ['click_status' => 'all']) }}" 
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold whitespace-nowrap {{ request('click_status') === 'all' || !request('click_status') ? 'bg-[#0A1128] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition-all">
                    সকল ক্লিক ({{ $clickStats['total_clicks'] }})
                </a>
                <a href="{{ route('admin.affiliates.index', ['click_status' => 'converted']) }}" 
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold whitespace-nowrap {{ request('click_status') === 'converted' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }} transition-all">
                    এনরোল সম্পন্ন ({{ $clickStats['converted_enrollments'] }})
                </a>
                <a href="{{ route('admin.affiliates.index', ['click_status' => 'active']) }}" 
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold whitespace-nowrap {{ request('click_status') === 'active' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-blue-50 hover:text-blue-700' }} transition-all">
                    সক্রিয় ট্র্যাকিং ({{ $clickStats['active_tracking'] }})
                </a>
                <a href="{{ route('admin.affiliates.index', ['click_status' => 'expired']) }}" 
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold whitespace-nowrap {{ request('click_status') === 'expired' ? 'bg-slate-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition-all">
                    মেয়াদ শেষ ({{ $clickStats['expired_clicks'] }})
                </a>
            </div>
        </div>

        <!-- Telemetry Sub-KPIs Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 bg-slate-50 p-4 rounded-2xl border border-slate-200">
            <div>
                <span class="text-[11px] font-bold text-slate-500 block">মোট লিংক ক্লিক</span>
                <span class="font-mono font-black text-xl text-slate-900">{{ $clickStats['total_clicks'] }} বার</span>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-500 block">সক্রিয় ৩০-দিনের কুকি</span>
                <span class="font-mono font-black text-xl text-blue-600">{{ $clickStats['active_tracking'] }} টি</span>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-500 block">সফল কোর্স এনরোল</span>
                <span class="font-mono font-black text-xl text-emerald-600">{{ $clickStats['converted_enrollments'] }} টি</span>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-500 block">টেলিমেট্রি থেকে পে কমিশন</span>
                <span class="font-mono font-black text-xl text-pink-600">৳ {{ number_format($clickStats['total_telemetry_commission'], 0) }}</span>
            </div>
        </div>

        <!-- Telemetry Search Form -->
        <form method="GET" action="{{ route('admin.affiliates.index') }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <input type="hidden" name="click_status" value="{{ request('click_status', 'all') }}">
            <div class="relative flex-1 max-w-md">
                <input type="text" name="click_search" value="{{ request('click_search') }}" 
                       placeholder="শিক্ষার্থীর নাম, রেফারেল কোড, IP বা টার্গেট লিংক খুঁজুন..." 
                       class="w-full pl-9 pr-4 py-2 rounded-2xl border border-slate-200 text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition-colors">
                    ফিল্টার করুন
                </button>
                @if(request('click_search') || request('click_status'))
                <a href="{{ route('admin.affiliates.index') }}" class="px-3 py-2 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold">
                    রিসেট
                </a>
                @endif
            </div>
        </form>

        <!-- Telemetry Table -->
        <div class="overflow-x-auto -mx-6">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50 border-y border-slate-200 text-slate-600 font-extrabold uppercase text-[11px] tracking-wider">
                        <th class="py-3.5 px-6">রেফারকারী শিক্ষার্থী</th>
                        <th class="py-3.5 px-4">ভিজিটর ও ডিভাইস</th>
                        <th class="py-3.5 px-4">টার্গেট লিংক (Target URL)</th>
                        <th class="py-3.5 px-4">ক্লিকের সময়</th>
                        <th class="py-3.5 px-4">কুকি এক্সপায়ারি ডেট</th>
                        <th class="py-3.5 px-6 text-right">এনরোলমেন্ট ও কনভার্শন স্ট্যাটাস</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($linkClicks as $click)
                    @php 
                        $badge = $click->status_badge;
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <!-- Referrer Student -->
                        <td class="py-4 px-6">
                            <div class="font-bold text-slate-900">{{ $click->affiliate?->name ?? 'Student #' . $click->affiliate_id }}</div>
                            <div class="text-[11px] text-slate-400 font-mono">{{ $click->affiliate?->phone ?? $click->affiliate?->email ?? 'N/A' }}</div>
                            <span class="inline-block mt-1 font-mono text-[10px] px-2 py-0.5 rounded bg-pink-50 text-pink-700 font-black">
                                REF: {{ $click->affiliate_code }}
                            </span>
                        </td>

                        <!-- Visitor & Device -->
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-1.5 mb-1">
                                @if(strtolower($click->device_type) === 'mobile')
                                <span class="px-2 py-0.5 rounded text-[10px] font-black bg-blue-50 text-blue-700 border border-blue-200">📱 Mobile</span>
                                @elseif(strtolower($click->device_type) === 'tablet')
                                <span class="px-2 py-0.5 rounded text-[10px] font-black bg-indigo-50 text-indigo-700 border border-indigo-200">📱 Tablet</span>
                                @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-black bg-slate-100 text-slate-700 border border-slate-200">💻 Desktop</span>
                                @endif
                            </div>
                            <span class="font-mono text-[11px] text-slate-500 block">IP: {{ $click->ip_address }}</span>
                        </td>

                        <!-- Target URL -->
                        <td class="py-4 px-4 max-w-xs">
                            <a href="{{ $click->target_url }}" target="_blank" class="text-xs text-blue-600 hover:underline font-mono truncate block max-w-[200px]" title="{{ $click->target_url }}">
                                {{ $click->target_url }}
                            </a>
                        </td>

                        <!-- Clicked At -->
                        <td class="py-4 px-4 whitespace-nowrap font-mono text-xs text-slate-600">
                            <div>{{ $click->clicked_at ? $click->clicked_at->format('d M Y') : '—' }}</div>
                            <div class="text-[10px] text-slate-400">{{ $click->clicked_at ? $click->clicked_at->format('h:i A') : '' }}</div>
                        </td>

                        <!-- Cookie Expiry & Countdown -->
                        <td class="py-4 px-4 whitespace-nowrap">
                            <div class="font-mono text-xs font-bold {{ $click->is_expired ? 'text-slate-400' : 'text-slate-800' }}">
                                {{ $click->expires_at ? $click->expires_at->format('d M Y, h:i A') : 'অসীম' }}
                            </div>
                            <div class="mt-0.5">
                                @if($click->is_expired)
                                <span class="inline-block text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-500">
                                    মেয়াদ শেষ
                                </span>
                                @else
                                <span class="inline-block text-[10px] font-black px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    ⏳ {{ $click->time_remaining }}
                                </span>
                                @endif
                            </div>
                        </td>

                        <!-- Conversion Status -->
                        <td class="py-4 px-6 text-right whitespace-nowrap">
                            @if($click->is_converted)
                            <div class="space-y-1">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-black bg-emerald-50 text-emerald-800 border border-emerald-300">
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>কোর্স ভর্তি সম্পন্ন</span>
                                </span>
                                @if($click->commission_amount > 0)
                                <div class="font-mono font-black text-emerald-600 text-xs">
                                    কমিশন পেইড: + ৳ {{ number_format($click->commission_amount, 2) }}
                                </div>
                                @endif
                                @if($click->convertedUser)
                                <div class="text-[10px] text-slate-500">
                                    ভর্তি: <strong class="text-slate-800">{{ $click->convertedUser->name }}</strong>
                                </div>
                                @endif
                            </div>
                            @elseif($click->converted_user_id)
                            <div>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-black bg-blue-50 text-blue-800 border border-blue-300">
                                    <span>👤 রেজিস্ট্রেশন সম্পন্ন</span>
                                </span>
                                @if($click->convertedUser)
                                <div class="text-[10px] text-slate-500 mt-1">
                                    ইউজার: <strong class="text-slate-800">{{ $click->convertedUser->name }}</strong>
                                </div>
                                @endif
                            </div>
                            @elseif(!$click->is_expired)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-ping"></span>
                                <span>ভিজিট করেছে (ব্রাউজিং সক্রিয়)</span>
                            </span>
                            @else
                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-500 border border-slate-200">
                                মেয়াদ শেষ (Expired)
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-slate-400 text-xs">
                            কোনো রেফারেল ক্লিক রেকর্ড পাওয়া যায়নি।
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($linkClicks->hasPages())
        <div class="pt-4 border-t border-slate-100">
            {{ $linkClicks->links() }}
        </div>
        @endif
    </div>

    <!-- Client Leads Management Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden space-y-4 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="font-heading font-black text-lg text-slate-900">শিক্ষার্থীদের আনা ক্লায়েন্ট প্রজেক্ট লিড তালিকা</h3>
                <p class="text-xs text-slate-500">লিডটি পর্যালোচনা করে ক্লায়েন্টের সাথে ডিল কনফার্ম হলে "Approve & Pay" বাটনে চাপ দিলেই শিক্ষার্থীর ওয়ালেটে টাকা ট্রান্সফার হবে।</p>
            </div>

            <!-- Search Form -->
            <form method="GET" action="{{ route('admin.affiliates.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="status" value="{{ request('status', 'all') }}">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="ক্লায়েন্ট বা ছাত্র খুঁজুন..." 
                       class="px-4 py-2 rounded-2xl border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500">
                <button type="submit" class="px-4 py-2 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors">
                    Search
                </button>
            </form>
        </div>

        <div class="overflow-x-auto -mx-6">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50 border-y border-slate-200 text-slate-600 font-extrabold uppercase text-[11px] tracking-wider">
                        <th class="py-3.5 px-6">রেফারকারী শিক্ষার্থী</th>
                        <th class="py-3.5 px-4">ক্লায়েন্টের তথ্য</th>
                        <th class="py-3.5 px-4">সার্ভিস ও প্রজেক্ট</th>
                        <th class="py-3.5 px-4">বাজেট ও ডিল</th>
                        <th class="py-3.5 px-4">কমিশন</th>
                        <th class="py-3.5 px-4">স্ট্যাটাস</th>
                        <th class="py-3.5 px-6 text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($leads as $lead)
                    @php $badge = $lead->status_badge; @endphp
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <!-- Student -->
                        <td class="py-4 px-6">
                            @if($lead->user)
                            <div class="font-bold text-slate-900">{{ $lead->user->name }}</div>
                            <div class="text-[11px] text-slate-400 font-mono">{{ $lead->user?->phone ?? $lead->user?->email ?? 'N/A' }}</div>
                            <span class="inline-block mt-1 font-mono text-[10px] px-2 py-0.5 rounded bg-pink-50 text-pink-700">Code: {{ $lead->user->affiliate_code }}</span>
                            @else
                            <div class="font-bold text-rose-600">শিক্ষার্থী (#{{ $lead->user_id }})</div>
                            <span class="text-[10px] text-slate-400 italic">ইউজার অ্যাকাউন্ট অপসারিত</span>
                            @endif
                        </td>

                        <!-- Client -->
                        <td class="py-4 px-4">
                            <div class="font-bold text-slate-900">{{ $lead->client_name }}</div>
                            <a href="tel:{{ $lead->client_phone }}" class="text-xs text-pink-600 font-mono hover:underline block">{{ $lead->client_phone }}</a>
                            @if($lead->client_email)
                            <div class="text-[11px] text-slate-400">{{ $lead->client_email }}</div>
                            @endif
                        </td>

                        <!-- Service & Project -->
                        <td class="py-4 px-4 max-w-xs">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black bg-pink-50 text-pink-700 border border-pink-200 mb-1">
                                {{ $lead->service_type }}
                            </span>
                            <div class="font-bold text-slate-800 line-clamp-1">{{ $lead->project_title }}</div>
                            <div class="text-[11px] text-slate-400 line-clamp-2 mt-0.5">{{ $lead->project_description }}</div>
                        </td>

                        <!-- Budget & Deal -->
                        <td class="py-4 px-4 whitespace-nowrap font-mono">
                            <div class="text-xs text-slate-500">বাজেট: ৳ {{ number_format($lead->estimated_budget, 0) }}</div>
                            @if($lead->deal_amount)
                            <div class="font-bold text-slate-900 mt-0.5">ডিল: ৳ {{ number_format($lead->deal_amount, 0) }}</div>
                            @else
                            <div class="text-[11px] text-slate-400 mt-0.5">ডিল চূড়ান্ত হয়নি</div>
                            @endif
                        </td>

                        <!-- Commission -->
                        <td class="py-4 px-4 whitespace-nowrap font-mono">
                            @if($lead->commission_amount > 0)
                            <span class="font-black text-emerald-600 text-sm">৳ {{ number_format($lead->commission_amount, 0) }}</span>
                            @else
                            <span class="text-slate-400 text-xs">অ্যাপ্রুভালের পর</span>
                            @endif
                        </td>

                        <!-- Status Badge -->
                        <td class="py-4 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-black border {{ $badge['bg'] }}">
                                {{ $badge['label'] }}
                            </span>
                        </td>

                        <!-- Actions -->
                        <td class="py-4 px-6 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                @if($lead->status !== 'completed_paid')
                                <button type="button" 
                                        @click="
                                            activeLead = {{ json_encode($lead) }};
                                            dealAmount = {{ $lead->deal_amount ?: ($lead->estimated_budget ?: 10000) }};
                                            calculateCommission();
                                            payModal = true;
                                        "
                                        class="px-3.5 py-1.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold text-xs shadow-sm flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>ডিল অ্যাপ্রুভ ও পে করুন</span>
                                </button>
                                @endif

                                @if($lead->status === 'pending')
                                <form method="POST" action="{{ route('admin.affiliates.lead.update', $lead->id) }}">
                                    @csrf
                                    <input type="hidden" name="action" value="set_in_progress">
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-xs border border-blue-200">
                                        ইন প্রগ্রেস
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.affiliates.lead.update', $lead->id) }}" onsubmit="return confirm('এই লিডটি বাতিল করতে চান?');">
                                    @csrf
                                    <input type="hidden" name="action" value="reject">
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs border border-rose-200">
                                        বাতিল
                                    </button>
                                </form>
                                @endif

                                @if($lead->status === 'completed_paid')
                                <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-xl">
                                    ওয়ালেটে পেইড ✓
                                </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-slate-400 text-xs">
                            কোনো ক্লায়েন্ট প্রজেক্ট লিড পাওয়া যায়নি।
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

    <!-- Recent Commissions Audit Log Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden space-y-4 p-6">
        <div>
            <h3 class="font-heading font-black text-lg text-slate-900">সর্বশেষ প্রদত্ত রেফারেল ও অ্যাফিলিয়েট কমিশন লগ</h3>
            <p class="text-xs text-slate-500">কোর্স ভর্তি ও ক্লায়েন্ট প্রজেক্ট থেকে শিক্ষার্থীদের ওয়ালেটে স্বয়ংক্রিয়ভাবে জমা হওয়া কমিশনের রেকর্ড।</p>
        </div>

        <div class="overflow-x-auto -mx-6">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50 border-y border-slate-200 text-slate-600 font-extrabold uppercase text-[11px] tracking-wider">
                        <th class="py-3.5 px-6">প্রাপক শিক্ষার্থী</th>
                        <th class="py-3.5 px-4">কমিশনের ধরন</th>
                        <th class="py-3.5 px-4">বিবরণ</th>
                        <th class="py-3.5 px-4">মোট ডিল / সেলস</th>
                        <th class="py-3.5 px-4">কমিশন রেট</th>
                        <th class="py-3.5 px-4">প্রদত্ত কমিশন</th>
                        <th class="py-3.5 px-6">তারিখ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($recentCommissions as $comm)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6">
                            <div class="font-bold text-slate-900">{{ $comm->affiliate?->name ?? 'User #' . $comm->affiliate_id }}</div>
                            <div class="text-[11px] text-slate-400 font-mono">{{ $comm->affiliate?->phone ?? $comm->affiliate?->email ?? 'N/A' }}</div>
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap">
                            @if($comm->source_type === 'course_admission')
                            <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-black bg-pink-50 text-pink-700 border border-pink-200">
                                🎓 কোর্স ভর্তি কমিশন
                            </span>
                            @else
                            <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-black bg-blue-50 text-blue-700 border border-blue-200">
                                💼 ক্লায়েন্ট প্রজেক্ট কমিশন
                            </span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-xs text-slate-700 max-w-xs">
                            {{ $comm->notes }}
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap font-mono font-bold text-slate-800">
                            ৳ {{ number_format($comm->sale_amount, 0) }}
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap font-mono text-slate-600">
                            {{ number_format($comm->commission_rate, 1) }}%
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap font-mono font-black text-emerald-600 text-sm">
                            + ৳ {{ number_format($comm->commission_amount, 2) }}
                        </td>
                        <td class="py-4 px-6 whitespace-nowrap font-mono text-xs text-slate-400">
                            {{ $comm->created_at->format('d M Y, h:i A') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-slate-400 text-xs">
                            এখনও কোনো কমিশন রেকর্ড জমা হয়নি।
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL: Approve Deal & Pay to Student Wallet -->
    <div x-show="payModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 border border-slate-200 shadow-2xl space-y-5" @click.away="payModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                        ৳
                    </div>
                    <h3 class="font-heading font-black text-lg text-slate-900">ডিল চূড়ান্ত ও ওয়ালেটে পে করুন</h3>
                </div>
                <button type="button" @click="payModal = false" class="text-slate-400 hover:text-slate-600 font-bold text-xl">✕</button>
            </div>

            <template x-if="activeLead">
                <form method="POST" :action="'{{ url('/admin/affiliates/leads') }}/' + activeLead.id" class="space-y-4">
                    @csrf
                    <input type="hidden" name="action" value="approve_and_pay">

                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-1 text-xs">
                        <div>প্রজেক্ট: <strong class="text-slate-900" x-text="activeLead.project_title"></strong></div>
                        <div>ক্লায়েন্ট: <strong class="text-slate-800" x-text="activeLead.client_name"></strong> (<span x-text="activeLead.client_phone"></span>)</div>
                        <div>রেফারকারী শিক্ষার্থী: <strong class="text-pink-600" x-text="activeLead.user ? activeLead.user.name : ''"></strong></div>
                    </div>

                    <!-- Deal Amount -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            চূড়ান্ত ডিলের টাকার অঙ্ক (Deal Amount ৳) <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" name="deal_amount" x-model.number="dealAmount" @input="calculateCommission()" required
                               placeholder="যেমন: 15000"
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 font-mono font-bold text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                    </div>

                    <!-- Commission Amount -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            শিক্ষার্থীর প্রাপ্য কমিশন (Commission to Pay ৳) <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" name="commission_amount" x-model.number="commissionAmount" required
                               placeholder="যেমন: 1500"
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 font-mono font-black text-emerald-600 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                        <p class="text-[10px] text-slate-400 mt-1">এই টাকাটি সাথে সাথে শিক্ষার্থীর Morning-IT ওয়ালেটে যোগ হয়ে যাবে।</p>
                    </div>

                    <!-- Admin Note -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">অ্যাডমিন নোট বা লেনদেন মন্তব্য</label>
                        <textarea name="admin_notes" rows="2" placeholder="ক্লায়েন্ট প্রজেক্ট সম্পন্ন ও কমিশন পরিশোধ করা হলো..."
                                  class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" @click="payModal = false" class="px-5 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all">
                            বাতিল
                        </button>
                        <button type="submit" class="px-6 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-lg shadow-emerald-600/25 transition-all">
                            কনফার্ম ও ওয়ালেটে পে করুন ✓
                        </button>
                    </div>
                </form>
            </template>
        </div>
    </div>

    <!-- MODAL: Course-Specific Commission Configuration -->
    <div x-show="courseModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 border border-slate-200 shadow-2xl space-y-5" @click.away="courseModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center font-bold">
                        🎯
                    </div>
                    <h3 class="font-heading font-black text-lg text-slate-900">কোর্সের রেফারেল কমিশন কনফিগার করুন</h3>
                </div>
                <button type="button" @click="courseModal = false" class="text-slate-400 hover:text-slate-600 font-bold text-xl">✕</button>
            </div>

            <template x-if="selectedCourse">
                <form method="POST" :action="'{{ url('/admin/affiliates/courses') }}/' + selectedCourse.id + '/commission'" class="space-y-4">
                    @csrf

                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-1 text-xs">
                        <div>কোর্স: <strong class="text-slate-900 text-sm" x-text="selectedCourse.title"></strong></div>
                        <div class="flex items-center gap-2 text-slate-500 font-mono mt-0.5">
                            <span>কোর্স ফি: ৳ <strong class="text-slate-900" x-text="selectedCourse.discount_price || selectedCourse.price"></strong></span>
                            <span>•</span>
                            <span x-text="selectedCourse.category || 'Mastercourse'"></span>
                        </div>
                    </div>

                    <!-- Policy Selection Radio Cards -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">কমিশনের পলিসি ও ধরন নির্ধারণ করুন:</label>
                        <div class="grid grid-cols-1 gap-2.5">
                            <!-- Option 1: Global Default -->
                            <label class="flex items-center gap-3 p-3 rounded-2xl border cursor-pointer transition-all"
                                   :class="commissionType === 'default' ? 'bg-slate-900 text-white border-slate-900 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'">
                                <input type="radio" name="affiliate_commission_type" value="default" x-model="commissionType" class="sr-only">
                                <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                                     :class="commissionType === 'default' ? 'border-pink-400 bg-pink-500' : 'border-slate-300'">
                                    <div class="w-1.5 h-1.5 rounded-full bg-white" x-show="commissionType === 'default'"></div>
                                </div>
                                <div class="flex-1">
                                    <div class="font-bold text-xs">১. গ্লোবাল ডিফল্ট অনুসরণ করুন (Default {{ $currentCommissionPercent }}%)</div>
                                    <div class="text-[11px] opacity-75">সিস্টেমের মূল সেটিংসে নির্ধারিত হার স্বয়ংক্রিয়ভাবে প্রযোজ্য হবে।</div>
                                </div>
                            </label>

                            <!-- Option 2: Custom Percentage -->
                            <label class="flex items-center gap-3 p-3 rounded-2xl border cursor-pointer transition-all"
                                   :class="commissionType === 'percent' ? 'bg-purple-900 text-white border-purple-900 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'">
                                <input type="radio" name="affiliate_commission_type" value="percent" x-model="commissionType" class="sr-only">
                                <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                                     :class="commissionType === 'percent' ? 'border-purple-300 bg-purple-400' : 'border-slate-300'">
                                    <div class="w-1.5 h-1.5 rounded-full bg-white" x-show="commissionType === 'percent'"></div>
                                </div>
                                <div class="flex-1">
                                    <div class="font-bold text-xs">২. কাস্টম শতাংশের হার (% Custom Percentage)</div>
                                    <div class="text-[11px] opacity-75">এই কোর্সের বিক্রির মূল্যের ওপর নির্দিষ্ট শতাংশ কমিশন প্রদান।</div>
                                </div>
                            </label>

                            <!-- Option 3: Custom Fixed Amount -->
                            <label class="flex items-center gap-3 p-3 rounded-2xl border cursor-pointer transition-all"
                                   :class="commissionType === 'fixed' ? 'bg-emerald-900 text-white border-emerald-900 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'">
                                <input type="radio" name="affiliate_commission_type" value="fixed" x-model="commissionType" class="sr-only">
                                <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                                     :class="commissionType === 'fixed' ? 'border-emerald-300 bg-emerald-400' : 'border-slate-300'">
                                    <div class="w-1.5 h-1.5 rounded-full bg-white" x-show="commissionType === 'fixed'"></div>
                                </div>
                                <div class="flex-1">
                                    <div class="font-bold text-xs">৩. নির্দিষ্ট ফিক্সড টাকা (৳ Fixed BDT Amount)</div>
                                    <div class="text-[11px] opacity-75">প্রতি ভর্তিতে ফিক্সড নির্দিষ্ট নগদ টাকা ওয়ালেটে যোগ হবে।</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Value Input (Only visible when percent or fixed selected) -->
                    <div x-show="commissionType !== 'default'" class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">
                            <span x-show="commissionType === 'percent'">কমিশনের শতকরা হার (% Percentage) <span class="text-rose-500">*</span></span>
                            <span x-show="commissionType === 'fixed'">ফিক্সড কমিশনের টাকার পরিমাণ (৳ Fixed Amount) <span class="text-rose-500">*</span></span>
                        </label>
                        <div class="relative">
                            <input type="number" step="0.5" min="1" name="affiliate_commission_rate" x-model="commissionRate" 
                                   :placeholder="commissionType === 'percent' ? 'যেমন: 15' : 'যেমন: 2500'"
                                   :required="commissionType !== 'default'"
                                   class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 font-mono font-bold text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500 pr-10">
                            <span class="absolute right-4 top-2.5 text-xs text-slate-400 font-bold" x-text="commissionType === 'percent' ? '%' : '৳'"></span>
                        </div>
                    </div>

                    <!-- Live Calculation Preview -->
                    <div class="p-3 rounded-2xl bg-pink-50/70 border border-pink-200 flex items-center justify-between text-xs">
                        <span class="text-slate-600 font-bold">শিক্ষার্থীর ওয়ালেটে জমা হবে:</span>
                        <span class="font-mono font-black text-pink-700 text-sm">
                            <template x-if="commissionType === 'percent' && commissionRate">
                                <span>৳ <span x-text="Math.round(((selectedCourse.discount_price || selectedCourse.price) * commissionRate) / 100)"></span></span>
                            </template>
                            <template x-if="commissionType === 'fixed' && commissionRate">
                                <span>৳ <span x-text="Number(commissionRate).toLocaleString()"></span></span>
                            </template>
                            <template x-if="commissionType === 'default' || !commissionRate">
                                <span>৳ <span x-text="Math.round(((selectedCourse.discount_price || selectedCourse.price) * {{ (float)$currentCommissionPercent }}) / 100)"></span></span>
                            </template>
                        </span>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" @click="courseModal = false" class="px-5 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all">
                            বাতিল
                        </button>
                        <button type="submit" class="px-6 py-2.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs shadow-lg shadow-slate-900/20 transition-all">
                            সেভ ও আপডেট করুন ✓
                        </button>
                    </div>
                </form>
            </template>
        </div>
    </div>

</div>
@endsection
