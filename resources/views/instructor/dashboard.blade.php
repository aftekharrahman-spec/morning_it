@extends('layouts.instructor')

@section('title', 'ইন্সট্রাক্টর ড্যাশবোর্ড — Morning-IT')

@section('content')
<div class="space-y-8">

    <!-- Welcome Hero Banner -->
    <div class="relative rounded-3xl overflow-hidden bg-gradient-to-r from-purple-900 via-indigo-900 to-slate-950 p-6 sm:p-10 text-white shadow-xl">
        <div class="relative z-10 max-w-2xl space-y-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black uppercase bg-[#E11D74] text-white">
                <span>🎓 Instructor Faculty</span>
            </span>
            <h1 class="font-heading font-black text-2xl sm:text-4xl tracking-tight">
                স্বাগতম, {{ $user->name }}!
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                {{ $user->headline ?? 'Senior Course Instructor' }} — মর্নিং-আইটি শিক্ষক প্যানেলে আপনার কোর্স তৈরি করুন, কারিকুলাম সাজান এবং লাইভ সেশনে হাজারো শিক্ষার্থীকে প্রশিক্ষণ দিন।
            </p>
            <div class="pt-2 flex flex-wrap items-center gap-3">
                <a href="{{ route('instructor.courses.create') }}" 
                   class="px-5 py-3 rounded-full bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-extrabold text-xs shadow-lg shadow-pink-500/25 transition-all flex items-center gap-2">
                    <span>+ নতুন কোর্স তৈরি করুন</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
                <a href="{{ route('instructor.courses.index') }}" 
                   class="px-5 py-3 rounded-full bg-white/10 hover:bg-white/20 text-white font-bold text-xs backdrop-blur-md transition-all">
                    <span>আমার কোর্স তালিকা দেখুন</span>
                </a>
            </div>
        </div>

        <!-- Background Decorative Circles -->
        <div class="absolute -right-10 -bottom-10 w-72 h-72 rounded-full bg-purple-500/10 blur-3xl pointer-events-none"></div>
        <div class="absolute right-32 top-0 w-64 h-64 rounded-full bg-pink-500/10 blur-2xl pointer-events-none"></div>
    </div>

    <!-- 4 Key Performance Metrics -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        
        <!-- Total Courses -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm space-y-1">
            <span class="text-xs font-bold text-slate-500 block">মোট কোর্স সংখ্যা</span>
            <div class="font-mono font-black text-2xl sm:text-3xl text-slate-900">{{ $totalCourses }}</div>
            <p class="text-[11px] text-slate-400">আপনার জমাকৃত সব কোর্স</p>
        </div>

        <!-- Approved Courses -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm space-y-1">
            <span class="text-xs font-bold text-slate-500 block">অনুমোদিত ও লাইভ</span>
            <div class="font-mono font-black text-2xl sm:text-3xl text-emerald-600">{{ $approvedCourses }}</div>
            <p class="text-[11px] text-slate-400">ওয়েবসাইটে বর্তমানে লাইভ</p>
        </div>

        <!-- Pending Approvals -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm space-y-1">
            <span class="text-xs font-bold text-slate-500 block">অনুমোদনের অপেক্ষায়</span>
            <div class="font-mono font-black text-2xl sm:text-3xl text-amber-500">{{ $pendingCourses }}</div>
            <p class="text-[11px] text-slate-400">অ্যাডমিন রিভিউ প্রক্রিয়ায়</p>
        </div>

        <!-- Total Enrolled Students -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm space-y-1">
            <span class="text-xs font-bold text-slate-500 block">এনরোল্ড শিক্ষার্থী</span>
            <div class="font-mono font-black text-2xl sm:text-3xl text-purple-600">{{ $totalStudents }} জন</div>
            <p class="text-[11px] text-slate-400">আপনার কোর্সে ভর্তিকৃত</p>
        </div>

    </div>

    <!-- How Instructor Workflow Works Banner -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-4">
        <h3 class="font-heading font-extrabold text-lg text-slate-900 flex items-center gap-2">
            <span>⚙️ কোর্স তৈরি ও লাইভ করার নিয়মাবলী</span>
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs text-slate-600">
            <div class="p-4 rounded-2xl bg-purple-50/60 border border-purple-100 space-y-1.5">
                <span class="w-6 h-6 rounded-lg bg-purple-600 text-white font-black text-xs flex items-center justify-center">১</span>
                <h4 class="font-bold text-slate-900 text-sm">কোর্স ও কারিকুলাম তৈরি</h4>
                <p>কোর্সের নাম, ক্যাটাগরি, মূল্য, অফার মূল্য এবং মডিউল ভিত্তিক অধ্যায় যুক্ত করে সাবমিট করুন।</p>
            </div>

            <div class="p-4 rounded-2xl bg-amber-50/60 border border-amber-100 space-y-1.5">
                <span class="w-6 h-6 rounded-lg bg-amber-500 text-white font-black text-xs flex items-center justify-center">২</span>
                <h4 class="font-bold text-slate-900 text-sm">অ্যাডমিন রিভিউ ও অনুমোদন</h4>
                <p>সাবমিট করার সাথে সাথে অ্যাডমিন প্যানেলে রিকোয়েস্ট যাবে। অ্যাডমিন যাচাই করে Approve করবে।</p>
            </div>

            <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-100 space-y-1.5">
                <span class="w-6 h-6 rounded-lg bg-emerald-600 text-white font-black text-xs flex items-center justify-center">৩</span>
                <h4 class="font-bold text-slate-900 text-sm">অটো লাইভ ও অ্যাফিলিয়েট</h4>
                <p>অ্যাপ্রুভ হওয়ার পর স্বয়ংক্রিয়ভাবে মূল কোর্সে দেখাবে এবং স্টুডেন্ট অ্যাফিলিয়েটে যুক্ত হবে।</p>
            </div>
        </div>
    </div>

    <!-- Recent Courses Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden space-y-4 p-6 sm:p-8">
        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
            <div>
                <h3 class="font-heading font-extrabold text-lg text-slate-900">সাম্প্রতিক কোর্সসমূহ</h3>
                <p class="text-xs text-slate-500">আপনার সর্বশেষ জমাকৃত কোর্সের তালিকা ও বর্তমান অবস্থা।</p>
            </div>
            <a href="{{ route('instructor.courses.create') }}" class="px-4 py-2 rounded-xl bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs transition-colors">
                + নতুন কোর্স
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-100 text-slate-400 font-extrabold uppercase text-[10px]">
                    <tr>
                        <th class="py-3 px-4">Course Title</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Fee (৳)</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentCourses as $course)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3.5 px-4 font-bold text-slate-900 text-xs sm:text-sm">
                            <div class="flex items-center gap-3">
                                <img src="{{ $course->thumbnail ? (str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : asset($course->thumbnail)) : asset('images/banner.jpg') }}" 
                                     alt="" class="w-10 h-7 object-cover rounded-lg shrink-0">
                                <span>{{ $course->title }}</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 font-medium">{{ $course->category }}</td>
                        <td class="py-3.5 px-4 font-mono font-bold text-slate-800">৳ {{ number_format($course->discount_price ?? $course->price, 0) }}</td>
                        <td class="py-3.5 px-4">
                            @if($course->status === 'approved')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800">
                                    ✓ Approved & Live
                                </span>
                            @elseif($course->status === 'pending')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800 animate-pulse">
                                    ⏳ Pending Approval
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-rose-100 text-rose-800">
                                    ✕ Rejected
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('instructor.courses.edit', $course->id) }}" class="px-3 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold transition-colors">
                                    এডিট
                                </a>
                                @if($course->status === 'approved')
                                <a href="{{ route('courses.show', $course->slug) }}" target="_blank" class="px-3 py-1 rounded-lg bg-slate-900 text-white hover:bg-slate-800 text-xs font-bold transition-colors">
                                    লাইভ ভিউ ↗
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-400">
                            এখনও কোনো কোর্স তৈরি করা হয়নি। উপরে <strong>+ নতুন কোর্স তৈরি করুন</strong> বাটনে ক্লিক করে প্রথম কোর্সটি শুরু করুন।
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
