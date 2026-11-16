@extends('layouts.admin')

@section('title', 'Change Password & Security — Morning-IT Admin')

@section('content')
@php
    $roleLabel = $user->isAdmin()
        ? 'Super Admin'
        : ($user->isManager() ? 'Operations Manager' : 'Staff / Mentor');
@endphp

<div class="space-y-6 sm:space-y-8" x-data="adminPasswordSecurity()">

    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider">
                <span>Admin</span>
                <span>/</span>
                <span>System &amp; Security</span>
                <span>/</span>
                <span class="text-pink-600">Change Password</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">পাসওয়ার্ড পরিবর্তন ও নিরাপত্তা (Change Password)</h1>
            <p class="text-xs sm:text-sm text-slate-500">আপনার অ্যাডমিন অ্যাকাউন্টের বর্তমান পাসওয়ার্ড যাচাই করে নতুন নিরাপদ পাসওয়ার্ড সেট করুন।</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-extrabold">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>অ্যাকাউন্ট সুরক্ষিত</span>
            </span>
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors">
                ← ড্যাশবোর্ড
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-start">

        <!-- Left: Password Change Form (7 Cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm space-y-6">
            <div class="flex items-start gap-4 border-b border-slate-100 pb-5">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-[#E11D74] to-[#C51162] text-white flex items-center justify-center shrink-0 shadow-lg shadow-pink-500/25">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-heading font-black text-lg sm:text-xl text-slate-950">অ্যাডমিন পাসওয়ার্ড আপডেট ফর্ম</h2>
                    <p class="text-xs text-slate-500 mt-0.5">নিরাপত্তার স্বার্থে অন্তত ৮ অক্ষরের শক্তিশালী পাসওয়ার্ড ব্যবহার করুন।</p>
                </div>
            </div>

            @if($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border-2 border-rose-200 text-rose-900 space-y-1">
                <p class="text-xs font-black flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>অনুগ্রহ করে নিচের তথ্যগুলো সংশোধন করুন:</span>
                </p>
                <ul class="text-xs font-semibold list-disc list-inside space-y-0.5 text-rose-800">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('admin.password.update') }}" method="POST" class="space-y-5">
                @csrf

                <!-- 1. Current Password -->
                <div class="space-y-1.5">
                    <label for="current_password" class="block text-xs font-extrabold text-slate-800">
                        বর্তমান পাসওয়ার্ড (Current Password) <span class="text-pink-600">*</span>
                    </label>
                    <div class="relative">
                        <input :type="showCurrent ? 'text' : 'password'"
                               id="current_password"
                               name="current_password"
                               autocomplete="current-password"
                               required
                               placeholder="আপনার বর্তমান লগইন পাসওয়ার্ড লিখুন"
                               class="w-full pl-4 pr-12 py-3 rounded-2xl bg-slate-50 border-2 {{ $errors->has('current_password') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-200 focus:border-pink-500 focus:bg-white' }} text-sm font-bold text-slate-900 outline-none transition-all">
                        <button type="button"
                                @click="showCurrent = !showCurrent"
                                aria-label="Toggle current password visibility"
                                class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 transition-colors">
                            <svg x-show="!showCurrent" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showCurrent" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                    @error('current_password')
                        <p class="text-[11px] font-bold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 2. New Password -->
                <div class="space-y-2">
                    <label for="new_password_input" class="block text-xs font-extrabold text-slate-800">
                        নতুন পাসওয়ার্ড (New Password) <span class="text-pink-600">*</span>
                    </label>
                    <div class="relative">
                        <input :type="showNew ? 'text' : 'password'"
                               id="new_password_input"
                               name="password"
                               x-model="newPassword"
                               autocomplete="new-password"
                               minlength="8"
                               required
                               placeholder="কমপক্ষে ৮ অক্ষরের নতুন পাসওয়ার্ড দিন"
                               class="w-full pl-4 pr-12 py-3 rounded-2xl bg-slate-50 border-2 {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-200 focus:border-pink-500 focus:bg-white' }} text-sm font-bold text-slate-900 outline-none transition-all">
                        <button type="button"
                                @click="showNew = !showNew"
                                aria-label="Toggle new password visibility"
                                class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 transition-colors">
                            <svg x-show="!showNew" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showNew" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-[11px] font-bold text-rose-600">{{ $message }}</p>
                    @enderror

                    <!-- Live Password Strength Bar -->
                    <div x-show="newPassword.length > 0" x-cloak class="pt-1 space-y-1.5">
                        <div class="flex items-center justify-between text-[11px] font-extrabold">
                            <span class="text-slate-500">পাসওয়ার্ডের শক্তি (Strength):</span>
                            <span :class="strengthTextClass" x-text="strengthLabel"></span>
                        </div>
                        <div class="grid grid-cols-4 gap-1.5 h-1.5">
                            <div class="rounded-full transition-colors duration-300" :class="strengthScore >= 1 ? strengthBarClass : 'bg-slate-200'"></div>
                            <div class="rounded-full transition-colors duration-300" :class="strengthScore >= 2 ? strengthBarClass : 'bg-slate-200'"></div>
                            <div class="rounded-full transition-colors duration-300" :class="strengthScore >= 3 ? strengthBarClass : 'bg-slate-200'"></div>
                            <div class="rounded-full transition-colors duration-300" :class="strengthScore >= 4 ? strengthBarClass : 'bg-slate-200'"></div>
                        </div>
                    </div>
                </div>

                <!-- 3. Confirm New Password -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <label for="password_confirmation" class="block text-xs font-extrabold text-slate-800">
                            নতুন পাসওয়ার্ড নিশ্চিত করুন (Confirm Password) <span class="text-pink-600">*</span>
                        </label>
                        <template x-if="confirmPassword.length > 0">
                            <span class="text-[11px] font-extrabold"
                                  :class="newPassword === confirmPassword ? 'text-emerald-600' : 'text-rose-600'"
                                  x-text="newPassword === confirmPassword ? '✓ পাসওয়ার্ড মিলেছে' : '✕ পাসওয়ার্ড মিলছে না'">
                            </span>
                        </template>
                    </div>
                    <div class="relative">
                        <input :type="showConfirm ? 'text' : 'password'"
                               id="password_confirmation"
                               name="password_confirmation"
                               x-model="confirmPassword"
                               autocomplete="new-password"
                               minlength="8"
                               required
                               placeholder="নতুন পাসওয়ার্ডটি আবার লিখুন"
                               class="w-full pl-4 pr-12 py-3 rounded-2xl bg-slate-50 border-2 border-slate-200 focus:border-pink-500 focus:bg-white text-sm font-bold text-slate-900 outline-none transition-all">
                        <button type="button"
                                @click="showConfirm = !showConfirm"
                                aria-label="Toggle confirm password visibility"
                                class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 transition-colors">
                            <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showConfirm" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Live Requirement Checklist -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs font-bold">
                    <div class="flex items-center gap-2" :class="newPassword.length >= 8 ? 'text-emerald-700' : 'text-slate-500'">
                        <span class="w-4 h-4 rounded-full flex items-center justify-center text-[10px]" :class="newPassword.length >= 8 ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-600'">✓</span>
                        <span>কমপক্ষে ৮ অক্ষর (8+ characters)</span>
                    </div>
                    <div class="flex items-center gap-2" :class="/[A-Z]/.test(newPassword) && /[a-z]/.test(newPassword) ? 'text-emerald-700' : 'text-slate-500'">
                        <span class="w-4 h-4 rounded-full flex items-center justify-center text-[10px]" :class="/[A-Z]/.test(newPassword) && /[a-z]/.test(newPassword) ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-600'">✓</span>
                        <span>বড় ও ছোট হাতের অক্ষর</span>
                    </div>
                    <div class="flex items-center gap-2" :class="/[0-9]/.test(newPassword) ? 'text-emerald-700' : 'text-slate-500'">
                        <span class="w-4 h-4 rounded-full flex items-center justify-center text-[10px]" :class="/[0-9]/.test(newPassword) ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-600'">✓</span>
                        <span>সংখ্যা (0-9) ব্যবহার করুন</span>
                    </div>
                    <div class="flex items-center gap-2" :class="/[^A-Za-z0-9]/.test(newPassword) ? 'text-emerald-700' : 'text-slate-500'">
                        <span class="w-4 h-4 rounded-full flex items-center justify-center text-[10px]" :class="/[^A-Za-z0-9]/.test(newPassword) ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-600'">✓</span>
                        <span>স্পেশাল চিহ্ন (@ # $ %)</span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <p class="text-[11px] text-slate-500 font-medium">
                        পাসওয়ার্ড পরিবর্তন করলে সেশন সুরক্ষিতভাবে রিফ্রেশ হবে।
                    </p>
                    <button type="submit"
                            class="px-7 py-3.5 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-xs sm:text-sm shadow-lg shadow-pink-500/25 transition-all hover:scale-[1.02] flex items-center justify-center gap-2 shrink-0 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>পাসওয়ার্ড আপডেট করুন</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Right: Account Identity & Security Best Practices (5 Cols) -->
        <div class="lg:col-span-5 space-y-6">

            <!-- Logged-in Admin Card -->
            <div class="bg-gradient-to-br from-[#0A1128] via-[#141E38] to-[#0A1128] rounded-3xl p-6 sm:p-7 text-white border border-slate-800 shadow-xl space-y-5">
                <div class="flex items-center gap-4">
                    @if($user->avatar)
                        <img src="{{ str_starts_with($user->avatar, 'http') ? $user->avatar : asset(ltrim($user->avatar, '/')) }}"
                             alt="{{ $user->name }}"
                             class="w-14 h-14 rounded-2xl object-cover border-2 border-pink-500 shadow-md shrink-0">
                    @else
                        <div class="w-14 h-14 rounded-2xl bg-pink-600 text-white flex items-center justify-center font-heading font-black text-xl border-2 border-pink-400 shadow-md shrink-0">
                            {{ strtoupper(substr($user->name ?? 'A', 0, 2)) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-pink-500/20 border border-pink-500/40 text-pink-300 text-[10px] font-black uppercase tracking-wider">
                            {{ $roleLabel }}
                        </span>
                        <h3 class="font-heading font-black text-lg text-white truncate mt-1">{{ $user->name }}</h3>
                        <p class="text-xs text-slate-300 truncate">{{ $user->email }}</p>
                    </div>
                </div>

                <div class="pt-4 border-t border-white/10 space-y-2.5 text-xs">
                    <div class="flex items-center justify-between text-slate-300">
                        <span>অ্যাকাউন্ট স্ট্যাটাস</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 font-black text-[11px]">Active &amp; Verified</span>
                    </div>
                    <div class="flex items-center justify-between text-slate-300">
                        <span>সর্বশেষ অ্যাকাউন্ট আপডেট</span>
                        <span class="font-mono font-bold text-white">{{ $user->updated_at ? $user->updated_at->format('d M Y, h:i A') : 'N/A' }}</span>
                    </div>
                </div>
            </div>

            <!-- Security Advice Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-sm space-y-4">
                <h3 class="font-heading font-black text-base text-slate-950 flex items-center gap-2">
                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span>অ্যাকাউন্ট সুরক্ষা নির্দেশিকা</span>
                </h3>
                <ul class="space-y-3 text-xs text-slate-600 leading-relaxed">
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-pink-50 text-pink-600 font-black flex items-center justify-center shrink-0 mt-0.5">১</span>
                        <span>অন্য কোনো ওয়েবসাইটে ব্যবহৃত পুরোনো পাসওয়ার্ড অ্যাডমিন প্যানেলে ব্যবহার করবেন না।</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-pink-50 text-pink-600 font-black flex items-center justify-center shrink-0 mt-0.5">২</span>
                        <span>পাসওয়ার্ড আপডেট করার সাথে সাথে আপনার পূর্ববর্তী Remember-Me টোকেনগুলো নিরাপদভাবে বাতিল হয়ে যায়।</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-pink-50 text-pink-600 font-black flex items-center justify-center shrink-0 mt-0.5">৩</span>
                        <span>মোবাইল নম্বর বা প্রোফাইল ছবি পরিবর্তন করতে চাইলে উপরে প্রোফাইল কার্ডে ক্লিক করুন।</span>
                    </li>
                </ul>
            </div>

        </div>

    </div>

</div>

<script>
function adminPasswordSecurity() {
    return {
        showCurrent: false,
        showNew: false,
        showConfirm: false,
        newPassword: '',
        confirmPassword: '',
        get strengthScore() {
            const p = this.newPassword || '';
            if (!p) return 0;
            let score = 0;
            if (p.length >= 8) score++;
            if (/[a-z]/.test(p) && /[A-Z]/.test(p)) score++;
            if (/[0-9]/.test(p)) score++;
            if (/[^A-Za-z0-9]/.test(p)) score++;
            return Math.max(1, score);
        },
        get strengthLabel() {
            return ['দুর্বল (Weak)', 'দুর্বল (Weak)', 'মোটামুটি (Fair)', 'ভালো (Good)', 'খুব শক্তিশালী (Strong)'][this.strengthScore];
        },
        get strengthBarClass() {
            return ['bg-slate-200', 'bg-rose-500', 'bg-amber-500', 'bg-blue-500', 'bg-emerald-500'][this.strengthScore];
        },
        get strengthTextClass() {
            return ['text-slate-500', 'text-rose-600', 'text-amber-600', 'text-blue-600', 'text-emerald-600'][this.strengthScore];
        }
    };
}
</script>
@endsection
