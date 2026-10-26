@extends('layouts.app')

@section('title', 'Set New Password — Morning-IT')
@section('meta_description', 'ওটিপি যাচাইকরণ সফল হয়েছে। এবার আপনার Morning-IT অ্যাকাউন্টের জন্য নতুন নিরাপদ পাসওয়ার্ড নির্ধারণ করুন।')

@section('content')
<section class="py-12 md:py-20 bg-slate-50/50 relative overflow-hidden" 
         x-data="{ 
             showPass: false, 
             showConfirm: false, 
             password: '', 
             password_confirmation: '',
             get strength() {
                 let s = 0;
                 if (this.password.length >= 6) s += 25;
                 if (this.password.length >= 8) s += 25;
                 if (/[0-9]/.test(this.password)) s += 25;
                 if (/[^A-Za-z0-9]/.test(this.password)) s += 25;
                 return s;
             },
             get strengthLabel() {
                 if (this.strength <= 25) return { text: 'দুর্বল (Weak)', color: 'text-rose-600', bar: 'bg-rose-500' };
                 if (this.strength <= 50) return { text: 'মোটামুটি (Fair)', color: 'text-amber-600', bar: 'bg-amber-500' };
                 if (this.strength <= 75) return { text: 'ভালো (Good)', color: 'text-blue-600', bar: 'bg-blue-500' };
                 return { text: 'খুবই শক্তিশালী (Strong)', color: 'text-emerald-600', bar: 'bg-emerald-500' };
             }
         }">
    
    <!-- Subtle Background Glows -->
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-pink-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 relative">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            
            <!-- Left: Authentic Studio Students Banner (5 Cols) -->
            <div class="lg:col-span-5 relative">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-slate-200 aspect-[3/4] bg-slate-900 group">
                    <img src="{{ asset('images/auth-students.jpg') }}" alt="Morning-IT Students Learning" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-transparent to-transparent"></div>

                    <!-- Top Right Official Logo Overlay -->
                    <div class="absolute top-5 right-5 bg-white/95 backdrop-blur-md px-4 py-2 rounded-2xl shadow-lg border border-white/50">
                        <img src="{{ asset('images/logo.png') }}?v=4" alt="Morning-IT Logo" class="h-6 w-auto object-contain">
                    </div>

                    <!-- Verified Badge On Left Image -->
                    <div class="absolute bottom-6 left-6 right-6 p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-white">
                        <div class="flex items-center gap-2 text-emerald-400 text-xs font-black uppercase tracking-wider mb-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>ইমেইল সফলভাবে ভেরিফাইড</span>
                        </div>
                        <p class="text-xs text-slate-200 leading-relaxed font-medium">
                            আপনার ওটিপি কোড সফলভাবে অনুমোদিত হয়েছে। এখন একটি শক্তিশালী নতুন পাসওয়ার্ড সেট করুন।
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right: Set New Password Form (7 Cols) -->
            <div class="lg:col-span-7 space-y-6 max-w-xl bg-white p-8 sm:p-10 rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-200/40">
                
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>OTP Verified • ওটিপি যাচাই সম্পন্ন</span>
                    </div>
                    <h1 class="font-heading font-black text-3xl sm:text-4xl text-slate-950 tracking-tight">
                        নতুন পাসওয়ার্ড সেট করুন
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                        আপনার অ্যাকাউন্টের সুরক্ষার জন্য কমপক্ষে ৬ অক্ষরের একটি শক্তিশালী পাসওয়ার্ড দিন।
                    </p>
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

                <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <!-- Email Address (Readonly) -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-extrabold text-slate-700 uppercase tracking-wider block">
                            যাচাইকৃত ইমেইল (Verified Email)
                        </label>
                        <div class="relative">
                            <input type="email" name="email" value="{{ old('email', $email) }}" required readonly
                                   class="w-full pl-11 pr-10 py-3.5 rounded-2xl bg-slate-100 border border-slate-200 text-sm font-bold text-slate-700 cursor-not-allowed">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                            </div>
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 text-emerald-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                        </div>
                    </div>

                    <!-- New Password with Show/Hide Eye Toggle -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-extrabold text-slate-700 uppercase tracking-wider block">
                            নতুন পাসওয়ার্ড (New Password) <span class="text-pink-600">*</span>
                        </label>
                        <div class="relative">
                            <input :type="showPass ? 'text' : 'password'" 
                                   name="password" 
                                   x-model="password"
                                   required autofocus
                                   placeholder="কমপক্ষে ৬ অক্ষর লিখুন..."
                                   class="w-full pl-4 pr-11 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 transition-all">
                            <button type="button" @click="showPass = !showPass" 
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 transition-colors">
                                <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                            </button>
                        </div>

                        <!-- Live Password Strength Indicator -->
                        <div x-show="password.length > 0" class="pt-1.5 space-y-1 animate-fade-in">
                            <div class="flex items-center justify-between text-[11px] font-bold">
                                <span class="text-slate-400">পাসওয়ার্ড শক্তি:</span>
                                <span :class="strengthLabel.color" x-text="strengthLabel.text"></span>
                            </div>
                            <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                <div class="h-full transition-all duration-300" 
                                     :class="strengthLabel.bar" 
                                     :style="'width: ' + strength + '%'"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-extrabold text-slate-700 uppercase tracking-wider block">
                            পাসওয়ার্ড নিশ্চিতকরণ (Confirm Password) <span class="text-pink-600">*</span>
                        </label>
                        <div class="relative">
                            <input :type="showConfirm ? 'text' : 'password'" 
                                   name="password_confirmation" 
                                   x-model="password_confirmation"
                                   required 
                                   placeholder="একই পাসওয়ার্ড পুনরায় লিখুন..."
                                   class="w-full pl-4 pr-11 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 transition-all">
                            <button type="button" @click="showConfirm = !showConfirm" 
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 transition-colors">
                                <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                            </button>
                        </div>
                        <template x-if="password_confirmation.length > 0">
                            <p class="text-[11px] font-bold" 
                               :class="password === password_confirmation ? 'text-emerald-600' : 'text-rose-500'"
                               x-text="password === password_confirmation ? '✓ পাসওয়ার্ড দুটি হুবহু মিলেছে' : '✕ পাসওয়ার্ড দুটি এখনো মেলেনি'"></p>
                        </template>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full py-4 rounded-full bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:opacity-95 text-white font-extrabold text-sm shadow-xl shadow-pink-500/30 hover:scale-[1.01] active:scale-[0.99] transition-all flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>পাসওয়ার্ড আপডেট করুন ও সেভ করুন</span>
                    </button>
                </form>

                <!-- Back to Login -->
                <div class="pt-2 text-center text-xs border-t border-slate-100">
                    <a href="{{ route('login') }}" class="text-pink-600 font-bold hover:underline">
                        বাতিল করে লগইন পেইজে ফিরে যান
                    </a>
                </div>

            </div>

        </div>

    </div>
</section>
@endsection
