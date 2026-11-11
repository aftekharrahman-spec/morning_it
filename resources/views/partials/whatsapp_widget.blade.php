@php
    $whatsappRaw = \App\Models\SiteSetting::get('site_whatsapp', '8801707240307');
    $cleanNumber = preg_replace('/[^0-9]/', '', $whatsappRaw);
    if (empty($cleanNumber)) {
        $cleanNumber = '8801707240307';
    }
    // If number starts with 01..., prepend 88
    if (str_starts_with($cleanNumber, '01')) {
        $cleanNumber = '88' . $cleanNumber;
    }
    $welcomeMsg = \App\Models\SiteSetting::get('whatsapp_welcome_message', 'Hello Morning-IT! I want to know more about course admissions, fees and curriculum.');
    $encodedMsg = urlencode($welcomeMsg);
    $widgetTitle = \App\Models\SiteSetting::get('whatsapp_button_title', 'Morning-IT Live Help');
    $widgetSubtitle = \App\Models\SiteSetting::get('whatsapp_button_subtitle', 'Online • Admissions & Support');
    $isEnabled = \App\Models\SiteSetting::get('whatsapp_widget_enabled', '1');
    $whatsappUrl = "https://api.whatsapp.com/send?phone={$cleanNumber}&text={$encodedMsg}";

    // Allow the widget to be hidden on specific pages (e.g. the Agency Services page,
    // where direct WhatsApp CTAs are replaced by the "Book Free Consultation" order button).
    $hiddenRoutes = array_filter(array_map('trim', explode(',', (string) \App\Models\SiteSetting::get('whatsapp_widget_hidden_routes', ''))));
    $currentPath = trim((string) parse_url(request()->getRequestUri(), PHP_URL_PATH), '/');
    $isHiddenOnPage = $currentPath !== '' && in_array($currentPath, $hiddenRoutes, true);
@endphp

