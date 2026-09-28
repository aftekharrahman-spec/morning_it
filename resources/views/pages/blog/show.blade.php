@extends('layouts.app')

@php 
    $p = is_array($article) ? (object)$article : $article;
    $imgUrl = isset($p->thumbnail_url) 
        ? $p->thumbnail_url 
        : (str_starts_with($p->thumbnail ?? '', 'http') ? $p->thumbnail : asset(ltrim($p->thumbnail ?? 'images/course-graphic-design-3d.jpg', '/')));
@endphp

@section('title', ($p->title ?? 'Blog Article') . ' — Morning-IT')
@section('meta_description', $p->excerpt ?? 'মর্নিং-আইটি অল-ইন-ওয়ান ফ্রিল্যান্সিং কোর্সের স্কিল গাইডলাইন ও প্র্যাকটিক্যাল টিউটোরিয়াল।')

@section('content')
<div class="space-y-12 pb-24 bg-white">

    <!-- 1. Article Header Banner -->
    <section class="relative pt-12 pb-14 bg-slate-50 border-b border-slate-200/80">
        <div class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            
            <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-pink-600 transition-colors">
                <span>← সকল ব্লগ আর্টিকেলে ফিরে যান</span>
            </a>

            <div class="flex flex-wrap items-center gap-3 pt-2">
                <span class="px-3.5 py-1 rounded-full text-[11px] font-black uppercase bg-pink-100 text-pink-700">
                    {{ $p->category ?? 'Career' }}
                </span>
                <span class="text-xs text-slate-400 font-mono">{{ $p->published_at ? \Carbon\Carbon::parse($p->published_at)->format('M d, Y') : ($p->created_at ? \Carbon\Carbon::parse($p->created_at)->format('M d, Y') : date('M d, Y')) }}</span>
                <span class="text-xs text-slate-400">•</span>
                <span class="text-xs text-slate-500 font-medium">{{ $p->read_time ?? '৫ মিনিট' }}</span>
                <span class="text-xs text-slate-400">•</span>
                <span class="text-xs text-pink-600 font-semibold">লেখক: {{ $p->author ?? 'Morning-IT Faculty' }}</span>
            </div>

            <h1 class="font-heading font-black text-2xl sm:text-4xl text-slate-950 leading-tight">
                {{ $p->title }}
            </h1>

            <p class="text-sm sm:text-base text-slate-600 leading-relaxed font-medium">
                {{ $p->excerpt ?? '' }}
            </p>

        </div>
    </section>

    <!-- 2. Article Content -->
    <section class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        @if(!empty($imgUrl))
        <div class="rounded-3xl overflow-hidden shadow-xl border border-slate-200 aspect-[16/9] max-h-[480px] bg-slate-950">
            <img src="{{ $imgUrl }}" alt="{{ $p->title }}" class="w-full h-full object-cover">
        </div>
        @endif

        <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-100 shadow-sm space-y-6 text-slate-800 leading-relaxed text-sm sm:text-base prose max-w-none">
            @if(strip_tags($p->content ?? '') !== ($p->content ?? ''))
                {!! $p->content !!}
            @else
                {!! nl2br(e($p->content ?? '')) !!}
            @endif
        </div>

        <!-- Call to Action Card -->
        <div class="p-8 rounded-3xl bg-gradient-to-r from-slate-950 via-slate-900 to-[#0A1128] text-white space-y-4 shadow-xl border border-white/10 text-center sm:text-left sm:flex sm:items-center sm:justify-between sm:space-y-0">
            <div class="space-y-1 max-w-xl">
                <span class="text-xs font-bold text-pink-400 uppercase tracking-wider">ALL IN ONE FREELANCING MASTERCOURSE</span>
                <h3 class="font-heading font-black text-xl sm:text-2xl text-white">
                    হাতে-কলমে এই স্কিলগুলো শিখে ক্যারিয়ার শুরু করতে চান?
                </h3>
                <p class="text-xs text-slate-300">
                    মর্নিং-আইটি চাঁপাইনবাবগঞ্জ সদর ল্যাব অথবা সরাসরি লাইভ অনলাইন মাস্টারকোর্সে যুক্ত হন।
                </p>
            </div>
            <div class="shrink-0">
                <a href="{{ route('courses.index') }}" class="px-8 py-4 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-xs sm:text-sm shadow-xl shadow-pink-500/25 transition-all inline-block hover:scale-105">
                    কোর্স বিস্তারিত দেখুন →
                </a>
            </div>
        </div>

    </section>

</div>
@endsection
