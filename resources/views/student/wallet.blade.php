<!DOCTYPE html>
<html lang="bn" class="h-full bg-[#F8FAFC]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>আমার ওয়ালেট ও উইথড্র — Morning-IT</title>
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
<body class="h-full antialiased text-slate-800" x-data="{ sidebarOpen: false }">

<div class="min-h-screen flex flex-col lg:flex-row p-3 sm:p-5 gap-4 sm:gap-5">

    <!-- Left Sidebar -->
    @include('student.partials.sidebar')

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col space-y-5 sm:space-y-6 min-w-0 w-full">
        
        <!-- Top App Bar & Profile Panel -->
        @include('student.partials.topbar', ['pageTitle' => 'Wallet & Earnings'])

        <!-- Header -->
        <header class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-6 border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-pink-100 text-pink-800">Finance & Payouts</span>
                    <span class="text-xs text-slate-400">•</span>
                    <span class="text-xs text-slate-500 font-bold">উপার্জন ও উত্তোলন কেন্দ্র</span>
                </div>
                <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">আমার ওয়ালেট ও উইথড্র ড্যাশবোর্ড</h1>
                <p class="text-xs sm:text-sm text-slate-500">মাইক্রো জব থেকে অর্জিত টাকা সরাসরি বিকাশ, নগদ বা ব্যাংক একাউন্টে উত্তোলন করুন।</p>
            </div>

            <div class="flex items-center gap-3">
                <span class="px-3.5 py-2 sm:px-4 sm:py-2.5 rounded-xl sm:rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-black text-xs">
                    সব লেনদেন বাংলাদেশী টাকায় (BDT ৳)
                </span>
            </div>
        </header>

        @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-xs font-black flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border-2 border-rose-300 text-rose-900 text-xs font-black flex items-center gap-2">
            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        <!-- 1. Balance Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
            <!-- Available Balance -->
            <div class="p-5 sm:p-6 rounded-2xl sm:rounded-3xl bg-gradient-to-br from-slate-900 via-[#141E38] to-slate-950 text-white shadow-xl space-y-3 relative overflow-hidden border border-pink-500/20">
                <div class="space-y-1">
                    <span class="text-[10px] font-black uppercase tracking-wider text-pink-400">AVAILABLE BALANCE</span>
                    <h3 class="font-heading font-black text-3xl sm:text-4xl text-white font-mono">
                        ৳ {{ number_format($wallet->balance, 2) }}
                    </h3>
                    <p class="text-xs text-slate-300 font-bold">
                        বর্তমান উত্তোলনযোগ্য আয়
                    </p>
                </div>
                <div class="pt-2 border-t border-white/10 text-[11px] text-slate-400">
                    সর্বনিম্ন উত্তোলন: <strong class="text-pink-400 font-mono">৳ {{ number_format($minPayoutBDT, 0) }}</strong>
                </div>
            </div>

            <!-- Total Withdrawn -->
            <div class="p-5 sm:p-6 rounded-2xl sm:rounded-3xl bg-white border border-slate-200 shadow-sm space-y-2 flex flex-col justify-between">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">TOTAL WITHDRAWN</span>
                    <h3 class="font-heading font-black text-2xl text-slate-900 font-mono mt-1">
                        ৳ {{ number_format($wallet->total_withdrawn, 2) }}
                    </h3>
                    <p class="text-xs text-slate-500 font-bold">
                        মোট পরিশোধিত উত্তোলন
                    </p>
                </div>
                <span class="text-[11px] text-emerald-700 font-bold flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>সফলভাবে পরিশোধিত</span>
                </span>
            </div>

            <!-- Total Approved Submissions -->
            <div class="p-5 sm:p-6 rounded-2xl sm:rounded-3xl bg-white border border-slate-200 shadow-sm space-y-2 flex flex-col justify-between">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">COMPLETED TASKS</span>
                    <h3 class="font-heading font-black text-2xl text-slate-900 font-mono mt-1">
                        {{ $approvedSubmissions }} টি
                    </h3>
                    <p class="text-xs text-slate-500 font-bold">
                        পেন্ডিং মডারেশন: <strong class="text-amber-600">{{ $pendingSubmissions }} টি</strong>
                    </p>
                </div>
                <a href="{{ route('student.tasks') }}" class="text-[11px] text-pink-600 font-black hover:underline">
                    + নতুন মাইক্রো জব করুন →
                </a>
            </div>
        </div>

        <!-- 2. Withdrawal Request Box -->
        <div class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-8 border border-slate-200 shadow-sm space-y-6" x-data="{ amount: {{ $minPayoutBDT }}, method: 'bkash', isSubmitting: false }">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5">
                <div>
                    <h3 class="font-heading font-black text-lg text-slate-950">টাকা উত্তোলনের আবেদন (Withdrawal Request)</h3>
                    <p class="text-xs text-slate-500">রেফারেল ও টাস্ক থেকে অর্জিত টাকা বিকাশ, নগদ বা ব্যাংক একাউন্টে সর্বনিম্ন ৳{{ number_format($minPayoutBDT, 0) }} উত্তোলন করুন।</p>
                </div>
            </div>

            <form action="{{ route('student.payout.request') }}" method="POST" @submit="isSubmitting = true" class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                @csrf

                <!-- Method Selection -->
                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-800">উইথড্র মাধ্যম নির্বাচন করুন *</label>
                    <select name="payment_method" x-model="method" required class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-800 focus:bg-white focus:border-pink-500 outline-none">
                        <option value="bkash">বিকাশ (bKash)</option>
                        <option value="nagad">নগদ (Nagad)</option>
                        <option value="rocket">রকেট (Rocket)</option>
                        <option value="bank">ব্যাংক একাউন্ট (Bank Transfer)</option>
                    </select>
                </div>

                <!-- Account Number -->
                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-800">একাউন্ট নাম্বার / মোবাইল নম্বর *</label>
                    <input type="text" name="account_number" placeholder="017XXXXXXXX" required class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono font-bold text-slate-800 focus:bg-white focus:border-pink-500 outline-none">
                </div>

                <!-- Account Type -->
                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-800">একাউন্টের ধরন *</label>
                    <select name="account_type" required class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-800 focus:bg-white focus:border-pink-500 outline-none">
                        <option value="personal">Personal (ব্যক্তিগত)</option>
                        <option value="agent">Agent (এজেন্ট)</option>
                    </select>
                </div>

                <!-- Amount in BDT & Quick Chips -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label class="text-xs font-black text-slate-800">উত্তোলনের পরিমাণ (টাকা / ৳) *</label>
                        <span class="text-xs font-mono font-black text-emerald-700">
                            পাবেন: ৳ <span x-text="Number(amount).toLocaleString()">200</span>
                        </span>
                    </div>
                    <input type="number" step="1" name="amount" x-model="amount" min="{{ $minPayoutBDT }}" max="{{ max($minPayoutBDT, $wallet->balance) }}" required 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono font-bold text-slate-800 focus:bg-white focus:border-pink-500 outline-none">
                    
                    <!-- Quick Amount Chips -->
                    @if($wallet->balance >= $minPayoutBDT)
                    <div class="flex flex-wrap items-center gap-1.5 pt-1">
                        <span class="text-[10px] font-bold text-slate-400 mr-1">দ্রুত সিলেক্ট:</span>
                        @if($wallet->balance >= 200)
                        <button type="button" @click="amount = 200" class="px-2.5 py-1 rounded-xl text-[10px] font-bold bg-slate-100 hover:bg-pink-100 hover:text-pink-800 text-slate-700 transition-colors">৳ ২০০</button>
                        @endif
                        @if($wallet->balance >= 500)
                        <button type="button" @click="amount = 500" class="px-2.5 py-1 rounded-xl text-[10px] font-bold bg-slate-100 hover:bg-pink-100 hover:text-pink-800 text-slate-700 transition-colors">৳ ৫০০</button>
                        @endif
                        @if($wallet->balance >= 1000)
                        <button type="button" @click="amount = 1000" class="px-2.5 py-1 rounded-xl text-[10px] font-bold bg-slate-100 hover:bg-pink-100 hover:text-pink-800 text-slate-700 transition-colors">৳ ১,০০০</button>
                        @endif
                        @if($wallet->balance >= 2000)
                        <button type="button" @click="amount = 2000" class="px-2.5 py-1 rounded-xl text-[10px] font-bold bg-slate-100 hover:bg-pink-100 hover:text-pink-800 text-slate-700 transition-colors">৳ ২,০০০</button>
                        @endif
                        <button type="button" @click="amount = {{ floor($wallet->balance) }}" class="px-2.5 py-1 rounded-xl text-[10px] font-black bg-pink-50 hover:bg-pink-100 text-pink-700 border border-pink-200 transition-colors">
                            সব ব্যালেন্স (৳ {{ number_format($wallet->balance, 0) }})
                        </button>
                    </div>
                    @endif
                </div>

                <div class="col-span-full pt-2">
                    @if($wallet->balance >= $minPayoutBDT)
                    <button type="submit" :disabled="isSubmitting" 
                            class="w-full py-4 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] disabled:opacity-60 text-white font-black text-xs shadow-lg shadow-pink-500/25 transition-all flex items-center justify-center gap-2">
                        <svg x-show="!isSubmitting" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span x-text="isSubmitting ? 'উইথড্র রিকোয়েস্ট জমা হচ্ছে...' : 'উইথড্র রিকোয়েস্ট পাঠান (Submit Payout Request)'"></span>
                    </button>
                    @else
                    <div class="p-4 rounded-2xl bg-slate-100 border border-slate-200 text-center text-xs font-bold text-slate-500 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>উইথড্র করার জন্য আপনার ওয়ালেটে ন্যূনতম ৳{{ number_format($minPayoutBDT, 0) }} ব্যালেন্স থাকতে হবে। রেফারেল করুন অথবা মাইক্রো জব সম্পন্ন করুন।</span>
                    </div>
                    @endif
                </div>
            </form>
        </div>

        <!-- 3. Transactions Ledger (ওয়ালেট লেনদেন স্টেটমেন্ট) -->
        <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-7 border border-slate-200 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="font-heading font-black text-lg text-slate-950">ওয়ালেট লেনদেন বিবরণী (Wallet Statement)</h3>
                    <p class="text-xs text-slate-500">রেফারেল কমিশন, মাইক্রো জব আয় ও উত্তোলন সহ সকল আয়ের বিস্তারিত হিস্ট্রি।</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-black bg-pink-50 text-pink-700 border border-pink-200 self-start sm:self-auto">
                    মোট লেনদেন: {{ $transactions->total() }} টি
                </span>
            </div>

            <div class="overflow-x-auto -mx-4 sm:mx-0 px-4 sm:px-0">
                <table class="w-full min-w-[560px] text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-black text-slate-400 uppercase tracking-wider bg-slate-50/50">
                            <th class="py-3.5 px-4">তারিখ ও সময়</th>
                            <th class="py-3.5 px-4">লেনদেনের ধরন</th>
                            <th class="py-3.5 px-4">বিবরণ / রেফারেন্স</th>
                            <th class="py-3.5 px-4 text-right">পরিমাণ (টাকা / ৳)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($transactions as $tx)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-4 px-4 font-mono text-slate-500 whitespace-nowrap">
                                {{ $tx->created_at->format('d M Y, h:i A') }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if($tx->type === 'credit')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200 inline-flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                    ক্রেডিট (আয়)
                                </span>
                                @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-rose-50 text-rose-700 border border-rose-200 inline-flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/></svg>
                                    ডেবিট (উত্তোলন)
                                </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-slate-800 font-medium max-w-md">
                                <div>{{ $tx->description }}</div>
                                @if($tx->reference_id)
                                <div class="text-[10px] font-mono text-slate-400 mt-0.5">Ref: {{ $tx->reference_id }}</div>
                                @endif
                            </td>
                            <td class="py-4 px-4 font-mono font-black text-right text-sm whitespace-nowrap {{ $tx->type === 'credit' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $tx->type === 'credit' ? '+' : '-' }} ৳ {{ number_format($tx->amount, 2) }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-slate-400 text-xs">
                                আপনার অ্যাকাউন্টে এখনও কোনো লেনদেনের রেকর্ড তৈরি হয়নি।
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transactions->hasPages())
            <div class="pt-4 border-t border-slate-100">
                {{ $transactions->links() }}
            </div>
            @endif
        </div>

        <!-- 4. Payout Requests History -->
        <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-7 border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-heading font-black text-lg text-slate-950">উইথড্র রিকোয়েস্ট হিস্ট্রি (Payout History)</h3>

            <div class="overflow-x-auto -mx-4 sm:mx-0 px-4 sm:px-0">
                <table class="w-full min-w-[560px] text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-black text-slate-400 uppercase tracking-wider">
                            <th class="py-3 px-4">তারিখ</th>
                            <th class="py-3 px-4">উত্তোলন মাধ্যম ও নম্বর</th>
                            <th class="py-3 px-4">পরিমাণ (টাকা / ৳)</th>
                            <th class="py-3 px-4 text-center">স্ট্যাটাস</th>
                            <th class="py-3 px-4">TrxID / নোট</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($payoutRequests as $req)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-4 px-4 font-mono text-slate-500">
                                {{ $req->created_at->format('d M Y, h:i A') }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="font-bold uppercase text-slate-900">{{ $req->payment_method }}</span>
                                <span class="text-[11px] text-slate-500 font-mono block">{{ $req->account_number }} ({{ $req->account_type }})</span>
                            </td>
                            <td class="py-4 px-4 font-mono font-bold text-slate-950 text-sm">
                                ৳ {{ number_format($req->amount, 2) }}
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                @if($req->status === 'approved')
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200 inline-flex items-center gap-1">
                                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    পরিশোধিত
                                </span>
                                @elseif($req->status === 'rejected')
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase bg-rose-50 text-rose-700 border border-rose-200 inline-flex items-center gap-1">
                                    <svg class="w-3 h-3 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                    বাতিল ও রিফান্ডেড
                                </span>
                                @else
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase bg-amber-50 text-amber-700 border border-amber-200 inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    পেমেন্ট পেন্ডিং
                                </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-xs">
                                @if($req->status === 'approved')
                                <div class="space-y-0.5">
                                    <div class="font-mono font-bold text-slate-800 flex items-center gap-1">
                                        <span>TrxID:</span>
                                        <span class="text-emerald-700">{{ $req->trx_id }}</span>
                                    </div>
                                    @if($req->admin_note)
                                    <p class="text-[11px] text-slate-500">{{ $req->admin_note }}</p>
                                    @endif
                                </div>
                                @elseif($req->status === 'rejected')
                                <div class="p-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-[11px] space-y-0.5 max-w-sm">
                                    <div class="font-bold">বাতিলের কারণ: {{ $req->admin_note ?: 'কোনো কারণ উল্লেখ করা হয়নি।' }}</div>
                                    <div class="text-[10px] text-rose-600 font-bold">✓ কর্তনকৃত টাকা আপনার ওয়ালেটে ফেরত দেওয়া হয়েছে।</div>
                                </div>
                                @else
                                <span class="font-mono text-slate-500 text-[11px] italic">অ্যাডমিন রিভিউ চলছে...</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-slate-400">
                                আপনার কোনো উইথড্র রিকোয়েস্ট হিস্ট্রি নেই।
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
