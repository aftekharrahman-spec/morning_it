@extends('layouts.app')

@section('title', 'Contact Us & Campus Location — Morning-IT (Chapainawabganj)')
@section('meta_description', 'Get in touch with Morning-IT Training Center & Digital Agency in Chapainawabganj Sadar for admissions, live class schedules, and digital services.')

@section('content')
<div class="space-y-16 pb-20">

    <!-- 1. Hero Section (Clean, Modern & Spacious) -->
    <section class="relative py-20 md:py-24 overflow-hidden bg-white border-b border-slate-100">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-pink-50 border border-pink-200 text-pink-700 text-xs font-black uppercase tracking-wider shadow-sm">
                <span class="w-2 h-2 rounded-full bg-pink-600 animate-pulse"></span>
                <span data-cms-text="contact_hero_badge">{{ \App\Models\SiteSetting::get('contact_hero_badge', 'CAMPUS & ADMISSIONS SUPPORT') }}</span>
            </div>

            @php
                $contactPrefix = \App\Models\SiteSetting::get('contact_hero_title_prefix', 'Visit Our');
                $contactCity = \App\Models\SiteSetting::get('contact_hero_city', 'Chapainawabganj');
                $contactMiddle = \App\Models\SiteSetting::get('contact_hero_title_middle', 'Campus or');
                $contactHighlight = \App\Models\SiteSetting::get('contact_hero_title_highlight', 'Connect Online');
            @endphp
            <h1 class="font-heading font-black text-3xl sm:text-5xl lg:text-[52px] text-slate-950 tracking-tight leading-[1.15] max-w-4xl mx-auto">
                <span data-cms-text="contact_hero_title_prefix">{{ $contactPrefix }}</span>
                <span data-cms-text="contact_hero_city">{{ $contactCity }}</span>
                <span data-cms-text="contact_hero_title_middle">{{ $contactMiddle }}</span> <br class="hidden sm:inline">
                <span class="text-pink-600" data-cms-text="contact_hero_title_highlight">{{ $contactHighlight }}</span>
            </h1>

            <p class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto leading-relaxed" data-cms-text="contact_hero_subtitle">
                {{ \App\Models\SiteSetting::get('contact_hero_subtitle', 'ভর্তি আবেদন, লাইভ ক্লাস শিডিউল বা ডিজিটাল এজেন্সি সল্যুশন সম্পর্কিত যেকোনো তথ্যের জন্য সরাসরি যোগাযোগ করুন।') }}
            </p>

            <!-- 4 Quick Stats -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6 max-w-4xl mx-auto pt-6">
                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
                    <p class="font-heading font-black text-3xl sm:text-4xl text-slate-950" data-cms-text="contact_stat_1_value">{{ \App\Models\SiteSetting::get('contact_stat_1_value', '১০০%') }}</p>
                    <p class="text-xs text-slate-500 font-bold mt-1" data-cms-text="contact_stat_1_label">{{ \App\Models\SiteSetting::get('contact_stat_1_label', 'ইনস্ট্যান্ট রেসপন্স') }}</p>
                </div>
                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
                    <p class="font-heading font-black text-3xl sm:text-4xl text-pink-600" data-cms-text="contact_stat_2_value">{{ \App\Models\SiteSetting::get('contact_stat_2_value', 'শনি–বৃহস্পতি') }}</p>
                    <p class="text-xs text-slate-500 font-bold mt-1" data-cms-text="contact_stat_2_label">{{ \App\Models\SiteSetting::get('contact_stat_2_label', 'সকাল ৯টা – রাত ৯টা') }}</p>
                </div>
                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
                    <p class="font-heading font-black text-3xl sm:text-4xl text-emerald-600" data-cms-text="contact_stat_3_value">{{ \App\Models\SiteSetting::get('contact_stat_3_value', 'সরাসরি') }}</p>
                    <p class="text-xs text-slate-500 font-bold mt-1" data-cms-text="contact_stat_3_label">{{ \App\Models\SiteSetting::get('contact_stat_3_label', 'হোয়াটসঅ্যাপ হটলাইন') }}</p>
                </div>
                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
                    <p class="font-heading font-black text-3xl sm:text-4xl text-amber-500" data-cms-text="contact_stat_4_value">{{ \App\Models\SiteSetting::get('contact_stat_4_value', 'ফ্রি') }}</p>
                    <p class="text-xs text-slate-500 font-bold mt-1" data-cms-text="contact_stat_4_label">{{ \App\Models\SiteSetting::get('contact_stat_4_label', 'ক্যারিয়ার গাইডলাইন') }}</p>
                </div>
            </div>

        </div>
    </section>

    <!-- 2. Contact Info & Inquiry Form Section -->
    <section class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            
            <!-- Left Info Cards (5 Cols) -->
            <div class="lg:col-span-5 space-y-6">
                
                <!-- Campus Card -->
                <div class="bg-white border-2 border-slate-200/90 rounded-3xl p-8 space-y-6 shadow-sm hover:shadow-xl transition-all">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-pink-50 text-pink-700 text-xs font-black uppercase tracking-wider border border-pink-200">
                        <svg class="w-3.5 h-3.5 text-pink-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span>PHYSICAL TECH CAMPUS</span>
                    </div>
                    
                    <h3 class="font-heading font-black text-2xl text-slate-950">
                        {{ \App\Models\SiteSetting::get('site_name', 'Morning-IT') }}® Center
                    </h3>
                    
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        {{ \App\Models\SiteSetting::get('site_address', 'Morning-IT Campus, Chapainawabganj Sadar, Rajshahi Division, Bangladesh') }}
                    </p>
                    
                    <div class="space-y-3.5 pt-4 text-xs sm:text-sm text-slate-700 border-t border-slate-100 font-medium">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">হটলাইন / ভর্তি:</span>
                            <a href="tel:{{ \App\Models\SiteSetting::get('site_phone', '+880 1707-240307') }}" class="text-pink-600 font-black text-sm hover:underline">{{ \App\Models\SiteSetting::get('site_phone', '+880 1707-240307') }}</a>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">অফিসিয়াল ইমেইল:</span>
                            <a href="mailto:{{ \App\Models\SiteSetting::get('site_email', 'support@morning-it.com') }}" class="text-slate-900 font-bold hover:underline">{{ \App\Models\SiteSetting::get('site_email', 'support@morning-it.com') }}</a>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">ক্যাম্পাস সময়:</span>
                            <strong class="text-slate-900">শনিবার–বৃহস্পতিবার (০৯:০০ AM – ০৯:০০ PM)</strong>
                        </div>
                    </div>
                </div>

                <!-- Instant WhatsApp Card -->
                <div class="p-8 rounded-3xl bg-gradient-to-br from-[#0A1128] to-[#141E38] text-white space-y-4 shadow-xl">
                    <span class="text-xs font-black text-emerald-400 uppercase tracking-wider flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        <span>INSTANT MESSAGING</span>
                    </span>
                    <h4 class="font-heading font-black text-xl text-white">
                        সরাসরি হোয়াটসঅ্যাপে কথা বলুন
                    </h4>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        কোর্সের ফি, ক্লাসের সময়সূচি বা ভর্তি সংক্রান্ত যেকোনো তথ্যের জন্য আমাদের মেন্টরদের সাথে সরাসরি চ্যাট করুন।
                    </p>
                    <div class="pt-2">
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\SiteSetting::get('site_whatsapp', '8801707240307')) }}" target="_blank" 
                            class="inline-flex items-center justify-center gap-2.5 px-8 py-4 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-white font-black text-sm transition-all shadow-xl shadow-emerald-500/30 hover:scale-105 w-full sm:w-auto">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            <span>Start WhatsApp Chat (+880 1707-240307)</span>
                        </a>
                    </div>
                </div>

            </div>

            <!-- Right Message Form (7 Cols) -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-3xl p-8 sm:p-12 border-2 border-slate-200/90 shadow-xl space-y-8">
                    
                    <div class="space-y-2">
                        <span class="px-4 py-1.5 rounded-full bg-pink-50 text-pink-700 text-xs font-black uppercase tracking-wider border border-pink-200">
                            LEAVE A MESSAGE
                        </span>
                        <h2 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">
                            আমাদের মেসেজ পাঠান
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600">
                            নিচের ফর্মটি পূরণ করে সাবমিট করুন, আমাদের টিম অতি দ্রুত আপনার সাথে যোগাযোগ করবে।
                        </p>
                    </div>

                    @if(session('success'))
                    <div class="p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-xs font-extrabold text-center">
                        {{ session('success') }}
                    </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-xs font-black text-slate-800">আপনার নাম *</label>
                                <input type="text" name="name" required 
                                       class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border-2 border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs font-black text-slate-800">ফোন নম্বর *</label>
                                <input type="text" name="phone" required 
                                       class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border-2 border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-xs font-black text-slate-800">ইমেইল অ্যাড্রেস *</label>
                                <input type="email" name="email" required 
                                       class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border-2 border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs font-black text-slate-800">বিষয় (Subject)</label>
                                <select name="subject" class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border-2 border-slate-200 text-xs font-black text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">
                                    <option value="All In One Course Admission">অল ইন ওয়ান ফ্রিল্যান্সিং কোর্সে ভর্তি</option>
                                    <option value="Free Seminar Info">ফ্রি সেমিনার ও মাস্টারক্লাস ইনফো</option>
                                    <option value="Agency Services">ডিজিটাল এজেন্সি সার্ভিস</option>
                                    <option value="Other Inquiry">অন্যান্য জিজ্ঞাসা</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-800">আপনার মেসেজ *</label>
                            <textarea name="message" rows="4" required 
                                      class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border-2 border-slate-200 text-sm font-medium text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all"></textarea>
                        </div>

                        <button type="submit" 
                                class="w-full h-14 sm:h-16 py-4 px-8 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-base sm:text-lg shadow-xl shadow-pink-500/30 hover:scale-[1.01] transition-all flex items-center justify-center gap-2 cursor-pointer"
                                style="min-height: 60px;">
                            <span>মেসেজ পাঠান (Send Message) →</span>
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </section>

    <!-- 3. Interactive Campus Location & Google Map Section -->
    @php
        $mapEmbedUrl = \App\Models\SiteSetting::get(
            'contact_map_embed_url',
            'https://maps.google.com/maps?q=Chapainawabganj+Sadar,+Rajshahi,+Bangladesh&t=&z=14&ie=UTF8&iwloc=&output=embed'
        );
        $mapDirectionsUrl = \App\Models\SiteSetting::get(
            'contact_map_directions_url',
            'https://www.google.com/maps/search/?api=1&query=Chapainawabganj+Sadar,+Rajshahi,+Bangladesh'
        );
        $mapLandmark = \App\Models\SiteSetting::get(
            'contact_map_landmark',
            'Morning-IT Campus, Chapainawabganj Sadar (ক্যাম্পাস ল্যাব ও স্টুডেন্ট সাপোর্ট সেন্টার)'
        );
    @endphp
    <section id="campus-map" class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl border-2 border-slate-200/90 shadow-xl overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">

                <!-- Left Map Info Panel (4 Cols) -->
                <div class="lg:col-span-4 bg-gradient-to-br from-[#0A1128] via-[#141E38] to-[#0A1128] text-white p-8 sm:p-10 flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-pink-500/20 border border-pink-500/40 text-pink-300 text-xs font-black uppercase tracking-wider">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>CAMPUS MAP & LOCATION</span>
                        </span>

                        <h2 class="font-heading font-black text-2xl sm:text-3xl text-white leading-snug">
                            সরাসরি আমাদের ক্যাম্পাস ভিজিট করুন
                        </h2>

                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed" data-cms-text="contact_map_landmark">
                            {{ $mapLandmark }}
                        </p>

                        <div class="space-y-3 pt-2 border-t border-white/10 text-xs text-slate-200">
                            <div class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-pink-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>{{ \App\Models\SiteSetting::get('site_address', 'Morning-IT Campus, Chapainawabganj Sadar, Rajshahi Division, Bangladesh') }}</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-amber-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>ভিজিটিং আওয়ার: শনি – বৃহস্পতি (সকাল ৯:০০ – রাত ৯:০০)</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span>কল করুন: <strong class="text-white">{{ \App\Models\SiteSetting::get('site_phone', '+880 1707-240307') }}</strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ $mapDirectionsUrl }}" target="_blank" rel="noopener noreferrer"
                           class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-xs sm:text-sm shadow-xl shadow-pink-500/30 transition-all hover:scale-[1.02]">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            <span>গুগল ম্যাপে ডিরেকশন দেখুন ↗</span>
                        </a>
                    </div>
                </div>

                <!-- Right Embedded Interactive Google Map (8 Cols) -->
                <div class="lg:col-span-8 min-h-[380px] sm:min-h-[450px] relative bg-slate-100">
                    <iframe
                        src="{{ $mapEmbedUrl }}"
                        title="Morning-IT Campus Location Map — Chapainawabganj Sadar"
                        class="w-full h-full min-h-[380px] sm:min-h-[450px] border-0"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

            </div>
        </div>
    </section>

</div>
@endsection
