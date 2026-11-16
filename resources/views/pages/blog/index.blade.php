@extends('layouts.app')

@section('title', 'ফ্রিল্যান্সিং ব্লগ ও স্কিল গাইডলাইন — Morning-IT')
@section('meta_description', 'অল-ইন-ওয়ান ফ্রিল্যান্সিং কোর্সের লোগো ডিজাইন, ডিজিটাল মার্কেটিং, ভিডিও এডিটিং, UI/UX এবং বায়ার কমিউনিকেশনের প্র্যাকটিক্যাল টিউটোরিয়াল ও গাইড।')

@section('content')
<!-- 1. Hero Banner + Knowledge Search & Filter Hub -->
<section class="relative pt-12 pb-14 md:pt-16 md:pb-16 bg-gradient-to-b from-slate-50 via-white to-slate-50/70 border-b border-slate-200/80 overflow-hidden">
    <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-pink-500/5 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-amber-400/10 blur-3xl pointer-events-none"></div>

    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-5">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-pink-50 border border-pink-200 text-pink-600 text-xs font-black shadow-sm uppercase tracking-wider">
            <svg class="w-3.5 h-3.5 text-pink-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
            <span>ALL-IN-ONE FREELANCING KNOWLEDGE HUB</span>
        </div>

        <h1 class="font-heading font-black text-3xl sm:text-5xl text-slate-950 tracking-tight leading-tight">
            Articles, Tutorials &amp; <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#E11D74] to-[#FFB800]">Career Guides</span>
        </h1>

        <p class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto leading-relaxed">
            মর্নিং-আইটি অল-ইন-ওয়ান কোর্সের কোর স্কিল ট্র্যাকের ওপর অভিজ্ঞ মেন্টরদের রচিত প্র্যাকটিক্যাল গাইড, ক্যারিয়ার রোডম্যাপ ও মার্কেটপ্লেস স্ট্র্যাটেজি।
        </p>

        <!-- Search Form -->
        <form action="{{ route('blog.index') }}" method="GET" class="max-w-2xl mx-auto pt-2">
            @if(!empty($selectedCategory) && $selectedCategory !== 'all')
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
            @endif
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 p-2 rounded-2xl bg-white border-2 border-slate-200/90 shadow-lg shadow-slate-200/40 focus-within:border-[#E11D74] transition-colors">
                <div class="flex items-center gap-2.5 flex-1 px-3">
                    <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text"
                           name="search"
                           value="{{ $search ?? '' }}"
                           placeholder="যেমন: লোগো ডিজাইন, মার্কেটপ্লেস, ওয়েব ডেভেলপমেন্ট, গাইড..."
                           class="w-full py-2 text-sm text-slate-800 placeholder-slate-400 bg-transparent focus:outline-none">
                </div>
                <div class="flex items-center gap-2">
                    @if(!empty($search))
                        <a href="{{ route('blog.index', !empty($selectedCategory) && $selectedCategory !== 'all' ? ['category' => $selectedCategory] : []) }}"
                           class="px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors whitespace-nowrap">
                            ক্লিয়ার
                        </a>
                    @endif
                    <button type="submit"
                            class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#E11D74] hover:bg-pink-700 text-white text-xs font-black tracking-wide shadow-md shadow-pink-500/20 transition-all cursor-pointer whitespace-nowrap">
                        গাইড খুঁজুন
                    </button>
                </div>
            </div>
        </form>

        <!-- Filter Category Pills -->
        @if(isset($categories) && count($categories) > 0)
        <div class="flex flex-wrap items-center justify-center gap-2 pt-2">
            <a href="{{ route('blog.index', !empty($search) ? ['search' => $search] : []) }}"
               class="px-4 py-2 rounded-full text-xs font-bold transition-all inline-flex items-center gap-1.5 {{ empty($selectedCategory) || $selectedCategory === 'all' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
                <span>সকল আর্টিকেল (All)</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ empty($selectedCategory) || $selectedCategory === 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ isset($allPublished) ? $allPublished->count() : count($articles) }}</span>
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('blog.index', array_filter(['category' => $cat, 'search' => $search ?? null])) }}"
               class="px-4 py-2 rounded-full text-xs font-bold transition-all inline-flex items-center gap-1.5 {{ ($selectedCategory ?? '') === $cat ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
                <span>{{ $cat }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ ($selectedCategory ?? '') === $cat ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $categoryCounts[$cat] ?? 0 }}</span>
            </a>
            @endforeach
        </div>
        @endif

        <!-- Quick Knowledge Hub Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 max-w-4xl mx-auto pt-4">
            <div class="rounded-2xl bg-white border border-slate-200/80 px-4 py-3 shadow-sm">
                <div class="font-heading font-black text-lg text-slate-900">{{ isset($allPublished) ? $allPublished->count() : count($articles) }}+</div>
                <div class="text-[11px] font-bold text-slate-500">ইন-ডেপথ গাইড ও টিউটোরিয়াল</div>
            </div>
            <div class="rounded-2xl bg-white border border-slate-200/80 px-4 py-3 shadow-sm">
                <div class="font-heading font-black text-lg text-[#E11D74]">৪টি</div>
                <div class="text-[11px] font-bold text-slate-500">সাজানো ক্যারিয়ার রোডম্যাপ</div>
            </div>
            <div class="rounded-2xl bg-white border border-slate-200/80 px-4 py-3 shadow-sm">
                <div class="font-heading font-black text-lg text-slate-900">৬+</div>
                <div class="text-[11px] font-bold text-slate-500">প্র্যাকটিক্যাল মার্কেটপ্লেস চেকলিস্ট</div>
            </div>
            <div class="rounded-2xl bg-white border border-slate-200/80 px-4 py-3 shadow-sm">
                <div class="font-heading font-black text-lg text-emerald-600">ফ্রি</div>
                <div class="text-[11px] font-bold text-slate-500">মেন্টর গাইডলাইন ও সেমিনার অ্যাক্সেস</div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Editor's Pick / Featured Article Spotlight -->
