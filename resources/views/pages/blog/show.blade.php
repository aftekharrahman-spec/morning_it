@extends('layouts.app')

@php 
    $p = is_array($article) ? (object)$article : $article;
    $imgUrl = isset($p->thumbnail_url) 
        ? $p->thumbnail_url 
        : (str_starts_with($p->thumbnail ?? '', 'http') ? $p->thumbnail : asset(ltrim($p->thumbnail ?? 'images/blogs/blog-graphic-design.jpg', '/')));
    $relatedPosts = isset($related) ? collect($related) : collect();
    $allCategories = isset($categories) && count($categories) > 0 
        ? $categories 
        : collect(['গ্রাফিক ও UI ডিজাইন', 'ডিজিটাল মার্কেটিং', 'ওয়েব ডিজাইন ও ডেভেলপমেন্ট']);
    $switchablePosts = isset($allPosts) && count($allPosts) > 0 ? collect($allPosts) : $relatedPosts;
@endphp

@section('title', ($p->title ?? 'Blog Article') . ' — Morning-IT')
@section('meta_description', $p->excerpt ?? 'মর্নিং-আইটি অল-ইন-ওয়ান ফ্রিল্যান্সিং কোর্সের স্কিল গাইডলাইন ও প্র্যাকটিক্যাল টিউটোরিয়াল।')

