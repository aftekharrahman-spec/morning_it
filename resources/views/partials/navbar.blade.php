<header x-data="morningStickyNavbar()"
        x-init="init()"
        @click.away="mobileOpen = false"
        @keydown.escape.window="mobileOpen = false; searchOpen = false"
        :class="scrolled
            ? 'bg-white/88 backdrop-blur-xl border-b border-pink-100/90 shadow-[0_14px_38px_-12px_rgba(10,17,40,0.14)]'
            : 'bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.04)]'"
        class="sticky {{ request()->has('editor') ? 'top-12' : 'top-0' }} z-50 transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]">

    <!-- Subtle Animated Scrolled Accent Edge -->
    <div x-show="scrolled"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-cloak
         aria-hidden="true"
         class="h-[2px] w-full bg-gradient-to-r from-[#E11D74] via-[#FFB800] to-[#E11D74] opacity-85"></div>

    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        <div :class="scrolled ? 'h-14 sm:h-[68px]' : 'h-16 sm:h-20'"
             class="flex items-center justify-between gap-2 sm:gap-4 transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]">
            
            <!-- Left: Official Morning-IT Logo -->
            <a href="{{ route('home') }}"
               class="flex items-center shrink-0 group py-1 transition-transform duration-300 hover:scale-[1.02]"
               title="Morning-IT Training Institute & Digital Agency">
                <img src="{{ asset('images/logo.png') }}?v=4"
                     alt="Morning-IT Logo"
                     :class="scrolled ? 'h-8 sm:h-10 md:h-11' : 'h-9 sm:h-11 md:h-12'"
                     class="w-auto object-contain transition-all duration-300">
            </a>

            <!-- Center: Navigation Links with Motion Sliding Active/Hover Pill -->
            <nav x-ref="desktopNav"
                 @mouseleave="resetIndicator()"
                 @resize.window.debounce.100ms="resetIndicator()"
                 class="relative hidden lg:flex items-center gap-0.5 xl:gap-1 px-1.5 py-1 rounded-full bg-slate-50/70 border border-slate-200/70 text-[12.5px] xl:text-[13.5px] font-semibold text-slate-700 whitespace-nowrap">

                <!-- Framer-Motion Spring Floating Pill Indicator -->
                <span x-ref="navIndicator"
                      aria-hidden="true"
                      style="left: 0px; width: 0px; opacity: 0;"
                      class="pointer-events-none absolute top-1 bottom-1 rounded-full bg-white border border-pink-200/90 shadow-[0_4px_14px_-4px_rgba(225,29,116,0.22)]">
                    <span class="absolute bottom-0.5 left-3 right-3 h-[2px] rounded-full bg-gradient-to-r from-[#E11D74] via-rose-500 to-[#FFB800]"></span>
                </span>

                <a href="{{ route('home') }}"
                   data-nav-item="true"
                   @if(request()->routeIs('home')) data-active="true" @endif
                   @mouseenter="moveIndicator($el)"
                   @focus="moveIndicator($el)"
                   class="relative z-10 px-2.5 xl:px-3 py-1.5 rounded-full {{ request()->routeIs('home') ? 'text-pink-600 font-bold' : 'hover:text-pink-600' }} transition-colors">
                    Home
                </a>

                <a href="{{ route('courses.index') }}"
                   data-nav-item="true"
                   @if(request()->routeIs('courses.*')) data-active="true" @endif
                   @mouseenter="moveIndicator($el)"
                   @focus="moveIndicator($el)"
                   class="relative z-10 px-2.5 xl:px-3 py-1.5 rounded-full {{ request()->routeIs('courses.*') ? 'text-pink-600 font-bold' : 'hover:text-pink-600' }} transition-colors">
                    Courses
                </a>

                <!-- Micro Job Panel (Requires Login -> Student Task Console) -->
                <a href="{{ route('micro-job-panel') }}"
                   data-nav-item="true"
                   @if(request()->routeIs('micro-job-panel') || request()->routeIs('student.tasks') || request()->routeIs('student.*')) data-active="true" @endif
                   @mouseenter="moveIndicator($el)"
                   @focus="moveIndicator($el)"
                   class="relative z-10 px-2.5 xl:px-3 py-1.5 rounded-full {{ request()->routeIs('micro-job-panel') || request()->routeIs('student.tasks') || request()->routeIs('student.*') ? 'text-pink-600 font-bold' : 'hover:text-pink-600' }} transition-colors flex items-center gap-1.5"
                   title="Student Micro-Job Console & Earning Portal">
                    <span>Micro Job Panel</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                </a>

                <a href="{{ route('seminars.index') }}"
                   data-nav-item="true"
                   @if(request()->routeIs('seminars.*') || request()->routeIs('live-classes.*')) data-active="true" @endif
                   @mouseenter="moveIndicator($el)"
                   @focus="moveIndicator($el)"
                   class="relative z-10 px-2.5 xl:px-3 py-1.5 rounded-full {{ request()->routeIs('seminars.*') || request()->routeIs('live-classes.*') ? 'text-pink-600 font-bold' : 'hover:text-pink-600' }} transition-colors flex items-center gap-1.5">
                    <span>Seminars</span>
                    <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                </a>

                <a href="{{ route('services') }}"
                   data-nav-item="true"
                   @if(request()->routeIs('services')) data-active="true" @endif
                   @mouseenter="moveIndicator($el)"
                   @focus="moveIndicator($el)"
                   class="relative z-10 px-2.5 xl:px-3 py-1.5 rounded-full {{ request()->routeIs('services') ? 'text-pink-600 font-bold' : 'hover:text-pink-600' }} transition-colors">
                    Agency Services
                </a>

                <a href="{{ route('training') }}"
                   data-nav-item="true"
                   @if(request()->routeIs('training')) data-active="true" @endif
                   @mouseenter="moveIndicator($el)"
                   @focus="moveIndicator($el)"
                   class="relative z-10 px-2.5 xl:px-3 py-1.5 rounded-full {{ request()->routeIs('training') ? 'text-pink-600 font-bold' : 'hover:text-pink-600' }} transition-colors flex items-center gap-1.5"
                   title="Professional IT & Freelancing Training">
                    <span>Training</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold bg-gradient-to-r from-pink-500 to-rose-500 text-white shadow-xs">PRO</span>
                </a>

                <a href="{{ route('about') }}"
                   data-nav-item="true"
                   @if(request()->routeIs('about')) data-active="true" @endif
                   @mouseenter="moveIndicator($el)"
                   @focus="moveIndicator($el)"
                   class="relative z-10 px-2.5 xl:px-3 py-1.5 rounded-full {{ request()->routeIs('about') ? 'text-pink-600 font-bold' : 'hover:text-pink-600' }} transition-colors">
                    About
                </a>

                <a href="{{ route('contact') }}"
                   data-nav-item="true"
                   @if(request()->routeIs('contact')) data-active="true" @endif
                   @mouseenter="moveIndicator($el)"
                   @focus="moveIndicator($el)"
                   class="relative z-10 px-2.5 xl:px-3 py-1.5 rounded-full {{ request()->routeIs('contact') ? 'text-pink-600 font-bold' : 'hover:text-pink-600' }} transition-colors">
                    Contact
                </a>
            </nav>

            <!-- Right: Interactive Search Trigger + Login + Sign Up Button -->
            <div class="hidden lg:flex items-center space-x-3 xl:space-x-4 shrink-0">
                
                <!-- Interactive Search Button (Opens Search Bar Dropdown) -->
                <button type="button" @click="searchOpen = !searchOpen; if(searchOpen) $nextTick(() => $refs.searchInput.focus())" 
                        class="w-9 h-9 xl:w-10 xl:h-10 rounded-full bg-slate-100 hover:bg-pink-50 hover:text-pink-600 text-slate-700 flex items-center justify-center transition-all duration-200 hover:scale-105 active:scale-95 shadow-sm cursor-pointer" 
                        title="Search">
                    <svg x-show="!searchOpen" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <svg x-show="searchOpen" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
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
                       class="px-5 xl:px-6 py-2.5 rounded-full bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:brightness-105 text-white font-extrabold text-sm shadow-md shadow-pink-500/25 transition-all duration-200 transform hover:scale-105 active:scale-95 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        <span>Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-slate-700 hover:text-pink-600 transition-colors px-2 py-1.5 rounded-full hover:bg-pink-50/70">
                        Login
                    </a>

                    <!-- Sign Up Hot Pink Button -->
                    <a href="{{ route('register') }}" 
                       class="group px-5 xl:px-6 py-2.5 rounded-full bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:brightness-105 text-white font-bold text-xs shadow-md shadow-pink-500/25 transition-all duration-200 transform hover:scale-105 active:scale-95 inline-flex items-center gap-1.5">
                        <span>Sign Up</span>
                        <span class="transition-transform duration-200 group-hover:translate-x-0.5">→</span>
                    </a>
                @endauth

            </div>

            <!-- Mobile Menu Toggle & Search -->
            <div class="flex items-center gap-1.5 sm:gap-2 lg:hidden">
                <button type="button" aria-label="Toggle Search" @click="searchOpen = !searchOpen; mobileOpen = false; if(searchOpen) $nextTick(() => $refs.searchInput.focus())" 
                        class="p-2 rounded-xl text-slate-600 hover:bg-slate-100 hover:text-pink-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
                <button type="button" aria-label="Toggle Navigation Menu" @click="toggleMobile()" class="p-2 rounded-xl text-slate-600 hover:bg-slate-100 hover:text-pink-600 transition-colors">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Animated Search Bar Dropdown (Desktop & Mobile) -->
    <div x-show="searchOpen"
         x-cloak
         x-transition:enter="transition ease-[cubic-bezier(0.22,1,0.36,1)] duration-250"
         x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.99]"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 -translate-y-2 scale-[0.99]"
         @click.away="searchOpen = false"
         class="border-t border-slate-100 bg-white/95 backdrop-blur-xl shadow-xl py-4 sm:py-6 px-4 sm:px-6 lg:px-8">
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

    <!-- Mobile Drawer with Spring Stagger -->
    <div x-show="mobileOpen"
         x-cloak
         x-ref="mobileDrawer"
         x-transition:enter="transition ease-[cubic-bezier(0.22,1,0.36,1)] duration-250"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="lg:hidden bg-white/95 backdrop-blur-xl border-b border-slate-100 shadow-xl px-4 pt-3 pb-6 space-y-2 max-h-[calc(100vh-4.5rem)] overflow-y-auto">
        <!-- Search Form inside Mobile Menu -->
        <form action="{{ route('courses.index') }}" method="GET" class="relative mb-3">
            <input type="text" name="search" value="{{ request('search') }}" 
                   class="w-full pl-4 pr-10 py-2.5 rounded-full bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:outline-none focus:border-pink-500">
            <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </button>
        </form>

        <a href="{{ route('home') }}" data-mobile-nav-item="true" class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('home') ? 'text-pink-600 bg-pink-50 border border-pink-100' : 'text-slate-800 hover:bg-slate-50' }} transition-colors">Home</a>
        <a href="{{ route('courses.index') }}" data-mobile-nav-item="true" class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('courses.*') ? 'text-pink-600 bg-pink-50 border border-pink-100' : 'text-slate-800 hover:bg-slate-50' }} transition-colors">Courses</a>
        <a href="{{ route('micro-job-panel') }}" data-mobile-nav-item="true" class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('micro-job-panel') || request()->routeIs('student.*') ? 'text-pink-600 bg-pink-50 border border-pink-100' : 'text-slate-800 hover:bg-slate-50' }} transition-colors">Micro Job Panel</a>
        <a href="{{ route('seminars.index') }}" data-mobile-nav-item="true" class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('seminars.*') || request()->routeIs('live-classes.*') ? 'text-pink-600 bg-pink-50 border border-pink-100' : 'text-slate-800 hover:bg-slate-50' }} transition-colors">Seminars</a>
        <a href="{{ route('services') }}" data-mobile-nav-item="true" class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('services') ? 'text-pink-600 bg-pink-50 border border-pink-100' : 'text-slate-800 hover:bg-slate-50' }} transition-colors">Agency Services</a>
        <a href="{{ route('training') }}" data-mobile-nav-item="true" class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('training') ? 'text-pink-600 bg-pink-50 border border-pink-100' : 'text-slate-800 hover:bg-slate-50' }} flex items-center justify-between transition-colors">
            <span>Training</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-pink-100 text-pink-700">PRO</span>
        </a>
        <a href="{{ route('about') }}" data-mobile-nav-item="true" class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('about') ? 'text-pink-600 bg-pink-50 border border-pink-100' : 'text-slate-800 hover:bg-slate-50' }} transition-colors">About</a>
        <a href="{{ route('contact') }}" data-mobile-nav-item="true" class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('contact') ? 'text-pink-600 bg-pink-50 border border-pink-100' : 'text-slate-800 hover:bg-slate-50' }} transition-colors">Contact</a>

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
                <a href="{{ route('login') }}" class="flex-1 py-2.5 text-center text-sm font-bold text-slate-700 bg-slate-100 rounded-full">Login</a>
                <a href="{{ route('register') }}" class="flex-1 py-2.5 text-center text-sm font-bold text-white bg-gradient-to-r from-[#E11D74] to-[#C51162] rounded-full shadow-md shadow-pink-500/20">Sign Up →</a>
            </div>
        @endauth
    </div>
