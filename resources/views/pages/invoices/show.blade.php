@extends('layouts.app')

@section('title', 'Official Invoice ' . $invoice->invoice_no . ' — Morning-IT')

@section('content')
<div class="py-12 md:py-16 bg-slate-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Top Action Bar (Back / Print / WhatsApp / Download) -->
        <div class="flex flex-wrap items-center justify-between gap-4 print:hidden">
            <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.invoices.index') : route('student.dashboard')) : route('home') }}" 
               class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-slate-900 transition-colors">
                <span>← ফিরে যান</span>
            </a>

            <div class="flex flex-wrap items-center gap-3">
                <!-- PDF Download / Print Button -->
                <a href="{{ route('invoices.print', $invoice->invoice_no) }}" target="_blank"
                   class="px-5 py-2.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-lg shadow-pink-500/25 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>PDF ডাউনলোড / প্রিন্ট</span>
                </a>

                <!-- WhatsApp Share Button -->
                <a href="{{ $invoice->whatsapp_share_url }}" target="_blank"
                   class="px-5 py-2.5 rounded-2xl bg-[#25D366] hover:bg-[#20ba59] text-white font-bold text-xs shadow-sm transition-all flex items-center gap-2">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span>হোয়াটসঅ্যাপে পাঠান</span>
                </a>
            </div>
        </div>

        <!-- Printable Official Invoice Document Card -->
        <div class="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200 shadow-xl space-y-10 print:p-0 print:border-none print:shadow-none">
            
            <!-- Invoice Top Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 pb-8 border-b border-slate-100">
                <div class="space-y-2">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.png') }}?v=4" alt="Morning-IT" class="h-10 w-auto object-contain">
                        <div>
                            <h2 class="font-heading font-black text-2xl text-slate-950">Morning-IT</h2>
                            <p class="text-[11px] text-slate-500 font-semibold">Skill Development & Freelancing Center</p>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 max-w-sm leading-relaxed">
                        হেড অফিস: চাঁপাইনবাবগঞ্জ সদর, রাজশাহী বিভাগ, বাংলাদেশ<br>
                        হটলাইন: {{ \App\Models\SiteSetting::get('site_phone', '+880 1700-000000') }} • ইমেইল: support@mitlance.org
                    </p>
                </div>

                <!-- Invoice Meta Badge -->
                <div class="sm:text-right space-y-2">
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full {{ $invoice->status === 'paid' ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-amber-100 text-amber-800' }} font-black text-xs uppercase tracking-wider">
                        @if($invoice->status === 'paid')
                            <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>PAID & VERIFIED</span>
                        @else
                            <span>{{ strtoupper($invoice->status) }}</span>
                        @endif
                    </span>
                    <h3 class="font-heading font-black text-xl text-slate-900">{{ $invoice->invoice_no }}</h3>
                    <p class="text-xs text-slate-400 font-mono">
                        ইস্যুর তারিখ: {{ ($invoice->payment_date ?? $invoice->created_at)->format('d M Y, h:i A') }}
                    </p>
                </div>
            </div>

            <!-- Billed To & Payment Meta Details (2 Columns) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                <!-- Customer Details -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 space-y-2">
                    <span class="text-[10px] font-black text-pink-600 uppercase tracking-wider block">প্রাপক / শিক্ষার্থী (Billed To):</span>
                    <h4 class="font-bold text-base text-slate-950">{{ $invoice->customer_name }}</h4>
                    <div class="space-y-1.5 text-xs text-slate-600 font-mono">
                        <p class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>ইমেইল: {{ ($isAuthorized ?? false) ? $invoice->customer_email : $invoice->masked_email }}</span>
                        </p>
                        <p class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            <span>হোয়াটসঅ্যাপ: {{ ($isAuthorized ?? false) ? ($invoice->customer_whatsapp ?: $invoice->customer_phone) : $invoice->masked_phone }}</span>
                        </p>
                        @if(!($isAuthorized ?? false))
                        <p class="text-[10px] text-amber-700 bg-amber-50 px-2.5 py-1 rounded-lg border border-amber-200 inline-block font-sans font-semibold">
                            🔒 তথ্যের সুরক্ষার্থে পাবলিক ভিউতে ব্যক্তিগত নাম্বার ও ইমেইল আংশিক গোপন রাখা হয়েছে।
                        </p>
                        @endif
                        @if($invoice->user_id)
                        <p class="text-slate-400">Student ID: #{{ $invoice->user_id }}</p>
                        @endif
                    </div>
                </div>

                <!-- Payment Details -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 space-y-2">
                    <span class="text-[10px] font-black text-pink-600 uppercase tracking-wider block">পেমেন্ট মেথড ও লেনদেন (Payment Info):</span>
                    <div class="space-y-1.5 text-xs text-slate-700">
                        <div class="flex justify-between">
                            <span class="text-slate-500">পেমেন্ট মেথড:</span>
                            <strong class="font-bold uppercase text-pink-600">{{ $invoice->payment_method }}</strong>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">ট্রানজেকশন আইডি:</span>
                            <strong class="font-mono text-emerald-700 font-bold">{{ $invoice->transaction_id ?? 'VERIFIED' }}</strong>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">স্ট্যাটাস:</span>
                            <strong class="text-emerald-700 font-extrabold uppercase">পরিশোধিত (Paid)</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="space-y-4">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b-2 border-slate-200 text-xs font-black text-slate-700 uppercase tracking-wider">
                                <th class="py-3 px-4">আইটেম / কোর্সের বিবরণ</th>
                                <th class="py-3 px-4 text-center">পরিমাণ</th>
                                <th class="py-3 px-4 text-right">মূল্য (BDT)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @if(!empty($invoice->items) && is_array($invoice->items))
                                @foreach($invoice->items as $item)
                                <tr>
                                    <td class="py-4 px-4">
                                        <p class="font-bold text-slate-900">{{ $item['title'] ?? 'Course Admission' }}</p>
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $item['subtitle'] ?? 'Live Google Meet Classes, Modern Computer Lab Access & 24/7 Mentorship' }}</p>
                                    </td>
                                    <td class="py-4 px-4 text-center font-mono text-slate-600">{{ $item['qty'] ?? 1 }}</td>
                                    <td class="py-4 px-4 text-right font-mono font-bold text-slate-900">৳ {{ number_format($item['price'] ?? $invoice->amount, 2) }}</td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td class="py-4 px-4">
                                        <p class="font-bold text-slate-900">{{ $invoice->course->title ?? 'Morning-IT Practical IT Course' }}</p>
                                        <p class="text-xs text-slate-500 mt-0.5">১০০% প্র্যাকটিক্যাল প্রজেক্ট বেসড ট্রেনিং ও আন্তর্জাতিক মার্কেটপ্লেস গাইডলাইন</p>
                                    </td>
                                    <td class="py-4 px-4 text-center font-mono text-slate-600">1</td>
                                    <td class="py-4 px-4 text-right font-mono font-bold text-slate-900">৳ {{ number_format($invoice->amount, 2) }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- Invoice Totals Calculation Box -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 pt-4 border-t border-slate-200">
                    <div class="space-y-1">
                        <p class="text-xs text-slate-500">কথায় (In Words): <strong class="text-slate-800">Twenty One Thousand Taka Only</strong></p>
                        <p class="text-[11px] text-slate-400 font-mono">Verified Digital Receipt • System Generated Official Invoice</p>
                    </div>

                    <div class="w-full sm:w-72 space-y-2 text-xs">
                        <div class="flex justify-between text-slate-600">
                            <span>সাবটোটাল (Subtotal):</span>
                            <span class="font-mono font-bold">৳ {{ number_format($invoice->subtotal > 0 ? $invoice->subtotal : $invoice->amount, 2) }}</span>
                        </div>
                        @if($invoice->discount > 0)
                        <div class="flex justify-between text-pink-600">
                            <span>ডিসকাউন্ট (Scholarship / Discount):</span>
                            <span class="font-mono font-bold">- ৳ {{ number_format($invoice->discount, 2) }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between pt-2 border-t-2 border-slate-950 font-heading font-black text-base text-slate-950">
                            <span>মোট প্রদেয় (Total Paid):</span>
                            <span class="text-emerald-700">৳ {{ number_format($invoice->amount, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Authorized Seal and Signature Notice -->
            <div class="pt-10 border-t border-slate-100 flex flex-col sm:flex-row items-start sm:items-end justify-between gap-6">
                <div class="space-y-1">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-xl bg-slate-100 text-slate-600 text-xs font-mono font-bold">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>Secured by Morning-IT Cloud</span>
                    </div>
                    <p class="text-[11px] text-slate-400">এই ইনভয়েসটি কম্পিউটার জেনারেটেড এবং ডিজিটালভাবে সত্যায়িত। কোনো শারীরিক স্বাক্ষরের প্রয়োজন নেই।</p>
                </div>

                <div class="text-center sm:text-right">
                    <div class="border-b border-slate-300 w-48 pb-1 inline-block">
                        <p class="font-heading font-bold text-xs text-slate-900">Authorized Officer</p>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1">Morning-IT Admissions & Finance</p>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection
