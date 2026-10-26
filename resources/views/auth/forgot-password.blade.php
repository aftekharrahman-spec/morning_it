@extends('layouts.app')

@section('title', 'Forgot Password — Morning-IT')
@section('meta_description', 'পাসওয়ার্ড ভুলে গেছেন? আপনার Morning-IT অ্যাকাউন্টের পাসওয়ার্ড ১ মিনিটের নিরাপদ Brevo OTP ভেরিফিকেশনের মাধ্যমে রিসেট করুন।')

@section('content')
<section class="py-12 md:py-20 bg-slate-50/50 relative overflow-hidden">
    <!-- Subtle Background Glows -->
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-pink-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 relative">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            
            <!-- Left: Authentic Banner (5 Cols) -->
            <div class="lg:col-span-5 relative">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-slate-200 aspect-[3/4] bg-slate-900 group">
                    <img src="{{ asset('images/auth-students.jpg') }}" alt="Morning-IT Students Learning" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>

                    <!-- Top Right Official Logo Overlay -->
                    <div class="absolute top-5 right-5 bg-white/95 backdrop-blur-md px-4 py-2 rounded-2xl shadow-lg border border-white/50">
                        <img src="{{ asset('images/logo.png') }}?v=4" alt="Morning-IT Logo" class="h-6 w-auto object-contain">
                    </div>

                    <!-- Bottom Institutional Badge -->
                    <div class="absolute bottom-6 left-6 right-6 p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-white">
                        <div class="flex items-center gap-2 text-pink-400 text-xs font-black uppercase tracking-wider mb-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span>Enterprise Security</span>
                        </div>
                        <p class="text-xs text-slate-200 leading-relaxed font-medium">
                            অ্যাকাউন্টের সর্বোচ্চ সুরক্ষায় ১-মিনিটের সিঙ্গেল-ইউজ ওটিপি ভেরিফিকেশন সিস্টেম।
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right: Forgot Password Form (7 Cols) -->
            <div class="lg:col-span-7 space-y-6 max-w-xl bg-white p-8 sm:p-10 rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-200/40">
                
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-pink-50 border border-pink-200 text-[#E11D74] text-xs font-bold">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>Account Recovery • একাউন্ট পুনরুদ্ধার</span>
                    </div>
                    <h1 class="font-heading font-black text-3xl sm:text-4xl text-slate-950 tracking-tight">
                        পাসওয়ার্ড ভুলে গেছেন?
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                        আপনার Morning-IT অ্যাকাউন্টের নিবন্ধিত ইমেইল এড্রেসটি লিখুন। আমরা সাথে সাথে একটি <strong class="text-slate-800">৬-সংখ্যার ওটিপি (OTP) কোড</strong> পাঠাব, যা <strong class="text-pink-600">১ মিনিট (৬০ সেকেন্ড)</strong> কার্যকর থাকবে।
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
                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                            <span>{{ $error }}</span>
                        </p>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                    @csrf

                    <!-- Email Address -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-extrabold text-slate-700 uppercase tracking-wider block">
                            নিবন্ধিত ইমেইল এড্রেস (Registered Email) <span class="text-pink-600">*</span>
                        </label>
                        <div class="relative">
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                   placeholder="উদাহরণ: student@gmail.com"
                                   class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 transition-all">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-400">আমরা এই ইমেইলে ১ মিনিটের একটি গোপন ওটিপি কোড পাঠাব।</p>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full py-4 rounded-full bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:opacity-95 text-white font-extrabold text-sm shadow-xl shadow-pink-500/30 hover:scale-[1.01] active:scale-[0.99] transition-all flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        <span>ওটিপি কোড পাঠান (Send OTP Code)</span>
                    </button>
                </form>

                <!-- Helpful Security Info -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-[11px] text-slate-500 space-y-1">
                    <p class="font-bold text-slate-700 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>মনে রাখবেন:</span>
                    </p>
                    <p>• কোডটি ইমেইলে যাওয়ার পর ঠিক <strong>৬০ সেকেন্ড</strong> কার্যকর থাকবে।</p>
                    <p>• ইনবক্সে ইমেইল না পেলে অনুগ্রহ করে <strong>Spam</strong> বা <strong>Promotions</strong> ফোল্ডারও চেক করুন।</p>
                </div>

                <!-- Back to Login -->
                <div class="pt-2 flex items-center justify-between text-xs border-t border-slate-100">
                    <a href="{{ route('login') }}" class="text-pink-600 font-bold hover:underline flex items-center gap-1">
                        <span>← লগইন পেইজে ফিরে যান</span>
                    </a>
                    <span class="text-slate-400">
                        জরুরি সহায়তা: <a href="{{ route('contact') }}" class="text-slate-700 font-bold hover:underline">হেল্পলাইন</a>
                    </span>
                </div>

            </div>

        </div>

    </div>
</section>
@endsection
