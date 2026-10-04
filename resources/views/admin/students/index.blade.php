@extends('layouts.admin')

@section('title', 'Student Accounts & Approvals — Morning-IT Admin')

@section('content')
<div class="space-y-6" x-data="{ 
    passModal: false, 
    resetStudentId: null, 
    resetStudentName: '', 
    resetStudentEmail: '', 
    actionUrl: '',
    nidModal: false,
    nidLoading: false,
    nidStudent: null,
    nidError: '',
    zoomImage: null,
    copiedField: null,
    credModal: {{ session('new_student_credentials') ? 'true' : 'false' }},
    async openNidModal(id) {
        this.nidModal = true;
        this.nidLoading = true;
        this.nidStudent = null;
        this.nidError = '';
        this.zoomImage = null;
        try {
            const res = await fetch('{{ url('/admin/students') }}/' + id + '/nid-data');
            const data = await res.json();
            if (data.success && data.student) {
                this.nidStudent = data.student;
            } else {
                this.nidError = data.message || 'এনআইডি তথ্য লোড করা সম্ভব হয়নি।';
            }
        } catch (err) {
            this.nidError = 'সার্ভারের সাথে সংযোগ স্থাপন করা যায়নি।';
        } finally {
            this.nidLoading = false;
        }
    },
    copyText(text, field) {
        if (!text) return;
        navigator.clipboard.writeText(text);
        this.copiedField = field;
        setTimeout(() => { if (this.copiedField === field) this.copiedField = null; }, 2000);
    }
}">

    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <span>Admin</span>
                <span>/</span>
                <span class="text-pink-600">Students</span>
            </div>
            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 tracking-tight">Student Accounts & Approvals</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Manage registered students, instant 1-click access to student learning accounts, verify approvals and wallet balances.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- Create New Student Button -->
            <a href="{{ route('admin.students.create') }}" 
               class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-indigo-600 to-pink-600 hover:from-indigo-700 hover:to-pink-700 text-white font-extrabold text-xs shadow-md shadow-pink-500/20 transition-all flex items-center gap-2 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                <span>+ নতুন শিক্ষার্থী তৈরি করুন</span>
            </a>

            <!-- Quick Access Help Badge -->
            <div class="flex items-center gap-2 bg-pink-50/70 border border-pink-200/70 px-4 py-2.5 rounded-2xl shrink-0">
                <span class="w-8 h-8 rounded-xl bg-[#E11D74] text-white flex items-center justify-center text-sm shadow-md shadow-pink-500/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </span>
                <div>
                    <p class="text-xs font-extrabold text-slate-800">1-Click Direct Access</p>
                    <p class="text-[11px] text-pink-700">Click "Login as Student" on any row to test or view their dashboard</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 Summary Metric Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- Total Students -->
        <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex items-center gap-4 hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Students</span>
                <p class="font-heading font-black text-2xl text-slate-900 tracking-tight">{{ $stats['total'] ?? $students->total() }}</p>
            </div>
        </div>

        <!-- Active Students -->
        <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex items-center gap-4 hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Active & Verified</span>
                <p class="font-heading font-black text-2xl text-emerald-600 tracking-tight">{{ $stats['active'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Pending Approval -->
        <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex items-center gap-4 hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Pending Approval</span>
                <p class="font-heading font-black text-2xl text-amber-600 tracking-tight">{{ $stats['pending'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Total Wallet Balance -->
        <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex items-center gap-4 hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-2xl bg-pink-50 text-pink-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Student Balance</span>
                <p class="font-heading font-black text-xl text-pink-600 tracking-tight">৳ {{ number_format($stats['total_balance'] ?? 0, 2) }}</p>
            </div>
        </div>

    </div>

    <!-- Search, Filters, and Table Container -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        
        <!-- Filter and Search Bar -->
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            
            <!-- Filter Pills -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0">
                <a href="{{ route('admin.students.index') }}" 
                   class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all {{ !request('status') || request('status') === 'all' ? 'bg-[#0A1128] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    All ({{ $stats['total'] ?? 0 }})
                </a>
                <a href="{{ route('admin.students.index', ['status' => 'active', 'search' => request('search')]) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all {{ request('status') === 'active' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
                    Active & Approved ({{ $stats['active'] ?? 0 }})
                </a>
                <a href="{{ route('admin.students.index', ['status' => 'pending', 'search' => request('search')]) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all {{ request('status') === 'pending' || request('status') === 'inactive' ? 'bg-amber-500 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-amber-50 hover:text-amber-700' }}">
                    Pending Approval ({{ $stats['pending'] ?? 0 }})
                </a>
                @if(($stats['suspended'] ?? 0) > 0)
                <a href="{{ route('admin.students.index', ['status' => 'suspended', 'search' => request('search')]) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all {{ request('status') === 'suspended' ? 'bg-rose-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-rose-50 hover:text-rose-700' }}">
                    Suspended ({{ $stats['suspended'] ?? 0 }})
                </a>
                @endif
            </div>

            <!-- Search Bar -->
            <form method="GET" action="{{ route('admin.students.index') }}" class="flex items-center gap-2">
                @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="relative min-w-[240px] sm:min-w-[300px]">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:outline-none focus:bg-white focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 transition-all">
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-[#0A1128] hover:bg-pink-600 text-white font-extrabold text-xs shadow-sm transition-all shrink-0">
                    Search
                </button>
                @if(request('search') || request('status'))
                <a href="{{ route('admin.students.index') }}" class="p-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition-all flex items-center justify-center" title="Reset Filters">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
                @endif
            </form>

        </div>

        <!-- Table Content (Clean Single-Line Layout) -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs whitespace-nowrap">
                <thead class="bg-slate-50/90 border-b border-slate-200/80 text-slate-500 font-extrabold uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-4 px-5">Student Information</th>
                        <th class="py-4 px-5">Contact Details</th>
                        <th class="py-4 px-5">Wallet Balance</th>
                        <th class="py-4 px-5">Joined Date</th>
                        <th class="py-4 px-5">Status</th>
                        <th class="py-4 px-5 text-right">Quick Access & Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($students as $student)
                    <tr class="hover:bg-pink-50/40 transition-colors group">
                        
                        <!-- Student Info (Single Line: Avatar + Name + ID) -->
                        <td class="py-4 px-5 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-[#F37021] to-[#FFAA33] text-white flex items-center justify-center font-heading font-extrabold text-sm shadow-sm shrink-0">
                                    {{ substr($student->name, 0, 1) }}
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-sm text-slate-900 group-hover:text-pink-600 transition-colors">{{ $student->name }}</span>
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-extrabold">#{{ $student->id }}</span>
                                    @if($student->is_nid_verified || $student->nid_number)
                                    <button type="button" 
                                            @click="openNidModal({{ $student->id }})"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg bg-emerald-50 hover:bg-emerald-100/90 text-emerald-800 border border-emerald-300 hover:border-emerald-400 text-[10.5px] font-black transition-all shadow-xs cursor-pointer group/nid" 
                                            title="স্মার্ট এনআইডি যাচাইকৃত — বিস্তারিত ও কার্ড দেখতে ক্লিক করুন">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        <span class="text-emerald-600 font-bold">✓ NID:</span>
                                        <span class="font-mono font-black text-slate-900 group-hover/nid:text-emerald-900 tracking-tight">{{ $student->nid_number ?: 'Verified' }}</span>
                                    </button>
                                    @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 border border-indigo-200 text-[10px] font-black" title="অ্যাডমিন প্যানেল থেকে NID ছাড়া সরাসরি তৈরি ও অনুমোদিত">
                                        <span>⚡ অ্যাডমিন ক্রিয়েটেড</span>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <!-- Contact Details (Single Line: Email • Phone • WA) -->
                        <td class="py-4 px-5 whitespace-nowrap text-slate-600">
                            <div class="flex items-center gap-2.5">
                                <span class="text-slate-800 font-semibold text-xs flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    {{ $student->email }}
                                </span>
                                <span class="text-slate-300">•</span>
                                <span class="text-slate-700 text-xs font-semibold flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    {{ $student->whatsapp ?: ($student->phone ?? 'N/A') }}
                                </span>
                                @if($student->clean_whatsapp)
                                <a href="{{ $student->whatsapp_link }}" target="_blank" title="WhatsApp এ মেসেজ পাঠান"
                                   class="px-1.5 py-0.5 rounded bg-emerald-100 hover:bg-emerald-200 text-emerald-800 text-[10px] font-extrabold flex items-center gap-0.5 transition-colors">
                                    <span>WA</span>
                                </a>
                                @endif
                            </div>
                        </td>

                        <!-- Wallet Balance (Single Line) -->
                        <td class="py-4 px-5 whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-emerald-50 border border-emerald-200/80">
                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <span class="font-heading font-black text-emerald-700 text-xs">
                                    ৳ {{ number_format($student->wallet->balance ?? 0, 2) }}
                                </span>
                            </div>
                        </td>

                        <!-- Registered On (Single Line: Date • Time) -->
                        <td class="py-4 px-5 whitespace-nowrap text-slate-600 text-xs">
                            <span class="font-bold text-slate-800">{{ $student->created_at->format('M d, Y') }}</span>
                            <span class="text-slate-400 text-[11px] ml-1">({{ $student->created_at->format('h:i A') }})</span>
                        </td>

                        <!-- Status (Single Line Badge) -->
                        <td class="py-4 px-5 whitespace-nowrap">
                            @if(!$student->is_active)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    <span>Suspended</span>
                                </span>
                            @elseif(!$student->is_approved)
                                <div class="inline-flex flex-col gap-1 items-start">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-amber-50 text-amber-900 border border-amber-300 shadow-xs">
                                        <span class="relative flex h-2 w-2">
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                                        </span>
                                        <span>Pending Approval</span>
                                    </span>
                                    <span class="text-[10px] font-bold {{ $student->is_nid_verified ? 'text-emerald-700' : 'text-slate-500' }} flex items-center gap-1 pl-1">
                                        @if($student->is_nid_verified)
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span>NID ভেরিফাইড • অনুমোদন বাকি</span>
                                        @else
                                            <span>ম্যানুয়াল অনুমোদন বাকি</span>
                                        @endif
                                    </span>
                                </div>
                            @else
                                <div class="inline-flex flex-col gap-1 items-start">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Approved & Active</span>
                                    </span>
                                    <span class="text-[10px] text-slate-500 font-semibold pl-1">
                                        ✓ ম্যানুয়ালি অনুমোদিত
                                    </span>
                                </div>
                            @endif
                        </td>

                        <!-- Quick Access & Action Buttons (Single Line Flex) -->
                        <td class="py-4 px-5 whitespace-nowrap text-right">
                            <div class="inline-flex items-center justify-end gap-2">
                                
                                <!-- 1-Click Login As Student Button -->
                                <a href="{{ route('admin.students.login-as', $student->id) }}" 
                                   class="px-3.5 py-1.5 rounded-xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-extrabold text-xs shadow-sm transition-all flex items-center gap-1.5 shrink-0" 
                                   title="Instantly login to this student's account">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                    <span>Login as Student</span>
                                </a>

                                <!-- Reset / Set Password Modal Trigger -->
                                <button type="button" 
                                        @click="resetStudentId = {{ $student->id }}; resetStudentName = '{{ addslashes($student->name) }}'; resetStudentEmail = '{{ addslashes($student->email) }}'; actionUrl = '{{ route('admin.students.password', $student->id) }}'; passModal = true"
                                        class="px-2.5 py-1.5 rounded-xl border border-slate-200 hover:border-pink-500 hover:text-pink-600 bg-white text-slate-700 text-xs font-bold transition-all flex items-center gap-1 shrink-0" 
                                        title="পাসওয়ার্ড পরিবর্তন বা রিসেট করুন">
                                    <svg class="w-3.5 h-3.5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                    <span>Reset Pass</span>
                                </button>

                                <!-- NID Card Superpower Button -->
                                @if($student->is_nid_verified || $student->nid_number || $student->nid_front_path)
                                <button type="button" 
                                        @click="openNidModal({{ $student->id }})"
                                        class="px-2.5 py-1.5 rounded-xl border border-emerald-300 hover:border-emerald-500 hover:bg-emerald-50 bg-emerald-50/70 text-emerald-800 text-xs font-bold transition-all flex items-center gap-1.5 shrink-0 shadow-xs" 
                                        title="শিক্ষার্থীর এনআইডি কার্ড ও ভেরিফিকেশন তথ্য দেখুন (Admin Superpower)">
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                                    <span>NID Card</span>
                                </button>
                                @endif

                                <!-- Manual Approve Button (For Pending Students) -->
                                @if(!$student->is_approved && $student->is_active)
                                <form action="{{ route('admin.students.approve', $student->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-md shadow-emerald-600/20 transition-all flex items-center gap-1.5 shrink-0"
                                            title="Click to manually approve this student account and unlock features">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>Approve</span>
                                    </button>
                                </form>
                                @endif

                                <!-- Suspend / Reactivate Action -->
                                @if($student->is_active)
                                    @if($student->is_approved)
                                    <form action="{{ route('admin.students.toggle-active', $student->id) }}" method="POST" class="inline" onsubmit="return confirm('আপনি কি নিশ্চিত যে শিক্ষার্থী {{ $student->name }}-এর একাউন্ট সাময়িকভাবে স্থগিত (Suspend) করতে চান?');">
                                        @csrf
                                        <button type="submit" 
                                                class="px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-rose-50 hover:border-rose-300 hover:text-rose-700 text-slate-700 text-xs font-bold transition-all shrink-0"
                                                title="Suspend student account">
                                            <span>Suspend</span>
                                        </button>
                                    </form>
                                    @endif
                                @else
                                <form action="{{ route('admin.students.toggle-active', $student->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition-all shrink-0"
                                            title="Reactivate suspended account">
                                        <span>Reactivate</span>
                                    </button>
                                </form>
                                @endif

                                <!-- Delete -->
                                <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove student {{ $student->name }}?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-xl text-rose-500 hover:bg-rose-50 hover:text-rose-700 text-xs font-bold transition-colors" title="Delete Student">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center">
                            <div class="max-w-xs mx-auto space-y-2">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                                    <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                </div>
                                <p class="text-slate-800 font-bold text-sm">কোনো স্টুডেন্ট অ্যাকাউন্ট পাওয়া যায়নি</p>
                                <p class="text-xs text-slate-400">ফিল্টার বা সার্চ কি-ওয়ার্ড পরিবর্তন করে আবার চেষ্টা করুন।</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($students->hasPages())
        <div class="p-5 border-t border-slate-100">
            {{ $students->links() }}
        </div>
        @endif

    </div>

    <!-- Password Reset Modal for Admin -->
    <div x-show="passModal" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
         style="display: none;">
        
        <div @click.away="passModal = false" class="bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl border border-slate-200 space-y-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-pink-100 text-[#E11D74] flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    </div>
                    <h3 class="font-heading font-black text-lg text-slate-950">শিক্ষার্থীর পাসওয়ার্ড রিসেট</h3>
                </div>
                <button @click="passModal = false" class="p-1 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                <p class="text-xs text-slate-500">শিক্ষার্থী: <strong class="text-slate-900" x-text="resetStudentName"></strong></p>
                <p class="text-xs text-slate-500 font-mono">ইমেইল: <span class="text-pink-600 font-bold" x-text="resetStudentEmail"></span></p>
            </div>

            <!-- Option 1: Admin Direct Password Change -->
            <form :action="actionUrl" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-700 block">নতুন পাসওয়ার্ড নির্ধারণ করুন (কমপক্ষে ৬ অক্ষর)</label>
                    <input type="password" name="password" required placeholder="••••••••" 
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-700 block">পুনরায় পাসওয়ার্ড নিশ্চিত করুন</label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••" 
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500">
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="passModal = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100">
                        বাতিল
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-xs shadow-md shadow-pink-500/20">
                        পাসওয়ার্ড সেভ করুন
                    </button>
                </div>
            </form>

            <!-- Option 2: Send Reset Link to Student's Email -->
            <div class="pt-3 border-t border-slate-100 text-center">
                <form action="{{ route('password.email') }}" method="POST">
                    @csrf
                    <input type="hidden" name="email" :value="resetStudentEmail">
                    <button type="submit" class="text-xs text-pink-600 font-bold hover:underline flex items-center justify-center gap-1.5 mx-auto">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>অথবা শিক্ষার্থীর ইমেইলে পাসওয়ার্ড রিসেট লিংক পাঠান</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- NID Card & Student Verification Audit Modal (Admin Superpower) -->
    <div x-show="nidModal" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/75 backdrop-blur-md flex items-center justify-center p-3 sm:p-6"
         style="display: none;"
         @keydown.escape.window="if(zoomImage) { zoomImage = null; } else { nidModal = false; }">
        
        <div @click.away="if(!zoomImage) nidModal = false" 
             class="bg-white rounded-3xl max-w-4xl w-full shadow-2xl border border-slate-200/80 overflow-hidden flex flex-col max-h-[92vh]">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-gradient-to-r from-slate-950 via-[#0A1128] to-slate-900 text-white flex items-center justify-between border-b border-slate-800 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-emerald-500 to-teal-400 text-white flex items-center justify-center shadow-lg shadow-emerald-500/25 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-heading font-black text-lg text-white tracking-tight">স্মার্ট এনআইডি ও ভেরিফিকেশন প্রোফাইল</h3>
                            <span class="px-2 py-0.5 rounded-md bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-[10px] font-black uppercase tracking-wider">Admin Superpower</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-0.5">Automated Bangladeshi Smart NID Verification & Identity Audit</p>
                    </div>
                </div>
                <button @click="nidModal = false" class="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-white/10 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <div class="p-5 sm:p-7 overflow-y-auto space-y-6">

                <!-- Loading State -->
                <div x-show="nidLoading" class="py-16 text-center space-y-3">
                    <div class="w-10 h-10 border-4 border-emerald-500 border-t-transparent rounded-full animate-spin mx-auto"></div>
                    <p class="text-xs font-bold text-slate-600">শিক্ষার্থীর এনআইডি তথ্য ও কার্ড লোড হচ্ছে...</p>
                </div>

                <!-- Error State -->
                <div x-show="!nidLoading && nidError" class="p-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-center space-y-2">
                    <p class="text-sm font-bold" x-text="nidError"></p>
                    <button @click="nidModal = false" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold">বন্ধ করুন</button>
                </div>

                <!-- Content State -->
                <template x-if="!nidLoading && nidStudent">
                    <div class="space-y-6">
                        
                        <!-- Top Info Banner & Identity Grid -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-emerald-50 via-teal-50/40 to-emerald-50 border border-emerald-200/90 shadow-xs">
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                
                                <!-- Student Name & ID -->
                                <div>
                                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">শিক্ষার্থীর নাম ও যোগাযোগ</p>
                                    <p class="text-sm font-black text-slate-900 mt-0.5 flex items-center gap-1.5">
                                        <span x-text="nidStudent.name"></span>
                                        <span class="px-1.5 py-0.2 rounded bg-slate-200/80 text-slate-700 text-[10px] font-extrabold" x-text="'#' + nidStudent.id"></span>
                                    </p>
                                    <p class="text-[11px] text-slate-600 truncate mt-0.5" x-text="nidStudent.email"></p>
                                    <p class="text-[11px] text-slate-500 font-semibold" x-text="nidStudent.phone"></p>
                                </div>

                                <!-- Official Smart NID No -->
                                <div class="bg-white/80 p-3 rounded-xl border border-emerald-200/70">
                                    <div class="flex items-center justify-between">
                                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">স্মার্ট এনআইডি নম্বর</p>
                                        <button type="button" @click="copyText(nidStudent.nid_number, 'nid')" 
                                                class="text-[10px] text-emerald-700 hover:text-emerald-900 font-extrabold flex items-center gap-0.5 cursor-pointer">
                                            <span x-text="copiedField === 'nid' ? '✓ কপি হয়েছে!' : 'কপি'"></span>
                                        </button>
                                    </div>
                                    <p class="text-base font-mono font-black text-emerald-700 mt-0.5 tracking-tight" x-text="nidStudent.nid_number || 'N/A'"></p>
                                    <p class="text-[10px] text-slate-500 font-medium">১০-সংখ্যার স্মার্ট এনআইডি</p>
                                </div>

                                <!-- PIN / Barcode No -->
                                <div class="bg-white/80 p-3 rounded-xl border border-emerald-200/70">
                                    <div class="flex items-center justify-between">
                                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">কার্ড পিন (Barcode PIN)</p>
                                        <button type="button" @click="copyText(nidStudent.nid_pin, 'pin')" 
                                                class="text-[10px] text-emerald-700 hover:text-emerald-900 font-extrabold flex items-center gap-0.5 cursor-pointer">
                                            <span x-text="copiedField === 'pin' ? '✓ কপি হয়েছে!' : 'কপি'"></span>
                                        </button>
                                    </div>
                                    <p class="text-sm font-mono font-bold text-slate-800 mt-0.5" x-text="nidStudent.nid_pin || 'N/A'"></p>
                                    <p class="text-[10px] text-slate-500 font-medium">Decoded from PDF417</p>
                                </div>

                                <!-- Date of Birth & Status -->
                                <div>
                                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">যাচাইকৃত জন্ম তারিখ (DOB)</p>
                                    <p class="text-sm font-bold text-slate-900 mt-0.5 flex items-center gap-1.5">
                                        <span x-text="nidStudent.nid_dob || nidStudent.dob || 'N/A'"></span>
                                        <span class="px-1.5 py-0.2 rounded bg-emerald-100 text-emerald-800 text-[10px] font-extrabold">✓ Match OK</span>
                                    </p>
                                    <p class="text-[10px] text-slate-500 mt-0.5" x-text="'ভেরিফাইড: ' + (nidStudent.nid_verified_at || 'N/A')"></p>
                                </div>

                            </div>
                        </div>

                        <!-- Manual Approval Status & Action Banner -->
                        <div class="p-4 sm:p-5 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-all"
                             :class="nidStudent.is_approved ? 'bg-emerald-50/90 border-2 border-emerald-300 text-emerald-950' : 'bg-gradient-to-r from-amber-50 via-orange-50/40 to-amber-50 border-2 border-amber-300 text-amber-950'">
                            <div class="flex items-start sm:items-center gap-3.5">
                                <div class="w-11 h-11 rounded-2xl flex items-center justify-center shrink-0 shadow-sm"
                                     :class="nidStudent.is_approved ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-white shadow-amber-500/30'">
                                    <template x-if="nidStudent.is_approved">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </template>
                                    <template x-if="!nidStudent.is_approved">
                                        <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    </template>
                                </div>
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-2">
                                        <h4 class="font-heading font-black text-sm" 
                                            x-text="nidStudent.is_approved ? '✓ অ্যাকাউন্টটি ম্যানুয়ালি অনুমোদিত ও সক্রিয়' : '⚠️ NID ভেরিফাইড • ম্যানুয়াল অনুমোদন বাকি'"></h4>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase"
                                              :class="nidStudent.is_approved ? 'bg-emerald-200 text-emerald-900' : 'bg-amber-200 text-amber-900'"
                                              x-text="nidStudent.is_approved ? 'Approved' : 'Pending Manual Approval'"></span>
                                    </div>
                                    <p class="text-xs opacity-80" 
                                       x-text="nidStudent.is_approved ? 'শিক্ষার্থীর ড্যাশবোর্ডে মাইক্রো জব, লাইভ ক্লাস এবং সকল অভ্যন্তরীণ ফিচার আনলক রয়েছে।' : 'অ্যাডমিন অনুমোদন সম্পন্ন করার পরেই কেবল শিক্ষার্থী ড্যাশবোর্ড থেকে মাইক্রো জব ও লাইভ ক্লাসের এক্সেস পাবে।'"></p>
                                </div>
                            </div>
                            <template x-if="!nidStudent.is_approved">
                                <form :action="'{{ url('/admin/students') }}/' + nidStudent.id + '/approve'" method="POST" class="shrink-0">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-lg shadow-emerald-600/25 transition-all transform hover:scale-105 flex items-center justify-center gap-2 cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>ম্যানুয়ালি অনুমোদন করুন (Approve)</span>
                                    </button>
                                </form>
                            </template>
                        </div>

                        <!-- Card Images Section -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="font-heading font-black text-sm text-slate-900">এনআইডি কার্ড ডকুমেন্টস (Front & Back)</h4>
                                    <p class="text-[11px] text-slate-500">সুরক্ষিত ও অপ্টিমাইজড WebP ফরম্যাটে সংরক্ষিত (Zero Server Bloat)</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[10.5px] font-bold">
                                    কার্ডের ছবিতে ক্লিক করে ফুলস্ক্রিন জুম দেখুন
                                </span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                
                                <!-- Front Side Card -->
                                <div class="bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden flex flex-col shadow-xs">
                                    <div class="px-4 py-2.5 bg-slate-100/90 border-b border-slate-200 flex items-center justify-between">
                                        <span class="text-xs font-extrabold text-slate-800 flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            <span>সামনের পাতা (Front Side — Photo & NID)</span>
                                        </span>
                                        <template x-if="nidStudent.has_front">
                                            <a :href="nidStudent.front_url" target="_blank" class="text-[11px] font-bold text-pink-600 hover:text-pink-700 flex items-center gap-1">
                                                <span>নতুন ট্যাবে দেখুন</span>
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                            </a>
                                        </template>
                                    </div>
                                    <div class="p-3 flex items-center justify-center min-h-[220px] bg-slate-900/5 relative group">
                                        <template x-if="nidStudent.has_front">
                                            <div class="relative cursor-pointer overflow-hidden rounded-xl w-full flex items-center justify-center"
                                                 @click="zoomImage = nidStudent.front_url">
                                                <img :src="nidStudent.front_url" 
                                                     alt="NID Front Side" 
                                                     class="max-h-[250px] w-auto object-contain rounded-xl shadow-md group-hover:scale-[1.02] transition-transform duration-200">
                                                <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center rounded-xl">
                                                    <span class="px-3.5 py-1.5 rounded-xl bg-white/95 text-slate-900 font-extrabold text-xs shadow-lg flex items-center gap-1.5">
                                                        <svg class="w-3.5 h-3.5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                                        <span>বড় করে দেখুন (Click to Zoom)</span>
                                                    </span>
                                                </div>
                                            </div>
                                        </template>
                                        <template x-if="!nidStudent.has_front">
                                            <div class="text-center p-8 space-y-1.5 text-slate-400">
                                                <svg class="w-9 h-9 mx-auto text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                <p class="text-xs font-bold text-slate-500">কার্ডের সামনের ছবি পাওয়া যায়নি</p>
                                                <p class="text-[10px] text-slate-400">এই শিক্ষার্থী ম্যানুয়ালি অনুমোদিত বা পুরাতন অ্যাকাউন্ট</p>
                                            </div>
                                        </template>
                                    </div>
                                    <div class="px-4 py-2 bg-white border-t border-slate-200/80 text-[11px] text-slate-500 flex items-center justify-between">
                                        <span>নাম, জন্ম তারিখ, ছবি ও এনআইডি নম্বর</span>
                                        <span class="font-mono text-emerald-600 font-bold">RapidOCR Verified</span>
                                    </div>
                                </div>

                                <!-- Back Side Card -->
                                <div class="bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden flex flex-col shadow-xs">
                                    <div class="px-4 py-2.5 bg-slate-100/90 border-b border-slate-200 flex items-center justify-between">
                                        <span class="text-xs font-extrabold text-slate-800 flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                                            <span>পেছনের পাতা (Back Side — PDF417 Barcode)</span>
                                        </span>
                                        <template x-if="nidStudent.has_back">
                                            <a :href="nidStudent.back_url" target="_blank" class="text-[11px] font-bold text-pink-600 hover:text-pink-700 flex items-center gap-1">
                                                <span>নতুন ট্যাবে দেখুন</span>
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                            </a>
                                        </template>
                                    </div>
                                    <div class="p-3 flex items-center justify-center min-h-[220px] bg-slate-900/5 relative group">
                                        <template x-if="nidStudent.has_back">
                                            <div class="relative cursor-pointer overflow-hidden rounded-xl w-full flex items-center justify-center"
                                                 @click="zoomImage = nidStudent.back_url">
                                                <img :src="nidStudent.back_url" 
                                                     alt="NID Back Side" 
                                                     class="max-h-[250px] w-auto object-contain rounded-xl shadow-md group-hover:scale-[1.02] transition-transform duration-200">
                                                <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center rounded-xl">
                                                    <span class="px-3.5 py-1.5 rounded-xl bg-white/95 text-slate-900 font-extrabold text-xs shadow-lg flex items-center gap-1.5">
                                                        <svg class="w-3.5 h-3.5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                                        <span>বড় করে দেখুন (Click to Zoom)</span>
                                                    </span>
                                                </div>
                                            </div>
                                        </template>
                                        <template x-if="!nidStudent.has_back">
                                            <div class="text-center p-8 space-y-1.5 text-slate-400">
                                                <svg class="w-9 h-9 mx-auto text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                <p class="text-xs font-bold text-slate-500">কার্ডের পেছনের ছবি পাওয়া যায়নি</p>
                                                <p class="text-[10px] text-slate-400">এই শিক্ষার্থী ম্যানুয়ালি অনুমোদিত বা পুরাতন অ্যাকাউন্ট</p>
                                            </div>
                                        </template>
                                    </div>
                                    <div class="px-4 py-2 bg-white border-t border-slate-200/80 text-[11px] text-slate-500 flex items-center justify-between">
                                        <span>PDF417 2D বারকোড ও ঠিকানা</span>
                                        <span class="font-mono text-emerald-600 font-bold">ZXing Decoded</span>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </template>

            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between shrink-0">
                <template x-if="nidStudent">
                    <a :href="'/admin/students/' + nidStudent.id + '/login-as'" 
                       class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-pink-600 text-white font-extrabold text-xs shadow-sm transition-all flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        <span>Login as Student</span>
                    </a>
                </template>
                <div class="flex items-center gap-2 ml-auto">
                    <button type="button" @click="nidModal = false" 
                            class="px-5 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 font-bold text-xs transition-all shadow-xs cursor-pointer">
                        বন্ধ করুন (Close)
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- Fullscreen Lightbox Zoom Modal for High-Detail NID Inspection -->
    <div x-show="zoomImage" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 z-60 bg-slate-950/90 backdrop-blur-md flex items-center justify-center p-4 cursor-zoom-out"
         style="display: none;"
         @click="zoomImage = null">
        
        <div class="relative max-w-5xl max-h-[95vh] flex flex-col items-center cursor-default" @click.stop>
            <button @click="zoomImage = null" 
                    class="absolute -top-12 right-0 px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/25 text-white text-xs font-extrabold flex items-center gap-1 transition-all cursor-pointer">
                <span>✕ বন্ধ করুন (ESC)</span>
            </button>
            <img :src="zoomImage" alt="NID Card Full Zoom" class="max-h-[85vh] max-w-full rounded-2xl shadow-2xl border border-white/10 object-contain">
        </div>
    </div>

    <!-- Modal: New Student Created & Credential Hub -->
    @if(session('new_student_credentials'))
    @php
        $newCreds = session('new_student_credentials');
        $msg = "অভিনন্দন " . ($newCreds['name'] ?? '') . "! Morning IT-তে আপনার স্টুডেন্ট অ্যাকাউন্ট সফলভাবে তৈরি ও সক্রিয় করা হয়েছে। 🎉\n\n"
             . "🌐 লগইন লিংক: " . ($newCreds['login_url'] ?? url('/login')) . "\n"
             . "👤 ইউজারনেম/ইমেইল: " . ($newCreds['email'] ?? '') . "\n"
             . "🔑 পাসওয়ার্ড: " . ($newCreds['password'] ?? '') . "\n\n"
             . "আপনার অ্যাকাউন্টটি সম্পূর্ণ অনুমোদিত এবং আপনি সরাসরি ড্যাশবোর্ডে গিয়ে সকল কাজ শুরু করতে পারবেন।";
        $waLink = "https://wa.me/" . ($newCreds['clean_whatsapp'] ?? '') . "?text=" . urlencode($msg);
    @endphp
    <div x-show="credModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4"
         style="display: none;"
         @keydown.escape.window="credModal = false">

        <div class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl border border-slate-200/80 overflow-hidden transform transition-all"
             @click.away="credModal = false">
            
            <!-- Confetti Header -->
            <div class="bg-gradient-to-tr from-indigo-700 via-purple-700 to-pink-600 p-6 text-white text-center relative overflow-hidden">
                <div class="w-16 h-16 rounded-3xl bg-white/15 backdrop-blur-md flex items-center justify-center mx-auto mb-3 shadow-inner text-2xl border border-white/20">
                    🎉
                </div>
                <h3 class="font-heading font-black text-xl tracking-tight">শিক্ষার্থী অ্যাকাউন্ট তৈরি সম্পন্ন!</h3>
                <p class="text-xs text-indigo-100 mt-1">অ্যাকাউন্টটি স্বয়ংক্রিয়ভাবে সক্রিয় ও অনুমোদিত হয়েছে।</p>
                <button type="button" @click="credModal = false" class="absolute top-4 right-4 text-white/70 hover:text-white text-sm p-1 rounded-lg">
                    ✕
                </button>
            </div>

            <!-- Body Details -->
            <div class="p-6 space-y-4">
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-500 font-bold">শিক্ষার্থীর নাম:</span>
                        <span class="text-xs font-black text-slate-900">{{ $newCreds['name'] }} (#{{ $newCreds['id'] }})</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-500 font-bold">মোবাইল:</span>
                        <span class="text-xs font-mono font-bold text-slate-800">{{ $newCreds['phone'] }}</span>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-slate-200/60">
                        <span class="text-xs text-slate-500 font-bold">লগইন ইমেইল:</span>
                        <div class="flex items-center gap-1.5">
                            <span class="text-xs font-mono font-black text-indigo-600">{{ $newCreds['email'] }}</span>
                            <button type="button" @click="copyText('{{ $newCreds['email'] }}', 'email')" 
                                    class="text-[10px] px-2 py-0.5 rounded bg-indigo-100 hover:bg-indigo-200 text-indigo-800 font-bold cursor-pointer">
                                <span x-text="copiedField === 'email' ? '✓ Copied' : 'Copy'">Copy</span>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-slate-200/60">
                        <span class="text-xs text-slate-500 font-bold">পাসওয়ার্ড:</span>
                        <div class="flex items-center gap-1.5">
                            <span class="text-xs font-mono font-black text-rose-600 bg-rose-50 px-2 py-0.5 rounded border border-rose-200">{{ $newCreds['password'] }}</span>
                            <button type="button" @click="copyText('{{ $newCreds['password'] }}', 'pass')" 
                                    class="text-[10px] px-2 py-0.5 rounded bg-rose-100 hover:bg-rose-200 text-rose-800 font-bold cursor-pointer">
                                <span x-text="copiedField === 'pass' ? '✓ Copied' : 'Copy'">Copy</span>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-slate-200/60">
                        <span class="text-xs text-slate-500 font-bold">অ্যাক্সেস স্ট্যাটাস:</span>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-black text-[10.5px]">✓ সক্রিয় ও অনুমোদিত (Instant Access)</span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="space-y-2 pt-2">
                    <a href="{{ $waLink }}" target="_blank" 
                       class="w-full py-3 px-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-lg shadow-emerald-600/25 transition-all">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        <span>📲 WhatsApp-এ লগইন তথ্য পাঠান</span>
                    </a>

                    <a href="{{ $newCreds['login_as_url'] }}" target="_blank" 
                       class="w-full py-2.5 px-4 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs flex items-center justify-center gap-2 transition-all">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        <span>ড্যাশবোর্ড টেস্ট করুন (Login as Student)</span>
                    </a>
                </div>
            </div>

            <div class="px-6 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-end">
                <button type="button" @click="credModal = false" 
                        class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-100 cursor-pointer">
                    ঠিক আছে (Done)
                </button>
            </div>

        </div>
    </div>
    @endif

</div>
@endsection
