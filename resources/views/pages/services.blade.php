@extends('layouts.app')

@section('title', 'Agency & Digital Services — Morning-IT Digital Agency (Chapainawabganj)')
@section('meta_description', 'মর্নিং-আইটি ডিজিটাল এজেন্সি: লোগো ডিজাইন, গ্রাফিক ও UI/UX, ডিজিটাল মার্কেটিং, ভিডিও এডিটিং, ভয়েস ওভার এবং বিজনেস ইংলিশ কনটেন্ট সলিউশন। যেকোনো সার্ভিসের জন্য সরাসরি ইনকোয়ারি করুন।')

@section('content')
<div x-data="{ 
    selectedService: 'লোগো ও ব্র্যান্ড আইডেন্টিটি (Logo Design & Brand Identity)',
    setService(name) {
        this.selectedService = name;
        const el = document.getElementById('consultation');
        if(el) {
            el.scrollIntoView({ behavior: 'smooth' });
        }
    }
}">

    <!-- 1. Hero Section -->
    @php
        $heroEnabled = \App\Models\SiteSetting::get('services_hero_enabled', '1') !== '0';
        $isBuilderAdmin = auth()->check() && (auth()->user()->isAdmin() || in_array(auth()->user()->role, ['admin', 'superadmin'])) && request()->has('editor');
    @endphp
    @if($heroEnabled || $isBuilderAdmin)
    <section data-section-id="services_hero" data-section-name="1. Services Hero & Counters" data-section-key="services_hero_enabled" class="relative py-20 md:py-24 overflow-hidden bg-white border-b border-slate-100 {{ (!$heroEnabled && $isBuilderAdmin) ? 'cms-hidden' : '' }}">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-8">
            
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-pink-50 border border-pink-200 text-pink-600 text-xs font-extrabold shadow-sm">
                <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                <span data-cms-text="services_hero_badge">{{ \App\Models\SiteSetting::get('services_hero_badge', 'MORNING-IT DIGITAL AGENCY & CREATIVE FIRM') }}</span>
            </div>

            <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-[54px] text-slate-950 tracking-tight leading-[1.15] max-w-4xl mx-auto">
                <span data-cms-text="services_hero_title_prefix">{{ \App\Models\SiteSetting::get('services_hero_title_prefix', 'বিজনেস গ্রোথের জন্য প্রিমিয়াম') }}</span> <br class="hidden sm:inline">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#E11D74] via-rose-600 to-[#FFB800]" data-cms-text="services_hero_title_highlight">
                    {{ \App\Models\SiteSetting::get('services_hero_title_highlight', '৬টি স্পেশালাইজড ক্রিয়েটিভ সার্ভিস') }}
                </span>
            </h1>

            <p class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto leading-relaxed" data-cms-text="services_hero_subtitle">
                {{ \App\Models\SiteSetting::get('services_hero_subtitle', 'ব্র্যান্ডের লোগো ডিজাইন ও UI/UX থেকে শুরু করে ডিজিটাল মার্কেটিং, কমার্শিয়াল ভিডিও, ভয়েস ওভার এবং আন্তর্জাতিক বিজনেস কনটেন্ট—আপনার ব্যবসার সব ডিজিটাল সমাধান এক ছাদের নিচে।') }}
            </p>

            <!-- CTA Buttons -->
            @php
                $cta1Text = \App\Models\SiteSetting::get('services_hero_cta_1_text', 'সার্ভিসসমূহ দেখুন ↓');
                $cta1Url = \App\Models\SiteSetting::get('services_hero_cta_1_url', '#services_grid');
                $cta2Text = \App\Models\SiteSetting::get('services_hero_cta_2_text', 'সরাসরি সার্ভিস অর্ডার করুন →');
                $cta2Url = \App\Models\SiteSetting::get('services_hero_cta_2_url', route('services.order'));
                $waNumber = \App\Models\SiteSetting::get('site_whatsapp', '8801707240307');
                $waText = \App\Models\SiteSetting::get('services_hero_whatsapp_text', 'WhatsApp ইনকোয়ারি');
            @endphp
            <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
                <a href="{{ $cta1Url }}" class="px-8 py-4 rounded-full bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs sm:text-sm shadow-xl shadow-pink-500/30 hover:scale-105 transition-all">
                    {{ $cta1Text }}
                </a>
                <a href="{{ $cta2Url }}" class="px-8 py-4 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs sm:text-sm shadow-sm transition-all">
                    {{ $cta2Text }}
                </a>
                <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Hello Morning-IT, I want to inquire about your agency services.') }}" target="_blank" class="px-6 py-4 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm shadow-sm transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    <span>{{ $waText }}</span>
                </a>
            </div>

            <!-- 4 Impact Counters -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6 max-w-4xl mx-auto pt-6">
                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
                    <p class="font-heading font-black text-3xl sm:text-4xl text-slate-950" data-cms-text="services_stat_1_number">{{ \App\Models\SiteSetting::get('services_stat_1_number', '৩৫০+') }}</p>
                    <p class="text-xs text-slate-500 font-semibold mt-1" data-cms-text="services_stat_1_label">{{ \App\Models\SiteSetting::get('services_stat_1_label', 'প্রজেক্ট সম্পন্ন') }}</p>
                </div>
                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
                    <p class="font-heading font-black text-3xl sm:text-4xl text-pink-600" data-cms-text="services_stat_2_number">{{ \App\Models\SiteSetting::get('services_stat_2_number', '১০০%') }}</p>
                    <p class="text-xs text-slate-500 font-semibold mt-1" data-cms-text="services_stat_2_label">{{ \App\Models\SiteSetting::get('services_stat_2_label', 'কাস্টম কোয়ালিটি গ্যারান্টি') }}</p>
                </div>
                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
                    <p class="font-heading font-black text-3xl sm:text-4xl text-amber-500 flex items-center justify-center gap-1">
                        <span data-cms-text="services_stat_3_number">{{ \App\Models\SiteSetting::get('services_stat_3_number', '৪.৯') }}</span>
                        <svg class="w-6 h-6 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </p>
                    <p class="text-xs text-slate-500 font-semibold mt-1" data-cms-text="services_stat_3_label">{{ \App\Models\SiteSetting::get('services_stat_3_label', 'ক্লায়েন্ট সন্তুষ্টি') }}</p>
                </div>
                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
                    <p class="font-heading font-black text-3xl sm:text-4xl text-emerald-600" data-cms-text="services_stat_4_number">{{ \App\Models\SiteSetting::get('services_stat_4_number', '২৪/৭') }}</p>
                    <p class="text-xs text-slate-500 font-semibold mt-1" data-cms-text="services_stat_4_label">{{ \App\Models\SiteSetting::get('services_stat_4_label', 'সরাসরি এজেন্সি সাপোর্ট') }}</p>
                </div>
            </div>

        </div>
    </section>
    @endif

    <!-- 2. Core 6 Agency Services Grid (Aligned exactly with the 6 Course Domains) -->
    @php $gridEnabled = \App\Models\SiteSetting::get('services_grid_enabled', '1') !== '0'; @endphp
    @if($gridEnabled || $isBuilderAdmin)
    <section id="services_grid" data-section-id="services_grid" data-section-name="2. 6 Core Agency Services" data-section-key="services_grid_enabled" class="py-20 md:py-24 bg-[#FAFAFC] border-b border-slate-200/80 {{ !$gridEnabled ? 'cms-hidden' : '' }}">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            
            @php
                $activeServices = isset($services) && $services->count() > 0 
                    ? $services 
                    : \App\Models\AgencyService::active()->get();
            @endphp

            <div class="text-center max-w-3xl mx-auto space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-pink-50 border border-pink-200 text-pink-600 text-[11px] font-extrabold uppercase tracking-wider shadow-sm">
                    <span>OUR SPECIALIZED SERVICES</span>
                </div>
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-950">
                    আমাদের স্পেশালাইজড এজেন্সি সার্ভিসসমূহ
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                    যে বিষয়গুলোতে আমরা প্রফেশনালদের তৈরি করি, ঠিক সেই সেক্টরগুলোতেই আন্তর্জাতিক ও দেশীয় প্রতিষ্ঠানগুলোকে আমরা সর্বোচ্চ মানের এজেন্সি সেবা প্রদান করি।
                </p>

                @auth
                @if(auth()->user()->isAdmin() || in_array(auth()->user()->role, ['admin', 'superadmin']))
                <div class="pt-2">
                    <a href="{{ route('admin.agency-services.index') }}" target="_blank"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-900 hover:bg-pink-600 text-white text-xs font-bold transition-all shadow-sm">
                        <svg class="w-3.5 h-3.5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        <span>⚙️ অ্যাডমিন প্যানেল থেকে সার্ভিস পরিবর্তন ও নতুন সার্ভিস যোগ করুন ({{ count($activeServices) }}টি সার্ভিস)</span>
                    </a>
                </div>
                @endif
                @endauth
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($activeServices as $srv)
                <div class="p-8 rounded-3xl bg-white border {{ $srv->is_featured ? 'border-2 border-pink-400 shadow-xl shadow-pink-500/10' : 'border-slate-200/90 shadow-sm' }} hover:shadow-2xl hover:border-pink-400 transition-all flex flex-col justify-between space-y-6 relative overflow-hidden group">
                    <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r {{ $srv->getGradientBarClass() }}"></div>

                    @if($srv->is_featured)
                    <div class="absolute top-3 right-3">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black bg-gradient-to-r from-[#E11D74] to-[#C51162] text-white shadow-md uppercase tracking-wider flex items-center gap-1">
                            <svg class="w-3 h-3 text-amber-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span>{{ $srv->badge_text }}</span>
                        </span>
                    </div>
                    @endif

                    <div class="space-y-4 {{ $srv->is_featured ? 'pt-2' : '' }}">
                        <div class="flex items-center justify-between">
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr {{ $srv->getIconGradientClass() }} flex items-center justify-center text-2xl shadow-lg group-hover:scale-110 transition-transform">
                                {!! $srv->renderIcon() !!}
                            </div>
                            @if(!$srv->is_featured && $srv->badge_text)
                            <span class="px-3 py-1 rounded-full text-[10px] font-extrabold border {{ $srv->getBadgeClass() }}">
                                {{ $srv->badge_text }}
                            </span>
                            @endif
                        </div>

                        <div>
                            <h3 class="font-heading font-extrabold text-xl text-slate-900 group-hover:text-pink-600 transition-colors leading-snug">
                                {{ $srv->title }}
                            </h3>
                            @if($srv->english_title)
                            <p class="text-[11px] text-slate-400 font-semibold mt-0.5">{{ $srv->english_title }}</p>
                            @endif
                        </div>
                        
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            {{ $srv->tagline }}
                        </p>
                        
                        @if($srv->features && count($srv->features) > 0)
                        <ul class="space-y-2.5 pt-3 border-t border-slate-100 text-xs text-slate-700 font-medium">
                            @foreach($srv->features as $feature)
                            <li class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-[10px] font-bold shrink-0">
                                    <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>{{ $feature }}</span>
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </div>

                    <div class="space-y-3 pt-3 border-t border-slate-100/90 mt-auto">
                        <!-- Rating & Review Section -->
                        <div class="flex items-center justify-between gap-2 px-0.5">
                            <div class="flex items-center gap-1.5">
                                <div class="flex items-center text-amber-400 gap-0.5">
                                    @php $rScore = (float)($srv->rating ?? 5.0); @endphp
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-3.5 h-3.5 {{ $i <= $rScore ? 'fill-current text-amber-400' : 'text-slate-200 fill-current' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                                <span class="text-xs font-black text-slate-900">{{ number_format($rScore, 1) }}</span>
                                <span class="text-[11px] text-slate-500 font-semibold">({{ $srv->reviews_count ?? '২৮+ ক্লায়েন্ট রিভিউ' }})</span>
                            </div>

                            <!-- Verified Satisfaction Badge -->
                            <div class="inline-flex items-center gap-1 text-[10px] font-black text-emerald-700 bg-emerald-50 border border-emerald-200/80 px-2 py-0.5 rounded-full shrink-0">
                                <svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                <span>১০০% স্যাটিসফাইড</span>
                            </div>
                        </div>

                        <!-- Order Service Button -->
                        <a href="{{ route('services.order', ['service' => $srv->title]) }}"
                           class="block w-full py-3.5 rounded-2xl {{ $srv->is_featured ? 'bg-[#E11D74] hover:bg-[#C51162] shadow-lg shadow-pink-500/30 hover:scale-[1.02]' : 'bg-slate-900 hover:bg-[#E11D74] shadow-md hover:scale-[1.02]' }} text-white font-bold text-xs text-center transition-all cursor-pointer flex items-center justify-center gap-1.5 group/btn">
                            <span>সার্ভিস অর্ডার করুন</span>
                            <span class="group-hover/btn:translate-x-1 transition-transform">→</span>
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-12 bg-white rounded-3xl border border-slate-200 p-8 text-slate-500 text-sm">
                    <p class="font-bold text-slate-700">শীঘ্রই নতুন সার্ভিস ক্যাটালগ যুক্ত হচ্ছে।</p>
                </div>
                @endforelse
            </div>

        </div>
    </section>
    @endif

    <!-- 3. Why Choose Morning-IT Agency -->
    <section class="py-20 md:py-24 bg-white border-b border-slate-100">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <div class="lg:col-span-6 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-pink-50 border border-pink-200 text-pink-600 text-[11px] font-extrabold uppercase tracking-wider">
                        <span>THE MORNING-IT ADVANTAGE</span>
                    </div>

                    <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-950 leading-tight">
                        কেন আপনার প্রজেক্টের জন্য মর্নিং-আইটি এজেন্সিকে বেছে নেবেন?
                    </h2>

                    <p class="text-sm text-slate-600 leading-relaxed">
                        আমরা শুধু সেবা প্রদান করি না, আপনার ব্যবসার লক্ষ্য বুঝে সর্বোচ্চ কনভার্সন নিশ্চিত করার লক্ষ্যে ডেডিকেটেড টিম হিসেবে কাজ করি।
                    </p>

                    <div class="space-y-4 pt-2">
                        <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="w-10 h-10 rounded-xl bg-pink-100 text-pink-700 flex items-center justify-center text-lg shrink-0 font-bold">
                                <svg class="w-5 h-5 text-pink-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-slate-900">দক্ষ প্রফেশনাল টিম ও ইন-হাউস রিসোর্স</h4>
                                <p class="text-xs text-slate-500 mt-0.5">প্রতিটি ডিপার্টমেন্টে অভিজ্ঞ স্পেশালিস্টদের মাধ্যমে নিখুঁত ডেলিভারি নিশ্চিত করা হয়।</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg shrink-0 font-bold">
                                <svg class="w-5 h-5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-slate-900">সরাসরি লোকাল একাউন্টেবিলিটি ও সাপোর্ট</h4>
                                <p class="text-xs text-slate-500 mt-0.5">চাঁপাইনবাবগঞ্জ সদরে সরাসরি ক্যাম্পাসে বসে আলোচনা কিংবা অনলাইনে ইনস্ট্যান্ট WhatsApp সাপোর্ট।</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg shrink-0 font-bold">
                                <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-slate-900">দ্রুত ডেলিভারি ও আনলিমিটেড রিভিশন সহায়তা</h4>
                                <p class="text-xs text-slate-500 mt-0.5">নির্দিষ্ট ডেডলাইনের মধ্যে সর্বোচ্চ মান বজায় রেখে প্রজেক্ট ডেলিভারি নিশ্চিত করা হয়।</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Visual Card -->
                <div class="lg:col-span-6">
                    <div class="p-8 sm:p-10 rounded-3xl bg-gradient-to-br from-[#0A1128] via-[#141E38] to-[#0A1128] text-white shadow-2xl space-y-6 relative overflow-hidden">
                        <div class="space-y-3">
                            <span class="px-3.5 py-1 rounded-full text-xs font-extrabold bg-[#FFB800] text-slate-950 inline-block shadow-md">
                                DIRECT AGENCY ASSISTANCE
                            </span>
                            <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-white">
                                আপনার প্রজেক্ট নিয়ে সরাসরি কথা বলতে চান?
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                                আমাদের সিনিয়র ডিজিটাল এজেন্টস এবং ডিজাইনারদের সাথে সরাসরি ফোন অথবা হোয়াটসঅ্যাপে কথা বলে আপনার বাজেট অনুযায়ী কাস্টম কোটেশন নিন।
                            </p>
                        </div>

                        <div class="p-6 rounded-2xl bg-white/10 border border-white/15 space-y-2.5">
                            <p class="text-xs text-slate-300 font-semibold uppercase tracking-wider">সরাসরি যোগাযোগ ও হটলাইন:</p>
                            <p class="font-heading font-extrabold text-2xl sm:text-3xl text-[#FFB800] font-mono">01707240307</p>
                            <p class="text-xs text-slate-300">অফিস: মর্নিং-আইটি সেন্টার, চাঁপাইনবাবগঞ্জ সদর</p>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <a href="https://wa.me/8801707240307?text=Hello%20Morning-IT,%20I%20want%20to%20discuss%20a%20project." target="_blank" class="flex-1 py-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-lg transition-all">
                                <span>WhatsApp এ কথা বলুন</span>
                            </a>
                            <a href="#consultation" class="flex-1 py-4 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-xl shadow-pink-500/30 transition-all">
                                <span>ইনকোয়ারি ফর্ম পূরণ করুন ↓</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- 4. Project Consultation Request & Inquiry Form -->
    @php $consultationEnabled = \App\Models\SiteSetting::get('services_consultation_enabled', '1') !== '0'; @endphp
    @if($consultationEnabled || $isBuilderAdmin)
    <section id="consultation" data-section-id="services_consultation" data-section-name="4. Free Quote Proposal Form" data-section-key="services_consultation_enabled" class="py-20 md:py-24 bg-[#FAFAFC] border-b border-slate-200/80 {{ !$consultationEnabled ? 'cms-hidden' : '' }}">
        <div class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white rounded-3xl p-8 sm:p-12 border-2 border-slate-200/90 shadow-2xl space-y-8">
                
                <div class="text-center space-y-2">
                    <span class="px-4 py-1.5 rounded-full bg-pink-100 text-pink-700 text-xs font-black uppercase tracking-wider inline-block">
                        AGENCY SERVICE INQUIRY
                    </span>
                    <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-950">
                        সার্ভিস ইনকোয়ারি ও ফ্রি প্রজেক্ট কোটেশন
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 max-w-lg mx-auto leading-relaxed">
                        নিচের ফর্মে আপনার কাঙ্ক্ষিত সার্ভিস ও প্রজেক্টের বিবরণ লিখে পাঠিয়ে দিন। আমাদের টিম ২৪ ঘণ্টার মধ্যে যোগাযোগ করবে।
                    </p>
                </div>

                @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold text-center">
                    {{ session('success') }}
                </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="subject" value="Agency Services Consultation & Quote Inquiry">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-700">আপনার নাম (Your Name) *</label>
                            <input type="text" name="name" value="{{ auth()->user()->name ?? '' }}" required 
                                   class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm text-slate-800 focus:bg-white focus:border-pink-500 outline-none transition-all">
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-700">ব্যবসা / প্রতিষ্ঠানের নাম (Business Name)</label>
                            <input type="text" name="company" 
                                   class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm text-slate-800 focus:bg-white focus:border-pink-500 outline-none transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-700">ফোন / হোয়াটসঅ্যাপ নম্বর (Phone/WhatsApp) *</label>
                            <input type="text" name="phone" value="{{ auth()->user()->phone ?? '' }}" required 
                                   class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm text-slate-800 focus:bg-white focus:border-pink-500 outline-none transition-all">
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-700">ইমেইল এড্রেস (Email Address) *</label>
                            <input type="email" name="email" value="{{ auth()->user()->email ?? '' }}" required 
                                   class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm text-slate-800 focus:bg-white focus:border-pink-500 outline-none transition-all">
                        </div>
                    </div>

                    <!-- Selected Service Dropdown -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-700">কাঙ্ক্ষিত সার্ভিস নির্বাচন করুন (Select Service) *</label>
                        <select name="service" x-model="selectedService" class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-800 focus:bg-white focus:border-pink-500 outline-none transition-all">
                            <option value="লোগো ও ব্র্যান্ড আইডেন্টিটি (Logo Design & Brand Identity)">১. লোগো ও ব্র্যান্ড আইডেন্টিটি ডিজাইন (Logo Design & Brand Identity)</option>
                            <option value="গ্রাফিক ও UI/UX ডিজাইন (Graphic & UI/UX Design)">২. গ্রাফিক ডিজাইন ও UI/UX ইন্টারফেস (Graphic Design & UI/UX Design)</option>
                            <option value="ডিজিটাল মার্কেটিং ও অ্যাডস (Digital Marketing & Performance Ads)">৩. ডিজিটাল মার্কেটিং ও মেটা/গুগল অ্যাডস (Digital Marketing & Performance Ads)</option>
                            <option value="ভিডিও এডিটিং ও মোশন (Video Editing & Motion Graphics)">৪. কমার্শিয়াল ভিডিও এডিটিং ও মোশন (Commercial Video & Motion)</option>
                            <option value="ভয়েস ওভার ও অডিও (Voice Over & Audio Production)">৫. প্রফেশনাল ভয়েস ওভার ও অডিও প্রোডাকশন (Voice Over & Audio Production)</option>
                            <option value="ক্লায়েন্ট ইংলিশ ও কনটেন্ট (Client English & Business Content)">৬. ক্লায়েন্ট ইংলিশ ও বিজনেস কনটেন্ট রাইটিং (Client English & Content Solutions)</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-700">প্রজেক্টের প্রয়োজনীয়তা ও বিস্তারিত বিবরণ (Project Details) *</label>
                        <textarea name="message" rows="4" required 
                                  class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm text-slate-800 focus:bg-white focus:border-pink-500 outline-none transition-all"></textarea>
                    </div>

                    <button type="submit" class="w-full py-4 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-black text-sm shadow-xl shadow-pink-500/30 hover:scale-[1.01] transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        <span>Submit Service Inquiry (ইনকোয়ারি জমা দিন)</span>
                    </button>
                </form>

                <div class="text-center text-xs text-slate-400 font-medium pt-2 flex items-center justify-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <span>আপনার তথ্যের পূর্ণ গোপনীয়তা বজায় রাখা হবে • দ্রুত রেসপন্সের জন্য WhatsApp: <a href="https://wa.me/8801707240307" target="_blank" class="text-pink-600 font-bold hover:underline">01707240307</a></span>
                </div>

            </div>

        </div>
    </section>
    @endif

    <!-- 5. Subscribe Our Newsletter -->
    @php $newsletterEnabled = \App\Models\SiteSetting::get('services_newsletter_enabled', '1') !== '0'; @endphp
    @if($newsletterEnabled || $isBuilderAdmin)
    <section data-section-id="services_newsletter" data-section-name="5. Subscribe Newsletter" data-section-key="services_newsletter_enabled" class="py-16 md:py-20 bg-white {{ !$newsletterEnabled ? 'cms-hidden' : '' }}">
        <div class="max-w-[1100px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#FFB800] rounded-3xl p-8 sm:p-12 text-slate-950 shadow-xl text-center space-y-5">
                
                <div class="w-12 h-12 rounded-full bg-black/10 text-slate-950 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>

                <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-950">
                    Subscribe Our Newsletter
                </h3>

                <p class="text-xs sm:text-sm text-slate-900 max-w-md mx-auto">
                    Stay updated with agency offers, tech insights, and digital growth tips.
                </p>

                <div class="pt-2 max-w-md mx-auto" x-data="{ email: '', loading: false, message: '', success: false }">
                    <form @submit.prevent="
                        if(!email) return;
                        loading = true;
                        fetch('{{ route('newsletter.subscribe') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ email: email })
                        })
                        .then(res => res.json())
                        .then(data => {
                            loading = false;
                            message = data.message;
                            success = data.success;
                            if(data.success && !data.already) email = '';
                        })
                        .catch(() => {
                            loading = false;
                            message = 'সাবস্ক্রিপশন সম্পন্ন করতে ব্যর্থ হয়েছে। পুনরায় চেষ্টা করুন।';
                            success = false;
                        })
                    " class="flex items-center bg-white rounded-full p-1.5 shadow-md">
                        <input type="email" x-model="email" required 
                               class="w-full pl-5 pr-2 py-2 text-xs sm:text-sm text-slate-800 bg-transparent outline-none">
                        <button type="submit" :disabled="loading" class="px-6 py-2.5 rounded-full bg-[#0A1128] hover:bg-pink-600 text-white font-bold text-xs shrink-0 transition-colors flex items-center gap-1.5">
                            <span x-show="loading" class="animate-spin text-xs">
                                <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                            </span>
                            <span x-text="loading ? 'অপেক্ষা করুন...' : 'Subscribe'">Subscribe</span>
                        </button>
                    </form>
                    <div x-show="message" x-cloak class="mt-2.5 text-xs font-bold transition-all" :class="success ? 'text-slate-900 bg-white/60 py-1.5 px-3 rounded-full' : 'text-red-700 bg-red-100/80 py-1.5 px-3 rounded-full'" x-text="message"></div>
                </div>

            </div>
        </div>
    </section>
    @endif

</div>
@endsection
