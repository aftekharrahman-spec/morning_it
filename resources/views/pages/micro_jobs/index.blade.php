@extends('layouts.app')

@section('title', 'Student Micro-Jobs & Earning Board — Morning-IT')

@section('content')
<!-- Hero -->
<section class="py-16 bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">
            <svg class="w-3.5 h-3.5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>LEARN-TO-EARN PLATFORM</span>
        </div>
        <h1 class="font-heading font-extrabold text-4xl sm:text-5xl text-slate-900">
            Browse Active <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#F37021] to-[#FFAA33]">Student Micro-Tasks</span>
        </h1>
        <p class="text-slate-600 max-w-2xl mx-auto text-sm sm:text-base">
            Complete real digital marketing actions (SMM, SEO, blog reading timers, backlinks) and receive instant BDT wallet credits.
        </p>
    </div>
</section>

<!-- Job Filter & List -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Category Filters -->
        <div class="flex items-center gap-2 overflow-x-auto pb-6 mb-6">
            @foreach($categories as $key => $label)
            <a href="{{ route('micro-jobs.index', ['category' => $key]) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap {{ $category === $key ? 'bg-orange-500 text-white shadow-md' : 'bg-slate-50 text-slate-700 border border-slate-200 hover:bg-slate-100' }}">
                {{ $label }}
            </a>
            @endforeach
        </div>

        <!-- Job Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($jobs as $job)
            <div class="card-clean p-6 flex flex-col justify-between space-y-5">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700">
                            {{ $job->category_label }}
                        </span>

                        <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 font-mono-amt font-extrabold text-sm">
                            <span>৳</span> {{ number_format($job->reward_amount, 2) }}
                        </div>
                    </div>

                    <h3 class="font-heading font-bold text-base text-slate-900 leading-snug">
                        <a href="{{ route('micro-jobs.show', $job->id) }}" class="hover:text-orange-600 transition-colors">
                            {{ $job->title }}
                        </a>
                    </h3>

                    @php 
                        $pct = $job->total_slots > 0 ? min(100, round(($job->completed_slots / $job->total_slots) * 100)) : 0;
                    @endphp
                    <div class="space-y-1 pt-1">
                        <div class="flex items-center justify-between text-[11px] text-slate-500">
                            <span>Slots Filled:</span>
                            <span class="font-mono-amt font-semibold text-slate-800">{{ $job->completed_slots }} / {{ $job->total_slots }}</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden border border-slate-200">
                            <div class="h-full bg-gradient-to-r from-[#F37021] to-[#FFAA33]" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>

                    @if(isset($userSubmissions[$job->id]))
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 text-center">
                            @if($userSubmissions[$job->id] === 'pending')
                                <span class="text-xs font-bold text-amber-700 inline-flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                    <span>Submitted (Under Review)</span>
                                </span>
                            @elseif($userSubmissions[$job->id] === 'approved')
                                <span class="text-xs font-bold text-emerald-700 inline-flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>Verified & Paid</span>
                                </span>
                            @else
                                <span class="text-xs font-bold text-rose-700 inline-flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    <span>Rejected</span>
                                </span>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <a href="{{ route('micro-jobs.show', $job->id) }}" class="w-full py-3 rounded-2xl bg-gradient-to-r from-[#F37021] to-[#FFAA33] text-white text-xs font-bold shadow-md hover:brightness-105 transition-all flex items-center justify-center gap-2">
                        <span>View Task Instructions</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-16 p-8 rounded-3xl bg-slate-50 border border-slate-200">
                <p class="text-slate-500">No micro-tasks found in this category.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $jobs->links() }}
        </div>
    </div>
</section>
@endsection
