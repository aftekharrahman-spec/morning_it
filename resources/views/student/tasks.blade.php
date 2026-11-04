<!DOCTYPE html>
<html lang="bn" class="h-full bg-[#F8FAFC]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>মাইক্রো জব ও প্র্যাকটিস আর্নিং পোর্টাল — Morning-IT</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=2">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/morning-theme.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Hind Siliguri', 'Plus Jakarta Sans', 'Noto Sans Bengali', sans-serif; -webkit-font-smoothing: antialiased; }
        h1, h2, h3, h4, h5, h6, .font-heading { font-family: 'Outfit', 'Hind Siliguri', 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="h-full antialiased text-slate-800" x-data="{ 
    sidebarOpen: false,
    modalOpen: false, 
    activeTask: null, 
    previewUrl: null,
    sourceFileName: null,
    sourceFileSize: null,
    isVideoPreview: false,
    openTaskModal(task) {
        this.activeTask = task;
        this.previewUrl = null;
        this.sourceFileName = null;
        this.sourceFileSize = null;
        this.isVideoPreview = false;
        this.modalOpen = true;
    },
    handlePreviewSelect(event) {
        const file = event.target.files[0];
        if (file) {
            this.isVideoPreview = file.type.startsWith('video/');
            this.previewUrl = URL.createObjectURL(file);
        }
    },
    handleSourceSelect(event) {
        const file = event.target.files[0];
        if (file) {
            this.sourceFileName = file.name;
            this.sourceFileSize = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
        }
    }
}">

