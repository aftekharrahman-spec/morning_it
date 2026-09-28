@extends('layouts.admin')

@section('title', 'Tracking & Analytics Management — Morning-IT')

@section('content')
<script>
window.trackingManager = function() {
    return {
        gaEnabled: {{ ($settings['ga_enabled'] ?? '0') === '1' ? 'true' : 'false' }},
        gaId: {{ json_encode($settings['ga_id'] ?? '') }},
        gtmEnabled: {{ ($settings['gtm_enabled'] ?? '0') === '1' ? 'true' : 'false' }},
        gtmId: {{ json_encode($settings['gtm_id'] ?? '') }},
        gscEnabled: {{ ($settings['gsc_enabled'] ?? '0') === '1' ? 'true' : 'false' }},
        gscToken: {{ json_encode($settings['gsc_token'] ?? '') }},
        pixelEnabled: {{ ($settings['pixel_enabled'] ?? '0') === '1' ? 'true' : 'false' }},
        pixelId: {{ json_encode($settings['pixel_id'] ?? '') }},
        excludeAdmin: {{ ($settings['exclude_admin'] ?? '1') === '1' ? 'true' : 'false' }},
        
        testingService: null,
        testResults: {},

        auditLoading: false,
        showAuditModal: false,
        auditData: {},

        async testService(service, id) {
            this.testingService = service;
            this.testResults[service] = null;
            try {
                const res = await fetch('{{ route('admin.analytics.test-connection') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ service, id })
                });
                const data = await res.json();
                this.testResults[service] = data;
            } catch (err) {
                this.testResults[service] = { 
                    success: false, 
                    message: 'টেস্ট সম্পন্ন করতে ব্যর্থ হয়েছে। সার্ভার বা নেটওয়ার্ক চেক করুন।' 
                };
            } finally {
                this.testingService = null;
            }
        },

        async runAudit() {
            this.auditLoading = true;
            try {
                const res = await fetch('{{ route('admin.analytics.audit') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    this.auditData = data;
                    this.showAuditModal = true;
                } else {
                    alert(data.message || 'অডিট স্ক্যান করতে ব্যর্থ হয়েছে');
                }
            } catch (e) {
                alert('অডিট স্ক্যান করার সময় সমস্যা হয়েছে।');
            } finally {
                this.auditLoading = false;
            }
        },

        triggerBrowserSignal(type) {
            if (type === 'ga') {
                if (typeof window.gtag === 'function') {
                    window.gtag('event', 'admin_browser_test_event', {
                        event_category: 'Admin Live Test',
                        event_label: 'Analytics Hub Test Trigger',
                        value: 1
                    });
                    alert('🎉 ব্রাউজারে gtag(\'event\', \'admin_browser_test_event\') সফলভাবে ফায়ার হয়েছে! Google Analytics Realtime ড্যাশবোর্ডে এটি চেক করুন।');
                } else {
                    alert('⚠️ বর্তমান অ্যাডমিন সেশনে gtag পাওয়া যায়নি। আপনি যদি "Exclude Admin" অন করে থাকেন, তবে অ্যাডমিন লগইন অবস্থায় স্ক্রিপ্ট লোড হয় না (যা সাধারণ ভিজিটরের ডাটা নিরাপদ রাখে)। ইনকগনিটো উইন্ডোতে সাইটটি ব্রাউজ করে টেস্ট করুন।');
                }
            } else if (type === 'pixel') {
                if (typeof window.fbq === 'function') {
                    window.fbq('trackCustom', 'AdminPixelTestEvent', {
                        test_timestamp: new Date().toISOString()
                    });
                    alert('🎉 ব্রাউজারে fbq(\'trackCustom\', \'AdminPixelTestEvent\') সফলভাবে ফায়ার হয়েছে! Meta Pixel Helper এক্সটেনশনে চেক করুন।');
                } else {
                    alert('⚠️ বর্তমান অ্যাডমিন সেশনে fbq পাওয়া যায়নি। ইনকগনিটো উইন্ডোতে ওয়েবসাইট ব্রাউজ করে Meta Pixel Helper দিয়ে চেক করুন।');
                }
            }
        }
    }
};
</script>

