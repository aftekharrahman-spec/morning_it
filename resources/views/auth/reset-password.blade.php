@extends('layouts.app')

@section('title', 'Set New Password — Morning-IT')
@section('meta_description', 'Set a new secure password for your Morning-IT student portal account.')

@section('content')
<section class="py-12 md:py-16 bg-white" x-data="{ showPass: false, showConfirm: false }">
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

            <!-- Right: Set New Password Form (7 Cols) -->
            <div class="lg:col-span-7 space-y-6 max-w-xl">
                
                <div class="space-y-1.5">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-pink-50 border border-pink-200 text-[#E11D74] text-xs font-bold">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                        <span>Set New Password</span>
                    </div>
                    <h1 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-950 tracking-tight">
                        Create New Password
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                        আপনার অ্যাকাউন্টের জন্য একটি শক্তিশালী নতুন পাসওয়ার্ড নির্ধারণ করুন।
                    </p>
                </div>

                @if($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold space-y-1">
                    @foreach($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <!-- Email Address -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $email) }}" required readonly
                               class="w-full px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 text-sm text-slate-600 cursor-not-allowed">
                    </div>

                    <!-- New Password with Show/Hide Eye Toggle -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">New Password (কমপক্ষে ৬ অক্ষর)</label>
                        <div class="relative">
                            <input :type="showPass ? 'text' : 'password'" name="password" required autofocus
                                   placeholder="••••••••"
                                   class="w-full px-4 py-3 pr-10 rounded-xl bg-slate-50/70 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 transition-all">
                            <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                                <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">Confirm New Password</label>
                        <div class="relative">
                            <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" required 
                                   placeholder="••••••••"
                                   class="w-full px-4 py-3 pr-10 rounded-xl bg-slate-50/70 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 transition-all">
                            <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                                <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Full Width Hot Pink Button -->
                    <button type="submit" 
                            class="w-full py-3.5 rounded-full bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-sm shadow-xl shadow-pink-500/30 hover:scale-[1.01] transition-all flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Update Password & Save</span>
                    </button>
                </form>

                <!-- Back to Login -->
                <div class="pt-2 text-center text-xs">
                    <a href="{{ route('login') }}" class="text-pink-600 font-bold hover:underline">
                        Cancel & Return to Login
                    </a>
                </div>

            </div>

        </div>

    </div>
</section>
@endsection
