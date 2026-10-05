@extends('layouts.app')

@section('title', 'Student & Instructor Login — Morning-IT')
@section('meta_description', 'Log in to your Morning-IT student portal to access your live classes, practical micro-tasks, and wallet dashboard.')

@section('content')
<section class="py-12 md:py-16 bg-white" x-data="{ tab: 'email', showPass: false }">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            
            <!-- Left: Authentic Studio Students Banner (5 Cols) -->
            <div class="lg:col-span-5 relative">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-slate-200 aspect-[3/4] bg-slate-900 group">
                    <img src="{{ asset('images/auth-students.jpg') }}" alt="Morning-IT Students Learning" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    
                    <!-- Top Right Morning-IT Official Logo Overlay -->
                    <div class="absolute top-5 right-5 bg-white/90 backdrop-blur-md px-3.5 py-1.5 rounded-2xl shadow-lg border border-white/40">
                        <img src="{{ asset('images/logo.png') }}?v=3" alt="Morning-IT Logo" class="h-6 w-auto object-contain">
                    </div>
                </div>
            </div>

            <!-- Right: Clean Login Form (7 Cols) -->
            <div class="lg:col-span-7 space-y-6 max-w-xl">
                
                <div class="space-y-1">
                    <h1 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-950 tracking-tight">
                        Login
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500">Sign in to your Morning-IT student dashboard and class schedules.</p>
                </div>

                @if($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold space-y-1">
                    @foreach($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                    @csrf

                    <!-- Email Address -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">Email Address or Phone</label>
                        <input type="email" name="email" value="{{ old('email') }}" required 
                               class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 transition-all">
                    </div>

                    <!-- Password with Show/Hide Eye Toggle -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">Password</label>
                        <div class="relative">
                            <input :type="showPass ? 'text' : 'password'" name="password" required 
                                   class="w-full px-4 py-3 pr-10 rounded-xl bg-slate-50/70 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500 transition-all">
                            <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                                <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="flex items-center gap-2 text-slate-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded text-pink-600 focus:ring-pink-500 border-slate-300">
                            <span>Remember me</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="text-pink-600 font-semibold hover:underline">Forgot password?</a>
                    </div>

                    <!-- Full Width Hot Pink Log In Button -->
                    <button type="submit" 
                            class="w-full py-3.5 rounded-full bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-sm shadow-xl shadow-pink-500/30 hover:scale-[1.01] transition-all">
                        Log In
                    </button>
                </form>

                <!-- Don't have an account? Sign up & Instructor Sign Up -->
                <div class="text-center pt-2 space-y-2">
                    <p class="text-xs text-slate-600">
                        Don't have an account? 
                        <a href="{{ route('register') }}" class="text-pink-600 font-bold hover:underline">Sign up</a>
                        <span class="mx-1.5 text-slate-300">|</span>
                        <a href="{{ route('instructor.register') }}" class="text-purple-600 font-extrabold hover:underline inline-flex items-center gap-1">
                            <span>👨‍🏫 Instructor Sign Up</span>
                        </a>
                    </p>
                </div>

            </div>

        </div>

    </div>
</section>

<!-- "Subscribe Our Newsletter" (Golden Banner matching whole site) -->
<section class="py-12 bg-white border-t border-slate-100">
    <div class="max-w-[1100px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-[#FFB800] rounded-3xl p-8 sm:p-12 text-slate-950 shadow-xl text-center space-y-4">
            <div class="w-12 h-12 rounded-full bg-black/10 text-slate-950 flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-950">
                Subscribe Our Newsletter
            </h3>
            <p class="text-xs sm:text-sm text-slate-900 max-w-md mx-auto">
                Stay updated with new course circulars, free weekly webinars, and scholarship announcements.
            </p>
            <div class="pt-2 max-w-md mx-auto" x-data="{ email: '', loading: false, message: '', success: false }">
                <form @submit.prevent="
                    if(!email) return;
                    loading = true;
                    fetch('{{ route('newsletter.subscribe') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ email: email })
                    })
                    .then(res => res.json())
                    .then(data => {
                        loading = false;
                        message = data.message;
                        success = data.success;
                        if(data.success && !data.already) email = '';
                    })
                    .catch(() => {
                        loading = false;
                        message = 'সাবস্ক্রিপশন সম্পন্ন করতে ব্যর্থ হয়েছে। পুনরায় চেষ্টা করুন।';
                        success = false;
                    })
                " class="flex items-center bg-white rounded-full p-1.5 shadow-md">
                    <input type="email" x-model="email" required 
                           class="w-full pl-5 pr-2 py-2 text-xs sm:text-sm text-slate-800 bg-transparent outline-none">
                    <button type="submit" :disabled="loading" class="px-6 py-2.5 rounded-full bg-[#0A1128] hover:bg-pink-600 text-white font-bold text-xs shrink-0 transition-colors flex items-center gap-1.5">
                        <svg x-show="loading" class="w-3.5 h-3.5 animate-spin text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span x-text="loading ? 'অপেক্ষা করুন...' : 'Subscribe'">Subscribe</span>
                    </button>
                </form>
                <div x-show="message" x-cloak class="mt-2.5 text-xs font-bold transition-all" :class="success ? 'text-slate-900 bg-white/60 py-1.5 px-3 rounded-full' : 'text-red-700 bg-red-100/80 py-1.5 px-3 rounded-full'" x-text="message"></div>
            </div>
        </div>
    </div>
</section>
@endsection
