@extends('layouts.admin')

@section('title', 'Expense & Accounts Management — Morning-IT Admin')

@section('content')
<div class="space-y-8 max-w-7xl mx-auto" x-data="{ addExpenseModal: false, editExpenseModal: false, activeExpense: {} }">
    
    <!-- Top Clean Header & Action Bar -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider">
                <span>Accounts & Finance</span>
                <span>/</span>
                <span class="text-pink-600">Expense Management</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">খরচ ও আয়-ব্যয় ব্যবস্থাপনা</h1>
            <p class="text-xs sm:text-sm text-slate-500">
                নির্বাচিত সময়সীমা: <strong class="text-slate-900 font-bold font-mono">{{ $periodLabel }}</strong>
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap items-center gap-3">
            <button @click="window.print()" class="px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>প্রিন্ট রিপোর্ট (Print)</span>
            </button>
            <button @click="addExpenseModal = true" class="px-5 py-2.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-black text-xs shadow-lg shadow-pink-500/25 transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>+ নতুন খরচ যুক্ত করুন</span>
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2">
        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <!-- Time Period Filter Tabs & Custom Date Form -->
    <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-sm space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            
            <!-- Quick Filter Pills (1 Day, 7 Days, 30 Days, Month, All) -->
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-bold text-slate-400 mr-1 uppercase">সময় ফিল্টার:</span>
                
                <a href="{{ route('admin.expenses.index', ['period' => 'today']) }}" 
                   class="px-4 py-2 rounded-2xl text-xs font-black transition-all {{ $period === 'today' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    আজকের দিন (1 Day)
                </a>

                <a href="{{ route('admin.expenses.index', ['period' => '7days']) }}" 
                   class="px-4 py-2 rounded-2xl text-xs font-black transition-all {{ $period === '7days' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    গত ৭ দিন (7 Days)
                </a>

                <a href="{{ route('admin.expenses.index', ['period' => '30days']) }}" 
                   class="px-4 py-2 rounded-2xl text-xs font-black transition-all {{ $period === '30days' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    গত ৩০ দিন (30 Days)
                </a>

                <a href="{{ route('admin.expenses.index', ['period' => 'month']) }}" 
                   class="px-4 py-2 rounded-2xl text-xs font-black transition-all {{ $period === 'month' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    চলতি মাস (This Month)
                </a>

                <a href="{{ route('admin.expenses.index', ['period' => 'all']) }}" 
                   class="px-4 py-2 rounded-2xl text-xs font-black transition-all {{ $period === 'all' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    সকল সময় (All Time)
                </a>
            </div>

            <!-- Custom Date Range Form -->
            <form method="GET" action="{{ route('admin.expenses.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="period" value="custom">
                <input type="date" name="from_date" value="{{ request('from_date', optional($startDate)->format('Y-m-d')) }}" 
                       class="px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-mono text-slate-800 outline-none focus:border-pink-500">
                <span class="text-xs text-slate-400">হতে</span>
                <input type="date" name="to_date" value="{{ request('to_date', optional($endDate)->format('Y-m-d')) }}" 
                       class="px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-mono text-slate-800 outline-none focus:border-pink-500">
                <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-slate-900 hover:bg-pink-600 text-white font-bold text-xs transition-all">
                    ফিল্টার
                </button>
            </form>

        </div>
    </div>

    <!-- 4 Key Financial Analytics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- 1. Total Income in Period -->
        <div class="bg-white rounded-3xl p-6 border-2 border-emerald-100 shadow-sm space-y-2 relative overflow-hidden group hover:border-emerald-300 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black uppercase tracking-wider text-emerald-700 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    <span>মোট আয় (INCOME)</span>
                </span>
                <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-sm">৳</div>
            </div>
            <h3 class="font-heading font-black text-2xl sm:text-3xl text-emerald-600 font-mono">
                ৳ {{ number_format($periodIncome, 2) }}
            </h3>
            <p class="text-[11px] text-slate-500 font-medium">
                {{ $periodAdmissionsCount }} টি কোর্স ভর্তি থেকে আদায়কৃত আয়
            </p>
        </div>

        <!-- 2. Total Expense in Period -->
        <div class="bg-white rounded-3xl p-6 border-2 border-rose-100 shadow-sm space-y-2 relative overflow-hidden group hover:border-rose-300 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black uppercase tracking-wider text-rose-700 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>
                    <span>মোট খরচ (EXPENSE)</span>
                </span>
                <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-sm">৳</div>
            </div>
            <h3 class="font-heading font-black text-2xl sm:text-3xl text-rose-600 font-mono">
                ৳ {{ number_format($periodExpense, 2) }}
            </h3>
            <p class="text-[11px] text-slate-500 font-medium">
                {{ $periodExpenseCount }} টি ভাউচারে মোট খরচ
            </p>
        </div>

        <!-- 3. Net Balance / Profit in Period -->
        <div class="bg-white rounded-3xl p-6 border-2 {{ $netBalance >= 0 ? 'border-pink-200' : 'border-amber-200' }} shadow-sm space-y-2 relative overflow-hidden group transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black uppercase tracking-wider {{ $netBalance >= 0 ? 'text-pink-700' : 'text-amber-700' }} flex items-center gap-1.5">
                    <svg class="w-4 h-4 {{ $netBalance >= 0 ? 'text-pink-600' : 'text-amber-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>নিট ব্যালেন্স / লাভ (NET)</span>
                </span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $netBalance >= 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                    {{ $netBalance >= 0 ? 'লাভ / সারপ্লাস' : 'ঘাটতি' }}
                </span>
            </div>
            <h3 class="font-heading font-black text-2xl sm:text-3xl {{ $netBalance >= 0 ? 'text-pink-600' : 'text-amber-600' }} font-mono">
                ৳ {{ number_format($netBalance, 2) }}
            </h3>
            <p class="text-[11px] text-slate-500 font-medium">
                প্রফিট মার্জিন: <strong class="text-slate-800">{{ $profitMargin }}%</strong>
            </p>
        </div>

        <!-- 4. Lifetime All-Time Net -->
        <div class="bg-gradient-to-br from-slate-900 to-slate-950 rounded-3xl p-6 text-white shadow-xl space-y-2 relative overflow-hidden">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black uppercase tracking-wider text-pink-400 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                    <span>সর্বমোট ব্যালেন্স (ALL-TIME)</span>
                </span>
                <div class="w-8 h-8 rounded-xl bg-white/10 text-pink-400 flex items-center justify-center font-bold text-sm">
                    <svg class="w-4 h-4 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <h3 class="font-heading font-black text-2xl sm:text-3xl text-white font-mono">
                ৳ {{ number_format($allTimeNet, 2) }}
            </h3>
            <p class="text-[10px] text-slate-300 font-mono">
                মোট আয়: ৳ {{ number_format($allTimeIncome, 0) }} | মোট খরচ: ৳ {{ number_format($allTimeExpense, 0) }}
            </p>
        </div>

    </div>

    <!-- Category Breakdown & Expense Records Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left: Category Breakdown (4 Cols) -->
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-sm space-y-6">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-heading font-black text-base text-slate-950">খাতভিত্তিক খরচের অনুপাত</h3>
                <p class="text-xs text-slate-400">কোন খাতে কত টাকা খরচ হয়েছে</p>
            </div>

            <div class="space-y-4">
                @forelse($categoryBreakdown as $cat)
                @php
                    $percentage = $periodExpense > 0 ? round(($cat->total_amount / $periodExpense) * 100, 1) : 0;
                @endphp
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-slate-800">{{ $categories[$cat->category] ?? $cat->category }}</span>
                        <span class="font-mono text-pink-600 font-black">৳ {{ number_format($cat->total_amount, 0) }} ({{ $percentage }}%)</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-pink-500 to-rose-500 rounded-full" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
                @empty
                <div class="py-8 text-center text-xs text-slate-400">
                    এই সময়সীমায় কোনো খরচের এন্ট্রি পাওয়া যায়নি।
                </div>
                @endforelse
            </div>

            <!-- Quick Add CTA -->
            <button @click="addExpenseModal = true" class="w-full py-3 rounded-2xl bg-pink-50 hover:bg-pink-100 text-pink-700 font-extrabold text-xs border border-pink-200 transition-all flex items-center justify-center gap-2">
                <span>+ নতুন খরচ যুক্ত করুন</span>
            </button>
        </div>

        <!-- Right: Expense Records Table (8 Cols) -->
        <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden space-y-4 p-6 sm:p-7">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <h3 class="font-heading font-black text-lg text-slate-950">খরচের ভাউচার তালিকা</h3>
                    <p class="text-xs text-slate-400">মোট রেকর্ড: {{ $expenses->total() }} টি</p>
                </div>

                <!-- Search Input -->
                <form method="GET" action="{{ route('admin.expenses.index') }}" class="flex items-center gap-2">
                    <input type="hidden" name="period" value="{{ $period }}">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           class="px-3.5 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 outline-none focus:border-pink-500 w-44 sm:w-56">
                    <button type="submit" class="p-2 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-pink-600 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/80 text-[11px] font-black uppercase tracking-wider text-slate-400 border-y border-slate-100">
                        <tr>
                            <th class="py-3.5 px-4">তারিখ ও ভাউচার</th>
                            <th class="py-3.5 px-4">খরচের বিবরণ</th>
                            <th class="py-3.5 px-4">খাত (Category)</th>
                            <th class="py-3.5 px-4">মাধ্যম</th>
                            <th class="py-3.5 px-4 font-mono font-black text-slate-900">পরিমাণ (৳)</th>
                            <th class="py-3.5 px-4 text-right">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($expenses as $exp)
                        <tr class="hover:bg-pink-50/30 transition-colors">
                            <td class="py-4 px-4 font-mono">
                                <div class="space-y-0.5">
                                    <span class="font-bold text-slate-800">{{ $exp->expense_date->format('d M, Y') }}</span>
                                    <p class="text-[10px] text-pink-600 font-semibold">{{ $exp->voucher_no }}</p>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <div class="space-y-0.5 max-w-xs">
                                    <strong class="text-slate-900 font-bold block">{{ $exp->title }}</strong>
                                    @if($exp->notes)
                                    <p class="text-[11px] text-slate-400 line-clamp-1">{{ $exp->notes }}</p>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-xl text-[10px] font-bold bg-slate-100 text-slate-700">
                                    {{ $exp->category_label }}
                                </span>
                            </td>
                            <td class="py-4 px-4 uppercase font-bold text-[10px] text-slate-500">
                                {{ $exp->payment_method }}
                            </td>
                            <td class="py-4 px-4 font-mono font-black text-rose-600 text-sm">
                                ৳ {{ number_format($exp->amount, 2) }}
                            </td>
                            <td class="py-4 px-4 text-right">
                                <form method="POST" action="{{ route('admin.expenses.destroy', $exp->id) }}" onsubmit="return confirm('আপনি কি নিশ্চিত এই খরচের রেকর্ডটি মুছে ফেলতে চান?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition-colors" title="Delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-xs text-slate-400">
                                কোনো খরচের রেকর্ড পাওয়া যায়নি।
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-4">
                {{ $expenses->links() }}
            </div>

        </div>

    </div>

    <!-- Modal: Add New Expense Form -->
    <div x-show="addExpenseModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4 min-h-screen" x-cloak>
        <div @click.away="addExpenseModal = false" class="bg-white rounded-3xl max-w-lg w-full max-h-[92vh] flex flex-col shadow-2xl border border-slate-100 overflow-hidden my-auto">
            
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-white shrink-0">
                <div>
                    <h3 class="font-heading font-black text-xl text-slate-950">+ নতুন খরচের এন্ট্রি</h3>
                    <p class="text-xs text-slate-400">খরচের সঠিক হিসাব ও ভাউচার সংরক্ষণ করুন</p>
                </div>
                <button @click="addExpenseModal = false" class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('admin.expenses.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 overflow-hidden">
                @csrf

                <div class="p-6 overflow-y-auto space-y-4 flex-1">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">খরচের শিরোনাম / বিবরণ *</label>
                        <input type="text" name="title" required 
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700 block">খরচের খাত (Category) *</label>
                            <select name="category" required class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900 focus:bg-white outline-none">
                                @foreach($categories as $key => $catName)
                                <option value="{{ $key }}">{{ $catName }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700 block">টাকার পরিমাণ (৳) *</label>
                            <input type="number" step="0.01" name="amount" required 
                                   class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono font-bold text-pink-600 focus:bg-white outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700 block">খরচের তারিখ *</label>
                            <input type="date" name="expense_date" required value="{{ date('Y-m-d') }}" 
                                   class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono text-slate-900 focus:bg-white outline-none">
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700 block">পেমেন্ট মাধ্যম *</label>
                            <select name="payment_method" class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900 focus:bg-white outline-none">
                                <option value="cash">নগদ ক্যাশ (Cash)</option>
                                <option value="bkash">বিকাশ (bKash)</option>
                                <option value="nagad">নগদ (Nagad)</option>
                                <option value="bank">ব্যাংক ট্রান্সফার (Bank)</option>
                                <option value="card">কার্ড / অন্যান্য</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700 block">ভাউচার / মেমো নম্বর</label>
                            <input type="text" name="voucher_no" 
                                   class="w-full px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono text-slate-900 focus:bg-white outline-none">
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700 block">রসিদ / মেমোর ছবি (ঐচ্ছিক)</label>
                            <input type="file" name="receipt_file" accept="image/*,application/pdf" 
                                   class="w-full px-2 py-1.5 rounded-2xl bg-slate-50 border border-slate-200 text-[11px] text-slate-600 file:mr-2 file:py-1 file:px-2 file:rounded-xl file:border-0 file:text-[10px] file:font-bold file:bg-slate-200">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">অতিরিক্ত নোট / বিবরণ</label>
                        <textarea name="notes" rows="2" 
                                  class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white outline-none"></textarea>
                    </div>
                </div>

                <div class="px-6 py-3.5 border-t border-slate-100 flex items-center justify-end gap-3 bg-slate-50/90 shrink-0">
                    <button type="button" @click="addExpenseModal = false" class="px-5 py-2.5 rounded-2xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition-all">
                        বাতিল
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-black text-xs shadow-lg shadow-pink-500/25 transition-all flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>খরচ সংরক্ষণ করুন</span>
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
