@extends('layouts.admin')

@section('title', 'Courses & Instructor Approvals — Morning-IT Admin')

@section('content')
<div class="space-y-6" x-data="{ rejectModal: false, rejectUrl: '', rejectCourseTitle: '', curriculumModal: false, selectedTitle: '', selectedCurriculum: [] }">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <span>Admin</span>
                <span>/</span>
                <span class="text-pink-600">Courses</span>
            </div>
            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 tracking-tight">Courses & Approvals</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">ইন্সট্রাক্টরদের তৈরিকৃত কোর্স পর্যালোচনা, অনুমোদন এবং প্ল্যাটফর্মে প্রদর্শন নিয়ন্ত্রণ।</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('courses.index') }}" target="_blank" 
               class="px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all flex items-center gap-1.5">
                <span>🌐 ফ্রন্টএন্ড ক্যাটালগ দেখুন</span>
            </a>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="flex items-center gap-2 border-b border-slate-200 overflow-x-auto pb-1">
        <a href="{{ route('admin.courses.index', ['status' => 'all']) }}" 
           class="py-3 px-4 border-b-2 text-sm flex items-center gap-2 whitespace-nowrap transition-all {{ $status === 'all' ? 'border-[#E11D74] text-[#E11D74] font-black' : 'border-transparent text-slate-500 hover:text-slate-800 font-bold' }}">
            <span>সকল কোর্স (All Courses)</span>
            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $status === 'all' ? 'bg-pink-100 text-pink-700' : 'bg-slate-100 text-slate-600' }}">
                {{ $totalCount }}
            </span>
        </a>

        <a href="{{ route('admin.courses.index', ['status' => 'pending']) }}" 
           class="py-3 px-4 border-b-2 text-sm flex items-center gap-2 whitespace-nowrap transition-all {{ $status === 'pending' ? 'border-amber-500 text-amber-700 font-black' : 'border-transparent text-slate-500 hover:text-slate-800 font-bold' }}">
            <span>⏳ অনুমোদনের অপেক্ষায় (Pending Review)</span>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-black {{ $pendingCount > 0 ? 'bg-amber-500 text-white animate-pulse' : 'bg-slate-100 text-slate-600' }}">
                {{ $pendingCount }}
            </span>
        </a>

        <a href="{{ route('admin.courses.index', ['status' => 'approved']) }}" 
           class="py-3 px-4 border-b-2 text-sm flex items-center gap-2 whitespace-nowrap transition-all {{ $status === 'approved' ? 'border-emerald-600 text-emerald-700 font-black' : 'border-transparent text-slate-500 hover:text-slate-800 font-bold' }}">
            <span>✅ অনুমোদিত ও লাইভ (Approved)</span>
            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                {{ $approvedCount }}
            </span>
        </a>

        <a href="{{ route('admin.courses.index', ['status' => 'rejected']) }}" 
           class="py-3 px-4 border-b-2 text-sm flex items-center gap-2 whitespace-nowrap transition-all {{ $status === 'rejected' ? 'border-rose-500 text-rose-700 font-black' : 'border-transparent text-slate-500 hover:text-slate-800 font-bold' }}">
            <span>❌ প্রত্যাখ্যাত (Rejected)</span>
            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $status === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-600' }}">
                {{ $rejectedCount }}
            </span>
        </a>
    </div>

    <!-- Courses Grid / List -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($courses as $course)
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md transition-all group">
            
            <div>
                <!-- Course Thumbnail & Status Badges -->
                <div class="relative aspect-video bg-slate-900 overflow-hidden">
                    <img src="{{ $course->thumbnail ? (str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : asset($course->thumbnail)) : asset('images/banner.jpg') }}" 
                         alt="{{ $course->title }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>

                    <!-- Category Badge -->
                    <div class="absolute top-3 left-3 flex items-center gap-1.5 flex-wrap">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-white/95 text-slate-900 shadow-sm backdrop-blur-sm">
                            {{ $course->category }}
                        </span>
                        @if($course->badge)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-[#E11D74] text-white">
                            {{ $course->badge }}
                        </span>
                        @endif
                    </div>

                    <!-- Approval Status Pill -->
                    <div class="absolute top-3 right-3">
                        @if($course->status === 'approved')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-500 text-white shadow-sm">
                                <span>✓ Approved</span>
                            </span>
                        @elseif($course->status === 'pending')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-amber-500 text-white shadow-sm animate-pulse">
                                <span>⏳ Pending Review</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-rose-500 text-white shadow-sm">
                                <span>✕ Rejected</span>
                            </span>
                        @endif
                    </div>

                    <!-- Price on bottom right -->
                    <div class="absolute bottom-3 right-3 text-right">
                        @if($course->discount_price && $course->discount_price < $course->price)
                            <div class="text-[11px] text-slate-300 line-through">৳ {{ number_format($course->price, 0) }}</div>
                            <div class="font-mono font-black text-base text-amber-300">৳ {{ number_format($course->discount_price, 0) }}</div>
                        @else
                            <div class="font-mono font-black text-base text-white">৳ {{ number_format($course->price, 0) }}</div>
                        @endif
                    </div>
                </div>

                <!-- Course Body -->
                <div class="p-5 space-y-3">
                    <h3 class="font-heading font-extrabold text-base text-slate-900 line-clamp-2 leading-snug">
                        {{ $course->title }}
                    </h3>

                    <!-- Instructor Info -->
                    <div class="flex items-center gap-2.5 pt-1 border-t border-slate-100 text-xs text-slate-600">
                        <div class="w-7 h-7 rounded-xl bg-purple-100 text-purple-700 font-extrabold flex items-center justify-center shrink-0 text-xs">
                            {{ substr($course->instructor->name ?? 'M', 0, 1) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-bold text-slate-900 truncate">{{ $course->instructor?->name ?? 'Morning IT Faculty' }}</p>
                            <p class="text-[10px] text-slate-400 font-mono truncate">{{ $course->instructor?->phone ?? $course->instructor?->email ?? '' }}</p>
                        </div>
                    </div>

                    <!-- Meta specs -->
                    <div class="flex items-center justify-between text-[11px] font-mono text-slate-500 bg-slate-50 p-2.5 rounded-xl">
                        <span>📚 {{ $course->total_lessons }} টি পাঠ</span>
                        <span>⏳ {{ $course->duration_weeks }} সপ্তাহ</span>
                        <span>👥 {{ $course->display_students_count }} শিক্ষার্থী</span>
                    </div>

                    <!-- Quick Update Displayed Student Count -->
                    <form action="{{ route('admin.courses.update-students', $course->id) }}" method="POST" class="flex items-center gap-2 pt-1">
                        @csrf
                        <label class="text-[10px] font-bold text-slate-500 shrink-0">শিক্ষার্থী সংখ্যা:</label>
                        <input type="number" name="total_students" min="0" value="{{ $course->total_students }}"
                               class="w-24 px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200 text-xs font-mono font-bold text-slate-900 focus:border-pink-500 outline-none">
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-pink-600 text-white text-[10px] font-bold transition-colors shrink-0">
                            আপডেট
                        </button>
                    </form>

                    @if($course->admin_notes && $course->status === 'rejected')
                    <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-[11px] space-y-0.5">
                        <span class="font-bold block">রিজেকশন ফিডব্যাক:</span>
                        <p class="leading-relaxed">{{ $course->admin_notes }}</p>
                    </div>
                    @endif

                    <!-- Curriculum Preview Button -->
                    @php
                        $curriculumData = $course->curriculum_array;
                    @endphp
                    <div>
                        <button type="button" 
                                @click="selectedTitle = `{{ addslashes($course->title) }}`; selectedCurriculum = {{ json_encode($curriculumData) }}; curriculumModal = true"
                                class="w-full py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>কারিকুলাম ও মডিউল প্রিভিউ দেখুন</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Card Actions Footer -->
            <div class="p-5 pt-0 border-t border-slate-100 mt-2">
                <div class="flex items-center justify-between gap-2 pt-3">
                    
                    @if($course->status !== 'approved')
                    <form action="{{ route('admin.courses.approve', $course->id) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-sm transition-all flex items-center justify-center gap-1">
                            <span>✓ Approve Course</span>
                        </button>
                    </form>
                    @endif

                    @if($course->status !== 'rejected')
                    <button type="button" 
                            @click="rejectCourseTitle = `{{ addslashes($course->title) }}`; rejectUrl = '{{ route('admin.courses.reject', $course->id) }}'; rejectModal = true"
                            class="py-2 px-3 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs transition-colors">
                        <span>Reject</span>
                    </button>
                    @endif

                    @if($course->status === 'approved')
                    <a href="{{ route('courses.show', $course->slug) }}" target="_blank" 
                       class="flex-1 py-2 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs text-center transition-colors">
                        <span>ভিউ পেজ ↗</span>
                    </a>
                    @endif

                    <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" onsubmit="return confirm('এই কোর্সটি স্থায়ীভাবে মুছে ফেলতে চান?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Delete Course">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>

                </div>
            </div>

        </div>
        @empty
        <div class="col-span-full py-16 text-center bg-white rounded-3xl border border-slate-200">
            <p class="text-slate-400 font-bold">কোন কোর্স পাওয়া যায়নি।</p>
        </div>
        @endforelse
    </div>

    @if($courses->hasPages())
    <div class="p-5 border-t border-slate-100 bg-white rounded-3xl">
        {{ $courses->links() }}
    </div>
    @endif

    <!-- Curriculum Preview Modal -->
    <div x-show="curriculumModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-2xl w-full space-y-4 shadow-2xl border border-slate-200 max-h-[85vh] flex flex-col" @click.away="curriculumModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 shrink-0">
                <div>
                    <span class="text-[10px] font-black uppercase px-2.5 py-0.5 rounded-full bg-pink-100 text-pink-700">কোর্স কারিকুলাম ও মডিউল</span>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900 mt-1" x-text="selectedTitle"></h3>
                </div>
                <button @click="curriculumModal = false" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-xl hover:bg-slate-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="overflow-y-auto space-y-3 pr-2 flex-1">
                <template x-for="(module, index) in selectedCurriculum" :key="index">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-pink-600 text-white font-black text-xs flex items-center justify-center shrink-0" x-text="index + 1"></span>
                            <h4 class="font-bold text-xs sm:text-sm text-slate-900" x-text="module.title || module"></h4>
                        </div>

                        <template x-if="module.topics && module.topics.length">
                            <ul class="pl-8 space-y-1 text-xs text-slate-600 list-disc">
                                <template x-for="(topic, tIndex) in module.topics" :key="tIndex">
                                    <li x-text="topic"></li>
                                </template>
                            </ul>
                        </template>
                    </div>
                </template>

                <div x-show="!selectedCurriculum || !selectedCurriculum.length" class="text-center py-6 text-slate-400 text-xs">
                    কোন কারিকুলাম তথ্য পাওয়া যায়নি।
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 text-right shrink-0">
                <button type="button" @click="curriculumModal = false" class="px-5 py-2 rounded-xl bg-slate-900 text-white font-bold text-xs hover:bg-slate-800 transition-colors">
                    বন্ধ করুন
                </button>
            </div>
        </div>
    </div>

    <!-- Reject Course Feedback Modal -->
    <div x-show="rejectModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full space-y-4 shadow-2xl border border-slate-200" @click.away="rejectModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900">কোর্স প্রত্যাখ্যান / রিজেকশন ফিডব্যাক</h3>
                    <p class="text-xs text-slate-500 mt-0.5" x-text="rejectCourseTitle"></p>
                </div>
                <button @click="rejectModal = false" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-xl hover:bg-slate-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="rejectUrl" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-700 block">ইন্সট্রাক্টরের জন্য সংশোধনী বার্তা / কারণ:</label>
                    <textarea name="admin_notes" rows="4" required placeholder="কী কারণে কোর্সটি অনুমোদন দেওয়া সম্ভব হচ্ছে না বা কী সংশোধন করা প্রয়োজন বিস্তারিত লিখুন..."
                              class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-rose-500 outline-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold hover:bg-slate-200">
                        বাতিল
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-black shadow-sm">
                        রিজেক্ট ও ফিডব্যাক পাঠান
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
