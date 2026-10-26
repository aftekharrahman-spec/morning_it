@extends('layouts.admin')

@section('title', 'Admin Executive Command Center — Morning-IT')

@section('content')
<div class="space-y-8">

    @if(session('error'))
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold flex items-center gap-2">
        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    @if(auth()->user()->isManager())
    <!-- 3 Manager Focus Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <!-- Card 1: Active Tasks -->
        <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-3.5 hover:shadow-xl hover:border-pink-300 transition-all group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black text-slate-600 uppercase tracking-wider">Micro Jobs</span>
                <div class="w-10 h-10 rounded-2xl bg-pink-100 text-pink-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
            </div>
            <p class="font-heading font-black text-3xl sm:text-4xl text-slate-950 tracking-tight">{{ $stats['active_jobs'] }}</p>
            <a href="{{ route('admin.micro-jobs.index') }}" class="text-xs font-extrabold text-pink-600 group-hover:underline flex items-center gap-1">
                <span>+ Manage Micro Jobs →</span>
            </a>
        </div>

        <!-- Card 2: Pending Submissions -->
        <div class="p-6 rounded-3xl bg-gradient-to-br from-[#0A1128] to-[#1E1B4B] text-white shadow-2xl space-y-3.5 border-2 border-slate-800">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black text-pink-300 uppercase tracking-wider">Micro Job Proofs</span>
                <div class="w-10 h-10 rounded-2xl bg-white/10 text-pink-300 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="font-heading font-black text-3xl sm:text-4xl text-white tracking-tight">{{ $stats['pending_submissions'] }}</p>
            <a href="{{ route('admin.submissions.index') }}" class="text-xs font-extrabold text-pink-400 hover:underline flex items-center gap-1">
                <span>Review & Approve →</span>
            </a>
        </div>

        <!-- Card 3: Free Seminars / Classes -->
        <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-3.5 hover:shadow-xl hover:border-indigo-300 transition-all group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black text-slate-600 uppercase tracking-wider">Classes & Seminars</span>
                <div class="w-10 h-10 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <p class="font-heading font-black text-3xl sm:text-4xl text-slate-950 tracking-tight">{{ $stats['live_classes_today'] }} Today</p>
            <a href="{{ route('admin.live-classes.index') }}" class="text-xs font-extrabold text-pink-600 group-hover:underline flex items-center gap-1">
                <span>Schedule Seminars →</span>
            </a>
        </div>
    </div>
    @else
    <!-- 1. Top 6 Primary Metric Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-6">
        
        <!-- Card 1: Total Students -->
        <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-3.5 hover:shadow-xl hover:border-pink-300 transition-all group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black text-slate-600 uppercase tracking-wider">Students</span>
                <div class="w-10 h-10 rounded-2xl bg-pink-100 text-pink-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </div>
            <p class="font-heading font-black text-3xl sm:text-4xl text-slate-950 tracking-tight">{{ $stats['total_students'] }}</p>
            <a href="{{ route('admin.students.index') }}" class="text-xs sm:text-sm font-extrabold text-pink-600 group-hover:underline flex items-center gap-1">
                <span>Manage & Login</span>
                <span>→</span>
            </a>
        </div>

        <!-- Card 2: Total Teachers -->
        <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-3.5 hover:shadow-xl hover:border-indigo-300 transition-all group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black text-slate-600 uppercase tracking-wider">Teachers</span>
                <div class="w-10 h-10 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                </div>
            </div>
            <p class="font-heading font-black text-3xl sm:text-4xl text-slate-950 tracking-tight">{{ $stats['total_teachers'] }}</p>
            <a href="{{ route('admin.teachers.index') }}" class="text-xs sm:text-sm font-extrabold text-pink-600 group-hover:underline flex items-center gap-1">
                <span>Manage mentors</span>
                <span>→</span>
            </a>
        </div>

        <!-- Card 3: Admissions Pending -->
        <div class="p-6 rounded-3xl {{ $stats['pending_enrollments'] > 0 ? 'bg-gradient-to-br from-[#0A1128] to-[#1E1B4B] text-white shadow-2xl border-2 border-slate-800' : 'bg-white border-2 border-slate-200/90 shadow-sm text-slate-900' }} space-y-3.5 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black {{ $stats['pending_enrollments'] > 0 ? 'text-pink-300' : 'text-slate-600' }} uppercase tracking-wider">Admissions</span>
                <div class="w-10 h-10 rounded-2xl {{ $stats['pending_enrollments'] > 0 ? 'bg-white/10 text-pink-300' : 'bg-pink-100 text-pink-700' }} flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
            <p class="font-heading font-black text-3xl sm:text-4xl tracking-tight">{{ $stats['pending_enrollments'] }}</p>
            <a href="{{ route('admin.enrollments.index') }}" class="text-xs sm:text-sm font-extrabold {{ $stats['pending_enrollments'] > 0 ? 'text-pink-400' : 'text-pink-600' }} hover:underline flex items-center gap-1">
                <span>Review apps</span>
                <span>→</span>
            </a>
        </div>

        <!-- Card 4: Pending Tasks Submissions -->
        <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-3.5 hover:shadow-xl hover:border-cyan-300 transition-all group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black text-slate-600 uppercase tracking-wider">Micro Job Proofs</span>
                <div class="w-10 h-10 rounded-2xl bg-cyan-100 text-cyan-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="font-heading font-black text-3xl sm:text-4xl text-slate-950 tracking-tight">{{ $stats['pending_submissions'] }}</p>
            <a href="{{ route('admin.submissions.index') }}" class="text-xs sm:text-sm font-extrabold text-pink-600 group-hover:underline flex items-center gap-1">
                <span>Approve proofs</span>
                <span>→</span>
            </a>
        </div>

        <!-- Card 5: Pending Payouts -->
        <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-3.5 hover:shadow-xl hover:border-amber-300 transition-all group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black text-amber-800 uppercase tracking-wider">Payouts</span>
                <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>
            </div>
            <p class="font-heading font-black text-3xl sm:text-4xl text-amber-600 tracking-tight">{{ $stats['pending_payouts'] }}</p>
            <a href="{{ route('admin.payouts.index') }}" class="text-xs sm:text-sm font-extrabold text-pink-600 group-hover:underline flex items-center gap-1">
                <span>Disburse funds</span>
                <span>→</span>
            </a>
        </div>

        <!-- Card 6: Net Profit & Expense -->
        <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-3.5 hover:shadow-xl hover:border-pink-300 transition-all group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black text-slate-800 uppercase tracking-wider">Net Balance</span>
                <div class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
            </div>
            <p class="font-heading font-black text-2xl sm:text-3xl {{ $stats['net_profit'] >= 0 ? 'text-emerald-600' : 'text-rose-600' }} tracking-tight">
                ৳ {{ number_format($stats['net_profit'], 0) }}
            </p>
            <a href="{{ route('admin.expenses.index') }}" class="text-xs sm:text-sm font-extrabold text-pink-600 group-hover:underline flex items-center gap-1">
                <span>Expense & Accounts</span>
                <span>→</span>
            </a>
        </div>

    </div>
    @endif

    <!-- 2. Financial Intelligence & Business Cashflow Overview Card -->
    <div class="bg-gradient-to-br from-[#0A1128] via-[#141E38] to-[#0A1128] rounded-3xl p-6 sm:p-8 text-white border-2 border-slate-800 shadow-2xl space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-white/10 pb-5">
            <div class="space-y-1">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-pink-500/20 text-pink-300 text-xs font-extrabold">
                    <svg class="w-4 h-4 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>FINANCIAL & REVENUE INTELLIGENCE</span>
                </div>
                <h3 class="font-heading font-black text-xl sm:text-2xl text-white">আয়, ব্যয় ও লাভ-ক্ষতির পূর্ণাঙ্গ হিসাব</h3>
                <p class="text-xs text-slate-300">কোর্স ফি এনরোলমেন্ট রাজস্ব, অফিস-ল্যাব পরিচালন ব্যয় এবং স্টুডেন্ট পে-আউটের সার্বিক সারসংক্ষেপ।</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.expenses.index') }}" class="px-4 py-2.5 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs transition-transform hover:scale-105 shadow-lg shadow-pink-500/30 flex items-center gap-1.5">
                    <span>+ খরচ ও হিসাব পরিচালনা</span>
                </a>
                <a href="{{ route('admin.invoices.index') }}" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-extrabold text-xs transition-colors border border-white/15">
                    ইনভয়েস সমূহ →
                </a>
            </div>
        </div>

        <!-- 4-Col Financial Breakdown Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Box 1: Total Revenue -->
            <div class="p-5 rounded-2xl bg-white/5 border border-white/10 space-y-2 hover:bg-white/10 transition-colors">
                <div class="flex items-center justify-between text-xs text-emerald-400 font-bold">
                    <span>মোট কোর্স ফি রাজস্ব (Revenue)</span>
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <p class="font-heading font-black text-2xl sm:text-3xl text-emerald-400 tracking-tight">
                    ৳ {{ number_format($stats['total_revenue'], 0) }}
                </p>
                <p class="text-[11px] text-slate-400">অনুমোদিত অ্যাডমিশন: {{ $stats['approved_enrollments'] }} টি</p>
            </div>

            <!-- Box 2: Total Expenses -->
            <div class="p-5 rounded-2xl bg-white/5 border border-white/10 space-y-2 hover:bg-white/10 transition-colors">
                <div class="flex items-center justify-between text-xs text-rose-400 font-bold">
                    <span>মোট অফিস ও ল্যাব ব্যয় (Expenses)</span>
                    <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>
                </div>
                <p class="font-heading font-black text-2xl sm:text-3xl text-rose-400 tracking-tight">
                    ৳ {{ number_format($stats['total_expenses'], 0) }}
                </p>
                <p class="text-[11px] text-slate-400">ভাড়া, ওয়াইফাই, সফটওয়্যার ও ইউটিলিটি</p>
            </div>

            <!-- Box 3: Net Profit Margin -->
            <div class="p-5 rounded-2xl bg-white/5 border border-white/10 space-y-2 hover:bg-white/10 transition-colors">
                <div class="flex items-center justify-between text-xs text-amber-300 font-bold">
                    <span>নীট লাভ / ক্যাশ ব্যালেন্স (Net Balance)</span>
                    <svg class="w-5 h-5 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="font-heading font-black text-2xl sm:text-3xl text-[#FFB800] tracking-tight">
                    ৳ {{ number_format($stats['net_profit'], 0) }}
                </p>
                <p class="text-[11px] text-slate-400">ব্যবসায়িক ক্যাশফ্লো উদ্বৃত্ত</p>
            </div>

            <!-- Box 4: Student Payouts -->
            <div class="p-5 rounded-2xl bg-white/5 border border-white/10 space-y-2 hover:bg-white/10 transition-colors">
                <div class="flex items-center justify-between text-xs text-cyan-300 font-bold">
                    <span>শিক্ষার্থী পে-আউট বিতরণ (Disbursed)</span>
                    <svg class="w-5 h-5 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>
                <p class="font-heading font-black text-2xl sm:text-3xl text-cyan-300 tracking-tight">
                    ৳ {{ number_format($stats['total_paid_out'], 0) }}
                </p>
                <p class="text-[11px] text-slate-400">বকেয়া উইথড্র: ৳ {{ number_format($stats['pending_payouts_amount'], 0) }}</p>
            </div>
        </div>
    </div>

    <!-- 3. Primary Operations Columns (Admissions vs Task Proofs) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8">
        
        @if(auth()->user()->isAdmin())
        <!-- Left: Recent Course Admission Requests (6 Cols) -->
        <div class="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-8 border-2 border-slate-200/90 shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b-2 border-slate-100 pb-5">
                <div>
                    <h3 class="font-heading font-black text-lg sm:text-xl text-slate-950">কোর্স ভর্তি আবেদন (Recent Admissions)</h3>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">ফি ভেরিফিকেশন ও স্টুডেন্ট কনফার্মেশন</p>
                </div>
                <a href="{{ route('admin.enrollments.index') }}" class="text-xs sm:text-sm font-black text-pink-600 hover:underline">সকল আবেদন ({{ $stats['total_enrollments'] }}) →</a>
            </div>

            <div class="space-y-3.5">
                @forelse($recentEnrollments as $enrollment)
                <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/80 hover:bg-white hover:border-pink-300 transition-all flex items-center justify-between gap-4">
                    <div class="space-y-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <p class="font-extrabold text-sm sm:text-base text-slate-950 truncate">{{ $enrollment->name }}</p>
                            @if($enrollment->status === 'approved')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800">Approved</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800">Pending</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-600 font-medium truncate">{{ $enrollment->course->title ?? 'All In One Freelancing Course' }}</p>
                        <p class="text-[11px] text-slate-500">{{ $enrollment->phone }} • <strong class="text-pink-600 font-heading font-black">৳ {{ number_format($enrollment->amount, 0) }}</strong> ({{ strtoupper($enrollment->payment_method) }})</p>
                    </div>

                    @if($enrollment->status === 'pending')
                    <form action="{{ route('admin.enrollments.approve', $enrollment->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-md transition-all shrink-0 hover:scale-105 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Approve</span>
                        </button>
                    </form>
                    @else
                    <span class="text-xs font-bold text-slate-400 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>ভর্তি নিশ্চিত</span>
                    </span>
                    @endif
                </div>
                @empty
                <div class="text-center py-10 text-sm text-slate-400 font-bold">কোনো নতুন ভর্তি আবেদন জমা হয়নি।</div>
                @endforelse
            </div>
        </div>
        @else
        <!-- Left for Manager -->
        <div class="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-8 border-2 border-slate-200/90 shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b-2 border-slate-100 pb-5">
                <div>
                    <h3 class="font-heading font-black text-lg sm:text-xl text-slate-950">ম্যানেজার অ্যাকশন হাব</h3>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">টাস্ক তৈরি ও ক্লাস শিডিউলিং</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-black bg-pink-100 text-pink-800">ম্যানেজার একাউন্ট</span>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('admin.micro-jobs.index') }}" class="p-6 rounded-3xl bg-slate-50 hover:bg-pink-50/40 border-2 border-slate-200/90 hover:border-pink-300 transition-all space-y-3 block">
                    <div class="w-12 h-12 rounded-2xl bg-[#E11D74] text-white flex items-center justify-center font-bold shadow-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h4 class="font-heading font-black text-base text-slate-900">টাস্ক ক্যাটালগ</h4>
                    <p class="text-xs text-slate-500">নতুন প্র্যাকটিস মাইক্রো-টাস্ক যুক্ত বা এডিট করুন।</p>
                </a>
                <a href="{{ route('admin.live-classes.index') }}" class="p-6 rounded-3xl bg-slate-50 hover:bg-pink-50/40 border-2 border-slate-200/90 hover:border-pink-300 transition-all space-y-3 block">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center font-bold shadow-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </div>
                    <h4 class="font-heading font-black text-base text-slate-900">ফ্রি সেমিনার ও ক্লাস</h4>
                    <p class="text-xs text-slate-500">নতুন সেমিনার শিডিউল ও গুগল মিট লিংক আপডেট করুন।</p>
                </a>
            </div>
        </div>
        @endif

        <!-- Right: Task Proof Submissions (6 Cols) -->
        <div class="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-8 border-2 border-slate-200/90 shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b-2 border-slate-100 pb-5">
                <div>
                    <h3 class="font-heading font-black text-lg sm:text-xl text-slate-950">শিক্ষার্থীদের টাস্ক প্রুফ (Task Submissions)</h3>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">মাইক্রো-টাস্ক জমা যাচাই ও রিওয়ার্ড প্রদান</p>
                </div>
                <a href="{{ route('admin.submissions.index') }}" class="text-xs sm:text-sm font-black text-pink-600 hover:underline">সকল প্রুফ ({{ $stats['pending_submissions'] }} পেন্ডিং) →</a>
            </div>

            <div class="space-y-3.5">
                @forelse($pendingSubmissions as $submission)
                <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/80 hover:bg-white hover:border-pink-300 transition-all flex items-center justify-between gap-4">
                    <div class="space-y-1 min-w-0">
                        <p class="font-extrabold text-sm sm:text-base text-slate-950 truncate">{{ $submission->user->name ?? 'Student' }}</p>
                        <p class="text-xs text-slate-600 font-medium truncate">{{ $submission->job->title ?? 'Task' }}</p>
                        <p class="text-xs text-emerald-700 font-heading font-black">রিওয়ার্ড: ৳ {{ number_format($submission->job->reward_amount ?? 0, 0) }}</p>
                    </div>
                    <form action="{{ route('admin.submissions.approve', $submission->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-black text-xs shadow-md transition-all shrink-0 hover:scale-105">
                            Verify & Pay
                        </button>
                    </form>
                </div>
                @empty
                <div class="text-center py-10 text-sm text-slate-400 font-bold">এই মুহূর্তে কোনো পেন্ডিং টাস্ক প্রুফ নেই।</div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- 4. Cashflow Details (Recent Expenses & Recent Invoices) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8">
        
        <!-- Left: Recent Expenses (6 Cols) -->
        <div class="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-8 border-2 border-slate-200/90 shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b-2 border-slate-100 pb-5">
                <div>
                    <h3 class="font-heading font-black text-lg sm:text-xl text-slate-950">সাম্প্রতিক অফিস ও ল্যাব ব্যয় (Expenses)</h3>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">ভাউচার ও ক্যাটাগরিভিত্তিক খরচের খতিয়ান</p>
                </div>
                <a href="{{ route('admin.expenses.index') }}" class="text-xs sm:text-sm font-black text-pink-600 hover:underline">সকল খরচ →</a>
            </div>

            <div class="space-y-3">
                @forelse($recentExpenses as $expense)
                <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/70 flex items-center justify-between gap-4">
                    <div class="space-y-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded-lg bg-pink-100 text-pink-800 text-[10px] font-black">{{ $expense->category }}</span>
                            <span class="text-xs text-slate-400 font-medium">{{ $expense->voucher_no }}</span>
                        </div>
                        <p class="font-bold text-xs sm:text-sm text-slate-900 truncate">{{ $expense->title }}</p>
                        <p class="text-[11px] text-slate-500">{{ $expense->expense_date?->format('d M, Y') }} • মাধ্যম: {{ $expense->payment_method ?? 'Cash/Bank' }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="font-heading font-black text-sm sm:text-base text-rose-600">- ৳ {{ number_format($expense->amount, 0) }}</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-sm text-slate-400 font-bold">কোনো খরচের রেকর্ড পাওয়া যায়নি।</div>
                @endforelse
            </div>
        </div>

        <!-- Right: Recent Invoices & Receipts (6 Cols) -->
        <div class="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-8 border-2 border-slate-200/90 shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b-2 border-slate-100 pb-5">
                <div>
                    <h3 class="font-heading font-black text-lg sm:text-xl text-slate-950">কোর্স ফি ইনভয়েস ও রসিদ (Invoices)</h3>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">ভেরিফাইড পেমেন্ট ও মানি রিসিট</p>
                </div>
                <a href="{{ route('admin.invoices.index') }}" class="text-xs sm:text-sm font-black text-pink-600 hover:underline">সকল ইনভয়েস →</a>
            </div>

            <div class="space-y-3">
                @forelse($recentInvoices as $invoice)
                <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/70 flex items-center justify-between gap-4">
                    <div class="space-y-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded-lg bg-emerald-100 text-emerald-800 text-[10px] font-black uppercase">{{ $invoice->status }}</span>
                            <span class="text-xs text-slate-400 font-medium">{{ $invoice->invoice_no }}</span>
                        </div>
                        <p class="font-bold text-xs sm:text-sm text-slate-900 truncate">{{ $invoice->customer_name }}</p>
                        <p class="text-[11px] text-slate-500">{{ $invoice->created_at?->format('d M, Y') }} • {{ $invoice->customer_email }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="font-heading font-black text-sm sm:text-base text-emerald-600">+ ৳ {{ number_format($invoice->amount, 0) }}</p>
                        <a href="{{ route('invoices.show', $invoice->invoice_no) }}" target="_blank" class="text-[11px] text-pink-600 font-bold hover:underline block">
                            ভিউ রসিদ ↗
                        </a>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-sm text-slate-400 font-bold">কোনো ইনভয়েস পাওয়া যায়নি।</div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- 5. Registered Students & Active Micro-Jobs -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8">
        
        <!-- Left: Recent Registered Students (6 Cols) -->
        <div class="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-8 border-2 border-slate-200/90 shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b-2 border-slate-100 pb-5">
                <div>
                    <h3 class="font-heading font-black text-lg sm:text-xl text-slate-950">নতুন শিক্ষার্থী (Recent Students)</h3>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">রেজিস্ট্রেশন ও ১-ক্লিক ডিরেক্ট লগইন</p>
                </div>
                <a href="{{ route('admin.students.index') }}" class="text-xs sm:text-sm font-black text-pink-600 hover:underline">সকল শিক্ষার্থী ({{ $stats['total_students'] }}) →</a>
            </div>

            <div class="space-y-3">
                @forelse($recentStudents as $st)
                <div class="p-3.5 rounded-2xl bg-slate-50/70 border border-slate-200/70 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-[#0A1128] text-white flex items-center justify-center font-black text-sm shrink-0">
                            {{ substr($st->name, 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <p class="font-extrabold text-xs sm:text-sm text-slate-950 truncate">{{ $st->name }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ $st->phone ?: $st->email }}</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.students.login-as', $st->id) }}" class="px-3.5 py-1.5 rounded-xl bg-pink-50 hover:bg-pink-100 text-pink-700 text-xs font-black shrink-0 transition-colors">
                        1-Click Login ↗
                    </a>
                </div>
                @empty
                <div class="text-center py-6 text-sm text-slate-400 font-bold">কোনো শিক্ষার্থী পাওয়া যায়নি।</div>
                @endforelse
            </div>
        </div>

        <!-- Right: Active Micro Jobs (6 Cols) -->
        <div class="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-8 border-2 border-slate-200/90 shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b-2 border-slate-100 pb-5">
                <div>
                    <h3 class="font-heading font-black text-lg sm:text-xl text-slate-950">চলমান মাইক্রো-জব (Active Micro-Tasks)</h3>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">শিক্ষার্থীদের প্র্যাকটিস ও রিয়েল ইনকাম টাস্ক</p>
                </div>
                <a href="{{ route('admin.micro-jobs.index') }}" class="text-xs sm:text-sm font-black text-pink-600 hover:underline">ম্যানেজ টাস্ক ({{ $stats['active_jobs'] }}) →</a>
            </div>

            <div class="space-y-3">
                @forelse($topMicroJobs as $job)
                <div class="p-3.5 rounded-2xl bg-slate-50/70 border border-slate-200/70 flex items-center justify-between gap-3">
                    <div class="space-y-1 min-w-0">
                        <p class="font-extrabold text-xs sm:text-sm text-slate-950 truncate">{{ $job->title }}</p>
                        <p class="text-[11px] text-slate-500 font-medium">ক্যাটাগরি: <span class="font-bold text-slate-700">{{ $job->category }}</span> • স্লট: {{ $job->completed_slots }}/{{ $job->total_slots }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="font-heading font-black text-xs sm:text-sm text-emerald-600">৳ {{ number_format($job->reward_amount, 0) }}</span>
                    </div>
                </div>
                @empty
                <div class="text-center py-6 text-sm text-slate-400 font-bold">কোনো সক্রিয় মাইক্রো-জব নেই।</div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Agency Gigs & Fiverr Catalog Management Strip -->
    <div class="p-6 rounded-3xl bg-gradient-to-r from-slate-900 via-pink-950 to-slate-900 text-white border-2 border-pink-500/30 shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-pink-600 to-rose-500 text-white flex items-center justify-center font-bold text-xl shadow-lg shrink-0">
                💎
            </div>
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <h3 class="font-heading font-black text-lg sm:text-xl text-white">Fiverr-স্টাইল এজেন্সি গিগ ও ৩-টিয়ার প্যাকেজ ম্যানেজার</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-pink-500/30 text-pink-300 border border-pink-500/40">Fiverr 3-Tier Catalog</span>
                </div>
                <p class="text-xs text-slate-300">
                    ওয়েবসাইটে প্রদর্শিত এজেন্সি গিগগুলোর Basic, Standard ও Premium ৩টি প্যাকেজের নাম, মূল্য, ডেলিভারি দিন, রিভিশন ও পোর্টফোলিও ছবি কন্ট্রোল করুন।
                </p>
            </div>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('services') }}" target="_blank"
               class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs transition-colors flex items-center gap-1.5 border border-white/20">
                <span>ওয়েবসাইটে লাইভ গিগ</span>
                <span class="text-pink-400">↗</span>
            </a>
            <a href="{{ route('admin.agency-services.index') }}" 
               class="px-5 py-2.5 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-black text-xs shadow-lg shadow-pink-500/25 transition-all flex items-center gap-2 hover:scale-105">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span>গিগ ও প্যাকেজ কন্ট্রোল করুন →</span>
            </a>
        </div>
    </div>

    <!-- 6. Campus & System Telemetry Info Strip -->
    <div class="p-6 rounded-3xl bg-slate-100/90 border-2 border-slate-200/90 flex flex-col md:flex-row md:items-center justify-between gap-4 text-xs font-semibold text-slate-700">
        <div class="flex items-center gap-3">
            <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
            <div>
                <strong class="text-slate-950">Morning-IT Campus:</strong> Chapainawabganj Sadar, Rajshahi Division • <strong>Hotline:</strong> 01707240307
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-4 text-[11px] text-slate-500">
            <span>UddoktaPay: <strong class="text-emerald-700">Active</strong></span>
            <span>•</span>
            <span>Newsletter Leads: <strong class="text-slate-900">{{ $stats['total_subscribers'] }} Subscribers</strong></span>
            <span>•</span>
            <span>Support Tickets: <strong class="text-slate-900">{{ $stats['open_tickets'] }} Open</strong></span>
        </div>
    </div>

</div>
@endsection
