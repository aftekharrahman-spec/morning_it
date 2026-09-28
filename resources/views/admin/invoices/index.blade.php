@extends('layouts.admin')

@section('title', 'Invoices & Receipts Management — Morning-IT Admin')

@section('content')
<div class="space-y-8" x-data="{ showCreateModal: false }">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider">
                <span>Admin</span>
                <span>/</span>
                <span class="text-pink-600">Finance & Invoices</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">ইনভয়েস ও মানি রিসিট সমূহ</h1>
            <p class="text-xs sm:text-sm text-slate-500">অনলাইন ও অফলাইনে সম্পন্ন সকল পেমেন্টের ইনভয়েস রেকর্ড, PDF ডাউনলোড, ইমেইল হিস্ট্রি ও নতুন ইনভয়েস তৈরি।</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="button" @click="showCreateModal = true" 
                    class="px-5 py-2.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-lg shadow-pink-500/25 transition-all flex items-center gap-2 hover:scale-105 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>+ নতুন ইনভয়েস তৈরি করুন</span>
            </button>
            <span class="px-4 py-2.5 rounded-2xl bg-pink-50 text-pink-700 font-extrabold text-xs border border-pink-200 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>মোট সংগৃহীত: ৳ {{ number_format($totalPaidAmount, 0) }}</span>
            </span>
        </div>
    </div>

    <!-- Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 font-black text-xl flex items-center justify-center shrink-0">
                ৳
            </div>
            <div>
                <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">সর্বমোট ফি সংগ্রহ</p>
                <h3 class="font-heading font-black text-2xl text-slate-950">৳ {{ number_format($totalPaidAmount, 0) }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div>
                <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">মোট তৈরি ইনভয়েস</p>
                <h3 class="font-heading font-black text-2xl text-slate-950">{{ $totalInvoicesCount }} টি</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Brevo SMTP ইমেইল</p>
                <h3 class="font-heading font-black text-2xl text-slate-950">{{ \App\Models\Invoice::whereNotNull('email_sent_at')->count() }} টি প্রেরিত</h3>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-xs font-extrabold flex items-center gap-2">
        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="p-4 rounded-2xl bg-red-50 border-2 border-red-300 text-red-900 text-xs font-extrabold flex items-center gap-2">
        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    <!-- Invoices Table & Search -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden space-y-6 p-6">
        
        <!-- Search & Filter Filter -->
        <form method="GET" action="{{ route('admin.invoices.index') }}" class="flex flex-col sm:flex-row items-center gap-3">
            <div class="w-full sm:flex-1 relative">
                <input type="text" name="search" value="{{ request('search') }}" 
                       class="w-full pl-10 pr-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold focus:border-pink-500 focus:outline-none">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <select name="status" class="w-full sm:w-auto px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-bold text-slate-700 outline-none">
                <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>সকল স্ট্যাটাস</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>পরিশোধিত (Paid)</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>পেন্ডিং (Pending)</option>
            </select>

            <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition-colors">
                ফিল্টার করুন
            </button>
            @if(request('search') || request('status'))
            <a href="{{ route('admin.invoices.index') }}" class="p-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition-all flex items-center justify-center" title="রিসেট">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </a>
            @endif
        </form>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-black text-slate-400 uppercase tracking-wider">
                        <th class="py-3 px-4">ইনভয়েস নং ও তারিখ</th>
                        <th class="py-3 px-4">শিক্ষার্থী বিবরণ</th>
                        <th class="py-3 px-4">কোর্স / আইটেম</th>
                        <th class="py-3 px-4">ফি ও পেমেন্ট মেথড</th>
                        <th class="py-3 px-4 text-center">স্ট্যাটাস</th>
                        <th class="py-3 px-4 text-right">PDF ও অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($invoices as $inv)
                    <tr class="hover:bg-slate-50/60 transition-colors group">
                        <!-- Invoice ID & Date -->
                        <td class="py-4 px-4 whitespace-nowrap">
                            <a href="{{ route('invoices.show', $inv->invoice_no) }}" target="_blank" 
                               class="font-heading font-black text-pink-600 hover:underline block text-sm">
                                {{ $inv->invoice_no }}
                            </a>
                            <span class="text-[10px] text-slate-400 font-semibold">
                                {{ ($inv->payment_date ?? $inv->created_at)->format('d M Y, h:i A') }}
                            </span>
                        </td>

                        <!-- Student Details -->
                        <td class="py-4 px-4 whitespace-nowrap">
                            <p class="font-bold text-slate-900 group-hover:text-pink-600 transition-colors">{{ $inv->customer_name }}</p>
                            <div class="flex items-center gap-1.5 text-[11px] text-slate-500 font-medium mt-0.5">
                                <span>{{ $inv->customer_whatsapp ?: $inv->customer_phone }}</span>
                                @if($inv->clean_whatsapp)
                                <a href="{{ $inv->whatsapp_share_url }}" target="_blank" title="WhatsApp এ ইনভয়েস পাঠান"
                                   class="px-1.5 py-0.5 rounded bg-emerald-100 hover:bg-emerald-200 text-emerald-800 text-[9px] font-bold">
                                    WA
                                </a>
                                @endif
                            </div>
                            @if($inv->customer_email)
                            <span class="text-[10px] text-slate-400 block">{{ $inv->customer_email }}</span>
                            @endif
                        </td>

                        <!-- Course -->
                        <td class="py-4 px-4 whitespace-nowrap">
                            <p class="font-bold text-slate-800">{{ $inv->course?->title ?? ($inv->description ?: 'All In One Freelancing Course') }}</p>
                            <span class="text-[10px] text-slate-400 font-semibold">Trx: {{ $inv->transaction_id ?? 'VERIFIED' }}</span>
                        </td>

                        <!-- Amount & Method -->
                        <td class="py-4 px-4 whitespace-nowrap">
                            <p class="font-heading font-black text-slate-950 text-sm">৳ {{ number_format($inv->amount, 2) }}</p>
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-extrabold uppercase">
                                {{ $inv->payment_method }}
                            </span>
                        </td>

                        <!-- Status -->
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase {{ $inv->status === 'paid' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                {{ $inv->status }}
                            </span>
                            @if($inv->email_sent_at)
                            <span class="flex items-center justify-center gap-1 text-[9px] text-emerald-600 font-medium mt-1">
                                <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span>ইমেইল পাঠানো হয়েছে</span>
                            </span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="py-4 px-4 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-1.5">
                                
                                <!-- PDF Download / Print Button -->
                                <a href="{{ route('invoices.print', $inv->invoice_no) }}" target="_blank"
                                   class="px-2.5 py-1.5 rounded-xl bg-pink-50 hover:bg-[#E11D74] text-[#E11D74] hover:text-white border border-pink-200 text-xs font-black transition-all flex items-center gap-1 shadow-sm" 
                                   title="PDF ডাউনলোড ও সরাসরি প্রিন্ট করুন">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>PDF</span>
                                </a>

                                <!-- View Invoice Page -->
                                <a href="{{ route('invoices.show', $inv->invoice_no) }}" target="_blank"
                                   class="p-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors" title="ইনভয়েস ভিউ করুন">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>

                                <!-- Resend Brevo Email -->
                                <form method="POST" action="{{ route('admin.invoices.resend-email', $inv->id) }}" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="p-1.5 rounded-xl bg-slate-100 hover:bg-blue-100 text-slate-700 hover:text-blue-600 transition-colors" title="ইমেইল পুনরায় পাঠান (Brevo SMTP)">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </button>
                                </form>

                                <!-- WhatsApp Share -->
                                <a href="{{ $inv->whatsapp_share_url }}" target="_blank"
                                   class="p-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 transition-colors" title="WhatsApp এ মেসেজ পাঠান">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                </a>

                                <!-- Delete -->
                                <form method="POST" action="{{ route('admin.invoices.destroy', $inv->id) }}" onsubmit="return confirm('ইনভয়েস {{ $inv->invoice_no }} ডিলিট করতে চান?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-xl text-rose-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="ইনভয়েস ডিলিট করুন">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-12 text-slate-400">
                            কোনো ইনভয়েস রেকর্ড পাওয়া যায়নি।
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-4">
            {{ $invoices->links() }}
        </div>

    </div>

    <!-- Create Invoice Modal (Alpine.js) -->
    <div x-show="showCreateModal" 
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">
        
        <div class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-slate-200"
             @click.away="showCreateModal = false">
            
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="space-y-0.5">
                    <h3 class="font-heading font-black text-xl text-slate-950">নতুন ইনভয়েস ও মানি রিসিট তৈরি করুন</h3>
                    <p class="text-xs text-slate-500">অনলাইন বা অফলাইনে প্রাপ্ত যেকোনো ফি-এর জন্য অফিশিয়াল ডিজিটাল ইনভয়েস তৈরি করুন।</p>
                </div>
                <button type="button" @click="showCreateModal = false" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('admin.invoices.store') }}" method="POST" class="space-y-4">
                @csrf
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Student Name -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">শিক্ষার্থীর নাম (Student Name) <span class="text-pink-600">*</span></label>
                        <input type="text" name="customer_name" required 
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <!-- Phone Number -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">মোবাইল নম্বর (Phone) <span class="text-pink-600">*</span></label>
                        <input type="text" name="customer_phone" required 
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <!-- Email Address -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">ইমেইল অ্যাড্রেস (Email)</label>
                        <input type="email" name="customer_email" 
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <!-- WhatsApp Number -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">হোয়াটসঅ্যাপ নম্বর (WhatsApp)</label>
                        <input type="text" name="customer_whatsapp" 
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Course / Item -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">কোর্স বা আইটেমের বিবরণ <span class="text-pink-600">*</span></label>
                        <input type="text" name="item_title" value="All In One Freelancing Course (আল ইন ওয়ান ফ্রিল্যান্সিং কোর্স)" required
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <!-- Fee Amount -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">টাকার পরিমাণ (Amount ৳) <span class="text-pink-600">*</span></label>
                        <input type="number" step="any" name="amount" value="21000" required
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-black text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <!-- Payment Method -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">পেমেন্ট মেথড <span class="text-pink-600">*</span></label>
                        <select name="payment_method" required class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-800 focus:bg-white focus:border-pink-500 outline-none">
                            <option value="bkash">bKash (বিকাশ)</option>
                            <option value="nagad">Nagad (নগদ)</option>
                            <option value="bangla_qr">Bangla QR (বাংলা কিউআর)</option>
                            <option value="islami_bank">Islami Bank (ইসলামী ব্যাংক)</option>
                            <option value="bank_asia">Bank Asia (ব্যাংক এশিয়া)</option>
                            <option value="cash">Cash (ক্যাশ / নগদ)</option>
                            <option value="uddoktapay">UddoktaPay (অনলাইন গেটওয়ে)</option>
                        </select>
                    </div>

                    <!-- Transaction ID -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">ট্রানজেকশন আইডি (TrxID)</label>
                        <input type="text" name="transaction_id" 
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <!-- Status -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">ইনভয়েস স্ট্যাটাস <span class="text-pink-600">*</span></label>
                        <select name="status" required class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-800 focus:bg-white focus:border-pink-500 outline-none">
                            <option value="paid" selected>পরিশোধিত (Paid)</option>
                            <option value="pending">পেন্ডিং (Pending)</option>
                        </select>
                    </div>
                </div>

                <!-- Description / Notes -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-700">অতিরিক্ত নোট / বিবরণ</label>
                    <input type="text" name="description" 
                           class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                </div>

                <!-- Brevo Email Checkbox -->
                <div class="p-3.5 rounded-2xl bg-pink-50/60 border border-pink-200/80 flex items-center gap-3">
                    <input type="checkbox" name="send_email" id="send_email_chk" value="1" checked class="w-4 h-4 text-pink-600 rounded border-slate-300 focus:ring-pink-500">
                    <label for="send_email_chk" class="text-xs font-bold text-slate-800 cursor-pointer select-none">
                        Brevo SMTP-এর মাধ্যমে শিক্ষার্থীর ইমেইলে অফিশিয়াল ইনভয়েস রসিদ পাঠান
                    </label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" @click="showCreateModal = false" class="px-5 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors">
                        বাতিল
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-lg shadow-pink-500/25 transition-all">
                        ইনভয়েস তৈরি ও সংরক্ষণ করুন →
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