<div class="space-y-8 max-w-7xl mx-auto" x-data="trackingManager()">

    <!-- Flash Notification Messages -->
    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm animate-fade-in">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-black text-sm shadow-sm">✓</div>
            <div>
                <p class="text-xs sm:text-sm font-bold">{{ session('success') }}</p>
                <p class="text-[11px] text-emerald-600 mt-0.5">সাইটের হেডারে ট্র্যাকিং কোড লাইভ আপডেট হয়েছে।</p>
            </div>
        </div>
        <button @click="$el.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 text-xs font-black p-2">✕</button>
    </div>
    @endif

    <!-- Main Header Card -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-pink-600 via-purple-600 to-indigo-600 text-white flex items-center justify-center shrink-0 shadow-lg shadow-pink-500/25">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-pink-50 text-pink-700 text-[11px] font-black uppercase tracking-wider mb-1.5 border border-pink-200/60">
                    <span class="w-2 h-2 rounded-full bg-pink-500 animate-pulse"></span>
                    <span>Growth & Marketing Tech Stack</span>
                </div>
                <h2 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">
                    ট্র্যাকিং ও অ্যানালিটিক্স ম্যানেজার (Tracking & Analytics Hub)
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl leading-relaxed">
                    Google Analytics (GA4), Facebook (Meta) Pixel, Google Tag Manager (GTM) এবং Search Console আইডি বসান এবং <strong>"⚡ টেস্ট কানেকশন ও লাইভ ইভেন্ট"</strong> বাটনে ক্লিক করে সরাসরি লাইভ টেস্ট করুন।
                </p>
            </div>
        </div>

        <!-- Action Controls -->
        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <!-- Run Live Tracking Audit Button -->
            <button type="button" @click="runAudit()" :disabled="auditLoading"
                    class="px-5 py-3 rounded-2xl bg-gradient-to-r from-slate-900 to-indigo-950 hover:from-black hover:to-indigo-900 text-white font-black text-xs shadow-xl shadow-indigo-950/20 transition-all transform hover:scale-[1.02] flex items-center gap-2 cursor-pointer">
                <template x-if="!auditLoading">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </template>
                <template x-if="auditLoading">
                    <svg class="animate-spin w-4 h-4 text-pink-400" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                </template>
                <span x-text="auditLoading ? 'সাইট স্ক্যান হচ্ছে...' : '🔍 লাইভ ট্র্যাকিং অডিট চালান'"></span>
            </button>

            <!-- View Public Site Link -->
            <a href="{{ route('home') }}" target="_blank"
               class="px-4 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all flex items-center gap-1.5">
                <span>পাবলিক সাইট ↗</span>
            </a>
        </div>
    </div>

    <!-- 4 Key Services Overview Grid (Reactive to Alpine state) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- 1. GA4 Overview -->
        <div class="p-5 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-2xl bg-amber-500/10 text-amber-600 flex items-center justify-center font-black text-sm">
                    GA4
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider"
                      :class="gaEnabled && gaId ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500'"
                      x-text="gaEnabled && gaId ? 'Active & Live' : (gaEnabled ? 'ID Missing' : 'Disabled')">
                </span>
            </div>
            <div>
                <h4 class="font-heading font-extrabold text-sm text-slate-900">Google Analytics 4</h4>
                <p class="text-[11px] text-slate-400 font-mono mt-0.5 truncate" x-text="gaId || 'আইডি কনফিগার করা হয়নি'"></p>
            </div>
        </div>

        <!-- 2. GTM Overview -->
        <div class="p-5 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-2xl bg-blue-500/10 text-blue-600 flex items-center justify-center font-black text-sm">
                    GTM
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider"
                      :class="gtmEnabled && gtmId ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500'"
                      x-text="gtmEnabled && gtmId ? 'Active & Live' : (gtmEnabled ? 'ID Missing' : 'Disabled')">
                </span>
            </div>
            <div>
                <h4 class="font-heading font-extrabold text-sm text-slate-900">Google Tag Manager</h4>
                <p class="text-[11px] text-slate-400 font-mono mt-0.5 truncate" x-text="gtmId || 'কন্টেইনার আইডি নেই'"></p>
            </div>
        </div>

        <!-- 3. Search Console Overview -->
        <div class="p-5 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-2xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center font-black text-sm">
                    GSC
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider"
                      :class="gscEnabled && gscToken ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500'"
                      x-text="gscEnabled && gscToken ? 'Verified & Live' : (gscEnabled ? 'Token Missing' : 'Disabled')">
                </span>
            </div>
            <div>
                <h4 class="font-heading font-extrabold text-sm text-slate-900">Search Console</h4>
                <p class="text-[11px] text-slate-400 font-mono mt-0.5 truncate" x-text="gscToken ? (gscToken.substring(0, 18) + '...') : 'ভেরিফিকেশন টোকেন নেই'"></p>
            </div>
        </div>

        <!-- 4. Meta Pixel Overview -->
        <div class="p-5 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-2xl bg-indigo-500/10 text-indigo-600 flex items-center justify-center font-black text-sm">
                    PIXEL
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider"
                      :class="pixelEnabled && pixelId ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500'"
                      x-text="pixelEnabled && pixelId ? 'Tracking Active' : (pixelEnabled ? 'ID Missing' : 'Disabled')">
                </span>
            </div>
            <div>
                <h4 class="font-heading font-extrabold text-sm text-slate-900">Facebook Meta Pixel</h4>
                <p class="text-[11px] text-slate-400 font-mono mt-0.5 truncate" x-text="pixelId || 'পিক্সেল আইডি কনফিগার নেই'"></p>
            </div>
        </div>

    </div>

    <!-- Main Configuration Form -->
    <form method="POST" action="{{ route('admin.analytics.update') }}" class="space-y-8">
        @csrf

        <!-- ================= CARD 1: Google Analytics 4 (GA4) ================= -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-6 hover:border-amber-400 transition-colors">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center font-black text-lg shadow-md shadow-amber-500/20">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M21.38 2.62a2.38 2.38 0 0 0-2.38 2.38v14a2.38 2.38 0 0 0 4.76 0V5a2.38 2.38 0 0 0-2.38-2.38zM12 9.62a2.38 2.38 0 0 0-2.38 2.38v7a2.38 2.38 0 0 0 4.76 0v-7A2.38 2.38 0 0 0 12 9.62zM2.62 14.62a2.38 2.38 0 0 0-2.38 2.38 2.38 2.38 0 0 0 4.76 0 2.38 2.38 0 0 0-2.38-2.38z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-heading font-black text-lg sm:text-xl text-slate-900">
                            ১. গুগল অ্যানালিটিক্স ৪ (Google Analytics 4 / GA4)
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            ওয়েবসাইটে ভিজিটর ট্রাফিক, লাইভ ইউজার, পেইজ ভিউ ও কনভার্সন ট্র্যাক করতে GA4 মেজারমেন্ট আইডি দিন।
                        </p>
                    </div>
                </div>

                <!-- Enable / Disable Switch -->
                <div class="flex items-center gap-3 shrink-0">
                    <input type="hidden" name="google_analytics_enabled" :value="gaEnabled ? '1' : '0'" value="{{ $settings['ga_enabled'] }}">
                    <button type="button" @click="gaEnabled = !gaEnabled"
                            class="relative inline-flex h-6 w-12 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                            :class="gaEnabled ? 'bg-amber-500' : 'bg-slate-200'" role="switch" :aria-checked="gaEnabled">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-sm ring-0 transition duration-200 ease-in-out"
                              :class="gaEnabled ? 'translate-x-6' : 'translate-x-0'"></span>
                    </button>
                    <span class="text-xs font-bold" :class="gaEnabled ? 'text-amber-700 font-extrabold' : 'text-slate-400'" 
                          x-text="gaEnabled ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Disabled)'">
                        {{ $settings['ga_enabled'] === '1' ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Disabled)' }}
                    </span>
                </div>
            </div>

            <!-- Input & Modern Action Section -->
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-2 flex items-center justify-between">
                        <span>মেজারমেন্ট আইডি (Measurement ID)</span>
                        <span class="text-[11px] text-slate-400 font-normal">যেমন: G-XXXXXXXXXX</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-xs font-black font-mono px-2 py-0.5 rounded bg-amber-100 text-amber-800">ID</span>
                        </div>
                        <input type="text" name="google_analytics_id" x-model="gaId" 
                               value="{{ $settings['ga_id'] }}"
                               placeholder="G-XXXXXXXXXX"
                               class="w-full pl-14 pr-4 py-3.5 rounded-2xl border-2 border-slate-200 bg-slate-50/50 font-mono font-bold text-sm text-slate-900 focus:bg-white focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 outline-none uppercase tracking-wider transition-all">
                    </div>
                </div>

                <!-- Modern Prominent Action Buttons Bar (Cannot be squished) -->
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <!-- Primary Live Test Button -->
                    <button type="button" @click="testService('google_analytics', gaId)" :disabled="testingService === 'google_analytics'"
                            class="px-5 py-3 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 active:scale-[0.98] text-white font-black text-xs flex items-center gap-2 shadow-md shadow-amber-500/20 transition-all cursor-pointer whitespace-nowrap">
                        <template x-if="testingService !== 'google_analytics'">
                            <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </template>
                        <template x-if="testingService === 'google_analytics'">
                            <svg class="animate-spin w-4 h-4 text-white shrink-0" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </template>
                        <span x-text="testingService === 'google_analytics' ? 'গুগল সার্ভারে টেস্ট হচ্ছে...' : '⚡ কানেকশন ও লাইভ ইভেন্ট টেস্ট করুন'"></span>
                    </button>

                    <!-- Client Browser Trigger Button -->
                    <button type="button" @click="triggerBrowserSignal('ga')"
                            class="px-4 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs flex items-center gap-1.5 transition-all cursor-pointer whitespace-nowrap">
                        <span>🌐 ব্রাউজার থেকে টেস্ট</span>
                    </button>

                    <!-- Deep Link to Google Analytics -->
                    <a href="https://analytics.google.com" target="_blank" rel="noopener noreferrer"
                       class="px-4 py-3 rounded-xl text-amber-700 hover:text-amber-900 hover:bg-amber-50 font-bold text-xs flex items-center gap-1 transition-all sm:ml-auto whitespace-nowrap">
                        <span>Google Analytics ড্যাশবোর্ড খুলুন ↗</span>
                    </a>
                </div>

                <!-- Live Test Feedback Alert (Visible upon clicking Test) -->
                <template x-if="testResults.google_analytics">
                    <div class="p-4 rounded-2xl border transition-all space-y-2.5 mt-3 animate-fade-in"
                         :class="testResults.google_analytics.success ? 'bg-emerald-50 border-emerald-300 text-emerald-950' : 'bg-rose-50 border-rose-300 text-rose-950'">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2 font-black text-xs sm:text-sm">
                                <span class="w-5 h-5 rounded-full flex items-center justify-center text-white text-[11px]"
                                      :class="testResults.google_analytics.success ? 'bg-emerald-600' : 'bg-rose-600'"
                                      x-text="testResults.google_analytics.success ? '✓' : '✕'"></span>
                                <span x-text="testResults.google_analytics.success ? 'গুগল সার্ভার কানেকশন ভেরিফাইড (Live Event Dispatched)' : 'কানেকশন টেস্ট ব্যর্থ হয়েছে'"></span>
                            </div>
                            <template x-if="testResults.google_analytics.http_code">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold bg-white/90 border border-emerald-300 text-emerald-800"
                                      x-text="'HTTP ' + testResults.google_analytics.http_code"></span>
                            </template>
                        </div>
                        <p class="text-xs leading-relaxed" x-text="testResults.google_analytics.message"></p>
                        
                        <template x-if="testResults.google_analytics.deep_link">
                            <div class="pt-2 border-t border-emerald-200/60 flex flex-wrap items-center gap-2">
                                <a :href="testResults.google_analytics.deep_link" target="_blank"
                                   class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-sm">
                                    <span x-text="testResults.google_analytics.deep_link_text || 'Google Analytics Realtime ওপেন করুন ↗'"></span>
                                </a>
                                <span class="text-[11px] text-emerald-700">রিয়েলটাইম রিপোর্টে ভিজিট করে নতুন টেস্ট ইভেন্ট দেখতে পাবেন।</span>
                            </div>
                        </template>
                    </div>
                </template>

                <!-- Guidance Info Box -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-start gap-3 text-xs text-slate-600 mt-2">
                    <svg class="w-5 h-5 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="space-y-1 leading-relaxed">
                        <strong class="text-slate-800">কীভাবে আইডি পাবেন এবং টেস্ট করবেন:</strong>
                        <p class="text-[11px] text-slate-500">
                            Google Analytics-এ গিয়ে <strong>Admin ➔ Data Streams ➔ Web</strong> থেকে আপনার স্ট্রিমের <strong>G-XXXXXXXXXX</strong> মেজারমেন্ট আইডি কপি করুন। এরপর উপরে বসিয়ে <strong>"⚡ কানেকশন ও লাইভ ইভেন্ট টেস্ট করুন"</strong> বাটনে ক্লিক করলেই গুগলের সার্ভারে সরাসরি <em>admin_connection_test</em> ইভেন্ট পাঠানো হবে।
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <!-- ================= CARD 2: Google Tag Manager (GTM) ================= -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-6 hover:border-blue-400 transition-colors">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center font-black text-lg shadow-md shadow-blue-500/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-heading font-black text-lg sm:text-xl text-slate-900">
                            ২. গুগল ট্যাগ ম্যানেজার (Google Tag Manager / GTM)
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            সকল মার্কেটিং পিক্সেল, কাস্টম ইভেন্ট এবং ট্র্যাকারের কেন্দ্রীয় ব্যবস্থাপনার জন্য GTM কন্টেইনার আইডি দিন।
                        </p>
                    </div>
                </div>

                <!-- Enable / Disable Switch -->
                <div class="flex items-center gap-3 shrink-0">
                    <input type="hidden" name="google_tag_manager_enabled" :value="gtmEnabled ? '1' : '0'" value="{{ $settings['gtm_enabled'] }}">
                    <button type="button" @click="gtmEnabled = !gtmEnabled"
                            class="relative inline-flex h-6 w-12 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                            :class="gtmEnabled ? 'bg-blue-600' : 'bg-slate-200'" role="switch" :aria-checked="gtmEnabled">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-sm ring-0 transition duration-200 ease-in-out"
                              :class="gtmEnabled ? 'translate-x-6' : 'translate-x-0'"></span>
                    </button>
                    <span class="text-xs font-bold" :class="gtmEnabled ? 'text-blue-700 font-extrabold' : 'text-slate-400'" 
                          x-text="gtmEnabled ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Disabled)'">
                        {{ $settings['gtm_enabled'] === '1' ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Disabled)' }}
                    </span>
                </div>
            </div>

            <!-- Input & Modern Action Section -->
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-2 flex items-center justify-between">
                        <span>কন্টেইনার আইডি (Container ID)</span>
                        <span class="text-[11px] text-slate-400 font-normal">যেমন: GTM-XXXXXXX</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-xs font-black font-mono px-2 py-0.5 rounded bg-blue-100 text-blue-800">GTM</span>
                        </div>
                        <input type="text" name="google_tag_manager_id" x-model="gtmId" 
                               value="{{ $settings['gtm_id'] }}"
                               placeholder="GTM-XXXXXXX"
                               class="w-full pl-16 pr-4 py-3.5 rounded-2xl border-2 border-slate-200 bg-slate-50/50 font-mono font-bold text-sm text-slate-900 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none uppercase tracking-wider transition-all">
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <button type="button" @click="testService('google_tag_manager', gtmId)" :disabled="testingService === 'google_tag_manager'"
                            class="px-5 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 active:scale-[0.98] text-white font-black text-xs flex items-center gap-2 shadow-md shadow-blue-500/20 transition-all cursor-pointer whitespace-nowrap">
                        <template x-if="testingService !== 'google_tag_manager'">
                            <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </template>
                        <template x-if="testingService === 'google_tag_manager'">
                            <svg class="animate-spin w-4 h-4 text-white shrink-0" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </template>
                        <span x-text="testingService === 'google_tag_manager' ? 'সিডিএন ভেরিফাই হচ্ছে...' : '⚡ কন্টেইনার সিডিএন টেস্ট করুন'"></span>
                    </button>

                    <a href="https://tagmanager.google.com" target="_blank" rel="noopener noreferrer"
                       class="px-4 py-3 rounded-xl text-blue-700 hover:text-blue-900 hover:bg-blue-50 font-bold text-xs flex items-center gap-1 transition-all sm:ml-auto whitespace-nowrap">
                        <span>Tag Manager ড্যাশবোর্ড খুলুন ↗</span>
                    </a>
                </div>

                <template x-if="testResults.google_tag_manager">
                    <div class="p-4 rounded-2xl border transition-all space-y-2 mt-3 animate-fade-in"
                         :class="testResults.google_tag_manager.success ? 'bg-emerald-50 border-emerald-300 text-emerald-950' : 'bg-rose-50 border-rose-300 text-rose-950'">
                        <div class="flex items-center gap-2 font-black text-xs sm:text-sm">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center text-white text-[11px]"
                                  :class="testResults.google_tag_manager.success ? 'bg-emerald-600' : 'bg-rose-600'"
                                  x-text="testResults.google_tag_manager.success ? '✓' : '✕'"></span>
                            <span x-text="testResults.google_tag_manager.message"></span>
                        </div>
                    </div>
                </template>
            </div>

        </div>

        <!-- ================= CARD 3: Google Search Console (GSC) ================= -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-6 hover:border-emerald-400 transition-colors">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center font-black text-lg shadow-md shadow-emerald-500/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-heading font-black text-lg sm:text-xl text-slate-900">
                            ৩. গুগল সার্চ কনসোল ও সাইটম্যাপ (Google Search Console)
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            গুগল সার্চে ওয়েবসাইট পেজ ইনডেক্স এবং মালিকানা নিশ্চিত করার মেটা ট্যাগ বা ভেরিফিকেশন টোকেন দিন।
                        </p>
                    </div>
                </div>

                <!-- Enable / Disable Switch -->
                <div class="flex items-center gap-3 shrink-0">
                    <input type="hidden" name="google_search_console_enabled" :value="gscEnabled ? '1' : '0'" value="{{ $settings['gsc_enabled'] }}">
                    <button type="button" @click="gscEnabled = !gscEnabled"
                            class="relative inline-flex h-6 w-12 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                            :class="gscEnabled ? 'bg-emerald-600' : 'bg-slate-200'" role="switch" :aria-checked="gscEnabled">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-sm ring-0 transition duration-200 ease-in-out"
                              :class="gscEnabled ? 'translate-x-6' : 'translate-x-0'"></span>
                    </button>
                    <span class="text-xs font-bold" :class="gscEnabled ? 'text-emerald-700 font-extrabold' : 'text-slate-400'" 
                          x-text="gscEnabled ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Disabled)'">
                        {{ $settings['gsc_enabled'] === '1' ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Disabled)' }}
                    </span>
                </div>
            </div>

            <!-- Input & Modern Action Section -->
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-2 flex items-center justify-between">
                        <span>ভেরিফিকেশন টোকেন বা সম্পূর্ণ মেটা ট্যাগ</span>
                        <span class="text-[11px] text-slate-400 font-normal">যেমন: google-site-verification=XYZ...</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-xs font-black font-mono px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">META</span>
                        </div>
                        <input type="text" name="google_search_console_token" x-model="gscToken" 
                               value="{{ $settings['gsc_token'] }}"
                               placeholder="google-site-verification কোড বা সম্পূর্ণ meta ট্যাগ"
                               class="w-full pl-18 pr-4 py-3.5 rounded-2xl border-2 border-slate-200 bg-slate-50/50 font-mono text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition-all">
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <button type="button" @click="testService('google_search_console', gscToken)" :disabled="testingService === 'google_search_console'"
                            class="px-5 py-3 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 active:scale-[0.98] text-white font-black text-xs flex items-center gap-2 shadow-md shadow-emerald-500/20 transition-all cursor-pointer whitespace-nowrap">
                        <template x-if="testingService !== 'google_search_console'">
                            <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </template>
                        <template x-if="testingService === 'google_search_console'">
                            <svg class="animate-spin w-4 h-4 text-white shrink-0" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </template>
                        <span x-text="testingService === 'google_search_console' ? 'হেডার চেক হচ্ছে...' : '⚡ মেটা ট্যাগ ভেরিফিকেশন টেস্ট'"></span>
                    </button>

                    <a href="https://search.google.com/search-console" target="_blank" rel="noopener noreferrer"
                       class="px-4 py-3 rounded-xl text-emerald-700 hover:text-emerald-900 hover:bg-emerald-50 font-bold text-xs flex items-center gap-1 transition-all sm:ml-auto whitespace-nowrap">
                        <span>Search Console প্রোপার্টি দেখুন ↗</span>
                    </a>
                </div>

                <template x-if="testResults.google_search_console">
                    <div class="p-4 rounded-2xl border transition-all space-y-2 mt-3 animate-fade-in"
                         :class="testResults.google_search_console.success ? 'bg-emerald-50 border-emerald-300 text-emerald-950' : 'bg-rose-50 border-rose-300 text-rose-950'">
                        <div class="flex items-center gap-2 font-black text-xs sm:text-sm">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center text-white text-[11px]"
                                  :class="testResults.google_search_console.success ? 'bg-emerald-600' : 'bg-rose-600'"
                                  x-text="testResults.google_search_console.success ? '✓' : '✕'"></span>
                            <span x-text="testResults.google_search_console.message"></span>
                        </div>
                    </div>
                </template>
            </div>

        </div>

        <!-- ================= CARD 4: Facebook (Meta) Pixel ================= -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-6 hover:border-indigo-400 transition-colors">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-[#1877F2] text-white flex items-center justify-center font-black text-lg shadow-md shadow-blue-500/20">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-heading font-black text-lg sm:text-xl text-slate-900">
                            ৪. ফেসবুক ও মেটা পিক্সেল (Facebook Meta Pixel)
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            ফেসবুক অ্যাডস রিটার্গেটিং, কোর্স পেজভিউ, লিড ও কনভার্সন ট্র্যাকিং আইডি।
                        </p>
                    </div>
                </div>

                <!-- Enable / Disable Switch -->
                <div class="flex items-center gap-3 shrink-0">
                    <input type="hidden" name="facebook_pixel_enabled" :value="pixelEnabled ? '1' : '0'" value="{{ $settings['pixel_enabled'] }}">
                    <button type="button" @click="pixelEnabled = !pixelEnabled"
                            class="relative inline-flex h-6 w-12 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                            :class="pixelEnabled ? 'bg-[#1877F2]' : 'bg-slate-200'" role="switch" :aria-checked="pixelEnabled">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-sm ring-0 transition duration-200 ease-in-out"
                              :class="pixelEnabled ? 'translate-x-6' : 'translate-x-0'"></span>
                    </button>
                    <span class="text-xs font-bold" :class="pixelEnabled ? 'text-blue-700 font-extrabold' : 'text-slate-400'" 
                          x-text="pixelEnabled ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Disabled)'">
                        {{ $settings['pixel_enabled'] === '1' ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Disabled)' }}
                    </span>
                </div>
            </div>

            <!-- Input & Modern Action Section -->
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-2 flex items-center justify-between">
                        <span>মেটা পিক্সেল আইডি (Pixel ID / Dataset ID)</span>
                        <span class="text-[11px] text-slate-400 font-normal">যেমন: 123456789012345</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-xs font-black font-mono px-2 py-0.5 rounded bg-blue-100 text-blue-800">PIXEL</span>
                        </div>
                        <input type="text" name="facebook_pixel_id" x-model="pixelId" 
                               value="{{ $settings['pixel_id'] }}"
                               placeholder="যেমন: 123456789012345"
                               class="w-full pl-18 pr-4 py-3.5 rounded-2xl border-2 border-slate-200 bg-slate-50/50 font-mono font-bold text-sm text-slate-900 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none tracking-wider transition-all">
                    </div>
                </div>

                <!-- Modern Prominent Action Buttons Bar (Cannot be squished) -->
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <!-- Primary Live Test Button -->
                    <button type="button" @click="testService('facebook_pixel', pixelId)" :disabled="testingService === 'facebook_pixel'"
                            class="px-5 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 active:scale-[0.98] text-white font-black text-xs flex items-center gap-2 shadow-md shadow-blue-500/20 transition-all cursor-pointer whitespace-nowrap">
                        <template x-if="testingService !== 'facebook_pixel'">
                            <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </template>
                        <template x-if="testingService === 'facebook_pixel'">
                            <svg class="animate-spin w-4 h-4 text-white shrink-0" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </template>
                        <span x-text="testingService === 'facebook_pixel' ? 'মেটা সার্ভারে টেস্ট হচ্ছে...' : '⚡ টেস্ট পিক্সেল ও লাইভ সিগন্যাল'"></span>
                    </button>

                    <!-- Client Browser Trigger Button -->
                    <button type="button" @click="triggerBrowserSignal('pixel')"
                            class="px-4 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs flex items-center gap-1.5 transition-all cursor-pointer whitespace-nowrap">
                        <span>🌐 ব্রাউজার থেকে fbq টেস্ট</span>
                    </button>

                    <!-- Deep Link to Meta Events Manager -->
                    <a href="https://business.facebook.com/events_manager2" target="_blank" rel="noopener noreferrer"
                       class="px-4 py-3 rounded-xl text-blue-700 hover:text-blue-900 hover:bg-blue-50 font-bold text-xs flex items-center gap-1 transition-all sm:ml-auto whitespace-nowrap">
                        <span>Events Manager খুলুন ↗</span>
                    </a>
                </div>

                <!-- Live Test Feedback Alert (Visible upon clicking Test) -->
                <template x-if="testResults.facebook_pixel">
                    <div class="p-4 rounded-2xl border transition-all space-y-2.5 mt-3 animate-fade-in"
                         :class="testResults.facebook_pixel.success ? 'bg-emerald-50 border-emerald-300 text-emerald-950' : 'bg-rose-50 border-rose-300 text-rose-950'">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2 font-black text-xs sm:text-sm">
                                <span class="w-5 h-5 rounded-full flex items-center justify-center text-white text-[11px]"
                                      :class="testResults.facebook_pixel.success ? 'bg-emerald-600' : 'bg-rose-600'"
                                      x-text="testResults.facebook_pixel.success ? '✓' : '✕'"></span>
                                <span x-text="testResults.facebook_pixel.success ? 'মেটা পিক্সেল সার্ভার কানেকশন ভেরিফাইড (Live Signal Sent)' : 'পিক্সেল টেস্ট ব্যর্থ হয়েছে'"></span>
                            </div>
                            <template x-if="testResults.facebook_pixel.http_code">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold bg-white/90 border border-emerald-300 text-emerald-800"
                                      x-text="'HTTP ' + testResults.facebook_pixel.http_code"></span>
                            </template>
                        </div>
                        <p class="text-xs leading-relaxed" x-text="testResults.facebook_pixel.message"></p>
                        
                        <template x-if="testResults.facebook_pixel.deep_link">
                            <div class="pt-2 border-t border-emerald-200/60 flex flex-wrap items-center gap-2">
                                <a :href="testResults.facebook_pixel.deep_link" target="_blank"
                                   class="px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-sm">
                                    <span x-text="testResults.facebook_pixel.deep_link_text || 'Meta Events Manager Test Events খুলুন ↗'"></span>
                                </a>
                                <span class="text-[11px] text-blue-700">Events Manager-এ Test Events ট্যাবে লাইভ সিগন্যাল দেখা যাবে।</span>
                            </div>
                        </template>
                    </div>
                </template>

                <!-- Guidance Info Box -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-start gap-3 text-xs text-slate-600 mt-2">
                    <svg class="w-5 h-5 text-blue-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="space-y-1 leading-relaxed">
                        <strong class="text-slate-800">পিক্সেল আইডি পাওয়ার নিয়ম ও টেস্ট:</strong>
                        <p class="text-[11px] text-slate-500">
                            Meta Business Suite ➔ <strong>Events Manager ➔ Data Sources</strong> থেকে আপনার পিক্সেলের ১৫-১৬ সংখ্যার Dataset ID / Pixel ID টি কপি করে উপরে দিন। টেস্ট বাটনে ক্লিক করলে সরাসরি ফেসবুকের <em>tr/ gateway</em>-তে সিগন্যাল চলে যায়।
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <!-- ================= CARD 5: Advanced Controls ================= -->
        <div class="p-6 rounded-3xl bg-slate-50 border-2 border-slate-200/90 shadow-sm space-y-4">
            <h4 class="font-heading font-extrabold text-sm text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
                <span>অ্যাডভান্সড ট্র্যাকিং রুলস (Advanced Tracking Rules)</span>
            </h4>

            <label class="flex items-start gap-3.5 p-4 rounded-2xl bg-white border border-slate-200 cursor-pointer hover:border-pink-300 transition-colors">
                <input type="hidden" name="tracking_exclude_admin" :value="excludeAdmin ? '1' : '0'" value="{{ $settings['exclude_admin'] }}">
                <input type="checkbox" :checked="excludeAdmin" @change="excludeAdmin = $event.target.checked"
                       class="mt-1 w-4 h-4 text-pink-600 rounded border-slate-300 focus:ring-pink-500">
                <div>
                    <span class="font-bold text-xs text-slate-900">লগইন থাকা অ্যাডমিন ট্রাফিক ট্র্যাকিং থেকে বাদ দিন (Exclude Admin & Staff Traffic)</span>
                    <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                        সুপারঅ্যাডমিন বা স্টাফ হিসেবে ওয়েবসাইট ব্রাউজ করলে ফেসবুক পিক্সেল বা গুগল অ্যানালিটিক্সে ফেক পেজভিউ বা কনভার্সন কাউন্ট হবে না। এটি রিয়েল কাস্টমার ডাটা বজায় রাখতে অত্যন্ত কার্যকর।
                    </p>
                </div>
            </label>
        </div>

        <!-- Sticky / Fixed Submit Bar -->
        <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 shadow-lg flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-xs text-slate-500">
                <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>সেটিংস সেভ করার সাথে সাথে সম্পূর্ণ ওয়েবসাইটে ট্র্যাকিং সক্রিয় ও কার্যকর হবে।</span>
            </div>

            <button type="submit"
                    class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-gradient-to-r from-pink-600 to-indigo-600 hover:from-pink-700 hover:to-indigo-700 text-white font-black text-sm shadow-xl shadow-pink-500/25 transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2 cursor-pointer">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                <span>ট্র্যাকিং সেটিংস সংরক্ষণ করুন (Save Tracking Settings)</span>
            </button>
        </div>

    </form>

    <!-- ================= DIAGNOSTIC AUDIT MODAL ================= -->
    <div x-show="showAuditModal" x-transition class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-3xl max-w-2xl w-full border border-slate-200 shadow-2xl overflow-hidden space-y-6 p-6 sm:p-8" @click.away="showAuditModal = false">
            
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                        🔍
                    </div>
                    <div>
                        <h3 class="font-heading font-black text-lg text-slate-900">লাইভ ট্র্যাকিং অডিট ফলাফল (Audit Diagnostics)</h3>
                        <p class="text-xs text-slate-400" x-text="auditData.scanned_at ? ('স্ক্যান টাইম: ' + auditData.scanned_at) : 'লাইভ স্ক্যান'"></p>
                    </div>
                </div>
                <button @click="showAuditModal = false" class="text-slate-400 hover:text-slate-700 font-black text-sm p-2">✕</button>
            </div>

            <!-- Audit Items List -->
            <div class="space-y-3" x-show="auditData.results">
                
                <!-- GA4 Audit Item -->
                <div class="p-4 rounded-2xl border flex items-center justify-between gap-4"
                     :class="auditData.results?.google_analytics?.detected ? 'bg-emerald-50/50 border-emerald-200' : (auditData.results?.google_analytics?.enabled ? 'bg-amber-50/50 border-amber-200' : 'bg-slate-50 border-slate-200')">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-bold"
                              :class="auditData.results?.google_analytics?.detected ? 'bg-emerald-500 text-white' : (auditData.results?.google_analytics?.enabled ? 'bg-amber-500 text-white' : 'bg-slate-300 text-slate-600')">
                            GA
                        </span>
                        <div>
                            <h5 class="text-xs font-extrabold text-slate-900">Google Analytics 4 (GA4)</h5>
                            <p class="text-[11px] text-slate-500 font-mono" x-text="auditData.results?.google_analytics?.id || 'কোন আইডি নেই'"></p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider"
                          :class="auditData.results?.google_analytics?.detected ? 'bg-emerald-100 text-emerald-800' : (auditData.results?.google_analytics?.enabled ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-600')"
                          x-text="auditData.results?.google_analytics?.detected ? '✓ সাইটে সক্রিয় ও সনাক্তকৃত' : (auditData.results?.google_analytics?.enabled ? '⚠️ আইডি অনুপস্থিত' : 'নিষ্ক্রিয়')">
                    </span>
                </div>

                <!-- GTM Audit Item -->
                <div class="p-4 rounded-2xl border flex items-center justify-between gap-4"
                     :class="auditData.results?.google_tag_manager?.detected ? 'bg-emerald-50/50 border-emerald-200' : (auditData.results?.google_tag_manager?.enabled ? 'bg-amber-50/50 border-amber-200' : 'bg-slate-50 border-slate-200')">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-bold"
                              :class="auditData.results?.google_tag_manager?.detected ? 'bg-emerald-500 text-white' : (auditData.results?.google_tag_manager?.enabled ? 'bg-amber-500 text-white' : 'bg-slate-300 text-slate-600')">
                            TM
                        </span>
                        <div>
                            <h5 class="text-xs font-extrabold text-slate-900">Google Tag Manager (GTM)</h5>
                            <p class="text-[11px] text-slate-500 font-mono" x-text="auditData.results?.google_tag_manager?.id || 'কোন আইডি নেই'"></p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider"
                          :class="auditData.results?.google_tag_manager?.detected ? 'bg-emerald-100 text-emerald-800' : (auditData.results?.google_tag_manager?.enabled ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-600')"
                          x-text="auditData.results?.google_tag_manager?.detected ? '✓ সাইটে সক্রিয় ও সনাক্তকৃত' : (auditData.results?.google_tag_manager?.enabled ? '⚠️ আইডি অনুপস্থিত' : 'নিষ্ক্রিয়')">
                    </span>
                </div>

                <!-- Search Console Audit Item -->
                <div class="p-4 rounded-2xl border flex items-center justify-between gap-4"
                     :class="auditData.results?.google_search_console?.detected ? 'bg-emerald-50/50 border-emerald-200' : (auditData.results?.google_search_console?.enabled ? 'bg-amber-50/50 border-amber-200' : 'bg-slate-50 border-slate-200')">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-bold"
                              :class="auditData.results?.google_search_console?.detected ? 'bg-emerald-500 text-white' : (auditData.results?.google_search_console?.enabled ? 'bg-amber-500 text-white' : 'bg-slate-300 text-slate-600')">
                            SC
                        </span>
                        <div>
                            <h5 class="text-xs font-extrabold text-slate-900">Google Search Console</h5>
                            <p class="text-[11px] text-slate-500 font-mono" x-text="auditData.results?.google_search_console?.token ? (auditData.results?.google_search_console?.token.substring(0,25) + '...') : 'কোন টোকেন নেই'"></p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider"
                          :class="auditData.results?.google_search_console?.detected ? 'bg-emerald-100 text-emerald-800' : (auditData.results?.google_search_console?.enabled ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-600')"
                          x-text="auditData.results?.google_search_console?.detected ? '✓ সাইটে মেটা ট্যাগ সক্রিয়' : (auditData.results?.google_search_console?.enabled ? '⚠️ টোকেন অনুপস্থিত' : 'নিষ্ক্রিয়')">
                    </span>
                </div>

                <!-- Meta Pixel Audit Item -->
                <div class="p-4 rounded-2xl border flex items-center justify-between gap-4"
                     :class="auditData.results?.facebook_pixel?.detected ? 'bg-emerald-50/50 border-emerald-200' : (auditData.results?.facebook_pixel?.enabled ? 'bg-amber-50/50 border-amber-200' : 'bg-slate-50 border-slate-200')">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-bold"
                              :class="auditData.results?.facebook_pixel?.detected ? 'bg-emerald-500 text-white' : (auditData.results?.facebook_pixel?.enabled ? 'bg-amber-500 text-white' : 'bg-slate-300 text-slate-600')">
                            PX
                        </span>
                        <div>
                            <h5 class="text-xs font-extrabold text-slate-900">Facebook Meta Pixel</h5>
                            <p class="text-[11px] text-slate-500 font-mono" x-text="auditData.results?.facebook_pixel?.id || 'কোন আইডি নেই'"></p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider"
                          :class="auditData.results?.facebook_pixel?.detected ? 'bg-emerald-100 text-emerald-800' : (auditData.results?.facebook_pixel?.enabled ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-600')"
                          x-text="auditData.results?.facebook_pixel?.detected ? '✓ সাইটে সক্রিয় ও সনাক্তকৃত' : (auditData.results?.facebook_pixel?.enabled ? '⚠️ আইডি অনুপস্থিত' : 'নিষ্ক্রিয়')">
                    </span>
                </div>

            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end">
                <button type="button" @click="showAuditModal = false"
                        class="px-6 py-2.5 rounded-xl bg-slate-900 hover:bg-black text-white text-xs font-bold transition-all">
                    বন্ধ করুন
                </button>
            </div>

        </div>
    </div>

</div>
@endsection
