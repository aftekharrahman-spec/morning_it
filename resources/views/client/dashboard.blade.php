@extends('layouts.client')

@section('title', 'আমার সার্ভিস ড্যাশবোর্ড — Morning-IT Agency')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <!-- Welcome Hero Banner -->
    <div class="p-6 sm:p-8 rounded-3xl bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-72 h-72 bg-pink-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-bold text-pink-300">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>স্বাগতম, {{ auth()->user()->name }}</span>
                </div>
                <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-white tracking-tight">
                    ক্লায়েন্ট সার্ভিস ও প্রজেক্ট হাব
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 max-w-xl leading-relaxed">
                    এখানে আপনার অর্ডারকৃত সকল এজেন্সী সার্ভিসের লাইভ অগ্রগতি দেখতে পারবেন, ডেলিভারি ফাইল নিতে পারবেন এবং সরাসরি অ্যাডমিনের সাথে মেসেজিং করতে পারবেন।
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('services.order') }}" class="px-5 py-3 rounded-2xl bg-pink-600 hover:bg-pink-700 text-white text-xs sm:text-sm font-extrabold shadow-lg shadow-pink-500/30 hover:scale-[1.02] transition-all flex items-center gap-2 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>নতুন সার্ভিস অর্ডার করুন</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wide">মোট অর্ডার</p>
                <p class="text-2xl font-black text-slate-900">{{ $stats['total'] }}টি</p>
            </div>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-amber-600 uppercase tracking-wide">যাচাই ও অপেক্ষমান</p>
                <p class="text-2xl font-black text-slate-900">{{ $stats['pending'] }}টি</p>
            </div>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-blue-600 uppercase tracking-wide">কাজ চলমান</p>
                <p class="text-2xl font-black text-slate-900">{{ $stats['in_progress'] }}টি</p>
            </div>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-emerald-600 uppercase tracking-wide">সফলভাবে সম্পন্ন</p>
                <p class="text-2xl font-black text-slate-900">{{ $stats['completed'] }}টি</p>
            </div>
        </div>
    </div>

    <!-- Orders Section -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="font-heading font-extrabold text-xl text-slate-900">
                আপনার সার্ভিস অর্ডারসমূহ
            </h2>
            <span class="text-xs text-slate-500 font-semibold">
                সর্বমোট {{ $orders->total() }}টি অর্ডার রেকর্ড পাওয়া গেছে
            </span>
        </div>

        @if($orders->count() > 0)
        <div class="grid grid-cols-1 gap-4">
            @foreach($orders as $order)
            <div class="p-6 rounded-3xl bg-white border border-slate-200/90 shadow-xs hover:shadow-md hover:border-pink-300 transition-all space-y-4">
                
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2.5">
                            <span class="font-mono text-xs font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg">
                                #{{ $order->order_number }}
                            </span>
                            <h3 class="font-heading font-extrabold text-base sm:text-lg text-slate-900 hover:text-pink-600 transition-colors">
                                <a href="{{ route('client.orders.show', $order->order_number) }}">
                                    {{ $order->service_name }}
                                </a>
                            </h3>
                        </div>
                        <p class="text-xs text-slate-400">
                            অর্ডার তারিখ: {{ $order->created_at->format('d M, Y • h:i A') }} ({{ $order->created_at->diffForHumans() }})
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <!-- Live Status Badge -->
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
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-black border {{ $badgeClass }}">
                            <span class="w-2 h-2 rounded-full {{ $order->status === 'completed' ? 'bg-emerald-500' : ($order->status === 'in_progress' ? 'bg-blue-500' : 'bg-amber-500') }}"></span>
                            <span>{{ $order->getStatusLabelBangla() }}</span>
                        </span>

                        <a href="{{ route('client.orders.show', $order->order_number) }}"
                           class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-pink-600 text-white text-xs font-bold transition-all shrink-0 flex items-center gap-1.5">
                            <span>অর্ডার বিবরণ ও লাইভ চ্যাট</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Progress Bar & Details -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 font-semibold">কাজের অগ্রগতি (Live Progress):</span>
                        <span class="font-extrabold text-slate-800">{{ $order->getProgressPercentage() }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-pink-500 to-rose-600 rounded-full transition-all duration-500"
                             style="width: {{ $order->getProgressPercentage() }}%"></div>
                    </div>
                </div>

                <!-- Brief & Unread messages pill -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-slate-600 pt-1">
                    <p class="truncate max-w-xl text-slate-600">
                        <span class="font-bold text-slate-700">বিবরণ:</span> {{ Str::limit($order->requirements, 120) }}
                    </p>

                    <div class="flex items-center gap-3 shrink-0">
                        @if($order->messages->count() > 0)
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg">
                            <svg class="w-3.5 h-3.5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            <span>{{ $order->messages->count() }}টি মেসেজ বিনিময়</span>
                        </span>
                        @endif

                        @if($order->final_price)
                        <span class="font-extrabold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-lg text-xs">
                            ৳{{ number_format($order->final_price) }}
                        </span>
                        @endif
                    </div>
                </div>

            </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $orders->links() }}
        </div>
        @else
        <!-- Empty State -->
        <div class="text-center py-16 px-4 rounded-3xl bg-white border border-slate-200/80 shadow-xs space-y-4">
            <div class="w-16 h-16 rounded-3xl bg-pink-50 text-pink-600 flex items-center justify-center mx-auto text-2xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <h3 class="font-heading font-extrabold text-lg text-slate-900">
                আপনার এখনও কোনো সার্ভিস অর্ডার নেই
            </h3>
            <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto leading-relaxed">
                লোগো ডিজাইন, ওয়েবসাইট ডেভেলপমেন্ট, গ্রাফিক্স বা ডিজিটাল মার্কেটিং সার্ভিসের জন্য যেকোনো সময় নতুন অর্ডার জমা দিতে পারেন।
            </p>
            <div class="pt-2">
                <a href="{{ route('services.order') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-pink-600 hover:bg-pink-700 text-white text-xs sm:text-sm font-bold shadow-md shadow-pink-500/20 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>প্রথম সার্ভিস অর্ডার করুন</span>
                </a>
            </div>
        </div>
        @endif
    </div>

</div>
@endsection
