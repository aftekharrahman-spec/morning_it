@extends('layouts.admin')

@section('title', 'Task Submissions Moderation — Morning-IT Admin')

@section('content')
<div class="space-y-6" x-data="{ 
    feedbackModal: false, 
    imageModal: false, 
    modalImgSrc: '', 
    modalIsVideo: false,
    activeSubId: null, 
    selectedIds: [],
    selectAll: false,
    openMediaModal(src, isVideo) {
        this.modalImgSrc = src;
        this.modalIsVideo = isVideo;
        this.imageModal = true;
    },
    toggleAll(total) {
        if (this.selectAll) {
            this.selectedIds = Array.from(document.querySelectorAll('.sub-checkbox')).map(el => el.value);
        } else {
            this.selectedIds = [];
        }
    },
    setReason(text) {
        document.getElementById('reject_reason_input').value = text;
    }
}">

    <!-- Header & Filter Tabs -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">
                <span>Admin</span>
                <span>/</span>
                <span class="text-pink-600">Submissions</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-900 tracking-tight">মাইক্রো জব প্রুফ ভেরিফিকেশন ও মডারেশন</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">শিক্ষার্থীদের জমাকৃত কাজের স্ক্রিনশট, লিংক ও আইপি যাচাই করুন। এক ক্লিকে বাল্ক অ্যাপ্রুভ বা রিজেক্ট করুন।</p>
        </div>

        <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
            <a href="{{ route('admin.submissions.index', ['status' => 'all']) }}" 
               class="px-4 py-2 rounded-2xl text-xs font-bold whitespace-nowrap {{ request('status') === 'all' ? 'bg-[#0A1128] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition-all">
                সকল ({{ $counts['pending'] + $counts['approved'] + $counts['rejected'] }})
            </a>
            <a href="{{ route('admin.submissions.index', ['status' => 'pending']) }}" 
               class="px-4 py-2 rounded-2xl text-xs font-bold whitespace-nowrap {{ !request('status') || request('status') === 'pending' ? 'bg-pink-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-pink-50 hover:text-pink-700' }} transition-all">
                পেন্ডিং ({{ $counts['pending'] }})
            </a>
            <a href="{{ route('admin.submissions.index', ['status' => 'approved']) }}" 
               class="px-4 py-2 rounded-2xl text-xs font-bold whitespace-nowrap {{ request('status') === 'approved' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }} transition-all">
                অনুমোদিত ({{ $counts['approved'] }})
            </a>
            <a href="{{ route('admin.submissions.index', ['status' => 'rejected']) }}" 
               class="px-4 py-2 rounded-2xl text-xs font-bold whitespace-nowrap {{ request('status') === 'rejected' ? 'bg-rose-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-rose-50' }} transition-all">
                বাতিল ({{ $counts['rejected'] }})
            </a>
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

    <!-- Search & Job Filter Controls -->
    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm space-y-4">
        <form method="GET" action="{{ route('admin.submissions.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <input type="hidden" name="status" value="{{ request('status', 'pending') }}">

            <div class="sm:col-span-5 relative">
                <input type="text" name="search" value="{{ request('search') }}" 
                       class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-semibold focus:bg-white focus:border-pink-500 outline-none">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <div class="sm:col-span-4">
                <select name="job_id" class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 outline-none">
                    <option value="">সকল কাজের সাবমিশন</option>
                    @foreach($allJobs as $j)
                    <option value="{{ $j->id }}" {{ request('job_id') == $j->id ? 'selected' : '' }}>
                        #{{ $j->id }} - {{ Str::limit($j->title, 35) }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-3 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition-colors">
                    ফিল্টার
                </button>
                <a href="{{ route('admin.submissions.index') }}" class="px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors">
                    রিসেট
                </a>
            </div>
        </form>

        <!-- Bulk Approve Action Bar (appears when items are checked) -->
        <form method="POST" action="{{ route('admin.submissions.bulk-approve') }}" x-show="selectedIds.length > 0" class="p-3.5 rounded-2xl bg-pink-50 border border-pink-200 flex items-center justify-between gap-4" x-cloak>
            @csrf
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-full bg-[#E11D74] text-white flex items-center justify-center font-bold text-xs" x-text="selectedIds.length">0</span>
                <span class="text-xs font-bold text-pink-950">টি পেন্ডিং প্রুফ সিলেক্ট করা হয়েছে</span>
            </div>

            <template x-for="id in selectedIds" :key="id">
                <input type="hidden" name="ids[]" :value="id">
            </template>

            <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-md transition-all flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>এক ক্লিকে সব অনুমোদন করুন (Bulk Approve)</span>
            </button>
        </form>
    </div>

    <!-- Submissions Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden p-6 space-y-4">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="border-b border-slate-100 text-slate-400 font-extrabold uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-3 px-3 w-10 text-center">
                            <input type="checkbox" x-model="selectAll" @change="toggleAll()" class="rounded text-pink-600 focus:ring-pink-500">
                        </th>
                        <th class="py-3 px-4">শিক্ষার্থী বিবরণ</th>
                        <th class="py-3 px-4">কাজের নাম ও ক্যাটাগরি</th>
                        <th class="py-3 px-4">রিওয়ার্ড</th>
                        <th class="py-3 px-4">জমাকৃত প্রুফ</th>
                        <th class="py-3 px-4 text-center">স্ট্যাটাস</th>
                        <th class="py-3 px-4 text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($submissions as $sub)
                    <tr class="hover:bg-pink-50/30 transition-colors group">
                        <!-- Checkbox -->
                        <td class="py-4 px-3 text-center">
                            @if($sub->status === 'pending')
                            <input type="checkbox" value="{{ $sub->id }}" x-model="selectedIds" class="sub-checkbox rounded text-pink-600 focus:ring-pink-500">
                            @endif
                        </td>

                        <!-- Student -->
                        <td class="py-4 px-4">
                            @if($sub->user)
                                <p class="font-bold text-sm text-slate-900 group-hover:text-pink-600 transition-colors">{{ $sub->user->name }}</p>
                                <div class="flex items-center gap-1.5 text-[11px] text-slate-500 font-mono mt-0.5">
                                    <span>{{ $sub->user->whatsapp ?: ($sub->user->phone ?: 'ফোন নম্বর নেই') }}</span>
                                    @if($sub->user->clean_whatsapp)
                                    <a href="https://wa.me/{{ $sub->user->clean_whatsapp }}" target="_blank" class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[9px] font-bold">
                                        WA
                                    </a>
                                    @endif
                                </div>
                                <span class="text-[10px] text-slate-400 font-mono block">{{ $sub->user->email ?? '' }}</span>
                            @else
                                <div class="space-y-0.5">
                                    <p class="font-bold text-sm text-rose-600 flex items-center gap-1">
                                        <span>ইউজার ডিলিট হয়েছে</span>
                                        <span class="text-xs text-slate-400 font-mono font-normal">#{{ $sub->user_id }}</span>
                                    </p>
                                    <span class="text-[10px] text-slate-400 italic block">অ্যাকাউন্ট অপসারিত</span>
                                </div>
                            @endif
                            @if($sub->submitted_ip)
                            <span class="text-[9px] text-slate-400 font-mono block mt-0.5">IP: {{ $sub->submitted_ip }}</span>
                            @endif
                        </td>

                        <!-- Job Title -->
                        <td class="py-4 px-4">
                            @if($sub->job)
                                <p class="font-bold text-slate-800 text-xs">{{ $sub->job->title }}</p>
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold uppercase mt-1 inline-block">
                                    {{ $sub->job->category ?? 'Action' }}
                                </span>
                            @else
                                <p class="font-bold text-rose-600 text-xs">টাস্ক ডিলিট হয়েছে (#{{ $sub->job_id }})</p>
                            @endif
                            <span class="block text-[10px] text-slate-400 font-mono mt-1">{{ $sub->created_at?->format('d M Y, h:i A') }}</span>
                        </td>

                        <!-- Reward -->
                        <td class="py-4 px-4">
                            <span class="font-mono font-extrabold text-sm text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-xl block w-max">
                                ৳ {{ number_format($sub->job?->reward_amount ?? 0, 2) }}
                            </span>
                        </td>

                        <!-- Proof & Deliverables -->
                        <td class="py-4 px-4 max-w-sm">
                            <div class="space-y-2">
                                <!-- Cloud Storage Tag & File Type -->
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    @if($sub->storage_disk === 'cloudinary')
                                        <span class="inline-flex items-center gap-1 text-[9px] font-mono font-black px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                                            ☁️ Cloudinary CDN
                                        </span>
                                    @elseif($sub->storage_disk === 's3')
                                        <span class="inline-flex items-center gap-1 text-[9px] font-mono font-bold px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                                            ☁️ Cloud Storage
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[9px] font-mono font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                                            💾 Local Storage
                                        </span>
                                    @endif

                                    @php
                                        $fileTypeLower = strtolower($sub->file_type ?? '');
                                        $srcExt = strtolower($sub->proof_data['source_file']['extension'] ?? ($sub->proof_data['preview_file']['extension'] ?? ''));
                                        $srcSize = $sub->proof_data['source_size_formatted'] ?? ($sub->proof_data['source_file']['size_formatted'] ?? ($sub->proof_data['preview_file']['size_formatted'] ?? null));
                                    @endphp

                                    @if($srcExt)
                                        <span class="text-[9px] font-mono uppercase px-1.5 py-0.5 rounded font-bold
                                            @if(in_array($srcExt, ['psd', 'ai', 'eps', 'svg', 'fig', 'xd'])) bg-purple-50 text-purple-700 border border-purple-200
                                            @elseif(in_array($srcExt, ['mp4', 'mov', 'webm', 'avi'])) bg-pink-50 text-pink-700 border border-pink-200
                                            @elseif(in_array($srcExt, ['zip', 'rar', '7z', 'tar', 'gz'])) bg-amber-50 text-amber-700 border border-amber-200
                                            @else bg-blue-50 text-blue-700 border border-blue-200
                                            @endif">
                                            {{ $srcExt }}
                                        </span>
                                    @elseif($sub->file_type)
                                        <span class="text-[9px] font-mono uppercase px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 font-bold border border-blue-200">
                                            {{ $sub->file_type }}
                                        </span>
                                    @endif

                                    @if($srcSize)
                                        <span class="text-[9px] font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-medium">
                                            {{ $srcSize }}
                                        </span>
                                    @endif
                                </div>

                                @if($sub->proof_text)
                                <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-200 text-[11px] text-slate-800">
                                    <strong>বিবরণ / নোট:</strong> {{ $sub->proof_text }}
                                </div>
                                @endif

                                @if($sub->proof_link)
                                <div class="flex items-center gap-1.5 text-[11px] font-bold text-pink-600">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    <span class="text-slate-600 font-semibold shrink-0">প্রজেক্ট লিংক:</span>
                                    <a href="{{ $sub->proof_link }}" target="_blank" rel="noopener noreferrer" class="hover:underline truncate max-w-[220px]" title="{{ $sub->proof_link }}">
                                        {{ $sub->proof_link }}
                                    </a>
                                </div>
                                @endif

                                <!-- Media / Visual Deliverable Preview (Images, PSD Preview, Video Player) -->
                                @if(!empty($sub->preview_url) || !empty($sub->screenshot_path))
                                    @php
                                        $mediaUrl = $sub->preview_url ?: \App\Services\CloudStorageService::getUrl($sub->screenshot_path);
                                    @endphp
                                    @if($sub->is_video_submission)
                                        <div class="flex items-center gap-2">
                                            <button type="button" 
                                                    @click="openMediaModal('{{ $mediaUrl }}', true)"
                                                    class="px-3 py-1.5 rounded-xl bg-pink-50 hover:bg-pink-100 text-pink-700 font-bold text-xs flex items-center gap-1.5 transition-colors border border-pink-200 shadow-sm">
                                                <svg class="w-4 h-4 text-pink-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/></svg>
                                                <span>ভিডিও প্রিভিউ প্লে করুন ↗</span>
                                            </button>
                                        </div>
                                    @else
                                        <div class="flex items-center gap-2">
                                            <div class="relative group">
                                                <img src="{{ $mediaUrl }}" 
                                                     alt="Proof" 
                                                     loading="lazy"
                                                     @click="openMediaModal('{{ $mediaUrl }}', false)"
                                                     onerror="this.onerror=null; this.src='/images/logo-dark-transparent.png'; this.classList.add('p-2','bg-slate-100');"
                                                     class="w-16 h-12 object-cover rounded-lg border border-slate-200 cursor-pointer hover:opacity-80 transition-opacity shadow-sm bg-slate-50">
                                                @if(in_array($srcExt, ['psd', 'ai', 'eps']))
                                                    <span class="absolute bottom-0 right-0 px-1 py-0.2 bg-purple-700 text-[8px] font-mono font-bold text-white rounded-tl">PSD</span>
                                                @endif
                                            </div>
                                            <button type="button" 
                                                    @click="openMediaModal('{{ $mediaUrl }}', false)"
                                                    class="text-[11px] font-bold text-blue-600 hover:underline flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                                                <span>বড় করে দেখুন</span>
                                            </button>
                                        </div>
                                    @endif
                                @endif

                                <!-- Deliverable File Download Button (Images, PSD, AI, EPS, ZIP, RAR, Videos) -->
                                @if($sub->source_download_url)
                                <div class="pt-1">
                                    <a href="{{ $sub->source_download_url }}" 
                                       target="_blank" 
                                       download
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-gradient-to-r from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 text-indigo-900 text-[11px] font-bold border border-indigo-200 shadow-sm hover:shadow transition-all group">
                                        <svg class="w-3.5 h-3.5 text-indigo-600 shrink-0 group-hover:translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        <span class="truncate max-w-[190px]" title="{{ $sub->download_file_label }}">{{ $sub->download_file_label }}</span>
                                        @if($sub->download_file_size)
                                            <span class="text-[9px] font-mono text-indigo-600 bg-white/90 px-1.5 py-0.5 rounded border border-indigo-100 shrink-0">({{ $sub->download_file_size }})</span>
                                        @endif
                                        <span class="text-[10px] text-indigo-500 shrink-0">⬇️</span>
                                    </a>
                                </div>
                                @endif
                            </div>
                        </td>

                        <!-- Status -->
                        <td class="py-4 px-4 text-center">
                            @if($sub->status === 'pending')
                                <span class="px-3 py-1 rounded-full text-[10px] font-extrabold bg-amber-50 text-amber-700 border border-amber-200 flex items-center justify-center gap-1 w-max mx-auto">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    <span>Pending</span>
                                </span>
                            @elseif($sub->status === 'approved')
                                <span class="px-3 py-1 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center gap-1 w-max mx-auto">
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>Approved</span>
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-[10px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200 flex items-center justify-center gap-1 w-max mx-auto">
                                    <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    <span>Rejected</span>
                                </span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="py-4 px-4 text-right">
                            <div class="flex items-center justify-end gap-1.5 flex-wrap">
                                @if($sub->status === 'pending')
                                    @if($sub->user && $sub->job)
                                    <form action="{{ route('admin.submissions.approve', $sub->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition-all flex items-center gap-1" onclick="return confirm('এই প্রুফটি অনুমোদন করে শিক্ষার্থীর ওয়ালেটে রিওয়ার্ড যোগ করতে চান?')">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            <span>অনুমোদন ও পে</span>
                                        </button>
                                    </form>
                                    @else
                                    <span class="px-2 py-1 rounded-lg bg-amber-50 text-amber-700 text-[10px] font-bold border border-amber-200" title="ইউজার বা জব ডাটাবেজে না থাকায় পেআউট সম্ভব নয়">
                                        ডাটা মিসিং
                                    </span>
                                    @endif
                                    <button type="button" @click="activeSubId = {{ $sub->id }}; feedbackModal = true" 
                                            class="px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs transition-colors flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span>বাতিল</span>
                                    </button>
                                @else
                                    <span class="text-[10px] text-slate-400 font-medium">সম্পন্ন ({{ $sub->reviewed_at ? $sub->reviewed_at->format('d M') : '' }})</span>
                                @endif

                                <!-- Admin Delete / Cleanup Button -->
                                <form action="{{ route('admin.submissions.destroy', $sub->id) }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই প্রুফ রেকর্ডটি সম্পূর্ণ মুছে ফেলতে চান?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-xl bg-slate-100 hover:bg-rose-100 text-slate-400 hover:text-rose-600 transition-colors" title="মুছে ফেলুন">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400">এই ফিল্টারে কোনো প্রুফ সাবমিশন নেই।</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($submissions->hasPages())
        <div class="pt-4">
            {{ $submissions->links() }}
        </div>
        @endif
    </div>

    <!-- Image / Video Zoom Modal -->
    <div x-show="imageModal" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-md flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-3xl p-4 sm:p-5 max-w-4xl w-full space-y-3 shadow-2xl relative" @click.away="imageModal = false">
            <div class="flex items-center justify-between px-2">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full" :class="modalIsVideo ? 'bg-pink-500 animate-pulse' : 'bg-blue-500'"></span>
                    <h4 class="font-bold text-sm text-slate-800" x-text="modalIsVideo ? '🎬 মোশন গ্রাফিক্স / ভিডিও ডেলিভারেবল প্রিভিউ' : '🖼️ প্রুফ স্ক্রিনশট / ইমেজ ডেলিভারেবল প্রিভিউ'"></h4>
                </div>
                <button @click="imageModal = false" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            <div class="max-h-[72vh] overflow-auto rounded-2xl bg-slate-950 flex items-center justify-center p-2">
                <template x-if="!modalIsVideo">
                    <img :src="modalImgSrc" alt="Deliverable Preview" class="max-w-full max-h-[68vh] object-contain rounded-xl">
                </template>
                <template x-if="modalIsVideo">
                    <video :src="modalImgSrc" controls autoplay class="max-w-full max-h-[68vh] rounded-xl shadow-lg">
                        আপনার ব্রাউজারে ভিডিও প্লেয়ার সাপোর্ট করছে না।
                    </video>
                </template>
            </div>

            <div class="flex items-center justify-between pt-1 px-2">
                <span class="text-[11px] text-slate-400 font-mono">Cloudinary Cloud CDN / High-Speed Secured Delivery</span>
                <a :href="modalImgSrc" target="_blank" download class="text-xs font-bold text-blue-600 hover:text-blue-800 hover:underline flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>নতুন ট্যাবে বা ফুল কোয়ালিটিতে খুলুন ↗</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Reject Feedback Modal with Preset Quick Reasons -->
    <div x-show="feedbackModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full space-y-5 shadow-2xl border border-slate-200" @click.away="feedbackModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-heading font-black text-base text-slate-900">কাজের প্রুফ বাতিলের কারণ</h3>
                <button @click="feedbackModal = false" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Quick Preset Reasons -->
            <div class="space-y-1.5">
                <span class="text-[11px] font-bold text-slate-500 block">কুইক কারণ নির্বাচন করুন:</span>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="setReason('স্ক্রিনশটে পেইজে লাইক বা ফলো দেখা যায়নি।')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-rose-50 hover:text-rose-700 text-[10px] font-bold text-slate-700 transition-colors">
                        লাইক পাওয়া যায়নি
                    </button>
                    <button type="button" @click="setReason('ইউটিউব চ্যানেল সাবস্ক্রাইব করা হয়নি বা ভুল স্ক্রিনশট।')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-rose-50 hover:text-rose-700 text-[10px] font-bold text-slate-700 transition-colors">
                        সাবস্ক্রাইব হয়নি
                    </button>
                    <button type="button" @click="setReason('গ্রাফিক্স বা ভিডিও কোয়ালিটি রিকোয়ারমেন্ট ও সাইজ অনুযায়ী হয়নি।')" class="px-2.5 py-1 rounded-lg bg-pink-50 hover:bg-pink-100 text-pink-700 text-[10px] font-bold transition-colors">
                        🎨 ক্রিয়েটিভ কোয়ালিটি সঠিক নয়
                    </button>
                    <button type="button" @click="setReason('সঠিক সোর্স ফাইল (ZIP/PSD/AI/Vector) আপলোড করা হয়নি।')" class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-[10px] font-bold transition-colors">
                        📦 সোর্স ফাইল মিসিং
                    </button>
                    <button type="button" @click="setReason('ভুল লিংক বা অসম্পূর্ণ প্রুফ দেওয়া হয়েছে।')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-rose-50 hover:text-rose-700 text-[10px] font-bold text-slate-700 transition-colors">
                        ভুল লিংক
                    </button>
                    <button type="button" @click="setReason('কাজের নির্দিষ্ট সময় ও ক্লায়েন্টের ব্রিফ মানা হয়নি।')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-rose-50 hover:text-rose-700 text-[10px] font-bold text-slate-700 transition-colors">
                        ব্রিফ মানা হয়নি
                    </button>
                </div>
            </div>
            
            <form :action="'/admin/submissions/' + activeSubId + '/reject'" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-800">শিক্ষার্থীকে পাঠানোর ফিডব্যাক *</label>
                    <textarea id="reject_reason_input" name="admin_feedback" rows="3" required 
                              class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-rose-500 outline-none"></textarea>
                </div>
                <button type="submit" class="w-full py-3 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs shadow-md transition-all">
                    বাতিল নিশ্চিত করুন
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
