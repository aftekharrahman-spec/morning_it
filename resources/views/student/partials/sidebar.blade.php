<!-- Standardized Student Sidebar (Matching Admin Portal Navy & Hot Pink Brand Aesthetic) -->
@php
    $userWallet = auth()->user()->getOrCreateWallet();
    $activeTasksCount = \App\Models\MicroJob::where('status', 'active')->count();
    $pendingProofsCount = \App\Models\JobSubmission::where('user_id', auth()->id())->where('status', 'pending')->count();
    $hasApprovedAdmission = auth()->user()->isApproved();
@endphp

<!-- Mobile Backdrop -->
<div x-show="sidebarOpen" 
     x-transition:enter="transition-opacity ease-linear duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="sidebarOpen = false" 
     class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 lg:hidden"
     style="display: none;" x-cloak></div>

<aside :class="sidebarOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full lg:translate-x-0'" 
       class="fixed lg:static inset-y-0 left-0 z-50 w-72 lg:w-64 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-[0_4px_30px_rgba(0,0,0,0.03)] flex flex-col justify-between shrink-0 transition-transform duration-300 ease-in-out overflow-y-auto m-2 sm:m-3 lg:m-0">
    
    <div class="space-y-8">
        <!-- Top Logo & Mobile Close -->
        <div class="flex items-center justify-between px-2">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <img src="{{ asset('images/logo.png') }}?v=4" alt="Morning-IT Logo" class="h-9 w-auto object-contain transition-transform group-hover:scale-105">
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-xl bg-slate-100 text-slate-500 hover:bg-slate-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Section 1: MENU -->
        <div class="space-y-2">
            <span class="text-[11px] font-black uppercase tracking-wider text-slate-400 px-3">MENU</span>
            <nav class="space-y-1.5">
                
                <!-- 1. Dashboard -->
                <a href="{{ route('student.dashboard') }}" 
                   class="flex items-center gap-3 px-3.5 py-3 rounded-2xl {{ request()->routeIs('student.dashboard') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-pink-50/60 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                    <div class="w-8 h-8 rounded-xl {{ request()->routeIs('student.dashboard') ? 'bg-gradient-to-tr from-[#E11D74] to-[#C51162] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    </div>
                    <span>Dashboard</span>
                </a>

                <!-- 2. Micro Jobs (মাইক্রো জব ও টাস্ক) -->
                <a href="{{ route('student.tasks') }}" 
                   class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('student.tasks') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-pink-50/60 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl {{ request()->routeIs('student.tasks') ? 'bg-gradient-to-tr from-[#E11D74] to-[#C51162] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <span>Micro Jobs</span>
                    </div>
                    @if($hasApprovedAdmission)
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black {{ request()->routeIs('student.tasks') ? 'bg-[#E11D74] text-white' : 'bg-pink-100 text-pink-800' }}">{{ $activeTasksCount }}</span>
                    @else
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800 flex items-center gap-1" title="অ্যাডমিন অনুমোদন প্রয়োজন">
                        <svg class="w-3 h-3 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        লক
                    </span>
                    @endif
                </a>

                <!-- 3. Task Submissions (প্রুফ ও সাবমিশন ট্র্যাকার) -->
                <a href="{{ route('student.submissions') }}" 
                   class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('student.submissions') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-pink-50/60 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl {{ request()->routeIs('student.submissions') ? 'bg-gradient-to-tr from-[#E11D74] to-[#C51162] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <span>Task Proofs</span>
                    </div>
                    @if($pendingProofsCount > 0)
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800">{{ $pendingProofsCount }}</span>
                    @endif
                </a>

                <!-- 4. Live Classes (লাইভ ক্লাস ও শিডিউল) -->
                <a href="{{ route('student.live-classes') }}" 
                   class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('student.live-classes') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-pink-50/60 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl {{ request()->routeIs('student.live-classes') ? 'bg-gradient-to-tr from-[#E11D74] to-[#C51162] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        </div>
                        <span>Live Classes</span>
                    </div>
                    @if($hasApprovedAdmission)
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    @else
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800 flex items-center gap-1" title="অ্যাডমিন অনুমোদন প্রয়োজন">
                        <svg class="w-3 h-3 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        লক
                    </span>
                    @endif
                </a>

                <!-- 5. Earnings & Wallet (আমার ওয়ালেট ও উইথড্র) -->
                <a href="{{ route('student.wallet') }}" 
                   class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('student.wallet') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-pink-50/60 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl {{ request()->routeIs('student.wallet') ? 'bg-gradient-to-tr from-[#E11D74] to-[#C51162] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <span>Wallet & Payouts</span>
                    </div>
                    @if($hasApprovedAdmission)
                    <span class="text-xs font-black text-emerald-700 font-mono bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">৳ {{ number_format($userWallet->balance, 0) }}</span>
                    @else
                    <span class="text-[10px] font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md border border-amber-200">পেন্ডিং</span>
                    @endif
                </a>

                <!-- 6. Affiliate & Agency Leads (অ্যাফিলিয়েট ও প্রজেক্ট রেফারেল) -->
                <a href="{{ route('student.affiliate.index') }}" 
                   class="flex items-center justify-between px-3.5 py-3 rounded-2xl {{ request()->routeIs('student.affiliate.*') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-pink-50/60 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl {{ request()->routeIs('student.affiliate.*') ? 'bg-gradient-to-tr from-[#E11D74] to-[#C51162] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        </div>
                        <span>Affiliate & Leads</span>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-pink-100 text-pink-700">নতুন</span>
                </a>

                <!-- 7. Settings (সেটিংস) -->
                <a href="{{ route('student.settings') }}" 
                   class="flex items-center gap-3 px-3.5 py-3 rounded-2xl {{ request()->routeIs('student.settings') ? 'bg-pink-50 text-pink-900 font-extrabold border-2 border-pink-300/80 shadow-sm' : 'text-slate-700 hover:bg-pink-50/60 hover:text-pink-600 font-bold' }} text-sm transition-all group">
                    <div class="w-8 h-8 rounded-xl {{ request()->routeIs('student.settings') ? 'bg-gradient-to-tr from-[#E11D74] to-[#C51162] text-white shadow-md shadow-pink-500/25' : 'bg-slate-100 group-hover:bg-pink-100 text-slate-600 group-hover:text-pink-600' }} flex items-center justify-center shrink-0 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <span>Settings</span>
                </a>
            </nav>
        </div>

    </div>

    <!-- Bottom: Only Logout Option -->
    <div class="pt-4 border-t border-slate-100">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-rose-600 hover:bg-rose-50 font-black text-sm transition-all group">
                <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0 group-hover:bg-rose-100 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </div>
                <span>Logout</span>
            </button>
        </form>
    </div>

</aside>
