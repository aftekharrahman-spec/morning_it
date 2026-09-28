<div class="bg-gradient-to-r from-slate-900 via-orange-950 to-slate-900 text-white text-xs py-2.5 px-4 relative z-40 border-b border-orange-500/20">
    <div class="max-w-[1360px] mx-auto flex flex-wrap items-center justify-between gap-3">
        
        <!-- Left: Live Admission Status -->
        <div class="flex items-center space-x-3 overflow-hidden">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-orange-600 text-white shadow-sm tracking-wider uppercase">
                <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                ADMISSION LIVE
            </span>

            <span class="font-medium text-slate-200 truncate text-xs inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-orange-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                <span><strong class="text-orange-400">2400+ Students Enrolled • Admission Open:</strong> Web Dev, Digital Marketing, UI/UX & Office Computing (Chapainawabganj Campus & Online)</span>
            </span>
        </div>

        <!-- Right: Countdown & Quick Action -->
        <div class="hidden sm:flex items-center gap-4 ml-auto text-xs">
            <div class="flex items-center gap-1.5 text-slate-300">
                <span class="text-slate-400">Hotline:</span>
                <a href="tel:+8801707240307" class="text-orange-400 font-bold hover:underline">{{ \App\Models\SiteSetting::get('site_phone', '+880 1707-240307') }}</a>
            </div>

            <a href="{{ route('courses.index') }}" 
               class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gradient-to-r from-[#F37021] to-[#FFAA33] hover:brightness-110 text-white font-bold text-[11px] shadow-sm transition-all transform hover:scale-105">
                <span>Apply Scholarship (40% OFF)</span>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

    </div>
</div>
