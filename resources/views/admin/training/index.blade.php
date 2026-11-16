@extends('layouts.admin')

@section('title', 'Training Page Modification — Morning-IT Admin')

@section('content')
<div class="space-y-6" x-data="{ activeTab: 'hero' }">

    <!-- Top Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-[#E11D74] to-pink-500 text-white flex items-center justify-center shadow-lg shadow-pink-500/30">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-xl md:text-2xl font-black text-slate-800 font-heading">ট্রেনিং পেজ মডিফিকেশন ও কাস্টমাইজেশন</h1>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-black bg-pink-100 text-pink-700">Dynamic CMS</span>
                </div>
                <p class="text-xs md:text-sm text-slate-500 mt-0.5">
                    পাবলিক ট্রেনিং পেজের ব্যানার, হিরো সেকশন, ২১,০০০ টাকার ফ্ল্যাগশিপ কোর্স স্পটলাইট, কী কী শিখানো হয় ও ল্যাব সুবিধা সরাসরি পরিচালনা করুন।
                </p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('training') }}" target="_blank" class="px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-pink-50 hover:text-pink-600 text-slate-700 font-bold text-xs flex items-center gap-2 transition-all shadow-xs">
                <svg class="w-4 h-4 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>লাইভ পেজ দেখুন</span>
            </a>

            <form action="{{ route('admin.training-page.reset') }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত যে ট্রেনিং পেজের সেটিংস ডিফল্ট মানে রিসেট করতে চান?');">
                @csrf
                <button type="submit" class="px-3.5 py-2.5 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition-colors">
                    ডিফল্ট রিসেট
                </button>
            </form>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 border-b border-slate-200">
        <button type="button" @click="activeTab = 'hero'" 
                :class="activeTab === 'hero' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                class="px-4 py-2.5 rounded-2xl text-xs font-black transition-all shrink-0 flex items-center gap-2">
            <span>🎯 ১. হিরো ও ব্যানার</span>
        </button>

        <button type="button" @click="activeTab = 'liveclass'" 
                :class="activeTab === 'liveclass' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                class="px-4 py-2.5 rounded-2xl text-xs font-black transition-all shrink-0 flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full {{ ($settings['training_live_class_status'] ?? 'ongoing') === 'ongoing' ? 'bg-emerald-500 animate-ping' : 'bg-amber-400' }}"></span>
            <span>🔴 ২. লাইভ ক্লাস ও মিট লিংক</span>
        </button>

        <button type="button" @click="activeTab = 'flagship'" 
                :class="activeTab === 'flagship' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                class="px-4 py-2.5 rounded-2xl text-xs font-black transition-all shrink-0 flex items-center gap-2">
            <span>🔥 ৩. ২১,০০০ টাকার ফ্ল্যাগশিপ কোর্স</span>
        </button>

        <button type="button" @click="activeTab = 'features'" 
                :class="activeTab === 'features' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                class="px-4 py-2.5 rounded-2xl text-xs font-black transition-all shrink-0 flex items-center gap-2">
            <span>💡 ৪. কী কী শিখানো হয় (৬টি পিলার)</span>
        </button>

        <button type="button" @click="activeTab = 'lab'" 
                :class="activeTab === 'lab' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                class="px-4 py-2.5 rounded-2xl text-xs font-black transition-all shrink-0 flex items-center gap-2">
            <span>🏢 ৫. ল্যাব ও ওয়ার্কস্টেশন</span>
        </button>

        <button type="button" @click="activeTab = 'hotline'" 
                :class="activeTab === 'hotline' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                class="px-4 py-2.5 rounded-2xl text-xs font-black transition-all shrink-0 flex items-center gap-2">
            <span>📞 ৬. কাউন্সেলিং, হটলাইন ও FAQ</span>
        </button>
    </div>

    <!-- Main Modification Form -->
    <form action="{{ route('admin.training-page.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- TAB 1: HERO & TOP BANNER -->
        <div x-show="activeTab === 'hero'" class="space-y-6">
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-6">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-bold text-slate-800">হিরো সেকশন ও প্রমোশনাল ব্যানার কনফিগারেশন</h2>
                    <p class="text-xs text-slate-500">ট্রেনিং পেজের ওপরের মূল হেডার, ব্যানার ছবি ও আকর্ষণীয় কল-টু-অ্যাকশন টেক্সট কাস্টমাইজ করুন।</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700">হিরো ব্যাজ টেক্সট (Top Badge)</label>
                        <input type="text" name="training_hero_badge" value="{{ $settings['training_hero_badge'] ?? '🎯 প্রাতিষ্ঠানিক ফ্রিল্যান্সিং ও আইটি ক্যারিয়ার ট্রেনিং ২০২৬-২৭' }}" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-bold focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="space-y-1.5 md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700">প্রধান শিরোনাম (Hero Main Title)</label>
                        <textarea name="training_hero_title" rows="2" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-bold focus:border-pink-500 focus:outline-none">{{ $settings['training_hero_title'] ?? 'শুধু কোর্স নয়, প্র্যাকটিক্যাল ল্যাব, লাইভ প্রজেক্ট ও রিয়েল ক্যারিয়ার ট্রেইনিং' }}</textarea>
                    </div>

                    <div class="space-y-1.5 md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700">সাব-টাইটেল / বিস্তারিত বিবরণ (Hero Subtitle)</label>
                        <textarea name="training_hero_subtitle" rows="3" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs text-slate-600 focus:border-pink-500 focus:outline-none">{{ $settings['training_hero_subtitle'] ?? 'চাঁপাইনবাবগঞ্জ সদর ল্যাবে অফলাইন সরাসরি ক্লাস অথবা ঘরে বসে দেশসেরা লাইভ অনলাইন ট্রেনিং। রিয়েল ক্লায়েন্ট প্রজেক্ট ও ১০০% প্র্যাকটিক্যাল মেন্টরশিপের মাধ্যমে গড়ে তুলুন আপনার আন্তর্জাতিক ফ্রিল্যান্সিং ভবিষ্যৎ।' }}</textarea>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">প্রাইমারি বাটন টেক্সট (CTA 1)</label>
                        <input type="text" name="training_hero_cta_1_text" value="{{ $settings['training_hero_cta_1_text'] ?? 'ফ্ল্যাগশিপ মাস্টারকোর্স দেখুন ↓' }}" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">প্রাইমারি বাটন লিঙ্ক / অ্যাঙ্কর (CTA 1 URL)</label>
                        <input type="text" name="training_hero_cta_1_url" value="{{ $settings['training_hero_cta_1_url'] ?? '#flagship_mastercourse' }}" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">সেকেন্ডারি বাটন টেক্সট (CTA 2)</label>
                        <input type="text" name="training_hero_cta_2_text" value="{{ $settings['training_hero_cta_2_text'] ?? 'ফ্রি কাউন্সেলিং ও ল্যাব বুকিং' }}" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">সেকেন্ডারি বাটন লিঙ্ক / অ্যাঙ্কর (CTA 2 URL)</label>
                        <input type="text" name="training_hero_cta_2_url" value="{{ $settings['training_hero_cta_2_url'] ?? '#counseling' }}" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                    </div>
                </div>

                <!-- Hero Banner Image & Video -->
                <div class="pt-4 border-t border-slate-100">
                    <h3 class="text-xs font-black uppercase text-slate-400 tracking-wider mb-4">হিরো ব্যানার মিডিয়া ও ছবি</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                        <div class="space-y-3">
                            <label class="block text-xs font-bold text-slate-700">ব্যানার ছবি আপলোড করুন (Device Upload)</label>
                            <input type="file" name="training_hero_banner_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100">
                            
                            <div class="pt-2">
                                <label class="block text-xs font-bold text-slate-700 mb-1">অথবা ব্যানার ছবির URL দিন:</label>
                                <input type="text" name="training_hero_banner_url" value="{{ $settings['training_hero_banner'] ?? '/images/morning-it-training-lab-banner.jpg' }}" 
                                       placeholder="/images/hero-real-students.jpg বা https://..."
                                       class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                            </div>

                            <div class="pt-2">
                                <label class="block text-xs font-bold text-slate-700 mb-1">ঐচ্ছিক ভিডিও লিঙ্ক (YouTube / MP4 Showcase):</label>
                                <input type="text" name="training_hero_video_url" value="{{ $settings['training_hero_video_url'] ?? '' }}" 
                                       placeholder="https://www.youtube.com/watch?v=... বা খালি রাখুন"
                                       class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                            </div>
                        </div>

                        <!-- Current Preview Box -->
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 flex flex-col items-center justify-center text-center">
                            <span class="text-[11px] font-bold text-slate-400 mb-2">বর্তমান হিরো ব্যানার প্রিভিউ:</span>
                            @php
                                $heroBannerUrl = $settings['training_hero_banner'] ?? '/images/bangladeshi-tech-lab.jpg';
                                $heroBannerSrc = (str_starts_with($heroBannerUrl, 'http://') || str_starts_with($heroBannerUrl, 'https://')) ? $heroBannerUrl : asset(ltrim($heroBannerUrl, '/'));
                            @endphp
                            <img src="{{ $heroBannerSrc }}" alt="Hero Banner Preview" class="w-full max-h-48 object-cover rounded-xl shadow-md border border-slate-200">
                        </div>


                    <!-- Hero Slideshow Manager -->
                    <div class="space-y-3 pt-4 border-t border-slate-100 md:col-span-2"
                         x-data="{
                             heroSlides: {{ json_encode(json_decode($settings['training_hero_slides'] ?? '[]', true) ?: [
                                 $settings['training_hero_banner'] ?? '/images/morning-it-training-lab-banner.jpg',
                                 '/images/training/training-graphic-design-admission-open.jpg',
                                 '/images/training/training-video-editing.jpg',
                                 '/images/training/training-digital-marketing-growth.jpg',
                                 '/images/training/training-web-design-development.jpg',
                                 '/images/training/training-graphic-design-brand-identity.jpg'
                             ]) }},
                             heroInterval: {{ json_encode($settings['training_hero_slideshow_interval'] ?? '4000') }},
                             newHeroSlideUrl: '',
                             addHeroSlide() {
                                 const clean = (this.newHeroSlideUrl || '').trim();
                                 if (clean) {
                                     this.heroSlides.push(clean);
                                     this.newHeroSlideUrl = '';
                                 }
                             },
                             removeHeroSlide(idx) {
                                 if (this.heroSlides.length <= 1) return;
                                 this.heroSlides.splice(idx, 1);
                             },
                             resetHeroSlides() {
                                 this.heroSlides = [
                                     '/images/morning-it-training-lab-banner.jpg',
                                     '/images/training/training-graphic-design-admission-open.jpg',
                                     '/images/training/training-video-editing.jpg',
                                     '/images/training/training-digital-marketing-growth.jpg',
                                     '/images/training/training-web-design-development.jpg',
                                     '/images/training/training-graphic-design-brand-identity.jpg'
                                 ];
                             }
                         }">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <label class="block text-xs font-bold text-slate-700">হিরো ব্যানার স্লাইডশো (Training Hero Slideshow)</label>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="resetHeroSlides()" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold cursor-pointer">
                                    ডিফল্ট স্লাইড রিস্টোর
                                </button>
                                <select name="training_hero_slideshow_interval" x-model="heroInterval" class="px-2.5 py-1 rounded-lg border border-slate-200 text-[11px] font-bold text-pink-600 bg-white">
                                    <option value="3000">গতি: ৩ সেকেন্ড</option>
                                    <option value="4000">গতি: ৪ সেকেন্ড</option>
                                    <option value="5000">গতি: ৫ সেকেন্ড</option>
                                </select>
                            </div>
                        </div>

                        <input type="hidden" name="training_hero_slides" :value="JSON.stringify(heroSlides)">

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                            <template x-for="(slide, idx) in heroSlides" :key="idx">
                                <div class="p-2.5 rounded-2xl border border-slate-200 bg-slate-50 space-y-2">
                                    <div class="aspect-[16/10] rounded-xl overflow-hidden bg-[#050B1C] flex items-center justify-center relative">
                                        <img :src="slide" alt="Hero Slide" class="w-full h-full object-contain">
                                        <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-black/70 text-white text-[10px] font-bold" x-text="'Slide #' + (idx + 1)"></span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <input type="text" x-model="heroSlides[idx]" class="flex-1 px-2.5 py-1.5 rounded-lg border border-slate-200 text-[11px] font-mono bg-white">
                                        <button type="button" @click="removeHeroSlide(idx)" :disabled="heroSlides.length <= 1" class="px-2 py-1.5 rounded-lg bg-rose-50 text-rose-600 text-[11px] font-bold disabled:opacity-40 cursor-pointer">✕</button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="flex items-center gap-2 pt-1">
                            <input type="text" x-model="newHeroSlideUrl" @keydown.enter.prevent="addHeroSlide()" placeholder="নতুন স্লাইড ইমেজের URL দিন (/images/... বা https://...)" class="flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:border-pink-500 focus:outline-none">
                            <button type="button" @click="addHeroSlide()" class="px-4 py-2 rounded-xl bg-pink-600 hover:bg-pink-700 text-white text-xs font-bold transition-colors cursor-pointer">
                                + স্লাইড যোগ করুন
                            </button>
                        </div>
                    </div>
                    </div>
                </div>

                <!-- 4 Statistics Counters -->
                <div class="pt-4 border-t border-slate-100">
                    <h3 class="text-xs font-black uppercase text-slate-400 tracking-wider mb-3">৪টি প্রধান অর্জন ও পরিসংখ্যান কাউন্টার (Stats Bar)</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200 space-y-2">
                            <label class="block text-[11px] font-bold text-slate-500">কাউন্টার ১</label>
                            <input type="text" name="training_stat_1_number" value="{{ $settings['training_stat_1_number'] ?? '১,৮৫০+' }}" class="w-full px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-extrabold focus:border-pink-500 focus:outline-none">
                            <input type="text" name="training_stat_1_label" value="{{ $settings['training_stat_1_label'] ?? 'সফল গ্র্যাজুয়েট' }}" class="w-full px-3 py-1.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                        </div>
                        <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200 space-y-2">
                            <label class="block text-[11px] font-bold text-slate-500">কাউন্টার ২</label>
                            <input type="text" name="training_stat_2_number" value="{{ $settings['training_stat_2_number'] ?? '৳ ২১,০০০' }}" class="w-full px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-extrabold focus:border-pink-500 focus:outline-none">
                            <input type="text" name="training_stat_2_label" value="{{ $settings['training_stat_2_label'] ?? 'ফ্ল্যাগশিপ ক্যারিয়ার ট্র্যাক' }}" class="w-full px-3 py-1.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                        </div>
                        <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200 space-y-2">
                            <label class="block text-[11px] font-bold text-slate-500">কাউন্টার ৩</label>
                            <input type="text" name="training_stat_3_number" value="{{ $settings['training_stat_3_number'] ?? '১০০%' }}" class="w-full px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-extrabold focus:border-pink-500 focus:outline-none">
                            <input type="text" name="training_stat_3_label" value="{{ $settings['training_stat_3_label'] ?? 'প্র্যাকটিক্যাল ল্যাব ও লাইভ প্রজেক্ট' }}" class="w-full px-3 py-1.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                        </div>
                        <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200 space-y-2">
                            <label class="block text-[11px] font-bold text-slate-500">কাউন্টার ৪</label>
                            <input type="text" name="training_stat_4_number" value="{{ $settings['training_stat_4_number'] ?? '২৪/৭' }}" class="w-full px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-extrabold focus:border-pink-500 focus:outline-none">
                            <input type="text" name="training_stat_4_label" value="{{ $settings['training_stat_4_label'] ?? 'লাইফলং মেন্টর সাপোর্ট' }}" class="w-full px-3 py-1.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: LIVE CLASS & GOOGLE MEET HUB -->
        <div x-show="activeTab === 'liveclass'" class="space-y-6">
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-6">
                <div class="border-b border-slate-100 pb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-full text-xs font-black bg-rose-100 text-rose-800">গুগল মিট ও লাইভ ক্লাসরুম</span>
                            <h2 class="text-base font-bold text-slate-800">লাইভ ক্লাস লিংক ও স্ট্যাটাস ম্যানেজার</h2>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">প্রতিনিয়ত নতুন ক্লাস শুরু হলে এখান থেকে সরাসরি গুগল মিট লিংক ও অনগোয়িং/অফগোয়িং স্ট্যাটাস পরিবর্তন করুন।</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                            <input type="hidden" name="training_live_class_enabled" value="0">
                            <input type="checkbox" name="training_live_class_enabled" value="1" {{ ($settings['training_live_class_enabled'] ?? '1') === '1' ? 'checked' : '' }} class="rounded text-pink-600 focus:ring-pink-500 w-4 h-4">
                            <span class="text-xs font-bold text-slate-700">ট্রেনিং পেজে সেকশনটি চালু রাখুন</span>
                        </label>
                    </div>
                </div>

                <!-- Live Status Selection Bar (খুব সুন্দর স্ট্যাটাস বার কন্ট্রোল) -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                    <label class="block text-xs font-black text-slate-700">বর্তমান ক্লাস স্ট্যাটাস (Live Status Bar Functionality)</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @php
                            $curStatus = $settings['training_live_class_status'] ?? 'ongoing';
                        @endphp
                        <label class="relative flex items-center gap-3 p-3.5 rounded-2xl border cursor-pointer transition-all {{ $curStatus === 'ongoing' ? 'bg-emerald-50 border-emerald-400 shadow-sm' : 'bg-white border-slate-200 hover:border-slate-300' }}">
                            <input type="radio" name="training_live_class_status" value="ongoing" {{ $curStatus === 'ongoing' ? 'checked' : '' }} class="text-emerald-600 focus:ring-emerald-500">
                            <div class="flex-1">
                                <span class="block text-xs font-black text-emerald-800 flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
                                    🔴 ক্লাস অনগোয়িং (Ongoing / Live)
                                </span>
                                <span class="block text-[11px] text-slate-500 mt-0.5">ক্লাস সরাসরি চলছে, ছাত্র-ছাত্রীরা সরাসরি জয়েন করতে পারবে</span>
                            </div>
                        </label>

                        <label class="relative flex items-center gap-3 p-3.5 rounded-2xl border cursor-pointer transition-all {{ $curStatus === 'off_going' ? 'bg-amber-50 border-amber-400 shadow-sm' : 'bg-white border-slate-200 hover:border-slate-300' }}">
                            <input type="radio" name="training_live_class_status" value="off_going" {{ $curStatus === 'off_going' ? 'checked' : '' }} class="text-amber-600 focus:ring-amber-500">
                            <div class="flex-1">
                                <span class="block text-xs font-black text-amber-800 flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                                    ⏳ ক্লাস অফগোয়িং (Off-going / Upcoming)
                                </span>
                                <span class="block text-[11px] text-slate-500 mt-0.5">পরবর্তী ক্লাস নির্ধারিত, সময়সূচি প্রদর্শন করবে</span>
                            </div>
                        </label>

                        <label class="relative flex items-center gap-3 p-3.5 rounded-2xl border cursor-pointer transition-all {{ $curStatus === 'ended' ? 'bg-slate-100 border-slate-400 shadow-sm' : 'bg-white border-slate-200 hover:border-slate-300' }}">
                            <input type="radio" name="training_live_class_status" value="ended" {{ $curStatus === 'ended' ? 'checked' : '' }} class="text-slate-600 focus:ring-slate-500">
                            <div class="flex-1">
                                <span class="block text-xs font-black text-slate-800 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                                     আজকের ক্লাস সমাপ্ত (Ended)
                                </span>
                                <span class="block text-[11px] text-slate-500 mt-0.5">ক্লাস শেষ, পরবর্তী নোটিশের অপেক্ষা</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Google Meet Link & Topic Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 flex items-center justify-between">
                            <span>গুগল মিট লাইভ রুম লিংক (Google Meet URL) *</span>
                            <span class="text-[11px] text-slate-400 font-normal">নতুন ক্লাস শুরু হলে নতুন লিংকটি এখানে পেস্ট করুন</span>
                        </label>
                        <div class="flex items-center gap-2">
                            <div class="relative flex-1">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"><path d="M15 8.5V4C15 3.45 14.55 3 14 3H3C2.45 3 2 3.45 2 4V20C2 20.55 2.45 21 3 21H14C14.55 21 15 20.55 15 20V15.5L22 20V4L15 8.5Z" fill="#00832D"/><path d="M15 8.5L22 4V20L15 15.5V8.5Z" fill="#0066DA"/><path d="M14 3H3C2.45 3 2 3.45 2 4V12H15V4C15 3.45 14.55 3 14 3Z" fill="#2684FC"/><path d="M2 12V20C2 20.55 2.45 21 3 21H14C14.55 21 15 20.55 15 20V12H2Z" fill="#00AC47"/></svg>
                                </div>
                                <input type="text" name="training_live_class_link" value="{{ $settings['training_live_class_link'] ?? 'https://meet.google.com/morning-it-live' }}" required placeholder="https://meet.google.com/xxx-yyyy-zzz" class="w-full pl-11 pr-4 py-3 rounded-2xl border border-slate-200 text-xs font-mono font-bold focus:border-pink-500 focus:outline-none bg-white">
                            </div>
                            @php
                                $testLink = $settings['training_live_class_link'] ?? 'https://meet.google.com/morning-it-live';
                            @endphp
                            <a href="{{ $testLink }}" target="_blank" rel="noopener noreferrer" class="px-4 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all shrink-0 flex items-center gap-1.5 cursor-pointer">
                                <span>টেস্ট লিংক ↗</span>
                            </a>
                        </div>
                    </div>

                    <div class="space-y-1.5 md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700">ক্লাসের বিষয় বা টপিক (Live Class Topic Title)</label>
                        <input type="text" name="training_live_class_topic" value="{{ $settings['training_live_class_topic'] ?? 'ফ্রিল্যান্সিং মাস্টারক্লাস ও লাইভ প্রজেক্ট ওয়ার্কশপ: মার্কেটপ্লেস ও ডিরেক্ট বায়ার হান্টিং' }}" placeholder="যেমন: অ্যাডভান্সড লোগো ডিজাইন ও ক্লায়েন্ট প্রেজেন্টেশন" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-bold focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">ব্যাচ বা কোর্স ট্র্যাক (Batch / Track)</label>
                        <input type="text" name="training_live_class_batch" value="{{ $settings['training_live_class_batch'] ?? 'ফ্ল্যাগশিপ অল-ইন-ওয়ান মাস্টারকোর্স ব্যাচ ২০২৬-২৭' }}" placeholder="যেমন: ব্যাচ ২০২৬-২৭" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">মেন্টর / ট্রেইনারের নাম (Instructor)</label>
                        <input type="text" name="training_live_class_instructor" value="{{ $settings['training_live_class_instructor'] ?? 'স্যুট আহমেদ (Lead Mentor) ও সিনিয়র ট্রেইনার বোর্ড' }}" placeholder="যেমন: Suit Ahmed" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">ক্লাসের সময়সূচী (Schedule / Timing)</label>
                        <input type="text" name="training_live_class_schedule" value="{{ $settings['training_live_class_schedule'] ?? 'আজ রাত ৯:০০ টা (সরাসরি লাইভ অনলাইন সেশন)' }}" placeholder="যেমন: আজ রাত ৯:০০ টা" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">প্ল্যাটফর্ম (Platform)</label>
                        <select name="training_live_class_platform" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-bold focus:border-pink-500 focus:outline-none bg-white">
                            <option value="Google Meet" {{ ($settings['training_live_class_platform'] ?? 'Google Meet') === 'Google Meet' ? 'selected' : '' }}>Google Meet</option>
                            <option value="Zoom Live" {{ ($settings['training_live_class_platform'] ?? '') === 'Zoom Live' ? 'selected' : '' }}>Zoom Live</option>
                            <option value="YouTube Live Stream" {{ ($settings['training_live_class_platform'] ?? '') === 'YouTube Live Stream' ? 'selected' : '' }}>YouTube Live Stream</option>
                        </select>
                    </div>

                    <div class="space-y-1.5 md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700">শিক্ষার্থীদের জন্য জরুরি নির্দেশনা (Student Notice & Guidance)</label>
                        <textarea name="training_live_class_notice" rows="2" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none" placeholder="ক্লাসে জয়েন করার নিয়মাবলী বা প্র্যাকটিস ফাইলের নির্দেশনা...">{{ $settings['training_live_class_notice'] ?? 'ক্লাস শুরুর ৫ মিনিট পূর্বে গুগল মিট লিংকে প্রবেশ করে ‘Ask to Join’ দিন। ক্লাসরুমে মাইক্রোফোন মিউট রাখুন এবং যেকোনো প্রশ্ন চ্যাটবক্সে করুন।' }}</textarea>
                    </div>
                </div>

                <!-- Admin Action Quick Bar -->
                <div class="p-4 rounded-2xl bg-pink-50 border border-pink-100 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-pink-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                        <span class="text-xs font-bold text-pink-900">টিপস: নতুন ক্লাস শুরু হলে এখানে মিট লিংক পেস্ট করে স্ট্যাটাস পরিবর্তন করে 'সংরক্ষণ করুন' বাটনে ক্লিক করুন। সাথে সাথে ট্রেনিং পেজে আপডেট হয়ে যাবে।</span>
                    </div>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-pink-600 hover:bg-pink-700 text-white text-xs font-bold shadow-md shadow-pink-500/20 transition-all cursor-pointer">
                        ✓ লাইভ ক্লাস লিংক ও স্ট্যাটাস সেভ করুন
                    </button>
                </div>
            </div>
        </div>

        <!-- TAB 3: FLAGSHIP 21,000 TAKA COURSE SPOTLIGHT -->
        <div x-show="activeTab === 'flagship'" class="space-y-6">
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-6">
                <div class="border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-900">৳ ২১,০০০ কোর্স স্পটলাইট</span>
                        <h2 class="text-base font-bold text-slate-800">ফ্ল্যাগশিপ মাস্টারকোর্স স্পটলাইট সেকশন</h2>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">সবচেয়ে বড় ও জনপ্রিয় ২১,০০০ টাকার মাস্টারকোর্সটিকে ট্রেনিং পেজে অত্যন্ত প্রিমিয়ামভাবে হাইলাইট করুন।</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700">স্পটলাইটের জন্য কোর্স নির্বাচন করুন (Select Course)</label>
                        <select name="training_featured_course_id" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-bold focus:border-pink-500 focus:outline-none">
                            @foreach($courses as $c)
                                <option value="{{ $c->id }}" {{ ($settings['training_featured_course_id'] ?? '1') == $c->id ? 'selected' : '' }}>
                                    #{{ $c->id }} - {{ $c->title }} (৳ {{ number_format($c->price) }}) - [{{ $c->category }}]
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">স্পটলাইট ব্যাজ টেক্সট</label>
                        <input type="text" name="training_spotlight_badge" value="{{ $settings['training_spotlight_badge'] ?? '🔥 ফ্ল্যাগশিপ অল-ইন-ওয়ান মাস্টারকোর্স' }}" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-bold focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">স্পটলাইট হেডলাইন</label>
                        <input type="text" name="training_spotlight_headline" value="{{ $settings['training_spotlight_headline'] ?? 'কমপ্লিট ১ বছর মেয়াদী ক্যারিয়ার ডেভেলপমেন্ট প্রোগ্রাম (৳ ২১,০০০)' }}" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-bold focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="space-y-1.5 md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700">ভ্যালু পিচ ও আকর্ষণীয় বিবরণ (Pitch & Highlights)</label>
                        <textarea name="training_spotlight_pitch" rows="3" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs text-slate-600 focus:border-pink-500 focus:outline-none">{{ $settings['training_spotlight_pitch'] ?? 'ডিজাইন, ডিজিটাল মার্কেটিং, ভিডিও এডিটিং, অডিও প্রোডাকশন, স্পোকেন ইংলিশ ও মার্কেটপ্লেস মাস্টারি — একটি কোর্সেই সবগুলো প্রয়োজনীয় ফ্রিল্যান্সিং স্কিল এবং মর্নিং-আইটি এজেন্সির লাইভ প্রজেক্টে পেইড ইন্টার্নশিপ।' }}</textarea>
                    </div>

                    <div class="space-y-1.5 md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700">ইন্টারেক্টিভ মডিউলভিত্তিক সিলেবাস প্রদর্শন করবেন কি?</label>
                        <select name="training_spotlight_modules_enabled" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-bold focus:border-pink-500 focus:outline-none">
                            <option value="1" {{ ($settings['training_spotlight_modules_enabled'] ?? '1') == '1' ? 'selected' : '' }}>হ্যাঁ, সবগুলো মডিউলের আকর্ষণীয় অ্যাকর্ডিয়ন শো করুন (Recommended)</option>
                            <option value="0" {{ ($settings['training_spotlight_modules_enabled'] ?? '1') == '0' ? 'selected' : '' }}>না, সংক্ষেপ করুন</option>
                        </select>
                    </div>

                    <div class="space-y-3 md:col-span-2"
                         x-data="{
                             slides: {{ json_encode(json_decode($settings['training_spotlight_slides'] ?? '[]', true) ?: [
                                 $settings['training_spotlight_image'] ?? '/images/graphic-design-brand-identity-training.jpg',
                                 '/images/training-uiux-design-banner.jpg'
                             ]) }},
                             interval: {{ json_encode($settings['training_spotlight_slideshow_interval'] ?? '4000') }},
                             newSlideUrl: '',
                             addSlide() {
                                 const clean = (this.newSlideUrl || '').trim();
                                 if (clean) {
                                     this.slides.push(clean);
                                     this.newSlideUrl = '';
                                 }
                             },
                             removeSlide(idx) {
                                 if (this.slides.length <= 1) return;
                                 this.slides.splice(idx, 1);
                             },
                             resetSlides() {
                                 this.slides = [
                                     '/images/graphic-design-brand-identity-training.jpg',
                                     '/images/training-uiux-design-banner.jpg'
                                 ];
                             }
                         }">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <label class="block text-xs font-bold text-slate-700">স্পটলাইট কোর্সের ব্যানার ও ইমেজ স্লাইডশো (Spotlight Slideshow)</label>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="resetSlides()" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold cursor-pointer">
                                    ডিফল্ট ২টি স্লাইড রিস্টোর
                                </button>
                                <select name="training_spotlight_slideshow_interval" x-model="interval" class="px-2.5 py-1 rounded-lg border border-slate-200 text-[11px] font-bold text-pink-600 bg-white">
                                    <option value="3000">গতি: ৩ সেকেন্ড</option>
                                    <option value="4000">গতি: ৪ সেকেন্ড</option>
                                    <option value="5000">গতি: ৫ সেকেন্ড</option>
                                </select>
                            </div>
                        </div>

                        <input type="hidden" name="training_spotlight_slides" :value="JSON.stringify(slides)">
                        <input type="hidden" name="training_spotlight_image_url" :value="slides[0] || '/images/graphic-design-brand-identity-training.jpg'">

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                            <template x-for="(slide, idx) in slides" :key="idx">
                                <div class="p-2.5 rounded-2xl border border-slate-200 bg-slate-50 space-y-2">
                                    <div class="aspect-[4/3] rounded-xl overflow-hidden bg-[#050B1C] flex items-center justify-center relative">
                                        <img :src="slide" alt="Spotlight Slide" class="w-full h-full object-contain">
                                        <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-black/70 text-white text-[10px] font-bold" x-text="'Slide #' + (idx + 1)"></span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <input type="text" x-model="slides[idx]" class="flex-1 px-2.5 py-1.5 rounded-lg border border-slate-200 text-[11px] font-mono bg-white">
                                        <button type="button" @click="removeSlide(idx)" :disabled="slides.length <= 1" class="px-2 py-1.5 rounded-lg bg-rose-50 text-rose-600 text-[11px] font-bold disabled:opacity-40 cursor-pointer">✕</button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-1">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">কম্পিউটার থেকে নতুন স্লাইড ছবি আপলোড করুন:</label>
                                <input type="file" name="training_spotlight_image_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">অথবা ইমেজ URL দিয়ে স্লাইড যোগ করুন:</label>
                                <div class="flex items-center gap-2">
                                    <input type="text" x-model="newSlideUrl" @keydown.enter.prevent="addSlide()" placeholder="/images/training-uiux-design-banner.jpg" class="flex-1 px-3 py-1.5 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                                    <button type="button" @click="addSlide()" class="px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-pink-600 text-white text-xs font-bold cursor-pointer">+ যোগ</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Flagship Perks Checklist -->
                <div class="pt-4 border-t border-slate-100" x-data="{
                    perks: {{ json_encode(json_decode($settings['training_spotlight_perks'] ?? '[]', true) ?: [
                        'সপ্তাহে ৩ দিন সরাসরি ল্যাবে ক্লাস + আনলিমিটেড প্র্যাকটিস টাইম',
                        'প্রত্যেক শিক্ষার্থীর জন্য ব্যক্তিগত হাই-কনফিগ পিসি সুবিধা',
                        'লাইভ ক্লায়েন্ট অর্ডারে কাজ করার প্র্যাকটিক্যাল এজেন্সি ইন্টার্নশিপ',
                        'Upwork, Fiverr এবং ডিরেক্ট ক্লায়েন্ট হান্টিং মেথডোলজি',
                        'কোর্স শেষে ভেরিফায়েবল প্রাতিষ্ঠানিক সার্টিফিকেট ও রিকমেন্ডেশন লেটার',
                        'লাইফটাইম সাপোর্ট কমিউনিটি ও সিনিয়র মেন্টরদের ডিরেক্ট মনিটরিং'
                    ]) }}
                }">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs font-black uppercase text-slate-400 tracking-wider">স্পটলাইট কোর্সের বিশেষ সুবিধাসমূহ (Key Benefits)</h3>
                        <button type="button" @click="perks.push('')" class="text-xs font-bold text-pink-600 hover:text-pink-700 flex items-center gap-1">
                            <span>+ নতুন সুবিধা যোগ করুন</span>
                        </button>
                    </div>

                    <div class="space-y-2">
                        <template x-for="(perk, index) in perks" :key="index">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-pink-100 text-pink-600 font-bold text-xs flex items-center justify-center shrink-0" x-text="index + 1"></span>
                                <input type="text" :name="'perks[' + index + ']'" x-model="perks[index]" class="flex-1 px-4 py-2 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                                <button type="button" @click="perks.splice(index, 1)" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: WHAT WE TEACH (6 PILLARS) -->
        <div x-show="activeTab === 'features'" class="space-y-6">
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-6">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-bold text-slate-800">"কী কী শিখানো হয়" — মূল ৬টি প্রশিক্ষণ পিলার (Core Features)</h2>
                    <p class="text-xs text-slate-500">ট্রেনিং পেজে শিক্ষার্থীরা কী কী শিখবে এবং কী কী স্পেশাল সুবিধা পাবে তা সুন্দর গ্রিডে প্রদর্শিত হবে।</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">সেকশন টাইটেল</label>
                        <input type="text" name="training_features_title" value="{{ $settings['training_features_title'] ?? 'আমাদের ট্রেনিং-এ কী কী শিখানো হয় ও স্পেশাল সুবিধা' }}" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-bold focus:border-pink-500 focus:outline-none">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">সেকশন সাব-টাইটেল</label>
                        <input type="text" name="training_features_subtitle" value="{{ $settings['training_features_subtitle'] ?? 'থিওরি নয়, শতভাগ প্র্যাকটিক্যাল ও আন্তর্জাতিক মার্কেটপ্লেস ফোকাসড ক্যারিয়ার গাইডলাইন' }}" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                    </div>
                </div>

                @php
                    $featuresList = json_decode($settings['training_features_items'] ?? '[]', true) ?: [
                        ['icon' => 'desktop', 'title' => 'হ্যান্ডস-অন সফটওয়্যার ও স্কিল মাস্টারি', 'badge' => 'SOFTWARE MASTERY', 'description' => 'Adobe Illustrator, Photoshop, Premiere Pro, After Effects, Figma, Audition ও Office স্যুট-এর একদম জিরো থেকে প্রো লেভেল।'],
                        ['icon' => 'briefcase', 'title' => 'রিয়েল ক্লায়েন্ট লাইভ প্রজেক্ট', 'badge' => 'LIVE CLIENT WORK', 'description' => 'ডামি প্রজেক্ট নয়, মর্নিং-আইটি এজেন্সির সক্রিয় আন্তর্জাতিক ক্লায়েন্টদের অর্ডারে কাজ করে পোর্টফোলিও তৈরি করার সুযোগ।'],
                        ['icon' => 'globe', 'title' => 'মার্কেটপ্লেস ও ডিরেক্ট ক্লায়েন্ট হান্টিং', 'badge' => 'MARKETPLACE CRACKING', 'description' => 'Fiverr গিগ র‍্যাংকিং, Upwork কভার লেটার ও LinkedIn কোল্ড ইমেইলে বিদেশি ক্লায়েন্ট সংগ্রহের কার্যকরী টেকনিক।'],
                        ['icon' => 'chat', 'title' => 'বেসিক ও স্পোকেন ইংলিশ ফর ফ্রিল্যান্সিং', 'badge' => 'SPOKEN ENGLISH', 'description' => 'বিদেশি ক্লায়েন্টদের সাথে Zoom কলে সরাসরি কথা বলা, প্রজেক্ট নেগোসিয়েশন এবং প্রফেশনাল ইমেইল চ্যাটিং ট্রেনিং।'],
                        ['icon' => 'building', 'title' => 'হাই-স্পেক ল্যাব ও অফলাইন ওয়ার্কস্টেশন', 'badge' => 'FREE LAB ACCESS', 'description' => 'চাঁপাইনবাবগঞ্জ সদরে অবস্থিত সম্পূর্ণ শীতাতপ নিয়ন্ত্রিত আধুনিক ল্যাবে হাই-স্পিড ওয়াইফাই ও ব্যক্তিগত পিসি সুবিধা।'],
                        ['icon' => 'academic-cap', 'title' => 'লাইফটাইম ল্যাব সাপোর্ট ও ইন্টার্নশিপ', 'badge' => 'LIFETIME BACKUP', 'description' => 'কোর্স শেষ হলেও আপনার পথচলা শেষ নয়; যতদিন না আপনি সফল হচ্ছেন, ততদিন আমাদের ল্যাব ও মেন্টর সাপোর্ট উন্মুক্ত।']
                    ];
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($featuresList as $idx => $feat)
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-pink-100 text-pink-700">কার্ড #{{ $idx + 1 }}</span>
                                <input type="hidden" name="features[{{ $idx }}][icon]" value="{{ $feat['icon'] ?? 'desktop' }}">
                                <span class="text-[11px] font-bold text-slate-400">আইকন: {{ $feat['icon'] ?? 'desktop' }}</span>
                            </div>

                            <div class="space-y-1">
                                <label class="block text-[11px] font-bold text-slate-600">ট্যাগ / ব্যাজ</label>
                                <input type="text" name="features[{{ $idx }}][badge]" value="{{ $feat['badge'] ?? '' }}" class="w-full px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-bold focus:border-pink-500 focus:outline-none">
                            </div>

                            <div class="space-y-1">
                                <label class="block text-[11px] font-bold text-slate-600">কার্ড শিরোনাম</label>
                                <input type="text" name="features[{{ $idx }}][title]" value="{{ $feat['title'] ?? '' }}" class="w-full px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-extrabold focus:border-pink-500 focus:outline-none">
                            </div>

                            <div class="space-y-1">
                                <label class="block text-[11px] font-bold text-slate-600">বিস্তারিত বিবরণ</label>
                                <textarea name="features[{{ $idx }}][description]" rows="3" class="w-full px-3 py-1.5 rounded-xl border border-slate-200 text-xs text-slate-600 focus:border-pink-500 focus:outline-none">{{ $feat['description'] ?? '' }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- TAB 4: LAB & WORKSTATION -->
        <div x-show="activeTab === 'lab'" class="space-y-6">
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-6">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-bold text-slate-800">ল্যাব ও অফলাইন ওয়ার্কস্টেশন সুবিধা</h2>
                    <p class="text-xs text-slate-500">চাঁপাইনবাবগঞ্জ সদর ক্যাম্পাসের কম্পিউটার ল্যাব ও অফলাইন ক্লাসের ছবি ও বিবরণ কনফিগার করুন।</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">ল্যাব সেকশন টাইটেল</label>
                        <input type="text" name="training_lab_title" value="{{ $settings['training_lab_title'] ?? 'চাঁপাইনবাবগঞ্জ সদরে আমাদের স্টেট-অব-দ্য-আর্ট টেক ল্যাব' }}" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-bold focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">ল্যাব সময়সূচী / খোলা থাকার সময়</label>
                        <input type="text" name="training_lab_hours" value="{{ $settings['training_lab_hours'] ?? 'সকাল ৯:০০ টা - রাত ৮:০০ টা (শনিবার - বৃহস্পতিবার)' }}" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="space-y-1.5 md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700">ল্যাব বিস্তারিত বিবরণ</label>
                        <textarea name="training_lab_subtitle" rows="2" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs text-slate-600 focus:border-pink-500 focus:outline-none">{{ $settings['training_lab_subtitle'] ?? 'যাদের নিজস্ব ল্যাপটপ বা কম্পিউটার নেই, তাদের জন্য আমাদের রয়েছে ডেডিকেটেড কম্পিউটার ল্যাব ও সার্বক্ষণিক মেন্টর উপস্থিতি।' }}</textarea>
                    </div>

                    <div class="space-y-1.5 md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700">ক্যাম্পাস / ল্যাব ঠিকানা</label>
                        <input type="text" name="training_lab_address" value="{{ $settings['training_lab_address'] ?? 'মর্নিং-আইটি কমপ্লেক্স, চাঁপাইনবাবগঞ্জ সদর, রাজশাহী বিভাগ' }}" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="space-y-1.5 md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700">ল্যাব ছবি আপলোড করুন</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
                            <div>
                                <input type="file" name="training_lab_image_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100">
                                <input type="text" name="training_lab_image_url" value="{{ $settings['training_lab_image'] ?? '/images/offline-class.jpg' }}" placeholder="অথবা ল্যাব ছবির URL দিন" class="w-full mt-2 px-4 py-2 rounded-xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                            </div>
                            @php
                                $labImg = $settings['training_lab_image'] ?? '/images/offline-class.jpg';
                                $labSrc = (str_starts_with($labImg, 'http://') || str_starts_with($labImg, 'https://')) ? $labImg : asset(ltrim($labImg, '/'));
                            @endphp
                            <div class="bg-slate-50 p-2 rounded-xl border border-slate-200 flex items-center justify-center">
                                <img src="{{ $labSrc }}" alt="Lab Preview" class="h-32 object-cover rounded-lg w-full">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 5: HOTLINE, COUNSELING & FAQS -->
        <div x-show="activeTab === 'hotline'" class="space-y-6">
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-6">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-bold text-slate-800">ভর্তি কাউন্সেলিং, হটলাইন ও সাধারণ প্রশ্নোত্তর (FAQs)</h2>
                    <p class="text-xs text-slate-500">শিক্ষার্থীদের সরাসরি যোগাযোগের নম্বর, ফ্রি ক্যারিয়ার কাউন্সেলিং ও সচরাচর জিজ্ঞাসিত প্রশ্নাবলী সেট করুন।</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">হটলাইন ফোন নম্বর</label>
                        <input type="text" name="training_contact_phone" value="{{ $settings['training_contact_phone'] ?? '01707-240307' }}" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-bold focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">হোয়াটসঅ্যাপ নম্বর</label>
                        <input type="text" name="training_contact_whatsapp" value="{{ $settings['training_contact_whatsapp'] ?? '8801707240307' }}" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-bold focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">সাপোর্ট ইমেইল</label>
                        <input type="text" name="training_contact_email" value="{{ $settings['training_contact_email'] ?? 'support@morning-it.com' }}" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="space-y-1.5 md:col-span-3">
                        <label class="block text-xs font-bold text-slate-700">কাউন্সেলিং সেকশন হেডলাইন</label>
                        <input type="text" name="training_counseling_title" value="{{ $settings['training_counseling_title'] ?? 'আপনার ক্যারিয়ারের জন্য কোন কোর্সটি সঠিক?' }}" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-bold focus:border-pink-500 focus:outline-none">
                    </div>

                    <div class="space-y-1.5 md:col-span-3">
                        <label class="block text-xs font-bold text-slate-700">কাউন্সেলিং বিস্তারিত বিবরণ</label>
                        <textarea name="training_counseling_desc" rows="2" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs text-slate-600 focus:border-pink-500 focus:outline-none">{{ $settings['training_counseling_desc'] ?? 'আমাদের সিনিয়র ক্যারিয়ার কাউন্সেলরদের সাথে কথা বলে জেনে নিন আপনার ব্যাকগ্রাউন্ড ও লক্ষ্য অনুযায়ী সবচেয়ে লাভজনক ফ্রিল্যান্সিং ট্র্যাক।' }}</textarea>
                    </div>
                </div>

                <!-- FAQs Management -->
                @php
                    $faqsList = json_decode($settings['training_faqs'] ?? '[]', true) ?: [
                        ['q' => 'আমি একদম নতুন, কম্পিউটার সম্পর্কে তেমন জ্ঞান নেই। আমি কি ট্রেনিং করতে পারবো?', 'a' => 'অবশ্যই! আমাদের ট্রেনিং প্রোগ্রামগুলো একদম জিরো লেভেল থেকে শুরু হয়। প্রথম দিকে কম্পিউটার ফান্ডামেন্টালস ও বেসিক থেকে শুরু করে ধাপে ধাপে অ্যাডভান্সড লেভেলে নিয়ে যাওয়া হয়।'],
                        ['q' => 'আমার নিজস্ব ল্যাপটপ বা কম্পিউটার নেই। আমি কি ল্যাবে প্র্যাকটিস করতে পারবো?', 'a' => 'হ্যাঁ, আমাদের চাঁপাইনবাবগঞ্জ সদর ক্যাম্পাসে রয়েছে সম্পূর্ণ শীতাতপ নিয়ন্ত্রিত হাই-কনফিগারেশন কম্পিউটার ল্যাব। সকাল থেকে রাত পর্যন্ত যে কেউ ল্যাবে এসে প্র্যাকটিস করতে পারবেন সম্পূর্ণ বিনামূল্যে।'],
                        ['q' => 'কোর্স শেষে আয়ের নিশ্চয়তা বা ইন্টার্নশিপ কীভাবে দেওয়া হয়?', 'a' => 'আমাদের মর্নিং-আইটি একটি প্রতিষ্ঠিত ডিজিটাল এজেন্সি। যারা কোর্সে ভালো পারফর্ম করে, তাদেরকে সরাসরি আমাদের এজেন্সির রিয়েল ক্লায়েন্ট প্রজেক্টে ইন্টার্নশিপ দেওয়া হয় এবং মার্কেটপ্লেসে কাজ পাওয়ার আগ পর্যন্ত সার্বক্ষণিক মেন্টর সাপোর্ট দেওয়া হয়।'],
                        ['q' => 'অনলাইনে কি ট্রেনিং করা যাবে?', 'a' => 'হ্যাঁ, আপনি বাংলাদেশের যেকোনো প্রান্ত বা বিদেশ থেকেও আমাদের লাইভ ইন্টারেক্টিভ অনলাইন ব্যাচে অংশ নিতে পারবেন। প্রতিটি ক্লাসের রেকর্ডিং এবং ডেডিকেটেড স্টুডেন্ট সাপোর্ট ফোরাম পাবেন।'],
                        ['q' => 'কোর্সের পেমেন্ট কি কিস্তিতে বা অনলাইনে দেওয়া যায়?', 'a' => 'হ্যাঁ, বিকাশ, নগদ, রকেট, কার্ড এবং কিস্তির (Installment) সুবিধায় খুব সহজেই ভর্তি হওয়া যায়।']
                    ];
                @endphp

                <div class="pt-4 border-t border-slate-100" x-data="{
                    faqs: {{ json_encode($faqsList) }}
                }">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs font-black uppercase text-slate-400 tracking-wider">সচরাচর জিজ্ঞাসিত প্রশ্ন ও উত্তর (FAQs)</h3>
                        <button type="button" @click="faqs.push({ q: '', a: '' })" class="text-xs font-bold text-pink-600 hover:text-pink-700 flex items-center gap-1">
                            <span>+ নতুন FAQ যোগ করুন</span>
                        </button>
                    </div>

                    <div class="space-y-4">
                        <template x-for="(faq, index) in faqs" :key="index">
                            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-extrabold text-slate-700" x-text="'প্রশ্ন #' + (index + 1)"></span>
                                    <button type="button" @click="faqs.splice(index, 1)" class="text-rose-500 hover:text-rose-700 text-xs font-bold">
                                        মুছে ফেলুন
                                    </button>
                                </div>
                                <input type="text" :name="'faqs[' + index + '][q]'" x-model="faqs[index].q" placeholder="প্রশ্ন লিখুন..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold focus:border-pink-500 focus:outline-none">
                                <textarea :name="'faqs[' + index + '][a]'" x-model="faqs[index].a" rows="2" placeholder="উত্তর লিখুন..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-600 focus:border-pink-500 focus:outline-none"></textarea>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sticky Save Floating Bar -->
        <div class="sticky bottom-4 z-40 bg-white/95 backdrop-blur-md p-4 rounded-3xl border border-slate-200 shadow-xl flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-xs font-bold text-slate-600">সবগুলো ট্যাবের পরিবর্তন সেভ করতে বাটন চাপুন</span>
            </div>

            <button type="submit" class="px-8 py-3 rounded-2xl bg-gradient-to-r from-[#E11D74] to-pink-600 hover:from-pink-600 hover:to-rose-600 text-white font-black text-sm shadow-lg shadow-pink-500/25 transition-all transform hover:scale-102 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span>সমস্ত পরিবর্তন সংরক্ষণ করুন (Save Settings)</span>
            </button>
        </div>
    </form>
</div>
@endsection
