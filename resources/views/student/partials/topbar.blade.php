<!-- Standardized Student Top Identity Panel -->
<header class="bg-white rounded-2xl sm:rounded-3xl px-4 sm:px-8 py-3 sm:py-4 border border-slate-200/90 shadow-[0_4px_30px_rgba(0,0,0,0.03)] flex items-center justify-between gap-2 sm:gap-4">
    
    <!-- Left: Breadcrumb / Mobile Hamburger Toggle -->
    <div class="flex items-center gap-2 sm:gap-3 min-w-0">
        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-xl bg-slate-100 text-slate-800 hover:bg-slate-200 font-bold shrink-0" aria-label="Toggle Mobile Navigation">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <div class="flex items-center gap-2 text-xs font-bold text-slate-500 min-w-0">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
            <span class="hidden sm:inline shrink-0">Morning-IT Student Portal</span>
            <span class="hidden sm:inline shrink-0">/</span>
            <span class="text-[#E11D74] font-black truncate">{{ $pageTitle ?? 'Student Dashboard' }}</span>
        </div>
    </div>

    <!-- Right: Quick Actions & Profile Identity Card -->
    <div class="flex items-center gap-2 sm:gap-4 shrink-0">
        
        <!-- Public Site Link -->
        <a href="{{ route('home') }}" target="_blank" class="hidden md:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-pink-50 hover:text-pink-600 text-xs font-black text-slate-700 transition-colors">
            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
            <span>Website</span>
        </a>

        <!-- Wallet Balance Pill -->
        @php $userWallet = auth()->user()->getOrCreateWallet(); @endphp
        <a href="{{ route('student.wallet') }}" class="flex items-center gap-1.5 sm:gap-2 px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-xl sm:rounded-2xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/80 transition-colors">
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            <span class="font-heading font-black text-xs text-emerald-950 font-mono whitespace-nowrap">৳ {{ number_format($userWallet->balance, 2) }}</span>
        </a>

        <!-- Student Profile Identity Badge (Clickable to Settings) -->
        <a href="{{ route('student.settings') }}" class="flex items-center gap-3 pl-2 sm:pl-3 sm:border-l border-slate-200 hover:opacity-90 transition-opacity group">
            <div class="text-right hidden sm:block">
                <p class="font-heading font-black text-xs sm:text-sm text-slate-950 group-hover:text-pink-600 leading-tight transition-colors">
                    {{ auth()->user()->name ?? 'Student' }}
                </p>
                <p class="text-[10px] font-extrabold text-[#E11D74] uppercase tracking-wider mt-0.5 flex items-center justify-end gap-1">
                    <svg class="w-3 h-3 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                    <span>Student Trainee</span>
                </p>
            </div>

            <div class="relative shrink-0">
                @if(auth()->user()->avatar)
                    <img src="{{ str_starts_with(auth()->user()->avatar, 'http') ? auth()->user()->avatar : asset(ltrim(auth()->user()->avatar, '/')) }}" alt="{{ auth()->user()->name }}" class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl sm:rounded-2xl object-cover border-2 border-pink-500 shadow-md">
                @else
                    <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl sm:rounded-2xl bg-gradient-to-tr from-[#E11D74] to-[#C51162] text-white flex items-center justify-center font-heading font-black text-xs sm:text-sm border-2 border-pink-400 shadow-md">
                        {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 2)) }}
                    </div>
                @endif
                <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 sm:w-3.5 sm:h-3.5 rounded-full bg-emerald-500 border-2 border-white"></span>
            </div>
        </a>

    </div>

</header>
