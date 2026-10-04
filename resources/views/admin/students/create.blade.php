@extends('layouts.admin')

@section('title', 'নতুন শিক্ষার্থী যুক্ত করুন — Morning-IT Admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    phone: '{{ old('phone', '') }}',
    email: '{{ old('email', '') }}',
    password: '{{ old('password', '') }}',
    showPass: false,
    generateEmail() {
        let clean = this.phone.replace(/[^0-9]/g, '');
        if (!clean) {
            clean = Math.floor(100000000 + Math.random() * 900000000);
        }
        this.email = 'student.' + clean + '@morning-it.com';
    },
    generatePassword() {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
        let pass = 'Mit#';
        for (let i = 0; i < 5; i++) {
            pass += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        this.password = pass;
    }
}">

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-pink-600 transition-colors">Admin</a>
                <span>/</span>
                <a href="{{ route('admin.students.index') }}" class="hover:text-pink-600 transition-colors">Students</a>
                <span>/</span>
                <span class="text-pink-600 font-bold">Create Student</span>
            </div>
            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 tracking-tight flex items-center gap-2.5">
                <span class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-indigo-600 to-pink-600 text-white flex items-center justify-center shadow-md shadow-pink-500/20 text-lg">
                    🎓
                </span>
                <span>নতুন শিক্ষার্থী তৈরি করুন</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">এনআইডি ছাড়াই সরাসরি শিক্ষার্থী অ্যাকাউন্ট তৈরি করুন এবং তাৎক্ষণিক ড্যাশবোর্ড ও মাইক্রো-জব অ্যাক্সেস প্রদান করুন।</p>
        </div>

        <a href="{{ route('admin.students.index') }}" 
           class="px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all flex items-center gap-1.5 self-start sm:self-auto shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>শিক্ষার্থী তালিকায় ফিরুন</span>
        </a>
    </div>

    <!-- Error Summary Alerts -->
    @if (isset($errors) && $errors->any())
    <div class="p-5 rounded-3xl bg-rose-50 border-2 border-rose-200/80 text-rose-800 text-xs shadow-sm animate-pulse">
        <div class="flex items-center gap-2 font-black text-sm mb-2">
            <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span>অনুগ্রহ করে নিচের ত্রুটিগুলো সংশোধন করুন:</span>
        </div>
        <ul class="list-disc list-inside space-y-1 pl-1 font-semibold">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Main Form -->
    <form action="{{ route('admin.students.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Card 1: Primary Profile Information -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-6">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <div class="w-9 h-9 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center font-bold">
                    1
                </div>
                <div>
                    <h2 class="font-heading font-extrabold text-base sm:text-lg text-slate-900">শিক্ষার্থীর বেসিক তথ্য</h2>
                    <p class="text-xs text-slate-400">নাম, মোবাইল/WhatsApp ও লগইন ইমেইল এড্রেস</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                
                <!-- Full Name -->
                <div class="space-y-1.5 md:col-span-2">
                    <label class="block text-xs font-black text-slate-700 uppercase tracking-wider">
                        শিক্ষার্থীর পুরো নাম <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </span>
                        <input type="text" name="name" value="{{ old('name') }}" required 
                               placeholder="যেমন: মোঃ সাকিব আল হাসান" 
                               class="w-full pl-10 pr-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-800 font-semibold focus:outline-none focus:bg-white focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 transition-all">
                    </div>
                </div>

                <!-- Phone / WhatsApp Number -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-black text-slate-700 uppercase tracking-wider">
                        মোবাইল / WhatsApp নাম্বার <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </span>
                        <input type="text" name="phone" x-model="phone" required 
                               placeholder="যেমন: 01700000000" 
                               class="w-full pl-10 pr-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-800 font-semibold focus:outline-none focus:bg-white focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 transition-all">
                    </div>
                    <p class="text-[11px] text-slate-400">যে কোনো ফরম্যাটে লিখুন, সিস্টেম স্বয়ংক্রিয়ভাবে আন্তর্জাতিক মান (+880) করে নিবে।</p>
                </div>

                <!-- Email Address -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-wider">
                            ইমেইল এড্রেস <span class="text-rose-500">*</span>
                        </label>
                        <button type="button" @click="generateEmail()" 
                                class="text-[11px] font-extrabold text-indigo-600 hover:text-indigo-800 flex items-center gap-1 hover:underline cursor-pointer">
                            ⚡ অটো-ইমেইল তৈরি
                        </button>
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                        </span>
                        <input type="email" name="email" x-model="email" required 
                               placeholder="যেমন: student@morning-it.com" 
                               class="w-full pl-10 pr-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-800 font-semibold focus:outline-none focus:bg-white focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 transition-all">
                    </div>
                    <p class="text-[11px] text-slate-400">শিক্ষার্থীর ব্যক্তিগত ইমেইল না থাকলে 'অটো-ইমেইল তৈরি' বাটনে চাপ দিন।</p>
                </div>

                <!-- Date of Birth (Optional) -->
                <div class="space-y-1.5 md:col-span-2">
                    <label class="block text-xs font-black text-slate-700 uppercase tracking-wider">
                        জন্ম তারিখ (Date of Birth) <span class="text-slate-400 font-medium normal-case">(ঐচ্ছিক)</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </span>
                        <input type="date" name="dob" value="{{ old('dob') }}" 
                               class="w-full pl-10 pr-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-800 font-semibold focus:outline-none focus:bg-white focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 transition-all">
                    </div>
                </div>

            </div>
        </div>

        <!-- Card 2: Security & Instant Access Settings -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-6">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                    2
                </div>
                <div>
                    <h2 class="font-heading font-extrabold text-base sm:text-lg text-slate-900">লগইন সিকিউরিটি ও তাত্ক্ষণিক অ্যাক্সেস</h2>
                    <p class="text-xs text-slate-400">লগইন পাসওয়ার্ড এবং ড্যাশবোর্ড ও মাইক্রো-জব আনলক স্ট্যাটাস</p>
                </div>
            </div>

            <div class="space-y-5">
                
                <!-- Password Field with Generator -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-wider">
                            লগইন পাসওয়ার্ড <span class="text-rose-500">*</span>
                        </label>
                        <button type="button" @click="generatePassword()" 
                                class="text-[11px] font-extrabold text-pink-600 hover:text-pink-800 flex items-center gap-1 hover:underline cursor-pointer">
                            🎲 স্ট্রং পাসওয়ার্ড জেনারেট
                        </button>
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </span>
                        <input :type="showPass ? 'text' : 'password'" name="password" x-model="password" required 
                               placeholder="কমপক্ষে ৬ অক্ষরের পাসওয়ার্ড লিখুন" 
                               class="w-full pl-10 pr-12 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-800 font-semibold focus:outline-none focus:bg-white focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 transition-all">
                        <button type="button" @click="showPass = !showPass" 
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                            <span x-show="!showPass" class="text-xs">👁️</span>
                            <span x-show="showPass" class="text-xs" style="display:none;">🙈</span>
                        </button>
                    </div>
                    <p class="text-[11px] text-slate-400">অ্যাকাউন্ট তৈরির পর এই পাসওয়ার্ডটি সরাসরি হোয়াটসঅ্যাপে শিক্ষার্থীর কাছে পাঠানোর সুবিধাজনক অপশন পাবেন।</p>
                </div>

                <!-- Instant Full Access Toggle Card -->
                <div class="p-5 rounded-2xl bg-gradient-to-r from-emerald-500/10 via-teal-500/5 to-transparent border-2 border-emerald-500/30 flex items-start gap-4">
                    <div class="pt-0.5">
                        <input type="checkbox" id="instant_access" name="instant_access" value="1" checked 
                               class="w-5 h-5 rounded-lg text-emerald-600 border-slate-300 focus:ring-emerald-500 cursor-pointer">
                    </div>
                    <label for="instant_access" class="cursor-pointer select-none">
                        <div class="flex items-center gap-2">
                            <span class="font-extrabold text-sm text-slate-900">⚡ তাত্ক্ষণিক সম্পূর্ণ অ্যাক্সেস ও অনুমোদন (Instant Full Access)</span>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-600 text-white font-black text-[10px]">সুপারিশকৃত</span>
                        </div>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            এই অপশনটি চালু থাকলে শিক্ষার্থী অ্যাকাউন্ট তৈরি হওয়ার সাথে সাথেই **অনুমোদিত (Approved & Verified)** হয়ে যাবে। কোনো এনআইডি ভেরিফিকেশন বা অ্যাডমিন অপেক্ষার প্রয়োজন ছাড়াই শিক্ষার্থী সরাসরি লগইন করে ড্যাশবোর্ডে প্রবেশ এবং **মাইক্রো-জব কাজ শুরু করতে পারবে**।
                        </p>
                    </label>
                </div>

            </div>
        </div>

        <!-- Card 3: Optional Course Assignment & Wallet -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-6">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                    3
                </div>
                <div>
                    <h2 class="font-heading font-extrabold text-base sm:text-lg text-slate-900">কোর্স ভর্তি ও ওয়ালেট <span class="text-slate-400 font-medium text-xs">(ঐচ্ছিক)</span></h2>
                    <p class="text-xs text-slate-400">সরাসরি কোনো কোর্সে যুক্ত করা বা প্রারম্ভিক ওয়ালেট ব্যালেন্স প্রদান</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                
                <!-- Course Selection -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-black text-slate-700 uppercase tracking-wider">
                        কোর্স নির্বাচন করুন
                    </label>
                    <select name="course_id" 
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-800 font-semibold focus:outline-none focus:bg-white focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 transition-all cursor-pointer">
                        <option value="">-- কোনো কোর্সে সরাসরি যুক্ত করতে না চাইলে খালি রাখুন --</option>
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}" {{ old('course_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->title }} (৳ {{ number_format($c->price ?? 0) }})
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-slate-400">কোর্স নির্বাচন করলে শিক্ষার্থী স্বয়ংক্রিয়ভাবে উক্ত কোর্সে 'অনুমোদিত' হিসেবে যুক্ত হয়ে যাবে।</p>
                </div>

                <!-- Initial Wallet Balance -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-black text-slate-700 uppercase tracking-wider">
                        প্রারম্ভিক ওয়ালেট ব্যালেন্স (৳)
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400 font-bold">
                            ৳
                        </span>
                        <input type="number" step="0.01" min="0" name="initial_balance" value="{{ old('initial_balance', '0.00') }}" 
                               class="w-full pl-8 pr-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-800 font-semibold focus:outline-none focus:bg-white focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 transition-all">
                    </div>
                    <p class="text-[11px] text-slate-400">শিক্ষার্থীকে কোনো ওয়েলকাম বোনাস দিতে চাইলে এখানে টাকার পরিমাণ লিখুন (ডিফল্ট: ৳০.০০)।</p>
                </div>

            </div>
        </div>

        <!-- Submit & Actions Bar -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-xs text-slate-500">
                <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <span>অ্যাকাউন্ট তৈরি হওয়ার পর সাথে সাথে ইউজারনেম, পাসওয়ার্ড ও হোয়াটসঅ্যাপ শেয়ার লিংক দেখতে পাবেন।</span>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.students.index') }}" 
                   class="px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-xs transition-all text-center">
                    বাতিল
                </a>
                <button type="submit" 
                        class="px-7 py-3 rounded-2xl bg-gradient-to-r from-indigo-600 to-pink-600 hover:from-indigo-700 hover:to-pink-700 text-white font-extrabold text-xs sm:text-sm shadow-lg shadow-pink-500/25 transition-all flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    <span>🚀 অ্যাকাউন্ট তৈরি ও সক্রিয় করুন</span>
                </button>
            </div>
        </div>

    </form>

</div>
@endsection
