@extends('layouts.admin')

@section('title', 'Agency Service Orders')

@section('content')
<div class="space-y-6">

    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs">
        <div>
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-pink-600 to-rose-500 text-white flex items-center justify-center font-bold shadow-sm shadow-pink-500/25">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div>
                    <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-slate-900">
                        এজেন্সি সার্ভিস অর্ডার ও ক্লায়েন্ট ম্যানেজমেন্ট
                    </h1>
                    <p class="text-xs text-slate-500">কাস্টমারের সার্ভিস রিকোয়েস্ট যাচাই, সরাসরি WhatsApp/কল, প্রজেক্ট স্ট্যাটাস আপডেট ও লাইভ চ্যাট</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('services.order') }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition-colors flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>অর্ডার ফর্ম প্রিভিউ</span>
            </a>
        </div>
    </div>

    <!-- 4 Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">সর্বমোট অর্ডার</p>
                <p class="text-2xl font-black text-slate-900">{{ $counts['total'] ?? $counts['all'] ?? 0 }}টি</p>
            </div>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-amber-600 uppercase tracking-wider">যাচাই অপেক্ষমান</p>
                <p class="text-2xl font-black text-slate-900">{{ $counts['pending'] ?? 0 }}টি</p>
            </div>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-blue-600 uppercase tracking-wider">কাজ চলমান</p>
                <p class="text-2xl font-black text-slate-900">{{ $counts['in_progress'] ?? 0 }}টি</p>
            </div>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider">সম্পন্ন অর্ডার</p>
                <p class="text-2xl font-black text-slate-900">{{ $counts['completed'] ?? 0 }}টি</p>
            </div>
        </div>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200/90 shadow-xs flex flex-col md:flex-row items-center justify-between gap-4">
        
        <!-- Status Tabs -->
        <div class="flex flex-wrap items-center gap-1.5 w-full md:w-auto">
            @php
                $currentStatus = request('status', 'all');
                $tabs = [
                    'all' => ['label' => 'সকল অর্ডার', 'count' => ($counts['total'] ?? $counts['all'] ?? 0)],
                    'pending' => ['label' => 'অপেক্ষমান', 'count' => ($counts['pending'] ?? 0)],
                    'in_progress' => ['label' => 'কাজ চলমান', 'count' => ($counts['in_progress'] ?? 0)],
                    'review' => ['label' => 'রিভিউতে', 'count' => ($counts['review'] ?? 0)],
                    'completed' => ['label' => 'সম্পন্ন', 'count' => ($counts['completed'] ?? 0)],
                    'cancelled' => ['label' => 'বাতিল', 'count' => ($counts['cancelled'] ?? 0)],
                ];
            @endphp
            @foreach($tabs as $key => $tab)
            <a href="{{ route('admin.service-orders.index', array_merge(request()->except('page'), ['status' => $key])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 {{ $currentStatus === $key ? 'bg-pink-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                <span>{{ $tab['label'] }}</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $currentStatus === $key ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                    {{ $tab['count'] }}
                </span>
            </a>
            @endforeach
        </div>

        <!-- Search Form -->
        <form method="GET" action="{{ route('admin.service-orders.index') }}" class="w-full md:w-72 flex items-center gap-2">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="অর্ডার #, নাম বা ফোন নম্বর..."
                       class="w-full pl-9 pr-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:bg-white focus:border-pink-500 outline-none">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>
            <button type="submit" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-pink-600 text-white text-xs font-bold transition-colors shrink-0">
                খুঁজুন
            </button>
        </form>

    </div>

    <!-- Orders Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/80 bg-slate-50/70 text-[11px] font-black uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-5">অর্ডার নম্বর ও তারিখ</th>
                        <th class="py-3.5 px-5">কাস্টমার / ক্লায়েন্ট</th>
                        <th class="py-3.5 px-5">কাঙ্ক্ষিত সার্ভিস</th>
                        <th class="py-3.5 px-5">বর্তমান অবস্থা</th>
                        <th class="py-3.5 px-5">বাজেট / ফি</th>
                        <th class="py-3.5 px-5">মেসেজিং</th>
                        <th class="py-3.5 px-5 text-right">ম্যানেজ ও চ্যাট</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($orders as $order)
                    <tr class="hover:bg-pink-50/20 transition-colors">
                        
                        <!-- Order # & Date -->
                        <td class="py-4 px-5 align-top">
                            <span class="font-mono font-bold text-slate-900 block">
                                #{{ $order->order_number }}
                            </span>
                            <span class="text-[11px] text-slate-400 block mt-0.5">
                                {{ $order->created_at->format('d M, Y') }}
                            </span>
                            <span class="text-[10px] text-slate-400 block">
                                {{ $order->created_at->diffForHumans() }}
                            </span>
                        </td>

                        <!-- Customer Info with Phone & WhatsApp -->
                        <td class="py-4 px-5 align-top">
                            <p class="font-extrabold text-slate-900 text-sm">
                                {{ $order->client_name }}
                            </p>
                            @if($order->company_name)
                                <p class="text-[11px] text-slate-500">{{ $order->company_name }}</p>
                            @endif
                            <div class="flex items-center gap-2 mt-1.5">
                                <a href="tel:{{ $order->client_phone }}" title="সরাসরি ফোন কল করুন" class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 px-2 py-0.5 rounded-md transition-colors">
                                    <svg class="w-3 h-3 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    <span>{{ $order->client_phone }}</span>
                                </a>

                                <a href="{{ $order->getWhatsAppUrl() }}" target="_blank" title="1-Click WhatsApp মেসেজ পাঠান" class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-2 py-0.5 rounded-md transition-colors">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                    <span>WhatsApp</span>
                                </a>
                            </div>
                        </td>

                        <!-- Service Name & Requirements -->
                        <td class="py-4 px-5 align-top">
                            <p class="font-bold text-slate-900 leading-snug">
                                {{ $order->service_name }}
                            </p>
                            <p class="text-[11px] text-slate-500 line-clamp-2 mt-1 max-w-xs">
                                {{ $order->requirements }}
                            </p>
                            @if($order->attachment_path)
                            <span class="inline-flex items-center gap-1 text-[10px] text-pink-600 font-bold mt-1 bg-pink-50 px-2 py-0.5 rounded">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                <span>ফাইল সংযুক্ত আছে</span>
                            </span>
                            @endif
                        </td>

                        <!-- Current Status & Progress Bar -->
                        <td class="py-4 px-5 align-top space-y-1.5">
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'in_progress' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'review' => 'bg-purple-50 text-purple-700 border-purple-200',
                                    'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'cancelled' => 'bg-red-50 text-red-700 border-red-200',
                                ];
                                $badgeClass = $statusClasses[$order->status] ?? 'bg-slate-50 text-slate-700 border-slate-200';
                            @endphp
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black border {{ $badgeClass }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $order->status === 'completed' ? 'bg-emerald-500' : ($order->status === 'in_progress' ? 'bg-blue-500' : 'bg-amber-500') }}"></span>
                                <span>{{ $order->getStatusLabelBangla() }}</span>
                            </span>
                            <div class="w-24 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                <div class="h-full bg-pink-600 rounded-full" style="width: {{ $order->getProgressPercentage() }}%"></div>
                            </div>
                        </td>

                        <!-- Budget / Final Price -->
                        <td class="py-4 px-5 align-top">
                            @if($order->final_price)
                                <p class="font-extrabold text-emerald-700 text-sm">৳{{ number_format($order->final_price) }}</p>
                                <span class="text-[10px] text-slate-400">নির্ধারিত ফি</span>
                            @elseif($order->budget)
                                <p class="font-bold text-slate-800">{{ $order->budget }}</p>
                                <span class="text-[10px] text-slate-400">কাস্টমার বাজেট</span>
                            @else
                                <span class="text-[11px] text-slate-400">—</span>
                            @endif
                        </td>

                        <!-- Messages count -->
                        <td class="py-4 px-5 align-top">
                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-700 bg-slate-100 px-2.5 py-1 rounded-lg">
                                <svg class="w-3.5 h-3.5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                <span>{{ $order->messages_count ?? $order->messages->count() }}টি</span>
                            </span>
                        </td>

                        <!-- Action -->
                        <td class="py-4 px-5 align-top text-right">
                            <a href="{{ route('admin.service-orders.show', $order->id) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-900 hover:bg-pink-600 text-white text-xs font-bold transition-all shadow-xs">
                                <span>বিস্তারিত ও চ্যাট</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400 text-xs">
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <p class="font-bold text-slate-700">কোনো সার্ভিস অর্ডার পাওয়া যায়নি</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">ফিল্টার পরিবর্তন করে পুনরায় চেষ্টা করুন।</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $orders->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
