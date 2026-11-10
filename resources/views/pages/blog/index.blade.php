@extends('layouts.app')

@section('title', 'ফ্রিল্যান্সিং ব্লগ ও স্কিল গাইডলাইন — Morning-IT')
@section('meta_description', 'অল-ইন-ওয়ান ফ্রিল্যান্সিং কোর্সের লোগো ডিজাইন, ডিজিটাল মার্কেটিং, ভিডিও এডিটিং, UI/UX এবং বায়ার কমিউনিকেশনের প্র্যাকটিক্যাল টিউটোরিয়াল ও গাইড।')

@section('content')
<!-- 1. Hero Banner -->
<section class="relative pt-12 pb-16 md:pt-16 md:pb-20 bg-slate-50/80 border-b border-slate-200/80">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-pink-50 border border-pink-200 text-pink-600 text-xs font-black shadow-sm uppercase tracking-wider">
            <svg class="w-3.5 h-3.5 text-pink-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
            <span>ALL-IN-ONE FREELANCING KNOWLEDGE HUB</span>
        </div>

        <h1 class="font-heading font-black text-3xl sm:text-5xl text-slate-950 tracking-tight leading-tight">
            Articles, Tutorials & <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#E11D74] to-[#FFB800]">Career Guides</span>
        </h1>

        <p class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto leading-relaxed">
            মর্নিং-আইটি অল-ইন-ওয়ান কোর্সের ৬টি কোর স্কিল ট্র্যাকের ওপর অভিজ্ঞ মেন্টরদের রচিত প্র্যাকটিক্যাল গাইড ও মার্কেটপ্লেস স্ট্র্যাটেজি।
        </p>

        <!-- Filter Category Pills -->
        @if(isset($categories) && count($categories) > 0)
        <div class="flex flex-wrap items-center justify-center gap-2 pt-4">
            <a href="{{ route('blog.index') }}" 
               class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ !request('category') || request('category') === 'all' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
                সকল আর্টিকেল (All)
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('blog.index', ['category' => $cat]) }}" 
               class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ request('category') === $cat ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
                {{ $cat }}
            </a>
            @endforeach
        </div>
        @endif

    </div>
</section>

<!-- 2. Articles Grid -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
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
            <div class="col-span-full py-16 text-center space-y-3 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
                <div class="w-12 h-12 rounded-2xl bg-pink-100 text-pink-600 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h4 class="font-heading font-black text-base text-slate-800">কোনো ব্লগ আর্টিকেল পাওয়া যায়নি</h4>
                <p class="text-xs text-slate-500">শীঘ্রই এই ক্যাটাগরিতে নতুন টিউটোরিয়াল ও গাইডলাইন প্রকাশিত হবে।</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
