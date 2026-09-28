@extends('layouts.client')

@section('title', 'অর্ডার #' . $order->order_number . ' — লাইভ ট্র্যাকিং ও চ্যাট')

@section('content')
@php
    $messages = $messages ?? $order->messages;
@endphp
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

    <!-- Top Breadcrumb & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <a href="{{ route('client.dashboard') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-pink-600 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>সকল অর্ডারে ফিরে যান</span>
        </a>

        <div class="flex items-center gap-3">
            <a href="https://wa.me/8801707240307?text={{ urlencode('Hello Morning-IT Admin, inquiry regarding Order #' . $order->order_number . ' (' . $order->service_name . ')') }}"
               target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold border border-emerald-200 transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                <span>জরুরি WhatsApp সাপোর্ট</span>
            </a>
        </div>
    </div>

    <!-- Live Milestone Stepper -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xs space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 rounded-lg bg-pink-100 text-pink-700 font-mono text-xs font-bold">
                        #{{ $order->order_number }}
                    </span>
                    <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-slate-900">
                        {{ $order->service_name }}
                    </h1>
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    অর্ডার গৃহীত হয়েছে: {{ $order->created_at->format('d F, Y • h:i A') }}
                </p>
            </div>

            <!-- Current status badge -->
            @php
                $statusClasses = [
                    'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                    'in_progress' => 'bg-blue-50 text-blue-700 border-blue-200 animate-pulse',
                    'review' => 'bg-purple-50 text-purple-700 border-purple-200',
                    'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'cancelled' => 'bg-red-50 text-red-700 border-red-200',
                ];
                $badgeClass = $statusClasses[$order->status] ?? 'bg-slate-50 text-slate-700 border-slate-200';
            @endphp
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border text-xs font-black {{ $badgeClass }}">
                <span class="w-2.5 h-2.5 rounded-full {{ $order->status === 'completed' ? 'bg-emerald-500' : ($order->status === 'in_progress' ? 'bg-blue-500' : 'bg-amber-500') }}"></span>
                <span>বর্তমান অবস্থা: {{ $order->getStatusLabelBangla() }}</span>
            </div>
        </div>

        <!-- 5-Step Visual Pipeline -->
        @php
            $currentPercent = $order->getProgressPercentage();
            $steps = [
                ['label' => 'অর্ডার গৃহীত', 'sub' => 'যাচাই হচ্ছে', 'pct' => 10],
                ['label' => 'পরিকল্পনা ও রিসার্চ', 'sub' => 'টিমে এসাইন', 'pct' => 30],
                ['label' => 'কাজ চলমান', 'sub' => 'প্রোডাকশন', 'pct' => 60],
                ['label' => 'রিভিউ ও টেস্ট', 'sub' => 'ক্লায়েন্ট যাচাই', 'pct' => 85],
                ['label' => 'সম্পন্ন ও ডেলিভারি', 'sub' => 'ফাইল হ্যান্ডওভার', 'pct' => 100],
            ];
        @endphp
        <div class="space-y-4">
            <div class="flex items-center justify-between text-xs">
                <span class="font-extrabold text-slate-700 uppercase tracking-wide">লাইভ কাজের অগ্রগতি</span>
                <span class="font-black text-pink-600 font-mono text-sm">{{ $currentPercent }}% সম্পূর্ণ</span>
            </div>

            <!-- Progress line -->
            <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden shadow-inner">
                <div class="h-full bg-gradient-to-r from-pink-500 via-rose-500 to-emerald-500 rounded-full transition-all duration-700"
                     style="width: {{ $currentPercent }}%"></div>
            </div>

            <!-- Step Cards -->
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 pt-2">
                @foreach($steps as $idx => $st)
                @php
                    $isPassed = $currentPercent >= $st['pct'];
                    $isActive = ($currentPercent >= $st['pct'] - 20) && ($currentPercent < $st['pct']);
                @endphp
                <div class="p-3 rounded-2xl border text-center transition-all {{ $isPassed ? 'bg-emerald-50/70 border-emerald-200 text-emerald-900' : ($isActive ? 'bg-pink-50 border-pink-300 text-pink-900 shadow-xs ring-2 ring-pink-200' : 'bg-slate-50/60 border-slate-200/80 text-slate-400') }}">
                    <div class="w-6 h-6 rounded-full mx-auto mb-1.5 flex items-center justify-center text-[10px] font-black {{ $isPassed ? 'bg-emerald-500 text-white' : ($isActive ? 'bg-pink-600 text-white animate-pulse' : 'bg-slate-200 text-slate-500') }}">
                        @if($isPassed)
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        @else
                            {{ $idx + 1 }}
                        @endif
                    </div>
                    <p class="text-xs font-bold leading-tight">{{ $st['label'] }}</p>
                    <p class="text-[10px] opacity-75 mt-0.5">{{ $st['sub'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Main Two-Column Layout: Left = Order Info, Right = Direct Admin Chat Stream -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left: Order Details & Commercial Specs (5 Cols) -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Order Details Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="font-heading font-extrabold text-base text-slate-900">
                        অর্ডার সারসংক্ষেপ ও বিবরণ
                    </h2>
                    <span class="text-[11px] font-bold text-slate-400 font-mono">#{{ $order->order_number }}</span>
                </div>

                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-slate-400 block mb-0.5">সার্ভিস ক্যাটাগরি:</span>
                        <span class="font-bold text-slate-900 text-sm">{{ $order->service_name }}</span>
                    </div>

                    @if($order->company_name)
                    <div>
                        <span class="text-slate-400 block mb-0.5">প্রতিষ্ঠান / ব্র্যান্ড:</span>
                        <span class="font-bold text-slate-900">{{ $order->company_name }}</span>
                    </div>
                    @endif

                    @if($order->budget)
                    <div>
                        <span class="text-slate-400 block mb-0.5">আপনার আনুমানিক বাজেট:</span>
                        <span class="font-bold text-slate-900">{{ $order->budget }}</span>
                    </div>
                    @endif

                    @if($order->final_price)
                    <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200">
                        <span class="text-emerald-700 font-bold block mb-0.5">ধার্যকৃত চূড়ান্ত ফি / প্রাইস:</span>
                        <span class="font-black text-emerald-800 text-base">৳{{ number_format($order->final_price) }}</span>
                    </div>
                    @endif

                    @if($order->delivery_deadline)
                    <div>
                        <span class="text-slate-400 block mb-0.5">টার্গেটেড ডেলিভারি ডেডলাইন:</span>
                        <span class="font-bold text-slate-900">{{ $order->delivery_deadline->format('d M, Y') }}</span>
                    </div>
                    @endif

                    <div class="pt-2 border-t border-slate-100">
                        <span class="text-slate-400 block mb-1 font-bold">কাজের প্রয়োজনীয়তা (Requirements):</span>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-slate-700 leading-relaxed whitespace-pre-line text-xs">
                            {{ $order->requirements }}
                        </div>
                    </div>

                    @if($order->attachment_path)
                    <div class="pt-3 border-t border-slate-100 space-y-2">
                        <span class="text-slate-500 block text-xs font-bold">সংযুক্ত রেফারেন্স ফাইল / ছবি:</span>
                        @if($order->isAttachmentImage())
                        <div class="rounded-2xl border border-slate-200 overflow-hidden bg-slate-50 p-2 group relative">
                            <a href="{{ asset('storage/' . $order->attachment_path) }}" target="_blank" class="block overflow-hidden rounded-xl">
                                <img src="{{ asset('storage/' . $order->attachment_path) }}" alt="Order Attachment" class="w-full max-h-48 object-cover rounded-xl group-hover:scale-105 transition-transform duration-300">
                            </a>
                            <div class="mt-2 flex items-center justify-between px-1">
                                <span class="text-[11px] text-slate-500 font-medium truncate">রেফারেন্স ছবি</span>
                                <a href="{{ asset('storage/' . $order->attachment_path) }}" target="_blank" download class="text-[11px] text-pink-600 font-bold hover:underline">
                                    ডাউনলোড
                                </a>
                            </div>
                        </div>
                        @else
                        <a href="{{ asset('storage/' . $order->attachment_path) }}" target="_blank"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-pink-50 text-pink-700 font-bold hover:bg-pink-100 border border-pink-200 text-xs transition-colors">
                            <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>ফাইল ডাউনলোড / প্রিভিউ করুন</span>
                        </a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            <!-- Dedicated Support Note -->
            <div class="p-5 rounded-3xl bg-gradient-to-br from-indigo-900 to-slate-900 text-white shadow-md space-y-3 text-xs">
                <div class="flex items-center gap-2 text-pink-300 font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>ডেডিকেটেড প্রজেক্ট সহায়তা</span>
                </div>
                <p class="text-slate-300 leading-relaxed text-[11px]">
                    আপনার প্রজেক্টের যেকোনো পরামর্শ, সংশোধন বা প্রশ্নের জন্য পাশের বক্সে সরাসরি মেসেজ দিন। আমাদের সিনিয়র ডেভেলপার ও টিম লিড সরাসরি আপনার সাথে সমন্বয় করবেন।
                </p>
                <div class="pt-1 flex items-center gap-3">
                    <a href="tel:01707240307" class="inline-flex items-center gap-1.5 text-xs text-white/90 hover:text-white underline">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>01707-240307</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- Right: Direct Two-Way Live Chat with Admin (7 Cols) -->
        <div class="lg:col-span-7">
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs flex flex-col h-[650px] overflow-hidden">
                
                <!-- Chat Header -->
                <div class="p-4 sm:p-5 border-b border-slate-200/80 bg-slate-50/70 flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-pink-600 to-rose-500 text-white flex items-center justify-center font-bold shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-heading font-extrabold text-sm text-slate-900">Morning-IT Admin & Team</h3>
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span>Direct Live Support</span>
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500">প্রজেক্ট সম্পর্কিত যেকোনো বার্তা সরাসরি এখানে লিখুন</p>
                        </div>
                    </div>

                    <button type="button" onclick="location.reload()" title="মেসেজ রিফ্রেশ করুন" class="p-2 rounded-xl text-slate-400 hover:text-pink-600 hover:bg-slate-100 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </button>
                </div>

                <!-- Chat Message Stream (Scrollable) -->
                <div id="clientChatStream" class="flex-1 p-4 sm:p-6 overflow-y-auto space-y-4 bg-slate-50/40">
                    
                    <!-- System Welcome Message -->
                    <div class="flex justify-center">
                        <div class="px-4 py-1.5 rounded-full bg-slate-200/70 text-slate-600 text-[11px] font-semibold">
                            আপনার অর্ডারটি সফলভাবে জমা হয়েছে। অ্যাডমিন বা প্রজেক্ট ম্যানেজার খুব শীঘ্রই রেসপন্স করবেন।
                        </div>
                    </div>

                    @forelse($messages as $msg)
                        @if($msg->isFromClient())
                            <!-- Client Message (Right aligned, Pink/Brand theme) -->
                            <div class="flex justify-end items-end gap-2 pl-12">
                                <div class="space-y-1 text-right max-w-md">
                                    <div class="p-3.5 rounded-2xl rounded-tr-xs bg-pink-600 text-white text-xs sm:text-sm shadow-xs leading-relaxed text-left">
                                        {{ $msg->message }}

                                        @if($msg->attachment_path)
                                        <div class="mt-2 pt-2 border-t border-pink-400/50 space-y-1.5">
                                            @if($msg->isAttachmentImage())
                                            <a href="{{ asset('storage/' . $msg->attachment_path) }}" target="_blank" class="block overflow-hidden rounded-xl bg-black/20 p-1">
                                                <img src="{{ asset('storage/' . $msg->attachment_path) }}" alt="Attached photo" class="max-h-48 rounded-lg object-cover w-full hover:opacity-90 transition-opacity">
                                            </a>
                                            @endif
                                            <a href="{{ asset('storage/' . $msg->attachment_path) }}" target="_blank"
                                               class="inline-flex items-center gap-1.5 text-xs text-pink-100 underline hover:text-white">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                                <span>সংযুক্ত ফাইল দেখুন</span>
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                    <span class="text-[10px] text-slate-400 font-mono pr-1 block">
                                        {{ $msg->created_at->format('h:i A') }} • আপনি
                                    </span>
                                </div>
                                <div class="w-7 h-7 rounded-full bg-pink-100 text-pink-700 text-xs font-bold flex items-center justify-center shrink-0">
                                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                                </div>
                            </div>
                        @else
                            <!-- Admin Message (Left aligned, Dark Slate/Indigo theme) -->
                            <div class="flex justify-start items-end gap-2 pr-12">
                                <div class="w-8 h-8 rounded-2xl bg-slate-900 text-white text-xs font-bold flex items-center justify-center shrink-0 shadow-xs">
                                    M
                                </div>
                                <div class="space-y-1 text-left max-w-md">
                                    <div class="p-3.5 rounded-2xl rounded-tl-xs bg-white border border-slate-200 text-slate-800 text-xs sm:text-sm shadow-xs leading-relaxed">
                                        <div class="text-[10px] font-bold text-pink-600 mb-1 flex items-center gap-1">
                                            <span>Morning-IT Admin</span>
                                            <span class="text-[9px] bg-slate-100 px-1.5 py-0.2 rounded text-slate-500 font-normal">অফিসিয়াল উত্তর</span>
                                        </div>
                                        {{ $msg->message }}

                                        @if($msg->attachment_path)
                                        <div class="mt-2 pt-2 border-t border-slate-100 space-y-1.5">
                                            @if($msg->isAttachmentImage())
                                            <a href="{{ asset('storage/' . $msg->attachment_path) }}" target="_blank" class="block overflow-hidden rounded-xl bg-slate-100 p-1">
                                                <img src="{{ asset('storage/' . $msg->attachment_path) }}" alt="Attached photo" class="max-h-48 rounded-lg object-cover w-full hover:opacity-90 transition-opacity">
                                            </a>
                                            @endif
                                            <a href="{{ asset('storage/' . $msg->attachment_path) }}" target="_blank"
                                               class="inline-flex items-center gap-1.5 text-xs text-pink-600 font-bold hover:underline">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                                <span>ডেলিভারি / রেফারেন্স ফাইল ডাউনলোড</span>
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                    <span class="text-[10px] text-slate-400 font-mono pl-1 block">
                                        {{ $msg->created_at->format('h:i A') }} • Admin
                                    </span>
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="text-center py-10 space-y-2 text-slate-400 text-xs">
                            <p>এখনও কোনো মেসেজ বিনিময় হয়নি।</p>
                            <p class="text-[11px]">নিচের বক্সে লিখে সরাসরি অ্যাডমিনকে আপনার প্রশ্ন বা নির্দেশনা পাঠান।</p>
                        </div>
                    @endforelse

                </div>

                <!-- Chat Input Footer -->
                <div class="p-3 sm:p-4 border-t border-slate-200/90 bg-white">
                    <form action="{{ route('client.orders.message', $order->order_number) }}" method="POST" enctype="multipart/form-data" class="space-y-2">
                        @csrf
                        <div class="flex items-center gap-2">
                            <input type="text" name="message"
                                   placeholder="অ্যাডমিনের উদ্দেশ্যে মেসেজ লিখুন (বা ফাইল পাঠান)..."
                                   class="flex-1 px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">

                            <label title="ফাইল বা ছবি সংযুক্ত করুন" class="p-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 cursor-pointer transition-colors shrink-0">
                                <input type="file" name="attachment" accept="image/*,.pdf,.doc,.docx,.zip,.rar,.txt" class="hidden" onchange="document.getElementById('attachedFileName').innerText = this.files[0]?.name ? 'সংযুক্ত: ' + this.files[0].name : ''">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            </label>

                            <button type="submit"
                                    class="px-5 py-3 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-bold text-xs sm:text-sm shadow-md shadow-pink-500/20 transition-all flex items-center gap-1.5 shrink-0 cursor-pointer">
                                <span>পাঠান</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </div>
                        <div id="attachedFileName" class="text-[11px] text-pink-600 font-bold truncate pl-1"></div>
                    </form>
                </div>

            </div>
        </div>

    </div>

</div>

<script>
    // Auto-scroll chat stream to the bottom
    document.addEventListener('DOMContentLoaded', function() {
        const stream = document.getElementById('clientChatStream');
        if (stream) {
            stream.scrollTop = stream.scrollHeight;
        }
    });
</script>
@endsection
