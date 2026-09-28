@extends('layouts.admin')

@section('title', 'Regular Student Live Classes — Morning-IT Admin')

@section('content')
<div class="space-y-8 max-w-7xl mx-auto" x-data="{ showCreateModal: false }">
    
    <!-- Top Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider">
                <span>Management</span>
                <span>/</span>
                <span class="text-pink-600">Student Live Classes</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">শিক্ষার্থীদের নিয়মিত লাইভ ক্লাস</h1>
            <p class="text-xs sm:text-sm text-slate-500">ভর্তি হওয়া নিয়মিত স্টুডেন্টদের ব্যাচ ও কোর্স ভিত্তিক লাইভ ক্লাস শিডিউল ও পরিচালনা করুন।</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- + New Regular Class Trigger -->
            <button type="button" @click="showCreateModal = true" 
                    class="px-5 py-2.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-lg shadow-pink-500/25 transition-all flex items-center gap-2 hover:scale-105 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>+ নতুন লাইভ ক্লাস তৈরি করুন</span>
            </button>

            <a href="{{ route('student.live-classes') }}" target="_blank" class="px-5 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs border border-slate-200 transition-all flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                <span>স্টুডেন্ট প্যানেল ভিউ →</span>
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2">
        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold space-y-1">
        @foreach($errors->all() as $err)
            <p class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>{{ $err }}</span>
            </p>
        @endforeach
    </div>
    @endif

    <!-- Full Width Student Classes List -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden space-y-6 p-6 sm:p-8">
        
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <h3 class="font-heading font-black text-xl text-slate-950">শিডিউলকৃত নিয়মিত লাইভ ক্লাস সমূহ</h3>
                <p class="text-xs text-slate-400">মোট ক্লাস: {{ $classes->total() }} টি</p>
            </div>
        </div>

        <div class="space-y-4">
            @forelse($classes as $c)
            <div class="p-5 sm:p-6 rounded-2xl bg-slate-50 border border-slate-200/90 space-y-4 hover:bg-white hover:shadow-md transition-all">
                
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black flex items-center gap-1.5 {{ $c->is_live ? 'bg-red-500 text-white animate-pulse' : 'bg-emerald-100 text-emerald-800' }}">
                                <span class="w-2 h-2 rounded-full {{ $c->is_live ? 'bg-white' : 'bg-emerald-600' }}"></span>
                                <span>{{ $c->is_live ? 'CLASS LIVE NOW' : 'SCHEDULED' }}</span>
                            </span>
                            <span class="px-2.5 py-0.5 rounded-lg bg-pink-50 text-pink-700 text-xs font-black border border-pink-200">
                                {{ $c->category }}
                            </span>
                            @if($c->course)
                            <span class="px-2.5 py-0.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold border border-indigo-200 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                                <span>{{ $c->course->title }}</span>
                            </span>
                            @endif
                            <span class="text-xs text-slate-500 font-bold flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>{{ $c->start_at ? $c->start_at->format('d M Y — h:i A') : 'TBD' }}</span>
                            </span>
                        </div>
                        <h4 class="font-heading font-black text-base text-slate-900">{{ $c->title }}</h4>
                        <p class="text-xs text-slate-600 flex items-center gap-3">
                            <span>শিক্ষক / মেন্টর: <strong class="text-slate-900 font-extrabold">{{ $c->instructor_name }}</strong></span>
                            <span>•</span>
                            <span>প্ল্যাটফর্ম: <strong class="text-pink-600 font-extrabold">{{ $c->platform }}</strong></span>
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center gap-2 shrink-0">
                        <!-- Toggle Live State -->
                        <form action="{{ route('admin.live-classes.toggle-live', $c->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl text-xs font-black flex items-center gap-1.5 {{ $c->is_live ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-slate-200 hover:bg-slate-300 text-slate-800' }} transition-all">
                                @if($c->is_live)
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/></svg>
                                    <span>ক্লাস শেষ করুন</span>
                                @else
                                    <svg class="w-3.5 h-3.5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>ক্লাস শুরু করুন</span>
                                @endif
                            </button>
                        </form>

                        <!-- Delete -->
                        <form action="{{ route('admin.live-classes.destroy', $c->id) }}" method="POST" onsubmit="return confirm('ক্লাসটি ডিলিট করতে চান?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold transition-all" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Quick Meet Link Update Form -->
                <form action="{{ route('admin.live-classes.update-link', $c->id) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 pt-3 border-t border-slate-200/80">
                    @csrf
                    <span class="text-xs font-bold text-slate-600 shrink-0 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        <span>Google Meet / Zoom লিংক:</span>
                    </span>
                    <input type="url" name="meet_link" value="{{ $c->meet_link }}" required
                           class="flex-1 px-3.5 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-900 focus:border-pink-500 outline-none">
                    
                    <button type="submit" class="px-4 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs transition-colors shrink-0">
                        লিংক সেভ করুন
                    </button>
                </form>

            </div>
            @empty
            <div class="text-center py-16 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200 space-y-3">
                <div class="w-12 h-12 rounded-full bg-pink-50 text-[#E11D74] flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                </div>
                <p class="text-slate-500 text-xs font-bold">বর্তমানে কোনো নিয়মিত লাইভ ক্লাস শিডিউল নেই।</p>
                <button type="button" @click="showCreateModal = true" class="px-5 py-2.5 rounded-2xl bg-[#E11D74] text-white font-extrabold text-xs shadow-md">
                    + প্রথম লাইভ ক্লাস তৈরি করুন
                </button>
            </div>
            @endforelse
        </div>

        <div class="pt-4">
            {{ $classes->links() }}
        </div>

    </div>

    <!-- POPUP MODAL: Create New Regular Class (Alpine.js - Pure Text Inputs, NO Dropdowns) -->
    <div x-show="showCreateModal" 
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4 min-h-screen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">
        
        <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[92vh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden my-auto"
             @click.away="showCreateModal = false">
            
            <!-- Modal Header (Fixed, Never Cut Off) -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-white shrink-0">
                <div class="space-y-0.5">
                    <h3 class="font-heading font-black text-xl text-slate-950">+ নতুন রেগুলার লাইভ ক্লাস তৈরি করুন</h3>
                    <p class="text-xs text-slate-500">স্টুডেন্টদের ক্লাসের বিষয়, কোর্স/ব্যাচ, শিক্ষকের নাম ও লিংক সরাসরি টাইপ করুন।</p>
                </div>
                <button type="button" @click="showCreateModal = false" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Modal Form (Scrollable Body + Sticky Footer) -->
            <form action="{{ route('admin.live-classes.store') }}" method="POST" class="flex flex-col flex-1 overflow-hidden">
                @csrf

                <!-- Scrollable Fields Area -->
                <div class="p-6 overflow-y-auto space-y-4 flex-1">

                    <!-- Class Title / Topic -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">ক্লাসের শিরোনাম ও ব্যাচ <span class="text-pink-600">*</span></label>
                        <input type="text" name="title" required 
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Category / Course Name (Text Input - NO Dropdown) -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">কোর্স / ক্যাটাগরি <span class="text-pink-600">*</span></label>
                            <input type="text" name="category" required value="গ্রাফিক্স ও UI/UX ডিজাইন" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <!-- Teacher / Instructor Name (Text Input - NO Dropdown) -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">শিক্ষক / মেন্টরের নাম <span class="text-pink-600">*</span></label>
                            <input type="text" name="instructor_name" required value="জাকির হোসাইন" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <!-- Google Meet / Zoom Live Link -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Google Meet / Zoom লাইভ ক্লাস লিঙ্ক <span class="text-pink-600">*</span></label>
                        <input type="url" name="meet_link" required value="https://meet.google.com/mit-regular-class" 
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Platform (Text Input - NO Dropdown) -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">প্ল্যাটফর্ম <span class="text-pink-600">*</span></label>
                            <input type="text" name="platform" required value="Google Meet + ক্লাসরুম ল্যাব" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <!-- Recording URL -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">রেকর্ডেড ক্লাসের লিংক (ঐচ্ছিক)</label>
                            <input type="url" name="recording_url" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono font-medium text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Start Date & Time -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">ক্লাস শুরুর সময় <span class="text-pink-600">*</span></label>
                            <input type="datetime-local" name="start_at" required value="{{ now()->addDays(1)->format('Y-m-d\TH:i') }}" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <!-- End Date & Time -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">ক্লাস সমাপ্তির সময় (ঐচ্ছিক)</label>
                            <input type="datetime-local" name="end_at" value="{{ now()->addDays(1)->addHours(2)->format('Y-m-d\TH:i') }}" 
                                   class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <!-- Description / Topics Outline -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">ক্লাসের আলোচ্য বিষয় ও হোমওয়ার্ক গাইড</label>
                        <textarea name="topic_outline" rows="2" 
                                  class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none"></textarea>
                    </div>

                    <!-- Live Now Checkbox -->
                    <div class="p-3.5 rounded-2xl bg-pink-50/60 border border-pink-200/80 flex items-center gap-3">
                        <input type="checkbox" name="is_live" id="modal_is_live" value="1" class="w-4 h-4 text-pink-600 rounded border-slate-300 focus:ring-pink-500">
                        <label for="modal_is_live" class="text-xs font-bold text-slate-800 cursor-pointer select-none">
                            এখনই সরাসরি লাইভ ক্লাস চালু করুন (Start Live Class Now)
                        </label>
                    </div>

                </div>

                <!-- Fixed Modal Actions Footer (Never Cut Off) -->
                <div class="px-6 py-3.5 border-t border-slate-100 flex items-center justify-end gap-3 bg-slate-50/90 shrink-0">
                    <button type="button" @click="showCreateModal = false" class="px-5 py-2.5 rounded-2xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition-colors">
                        বাতিল
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-lg shadow-pink-500/25 transition-all">
                        + লাইভ ক্লাস শিডিউল করুন →
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
