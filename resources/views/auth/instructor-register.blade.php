@extends('layouts.app')

@section('title', 'Instructor & Mentor Sign Up — Morning-IT')
@section('meta_description', 'Apply as a course instructor and mentor at Morning-IT. Host live classes, publish structured courses, and guide ambitious students.')

@section('content')
<section class="py-12 md:py-16 bg-white" x-data="{ 
    countryCode: '+880', 
    whatsappRaw: '{{ old('whatsapp', old('phone', '')) }}',
    showPass: false, 
    showConfirm: false,
    
    get cleanWhatsapp() {
        let raw = (this.whatsappRaw || '').trim();
        let cleaned = raw.replace(/[\s\.\,\-_\(\)\/]/g, '').replace(/[^0-9+]/g, '');
        if (!cleaned) return '';
        if (cleaned.startsWith('+')) {
            return '+' + cleaned.substring(1).replace(/[^0-9]/g, '');
        }
        if (cleaned.startsWith('880')) {
            return '+' + cleaned;
        }
        if (cleaned.startsWith('01')) {
            return '+880' + cleaned.substring(1);
        }
        let dial = this.countryCode.replace(/[^0-9]/g, '');
        return '+' + dial + cleaned.replace(/^0+/, '');
    },

    sanitizeInput(e) {
        this.whatsappRaw = this.whatsappRaw.replace(/[\s\.\,\-_\(\)\/]/g, '').replace(/[^0-9+]/g, '');
    }
}">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            
            <!-- Left: Instructor Value Proposition Banner (5 Cols) -->
            <div class="lg:col-span-5 space-y-6">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-slate-200 aspect-[4/4] bg-slate-900 group">
                    <img src="{{ asset('images/auth-students.jpg') }}" alt="Morning-IT Mentor Panel" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent flex flex-col justify-end p-6 sm:p-8 text-white">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black uppercase bg-[#E11D74] text-white w-fit mb-3">
                            <span>🎓 Join Mentor Faculty</span>
                        </span>
                        <h3 class="font-heading font-black text-xl sm:text-2xl leading-tight">
                            আপনার স্কিল ও অভিজ্ঞতা ছড়িয়ে দিন হাজারো শিক্ষার্থীর মাঝে
                        </h3>
                        <p class="text-xs text-slate-300 mt-2">
                            মর্নিং-আইটি প্ল্যাটফর্মে আপনার নিজস্ব কোর্স পাবলিশ করুন, লাইভ ক্লাস পরিচালনা করুন এবং সম্মানী উপার্জন করুন।
                        </p>
                    </div>

                    <!-- Top Right Morning-IT Official Logo Overlay -->
                    <div class="absolute top-5 right-5 bg-white/90 backdrop-blur-md px-3.5 py-1.5 rounded-2xl shadow-lg border border-white/40">
                        <img src="{{ asset('images/logo.png') }}?v=4" alt="Morning-IT Logo" class="h-6 w-auto object-contain">
                    </div>
                </div>

                <!-- Instructor Benefits Highlights -->
                <div class="bg-slate-50 rounded-3xl p-6 border border-slate-200/80 space-y-3.5">
                    <h4 class="font-heading font-extrabold text-sm text-slate-900 flex items-center gap-2">
                        <span class="text-pink-600">✦</span> ইন্সট্রাক্টর অ্যাকাউন্টের সুবিধাসমূহ
                    </h4>
                    <ul class="space-y-2 text-xs text-slate-600 font-medium">
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold shrink-0">✓</span>
                            <span>নিজের কোর্স ড্যাশবোর্ড থেকে পূর্ণাঙ্গ কারিকুলাম ও কোর্স তৈরির সুবিধা।</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold shrink-0">✓</span>
                            <span>অ্যাডমিন রিভিউ ও অ্যাপ্রুভালের মাধ্যমে কোর্স ফ্রন্টএন্ডে প্রদর্শিত হওয়া।</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold shrink-0">✓</span>
                            <span>স্টুডেন্টদের অ্যাফিলিয়েট প্রোগ্রামে আপনার কোর্স স্বয়ংক্রিয়ভাবে যুক্ত হওয়া।</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Right: Clean Instructor Application Form (7 Cols) -->
            <div class="lg:col-span-7 space-y-6 max-w-xl">
                
                <div class="space-y-1.5">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-black uppercase bg-purple-50 text-purple-700 border border-purple-200">
                        <span>👨‍🏫 Instructor Registration</span>
                    </div>
                    <h1 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-950 tracking-tight">
                        ইন্সট্রাক্টর সাইন আপ
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500">মর্নিং-আইটি শিক্ষক প্যানেলে যুক্ত হতে নিচের তথ্যগুলো নির্ভুলভাবে পূরণ করুন।</p>
                </div>

                <!-- Admin Approval Notice Banner -->
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-start gap-3">
                    <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <strong class="font-bold block">অ্যাডমিন অনুমোদন প্রক্রিয়া:</strong>
                        রেজিস্ট্রেশনের পর আপনার আবেদনটি অ্যাডমিন পর্যালোচনায় যাবে। অ্যাডমিন অনুমোদন (Approve) সম্পন্ন করার সাথে সাথে আপনি ড্যাশবোর্ডে লগইন করে কোর্স তৈরি করতে পারবেন।
                    </div>
                </div>

                @if($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold space-y-1">
                    @foreach($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('instructor.register.submit') }}" class="space-y-4">
                    @csrf

                    <!-- Full Name -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">ইন্সট্রাক্টরের পূর্ণ নাম <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="যেমন: Engr. Mahfuzur Rahman"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-purple-500 transition-all">
                    </div>

                    <!-- Email Address -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">ইমেইল এড্রেস <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="your.email@example.com"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-purple-500 transition-all">
                    </div>

                    <!-- WhatsApp / Phone with Auto-Normalization -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">
                            মোবাইল / হোয়াটসঅ্যাপ নাম্বার <span class="text-rose-500">*</span>
                        </label>
                        
                        <div class="flex rounded-xl bg-slate-50/70 border border-slate-200 overflow-hidden focus-within:border-purple-500 focus-within:bg-white transition-all">
                            <select x-model="countryCode" name="country_code" 
                                    class="bg-slate-100/90 border-r border-slate-200 px-3 py-3 text-xs font-mono font-bold text-slate-700 focus:outline-none cursor-pointer">
                                <option value="+880">🇧🇩 BD (+880)</option>
                                <option value="+91">🇮🇳 IN (+91)</option>
                                <option value="+1">🇺🇸 US (+1)</option>
                                <option value="+44">🇬🇧 UK (+44)</option>
                                <option value="+971">🇦🇪 UAE (+971)</option>
                                <option value="+966">🇸🇦 KSA (+966)</option>
                            </select>

                            <input type="tel" 
                                   name="whatsapp" 
                                   x-model="whatsappRaw"
                                   @input="sanitizeInput($event)"
                                   placeholder="017XXXXXXXX বা +88017XXXXXXXX" 
                                   required 
                                   class="w-full px-4 py-3 text-sm text-slate-900 bg-transparent focus:outline-none font-mono">
                        </div>

                        <!-- Live Normalized Preview -->
                        <div class="flex items-center justify-between text-[11px] text-slate-500 px-1" x-show="cleanWhatsapp">
                            <span>সিস্টেমে সংরক্ষিত হবে:</span>
                            <span class="font-mono font-bold text-purple-700 bg-purple-50 px-2 py-0.5 rounded border border-purple-200" x-text="cleanWhatsapp"></span>
                        </div>
                    </div>

                    <!-- Professional Headline / Specialization -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">
                            প্রফেশনাল পদবী ও বিশেষজ্ঞতা (Headline) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="headline" value="{{ old('headline') }}" required placeholder="যেমন: Senior Full-Stack Laravel Developer & DevOps Engineer"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-purple-500 transition-all">
                    </div>

                    <!-- Professional Bio / Experience -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">
                            অভিজ্ঞতা ও সংক্ষিপ্ত পরিচিতি (Bio) <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="bio" rows="3" required placeholder="আপনার কাজের ক্ষেত্র, অভিজ্ঞতা ও শিক্ষার্থীদের জন্য আপনার প্রস্তাবিত বিষয়াবলি সংক্ষেপে লিখুন..."
                                  class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-purple-500 transition-all">{{ old('bio') }}</textarea>
                    </div>

                    <!-- Password & Confirm Password -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700 block">লগইন পাসওয়ার্ড <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <input :type="showPass ? 'text' : 'password'" name="password" required 
                                       class="w-full px-4 py-3 pr-10 rounded-xl bg-slate-50/70 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-purple-500 transition-all">
                                <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                                    <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700 block">পাসওয়ার্ড নিশ্চিত করুন <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" required 
                                       class="w-full px-4 py-3 pr-10 rounded-xl bg-slate-50/70 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-purple-500 transition-all">
                                <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                                    <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Application Button -->
                    <button type="submit" 
                            class="w-full py-4 rounded-full bg-gradient-to-r from-purple-700 to-indigo-700 hover:from-purple-800 hover:to-indigo-800 text-white font-extrabold text-sm shadow-xl shadow-purple-500/25 hover:scale-[1.01] transition-all flex items-center justify-center gap-2">
                        <span>ইন্সট্রাক্টর অ্যাকাউন্ট আবেদন সম্পন্ন করুন</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </form>

                <!-- Footer Navigation -->
                <div class="text-center pt-2 space-y-2">
                    <p class="text-xs text-slate-600">
                        ইতিমধ্যে অ্যাকাউন্ট আছে? <a href="{{ route('login') }}" class="text-purple-700 font-bold hover:underline">লগইন করুন</a>
                    </p>
                    <p class="text-xs text-slate-500">
                        শিক্ষার্থী হিসেবে রেজিস্ট্রেশন করতে চান? <a href="{{ route('register') }}" class="text-pink-600 font-bold hover:underline">শিক্ষার্থী সাইন আপ</a>
                    </p>
                </div>

            </div>

        </div>

    </div>
</section>
@endsection
