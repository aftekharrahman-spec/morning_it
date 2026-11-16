<header x-data="{ mobileOpen: false, searchOpen: false }" @click.away="mobileOpen = false" class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.04)]">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-20 gap-2 sm:gap-4">
            
            <!-- Left: Official Morning-IT Logo -->
            <a href="{{ route('home') }}" class="flex items-center shrink-0 group py-1" title="Morning-IT Training Institute & Digital Agency">
                <img src="{{ asset('images/logo.png') }}?v=4" alt="Morning-IT Logo" class="h-9 sm:h-11 md:h-12 w-auto object-contain">
            </a>

            <!-- Center: Navigation Links -->
            <nav class="hidden lg:flex items-center space-x-3.5 xl:space-x-5 text-[13px] xl:text-sm font-semibold text-slate-700 whitespace-nowrap">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-pink-600 font-bold' : 'hover:text-pink-600' }} transition-colors">
                    Home
                </a>

                <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'text-pink-600 font-bold' : 'hover:text-pink-600' }} transition-colors">
                    Courses
                </a>

                <!-- Micro Job Panel (Requires Login -> Student Task Console) -->
                <a href="{{ route('micro-job-panel') }}" class="{{ request()->routeIs('micro-job-panel') || request()->routeIs('student.tasks') || request()->routeIs('student.*') ? 'text-pink-600 font-bold' : 'hover:text-pink-600' }} transition-colors flex items-center gap-1.5" title="Student Micro-Job Console & Earning Portal">
                    <span>Micro Job Panel</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                </a>

                <a href="{{ route('seminars.index') }}" class="{{ request()->routeIs('seminars.*') || request()->routeIs('live-classes.*') ? 'text-pink-600 font-bold' : 'hover:text-pink-600' }} transition-colors flex items-center gap-1.5">
                    <span>Seminars</span>
                    <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                </a>

                <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'text-pink-600 font-bold' : 'hover:text-pink-600' }} transition-colors">
                    Agency Services
                </a>

                <a href="{{ route('training') }}" class="{{ request()->routeIs('training') ? 'text-pink-600 font-bold' : 'hover:text-pink-600' }} transition-colors flex items-center gap-1.5" title="Professional IT & Freelancing Training">
                    <span>Training</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold bg-gradient-to-r from-pink-500 to-rose-500 text-white shadow-xs">PRO</span>
                </a>

                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-pink-600 font-bold' : 'hover:text-pink-600' }} transition-colors">
                    About
                </a>

                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-pink-600 font-bold' : 'hover:text-pink-600' }} transition-colors">
                    Contact
                </a>
            </nav>

            <!-- Right: Interactive Search Trigger + Login + Enroll Now Button -->
            <div class="hidden lg:flex items-center space-x-4 shrink-0">
                
                <!-- Interactive Search Button (Opens Search Bar Dropdown) -->
                <button type="button" @click="searchOpen = !searchOpen; if(searchOpen) $nextTick(() => $refs.searchInput.focus())" 
                        class="w-10 h-10 rounded-full bg-slate-100 hover:bg-pink-50 hover:text-pink-600 text-slate-700 flex items-center justify-center transition-all shadow-sm" 
                        title="Search">
                    <svg x-show="!searchOpen" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <svg x-show="searchOpen" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>

                @auth
                    @php
                        $userDashboardUrl = route('dashboard');
                        if (auth()->user()->isAdmin() || auth()->user()->isManager() || auth()->user()->isInstructor()) {
                            $userDashboardUrl = route('admin.dashboard');
                        } else {
                            $userDashboardUrl = route('student.dashboard');
                        }
                    @endphp
                    <a href="{{ $userDashboardUrl }}" 
                       class="px-6 py-2.5 rounded-full bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-sm shadow-md shadow-pink-500/25 transition-all transform hover:scale-105 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        <span>Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-slate-700 hover:text-pink-600 transition-colors">
                        Login
                    </a>

                    <!-- Sign Up Hot Pink Button -->
                    <a href="{{ route('register') }}" 
                       class="px-6 py-2.5 rounded-full bg-[#E11D74] hover:bg-[#C51162] text-white font-bold text-xs shadow-md shadow-pink-500/25 transition-all transform hover:scale-105">
                        Sign Up →
                    </a>
                @endauth

            </div>

            <!-- Mobile Menu Toggle & Search -->
            <div class="flex items-center gap-1.5 sm:gap-2 lg:hidden">
                <button type="button" aria-label="Toggle Search" @click="searchOpen = !searchOpen; if(searchOpen) $nextTick(() => $refs.searchInput.focus())" 
                        class="p-2 rounded-xl text-slate-600 hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
                <button type="button" aria-label="Toggle Navigation Menu" @click="mobileOpen = !mobileOpen" class="p-2 rounded-xl text-slate-600 hover:bg-slate-100">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Animated Search Bar Dropdown (Desktop & Mobile) -->
    <div x-show="searchOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-3"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-3"
         @click.away="searchOpen = false"
         class="border-t border-slate-100 bg-white shadow-xl py-4 sm:py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-[800px] mx-auto space-y-4">
            
            <form action="{{ route('courses.index') }}" method="GET" class="relative flex items-center">
                <input type="text" name="search" x-ref="searchInput" aria-label="Search courses" value="{{ request('search') }}"
                       class="w-full pl-4 sm:pl-6 pr-24 sm:pr-28 py-3 sm:py-3.5 rounded-full bg-slate-50 border-2 border-slate-200 text-sm text-slate-800 focus:bg-white focus:border-pink-500 outline-none shadow-inner transition-all">
                
                <button type="submit" class="absolute right-1.5 sm:right-2 px-4 sm:px-6 py-2 rounded-full bg-[#E11D74] hover:bg-[#C51162] text-white font-bold text-xs shadow-md shadow-pink-500/25 transition-all flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <span>Search</span>
                </button>
            </form>

            <!-- Popular Quick Keywords -->
            <div class="flex flex-wrap items-center gap-2 pt-1 text-xs">
                <span class="text-slate-400 font-medium">Popular:</span>
                <a href="{{ route('courses.index', ['search' => 'Web Development']) }}" class="px-3 py-1 rounded-full bg-slate-100 hover:bg-pink-50 hover:text-pink-600 text-slate-700 transition-colors">
                    Web Development
                </a>
                <a href="{{ route('courses.index', ['search' => 'Digital Marketing']) }}" class="px-3 py-1 rounded-full bg-slate-100 hover:bg-pink-50 hover:text-pink-600 text-slate-700 transition-colors">
                    Digital Marketing
                </a>
                <a href="{{ route('courses.index', ['search' => 'Graphic Design']) }}" class="px-3 py-1 rounded-full bg-slate-100 hover:bg-pink-50 hover:text-pink-600 text-slate-700 transition-colors">
                    Graphic Design
                </a>
                <a href="{{ route('courses.index', ['search' => 'Video Editing']) }}" class="px-3 py-1 rounded-full bg-slate-100 hover:bg-pink-50 hover:text-pink-600 text-slate-700 transition-colors">
                    Video Editing
                </a>
                <a href="{{ route('courses.index', ['search' => 'Basic Office']) }}" class="px-3 py-1 rounded-full bg-slate-100 hover:bg-pink-50 hover:text-pink-600 text-slate-700 transition-colors">
                    Basic Computer
                </a>
            </div>

        </div>
    </div>

    <!-- Mobile Drawer -->
    <div x-show="mobileOpen" x-transition class="lg:hidden bg-white border-b border-slate-100 px-4 pt-3 pb-6 space-y-2">
        <!-- Search Form inside Mobile Menu -->
        <form action="{{ route('courses.index') }}" method="GET" class="relative mb-3">
            <input type="text" name="search" value="{{ request('search') }}" 
                   class="w-full pl-4 pr-10 py-2.5 rounded-full bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:outline-none focus:border-pink-500">
            <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </button>
        </form>

        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('home') ? 'text-pink-600 bg-pink-50' : 'text-slate-800 hover:bg-slate-50' }}">Home</a>
        <a href="{{ route('courses.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('courses.*') ? 'text-pink-600 bg-pink-50' : 'text-slate-800 hover:bg-slate-50' }}">Courses</a>
        <a href="{{ route('micro-job-panel') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('micro-job-panel') || request()->routeIs('student.*') ? 'text-pink-600 bg-pink-50' : 'text-slate-800 hover:bg-slate-50' }}">Micro Job Panel</a>
        <a href="{{ route('seminars.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('seminars.*') || request()->routeIs('live-classes.*') ? 'text-pink-600 bg-pink-50' : 'text-slate-800 hover:bg-slate-50' }}">Seminars</a>
        <a href="{{ route('services') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('services') ? 'text-pink-600 bg-pink-50' : 'text-slate-800 hover:bg-slate-50' }}">Agency Services</a>
        <a href="{{ route('training') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('training') ? 'text-pink-600 bg-pink-50' : 'text-slate-800 hover:bg-slate-50' }} flex items-center justify-between">
            <span>Training</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-pink-100 text-pink-700">PRO</span>
        </a>
        <a href="{{ route('about') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('about') ? 'text-pink-600 bg-pink-50' : 'text-slate-800 hover:bg-slate-50' }}">About</a>
        <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('contact') ? 'text-pink-600 bg-pink-50' : 'text-slate-800 hover:bg-slate-50' }}">Contact</a>

        @auth
            @php
                $mobileDashboardUrl = route('dashboard');
                if (auth()->user()->isAdmin() || auth()->user()->isManager() || auth()->user()->isInstructor()) {
                    $mobileDashboardUrl = route('admin.dashboard');
                } else {
                    $mobileDashboardUrl = route('student.dashboard');
                }
            @endphp
            <div class="pt-4 border-t border-slate-100 flex gap-2">
                <a href="{{ $mobileDashboardUrl }}" class="flex-1 py-2.5 text-center text-xs font-black text-white bg-[#E11D74] rounded-full shadow-md flex items-center justify-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span>Dashboard</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 text-center text-xs font-bold text-rose-600 bg-rose-50 rounded-full border border-rose-200">
                        লগআউট
                    </button>
                </form>
            </div>
        @else
            <div class="pt-4 border-t border-slate-100 flex gap-2">
                <a href="{{ route('login') }}" class="flex-1 py-2 text-center text-sm font-bold text-slate-700 bg-slate-100 rounded-full">Login</a>
                <a href="{{ route('register') }}" class="flex-1 py-2 text-center text-sm font-bold text-white bg-pink-600 rounded-full">Sign Up</a>
            </div>
        @endauth
    </div>
</header>
