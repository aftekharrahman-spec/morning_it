<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F4F6FB]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Management Center') — Morning-IT</title>
    <!-- Favicon (Morning-IT Official M Mark) -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=2">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Outfit:wght@500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/morning-theme.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', 'Hind Siliguri', sans-serif; -webkit-font-smoothing: antialiased; }
        h1, h2, h3, h4, h5, h6, .font-heading { font-family: 'Outfit', 'Hind Siliguri', sans-serif; }
        
        /* Universal Clean Geometric Digits (Zero without slash) */
        *, .font-mono, font-mono, .font-mono-amt, code, pre, span, p, h1, h2, h3, h4, h5, h6, div, td, th {
            font-feature-settings: "zero" 0, "slashed-zero" 0 !important;
            font-variant-numeric: normal !important;
        }
        .font-mono, .stat-number {
            font-family: 'Outfit', 'Plus Jakarta Sans', sans-serif !important;
        }
    </style>
    @stack('styles')
</head>
<body class="h-full antialiased text-slate-900 bg-[#F4F6FB]" 
      x-data="{ 
          mobileNav: false, 
          profileModal: false, 
          avatarPreview: '{{ auth()->user()?->avatar ? (str_starts_with(auth()->user()->avatar, 'http') ? auth()->user()->avatar : asset(ltrim(auth()->user()->avatar, '/'))) : '' }}' 
      }">

