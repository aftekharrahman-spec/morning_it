@extends('layouts.admin')

@section('title', 'Gmail, SMTP ও ইমেইল টেমপ্লেট সেটিংস — Morning-IT Admin')

@section('content')
<div class="space-y-8 max-w-6xl mx-auto" x-data="{
    showPassword: false,
    showApiKey: false,
    testEmail: '',
    testStatus: null,
    testMessage: '',
    testing: false,
    testingOtp: false,
    activeTab: 'credentials', // 'credentials' | 'template' | 'preview'
    presetApplied: '',

    // Live form values for real-time reactivity
    mailHost: '{{ addslashes($settings['mail_host']) }}',
    mailPort: '{{ $settings['mail_port'] }}',
    mailEncryption: '{{ $settings['mail_encryption'] }}',
    mailUsername: '{{ addslashes($settings['mail_username']) }}',
    mailFromAddress: '{{ addslashes($settings['mail_from_address']) }}',
    mailFromName: '{{ addslashes($settings['mail_from_name']) }}',
    otpExpirySeconds: {{ (int)($settings['otp_expiry_seconds'] ?? 60) }},

    // Template custom fields
    tplSubject: `{{ addslashes($settings['otp_email_subject']) }}`,
    tplHeading: `{{ addslashes($settings['otp_email_heading']) }}`,
    tplGreeting: `{{ addslashes($settings['otp_email_greeting']) }}`,
    tplSecurity: `{{ addslashes($settings['otp_email_security_notice']) }}`,
    tplFooter: `{{ addslashes($settings['otp_email_footer_contact']) }}`,

    applyPreset(type) {
        if (type === 'gmail') {
            this.mailHost = 'smtp.gmail.com';
            this.mailPort = '587';
            this.mailEncryption = 'tls';
            document.getElementById('mail_mailer').value = 'smtp';
            document.getElementById('mail_provider').value = 'smtp';
            this.presetApplied = 'Google Gmail প্রিসেট সক্রিয় হয়েছে! অনুগ্রহ করে নিচে আপনার Gmail ID এবং Google App Password দিন।';
        } else if (type === 'brevo') {
            this.mailHost = 'smtp-relay.brevo.com';
            this.mailPort = '587';
            this.mailEncryption = 'tls';
            document.getElementById('mail_mailer').value = 'smtp';
            document.getElementById('mail_provider').value = 'smtp';
            this.presetApplied = 'Brevo SMTP Relay প্রিসেট সক্রিয় হয়েছে!';
        } else if (type === 'hostinger') {
            this.mailHost = 'smtp.hostinger.com';
            this.mailPort = '465';
            this.mailEncryption = 'ssl';
            document.getElementById('mail_mailer').value = 'smtp';
            document.getElementById('mail_provider').value = 'smtp';
            this.presetApplied = 'Hostinger / cPanel Webmail প্রিসেট সক্রিয় হয়েছে!';
        }
        setTimeout(() => { this.presetApplied = ''; }, 6000);
    },

    async sendTestEmail() {
        if (!this.testEmail) {
            alert('দয়া করে টেস্ট ইমেইল পাঠানোর ঠিকানাটি লিখুন।');
            return;
        }
        this.testing = true;
        this.testStatus = null;
        this.testMessage = '';
        
        const host = this.mailHost;
        const port = this.mailPort;
        const username = document.getElementById('mail_username').value;
        const password = document.getElementById('mail_password').value;
        const encryption = this.mailEncryption;
        const fromAddress = document.getElementById('mail_from_address').value;
        const fromName = document.getElementById('mail_from_name').value;

        try {
            const res = await fetch('{{ route('admin.mail.test') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    test_email: this.testEmail,
                    mail_host: host,
                    mail_port: port,
                    mail_username: username,
                    mail_password: password,
                    mail_encryption: encryption,
                    mail_from_address: fromAddress,
                    mail_from_name: fromName
                })
            });
            const data = await res.json();
            this.testStatus = data.success ? 'success' : 'error';
            this.testMessage = data.message;
        } catch (e) {
            this.testStatus = 'error';
            this.testMessage = 'সার্ভার সংযোগে ত্রুটি হয়েছে অথবা রিকোয়েস্ট পাঠাতে ব্যর্থ হয়েছে।';
        } finally {
            this.testing = false;
        }
    },

    async sendTestOtpEmail() {
        if (!this.testEmail) {
            alert('দয়া করে যে ইমেইলে টেস্ট OTP দেখতে চান সেটি লিখুন।');
            return;
        }
        this.testingOtp = true;
        this.testStatus = null;
        this.testMessage = '';

        try {
            const res = await fetch('{{ route('admin.mail.test-otp') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    test_email: this.testEmail
                })
            });
            const data = await res.json();
            this.testStatus = data.success ? 'success' : 'error';
            this.testMessage = data.message;
        } catch (e) {
            this.testStatus = 'error';
            this.testMessage = 'টেস্ট ওটিপি পাঠাতে ত্রুটি হয়েছে। অনুগ্রহ করে সেটিংস নিশ্চিত করুন।';
        } finally {
            this.testingOtp = false;
        }
    }
}">

    <!-- Top Header & Breadcrumb -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider">
                <span>Admin</span>
                <span>/</span>
                <span class="text-pink-600">Settings</span>
                <span>/</span>
                <span class="text-slate-700">Mail & Template</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950 flex items-center gap-2.5">
                <span>ইমেইল ক্রেডেনশিয়াল ও টেমপ্লেট ম্যানেজমেন্ট</span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-black bg-pink-100 text-[#E11D74]">Pro</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500">
                অ্যাডমিন প্যানেল থেকে যেকোনো সময় আপনার <strong>Gmail ID</strong>, <strong>গুগল অ্যাপ পাসওয়ার্ড</strong> এবং <strong>পাসওয়ার্ড রিসেট OTP ইমেইল টেমপ্লেটের লেখা</strong> সহজে পরিবর্তন করুন।
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if(str_contains(strtolower($settings['mail_host']), 'gmail'))
                <span class="px-4 py-2 rounded-2xl bg-emerald-50 text-emerald-800 font-extrabold text-xs border border-emerald-200 flex items-center gap-2 shadow-sm">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Google Gmail SMTP Active 🚀</span>
                </span>
            @elseif(!empty($settings['mail_host']) && !empty($settings['mail_username']))
                <span class="px-4 py-2 rounded-2xl bg-indigo-50 text-indigo-800 font-extrabold text-xs border border-indigo-200 flex items-center gap-2 shadow-sm">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-500 animate-pulse"></span>
                    <span>SMTP Relay Active</span>
                </span>
            @else
                <span class="px-4 py-2 rounded-2xl bg-amber-50 text-amber-800 font-extrabold text-xs border border-amber-200 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <span>কনফিগারেশন বাকি</span>
                </span>
            @endif
        </div>
    </div>

    <!-- Active Service Card with 1-Click Quick Presets -->
    <div class="p-6 rounded-3xl bg-gradient-to-r from-slate-950 via-slate-900 to-indigo-950 text-white shadow-xl space-y-4 border border-slate-800">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-[#E11D74]/20 text-[#E11D74] border border-pink-500/30 flex items-center justify-center font-black shrink-0">
                    <svg class="w-6 h-6 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <h4 class="font-heading font-bold text-base text-white flex items-center gap-2">
                        <span>সক্রিয় প্রেরক: <span class="text-pink-400 font-mono text-sm">{{ $settings['mail_username'] ?: 'কনফিগার করা হয়নি' }}</span></span>
                        <span class="px-2.5 py-0.5 rounded-full bg-pink-500/20 border border-pink-500/40 text-[10px] text-pink-300 font-bold uppercase">Dynamic Dispatcher</span>
                    </h4>
                    <p class="text-xs text-slate-300">ইনস্ট্যান্ট ডেলিভারি, ৬০-সেকেন্ড সিকিউর ওটিপি কোড এবং শতভাগ কাস্টমাইজযোগ্য প্রফেশনাল ইমেইল ডিজাইন।</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                <span class="px-3 py-1.5 rounded-xl bg-pink-600/30 border border-pink-500/40 text-pink-200">Host: <span x-text="mailHost"></span></span>
                <span class="px-3 py-1.5 rounded-xl bg-emerald-600/30 border border-emerald-500/40 text-emerald-200">Port: <span x-text="mailPort"></span> (<span x-text="mailEncryption.toUpperCase()"></span>)</span>
                <span class="px-3 py-1.5 rounded-xl bg-indigo-600/30 border border-indigo-500/40 text-indigo-200">OTP: <span x-text="otpExpirySeconds"></span>s Validity</span>
            </div>
        </div>

        <!-- 1-Click Quick Preset Switchers -->
        <div class="pt-3 border-t border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <span class="text-xs text-slate-400 font-semibold">⚡ ১-ক্লিকে প্রোভাইডার সেটিংস পূরণ করুন:</span>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" @click="applyPreset('gmail')" 
                        class="px-3 py-1.5 rounded-xl bg-emerald-500/20 hover:bg-emerald-500/30 border border-emerald-500/40 text-emerald-300 font-extrabold text-xs transition-all flex items-center gap-1.5">
                    <span>🚀 Google Gmail Setup</span>
                </button>
                <button type="button" @click="applyPreset('brevo')" 
                        class="px-3 py-1.5 rounded-xl bg-indigo-500/20 hover:bg-indigo-500/30 border border-indigo-500/40 text-indigo-300 font-extrabold text-xs transition-all flex items-center gap-1.5">
                    <span>⚡ Brevo Relay Setup</span>
                </button>
                <button type="button" @click="applyPreset('hostinger')" 
                        class="px-3 py-1.5 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 border border-amber-500/40 text-amber-300 font-extrabold text-xs transition-all flex items-center gap-1.5">
                    <span>🌐 Hostinger Webmail</span>
                </button>
            </div>
        </div>

        <template x-if="presetApplied">
            <div class="p-3 rounded-xl bg-emerald-500/20 border border-emerald-400 text-emerald-200 text-xs font-bold animate-fade-in flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span x-text="presetApplied"></span>
            </div>
        </template>
    </div>

    <!-- Feedback Alerts -->
    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-xs font-extrabold flex items-center gap-2 animate-fade-in shadow-sm">
        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="p-4 rounded-2xl bg-red-50 border-2 border-red-300 text-red-900 text-xs font-extrabold flex items-center gap-2 animate-fade-in shadow-sm">
        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="p-4 rounded-2xl bg-red-50 border border-red-300 text-red-900 text-xs space-y-1">
        <p class="font-black">অনুগ্রহ করে নিচের ত্রুটিগুলো সংশোধন করুন:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Navigation Tabs for Admin (Settings Form vs Template Editor vs Live Preview) -->
    <div class="flex items-center gap-2 border-b border-slate-200 pb-2">
        <button type="button" @click="activeTab = 'credentials'" 
                :class="activeTab === 'credentials' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                class="px-5 py-2.5 rounded-2xl font-extrabold text-xs transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
            <span>১. জিমেইল আইডি ও পাসওয়ার্ড (SMTP Credentials)</span>
        </button>

        <button type="button" @click="activeTab = 'template'" 
                :class="activeTab === 'template' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                class="px-5 py-2.5 rounded-2xl font-extrabold text-xs transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            <span>২. ইমেইল টেমপ্লেট ডিজাইন ও টেক্সট কাস্টমাইজার</span>
        </button>

        <button type="button" @click="activeTab = 'preview'" 
                :class="activeTab === 'preview' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'"
                class="px-5 py-2.5 rounded-2xl font-extrabold text-xs transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            <span>৩. লাইভ ইমেইল প্রিভিউ (Live Card Preview)</span>
        </button>
    </div>

    <!-- Main Settings Form Container -->
    <form action="{{ route('admin.mail.update') }}" method="POST" class="space-y-8">
        @csrf

        <!-- TAB 1: Credentials & Server Settings -->
        <div x-show="activeTab === 'credentials'" class="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-sm space-y-8 animate-fade-in">
            <div class="border-b border-slate-100 pb-4">
                <h3 class="font-heading font-black text-xl text-slate-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <span>জিমেইল আইডি ও সার্ভার ক্রেডেনশিয়াল (Gmail & SMTP Setup)</span>
                </h3>
                <p class="text-xs text-slate-500 mt-1">পাসওয়ার্ড রিসেটের ওটিপি ও অন্যান্য অটোমেশন ইমেইল পাঠাতে আপনার জিমেইল বা অন্য মেইল সার্ভারের লগইন তথ্য আপডেট করুন।</p>
            </div>

            <!-- Google Gmail Instructions Box -->
            <div class="p-5 rounded-2xl bg-amber-50/70 border border-amber-200 text-xs text-amber-900 space-y-2">
                <div class="font-extrabold flex items-center gap-2 text-amber-950">
                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <span>💡 Gmail দিয়ে পাঠানোর জন্য জরুরি নির্দেশনা (Google App Password):</span>
                </div>
                <p class="leading-relaxed text-amber-800">
                    গুগলের নিরাপত্তার কারণে আপনার সাধারণ জিমেইল পাসওয়ার্ড এখানে কাজ করবে না। 
                    আপনার Google Account এ গিয়ে <strong>2-Step Verification</strong> অন করুন, এরপর <strong>App passwords</strong> অপশন থেকে ১৬ অক্ষরের একটি অ্যাপ পাসওয়ার্ড তৈরি করে নিচের <strong>SMTP Key / Password</strong> ঘরে দিন (যেমন: <code class="bg-amber-100 px-1 py-0.5 rounded font-mono font-bold">ucwt tfof mlvj auxk</code>)।
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- SMTP Login / Gmail ID -->
                <div class="space-y-2 md:col-span-1">
                    <label for="mail_username" class="block text-xs font-black text-slate-800 uppercase tracking-wider">
                        Gmail ID / SMTP Username <span class="text-pink-600">*</span>
                    </label>
                    <input type="text" name="mail_username" id="mail_username" 
                           x-model="mailUsername"
                           value="{{ old('mail_username', $settings['mail_username']) }}" required
                           placeholder="যেমন: yourname@gmail.com"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-bold text-slate-800 transition-all font-mono">
                    <p class="text-[11px] text-slate-400 font-medium">যে জিমেইল একাউন্ট থেকে গ্রাহককে ওটিপি বা ইমেইল পাঠানো হবে।</p>
                </div>

                <!-- SMTP Key / App Password -->
                <div class="space-y-2 md:col-span-1">
                    <div class="flex items-center justify-between">
                        <label for="mail_password" class="block text-xs font-black text-slate-800 uppercase tracking-wider">
                            Gmail App Password / SMTP Key <span class="text-pink-600">*</span>
                        </label>
                        <button type="button" @click="showPassword = !showPassword" 
                                class="text-xs text-pink-600 hover:text-pink-700 font-bold flex items-center gap-1">
                            <span x-text="showPassword ? 'পাসওয়ার্ড লুকান' : 'পাসওয়ার্ড দেখুন'"></span>
                        </button>
                    </div>
                    <input :type="showPassword ? 'text' : 'password'" 
                           name="mail_password" id="mail_password" 
                           value="{{ old('mail_password', $settings['mail_password']) }}" required
                           placeholder="১৬ অক্ষরের অ্যাপ পাসওয়ার্ড দিন"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-mono font-bold text-slate-800 transition-all">
                    <p class="text-[11px] text-slate-400 font-medium">গুগলের ১৬ অক্ষরের অ্যাপ পাসওয়ার্ড (স্পেস ছাড়া বা সহ দেওয়া যাবে)।</p>
                </div>

                <!-- Sender Email (From Address) -->
                <div class="space-y-2 md:col-span-1">
                    <label for="mail_from_address" class="block text-xs font-black text-slate-800 uppercase tracking-wider">
                        প্রেরক ইমেইল এড্রেস (Sender Email) <span class="text-pink-600">*</span>
                    </label>
                    <input type="email" name="mail_from_address" id="mail_from_address" 
                           x-model="mailFromAddress"
                           value="{{ old('mail_from_address', $settings['mail_from_address']) }}" required
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-bold text-slate-800 transition-all font-mono">
                    <p class="text-[11px] text-slate-400 font-medium">গ্রাহক যে ইমেইল থেকে বার্তা প্রাপ্ত হবে (সাধারণত জিমেইল আইডিটিই দিতে হয়)।</p>
                </div>

                <!-- Sender Name (From Name) -->
                <div class="space-y-2 md:col-span-1">
                    <label for="mail_from_name" class="block text-xs font-black text-slate-800 uppercase tracking-wider">
                        প্রেরকের প্রদর্শিত নাম (Sender Name) <span class="text-pink-600">*</span>
                    </label>
                    <input type="text" name="mail_from_name" id="mail_from_name" 
                           x-model="mailFromName"
                           value="{{ old('mail_from_name', $settings['mail_from_name']) }}" required
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-bold text-slate-800 transition-all">
                    <p class="text-[11px] text-slate-400 font-medium">ইনবক্সে প্রেরকের নাম হিসেবে যা প্রদর্শিত হবে (ডিফল্ট: Morning-IT)।</p>
                </div>

                <!-- SMTP Server / Host -->
                <div class="space-y-2">
                    <label for="mail_host" class="block text-xs font-black text-slate-800 uppercase tracking-wider">
                        SMTP Server / Host <span class="text-pink-600">*</span>
                    </label>
                    <input type="text" name="mail_host" id="mail_host" 
                           x-model="mailHost"
                           value="{{ old('mail_host', $settings['mail_host']) }}" required
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-mono font-bold text-slate-800 transition-all">
                    <p class="text-[11px] text-slate-400 font-medium">Gmail এর জন্য <code class="font-bold">smtp.gmail.com</code> | Brevo এর জন্য <code class="font-bold">smtp-relay.brevo.com</code></p>
                </div>

                <!-- SMTP Port -->
                <div class="space-y-2">
                    <label for="mail_port" class="block text-xs font-black text-slate-800 uppercase tracking-wider">
                        SMTP Port <span class="text-pink-600">*</span>
                    </label>
                    <input type="number" name="mail_port" id="mail_port" 
                           x-model="mailPort"
                           value="{{ old('mail_port', $settings['mail_port']) }}" required
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-bold text-slate-800 transition-all">
                    <p class="text-[11px] text-slate-400 font-medium">TLS এর জন্য <strong>587</strong> | SSL এর জন্য <strong>465</strong></p>
                </div>

                <!-- Encryption -->
                <div class="space-y-2">
                    <label for="mail_encryption" class="block text-xs font-black text-slate-800 uppercase tracking-wider">
                        Encryption Type <span class="text-pink-600">*</span>
                    </label>
                    <select name="mail_encryption" id="mail_encryption" required x-model="mailEncryption"
                            class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-semibold bg-white transition-all">
                        <option value="tls" {{ ($settings['mail_encryption'] ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS (Port 587 - রেকমেন্ডেড)</option>
                        <option value="ssl" {{ ($settings['mail_encryption'] ?? '') === 'ssl' ? 'selected' : '' }}>SSL (Port 465)</option>
                        <option value="none" {{ ($settings['mail_encryption'] ?? '') === 'none' ? 'selected' : '' }}>None (No Encryption)</option>
                    </select>
                </div>

                <!-- OTP Expiration Seconds -->
                <div class="space-y-2">
                    <label for="otp_expiry_seconds" class="block text-xs font-black text-slate-800 uppercase tracking-wider">
                        ⏱️ OTP মেয়াদ সময়সীমা (OTP Expiry Duration)
                    </label>
                    <div class="relative">
                        <input type="number" min="30" max="300" name="otp_expiry_seconds" id="otp_expiry_seconds"
                               x-model="otpExpirySeconds"
                               value="{{ old('otp_expiry_seconds', $settings['otp_expiry_seconds'] ?? 60) }}" required
                               class="w-full px-4 py-3 pr-12 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-bold text-slate-800 transition-all">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-black text-pink-500">সেকেন্ড</span>
                    </div>
                    <p class="text-[11px] text-slate-400 font-medium">নিরাপত্তার স্বার্থে ওটিপি কত সেকেন্ড সক্রিয় থাকবে (ডিফল্ট: ৬০ সেকেন্ড বা ১ মিনিট)।</p>
                </div>

                <!-- Hidden Advanced Fields -->
                <input type="hidden" name="mail_mailer" id="mail_mailer" value="{{ $settings['mail_mailer'] ?? 'smtp' }}">
                <input type="hidden" name="mail_provider" id="mail_provider" value="{{ $settings['mail_provider'] ?? 'smtp' }}">
                <input type="hidden" name="brevo_api_key" id="brevo_api_key" value="{{ $settings['brevo_api_key'] ?? '' }}">

            </div>
        </div>

        <!-- TAB 2: Email Template Customizer -->
        <div x-show="activeTab === 'template'" class="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-sm space-y-8 animate-fade-in">
            <div class="border-b border-slate-100 pb-4">
                <h3 class="font-heading font-black text-xl text-slate-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span>পাসওয়ার্ড রিসেট OTP ইমেইল টেমপ্লেট কাস্টমাইজার</span>
                </h3>
                <p class="text-xs text-slate-500 mt-1">পাসওয়ার্ড রিসেট করতে চাওয়া ইউজারের ইনবক্সে যে এইচটিএমএল ইমেইলটি যায়, তার প্রতিটি লেখার অংশ আপনি এখান থেকে পরিবর্তন করতে পারবেন।</p>
            </div>

            <!-- Dynamic Placeholders Helper Badge -->
            <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-200 text-xs text-indigo-900 space-y-2">
                <div class="font-extrabold flex items-center gap-2 text-indigo-950">
                    <svg class="w-4 h-4 text-indigo-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                    <span>ব্যবহারযোগ্য ডাইনামিক শর্টকোড (Dynamic Shortcodes):</span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-1 rounded-lg bg-white border border-indigo-200 font-mono font-bold text-[11px] text-pink-600">{otp}</span> <span class="text-slate-600">= ৬-সংখ্যার ওটিপি কোড</span>
                    <span class="px-2.5 py-1 rounded-lg bg-white border border-indigo-200 font-mono font-bold text-[11px] text-pink-600">{app_name}</span> <span class="text-slate-600">= প্রতিষ্ঠানের নাম (Morning-IT)</span>
                    <span class="px-2.5 py-1 rounded-lg bg-white border border-indigo-200 font-mono font-bold text-[11px] text-pink-600">{name}</span> <span class="text-slate-600">= ইউজারের নাম</span>
                    <span class="px-2.5 py-1 rounded-lg bg-white border border-indigo-200 font-mono font-bold text-[11px] text-pink-600">{expire_seconds}</span> <span class="text-slate-600">= মেয়াদ সময় (যেমন: ৬০)</span>
                </div>
            </div>

            <div class="space-y-6">
                <!-- Template Subject -->
                <div class="space-y-2">
                    <label for="otp_email_subject" class="block text-xs font-black text-slate-800 uppercase tracking-wider">
                        ইমেইল সাবজেক্ট (Email Subject Line) <span class="text-pink-600">*</span>
                    </label>
                    <input type="text" name="otp_email_subject" id="otp_email_subject" 
                           x-model="tplSubject"
                           value="{{ old('otp_email_subject', $settings['otp_email_subject']) }}" required
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-bold text-slate-800 transition-all">
                    <p class="text-[11px] text-slate-400 font-medium">ইনবক্সে নোটিফিকেশন টাইটেল হিসেবে এটি প্রদর্শিত হবে।</p>
                </div>

                <!-- Template Header Badge -->
                <div class="space-y-2">
                    <label for="otp_email_heading" class="block text-xs font-black text-slate-800 uppercase tracking-wider">
                        শীর্ষ হেডার সাবটাইটেল ব্যাজ (Header Badge Title)
                    </label>
                    <input type="text" name="otp_email_heading" id="otp_email_heading" 
                           x-model="tplHeading"
                           value="{{ old('otp_email_heading', $settings['otp_email_heading']) }}" required
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-bold text-slate-800 transition-all">
                    <p class="text-[11px] text-slate-400 font-medium">লোগোর নিচে ছোট পিঙ্ক সাব-হেডিং (যেমন: INSTITUTIONAL SECURITY & VERIFICATION)।</p>
                </div>

                <!-- Template Greeting Body Text -->
                <div class="space-y-2">
                    <label for="otp_email_greeting" class="block text-xs font-black text-slate-800 uppercase tracking-wider">
                        অভিবাদন ও মূল মেসেজ (Greeting & Message Body)
                    </label>
                    <textarea name="otp_email_greeting" id="otp_email_greeting" rows="3"
                              x-model="tplGreeting"
                              class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-medium text-slate-800 transition-all">{{ old('otp_email_greeting', $settings['otp_email_greeting']) }}</textarea>
                    <p class="text-[11px] text-slate-400 font-medium">OTP বক্সের উপরের প্যারাগ্রাফ। এখানে HTML ট্যাগ যেমন &lt;strong&gt; সাপোর্ট করে।</p>
                </div>

                <!-- Template Security Guidelines Notice -->
                <div class="space-y-2">
                    <label for="otp_email_security_notice" class="block text-xs font-black text-slate-800 uppercase tracking-wider">
                        নিরাপত্তা সতর্কতা নির্দেশিকা (Security Guidelines Notice)
                    </label>
                    <textarea name="otp_email_security_notice" id="otp_email_security_notice" rows="3"
                              x-model="tplSecurity"
                              class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-medium text-slate-800 transition-all">{{ old('otp_email_security_notice', $settings['otp_email_security_notice']) }}</textarea>
                    <p class="text-[11px] text-slate-400 font-medium">নিরাপত্তা বুলেট পয়েন্ট। প্রতিটি নতুন লাইন ইমেইলে আলাদা লাইন হিসেবে শো করবে।</p>
                </div>

                <!-- Template Footer Contact Info -->
                <div class="space-y-2">
                    <label for="otp_email_footer_contact" class="block text-xs font-black text-slate-800 uppercase tracking-wider">
                        ফুটার হেল্পলাইন ও অফিস ঠিকানা (Footer Helpline & Address)
                    </label>
                    <input type="text" name="otp_email_footer_contact" id="otp_email_footer_contact" 
                           x-model="tplFooter"
                           value="{{ old('otp_email_footer_contact', $settings['otp_email_footer_contact']) }}" required
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-bold text-slate-800 transition-all">
                    <p class="text-[11px] text-slate-400 font-medium">ইমেইলের নিচে কপিরাইট লাইনের সাথে প্রদর্শিত ঠিকানা ও হটলাইন।</p>
                </div>
            </div>
        </div>

        <!-- TAB 3: Interactive Live Preview Card -->
        <div x-show="activeTab === 'preview'" class="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-sm space-y-6 animate-fade-in">
            <div class="border-b border-slate-100 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="font-heading font-black text-xl text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>লাইভ ইমেইল প্রিভিউ (Real-Time Visual Email Preview)</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">আপনি টেমপ্লেটে যা লিখছেন, গ্রাহক তার ইনবক্সে ঠিক যেভাবে দেখতে পাবে তা নিচে তাৎক্ষণিকভাবে প্রদর্শিত হচ্ছে:</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 font-bold text-xs">রিয়েল-টাইম সিমুলেশন</span>
                </div>
            </div>

            <!-- Visual Simulated Email Card in Dark Shell -->
            <div class="p-6 sm:p-10 rounded-3xl bg-[#0A1128] flex justify-center shadow-inner">
                <div class="w-full max-w-[540px] bg-white rounded-3xl overflow-hidden shadow-2xl border border-slate-200">
                    
                    <!-- Email Header -->
                    <div class="bg-gradient-to-r from-slate-950 via-indigo-950 to-slate-950 p-8 text-center border-b-4 border-[#E11D74]">
                        <div class="inline-block px-5 py-2 bg-white/10 rounded-full border border-white/20 mb-2">
                            <span class="text-xl font-black text-white tracking-wider" x-text="mailFromName || 'Morning-IT'"></span>
                        </div>
                        <p class="text-[11px] font-extrabold uppercase tracking-widest text-pink-400 m-0" x-text="tplHeading"></p>
                    </div>

                    <!-- Email Body -->
                    <div class="p-7 sm:p-8 space-y-5 text-slate-800">
                        <h3 class="text-lg font-black text-slate-950 m-0">প্রিয় শিক্ষার্থী,</h3>
                        
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0" x-html="tplGreeting.replace('{app_name}', mailFromName)"></p>

                        <!-- Big OTP Box -->
                        <div class="bg-gradient-to-r from-pink-50 to-rose-50 border-2 border-dashed border-[#E11D74] rounded-2xl p-5 text-center my-4">
                            <span class="block text-[10px] font-extrabold text-pink-700 uppercase tracking-wider mb-1">আপনার ওয়ান-টাইম ওটিপি কোড (OTP Code)</span>
                            <div class="text-4xl font-black tracking-[10px] text-[#E11D74] font-mono py-1">482910</div>
                        </div>

                        <!-- 1-Minute Expiry Alert -->
                        <div class="bg-rose-50 border border-rose-200 rounded-xl p-3 text-xs text-rose-900 font-bold flex items-start gap-2.5">
                            <span class="text-base">⏰</span>
                            <div>মেয়াদের সতর্কতা: এই ওটিপি কোডটি শুধুমাত্র আগামী <u x-text="otpExpirySeconds + ' সেকেন্ড'"></u> পর্যন্ত সক্রিয় থাকবে। ১ মিনিট অতিবাহিত হলে সার্ভারে কোডটি অচল হয়ে যাবে।</div>
                        </div>

                        <!-- Security Guidelines -->
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-xs text-slate-600 space-y-1">
                            <strong class="text-slate-800 block text-xs">🛡️ নিরাপত্তা সতর্কতা:</strong>
                            <div class="leading-relaxed whitespace-pre-line" x-text="tplSecurity.replace('{app_name}', mailFromName)"></div>
                        </div>

                        <!-- Footer -->
                        <div class="border-t border-slate-100 pt-4 text-center text-[11px] text-slate-400 space-y-1">
                            <p class="m-0" x-text="tplFooter"></p>
                            <p class="text-[10px] text-slate-400 m-0">&copy; {{ date('Y') }} <span x-text="mailFromName"></span>. All rights reserved.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Sticky Save Button Bar -->
        <div class="sticky bottom-6 z-20 bg-white/95 backdrop-blur-md p-5 rounded-3xl border border-slate-200/90 shadow-xl flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3 text-xs text-slate-600 font-medium">
                <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
                <span>সেটিংস পরিবর্তন করার পর নিচের বাটনে ক্লিক করুন। সাথে সাথে সার্ভারে কার্যকর হবে।</span>
            </div>

            <div class="flex items-center gap-3 w-full sm:w-auto">
                <button type="submit" 
                        class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-[#E11D74] hover:bg-[#c2185b] text-white font-extrabold text-sm shadow-lg shadow-pink-500/25 hover:shadow-pink-500/40 transition-all flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>সকল ক্রেডেনশিয়াল ও টেমপ্লেট সেভ করুন</span>
                </button>
            </div>
        </div>
    </form>

    <!-- Real-time Live Test Email & OTP Box -->
    <div class="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-sm space-y-6">
        <div>
            <h3 class="font-heading font-black text-xl text-slate-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span>রিয়েল-টাইম ইমেইল ও ওটিপি টেস্ট (Send Live Test)</span>
            </h3>
            <p class="text-xs text-slate-500 mt-1">আপনার প্রদত্ত কনফিগারেশন ও টেমপ্লেট দিয়ে সরাসরি আপনার নিজস্ব ইনবক্সে একটি সাধারণ টেস্ট বা আসল OTP ইমেইল পাঠিয়ে যাচাই করুন।</p>
        </div>

        <div class="space-y-4">
            <div class="w-full">
                <label class="block text-xs font-black text-slate-800 uppercase tracking-wider mb-1.5">টেস্ট ইমেইল প্রাপক (Receiver Email Address)</label>
                <input type="email" x-model="testEmail" placeholder="আপনার নিজের ইমেইল এড্রেস লিখুন (যেমন: yourpersonal@gmail.com)..."
                       class="w-full px-4 py-3.5 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-bold text-slate-800 transition-all font-mono">
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-3">
                <!-- Standard SMTP Test Button -->
                <button type="button" @click="sendTestEmail()" :disabled="testing || testingOtp"
                        class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-slate-900 hover:bg-slate-800 disabled:bg-slate-400 text-white font-extrabold text-xs transition-all flex items-center justify-center gap-2 shadow-md">
                    <span x-show="!testing" class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>সাধারণ টেস্ট ইমেইল পাঠান</span>
                    </span>
                    <span x-show="testing" class="flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin text-pink-400" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span>পাঠানো হচ্ছে...</span>
                    </span>
                </button>

                <!-- OTP Template Live Test Button -->
                <button type="button" @click="sendTestOtpEmail()" :disabled="testing || testingOtp"
                        class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-[#E11D74] hover:bg-[#c2185b] disabled:bg-slate-400 text-white font-extrabold text-xs transition-all flex items-center justify-center gap-2 shadow-md shadow-pink-500/20">
                    <span x-show="!testingOtp" class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-pink-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>🔐 টেস্ট OTP ইমেইল পাঠান (Live Template)</span>
                    </span>
                    <span x-show="testingOtp" class="flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span>ওটিপি তৈরি ও পাঠানো হচ্ছে...</span>
                    </span>
                </button>
            </div>
        </div>

        <!-- Real-time Test Output -->
        <template x-if="testStatus === 'success'">
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-xs font-bold flex items-start gap-3 animate-fade-in">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <div>
                    <p class="font-extrabold text-sm text-emerald-950">অভিনন্দন! সফলভাবে ইমেইল প্রেরণ সম্পন্ন হয়েছে।</p>
                    <p class="mt-0.5 text-emerald-800" x-text="testMessage"></p>
                </div>
            </div>
        </template>

        <template x-if="testStatus === 'error'">
            <div class="p-4 rounded-2xl bg-red-50 border border-red-300 text-red-900 text-xs font-bold flex items-start gap-3 animate-fade-in">
                <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                <div>
                    <p class="font-extrabold text-sm text-red-950">সংযোগ স্থাপন বা প্রেরণে ত্রুটি!</p>
                    <p class="mt-0.5 text-red-800" x-text="testMessage"></p>
                </div>
            </div>
        </template>
    </div>

    <!-- Security & Institutional Notes -->
    <div class="bg-slate-50 rounded-3xl p-6 sm:p-8 border border-slate-200 text-xs text-slate-600 space-y-3">
        <h4 class="font-bold text-slate-800 text-sm flex items-center gap-2">
            <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
            <span>পাসওয়ার্ড রিসেট ও ওটিপি নিরাপত্তা নীতি:</span>
        </h4>
        <ul class="list-disc list-inside space-y-1.5 leading-relaxed text-slate-500 font-medium">
            <li><strong>১ মিনিট মেয়াদ:</strong> পাসওয়ার্ড রিসেটের প্রতিটি ওটিপি কোড সার্ভারে সর্বোচ্চ ৬০ সেকেন্ড পর্যন্ত কার্যকর থাকে। ১ মিনিট পার হলে কোডটি অচল হয়ে যায়।</li>
            <li><strong>ব্রুট-ফোর্স প্রোটেকশন:</strong> কোনো ইউজার পরপর ৩ বার ভুল ওটিপি দিলে কোডটি তাৎক্ষণিকভাবে সার্ভার থেকে ডিলিট হয়ে যায় এবং নতুন ওটিপি চাওয়া বাধ্যতামূলক করা হয়।</li>
            <li><strong>স্প্যাম নিয়ন্ত্রণ ও রেট লিমিটিং:</strong> প্রতি ৬০ সেকেন্ডে সর্বোচ্চ একবার নতুন ওটিপি পাঠানোর সুযোগ দেওয়া হয়।</li>
            <li><strong>একক ব্যবহারযোগ্য টোকেন (Single-use Token):</strong> ওটিপি ভেরিফিকেশনের পর একটি ইউনিক ৬০-ক্যারেক্টার টোকেন ইস্যু হয় যা পাসওয়ার্ড পরিবর্তনের সাথে সাথে সার্ভার থেকে চিরতরে মুছে যায়।</li>
        </ul>
    </div>

</div>
@endsection