</header>

<script>
window.morningStickyNavbar = function() {
    return {
        mobileOpen: false,
        searchOpen: false,
        scrolled: false,
        motionLib: null,
        hasInitializedIndicator: false,

        init() {
            const onScroll = () => {
                this.scrolled = (window.scrollY || document.documentElement.scrollTop || 0) > 18;
            };
            onScroll();
            window.addEventListener('scroll', onScroll, { passive: true });

            // Progressively load Framer Motion's vanilla Motion engine for spring physics
            if (typeof window !== 'undefined' && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                import('https://cdn.jsdelivr.net/npm/motion@11.11.17/+esm')
                    .then((mod) => {
                        this.motionLib = mod;
                    })
                    .catch(() => {});
            }

            this.$nextTick(() => {
                this.resetIndicator(true);
            });
        },

        toggleMobile() {
            this.mobileOpen = !this.mobileOpen;
            this.searchOpen = false;
            if (this.mobileOpen) {
                this.$nextTick(() => {
                    const items = this.$refs.mobileDrawer?.querySelectorAll('[data-mobile-nav-item="true"]');
                    if (items && items.length && this.motionLib?.animate && this.motionLib?.stagger) {
                        this.motionLib.animate(
                            items,
                            { opacity: [0, 1], transform: ['translateY(-6px)', 'translateY(0px)'] },
                            { duration: 0.28, delay: this.motionLib.stagger(0.03), easing: [0.22, 1, 0.36, 1] }
                        );
                    }
                });
            }
        },

        moveIndicator(targetEl, immediate = false) {
            const indicator = this.$refs.navIndicator;
            const nav = this.$refs.desktopNav;
            if (!indicator || !nav || !targetEl) return;

            const left = targetEl.offsetLeft;
            const width = targetEl.offsetWidth;
            if (!width) return;

            if (immediate || !this.hasInitializedIndicator) {
                indicator.style.left = left + 'px';
                indicator.style.width = width + 'px';
                indicator.style.opacity = '1';
                this.hasInitializedIndicator = true;
                return;
            }

            if (this.motionLib?.animate) {
                this.motionLib.animate(
                    indicator,
                    { left: `${left}px`, width: `${width}px`, opacity: 1 },
                    { type: 'spring', stiffness: 460, damping: 34, mass: 0.7 }
                );
            } else {
                indicator.style.transition = 'left 260ms cubic-bezier(0.22, 1, 0.36, 1), width 260ms cubic-bezier(0.22, 1, 0.36, 1), opacity 180ms ease';
                indicator.style.left = left + 'px';
                indicator.style.width = width + 'px';
                indicator.style.opacity = '1';
            }
        },

        resetIndicator(immediate = false) {
            const nav = this.$refs.desktopNav;
            const indicator = this.$refs.navIndicator;
            if (!nav || !indicator) return;
            const activeEl = nav.querySelector('[data-active="true"]');
            if (activeEl) {
                this.moveIndicator(activeEl, immediate);
            } else if (this.motionLib?.animate && !immediate) {
                this.motionLib.animate(indicator, { opacity: 0 }, { duration: 0.2 });
            } else {
                indicator.style.opacity = '0';
            }
        }
    };
};
</script>
