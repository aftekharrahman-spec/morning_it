@extends('layouts.admin')

@section('title', 'Promotional Banners & Homepage Showcase — Morning-IT Admin')

@section('content')
<div class="space-y-8 max-w-7xl mx-auto" x-data="adminPromoBannerManager()">

    <!-- Top Master Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider">
                <span>Admin</span>
                <span>/</span>
                <span class="text-pink-600">Marketing & Showcase</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">Promotional Banners & Homepage Showcase</h1>
            <p class="text-xs sm:text-sm text-slate-500">হোমপেইজে হেডার এবং মূল কনটেন্টের মধ্যবর্তী আকর্ষণীয় প্রমোশনাল ব্যানার/স্লাইডার যুক্ত ও নিয়ন্ত্রণ করুন।</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('home') }}" target="_blank" 
               class="px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Live Website দেখুন</span>
            </a>

            <button type="button" @click="openAddModal()" 
                    class="px-6 py-3.5 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-xs shadow-lg shadow-pink-500/25 transition-all transform hover:scale-105 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>+ নতুন ব্যানার যোগ করুন</span>
            </button>
        </div>
    </div>

    <!-- 4 Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Stat 1: Total Banners -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">মোট ব্যানার</p>
                <h3 class="text-3xl font-black text-slate-950 font-heading mt-1">{{ $totalBanners }}</h3>
                <p class="text-[11px] text-slate-500 mt-1">ক্যাম্পেইন ও নোটিশ</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-black">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
        </div>

        <!-- Stat 2: Active Banners (Live on Homepage) -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider">সক্রিয় (Live)</p>
                <h3 class="text-3xl font-black text-emerald-600 font-heading mt-1">{{ $activeBanners }}</h3>
                <p class="text-[11px] text-slate-500 mt-1">হোমপেইজে দৃশ্যমান</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <!-- Stat 3: Hidden / Inactive Banners -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">হাইড / বন্ধ</p>
                <h3 class="text-3xl font-black text-slate-600 font-heading mt-1">{{ $hiddenBanners }}</h3>
                <p class="text-[11px] text-slate-500 mt-1">ড্রাফট বা অফ ব্যানার</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-500 flex items-center justify-center font-black">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
            </div>
        </div>

        <!-- Stat 4: Total Clicks -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-pink-600 uppercase tracking-wider">মোট ক্লিক</p>
                <h3 class="text-3xl font-black text-pink-600 font-heading mt-1">{{ number_format($totalClicks) }}</h3>
                <p class="text-[11px] text-slate-500 mt-1">শিক্ষার্থী ও ভিজিটর ক্লিক</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-pink-50 text-pink-600 flex items-center justify-center font-black">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/></svg>
            </div>
        </div>

    </div>

    <!-- Master Section Toggle Card -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl {{ $promoSectionEnabled ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-400' }} flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <h4 class="font-heading font-black text-base text-slate-900">হোমপেইজ ব্যানার সেকশন মাস্টার সুইচ</h4>
                <p class="text-xs text-slate-500">এই সুইচ বন্ধ করলে হোমপেইজের পুরো ব্যানার সেকশনটি তাৎক্ষণিক হাইড হয়ে যাবে।</p>
            </div>
        </div>

        <form action="{{ route('admin.promotional-banners.toggle-section') }}" method="POST">
            @csrf
            <button type="submit" 
                    class="px-6 py-2.5 rounded-full font-black text-xs transition-all flex items-center gap-2 {{ $promoSectionEnabled ? 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-md shadow-emerald-500/20' : 'bg-slate-200 hover:bg-slate-300 text-slate-700' }}">
                <span class="w-2 h-2 rounded-full {{ $promoSectionEnabled ? 'bg-white animate-pulse' : 'bg-slate-400' }}"></span>
                <span>{{ $promoSectionEnabled ? 'সেকশন চালু আছে (Active)' : 'সেকশন বন্ধ (Disabled)' }}</span>
            </button>
        </form>
    </div>

    <!-- Promotional Banners Table & Management List -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
        
        <!-- Filter & Header Bar -->
        <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <h3 class="font-heading font-black text-lg text-slate-900">ব্যানার তালিকাসমূহ</h3>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-black bg-pink-100 text-pink-800">
                    {{ $banners->total() }}টি ব্যানার
                </span>
            </div>

            <!-- Filter Tabs -->
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.promotional-banners.index') }}" 
                   class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ !request('status') ? 'bg-slate-900 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                    সকল
                </a>
                <a href="{{ route('admin.promotional-banners.index', ['status' => 'active']) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ request('status') === 'active' ? 'bg-emerald-600 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                    সক্রিয়
                </a>
                <a href="{{ route('admin.promotional-banners.index', ['status' => 'inactive']) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ request('status') === 'inactive' ? 'bg-slate-700 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                    হাইড
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-black text-slate-400 uppercase tracking-wider">
                        <th class="py-4 px-6">ব্যানার প্রিভিউ</th>
                        <th class="py-4 px-6">টাইটেল ও লিংক</th>
                        <th class="py-4 px-6 text-center">ক্রম (Order)</th>
                        <th class="py-4 px-6 text-center">ক্লিক সংখ্যা</th>
                        <th class="py-4 px-6 text-center">স্ট্যাটাস</th>
                        <th class="py-4 px-6 text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($banners as $banner)
                    <tr class="hover:bg-slate-50/60 transition-colors group">
                        
                        <!-- Col 1: Image Thumbnail -->
                        <td class="py-4 px-6">
                            <div class="relative w-44 h-16 rounded-xl overflow-hidden shadow-sm border border-slate-200 bg-slate-100 group-hover:shadow-md transition-all">
                                <img src="{{ $banner->image_asset_url }}" alt="{{ $banner->title ?? 'Banner' }}" class="w-full h-full object-cover">
                                @if(!empty($banner->badge_text))
                                <span class="absolute top-1 left-1 px-1.5 py-0.5 rounded-full bg-pink-600 text-white text-[9px] font-black">
                                    {{ $banner->badge_text }}
                                </span>
                                @endif
                            </div>
                        </td>

                        <!-- Col 2: Title & Link -->
                        <td class="py-4 px-6 space-y-1">
                            <h4 class="font-bold text-sm text-slate-900 group-hover:text-pink-600 transition-colors">
                                {{ $banner->title ?: 'অন-টাইটেলড প্রমোশনাল ব্যানার' }}
                            </h4>
                            @if(!empty($banner->subtitle))
                            <p class="text-xs text-slate-500 line-clamp-1">{{ $banner->subtitle }}</p>
                            @endif
                            <div class="flex items-center gap-2 pt-1 text-[11px]">
                                <span class="text-slate-400">Target URL:</span>
                                <a href="{{ $banner->resolved_link_url }}" target="_blank" class="text-pink-600 hover:underline font-mono truncate max-w-xs inline-flex items-center gap-1">
                                    <span>{{ $banner->link_url ?: '/' }}</span>
                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            </div>
                        </td>

                        <!-- Col 3: Order -->
                        <td class="py-4 px-6 text-center font-bold text-slate-700">
                            <span class="w-7 h-7 rounded-lg bg-slate-100 inline-flex items-center justify-center text-xs">
                                {{ $banner->sort_order }}
                            </span>
                        </td>

                        <!-- Col 4: Clicks -->
                        <td class="py-4 px-6 text-center font-bold">
                            <span class="px-2.5 py-1 rounded-full bg-pink-50 text-pink-700 text-xs inline-flex items-center gap-1">
                                <svg class="w-3 h-3 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/></svg>
                                <span>{{ $banner->clicks_count }}</span>
                            </span>
                        </td>

                        <!-- Col 5: Status Toggle Button -->
                        <td class="py-4 px-6 text-center">
                            <form action="{{ route('admin.promotional-banners.toggle', $banner->id) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-all shadow-sm flex items-center gap-1.5 mx-auto {{ $banner->is_active ? 'bg-emerald-100 hover:bg-emerald-200 text-emerald-800' : 'bg-slate-100 hover:bg-slate-200 text-slate-600' }}"
                                        title="ক্লিক করে স্ট্যাটাস পরিবর্তন করুন">
                                    <span class="w-2 h-2 rounded-full {{ $banner->is_active ? 'bg-emerald-600 animate-pulse' : 'bg-slate-400' }}"></span>
                                    <span>{{ $banner->is_active ? 'সক্রিয় (Active)' : 'হাইড (Hidden)' }}</span>
                                </button>
                            </form>
                        </td>

                        <!-- Col 6: Actions (Edit & Delete) -->
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" 
                                        @click="openEditModal({{ json_encode($banner) }})"
                                        class="p-2 rounded-xl text-slate-500 hover:text-pink-600 hover:bg-pink-50 transition-colors" 
                                        title="এডিট করুন">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </button>

                                <form action="{{ route('admin.promotional-banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই ব্যানারটি ডিলিট করতে চান?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="মুছে ফেলুন">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">
                            <div class="max-w-xs mx-auto space-y-3">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 mx-auto flex items-center justify-center font-black">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <p class="text-sm font-bold text-slate-600">কোনো ব্যানার পাওয়া যায়নি</p>
                                <button type="button" @click="openAddModal()" class="px-5 py-2 rounded-xl bg-[#E11D74] text-white text-xs font-bold shadow-md">
                                    + নতুন ব্যানার যোগ করুন
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($banners->hasPages())
        <div class="p-6 border-t border-slate-100">
            {{ $banners->links() }}
        </div>
        @endif

    </div>

    <!-- Modal: Add New Banner -->
    <div x-show="showAddModal" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" 
         style="display: none;">
        
        <div class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-6 max-h-[90vh] overflow-y-auto"
             @click.away="showAddModal = false">
            
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="space-y-0.5">
                    <h3 class="font-heading font-black text-xl text-slate-950">+ নতুন প্রমোশনাল ব্যানার যোগ করুন</h3>
                    <p class="text-xs text-slate-500">হোমপেইজে দেখানোর জন্য সুন্দর একটি ইমেজ আপলোড করুন বা লিংক দিন।</p>
                </div>
                <button type="button" @click="showAddModal = false" class="p-2 rounded-xl text-slate-400 hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('admin.promotional-banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Image Upload with Live Preview -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700">ব্যানার ইমেজ আপলোড করুন <span class="text-rose-500">*</span></label>
                    <div class="relative border-2 border-dashed border-slate-300 hover:border-pink-500 rounded-2xl p-4 text-center cursor-pointer transition-colors bg-slate-50/50"
                         @click="$refs.addFileInput.click()">
                        <input type="file" name="image_file" x-ref="addFileInput" class="hidden" accept="image/*"
                               @change="handleFilePreview($event, 'add')">
                        
                        <template x-if="addPreviewUrl">
                            <div class="space-y-2">
                                <img :src="addPreviewUrl" alt="Preview" class="max-h-48 w-full object-cover rounded-xl shadow-md border border-slate-200">
                                <p class="text-[11px] text-pink-600 font-bold">ইমেজ পরিবর্তন করতে পুনরায় ক্লিক করুন</p>
                            </div>
                        </template>

                        <template x-if="!addPreviewUrl">
                            <div class="py-6 space-y-2">
                                <div class="w-12 h-12 rounded-2xl bg-pink-50 text-pink-600 mx-auto flex items-center justify-center font-black">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <p class="text-xs font-bold text-slate-700">কম্পিউটার থেকে ইমেজ সিলেক্ট করুন</p>
                                <p class="text-[11px] text-slate-400">JPG, PNG, WebP (প্রস্তাবিত অনুপাত: 1360x360 বা 16:4)</p>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Or Image URL -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">অথবা সরাসরি ইমেজ URL দিন (অপশনাল)</label>
                    <input type="text" name="image_url" placeholder="https://example.com/banner.jpg" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                </div>

                <!-- Title & Subtitle -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">টাইটেল (Headline)</label>
                        <input type="text" name="title" placeholder="যেমন: নতুন ব্যাচে ভর্তি চলছে!" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">ব্যাজ টেক্সট (Badge)</label>
                        <input type="text" name="badge_text" placeholder="যেমন: SPECIAL SCHOLARSHIP" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">সাব-টাইটেল / বিবরণ</label>
                    <input type="text" name="subtitle" placeholder="যেমন: ফ্ল্যাগশিপ আইটি কোর্সে ৫০% ছাড়..." 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                </div>

                <!-- Destination Link & Target -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2 space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">ক্লিক করলে কোথায় যাবে? (Link URL)</label>
                        <input type="text" name="link_url" value="/courses" placeholder="/courses বা https://..." 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none font-mono">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">টার্গেট</label>
                        <select name="target" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                            <option value="_self">একই ট্যাবে ওপেন (_self)</option>
                            <option value="_blank">নতুন ট্যাবে ওপেন (_blank)</option>
                        </select>
                    </div>
                </div>

                <!-- Sort Order & Active Switch -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center pt-2">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">প্রদর্শন ক্রম (Sort Order)</label>
                        <input type="number" name="sort_order" value="0" min="0" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="flex items-center gap-3 pt-4 sm:pt-0">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                            <span class="ml-3 text-xs font-bold text-slate-700">তাত্ক্ষণিকভাবে লাইভ করুন (Active)</span>
                        </label>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" @click="showAddModal = false" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100">
                        বাতিল
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white text-xs font-black shadow-md shadow-pink-500/25">
                        সংরক্ষণ ও লাইভ করুন
                    </button>
                </div>

            </form>

        </div>
    </div>

    <!-- Modal: Edit Banner -->
    <div x-show="showEditModal" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" 
         style="display: none;">
        
        <div class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-6 max-h-[90vh] overflow-y-auto"
             @click.away="showEditModal = false">
            
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="space-y-0.5">
                    <h3 class="font-heading font-black text-xl text-slate-950">প্রমোশনাল ব্যানার এডিট করুন</h3>
                    <p class="text-xs text-slate-500">ব্যানারের তথ্য বা ছবি পরিবর্তন করুন।</p>
                </div>
                <button type="button" @click="showEditModal = false" class="p-2 rounded-xl text-slate-400 hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="'{{ url('admin/promotional-banners') }}/' + (editData.id || '')" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Current Image / Replace -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700">ব্যানার ইমেজ (পরিবর্তন করতে নতুন ইমেজ সিলেক্ট করুন)</label>
                    <div class="relative border-2 border-dashed border-slate-300 hover:border-pink-500 rounded-2xl p-4 text-center cursor-pointer transition-colors bg-slate-50/50"
                         @click="$refs.editFileInput.click()">
                        <input type="file" name="image_file" x-ref="editFileInput" class="hidden" accept="image/*"
                               @change="handleFilePreview($event, 'edit')">
                        
                        <div class="space-y-2">
                            <img :src="editPreviewUrl || editData.image_url" alt="Preview" class="max-h-48 w-full object-cover rounded-xl shadow-md border border-slate-200">
                            <p class="text-[11px] text-pink-600 font-bold">ইমেজ পরিবর্তন করতে এখানে ক্লিক করুন</p>
                        </div>
                    </div>
                </div>

                <!-- Or Image URL -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">ইমেজ URL</label>
                    <input type="text" name="image_url" x-model="editData.image_url" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                </div>

                <!-- Title & Badge -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">টাইটেল</label>
                        <input type="text" name="title" x-model="editData.title" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">ব্যাজ টেক্সট</label>
                        <input type="text" name="badge_text" x-model="editData.badge_text" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">সাব-টাইটেল</label>
                    <input type="text" name="subtitle" x-model="editData.subtitle" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                </div>

                <!-- Destination Link & Target -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2 space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Link URL</label>
                        <input type="text" name="link_url" x-model="editData.link_url" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none font-mono">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">টার্গেট</label>
                        <select name="target" x-model="editData.target" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                            <option value="_self">একই ট্যাবে ওপেন (_self)</option>
                            <option value="_blank">নতুন ট্যাবে ওপেন (_blank)</option>
                        </select>
                    </div>
                </div>

                <!-- Sort Order & Active Switch -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center pt-2">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">প্রদর্শন ক্রম (Sort Order)</label>
                        <input type="number" name="sort_order" x-model="editData.sort_order" min="0" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="flex items-center gap-3 pt-4 sm:pt-0">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" :checked="editData.is_active" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                            <span class="ml-3 text-xs font-bold text-slate-700">সক্রিয় রাখুন (Active)</span>
                        </label>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" @click="showEditModal = false" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100">
                        বাতিল
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white text-xs font-black shadow-md shadow-pink-500/25">
                        আপডেট করুন
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
function adminPromoBannerManager() {
    return {
        showAddModal: false,
        showEditModal: false,
        addPreviewUrl: null,
        editPreviewUrl: null,
        editData: {},

        openAddModal() {
            this.addPreviewUrl = null;
            this.showAddModal = true;
        },

        openEditModal(banner) {
            this.editData = { ...banner };
            this.editPreviewUrl = banner.image_asset_url || banner.image_url;
            this.showEditModal = true;
        },

        handleFilePreview(event, type) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    if (type === 'add') {
                        this.addPreviewUrl = e.target.result;
                    } else {
                        this.editPreviewUrl = e.target.result;
                    }
                };
                reader.readAsDataURL(file);
            }
        }
    }
}
</script>
@endsection
