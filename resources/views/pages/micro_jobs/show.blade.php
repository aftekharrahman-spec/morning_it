@extends('layouts.app')

@section('title', $job->title . ' — Morning-IT Micro-Task')

@section('content')
<!-- Header -->
<section class="py-12 bg-slate-50 border-b border-slate-200">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('micro-jobs.index') }}" class="inline-flex items-center gap-1.5 text-xs text-slate-500 hover:text-orange-600 mb-4 transition-colors">
            ← Back to Task Board
        </a>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white border border-slate-200 text-slate-700">
                        {{ $job->category_label }}
                    </span>
                    @if($job->badge)
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                            {{ $job->badge }}
                        </span>
                    @endif
                </div>

                <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900">
                    {{ $job->title }}
                </h1>
            </div>

            <!-- Reward Card -->
            <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-sm flex items-center gap-4 flex-shrink-0">
                <div>
                    <span class="text-[10px] uppercase tracking-wider text-slate-400 font-semibold block">Task Reward</span>
                    <span class="text-2xl font-extrabold text-emerald-600 font-mono-amt">৳ {{ number_format($job->reward_amount, 2) }}</span>
                </div>
                <div class="w-px h-8 bg-slate-200"></div>
                <div>
                    <span class="text-[10px] uppercase tracking-wider text-slate-400 font-semibold block">Available Slots</span>
                    <span class="text-base font-bold text-slate-800 font-mono-amt">{{ $job->remaining_slots }} Remaining</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Content & Proof Submission -->
