@extends('layouts.app')

@section('title', 'Verify OTP Code — Morning-IT')
@section('meta_description', 'আপনার Morning-IT একাউন্ট পাসওয়ার্ড রিসেট করার জন্য ৬-সংখ্যার ওটিপি কোডটি ১ মিনিটের মধ্যে যাচাই করুন।')

@section('content')
<section class="py-12 md:py-20 bg-slate-50/50 relative overflow-hidden" 
         x-data="otpVerifier({{ $remainingSeconds }}, '{{ $email }}', '{{ route('password.otp.resend') }}')">
    
    <!-- Subtle Background Glows -->
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-pink-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 relative">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            
            <!-- Left: Authentic Studio Students Banner (5 Cols) -->
            <div class="lg:col-span-5 relative">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-slate-200 aspect-[3/4] bg-slate-900 group">
                    <img src="{{ asset('images/auth-students.jpg') }}" alt="Morning-IT Verification" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/30 to-transparent"></div>

                    <!-- Top Right Official Logo Overlay -->
                    <div class="absolute top-5 right-5 bg-white/95 backdrop-blur-md px-4 py-2 rounded-2xl shadow-lg border border-white/50">
                        <img src="{{ asset('images/logo.png') }}?v=4" alt="Morning-IT Logo" class="h-6 w-auto object-contain">
                    </div>

                    <!-- Bottom Live Countdown Visual Widget -->
                    <div class="absolute bottom-6 left-6 right-6 p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-white space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-black uppercase tracking-wider text-pink-400 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-pink-500 animate-ping"></span>
                                <span>সার্ভার ভ্যালিডেশন</span>
                            </span>
                            <span class="text-xs font-mono font-black px-2.5 py-1 rounded-lg bg-pink-500/30 border border-pink-400/40 text-pink-200"
                                  x-text="formatTime(timeLeft)">01:00</span>
                        </div>
                        <p class="text-xs text-slate-200 leading-relaxed font-medium">
                            সিকিউরিটি প্রোটোকল অনুযায়ী এই ওটিপি কোডটি সার্ভারে ঠিক <strong>১ মিনিট (৬০ সেকেন্ড)</strong> পর্যন্ত বহাল থাকবে।
                        </p>
                        
                        <!-- Mini Progress Bar -->
                        <div class="w-full bg-white/20 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-gradient-to-r from-pink-500 to-rose-400 h-full transition-all duration-1000 ease-linear"
                                 :style="'width: ' + ((timeLeft / 60) * 100) + '%'"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: 6-Digit OTP Verification Form (7 Cols) -->
            <div class="lg:col-span-7 space-y-6 max-w-xl bg-white p-8 sm:p-10 rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-200/40">
                
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-pink-50 border border-pink-200 text-[#E11D74] text-xs font-bold">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>Security Check • ২-ধাপ যাচাইকরণ</span>
                    </div>
                    <h1 class="font-heading font-black text-3xl sm:text-4xl text-slate-950 tracking-tight">
                        ওটিপি কোড লিখুন
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                        আমরা আপনার ইমেইল <strong class="text-slate-900 font-mono font-bold">{{ $maskedEmail }}</strong> ঠিকানায় ৬-সংখ্যার একটি গোপন কোড পাঠিয়েছি।
                    </p>
                </div>

                <!-- Live Timer Card -->
                <div class="p-4 rounded-2xl border transition-all duration-500 flex items-center justify-between"
                     :class="timeLeft > 0 ? 'bg-gradient-to-r from-pink-50/70 to-rose-50/50 border-pink-200' : 'bg-rose-50 border-rose-300'">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center font-black"
                             :class="timeLeft > 0 ? 'bg-pink-500 text-white animate-pulse' : 'bg-rose-600 text-white'">
                            <span class="text-lg">⏱️</span>
                        </div>
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-wider"
                               :class="timeLeft > 0 ? 'text-pink-900' : 'text-rose-950'"
                               x-text="timeLeft > 0 ? 'কোডের সক্রিয় মেয়াদ (১ মিনিট)' : 'ওটিপির মেয়াদ শেষ হয়ে গেছে!'"></p>
                            <p class="text-[11px] text-slate-500"
                               x-text="timeLeft > 0 ? 'নির্ধারিত সময়ের মধ্যে কোডটি সাবমিট করুন' : 'দয়া করে নিচের বাটন চেপে নতুন ওটিপি কোড পাঠান'"></p>
                        </div>
                    </div>

                    <div class="text-right">
                        <span class="font-mono font-black text-2xl tracking-wider block"
                              :class="timeLeft > 10 ? 'text-pink-700' : 'text-rose-600 animate-ping-once'"
                              x-text="formatTime(timeLeft)">01:00</span>
                    </div>
                </div>

                @if(session('status'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-start gap-2.5 animate-fade-in">
                    <svg class="w-5 h-5 text-emerald-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('status') }}</span>
                </div>
                @endif

                @if($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold space-y-1 animate-fade-in">
                    @foreach($errors->all() as $error)
                        <p class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 shrink-0 text-rose-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                            <span>{{ $error }}</span>
                        </p>
                    @endforeach
                </div>
                @endif

                <!-- Resend Notice Feedback -->
                <template x-if="resendNotice">
                    <div class="p-4 rounded-2xl text-xs font-bold flex items-start gap-2.5 animate-fade-in"
                         :class="resendSuccess ? 'bg-emerald-50 border border-emerald-300 text-emerald-900' : 'bg-rose-50 border border-rose-300 text-rose-900'">
                        <span x-text="resendNotice"></span>
                    </div>
                </template>

                <!-- OTP Verification Form -->
                <form method="POST" action="{{ route('password.otp.submit') }}" id="otpForm" class="space-y-6">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">
                    <input type="hidden" name="otp" :value="fullOtp" id="fullOtpInput">

                    <!-- 6 Separate Digit Boxes -->
                    <div class="space-y-2">
                        <label class="text-xs font-extrabold text-slate-700 uppercase tracking-wider block">
                            ৬-সংখ্যার কোড লিখুন (Enter 6-Digit OTP)
                        </label>

                        <div class="grid grid-cols-6 gap-2 sm:gap-3" @paste.prevent="handlePaste($event)">
                            <template x-for="(digit, index) in digits" :key="index">
                                <input type="text" 
                                       inputmode="numeric" 
                                       maxlength="1"
                                       :id="'digit-' + index"
                                       :value="digits[index]"
                                       @input="handleInput($event, index)"
                                       @keydown.backspace="handleBackspace($event, index)"
                                       @keydown.arrow-left="focusPrev(index)"
                                       @keydown.arrow-right="focusNext(index)"
                                       :disabled="timeLeft === 0"
                                       class="w-full h-14 sm:h-16 text-center text-2xl sm:text-3xl font-black font-mono rounded-2xl border-2 transition-all duration-200 outline-none select-all"
                                       :class="[
                                           digits[index] ? 'border-pink-500 bg-pink-50/40 text-pink-700 shadow-md shadow-pink-500/10' : 'border-slate-200 bg-slate-50 text-slate-800',
                                           timeLeft === 0 ? 'bg-slate-100 border-slate-200 text-slate-400 cursor-not-allowed' : 'focus:border-pink-500 focus:bg-white focus:ring-4 focus:ring-pink-500/15'
                                       ]"
                                       autocomplete="one-time-code">
                            </template>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            :disabled="fullOtp.length !== 6 || timeLeft === 0 || submitting"
                            class="w-full py-4 rounded-full font-extrabold text-sm shadow-xl transition-all flex items-center justify-center gap-2"
                            :class="[
                                (fullOtp.length === 6 && timeLeft > 0 && !submitting) 
                                    ? 'bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:opacity-95 text-white shadow-pink-500/30 hover:scale-[1.01] active:scale-[0.99] cursor-pointer' 
                                    : 'bg-slate-200 text-slate-400 cursor-not-allowed shadow-none'
                            ]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span x-text="submitting ? 'যাচাই করা হচ্ছে...' : 'ওটিপি যাচাই করুন (Verify OTP)'"></span>
                    </button>
                </form>

                <!-- Resend OTP Action -->
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/90 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold text-slate-800">ইমেইলে কোড পাননি?</p>
                        <p class="text-[11px] text-slate-500">স্প্যাম বা অল মেইল ফোল্ডার চেক করুন। প্রয়োজন হলে নতুন কোড নিন।</p>
                    </div>

                    <button type="button" 
                            @click="resendOtp()" 
                            :disabled="timeLeft > 0 || resending"
                            class="px-5 py-2.5 rounded-full text-xs font-extrabold transition-all flex items-center gap-2 shrink-0 shadow-sm"
                            :class="[
                                (timeLeft === 0 && !resending) 
                                    ? 'bg-[#E11D74] hover:bg-[#c2185b] text-white shadow-pink-500/20 hover:scale-105 cursor-pointer' 
                                    : 'bg-slate-200 text-slate-400 cursor-not-allowed'
                            ]">
                        <template x-if="resending">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <span>পাঠানো হচ্ছে...</span>
                            </span>
                        </template>
                        <template x-if="!resending && timeLeft > 0">
                            <span x-text="'পুনরায় পাঠাতে অপেক্ষা করুন (' + timeLeft + ' সে.)'"></span>
                        </template>
                        <template x-if="!resending && timeLeft === 0">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                <span>নতুন ওটিপি কোড পাঠান</span>
                            </span>
                        </template>
                    </button>
                </div>

                <!-- Security Checklist -->
                <div class="p-4 rounded-2xl bg-amber-50/60 border border-amber-200 text-[11px] text-amber-900 space-y-1">
                    <p class="font-bold flex items-center gap-1.5 text-amber-950">
                        <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        <span>নিরাপত্তা নীতি:</span>
                    </p>
                    <p>• ৩ বার ভুল ওটিপি দিলে নিরাপত্তার স্বার্থে কোডটি সার্ভার থেকে বাতিল করা হবে।</p>
                    <p>• Morning-IT কর্তৃপক্ষ কখনোই আপনার কাছে ওটিপি জানতে চাইবে না।</p>
                </div>

                <!-- Back Link -->
                <div class="pt-2 flex items-center justify-between text-xs border-t border-slate-100">
                    <a href="{{ route('password.request') }}" class="text-pink-600 font-bold hover:underline">
                        ← অন্য ইমেইল ব্যবহার করুন
                    </a>
                    <a href="{{ route('login') }}" class="text-slate-500 hover:text-slate-800 font-medium">
                        লগইন পেইজ
                    </a>
                </div>

            </div>

        </div>

    </div>
</section>

<!-- Alpine.js OTP Verifier Logic -->
<script>
function otpVerifier(initialSeconds, email, resendUrl) {
    return {
        timeLeft: initialSeconds,
        digits: ['', '', '', '', '', ''],
        submitting: false,
        resending: false,
        resendNotice: '',
        resendSuccess: false,
        timerInterval: null,

        get fullOtp() {
            return this.digits.join('');
        },

        init() {
            this.startTimer();
            this.$nextTick(() => {
                const first = document.getElementById('digit-0');
                if (first && this.timeLeft > 0) {
                    first.focus();
                }
            });
        },

        startTimer() {
            if (this.timerInterval) clearInterval(this.timerInterval);
            this.timerInterval = setInterval(() => {
                if (this.timeLeft > 0) {
                    this.timeLeft--;
                } else {
                    clearInterval(this.timerInterval);
                }
            }, 1000);
        },

        formatTime(seconds) {
            const m = Math.floor(seconds / 60);
            const s = seconds % 60;
            return (m < 10 ? '0' + m : m) + ':' + (s < 10 ? '0' + s : s);
        },

        handleInput(e, index) {
            const val = e.target.value.replace(/[^0-9]/g, '');
            if (val.length > 0) {
                this.digits[index] = val.slice(-1);
                this.focusNext(index);
            } else {
                this.digits[index] = '';
            }

            // Auto-submit when all 6 digits are filled
            if (this.fullOtp.length === 6 && this.timeLeft > 0) {
                this.$nextTick(() => {
                    document.getElementById('otpForm').submit();
                });
            }
        },

        handleBackspace(e, index) {
            if (!this.digits[index] && index > 0) {
                this.focusPrev(index);
            } else {
                this.digits[index] = '';
            }
        },

        handlePaste(e) {
            const clipboard = (e.clipboardData || window.clipboardData).getData('text');
            const clean = clipboard.replace(/[^0-9]/g, '').slice(0, 6);
            if (clean.length > 0) {
                for (let i = 0; i < 6; i++) {
                    this.digits[i] = clean[i] || '';
                }
                const nextFocus = Math.min(clean.length, 5);
                const el = document.getElementById('digit-' + nextFocus);
                if (el) el.focus();

                if (clean.length === 6 && this.timeLeft > 0) {
                    this.$nextTick(() => {
                        document.getElementById('otpForm').submit();
                    });
                }
            }
        },

        focusNext(index) {
            if (index < 5) {
                const el = document.getElementById('digit-' + (index + 1));
                if (el) el.focus();
            }
        },

        focusPrev(index) {
            if (index > 0) {
                const el = document.getElementById('digit-' + (index - 1));
                if (el) el.focus();
            }
        },

        async resendOtp() {
            if (this.timeLeft > 0 || this.resending) return;

            this.resending = true;
            this.resendNotice = '';

            try {
                const res = await fetch(resendUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email: email })
                });

                const data = await res.json();
                this.resendSuccess = data.success;
                this.resendNotice = data.message;

                if (data.success) {
                    this.timeLeft = data.remaining_seconds || 60;
                    this.digits = ['', '', '', '', '', ''];
                    this.startTimer();
                    this.$nextTick(() => {
                        const first = document.getElementById('digit-0');
                        if (first) first.focus();
                    });
                }
            } catch (err) {
                this.resendSuccess = false;
                this.resendNotice = 'সার্ভারে সংযোগ করতে সমস্যা হয়েছে। অনুগ্রহ করে পৃষ্ঠাটি রিফ্রেশ করুন।';
            } finally {
                this.resending = false;
            }
        }
    }
}
</script>
@endsection
