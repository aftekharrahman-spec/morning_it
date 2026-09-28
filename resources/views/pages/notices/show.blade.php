@extends('layouts.app')

@section('title', $notice->title . ' — Morning-IT Notice')

@section('content')
<section class="py-12 bg-slate-50 border-b border-slate-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('notices.index') }}" class="text-xs text-slate-500 hover:text-orange-600 mb-4 inline-block">
            ← Back to Notices
        </a>
        <div class="flex items-center gap-2 mb-2">
            <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase bg-orange-100 text-orange-800">
                {{ $notice->category }}
            </span>
            <span class="text-xs text-slate-400 font-mono-amt">{{ $notice->created_at->format('M d, Y') }}</span>
        </div>
        <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900">
            {{ $notice->title }}
        </h1>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="card-clean p-8 space-y-6">
            <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                {{ $notice->content }}
            </div>

            @if($notice->attachment_url)
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-800 flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Official Circular File (PDF)</span>
                </span>
                <a href="{{ $notice->attachment_url }}" target="_blank" class="btn-primary px-4 py-2 text-xs">
                    Download Circular
                </a>
            </div>
            @endif
        </div>
    </div>
</section>
@endsection
