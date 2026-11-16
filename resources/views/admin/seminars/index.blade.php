@extends('layouts.admin')

@section('title', 'Free Seminars Manager — Morning-IT Admin')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="{ 
    showCreateModal: false, 
    showEditModal: false,
    showSettingsPanel: false,
    bannerPreview: null,
    selectedPreset: '',
    bannerUrlInput: '',
    editData: {
        id: null,
        title: '',
        category: '',
        speaker_name: '',
        speaker_title: '',
        platform: '',
        venue: '',
        meet_link: '',
        start_at: '',
        end_at: '',
        topic_outline: '',
        banner_badge: '',
        recording_url: '',
        sort_order: 0,
        max_seats: 200,
        is_live: false,
        is_active: true,
        is_featured: false,
        thumbnail: '',
        thumbnail_url: ''
    },
    editBannerPreview: null,
    editSelectedPreset: '',
    editBannerUrlInput: '',
    openEditModal(item) {
        this.editData = {
            id: item.id,
            title: item.title || '',
            category: item.category || '',
            speaker_name: item.speaker_name || '',
            speaker_title: item.speaker_title || '',
            platform: item.platform || '',
            venue: item.venue || '',
            meet_link: item.meet_link || '',
            start_at: item.start_at ? item.start_at.substring(0, 16).replace(' ', 'T') : '',
            end_at: item.end_at ? item.end_at.substring(0, 16).replace(' ', 'T') : '',
            topic_outline: item.topic_outline || '',
            banner_badge: item.banner_badge || '',
            recording_url: item.recording_url || '',
            sort_order: item.sort_order ?? 0,
            max_seats: item.max_seats ?? 200,
            is_live: Boolean(item.is_live),
            is_active: item.is_active === undefined ? true : Boolean(item.is_active),
            is_featured: Boolean(item.is_featured),
            thumbnail: item.thumbnail || '',
            thumbnail_url: item.thumbnail_url || ''
        };
        this.editBannerPreview = item.thumbnail_url || null;
        this.editSelectedPreset = item.thumbnail && item.thumbnail.startsWith('images/') ? item.thumbnail : '';
        this.editBannerUrlInput = item.thumbnail && (item.thumbnail.startsWith('http://') || item.thumbnail.startsWith('https://')) ? item.thumbnail : '';
        this.showEditModal = true;
    }
}">

    <datalist id="seminar-categories-datalist">
        <option value="ওয়েব ডেভেলপমেন্ট ও AI">
        <option value="গ্রাফিক্স ও UI/UX ডিজাইন">
        <option value="ডিজিটাল মার্কেটিং ও SEO">
        <option value="ফ্রিল্যান্সিং ক্যারিয়ার">
        <option value="লোগো ডিজাইন ও ব্র্যান্ডিং">
        <option value="ভিডিও এডিটিং ও মোশন">
        <option value="মাইক্রো-জব ও অনলাইন ইনকাম">
        <option value="কর্পোরেট ও অফিস কম্পিউটিং">
    </datalist>

    <!-- Top Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider">
                <span>Management</span>
                <span>/</span>
                <span class="text-pink-600">Seminar Control Studio</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">ফ্রি সেমিনার ও ব্যানার ম্যানেজার</h1>
            <p class="text-xs sm:text-sm text-slate-500">এখান থেকে নতুন সেমিনার তৈরি, কাস্টম ব্যানার যুক্ত, হোমপেজে পিন/হাইড, ক্লোন এবং লাইভ ব্রডকাস্ট সম্পূর্ণ নিয়ন্ত্রণ করুন।</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" @click="showCreateModal = true; bannerPreview = null; selectedPreset = ''; bannerUrlInput = ''"
                    class="px-5 py-2.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-lg shadow-pink-500/25 transition-all flex items-center gap-2 hover:scale-[1.02] cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>+ নতুন সেমিনার ও ব্যানার যোগ করুন</span>
            </button>

            <button type="button" @click="showSettingsPanel = !showSettingsPanel"
                    class="px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-extrabold text-xs border border-slate-200 transition-all flex items-center gap-1.5 cursor-pointer">
                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>হেডার ও পেজ সেটিংস</span>
            </button>

            <a href="{{ route('seminars.index') }}" target="_blank" class="px-4 py-2.5 rounded-2xl bg-pink-50 hover:bg-pink-100 text-pink-700 font-bold text-xs border border-pink-200 transition-all flex items-center gap-1.5">
                <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                <span>লাইভ পেজ দেখুন →</span>
            </a>
        </div>
    </div>

    <!-- 5 KPI Summary Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">মোট সেমিনার</span>
            <p class="font-heading font-black text-2xl text-slate-950 mt-1">{{ $totalSeminarsCount }}</p>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-emerald-200/80 shadow-xs">
            <span class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider block">পাবলিশড (Active)</span>
            <p class="font-heading font-black text-2xl text-emerald-700 mt-1">{{ $activeCount }}</p>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-pink-200/80 shadow-xs">
            <span class="text-[11px] font-bold text-pink-600 uppercase tracking-wider block">আসন্ন (Upcoming)</span>
            <p class="font-heading font-black text-2xl text-pink-700 mt-1">{{ $upcomingCount }}</p>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-rose-200/80 shadow-xs">
            <span class="text-[11px] font-bold text-rose-600 uppercase tracking-wider block">এখন লাইভ (Live Now)</span>
            <p class="font-heading font-black text-2xl text-rose-600 mt-1">{{ $liveNowCount }}</p>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-indigo-200/80 shadow-xs col-span-2 sm:col-span-1">
            <span class="text-[11px] font-bold text-indigo-600 uppercase tracking-wider block">মোট রেজিস্ট্রেশন</span>
            <p class="font-heading font-black text-2xl text-indigo-700 mt-1">{{ number_format($totalRegisteredCount) }}</p>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2">
        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold space-y-1">
        @foreach($errors->all() as $err)
            <p class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>{{ $err }}</span>
            </p>
        @endforeach
    </div>
    @endif

    <!-- Collapsible Page Header & Homepage Seminars Section Controls -->
    <div x-show="showSettingsPanel" x-cloak class="bg-white rounded-3xl border-2 border-slate-200 p-6 sm:p-8 shadow-md space-y-5">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <h3 class="font-heading font-black text-lg text-slate-950">পাবলিক সেমিনার পেজ ও হোমপেজ সেকশন কন্ট্রোল</h3>
                <p class="text-xs text-slate-500">ওয়েবসাইটের <code class="px-1.5 py-0.5 rounded bg-slate-100">/seminars</code> পেজের হিরো টেক্সট এবং হোমপেজ সেমিনার সেকশন এখান থেকে নিয়ন্ত্রণ করুন।</p>
            </div>
            <button type="button" @click="showSettingsPanel = false" class="text-xs font-bold text-slate-500 hover:text-slate-900">বন্ধ করুন ✕</button>
        </div>

        <form action="{{ route('admin.seminars.settings') }}" method="POST" class="space-y-4">
            @csrf
            <div class="p-4 rounded-2xl bg-pink-50/70 border border-pink-200 flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-black text-slate-900">হোমপেজে ফ্রি সেমিনার সেকশন প্রদর্শন করুন</p>
                    <p class="text-[11px] text-slate-500">বন্ধ করলে হোমপেজ থেকে সেমিনার গ্রিড লুকানো থাকবে (পাবলিক /seminars পেজ চালু থাকবে)।</p>
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer font-bold text-xs text-pink-700">
                    <input type="checkbox" name="section_seminars_enabled" value="1" {{ ($pageSettings['section_seminars_enabled'] ?? '1') === '1' ? 'checked' : '' }} class="w-4 h-4 text-pink-600 rounded">
                    <span>Active</span>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-700">সেমিনার পেজ ব্যাজ টেক্সট</label>
                    <input type="text" name="seminars_hero_badge" value="{{ $pageSettings['seminars_hero_badge'] }}" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900">
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-700">সেমিনার পেজ প্রধান হেডলাইন</label>
                    <input type="text" name="seminars_hero_title" required value="{{ $pageSettings['seminars_hero_title'] }}" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900">
                </div>
            </div>

            <div class="space-y-1">
                <label class="text-xs font-bold text-slate-700">সেমিনার পেজ সাব-টাইটেল</label>
                <textarea name="seminars_hero_subtitle" rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900">{{ $pageSettings['seminars_hero_subtitle'] }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-700">হোমপেজ সেকশন শিরোনাম</label>
                    <input type="text" name="sec_seminars_title" value="{{ $pageSettings['sec_seminars_title'] }}" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900">
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-700">হোমপেজ সেকশন বিবরণ</label>
                    <input type="text" name="sec_seminars_desc" value="{{ $pageSettings['sec_seminars_desc'] }}" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-2xl bg-slate-900 hover:bg-pink-600 text-white text-xs font-black transition-colors cursor-pointer">
                    সেটিংস সেভ করুন →
                </button>
            </div>
        </form>
    </div>

    <!-- Filter Toolbar + Seminars List -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden space-y-6 p-6 sm:p-8">
        
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-slate-100 pb-5">
            <!-- Status Filter Tabs -->
            <div class="flex flex-wrap items-center gap-2">
                @php
                    $tabs = [
                        'all' => ['label' => 'সকল', 'count' => $totalSeminarsCount],
                        'upcoming' => ['label' => 'আসন্ন', 'count' => $upcomingCount],
                        'live' => ['label' => '🔴 লাইভ', 'count' => $liveNowCount],
                        'draft' => ['label' => 'ড্রাফট / হাইড', 'count' => $draftCount],
                        'past' => ['label' => 'পূর্ববর্তী', 'count' => null],
                    ];
                @endphp
                @foreach($tabs as $key => $info)
                <a href="{{ route('admin.seminars.index', array_filter(['status' => $key, 'search' => $search])) }}"
                   class="px-4 py-2 rounded-2xl text-xs font-black transition-all {{ $status === $key ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    {{ $info['label'] }}@if($info['count'] !== null) ({{ $info['count'] }})@endif
                </a>
                @endforeach
            </div>

            <!-- Search Input -->
            <form action="{{ route('admin.seminars.index') }}" method="GET" class="flex items-center gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="text" name="search" value="{{ $search }}" placeholder="শিরোনাম, স্পিকার বা ক্যাটাগরি খুঁজুন..."
                       class="w-full sm:w-64 px-4 py-2 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                <button type="submit" class="px-4 py-2 rounded-2xl bg-slate-900 hover:bg-pink-600 text-white text-xs font-bold transition-colors shrink-0">
                    খুঁজুন
                </button>
            </form>
        </div>

        <div class="space-y-4">
            @forelse($seminars as $c)
            <div class="p-5 sm:p-6 rounded-2xl border {{ $c->is_active ? 'bg-slate-50/70 border-slate-200/90 hover:bg-white' : 'bg-amber-50/30 border-amber-200/80 opacity-90' }} space-y-4 hover:shadow-md transition-all">
                
                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-5">
                    
                    <!-- Left: Poster Preview & Info -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 flex-1 min-w-0">
                        <!-- Poster Thumbnail (16:9 ratio) -->
                        <div class="relative w-full sm:w-48 aspect-video rounded-2xl overflow-hidden bg-slate-900 border border-slate-200 shrink-0 shadow-sm group">
                            <img src="{{ $c->thumbnail_url }}" alt="{{ $c->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <span class="absolute bottom-1.5 right-1.5 text-[9px] font-black px-2 py-0.5 rounded bg-black/75 text-white backdrop-blur-xs">
                                @if($c->thumbnail && str_starts_with($c->thumbnail, 'http'))
                                    ক্লাউড / URL
                                @elseif($c->thumbnail && str_starts_with($c->thumbnail, 'uploads/'))
                                    কাস্টম আপলোড
                                @elseif($c->thumbnail)
                                    ব্যানার প্রিসেট
                                @else
                                    অটো ব্যানার
                                @endif
                            </span>
                            @if(!empty($c->banner_badge))
                            <span class="absolute top-1.5 left-1.5 text-[9px] font-black px-2 py-0.5 rounded-full bg-[#E11D74] text-white shadow">
                                {{ $c->banner_badge }}
                            </span>
                            @endif
                        </div>

                        <!-- Seminar Details -->
                        <div class="space-y-1.5 flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                @if($c->is_live)
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black flex items-center gap-1.5 bg-red-500 text-white animate-pulse">
                                        <span class="w-2 h-2 rounded-full bg-white"></span>
                                        <span>LIVE NOW</span>
                                    </span>
                                @elseif(!$c->is_active)
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black bg-amber-100 text-amber-800 border border-amber-300">
                                        HIDDEN / DRAFT
                                    </span>
                                @elseif($c->computed_status === 'past')
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black bg-slate-200 text-slate-700">
                                        PAST / REPLAY
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black flex items-center gap-1.5 bg-emerald-100 text-emerald-800">
                                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                        <span>UPCOMING & ACTIVE</span>
                                    </span>
                                @endif

                                @if($c->is_featured)
                                    <span class="px-2.5 py-0.5 rounded-full bg-amber-400 text-slate-950 text-[10px] font-black">
                                        ★ হোমপেজে পিন করা
                                    </span>
                                @endif

                                <span class="px-2.5 py-0.5 rounded-lg bg-pink-50 text-pink-700 text-xs font-black border border-pink-200">
                                    {{ $c->category }}
                                </span>
                                <span class="text-xs text-slate-500 font-bold flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>{{ $c->start_at ? $c->start_at->format('d M Y — h:i A') : 'TBD' }}</span>
                                </span>
                            </div>
                            <h4 class="font-heading font-black text-base text-slate-900">{{ $c->title }}</h4>
                            <p class="text-xs text-slate-600 flex flex-wrap items-center gap-x-3 gap-y-1">
                                <span>স্পিকার: <strong class="text-slate-900 font-extrabold">{{ $c->speaker_name }}</strong>{{ $c->speaker_title ? " ({$c->speaker_title})" : '' }}</span>
                                <span>•</span>
                                <span>প্ল্যাটফর্ম: <strong class="text-pink-600 font-extrabold">{{ $c->platform }}</strong></span>
                                <span>•</span>
                                <span>রেজিস্ট্রেশন: <strong class="text-slate-900">{{ $c->registered_count }}</strong>{{ $c->max_seats ? "/{$c->max_seats}" : '' }}</span>
                            </p>
                        </div>
                    </div>

                    <!-- Right: Executive Action Buttons -->
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <!-- Edit Banner & Details -->
                        <button type="button" 
                                @click="openEditModal({{ json_encode($c) }})"
                                class="px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-extrabold flex items-center gap-1.5 transition-colors border border-blue-200 shadow-xs cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            <span>এডিট ও ব্যানার</span>
                        </button>

                        <!-- Toggle Active / Hidden -->
                        <form action="{{ route('admin.seminars.toggle-active', $c->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-2 rounded-xl text-xs font-black border transition-all cursor-pointer {{ $c->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-amber-100 text-amber-800 border-amber-300 hover:bg-amber-200' }}" title="ওয়েবসাইটে দেখান/লুকান">
                                {{ $c->is_active ? '✓ পাবলিশড' : 'হাইড করা' }}
                            </button>
                        </form>

                        <!-- Toggle Featured Pin -->
                        <form action="{{ route('admin.seminars.toggle-featured', $c->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-2 rounded-xl text-xs font-black border transition-all cursor-pointer {{ $c->is_featured ? 'bg-amber-100 text-amber-900 border-amber-300' : 'bg-white text-slate-600 border-slate-200 hover:bg-amber-50' }}" title="হোমপেজে ফিচার্ড পিন করুন">
                                {{ $c->is_featured ? '★ পিনড' : '☆ পিন করুন' }}
                            </button>
                        </form>

                        <!-- Toggle Live State -->
                        <form action="{{ route('admin.seminars.toggle-live', $c->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-2 rounded-xl text-xs font-black flex items-center gap-1 {{ $c->is_live ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-slate-200 hover:bg-slate-300 text-slate-800' }} transition-all cursor-pointer">
                                <span>{{ $c->is_live ? 'স্টপ লাইভ' : 'গো লাইভ' }}</span>
                            </button>
                        </form>

                        <!-- Duplicate / Clone for Next Session -->
                        <form action="{{ route('admin.seminars.duplicate', $c->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 text-xs font-black transition-all cursor-pointer" title="নতুন তারিখে একই ব্যানারসহ ডুপ্লিকেট করুন">
                                ক্লোন
                            </button>
                        </form>

                        <!-- Delete -->
                        <form action="{{ route('admin.seminars.destroy', $c->id) }}" method="POST" onsubmit="return confirm('সেমিনারটি স্থায়ীভাবে মুছে ফেলতে চান?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold transition-all cursor-pointer" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Quick Meet Link Update Form -->
                <form action="{{ route('admin.seminars.update-link', $c->id) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 pt-3 border-t border-slate-200/80">
                    @csrf
                    <span class="text-xs font-bold text-slate-600 shrink-0 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        <span>লাইভ সেমিনার লিংক:</span>
                    </span>
                    <input type="url" name="meet_link" value="{{ $c->meet_link }}" required
                           class="flex-1 px-3.5 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-900 focus:border-pink-500 outline-none">
                    
                    <button type="submit" class="px-4 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs transition-colors shrink-0 cursor-pointer">
                        লিংক সেভ করুন
                    </button>
                </form>

            </div>
            @empty
            <div class="text-center py-16 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200 space-y-3">
                <div class="w-12 h-12 rounded-full bg-pink-50 text-[#E11D74] flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <p class="text-slate-500 text-xs font-bold">এই ফিল্টারে কোনো সেমিনার পাওয়া যায়নি।</p>
                <button type="button" @click="showCreateModal = true" class="px-5 py-2.5 rounded-2xl bg-[#E11D74] text-white font-extrabold text-xs shadow-md">
                    + নতুন সেমিনার তৈরি করুন
                </button>
            </div>
            @endforelse
        </div>

        <div class="pt-4">
            {{ $seminars->links() }}
        </div>

    </div>

    <!-- POPUP MODAL 1: Create New Seminar (With Custom Banner Upload, URL & 8 Presets) -->
    <div x-show="showCreateModal" 
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4 min-h-screen"
         x-transition
         style="display: none;">
        
        <div class="bg-white rounded-3xl max-w-3xl w-full max-h-[92vh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden my-auto"
             @click.away="showCreateModal = false">
            
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-white shrink-0">
                <div class="space-y-0.5">
                    <h3 class="font-heading font-black text-xl text-slate-950">+ নতুন ফ্রি সেমিনার ও ব্যানার তৈরি করুন</h3>
                    <p class="text-xs text-slate-500">কাস্টম পোস্টার ব্যানার আপলোড বা প্রিসেট নির্বাচন করে সম্পূর্ণ প্রফেশনাল সেমিনার পাবলিশ করুন।</p>
                </div>
                <button type="button" @click="showCreateModal = false" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('admin.seminars.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 overflow-hidden">
                @csrf

                <div class="p-6 overflow-y-auto space-y-4 flex-1">

                    <!-- Seminar Banner Image Upload, URL & Curated Presets -->
                    <div class="space-y-3 bg-slate-50/80 p-4 rounded-2xl border border-slate-200/90">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-black text-slate-900 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>সেমিনার ব্যানার / পোস্টার ছবি (Custom Poster Image)</span>
                            </label>
                            <span class="text-[10px] text-slate-400 font-bold">JPG, PNG, WEBP (সর্বোচ্চ ৫MB)</span>
                        </div>

                        <div class="relative border-2 border-dashed border-slate-300 hover:border-pink-500 rounded-2xl p-3 bg-white transition-all text-center">
                            <template x-if="bannerPreview">
                                <div class="relative group">
                                    <img :src="bannerPreview" class="h-48 w-full object-cover rounded-xl shadow-md border border-slate-200">
                                    <button type="button" @click="bannerPreview = null; selectedPreset = ''; bannerUrlInput = ''; document.getElementById('thumbnail_file_create').value = ''" 
                                            class="absolute top-2 right-2 px-2.5 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-lg">
                                        ছবি রিমুভ ✕
                                    </button>
                                </div>
                            </template>

                            <template x-if="!bannerPreview">
                                <div class="py-4 flex flex-col items-center justify-center cursor-pointer" @click="document.getElementById('thumbnail_file_create').click()">
                                    <div class="w-12 h-12 rounded-2xl bg-pink-50 text-pink-600 flex items-center justify-center mb-2 shadow-xs">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <p class="text-xs font-black text-slate-800">ক্লিক করে নতুন সেমিনার ব্যানার আপলোড করুন</p>
                                    <p class="text-[10px] text-slate-500 mt-0.5">রেকমেন্ডেড সাইজ: ১৬:৯ (যেমন: 1280×720px)</p>
                                </div>
                            </template>

                            <input type="file" id="thumbnail_file_create" name="thumbnail_file" accept="image/png, image/jpeg, image/jpg, image/webp" class="hidden"
                                   @change="if ($event.target.files.length) { bannerPreview = URL.createObjectURL($event.target.files[0]); selectedPreset = ''; bannerUrlInput = ''; }">
                        </div>

                        <!-- 1-Click 8 Curated Presets -->
                        <div>
                            <span class="text-[11px] font-extrabold text-slate-600 block mb-1.5">অথবা রেডিমেড ব্যানার প্রিসেট নির্বাচন করুন (১-ক্লিক):</span>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                @foreach($bannerPresets as $preset)
                                <label class="cursor-pointer border-2 rounded-xl p-1 transition-all relative overflow-hidden group" 
                                       :class="selectedPreset === '{{ $preset['path'] }}' ? 'border-pink-600 bg-pink-50/50 shadow-md ring-2 ring-pink-500/20' : 'border-slate-200 hover:border-pink-300'">
                                    <input type="radio" name="thumbnail_preset" value="{{ $preset['path'] }}" class="hidden" 
                                           @change="selectedPreset = '{{ $preset['path'] }}'; bannerPreview = '{{ asset($preset['path']) }}'; bannerUrlInput = ''; document.getElementById('thumbnail_file_create').value = ''">
                                    <img src="{{ asset($preset['path']) }}" class="h-14 w-full object-cover rounded-lg">
                                    <span class="block text-[9px] font-bold text-center text-slate-700 mt-1 truncate">{{ $preset['label'] }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Direct URL fallback -->
                        <div>
                            <label class="text-[11px] font-bold text-slate-600 block mb-1">অথবা সরাসরি ব্যানার ইমেজ URL দিন (ঐচ্ছিক):</label>
                            <input type="text" name="thumbnail_url" x-model="bannerUrlInput" @input="if(bannerUrlInput.trim()){ bannerPreview = bannerUrlInput; selectedPreset = ''; }"
                                   placeholder="https://... বা images/seminar-graphic-design.jpg"
                                   class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-mono text-slate-800 focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2 space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">সেমিনার শিরোনাম / টপিক <span class="text-pink-600">*</span></label>
                            <input type="text" name="title" required placeholder="উদাঃ ফ্রি ফ্রিল্যান্সিং ও গ্রাফিক্স ক্যারিয়ার মাস্টারক্লাস" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">ব্যানার ব্যাজ (ঐচ্ছিক)</label>
                            <input type="text" name="banner_badge" placeholder="উদাঃ 🔥 নতুন ওয়েবিনার" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">ক্যাটাগরি <span class="text-pink-600">*</span></label>
                            <input type="text" name="category" list="seminar-categories-datalist" required value="ফ্রিল্যান্সিং ক্যারিয়ার" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">স্পিকার / মেন্টরের নাম <span class="text-pink-600">*</span></label>
                            <input type="text" name="speaker_name" required value="জাকির হোসাইন ও মেন্টর প্যানেল" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">স্পিকার পদবি (ঐচ্ছিক)</label>
                            <input type="text" name="speaker_title" placeholder="উদাঃ Lead Mentor & Creative Director" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">Google Meet / Zoom লাইভ লিঙ্ক <span class="text-pink-600">*</span></label>
                            <input type="url" name="meet_link" required value="https://meet.google.com/morning-it-live" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">রেকর্ডিং / রিপ্লে লিংক (ঐচ্ছিক)</label>
                            <input type="url" name="recording_url" placeholder="https://youtube.com/watch?v=..."
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono font-medium text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">প্ল্যাটফর্ম <span class="text-pink-600">*</span></label>
                            <input type="text" name="platform" required value="Google Meet + ক্যাম্পাস ল্যাব" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">স্থান / ভেন্যু (Venue)</label>
                            <input type="text" name="venue" placeholder="অনলাইন + চাঁপাইনবাবগঞ্জ সদর ক্যাম্পাস ল্যাব" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div class="sm:col-span-1 space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">শুরুর তারিখ ও সময় *</label>
                            <input type="datetime-local" name="start_at" required value="{{ now()->addDays(2)->setTime(20, 0)->format('Y-m-d\TH:i') }}" 
                                   class="w-full px-3 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                        <div class="sm:col-span-1 space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">সমাপ্তির সময়</label>
                            <input type="datetime-local" name="end_at" value="{{ now()->addDays(2)->setTime(22, 0)->format('Y-m-d\TH:i') }}" 
                                   class="w-full px-3 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">আসন সংখ্যা (Max Seats)</label>
                            <input type="number" name="max_seats" min="1" value="200" 
                                   class="w-full px-3 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">অর্ডার (Sort Priority)</label>
                            <input type="number" name="sort_order" min="0" value="0" 
                                   class="w-full px-3 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">সেমিনারের বিবরণ ও আলোচ্য বিষয়</label>
                        <textarea name="topic_outline" rows="2" placeholder="ফ্রি ক্যারিয়ার সেমিনার ও গাইডলাইন সেশন।"
                                  class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="p-3 rounded-2xl bg-emerald-50/70 border border-emerald-200 flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 text-emerald-600 rounded">
                            <span class="text-xs font-bold text-slate-800">ওয়েবসাইটে পাবলিশ রাখুন</span>
                        </label>
                        <label class="p-3 rounded-2xl bg-amber-50/70 border border-amber-200 flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="is_featured" value="1" checked class="w-4 h-4 text-amber-600 rounded">
                            <span class="text-xs font-bold text-slate-800">হোমপেজে ফিচার্ড করুন</span>
                        </label>
                        <label class="p-3 rounded-2xl bg-pink-50/70 border border-pink-200 flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="is_live" value="1" class="w-4 h-4 text-pink-600 rounded">
                            <span class="text-xs font-bold text-slate-800">এখনই Live চালু করুন</span>
                        </label>
                    </div>

                </div>

                <div class="px-6 py-3.5 border-t border-slate-100 flex items-center justify-end gap-3 bg-slate-50/90 shrink-0">
                    <button type="button" @click="showCreateModal = false" class="px-5 py-2.5 rounded-2xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition-colors">
                        বাতিল
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-lg shadow-pink-500/25 transition-all cursor-pointer">
                        + সেমিনার পাবলিশ করুন →
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- POPUP MODAL 2: Edit Seminar & Banner Image -->
    <div x-show="showEditModal" 
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4 min-h-screen"
         x-transition
         style="display: none;">
        
        <div class="bg-white rounded-3xl max-w-3xl w-full max-h-[92vh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden my-auto"
             @click.away="showEditModal = false">
            
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-white shrink-0">
                <div class="space-y-0.5">
                    <h3 class="font-heading font-black text-xl text-slate-950">সেমিনার ও ব্যানার এডিট করুন</h3>
                    <p class="text-xs text-slate-500">পোস্টার ব্যানার পরিবর্তন, শিরোনাম, সময়, লিংক ও ভিজিবিলিটি আপডেট করুন।</p>
                </div>
                <button type="button" @click="showEditModal = false" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="'{{ url('/admin/seminars') }}/' + editData.id" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 overflow-hidden">
                @csrf
                @method('PUT')

                <div class="p-6 overflow-y-auto space-y-4 flex-1">

                    <!-- Seminar Banner Image Upload, URL & Presets for Edit -->
                    <div class="space-y-3 bg-slate-50/80 p-4 rounded-2xl border border-slate-200/90">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-black text-slate-900 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>সেমিনার ব্যানার / পোস্টার ছবি পরিবর্তন</span>
                            </label>
                            <span class="text-[10px] text-slate-400 font-bold">JPG, PNG, WEBP</span>
                        </div>

                        <div class="relative border-2 border-dashed border-slate-300 hover:border-pink-500 rounded-2xl p-3 bg-white transition-all text-center">
                            <template x-if="editBannerPreview">
                                <div class="relative group">
                                    <img :src="editBannerPreview" class="h-48 w-full object-cover rounded-xl shadow-md border border-slate-200">
                                    <button type="button" @click="document.getElementById('thumbnail_file_edit').click()" 
                                            class="absolute top-2 right-2 px-2.5 py-1 rounded-lg bg-slate-900 hover:bg-black text-white text-xs font-bold shadow-lg flex items-center gap-1">
                                        <span>নতুন ছবি আপলোড</span>
                                    </button>
                                </div>
                            </template>

                            <template x-if="!editBannerPreview">
                                <div class="py-4 flex flex-col items-center justify-center cursor-pointer" @click="document.getElementById('thumbnail_file_edit').click()">
                                    <p class="text-xs font-black text-slate-800">কম্পিউটার বা মোবাইল থেকে নতুন পোস্টার দিন</p>
                                </div>
                            </template>

                            <input type="file" id="thumbnail_file_edit" name="thumbnail_file" accept="image/png, image/jpeg, image/jpg, image/webp" class="hidden"
                                   @change="if ($event.target.files.length) { editBannerPreview = URL.createObjectURL($event.target.files[0]); editSelectedPreset = ''; editBannerUrlInput = ''; }">
                        </div>

                        <div>
                            <span class="text-[11px] font-extrabold text-slate-600 block mb-1.5">অথবা প্রিসেট ব্যানার বেছে নিন:</span>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                @foreach($bannerPresets as $preset)
                                <label class="cursor-pointer border-2 rounded-xl p-1 transition-all relative overflow-hidden group" 
                                       :class="editSelectedPreset === '{{ $preset['path'] }}' ? 'border-pink-600 bg-pink-50/50 shadow-md ring-2 ring-pink-500/20' : 'border-slate-200 hover:border-pink-300'">
                                    <input type="radio" name="thumbnail_preset" value="{{ $preset['path'] }}" class="hidden" 
                                           @change="editSelectedPreset = '{{ $preset['path'] }}'; editBannerPreview = '{{ asset($preset['path']) }}'; editBannerUrlInput = ''; document.getElementById('thumbnail_file_edit').value = ''">
                                    <img src="{{ asset($preset['path']) }}" class="h-14 w-full object-cover rounded-lg">
                                    <span class="block text-[9px] font-bold text-center text-slate-700 mt-1 truncate">{{ $preset['label'] }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="text-[11px] font-bold text-slate-600 block mb-1">অথবা সরাসরি ব্যানার ইমেজ URL দিন:</label>
                            <input type="text" name="thumbnail_url" x-model="editBannerUrlInput" @input="if(editBannerUrlInput.trim()){ editBannerPreview = editBannerUrlInput; editSelectedPreset = ''; }"
                                   placeholder="https://..."
                                   class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-mono text-slate-800 focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2 space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">সেমিনার শিরোনাম / টপিক *</label>
                            <input type="text" name="title" required x-model="editData.title"
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">ব্যানার ব্যাজ</label>
                            <input type="text" name="banner_badge" x-model="editData.banner_badge"
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">ক্যাটাগরি *</label>
                            <input type="text" name="category" list="seminar-categories-datalist" required x-model="editData.category"
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">স্পিকার / মেন্টরের নাম *</label>
                            <input type="text" name="speaker_name" required x-model="editData.speaker_name"
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">স্পিকার পদবি</label>
                            <input type="text" name="speaker_title" x-model="editData.speaker_title"
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">Google Meet / Zoom লাইভ লিঙ্ক *</label>
                            <input type="url" name="meet_link" required x-model="editData.meet_link"
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">রেকর্ডিং লিংক (ঐচ্ছিক)</label>
                            <input type="url" name="recording_url" x-model="editData.recording_url"
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono font-medium text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">প্ল্যাটফর্ম *</label>
                            <input type="text" name="platform" required x-model="editData.platform"
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">স্থান / ভেন্যু (Venue)</label>
                            <input type="text" name="venue" x-model="editData.venue"
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">শুরুর তারিখ ও সময় *</label>
                            <input type="datetime-local" name="start_at" required x-model="editData.start_at"
                                   class="w-full px-3 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">সমাপ্তির সময়</label>
                            <input type="datetime-local" name="end_at" x-model="editData.end_at"
                                   class="w-full px-3 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">আসন সংখ্যা</label>
                            <input type="number" name="max_seats" min="1" x-model="editData.max_seats"
                                   class="w-full px-3 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">অর্ডার (Sort)</label>
                            <input type="number" name="sort_order" min="0" x-model="editData.sort_order"
                                   class="w-full px-3 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">সেমিনারের বিবরণ ও আলোচ্য বিষয়</label>
                        <textarea name="topic_outline" rows="2" x-model="editData.topic_outline"
                                  class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="p-3 rounded-2xl bg-emerald-50/70 border border-emerald-200 flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" x-model="editData.is_active" class="w-4 h-4 text-emerald-600 rounded">
                            <span class="text-xs font-bold text-slate-800">ওয়েবসাইটে পাবলিশ রাখুন</span>
                        </label>
                        <label class="p-3 rounded-2xl bg-amber-50/70 border border-amber-200 flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="is_featured" value="1" x-model="editData.is_featured" class="w-4 h-4 text-amber-600 rounded">
                            <span class="text-xs font-bold text-slate-800">হোমপেজে ফিচার্ড করুন</span>
                        </label>
                        <label class="p-3 rounded-2xl bg-pink-50/70 border border-pink-200 flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="is_live" value="1" x-model="editData.is_live" class="w-4 h-4 text-pink-600 rounded">
                            <span class="text-xs font-bold text-slate-800">এখনই Live চালু করুন</span>
                        </label>
                    </div>

                </div>

                <div class="px-6 py-3.5 border-t border-slate-100 flex items-center justify-end gap-3 bg-slate-50/90 shrink-0">
                    <button type="button" @click="showEditModal = false" class="px-5 py-2.5 rounded-2xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition-colors">
                        বাতিল
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-lg shadow-pink-500/25 transition-all cursor-pointer">
                        সেভ ও আপডেট করুন →
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
