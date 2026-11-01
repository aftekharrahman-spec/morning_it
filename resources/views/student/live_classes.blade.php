<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F8FAFC]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Live Classes — Morning-IT</title>
    <!-- Favicon (Morning-IT Official M Mark) -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=2">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/morning-theme.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Hind Siliguri', 'Plus Jakarta Sans', 'Noto Sans Bengali', sans-serif; -webkit-font-smoothing: antialiased; }
        h1, h2, h3, h4, h5, h6, .font-heading { font-family: 'Outfit', 'Hind Siliguri', 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="h-full antialiased text-slate-800" x-data="{ sidebarOpen: false }">

<div class="min-h-screen flex flex-col lg:flex-row p-3 sm:p-5 gap-4 sm:gap-5">

    <!-- 1. Left Sidebar Navigation -->
    @include('student.partials.sidebar')

    <!-- 2. Main Content Area -->
    <main class="flex-1 flex flex-col space-y-6 min-w-0">
        
        <!-- Top App Bar & Profile Panel -->
        @include('student.partials.topbar', ['pageTitle' => 'Live Classes Schedule'])

        <!-- Header -->
        <header class="bg-white rounded-3xl px-6 py-5 border border-slate-200/80 shadow-[0_4px_25px_rgba(0,0,0,0.03)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-950">Live Google Meet Schedule</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Live sessions for your enrolled course. Join on time with camera & mic ready.</p>
            </div>
            <a href="{{ route('student.dashboard') }}" class="px-5 py-2.5 rounded-2xl bg-slate-100 hover:bg-orange-50 hover:text-orange-700 text-slate-700 font-bold text-xs transition-colors shrink-0 flex items-center gap-1.5 self-start sm:self-auto">
                <span>← Back to Dashboard</span>
            </a>
        </header>

        <!-- Classes Grid (Modern, Clean & Uncluttered Cards) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($classes as $lc)
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-sm hover:shadow-xl hover:border-orange-300 transition-all flex flex-col justify-between space-y-6 relative overflow-hidden group">
                
                <!-- Top Header Info -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full text-[10px] font-extrabold bg-orange-50 text-orange-800 border border-orange-200">
                            {{ $lc->category }}
                        </span>
                        
                        @if($lc->computed_status === 'live')
                            <span class="px-3 py-1 rounded-full text-[10px] font-extrabold bg-gradient-to-r from-rose-500 to-red-600 text-white shadow-md animate-pulse flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                                <span>LIVE NOW</span>
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-[10px] font-extrabold bg-slate-100 text-slate-600 flex items-center gap-1">
                                <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>UPCOMING</span>
                            </span>
                        @endif
                    </div>

                    <h3 class="font-heading font-extrabold text-base sm:text-lg text-slate-950 leading-snug group-hover:text-orange-600 transition-colors line-clamp-2">
                        {{ $lc->title }}
                    </h3>

                    <!-- Date & Time Box -->
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-orange-100 text-orange-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] uppercase font-bold text-slate-400">Class Schedule</p>
                            <p class="text-xs font-extrabold text-slate-900 font-mono truncate">
                                {{ $lc->start_at->format('M d, Y • h:i A') }}
                            </p>
                        </div>
                    </div>

                    <!-- Instructor Row -->
                    <div class="flex items-center gap-3 pt-1">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-[#EA580C] to-[#FF8A00] text-white flex items-center justify-center font-extrabold text-xs shadow-sm shrink-0">
                            {{ substr($lc->instructor_name, 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-xs text-slate-900 truncate leading-tight">{{ $lc->instructor_name }}</p>
                            <p class="text-[10px] text-slate-400 font-medium">Lead Mentor</p>
                        </div>
                    </div>
                </div>

                <!-- Action CTA Button -->
                <div>
                    @if($lc->computed_status === 'live')
                    <a href="{{ route('live-classes.join', $lc->id) }}" target="_blank"
                       class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-rose-500 to-red-600 hover:from-rose-600 hover:to-red-700 text-white font-extrabold text-xs text-center flex items-center justify-center gap-2 shadow-lg shadow-rose-500/25 hover:scale-[1.02] transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        <span>Join Live Meet Now</span>
                    </a>
                    @else
                    <a href="{{ route('live-classes.join', $lc->id) }}" target="_blank"
                       class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-[#EA580C] via-[#F97316] to-[#FF8A00] hover:from-[#C2410C] hover:to-[#EA580C] text-white font-extrabold text-xs text-center flex items-center justify-center gap-2 shadow-lg shadow-orange-500/25 hover:scale-[1.02] transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        <span>Join Google Meet</span>
                    </a>
                    @endif
                </div>

            </div>
            @empty
            <div class="col-span-full text-center py-16 p-8 rounded-3xl bg-white border border-slate-200 text-slate-400 space-y-2">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                </div>
                <p class="font-bold text-sm text-slate-700">No scheduled live sessions right now.</p>
                <p class="text-xs text-slate-400">New live classes will appear here once scheduled by your instructor.</p>
            </div>
            @endforelse
        </div>

    </main>

</div>

</body>
</html>
