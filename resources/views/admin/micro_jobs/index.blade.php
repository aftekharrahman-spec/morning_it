@extends('layouts.admin')

@section('title', 'Manage Micro-Jobs — Morning-IT Admin')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="{ 
    showCreateModal: false, 
    selectedProofType: 'both',
    selectedCategory: 'graphics_design',
    jobType: 'graphics_design',
    categoryName: 'গ্রাফিক্স ডিজাইন',
    formats: 'png,jpg,svg,ai,psd,zip',
    maxMb: 25,
    readingTimerSeconds: 300,
    proofDetails: 'ভিজ্যুয়াল প্রিভিউ ইমেজ (PNG/JPG) ও মূল সোর্স ফাইল (ZIP/AI/PSD)',
    setCategoryPreset(catKey, catLabel, type, defaultFormats, defaultMb, proof, details, minimumSeconds = 300) {
        this.selectedCategory = catKey;
        this.categoryName = catLabel;
        this.jobType = type;
        this.formats = defaultFormats;
        this.maxMb = defaultMb;
        this.selectedProofType = proof;
        this.proofDetails = details;
        this.readingTimerSeconds = minimumSeconds;
    }
}">
    
    <!-- Top Header -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">
                <span>Management</span>
                <span>/</span>
                <span class="text-pink-600">Micro-Jobs & Creative Gigs</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-900 tracking-tight">মাইক্রো জব ও ক্রিয়েটিভ গিগ ম্যানেজার</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">গ্রাফিক্স ডিজাইন, মোশন গ্রাফিক্স ভিডিও, সোশ্যাল মিডিয়া ও এসইও টাস্ক তৈরি ও পরিচালনা করুন। সকল ফাইল Cloudinary ক্লাউড স্টোরেজে সুরক্ষিতভাবে সংরক্ষিত হবে।</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <!-- Cloudinary Status Badge -->
            @if(!empty($cloudinaryActive) || !empty($s3Active))
            <div class="px-3.5 py-2 rounded-2xl bg-indigo-50 text-indigo-800 border border-indigo-200 text-xs font-black flex items-center gap-1.5 shadow-sm" title="Cloudinary Cloud CDN সক্রিয়">
                <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                <span>☁️ Cloudinary Active</span>
            </div>
            @else
            <div class="px-3.5 py-2 rounded-2xl bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold flex items-center gap-1.5 shadow-sm" title="Cloudinary credentials সেট করা নেই, লোকাল ডিস্ক ব্যবহার হচ্ছে">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                <span>💾 Local Storage (Fallback)</span>
            </div>
            @endif

            <!-- Cloudinary Settings Center Button -->
            <a href="{{ route('admin.cloudinary.index') }}" 
               class="px-3.5 py-2 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs transition-all flex items-center gap-1.5 shadow-sm shadow-indigo-500/20" 
               title="Cloudinary ক্লাউড স্টোরেজ অ্যাকাউন্ট পরিবর্তন ও লাইভ সেটিংস">
                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>ক্লাউড সেটিংস</span>
            </a>

            <!-- 1-Click Cloudinary Diagnostic Test -->
            <form method="POST" action="{{ route('admin.micro-jobs.test-cloudinary') }}" class="inline">
                @csrf
                <button type="submit" class="px-3.5 py-2 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs transition-colors flex items-center gap-1.5 shadow-sm" title="Cloudinary CDN ও স্টোরেজ কানেকশন টেস্ট করুন">
                    <svg class="w-3.5 h-3.5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    <span>কুইক টেস্ট</span>
                </button>
            </form>

            <span class="px-4 py-2 rounded-2xl bg-slate-100 text-slate-700 font-extrabold text-xs border border-slate-200">
                মোট: <strong class="text-pink-600">{{ $totalJobsCount }}</strong> টি
            </span>

            <!-- + New Micro Job Popup Trigger -->
            <button type="button" @click="showCreateModal = true" 
                    class="px-5 py-2 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-lg shadow-pink-500/25 transition-all flex items-center gap-2 hover:scale-105 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>+ নতুন জব পোস্ট করুন</span>
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-xs font-extrabold flex items-center gap-2">
        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="p-4 rounded-2xl bg-rose-50 border-2 border-rose-300 text-rose-900 text-xs font-extrabold flex items-center gap-2">
        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span>{{ session('error') }}</span>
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

    <!-- Clean List Layout for Published Micro Jobs -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden space-y-4 p-6 sm:p-8">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <h3 class="font-heading font-black text-xl text-slate-900">প্রকাশিত মাইক্রো জব ও ক্রিয়েটিভ গিগ তালিকা</h3>
                <p class="text-xs text-slate-400">প্রতিটি কাজের বিষয়, প্রুফ/ডেলিভারেবল রিকোয়ারমেন্ট, ক্লাউড সেটিংস ও স্ট্যাটাস তালিকা</p>
            </div>
        </div>

        <!-- Micro Jobs List Table / Rows -->
        <div class="space-y-3">
            @forelse($jobs as $job)
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 hover:bg-white hover:border-pink-300 hover:shadow-md transition-all flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                
                <!-- Left: Category, Badge, Title & Target Link -->
                <div class="space-y-2 flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-1 rounded-xl text-[10px] font-black bg-pink-100/70 text-pink-700 border border-pink-200 flex items-center gap-1">
                            <span>{{ $job->category_icon }}</span>
                            <span>{{ $job->category_label }}</span>
                        </span>
                        
                        @if($job->job_type && $job->job_type !== 'micro_action')
                        <span class="px-2.5 py-1 rounded-xl text-[10px] font-black bg-purple-100 text-purple-800 border border-purple-200">
                            {{ strtoupper(str_replace('_', ' ', $job->job_type)) }}
                        </span>
                        @endif

                        @if($job->badge)
                        <span class="px-2.5 py-1 rounded-xl text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-200">
                            {{ $job->badge }}
                        </span>
                        @endif

                        <!-- Deliverables format badge -->
                        @if($job->deliverable_format)
                        <span class="px-2.5 py-1 rounded-xl text-[10px] font-mono font-bold bg-blue-50 text-blue-700 border border-blue-200">
                            📁 {{ strtoupper($job->deliverable_format) }} (Max {{ $job->max_file_size_mb ?? 25 }}MB)
                        </span>
                        @endif

                        <span class="px-2.5 py-1 rounded-xl text-[10px] font-black flex items-center gap-1 {{ $job->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                            <span class="w-2 h-2 rounded-full {{ $job->status === 'active' ? 'bg-emerald-500' : 'bg-slate-500' }}"></span>
                            <span>{{ $job->status === 'active' ? 'ACTIVE' : 'PAUSED' }}</span>
                        </span>
                    </div>

                    <h4 class="font-heading font-black text-base text-slate-900 leading-snug">{{ $job->title }}</h4>

                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-600">
                        @if($job->reference_assets_url)
                        <a href="{{ $job->reference_assets_url }}" target="_blank" class="text-purple-600 font-bold hover:underline flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-purple-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            <span>রেফারেন্স/ব্রিফ ফাইল (Download ↗)</span>
                        </a>
                        <span class="text-slate-400">•</span>
                        @endif

                        @if($job->target_url)
                        <a href="{{ $job->target_url }}" target="_blank" class="text-pink-600 font-mono font-bold hover:underline flex items-center gap-1 truncate max-w-xs">
                            <svg class="w-3.5 h-3.5 text-pink-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span>{{ $job->target_url }}</span>
                        </a>
                        <span class="text-slate-400">•</span>
                        @endif

                        <span class="text-slate-700 font-medium">
                            <strong class="text-slate-900 font-bold">প্রয়োজনীয় প্রুফ:</strong> {{ $job->proof_required ?? 'কাজের সঠিক প্রমাণ জমা দিন' }}
                        </span>
                    </div>

                    @if($job->isBlogReading())
                    <details class="mt-3 rounded-xl border border-amber-200 bg-amber-50 p-3">
                        <summary class="cursor-pointer text-xs font-black text-amber-900">
                            Blog reading security configuration
                            @if(!$job->blog_post_id || !$job->blogPost || !$job->blogPost->is_published || count($job->reading_questions ?? []) !== 3 || $job->timer_seconds < 30)
                                <span class="ml-1 text-rose-700">— অসম্পূর্ণ, শিক্ষার্থীদের জন্য বন্ধ</span>
                            @endif
                        </summary>
                        <form method="POST" action="{{ route('admin.micro-jobs.blog-reading.configure', $job->id) }}" class="mt-3 space-y-3">
                            @csrf
                            <div class="space-y-1">
                                <label class="text-[11px] font-bold text-slate-700">Published article</label>
                                <select name="blog_post_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs">
                                    <option value="">Article নির্বাচন করুন</option>
                                    @foreach($blogPosts as $blogPost)
                                        <option value="{{ $blogPost->id }}" @selected((int) $job->blog_post_id === (int) $blogPost->id)>
                                            {{ $blogPost->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="text-[11px] font-bold text-slate-700">Minimum active reading time (seconds)</label>
                                <input type="number" name="timer_seconds" min="30" max="7200" required value="{{ $job->timer_seconds >= 30 ? $job->timer_seconds : 300 }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs">
                            </div>
                            @foreach(range(0, 2) as $questionIndex)
                                <div class="space-y-1">
                                    <label class="text-[11px] font-bold text-slate-700">Comprehension question {{ $questionIndex + 1 }}</label>
                                    <textarea name="reading_questions[{{ $questionIndex }}]" rows="2" minlength="10" maxlength="500" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs">{{ $job->reading_questions[$questionIndex] ?? '' }}</textarea>
                                </div>
                            @endforeach
                            <button type="submit" class="rounded-lg bg-amber-700 px-4 py-2 text-xs font-black text-white hover:bg-amber-800">Save reading configuration</button>
                        </form>
                    </details>
                    @endif
                </div>

                <!-- Middle: Reward & Slot Progress -->
                <div class="flex items-center gap-6 lg:border-l lg:border-r border-slate-200/80 lg:px-6 shrink-0">
                    
                    <!-- Reward in BDT (৳) -->
                    <div class="text-left sm:text-center min-w-[90px]">
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">রিওয়ার্ড</span>
                        <span class="font-mono font-black text-xl text-emerald-600 block leading-tight">৳ {{ number_format($job->reward_amount, 2) }}</span>
                        <span class="text-[11px] text-slate-500 font-bold">প্রতি সাবমিশন</span>
                    </div>

                    <!-- Slots -->
                    <div class="min-w-[120px] space-y-1.5">
                        <div class="flex items-center justify-between text-xs font-bold text-slate-700">
                            <span>স্লট পূরণ</span>
                            <span class="text-slate-900 font-mono font-black">{{ $job->completed_slots }} / {{ $job->total_slots }}</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                            @php
                                $pct = $job->total_slots > 0 ? min(100, round(($job->completed_slots / $job->total_slots) * 100)) : 0;
                            @endphp
                            <div class="bg-gradient-to-r from-pink-500 to-rose-500 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                        @if($job->pending_submissions_count > 0)
                        <a href="{{ route('admin.submissions.index', ['job_id' => $job->id]) }}" class="px-2 py-0.5 rounded-lg bg-pink-500 text-white font-black text-[10px] animate-pulse inline-block">
                            {{ $job->pending_submissions_count }} টি পেন্ডিং প্রুফ →
                        </a>
                        @endif
                    </div>

                </div>

                <!-- Right: Action Buttons -->
                <div class="flex items-center gap-2.5 shrink-0 justify-end">
                    <!-- Toggle Active/Pause -->
                    <form method="POST" action="{{ route('admin.micro-jobs.toggle', $job->id) }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl text-xs font-black flex items-center gap-1.5 {{ $job->status === 'active' ? 'bg-slate-200 hover:bg-slate-300 text-slate-800' : 'bg-emerald-100 hover:bg-emerald-200 text-emerald-800' }} transition-colors">
                            @if($job->status === 'active')
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Pause</span>
                            @else
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Activate</span>
                            @endif
                        </button>
                    </form>

                    <!-- Delete -->
                    <form method="POST" action="{{ route('admin.micro-jobs.destroy', $job->id) }}" onsubmit="return confirm('আপনি কি নিশ্চিত এই মাইক্রো জবটি মুছে ফেলতে চান?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition-colors" title="মুছে ফেলুন">
                            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>

            </div>
            @empty
            <div class="text-center py-16 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200 space-y-3">
                <div class="w-12 h-12 rounded-full bg-pink-50 text-[#E11D74] flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6 text-[#E11D74]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <p class="text-slate-500 text-xs font-bold">বর্তমানে কোনো মাইক্রো জব বা ক্রিয়েটিভ গিগ তৈরি করা নেই।</p>
                <button type="button" @click="showCreateModal = true" class="px-5 py-2.5 rounded-2xl bg-[#E11D74] text-white font-extrabold text-xs shadow-md">
                    + প্রথম মাইক্রো জব তৈরি করুন
                </button>
            </div>
            @endforelse
        </div>

        <div class="pt-4">
            {{ $jobs->links() }}
        </div>
    </div>

    <!-- POPUP MODAL: Create Micro Job / Creative Gig with Cloudinary Deliverables -->
    <div x-show="showCreateModal" 
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4 min-h-screen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">
        
        <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[92vh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden my-auto"
             @click.away="showCreateModal = false">
            
            <!-- Modal Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-white shrink-0">
                <div class="space-y-0.5">
                    <h3 class="font-heading font-black text-xl text-slate-950">+ নতুন জব বা ক্রিয়েটিভ গিগ তৈরি করুন</h3>
                    <p class="text-xs text-slate-500">গ্রাফিক্স ডিজাইন, ভিডিও এডিটিং বা সোশ্যাল টাস্কের রিকোয়ারমেন্ট নির্ধারণ করুন।</p>
                </div>
                <button type="button" @click="showCreateModal = false" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Modal Form -->
            <form method="POST" action="{{ route('admin.micro-jobs.store') }}" class="flex flex-col flex-1 overflow-hidden">
                @csrf
                <input type="hidden" name="job_type" :value="jobType">

                <!-- Scrollable Fields Area -->
                <div class="p-6 overflow-y-auto space-y-4 flex-1">
                    
                    <!-- 1. Quick Category Presets Bar -->
                    <div class="space-y-1.5 p-3.5 rounded-2xl bg-gradient-to-r from-pink-50/70 via-purple-50/50 to-indigo-50/70 border border-pink-200/80">
                        <label class="text-xs font-black text-slate-800 block">কাজের ধরণ নির্বাচন করুন (Quick Presets):</label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 pt-1">
                            
                            <!-- Preset 1: Graphics Design -->
                            <button type="button" 
                                    @click="setCategoryPreset('graphics_design', 'গ্রাফিক্স ডিজাইন', 'graphics_design', 'png,jpg,svg,ai,psd,zip', 30, 'file_upload', 'ভিজ্যুয়াল প্রিভিউ ইমেজ (PNG/JPG) এবং র-সোর্স প্রজেক্ট ফাইল (ZIP/AI/PSD)')"
                                    class="p-2.5 rounded-xl border text-left transition-all text-xs flex items-center gap-2"
                                    :class="jobType === 'graphics_design' ? 'bg-pink-600 text-white font-extrabold shadow-sm border-pink-600' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'">
                                <span class="text-base">🎨</span>
                                <div>
                                    <div class="font-bold leading-tight">গ্রাফিক্স ডিজাইন</div>
                                    <div class="text-[9px] opacity-80">লোগো, ব্যানার, পোস্ট</div>
                                </div>
                            </button>

                            <!-- Preset 2: Motion Graphics / Video -->
                            <button type="button" 
                                    @click="setCategoryPreset('video_editing', 'মোশন গ্রাফিক্স ও ভিডিও', 'video_editing', 'mp4,mov,zip', 100, 'file_upload', 'ভিডিও প্রিভিউ ফাইল (MP4/MOV) ও প্রজেক্ট সোর্স ফাইল (ZIP)')"
                                    class="p-2.5 rounded-xl border text-left transition-all text-xs flex items-center gap-2"
                                    :class="jobType === 'video_editing' ? 'bg-purple-600 text-white font-extrabold shadow-sm border-purple-600' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'">
                                <span class="text-base">🎬</span>
                                <div>
                                    <div class="font-bold leading-tight">ভিডিও ও মোশন</div>
                                    <div class="text-[9px] opacity-80">Reels, Shorts, Ads</div>
                                </div>
                            </button>

                            <!-- Preset 3: Social Media Action -->
                            <button type="button" 
                                    @click="setCategoryPreset('facebook', 'ফেসবুক প্রমোশন', 'micro_action', 'jpg,png,webp', 10, 'screenshot', 'কাজের সঠিক স্ক্রিনশট ও প্রোফাইল নাম')"
                                    class="p-2.5 rounded-xl border text-left transition-all text-xs flex items-center gap-2"
                                    :class="jobType === 'micro_action' && selectedCategory === 'facebook' ? 'bg-blue-600 text-white font-extrabold shadow-sm border-blue-600' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'">
                                <span class="text-base">👍</span>
                                <div>
                                    <div class="font-bold leading-tight">সোশ্যাল অ্যাকশন</div>
                                    <div class="text-[9px] opacity-80">Like, Follow, Share</div>
                                </div>
                            </button>

                            <!-- Preset 4: YouTube -->
                            <button type="button" 
                                    @click="setCategoryPreset('youtube', 'ইউটিউব সাবস্ক্রাইব ও ওয়াচ', 'micro_action', 'jpg,png,webp', 10, 'screenshot', 'ইউটিউব সাবস্ক্রিপশন স্ক্রিনশট ও চ্যানেল লিংক')"
                                    class="p-2.5 rounded-xl border text-left transition-all text-xs flex items-center gap-2"
                                    :class="selectedCategory === 'youtube' ? 'bg-rose-600 text-white font-extrabold shadow-sm border-rose-600' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'">
                                <span class="text-base">▶️</span>
                                <div>
                                    <div class="font-bold leading-tight">ইউটিউব প্রমোশন</div>
                                    <div class="text-[9px] opacity-80">Watch, Subscribe</div>
                                </div>
                            </button>

                            <!-- Preset 5: SEO & Backlink -->
                            <button type="button" 
                                    @click="setCategoryPreset('seo', 'এসইও ও ব্যাকলিংক', 'micro_action', 'jpg,png,webp', 10, 'both', 'লাইভ ব্যাকলিংক URL ও স্ক্রিনশট')"
                                    class="p-2.5 rounded-xl border text-left transition-all text-xs flex items-center gap-2"
                                    :class="selectedCategory === 'seo' ? 'bg-emerald-600 text-white font-extrabold shadow-sm border-emerald-600' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'">
                                <span class="text-base">🔍</span>
                                <div>
                                    <div class="font-bold leading-tight">এসইও ও ব্যাকলিংক</div>
                                    <div class="text-[9px] opacity-80">Link Building</div>
                                </div>
                            </button>

                            <!-- Preset 6: Blog Read Timer -->
                            <button type="button" 
                                    @click="setCategoryPreset('blog_read', 'ব্লগ রিডিং ও টাইমার', 'micro_action', 'jpg,png,webp', 10, 'both', 'নির্ধারিত article পড়ুন, ন্যূনতম সক্রিয় সময় পূরণ করুন এবং comprehension প্রশ্নের উত্তর দিন', 300)"
                                    class="p-2.5 rounded-xl border text-left transition-all text-xs flex items-center gap-2"
                                    :class="selectedCategory === 'blog_read' ? 'bg-amber-600 text-white font-extrabold shadow-sm border-amber-600' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'">
                                <span class="text-base">📖</span>
                                <div>
                                    <div class="font-bold leading-tight">ব্লগ রিডিং টাইমার</div>
                                    <div class="text-[9px] opacity-80">Stay & Learn</div>
                                </div>
                            </button>

                            <!-- Preset 7: Instagram Account Service -->
                            <button type="button"
                                    @click="setCategoryPreset('instagram', 'ইনস্টাগ্রাম অ্যাকাউন্ট সার্ভিস', 'micro_action', 'jpg,png,webp', 10, 'screenshot', 'ইনস্টাগ্রাম প্রোফাইল লিংক বা ইউজারনেম এবং কাজ সম্পন্ন হওয়ার স্ক্রিনশট')"
                                    class="p-2.5 rounded-xl border text-left transition-all text-xs flex items-center gap-2"
                                    :class="selectedCategory === 'instagram' ? 'bg-fuchsia-600 text-white font-extrabold shadow-sm border-fuchsia-600' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'">
                                <span class="text-base">📸</span>
                                <div>
                                    <div class="font-bold leading-tight">ইনস্টাগ্রাম সার্ভিস</div>
                                    <div class="text-[9px] opacity-80">Profile, Follow, Engage</div>
                                </div>
                            </button>

                            <!-- Preset 8: LinkedIn Account Service -->
                            <button type="button"
                                    @click="setCategoryPreset('linkedin', 'লিংকডইন অ্যাকাউন্ট সার্ভিস', 'micro_action', 'jpg,png,webp', 10, 'screenshot', 'লিংকডইন প্রোফাইল লিংক বা ইউজারনেম এবং কাজ সম্পন্ন হওয়ার স্ক্রিনশট')"
                                    class="p-2.5 rounded-xl border text-left transition-all text-xs flex items-center gap-2"
                                    :class="selectedCategory === 'linkedin' ? 'bg-sky-600 text-white font-extrabold shadow-sm border-sky-600' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'">
                                <span class="text-base">💼</span>
                                <div>
                                    <div class="font-bold leading-tight">লিংকডইন সার্ভিস</div>
                                    <div class="text-[9px] opacity-80">Profile, Connect, Engage</div>
                                </div>
                            </button>

                            <!-- Preset 9: Account Sign-in Service -->
                            <button type="button"
                                    @click="setCategoryPreset('account_signin', 'অ্যাকাউন্ট সাইন-ইন সার্ভিস', 'micro_action', 'jpg,png,webp', 10, 'both', 'সাইন-ইন সম্পন্ন হওয়ার স্ক্রিনশট ও সার্ভিসের নাম; পাসওয়ার্ড বা OTP দেবেন না')"
                                    class="p-2.5 rounded-xl border text-left transition-all text-xs flex items-center gap-2"
                                    :class="selectedCategory === 'account_signin' ? 'bg-violet-600 text-white font-extrabold shadow-sm border-violet-600' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'">
                                <span class="text-base">🔐</span>
                                <div>
                                    <div class="font-bold leading-tight">অ্যাকাউন্ট সাইন-ইন</div>
                                    <div class="text-[9px] opacity-80">Sign-in verification</div>
                                </div>
                            </button>

                            <!-- Preset 10: App Install Service -->
                            <button type="button"
                                    @click="setCategoryPreset('app_install', 'অ্যাপ ইনস্টল সার্ভিস', 'micro_action', 'jpg,png,webp', 10, 'screenshot', 'অ্যাপ ইনস্টল সম্পন্ন হওয়ার স্ক্রিনশট ও অ্যাপের নাম')"
                                    class="p-2.5 rounded-xl border text-left transition-all text-xs flex items-center gap-2"
                                    :class="selectedCategory === 'app_install' ? 'bg-teal-600 text-white font-extrabold shadow-sm border-teal-600' : 'bg-white text-slate-700 hover:bg-slate-100 border-slate-200'">
                                <span class="text-base">📲</span>
                                <div>
                                    <div class="font-bold leading-tight">অ্যাপ ইনস্টল সার্ভিস</div>
                                    <div class="text-[9px] opacity-80">Install & Verify</div>
                                </div>
                            </button>

                        </div>
                    </div>

                    <!-- Title -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">কাজের শিরোনাম (Title) <span class="text-pink-600">*</span></label>
                        <input type="text" name="title" required placeholder="যেমন: Morning-IT এর ফেসবুক পেজের জন্য ১টি আকর্ষণীয় ব্যানার ডিজাইন"
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Category Input -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">ক্যাটাগরি কি / ট্যাগ <span class="text-pink-600">*</span></label>
                            <input type="text" name="category" required x-model="selectedCategory" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <!-- Reward Amount (৳ BDT) -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">রিওয়ার্ড (টাকা / ৳ BDT) <span class="text-pink-600">*</span></label>
                            <input type="number" step="0.50" min="0.50" name="reward_amount" value="50.00" required 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-pink-50/60 border border-pink-200 text-xs font-mono font-black text-pink-600 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Total Slots -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">মোট স্লট / শিক্ষার্থী সংখ্যা <span class="text-pink-600">*</span></label>
                            <input type="number" min="1" name="total_slots" value="20" required 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <!-- Badge -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">ব্যাজ / ট্যাগ (ঐচ্ছিক)</label>
                            <input type="text" name="badge" placeholder="যেমন: Creative Gig, High Reward"
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <!-- Deliverable Formats & Max File Size (Cloudinary) -->
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/90 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-black text-slate-900 flex items-center gap-1.5">
                                <span>☁️ ক্লাউড ফাইল ডেলিভারেবল সেটিংস (Cloudinary Cloud CDN)</span>
                            </span>
                            <span class="text-[10px] text-indigo-600 font-bold">Cloudinary High-Speed Stream</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="text-[11px] font-bold text-slate-600">গ্রহণযোগ্য ফাইল ফরম্যাট (কমা দিয়ে লিখুন)</label>
                                <input type="text" name="deliverable_format" x-model="formats" placeholder="e.g. png,jpg,svg,ai,psd,zip,mp4"
                                       class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-mono font-bold text-slate-900 focus:border-pink-500 outline-none">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[11px] font-bold text-slate-600">সর্বোচ্চ ফাইল সাইজ (MB)</label>
                                <input type="number" min="1" max="500" name="max_file_size_mb" x-model="maxMb"
                                       class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-mono font-bold text-slate-900 focus:border-pink-500 outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Reference Assets Download URL (Optional Google Drive / Brief Link) -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 flex items-center justify-between">
                            <span>রেফারেন্স ফাইল / ডিজাইন ব্রিফ ডাউনলোড লিংক (Google Drive / Figma)</span>
                            <span class="text-[10px] text-slate-400 font-normal">ঐচ্ছিক</span>
                        </label>
                        <input type="url" name="reference_assets_url" placeholder="https://drive.google.com/... অথবা ফন্ট/লোগো ড্রাইভ লিংক"
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <!-- Target URL (Optional) -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 flex items-center justify-between">
                            <span>কাজের এক্সটার্নাল টার্গেট লিংক (Target URL)</span>
                            <span class="text-[10px] text-slate-400 font-normal">ঐচ্ছিক</span>
                        </label>
                        <input type="url" name="target_url" placeholder="https://..."
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <!-- Required Proof Description -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">কী প্রুফ / ডেলিভারেবল জমা দিতে হবে? (Proof Details) <span class="text-pink-600">*</span></label>
                        <input type="text" name="proof_required" x-model="proofDetails" required 
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <div x-show="selectedCategory === 'blog_read'" x-cloak class="space-y-3 rounded-2xl border border-amber-200 bg-amber-50 p-4">
                        <div>
                            <h3 class="text-xs font-black text-amber-950">Blog reading verification</h3>
                            <p class="mt-1 text-[11px] leading-relaxed text-amber-900">শুধু Morning-IT-তে প্রকাশিত article ব্যবহার হবে। Tab/page focus হারালে server timer pause হবে; এটি browser/app lock নয় এবং focus telemetry জাল করা অসম্ভব—এমন নিশ্চয়তা দেয় না।</p>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[11px] font-bold text-slate-700">Published article <span class="text-rose-600">*</span></label>
                            <select name="blog_post_id" :required="selectedCategory === 'blog_read'" :disabled="selectedCategory !== 'blog_read'" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs">
                                <option value="">Article নির্বাচন করুন</option>
                                @foreach($blogPosts as $blogPost)
                                    <option value="{{ $blogPost->id }}">{{ $blogPost->title }}</option>
                                @endforeach
                            </select>
                            @if($blogPosts->isEmpty())
                                <p class="text-[11px] font-bold text-rose-700">কোনো published article নেই; আগে একটি article publish করুন।</p>
                            @endif
                        </div>
                        <div class="space-y-1">
                            <label class="text-[11px] font-bold text-slate-700">Minimum active reading time (seconds)</label>
                            <input type="number" name="timer_seconds" min="30" max="7200" x-model.number="readingTimerSeconds" :required="selectedCategory === 'blog_read'" :disabled="selectedCategory !== 'blog_read'" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs">
                        </div>
                        @foreach(range(0, 2) as $questionIndex)
                            <div class="space-y-1">
                                <label class="text-[11px] font-bold text-slate-700">Comprehension question {{ $questionIndex + 1 }}</label>
                                <textarea name="reading_questions[{{ $questionIndex }}]" rows="2" minlength="10" maxlength="500" :required="selectedCategory === 'blog_read'" :disabled="selectedCategory !== 'blog_read'" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs"></textarea>
                            </div>
                        @endforeach
                    </div>

                    <!-- Instructions -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">কাজের বিস্তারিত নিয়মাবলী ও নির্দেশিকা (Instructions) <span class="text-pink-600">*</span></label>
                        <textarea name="instructions" rows="3" required placeholder="কাজের সাইজ, কালার কোড বা যে যে শর্ত মেনে ডিজাইন/ভিডিও বানাতে হবে..."
                                  class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none"></textarea>
                    </div>

                </div>

                <!-- Fixed Modal Actions Footer -->
                <div class="px-6 py-3.5 border-t border-slate-100 flex items-center justify-end gap-3 bg-slate-50/90 shrink-0">
                    <button type="button" @click="showCreateModal = false" class="px-5 py-2.5 rounded-2xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition-colors">
                        বাতিল
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-lg shadow-pink-500/25 transition-all">
                        + মাইক্রো জব / গিগ পাবলিশ করুন →
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