@section('content')
<div class="space-y-12 pb-24 bg-[#FAFAFC]">

    <!-- 1. Article Header Banner & Quick Category/Blog Switcher -->
    <section class="relative pt-10 pb-12 bg-white border-b border-slate-200/80 shadow-[0_1px_3px_rgba(0,0,0,0.02)]">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- Top Navigation & Category Filter Pills -->
            <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-xs sm:text-sm font-extrabold text-slate-600 hover:text-[#E11D74] transition-colors group">
                    <span class="w-7 h-7 rounded-full bg-slate-100 group-hover:bg-pink-50 flex items-center justify-center transition-colors">←</span>
                    <span>সকল ব্লগ আর্টিকেলে ফিরে যান</span>
                </a>

                <!-- Category Switcher Pills -->
                <div class="flex flex-wrap items-center gap-2" aria-label="Blog Categories">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mr-1 hidden sm:inline">ক্যাটাগরি:</span>
                    <a href="{{ route('blog.index') }}" 
                       class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-all bg-slate-100 text-slate-700 hover:bg-pink-50 hover:text-[#E11D74]">
                        সকল ব্লগ
                    </a>
                    @foreach($allCategories as $cat)
                    <a href="{{ route('blog.index', ['category' => $cat]) }}" 
                       class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-all {{ ($p->category ?? '') === $cat ? 'bg-[#E11D74] text-white shadow-sm shadow-pink-500/25' : 'bg-slate-100 text-slate-700 hover:bg-pink-50 hover:text-[#E11D74]' }}">
                        {{ $cat }}
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Article Meta Info & Title -->
            <div class="max-w-4xl space-y-4">
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('blog.index', ['category' => $p->category ?? '']) }}" class="px-3.5 py-1 rounded-full text-[11px] font-black uppercase bg-pink-100 text-pink-700 hover:bg-pink-200 transition-colors">
                        {{ $p->category ?? 'Career' }}
                    </a>
                    <span class="text-xs text-slate-400 font-mono">{{ $p->published_at ? \Carbon\Carbon::parse($p->published_at)->format('M d, Y') : ($p->created_at ? \Carbon\Carbon::parse($p->created_at)->format('M d, Y') : date('M d, Y')) }}</span>
                    <span class="text-xs text-slate-300">•</span>
                    <span class="text-xs text-slate-500 font-semibold">{{ $p->read_time ?? '১০ মিনিট পাঠ' }}</span>
                    <span class="text-xs text-slate-300">•</span>
                    <span class="text-xs text-pink-600 font-bold">লেখক: {{ $p->author ?? 'Morning IT Marketing Team' }}</span>
                </div>

                <h1 class="font-heading font-black text-2xl sm:text-4xl lg:text-[40px] text-slate-950 leading-[1.22] tracking-tight">
                    {{ $p->title }}
                </h1>

                @if(!empty($p->excerpt))
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed font-medium">
                    {{ $p->excerpt }}
                </p>
                @endif
            </div>

            <!-- Quick Article Switcher Bar (Switch directly between blogs) -->
            @if($switchablePosts->count() > 1)
            <div class="pt-3 border-t border-slate-100">
                <div class="flex items-center gap-2 overflow-x-auto pb-1 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider shrink-0">অন্যান্য ব্লগে সুইচ করুন:</span>
                    @foreach($switchablePosts as $item)
                    @php $isCurrent = ($item->slug ?? '') === ($p->slug ?? ''); @endphp
                    <a href="{{ route('blog.show', $item->slug) }}" 
                       class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold shrink-0 border transition-all {{ $isCurrent ? 'bg-slate-900 text-white border-slate-900 shadow-xs' : 'bg-slate-50 text-slate-700 border-slate-200/80 hover:border-pink-300 hover:bg-pink-50/50 hover:text-[#E11D74]' }}">
                        <span class="w-2 h-2 rounded-full {{ $isCurrent ? 'bg-[#E11D74]' : 'bg-slate-300' }}"></span>
                        <span class="max-w-[220px] truncate">{{ $item->category ?: $item->title }}</span>
                        @if($isCurrent)
                        <span class="text-[9px] px-1.5 py-0.5 rounded bg-white/15 text-pink-300 uppercase">পড়ছেন</span>
                        @endif
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </section>

    <!-- 2. Main Article Body + Sidebar Switcher -->
    <section class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            
            <!-- Left Column: Featured Uncropped Image & Article Content (8 Cols) -->
            <div class="lg:col-span-8 space-y-8">
                
                @if(!empty($imgUrl))
                <!-- Clean Minimalist 4:3 Uncropped Frame -->
                <div class="rounded-3xl overflow-hidden shadow-lg border border-slate-200/90 bg-[#0A1128]">
                    <img src="{{ $imgUrl }}" alt="{{ $p->title }}" class="w-full h-auto aspect-[4/3] object-cover block">
                </div>
                @endif

                <!-- Article Rich Content Box -->
                <article class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-xs space-y-6 text-slate-800 leading-relaxed text-sm sm:text-base prose prose-slate max-w-none prose-headings:font-heading prose-headings:font-extrabold prose-headings:text-slate-950 prose-a:text-[#E11D74] prose-a:font-bold">
                    @if(strip_tags($p->content ?? '') !== ($p->content ?? ''))
                        {!! $p->content !!}
                    @else
                        {!! nl2br(e($p->content ?? '')) !!}
                    @endif
                </article>

                <!-- Bottom Category & See More Bar -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-bold text-slate-500">ক্যাটাগরি:</span>
                        <a href="{{ route('blog.index', ['category' => $p->category ?? '']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-pink-50 text-[#E11D74] border border-pink-200 hover:bg-[#E11D74] hover:text-white transition-colors">
                            {{ $p->category ?? 'ফ্রিল্যান্সিং ও আইটি' }}
                        </a>
                    </div>
                    <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-slate-900 hover:bg-[#E11D74] text-white text-xs font-extrabold transition-colors shadow-xs">
                        <span>সকল ব্লগ দেখুন (See More)</span>
                        <span>→</span>
                    </a>
                </div>

                <!-- Call to Action Card -->
                <div class="p-7 sm:p-8 rounded-3xl bg-gradient-to-r from-slate-950 via-slate-900 to-[#0A1128] text-white space-y-4 shadow-xl border border-white/10 text-center sm:text-left sm:flex sm:items-center sm:justify-between sm:space-y-0 gap-6">
                    <div class="space-y-1.5 max-w-xl">
                        <span class="text-[11px] font-bold text-pink-400 uppercase tracking-wider">MORNING-IT SERVICES & MASTERCOURSE</span>
                        <h3 class="font-heading font-black text-xl sm:text-2xl text-white">
                            ব্যবসার জন্য প্রিমিয়াম সার্ভিস বা প্র্যাকটিক্যাল ট্রেনিং খুঁজছেন?
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-300">
                            মর্নিং-আইটি এজেন্সি টিম অথবা আমাদের চাঁপাইনবাবগঞ্জ ল্যাব ও অনলাইন মাস্টারকোর্সে আজই যুক্ত হন।
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center justify-center sm:justify-end gap-3 shrink-0">
                        <a href="{{ route('services') }}" class="px-6 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs transition-all">
                            এজেন্সি সার্ভিস →
                        </a>
                        <a href="{{ route('training') }}" class="px-6 py-3.5 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-xs shadow-lg shadow-pink-500/25 transition-all">
                            ট্রেনিং বিস্তারিত →
                        </a>
                    </div>
                </div>

            </div>

            <!-- Right Column: Sticky Sidebar for Related Blogs & Category Navigation (4 Cols) -->
            <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
                
                <!-- Related / Other Blogs Widget -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3.5">
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-wider text-[#E11D74]">Explore More</span>
                            <h3 class="font-heading font-extrabold text-lg text-slate-950">অন্যান্য ব্লগ আর্টিকেল</h3>
                        </div>
                        <a href="{{ route('blog.index') }}" class="text-xs font-extrabold text-[#E11D74] hover:underline">
                            সব দেখুন →
                        </a>
                    </div>

                    <div class="space-y-4">
                        @forelse($relatedPosts as $rel)
                        @php
                            $r = is_array($rel) ? (object)$rel : $rel;
                            $rImg = isset($r->thumbnail_url)
                                ? $r->thumbnail_url
                                : (str_starts_with($r->thumbnail ?? '', 'http') ? $r->thumbnail : asset(ltrim($r->thumbnail ?? 'images/blogs/blog-graphic-design.jpg', '/')));
                        @endphp
                        <a href="{{ route('blog.show', $r->slug) }}" class="group block rounded-2xl border border-slate-200/80 hover:border-pink-400 bg-slate-50/60 hover:bg-white p-3 transition-all hover:shadow-md">
                            <div class="aspect-[4/3] rounded-xl overflow-hidden bg-slate-950 mb-3">
                                <img src="{{ $rImg }}" alt="{{ $r->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="space-y-1.5 px-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-pink-100 text-pink-700">
                                        {{ $r->category ?? 'Blog' }}
                                    </span>
                                    <span class="text-[11px] text-slate-400 font-mono">{{ $r->read_time ?? '১০ মিনিট পাঠ' }}</span>
                                </div>
                                <h4 class="font-heading font-extrabold text-sm text-slate-900 group-hover:text-[#E11D74] transition-colors line-clamp-2 leading-snug">
                                    {{ $r->title }}
                                </h4>
                                <span class="inline-flex items-center gap-1 text-xs font-black text-[#E11D74] pt-1">
                                    <span>ব্লগটি পড়ুন</span>
                                    <span class="group-hover:translate-x-1 transition-transform">→</span>
                                </span>
                            </div>
                        </a>
                        @empty
                        <p class="text-xs text-slate-500 text-center py-4">আরও নতুন ব্লগ শীঘ্রই যুক্ত হচ্ছে।</p>
                        @endforelse
                    </div>

                    <a href="{{ route('blog.index') }}" class="w-full py-3 rounded-xl bg-slate-900 hover:bg-[#E11D74] text-white font-extrabold text-xs transition-colors flex items-center justify-center gap-1.5">
                        <span>সকল ব্লগ দেখুন (See More)</span>
                        <span>→</span>
                    </a>
                </div>

                <!-- Browse by Category Widget -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                    <h3 class="font-heading font-extrabold text-base text-slate-950 border-b border-slate-100 pb-3">
                        ক্যাটাগরি অনুযায়ী ব্লগ দেখুন
                    </h3>
                    <div class="flex flex-col gap-2">
                        <a href="{{ route('blog.index') }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-50 hover:bg-pink-50 text-slate-700 hover:text-[#E11D74] transition-colors">
                            <span>✨ সকল ক্যাটাগরি (All Blogs)</span>
                            <span>→</span>
                        </a>
                        @foreach($allCategories as $cat)
                        <a href="{{ route('blog.index', ['category' => $cat]) }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-xs font-bold transition-colors {{ ($p->category ?? '') === $cat ? 'bg-pink-50 text-[#E11D74] border border-pink-200' : 'bg-slate-50 hover:bg-pink-50 text-slate-700 hover:text-[#E11D74]' }}">
                            <span>{{ $cat }}</span>
                            <span>→</span>
                        </a>
                        @endforeach
                    </div>
                </div>

            </aside>

        </div>
    </section>

    <!-- 3. Bottom "See More / Related Blogs" Showcase Grid -->
    @if($relatedPosts->count() > 0)
    <section class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 pt-6" x-data="{ selectedCat: 'all' }">
        <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-xs space-y-8">
            
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-100 pb-6">
                <div class="space-y-1.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-pink-50 text-[#E11D74] text-[11px] font-black uppercase tracking-wider">
                        আরও পড়ুন • Related Blogs
                    </span>
                    <h2 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">
                        আমাদের অন্যান্য ব্লগ ও ক্যারিয়ার গাইডলাইন
                    </h2>
                </div>

                <!-- Interactive Category Filter Tabs -->
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="selectedCat = 'all'"
                            :class="selectedCat === 'all' ? 'bg-[#E11D74] text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                            class="px-4 py-2 rounded-full text-xs font-extrabold transition-all cursor-pointer">
                        সবগুলো
                    </button>
                    @foreach($allCategories as $cat)
                    <button type="button" @click="selectedCat = '{{ addslashes($cat) }}'"
                            :class="selectedCat === '{{ addslashes($cat) }}' ? 'bg-[#E11D74] text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                            class="px-4 py-2 rounded-full text-xs font-extrabold transition-all cursor-pointer">
                        {{ $cat }}
                    </button>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($relatedPosts as $rel)
                @php
                    $r = is_array($rel) ? (object)$rel : $rel;
                    $rImg = isset($r->thumbnail_url)
                        ? $r->thumbnail_url
                        : (str_starts_with($r->thumbnail ?? '', 'http') ? $r->thumbnail : asset(ltrim($r->thumbnail ?? 'images/blogs/blog-graphic-design.jpg', '/')));
                @endphp
                <div x-show="selectedCat === 'all' || selectedCat === '{{ addslashes($r->category ?? '') }}'"
                     class="bg-slate-50/70 rounded-3xl border border-slate-200/90 overflow-hidden shadow-xs hover:shadow-xl hover:border-pink-400 hover:bg-white transition-all flex flex-col justify-between group">
                    <div>
                        <a href="{{ route('blog.show', $r->slug) }}" class="block relative aspect-[4/3] bg-slate-950 overflow-hidden">
                            <img src="{{ $rImg }}" alt="{{ $r->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute top-3 left-3 bg-black/75 backdrop-blur-sm text-white text-[10px] font-bold px-3 py-1 rounded-full border border-white/20 uppercase tracking-wider">
                                {{ $r->category ?? 'Career' }}
                            </div>
                        </a>
                        <div class="p-5 space-y-2.5">
                            <div class="flex items-center justify-between text-xs text-slate-400">
                                <span>{{ $r->author ?? 'Morning IT Team' }}</span>
                                <span class="font-medium font-mono">{{ $r->read_time ?? '১০ মিনিট পাঠ' }}</span>
                            </div>
                            <h3 class="font-heading font-extrabold text-base sm:text-lg text-slate-950 group-hover:text-[#E11D74] transition-colors leading-snug line-clamp-2">
                                <a href="{{ route('blog.show', $r->slug) }}">{{ $r->title }}</a>
                            </h3>
                            <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                {{ $r->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($r->content ?? ''), 120) }}
                            </p>
                        </div>
                    </div>
                    <div class="px-5 py-4 border-t border-slate-200/60 flex items-center justify-between text-xs">
                        <a href="{{ route('blog.index', ['category' => $r->category ?? '']) }}" class="text-slate-500 hover:text-[#E11D74] font-semibold">
                            # {{ $r->category ?? 'Blog' }}
                        </a>
                        <a href="{{ route('blog.show', $r->slug) }}" class="font-black text-[#E11D74] hover:text-pink-800 flex items-center gap-1">
                            <span>সম্পূর্ণ পড়ুন</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center pt-2">
                <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs sm:text-sm shadow-lg shadow-pink-500/25 transition-all hover:scale-105">
                    <span>সকল ব্লগ আর্টিকেল দেখুন (See All Blogs)</span>
                    <span>→</span>
                </a>
            </div>

        </div>
    </section>
    @endif

</div>
@endsection
