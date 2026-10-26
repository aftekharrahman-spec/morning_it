@extends('layouts.admin')

@section('title', 'Agency Gigs & Services Manager')

@section('content')
<div class="space-y-6" x-data="{
    createModal: false,
    editModal: false,
    currentService: null,
    createImagePreview: null,
    editImagePreview: null,
    openEdit(service) {
        this.currentService = service;
        this.editImagePreview = service.image_url || null;
        this.editModal = true;
    },
    handleImageChange(e, type) {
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
    }
}">

    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs">
        <div>
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-pink-600 to-rose-500 text-white flex items-center justify-center font-bold shadow-sm shadow-pink-500/25">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div>
                    <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-slate-900">
                        এজেন্সি গিগ ও সার্ভিস ক্যাটালগ ম্যানেজার
                    </h1>
                    <p class="text-xs text-slate-500">Fiverr-স্টাইল গিগ কার্ড, লাইভ পোর্টফোলিও ছবি, মূল্য, ডেলিভারি টাইম ও ফিচারসমূহ অ্যাডমিন থেকে নিয়ন্ত্রণ করুন</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('services') }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>লাইভ গিগ পেজ দেখুন</span>
            </a>

            <button @click="createModal = true; createImagePreview = null" type="button"
                    class="px-5 py-2.5 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white text-xs font-extrabold shadow-md shadow-pink-500/25 transition-all flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>+ নতুন গিগ যোগ করুন</span>
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center justify-between">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('success') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-emerald-700">&times;</button>
    </div>
    @endif

    @if(isset($errors) && $errors->any())
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold space-y-1">
        <p class="font-extrabold">অনুগ্রহ করে নিচের ত্রুটিগুলো সংশোধন করুন:</p>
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
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">মোট গিগ ও সার্ভিস</p>
                <p class="text-2xl font-black text-slate-900">{{ $stats['total'] }}টি</p>
            </div>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider">সক্রিয় / লাইভ</p>
                <p class="text-2xl font-black text-slate-900">{{ $stats['active'] }}টি</p>
            </div>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-amber-600 uppercase tracking-wider">ফিচার্ড / পপুলার</p>
                <p class="text-2xl font-black text-slate-900">{{ $stats['featured'] }}টি</p>
            </div>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-rose-600 uppercase tracking-wider">ড্রাফট / হিডেন</p>
                <p class="text-2xl font-black text-slate-900">{{ $stats['inactive'] }}টি</p>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-xs flex flex-wrap items-center justify-between gap-3 text-xs">
        <form method="GET" action="{{ route('admin.agency-services.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <div class="relative min-w-[220px]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="গিগ বা সার্ভিস খুঁজুন..."
                       class="w-full pl-9 pr-3 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none text-xs">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <select name="category" onchange="this.form.submit()" class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 outline-none">
                <option value="">সব ক্যাটাগরি (All)</option>
                <option value="branding" {{ request('category') === 'branding' ? 'selected' : '' }}>Logo & Branding</option>
                <option value="uiux" {{ request('category') === 'uiux' ? 'selected' : '' }}>Graphic & UI/UX</option>
                <option value="web" {{ request('category') === 'web' ? 'selected' : '' }}>Web & Software</option>
                <option value="marketing" {{ request('category') === 'marketing' ? 'selected' : '' }}>Digital Marketing</option>
                <option value="video" {{ request('category') === 'video' ? 'selected' : '' }}>Video & Motion</option>
                <option value="audio" {{ request('category') === 'audio' ? 'selected' : '' }}>Audio & Voice</option>
                <option value="content" {{ request('category') === 'content' ? 'selected' : '' }}>Content Writing</option>
            </select>

            <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 outline-none">
                <option value="">সব স্ট্যাটাস</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>শুধু লাইভ (Active)</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>শুধু লুকানো (Inactive)</option>
            </select>

            @if(request()->hasAny(['search', 'category', 'status']))
                <a href="{{ route('admin.agency-services.index') }}" class="px-3 py-2 rounded-xl bg-slate-200 text-slate-700 font-bold hover:bg-slate-300">রিসেট</a>
            @endif
        </form>
    </div>

    <!-- Services Table List -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/80 bg-slate-50/70 text-[11px] font-black uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-4">ক্রম</th>
                        <th class="py-3.5 px-4">গিগ কভার ছবি</th>
                        <th class="py-3.5 px-4">গিগের নাম ও ক্যাটাগরি</th>
                        <th class="py-3.5 px-4">ডেলিভারি ও কিউ</th>
                        <th class="py-3.5 px-4">রেটিং</th>
                        <th class="py-3.5 px-4">স্টার্টিং প্রাইস</th>
                        <th class="py-3.5 px-4">স্ট্যাটাস</th>
                        <th class="py-3.5 px-4 text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($services as $srv)
                    <tr class="hover:bg-slate-50/50 transition-colors {{ !$srv->is_active ? 'opacity-60 bg-slate-50/30' : '' }}">
                        
                        <!-- Order # -->
                        <td class="py-4 px-4 align-top font-bold text-slate-400 font-mono">
                            #{{ $srv->sort_order }}
                        </td>

                        <!-- Cover Thumbnail -->
                        <td class="py-4 px-4 align-top">
                            <div class="w-24 h-14 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 shadow-xs shrink-0 group relative">
                                <img src="{{ $srv->getDisplayImage() }}" alt="{{ $srv->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                <span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded text-[8px] font-black bg-black/70 text-white backdrop-blur-xs">
                                    {{ $srv->delivery_time ?: '২-৩ দিন' }}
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

                            <a href="{{ route('services') }}#gig-{{ $srv->id }}" target="_blank" class="font-bold text-slate-900 text-sm hover:text-pink-600 transition-colors block">
                                {{ $srv->title }}
                            </a>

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

                        <!-- Rating & Reviews -->
                        <td class="py-4 px-4 align-top whitespace-nowrap">
                            <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-900 font-bold text-xs">
                                <svg class="w-3.5 h-3.5 text-amber-500 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span>{{ number_format($srv->rating ?? 5.0, 1) }}</span>
                                <span class="text-[10px] text-amber-700 font-medium">({{ $srv->reviews_count ?? '২৮+ রিভিউ' }})</span>
                            </div>
                        </td>

                        <!-- Price -->
                        <td class="py-4 px-4 align-top whitespace-nowrap">
                            <div class="text-[10px] text-slate-400 font-bold uppercase">Starting at</div>
                            <span class="font-extrabold text-slate-900 text-sm">
                                {{ $srv->starting_price ?: '৳ ২,৫০০+' }}
                            </span>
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
                            <button @click="openEdit({{ json_encode($srv) }})" type="button"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-pink-100 text-slate-700 hover:text-pink-700 text-xs font-bold transition-colors cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                <span>এডিট</span>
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
                            <p class="text-xs text-slate-400 mt-1">উপরের "+ নতুন গিগ যোগ করুন" বাটনে ক্লিক করে নতুন গিগ যোগ করুন।</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ADD GIG MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 border border-slate-200 shadow-2xl space-y-6 max-h-[92vh] overflow-y-auto">
            
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-pink-100 text-pink-700 flex items-center justify-center font-bold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-lg text-slate-900">নতুন Fiverr-স্টাইল গিগ যোগ করুন</h3>
                        <p class="text-[11px] text-slate-500">পোর্টফোলিও ইমেজ, মূল্য ও সার্ভিসের বিবরণ প্রদান করুন</p>
                    </div>
                </div>
                <button @click="createModal = false" type="button" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
            </div>

            <form action="{{ route('admin.agency-services.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf

                <!-- Gig Visual Cover Upload Section -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                    <label class="font-extrabold text-slate-800 text-xs flex items-center justify-between">
                        <span>গিগের মকআপ / লাইভ ওয়ার্কের ছবি (Cover Image)</span>
                        <span class="text-[10px] text-pink-600 font-semibold">16:9 রেশিও সাজেস্টেড (Max 5MB)</span>
                    </label>

                    <div class="flex flex-col sm:flex-row items-center gap-4">
                        <div class="w-full sm:w-44 h-28 rounded-xl bg-slate-200 border-2 border-dashed border-slate-300 overflow-hidden flex items-center justify-center shrink-0 relative group">
                            <template x-if="createImagePreview">
                                <img :src="createImagePreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!createImagePreview">
                                <div class="text-center p-2 text-slate-400">
                                    <svg class="w-8 h-8 mx-auto mb-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span class="text-[10px] font-bold">ছবির প্রিভিউ</span>
                                </div>
                            </template>
                        </div>

                        <div class="flex-1 w-full space-y-2">
                            <input type="file" name="image" accept="image/*" @change="handleImageChange($event, 'create')"
                                   class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100 cursor-pointer">
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] text-slate-400 uppercase font-bold">বা ছবির লিংক:</span>
                                <input type="text" name="image_url" placeholder="/images/gigs/gig-logo-design.jpg"
                                       class="flex-1 px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-[11px] outline-none">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Titles -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">সার্ভিসের নাম (বাংলা) *</label>
                        <input type="text" name="title" required placeholder="যেমন: ওয়েবসাইট ও কাস্টম সফটওয়্যার"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">ইংরেজি সাবটাইটেল</label>
                        <input type="text" name="english_title" placeholder="যেমন: Web & Software Development"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                    </div>
                </div>

                <!-- Fiverr Gig Title (I will...) -->
                <div class="space-y-1.5">
                    <label class="font-bold text-slate-700">Fiverr-স্টাইল গিগের হেডলাইন ("I will...") *</label>
                    <input type="text" name="gig_title" placeholder="I will build modern responsive website and full-stack web application"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-medium">
                    <p class="text-[10px] text-slate-400">আন্তর্জাতিক বায়ার বা ক্লায়েন্ট প্রথম নজরে এই হেডলাইনটি দেখতে পাবে।</p>
                </div>

                <!-- Category, Seller Level, Badge -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">ক্যাটাগরি *</label>
                        <select name="category" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                            <option value="branding">Logo & Branding</option>
                            <option value="uiux">Graphic & UI/UX</option>
                            <option value="web" selected>Web & Software</option>
                            <option value="marketing">Digital Marketing</option>
                            <option value="video">Video & Motion</option>
                            <option value="audio">Audio & Voice</option>
                            <option value="content">Content Writing</option>
                            <option value="custom">অন্যান্য</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">সেলার ব্যাজ (Seller Level)</label>
                        <select name="seller_level" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                            <option value="Top Rated Agency" selected>Top Rated Agency</option>
                            <option value="Pro Verified Agency">Pro Verified Agency</option>
                            <option value="Level 2 Agency">Level 2 Agency</option>
                            <option value="Rising Talent">Rising Talent</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">ব্যাজ কালার</label>
                        <select name="badge_color" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                            <option value="pink">Pink (গোলাপী)</option>
                            <option value="blue" selected>Blue (নীল)</option>
                            <option value="purple">Purple (বেগুনি)</option>
                            <option value="rose">Rose (লালচে)</option>
                            <option value="amber">Amber (হলুদ)</option>
                            <option value="emerald">Emerald (সবুজ)</option>
                            <option value="indigo">Indigo (গাঢ় নীল)</option>
                        </select>
                    </div>
                </div>

                <!-- Tagline & Description -->
                <div class="space-y-1.5">
                    <label class="font-bold text-slate-700">সংক্ষিপ্ত বিবরণ / গিগের ওভারভিউ *</label>
                    <textarea name="tagline" rows="3" required placeholder="এই গিগে ক্লায়েন্ট ঠিক কী কী কাজ পাবে..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none"></textarea>
                </div>

                <!-- Features / Deliverables -->
                <div class="space-y-1.5">
                    <label class="font-bold text-slate-700">
                        মূল ফিচার ও ডেলিভারেবলস
                        <span class="text-[10px] text-slate-400 font-normal">(প্রতি লাইনে ১টি করে ৩-৪টি পয়েন্ট লিখুন)</span>
                    </label>
                    <textarea name="features_text" rows="3" placeholder="১০০% রেস্পন্সিভ ও আল্ট্রাফাস্ট ওয়েবসাইট&#10;অ্যাডমিন ড্যাশবোর্ড ও কন্টেন্ট ম্যানেজমেন্ট&#10;পেমেন্ট গেটওয়ে ও কাস্টম API ইন্টিগ্রেশন"
                              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-mono text-[11px]"></textarea>
                </div>

                <!-- Delivery, Revisions, Queue -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">ডেলিভারি টাইম</label>
                        <input type="text" name="delivery_time" value="২-৩ দিন" placeholder="যেমন: ২-৩ দিন বা ২৪ ঘন্টা"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">রিভিশন সুবিধা</label>
                        <input type="text" name="revisions" value="আনলিমিটেড রিভিশন" placeholder="যেমন: আনলিমিটেড রিভিশন"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">চলতি অর্ডার (In Queue)</label>
                        <input type="number" min="0" max="999" name="orders_in_queue" value="5"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                    </div>
                </div>

                <!-- Price, Rating, Reviews, Order -->
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">স্টার্টিং প্রাইস</label>
                        <input type="text" name="starting_price" value="৳ ৩,০০০+" placeholder="যেমন: ৳ ৩,০০০+"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-black text-pink-600">
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">রেটিং স্কোর (1-5)</label>
                        <input type="number" step="0.1" min="1" max="5" name="rating" value="5.0"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">রিভিউ সংখ্যা টেক্সট</label>
                        <input type="text" name="reviews_count" value="২৮+ ক্লায়েন্ট রিভিউ" placeholder="২৮+ ক্লায়েন্ট রিভিউ"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">প্রদর্শন ক্রম</label>
                        <input type="number" name="sort_order" value="{{ (App\Models\AgencyService::max('sort_order') ?? 0) + 1 }}"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                    </div>
                </div>

                <input type="hidden" name="icon_key" value="web">
                <input type="hidden" name="badge_text" value="স্পেশালাইজড সার্ভিস">

                <!-- Toggles -->
                <div class="flex items-center gap-6 pt-2">
                    <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                        <input type="checkbox" name="is_featured" value="1" class="w-4 h-4 rounded text-pink-600 focus:ring-pink-500">
                        <span>ফিচার্ড ও মোস্ট পপুলার হিসেবে হাইলাইট করুন</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500">
                        <span>সরাসরি ওয়েবসাইটে লাইভ করুন (Active)</span>
                    </label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button @click="createModal = false" type="button" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200 transition-colors">
                        বাতিল
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-bold shadow-md shadow-pink-500/20 transition-all">
                        গিগ সেভ ও পাবলিশ করুন
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- EDIT GIG MODAL -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 border border-slate-200 shadow-2xl space-y-6 max-h-[92vh] overflow-y-auto">
            
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-lg text-slate-900">গিগ ও সার্ভিস এডিট করুন</h3>
                        <p class="text-[11px] text-slate-500" x-text="currentService ? currentService.title : ''"></p>
                    </div>
                </div>
                <button @click="editModal = false" type="button" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
            </div>

            <template x-if="currentService">
                <form :action="'{{ url('admin/agency-services') }}/' + currentService.id" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                    @csrf
                    @method('PUT')

                    <!-- Visual Image Cover -->
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                        <label class="font-extrabold text-slate-800 text-xs flex items-center justify-between">
                            <span>গিগের কভার ছবি (Cover Mockup)</span>
                            <span class="text-[10px] text-pink-600 font-semibold">16:9 রেশিও (Max 5MB)</span>
                        </label>

                        <div class="flex flex-col sm:flex-row items-center gap-4">
                            <div class="w-full sm:w-44 h-28 rounded-xl bg-slate-200 border border-slate-300 overflow-hidden flex items-center justify-center shrink-0">
                                <template x-if="editImagePreview">
                                    <img :src="editImagePreview" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!editImagePreview">
                                    <div class="text-center p-2 text-slate-400">
                                        <svg class="w-8 h-8 mx-auto mb-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span class="text-[10px] font-bold">ছবি নেই</span>
                                    </div>
                                </template>
                            </div>

                            <div class="flex-1 w-full space-y-2">
                                <input type="file" name="image" accept="image/*" @change="handleImageChange($event, 'edit')"
                                       class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100 cursor-pointer">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] text-slate-400 uppercase font-bold">বা ছবির লিংক:</span>
                                    <input type="text" name="image_url" x-model="currentService.image_url" placeholder="/images/gigs/gig-logo-design.jpg"
                                           class="flex-1 px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-[11px] outline-none">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Titles -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">সার্ভিসের নাম (বাংলা) *</label>
                            <input type="text" name="title" x-model="currentService.title" required
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">ইংরেজি সাবটাইটেল</label>
                            <input type="text" name="english_title" x-model="currentService.english_title"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <!-- Fiverr Gig Title (I will...) -->
                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">Fiverr-স্টাইল গিগের হেডলাইন ("I will...") *</label>
                        <input type="text" name="gig_title" x-model="currentService.gig_title" placeholder="I will build modern responsive website..."
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-medium">
                    </div>

                    <!-- Category, Seller Level, Badge Color -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">ক্যাটাগরি *</label>
                            <select name="category" x-model="currentService.category" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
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
                            <select name="seller_level" x-model="currentService.seller_level" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                                <option value="Top Rated Agency">Top Rated Agency</option>
                                <option value="Pro Verified Agency">Pro Verified Agency</option>
                                <option value="Level 2 Agency">Level 2 Agency</option>
                                <option value="Rising Talent">Rising Talent</option>
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">ব্যাজ কালার</label>
                            <select name="badge_color" x-model="currentService.badge_color" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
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
                        <textarea name="tagline" x-model="currentService.tagline" rows="3" required
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none"></textarea>
                    </div>

                    <!-- Features -->
                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">
                            মূল ফিচার ও ডেলিভারেবলস
                            <span class="text-[10px] text-slate-400 font-normal">(প্রতি লাইনে ১টি করে পয়েন্ট লিখুন)</span>
                        </label>
                        <textarea name="features_text" :value="Array.isArray(currentService.features) ? currentService.features.join('\n') : currentService.features" rows="3"
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-mono text-[11px]"></textarea>
                    </div>

                    <!-- Delivery, Revisions, Queue -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">ডেলিভারি টাইম</label>
                            <input type="text" name="delivery_time" x-model="currentService.delivery_time" placeholder="যেমন: ২-৩ দিন"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">রিভিশন সুবিধা</label>
                            <input type="text" name="revisions" x-model="currentService.revisions" placeholder="যেমন: আনলিমিটেড রিভিশন"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">চলতি অর্ডার (In Queue)</label>
                            <input type="number" min="0" max="999" name="orders_in_queue" x-model="currentService.orders_in_queue"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                        </div>
                    </div>

                    <!-- Price, Rating, Reviews, Order -->
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">স্টার্টিং প্রাইস</label>
                            <input type="text" name="starting_price" x-model="currentService.starting_price"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-black text-pink-600">
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">রেটিং স্কোর (1-5)</label>
                            <input type="number" step="0.1" min="1" max="5" name="rating" x-model="currentService.rating"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">রিভিউ সংখ্যা টেক্সট</label>
                            <input type="text" name="reviews_count" x-model="currentService.reviews_count"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">প্রদর্শন ক্রম</label>
                            <input type="number" name="sort_order" x-model="currentService.sort_order"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <input type="hidden" name="icon_key" x-model="currentService.icon_key">
                    <input type="hidden" name="badge_text" x-model="currentService.badge_text">

                    <div class="flex items-center gap-6 pt-2">
                        <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                            <input type="checkbox" name="is_featured" value="1" :checked="currentService.is_featured" class="w-4 h-4 rounded text-pink-600 focus:ring-pink-500">
                            <span>ফিচার্ড ও মোস্ট পপুলার হিসেবে হাইলাইট করুন</span>
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                            <input type="checkbox" name="is_active" value="1" :checked="currentService.is_active" class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500">
                            <span>সরাসরি ওয়েবসাইটে লাইভ করুন (Active)</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <button @click="editModal = false" type="button" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200 transition-colors">
                            বাতিল
                        </button>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-bold shadow-md shadow-pink-500/20 transition-all">
                            পরিবর্তন সেভ করুন
                        </button>
                    </div>
                </form>
            </template>

        </div>
    </div>

</div>
@endsection