<div class="min-h-screen flex flex-col lg:flex-row p-3 sm:p-5 lg:p-6 gap-4 sm:gap-6">

    <!-- Mobile Drawer Overlay -->
    <div x-show="mobileNav" 
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileNav = false"
         class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm z-40 lg:hidden" x-cloak>
    </div>

    <!-- 1. Left Sidebar Navigation -->
    <aside :class="mobileNav ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed lg:static inset-y-0 left-0 z-50 w-72 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-[0_4px_30px_rgba(0,0,0,0.04)] flex flex-col justify-between shrink-0 transition-transform duration-300 ease-in-out lg:flex overflow-y-auto">
        
        <div class="space-y-8">
            <!-- Top Logo & Mobile Close -->
            <div class="flex items-center justify-between px-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo.png') }}?v=4" alt="Morning-IT Logo" class="h-11 w-auto object-contain">
                </a>
                <button @click="mobileNav = false" class="lg:hidden p-2 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-100 font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Section 1: MANAGEMENT -->
            <div class="space-y-2.5">
                <span class="text-xs font-black uppercase tracking-wider text-slate-400 px-3">PLATFORM MANAGEMENT</span>
                <nav class="space-y-2">
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" 
                       class="flex items-center gap-3.5 px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.dashboard') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10-4a1 1 0 011-1h4a1 1 0 011 1v8a1 1 0 01-1 1h-4a1 1 0 01-1-1v-8z"/></svg>
                        </div>
                        <span>Dashboard</span>
                    </a>
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.push-notifications.index') }}"
                       class="flex items-center gap-3.5 px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.push-notifications.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.push-notifications.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        </div>
                        <span>Push Notifications</span>
                    </a>
                    @endif
                </nav>
            </div>

            <!-- Section 2: CORE OPERATIONS -->
            <div class="space-y-2.5">
                <span class="text-xs font-black uppercase tracking-wider text-slate-400 px-3">CORE OPERATIONS</span>
                <nav class="space-y-2">
                    
                    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('manage_tasks'))
                    <!-- 1. Micro Jobs (মাইক্রো জব) -->
                    <a href="{{ route('admin.micro-jobs.index') }}" 
                       class="flex items-center gap-3.5 px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.micro-jobs.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.micro-jobs.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <span>Micro Jobs</span>
                    </a>
                    @endif

                    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('review_task_proofs'))
                    <!-- 2. Micro Job Proofs (মাইক্রো জব প্রুফ ও অনুমোদন) -->
                    <a href="{{ route('admin.submissions.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.submissions.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.submissions.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <span>Micro Job Proofs</span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-black {{ \App\Models\JobSubmission::where('status', 'pending')->count() > 0 ? 'bg-pink-500 text-white animate-pulse' : 'bg-pink-100 text-pink-800' }}">
                            {{ \App\Models\JobSubmission::where('status', 'pending')->count() }}
                        </span>
                    </a>
                    @endif

                    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('view_payouts'))
                    <!-- 3. Payouts (পে-আউট উইথড্র রিকোয়েস্ট) -->
                    <a href="{{ route('admin.payouts.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.payouts.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.payouts.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            </div>
                            <span>Payouts</span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-black {{ \App\Models\PayoutRequest::where('status', 'pending')->count() > 0 ? 'bg-amber-500 text-white animate-pulse' : 'bg-pink-100 text-pink-800' }}">
                            {{ \App\Models\PayoutRequest::where('status', 'pending')->count() }}
                        </span>
                    </a>
                    @endif

                    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('view_payouts'))
                    <!-- Affiliate & Client Leads (অ্যাফিলিয়েট ও প্রজেক্ট লিড) -->
                    <a href="{{ route('admin.affiliates.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.affiliates.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.affiliates.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                            </div>
                            <span>Affiliates & Leads</span>
                        </div>
                        @php $pendingLeadsCount = \App\Models\AffiliateLead::where('status', 'pending')->count(); @endphp
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-black {{ $pendingLeadsCount > 0 ? 'bg-amber-500 text-white animate-pulse' : 'bg-pink-100 text-pink-800' }}">
                            {{ $pendingLeadsCount }}
                        </span>
                    </a>
                    @endif

                    <!-- Agency Service Orders (সার্ভিস অর্ডার ও ক্লায়েন্ট মেসেজিং) -->
                    <a href="{{ route('admin.service-orders.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.service-orders.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.service-orders.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            </div>
                            <span>Service Orders</span>
                        </div>
                        @php $pendingServiceOrdersCount = \App\Models\ServiceOrder::where('status', 'pending')->count(); @endphp
                        @if($pendingServiceOrdersCount > 0)
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-black bg-pink-500 text-white animate-pulse">
                            {{ $pendingServiceOrdersCount }}
                        </span>
                        @endif
                    </a>

                    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('manage_support_tickets'))
                    <!-- 4. Support Tickets (সাপোর্ট টিকেট) -->
                    <a href="{{ route('admin.tickets.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.tickets.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.tickets.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                            </div>
                            <span>Support Tickets</span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-black {{ \App\Models\SupportTicket::where('status', 'open')->count() > 0 ? 'bg-rose-500 text-white animate-pulse' : 'bg-amber-100 text-amber-900' }}">
                            {{ \App\Models\SupportTicket::where('status', 'open')->count() }}
                        </span>
                    </a>
                    @endif

                    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('manage_live_classes'))
                    <!-- 5. Live Classes (শিক্ষার্থীদের নিয়মিত লাইভ ক্লাস) -->
                    <a href="{{ route('admin.live-classes.index') }}" 
                       class="flex items-center gap-3.5 px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.live-classes.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.live-classes.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        </div>
                        <span>Live Classes</span>
                    </a>

                    <!-- 6. Seminars (ফ্রি পাবলিক সেমিনার) -->
                    <a href="{{ route('admin.seminars.index') }}" 
                       class="flex items-center gap-3.5 px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.seminars.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.seminars.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <span>Seminars</span>
                    </a>
                    @endif

                    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('view_students'))
                    <!-- 7. Students -->
                    <div class="space-y-1">
                        <a href="{{ route('admin.students.index') }}" 
                           class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.students.index') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                            <div class="flex items-center gap-3.5">
                                <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.students.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                </div>
                                <span>Students</span>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-black bg-pink-100 text-pink-800">
                                {{ \App\Models\User::where('role', 'student')->count() }}
                            </span>
                        </a>

                        <!-- Direct Sub-link: + নতুন শিক্ষার্থী তৈরি করুন -->
                        <a href="{{ route('admin.students.create') }}" 
                           class="flex items-center justify-between px-4 py-2 ml-4 rounded-xl text-xs font-extrabold transition-all {{ request()->routeIs('admin.students.create') ? 'bg-gradient-to-r from-indigo-600 to-pink-600 text-white shadow-md shadow-pink-500/20' : 'text-indigo-600 hover:bg-indigo-50 hover:text-indigo-800' }}">
                            <div class="flex items-center gap-2">
                                <span class="w-4 h-4 rounded-md {{ request()->routeIs('admin.students.create') ? 'bg-white/20 text-white' : 'bg-indigo-100 text-indigo-700' }} flex items-center justify-center text-[10px] font-black">+</span>
                                <span>নতুন শিক্ষার্থী তৈরি</span>
                            </div>
                            <span class="text-[10px] font-bold opacity-80">Add</span>
                        </a>
                    </div>
                    @endif

                    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('view_admissions'))
                    <!-- 8. Admissions -->
                    <a href="{{ route('admin.enrollments.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.enrollments.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.enrollments.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <span>Admissions</span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-black bg-pink-100 text-pink-800">
                            {{ \App\Models\Enrollment::where('status', 'pending')->count() }}
                        </span>
                    </a>
                    @endif

                    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('view_invoices'))
                    <!-- 9. Invoices -->
                    <a href="{{ route('admin.invoices.index') }}" 
                       class="flex items-center gap-3.5 px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.invoices.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.invoices.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                        </div>
                        <span>Invoices</span>
                    </a>
                    @endif

                    @if(auth()->user()->isAdmin())
                    <!-- Course Management & Approvals -->
                    <a href="{{ route('admin.courses.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.courses.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.courses.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </div>
                            <span>Courses & Approvals</span>
                        </div>
                        @php $pendingCoursesCount = \App\Models\Course::where('status', 'pending')->count(); @endphp
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-black {{ $pendingCoursesCount > 0 ? 'bg-amber-500 text-white animate-pulse' : 'bg-pink-100 text-pink-800' }}">
                            {{ $pendingCoursesCount }}
                        </span>
                    </a>

                    <!-- 11. Teachers -->
                    <a href="{{ route('admin.teachers.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.teachers.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.teachers.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                            </div>
                            <span>Teachers / Mentors</span>
                        </div>
                        @php $pendingTeachersCount = \App\Models\User::where('role', 'instructor')->where('is_approved', false)->count(); @endphp
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-black {{ $pendingTeachersCount > 0 ? 'bg-amber-500 text-white animate-pulse' : 'bg-pink-100 text-pink-800' }}">
                            {{ $pendingTeachersCount }}
                        </span>
                    </a>

                    <!-- 12. Managers -->
                    <a href="{{ route('admin.managers.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.managers.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.managers.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <span>Managers</span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-black bg-pink-100 text-pink-800">
                            {{ \App\Models\User::where('role', 'manager')->count() }}
                        </span>
                    </a>

                    <!-- 13. Roles -->
                    <a href="{{ route('admin.roles.index') }}" 
                       class="flex items-center gap-3.5 px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.roles.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.roles.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                        </div>
                        <span>Roles</span>
                    </a>
                    @endif
                </nav>
            </div>

            <!-- Section 4: SYSTEM & SETTINGS -->
            <div class="space-y-2.5 pt-3 border-t border-slate-100">
                <span class="text-xs font-black uppercase tracking-wider text-slate-400 px-3">SYSTEM & SETTINGS</span>
                <nav class="space-y-2">
                    
                    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('manage_cms'))
                    <!-- Blog Posts & Articles -->
                    <a href="{{ route('admin.blogs.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.blogs.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.blogs.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            </div>
                            <span>Blog Posts</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-black {{ request()->routeIs('admin.blogs.*') ? 'bg-pink-200 text-pink-900' : 'bg-pink-100 text-pink-800' }}">
                            {{ \App\Models\BlogPost::count() }}
                        </span>
                    </a>

                    <!-- Website Content -->
                    <a href="{{ route('admin.content.index') }}" 
                       class="flex items-center gap-3.5 px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.content.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.content.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        </div>
                        <span>Website Content</span>
                    </a>

                    <!-- Campus Map & Location Studio -->
                    <a href="{{ route('admin.map.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.map.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.map.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <span>Map &amp; Location</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ \App\Models\SiteSetting::get('contact_map_enabled', '1') !== '0' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                            {{ \App\Models\SiteSetting::get('contact_map_enabled', '1') !== '0' ? 'Live' : 'Off' }}
                        </span>
                    </a>

                    <!-- Promotional Banners & Sliders (প্রমোশনাল ব্যানার ও স্লাইডার) -->
                    <a href="{{ route('admin.promotional-banners.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.promotional-banners.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.promotional-banners.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <span>Promo Banners</span>
                        </div>
                        @php $activePromoBannersCount = \App\Models\PromotionalBanner::where('is_active', true)->count(); @endphp
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-black {{ request()->routeIs('admin.promotional-banners.*') ? 'bg-pink-200 text-pink-900' : 'bg-pink-100 text-pink-800' }}">
                            {{ $activePromoBannersCount }}
                        </span>
                    </a>

                    <!-- Customer Reviews (Google, Facebook, Trustpilot) -->
                    <a href="{{ route('admin.reviews.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.reviews.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.reviews.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            </div>
                            <span>Customer Reviews</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-black {{ request()->routeIs('admin.reviews.*') ? 'bg-pink-200 text-pink-900' : 'bg-pink-100 text-pink-800' }}">
                            {{ \App\Models\PlatformReview::where('is_active', true)->count() }}
                        </span>
                    </a>

                    <!-- Agency Services Catalog (এজেন্সি সার্ভিস ক্যাটালগ ও নতুন সার্ভিস) -->
                    <a href="{{ route('admin.agency-services.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.agency-services.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.agency-services.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <span>Gigs & Packages</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-black {{ request()->routeIs('admin.agency-services.*') ? 'bg-pink-200 text-pink-900' : 'bg-pink-100 text-pink-800' }}">
                            {{ \App\Models\AgencyService::count() }}
                        </span>
                    </a>

                    <!-- Training Page Modification (ট্রেনিং পেজ মডিফিকেশন ও কন্টেন্ট কাস্টমাইজেশন) -->
                    <a href="{{ route('admin.training-page.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.training-page.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.training-page.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </div>
                            <span>Training Page Modification</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-black {{ request()->routeIs('admin.training-page.*') ? 'bg-pink-200 text-pink-900' : 'bg-amber-100 text-amber-900' }}">
                            Custom
                        </span>
                    </a>

                    <!-- Tracking & Analytics (GA4, GTM, Pixel, Search Console) -->
                    <a href="{{ route('admin.analytics.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.analytics.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.analytics.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            </div>
                            <span>Tracking & Analytics</span>
                        </div>
                        @php
                            $activeTrackingCount = 0;
                            if (\App\Models\SiteSetting::get('google_analytics_enabled', '0') === '1' && \App\Models\SiteSetting::get('google_analytics_id')) $activeTrackingCount++;
                            if (\App\Models\SiteSetting::get('google_tag_manager_enabled', '0') === '1' && \App\Models\SiteSetting::get('google_tag_manager_id')) $activeTrackingCount++;
                            if (\App\Models\SiteSetting::get('google_search_console_enabled', '0') === '1' && \App\Models\SiteSetting::get('google_search_console_token')) $activeTrackingCount++;
                            if (\App\Models\SiteSetting::get('facebook_pixel_enabled', '0') === '1' && \App\Models\SiteSetting::get('facebook_pixel_id')) $activeTrackingCount++;
                        @endphp
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-black {{ $activeTrackingCount > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                            {{ $activeTrackingCount }}/4
                        </span>
                    </a>

                    <!-- Logs & Security Monitor (লাইভ ট্রাফিক ও অডিট লগ) -->
                    @php
                        $activeLiveCount = \App\Models\LiveVisitor::where('last_activity_at', '>=', now()->subMinutes(5))->count();
                    @endphp
                    <a href="{{ route('admin.logs.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.logs.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.logs.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div class="flex items-center gap-2">
                                <span>Logs</span>
                                @if($activeLiveCount > 0)
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse" title="Live Visitors Active"></span>
                                @endif
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-black {{ $activeLiveCount > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                            {{ $activeLiveCount > 0 ? $activeLiveCount . ' Live' : 'Audit' }}
                        </span>
                    </a>
                    @endif

                    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('manage_newsletter'))
                    <!-- Newsletter -->
                    <a href="{{ route('admin.newsletter.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.newsletter.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.newsletter.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                            </div>
                            <span>Newsletter</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-black bg-pink-100 text-pink-800">
                            {{ \App\Models\NewsletterSubscriber::count() }}
                        </span>
                    </a>
                    @endif

                    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('manage_payments'))
                    <!-- Payment Gateway -->
                    <a href="{{ route('admin.payments.index') }}" 
                       class="flex items-center gap-3.5 px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.payments.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.payments.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                        </div>
                        <span>Payment Gateway</span>
                    </a>
                    @endif

                    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('manage_smtp'))
                    <!-- SMTP Settings -->
                    <a href="{{ route('admin.mail.index') }}" 
                       class="flex items-center gap-3.5 px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.mail.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.mail.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 002 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <span>Mail & OTP Setup</span>
                    </a>

                    <!-- WhatsApp Gateway (Kotha Sender) -->
                    <a href="{{ route('admin.whatsapp.index') }}" 
                       class="flex items-center gap-3.5 px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.whatsapp.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.whatsapp.*') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-500/25' : 'bg-slate-100 group-hover:bg-emerald-100 text-slate-600 group-hover:text-emerald-600' }} flex items-center justify-center shrink-0 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        </div>
                        <span>WhatsApp Gateway</span>
                    </a>
                    @endif

                    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('manage_settings'))
                    <!-- Cloudinary Cloud Storage & CDN Settings -->
                    <a href="{{ route('admin.cloudinary.index') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.cloudinary.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.cloudinary.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-500/25' : 'bg-slate-100 group-hover:bg-indigo-100 text-slate-600 group-hover:text-indigo-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 00-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                            </div>
                            <span>Cloudinary Storage</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ \App\Services\CloudStorageService::isCloudinaryConfigured() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ \App\Services\CloudStorageService::isCloudinaryConfigured() ? 'Live' : 'Setup' }}
                        </span>
                    </a>
                    @endif

                    @if(auth()->user()->isAdmin())
                    <!-- Database & Migration (ডাটাবেজ ও ১-ক্লিক মাইগ্রেশন) -->
                    <a href="{{ route('admin.database.index') }}" 
                       class="flex items-center gap-3.5 px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.database.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.database.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                        </div>
                        <span>Database & Migration</span>
                    </a>
                    @endif

                    <!-- Change Password & Account Security (পাসওয়ার্ড পরিবর্তন) -->
                    <a href="{{ route('admin.password.edit') }}" 
                       class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('admin.password.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-slate-100 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-xl {{ request()->routeIs('admin.password.*') ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <span>Change Password</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ request()->routeIs('admin.password.*') ? 'bg-pink-200 text-pink-900' : 'bg-slate-100 text-slate-600' }}">
                            Security
                        </span>
                    </a>

                </nav>
            </div>
        </div>

        <!-- Bottom Admin User Card -->
        <div class="pt-5 border-t border-slate-200/90 space-y-3">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#0A1128] to-[#1E1B4B] text-white flex items-center justify-center font-black text-base shadow-md">
                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                </div>
                <div class="min-w-0">
                    <p class="font-extrabold text-sm text-slate-950 truncate">{{ auth()->user()->name ?? 'Administrator' }}</p>
                    <p class="text-xs text-pink-600 font-extrabold uppercase tracking-wide">
                        {{ auth()->user()->isAdmin() ? 'Super Admin' : 'Operation Manager' }}
                    </p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full py-2.5 rounded-2xl bg-slate-100 hover:bg-rose-50 text-slate-800 hover:text-rose-600 font-extrabold text-xs transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>

    </aside>

    <!-- 2. Main Content Area -->
    <main class="flex-1 flex flex-col space-y-5 sm:space-y-6 min-w-0 w-full">
        
        <!-- Top Executive App Bar & User Profile Panel -->
        <header class="bg-white rounded-3xl px-5 sm:px-8 py-3.5 sm:py-4 border border-slate-200/90 shadow-[0_4px_30px_rgba(0,0,0,0.03)] flex items-center justify-between gap-4">
            
            <!-- Left: Breadcrumb / Mobile Hamburger -->
            <div class="flex items-center gap-3">
                <button @click="mobileNav = !mobileNav" class="lg:hidden p-2 rounded-xl bg-slate-100 text-slate-800 hover:bg-slate-200 font-bold" aria-label="Toggle Navigation">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="flex items-center gap-2 text-xs font-bold text-slate-500">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="hidden sm:inline">Morning-IT Control Center</span>
                    <span class="hidden sm:inline">/</span>
                    <span class="text-[#E11D74] font-black">
                        {{ auth()->user()->isAdmin() ? 'Super Admin' : (auth()->user()->isManager() ? 'Operations Manager' : 'Teacher / Mentor') }}
                    </span>
                </div>
            </div>

            <!-- Right: View Public Site + User Photo, Name & Role Profile Info (Click to Edit Profile) -->
            <div class="flex items-center gap-3 sm:gap-4">
                <a href="{{ route('home') }}" target="_blank" class="hidden md:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-pink-50 hover:text-pink-600 text-xs font-black text-slate-700 transition-colors">
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    <span>Website</span>
                </a>

                <!-- User Profile Header Card (Clickable to Edit Profile) -->
                <button type="button" @click="profileModal = true" 
                        class="flex items-center gap-3 pl-3 sm:border-l border-slate-200 text-left hover:bg-pink-50/60 p-1.5 rounded-2xl transition-all group cursor-pointer focus:outline-none" 
                        title="ক্লিক করে প্রোফাইল ছবি ও তথ্য পরিবর্তন করুন">
                    <div class="text-right hidden sm:block">
                        <p class="font-heading font-black text-xs sm:text-sm text-slate-950 leading-tight group-hover:text-pink-600 transition-colors">
                            {{ auth()->user()->name ?? 'Administrator' }}
                        </p>
                        <p class="text-[10px] font-extrabold text-[#E11D74] uppercase tracking-wider mt-0.5 flex items-center justify-end gap-1">
                            @if(auth()->user()->isAdmin())
                                <span class="flex items-center gap-1">
                                    <svg class="w-3 h-3 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    <span>Super Admin</span>
                                </span>
                            @elseif(auth()->user()->isManager())
                                <span class="flex items-center gap-1">
                                    <svg class="w-3 h-3 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    <span>Manager</span>
                                </span>
                            @elseif(auth()->user()->isInstructor())
                                <span class="flex items-center gap-1">
                                    <svg class="w-3 h-3 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span>Mentor</span>
                                </span>
                            @else
                                <span class="flex items-center gap-1">
                                    <svg class="w-3 h-3 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>
                                    <span>Student</span>
                                </span>
                            @endif
                            <span class="text-[9px] text-slate-400 font-bold group-hover:text-pink-600">• Edit</span>
                        </p>
                    </div>

                    <div class="relative shrink-0">
                        @if(auth()->user()->avatar)
                            <img src="{{ str_starts_with(auth()->user()->avatar, 'http') ? auth()->user()->avatar : asset(ltrim(auth()->user()->avatar, '/')) }}" alt="{{ auth()->user()->name }}" class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl object-cover border-2 border-pink-500 shadow-md group-hover:scale-105 transition-transform">
                        @else
                            <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl bg-gradient-to-tr from-[#0A1128] to-[#1E1B4B] text-white flex items-center justify-center font-heading font-black text-sm border-2 border-pink-500 shadow-md group-hover:scale-105 transition-transform">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                            </div>
                        @endif
                        <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-emerald-500 border-2 border-white"></span>
                        
                        <!-- Hover Edit Badge -->
                        <div class="absolute -top-1 -left-1 w-5 h-5 rounded-full bg-[#E11D74] text-white text-[10px] flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-sm">
                            <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </div>
                    </div>
                </button>

            </div>

        </header>

        <!-- Flash Messages -->
        @if(session('success'))
        <div class="p-4 sm:p-5 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-sm font-extrabold flex items-center justify-between shadow-sm">
            <span class="flex items-center gap-2.5">
                <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>{{ session('success') }}</span>
            </span>
        </div>
        @endif

        @if(session('error'))
        <div class="p-4 sm:p-5 rounded-2xl bg-rose-50 border-2 border-rose-300 text-rose-900 text-sm font-extrabold shadow-sm flex items-center gap-2">
            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        @yield('content')

    </main>

</div>

<!-- User Profile & Avatar Edit Modal (Alpine.js) -->
<div x-show="profileModal" 
     class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     style="display: none;">
    
    <div class="bg-white rounded-3xl max-w-xl w-full max-h-[92vh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden my-auto"
         @click.away="profileModal = false">
        
        <!-- Modal Header (Fixed, Never Cut Off) -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-white shrink-0">
            <div class="space-y-0.5">
                <h3 class="font-heading font-black text-xl text-slate-950">প্রোফাইল তথ্য ও ছবি পরিবর্তন</h3>
                <p class="text-xs text-slate-500">আপনার নাম, প্রোফাইল ছবি, মোবাইল ও পাসওয়ার্ড আপডেট করুন।</p>
            </div>
            <button type="button" @click="profileModal = false" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold flex items-center justify-center transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Profile Edit Form (Scrollable Body + Sticky Footer) -->
        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 overflow-hidden">
            @csrf

            <!-- Scrollable Fields Area -->
            <div class="p-6 overflow-y-auto space-y-4 flex-1">

                <!-- Avatar Upload with Live Preview -->
                <div class="flex items-center gap-5 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <div class="relative shrink-0">
                        <template x-if="avatarPreview">
                            <img :src="avatarPreview" alt="Profile Preview" class="w-16 h-16 rounded-2xl object-cover border-2 border-pink-500 shadow-md">
                        </template>
                        <template x-if="!avatarPreview">
                            <div class="w-16 h-16 rounded-2xl bg-[#0A1128] text-white flex items-center justify-center font-black text-xl border-2 border-pink-500 shadow-md">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                            </div>
                        </template>
                    </div>

                    <div class="space-y-1.5 min-w-0 flex-1">
                        <label class="text-xs font-bold text-slate-800 block">নতুন প্রোফাইল ছবি আপলোড করুন</label>
                        <input type="file" name="avatar" accept="image/png,image/jpeg,image/webp,image/gif"
                               @change="const file = $event.target.files[0]; if (file) { avatarPreview = URL.createObjectURL(file); }"
                               class="text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-pink-100 file:text-pink-700 hover:file:bg-pink-200 cursor-pointer">
                        <p class="text-[10px] text-slate-400">JPG, PNG বা WEBP (সর্বোচ্চ ৪MB)</p>
                    </div>
                </div>

                <!-- Name & Email -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">পূর্ণ নাম (Full Name) <span class="text-pink-600">*</span></label>
                        <input type="text" name="name" value="{{ auth()->user()->name }}" required
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">ইমেইল অ্যাড্রেস (Email) <span class="text-pink-600">*</span></label>
                        <input type="email" name="email" value="{{ auth()->user()->email }}" required
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>
                </div>

                <!-- Phone & WhatsApp -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">মোবাইল নম্বর (Phone)</label>
                        <input type="text" name="phone" value="{{ auth()->user()->phone }}" 
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">হোয়াটসঅ্যাপ নম্বর (WhatsApp)</label>
                        <input type="text" name="whatsapp" value="{{ auth()->user()->whatsapp }}" 
                               class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>
                </div>

                <!-- Headline / Designation -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-700">পদবী / পরিচিতি (Headline)</label>
                    <input type="text" name="headline" value="{{ auth()->user()->headline }}" 
                           class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                </div>

                <!-- Password Change Section (Optional) -->
                <div class="pt-3 border-t border-slate-100 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-extrabold text-slate-800">পাসওয়ার্ড পরিবর্তন (ঐচ্ছিক):</p>
                        <a href="{{ route('admin.password.edit') }}" class="text-[11px] font-extrabold text-pink-600 hover:underline">
                            ডেডিকেটেড সিকিউরিটি পেজ →
                        </a>
                    </div>

                    <div class="space-y-1">
                        <label class="text-[11px] font-bold text-slate-600">বর্তমান পাসওয়ার্ড (পাসওয়ার্ড পাল্টাতে চাইলে দিন)</label>
                        <input type="password" name="current_password" autocomplete="current-password"
                               class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="space-y-1">
                            <label class="text-[11px] font-bold text-slate-600">নতুন পাসওয়ার্ড</label>
                            <input type="password" name="new_password" autocomplete="new-password"
                                   class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <div class="space-y-1">
                            <label class="text-[11px] font-bold text-slate-600">পাসওয়ার্ড নিশ্চিতকরণ</label>
                            <input type="password" name="new_password_confirmation" autocomplete="new-password"
                                   class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>
                </div>

            </div>

            <!-- Fixed Modal Actions Footer (Never Cut Off) -->
            <div class="px-6 py-3.5 border-t border-slate-100 flex items-center justify-end gap-3 bg-slate-50/90 shrink-0">
                <button type="button" @click="profileModal = false" class="px-5 py-2.5 rounded-2xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition-colors">
                    বাতিল
                </button>
                <button type="submit" class="px-6 py-2.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-lg shadow-pink-500/25 transition-all flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>তথ্য সংরক্ষণ করুন</span>
                </button>
            </div>
        </form>

    </div>
</div>

@stack('scripts')
</body>
</html>
