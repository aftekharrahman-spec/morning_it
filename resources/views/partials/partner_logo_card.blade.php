@php
    $pName = $partner['name'] ?? 'Partner';
    $pPreset = $partner['preset'] ?? 'custom';
    $pLogoUrl = trim($partner['logo_url'] ?? '');
    $pUrl = !empty($partner['url']) ? $partner['url'] : '#';
    $itemIndex = $index ?? 0;
    $gradientPrefix = $gradientPrefix ?? 'partner';

    $normName = strtolower(trim($pName));
    $isMitlance = $pPreset === 'mitlance' || str_contains($normName, 'mitlance');
    $isUpwork = $pPreset === 'upwork' || str_contains($normName, 'upwork');
    $isFiverr = $pPreset === 'fiverr' || str_contains($normName, 'fiverr');
    $isFreelancer = $pPreset === 'freelancer' || str_contains($normName, 'freelancer');
    $isGuru = $pPreset === 'guru' || str_contains($normName, 'guru');
    $isShutterstock = $pPreset === 'shutterstock' || str_contains($normName, 'shutterstock') || str_contains($normName, 'shutter');
    $isGoogle = $pPreset === 'google' || $pPreset === 'google_ads' || str_contains($normName, 'google');
    $isYoutube = $pPreset === 'youtube' || str_contains($normName, 'youtube');
    $isMeta = $pPreset === 'meta' || str_contains($normName, 'meta') || str_contains($normName, 'facebook');
    $isLinkedin = $pPreset === 'linkedin' || str_contains($normName, 'linkedin');
    $isGithub = $pPreset === 'github' || str_contains($normName, 'github');
    $isEnvato = $pPreset === 'envato' || str_contains($normName, 'envato') || str_contains($normName, 'themeforest');
    $isBehance = $pPreset === 'behance' || str_contains($normName, 'behance');
    $isDribbble = $pPreset === 'dribbble' || str_contains($normName, 'dribbble');
@endphp

