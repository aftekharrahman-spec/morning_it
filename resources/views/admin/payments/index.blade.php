@extends('layouts.admin')

@section('title', 'Payment Gateway (UddoktaPay) Settings — Morning-IT Admin')

@section('content')
<div class="space-y-8 max-w-5xl mx-auto" x-data="{
    mode: '{{ $settings['uddoktapay_mode'] ?? 'live' }}',
    showKey: false,
    testStatus: null,
    testMessage: '',
    testing: false,
    copied: false,
    async runTest() {
        this.testing = true;
        this.testStatus = null;
        const domain = document.getElementById('uddoktapay_domain').value;
        const apiKey = document.getElementById('uddoktapay_api_key').value;
        
        try {
            const res = await fetch('{{ route('admin.payments.test') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ domain: domain, api_key: apiKey })
            });
            const data = await res.json();
            this.testStatus = data.success ? 'success' : 'error';
            this.testMessage = data.message;
        } catch (e) {
            this.testStatus = 'error';
            this.testMessage = 'সার্ভারের সাথে সংযোগ স্থাপন করা সম্ভব হয়নি।';
        } finally {
            this.testing = false;
        }
    },
    copyWebhook() {
        navigator.clipboard.writeText('{{ url('/uddoktapay/webhook') }}');
        this.copied = true;
        setTimeout(() => this.copied = false, 2500);
    }
}">

    <!-- Top Clean Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider">
                <span>Admin</span>
                <span>/</span>
                <span class="text-pink-600">Integrations</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">উদ্যোক্তা পে (UddoktaPay) Gateway</h1>
            <p class="text-xs sm:text-sm text-slate-500">স্বয়ংক্রিয় অনলাইন পেমেন্ট (bKash, Nagad, Bangla QR, Islami Bank, Bank Asia) গ্রহণের জন্য API সেটিংস কনফিগার করুন।</p>
        </div>

        <div class="flex items-center gap-3">
            @if(($settings['uddoktapay_enabled'] ?? '1') === '1' && !empty($settings['uddoktapay_api_key']))
                <span class="px-4 py-2 rounded-2xl bg-emerald-50 text-emerald-700 font-extrabold text-xs border border-emerald-200 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>গেটওয়ে চালু আছে (Active)</span>
                </span>
            @else
                <span class="px-4 py-2 rounded-2xl bg-amber-50 text-amber-800 font-extrabold text-xs border border-amber-200 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <span>কনফিগারেশন বাকি (Setup Required)</span>
                </span>
            @endif
        </div>
    </div>

    <!-- Supported Methods Banner -->
    <div class="p-6 rounded-3xl bg-gradient-to-r from-slate-950 via-slate-900 to-indigo-950 text-white shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-4 border border-slate-800">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-pink-500/20 text-pink-400 border border-pink-500/30 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
            </div>
            <div>
                <h4 class="font-heading font-bold text-base text-white">স্বয়ংক্রিয় ইনস্ট্যান্ট ভর্তি ও ভেরিফিকেশন</h4>
                <p class="text-xs text-slate-300">শিক্ষার্থী ফি জমা দেওয়া মাত্রই অটোমেটিক ভেরিফাই হবে এবং এডমিশন কনফার্মেশন পাবে।</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
            <span class="px-3 py-1.5 rounded-xl bg-pink-600/30 border border-pink-500/40 text-pink-200">bKash</span>
            <span class="px-3 py-1.5 rounded-xl bg-orange-600/30 border border-orange-500/40 text-orange-200">Nagad</span>
            <span class="px-3 py-1.5 rounded-xl bg-emerald-600/30 border border-emerald-500/40 text-emerald-200">বাংলা QR</span>
            <span class="px-3 py-1.5 rounded-xl bg-teal-600/30 border border-teal-500/40 text-teal-200">Islami Bank</span>
            <span class="px-3 py-1.5 rounded-xl bg-blue-600/30 border border-blue-500/40 text-blue-200">Bank Asia</span>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-xs font-extrabold flex items-center gap-2">
        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <!-- Main Settings Form Card -->
    <div class="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-sm space-y-8">
        
        <form method="POST" action="{{ route('admin.payments.update') }}" class="space-y-6">
            @csrf

            <!-- 1. Gateway Status Toggle -->
            <div class="flex items-center justify-between p-5 rounded-2xl bg-slate-50 border border-slate-200">
                <div>
                    <h4 class="font-heading font-bold text-sm text-slate-900">UddoktaPay পেমেন্ট গেটওয়ে চালু রাখুন</h4>
                    <p class="text-xs text-slate-500">অনলাইন পেমেন্ট মেথড চেকআউট পেজে চালু বা বন্ধ রাখতে এটি টগল করুন।</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="uddoktapay_enabled" value="1" 
                           {{ ($settings['uddoktapay_enabled'] ?? '1') === '1' ? 'checked' : '' }} 
                           class="sr-only peer">
                    <div class="w-12 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pink-600"></div>
                </label>
            </div>

            <!-- 2. Environment Mode -->
            <div class="space-y-2">
                <label class="text-xs font-extrabold text-slate-800 block">গেটওয়ে মোড (Environment Mode) *</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="p-4 rounded-2xl border-2 cursor-pointer flex items-center gap-3 transition-all"
                           :class="mode === 'sandbox' ? 'border-pink-500 bg-pink-50/40' : 'border-slate-200 bg-white'">
                        <input type="radio" name="uddoktapay_mode" value="sandbox" x-model="mode"
                               class="text-pink-600 focus:ring-pink-500">
                        <div>
                            <span class="font-bold text-xs text-slate-900 block">Sandbox (টেস্ট মোড)</span>
                            <span class="text-[11px] text-slate-500">পরীক্ষামূলক পেমেন্ট টেস্ট করার জন্য</span>
                        </div>
                    </label>

                    <label class="p-4 rounded-2xl border-2 cursor-pointer flex items-center gap-3 transition-all"
                           :class="mode === 'live' ? 'border-emerald-500 bg-emerald-50/40' : 'border-slate-200 bg-white'">
                        <input type="radio" name="uddoktapay_mode" value="live" x-model="mode"
                               class="text-emerald-600 focus:ring-emerald-500">
                        <div>
                            <span class="font-bold text-xs text-slate-900 block">Live (প্রোডাকশন মোড)</span>
                            <span class="text-[11px] text-slate-500">আসল লেনদেন ও ফি গ্রহণের জন্য</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- 3. Payment Domain -->
            <div class="space-y-2">
                <label class="text-xs font-extrabold text-slate-800 flex items-center justify-between">
                    <span>UddoktaPay পেমেন্ট ডোমেইন (Payment Domain / Base URL) *</span>
                    <span class="text-slate-400 font-normal">ডিফল্ট: https://sandbox.uddoktapay.com</span>
                </label>
                <input type="url" name="uddoktapay_domain" id="uddoktapay_domain" required 
                       value="{{ $settings['uddoktapay_domain'] ?? 'https://sandbox.uddoktapay.com' }}" 
                       class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border-2 border-slate-200 text-xs font-mono text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">
                <p class="text-[11px] text-slate-500">আপনার UddoktaPay ড্যাশবোর্ডে দেওয়া পেমেন্ট API ডোমেইন ইউআরএল।</p>
            </div>

            <!-- 4. API Key -->
            <div class="space-y-2">
                <label class="text-xs font-extrabold text-slate-800 flex items-center justify-between">
                    <span>UddoktaPay সিক্রেট এপিআই কি (API Key) *</span>
                    <button type="button" @click="showKey = !showKey" class="text-pink-600 hover:underline text-xs font-bold">
                        <span x-text="showKey ? 'হাইড করুন' : 'কি (Key) দেখুন'"></span>
                    </button>
                </label>
                <div class="relative">
                    <input :type="showKey ? 'text' : 'password'" name="uddoktapay_api_key" id="uddoktapay_api_key" 
                           value="{{ $settings['uddoktapay_api_key'] ?? '' }}" 
                           class="w-full pl-4 pr-12 py-3.5 rounded-2xl bg-slate-50 border-2 border-slate-200 text-xs font-mono text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    </span>
                </div>
                <p class="text-[11px] text-slate-500">আপনার UddoktaPay মার্চেন্ট প্যানেলের <strong>Settings > API Key</strong> থেকে সংগ্রহ করুন।</p>
            </div>

            <!-- 5. Webhook URL (Copyable) -->
            <div class="space-y-2 pt-2 border-t border-slate-100">
                <label class="text-xs font-extrabold text-slate-800 flex items-center justify-between">
                    <span>আপনার ওয়েবহুক আইপিএন ইউআরএল (Webhook / IPN URL)</span>
                    <span class="text-slate-400 font-normal">UddoktaPay মার্চেন্ট প্যানেলে পেস্ট করুন</span>
                </label>
                <div class="flex items-center gap-2">
                    <input type="text" readonly value="{{ url('/uddoktapay/webhook') }}" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-100 border border-slate-200 text-xs font-mono text-slate-700 outline-none select-all">
                    <button type="button" @click="copyWebhook()" 
                            class="px-5 py-3 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shrink-0 transition-all">
                        <span x-text="copied ? 'কপি হয়েছে!' : 'কপি করুন'"></span>
                    </button>
                </div>
            </div>

            <!-- Action Buttons & Test Connection -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-slate-100">
                
                <button type="button" @click="runTest()" :disabled="testing"
                        class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs border border-slate-300 transition-all flex items-center justify-center gap-2">
                    <span x-show="testing" class="w-3.5 h-3.5 rounded-full border-2 border-slate-600 border-t-transparent animate-spin"></span>
                    <svg x-show="!testing" class="w-4 h-4 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    <span x-text="testing ? 'টেস্ট করা হচ্ছে...' : 'সংযোগ পরীক্ষা করুন (Test Connection)'"></span>
                </button>

                <button type="submit" 
                        class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-black text-sm shadow-lg shadow-pink-500/25 transition-all transform hover:scale-105 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                    <span>সেটিংস সংরক্ষণ করুন (Save Settings)</span>
                </button>
            </div>

            <!-- Test Connection Result Feedback Alert -->
            <div x-show="testStatus" x-transition class="p-4 rounded-2xl text-xs font-bold"
                 :class="testStatus === 'success' ? 'bg-emerald-50 border border-emerald-300 text-emerald-900' : 'bg-rose-50 border border-rose-300 text-rose-900'">
                <p class="flex items-center gap-2">
                    <svg x-show="testStatus === 'success'" class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <svg x-show="testStatus !== 'success'" class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span x-text="testMessage"></span>
                </p>
            </div>

        </form>

    </div>

</div>
@endsection
