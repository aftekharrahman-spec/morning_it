@extends('layouts.admin')

@section('title', 'Manage Student Payouts — Morning-IT Admin')

@section('content')
<div class="space-y-6" x-data="{ 
    approveModal: false, 
    rejectModal: false, 
    activePayout: null, 
    copiedAccount: null,
    defaultTrx: 'TRX' + Math.random().toString(36).substring(2, 9).toUpperCase(),
    rejectReason: '',
    setRejectReason(text) {
        this.rejectReason = text;
    },
    copyToClipboard(text, id) {
        navigator.clipboard.writeText(text);
        this.copiedAccount = id;
        setTimeout(() => { this.copiedAccount = null; }, 2000);
    }
}">

    <!-- Header & Stats -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">
                <span>Admin</span>
                <span>/</span>
                <span class="text-pink-600 font-black">Payouts & Withdrawals</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-900 tracking-tight">শিক্ষার্থী ও রেফারেল উইথড্র রিকোয়েস্ট</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">রেফারেল কমিশন ও মাইক্রো জব থেকে শিক্ষার্থীদের অর্জিত টাকা বিকাশ, নগদ বা ব্যাংকে পরিশোধ ও অনুমোদন কেন্দ্র।</p>
        </div>

        <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
            <a href="{{ route('admin.payouts.index', ['status' => 'all', 'search' => request('search')]) }}" 
               class="px-4 py-2 rounded-2xl text-xs font-bold whitespace-nowrap {{ request('status') === 'all' ? 'bg-[#0A1128] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition-all">
                সকল ({{ $counts['total'] ?? ($counts['pending'] + $counts['approved'] + $counts['rejected']) }})
            </a>
            <a href="{{ route('admin.payouts.index', ['status' => 'pending', 'search' => request('search')]) }}" 
               class="px-4 py-2 rounded-2xl text-xs font-bold whitespace-nowrap {{ !request('status') || request('status') === 'pending' ? 'bg-pink-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-pink-50 hover:text-pink-700' }} transition-all flex items-center gap-1.5">
                <span>পেন্ডিং</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ !request('status') || request('status') === 'pending' ? 'bg-white text-pink-700' : 'bg-pink-100 text-pink-800' }}">{{ $counts['pending'] }}</span>
            </a>
            <a href="{{ route('admin.payouts.index', ['status' => 'approved', 'search' => request('search')]) }}" 
               class="px-4 py-2 rounded-2xl text-xs font-bold whitespace-nowrap {{ request('status') === 'approved' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }} transition-all">
                পরিশোধিত ({{ $counts['approved'] }})
            </a>
            <a href="{{ route('admin.payouts.index', ['status' => 'rejected', 'search' => request('search')]) }}" 
               class="px-4 py-2 rounded-2xl text-xs font-bold whitespace-nowrap {{ request('status') === 'rejected' ? 'bg-rose-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-rose-50 hover:text-rose-700' }} transition-all">
                বাতিলকৃত ({{ $counts['rejected'] }})
            </a>
        </div>
    </div>

    <!-- 4 Summary Metric Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- Total Disbursed -->
        <div class="p-4 sm:p-5 rounded-2xl sm:rounded-3xl bg-white border border-slate-200/80 shadow-sm flex items-center gap-3 sm:gap-4 hover:shadow-md transition-all">
            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider block truncate">মোট পরিশোধিত</span>
                <p class="font-heading font-black text-lg sm:text-2xl text-emerald-600 tracking-tight font-mono truncate">৳ {{ number_format($totalDisbursed, 0) }}</p>
            </div>
        </div>

        <!-- Pending Payouts -->
        <div class="p-4 sm:p-5 rounded-2xl sm:rounded-3xl bg-white border border-slate-200/80 shadow-sm flex items-center gap-3 sm:gap-4 hover:shadow-md transition-all">
            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-pink-50 text-pink-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider block truncate">পেমেন্ট পেন্ডিং ({{ $counts['pending'] }} টি)</span>
                <p class="font-heading font-black text-lg sm:text-2xl text-pink-600 tracking-tight font-mono truncate">৳ {{ number_format($pendingAmount, 0) }}</p>
            </div>
        </div>

        <!-- Approved Count -->
        <div class="p-4 sm:p-5 rounded-2xl sm:rounded-3xl bg-white border border-slate-200/80 shadow-sm flex items-center gap-3 sm:gap-4 hover:shadow-md transition-all">
            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider block truncate">অনুমোদিত পে-আউট</span>
                <p class="font-heading font-black text-lg sm:text-2xl text-slate-900 tracking-tight truncate">{{ $counts['approved'] }} <span class="text-xs font-normal text-slate-400">টি</span></p>
            </div>
        </div>

        <!-- Rejected Count -->
        <div class="p-4 sm:p-5 rounded-2xl sm:rounded-3xl bg-white border border-slate-200/80 shadow-sm flex items-center gap-3 sm:gap-4 hover:shadow-md transition-all">
            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider block truncate">বাতিল ও রিফান্ডেড</span>
                <p class="font-heading font-black text-lg sm:text-2xl text-rose-600 tracking-tight truncate">{{ $counts['rejected'] }} <span class="text-xs font-normal text-slate-400">টি</span></p>
            </div>
        </div>

    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-xs sm:text-sm font-black flex items-center gap-2 shadow-sm">
        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="p-4 rounded-2xl bg-red-50 border-2 border-red-300 text-red-900 text-xs sm:text-sm font-black flex items-center gap-2 shadow-sm">
        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    <!-- Search and Settings Bar -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Search Filter -->
        <div class="lg:col-span-2 bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm flex flex-col justify-between space-y-3">
            <div>
                <h3 class="font-heading font-black text-sm text-slate-900">🔍 উইথড্র রিকোয়েস্ট সার্চ ও ফিল্টার</h3>
                <p class="text-xs text-slate-500">শিক্ষার্থীর নাম, ইমেইল, মোবাইল বা TrxID দিয়ে সহজেই উইথড্র রিকোয়েস্ট খুঁজুন।</p>
            </div>
            <form method="GET" action="{{ route('admin.payouts.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="status" value="{{ request('status', 'pending') }}">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="নাম, ফোন নম্বর, বিকাশ/নগদ একাউন্ট বা TrxID..." 
                           class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-800 focus:bg-white focus:border-pink-500 outline-none">
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-pink-600 hover:bg-pink-700 text-white font-bold text-xs shadow-sm transition-all whitespace-nowrap">
                    অনুসন্ধান
                </button>
                @if(request('search'))
                <a href="{{ route('admin.payouts.index', ['status' => request('status', 'pending')]) }}" class="px-3 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold">
                    রিসেট
                </a>
                @endif
            </form>
        </div>

        <!-- Minimum Payout Limit Setting -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm flex flex-col justify-between space-y-3">
            <div>
                <h3 class="font-heading font-black text-sm text-slate-900 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                    <span>উইথড্র লিমিট (ডিফল্ট ৳ ২০০)</span>
                </h3>
                <p class="text-[11px] text-slate-500">সর্বনিম্ন উত্তোলন সীমা নির্ধারণ করুন।</p>
            </div>
            <form method="POST" action="{{ route('admin.payouts.settings') }}" class="flex items-center gap-2">
                @csrf
                <div class="relative flex-1">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">৳</span>
                    <input type="number" step="1" min="10" name="minimum_payout_amount" value="{{ $minPayoutAmount }}" required
                           class="w-full pl-7 pr-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                </div>
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition-colors shadow-sm">
                    সংরক্ষণ
                </button>
            </form>
        </div>
    </div>

    <!-- Payouts Table -->
    <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden p-4 sm:p-6 space-y-4">
        <div class="overflow-x-auto -mx-4 sm:mx-0 px-4 sm:px-0">
            <table class="w-full min-w-[850px] text-left text-xs border-collapse">
                <thead class="border-b border-slate-100 text-slate-400 font-extrabold uppercase tracking-wider text-[11px] bg-slate-50/50">
                    <tr>
                        <th class="py-3 px-4">শিক্ষার্থী ও আয়ের উৎস বিবরণ</th>
                        <th class="py-3 px-4">উইথড্র পরিমাণ</th>
                        <th class="py-3 px-4">উত্তোলন মাধ্যম ও একাউন্ট</th>
                        <th class="py-3 px-4">স্ট্যাটাস / TrxID</th>
                        <th class="py-3 px-4">আবেদনের তারিখ</th>
                        <th class="py-3 px-4 text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($payouts as $payout)
                    <tr class="hover:bg-pink-50/30 transition-colors group">
                        <!-- Student & Earnings Breakdown Audit -->
                        <td class="py-4 px-4">
                            @if($payout->user)
                            <p class="font-bold text-sm text-slate-900 group-hover:text-pink-600 transition-colors">
                                {{ $payout->user->name }}
                            </p>
                            <div class="flex items-center gap-1.5 text-[11px] text-slate-500 font-mono mt-0.5">
                                <span>{{ $payout->user->whatsapp ?: ($payout->user->phone ?: 'ফোন নম্বর নেই') }}</span>
                                @if($payout->user->clean_whatsapp)
                                <a href="https://wa.me/{{ $payout->user->clean_whatsapp }}" target="_blank" class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[9px] font-bold flex items-center gap-1">
                                    <span>WA</span>
                                </a>
                                @endif
                                <span class="text-slate-300">•</span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $payout->user->email ?? '' }}</span>
                            </div>
                            @else
                            <div class="space-y-0.5">
                                <p class="font-bold text-sm text-rose-600">
                                    ডিলিটকৃত শিক্ষার্থী (#{{ $payout->user_id }})
                                </p>
                                <span class="text-[10px] text-slate-400 italic block">ইউজার অ্যাকাউন্ট অপসারিত</span>
                            </div>
                            @endif

                            <!-- Transparent Earnings Breakdown Audit Pills -->
                            <div class="flex flex-wrap items-center gap-1.5 mt-2 pt-2 border-t border-slate-100">
                                <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-pink-50 text-pink-700 border border-pink-200">
                                    🎓 কোর্স কমিশন: ৳ {{ number_format($payout->referral_course_earnings ?? 0, 0) }}
                                </span>
                                <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                    💼 ক্লায়েন্ট ডিল: ৳ {{ number_format($payout->referral_lead_earnings ?? 0, 0) }}
                                </span>
                                <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    💼 মাইক্রো জব: ৳ {{ number_format($payout->microjob_earnings ?? 0, 0) }}
                                </span>
                                <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    💰 অবশিষ্ট ব্যালেন্স: ৳ {{ number_format($payout->user?->wallet?->balance ?? 0, 2) }}
                                </span>
                            </div>
                        </td>

                        <!-- Amount BDT -->
                        <td class="py-4 px-4 whitespace-nowrap">
                            <span class="font-mono font-black text-base text-pink-700 bg-pink-50 px-3 py-1 rounded-xl block w-max border border-pink-200">
                                ৳ {{ number_format($payout->amount, 2) }}
                            </span>
                        </td>

                        <!-- Payment Method & Account -->
                        <td class="py-4 px-4">
                            <div class="space-y-1">
                                <span class="px-2.5 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-slate-100 text-slate-800">
                                    {{ $payout->payment_method }}
                                </span>
                                <div class="flex items-center gap-1.5">
                                    <span class="font-mono text-slate-900 font-black text-xs">{{ $payout->account_number }}</span>
                                    <button type="button" @click="copyToClipboard('{{ $payout->account_number }}', {{ $payout->id }})" 
                                            class="p-1 text-slate-400 hover:text-pink-600 transition-colors" title="অ্যাকাউন্ট নম্বর কপি করুন">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    </button>
                                    <span x-show="copiedAccount === {{ $payout->id }}" class="text-[9px] text-emerald-600 font-bold">কপি হয়েছে!</span>
                                </div>
                                <span class="text-[10px] text-slate-400 capitalize">({{ $payout->account_type }})</span>
                            </div>
                        </td>

                        <!-- Status & Trx -->
                        <td class="py-4 px-4">
                            @if($payout->status === 'pending')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold bg-amber-50 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    <span>পেমেন্ট পেন্ডিং</span>
                                </span>
                            @elseif($payout->status === 'approved')
                                <div class="space-y-0.5">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span>পরিশোধিত</span>
                                    </span>
                                    <p class="text-[10px] text-slate-500 font-mono">Trx: <strong class="text-slate-800">{{ $payout->trx_id }}</strong></p>
                                </div>
                            @else
                                <div class="space-y-0.5">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200">
                                        <svg class="w-3 h-3 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span>বাতিল ও রিফান্ডেড</span>
                                    </span>
                                    @if($payout->admin_note)
                                    <p class="text-[10px] text-rose-600 max-w-xs">{{ $payout->admin_note }}</p>
                                    @endif
                                </div>
                            @endif
                        </td>

                        <!-- Date -->
                        <td class="py-4 px-4 text-slate-500 font-mono text-xs whitespace-nowrap">
                            {{ $payout->created_at->format('d M Y, h:i A') }}
                        </td>

                        <!-- Actions -->
                        <td class="py-4 px-4 text-right whitespace-nowrap">
                            @if($payout->status === 'pending')
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" @click="activePayout = {{ json_encode([
                                    'id' => $payout->id,
                                    'name' => $payout->user->name ?? 'Student',
                                    'amount' => $payout->amount,
                                    'method' => $payout->payment_method,
                                    'account' => $payout->account_number,
                                    'type' => $payout->account_type,
                                ]) }}; approveModal = true" 
                                        class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition-all flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>অ্যাপ্রুভ ও পেমেন্ট</span>
                                </button>
                                <button type="button" @click="activePayout = {{ json_encode([
                                    'id' => $payout->id,
                                    'name' => $payout->user->name ?? 'Student',
                                    'amount' => $payout->amount,
                                    'method' => $payout->payment_method,
                                    'account' => $payout->account_number,
                                    'type' => $payout->account_type,
                                ]) }}; rejectReason = ''; rejectModal = true" 
                                        class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs transition-colors">
                                    বাতিল
                                </button>
                            </div>
                            @else
                            <span class="text-[10px] text-slate-400 font-medium">প্রসেসড ✓</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">কোনো উইথড্র রিকোয়েস্ট পাওয়া যায়নি।</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payouts->hasPages())
        <div class="pt-4 border-t border-slate-100">
            {{ $payouts->links() }}
        </div>
        @endif
    </div>

    <!-- Approve Modal with TrxID & Details -->
    <div x-show="approveModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto" x-cloak>
        <div class="bg-white rounded-3xl p-5 sm:p-7 max-w-md w-full space-y-5 shadow-2xl border border-slate-200 max-h-[90vh] overflow-y-auto" @click.away="approveModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="font-heading font-black text-base text-slate-900">টাকা পাঠানো নিশ্চিতকরণ (Approve Payout)</h3>
                    <p class="text-xs text-slate-500">শিক্ষার্থীকে টাকা পাঠানোর পর ট্রানজ্যাকশন আইডি প্রদান করুন।</p>
                </div>
                <button @click="approveModal = false" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Recipient Summary Box -->
            <template x-if="activePayout">
                <div class="p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-200 text-xs space-y-1">
                    <div class="flex justify-between items-center font-bold text-emerald-950">
                        <span x-text="activePayout.name"></span>
                        <span class="font-mono font-black text-sm text-emerald-700">৳ <span x-text="Number(activePayout.amount).toLocaleString()"></span></span>
                    </div>
                    <div class="text-slate-600 font-mono text-[11px] flex items-center justify-between">
                        <span>মাধ্যম: <strong class="uppercase" x-text="activePayout.method"></strong> (<span x-text="activePayout.type"></span>)</span>
                        <span>নম্বর: <strong class="text-slate-900" x-text="activePayout.account"></strong></span>
                    </div>
                </div>
            </template>
            
            <form :action="'/admin/payouts/' + (activePayout ? activePayout.id : '') + '/approve'" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-800">লেনদেন আইডি (bKash/Nagad TrxID) *</label>
                    <input type="text" name="trx_id" :value="defaultTrx" required 
                           class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono text-slate-900 focus:bg-white focus:border-emerald-500 outline-none uppercase font-bold">
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-800">অ্যাডমিন নোট (ঐচ্ছিক)</label>
                    <input type="text" name="admin_note" placeholder="যেমন: সফলভাবে বিকাশ পার্সোনালে টাকা পাঠিয়ে দেওয়া হয়েছে।"
                           class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white outline-none">
                </div>
                <button type="submit" class="w-full py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-md transition-all flex items-center justify-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>অনুমোদন ও পরিশোধ সম্পন্ন করুন</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Reject Modal with Pre-set Reasons & Auto Refund Notice -->
    <div x-show="rejectModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto" x-cloak>
        <div class="bg-white rounded-3xl p-5 sm:p-7 max-w-md w-full space-y-5 shadow-2xl border border-slate-200 max-h-[90vh] overflow-y-auto" @click.away="rejectModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="font-heading font-black text-base text-slate-900">উইথড্র বাতিল ও ব্যালেন্স রিফান্ড</h3>
                    <p class="text-xs text-slate-500">বাতিল করলে টাকা সরাসরি শিক্ষার্থীর ওয়ালেটে ফেরত যাবে।</p>
                </div>
                <button @click="rejectModal = false" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Refund Alert Notice -->
            <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-900 space-y-1">
                <div class="font-black flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>স্বয়ংক্রিয় ওয়ালেট রিফান্ড নিশ্চয়তা</span>
                </div>
                <p class="text-[11px] text-rose-700">
                    এই রিকোয়েস্টটি বাতিল করলে শিক্ষার্থীর কর্তনকৃত টাকা তাৎক্ষণিকভাবে তার Morning-IT ওয়ালেটে রিফান্ড হয়ে যাবে।
                </p>
            </div>

            <!-- Pre-defined reason buttons -->
            <div class="space-y-1.5">
                <span class="text-[11px] font-bold text-slate-600 block">সাধারণ কারণ নির্বাচন করুন:</span>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="setRejectReason('ভুল অথবা বন্ধ থাকা অ্যাকাউন্ট নম্বর প্রদান করা হয়েছে।')" 
                            class="px-2.5 py-1 rounded-xl text-[11px] font-bold bg-slate-100 hover:bg-rose-100 hover:text-rose-800 text-slate-700 transition-colors">
                        ভুল অ্যাকাউন্ট নম্বর
                    </button>
                    <button type="button" @click="setRejectReason('বিকাশ/নগদ অ্যাকাউন্টের ক্যাশ-ইন লিমিট শেষ হয়ে গেছে।')" 
                            class="px-2.5 py-1 rounded-xl text-[11px] font-bold bg-slate-100 hover:bg-rose-100 hover:text-rose-800 text-slate-700 transition-colors">
                        ক্যাশ-ইন লিমিট শেষ
                    </button>
                    <button type="button" @click="setRejectReason('সন্দেহজনক কার্যকলাপ অথবা নীতি লঙ্ঘন পাওয়া গেছে।')" 
                            class="px-2.5 py-1 rounded-xl text-[11px] font-bold bg-slate-100 hover:bg-rose-100 hover:text-rose-800 text-slate-700 transition-colors">
                        সন্দেহজনক কার্যক্রম
                    </button>
                </div>
            </div>
            
            <form :action="'/admin/payouts/' + (activePayout ? activePayout.id : '') + '/reject'" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-800">বাতিলের বিস্তারিত কারণ লিখুন *</label>
                    <textarea name="admin_note" rows="3" required x-model="rejectReason"
                              placeholder="শিক্ষার্থী এই কারণটি তার ড্যাশবোর্ডে দেখতে পাবে..."
                              class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-rose-500 outline-none"></textarea>
                </div>
                <button type="submit" class="w-full py-3.5 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs shadow-md transition-all">
                    নিশ্চিতভাবে বাতিল ও ওয়ালেটে রিফান্ড করুন
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
