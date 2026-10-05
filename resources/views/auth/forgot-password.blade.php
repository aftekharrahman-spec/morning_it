@extends('layouts.app')

@section('title', 'Forgot Password — Morning-IT')
@section('meta_description', 'Reset your Morning-IT account password via secure email verification.')

@section('content')
<section class="py-12 md:py-16 bg-white">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            
            <!-- Left: Authentic Studio Students Banner (5 Cols) -->
            <div class="lg:col-span-5 relative">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-slate-200 aspect-[3/4] bg-slate-900 group">
                    <img src="{{ asset('images/auth-students.jpg') }}" alt="Morning-IT Students Learning" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    
                    <!-- Top Right Morning-IT Official Logo Overlay -->
                    <div class="absolute top-5 right-5 bg-white/90 backdrop-blur-md px-3.5 py-1.5 rounded-2xl shadow-lg border border-white/40">
                        <img src="{{ asset('images/logo.png') }}?v=4" alt="Morning-IT Logo" class="h-6 w-auto object-contain">
                    </div>
                </div>
            </div>

            <!-- Right: Clean Forgot Password Form (7 Cols) -->
            <div class="lg:col-span-7 space-y-6 max-w-xl">
                
                <div class="space-y-1.5">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-pink-50 border border-pink-200 text-[#E11D74] text-xs font-bold">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>Account Recovery</span>
                    </div>
                    <h1 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-950 tracking-tight">
                        Forgot Password?
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                        আপনার অ্যাকাউন্টে ব্যবহৃত ইমেইল এড্রেসটি দিন। আমরা আপনার ইমেইলে একটি নিরাপদ পাসওয়ার্ড রিসেট লিংক পাঠাব।
                    </p>
                </div>

                @if(session('status'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-emerald-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('status') }}</span>
                </div>
                @endif

                @if($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold space-y-1">
                    @foreach($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                    @csrf

                    <!-- Email Address -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">Registered Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                               placeholder="e.g. yourname@gmail.com"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 transition-all">
                    </div>

                    <!-- Full Width Hot Pink Button -->
                    <button type="submit" 
                            class="w-full py-3.5 rounded-full bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-sm shadow-xl shadow-pink-500/30 hover:scale-[1.01] transition-all flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Send Password Reset Link</span>
                    </button>
                </form>

                <!-- Back to Login -->
                <div class="pt-2 flex items-center justify-between text-xs border-t border-slate-100">
                    <a href="{{ route('login') }}" class="text-pink-600 font-bold hover:underline flex items-center gap-1">
                        <span>← Back to Login</span>
                    </a>
                    <span class="text-slate-400">
                        Need immediate help? <a href="{{ route('contact') }}" class="text-slate-700 font-bold hover:underline">Contact Support</a>
                    </span>
                </div>

            </div>

        </div>

    </div>
</section>
@endsection