<a href="{{ $pUrl }}" target="_blank" rel="noopener noreferrer" 
   class="inline-flex items-center justify-center px-2.5 sm:px-4 py-2 group transition-all duration-300 ease-out transform hover:scale-108 hover:-translate-y-1.5 active:scale-95 select-none text-center cursor-pointer logo-air-flutter max-w-full">

    {{-- 1. Direct Image Logo (Custom Logo URL or Brand Image) --}}
    @if(!empty($pLogoUrl))
        <img src="{{ \Illuminate\Support\Str::startsWith($pLogoUrl, ['http://', 'https://']) ? $pLogoUrl : asset(ltrim($pLogoUrl, '/')) }}" 
             alt="{{ $pName }}" 
             class="h-14 sm:h-24 md:h-28 lg:h-32 max-w-[200px] sm:max-w-[360px] md:max-w-[420px] w-auto object-contain rounded-2xl drop-shadow-[0_4px_16px_rgba(0,0,0,0.12)] group-hover:drop-shadow-[0_12px_32px_rgba(0,0,0,0.22)] group-hover:scale-106 transition-all duration-300"
             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
        <div class="hidden items-center gap-2 sm:gap-3">
            <span class="w-3.5 h-3.5 sm:w-4 sm:h-4 rounded-full bg-pink-500 shadow-[0_2px_10px_rgba(236,72,153,0.5)]"></span>
            <span class="font-heading font-black text-xl sm:text-4xl md:text-[40px] text-slate-800 tracking-tight">{{ $pName }}</span>
        </div>

    {{-- 2. Presets & Smart Brand Logo Fallbacks --}}
    @elseif($isMitlance)
        <img src="{{ asset('images/mitlance-logo.png') }}" 
             alt="Mitlance" 
             class="h-14 sm:h-24 md:h-28 lg:h-32 max-w-[200px] sm:max-w-[360px] md:max-w-[420px] w-auto object-contain drop-shadow-[0_4px_16px_rgba(79,70,229,0.25)] group-hover:drop-shadow-[0_12px_32px_rgba(79,70,229,0.5)] group-hover:scale-106 transition-all duration-300"
             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
        <div class="hidden items-center gap-2 sm:gap-3">
            <div class="w-9 h-9 sm:w-14 sm:h-14 rounded-2xl bg-gradient-to-tr from-indigo-700 to-indigo-500 text-white font-extrabold flex items-center justify-center text-lg sm:text-2xl shadow-[0_4px_16px_rgba(79,70,229,0.4)] group-hover:rotate-6 transition-all duration-300">M</div>
            <span class="font-heading font-black text-xl xs:text-2xl sm:text-4xl md:text-[40px] text-indigo-700 tracking-tight">Mitlance</span>
        </div>

    @elseif($isUpwork)
        <div class="flex items-center gap-2 sm:gap-4 drop-shadow-[0_4px_16px_rgba(20,168,0,0.3)] group-hover:drop-shadow-[0_8px_28px_rgba(20,168,0,0.6)] transition-all duration-300">
            <svg class="w-9 h-9 sm:w-14 sm:h-14 md:w-16 md:h-16 text-[#14A800] shrink-0 group-hover:scale-110 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
                <path d="M18.561 13.158c-1.102 0-2.135-.467-3.074-1.227l.228-1.076.008-.042c.207-1.143.849-3.06 2.839-3.06 1.492 0 2.703 1.212 2.703 2.703-.001 1.489-1.212 2.702-2.704 2.702zm0-8.14c-2.539 0-4.51 1.649-5.31 4.366-1.22-1.834-2.148-4.036-2.687-5.892H7.828v7.195c0 1.961-1.591 3.552-3.552 3.552s-3.552-1.591-3.552-3.552V3.492H0v7.195c0 3.468 2.808 6.277 6.277 6.277s6.277-2.809 6.277-6.277c0-.285-.02-.566-.059-.842.842.848 1.838 1.482 3.018 1.821l-1.637 7.726h2.797l1.096-5.169c.264.048.536.075.815.075 3.031 0 5.488-2.457 5.488-5.488 0-3.031-2.457-5.488-5.511-5.488z"/>
            </svg>
            <span class="font-heading font-black text-2xl xs:text-3xl sm:text-4xl md:text-[42px] text-[#14A800] tracking-tight">upwork</span>
        </div>

    @elseif($isFiverr)
        <div class="flex items-center gap-2 sm:gap-4 transition-all duration-300">
            <div class="w-9 h-9 sm:w-14 sm:h-14 md:w-16 md:h-16 rounded-xl sm:rounded-2xl bg-gradient-to-tr from-[#109655] to-[#1DBF73] text-white flex items-center justify-center font-black text-lg sm:text-3xl shadow-[0_4px_16px_rgba(29,191,115,0.45)] group-hover:shadow-[0_8px_28px_rgba(29,191,115,0.75)] group-hover:rotate-6 transition-all duration-300">
                fi
            </div>
            <span class="font-heading font-black text-2xl xs:text-3xl sm:text-4xl md:text-[44px] text-slate-900 tracking-tight drop-shadow-[0_2px_12px_rgba(0,0,0,0.08)]">fiverr<span class="text-[#1DBF73] drop-shadow-[0_2px_10px_rgba(29,191,115,0.6)]">.</span></span>
        </div>

    @elseif($isFreelancer)
        <div class="flex items-center gap-2 sm:gap-4 drop-shadow-[0_4px_16px_rgba(41,178,254,0.35)] group-hover:drop-shadow-[0_8px_28px_rgba(41,178,254,0.7)] transition-all duration-300">
            <svg class="w-9 h-9 sm:w-14 sm:h-14 md:w-16 md:h-16 text-[#29B2FE] shrink-0 group-hover:scale-110 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
                <path d="M14.076 0L8.797 4.966l4.237 3.322L14.076 0zm-5.016.942L0 9.42l7.24 1.258 1.82-9.736zm5.836 8.356L10.37 12.35l4.894 11.65 8.736-14.702h-9.098v-.002zm-6.666 4.02L.812 11.758l7.228 10.984.186-9.424z"/>
            </svg>
            <span class="font-heading font-black text-xl xs:text-2xl sm:text-4xl md:text-[42px] text-slate-900 tracking-tight">freelancer</span>
        </div>

    @elseif($isGuru)
        <div class="flex items-center gap-2 sm:gap-4 transition-all duration-300">
            <div class="w-9 h-9 sm:w-14 sm:h-14 md:w-16 md:h-16 rounded-xl sm:rounded-2xl bg-gradient-to-tr from-[#11314C] to-[#2581CE] text-white flex items-center justify-center font-black text-lg sm:text-3xl shadow-[0_4px_16px_rgba(37,129,206,0.45)] group-hover:shadow-[0_8px_28px_rgba(37,129,206,0.75)] group-hover:rotate-6 transition-all duration-300">
                G
            </div>
            <span class="font-heading font-black text-2xl xs:text-3xl sm:text-4xl md:text-[42px] text-[#11314C] tracking-tight">guru<span class="text-[#2581CE] text-xl sm:text-3xl md:text-4xl font-bold">.com</span></span>
        </div>

    @elseif($isShutterstock)
        <div class="flex items-center gap-2 sm:gap-4 drop-shadow-[0_4px_16px_rgba(238,43,36,0.3)] group-hover:drop-shadow-[0_8px_28px_rgba(238,43,36,0.65)] transition-all duration-300">
            <svg class="w-9 h-9 sm:w-14 sm:h-14 md:w-16 md:h-16 text-[#EE2B24] shrink-0 group-hover:scale-110 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm0 4.8a7.2 7.2 0 1 1 0 14.4 7.2 7.2 0 0 1 0-14.4zm-1.8 3.6a3.6 3.6 0 0 0-3.6 3.6h2.4a1.2 1.2 0 0 1 1.2-1.2V8.4zm3.6 1.2a1.2 1.2 0 0 1 1.2 1.2h2.4a3.6 3.6 0 0 0-3.6-3.6v2.4zm-1.8 4.8a1.2 1.2 0 0 1-1.2-1.2H7.8a3.6 3.6 0 0 0 3.6 3.6v-2.4zm2.4 1.2a3.6 3.6 0 0 0 3.6-3.6h-2.4a1.2 1.2 0 0 1-1.2 1.2v2.4z"/>
            </svg>
            <span class="font-heading font-black text-xl xs:text-2xl sm:text-4xl md:text-[42px] text-slate-900 tracking-tight">shutterstock</span>
        </div>

    @elseif($isGoogle)
        <div class="flex items-center gap-2 sm:gap-4 drop-shadow-[0_4px_16px_rgba(66,133,244,0.3)] group-hover:drop-shadow-[0_8px_28px_rgba(234,67,53,0.5)] transition-all duration-300">
            <svg class="w-9 h-9 sm:w-14 sm:h-14 md:w-16 md:h-16 shrink-0 group-hover:scale-110 transition-transform duration-300" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.33 24 12 24z"/>
                <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 10.04 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
            </svg>
            <span class="font-heading font-black text-xl xs:text-2xl sm:text-4xl md:text-[42px] text-slate-800 tracking-tight">{{ $pName }}</span>
        </div>

    @elseif($isYoutube)
        <div class="flex items-center gap-2 sm:gap-4 drop-shadow-[0_4px_18px_rgba(255,0,0,0.35)] group-hover:drop-shadow-[0_8px_30px_rgba(255,0,0,0.7)] transition-all duration-300">
            <svg class="w-9 h-9 sm:w-15 sm:h-15 md:w-17 md:h-17 text-[#FF0000] shrink-0 group-hover:scale-110 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
            </svg>
            <span class="font-heading font-black text-2xl xs:text-3xl sm:text-4xl md:text-[42px] text-slate-900 tracking-tight">YouTube</span>
        </div>

    @elseif($isMeta)
        <div class="flex items-center gap-2 sm:gap-4 drop-shadow-[0_4px_18px_rgba(0,129,251,0.35)] group-hover:drop-shadow-[0_8px_30px_rgba(0,129,251,0.7)] transition-all duration-300">
            <svg class="w-9 h-9 sm:w-15 sm:h-15 md:w-17 md:h-17 shrink-0 group-hover:scale-110 transition-transform duration-300" viewBox="0 0 24 24" fill="none">
                <path fill="url(#{{ $gradientPrefix }}MetaGradient-{{ $itemIndex }})" d="M12.001 7.37c-1.922 0-3.606 1.156-4.636 2.871C6.35 8.543 4.676 7.37 2.754 7.37 1.233 7.37 0 8.604 0 10.125c0 3.23 3.393 6.505 6.786 6.505 1.94 0 3.633-1.18 4.66-2.916 1.026 1.737 2.72 2.916 4.66 2.916 3.393 0 6.786-3.275 6.786-6.505 0-1.521-1.233-2.755-2.754-2.755-1.922 0-3.596 1.173-4.61 2.871-1.03-1.715-2.714-2.871-4.527-2.871zm-5.215 7.15c-2.186 0-4.678-2.316-4.678-4.395 0-.37.3-.67.67-.67 1.348 0 2.68 1.05 3.528 2.477.172.29.324.588.455.89-.001.597.025 1.698.025 1.698zm10.428 0s.026-1.101.025-1.698c.131-.302.283-.6.455-.89.848-1.427 2.18-2.477 3.528-2.477.37 0 .67.3.67.67 0 2.079-2.492 4.395-4.678 4.395z"/>
                <defs>
                    <linearGradient id="{{ $gradientPrefix }}MetaGradient-{{ $itemIndex }}" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#0064E0"/>
                        <stop offset="50%" stop-color="#0081FB"/>
                        <stop offset="100%" stop-color="#00C6FF"/>
                    </linearGradient>
                </defs>
            </svg>
            <span class="font-heading font-black text-2xl xs:text-3xl sm:text-4xl md:text-[42px] text-[#0064E0] tracking-tight">Meta</span>
        </div>

    @elseif($isLinkedin)
        <div class="flex items-center gap-2 sm:gap-4 drop-shadow-[0_4px_16px_rgba(10,102,194,0.35)] group-hover:drop-shadow-[0_8px_28px_rgba(10,102,194,0.7)] transition-all duration-300">
            <svg class="w-9 h-9 sm:w-14 sm:h-14 md:w-16 md:h-16 text-[#0A66C2] shrink-0 group-hover:scale-110 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
                <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>
            </svg>
            <span class="font-heading font-black text-2xl xs:text-3xl sm:text-4xl md:text-[42px] text-[#0A66C2] tracking-tight">LinkedIn</span>
        </div>

    @elseif($isGithub)
        <div class="flex items-center gap-2 sm:gap-4 drop-shadow-[0_4px_16px_rgba(15,23,42,0.3)] group-hover:drop-shadow-[0_8px_28px_rgba(15,23,42,0.6)] transition-all duration-300">
            <svg class="w-9 h-9 sm:w-14 sm:h-14 md:w-16 md:h-16 text-slate-900 shrink-0 group-hover:scale-110 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2A10 10 0 0 0 2 12c0 4.42 2.87 8.17 6.84 9.5.5.08.66-.23.66-.5v-1.69c-2.77.6-3.36-1.34-3.36-1.34-.46-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.6.07-.6 1 .07 1.53 1.03 1.53 1.03.87 1.52 2.34 1.07 2.91.83.1-.65.35-1.09.63-1.34-2.22-.25-4.55-1.11-4.55-4.92 0-1.11.38-2 1.03-2.71-.1-.25-.45-1.29.1-2.64 0 0 .84-.27 2.75 1.02.79-.22 1.65-.33 2.5-.33.85 0 1.71.11 2.5.33 1.91-1.29 2.75-1.02 2.75-1.02.55 1.35.2 2.39.1 2.64.65.71 1.03 1.6 1.03 2.71 0 3.82-2.34 4.66-4.57 4.91.36.31.69.92.69 1.85V21c0 .27.16.59.67.5C19.14 20.16 22 16.42 22 12A10 10 0 0 0 12 2z"/>
            </svg>
            <span class="font-heading font-black text-2xl xs:text-3xl sm:text-4xl md:text-[42px] text-slate-900 tracking-tight">GitHub</span>
        </div>

    @elseif($isEnvato)
        <div class="flex items-center gap-2 sm:gap-4 drop-shadow-[0_4px_16px_rgba(130,181,65,0.4)] group-hover:drop-shadow-[0_8px_28px_rgba(130,181,65,0.7)] transition-all duration-300">
            <svg class="w-9 h-9 sm:w-14 sm:h-14 md:w-16 md:h-16 text-[#82B541] shrink-0 group-hover:scale-110 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
                <path d="M20.5 3.5c-.8-.8-2-.8-3 .1L8.8 12.3c-.6.6-1.5.6-2.1 0L4.5 10c-.9-.9-2.3-.9-3.2 0s-.9 2.3 0 3.2l3.4 3.4c1.8 1.8 4.7 1.8 6.4 0l9.4-9.4c1.2-1.1 1.2-2.9 0-3.7z"/>
            </svg>
            <span class="font-heading font-black text-2xl xs:text-3xl sm:text-4xl md:text-[42px] text-[#82B541] tracking-tight">envato</span>
        </div>

    @elseif($isBehance)
        <div class="flex items-center gap-2 sm:gap-4 transition-all duration-300">
            <div class="w-9 h-9 sm:w-14 sm:h-14 md:w-16 md:h-16 rounded-xl sm:rounded-2xl bg-[#053EFF] text-white flex items-center justify-center font-black text-lg sm:text-3xl shadow-[0_4px_18px_rgba(5,62,255,0.45)] group-hover:shadow-[0_8px_28px_rgba(5,62,255,0.75)] group-hover:rotate-6 transition-all duration-300">
                Bē
            </div>
            <span class="font-heading font-black text-2xl xs:text-3xl sm:text-4xl md:text-[42px] text-[#053EFF] tracking-tight drop-shadow-[0_2px_12px_rgba(5,62,255,0.35)]">Behance</span>
        </div>

    @elseif($isDribbble)
        <div class="flex items-center gap-2 sm:gap-4 drop-shadow-[0_4px_16px_rgba(234,76,137,0.4)] group-hover:drop-shadow-[0_8px_28px_rgba(234,76,137,0.7)] transition-all duration-300">
            <svg class="w-9 h-9 sm:w-14 sm:h-14 md:w-16 md:h-16 text-[#EA4C89] shrink-0 group-hover:scale-110 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm9.89 10.85a9.98 9.98 0 0 1-5.18 8.8 18.06 18.06 0 0 1-2.91-6.19 19.5 19.5 0 0 0 8.09-2.61zm-1.63-2.36a17.65 17.65 0 0 1-7.14 2.29c-.31-.69-.64-1.39-1-2.09a18.23 18.23 0 0 1 7.23-2.88 10.02 10.02 0 0 1 .91 2.68zM12 2.05c2.4 0 4.61.85 6.34 2.27a20.08 20.08 0 0 0-6.66 2.65 42.6 42.6 0 0 0-3.69-4.37c1.25-.36 2.6-.55 4.01-.55zM6.16 3.63a43.6 43.6 0 0 1 3.73 4.39 19.98 19.98 0 0 1-7.16 2.08 9.95 9.95 0 0 1 3.43-6.47zM2.05 12c0-.28.02-.55.05-.83a17.9 17.9 0 0 0 7.39-2.13c.35.73.68 1.46 1 2.18-2.69.83-5.46 2.4-7.58 4.79-.54-1.21-.86-2.57-.86-4.01zm2.34 5.48c1.88-2.14 4.36-3.56 6.78-4.32.74 1.94 1.34 3.99 1.76 6.13-3.67 1.09-7.07-.1-8.54-1.81z"/>
            </svg>
            <span class="font-heading font-black text-2xl xs:text-3xl sm:text-4xl md:text-[42px] text-[#EA4C89] tracking-tight">Dribbble</span>
        </div>

    @else
        <div class="flex items-center gap-2 sm:gap-4">
            <span class="w-3.5 h-3.5 sm:w-4 sm:h-4 rounded-full bg-pink-500 shadow-[0_2px_10px_rgba(236,72,153,0.5)] shrink-0"></span>
            <span class="font-heading font-black text-xl xs:text-2xl sm:text-4xl md:text-[40px] text-slate-800 tracking-tight">{{ $pName }}</span>
        </div>
    @endif

</a>