@if(isset($featuredArticle) && $featuredArticle)
@php
    $featImg = isset($featuredArticle->thumbnail_url)
        ? $featuredArticle->thumbnail_url
        : (str_starts_with($featuredArticle->thumbnail ?? '', 'http') ? $featuredArticle->thumbnail : asset(ltrim($featuredArticle->thumbnail ?? 'images/blogs/blog-graphic-design.jpg', '/')));
@endphp
<section class="pt-12 md:pt-16 pb-4 bg-white">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl bg-slate-950 text-white overflow-hidden border border-slate-800 shadow-2xl grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-6 relative aspect-[16/10] lg:aspect-auto min-h-[260px] bg-slate-900 overflow-hidden">
                <img src="{{ $featImg }}" alt="{{ $featuredArticle->title }}" class="w-full h-full object-cover opacity-95">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent lg:bg-gradient-to-r lg:from-transparent lg:to-slate-950/80"></div>
                <div class="absolute top-4 left-4 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#E11D74] text-white text-[11px] font-black uppercase tracking-wider shadow-lg">
                    <span>★</span>
                    <span>এডিটরের নির্বাচিত গাইড (Featured)</span>
                </div>
            </div>
            <div class="lg:col-span-6 p-7 sm:p-10 flex flex-col justify-center space-y-4">
                <div class="flex flex-wrap items-center gap-3 text-xs font-bold text-pink-400">
                    <span class="px-3 py-1 rounded-full bg-pink-500/15 border border-pink-500/30">{{ $featuredArticle->category ?? 'Career Guide' }}</span>
                    <span class="text-slate-400 font-mono">{{ $featuredArticle->read_time ?? '১০ মিনিট পাঠ' }}</span>
                    <span class="text-slate-400">• {{ $featuredArticle->author ?? 'Morning-IT Faculty' }}</span>
                </div>

                <h2 class="font-heading font-black text-2xl sm:text-3xl text-white leading-snug">
                    <a href="{{ route('blog.show', $featuredArticle->slug) }}" class="hover:text-pink-400 transition-colors">
                        {{ $featuredArticle->title }}
                    </a>
                </h2>

                <p class="text-sm text-slate-300 leading-relaxed line-clamp-3">
                    {{ $featuredArticle->excerpt ?? Str::limit(strip_tags($featuredArticle->content ?? ''), 175) }}
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <a href="{{ route('blog.show', $featuredArticle->slug) }}"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-[#E11D74] to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white text-xs font-black shadow-lg shadow-pink-600/30 transition-all">
                        <span>এখনই সম্পূর্ণ গাইড পড়ুন</span>
                        <span>→</span>
                    </a>
                    <a href="#career-roadmaps"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 text-slate-200 text-xs font-bold transition-all">
                        <span>স্কিল রোডম্যাপ দেখুন</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- 3. Articles Grid -->
<section id="articles-grid" class="py-12 md:py-16 bg-white">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <p class="text-xs font-black uppercase tracking-widest text-[#E11D74] mb-1">PRACTICAL KNOWLEDGE LIBRARY</p>
                <h2 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">
                    @if(!empty($search))
                        "{{ $search }}" অনুসন্ধানের ফলাফল
                    @elseif(!empty($selectedCategory) && $selectedCategory !== 'all')
                        {{ $selectedCategory }} — স্পেশাল আর্টিকেল সমূহ
                    @else
                        সকল প্র্যাকটিক্যাল আর্টিকেল ও টিউটোরিয়াল
                    @endif
                </h2>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-3.5 py-1.5 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                    মোট {{ count($articles) }}টি আর্টিকেল
                </span>
                @if(!empty($search) || (!empty($selectedCategory) && $selectedCategory !== 'all'))
                    <a href="{{ route('blog.index') }}" class="text-xs font-black text-[#E11D74] hover:underline">
                        সব ফিল্টার রিসেট করুন →
                    </a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($articles as $post)
            @php 
                $p = is_array($post) ? (object)$post : $post; 
                $imgUrl = isset($p->thumbnail_url)
                    ? $p->thumbnail_url
                    : (str_starts_with($p->thumbnail ?? '', 'http') ? $p->thumbnail : asset(ltrim($p->thumbnail ?? 'images/blogs/blog-graphic-design.jpg', '/')));
            @endphp
            <div class="bg-white rounded-3xl border-2 border-slate-200/90 overflow-hidden shadow-sm hover:shadow-2xl hover:border-pink-400 transition-all flex flex-col justify-between group">
                <div>
                    <!-- Thumbnail (4:3 Uncropped Aspect Ratio) -->
                    <a href="{{ route('blog.show', $p->slug) }}" class="block relative aspect-[4/3] bg-slate-950 overflow-hidden">
                        <img src="{{ $imgUrl }}" alt="{{ $p->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-4 right-4 bg-black/75 backdrop-blur-sm text-white text-[10px] font-bold px-3 py-1 rounded-full border border-white/20 uppercase tracking-wider">
                            {{ $p->category ?? 'Career' }}
                        </div>
                    </a>

                    <!-- Body -->
                    <div class="p-6 space-y-3">
                        <div class="flex items-center justify-between text-xs text-slate-400">
                            <span>{{ $p->author ?? 'Morning-IT Faculty' }}</span>
                            <span class="font-medium font-mono">{{ $p->read_time ?? '১০ মিনিট পাঠ' }}</span>
                        </div>

                        <h3 class="font-heading font-extrabold text-lg sm:text-xl text-slate-950 group-hover:text-pink-600 transition-colors leading-snug">
                            <a href="{{ route('blog.show', $p->slug) }}">
                                {{ $p->title }}
                            </a>
                        </h3>

                        <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                            {{ $p->excerpt ?? Str::limit(strip_tags($p->content ?? ''), 120) }}
                        </p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="p-6 pt-0 border-t border-slate-100 mt-2 flex items-center justify-between text-xs">
                    <span class="text-slate-400 font-mono">{{ $p->published_at ? \Carbon\Carbon::parse($p->published_at)->format('M d, Y') : ($p->created_at ? \Carbon\Carbon::parse($p->created_at)->format('M d, Y') : date('M d, Y')) }}</span>
                    <a href="{{ route('blog.show', $p->slug) }}" class="font-black text-pink-600 hover:text-pink-800 flex items-center gap-1">
                        <span>সম্পূর্ণ পড়ুন</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full py-16 text-center space-y-4 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200 px-6">
                <div class="w-12 h-12 rounded-2xl bg-pink-100 text-pink-600 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h4 class="font-heading font-black text-base text-slate-800">কোনো ব্লগ আর্টিকেল পাওয়া যায়নি</h4>
                <p class="text-xs text-slate-500 max-w-md mx-auto">আপনার সার্চ বা ক্যাটাগরি ফিল্টার অনুযায়ী কোনো আর্টিকেল খুঁজে পাওয়া যায়নি। সব আর্টিকেল দেখতে ফিল্টার রিসেট করুন।</p>
                <div>
                    <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#E11D74] text-white text-xs font-black hover:bg-pink-700 transition-colors">
                        <span>সকল আর্টিকেল দেখুন</span>
                    </a>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- 4. Career Learning Tracks & Skill Roadmaps Section -->
<section id="career-roadmaps" class="py-14 md:py-20 bg-slate-50 border-y border-slate-200/80">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12 space-y-2.5">
            <span class="inline-block px-3.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-black uppercase tracking-wider">
                STEP-BY-STEP CAREER ROADMAPS
            </span>
            <h2 class="font-heading font-black text-2xl sm:text-4xl text-slate-950">
                ক্রিয়েটিভ ক্যারিয়ার রোডম্যাপ ও লার্নিং ট্র্যাক
            </h2>
            <p class="text-sm text-slate-600 leading-relaxed">
                শূন্য থেকে প্রফেশনাল ফ্রিল্যান্সিং মার্কেটপ্লেস কিংবা লোকাল এজেন্সিতে জব পাওয়ার জন্য কোন স্কিলের পর কোন ধাপ শিখবেন — মেন্টরদের সাজানো গাইডলাইন।
            </p>
        </div>

        @php
            $roadmaps = [
                [
                    'badge' => 'Track 01',
                    'accent' => 'from-pink-500 to-rose-600',
                    'title' => 'Graphic & Brand Identity Design',
                    'subtitle' => 'ভিজ্যুয়াল কমিউনিকেশন ও গ্লোবাল ব্র্যান্ডিং',
                    'steps' => [
                        'কালার থিওরি, টাইপোগ্রাফি ও ভেক্টর গ্রিড বেসিক',
                        'মিনিমালিস্ট লোগো কনসেপ্ট ও Brand Guidelines তৈরি',
                        'সোশ্যাল মিডিয়া পোস্ট, প্যাকেজিং ও Behance পোর্টফোলিও',
                    ],
                    'cta' => 'লোগো ও গ্রাফিক ট্র্যাক দেখুন',
                    'route' => route('courses.index'),
                ],
                [
                    'badge' => 'Track 02',
                    'accent' => 'from-amber-500 to-orange-600',
                    'title' => 'Digital Marketing & Performance Ads',
                    'subtitle' => 'মেটা অ্যাডস, SEO ও কনভার্সন ফানেল',
                    'steps' => [
                        'অডিয়েন্স রিসার্চ ও বিজনেস পিক্সেল/CAPI ট্র্যাকিং সেটআপ',
                        'Meta & Google Search অ্যাড ক্যাম্পেইন অপটিমাইজেশন',
                        'রিপোর্টিং অ্যানালিটিক্স ও মাসিক ক্লায়েন্ট রিটেনশন মডেল',
                    ],
                    'cta' => 'মার্কেটিং গাইডলাইন দেখুন',
                    'route' => route('courses.index'),
                ],
                [
                    'badge' => 'Track 03',
                    'accent' => 'from-indigo-500 to-blue-600',
                    'title' => 'Web Design, UI/UX & Full-Stack',
                    'subtitle' => 'মডার্ন ল্যান্ডিং পেজ থেকে রেসপনসিভ ওয়েব অ্যাপ',
                    'steps' => [
                        'Figma দিয়ে ইউজার ফ্লো ও হাই-কনভার্টিং UI ডিজাইন',
                        'HTML5, Tailwind CSS ও JavaScript ইন্টারেক্টিভিটি',
                        'লাইভ সার্ভার ডিপ্লয়মেন্ট, স্পিড অপটিমাইজেশন ও SEO',
                    ],
                    'cta' => 'ওয়েব ক্যারিয়ার ট্র্যাক দেখুন',
                    'route' => route('courses.index'),
                ],
                [
                    'badge' => 'Track 04',
                    'accent' => 'from-emerald-500 to-teal-600',
                    'title' => 'Motion Video Editing & AI Workflow',
                    'subtitle' => 'কর্পোরেট রিলস, ইউটিউব স্টোরিটেলিং ও অটোমেশন',
                    'steps' => [
                        'স্টোরিটেলিং পেসিং, সাউন্ড ডিজাইন ও কালার গ্রেডিং',
                        'কাইনেটিক টাইপোগ্রাফি ও ব্র্যান্ডেড মোশন অ্যানিমেশন',
                        'AI ভয়েস/ভিজ্যুয়াল টুলস দিয়ে প্রোডাকশন স্পিড ৩ গুণ বৃদ্ধি',
                    ],
                    'cta' => 'ফ্রি সেমিনারে যোগ দিন',
                    'route' => route('seminars.index'),
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($roadmaps as $track)
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-sm hover:shadow-xl hover:border-pink-300 transition-all flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full bg-gradient-to-r {{ $track['accent'] }} text-white text-[10px] font-black uppercase tracking-wider">
                            {{ $track['badge'] }}
                        </span>
                        <span class="text-[11px] font-bold text-slate-400">৩টি ধাপ</span>
                    </div>

                    <div>
                        <h3 class="font-heading font-black text-lg text-slate-950 leading-snug">{{ $track['title'] }}</h3>
                        <p class="text-xs font-semibold text-slate-500 mt-1">{{ $track['subtitle'] }}</p>
                    </div>

                    <ul class="space-y-2.5 pt-2 border-t border-slate-100">
                        @foreach($track['steps'] as $idx => $step)
                        <li class="flex items-start gap-2.5 text-xs text-slate-700 leading-relaxed">
                            <span class="w-5 h-5 rounded-full bg-pink-50 border border-pink-200 text-[#E11D74] font-black text-[10px] flex items-center justify-center shrink-0 mt-0.5">{{ $idx + 1 }}</span>
                            <span>{{ $step }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="pt-5 mt-5 border-t border-slate-100">
                    <a href="{{ $track['route'] }}" class="inline-flex items-center gap-1.5 text-xs font-black text-[#E11D74] hover:text-pink-700 transition-colors">
                        <span>{{ $track['cta'] }}</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 5. Freelancer Quick Tips & Marketplace Success Checklist -->
<section class="py-14 md:py-20 bg-white">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-10">
            <div class="space-y-2">
                <span class="inline-block px-3.5 py-1 rounded-full bg-pink-50 border border-pink-200 text-[#E11D74] text-[11px] font-black uppercase tracking-wider">
                    MENTOR PLAYBOOK &amp; CHECKLIST
                </span>
                <h2 class="font-heading font-black text-2xl sm:text-4xl text-slate-950">
                    ফ্রিল্যান্সিং ও মার্কেটপ্লেস সাকসেস চেকলিস্ট
                </h2>
            </div>
            <p class="text-sm text-slate-600 max-w-xl">
                কাজ শেখার পর ক্লায়েন্ট পাওয়া এবং প্রজেক্ট সফলভাবে ডেলিভারি দেওয়ার জন্য প্রতিটি ফ্রিল্যান্সারের জানা জরুরি ৪টি প্র্যাকটিক্যাল স্ট্যান্ডার্ড।
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="rounded-3xl bg-slate-50 border border-slate-200/80 p-6 space-y-3">
                <div class="w-11 h-11 rounded-2xl bg-pink-100 text-[#E11D74] flex items-center justify-center font-black text-base">০১</div>
                <h3 class="font-heading font-black text-base text-slate-950">টার্গেটেড পোর্টফোলিও কেস স্টাডি</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    শুধু ছবি বা স্ক্রিনশট আপলোড না করে প্রতিটি প্রজেক্টের প্রবলেম, ডিজাইন স্ট্র্যাটেজি এবং রেজাল্ট ২-৩ লাইনে তুলে ধরুন। এতে আন্তর্জাতিক বায়ারদের আস্থা ২ গুণ বাড়ে।
                </p>
            </div>

            <div class="rounded-3xl bg-slate-50 border border-slate-200/80 p-6 space-y-3">
                <div class="w-11 h-11 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center font-black text-base">০২</div>
                <h3 class="font-heading font-black text-base text-slate-950">বায়ার কমিউনিকেশন ও রিকোয়ারমেন্ট ব্রিফ</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    কাজ শুরুর আগে ক্লায়েন্টের টার্গেট অডিয়েন্স, ব্র্যান্ড কালার, ডেডলাইন ও এক্সপেক্টেড ফরম্যাট লিখিতভাবে নিশ্চিত করে নিন—এতে অপ্রয়োজনীয় রিভিশন কমে যায়।
                </p>
            </div>

            <div class="rounded-3xl bg-slate-50 border border-slate-200/80 p-6 space-y-3">
                <div class="w-11 h-11 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-black text-base">০৩</div>
                <h3 class="font-heading font-black text-base text-slate-950">প্রফেশনাল প্রেজেন্টেশন ও ডেলিভারি</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    সোর্স ফাইল, ক্লিন মকআপ প্রিভিউ এবং সংক্ষিপ্ত ওয়াকথ্রু নোটসহ ডেলিভারি দিলে ৫-স্টার রিভিউ ও লং-টার্ম রিটেনার অফার পাওয়ার সম্ভাবনা অনেক বেড়ে যায়।
                </p>
            </div>

            <div class="rounded-3xl bg-slate-50 border border-slate-200/80 p-6 space-y-3">
                <div class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-black text-base">০৪</div>
                <h3 class="font-heading font-black text-base text-slate-950">এজেন্সি ও গ্লোবাল মার্কেটপ্লেস ডাইভার্সিটি</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    একটি প্ল্যাটফর্মের ওপর নির্ভর না করে আন্তর্জাতিক ফ্রিল্যান্সিং মার্কেটপ্লেস, লিংকডইন আউটরিচ এবং লোকাল ডিজিটাল এজেন্সির সাথে সমান্তরাল নেটওয়ার্ক তৈরি করুন।
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 6. Free Seminar & Weekly Newsletter CTA -->
<section class="pb-16 md:pb-24 bg-white">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-[32px] bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 text-white p-8 sm:p-12 border border-slate-800 shadow-2xl grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-6 space-y-4">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-pink-500/15 border border-pink-500/30 text-pink-300 text-[11px] font-black uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-pink-400 animate-pulse"></span>
                    WEEKLY MENTOR BRIEFING &amp; LIVE SEMINAR
                </span>
                <h2 class="font-heading font-black text-2xl sm:text-4xl leading-tight">
                    নতুন স্কিল গাইড ও ফ্রি সেমিনারের আপডেট সরাসরি ইনবক্সে পান
                </h2>
                <p class="text-sm text-slate-300 leading-relaxed">
                    প্রতি সপ্তাহে নতুন ফ্রিল্যান্সিং কেস স্টাডি, লাইভ সেমিনারের সিডিউল ও ক্যারিয়ার রোডম্যাপ আপডেট পেতে সাবস্ক্রাইব করুন অথবা সরাসরি আমাদের লাইভ সেমিনারে অংশ নিন।
                </p>
                <div class="pt-1 flex flex-wrap items-center gap-3">
                    <a href="{{ route('seminars.index') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white text-slate-950 text-xs font-black hover:bg-pink-50 transition-colors">
                        <span>ফ্রি লাইভ সেমিনার দেখুন</span>
                        <span>→</span>
                    </a>
                    <a href="{{ route('courses.index') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white/10 border border-white/15 text-white text-xs font-bold hover:bg-white/15 transition-colors">
                        <span>কোর্স ক্যাটালগ</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="bg-white/5 border border-white/10 rounded-3xl p-6 sm:p-8 backdrop-blur-sm">
                    <h3 class="font-heading font-black text-lg text-white mb-1">নিউজলেটারে যুক্ত হোন</h3>
                    <p class="text-xs text-slate-300 mb-4">স্প্যাম-মুক্ত, শুধুই কাজের টিউটোরিয়াল ও লাইভ সেশনের লিংক।</p>

                    <form id="blogNewsletterForm" action="{{ route('newsletter.subscribe') }}" method="POST" class="space-y-3">
                        @csrf
                        <div class="flex flex-col sm:flex-row gap-2.5">
                            <input type="email"
                                   name="email"
                                   required
                                   placeholder="আপনার ইমেইল লিখুন (e.g. name@gmail.com)"
                                   class="flex-1 px-4 py-3 rounded-xl bg-slate-900/90 border border-slate-700 text-white placeholder-slate-400 text-sm focus:outline-none focus:border-[#E11D74]">
                            <button type="submit"
                                    id="blogNewsletterSubmitBtn"
                                    class="px-6 py-3 rounded-xl bg-gradient-to-r from-[#E11D74] to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white text-xs font-black tracking-wide shadow-lg shadow-pink-600/25 transition-all cursor-pointer whitespace-nowrap">
                                সাবস্ক্রাইব করুন
                            </button>
                        </div>
                        <p id="blogNewsletterFeedback" class="hidden text-xs font-bold pt-1"></p>
                        @if(session('success'))
                            <p class="text-xs font-bold text-emerald-400 pt-1">{{ session('success') }}</p>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const form = document.getElementById('blogNewsletterForm');
        if (!form) return;
        const feedback = document.getElementById('blogNewsletterFeedback');
        const submitBtn = document.getElementById('blogNewsletterSubmitBtn');

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.dataset.origText = submitBtn.textContent;
                submitBtn.textContent = 'সাবস্ক্রাইব হচ্ছে...';
            }
            if (feedback) {
                feedback.classList.add('hidden');
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new FormData(form),
                });
                const data = await response.json();
                if (feedback) {
                    feedback.classList.remove('hidden', 'text-rose-400', 'text-emerald-400');
                    if (response.ok && data.success) {
                        feedback.classList.add('text-emerald-400');
                        feedback.textContent = data.message || 'সফলভাবে সাবস্ক্রাইব সম্পন্ন হয়েছে!';
                        form.reset();
                    } else {
                        feedback.classList.add('text-rose-400');
                        feedback.textContent = data.message || 'দয়া করে সঠিক ইমেইল ঠিকানা দিন।';
                    }
                }
            } catch (err) {
                if (feedback) {
                    feedback.classList.remove('hidden', 'text-emerald-400');
                    feedback.classList.add('text-rose-400');
                    feedback.textContent = 'নেটওয়ার্ক সমস্যা হয়েছে, অনুগ্রহ করে আবার চেষ্টা করুন।';
                }
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = submitBtn.dataset.origText || 'সাবস্ক্রাইব করুন';
                }
            }
        });
    })();
</script>
@endpush
