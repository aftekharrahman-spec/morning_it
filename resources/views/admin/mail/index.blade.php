@extends('layouts.admin')

@section('title', 'SMTP & Brevo Email Configuration — Morning-IT Admin')

@section('content')
<div class="space-y-8 max-w-5xl mx-auto" x-data="{
    showPassword: false,
    showApiKey: false,
    testEmail: '',
    testStatus: null,
    testMessage: '',
    testing: false,
    testingOtp: false,

    async sendTestEmail() {
        if (!this.testEmail) {
            alert('দয়া করে টেস্ট ইমেইল পাঠানোর ঠিকানাটি লিখুন।');
            return;
        }
        this.testing = true;
        this.testStatus = null;
        this.testMessage = '';
        
        const host = document.getElementById('mail_host').value;
        const port = document.getElementById('mail_port').value;
        const username = document.getElementById('mail_username').value;
        const password = document.getElementById('mail_password').value;
        const encryption = document.getElementById('mail_encryption').value;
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

    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider">
                <span>Admin</span>
                <span>/</span>
                <span class="text-pink-600">Settings</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">SMTP ও Brevo ইমেইল গেটওয়ে</h1>
            <p class="text-xs sm:text-sm text-slate-500">পাসওয়ার্ড রিসেট OTP (১ মিনিট মেয়াদ), অ্যাডমিশন নোটিফিকেশন ও মেসেজিং পরিচালনার জন্য Brevo বা কাস্টম SMTP ম্যানেজ করুন।</p>
        </div>

        <div class="flex items-center gap-3">
            @if(!empty($settings['mail_host']) && !empty($settings['mail_username']))
                <span class="px-4 py-2 rounded-2xl bg-emerald-50 text-emerald-700 font-extrabold text-xs border border-emerald-200 flex items-center gap-2 shadow-sm">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Brevo SMTP Active</span>
                </span>
            @else
                <span class="px-4 py-2 rounded-2xl bg-amber-50 text-amber-800 font-extrabold text-xs border border-amber-200 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <span>কনফিগারেশন বাকি</span>
                </span>
            @endif
        </div>
    </div>

    <!-- Active Provider Status Card -->
    <div class="p-6 rounded-3xl bg-gradient-to-r from-slate-950 via-slate-900 to-indigo-950 text-white shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-4 border border-slate-800">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-pink-500/20 text-pink-400 border border-pink-500/30 flex items-center justify-center font-black shrink-0">
                <svg class="w-6 h-6 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <h4 class="font-heading font-bold text-base text-white flex items-center gap-2">
                    <span>Brevo Cloud Mail Relay</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-pink-500/20 border border-pink-500/40 text-[10px] text-pink-300 font-bold uppercase">Enterprise OTP</span>
                </h4>
                <p class="text-xs text-slate-300">ভেরিফাইড ডেলিভারি, ৬০-সেকেন্ড রিয়েল-টাইম ওটিপি জেনারেশন এবং প্রিমিয়াম রেসপন্সিভ ইমেইল টেমপ্লেট সক্রিয়।</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
            <span class="px-3 py-1.5 rounded-xl bg-pink-600/30 border border-pink-500/40 text-pink-200">Host: {{ $settings['mail_host'] }}</span>
            <span class="px-3 py-1.5 rounded-xl bg-emerald-600/30 border border-emerald-500/40 text-emerald-200">Port: {{ $settings['mail_port'] }} ({{ strtoupper($settings['mail_encryption']) }})</span>
            <span class="px-3 py-1.5 rounded-xl bg-indigo-600/30 border border-indigo-500/40 text-indigo-200">OTP: {{ $settings['otp_expiry_seconds'] ?? 60 }}s Validity</span>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-xs font-extrabold flex items-center gap-2 animate-fade-in">
        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="p-4 rounded-2xl bg-red-50 border-2 border-red-300 text-red-900 text-xs font-extrabold flex items-center gap-2 animate-fade-in">
        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    <!-- Main Settings Form -->
    <div class="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-sm space-y-8">
        <div>
            <h3 class="font-heading font-black text-xl text-slate-900">মেইল সার্ভার ও ওটিপি সেটিংস (Settings Management)</h3>
            <p class="text-xs text-slate-500 mt-1">যেকোনো সময় অ্যাডমিন প্যানেলের এই ফর্ম থেকে আপনার Brevo বা অন্য যেকোনো কাস্টম মেইল সার্ভারের ক্রেডেনশিয়াল আপডেট করুন।</p>
        </div>

        <form action="{{ route('admin.mail.update') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Mail Driver / Mailer -->
                <div class="space-y-2">
                    <label for="mail_mailer" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">
                        Mail Driver / Mailer <span class="text-pink-600">*</span>
                    </label>
                    <select name="mail_mailer" id="mail_mailer" required
                            class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-semibold bg-white transition-all">
                        <option value="smtp" {{ ($settings['mail_mailer'] ?? 'smtp') === 'smtp' ? 'selected' : '' }}>SMTP (রেকমেন্ডেড — Brevo / Gmail / Custom)</option>
                        <option value="sendmail" {{ ($settings['mail_mailer'] ?? '') === 'sendmail' ? 'selected' : '' }}>Sendmail (Server Default)</option>
                        <option value="log" {{ ($settings['mail_mailer'] ?? '') === 'log' ? 'selected' : '' }}>Log (কেবলমাত্র লগে টেস্ট করার জন্য)</option>
                    </select>
                </div>

                <!-- Provider Mode -->
                <div class="space-y-2">
                    <label for="mail_provider" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">
                        Delivery Method / Provider
                    </label>
                    <select name="mail_provider" id="mail_provider"
                            class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-semibold bg-white transition-all">
                        <option value="smtp" {{ ($settings['mail_provider'] ?? 'smtp') === 'smtp' ? 'selected' : '' }}>Brevo SMTP Relay (Standard TLS Port 587)</option>
                        <option value="brevo_api" {{ ($settings['mail_provider'] ?? '') === 'brevo_api' ? 'selected' : '' }}>Brevo REST API v3 (Direct HTTPS)</option>
                        <option value="auto" {{ ($settings['mail_provider'] ?? '') === 'auto' ? 'selected' : '' }}>Auto Smart (REST API With SMTP Fallback)</option>
                    </select>
                </div>

                <!-- SMTP Server / Host -->
                <div class="space-y-2">
                    <label for="mail_host" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">
                        SMTP Server / Host <span class="text-pink-600">*</span>
                    </label>
                    <input type="text" name="mail_host" id="mail_host" 
                           value="{{ old('mail_host', $settings['mail_host']) }}" required
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-bold text-slate-800 transition-all">
                </div>

                <!-- SMTP Port -->
                <div class="space-y-2">
                    <label for="mail_port" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">
                        SMTP Port <span class="text-pink-600">*</span>
                    </label>
                    <input type="number" name="mail_port" id="mail_port" 
                           value="{{ old('mail_port', $settings['mail_port']) }}" required
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-bold text-slate-800 transition-all">
                    <p class="text-[11px] text-slate-400 font-medium">Brevo এর জন্য <strong>587</strong> (TLS) অথবা <strong>465</strong> (SSL) ব্যবহার করুন।</p>
                </div>

                <!-- Encryption -->
                <div class="space-y-2">
                    <label for="mail_encryption" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">
                        Encryption Type <span class="text-pink-600">*</span>
                    </label>
                    <select name="mail_encryption" id="mail_encryption" required
                            class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-semibold bg-white transition-all">
                        <option value="tls" {{ ($settings['mail_encryption'] ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS (Port 587 - Recommended)</option>
                        <option value="ssl" {{ ($settings['mail_encryption'] ?? '') === 'ssl' ? 'selected' : '' }}>SSL (Port 465)</option>
                        <option value="none" {{ ($settings['mail_encryption'] ?? '') === 'none' ? 'selected' : '' }}>None (No Encryption)</option>
                    </select>
                </div>

                <!-- SMTP Login / Username -->
                <div class="space-y-2">
                    <label for="mail_username" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">
                        SMTP Login / Username <span class="text-pink-600">*</span>
                    </label>
                    <input type="text" name="mail_username" id="mail_username" 
                           value="{{ old('mail_username', $settings['mail_username']) }}" required
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-bold text-slate-800 transition-all">
                </div>

                <!-- SMTP Key / Password -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label for="mail_password" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">
                            SMTP Key / Password <span class="text-pink-600">*</span>
                        </label>
                        <button type="button" @click="showPassword = !showPassword" 
                                class="text-xs text-pink-600 hover:text-pink-700 font-bold">
                            <span x-text="showPassword ? 'Hide Key' : 'Show Key'"></span>
                        </button>
                    </div>
                    <input :type="showPassword ? 'text' : 'password'" 
                           name="mail_password" id="mail_password" 
                           value="{{ old('mail_password', $settings['mail_password']) }}" required
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-mono font-bold text-slate-800 transition-all">
                </div>

                <!-- Brevo REST API Key (Optional) -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label for="brevo_api_key" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">
                            Brevo REST API Key (ঐচ্ছিক)
                        </label>
                        <button type="button" @click="showApiKey = !showApiKey" 
                                class="text-xs text-pink-600 hover:text-pink-700 font-bold">
                            <span x-text="showApiKey ? 'Hide API Key' : 'Show API Key'"></span>
                        </button>
                    </div>
                    <input :type="showApiKey ? 'text' : 'password'" 
                           name="brevo_api_key" id="brevo_api_key" 
                           value="{{ old('brevo_api_key', $settings['brevo_api_key']) }}"
                           placeholder="xkeysib-..."
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-mono font-medium text-slate-800 transition-all">
                    <p class="text-[11px] text-slate-400 font-medium">যদি Brevo v3 REST API ব্যবহার করতে চান, আপনার API Key এখানে দিন।</p>
                </div>

                <!-- Sender Email (From Address) -->
                <div class="space-y-2">
                    <label for="mail_from_address" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">
                        Sender Email (From Address) <span class="text-pink-600">*</span>
                    </label>
                    <input type="email" name="mail_from_address" id="mail_from_address" 
                           value="{{ old('mail_from_address', $settings['mail_from_address']) }}" required
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-bold text-slate-800 transition-all">
                    <p class="text-[11px] text-slate-400 font-medium">Brevo অ্যাকাউন্টে ভেরিফাইড প্রেরকের ইমেইল এড্রেস।</p>
                </div>

                <!-- Sender Name (From Name) -->
                <div class="space-y-2">
                    <label for="mail_from_name" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">
                        Sender Name (From Name) <span class="text-pink-600">*</span>
                    </label>
                    <input type="text" name="mail_from_name" id="mail_from_name" 
                           value="{{ old('mail_from_name', $settings['mail_from_name']) }}" required
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-bold text-slate-800 transition-all">
                </div>

                <!-- OTP Expiration Seconds -->
                <div class="space-y-2 md:col-span-2 bg-pink-50/50 p-5 rounded-2xl border border-pink-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <label for="otp_expiry_seconds" class="block text-xs font-black text-slate-800 uppercase tracking-wider">
                                ⏱️ OTP মেয়াদ সময়সীমা (OTP Expiry Duration)
                            </label>
                            <p class="text-xs text-slate-500 mt-0.5">নিরাপত্তার স্বার্থে সার্ভারে ওটিপি কত সেকেন্ড পর্যন্ত সক্রিয় থাকবে (ডিফল্ট: ৬০ সেকেন্ড বা ১ মিনিট)।</p>
                        </div>
                        <div class="w-32">
                            <div class="relative">
                                <input type="number" min="30" max="300" name="otp_expiry_seconds" id="otp_expiry_seconds"
                                       value="{{ old('otp_expiry_seconds', $settings['otp_expiry_seconds'] ?? 60) }}" required
                                       class="w-full px-3 py-2 pr-10 text-center font-black rounded-xl border border-pink-300 text-pink-700 text-sm focus:outline-none focus:ring-2 focus:ring-pink-500">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-pink-400">সে.</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                <button type="submit" 
                        class="px-8 py-3.5 rounded-2xl bg-[#E11D74] hover:bg-[#c2185b] text-white font-extrabold text-sm shadow-lg shadow-pink-500/25 hover:shadow-pink-500/40 transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>সকল সেটিংস সেভ করুন</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Live Test Email & OTP Box -->
    <div class="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-sm space-y-6">
        <div>
            <h3 class="font-heading font-black text-xl text-slate-900">রিয়েল-টাইম ইমেইল ও ওটিপি টেস্ট (Send Live Test)</h3>
            <p class="text-xs text-slate-500 mt-1">আপনার প্রদত্ত Brevo কনফিগারেশন দিয়ে সরাসরি আপনার নিজস্ব ইনবক্সে একটি সাধারণ টেস্ট বা আসল OTP ইমেইল পাঠিয়ে যাচাই করুন।</p>
        </div>

        <div class="space-y-4">
            <div class="w-full">
                <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">টেস্ট ইমেইল রিসিভার (Your Email)</label>
                <input type="email" x-model="testEmail" placeholder="আপনার নিজের ইমেইল এড্রেস লিখুন..."
                       class="w-full px-4 py-3.5 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-bold text-slate-800 transition-all">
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