<section class="py-12 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Instructions Left (7 Cols) -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Task Action Box -->
                <div class="card-clean p-6 space-y-4">
                    <h3 class="font-heading font-bold text-base text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        <span>Target Link & Action URL</span>
                    </h3>
                    
                    <div class="flex items-center gap-2">
                        <input type="text" readonly value="{{ $job->target_url }}" id="targetUrlInput"
                               class="flex-1 px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 font-mono-amt focus:outline-none truncate">
                        <button type="button" onclick="copyToClipboard('{{ $job->target_url }}', this)" 
                                class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 transition-all shadow-sm">
                            Copy
                        </button>
                        <a href="{{ $job->target_url }}" target="_blank" 
                           class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#F37021] to-[#FFAA33] text-white text-xs font-bold shadow-md hover:brightness-105 transition-all flex items-center gap-1">
                            <span>Open</span> ↗
                        </a>
                    </div>
                </div>

                <!-- Blog Reading Timer Interactive Widget (If Blog Read category) -->
                @if($job->category === 'blog_read' && $job->timer_seconds > 0)
                <div x-data="blogTimerComponent({{ $job->timer_seconds }}, {{ $job->id }})" 
                     class="card-clean p-6 bg-gradient-to-br from-amber-50/60 to-orange-50/60 border-orange-200 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <h3 class="font-heading font-bold text-base text-slate-900">Active Reading Stay Timer</h3>
                        </div>
                        <span class="text-xs font-mono-amt font-bold text-orange-700" x-text="remaining + 's left'"></span>
                    </div>

                    <p class="text-xs text-slate-600">
                        Stay active on this page. Timer automatically pauses if you switch tabs. Once complete, your completion unlock code will appear below.
                    </p>

                    <!-- Progress Bar -->
                    <div class="w-full h-3 rounded-full bg-slate-100 border border-slate-200 overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-[#F37021] to-[#FFAA33] transition-all duration-300" :style="'width: ' + progressPercent + '%'"></div>
                    </div>

                    <!-- Completion Unlock Code -->
                    <div x-show="isCompleted" x-transition class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 space-y-2">
                        <p class="text-xs font-bold flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Timer requirement met! Copy your verification code below:</span>
                        </p>
                        <div class="flex items-center gap-2">
                            <input type="text" readonly :value="verificationCode" 
                                   class="flex-1 px-3 py-2 rounded-xl bg-white border border-emerald-300 text-xs font-mono-amt text-emerald-800">
                            <button type="button" @click="copyToClipboard(verificationCode, $el)" class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm">
                                Copy Code
                            </button>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Detailed Step Instructions -->
                <div class="card-clean p-6 space-y-4">
                    <h3 class="font-heading font-bold text-base text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Step-by-Step Task Instructions</span>
                    </h3>
                    
                    <div class="text-xs sm:text-sm text-slate-600 leading-relaxed space-y-2 whitespace-pre-line">
                        {{ $job->instructions }}
                    </div>
                </div>
            </div>

            <!-- Proof Submission Drawer / Form Right (5 Cols) -->
            <div class="lg:col-span-5">
                <div class="card-clean p-6 space-y-5 sticky top-28">
                    <h3 class="font-heading font-bold text-lg text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        <span>Submit Verification Proof</span>
                    </h3>

                    @if($userSubmission)
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-slate-500">Submission Status:</span>
                                @if($userSubmission->status === 'pending')
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-200 inline-flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        <span>Under Review</span>
                                    </span>
                                @elseif($userSubmission->status === 'approved')
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>Approved & Paid</span>
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 border border-rose-200 inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span>Rejected</span>
                                    </span>
                                @endif
                            </div>

                            <p class="text-xs text-slate-700">
                                <strong>Your Submitted Proof:</strong><br>
                                {{ $userSubmission->proof_text }}
                            </p>

                            @if($userSubmission->admin_feedback)
                                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
                                    <strong>Admin Feedback:</strong> {{ $userSubmission->admin_feedback }}
                                </div>
                            @endif

                            <div class="pt-2">
                                <a href="{{ route('student.submissions') }}" class="text-xs font-bold text-orange-600 hover:underline block text-center">
                                    View in My Submissions History →
                                </a>
                            </div>
                        </div>
                    @elseif($job->remaining_slots <= 0)
                        <div class="p-5 rounded-2xl bg-rose-50 border border-rose-200 text-center space-y-2">
                            <p class="text-xs font-bold text-rose-700">All task slots have been completed.</p>
                            <a href="{{ route('micro-jobs.index') }}" class="text-xs text-orange-600 underline">Browse other available jobs</a>
                        </div>
                    @elseif(!Auth::check())
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 text-center space-y-3">
                            <p class="text-xs text-slate-600">Sign in to your student account to submit proof and receive BDT reward credits.</p>
                            <a href="{{ route('login') }}" class="btn-primary block w-full py-3 text-xs">
                                Sign In to Submit Proof
                            </a>
                        </div>
                    @else
                        <!-- Active Submission Form -->
                        <form method="POST" action="{{ route('micro-jobs.submit', $job->id) }}" enctype="multipart/form-data" class="space-y-4">
                            @csrf

                            @if($job->proof_type !== 'screenshot')
                            <div>
                                <label class="text-xs font-semibold text-slate-700 block mb-1.5">
                                    Proof Details / Username / Profile Link <span class="text-rose-500">{{ $job->proof_type === 'text' ? '*' : '' }}</span>
                                </label>
                                <textarea name="proof_text" rows="3" {{ $job->proof_type === 'text' ? 'required' : '' }}
                                          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:border-pink-500">{{ old('proof_text') }}</textarea>
                            </div>
                            @endif

                            @if($job->proof_type !== 'text')
                            <div>
                                <label class="text-xs font-semibold text-slate-700 block mb-1.5">
                                    কাজের স্ক্রিনশট আপলোড (Screenshot) <span class="text-rose-500">{{ $job->proof_type === 'screenshot' ? '*' : '' }}</span>
                                </label>
                                <input type="file" name="screenshot" accept="image/png, image/jpeg, image/webp" {{ $job->proof_type === 'screenshot' ? 'required' : '' }}
                                       class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#E11D74] file:text-white hover:file:bg-[#C51162]">
                            </div>
                            @endif

                            <button type="submit" class="w-full py-3.5 rounded-full bg-gradient-to-r from-[#E11D74] to-[#C51162] text-white font-bold text-sm shadow-lg shadow-pink-500/20 hover:brightness-105 transition-all">
                                Submit Proof (${{ number_format($job->reward_amount, 2) }})
                            </button>
                        </form>
                    @endif
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
