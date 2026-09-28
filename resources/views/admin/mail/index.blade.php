@extends('layouts.admin')

@section('title', 'SMTP & Email Configuration — Morning-IT Admin')

@section('content')
<div class="space-y-8 max-w-5xl mx-auto" x-data="{
    showPassword: false,
    testEmail: '',
    testStatus: null,
    testMessage: '',
    testing: false,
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
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">SMTP ও ইমেইল সার্ভিস (Email Gateway)</h1>
            <p class="text-xs sm:text-sm text-slate-500">ভর্তি নোটিফিকেশন, পাসওয়ার্ড রিসেট ও শিক্ষার্থীদের ইমেইল প্রেরণের জন্য Brevo বা কাস্টম SMTP কনফিগার করুন।</p>
        </div>

        <div class="flex items-center gap-3">
            @if(!empty($settings['mail_host']) && !empty($settings['mail_username']))
                <span class="px-4 py-2 rounded-2xl bg-emerald-50 text-emerald-700 font-extrabold text-xs border border-emerald-200 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>SMTP সংযুক্ত আছে (Active)</span>
                </span>
            @else
                <span class="px-4 py-2 rounded-2xl bg-amber-50 text-amber-800 font-extrabold text-xs border border-amber-200 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <span>সেটিংস বাকি (Config Required)</span>
                </span>
            @endif
        </div>
    </div>

    <!-- Active Provider Banner -->
    <div class="p-6 rounded-3xl bg-gradient-to-r from-slate-950 via-slate-900 to-indigo-950 text-white shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-4 border border-slate-800">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-pink-500/20 text-pink-400 border border-pink-500/30 flex items-center justify-center font-black shrink-0">
                <svg class="w-6 h-6 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <h4 class="font-heading font-bold text-base text-white">Brevo (Sendinblue) Cloud SMTP Relay</h4>
                <p class="text-xs text-slate-300">উচ্চ ডেলিভারিবিলিটি এবং স্প্যাম-মুক্ত ইমেইল পাঠানোর জন্য প্রফেশনাল Brevo ক্লাউড কানেক্টেড।</p>
            </div>
        </div>

        <div class="flex items-center gap-2 text-xs font-bold">
            <span class="px-3 py-1.5 rounded-xl bg-pink-600/30 border border-pink-500/40 text-pink-200">Host: {{ $settings['mail_host'] }}</span>
            <span class="px-3 py-1.5 rounded-xl bg-emerald-600/30 border border-emerald-500/40 text-emerald-200">Port: {{ $settings['mail_port'] }} ({{ strtoupper($settings['mail_encryption']) }})</span>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-xs font-extrabold flex items-center gap-2">
        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="p-4 rounded-2xl bg-red-50 border-2 border-red-300 text-red-900 text-xs font-extrabold flex items-center gap-2">
        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    <!-- Main SMTP Configuration Form -->
    <div class="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-sm space-y-8">
        <div>
            <h3 class="font-heading font-black text-xl text-slate-900">SMTP সার্ভার বিস্তারিত তথ্য</h3>
            <p class="text-xs text-slate-500 mt-1">ভবিষ্যতে যেকোনো সময় আপনি এই ফর্ম থেকে আপনার Brevo বা অন্য যেকোনো মেইল সার্ভার পরিবর্তন করতে পারবেন।</p>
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
                        <option value="log" {{ ($settings['mail_mailer'] ?? '') === 'log' ? 'selected' : '' }}>Log (কেবলমাত্র টেস্টিং লগ ফাইলে)</option>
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
                    <p class="text-[11px] text-slate-400 font-medium">Brevo এর জন্য সাধারণত <strong>587</strong> বা <strong>465</strong> ব্যবহার করা হয়।</p>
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

                <!-- Sender Email (From Address) -->
                <div class="space-y-2">
                    <label for="mail_from_address" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">
                        Sender Email (From Address) <span class="text-pink-600">*</span>
                    </label>
                    <input type="email" name="mail_from_address" id="mail_from_address" 
                           value="{{ old('mail_from_address', $settings['mail_from_address']) }}" required
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-bold text-slate-800 transition-all">
                    <p class="text-[11px] text-slate-400 font-medium">যে ইমেইল এড্রেস থেকে প্রেরক হিসেবে ইমেইল যাবে (Brevo তে ভেরিফাইড ইমেইল)।</p>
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
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                <button type="submit" 
                        class="px-8 py-3.5 rounded-2xl bg-[#E11D74] hover:bg-[#c2185b] text-white font-extrabold text-sm shadow-lg shadow-pink-500/25 hover:shadow-pink-500/40 transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>SMTP সেটিংস সেভ করুন</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Live Test Email Box -->
    <div class="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-sm space-y-6">
        <div>
            <h3 class="font-heading font-black text-xl text-slate-900">ইমেইল কানেকশন টেস্ট করুন (Send Test Email)</h3>
            <p class="text-xs text-slate-500 mt-1">আপনার প্রদত্ত Brevo SMTP কনফিগারেশন দিয়ে এখনই একটি টেস্ট ইমেইল পাঠিয়ে যাচাই করুন।</p>
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-4">
            <div class="w-full sm:flex-1">
                <input type="email" x-model="testEmail" 
                       class="w-full px-4 py-3.5 rounded-2xl border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-sm font-medium transition-all">
            </div>

            <button type="button" @click="sendTestEmail()" :disabled="testing"
                    class="w-full sm:w-auto px-7 py-3.5 rounded-2xl bg-slate-900 hover:bg-slate-800 disabled:bg-slate-400 text-white font-extrabold text-sm transition-all flex items-center justify-center gap-2 shrink-0 shadow-md">
                <span x-show="!testing" class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    <span>টেস্ট ইমেইল পাঠান</span>
                </span>
                <span x-show="testing" class="flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin text-pink-400" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span>পাঠানো হচ্ছে...</span>
                </span>
            </button>
        </div>

        <!-- Real-time Test Output -->
        <template x-if="testStatus === 'success'">
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-xs font-bold flex items-start gap-3 animate-fade-in">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <div>
                    <p class="font-extrabold text-sm text-emerald-950">অভিনন্দন! Brevo SMTP সম্পূর্ণ কাজ করছে।</p>
                    <p class="mt-0.5 text-emerald-800" x-text="testMessage"></p>
                </div>
            </div>
        </template>

        <template x-if="testStatus === 'error'">
            <div class="p-4 rounded-2xl bg-red-50 border border-red-300 text-red-900 text-xs font-bold flex items-start gap-3 animate-fade-in">
                <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                <div>
                    <p class="font-extrabold text-sm text-red-950">সংযোগ স্থাপন করা যায়নি!</p>
                    <p class="mt-0.5 text-red-800" x-text="testMessage"></p>
                </div>
            </div>
        </template>
    </div>

    <!-- Helpful Notes Card -->
    <div class="bg-slate-50 rounded-3xl p-6 sm:p-8 border border-slate-200 text-xs text-slate-600 space-y-3">
        <h4 class="font-bold text-slate-800 text-sm flex items-center gap-2">
            <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
            <span>প্রয়োজনীয় তথ্য ও ব্যবহার নির্দেশিকা:</span>
        </h4>
        <ul class="list-disc list-inside space-y-1.5 leading-relaxed text-slate-500 font-medium">
            <li><strong>অ্যাডমিন প্যানেল কন্ট্রোল:</strong> কোড বা ফাইল পরিবর্তন ছাড়াই আপনি যেকোনো সময় এখান থেকে নতুন মেইল ক্রেডেনশিয়াল আপডেট করতে পারবেন। ডাটাবেজে তাৎক্ষণিকভাবে সেভ হয়ে সব সার্ভিসে কার্যকর হবে।</li>
            <li><strong>Brevo Sender Email:</strong> Brevo অ্যাকাউন্ট তৈরির সময় যে ইমেইল দিয়ে একাউন্ট ভেরিফাই করেছেন, <em>Sender Email (From Address)</em> ফিল্ডে সেটি ব্যবহার করলে স্প্যামে না গিয়ে ইনবক্সে ইমেইল যাবে।</li>
            <li><strong>পাসওয়ার্ড নিরাপত্তা:</strong> SMTP Key সম্পূর্ণ নিরাপদে সংরক্ষিত থাকে।</li>
        </ul>
    </div>

</div>
@endsection
