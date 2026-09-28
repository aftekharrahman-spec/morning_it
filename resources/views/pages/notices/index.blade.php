@extends('layouts.app')

@section('title', 'Academic Notices & Announcements — Morning-IT')

@section('content')
<!-- Hero -->
<section class="py-16 bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-orange-100 text-orange-800 text-xs font-bold">
            <svg class="w-3.5 h-3.5 text-orange-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
            <span>OFFICIAL NOTICE BOARD</span>
        </div>
        <h1 class="font-heading font-extrabold text-4xl sm:text-5xl text-slate-900">
            Academic Notices & <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#F37021] to-[#FFAA33]">Important Circulars</span>
        </h1>
        <p class="text-slate-600 max-w-2xl mx-auto text-sm sm:text-base">
            Stay updated with live class schedules, holiday circulars, and course enrollment announcements.
        </p>
    </div>
</section>

<!-- Notices List -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="space-y-4">
            @forelse($notices as $notice)
            <div class="card-clean p-6 space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 text-slate-700">
                            {{ $notice->category }}
                        </span>
                        @if($notice->is_pinned)
                            <span class="px-2.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 flex items-center gap-1">
                                <svg class="w-3 h-3 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                                <span>Pinned Announcement</span>
                            </span>
                        @endif
                    </div>
                    <span class="text-xs text-slate-400 font-mono-amt">{{ $notice->created_at->format('M d, Y') }}</span>
                </div>

                <h3 class="font-heading font-bold text-lg text-slate-900 hover:text-orange-600 transition-colors">
                    <a href="{{ route('notices.show', $notice->slug) }}">
                        {{ $notice->title }}
                    </a>
                </h3>

                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-2">
                    {{ $notice->content }}
                </p>

                <div class="pt-2 flex items-center justify-between border-t border-slate-100">
                    <a href="{{ route('notices.show', $notice->slug) }}" class="text-xs font-bold text-orange-600 hover:underline">
                        Read Full Notice →
                    </a>

                    @if($notice->attachment_url)
                        <a href="{{ $notice->attachment_url }}" target="_blank" class="text-xs text-slate-500 hover:text-slate-900 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            <span>Download Circular (PDF)</span>
                        </a>
                    @endif
                </div>
            </div>
            @empty
            <div class="p-12 text-center text-slate-500 bg-slate-50 rounded-3xl border border-slate-200">
                <p>No notices posted at this time.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $notices->links() }}
        </div>
    </div>
</section>
@endsection