<div class="min-h-screen flex flex-col lg:flex-row p-3 sm:p-5 gap-4 sm:gap-5">

    <!-- 1. Left Sidebar Navigation -->
    @include('student.partials.sidebar')

    <!-- 2. Main Content Area -->
    <main class="flex-1 flex flex-col space-y-5 sm:space-y-6 min-w-0 w-full">
        
        <!-- Top App Bar & Profile Panel -->
        @include('student.partials.topbar', ['pageTitle' => 'Micro Job Panel'])

        <!-- Header & Worker Level Banner -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
            
            <!-- Left Header Summary -->
            <div class="lg:col-span-8 bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between space-y-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-pink-100 text-pink-800">Earn & Practice</span>
                        <span class="text-xs text-slate-400">•</span>
                        <span class="text-xs text-slate-500 font-bold">লাইভ মাইক্রো জব টাস্কবোর্ড</span>
                    </div>
                    <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">মাইক্রো জব ও আর্নিং কনসোল</h1>
                    <p class="text-xs sm:text-sm text-slate-500">
                        নিচের ছোট কার্ডগুলোতে ক্লিক করে কাজের বিবরণ দেখুন এবং সম্পন্ন করে প্রুফ জমা দিন। মেন্টর ভেরিফাই করলে টাকা আপনার ওয়ালেটে ক্রেডিট হবে।
                    </p>
                </div>

                <!-- Stats Badges -->
                <div class="grid grid-cols-3 gap-3 pt-2 border-t border-slate-100 text-center">
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 block uppercase">উপলব্ধ কাজ</span>
                        <strong class="font-heading font-black text-base sm:text-lg text-slate-900">{{ $tasks->total() }} টি</strong>
                    </div>
                    <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-100">
                        <span class="text-[10px] font-bold text-emerald-600 block uppercase">আমার মোট আয়</span>
                        <strong class="font-heading font-black text-base sm:text-lg text-emerald-700 font-mono">৳ {{ number_format(auth()->user()->getOrCreateWallet()->balance, 2) }}</strong>
                    </div>
                    <div class="p-3 rounded-2xl bg-pink-50 border border-pink-100">
                        <span class="text-[10px] font-bold text-pink-600 block uppercase">উইথড্র মাধ্যম</span>
                        <strong class="font-heading font-black text-base sm:text-lg text-pink-700">বিকাশ / নগদ / ব্যাংক</strong>
                    </div>
                </div>
            </div>

            <!-- Right Assurance Card -->
            <div class="lg:col-span-4 rounded-3xl bg-gradient-to-br from-slate-900 via-[#141E38] to-slate-950 p-6 text-white shadow-xl flex flex-col justify-between space-y-4 border border-pink-500/20">
                <div class="space-y-1">
                    <span class="text-[10px] font-black uppercase tracking-wider text-pink-400">Live Moderation</span>
                    <h3 class="font-heading font-black text-base text-white leading-snug">সহজ নিয়মে কাজ ও ইনস্ট্যান্ট ক্রেডিট</h3>
                    <p class="text-xs text-slate-300 leading-relaxed pt-1">
                        সঠিক বিবরণ ও স্ক্রিনশট দিয়ে কাজ সাবমিট করুন। অ্যাডমিন অনুমোদন দেওয়ার সাথে সাথে ব্যালেন্স আপনার ওয়ালেটে জমা হবে।
                    </p>
                </div>

                <a href="{{ route('student.submissions') }}" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-xs text-center block transition-all shadow-md shadow-pink-500/25">
                    আমার সাবমিশন ট্র্যাকার →
                </a>
            </div>

        </div>

        @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-xs font-black flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border-2 border-rose-300 text-rose-900 text-xs font-black flex items-center gap-2">
            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        <!-- Filter & Search Controls -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-sm space-y-4">
            <!-- Category Tabs -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                @foreach($categories as $key => $name)
                <a href="{{ route('student.tasks', array_merge(request()->query(), ['category' => $key])) }}" 
                   class="px-4 py-2 rounded-2xl text-xs font-bold whitespace-nowrap transition-all {{ (request('category', 'all') === $key) ? 'bg-[#0A1128] text-white shadow-md' : 'bg-slate-100 text-slate-600 hover:bg-pink-50 hover:text-pink-600' }}">
                    {{ $name }}
                </a>
                @endforeach
            </div>

            <!-- Search & Sort Row -->
            <form method="GET" action="{{ route('student.tasks') }}" class="flex flex-col sm:flex-row items-center gap-3 pt-2 border-t border-slate-100">
                <input type="hidden" name="category" value="{{ request('category', 'all') }}">
                
                <div class="w-full sm:flex-1 relative">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-semibold focus:bg-white focus:border-pink-500 outline-none">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <select name="sort" onchange="this.form.submit()" class="w-full sm:w-auto px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 outline-none">
                    <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>নতুন কাজ আগে (Newest)</option>
                    <option value="highest_reward" {{ request('sort') === 'highest_reward' ? 'selected' : '' }}>সর্বোচ্চ রিওয়ার্ড আগে (Highest Reward)</option>
                    <option value="slots_remaining" {{ request('sort') === 'slots_remaining' ? 'selected' : '' }}>বেশি স্লট বাকি (Most Slots)</option>
                </select>

                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-2xl bg-[#0A1128] hover:bg-[#E11D74] text-white font-bold text-xs transition-colors">
                    সার্চ
                </button>
            </form>
        </div>

        <!-- Tasks Grid (Compact, Sleek, Clean Cards) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($tasks as $task)
            @php
                $taskDataJson = json_encode([
                    'id' => $task->id,
                    'title' => $task->title,
                    'category' => $task->category,
                    'category_label' => $task->category_label,
                    'category_icon' => $task->category_icon,
                    'job_type' => $task->job_type,
                    'is_creative' => $task->isCreative(),
                    'is_video' => $task->isVideo(),
                    'is_blog_read' => $task->isBlogReading(),
                    'minimum_reading_seconds' => $task->timer_seconds,
                    'deliverable_format' => $task->deliverable_format,
                    'max_file_size_mb' => $task->max_file_size_mb ?? 25,
                    'reference_assets_url' => $task->reference_assets_url,
                    'reward_formatted' => $task->formatted_reward,
                    'reward_bdt' => number_format($task->reward_amount, 2),
                    'instructions' => $task->instructions,
                    'rules' => $task->rules_list,
                    'proof_required' => $task->proof_required ?: 'প্রোফাইল নাম, কাজের লিংক ও স্ক্রিনশট',
                    'target_url' => $task->target_url,
                    'remaining_slots' => $task->remaining_slots,
                    'total_slots' => $task->total_slots,
                    'submit_url' => route('micro-jobs.submit', $task->id),
                    'reading_start_url' => route('student.blog-reading.start', $task->id),
                ]);
            @endphp
            <div class="bg-white rounded-3xl p-5 border border-slate-200 hover:border-pink-300 hover:shadow-lg transition-all flex flex-col justify-between space-y-4 group">
                
                <div class="space-y-2.5">
                    <!-- Top Category & Reward Badge -->
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-pink-50 text-pink-700 border border-pink-200 flex items-center gap-1">
                            <span>{{ $task->category_icon }}</span>
                            <span>{{ $task->category_label }}</span>
                        </span>
                        
                        <!-- Reward Amount in BDT (৳) -->
                        <div class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-black font-mono">
                            <span>{{ $task->formatted_reward }}</span>
                        </div>
                    </div>

                    <!-- Deliverable tag if creative -->
                    @if($task->deliverable_format)
                    <div class="flex items-center gap-1.5 text-[10px] font-mono text-purple-700 font-bold bg-purple-50 px-2 py-0.5 rounded-md border border-purple-200/60 w-max">
                        <span>📁 {{ strtoupper($task->deliverable_format) }}</span>
                        <span>•</span>
                        <span>Max {{ $task->max_file_size_mb ?? 25 }}MB</span>
                    </div>
                    @endif

                    <!-- Title (Compact 2 Lines) -->
                    <h3 class="font-heading font-black text-sm sm:text-base text-slate-900 leading-snug group-hover:text-pink-600 transition-colors line-clamp-2">
                        {{ $task->title }}
                    </h3>

                    <!-- Estimated Time & Quick Info -->
                    <div class="flex items-center justify-between text-[11px] text-slate-500 pt-1">
                        <span class="px-2 py-0.5 rounded-md bg-slate-100 font-bold text-[10px] text-slate-700">
                            {{ $task->estimated_time_text }}
                        </span>
                        <span class="text-slate-400">স্লট বাকি: <strong class="text-slate-700 font-mono">{{ $task->remaining_slots }}/{{ $task->total_slots }}</strong></span>
                    </div>

                    <!-- Mini Progress Bar -->
                    <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-pink-500 to-rose-500 rounded-full transition-all" 
                             style="width: {{ $task->total_slots > 0 ? min(100, round(($task->completed_slots / $task->total_slots) * 100)) : 0 }}%"></div>
                    </div>
                </div>

                <!-- Single Action Button (Opens Modal) -->
                <div class="pt-2 border-t border-slate-100">
                    @if(isset($mySubmissions[$task->id]))
                        @if($mySubmissions[$task->id] === 'approved')
                            <div class="w-full py-2.5 rounded-2xl bg-emerald-50 text-emerald-700 font-black text-xs text-center border border-emerald-200 flex items-center justify-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>অনুমোদিত (+{{ $task->formatted_reward }})</span>
                            </div>
                        @elseif($mySubmissions[$task->id] === 'rejected')
                            <button @click="openTaskModal({{ $taskDataJson }})" 
                                    class="w-full py-2.5 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rose-700 font-black text-xs text-center border border-rose-200 transition-colors flex items-center justify-center gap-1.5">
                                <span>রিভিশন জমা দিন →</span>
                            </button>
                        @else
                            <div class="w-full py-2.5 rounded-2xl bg-amber-50 text-amber-800 font-black text-xs text-center border border-amber-200 flex items-center justify-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                <span>মডারেশনে আছে (Reviewing)</span>
                            </div>
                        @endif
                    @else
                        <button @click="openTaskModal({{ $taskDataJson }})" 
                                class="w-full py-2.5 rounded-2xl bg-[#0A1128] hover:bg-[#E11D74] text-white font-black text-xs shadow-sm hover:shadow-md transition-all flex items-center justify-center gap-1.5">
                            <span>বিস্তারিত ও কাজ করুন</span>
                            <span>→</span>
                        </button>
                    @endif
                </div>

            </div>
            @empty
            <div class="col-span-full text-center py-16 p-6 rounded-3xl bg-white border border-slate-200 text-slate-400 space-y-2">
                <p class="text-base font-bold text-slate-700">কোনো মাইক্রো জব পাওয়া যায়নি।</p>
                <p class="text-xs text-slate-400">অন্য কোনো ক্যাটাগরি ফিল্টার সিলেক্ট করুন অথবা কিছুক্ষণ পর আবার চেক করুন।</p>
            </div>
            @endforelse
        </div>

        <div class="pt-4">
            {{ $tasks->links() }}
        </div>

    </main>

</div>

<!-- Single Centralized Interactive Task Details & Submission Modal -->
<div x-show="modalOpen" 
     class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6" 
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     x-cloak>
    
    <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-xl w-full space-y-5 shadow-2xl border border-slate-200 max-h-[90vh] overflow-y-auto" 
         @click.away="modalOpen = false">
        
        <!-- Modal Header -->
        <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-pink-100 text-pink-800" x-text="activeTask ? activeTask.category : ''"></span>
                    <span class="text-xs font-black text-emerald-600 font-mono" x-text="activeTask ? activeTask.reward_formatted : ''"></span>
                </div>
                <h3 class="font-heading font-black text-lg sm:text-xl text-slate-950 leading-snug" x-text="activeTask ? activeTask.title : ''"></h3>
            </div>
            <button @click="modalOpen = false" class="p-2 rounded-xl bg-slate-100 text-slate-500 hover:bg-slate-200 hover:text-slate-800 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Task Instructions, Reference Assets & Target URL Button -->
        <div class="space-y-3">
            
            <!-- Reference Assets / Design Brief Download Card (If provided by Admin) -->
            <template x-if="activeTask && activeTask.reference_assets_url">
                <a :href="activeTask.reference_assets_url" target="_blank" 
                   class="w-full p-4 rounded-2xl bg-purple-50 hover:bg-purple-100 text-purple-950 border-2 border-purple-200 transition-all flex items-center justify-between gap-3 shadow-sm group">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-purple-600 text-white flex items-center justify-center text-lg font-bold shrink-0">
                            📥
                        </span>
                        <div class="text-left">
                            <span class="font-bold text-xs block text-purple-900 group-hover:text-purple-700">ডিজাইন ব্রিফ ও রেফারেন্স ফাইল ডাউনলোড</span>
                            <span class="text-[11px] text-purple-600">লোগো, ফন্ট বা নির্দেশিকা ফাইল পেতে এখানে ক্লিক করুন ↗</span>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-xl bg-purple-200 text-purple-800 text-[10px] font-black font-mono uppercase">
                        Download
                    </span>
                </a>
            </template>

            <!-- Instructions -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                <strong class="text-xs font-black text-slate-900 block flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>কাজের বিস্তারিত নির্দেশিকা:</span>
                </strong>
                <p class="text-xs text-slate-700 whitespace-pre-line leading-relaxed" x-text="activeTask ? activeTask.instructions : ''"></p>
            </div>

            <!-- Target Action Button (If any target link is provided) -->
            <template x-if="activeTask && !activeTask.is_blog_read && activeTask.target_url && activeTask.target_url.length > 5">
                <a :href="activeTask.target_url" target="_blank" 
                   class="w-full py-3 rounded-2xl bg-slate-100 hover:bg-pink-50 hover:text-pink-600 text-slate-800 font-extrabold text-xs text-center flex items-center justify-center gap-2 border border-slate-200 transition-colors">
                    <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>কাজে যাওয়ার লিংক খুলুন (Open Target Link ↗)</span>
                </a>
            </template>

            <!-- Proof Requirement Notice -->
            <div class="p-3 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-start gap-2">
                <span class="text-base shrink-0">📌</span>
                <div>
                    <strong class="font-bold">প্রয়োজনীয় প্রুফ / রিকোয়ারমেন্ট:</strong> 
                    <span x-text="activeTask ? activeTask.proof_required : ''"></span>
                    <template x-if="activeTask && activeTask.deliverable_format">
                        <div class="mt-1 text-[11px] font-mono text-amber-800 font-bold">
                            গ্রহণযোগ্য ফরম্যাট: <span x-text="activeTask.deliverable_format.toUpperCase()"></span> (সর্বোচ্চ <span x-text="activeTask.max_file_size_mb"></span> MB)
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <template x-if="activeTask && activeTask.is_blog_read">
            <div class="space-y-3 rounded-2xl border border-amber-200 bg-amber-50 p-4">
                <div class="space-y-1">
                    <strong class="block text-xs font-black text-amber-950">Verified first-party reading session</strong>
                    <p class="text-xs leading-relaxed text-amber-900">Article এই সাইটেই পড়ুন। Page/tab focus হারালে active timer pause হবে। Browser অন্য app বা tab খোলা সম্পূর্ণভাবে আটকাতে পারে না; activity signal best-effort এবং Admin আপনার উত্তর review করবেন।</p>
                    <p class="text-[11px] font-bold text-amber-900">Minimum active reading time: <span x-text="Math.ceil(activeTask.minimum_reading_seconds / 60)"></span> minute(s), সঙ্গে article-এর 90% scroll progress এবং 3টি উত্তর।</p>
                </div>
                <form method="POST" :action="activeTask.reading_start_url">
                    @csrf
                    <button type="submit" class="w-full rounded-xl bg-amber-700 py-3 text-xs font-black text-white hover:bg-amber-800">Start secure reading session →</button>
                </form>
            </div>
        </template>

        <!-- Submission Form (Direct S3 Cloud Upload) -->
        <template x-if="activeTask && !activeTask.is_blog_read">
            <form :action="activeTask.submit_url" method="POST" enctype="multipart/form-data" class="space-y-4 pt-2 border-t border-slate-100">
                @csrf

                <!-- CASE 1: Creative Deliverables Form (Graphics Design / Video / Motion) -->
                <template x-if="activeTask.is_creative || (activeTask.deliverable_format && activeTask.deliverable_format.length > 0)">
                    <div class="space-y-4">
                        
                        <!-- 1. Visual Preview Upload (Image or Video) -->
                        <div class="space-y-1.5 p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                            <label class="text-xs font-black text-slate-800 flex items-center justify-between">
                                <span>১. ভিজ্যুয়াল প্রিভিউ ফাইল (Preview Image / Video) <span class="text-pink-600">*</span></span>
                                <span class="text-[10px] text-slate-400 font-normal">JPG, PNG, WebP, MP4</span>
                            </label>
                            <input type="file" name="screenshot" accept="image/*,video/mp4,video/webm" 
                                   @change="handlePreviewSelect($event)"
                                   class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs text-slate-600 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-pink-100 file:text-pink-800 hover:file:bg-pink-200">
                            
                            <!-- Image or Video Preview Card -->
                            <template x-if="previewUrl">
                                <div class="mt-2 p-2.5 rounded-xl border border-slate-200 bg-white">
                                    <template x-if="isVideoPreview">
                                        <div class="space-y-1.5">
                                            <video :src="previewUrl" controls class="w-full max-h-48 rounded-lg bg-black object-contain"></video>
                                            <span class="text-[11px] text-emerald-700 font-bold flex items-center gap-1">
                                                <span>🎬 ভিডিও প্রিভিউ সিলেক্ট হয়েছে (Amazon S3-তে আপলোড হবে)</span>
                                            </span>
                                        </div>
                                    </template>
                                    <template x-if="!isVideoPreview">
                                        <div class="flex items-center gap-3">
                                            <img :src="previewUrl" class="w-16 h-16 object-cover rounded-lg border">
                                            <span class="text-xs text-emerald-700 font-bold flex items-center gap-1">
                                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                <span>ইমেজ প্রিভিউ সিলেক্ট হয়েছে (Amazon S3-তে আপলোড হবে)</span>
                                            </span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <!-- 2. Deliverable Source File (ZIP / PSD / AI / SVG / Video) -->
                        <div class="space-y-1.5 p-3.5 rounded-2xl bg-purple-50/50 border border-purple-200/80">
                            <label class="text-xs font-black text-slate-900 flex items-center justify-between">
                                <span>২. মূল প্রজেক্ট সোর্স ফাইল (Raw Project Deliverable / ZIP)</span>
                                <span class="text-[10px] text-purple-700 font-bold font-mono">Max <span x-text="activeTask.max_file_size_mb"></span>MB</span>
                            </label>
                            <input type="file" name="source_file" 
                                   @change="handleSourceSelect($event)"
                                   class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs text-slate-600 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-purple-100 file:text-purple-800 hover:file:bg-purple-200">
                            <p class="text-[10px] text-slate-500">আপনার প্রজেক্টের সকল সোর্স ফাইল একটি `.zip` ফোল্ডারে বা ভেক্টর ফাইল হিসেবে সরাসরি আপলোড করুন।</p>
                            
                            <template x-if="sourceFileName">
                                <div class="mt-2 p-2 rounded-xl bg-purple-100/70 border border-purple-200 text-purple-900 text-xs font-bold flex items-center justify-between">
                                    <div class="flex items-center gap-2 truncate">
                                        <span>📁</span>
                                        <span x-text="sourceFileName" class="truncate font-mono"></span>
                                    </div>
                                    <span x-text="sourceFileSize" class="font-mono text-[10px] px-2 py-0.5 rounded bg-white text-purple-800 shrink-0"></span>
                                </div>
                            </template>
                        </div>

                        <!-- 3. Cloud Link (Figma / Drive URL - Optional) -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-black text-slate-800 flex items-center justify-between">
                                <span>৩. ক্লাউড প্রজেক্ট লিংক (Figma / Google Drive / Live URL)</span>
                                <span class="text-[10px] text-slate-400 font-normal">ঐচ্ছিক</span>
                            </label>
                            <input type="url" name="deliverable_link" placeholder="https://www.figma.com/design/... অথবা ড্রাইভ লিংক"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <!-- 4. Notes / Software Used -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-black text-slate-800 block">৪. কাজের বিবরণ, ফন্ট ও নোট</label>
                            <textarea name="proof_text" rows="2" placeholder="কোন সফটওয়্যার ব্যবহার করেছেন এবং ডিজাইন সংক্রান্ত কোনো বিশেষ নোট..." 
                                      class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none"></textarea>
                        </div>

                    </div>
                </template>

                <!-- CASE 2: Standard Micro-Task Form (Social Actions, Review, Blog) -->
                <template x-if="!activeTask.is_creative && (!activeTask.deliverable_format || activeTask.deliverable_format.length === 0)">
                    <div class="space-y-4">
                        <!-- Proof Text -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-black text-slate-800 block">১. আপনার প্রোফাইল নাম / ইউজারনেম / কাজের বিবরণ</label>
                            <textarea name="proof_text" rows="2" placeholder="আপনার প্রোফাইল নাম বা কমেন্ট বিবরণ লিখুন..." 
                                      class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none"></textarea>
                        </div>

                        <!-- Proof Link (Optional) -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-black text-slate-800 block">২. কাজের লিংক / সোশ্যাল মিডিয়া পোস্ট URL (যদি থাকে)</label>
                            <input type="url" name="proof_link" placeholder="https://..." 
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <!-- Screenshot Upload -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-black text-slate-800 block">৩. প্রুফ স্ক্রিনশট আপলোড (Screenshot Image)</label>
                            <input type="file" name="screenshot" accept="image/*" 
                                   @change="handlePreviewSelect($event)"
                                   class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-pink-100 file:text-pink-800 hover:file:bg-pink-200">
                            
                            <template x-if="previewUrl">
                                <div class="mt-2 p-2.5 rounded-xl border border-slate-200 bg-slate-50 flex items-center gap-3">
                                    <img :src="previewUrl" class="w-14 h-14 object-cover rounded-lg border">
                                    <span class="text-xs text-emerald-700 font-bold flex items-center gap-1">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>স্ক্রিনশট সিলেক্ট হয়েছে</span>
                                    </span>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- Confirmation Checkbox -->
                <div class="flex items-start gap-2 pt-1">
                    <input type="checkbox" id="confirm_rules" required class="mt-0.5 rounded text-pink-600 focus:ring-pink-500">
                    <label for="confirm_rules" class="text-[11px] text-slate-600 select-none">
                        আমি নিশ্চিত করছি যে কাজটি আমি নিজস্ব ক্রিয়েটিভিটি ও নির্দেশিকা মেনে সম্পন্ন করেছি এবং কোনো নকল/ফেক ফাইল দিচ্ছি না।
                    </label>
                </div>

                <!-- Submit Button with Cloudinary Cloud Security Assurance -->
                <div class="space-y-1.5">
                    <button type="submit" class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-xs shadow-lg shadow-pink-500/25 transition-all flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        <span>ডেলিভারেবল ও প্রুফ জমা দিন (Submit to Cloud Review)</span>
                    </button>
                    <p class="text-[10px] text-center text-slate-400 flex items-center justify-center gap-1">
                        <span>☁️</span>
                        <span>Cloudinary হাই-স্পিড ক্লাউড স্টোরেজে ফাইলগুলো সুরক্ষিতভাবে সংরক্ষিত হবে।</span>
                    </p>
                </div>
            </form>
        </template>

    </div>

</div>

</body>
</html>
