@extends('layouts.admin')

@section('title', 'এজেন্সি গিগ ও ৩-টিয়ার প্যাকেজ ম্যানেজার — Fiverr Catalog')

@section('content')
<div class="space-y-6" x-data="agencyServicesAdmin()">


    <!-- Top Header & View Controls -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs">
        <div>
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-pink-600 via-rose-500 to-purple-600 text-white flex items-center justify-center font-bold shadow-md shadow-pink-500/25">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="font-heading font-black text-xl sm:text-2xl text-slate-900 tracking-tight">
                            এজেন্সি গিগ ও ৩-টিয়ার প্যাকেজ ম্যানেজার
                        </h1>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-pink-100 text-pink-700 uppercase tracking-wider">Fiverr Catalog</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Fiverr-এর আদলে ৩টি আলাদা প্যাকেজ (Basic, Standard, Premium), একাধিক পোর্টফোলিও ছবি, ডেলিভারি টাইম, রিভিশন ও About Gig অ্যাডমিন প্যানেল থেকে সম্পূর্ণ নিয়ন্ত্রণ করুন।
                    </p>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <!-- View Mode Switcher -->
            <div class="inline-flex p-1 rounded-2xl bg-slate-100 border border-slate-200 shadow-xs">
                <button type="button" @click="viewMode = 'cards'"
                        :class="viewMode === 'cards' ? 'bg-white text-pink-700 shadow-sm font-black' : 'text-slate-600 hover:text-slate-900 font-bold'"
                        class="px-3.5 py-1.5 rounded-xl text-xs transition-all flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span>Fiverr গিগ কার্ড</span>
                </button>
                <button type="button" @click="viewMode = 'table'"
                        :class="viewMode === 'table' ? 'bg-white text-pink-700 shadow-sm font-black' : 'text-slate-600 hover:text-slate-900 font-bold'"
                        class="px-3.5 py-1.5 rounded-xl text-xs transition-all flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span>টেবিল ভিউ</span>
                </button>
            </div>

            <!-- Frontend Link -->
            <a href="{{ route('services') }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors flex items-center gap-1.5 shadow-xs">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>ওয়েবসাইটে দেখুন</span>
            </a>

            <!-- Add New Gig Button -->
            <button @click="createModal = true; createImagePreview = null; createGalleryPreviews = []" type="button"
                    class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:opacity-95 text-white text-xs font-extrabold shadow-md shadow-pink-500/25 transition-all flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>+ নতুন Fiverr গিগ যোগ করুন</span>
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center justify-between shadow-xs">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('success') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 font-bold">&times;</button>
    </div>
    @endif

    @if(isset($errors) && $errors->any())
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold space-y-1 shadow-xs">
        <p class="font-extrabold flex items-center gap-1.5">
            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>অনুগ্রহ করে নিচের তথ্যগুলো চেক করুন:</span>
        </p>
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- 4 Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-pink-50 text-pink-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">মোট গিগ ও সার্ভিস</p>
                <p class="text-2xl font-black text-slate-900 font-mono">{{ $stats['total'] }}টি</p>
            </div>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider">সক্রিয় / লাইভ</p>
                <p class="text-2xl font-black text-slate-900 font-mono">{{ $stats['active'] }}টি</p>
            </div>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-amber-600 uppercase tracking-wider">ফিচার্ড / পপুলার</p>
                <p class="text-2xl font-black text-slate-900 font-mono">{{ $stats['featured'] }}টি</p>
            </div>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-rose-600 uppercase tracking-wider">ড্রাফট / হিডেন</p>
                <p class="text-2xl font-black text-slate-900 font-mono">{{ $stats['inactive'] }}টি</p>
            </div>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-xs flex flex-wrap items-center justify-between gap-3 text-xs">
        <form method="GET" action="{{ route('admin.agency-services.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <div class="relative min-w-[220px]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="গিগ বা সার্ভিস খুঁজুন..."
                       class="w-full pl-9 pr-3 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none text-xs">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <select name="category" onchange="this.form.submit()" class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 outline-none cursor-pointer">
                <option value="">সব ক্যাটাগরি (All Categories)</option>
                <option value="branding" {{ request('category') === 'branding' ? 'selected' : '' }}>Logo & Branding</option>
                <option value="uiux" {{ request('category') === 'uiux' ? 'selected' : '' }}>Graphic & UI/UX</option>
                <option value="web" {{ request('category') === 'web' ? 'selected' : '' }}>Web & Software</option>
                <option value="marketing" {{ request('category') === 'marketing' ? 'selected' : '' }}>Digital Marketing</option>
                <option value="video" {{ request('category') === 'video' ? 'selected' : '' }}>Video & Motion</option>
                <option value="audio" {{ request('category') === 'audio' ? 'selected' : '' }}>Audio & Voice</option>
                <option value="content" {{ request('category') === 'content' ? 'selected' : '' }}>Content Writing</option>
            </select>

            <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 outline-none cursor-pointer">
                <option value="">সব স্ট্যাটাস</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>শুধু লাইভ (Active)</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>শুধু লুকানো (Inactive)</option>
            </select>

            @if(request()->hasAny(['search', 'category', 'status']))
                <a href="{{ route('admin.agency-services.index') }}" class="px-3 py-2 rounded-xl bg-slate-200 text-slate-700 font-bold hover:bg-slate-300 transition-colors">রিসেট</a>
            @endif
        </form>

        <div class="text-[11px] text-slate-400 font-bold">
            <span>প্রদর্শন হচ্ছে: </span>
            <span class="text-slate-900 font-black">{{ $services->count() }}টি গিগ</span>
        </div>
    </div>

    <!-- 1. FIVERR GIG CARDS VIEW (Interactive Visual Grid) -->
    <div x-show="viewMode === 'cards'" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($services as $srv)
            @php 
                $gallery = $srv->getGallery(); 
                $pkgs = $srv->getPackages();
                $basicPkg = $pkgs['basic'] ?? [];
                $stdPkg = $pkgs['standard'] ?? [];
                $premPkg = $pkgs['premium'] ?? [];
            @endphp
            <div class="bg-white rounded-3xl border {{ $srv->is_featured ? 'border-2 border-pink-400 shadow-lg shadow-pink-500/10' : 'border-slate-200/90 shadow-xs' }} hover:shadow-xl hover:border-pink-300 transition-all flex flex-col justify-between overflow-hidden group">
                
                <!-- Card Header Image & Overlay Badges -->
                <div class="relative w-full aspect-[16/9] overflow-hidden bg-slate-900 cursor-pointer"
                     @click="openPreview({{ json_encode($srv) }})">
                    <img src="{{ $srv->getDisplayImage() }}" alt="{{ $srv->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-slate-950/20"></div>

                    <!-- Top Left: Featured or Seller Level Badge -->
                    <div class="absolute top-3 left-3 z-10 flex items-center gap-1.5">
                        @if($srv->is_featured)
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-black bg-gradient-to-r from-amber-500 to-orange-500 text-slate-950 shadow-md uppercase tracking-wider">
                                🔥 FEATURED
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-black {{ $srv->getSellerBadgeClass() }} shadow-sm uppercase tracking-wider">
                                {{ $srv->seller_level ?: 'Top Rated Agency' }}
                            </span>
                        @endif
                    </div>

                    <!-- Top Right: Category & Gallery Count -->
                    <div class="absolute top-3 right-3 z-10 flex items-center gap-1.5">
                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-white/90 text-slate-800 backdrop-blur-xs">
                            {{ $srv->getCategoryLabel() }}
                        </span>
                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-black/75 text-white backdrop-blur-xs flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>{{ count($gallery) }}</span>
                        </span>
                    </div>

                    <!-- Bottom Overlay: Delivery Time & Orders in Queue -->
                    <div class="absolute bottom-3 inset-x-3 z-10 flex items-center justify-between text-white text-[11px] font-bold">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-black/60 backdrop-blur-xs border border-white/10">
                            <svg class="w-3 h-3 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $srv->delivery_time ?: '২-৩ দিন' }}</span>
                        </span>

                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-black/60 backdrop-blur-xs border border-white/10 text-slate-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>{{ $srv->orders_in_queue ?: 3 }} in queue</span>
                        </span>
                    </div>
                </div>

                <!-- Card Content -->
                <div class="p-5 space-y-3.5">
                    
                    <!-- Fiverr Gig Headline ("I will...") -->
                    <div>
                        <button type="button" @click="openEdit({{ json_encode($srv) }})"
                                class="text-left font-heading font-extrabold text-sm sm:text-[15px] text-slate-900 hover:text-pink-600 transition-colors line-clamp-2 leading-snug cursor-pointer block w-full">
                            {{ $srv->getDisplayGigTitle() }}
                        </button>
                        <p class="text-[11px] font-bold text-pink-600 mt-1 flex items-center gap-1">
                            <span>✦ {{ $srv->title }}</span>
                        </p>
                    </div>

                    <!-- 3-TIER PACKAGES QUICK MATRIX BAR -->
                    <div class="space-y-1 pt-1">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider flex items-center justify-between">
                            <span>Fiverr ৩-টিয়ার প্যাকেজ প্রাইস:</span>
                            <span class="text-pink-600 font-extrabold">সরাসরি কন্ট্রোল</span>
                        </p>
                        <div class="grid grid-cols-3 gap-1.5 p-2 rounded-xl bg-slate-50 border border-slate-200/80 text-[10px] text-center font-bold">
                            <div class="space-y-0.5">
                                <span class="text-slate-400 block font-black uppercase text-[9px]">🥉 Basic</span>
                                <span class="text-slate-900 font-black block font-mono">{{ $basicPkg['price'] ?? $srv->starting_price ?? '৳ ২,৫০০' }}</span>
                            </div>
                            <div class="space-y-0.5 border-x border-slate-200">
                                <span class="text-pink-600 block font-black uppercase text-[9px]">🥈 Standard</span>
                                <span class="text-pink-700 font-black block font-mono">{{ $stdPkg['price'] ?? '৳ ৫,৫০০' }}</span>
                            </div>
                            <div class="space-y-0.5">
                                <span class="text-purple-600 block font-black uppercase text-[9px]">🥇 Premium</span>
                                <span class="text-purple-800 font-black block font-mono">{{ $premPkg['price'] ?? '৳ ১০,৫০০' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Rating & Reviews -->
                    <div class="flex items-center justify-between pt-1">
                        <div class="flex items-center gap-1.5">
                            <div class="flex items-center text-amber-400">
                                <svg class="w-4 h-4 fill-current text-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            </div>
                            <span class="text-xs font-black text-slate-900">{{ number_format((float)($srv->rating ?? 5.0), 1) }}</span>
                            <span class="text-[11px] text-slate-400 font-medium">({{ $srv->reviews_count ?? '২৮+ রিভিউ' }})</span>
                        </div>

                        <!-- 1-Click Status Badge -->
                        <form action="{{ route('admin.agency-services.toggle', $srv->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold transition-all {{ $srv->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 border border-slate-200 hover:bg-slate-200' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $srv->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                <span>{{ $srv->is_active ? 'লাইভ' : 'হিডেন' }}</span>
                            </button>
                        </form>
                    </div>

                </div>

                <!-- Card Actions Footer -->
                <div class="p-4 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between gap-2 mt-auto">
                    <!-- Preview Button -->
                    <button type="button" @click="openPreviewById({{ $srv->id }})"
                            class="px-3 py-2 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition-colors flex items-center gap-1.5 shadow-xs cursor-pointer"
                            title="Fiverr প্রিভিউ দেখুন">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>প্রিভিউ</span>
                    </button>

                    <!-- Edit & Manage Packages Button -->
                    <button type="button" @click="openEditById({{ $srv->id }})"
                            class="flex-1 py-2 px-3 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white text-xs font-extrabold shadow-sm transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        <span>এডিট ও প্যাকেজ কন্ট্রোল</span>
                    </button>

                    <!-- Delete Button -->
                    <form action="{{ route('admin.agency-services.destroy', $srv->id) }}" method="POST" class="inline" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই গিগটি মুছে ফেলতে চান?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="গিগ মুছে ফেলুন">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>

            </div>
            @empty
            <div class="col-span-3 text-center py-16 bg-white rounded-3xl border border-slate-200 p-8 text-slate-500 text-sm">
                <p class="font-bold text-slate-700 text-base">কোনো গিগ পাওয়া যায়নি</p>
                <p class="text-xs text-slate-400 mt-1">উপরের "+ নতুন Fiverr গিগ যোগ করুন" বাটনে ক্লিক করে নতুন গিগ যোগ করুন।</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- 2. TRADITIONAL TABLE VIEW -->
    <div x-show="viewMode === 'table'" class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden" x-cloak>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/80 bg-slate-50/70 text-[11px] font-black uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-4">ক্রম</th>
                        <th class="py-3.5 px-4">গিগ ছবি ও গ্যালারি</th>
                        <th class="py-3.5 px-4">গিগের নাম ও ক্যাটাগরি</th>
                        <th class="py-3.5 px-4">ডেলিভারি ও কিউ</th>
                        <th class="py-3.5 px-4">৩-টিয়ার প্যাকেজ রেঞ্জ</th>
                        <th class="py-3.5 px-4">রেটিং</th>
                        <th class="py-3.5 px-4">স্ট্যাটাস</th>
                        <th class="py-3.5 px-4 text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($services as $srv)
                    @php 
                        $gallery = $srv->getGallery(); 
                        $pkgs = $srv->getPackages();
                    @endphp
                    <tr class="hover:bg-slate-50/50 transition-colors {{ !$srv->is_active ? 'opacity-60 bg-slate-50/30' : '' }}">
                        
                        <!-- Order # -->
                        <td class="py-4 px-4 align-top font-bold text-slate-400 font-mono">
                            #{{ $srv->sort_order }}
                        </td>

                        <!-- Cover Thumbnail + Gallery Count Badge -->
                        <td class="py-4 px-4 align-top">
                            <div class="w-24 h-15 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 shadow-xs shrink-0 group relative cursor-pointer"
                                 @click="openPreview({{ json_encode($srv) }})">
                                <img src="{{ $srv->getDisplayImage() }}" alt="{{ $srv->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                <span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded text-[8px] font-black bg-black/75 text-white backdrop-blur-xs flex items-center gap-0.5">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>{{ count($gallery) }}</span>
                                </span>
                            </div>
                        </td>

                        <!-- Title, Gig Title, Category -->
                        <td class="py-4 px-4 align-top space-y-1.5 max-w-sm">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $srv->getCategoryLabel() }}
                                </span>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold {{ $srv->getSellerBadgeClass() }}">
                                    {{ $srv->seller_level ?: 'Top Rated' }}
                                </span>
                                @if($srv->is_featured)
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black bg-amber-400 text-amber-950">🔥 Featured</span>
                                @endif
                            </div>

                            <button type="button" @click="openEdit({{ json_encode($srv) }})" class="font-bold text-slate-900 text-sm hover:text-pink-600 transition-colors text-left block">
                                {{ $srv->title }}
                            </button>

                            <p class="text-[11px] text-slate-500 font-medium italic line-clamp-1">
                                "{{ $srv->getDisplayGigTitle() }}"
                            </p>
                        </td>

                        <!-- Delivery & Queue -->
                        <td class="py-4 px-4 align-top whitespace-nowrap space-y-1">
                            <div class="flex items-center gap-1 text-[11px] text-slate-700 font-bold">
                                <svg class="w-3.5 h-3.5 text-pink-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>{{ $srv->delivery_time ?: '২-৩ দিন' }}</span>
                            </div>
                            <div class="text-[10px] text-slate-400">
                                <span>{{ $srv->revisions ?: 'আনলিমিটেড রিভিশন' }}</span>
                            </div>
                            <div class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 text-[10px] font-bold">
                                <span>{{ $srv->orders_in_queue ?: 3 }} orders in queue</span>
                            </div>
                        </td>

                        <!-- 3-Tier Package Pricing Range -->
                        <td class="py-4 px-4 align-top whitespace-nowrap space-y-1 font-mono text-[11px]">
                            <div class="text-slate-700 font-bold flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                                <span>Basic: {{ $pkgs['basic']['price'] ?? $srv->starting_price ?? '—' }}</span>
                            </div>
                            <div class="text-pink-700 font-bold flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-pink-500"></span>
                                <span>Std: {{ $pkgs['standard']['price'] ?? '—' }}</span>
                            </div>
                            <div class="text-purple-700 font-bold flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                                <span>Prem: {{ $pkgs['premium']['price'] ?? '—' }}</span>
                            </div>
                        </td>

                        <!-- Rating & Reviews -->
                        <td class="py-4 px-4 align-top whitespace-nowrap">
                            <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-900 font-bold text-xs">
                                <svg class="w-3.5 h-3.5 text-amber-500 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span>{{ number_format((float)($srv->rating ?? 5.0), 1) }}</span>
                                <span class="text-[10px] text-amber-700 font-medium">({{ $srv->reviews_count ?? '২৮+' }})</span>
                            </div>
                        </td>

                        <!-- Active Toggle -->
                        <td class="py-4 px-4 align-top whitespace-nowrap">
                            <form action="{{ route('admin.agency-services.toggle', $srv->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold transition-all {{ $srv->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 border border-slate-200 hover:bg-slate-200' }}">
                                    <span class="w-2 h-2 rounded-full {{ $srv->is_active ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400' }}"></span>
                                    <span>{{ $srv->is_active ? 'লাইভ' : 'হিডেন' }}</span>
                                </button>
                            </form>
                        </td>

                        <!-- Actions -->
                        <td class="py-4 px-4 align-top text-right space-x-1 whitespace-nowrap">
                            <button @click="openPreviewById({{ $srv->id }})" type="button"
                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors cursor-pointer"
                                    title="Fiverr প্রিভিউ">
                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>

                            <button @click="openEditById({{ $srv->id }})" type="button"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#E11D74] hover:bg-[#C51162] text-white text-xs font-bold transition-colors cursor-pointer shadow-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                <span>এডিট ও প্যাকেজ</span>
                            </button>

                            <form action="{{ route('admin.agency-services.destroy', $srv->id) }}" method="POST" class="inline" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই গিগটি মুছে ফেলতে চান?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-slate-400 text-xs">
                            <p class="font-bold text-slate-600 text-sm">কোনো গিগ পাওয়া যায়নি</p>
                            <p class="text-xs text-slate-400 mt-1">উপরের "+ নতুন Fiverr গিগ যোগ করুন" বাটনে ক্লিক করে নতুন গিগ যোগ করুন।</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>


    <!-- 3. EDIT GIG & 3-TIER PACKAGES MASTER MODAL -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-2 sm:p-5">
        <div @click.away="editModal = false" class="bg-white rounded-3xl max-w-5xl w-full p-5 sm:p-8 border border-slate-200 shadow-2xl space-y-6 max-h-[94vh] overflow-y-auto">
            
            <!-- Modal Header -->
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-pink-600 to-rose-500 text-white flex items-center justify-center font-bold shadow-md shadow-pink-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-heading font-black text-lg sm:text-xl text-slate-900 flex items-center gap-2">
                            <span>গিগ ও ৩-টিয়ার প্যাকেজ ম্যানেজার</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-pink-100 text-pink-700" x-text="'ID #' + (currentService ? currentService.id : '')"></span>
                        </h3>
                        <p class="text-xs text-slate-500 font-medium" x-text="currentService ? (currentService.title + ' — ' + (currentService.gig_title || '')) : ''"></p>
                    </div>
                </div>
                <button @click="editModal = false" type="button" class="w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center text-xl font-bold transition-colors cursor-pointer">&times;</button>
            </div>

            <!-- Modal Nav Tabs -->
            <div class="flex items-center gap-2 border-b border-slate-200 pb-2 overflow-x-auto scrollbar-none text-xs font-bold">
                <button type="button" @click="editTab = 'packages'"
                        :class="editTab === 'packages' ? 'bg-[#E11D74] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 shrink-0 cursor-pointer">
                    <span>💎 ৩-টিয়ার প্যাকেজ ম্যানেজার (Basic • Std • Prem)</span>
                </button>

                <button type="button" @click="editTab = 'info'"
                        :class="editTab === 'info' ? 'bg-[#E11D74] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 shrink-0 cursor-pointer">
                    <span>📋 শিরোনাম ও সাধারণ তথ্য</span>
                </button>

                <button type="button" @click="editTab = 'gallery'"
                        :class="editTab === 'gallery' ? 'bg-[#E11D74] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 shrink-0 cursor-pointer">
                    <span>🖼️ ছবি ও গ্যালারি (Multiple Images)</span>
                </button>

                <button type="button" @click="editTab = 'about'"
                        :class="editTab === 'about' ? 'bg-[#E11D74] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 shrink-0 cursor-pointer">
                    <span>📝 About Gig ও ডেলিভারেবলস</span>
                </button>

                <button type="button" @click="editTab = 'live_preview'"
                        :class="editTab === 'live_preview' ? 'bg-purple-600 text-white shadow-sm' : 'bg-purple-50 text-purple-700 hover:bg-purple-100'"
                        class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 shrink-0 cursor-pointer">
                    <span>👁️ লাইভ Fiverr প্রিভিউ</span>
                </button>
            </div>

            <template x-if="currentService">
                <form :action="'{{ url('admin/agency-services') }}/' + currentService.id" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
                    @csrf
                    @method('PUT')

                    <!-- Hidden JSON of kept gallery images -->
                    <input type="hidden" name="kept_gallery_images" :value="JSON.stringify(editGalleryImages)">

                    <!-- ================= TAB 1: 3-TIER PACKAGES MANAGER ================= -->
                    <div x-show="editTab === 'packages'" class="space-y-6">
                        
                        <div class="p-4 rounded-2xl bg-gradient-to-r from-pink-50 via-rose-50 to-purple-50 border border-pink-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h4 class="font-heading font-black text-slate-900 text-sm">Fiverr ৩-টিয়ার প্যাকেজ কনফিগারেশন</h4>
                                <p class="text-[11px] text-slate-600 mt-0.5">ক্লায়েন্ট যখন গিগের ওপর ক্লিক করবে, তখন এই ৩টি প্যাকেজের নাম, মূল্য, ডেলিভারি টাইম ও ফিচার দেখতে পাবে।</p>
                            </div>

                            <!-- Package Tier Selector Buttons -->
                            <div class="inline-flex p-1 rounded-xl bg-white border border-slate-200 gap-1 shadow-xs self-start sm:self-auto">
                                <button type="button" @click="editPackageTier = 'basic'"
                                        :class="editPackageTier === 'basic' ? 'bg-[#E11D74] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                        class="px-3 py-1.5 rounded-lg text-xs font-black transition-all cursor-pointer">
                                    🥉 Basic (বেসিক)
                                </button>
                                <button type="button" @click="editPackageTier = 'standard'"
                                        :class="editPackageTier === 'standard' ? 'bg-[#E11D74] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                        class="px-3 py-1.5 rounded-lg text-xs font-black transition-all cursor-pointer">
                                    🥈 Standard (স্ট্যান্ডার্ড)
                                </button>
                                <button type="button" @click="editPackageTier = 'premium'"
                                        :class="editPackageTier === 'premium' ? 'bg-[#E11D74] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                        class="px-3 py-1.5 rounded-lg text-xs font-black transition-all cursor-pointer">
                                    🥇 Premium (প্রিমিয়াম)
                                </button>
                            </div>
                        </div>

                        <!-- 1. BASIC PACKAGE FORM -->
                        <div x-show="editPackageTier === 'basic'" class="p-5 rounded-2xl bg-white border-2 border-slate-200 shadow-xs space-y-4">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                <div class="flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-lg bg-slate-200 text-slate-800 flex items-center justify-center font-black text-xs">🥉</span>
                                    <h5 class="font-heading font-black text-sm text-slate-900">বেসিক প্যাকেজ (Basic Tier)</h5>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-slate-100 text-slate-700">Starter Level</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label class="font-bold text-slate-700">প্যাকেজের নাম (Package Title) *</label>
                                    <input type="text" name="packages[basic][name]" x-model="editPackages.basic.name" required
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold text-xs">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="font-bold text-slate-700">প্যাকেজের মূল্য (Price) *</label>
                                    <input type="text" name="packages[basic][price]" x-model="editPackages.basic.price" required placeholder="যেমন: ৳ ২,৫০০"
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-black text-pink-600 font-mono text-xs">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label class="font-bold text-slate-700">ডেলিভারি সময় (Delivery Days) *</label>
                                    <input type="text" name="packages[basic][delivery_time]" x-model="editPackages.basic.delivery_time" placeholder="যেমন: ২ দিন"
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none text-xs">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="font-bold text-slate-700">রিভিশন সুবিধা (Revisions)</label>
                                    <input type="text" name="packages[basic][revisions]" x-model="editPackages.basic.revisions" placeholder="যেমন: ৩ বার রিভিশন"
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none text-xs">
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">প্যাকেজের সংক্ষিপ্ত বিবরণ (Short Description)</label>
                                <textarea name="packages[basic][description]" x-model="editPackages.basic.description" rows="2"
                                          placeholder="১টি ইউনিক কনসেপ্ট ডিজাইন + হাই রেজোলিউশন ফাইল (JPG, PNG)..."
                                          class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none text-xs"></textarea>
                            </div>

                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700 flex items-center justify-between">
                                    <span>এই প্যাকেজে যা যা অন্তর্ভুক্ত থাকবে (Features & Deliverables):</span>
                                    <span class="text-[10px] text-pink-600 font-bold">প্রতি লাইনে ১টি করে লিখুন</span>
                                </label>
                                <textarea name="packages[basic][features_text]" x-model="editPackages.basic.features_text" rows="4"
                                          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-mono text-[11px]"></textarea>
                            </div>
                        </div>

                        <!-- 2. STANDARD PACKAGE FORM -->
                        <div x-show="editPackageTier === 'standard'" class="p-5 rounded-2xl bg-white border-2 border-pink-300 shadow-sm space-y-4" x-cloak>
                            <div class="flex items-center justify-between border-b border-pink-100 pb-3">
                                <div class="flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-lg bg-pink-100 text-pink-700 flex items-center justify-center font-black text-xs">🥈</span>
                                    <h5 class="font-heading font-black text-sm text-slate-900">স্ট্যান্ডার্ড প্যাকেজ (Standard Tier — Most Popular)</h5>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-pink-600 text-white">Recommended</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label class="font-bold text-slate-700">প্যাকেজের নাম (Package Title) *</label>
                                    <input type="text" name="packages[standard][name]" x-model="editPackages.standard.name" required
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold text-xs">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="font-bold text-slate-700">প্যাকেজের মূল্য (Price) *</label>
                                    <input type="text" name="packages[standard][price]" x-model="editPackages.standard.price" required placeholder="যেমন: ৳ ৫,৫০০"
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-black text-pink-600 font-mono text-xs">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label class="font-bold text-slate-700">ডেলিভারি সময় (Delivery Days) *</label>
                                    <input type="text" name="packages[standard][delivery_time]" x-model="editPackages.standard.delivery_time" placeholder="যেমন: ৩ দিন"
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none text-xs">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="font-bold text-slate-700">রিভিশন সুবিধা (Revisions)</label>
                                    <input type="text" name="packages[standard][revisions]" x-model="editPackages.standard.revisions" placeholder="যেমন: ৫ বার রিভিশন"
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none text-xs">
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">প্যাকেজের সংক্ষিপ্ত বিবরণ (Short Description)</label>
                                <textarea name="packages[standard][description]" x-model="editPackages.standard.description" rows="2"
                                          placeholder="২টি আলাদা ইউনিক কনসেপ্ট + এডিটেবল ভেক্টর ও সোর্স ফাইল + ৩ডি মকআপ..."
                                          class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none text-xs"></textarea>
                            </div>

                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700 flex items-center justify-between">
                                    <span>এই প্যাকেজে যা যা অন্তর্ভুক্ত থাকবে (Features & Deliverables):</span>
                                    <span class="text-[10px] text-pink-600 font-bold">প্রতি লাইনে ১টি করে লিখুন</span>
                                </label>
                                <textarea name="packages[standard][features_text]" x-model="editPackages.standard.features_text" rows="4"
                                          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-mono text-[11px]"></textarea>
                            </div>
                        </div>

                        <!-- 3. PREMIUM PACKAGE FORM -->
                        <div x-show="editPackageTier === 'premium'" class="p-5 rounded-2xl bg-white border-2 border-purple-300 shadow-sm space-y-4" x-cloak>
                            <div class="flex items-center justify-between border-b border-purple-100 pb-3">
                                <div class="flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center font-black text-xs">🥇</span>
                                    <h5 class="font-heading font-black text-sm text-slate-900">প্রিমিয়াম ভিআইপি প্যাকেজ (Premium VIP Tier)</h5>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-purple-700 text-white">VIP Suite</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label class="font-bold text-slate-700">প্যাকেজের নাম (Package Title) *</label>
                                    <input type="text" name="packages[premium][name]" x-model="editPackages.premium.name" required
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold text-xs">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="font-bold text-slate-700">প্যাকেজের মূল্য (Price) *</label>
                                    <input type="text" name="packages[premium][price]" x-model="editPackages.premium.price" required placeholder="যেমন: ৳ ১০,৫০০"
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-black text-purple-700 font-mono text-xs">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label class="font-bold text-slate-700">ডেলিভারি সময় (Delivery Days) *</label>
                                    <input type="text" name="packages[premium][delivery_time]" x-model="editPackages.premium.delivery_time" placeholder="যেমন: ৫ দিন"
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none text-xs">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="font-bold text-slate-700">রিভিশন সুবিধা (Revisions)</label>
                                    <input type="text" name="packages[premium][revisions]" x-model="editPackages.premium.revisions" placeholder="যেমন: আনলিমিটেড রিভিশন"
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none text-xs">
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">প্যাকেজের সংক্ষিপ্ত বিবরণ (Short Description)</label>
                                <textarea name="packages[premium][description]" x-model="editPackages.premium.description" rows="2"
                                          placeholder="৩টি আল্ট্রা-প্রিমিয়াম কনসেপ্ট + কমপ্লিট ব্র্যান্ড গাইডলাইন বুকলেট + স্টেশনারি কিট + আজীবন ভিআইপি সাপোর্ট..."
                                          class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none text-xs"></textarea>
                            </div>

                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700 flex items-center justify-between">
                                    <span>এই প্যাকেজে যা যা অন্তর্ভুক্ত থাকবে (Features & Deliverables):</span>
                                    <span class="text-[10px] text-pink-600 font-bold">প্রতি লাইনে ১টি করে লিখুন</span>
                                </label>
                                <textarea name="packages[premium][features_text]" x-model="editPackages.premium.features_text" rows="4"
                                          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-mono text-[11px]"></textarea>
                            </div>
                        </div>

                    </div>


                    <!-- ================= TAB 2: TITLES & GENERAL INFO ================= -->
                    <div x-show="editTab === 'info'" class="space-y-4" x-cloak>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">সার্ভিসের নাম (বাংলা) *</label>
                                <input type="text" name="title" x-model="currentService.title" required
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                            </div>

                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">ইংরেজি সাবটাইটেল</label>
                                <input type="text" name="english_title" x-model="currentService.english_title"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                            </div>
                        </div>

                        <!-- Fiverr Gig Title (I will...) -->
                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700 flex items-center justify-between">
                                <span>Fiverr-স্টাইল গিগের হেডলাইন ("I will...") *</span>
                                <span class="text-[10px] text-pink-600 font-bold">মার্কেটপ্লেস স্টাইল হেডলাইন</span>
                            </label>
                            <input type="text" name="gig_title" x-model="currentService.gig_title" required
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-medium">
                        </div>

                        <!-- Category, Seller Level, Badge Color -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">ক্যাটাগরি *</label>
                                <select name="category" x-model="currentService.category" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold cursor-pointer">
                                    <option value="branding">Logo & Branding</option>
                                    <option value="uiux">Graphic & UI/UX</option>
                                    <option value="web">Web & Software</option>
                                    <option value="marketing">Digital Marketing</option>
                                    <option value="video">Video & Motion</option>
                                    <option value="audio">Audio & Voice</option>
                                    <option value="content">Content Writing</option>
                                    <option value="custom">অন্যান্য</option>
                                </select>
                            </div>

                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">সেলার ব্যাজ (Seller Level)</label>
                                <select name="seller_level" x-model="currentService.seller_level" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold cursor-pointer">
                                    <option value="Top Rated Agency">Top Rated Agency</option>
                                    <option value="Pro Verified Agency">Pro Verified Agency</option>
                                    <option value="Level 2 Agency">Level 2 Agency</option>
                                    <option value="Rising Talent">Rising Talent</option>
                                </select>
                            </div>

                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">ব্যাজ কালার</label>
                                <select name="badge_color" x-model="currentService.badge_color" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold cursor-pointer">
                                    <option value="pink">Pink (গোলাপী)</option>
                                    <option value="blue">Blue (নীল)</option>
                                    <option value="purple">Purple (বেগুনি)</option>
                                    <option value="rose">Rose (লালচে)</option>
                                    <option value="amber">Amber (হলুদ)</option>
                                    <option value="emerald">Emerald (সবুজ)</option>
                                    <option value="indigo">Indigo (গাঢ় নীল)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Tagline -->
                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">সংক্ষিপ্ত বিবরণ / গিগের ওভারভিউ *</label>
                            <textarea name="tagline" x-model="currentService.tagline" rows="2" required
                                      class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none"></textarea>
                        </div>

                        <!-- Queue, Rating, Reviews, Order -->
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">চলতি অর্ডার (In Queue)</label>
                                <input type="number" min="0" max="999" name="orders_in_queue" x-model="currentService.orders_in_queue"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                            </div>

                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">রেটিং স্কোর (1-5)</label>
                                <input type="number" step="0.1" min="1" max="5" name="rating" x-model="currentService.rating"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                            </div>

                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">রিভিউ সংখ্যা টেক্সট</label>
                                <input type="text" name="reviews_count" x-model="currentService.reviews_count" placeholder="যেমন: ২৮+ ক্লায়েন্ট রিভিউ"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                            </div>

                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">প্রদর্শন ক্রম</label>
                                <input type="number" name="sort_order" x-model="currentService.sort_order"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-mono">
                            </div>
                        </div>

                        <input type="hidden" name="icon_key" x-model="currentService.icon_key">
                        <input type="hidden" name="badge_text" x-model="currentService.badge_text">

                        <!-- Toggles -->
                        <div class="flex items-center gap-6 pt-2">
                            <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                                <input type="checkbox" name="is_featured" value="1" :checked="currentService.is_featured" class="w-4 h-4 rounded text-pink-600 focus:ring-pink-500 cursor-pointer">
                                <span>ফিচার্ড ও মোস্ট পপুলার হিসেবে হাইলাইট করুন</span>
                            </label>

                            <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                                <input type="checkbox" name="is_active" value="1" :checked="currentService.is_active" class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 cursor-pointer">
                                <span>সরাসরি ওয়েবসাইটে লাইভ করুন (Active)</span>
                            </label>
                        </div>
                    </div>


                    <!-- ================= TAB 3: GALLERY IMAGES ================= -->
                    <div x-show="editTab === 'gallery'" class="space-y-4" x-cloak>
                        
                        <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="font-extrabold text-slate-900 text-xs flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>গিগের পোর্টফোলিও গ্যালারি (Multiple Images)</span>
                                    </h4>
                                    <p class="text-[10px] text-slate-500">যে ছবিটি প্রথমে থাকবে, সেটিই মূল কভার ছবি হিসেবে প্রদর্শিত হবে।</p>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-pink-100 text-pink-700" x-text="editGalleryImages.length + 'টি ছবি বিদ্যমান'"></span>
                            </div>

                            <!-- Existing Gallery Grid with Delete Action -->
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">বর্তমান ছবিসমূহ (ছবি মুছে ফেলতে লাল × বাটনে ক্লিক করুন):</label>
                                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-2.5">
                                    <template x-for="(gImg, idx) in editGalleryImages" :key="idx">
                                        <div class="aspect-[16/9] rounded-xl overflow-hidden border-2 border-slate-200 relative group bg-black/5 shadow-xs">
                                            <img :src="gImg" class="w-full h-full object-cover">
                                            
                                            <!-- Primary badge for first image -->
                                            <template x-if="idx === 0">
                                                <span class="absolute top-1 left-1 px-1.5 py-0.5 rounded text-[8px] font-black bg-pink-600 text-white">Cover</span>
                                            </template>

                                            <!-- Delete / Remove Button -->
                                            <button type="button" @click="removeEditGalleryImage(idx)"
                                                    class="absolute top-1 right-1 w-5 h-5 rounded-full bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center text-xs font-black shadow-md transition-colors cursor-pointer"
                                                    title="এই ছবিটি মুছে ফেলুন">
                                                &times;
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <!-- Add More Images Upload -->
                            <div class="space-y-2 pt-3 border-t border-slate-200/80">
                                <label class="font-bold text-slate-700 flex items-center justify-between">
                                    <span>আরও নতুন ছবি যোগ করুন (Upload Additional Images):</span>
                                    <span class="text-[10px] text-blue-600 font-extrabold">+ একাধিক ছবি বেছে নিন</span>
                                </label>

                                <input type="file" name="gallery[]" multiple accept="image/*" @change="handleMultipleGallery($event, 'edit')"
                                       class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">

                                <!-- New upload previews -->
                                <template x-if="newEditGalleryPreviews.length > 0">
                                    <div class="p-2.5 bg-white rounded-xl border border-slate-200 space-y-1.5">
                                        <p class="text-[10px] font-bold text-slate-500" x-text="newEditGalleryPreviews.length + 'টি নতুন ছবি আপলোডের জন্য তৈরি:'"></p>
                                        <div class="grid grid-cols-4 sm:grid-cols-6 gap-2">
                                            <template x-for="(np, npIdx) in newEditGalleryPreviews" :key="npIdx">
                                                <div class="aspect-[16/9] rounded-lg overflow-hidden border border-emerald-300 relative">
                                                    <img :src="np" class="w-full h-full object-cover">
                                                    <span class="absolute bottom-0 right-0 px-1 rounded-tl bg-emerald-600 text-white text-[8px] font-bold">New</span>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                <!-- Add image via URL -->
                                <div class="pt-1">
                                    <label class="text-[10px] font-bold text-slate-500">বা অতিরিক্ত ছবির লিংক (প্রতি লাইনে ১টি করে URL):</label>
                                    <textarea name="gallery_urls" rows="2" placeholder="/images/gigs/gig-web-development.jpg"
                                              class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-[11px] outline-none font-mono"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>


                    <!-- ================= TAB 4: ABOUT GIG & DELIVERABLES ================= -->
                    <div x-show="editTab === 'about'" class="space-y-4" x-cloak>
                        
                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700 flex items-center justify-between">
                                <span>About This Gig (গিগের বিস্তারিত বিবরণ)</span>
                                <span class="text-[10px] text-pink-600 font-semibold">Fiverr-স্টাইলে ক্লায়েন্ট বিস্তারিত দেখতে পাবে</span>
                            </label>
                            <textarea name="about_gig" x-model="currentService.about_gig" rows="5"
                                      placeholder="এই গিগে কেন ক্লায়েন্ট আপনাকে বেছে নেবেন, কী কী বিশেষ সুবিধা পাবে, ব্যবহৃত টুলস ইত্যাদি বিস্তারিত লিখুন..."
                                      class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none text-xs leading-relaxed"></textarea>
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700 flex items-center justify-between">
                                <span>সার্ভিসের মূল ডেলিভারেবলস চেকলিস্ট (Deliverables List):</span>
                                <span class="text-[10px] text-slate-400">প্রতি লাইনে ১টি করে পয়েন্ট</span>
                            </label>
                            <textarea name="features_text" :value="Array.isArray(currentService.features) ? currentService.features.join('\n') : currentService.features" rows="4"
                                      class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-mono text-[11px]"></textarea>
                        </div>

                    </div>


                    <!-- ================= TAB 5: LIVE FIVERR PREVIEW ================= -->
                    <div x-show="editTab === 'live_preview'" class="space-y-4" x-cloak>
                        <div class="p-4 rounded-2xl bg-purple-50 border border-purple-200 text-purple-900 text-xs">
                            <p class="font-black flex items-center gap-1.5">
                                <span>👁️ লাইভ প্রিভিউ মুড:</span>
                                <span class="font-normal">আপনার বর্তমান ইনপুট দিয়ে গিগটি ওয়েবসাইটে ক্লায়েন্টের সামনে ঠিক কীভাবে প্রদর্শিত হবে তা নিচে দেখুন।</span>
                            </p>
                        </div>

                        <!-- Mini Live Fiverr View -->
                        <div class="p-5 rounded-2xl bg-slate-900 text-white space-y-4 border border-slate-800">
                            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                                <div>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-black bg-pink-600 uppercase" x-text="currentService.category"></span>
                                    <h4 class="font-black text-lg text-white mt-1" x-text="currentService.gig_title || currentService.title"></h4>
                                </div>
                                <span class="text-xs text-amber-400 font-bold" x-text="'★ ' + Number(currentService.rating || 5.0).toFixed(1)"></span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <!-- Basic preview box -->
                                <div class="p-4 rounded-xl bg-slate-800/80 border border-slate-700 space-y-2">
                                    <span class="text-[10px] font-black text-slate-400 uppercase">🥉 Basic</span>
                                    <p class="font-black text-sm text-pink-400 font-mono" x-text="editPackages.basic.price"></p>
                                    <p class="text-[11px] text-slate-300 line-clamp-2" x-text="editPackages.basic.description"></p>
                                    <p class="text-[10px] text-slate-400 font-bold" x-text="'⚡ ' + editPackages.basic.delivery_time + ' ডেলিভারি'"></p>
                                </div>

                                <!-- Standard preview box -->
                                <div class="p-4 rounded-xl bg-slate-800/80 border-2 border-pink-500 space-y-2">
                                    <span class="text-[10px] font-black text-pink-400 uppercase">🥈 Standard (Recommended)</span>
                                    <p class="font-black text-sm text-white font-mono" x-text="editPackages.standard.price"></p>
                                    <p class="text-[11px] text-slate-300 line-clamp-2" x-text="editPackages.standard.description"></p>
                                    <p class="text-[10px] text-pink-400 font-bold" x-text="'⚡ ' + editPackages.standard.delivery_time + ' ডেলিভারি'"></p>
                                </div>

                                <!-- Premium preview box -->
                                <div class="p-4 rounded-xl bg-slate-800/80 border border-purple-500 space-y-2">
                                    <span class="text-[10px] font-black text-purple-400 uppercase">🥇 Premium VIP</span>
                                    <p class="font-black text-sm text-purple-400 font-mono" x-text="editPackages.premium.price"></p>
                                    <p class="text-[11px] text-slate-300 line-clamp-2" x-text="editPackages.premium.description"></p>
                                    <p class="text-[10px] text-purple-300 font-bold" x-text="'⚡ ' + editPackages.premium.delivery_time + ' ডেলিভারি'"></p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Modal Actions Footer -->
                    <div class="flex items-center justify-between pt-5 border-t border-slate-100">
                        <button @click="editModal = false" type="button" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200 transition-colors cursor-pointer">
                            বাতিল
                        </button>
                        
                        <div class="flex items-center gap-2">
                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:opacity-95 text-white font-black text-xs shadow-md shadow-pink-500/25 transition-all flex items-center gap-2 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>গিগ ও ৩-টিয়ার প্যাকেজ সেভ করুন</span>
                            </button>
                        </div>
                    </div>

                </form>
            </template>

        </div>
    </div>


    <!-- 4. CREATE NEW GIG MASTER MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-2 sm:p-5">
        <div @click.away="createModal = false" class="bg-white rounded-3xl max-w-5xl w-full p-5 sm:p-8 border border-slate-200 shadow-2xl space-y-6 max-h-[94vh] overflow-y-auto">
            
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-pink-600 to-rose-500 text-white flex items-center justify-center font-bold shadow-md shadow-pink-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <div>
                        <h3 class="font-heading font-black text-lg sm:text-xl text-slate-900">নতুন Fiverr-স্টাইল গিগ তৈরি করুন</h3>
                        <p class="text-xs text-slate-500">৩টি আলাদা প্যাকেজ (Basic, Standard, Premium), একাধিক পোর্টফোলিও ছবি ও মূল্য সেট করুন</p>
                    </div>
                </div>
                <button @click="createModal = false" type="button" class="w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center text-xl font-bold transition-colors cursor-pointer">&times;</button>
            </div>

            <!-- Create Modal Tabs -->
            <div class="flex items-center gap-2 border-b border-slate-200 pb-2 overflow-x-auto scrollbar-none text-xs font-bold">
                <button type="button" @click="createTab = 'packages'"
                        :class="createTab === 'packages' ? 'bg-[#E11D74] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 shrink-0 cursor-pointer">
                    <span>💎 ৩-টিয়ার প্যাকেজ ম্যানেজার</span>
                </button>

                <button type="button" @click="createTab = 'info'"
                        :class="createTab === 'info' ? 'bg-[#E11D74] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 shrink-0 cursor-pointer">
                    <span>📋 শিরোনাম ও বিবরণ</span>
                </button>

                <button type="button" @click="createTab = 'gallery'"
                        :class="createTab === 'gallery' ? 'bg-[#E11D74] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 shrink-0 cursor-pointer">
                    <span>🖼️ ছবি ও গ্যালারি</span>
                </button>
            </div>

            <form action="{{ route('admin.agency-services.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
                @csrf

                <!-- CREATE TAB 1: PACKAGES -->
                <div x-show="createTab === 'packages'" class="space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-2xl bg-pink-50 border border-pink-200">
                        <div>
                            <h4 class="font-heading font-black text-slate-900 text-sm">৩টি প্যাকেজের মূল্য ও ডেলিভারেবলস</h4>
                            <p class="text-[11px] text-slate-600">প্রতিটি প্যাকেজের জন্য আলাদা নাম, মূল্য, ডেলিভারি টাইম ও ফিচার নির্ধারণ করুন।</p>
                        </div>
                        <div class="inline-flex p-1 rounded-xl bg-white border border-slate-200 gap-1 shadow-xs self-start sm:self-auto">
                            <button type="button" @click="createPackageTier = 'basic'"
                                    :class="createPackageTier === 'basic' ? 'bg-[#E11D74] text-white' : 'text-slate-600'"
                                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer">
                                🥉 Basic
                            </button>
                            <button type="button" @click="createPackageTier = 'standard'"
                                    :class="createPackageTier === 'standard' ? 'bg-[#E11D74] text-white' : 'text-slate-600'"
                                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer">
                                🥈 Standard
                            </button>
                            <button type="button" @click="createPackageTier = 'premium'"
                                    :class="createPackageTier === 'premium' ? 'bg-[#E11D74] text-white' : 'text-slate-600'"
                                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer">
                                🥇 Premium
                            </button>
                        </div>
                    </div>

                    <!-- Create Basic -->
                    <div x-show="createPackageTier === 'basic'" class="p-5 rounded-2xl bg-white border border-slate-200 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">বেসিক প্যাকেজের নাম</label>
                                <input type="text" name="packages[basic][name]" x-model="createPackages.basic.name" required
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                            </div>
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">মূল্য (Price) *</label>
                                <input type="text" name="packages[basic][price]" x-model="createPackages.basic.price" required
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-black text-pink-600 font-mono">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">ডেলিভারি সময়</label>
                                <input type="text" name="packages[basic][delivery_time]" x-model="createPackages.basic.delivery_time"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                            </div>
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">রিভিশন সুবিধা</label>
                                <input type="text" name="packages[basic][revisions]" x-model="createPackages.basic.revisions"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">সংক্ষিপ্ত বিবরণ</label>
                            <textarea name="packages[basic][description]" x-model="createPackages.basic.description" rows="2"
                                      class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none"></textarea>
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">প্যাকেজে অন্তর্ভুক্ত ফিচারসমূহ (প্রতি লাইনে ১টি):</label>
                            <textarea name="packages[basic][features_text]" x-model="createPackages.basic.features_text" rows="4"
                                      class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-mono text-[11px]"></textarea>
                        </div>
                    </div>

                    <!-- Create Standard -->
                    <div x-show="createPackageTier === 'standard'" class="p-5 rounded-2xl bg-white border-2 border-pink-300 space-y-4" x-cloak>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">স্ট্যান্ডার্ড প্যাকেজের নাম</label>
                                <input type="text" name="packages[standard][name]" x-model="createPackages.standard.name" required
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                            </div>
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">মূল্য (Price) *</label>
                                <input type="text" name="packages[standard][price]" x-model="createPackages.standard.price" required
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-black text-pink-600 font-mono">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">ডেলিভারি সময়</label>
                                <input type="text" name="packages[standard][delivery_time]" x-model="createPackages.standard.delivery_time"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                            </div>
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">রিভিশন সুবিধা</label>
                                <input type="text" name="packages[standard][revisions]" x-model="createPackages.standard.revisions"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">সংক্ষিপ্ত বিবরণ</label>
                            <textarea name="packages[standard][description]" x-model="createPackages.standard.description" rows="2"
                                      class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none"></textarea>
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">প্যাকেজে অন্তর্ভুক্ত ফিচারসমূহ (প্রতি লাইনে ১টি):</label>
                            <textarea name="packages[standard][features_text]" x-model="createPackages.standard.features_text" rows="4"
                                      class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-mono text-[11px]"></textarea>
                        </div>
                    </div>

                    <!-- Create Premium -->
                    <div x-show="createPackageTier === 'premium'" class="p-5 rounded-2xl bg-white border-2 border-purple-300 space-y-4" x-cloak>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">প্রিমিয়াম প্যাকেজের নাম</label>
                                <input type="text" name="packages[premium][name]" x-model="createPackages.premium.name" required
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                            </div>
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">মূল্য (Price) *</label>
                                <input type="text" name="packages[premium][price]" x-model="createPackages.premium.price" required
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-black text-purple-700 font-mono">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">ডেলিভারি সময়</label>
                                <input type="text" name="packages[premium][delivery_time]" x-model="createPackages.premium.delivery_time"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                            </div>
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-700">রিভিশন সুবিধা</label>
                                <input type="text" name="packages[premium][revisions]" x-model="createPackages.premium.revisions"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">সংক্ষিপ্ত বিবরণ</label>
                            <textarea name="packages[premium][description]" x-model="createPackages.premium.description" rows="2"
                                      class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none"></textarea>
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">প্যাকেজে অন্তর্ভুক্ত ফিচারসমূহ (প্রতি লাইনে ১টি):</label>
                            <textarea name="packages[premium][features_text]" x-model="createPackages.premium.features_text" rows="4"
                                      class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-mono text-[11px]"></textarea>
                        </div>
                    </div>
                </div>

                <!-- CREATE TAB 2: TITLES & INFO -->
                <div x-show="createTab === 'info'" class="space-y-4" x-cloak>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">সার্ভিসের নাম (বাংলা) *</label>
                            <input type="text" name="title" required placeholder="যেমন: লোগো ও ব্র্যান্ডিং ডিজাইন"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">ইংরেজি সাবটাইটেল</label>
                            <input type="text" name="english_title" placeholder="যেমন: Logo & Brand Identity"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">Fiverr-স্টাইল গিগের হেডলাইন ("I will...") *</label>
                        <input type="text" name="gig_title" placeholder="I will design modern minimalist business logo and brand style guide"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-medium">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">ক্যাটাগরি *</label>
                            <select name="category" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold cursor-pointer">
                                <option value="branding" selected>Logo & Branding</option>
                                <option value="uiux">Graphic & UI/UX</option>
                                <option value="web">Web & Software</option>
                                <option value="marketing">Digital Marketing</option>
                                <option value="video">Video & Motion</option>
                                <option value="audio">Audio & Voice</option>
                                <option value="content">Content Writing</option>
                                <option value="custom">অন্যান্য</option>
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">সেলার ব্যাজ</label>
                            <select name="seller_level" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold cursor-pointer">
                                <option value="Top Rated Agency" selected>Top Rated Agency</option>
                                <option value="Pro Verified Agency">Pro Verified Agency</option>
                                <option value="Level 2 Agency">Level 2 Agency</option>
                                <option value="Rising Talent">Rising Talent</option>
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">ব্যাজ কালার</label>
                            <select name="badge_color" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold cursor-pointer">
                                <option value="pink" selected>Pink (গোলাপী)</option>
                                <option value="blue">Blue (নীল)</option>
                                <option value="purple">Purple (বেগুনি)</option>
                                <option value="rose">Rose (লালচে)</option>
                                <option value="amber">Amber (হলুদ)</option>
                                <option value="emerald">Emerald (সবুজ)</option>
                                <option value="indigo">Indigo (গাঢ় নীল)</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">সংক্ষিপ্ত বিবরণ / গিগের ওভারভিউ *</label>
                        <textarea name="tagline" rows="2" required placeholder="এই গিগে ক্লায়েন্ট ঠিক কী কী কাজ পাবে..."
                                  class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none"></textarea>
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">About This Gig (গিগের বিস্তারিত বিবরণ)</label>
                        <textarea name="about_gig" rows="4" placeholder="এই গিগে কেন ক্লায়েন্ট আপনাকে বেছে নেবেন, কী কী বিশেষ সুবিধা পাবে, ব্যবহৃত টুলস ইত্যাদি বিস্তারিত লিখুন..."
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none text-xs leading-relaxed"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">চলতি অর্ডার (In Queue)</label>
                            <input type="number" min="0" max="999" name="orders_in_queue" value="4"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">রেটিং স্কোর (1-5)</label>
                            <input type="number" step="0.1" min="1" max="5" name="rating" value="5.0"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">রিভিউ সংখ্যা টেক্সট</label>
                            <input type="text" name="reviews_count" value="২৮+ ক্লায়েন্ট রিভিউ"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">প্রদর্শন ক্রম</label>
                            <input type="number" name="sort_order" value="{{ (App\Models\AgencyService::max('sort_order') ?? 0) + 1 }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <input type="hidden" name="icon_key" value="design">
                    <input type="hidden" name="badge_text" value="স্পেশালাইজড সার্ভিস">

                    <div class="flex items-center gap-6 pt-2">
                        <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                            <input type="checkbox" name="is_featured" value="1" class="w-4 h-4 rounded text-pink-600 focus:ring-pink-500 cursor-pointer">
                            <span>ফিচার্ড ও মোস্ট পপুলার হিসেবে হাইলাইট করুন</span>
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                            <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 cursor-pointer">
                            <span>সরাসরি ওয়েবসাইটে লাইভ করুন (Active)</span>
                        </label>
                    </div>
                </div>

                <!-- CREATE TAB 3: GALLERY IMAGES -->
                <div x-show="createTab === 'gallery'" class="space-y-4" x-cloak>
                    <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
                        <div class="space-y-2">
                            <label class="font-bold text-slate-700 block">১. মূল কভার ছবি (Primary Cover)</label>
                            <div class="flex flex-col sm:flex-row items-center gap-3">
                                <div class="w-28 h-18 rounded-xl bg-slate-200 border border-slate-300 overflow-hidden flex items-center justify-center shrink-0">
                                    <template x-if="createImagePreview">
                                        <img :src="createImagePreview" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!createImagePreview">
                                        <span class="text-[10px] text-slate-400 font-bold">কভার ছবি</span>
                                    </template>
                                </div>
                                <div class="flex-1 w-full space-y-1.5">
                                    <input type="file" name="image" accept="image/*" @change="handleCoverChange($event, 'create')"
                                           class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100 cursor-pointer">
                                    <input type="text" name="image_url" placeholder="বা ছবির ডিরেক্ট URL (যেমন: /images/gigs/gig-logo-design.jpg)"
                                           class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-[11px] outline-none">
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2 pt-2 border-t border-slate-200/80">
                            <label class="font-bold text-slate-700 flex items-center justify-between">
                                <span>২. অতিরিক্ত গ্যালারি ছবিসমূহ (Gallery Portfolio):</span>
                                <span class="text-[10px] text-pink-600 font-extrabold">Ctrl চেপে একসাথে একাধিক ছবি বেছে নিন</span>
                            </label>

                            <input type="file" name="gallery[]" multiple accept="image/*" @change="handleMultipleGallery($event, 'create')"
                                   class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">

                            <template x-if="createGalleryPreviews.length > 0">
                                <div class="p-3 bg-white rounded-xl border border-slate-200 space-y-2">
                                    <p class="text-[10px] font-bold text-slate-500" x-text="createGalleryPreviews.length + 'টি গ্যালারি ছবি নির্বাচিত:'"></p>
                                    <div class="grid grid-cols-4 sm:grid-cols-6 gap-2">
                                        <template x-for="(prevImg, pIdx) in createGalleryPreviews" :key="pIdx">
                                            <div class="aspect-[16/9] rounded-lg overflow-hidden border border-slate-200 relative">
                                                <img :src="prevImg" class="w-full h-full object-cover">
                                                <span class="absolute bottom-0 right-0 px-1 rounded-tl bg-black/70 text-white text-[8px] font-bold" x-text="'#' + (pIdx + 1)"></span>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            <div class="space-y-1 pt-1">
                                <label class="text-[10px] font-bold text-slate-500">বা অতিরিক্ত ছবির লিংক (প্রতি লাইনে ১টি করে URL):</label>
                                <textarea name="gallery_urls" rows="2" placeholder="/images/gigs/gig-logo-sample.jpg"
                                          class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-[11px] outline-none font-mono"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-5 border-t border-slate-100">
                    <button @click="createModal = false" type="button" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200 transition-colors cursor-pointer">
                        বাতিল
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:opacity-95 text-white font-black text-xs shadow-md shadow-pink-500/25 transition-all cursor-pointer">
                        গিগ ও ৩-টিয়ার প্যাকেজ তৈরি ও পাবলিশ করুন
                    </button>
                </div>
            </form>

        </div>
    </div>


    <!-- 5. STANDALONE FIVERR 2-COLUMN DETAIL MODAL (Admin Live Preview) -->
    <div x-show="previewModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-2 sm:p-5">
        <div @click.away="previewModal = false" class="bg-white rounded-3xl max-w-6xl w-full p-5 sm:p-8 border border-slate-200 shadow-2xl max-h-[94vh] overflow-y-auto space-y-6">
            <template x-if="previewService">
                <div class="space-y-6">
                    
                    <!-- Admin Control Bar inside preview -->
                    <div class="p-3.5 bg-gradient-to-r from-slate-900 via-pink-950 to-slate-900 border-2 border-pink-500/40 rounded-2xl text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-lg">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-pink-600 text-white flex items-center justify-center font-bold text-xs shadow-sm">⚙️</span>
                            <div>
                                <p class="text-xs font-black text-white flex items-center gap-2">
                                    <span>অ্যাডমিন লাইভ Fiverr প্রিভিউ ও কন্ট্রোল</span>
                                    <span class="px-2 py-0.5 rounded-full bg-pink-500/30 text-pink-300 text-[10px] font-bold border border-pink-500/30">Admin Authorized</span>
                                </p>
                                <p class="text-[11px] text-slate-300">ক্লায়েন্ট যখন ওয়েবসাইটে এই গিগে ক্লিক করবে, ঠিক এই ইন্টারফেসটি দেখতে পাবে।</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" @click="previewModal = false; openEdit(previewService)"
                                    class="px-4 py-2 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-black text-xs shadow-md transition-all flex items-center gap-1.5 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                <span>এই গিগের প্যাকেজ এডিট করুন</span>
                            </button>
                            <button @click="previewModal = false" type="button" class="w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 text-white flex items-center justify-center font-bold text-sm cursor-pointer">&times;</button>
                        </div>
                    </div>

                    <!-- Top Header Row -->
                    <div class="space-y-3 border-b border-slate-100 pb-5">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-pink-100 text-pink-700" 
                                      x-text="previewService.category ? previewService.category.toUpperCase() : 'AGENCY GIG'"></span>
                                <span class="text-xs text-slate-400 font-bold" x-text="'ID #' + previewService.id"></span>
                            </div>
                        </div>

                        <h2 class="font-heading font-black text-xl sm:text-2xl md:text-3xl text-slate-950 leading-snug tracking-tight"
                            x-text="previewService.gig_title || previewService.title"></h2>

                        <p class="text-xs sm:text-sm font-bold text-pink-600"
                           x-text="previewService.title + (previewService.english_title ? ' (' + previewService.english_title + ')' : '')"></p>

                        <!-- Seller Info Bar -->
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-slate-600 pt-1">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-tr from-pink-600 to-rose-500 text-white font-black text-xs flex items-center justify-center shadow-xs">
                                    M
                                </div>
                                <span class="font-extrabold text-slate-900">Morning-IT Agency</span>
                            </div>

                            <span class="text-slate-300">|</span>

                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-400 text-amber-950" 
                                  x-text="previewService.seller_level || 'Top Rated Agency'"></span>

                            <span class="text-slate-300">|</span>

                            <div class="flex items-center gap-1 font-bold">
                                <span class="text-amber-500">★</span>
                                <span class="font-black text-slate-950" x-text="Number(previewService.rating || 5.0).toFixed(1)"></span>
                                <span class="text-slate-400 font-semibold" x-text="'(' + (previewService.reviews_count || '২৮+ reviews') + ')'"></span>
                            </div>

                            <span class="text-slate-300">|</span>

                            <div class="flex items-center gap-1.5 text-slate-500 font-medium">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span class="font-bold text-slate-700" x-text="(previewService.orders_in_queue || 3) + ' orders in queue'"></span>
                            </div>
                        </div>
                    </div>

                    <!-- 2-Column Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                        
                        <!-- Left Column (Images, About, Deliverables) -->
                        <div class="lg:col-span-7 space-y-6">
                            
                            <!-- Gallery Carousel -->
                            <div class="space-y-3">
                                <div class="w-full aspect-[16/9] rounded-2xl overflow-hidden bg-slate-950 shadow-lg relative border border-slate-200">
                                    <img :src="getPreviewGallery()[previewActiveImg]" class="w-full h-full object-cover">

                                    <template x-if="getPreviewGallery().length > 1">
                                        <div class="absolute top-3 right-3 bg-black/75 backdrop-blur-md text-white text-[11px] font-black px-3 py-1 rounded-full border border-white/20">
                                            <span x-text="'ছবি ' + (previewActiveImg + 1) + ' / ' + getPreviewGallery().length"></span>
                                        </div>
                                    </template>

                                    <template x-if="getPreviewGallery().length > 1">
                                        <div>
                                            <button type="button" @click.stop="prevPreviewImg()"
                                                    class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/60 hover:bg-[#E11D74] text-white flex items-center justify-center backdrop-blur-md cursor-pointer">
                                                ‹
                                            </button>
                                            <button type="button" @click.stop="nextPreviewImg()"
                                                    class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/60 hover:bg-[#E11D74] text-white flex items-center justify-center backdrop-blur-md cursor-pointer">
                                                ›
                                            </button>
                                        </div>
                                    </template>

                                    <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-white text-xs font-bold bg-black/60 backdrop-blur-md px-3.5 py-2 rounded-xl border border-white/10">
                                        <span x-text="'⚡ ডেলিভারি: ' + (getCurrentPreviewPkg().delivery_time || '২ দিন')"></span>
                                        <span x-text="'রিভিশন: ' + (getCurrentPreviewPkg().revisions || '৩ বার')"></span>
                                    </div>
                                </div>

                                <!-- Thumbnails -->
                                <template x-if="getPreviewGallery().length > 1">
                                    <div class="flex items-center gap-2 overflow-x-auto pb-1">
                                        <template x-for="(img, idx) in getPreviewGallery()" :key="idx">
                                            <button type="button" @click="previewActiveImg = idx"
                                                    class="relative shrink-0 w-20 h-14 rounded-xl overflow-hidden border-2 transition-all cursor-pointer"
                                                    :class="previewActiveImg === idx ? 'border-[#E11D74] ring-2 ring-pink-500/30' : 'border-slate-200 opacity-60'">
                                                <img :src="img" class="w-full h-full object-cover">
                                            </button>
                                        </template>
                                    </div>
                                </template>
                            </div>

                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-medium" x-text="previewService.tagline"></p>

                            <!-- About Gig -->
                            <div class="space-y-3 pt-2">
                                <h3 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#E11D74]"></span>
                                    <span>About This Gig</span>
                                </h3>
                                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line"
                                     x-text="previewService.about_gig || previewService.tagline || 'মর্নিং-আইটি থেকে আপনি পাচ্ছেন আন্তর্জাতিক মানের প্রফেশনাল সার্ভিস।' ">
                                </div>
                            </div>

                            <!-- Deliverables -->
                            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/90 space-y-3">
                                <p class="font-extrabold text-xs text-slate-900 uppercase tracking-wider">
                                    <span>এই গিগে আপনি যা যা পাবেন (DELIVERABLES):</span>
                                </p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-slate-700">
                                    <template x-for="(feat, idx) in (previewService.features || [])" :key="idx">
                                        <div class="flex items-center gap-2">
                                            <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">✓</span>
                                            <span x-text="feat" class="font-medium"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>

                        </div>

                        <!-- Right Column (3-Tier Packages Sticky Box) -->
                        <div class="lg:col-span-5">
                            <div class="sticky top-4 rounded-2xl border-2 border-slate-200 bg-white shadow-xl overflow-hidden divide-y divide-slate-100">
                                
                                <!-- Tabs -->
                                <div class="grid grid-cols-3 bg-slate-100/80 p-1 border-b border-slate-200 gap-1 text-center font-bold text-xs">
                                    <button type="button" @click="previewActiveTab = 'basic'"
                                            class="py-2.5 px-2 rounded-xl transition-all cursor-pointer font-extrabold"
                                            :class="previewActiveTab === 'basic' ? 'bg-white text-[#E11D74] shadow-sm' : 'text-slate-600'">
                                        <span>🥉 Basic</span>
                                    </button>
                                    <button type="button" @click="previewActiveTab = 'standard'"
                                            class="py-2.5 px-2 rounded-xl transition-all cursor-pointer font-extrabold"
                                            :class="previewActiveTab === 'standard' ? 'bg-white text-[#E11D74] shadow-sm' : 'text-slate-600'">
                                        <span>🥈 Standard</span>
                                    </button>
                                    <button type="button" @click="previewActiveTab = 'premium'"
                                            class="py-2.5 px-2 rounded-xl transition-all cursor-pointer font-extrabold"
                                            :class="previewActiveTab === 'premium' ? 'bg-white text-[#E11D74] shadow-sm' : 'text-slate-600'">
                                        <span>🥇 Premium</span>
                                    </button>
                                </div>

                                <!-- Package Details -->
                                <div class="p-5 sm:p-6 space-y-4">
                                    <div class="space-y-1">
                                        <div class="flex items-center justify-between gap-3">
                                            <h4 class="font-extrabold text-sm sm:text-base text-slate-900" x-text="getCurrentPreviewPkg().name"></h4>
                                            <span class="text-xl sm:text-2xl font-black text-[#E11D74] font-mono shrink-0" x-text="getCurrentPreviewPkg().price"></span>
                                        </div>
                                        <p class="text-xs text-slate-600 leading-relaxed" x-text="getCurrentPreviewPkg().description"></p>
                                    </div>

                                    <div class="flex items-center gap-4 text-xs font-bold text-slate-700 border-y border-slate-100 py-3">
                                        <div class="flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span x-text="(getCurrentPreviewPkg().delivery_time || '২ দিন') + ' ডেলিভারি'"></span>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                            <span x-text="getCurrentPreviewPkg().revisions || '৩ বার রিভিশন'"></span>
                                        </div>
                                    </div>

                                    <div class="space-y-2">
                                        <p class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">প্যাকেজে অন্তর্ভুক্ত সুবিধাসমূহ:</p>
                                        <div class="space-y-1.5 text-xs text-slate-700">
                                            <template x-for="(fItem, fi) in (getCurrentPreviewPkg().features || [])" :key="fi">
                                                <div class="flex items-center gap-2">
                                                    <span class="text-pink-600 font-bold">✓</span>
                                                    <span x-text="fItem" class="font-medium"></span>
                                                </div>
                                            </template>
                                        </div>
                                    </div>

                                    <div class="pt-2">
                                        <button type="button" @click="previewModal = false; openEdit(previewService)"
                                                class="w-full py-3 px-4 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-black text-xs shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
                                            <span>এই প্যাকেজের তথ্য পরিবর্তন করতে এডিট করুন →</span>
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>

                </div>
            </template>
        </div>
    </div>

</div>

<script>
window.agencyServicesAdmin = function() {
    return {
        viewMode: 'cards',
        createModal: false,
        editModal: false,
        previewModal: false,
        currentService: null,
        previewService: null,
        previewActiveTab: 'basic',
        previewActiveImg: 0,
        editTab: 'packages',
        createTab: 'packages',
        editPackageTier: 'basic',
        createPackageTier: 'basic',
        allServices: {!! json_encode($services, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) !!},
        createImagePreview: null,
        createGalleryPreviews: [],
        editImagePreview: null,
        editGalleryImages: [],
        newEditGalleryPreviews: [],
        createPackages: {
            basic: {
                name: 'বেসিক প্যাকেজ (Starter)',
                price: '৳ ২,৫০০',
                delivery_time: '২ দিন',
                revisions: '৩ বার রিভিশন',
                description: '১টি ইউনিক কনসেপ্ট ডিজাইন + হাই রেজোলিউশন ফাইল (JPG, PNG)',
                features_text: "১টি ইউনিক কনসেপ্ট ডিজাইন\nহাই রেজোলিউশন (300 DPI)\nস্বচ্ছ ব্যাকগ্রাউন্ড ফাইল (PNG)\nকমার্শিয়াল ইউজেস লাইসেন্স"
            },
            standard: {
                name: 'স্ট্যান্ডার্ড প্যাকেজ (Recommended)',
                price: '৳ ৫,৫০০',
                delivery_time: '৩ দিন',
                revisions: '৫ বার রিভিশন',
                description: '২টি আলাদা ইউনিক কনসেপ্ট + এডিটেবল ভেক্টর ও সোর্স ফাইল + ৩ডি মকআপ',
                features_text: "২টি সম্পূর্ণ আলাদা ইউনিক কনসেপ্ট\nএডিটেবল ভেক্টর ও সোর্স ফাইল (AI, EPS, SVG)\nপ্রিন্ট রেডি হাই-রেজোলিউশন ফাইল\n৩ডি রিয়্যালিস্টিক প্রিভিউ মকআপ\nসোশ্যাল মিডিয়া ডিসপ্লে কিট"
            },
            premium: {
                name: 'প্রিমিয়াম ভিআইপি স্যুট (VIP Agency)',
                price: '৳ ১০,৫০০',
                delivery_time: '৫ দিন',
                revisions: 'আনলিমিটেড রিভিশন',
                description: '৩টি আল্ট্রা-প্রিমিয়াম কনসেপ্ট + কমপ্লিট ব্র্যান্ড গাইডলাইন বুকলেট + স্টেশনারি কিট + আজীবন ভিআইপি সাপোর্ট',
                features_text: "৩টি আল্ট্রা-প্রিমিয়াম ইউনিক কনসেপ্ট\nফুল ব্র্যান্ড স্টাইল গাইডলাইন (কালার, ফন্ট ও রুলস)\nসম্পূর্ণ সোর্স ও ভেক্টর ফাইল (AI, PSD, EPS, SVG)\nসোশ্যাল মিডিয়া কমপ্লিট কিট ও কভার ব্যানার\nবিজনেস কার্ড ও লেটারহেড স্টেশনারি ডিজাইন\nআজীবন ভিআইপি সাপোর্ট ও আনলিমিটেড রিভিশন"
            }
        },
        editPackages: {
            basic: { name: '', price: '', delivery_time: '', revisions: '', description: '', features_text: '' },
            standard: { name: '', price: '', delivery_time: '', revisions: '', description: '', features_text: '' },
            premium: { name: '', price: '', delivery_time: '', revisions: '', description: '', features_text: '' }
        },
        openEditById(id) {
            const s = this.allServices.find(item => Number(item.id) === Number(id));
            if (s) {
                this.openEdit(s);
            }
        },
        openPreviewById(id) {
            const s = this.allServices.find(item => Number(item.id) === Number(id));
            if (s) {
                this.openPreview(s);
            }
        },
        openEdit(service) {
            if (!service) return;
            this.currentService = Object.assign({}, service);
            this.editImagePreview = service.image_url || null;
            
            let gall = Array.isArray(service.gallery_images) ? [...service.gallery_images] : [];
            if (service.image_url && !gall.includes(service.image_url)) {
                gall.unshift(service.image_url);
            }
            this.editGalleryImages = gall;
            this.newEditGalleryPreviews = [];

            let pkgs = (service && service.packages_data && typeof service.packages_data === 'object')
                ? service.packages_data
                : ((service && service.packages && typeof service.packages === 'object') ? service.packages : {});

            let b = pkgs.basic || {};
            let s = pkgs.standard || {};
            let p = pkgs.premium || {};

            this.editPackages = {
                basic: {
                    name: b.name || 'বেসিক প্যাকেজ (Starter)',
                    price: b.price || service.starting_price || '৳ ২,৫০০',
                    delivery_time: b.delivery_time || service.delivery_time || '২ দিন',
                    revisions: b.revisions || service.revisions || '৩ বার রিভিশন',
                    description: b.description || '',
                    features_text: Array.isArray(b.features) ? b.features.join('\n') : (Array.isArray(service.features) ? service.features.join('\n') : '')
                },
                standard: {
                    name: s.name || 'স্ট্যান্ডার্ড প্যাকেজ (Recommended)',
                    price: s.price || '৳ ৫,৫০০',
                    delivery_time: s.delivery_time || '৩ দিন',
                    revisions: s.revisions || '৫ বার রিভিশন',
                    description: s.description || '',
                    features_text: Array.isArray(s.features) ? s.features.join('\n') : ''
                },
                premium: {
                    name: p.name || 'প্রিমিয়াম ভিআইপি স্যুট (VIP Agency)',
                    price: p.price || '৳ ১০,৫০০',
                    delivery_time: p.delivery_time || '৫ দিন',
                    revisions: p.revisions || 'আনলিমিটেড রিভিশন',
                    description: p.description || '',
                    features_text: Array.isArray(p.features) ? p.features.join('\n') : ''
                }
            };

            this.editTab = 'packages';
            this.editPackageTier = 'basic';
            this.editModal = true;
        },
        openPreview(service) {
            if (!service) return;
            this.previewService = service;
            this.previewActiveTab = 'basic';
            this.previewActiveImg = 0;
            this.previewModal = true;
        },
        getPreviewGallery() {
            if (!this.previewService) return [];
            let gall = Array.isArray(this.previewService.gallery_list) ? this.previewService.gallery_list : [];
            if (gall.length === 0 && this.previewService.image_url) {
                gall = [this.previewService.image_url];
            }
            return gall.length > 0 ? gall : ['/images/gigs/gig-logo-design.jpg'];
        },
        getCurrentPreviewPkg() {
            if (!this.previewService) return {};
            let pkgs = this.previewService.packages_data || this.previewService.packages || {};
            if (pkgs[this.previewActiveTab]) {
                return pkgs[this.previewActiveTab];
            }
            return {
                name: this.previewActiveTab.toUpperCase() + ' Package',
                price: this.previewService.starting_price || '৳ ২,৫০০',
                delivery_time: this.previewService.delivery_time || '২ দিন',
                revisions: this.previewService.revisions || '৩ বার',
                description: '',
                features: this.previewService.features || []
            };
        },
        nextPreviewImg() {
            let gall = this.getPreviewGallery();
            if (gall.length > 1) {
                this.previewActiveImg = (this.previewActiveImg + 1) % gall.length;
            }
        },
        prevPreviewImg() {
            let gall = this.getPreviewGallery();
            if (gall.length > 1) {
                this.previewActiveImg = (this.previewActiveImg - 1 + gall.length) % gall.length;
            }
        },
        removeEditGalleryImage(index) {
            this.editGalleryImages.splice(index, 1);
            if (this.editGalleryImages.length > 0) {
                this.editImagePreview = this.editGalleryImages[0];
                if (this.currentService) {
                    this.currentService.image_url = this.editGalleryImages[0];
                }
            }
        },
        handleCoverChange(e, type) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (ev) => {
                    if (type === 'create') {
                        this.createImagePreview = ev.target.result;
                    } else {
                        this.editImagePreview = ev.target.result;
                    }
                };
                reader.readAsDataURL(file);
            }
        },
        handleMultipleGallery(e, type) {
            const files = Array.from(e.target.files);
            if (type === 'create') {
                this.createGalleryPreviews = [];
                files.forEach(file => {
                    const reader = new FileReader();
                    reader.onload = (ev) => {
                        this.createGalleryPreviews.push(ev.target.result);
                    };
                    reader.readAsDataURL(file);
                });
            } else {
                this.newEditGalleryPreviews = [];
                files.forEach(file => {
                    const reader = new FileReader();
                    reader.onload = (ev) => {
                        this.newEditGalleryPreviews.push(ev.target.result);
                    };
                    reader.readAsDataURL(file);
                });
            }
        },
        init() {
            const editId = {{ $editServiceId ? (int)$editServiceId : 'null' }};
            if (editId && Array.isArray(this.allServices)) {
                const target = this.allServices.find(s => Number(s.id) === Number(editId));
                if (target) {
                    this.$nextTick(() => {
                        this.openEdit(target);
                    });
                }
            }
        }
    };
};
</script>
@endsection
