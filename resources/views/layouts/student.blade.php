<!DOCTYPE html>
<html lang="en" class="scroll-smooth bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Student Portal — Morning-IT')</title>
    <!-- Favicon (Morning-IT Official M Mark) -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=2">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pink: {
                            500: '#E11D74',
                            600: '#C51162',
                            700: '#A00D50',
                        },
                        yellow: {
                            400: '#FFC727',
                            500: '#FFB800',
                            600: '#F5A623',
                        },
                        navy: {
                            800: '#141E38',
                            900: '#0A1128',
                            950: '#070B19',
                        }
                    },
                    fontFamily: {
                        heading: ['Outfit', 'Hind Siliguri', 'sans-serif'],
                        sans: ['Hind Siliguri', 'Plus Jakarta Sans', 'Noto Sans Bengali', 'sans-serif'],
                        mono: ['Plus Jakarta Sans', 'Outfit', 'Hind Siliguri', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="{{ asset('css/morning-theme.css') }}">
    @if(Auth::user()->isStudent())
        <script src="{{ asset('js/push-notifications.js') }}?v=1" defer></script>
    @endif
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="{{ asset('js/morning-app.js') }}"></script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col justify-between">

    @if(session()->has('impersonated_by_admin'))
    <!-- Admin Impersonation Top Floating Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-pink-950 to-slate-900 text-white px-4 py-2.5 shadow-xl border-b border-pink-500/30 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-pink-500 animate-ping"></span>
                <span class="px-2 py-0.5 rounded-lg bg-pink-500/20 text-pink-300 font-extrabold text-[10px] uppercase tracking-wider border border-pink-500/30">Admin Mode</span>
                <span class="font-medium text-slate-200">Currently viewing as student: <strong class="text-white font-bold">{{ Auth::user()->name }}</strong> ({{ Auth::user()->email }})</span>
            </div>
            <a href="{{ route('student.return-to-admin') }}" class="px-4 py-1.5 rounded-xl bg-gradient-to-r from-pink-500 to-rose-600 hover:from-pink-600 hover:to-rose-700 text-white font-extrabold text-xs shadow-md shadow-pink-500/25 transition-all flex items-center gap-1.5 shrink-0">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Exit Student View & Return to Admin</span>
            </a>
        </div>
    </div>
    @endif

    <div>
        @include('partials.live_ticker')
        @include('partials.navbar')
        @include('partials.alerts')

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Student Header Banner -->
            <div class="p-6 rounded-3xl bg-white border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-[#F37021] to-[#FFAA33] text-white flex items-center justify-center font-heading font-extrabold text-xl shadow-md">
                        {{ substr(Auth::user()->name, 0, 2) }}
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-slate-900">{{ Auth::user()->name }}</h1>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-orange-100 text-orange-800 uppercase">
                                {{ Auth::user()->role }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">{{ Auth::user()->email }} • Member since {{ Auth::user()->created_at->format('M Y') }}</p>
                    </div>
                </div>

                <!-- Navigation Tabs -->
                <div class="flex flex-wrap items-center gap-2 overflow-x-auto">
                    <a href="{{ route('student.wallet') }}" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap flex items-center gap-1.5 {{ request()->routeIs('student.wallet') ? 'bg-orange-500 text-white shadow-md' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        <span>My Wallet & Payouts</span>
                    </a>
                    <a href="{{ route('student.submissions') }}" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap flex items-center gap-1.5 {{ request()->routeIs('student.submissions') ? 'bg-orange-500 text-white shadow-md' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Task Submissions</span>
                    </a>
                    <a href="{{ route('micro-jobs.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span>Find Micro-Jobs</span>
                    </a>
                    @if(Auth::user()->isStudent())
                    <div x-data="pushNotificationControl()" x-init="initialize()" class="flex items-center gap-2">
                        <button type="button" @click="toggle()" :disabled="!supported || busy || !available"
                                :aria-pressed="subscribed.toString()"
                                class="rounded-xl border px-3 py-2 text-xs font-bold transition disabled:cursor-not-allowed disabled:opacity-50"
                                :class="subscribed ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-orange-200 bg-orange-50 text-orange-800'">
                            <span x-text="busy ? 'Please wait…' : (subscribed ? '🔔 Push enabled' : '🔔 Enable notifications')"></span>
                        </button>
                        <span x-show="message" x-text="message" role="status" class="max-w-48 text-[10px] text-slate-500"></span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Page Content -->
            @yield('content')
        </div>
    </div>

    @include('partials.footer')

    <!-- WhatsApp Live Chat Floating Widget -->
    @include('partials.whatsapp_widget')
</body>
</html>
