@extends('layouts.instructor')

@section('title', 'আমার কোর্সসমূহ (My Courses) — Morning-IT')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <span>ইন্সট্রাক্টর</span>
                <span>/</span>
                <span class="text-purple-600">কোর্সসমূহ</span>
            </div>
            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 tracking-tight">আমার কোর্স তালিকা</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">আপনার তৈরি করা সমস্ত কোর্স ও তাদের অনুমোদন স্ট্যাটাস এখান থেকে পর্যবেক্ষণ করুন।</p>
        </div>

        <a href="{{ route('instructor.courses.create') }}" 
           class="px-5 py-3 rounded-2xl bg-gradient-to-r from-purple-700 to-indigo-700 hover:from-purple-800 hover:to-indigo-800 text-white font-extrabold text-xs shadow-lg shadow-purple-500/25 transition-all flex items-center gap-2 shrink-0">
            <span>+ নতুন কোর্স তৈরি করুন</span>
        </a>
    </div>

    <!-- Courses Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($courses as $course)
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md transition-all group">
            <div>
                <!-- Thumbnail & Badges -->
                <div class="relative aspect-video bg-slate-900 overflow-hidden">
                    <img src="{{ $course->thumbnail ? (str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : asset($course->thumbnail)) : asset('images/banner.jpg') }}" 
                         alt="{{ $course->title }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>

                    <!-- Category & Badge -->
                    <div class="absolute top-3 left-3 flex items-center gap-1.5 flex-wrap">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-white/95 text-slate-900 shadow-sm">
                            {{ $course->category }}
                        </span>
                        @if($course->badge)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-[#E11D74] text-white">
                            {{ $course->badge }}
                        </span>
                        @endif
                    </div>

                    <!-- Status -->
                    <div class="absolute top-3 right-3">
                        @if($course->status === 'approved')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-500 text-white shadow-sm">
                                <span>✓ অনুমোদিত ও লাইভ</span>
                            </span>
                        @elseif($course->status === 'pending')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-amber-500 text-white shadow-sm animate-pulse">
                                <span>⏳ অ্যাডমিন রিভিউ চলছে</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-rose-500 text-white shadow-sm">
                                <span>✕ সংশোধন প্রয়োজন</span>
                            </span>
                        @endif
                    </div>

                    <!-- Fee -->
                    <div class="absolute bottom-3 right-3 text-right">
                        @if($course->discount_price && $course->discount_price < $course->price)
                            <div class="text-[10px] text-slate-300 line-through">৳ {{ number_format($course->price, 0) }}</div>
                            <div class="font-mono font-black text-base text-amber-300">৳ {{ number_format($course->discount_price, 0) }}</div>
                        @else
                            <div class="font-mono font-black text-base text-white">৳ {{ number_format($course->price, 0) }}</div>
                        @endif
                    </div>
                </div>

                <!-- Body -->
                <div class="p-5 space-y-3">
                    <h3 class="font-heading font-extrabold text-base text-slate-900 line-clamp-2 leading-snug">
                        {{ $course->title }}
                    </h3>

                    <div class="flex items-center justify-between text-[11px] font-mono text-slate-500 bg-slate-50 p-2.5 rounded-xl">
                        <span>📚 {{ $course->total_lessons }} টি পাঠ</span>
                        <span>⏳ {{ $course->duration_weeks }} সপ্তাহ</span>
                        <span>👥 {{ $course->total_students }} শিক্ষার্থী</span>
                    </div>

                    <!-- Rejection Alert -->
                    @if($course->status === 'rejected' && $course->admin_notes)
                    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                        <span class="font-bold flex items-center gap-1">
                            <span>⚠ অ্যাডমিনের ফিডব্যাক:</span>
                        </span>
                        <p class="leading-relaxed text-[11px]">{{ $course->admin_notes }}</p>
                    </div>
                    @endif

                    @if($course->status === 'pending')
                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-[11px] flex items-center gap-2">
                        <span class="animate-spin text-amber-600">⏳</span>
                        <span>অ্যাডমিন পর্যালোচনার পর অ্যাপ্রুভ হলে স্বয়ংক্রিয়ভাবে লাইভ হবে।</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Footer Buttons -->
            <div class="p-5 pt-0 border-t border-slate-100 mt-2">
                <div class="flex items-center justify-between gap-2 pt-3">
                    <a href="{{ route('instructor.courses.edit', $course->id) }}" 
                       class="flex-1 py-2 px-3 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold text-center transition-colors">
                        {{ $course->status === 'rejected' ? 'সংশোধন করে জমা দিন' : 'এডিট করুন' }}
                    </a>

                    @if($course->status === 'approved')
                    <a href="{{ route('courses.show', $course->slug) }}" target="_blank" 
                       class="flex-1 py-2 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold text-center transition-colors">
                        লাইভ পেজ ↗
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-16 text-center bg-white rounded-3xl border border-slate-200 space-y-3">
            <p class="text-slate-500 font-bold">আপনি এখনও কোনো কোর্স তৈরি করেননি।</p>
            <a href="{{ route('instructor.courses.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs shadow-sm">
                <span>+ প্রথম কোর্স তৈরি করুন</span>
            </a>
        </div>
        @endforelse
    </div>

    @if($courses->hasPages())
    <div class="p-5 border-t border-slate-100 bg-white rounded-3xl">
        {{ $courses->links() }}
    </div>
    @endif

</div>
@endsection
