@extends('layouts.admin')

@section('title', 'Manage Micro-Jobs — Morning-IT Admin')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="{ showCreateModal: false, selectedProofType: 'both' }">
    
    <!-- Top Header -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">
                <span>Management</span>
                <span>/</span>
                <span class="text-pink-600">Micro-Jobs</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-900 tracking-tight">মাইক্রো জব ম্যানেজার</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">শিক্ষার্থীদের জন্য ফেসবুক, ইউটিউব, গুগল রিভিউ, এসইও ও কাস্টম মাইক্রো জব তৈরি ও পরিচালনা করুন।</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <span class="px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-700 font-extrabold text-xs border border-slate-200">
                মোট কাজ: <strong class="text-pink-600">{{ $totalJobsCount }}</strong> টি (সক্রিয়: {{ $activeJobsCount }})
            </span>

            <!-- + New Micro Job Popup Trigger -->
            <button type="button" @click="showCreateModal = true" 
                    class="px-5 py-2.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-lg shadow-pink-500/25 transition-all flex items-center gap-2 hover:scale-105 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>নতুন মাইক্রো জব তৈরি করুন</span>
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-xs font-extrabold flex items-center gap-2">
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

    <!-- Clean List Layout for Published Micro Jobs -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden space-y-4 p-6 sm:p-8">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <h3 class="font-heading font-black text-xl text-slate-900">প্রকাশিত মাইক্রো জব তালিকা</h3>
                <p class="text-xs text-slate-400">প্রতিটি কাজের বিবরণ, প্রুফ পদ্ধতি, স্লট ও স্ট্যাটাস তালিকা আকারে নিচে প্রদর্শিত হলো</p>
            </div>
        </div>

        <!-- Micro Jobs List Table / Rows -->
        <div class="space-y-3">
            @forelse($jobs as $job)
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 hover:bg-white hover:border-pink-300 hover:shadow-md transition-all flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                
                <!-- Left: Category, Badge, Title & Target Link -->
                <div class="space-y-2 flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-1 rounded-xl text-[10px] font-black bg-pink-100/70 text-pink-700 border border-pink-200">
                            {{ $job->category }}
                        </span>
                        @if($job->badge)
                        <span class="px-2.5 py-1 rounded-xl text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-200">
                            {{ $job->badge }}
                        </span>
                        @endif

                        <!-- Proof Method Badge -->
                        @if($job->proof_type === 'screenshot')
                            <span class="px-2.5 py-1 rounded-xl text-[10px] font-black bg-purple-100 text-purple-800 border border-purple-200 flex items-center gap-1">
                                <svg class="w-3 h-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>শুধুমাত্র স্ক্রিনশট প্রুফ</span>
                            </span>
                        @elseif($job->proof_type === 'text')
                            <span class="px-2.5 py-1 rounded-xl text-[10px] font-black bg-blue-100 text-blue-800 border border-blue-200 flex items-center gap-1">
                                <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                <span>শুধুমাত্র টেক্সট / লিংক প্রুফ</span>
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-xl text-[10px] font-black bg-indigo-100 text-indigo-800 border border-indigo-200 flex items-center gap-1">
                                <svg class="w-3 h-3 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>উভয় প্রুফ (স্ক্রিনশট + টেক্সট)</span>
                            </span>
                        @endif

                        <span class="px-2.5 py-1 rounded-xl text-[10px] font-black flex items-center gap-1 {{ $job->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                            <span class="w-2 h-2 rounded-full {{ $job->status === 'active' ? 'bg-emerald-500' : 'bg-slate-500' }}"></span>
                            <span>{{ $job->status === 'active' ? 'ACTIVE' : 'PAUSED' }}</span>
                        </span>
                    </div>

                    <h4 class="font-heading font-black text-base text-slate-900 leading-snug">{{ $job->title }}</h4>

                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-600">
                        @if($job->target_url)
                        <a href="{{ $job->target_url }}" target="_blank" class="text-pink-600 font-mono font-bold hover:underline flex items-center gap-1 truncate max-w-md">
                            <svg class="w-3.5 h-3.5 text-pink-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span>{{ $job->target_url }}</span>
                        </a>
                        @endif
                        <span class="text-slate-400">•</span>
                        <span class="text-slate-700 font-medium">
                            <strong class="text-slate-900 font-bold">প্রয়োজনীয় প্রুফ:</strong> {{ $job->proof_required ?? 'কাজের সঠিক প্রমাণ জমা দিন' }}
                        </span>
                    </div>
                </div>

                <!-- Middle: Reward & Slot Progress -->
                <div class="flex items-center gap-6 lg:border-l lg:border-r border-slate-200/80 lg:px-6 shrink-0">
                    
                    <!-- Reward -->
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
                        <a href="{{ route('admin.submissions.index') }}" class="px-2 py-0.5 rounded-lg bg-pink-500 text-white font-black text-[10px] animate-pulse inline-block">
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
                <p class="text-slate-500 text-xs font-bold">বর্তমানে কোনো মাইক্রো জব তৈরি করা নেই।</p>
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

    <!-- POPUP MODAL: Create Micro Job with Proof Type Selector (Alpine.js) -->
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
            
            <!-- Modal Header (Fixed, Never Cut Off) -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-white shrink-0">
                <div class="space-y-0.5">
                    <h3 class="font-heading font-black text-xl text-slate-950">+ নতুন মাইক্রো জব তৈরি করুন</h3>
                    <p class="text-xs text-slate-500">কাজের বিষয়, রিওয়ার্ড, প্রুফ পদ্ধতি ও নির্দেশাবলী নির্ধারণ করুন।</p>
                </div>
                <button type="button" @click="showCreateModal = false" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Modal Form (Scrollable Body + Sticky Footer) -->
            <form method="POST" action="{{ route('admin.micro-jobs.store') }}" class="flex flex-col flex-1 overflow-hidden">
                @csrf

                <!-- Scrollable Fields Area -->
                <div class="p-6 overflow-y-auto space-y-4 flex-1">
                    
                    <!-- Title -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">কাজের শিরোনাম (Title) <span class="text-pink-600">*</span></label>
                        <input type="text" name="title" required 
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Category (Text Input - NO Dropdown) -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">ক্যাটাগরি <span class="text-pink-600">*</span></label>
                            <input type="text" name="category" required value="ফেসবুক প্রমোশন" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <!-- Reward Amount (৳ BDT) -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">রিওয়ার্ড (টাকা / ৳ BDT) <span class="text-pink-600">*</span></label>
                            <input type="number" step="0.50" min="0.50" name="reward_amount" value="25.00" required 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-pink-50/60 border border-pink-200 text-xs font-mono font-black text-pink-600 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Total Slots -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">মোট স্লট / শিক্ষার্থী সংখ্যা <span class="text-pink-600">*</span></label>
                            <input type="number" min="1" name="total_slots" value="50" required 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <!-- Badge (Text Input) -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">ব্যাজ / ট্যাগ (ঐচ্ছিক)</label>
                            <input type="text" name="badge" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <!-- Target URL -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">কাজের টার্গেট লিংক (Target URL) <span class="text-pink-600">*</span></label>
                        <input type="url" name="target_url" required 
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono font-medium text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <!-- PROOF SUBMISSION METHOD SELECTOR -->
                    <div class="space-y-2 p-4 rounded-2xl bg-slate-50 border-2 border-slate-200/90">
                        <label class="text-xs font-black text-slate-800 flex items-center justify-between">
                            <span>প্রুফ সাবমিশন পদ্ধতি সিলেক্ট করুন (Proof Submission Method) <span class="text-pink-600">*</span></span>
                        </label>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 pt-1">
                            
                            <!-- Option 1: Screenshot Only -->
                            <label class="flex items-center gap-2.5 p-3 rounded-xl border-2 cursor-pointer transition-all"
                                   :class="selectedProofType === 'screenshot' ? 'bg-pink-50 border-pink-500 text-pink-900 font-extrabold shadow-sm' : 'bg-white border-slate-200 text-slate-700 font-bold hover:bg-slate-100'">
                                <input type="radio" name="proof_type" value="screenshot" x-model="selectedProofType" class="text-pink-600 focus:ring-pink-500">
                                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="text-xs leading-tight">স্ক্রিনশট শুধুমাত্র</span>
                            </label>

                            <!-- Option 2: Text / Link Only -->
                            <label class="flex items-center gap-2.5 p-3 rounded-xl border-2 cursor-pointer transition-all"
                                   :class="selectedProofType === 'text' ? 'bg-pink-50 border-pink-500 text-pink-900 font-extrabold shadow-sm' : 'bg-white border-slate-200 text-slate-700 font-bold hover:bg-slate-100'">
                                <input type="radio" name="proof_type" value="text" x-model="selectedProofType" class="text-pink-600 focus:ring-pink-500">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                <span class="text-xs leading-tight">টেক্সট / লিংক শুধুমাত্র</span>
                            </label>

                            <!-- Option 3: Both -->
                            <label class="flex items-center gap-2.5 p-3 rounded-xl border-2 cursor-pointer transition-all"
                                   :class="selectedProofType === 'both' ? 'bg-pink-50 border-pink-500 text-pink-900 font-extrabold shadow-sm' : 'bg-white border-slate-200 text-slate-700 font-bold hover:bg-slate-100'">
                                <input type="radio" name="proof_type" value="both" x-model="selectedProofType" class="text-pink-600 focus:ring-pink-500">
                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span class="text-xs leading-tight">উভয়ই (স্ক্রিনশট + টেক্সট)</span>
                            </label>

                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <!-- Required Proof Description -->
                        <div class="sm:col-span-2 space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">কী প্রুফ জমা দিতে হবে? (Proof Details)</label>
                            <input type="text" name="proof_required" value="আপনার প্রোফাইল ইউজারনেম ও কাজের স্পষ্ট স্ক্রিনশট" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <!-- Timer Seconds -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">টাইমার (সেকেন্ড)</label>
                            <input type="number" min="0" name="timer_seconds" value="0" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <!-- Instructions -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">কাজের বিস্তারিত নিয়মাবলী (Instructions) <span class="text-pink-600">*</span></label>
                        <textarea name="instructions" rows="3" required 
                                  class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none"></textarea>
                    </div>

                </div>

                <!-- Fixed Modal Actions Footer (Never Cut Off) -->
                <div class="px-6 py-3.5 border-t border-slate-100 flex items-center justify-end gap-3 bg-slate-50/90 shrink-0">
                    <button type="button" @click="showCreateModal = false" class="px-5 py-2.5 rounded-2xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition-colors">
                        বাতিল
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-lg shadow-pink-500/25 transition-all">
                        + মাইক্রো জব পাবলিশ করুন →
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
