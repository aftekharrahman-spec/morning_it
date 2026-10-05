<!DOCTYPE html>
<html lang="bn" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Instructor Portal — Morning-IT')</title>

    <!-- Tailwind CSS (Play CDN for rapid reactive design) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#E11D74',
                        brandPink: '#E11D74',
                        darkNavy: '#0F172A',
                    },
                    fontFamily: {
                        heading: ['Cabinet Grotesk', 'Hind Siliguri', 'sans-serif'],
                        sans: ['Plus Jakarta Sans', 'Hind Siliguri', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cabinet+Grotesk:wght@800;900&family=Hind+Siliguri:wght@400;500;600;700&family=JetBrains+Mono:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="h-full font-sans text-slate-900 antialiased flex flex-col bg-[#F8FAFC]">

    <!-- Top Navigation Bar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">
                
                <!-- Logo & Faculty Badge -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('instructor.dashboard') }}" class="flex items-center gap-2.5">
                        <img src="{{ asset('images/logo.png') }}?v=4" alt="Morning-IT" class="h-7 sm:h-8 w-auto">
                    </a>
                    <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-black uppercase bg-purple-100 text-purple-800 border border-purple-200">
                        👨‍🏫 Instructor Faculty
                    </span>
                </div>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center gap-1">
                    <a href="{{ route('instructor.dashboard') }}" 
                       class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('instructor.dashboard') ? 'bg-purple-50 text-purple-700 font-extrabold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        <span>ড্যাশবোর্ড (Overview)</span>
                    </a>

                    <a href="{{ route('instructor.courses.index') }}" 
                       class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('instructor.courses.index') ? 'bg-purple-50 text-purple-700 font-extrabold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        <span>আমার কোর্সসমূহ (My Courses)</span>
                    </a>

                    <a href="{{ route('instructor.courses.create') }}" 
                       class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('instructor.courses.create') ? 'bg-[#E11D74] text-white font-extrabold shadow-sm' : 'text-slate-600 hover:text-pink-600 hover:bg-pink-50' }}">
                        <span>+ নতুন কোর্স তৈরি</span>
                    </a>

                    <a href="{{ route('courses.index') }}" target="_blank" 
                       class="px-3 py-2 rounded-xl text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors flex items-center gap-1">
                        <span>মেইন ওয়েবসাইট ↗</span>
                    </a>
                </nav>

                <!-- User Profile Dropdown & Actions -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('instructor.courses.create') }}" 
                       class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-gradient-to-r from-purple-700 to-indigo-700 hover:from-purple-800 hover:to-indigo-800 text-white font-extrabold text-xs shadow-md shadow-purple-500/20 transition-all">
                        <span>+ Create Course</span>
                    </a>

                    <div class="flex items-center gap-2.5 pl-2 border-l border-slate-200">
                        <div class="w-9 h-9 rounded-2xl bg-gradient-to-tr from-purple-700 to-[#E11D74] text-white flex items-center justify-center font-heading font-black text-sm shadow-sm shrink-0">
                            {{ substr(auth()->user()->name ?? 'I', 0, 1) }}
                        </div>
                        <div class="hidden lg:block text-left">
                            <p class="text-xs font-extrabold text-slate-900 leading-tight">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] text-purple-700 font-bold truncate max-w-[140px]">{{ auth()->user()->headline ?? 'Course Instructor' }}</p>
                        </div>
                    </div>

                    <!-- Logout Button -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="লগআউট">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </header>

    <!-- Flash Alerts -->
    @if(session('success') || session('info') || session('warning') || session('error'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 w-full">
        @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm font-semibold flex items-center gap-3 shadow-sm">
            <span class="text-emerald-500 font-black text-base">✓</span>
            <div>{{ session('success') }}</div>
        </div>
        @endif

        @if(session('info'))
        <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-900 text-xs sm:text-sm font-semibold flex items-center gap-3 shadow-sm">
            <span class="text-blue-500 font-black text-base">ℹ</span>
            <div>{{ session('info') }}</div>
        </div>
        @endif

        @if(session('warning'))
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs sm:text-sm font-semibold flex items-center gap-3 shadow-sm">
            <span class="text-amber-500 font-black text-base">⚠</span>
            <div>{{ session('warning') }}</div>
        </div>
        @endif

        @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs sm:text-sm font-semibold flex items-center gap-3 shadow-sm">
            <span class="text-rose-500 font-black text-base">✕</span>
            <div>{{ session('error') }}</div>
        </div>
        @endif
    </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-400">
        <div class="max-w-7xl mx-auto px-4">
            <span>© {{ date('Y') }} Morning-IT Platform. All rights reserved. Instructor Faculty Dashboard.</span>
        </div>
    </footer>

</body>
</html>