@if($isEnabled !== '0' && !$isHiddenOnPage)
<div x-data="{ open: false }" class="fixed bottom-24 sm:bottom-28 right-4 sm:right-6 z-50 select-none font-sans print:hidden" x-cloak>
    
    <!-- Expandable Mini Chat Popup Box -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-95"
         @click.away="open = false"
         class="absolute bottom-20 right-0 w-[calc(100vw-2rem)] sm:w-[350px] max-w-[350px] bg-white rounded-3xl shadow-2xl border border-slate-200/90 overflow-hidden text-slate-900"
         style="display: none;">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-[#128C7E] to-[#25D366] p-4 text-white flex items-center justify-between shadow-md">
            <div class="flex items-center gap-3">
                <div class="relative">
                    <div class="w-11 h-11 rounded-2xl bg-white/20 backdrop-blur-sm p-1 border border-white/30 flex items-center justify-center">
                        <img src="{{ asset('images/logo.png') }}?v=4" alt="Morning-IT" class="w-full h-full object-contain filter drop-shadow">
                    </div>
                    <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-emerald-400 border-2 border-white rounded-full"></span>
                </div>
                <div>
                    <h4 class="font-heading font-extrabold text-sm text-white leading-tight">{{ $widgetTitle }}</h4>
                    <p class="text-[11px] text-emerald-100 font-medium flex items-center gap-1 mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
                        <span>{{ $widgetSubtitle }}</span>
                    </p>
                </div>
            </div>
            <button @click="open = false" class="w-8 h-8 rounded-full bg-black/10 hover:bg-black/20 flex items-center justify-center text-white text-sm transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Chat Body with WhatsApp Pattern Style Background -->
        <div class="p-4 bg-[#ECE5DD]/40 space-y-3 max-h-[300px] overflow-y-auto">
            
            <!-- System Timestamp -->
            <div class="text-center">
                <span class="text-[10px] bg-white/80 px-2.5 py-0.5 rounded-full text-slate-500 font-medium shadow-xs">Today • Instant Support</span>
            </div>

            <!-- Agent Greeting Bubble -->
            <div class="flex items-start gap-2 max-w-[90%]">
                <div class="bg-white rounded-2xl rounded-tl-none p-3.5 shadow-sm border border-slate-100 text-xs text-slate-800 space-y-1.5">
                    <p class="font-bold text-emerald-800 text-[11px]">Morning-IT Admissions Desk</p>
                    <p class="leading-relaxed">
                        আসসালামু আলাইকুম!<br>
                        মর্নিং-আইটিতে আপনাকে স্বাগতম। কোর্স রেজিস্ট্রেশন, ফ্রি সেমিনার বা যেকোনো তথ্যের জন্য সরাসরি আমাদের WhatsApp-এ মেসেজ দিন।
                    </p>
                    <p class="text-[9px] text-slate-400 text-right">Just now</p>
                </div>
            </div>

            <!-- Quick Action Prompts -->
            <div class="space-y-1.5 pt-1">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider pl-1">Quick Inquiries:</p>
                <div class="flex flex-wrap gap-1.5">
                    <a href="https://api.whatsapp.com/send?phone={{ $cleanNumber }}&text={{ urlencode('আমি কোর্সে ভর্তির নিয়ম ও কোর্স ফি জানতে চাই।') }}" target="_blank" 
                       class="text-[11px] bg-white hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 font-semibold px-3 py-1.5 rounded-full border border-slate-200 shadow-xs transition-colors inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                        <span>কোর্স ফি ও ভর্তি</span>
                    </a>
                    <a href="https://api.whatsapp.com/send?phone={{ $cleanNumber }}&text={{ urlencode('আমি চাঁপাইনবাবগঞ্জ ক্যাম্পাসে সরাসরি ভিজিট করতে চাই। লোকেশন দিন।') }}" target="_blank" 
                       class="text-[11px] bg-white hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 font-semibold px-3 py-1.5 rounded-full border border-slate-200 shadow-xs transition-colors inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>ক্যাম্পাস লোকেশন</span>
                    </a>
                    <a href="https://api.whatsapp.com/send?phone={{ $cleanNumber }}&text={{ urlencode('আমার ব্যবসার জন্য ওয়েবসাইট বা সফটওয়্যার তৈরি করতে চাই।') }}" target="_blank" 
                       class="text-[11px] bg-white hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 font-semibold px-3 py-1.5 rounded-full border border-slate-200 shadow-xs transition-colors inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>এজেন্সি সার্ভিস কোট</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- Direct WhatsApp CTA Footer -->
        <div class="p-3.5 bg-white border-t border-slate-100">
            <a href="{{ $whatsappUrl }}" target="_blank" 
               class="w-full py-3 px-4 rounded-2xl bg-[#25D366] hover:bg-[#1ebd59] text-white font-extrabold text-xs flex items-center justify-center gap-2 shadow-lg shadow-emerald-500/25 hover:scale-[1.02] transition-all">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                </svg>
                <span>Start Chat on WhatsApp</span>
            </a>
            <p class="text-[10px] text-slate-400 text-center mt-1.5 font-bold">Direct WhatsApp: +{{ $cleanNumber }}</p>
        </div>

    </div>

    <!-- Main Floating Pulsing WhatsApp Trigger Button -->
    <div class="relative flex items-center gap-3">
        
        <!-- Desktop Pill Tooltip (visible on larger screens) -->
        <button @click="open = !open" 
                class="hidden md:flex items-center gap-2 px-4 py-2.5 rounded-full bg-white/95 backdrop-blur-md border border-slate-200/90 shadow-xl text-xs font-extrabold text-slate-800 hover:text-[#25D366] hover:border-emerald-300 transition-all transform hover:scale-105">
            <span class="w-2 h-2 rounded-full bg-[#25D366] animate-ping"></span>
            <span>WhatsApp Live Chat</span>
        </button>

        <!-- Main Circular WhatsApp Button with Pulsing Waves -->
        <button @click="open = !open" 
                aria-label="Open WhatsApp Live Chat"
                class="relative w-14 h-14 rounded-full bg-gradient-to-tr from-[#128C7E] to-[#25D366] text-white flex items-center justify-center shadow-2xl shadow-emerald-500/40 hover:scale-110 active:scale-95 transition-transform group">
            
            <!-- Pulsing Ring -->
            <span class="absolute -inset-1 rounded-full bg-[#25D366] opacity-30 group-hover:opacity-60 animate-ping pointer-events-none"></span>

            <!-- WhatsApp Icon -->
            <svg class="w-7 h-7 fill-current relative z-10 filter drop-shadow" viewBox="0 0 24 24">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
            </svg>

            <!-- Unread Ping Indicator Badge -->
            <span class="absolute top-0 right-0 w-4 h-4 bg-red-500 border-2 border-white rounded-full text-[9px] font-bold text-white flex items-center justify-center">1</span>
        </button>

    </div>

</div>
@endif
