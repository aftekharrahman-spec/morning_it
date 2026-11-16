@extends('layouts.admin')

@section('title', 'Website Visual Editor & Section Manager — Morning-IT Admin')

@section('content')
<div class="space-y-8 max-w-7xl mx-auto" x-data="adminContentManager()">

    <!-- Top Master Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider">
                <span>Admin</span>
                <span>/</span>
                <span class="text-pink-600">Visual Customizer & CMS</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">Website Visual Editor & Section Manager</h1>
            <p class="text-xs sm:text-sm text-slate-500">অন-পেজ ভিজ্যুয়াল এডিটর চালু করে সরাসরি ওয়েবসাইটে যেকোনো টেক্সট, ফটো ও সেকশন পরিবর্তন করুন।</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}?editor=1" target="_blank" 
               class="px-6 py-3.5 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-xs shadow-lg shadow-pink-500/25 transition-all transform hover:scale-105 flex items-center gap-2">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                <span>Launch Homepage Visual Editor</span>
            </a>
        </div>
    </div>

    <!-- 6 Page Visual Editor Launch Cards Grid -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="font-heading font-black text-lg text-slate-950">পেইজভিত্তিক ভিজ্যুয়াল এডিটর লঞ্চার</h3>
            <span class="text-xs text-slate-400 font-medium">ক্লিক করে সরাসরি ওই পেইজের এডিটর চালু করুন</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            
            <!-- Card 1: Homepage -->
            <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm hover:border-pink-500 hover:shadow-xl transition-all space-y-4 flex flex-col justify-between group">
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-2xl bg-pink-50 text-pink-600 flex items-center justify-center font-black group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-pink-100 text-pink-800">
                            ১২টি সেকশন
                        </span>
                    </div>
                    <h4 class="font-heading font-black text-base text-slate-950 group-hover:text-pink-600 transition-colors">
                        Homepage (মূল ওয়েবসাইট)
                    </h4>
                    <p class="text-xs text-slate-500">
                        হিরো ব্যানার, স্কিল ট্র্যাকস, ফ্ল্যাগশিপ কোর্স, সেমিনার ও রিভিউ সরাসরি এডিট করুন।
                    </p>
                </div>
                <div class="space-y-2">
                    <a href="{{ route('admin.promotional-banners.index') }}" 
                       class="w-full py-2.5 rounded-xl bg-gradient-to-r from-pink-500 to-rose-500 hover:from-pink-600 hover:to-rose-600 text-white font-bold text-xs text-center transition-all flex items-center justify-center gap-2 shadow-sm">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>প্রমোশনাল ব্যানারসমূহ ম্যানেজ করুন ({{ \App\Models\PromotionalBanner::count() }}) →</span>
                    </a>
                    <a href="{{ route('admin.reviews.index') }}" 
                       class="w-full py-2.5 rounded-xl bg-pink-50 hover:bg-pink-100 text-pink-700 font-bold text-xs text-center transition-all flex items-center justify-center gap-2">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span>Google, Facebook ও Trustpilot রিভিউ ম্যানেজ করুন →</span>
                    </a>
                    <a href="{{ route('home') }}?editor=1" target="_blank" 
                       class="w-full py-2.5 rounded-xl bg-slate-900 hover:bg-pink-600 text-white font-bold text-xs text-center transition-all flex items-center justify-center gap-2">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        <span>অন-পেজ এডিটর চালু করুন →</span>
                    </a>
                </div>
            </div>

            <!-- Card 2: Services -->
            <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm hover:border-pink-500 hover:shadow-xl transition-all space-y-4 flex flex-col justify-between group">
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-black group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-blue-100 text-blue-800">
                            {{ \App\Models\AgencyService::count() }} টি সার্ভিস
                        </span>
                    </div>
                    <h4 class="font-heading font-black text-base text-slate-950 group-hover:text-pink-600 transition-colors">
                        Services Catalog (সার্ভিস ক্যাটালগ ও নতুন সার্ভিস)
                    </h4>
                    <p class="text-xs text-slate-500">
                        ওয়েব ডেভেলপমেন্ট, গ্রাফিক্স ডিজাইন, ডিজিটাল মার্কেটিং ইত্যাদি নতুন সার্ভিস তৈরি ও বিবরণ পরিবর্তন করুন।
                    </p>
                </div>
                <div class="space-y-2">
                    <a href="{{ route('admin.agency-services.index') }}" 
                       class="w-full py-3 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-bold text-xs text-center transition-all flex items-center justify-center gap-2 shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>সার্ভিসসমূহ এডিট ও নতুন সার্ভিস যোগ করুন →</span>
                    </a>
                    <a href="{{ route('services') }}?editor=1" target="_blank" 
                       class="w-full py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs text-center transition-all flex items-center justify-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        <span>অন-পেজ ভিজ্যুয়াল এডিটর</span>
                    </a>
                </div>
            </div>

            <!-- Card 3: About Us -->
            <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm hover:border-pink-500 hover:shadow-xl transition-all space-y-4 flex flex-col justify-between group">
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center font-black group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-amber-100 text-amber-800">
                            ৬টি সেকশন
                        </span>
                    </div>
                    <h4 class="font-heading font-black text-base text-slate-950 group-hover:text-pink-600 transition-colors">
                        About Us (প্রতিষ্ঠান পরিচিতি)
                    </h4>
                    <p class="text-xs text-slate-500">
                        আমাদের লক্ষ্য, ভিশন, চাঁপাইনবাবগঞ্জ ক্যাম্পাস পরিচিতি ও ফাউন্ডার বার্তা এডিট করুন।
                    </p>
                </div>
                <a href="{{ route('about') }}?editor=1" target="_blank" 
                   class="w-full py-3 rounded-xl bg-slate-900 hover:bg-pink-600 text-white font-bold text-xs text-center transition-all flex items-center justify-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    <span>এডিটর চালু করুন →</span>
                </a>
            </div>

            <!-- Card 4: Courses -->
            <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm hover:border-pink-500 hover:shadow-xl transition-all space-y-4 flex flex-col justify-between group">
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800">
                            ফ্ল্যাগশিপ কোর্স
                        </span>
                    </div>
                    <h4 class="font-heading font-black text-base text-slate-950 group-hover:text-pink-600 transition-colors">
                        Courses Catalog (অল ইন ওয়ান)
                    </h4>
                    <p class="text-xs text-slate-500">
                        অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স (৳ ২১,০০০) সিলেবাস, ফিচার ও কারিকুলাম পেজ।
                    </p>
                </div>
                <a href="{{ route('courses.index') }}?editor=1" target="_blank" 
                   class="w-full py-3 rounded-xl bg-slate-900 hover:bg-pink-600 text-white font-bold text-xs text-center transition-all flex items-center justify-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    <span>এডিটর চালু করুন →</span>
                </a>
            </div>


            <!-- Card 6: Contact -->
            <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm hover:border-pink-500 hover:shadow-xl transition-all space-y-4 flex flex-col justify-between group">
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center font-black group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-rose-100 text-rose-800">
                            যোগাযোগ ও ক্যাম্পাস
                        </span>
                    </div>
                    <h4 class="font-heading font-black text-base text-slate-950 group-hover:text-pink-600 transition-colors">
                        Contact Page (যোগাযোগ ও লোকেশন)
                    </h4>
                    <p class="text-xs text-slate-500">
                        ক্যাম্পাস ঠিকানা, হটলাইন ফোন নম্বর, সময়সূচি ও ইনকোয়ারি ফর্ম।
                    </p>
                </div>
                <div class="space-y-2">
                    <a href="{{ route('admin.map.index') }}" 
                       class="w-full py-2.5 rounded-xl bg-gradient-to-r from-[#E11D74] to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white font-bold text-xs text-center transition-all flex items-center justify-center gap-2 shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>ইন্টারেক্টিভ ম্যাপ স্টুডিও খুলুন →</span>
                    </a>
                    <a href="{{ route('contact') }}?editor=1" target="_blank" 
                       class="w-full py-2.5 rounded-xl bg-slate-900 hover:bg-pink-600 text-white font-bold text-xs text-center transition-all flex items-center justify-center gap-2">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        <span>অন-পেজ এডিটর চালু করুন →</span>
                    </a>
                </div>
            </div>

            <!-- Card 5: Footer & Tech Hub -->
            <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm hover:border-pink-500 hover:shadow-xl transition-all space-y-4 flex flex-col justify-between group">
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-black group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-indigo-100 text-indigo-800">
                            ফুটার ও ক্যাম্পাস
                        </span>
                    </div>
                    <h4 class="font-heading font-black text-base text-slate-950 group-hover:text-pink-600 transition-colors">
                        Footer & Tech Hub (ফুটার ও ব্র্যান্ডিং)
                    </h4>
                    <p class="text-xs text-slate-500">
                        ব্র্যান্ডিং বিবরণ, কোর ট্র্যাকস কলাম কন্ট্রোল এবং টেক হাব ক্যাম্পাস ঠিকানা।
                    </p>
                </div>
                <button type="button" @click="activeTab = 'footer'" 
                   class="w-full py-3 rounded-xl bg-slate-900 hover:bg-pink-600 text-white font-bold text-xs text-center transition-all flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span>ফুটার সেটিংস এডিট করুন →</span>
                </button>
            </div>

            <!-- Card 7: Blog & Knowledge Base -->
            <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm hover:border-pink-500 hover:shadow-xl transition-all space-y-4 flex flex-col justify-between group">
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-2xl bg-pink-50 text-pink-600 flex items-center justify-center font-black group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-pink-100 text-pink-800">
                            {{ \App\Models\BlogPost::count() }} টি আর্টিকেল
                        </span>
                    </div>
                    <h4 class="font-heading font-black text-base text-slate-950 group-hover:text-pink-600 transition-colors">
                        Blog & Articles (ব্লগ পোস্ট ও আর্টিকেল)
                    </h4>
                    <p class="text-xs text-slate-500">
                        নতুন ব্লগ পোস্ট তৈরি করুন, শিরোনাম, ছবি ও কন্টেন্ট এডিট করুন এবং লাইভ পাবলিশ নিয়ন্ত্রণ করুন।
                    </p>
                </div>
                <a href="{{ route('admin.blogs.index') }}" 
                   class="w-full py-3 rounded-xl bg-[#E11D74] hover:bg-pink-700 text-white font-bold text-xs text-center transition-all flex items-center justify-center gap-2 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span>ব্লগ আর্টিকেল ম্যানেজ করুন →</span>
                </a>
            </div>

            <!-- Card 8: Tracking & Analytics (Live Connection Test) -->
            <div class="p-6 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm hover:border-amber-500 hover:shadow-xl transition-all space-y-4 flex flex-col justify-between group">
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center font-black group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black {{ ($settings['google_analytics_enabled'] ?? '0') === '1' || ($settings['facebook_pixel_enabled'] ?? '0') === '1' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                            {{ ($settings['google_analytics_enabled'] ?? '0') === '1' || ($settings['facebook_pixel_enabled'] ?? '0') === '1' ? 'ট্র্যাকিং অ্যাক্টিভ' : 'সেটআপ প্রয়োজন' }}
                        </span>
                    </div>
                    <h4 class="font-heading font-black text-base text-slate-950 group-hover:text-amber-600 transition-colors">
                        Tracking & Analytics (অ্যানালিটিক্স ও পিক্সেল)
                    </h4>
                    <p class="text-xs text-slate-500">
                        Google Analytics 4, Meta Facebook Pixel, GTM ও Search Console আইডি সেট করুন এবং লাইভ টেস্ট ইভেন্ট পাঠিয়ে নিশ্চিত হোন।
                    </p>
                </div>
                <button type="button" @click="activeTab = 'tracking'" 
                   class="w-full py-3 rounded-xl bg-gradient-to-r from-slate-900 to-amber-950 hover:from-black hover:to-amber-900 text-white font-bold text-xs text-center transition-all flex items-center justify-center gap-2 cursor-pointer shadow-sm">
                    <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    <span>আইডি টেস্ট ও কনফিগার করুন →</span>
                </button>
            </div>

        </div>
    </div>

    <!-- Quick Section Visibility Switches (1-Click Toggle Hub) -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/90 shadow-sm space-y-6">
        
        <div class="space-y-4 border-b border-slate-100 pb-5">
            <div>
                <h3 class="font-heading font-black text-xl text-slate-950">সেকশন ভিজিবিলিটি কন্ট্রোল (1-Click On/Off)</h3>
                <p class="text-xs text-slate-500 mt-0.5">যেকোনো সেকশন ওয়েবসাইটে দেখানো বা হাইড করে রাখার জন্য টগল করুন। ট্যাব নির্বাচন করে সেই পেইজের সেকশনগুলো এডিট করুন।</p>
            </div>

            <!-- Tab Switcher (Full width, responsive flex-wrap so no button is ever truncated) -->
            <div class="flex flex-wrap items-center gap-2 p-1.5 rounded-2xl bg-slate-100 border border-slate-200/80 text-xs font-bold">
                <button type="button" @click="activeTab = 'home'" 
                        :class="activeTab === 'home' ? 'bg-white text-pink-600 shadow-sm border border-slate-200/60' : 'text-slate-600 hover:text-slate-950 hover:bg-slate-200/60'"
                        class="px-4 py-2.5 rounded-xl transition-all flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Homepage (13টি সেকশন)</span>
                </button>
                <button type="button" @click="activeTab = 'services'" 
                        :class="activeTab === 'services' ? 'bg-white text-pink-600 shadow-sm border border-slate-200/60' : 'text-slate-600 hover:text-slate-950 hover:bg-slate-200/60'"
                        class="px-4 py-2.5 rounded-xl transition-all flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>Services (৫টি সেকশন)</span>
                </button>
                <button type="button" @click="activeTab = 'about'" 
                        :class="activeTab === 'about' ? 'bg-white text-pink-600 shadow-sm border border-slate-200/60' : 'text-slate-600 hover:text-slate-950 hover:bg-slate-200/60'"
                        class="px-4 py-2.5 rounded-xl transition-all flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span>About Us (৬টি সেকশন)</span>
                </button>
                <button type="button" @click="activeTab = 'contact'" 
                        :class="activeTab === 'contact' ? 'bg-white text-pink-600 shadow-sm border border-slate-200/60' : 'text-slate-600 hover:text-slate-950 hover:bg-slate-200/60'"
                        class="px-4 py-2.5 rounded-xl transition-all flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>Contact Us (যোগাযোগ)</span>
                </button>
                <button type="button" @click="activeTab = 'footer'" 
                        :class="activeTab === 'footer' ? 'bg-white text-pink-600 shadow-sm border border-slate-200/60' : 'text-slate-600 hover:text-slate-950 hover:bg-slate-200/60'"
                        class="px-4 py-2.5 rounded-xl transition-all flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Footer & Tech Hub (ফুটার)</span>
                </button>
                <button type="button" @click="activeTab = 'tracking'" 
                        :class="activeTab === 'tracking' ? 'bg-white text-amber-600 shadow-sm border border-slate-200/60' : 'text-slate-600 hover:text-slate-950 hover:bg-slate-200/60'"
                        class="px-4 py-2.5 rounded-xl transition-all flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Tracking & Analytics (টেস্ট ও ট্র্যাকিং)</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800">Live Test</span>
                </button>
            </div>
        </div>

        <!-- Tab 1: Homepage Sections (13) & Flagship Course Editor -->
        <div x-show="activeTab === 'home'" class="space-y-8">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @php
                $homeSections = [
                    ['key' => 'section_hero_enabled', 'title' => '১. হিরো ব্যানার ও সার্চ বার', 'id' => '#hero'],
                    ['key' => 'section_lab_enabled', 'title' => '২. কম্পিউটার ল্যাব ও ওয়ার্কস্টেশন', 'id' => '#lab'],
                    ['key' => 'section_categories_enabled', 'title' => '৩. ৬টি কোর স্কিল ট্র্যাকস', 'id' => '#categories'],
                    ['key' => 'section_popular_courses_enabled', 'title' => '৪. অল ইন ওয়ান ফ্ল্যাগশিপ কোর্স', 'id' => '#courses'],
                    ['key' => 'section_feedback_enabled', 'title' => '৫. শিক্ষার্থী ভিডিও ফিডব্যাক', 'id' => '#feedback'],
                    ['key' => 'section_seminars_enabled', 'title' => '৬. ফ্রি সেমিনার ও লাইভ সেশন', 'id' => '#seminars'],
                    ['key' => 'section_success_enabled', 'title' => '৭. শিক্ষার্থী রিভিউ ও সাকসেস গল্প', 'id' => '#success'],
                    ['key' => 'section_admission_banner_enabled', 'title' => '৮. সরাসরি এডমিশন ব্যানার', 'id' => '#admission'],
                    ['key' => 'section_blog_enabled', 'title' => '৯. টিউটোরিয়াল ও ব্লগ আর্টিকেলস', 'id' => '#blog'],
                    ['key' => 'section_partners_enabled', 'title' => '১০. পার্টনার ও রিক্রুটার কোম্পানি (Working With)', 'id' => '#partners'],
                    ['key' => 'section_training_partners_enabled', 'title' => '১১. ট্রেনিং পার্টনার্স ও মার্কেটপ্লেস (Training with)', 'id' => '#training_partners'],
                    ['key' => 'section_scholarship_enabled', 'title' => '১২. বিশেষ ভর্তি ছাড় ও ডিসকাউন্ট', 'id' => '#scholarship'],
                    ['key' => 'section_newsletter_enabled', 'title' => '১৩. ক্যারিয়ার নিউজলেটার সাইনআপ', 'id' => '#newsletter'],
                ];
                @endphp

                @foreach($homeSections as $sec)
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3 hover:bg-white hover:shadow-sm transition-all">
                    <div class="min-w-0">
                        <p class="font-bold text-xs text-slate-900 truncate">{{ $sec['title'] }}</p>
                        <span class="text-[10px] text-slate-400 font-mono">{{ $sec['id'] }}</span>
                    </div>
                    <button type="button" @click="toggle('{{ $sec['key'] }}')" 
                            :disabled="toggling['{{ $sec['key'] }}']"
                            :class="states['{{ $sec['key'] }}'] ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : 'bg-rose-50 text-rose-700 border-rose-300'"
                            class="px-3 py-1.5 rounded-full text-xs font-black border flex items-center gap-1.5 shrink-0 transition-all">
                        <span class="w-2 h-2 rounded-full" :class="states['{{ $sec['key'] }}'] ? 'bg-emerald-500' : 'bg-rose-500'"></span>
                        <span x-text="states['{{ $sec['key'] }}'] ? 'চালু (On)' : 'বন্ধ (Off)'"></span>
                    </button>
                </div>
                @endforeach
            </div>

            <!-- Section 0: Hero Showcase Video, Banner & Headlines Manager -->
            <div class="p-6 sm:p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-6"
                 x-data="{
                     hero_type: {{ json_encode($settings['hero_media_type'] ?? 'video') }},
                     hero_video: {{ json_encode($settings['hero_media_video'] ?? '/videos/micro-jobs-promo-video.mp4') }},
                     hero_image: {{ json_encode($settings['hero_image_url'] ?? '/images/hero-real-students.jpg') }},
                     hero_badge: {{ json_encode($settings['hero_badge_text'] ?? 'ADMISSION OPEN — 2026-27') }},
                     h1: {{ json_encode($settings['hero_headline_1'] ?? 'Looking For') }},
                     h2: {{ json_encode($settings['hero_headline_2'] ?? 'Best IT Course') }},
                     h3: {{ json_encode($settings['hero_headline_3'] ?? 'In Rajshahi, Chapainawabganj?') }},
                     h_sub: {{ json_encode($settings['hero_subtitle'] ?? 'Master in-demand freelancing & IT skills in Chapainawabganj Sadar & Online from Morning-IT with 100% practical project training.') }},
                     uploadingHeroVideo: false,
                     uploadingHeroImage: false
                 }">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-200/80">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-[#E11D74] to-amber-500 text-white flex items-center justify-center font-black shadow-lg shadow-pink-500/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-heading font-black text-lg text-slate-950">কার্ড ০: হিরো সেকশন ভিডিও, ব্যানার ও হেডলাইন (Hero Showcase Video Manager)</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-pink-100 text-pink-700">#hero</span>
                            </div>
                            <p class="text-xs text-slate-500">হোমপেজের একদম উপরের ডান পাশের প্রধান ভিজ্যুয়াল কার্ডে ভিডিও বা ছবি এখান থেকে ১ ক্লিকেই আপলোড ও পরিবর্তন করুন।</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.content.update') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="group" value="home">
                    <input type="hidden" name="tab" value="home">

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        <!-- Controls (7 Cols) -->
                        <div class="lg:col-span-7 space-y-5">
                            <!-- Media Type Switch -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <span class="text-xs font-black text-slate-900 block">হিরো মিডিয়া টাইপ</span>
                                    <span class="text-[11px] text-slate-500">প্রমোশনাল ভিডিও নাকি স্ট্যাটিক ফটো দেখাবেন?</span>
                                </div>
                                <div class="inline-flex rounded-xl bg-slate-200/80 p-1">
                                    <label class="cursor-pointer px-4 py-2 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5"
                                           :class="hero_type === 'video' ? 'bg-pink-600 text-white shadow-md' : 'text-slate-700'">
                                        <input type="radio" name="hero_media_type" value="video" x-model="hero_type" class="sr-only">
                                        <span>🎬 ভিডিও প্লেয়ার (Video)</span>
                                    </label>
                                    <label class="cursor-pointer px-4 py-2 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5"
                                           :class="hero_type === 'image' ? 'bg-pink-600 text-white shadow-md' : 'text-slate-700'">
                                        <input type="radio" name="hero_media_type" value="image" x-model="hero_type" class="sr-only">
                                        <span>🖼️ স্ট্যাটিক ছবি (Image)</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Video Upload + Preset + Direct URL -->
                            <div x-show="hero_type === 'video'" class="p-4 rounded-2xl bg-pink-50/40 border border-pink-200/80 space-y-3">
                                <label class="block text-xs font-black text-slate-900">হিরো প্রোমো ভিডিও ফাইল আপলোড বা লিংক (MP4 / WebM — ৫০MB পর্যন্ত)</label>
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <label class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-pink-600 text-white font-bold text-xs cursor-pointer transition-all inline-flex items-center gap-2 shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                        <span x-text="uploadingHeroVideo ? 'ভিডিও আপলোড হচ্ছে...' : 'নতুন ভিডিও আপলোড করুন'"></span>
                                        <input type="file" accept="video/mp4,video/webm,video/ogg" class="hidden" :disabled="uploadingHeroVideo"
                                               @change="morningUploadCmsMedia($event.target.files[0], (v) => uploadingHeroVideo = v, (url) => { hero_video = url; hero_type = 'video'; })">
                                    </label>
                                    <button type="button" @click="hero_video = '/videos/micro-jobs-promo-video.mp4'; hero_type = 'video';"
                                            class="px-3 py-2 rounded-xl bg-pink-100 hover:bg-pink-200 text-pink-800 font-bold text-[11px] border border-pink-300 cursor-pointer">
                                        মাইক্রো-জবস প্রোমো ভিডিও সেট করুন
                                    </button>
                                    <button type="button" @click="hero_video = '/videos/sample-course-motion.mp4'; hero_type = 'video';"
                                            class="px-3 py-2 rounded-xl bg-white hover:bg-slate-100 text-slate-700 font-bold text-[11px] border border-slate-200 cursor-pointer">
                                        স্যাম্পল মোশন ভিডিও
                                    </button>
                                </div>
                                <input type="text" name="hero_media_video" x-model="hero_video"
                                       placeholder="/videos/micro-jobs-promo-video.mp4"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-mono text-xs text-slate-800 bg-white outline-none">

                                <label class="inline-flex items-center gap-2 pt-1 cursor-pointer text-xs font-bold text-slate-800">
                                    <input type="checkbox" name="sync_to_micro_jobs" value="1" class="w-4 h-4 text-pink-600 rounded border-slate-300">
                                    <span>সেভ করার সময় এই একই ভিডিও নিচের <strong>Micro Jobs Program</strong> সেকশনেও সিঙ্ক করুন</span>
                                </label>
                            </div>

                            <!-- Fallback Poster / Hero Photo -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2.5">
                                <label class="block text-xs font-bold text-slate-800">হিরো ব্যানার ইমেজ / ভিডিও পোস্টার থাম্বনেইল (Poster Fallback Image)</label>
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <label class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-pink-600 text-white font-bold text-xs cursor-pointer transition-all inline-flex items-center gap-2">
                                        <span x-text="uploadingHeroImage ? 'ছবি আপলোড হচ্ছে...' : 'থাম্বনেইল ফটো আপলোড'"></span>
                                        <input type="file" accept="image/*" class="hidden" :disabled="uploadingHeroImage"
                                               @change="morningUploadCmsMedia($event.target.files[0], (v) => uploadingHeroImage = v, (url) => { hero_image = url; })">
                                    </label>
                                    <input type="text" name="hero_image_url" x-model="hero_image"
                                           class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-slate-200 font-mono text-xs text-slate-800 bg-white outline-none">
                                </div>
                            </div>

                            <!-- Headlines & Badge -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">টপ এডমিশন ব্যাজ (Hero Badge)</label>
                                    <input type="text" name="hero_badge_text" x-model="hero_badge"
                                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-pink-600 bg-white outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">হেডলাইন লাইন ১</label>
                                    <input type="text" name="hero_headline_1" x-model="h1"
                                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 bg-white outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">হেডলাইন লাইন ২</label>
                                    <input type="text" name="hero_headline_2" x-model="h2"
                                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 bg-white outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">হেডলাইন লাইন ৩ (হাইলাইট)</label>
                                    <input type="text" name="hero_headline_3" x-model="h3"
                                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-pink-700 bg-white outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">হিরো সাব-টাইটেল (Hero Subtitle)</label>
                                <textarea name="hero_subtitle" x-model="h_sub" rows="2"
                                          class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs text-slate-800 bg-white outline-none"></textarea>
                            </div>
                        </div>

                        <!-- Live Hero Visual Preview (5 Cols) -->
                        <div class="lg:col-span-5 space-y-2.5">
                            <div class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span>লাইভ হিরো মিডিয়া প্রিভিউ</span>
                                </span>
                                <span class="text-[10px] font-mono text-slate-400" x-text="hero_type.toUpperCase()"></span>
                            </div>

                            <div class="relative rounded-3xl overflow-hidden shadow-xl border-2 border-slate-200 bg-slate-950 h-[270px]">
                                <template x-if="hero_type === 'video'">
                                    <video autoplay loop muted playsinline controls preload="metadata"
                                           :poster="hero_image"
                                           :src="hero_video"
                                           class="w-full h-full object-cover"></video>
                                </template>
                                <template x-if="hero_type !== 'video'">
                                    <img :src="hero_image" alt="Hero Preview" class="w-full h-full object-cover">
                                </template>
                                <div class="pointer-events-none absolute top-3 left-3 px-3 py-1 rounded-full bg-[#E11D74] text-white text-[10px] font-black shadow" x-text="hero_badge"></div>
                            </div>

                            <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 text-[11px] text-slate-600 space-y-1">
                                <div class="font-bold text-slate-800 truncate" x-text="`${h1} ${h2} ${h3}`"></div>
                                <div class="line-clamp-2 text-slate-500" x-text="h_sub"></div>
                            </div>

                            <button type="submit"
                                    class="w-full py-3.5 px-6 rounded-2xl bg-gradient-to-r from-[#E11D74] to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white font-black text-xs shadow-lg shadow-pink-500/25 transition-all cursor-pointer flex items-center justify-center gap-2">
                                <span>হিরো ভিডিও ও সেটিংস সেভ করুন (Save Hero Changes)</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Section 1A: Core Skills & Apps Manager (Add / Edit / Remove) Card -->
            @php
                $currentSkills = json_decode($settings['core_skills_list'] ?? '[]', true);
                if (empty($currentSkills)) {
                    $currentSkills = [
                        ['title' => 'লোগো ডিজাইন', 'subtitle' => 'Illustrator, Vector Logo', 'icon' => 'logo', 'color' => 'pink', 'url' => '/courses/all-in-one-freelancing-course'],
                        ['title' => 'গ্রাফিক ও UI ডিজাইন', 'subtitle' => 'Photoshop, Figma UI', 'icon' => 'design', 'color' => 'blue', 'url' => '/courses/all-in-one-freelancing-course'],
                        ['title' => 'ডিজিটাল মার্কেটিং', 'subtitle' => 'SEO, Meta & Google Ads', 'icon' => 'marketing', 'color' => 'emerald', 'url' => '/courses/all-in-one-freelancing-course'],
                        ['title' => 'ভিডিও এডিটিং', 'subtitle' => 'Premiere Pro, After Effects', 'icon' => 'video', 'color' => 'purple', 'url' => '/courses/all-in-one-freelancing-course'],
                        ['title' => 'ভয়েস ওভার ও অডিও', 'subtitle' => 'Audition, Script Dubbing', 'icon' => 'audio', 'color' => 'amber', 'url' => '/courses/all-in-one-freelancing-course'],
                        ['title' => 'বেসিক ও স্পোকেন ইংলিশ', 'subtitle' => 'Client Communication', 'icon' => 'english', 'color' => 'green', 'url' => '/courses/all-in-one-freelancing-course'],
                    ];
                }
            @endphp
            <div class="p-6 sm:p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-8"
                 x-data="{
                     badge: {{ json_encode($settings['core_skills_badge'] ?? '৬-ইন-১ ফ্ল্যাগশিপ প্রোগ্রাম') }},
                     title: {{ json_encode($settings['core_skills_title'] ?? 'যে ৬টি স্কিল আপনি শিখবেন') }},
                     desc: {{ json_encode($settings['core_skills_desc'] ?? 'ফ্রিল্যান্সিং মার্কেটপ্লেসে সফল ক্যারিয়ার গড়তে প্রয়োজনীয় সব মেজর স্কিল একটি পরিপূর্ণ কোর্সে সাজানো হয়েছে।') }},
                     btn_text: {{ json_encode($settings['core_skills_btn_text'] ?? 'সিলেবাস ও বিস্তারিত দেখুন →') }},
                     btn_url: {{ json_encode($settings['core_skills_btn_url'] ?? '/courses/all-in-one-freelancing-course') }},
                     skills: {{ json_encode($currentSkills) }},
                     colorOptions: [
                         { key: 'pink', name: 'Pink (গোলাপী)', bg: '#FFF1F2', text: '#E11D74' },
                         { key: 'blue', name: 'Blue (নীল)', bg: '#EFF6FF', text: '#2563EB' },
                         { key: 'emerald', name: 'Emerald (পান্না সবুজ)', bg: '#ECFDF5', text: '#059669' },
                         { key: 'purple', name: 'Purple (বেগুনী)', bg: '#FAF5FF', text: '#9333EA' },
                         { key: 'amber', name: 'Amber (অ্যাম্বার/কমলা)', bg: '#FFF7ED', text: '#D97706' },
                         { key: 'green', name: 'Green (সবুজ)', bg: '#F0FDF4', text: '#16A34A' },
                         { key: 'indigo', name: 'Indigo (ইন্ডিগো)', bg: '#EEF2FF', text: '#4F46E5' },
                         { key: 'rose', name: 'Rose (রোজ)', bg: '#FFF1F2', text: '#E11D48' },
                         { key: 'cyan', name: 'Cyan (সায়ান)', bg: '#ECFEFF', text: '#0891B2' },
                         { key: 'orange', name: 'Orange (কমলা)', bg: '#FFF7ED', text: '#EA580C' }
                     ],
                     iconOptions: [
                         { key: 'logo', label: 'লোগো ও ভেক্টর (Pen Tool)' },
                         { key: 'design', label: 'গ্রাফিক ও UI ডিজাইন (Image/Figma)' },
                         { key: 'marketing', label: 'ডিজিটাল মার্কেটিং (SEO & Ads)' },
                         { key: 'video', label: 'ভিডিও এডিটিং ও মোশন (Camera)' },
                         { key: 'audio', label: 'ভয়েস ওভার ও অডিও (Mic)' },
                         { key: 'english', label: 'বেসিক ও স্পোকেন ইংলিশ (Chat)' },
                         { key: 'code', label: 'ওয়েব ডেভেলপমেন্ট ও কোডিং (Code </>)' },
                         { key: 'laptop', label: 'আইটি ডেস্ক ও ল্যাব (Laptop)' },
                         { key: 'mobile', label: 'মোবাইল অ্যাপস ও UI (Smartphone)' },
                         { key: 'ai', label: 'এআই ও প্রম্পট ইঞ্জিনিয়ারিং (AI)' },
                         { key: 'cyber', label: 'সাইবার সিকিউরিটি (Shield)' }
                     ],
                     addSkill() {
                         this.skills.push({
                             title: 'নতুন স্কিল বা অ্যাপ',
                             subtitle: 'Software / Tools Description',
                             icon: 'code',
                             color: 'indigo',
                             url: '/courses/all-in-one-freelancing-course'
                         });
                     },
                     removeSkill(index) {
                         if (this.skills.length <= 1) {
                             alert('কমপক্ষে একটি স্কিল কার্ড থাকতে হবে!');
                             return;
                         }
                         if (confirm('আপনি কি নিশ্চিত এই স্কিল কার্ডটি মুছে ফেলতে চান?')) {
                             this.skills.splice(index, 1);
                         }
                     },
                     moveUp(index) {
                         if (index > 0) {
                             const item = this.skills.splice(index, 1)[0];
                             this.skills.splice(index - 1, 0, item);
                         }
                     },
                     moveDown(index) {
                         if (index < this.skills.length - 1) {
                             const item = this.skills.splice(index, 1)[0];
                             this.skills.splice(index + 1, 0, item);
                         }
                     },
                     resetDefaults() {
                         if (confirm('সকল স্কিল কি ডিফল্ট ৬টি স্কিলে রিসেট করতে চান?')) {
                             this.skills = [
                                 { title: 'লোগো ডিজাইন', subtitle: 'Illustrator, Vector Logo', icon: 'logo', color: 'pink', url: '/courses/all-in-one-freelancing-course' },
                                 { title: 'গ্রাফিক ও UI ডিজাইন', subtitle: 'Photoshop, Figma UI', icon: 'design', color: 'blue', url: '/courses/all-in-one-freelancing-course' },
                                 { title: 'ডিজিটাল মার্কেটিং', subtitle: 'SEO, Meta & Google Ads', icon: 'marketing', color: 'emerald', url: '/courses/all-in-one-freelancing-course' },
                                 { title: 'ভিডিও এডিটিং', subtitle: 'Premiere Pro, After Effects', icon: 'video', color: 'purple', url: '/courses/all-in-one-freelancing-course' },
                                 { title: 'ভয়েস ওভার ও অডিও', subtitle: 'Audition, Script Dubbing', icon: 'audio', color: 'amber', url: '/courses/all-in-one-freelancing-course' },
                                 { title: 'বেসিক ও স্পোকেন ইংলিশ', subtitle: 'Client Communication', icon: 'english', color: 'green', url: '/courses/all-in-one-freelancing-course' }
                             ];
                         }
                     }
                 }">
                
                <!-- Card Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200/80">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-pink-500 via-purple-500 to-indigo-600 text-white flex items-center justify-center font-black shadow-lg shadow-pink-500/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-heading font-black text-lg text-slate-950">কার্ড ১: কোর স্কিল ও অ্যাপস ম্যানেজার (Core Skills & Apps Manager — Add / Remove / Edit)</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-pink-100 text-pink-700">#categories</span>
                            </div>
                            <p class="text-xs text-slate-500">হোমপেজের 'যে ৬টি স্কিল আপনি শিখবেন' সেকশনে যতখুশি নতুন স্কিল/অ্যাপ যোগ করুন অথবা যেকোনোটি ডিলিট করুন।</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <button type="button" @click="resetDefaults()"
                                class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>ডিফল্ট ৬টি স্কিল রিস্টোর</span>
                        </button>
                        <button type="button" @click="addSkill()"
                                class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-700 hover:to-rose-700 text-white font-bold text-xs shadow-md shadow-pink-500/20 transition-all flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            <span>+ নতুন স্কিল / অ্যাপ যোগ করুন</span>
                        </button>
                    </div>
                </div>

                <form action="{{ route('admin.content.update') }}" method="POST" class="space-y-8">
                    @csrf
                    <input type="hidden" name="group" value="home">
                    <input type="hidden" name="tab" value="home">
                    <input type="hidden" name="core_skills_list" :value="JSON.stringify(skills)">

                    <!-- Header Inputs -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-50 p-5 rounded-2xl border border-slate-200">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">ব্যাজ টেক্সট (Top Badge)</label>
                            <input type="text" name="core_skills_badge" x-model="badge"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-bold text-xs text-pink-700 bg-white outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">মূল শিরোনাম (Section Title)</label>
                            <input type="text" name="core_skills_title" x-model="title"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-bold text-xs text-slate-900 bg-white outline-none">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-xs font-bold text-slate-700 mb-1">সংক্ষিপ্ত বিবরণ (Description)</label>
                            <textarea name="core_skills_desc" x-model="desc" rows="2"
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-medium text-xs text-slate-800 bg-white outline-none"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">বাটন টেক্সট (Button Text)</label>
                            <input type="text" name="core_skills_btn_text" x-model="btn_text"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-bold text-xs text-slate-900 bg-white outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">বাটন লিংক (Button Target URL)</label>
                            <input type="text" name="core_skills_btn_url" x-model="btn_url"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-mono text-xs text-slate-700 bg-white outline-none">
                        </div>
                    </div>

                    <!-- Real-Time Live Preview -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span>লাইভ গ্রিড প্রিভিউ (হোমপেজে যেভাবে প্রদর্শিত হবে):</span>
                            </span>
                            <span class="text-[11px] text-slate-500 font-bold">মোট স্কিল: <span class="text-pink-600 font-black" x-text="skills.length"></span> টি</span>
                        </div>

                        <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200">
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
                                <template x-for="(item, idx) in skills" :key="idx">
                                    <div class="p-4 rounded-2xl border transition-all flex flex-col justify-between space-y-2.5"
                                         :style="{
                                             backgroundColor: item.color === 'pink' ? '#FFF1F2' : (item.color === 'blue' ? '#EFF6FF' : (item.color === 'emerald' ? '#ECFDF5' : (item.color === 'purple' ? '#FAF5FF' : (item.color === 'amber' ? '#FFF7ED' : (item.color === 'green' ? '#F0FDF4' : (item.color === 'indigo' ? '#EEF2FF' : (item.color === 'cyan' ? '#ECFEFF' : '#FFF7ED'))))))),
                                             borderColor: item.color === 'pink' ? '#FCE7F3' : (item.color === 'blue' ? '#DBEAFE' : (item.color === 'emerald' ? '#D1FAE5' : '#E9D5FF'))
                                         }">
                                        <div class="flex items-center justify-between">
                                            <div class="w-9 h-9 rounded-xl text-white flex items-center justify-center font-bold text-xs shadow-sm"
                                                 :style="{
                                                     backgroundColor: item.color === 'pink' ? '#EC4899' : (item.color === 'blue' ? '#3B82F6' : (item.color === 'emerald' ? '#10B981' : (item.color === 'purple' ? '#A855F7' : (item.color === 'amber' ? '#F59E0B' : (item.color === 'green' ? '#16A34A' : '#6366F1')))))
                                                 }">
                                                <span x-text="idx + 1"></span>
                                            </div>
                                            <span class="text-[10px] font-mono text-slate-400" x-text="item.icon"></span>
                                        </div>
                                        <div>
                                            <h4 class="font-heading font-black text-xs sm:text-sm text-slate-900" x-text="item.title || 'Untitled'"></h4>
                                            <p class="text-[10px] text-slate-500 truncate" x-text="item.subtitle || ''"></p>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Skills Cards Editor List -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <h4 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                                <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                                <span>স্কিল কার্ড তালিকা ও তথ্য পরিবর্তন (Manage Each Card):</span>
                            </h4>
                            <span class="text-xs text-slate-500 font-medium">নিচের যেকোনো কার্ড এডিট, মুভ অথবা ডিলিট করুন</span>
                        </div>

                        <div class="space-y-3">
                            <template x-for="(item, index) in skills" :key="index">
                                <div class="p-4 sm:p-5 rounded-2xl bg-white border-2 border-slate-200 hover:border-pink-300 transition-all space-y-4 shadow-sm">
                                    
                                    <!-- Top Row: Number, Position buttons & Delete -->
                                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                                        <div class="flex items-center gap-2.5">
                                            <span class="w-7 h-7 rounded-lg bg-slate-900 text-white flex items-center justify-center font-black text-xs"
                                                  x-text="index + 1"></span>
                                            <span class="font-bold text-xs text-slate-800" x-text="item.title || 'নতুন স্কিল'"></span>
                                        </div>

                                        <div class="flex items-center gap-1.5">
                                            <!-- Move Up -->
                                            <button type="button" @click="moveUp(index)" :disabled="index === 0"
                                                    title="উপরে নিন"
                                                    class="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 disabled:opacity-30 disabled:cursor-not-allowed text-slate-700 transition-colors cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
                                            </button>
                                            <!-- Move Down -->
                                            <button type="button" @click="moveDown(index)" :disabled="index === skills.length - 1"
                                                    title="নিচে নিন"
                                                    class="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 disabled:opacity-30 disabled:cursor-not-allowed text-slate-700 transition-colors cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                                            </button>
                                            <!-- Delete Button -->
                                            <button type="button" @click="removeSkill(index)"
                                                    title="এই স্কিলটি মুছে ফেলুন"
                                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-bold text-xs transition-colors flex items-center gap-1 cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                <span>মুছে ফেলুন</span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Fields Grid -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                                        <div class="lg:col-span-2">
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">স্কিল টাইটেল (Title)</label>
                                            <input type="text" x-model="item.title" placeholder="যেমন: লোগো ডিজাইন"
                                                   class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-pink-500 font-bold text-xs text-slate-900 bg-white outline-none">
                                        </div>

                                        <div class="lg:col-span-3">
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">সফটওয়্যার বা সাবটাইটেল (Tools / Subtitle)</label>
                                            <input type="text" x-model="item.subtitle" placeholder="যেমন: Illustrator, Vector Logo"
                                                   class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-pink-500 font-medium text-xs text-slate-700 bg-white outline-none">
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">আইকন (Icon)</label>
                                            <select x-model="item.icon"
                                                    class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-pink-500 font-medium text-xs text-slate-800 bg-white outline-none">
                                                <template x-for="opt in iconOptions" :key="opt.key">
                                                    <option :value="opt.key" x-text="opt.label" :selected="item.icon === opt.key"></option>
                                                </template>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">কালার থিম (Color)</label>
                                            <select x-model="item.color"
                                                    class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-pink-500 font-medium text-xs text-slate-800 bg-white outline-none">
                                                <template x-for="c in colorOptions" :key="c.key">
                                                    <option :value="c.key" x-text="c.name" :selected="item.color === c.key"></option>
                                                </template>
                                            </select>
                                        </div>

                                        <div class="sm:col-span-2 lg:col-span-3">
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">ক্লিক লিংক / URL (Target Link)</label>
                                            <input type="text" x-model="item.url" placeholder="/courses/all-in-one-freelancing-course"
                                                   class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-pink-500 font-mono text-xs text-slate-700 bg-white outline-none">
                                        </div>
                                    </div>

                                </div>
                            </template>
                        </div>

                        <!-- Add Button -->
                        <div class="pt-2 flex justify-center">
                            <button type="button" @click="addSkill()"
                                    class="w-full py-3.5 rounded-2xl border-2 border-dashed border-pink-300 hover:border-pink-500 bg-pink-50/50 hover:bg-pink-50 text-pink-700 font-bold text-xs flex items-center justify-center gap-2 transition-all cursor-pointer">
                                <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                <span>+ আরও একটি নতুন স্কিল কার্ড যোগ করুন (Add Another Skill Card)</span>
                            </button>
                        </div>
                    </div>

                    <!-- Submit Bar -->
                    <div class="pt-5 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-2 text-xs text-slate-500">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>সেভ করার সাথে সাথেই হোমপেজে নতুন স্কিলগুলো সরাসরি প্রদর্শিত হবে।</span>
                        </div>

                        <button type="submit"
                                class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-700 hover:to-rose-700 text-white font-black text-sm shadow-xl shadow-pink-500/25 transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2.5 cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>স্কিল কার্ড তালিকা সংরক্ষণ করুন</span>
                        </button>
                    </div>

                </form>

            </div>

            <!-- Section 1B: Flagship Course & 6 High-Income Skills Editor Card -->
            @php
                $defaultFlagshipSkills = [
                    ['title' => $settings['flagship_skill_1_title'] ?? 'লোগো ও ব্র্যান্ড আইডেন্টিটি', 'subtitle' => $settings['flagship_skill_1_desc'] ?? 'Adobe Illustrator, Vector Crafting', 'icon' => 'logo', 'color' => 'pink'],
                    ['title' => $settings['flagship_skill_2_title'] ?? 'গ্রাফিক ডিজাইন ও UI/UX', 'subtitle' => $settings['flagship_skill_2_desc'] ?? 'Photoshop, Figma, Brand Assets', 'icon' => 'design', 'color' => 'blue'],
                    ['title' => $settings['flagship_skill_3_title'] ?? 'ডিজিটাল মার্কেটিং ও অ্যাডস', 'subtitle' => $settings['flagship_skill_3_desc'] ?? 'Meta Ads, Google Ads, SEO Funnel', 'icon' => 'marketing', 'color' => 'emerald'],
                    ['title' => $settings['flagship_skill_4_title'] ?? 'ভিডিও এডিটিং ও মোশন', 'subtitle' => $settings['flagship_skill_4_desc'] ?? 'Premiere Pro, After Effects, Reels', 'icon' => 'video', 'color' => 'purple'],
                    ['title' => $settings['flagship_skill_5_title'] ?? 'ভয়েস ওভার ও অডিও প্রোডাকশন', 'subtitle' => $settings['flagship_skill_5_desc'] ?? 'Adobe Audition, Commercial Dubbing', 'icon' => 'audio', 'color' => 'amber'],
                    ['title' => $settings['flagship_skill_6_title'] ?? 'বেসিক ও স্পোকেন ইংলিশ', 'subtitle' => $settings['flagship_skill_6_desc'] ?? 'Client Communication, Proposal Writing', 'icon' => 'english', 'color' => 'green'],
                ];
                $adminFlagshipSkills = \App\Models\SiteSetting::getJson('flagship_skills_list', []);
                if (!is_array($adminFlagshipSkills) || empty($adminFlagshipSkills)) {
                    $adminFlagshipSkills = $defaultFlagshipSkills;
                }
            @endphp
            <div class="p-6 sm:p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-8"
                 x-data="{
                     skill_title: {{ json_encode($settings['flagship_skills_title'] ?? '৬টি হাই-ইনকাম স্কিল + আন্তর্জাতিক মার্কেটপ্লেস ও ডিরেক্ট ক্লায়েন্ট অনবোর্ডিং') }},
                     badge_admission: {{ json_encode($settings['flagship_badge_admission'] ?? 'সরাসরি ভর্তি চলছে') }},
                     badge_duration: {{ json_encode($settings['flagship_badge_duration'] ?? '১ বছর (১২ মাস)') }},
                     badge_rating: {{ json_encode($settings['flagship_badge_rating'] ?? '4.9 (২,৪০০+ সফল শিক্ষার্থী)') }},
                     img_url: {{ json_encode($settings['flagship_image_url'] ?? '/images/flagship-high-income-skills-banner.jpg') }},
                     slides: {{ json_encode(\App\Models\SiteSetting::getJson('flagship_slides', [
                         '/images/flagship-high-income-skills-banner.jpg',
                         '/images/flagship-uiux-designer-workstation.jpg',
                         '/images/digital-marketing-growth-training.jpg'
                     ])) }},
                     activeSlideIndex: 0,
                     slideshowInterval: {{ json_encode((int)($settings['flagship_slideshow_interval'] ?? 4000)) }},
                     slideTimer: null,
                     newSlideInput: '',
                     img_badge: {{ json_encode($settings['flagship_image_badge'] ?? '') }},
                     img_title: {{ json_encode($settings['flagship_image_title'] ?? '') }},
                     img_desc: {{ json_encode($settings['flagship_image_desc'] ?? '') }},
                     skills: {{ json_encode($adminFlagshipSkills, JSON_UNESCAPED_UNICODE) }},
                     addSkill() {
                         this.skills.push({
                             title: 'নতুন স্কিল / ফিচার',
                             subtitle: 'প্রয়োজনীয় সফটওয়্যার বা টুলস',
                             icon: 'star',
                             color: 'indigo'
                         });
                     },
                     removeSkill(idx) {
                         if (this.skills.length <= 1) {
                             alert('কমপক্ষে ১টি স্কিল/ফিচার কার্ড থাকতে হবে।');
                             return;
                         }
                         if (confirm('আপনি কি এই স্কিল কার্ডটি মুছে ফেলতে চান?')) {
                             this.skills.splice(idx, 1);
                         }
                     },
                     moveSkill(idx, dir) {
                         const target = idx + dir;
                         if (target < 0 || target >= this.skills.length) return;
                         const item = this.skills.splice(idx, 1)[0];
                         this.skills.splice(target, 0, item);
                     },
                     getColorDotClass(color) {
                         const map = {
                             'pink': 'bg-pink-500',
                             'blue': 'bg-blue-500',
                             'emerald': 'bg-emerald-500',
                             'purple': 'bg-purple-500',
                             'amber': 'bg-amber-500',
                             'green': 'bg-green-500',
                             'indigo': 'bg-indigo-500',
                             'rose': 'bg-rose-500',
                             'cyan': 'bg-cyan-500'
                         };
                         return map[color] || 'bg-pink-500';
                     },
                     fee: {{ json_encode($settings['flagship_fee'] ?? '৳ ২১,০০০') }},
                     fee_duration: {{ json_encode($settings['flagship_fee_duration'] ?? '/ ১২ মাস (১ বছর সম্পূর্ণ কোর্স)') }},
                     cta_text: {{ json_encode($settings['flagship_cta_text'] ?? 'Pay Now (ফি ৳ ২১,০০০) →') }},
                     uploading: false,
                     startSlidePreview() {
                         if (this.slideTimer) clearInterval(this.slideTimer);
                         if (this.slides.length > 1) {
                             this.slideTimer = setInterval(() => {
                                 this.nextSlide();
                             }, parseInt(this.slideshowInterval) || 4000);
                         }
                     },
                     stopSlidePreview() {
                         if (this.slideTimer) clearInterval(this.slideTimer);
                     },
                     nextSlide() {
                         if (this.slides.length > 0) {
                             this.activeSlideIndex = (this.activeSlideIndex + 1) % this.slides.length;
                         }
                     },
                     prevSlide() {
                         if (this.slides.length > 0) {
                             this.activeSlideIndex = (this.activeSlideIndex - 1 + this.slides.length) % this.slides.length;
                         }
                     },
                     goToSlide(idx) {
                         this.activeSlideIndex = idx;
                     },
                     addSlideFromUrl() {
                         const clean = (this.newSlideInput || '').trim();
                         if (clean) {
                             this.slides.push(clean);
                             this.newSlideInput = '';
                             this.activeSlideIndex = this.slides.length - 1;
                             this.img_url = this.slides[0];
                             this.startSlidePreview();
                         }
                     },
                     removeSlide(idx) {
                         if (this.slides.length <= 1) {
                             alert('স্লাইডশোতে কমপক্ষে ১টি ইমেজ থাকতে হবে।');
                             return;
                         }
                         this.slides.splice(idx, 1);
                         if (this.activeSlideIndex >= this.slides.length) {
                             this.activeSlideIndex = this.slides.length - 1;
                         }
                         this.img_url = this.slides[0];
                         this.startSlidePreview();
                     },
                     moveSlide(idx, dir) {
                         const target = idx + dir;
                         if (target < 0 || target >= this.slides.length) return;
                         const item = this.slides.splice(idx, 1)[0];
                         this.slides.splice(target, 0, item);
                         this.activeSlideIndex = target;
                         this.img_url = this.slides[0];
                     },
                     resetDefaultSlides() {
                         this.slides = [
                             '/images/digital-marketing-growth-training.jpg',
                             '/images/flagship-high-income-skills-banner.jpg'
                         ];
                         this.activeSlideIndex = 0;
                         this.img_url = this.slides[0];
                         this.startSlidePreview();
                     },
                     async uploadImage(event) {
                         const file = event.target.files[0];
                         if (!file) return;
                         this.uploading = true;
                         const formData = new FormData();
                         formData.append('file', file);
                         try {
                             const res = await fetch('{{ route('admin.content.upload-media') }}', {
                                 method: 'POST',
                                 headers: {
                                     'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                     'Accept': 'application/json'
                                 },
                                 body: formData
                             });
                             const data = await res.json();
                             if (data.success && data.url) {
                                 this.slides.push(data.url);
                                 this.activeSlideIndex = this.slides.length - 1;
                                 this.img_url = this.slides[0];
                                 this.startSlidePreview();
                             } else {
                                 alert(data.message || 'Image upload failed');
                             }
                         } catch (e) {
                             console.error(e);
                             alert('Image upload failed');
                         } finally {
                             this.uploading = false;
                             event.target.value = '';
                         }
                     }
                 }"
                 x-init="startSlidePreview()"

                <!-- Card Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5">
                    <div class="flex items-start gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-pink-600 to-rose-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-pink-500/20 font-black">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-pink-50 text-pink-700 text-[10px] font-black uppercase tracking-wider mb-1 border border-pink-200/60">
                                <span>Homepage Spotlight Controls</span>
                            </div>
                            <h3 class="font-heading font-black text-xl sm:text-2xl text-slate-950">
                                অল ইন ওয়ান কোর্স ও ৬টি হাই-ইনকাম স্কিল এডিটর (Flagship Course & 6 Skills Spotlight)
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                                হোমপেজের মূল কোর্স সেকশনের হেডলাইন, ফটো পরিবর্তন ও ৬টি স্কিলের নাম ও টেক্সট সরাসরি এখান থেকে এডিট করুন।
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        <a href="{{ route('home') }}#courses" target="_blank" 
                           class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span>হোমপেজে সেকশনটি দেখুন ↗</span>
                        </a>
                    </div>
                </div>

                <!-- Live Dark Preview Card -->
                <div class="p-6 sm:p-8 rounded-3xl bg-[#070B19] border border-slate-800 space-y-6 shadow-2xl text-white">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-pink-500 animate-pulse"></span>
                            <h4 class="font-heading font-extrabold text-xs uppercase tracking-wider text-slate-300">
                                লাইভ কার্ড প্রিভিউ (Live Card Preview as you type)
                            </h4>
                        </div>
                        <span class="text-[11px] text-slate-400 font-medium">হোমপেজে যেমন দেখতে লাগবে</span>
                    </div>

                    <div class="p-6 sm:p-8 rounded-3xl bg-white/5 border border-white/10 backdrop-blur-md space-y-6">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                            <!-- Left Preview -->
                            <div class="lg:col-span-7 space-y-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-3 py-1 rounded-full bg-pink-500 text-white text-[10px] font-black" x-text="badge_admission"></span>
                                    <span class="px-3 py-1 rounded-full bg-[#FFB800] text-slate-950 text-[10px] font-black" x-text="badge_duration"></span>
                                    <span class="px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 text-[10px] font-bold" x-text="badge_rating"></span>
                                </div>

                                <h3 class="font-heading font-black text-xl sm:text-2xl text-white leading-snug" x-text="skill_title"></h3>

                                <!-- Skills Preview Grid (Dynamic Live Preview) -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                                    <template x-for="(skill, idx) in skills" :key="idx">
                                        <div class="p-2.5 rounded-xl bg-white/10 border border-white/10 flex items-start gap-2.5">
                                            <span class="w-2.5 h-2.5 rounded-full mt-1 shrink-0 shadow-sm" :class="getColorDotClass(skill.color)"></span>
                                            <div class="min-w-0 flex-1">
                                                <strong class="text-white block text-xs truncate" x-text="skill.title"></strong>
                                                <span class="text-[10px] text-slate-300 block truncate" x-text="skill.subtitle || skill.desc"></span>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                <div class="p-4 rounded-xl bg-slate-900 border border-white/10 flex items-center justify-between gap-2">
                                    <div>
                                        <span class="text-[10px] text-slate-400 block font-bold">কোর্স ফি:</span>
                                        <span class="font-black text-lg text-[#FFB800]" x-text="fee"></span>
                                        <span class="text-[10px] text-slate-400" x-text="fee_duration"></span>
                                    </div>
                                    <span class="px-4 py-2 rounded-xl bg-gradient-to-r from-[#E11D74] to-[#C51162] text-white text-xs font-bold" x-text="cta_text"></span>
                                </div>
                            </div>

                            <!-- Right Preview (Live Slideshow Preview) -->
                            <div class="lg:col-span-5">
                                <div class="rounded-2xl overflow-hidden border border-white/20 relative bg-[#010C18] aspect-[4/3] group shadow-xl"
                                     @mouseenter="stopSlidePreview()" @mouseleave="startSlidePreview()">
                                    <template x-for="(slide, idx) in slides" :key="idx">
                                        <div x-show="activeSlideIndex === idx"
                                             x-transition:enter="transition ease-out duration-500"
                                             x-transition:enter-start="opacity-0 scale-105"
                                             x-transition:enter-end="opacity-100 scale-100"
                                             class="absolute inset-0 w-full h-full flex items-center justify-center bg-[#010C18]">
                                            <img :src="slide" alt="Course Banner Preview" class="w-full h-full object-contain">
                                        </div>
                                    </template>
                                    <div x-show="img_badge || img_title || img_desc" class="absolute inset-0 bg-gradient-to-t from-black/85 via-transparent to-transparent flex flex-col justify-end p-4 pointer-events-none z-10">
                                        <div class="flex items-center justify-between mb-0.5">
                                            <span class="text-[10px] font-black text-pink-400 uppercase tracking-wider" x-text="img_badge"></span>
                                            <span x-show="slides.length > 1" class="px-2 py-0.5 rounded-full bg-black/60 backdrop-blur-md text-[9px] font-mono font-bold text-white/90 border border-white/20">
                                                <span x-text="activeSlideIndex + 1"></span> / <span x-text="slides.length"></span>
                                            </span>
                                        </div>
                                        <h4 class="font-heading font-black text-base text-white" x-text="img_title"></h4>
                                        <p class="text-[11px] text-slate-300 mt-0.5" x-text="img_desc"></p>
                                    </div>

                                    <!-- Next / Prev Controls on Preview -->
                                    <template x-if="slides.length > 1">
                                        <div class="absolute inset-x-2 top-1/2 -translate-y-1/2 flex justify-between z-20 pointer-events-auto">
                                            <button type="button" @click.prevent="prevSlide()" class="w-7 h-7 rounded-full bg-black/60 hover:bg-pink-600 text-white flex items-center justify-center text-xs transition-colors backdrop-blur-sm shadow">‹</button>
                                            <button type="button" @click.prevent="nextSlide()" class="w-7 h-7 rounded-full bg-black/60 hover:bg-pink-600 text-white flex items-center justify-center text-xs transition-colors backdrop-blur-sm shadow">›</button>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('admin.content.update') }}" class="space-y-8">
                    @csrf
                    <input type="hidden" name="group" value="home">
                    <input type="hidden" name="tab" value="home">

                    <!-- Group 1: Banner Image & Slideshow Manager -->
                    <div class="space-y-5">
                        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-lg bg-pink-100 text-pink-700 text-xs font-black">১</span>
                                    <span>ব্যানার ফটো ও ইমেজ স্লাইডশো (Right Visual Banner Slideshow)</span>
                                </h4>
                                <p class="text-xs text-slate-500 mt-0.5">ডানপাশের কোর্স ব্যানারে একক ফটো অথবা একাধিক ছবি দিয়ে অটো-স্লাইডশো (Image Slideshow) তৈরি করুন।</p>
                            </div>
                            
                            <!-- Slide Counter & Speed Selector -->
                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <button type="button" @click="resetDefaultSlides()"
                                        class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors flex items-center gap-1.5 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    <span>ডিফল্ট ২টি স্লাইড রিস্টোর</span>
                                </button>

                                <span class="px-3 py-1.5 rounded-xl bg-pink-50 border border-pink-200 text-pink-700 font-extrabold text-xs flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>মোট স্লাইড:</span>
                                    <span class="font-mono text-sm" x-text="slides.length"></span>
                                </span>

                                <div class="flex items-center gap-1 bg-slate-100 px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600">
                                    <span>গতি:</span>
                                    <select x-model="slideshowInterval" @change="startSlidePreview()" class="bg-transparent border-0 font-bold text-pink-600 focus:outline-none cursor-pointer">
                                        <option value="3000">৩ সেকেন্ড</option>
                                        <option value="4000">৪ সেকেন্ড</option>
                                        <option value="5000">৫ সেকেন্ড</option>
                                        <option value="6000">৬ সেকেন্ড</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Slides Gallery (Cards list for each slide image) -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-700">
                                    স্লাইড ফটোগুলো (Slideshow Images List) <span class="text-pink-600">*</span>
                                </label>
                                <span class="text-[11px] text-slate-400">কম্পিউটার থেকে ছবি আপলোড করুন অথবা যেকোনো ইমেজ লিঙ্ক দিন</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                <template x-for="(slide, idx) in slides" :key="idx">
                                    <div class="p-3 rounded-2xl bg-white border-2 transition-all relative group flex flex-col justify-between shadow-sm"
                                         :class="activeSlideIndex === idx ? 'border-pink-500 shadow-md ring-2 ring-pink-500/20' : 'border-slate-200 hover:border-slate-300'">
                                        
                                        <!-- Slide Image Box -->
                                        <div class="relative aspect-[4/3] rounded-xl overflow-hidden bg-[#010C18] border border-slate-200 cursor-pointer flex items-center justify-center"
                                             @click="activeSlideIndex = idx">
                                            <img :src="slide" alt="Slide" class="w-full h-full object-contain">
                                            
                                            <!-- Slide Number Badge -->
                                            <div class="absolute top-2 left-2 px-2 py-0.5 rounded-md text-[10px] font-black uppercase"
                                                 :class="idx === 0 ? 'bg-[#E11D74] text-white shadow-sm' : 'bg-black/70 backdrop-blur-sm text-white'">
                                                <span x-text="idx === 0 ? 'Slide #1 (কভার)' : 'Slide #' + (idx + 1)"></span>
                                            </div>

                                            <div x-show="activeSlideIndex === idx" class="absolute bottom-2 right-2 px-2 py-0.5 rounded-md bg-emerald-500 text-white text-[9px] font-bold shadow-sm">
                                                Active
                                            </div>
                                        </div>

                                        <!-- Direct Path Input & Reorder Controls -->
                                        <div class="mt-2.5 space-y-2">
                                            <input type="text" x-model="slides[idx]" @input="if(idx === 0) img_url = slides[0]"
                                                   placeholder="image url..."
                                                   class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-[11px] font-mono text-slate-700 bg-slate-50 focus:bg-white focus:border-pink-500 outline-none">

                                            <div class="flex items-center justify-between pt-1 border-t border-slate-100">
                                                <div class="flex items-center gap-1">
                                                    <!-- Move Left/Up -->
                                                    <button type="button" @click.prevent="moveSlide(idx, -1)" :disabled="idx === 0"
                                                            :class="idx === 0 ? 'opacity-30 cursor-not-allowed text-slate-400' : 'hover:bg-slate-100 text-slate-700 hover:text-pink-600'"
                                                            class="p-1 rounded text-xs font-bold transition-all" title="বাম দিকে সরান">
                                                        ◀
                                                    </button>
                                                    <!-- Move Right/Down -->
                                                    <button type="button" @click.prevent="moveSlide(idx, 1)" :disabled="idx === slides.length - 1"
                                                            :class="idx === slides.length - 1 ? 'opacity-30 cursor-not-allowed text-slate-400' : 'hover:bg-slate-100 text-slate-700 hover:text-pink-600'"
                                                            class="p-1 rounded text-xs font-bold transition-all" title="ডান দিকে সরান">
                                                        ▶
                                                    </button>
                                                </div>

                                                <!-- Delete Slide -->
                                                <button type="button" @click.prevent="removeSlide(idx)" :disabled="slides.length <= 1"
                                                        :class="slides.length <= 1 ? 'opacity-30 cursor-not-allowed text-slate-400' : 'hover:bg-rose-50 text-rose-500 hover:text-rose-700'"
                                                        class="p-1 rounded text-xs font-bold transition-all flex items-center gap-0.5" title="স্লাইড মুছে ফেলুন">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    <span>Delete</span>
                                                </button>
                                            </div>
                                        </div>

                                    </div>
                                </template>

                                <!-- Add Slide Upload Card -->
                                <label class="p-5 rounded-2xl border-2 border-dashed border-pink-300 hover:border-pink-600 bg-pink-50/20 hover:bg-pink-50/50 cursor-pointer flex flex-col items-center justify-center text-center transition-all group min-h-[220px]">
                                    <div class="w-12 h-12 rounded-2xl bg-pink-100 text-pink-600 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    </div>
                                    <span class="text-xs font-extrabold text-slate-800 group-hover:text-pink-600">কম্পিউটার থেকে নতুন ছবি যোগ করুন</span>
                                    <span class="text-[10px] text-slate-400 mt-1">JPG, PNG, WebP ফরম্যাট (সর্বোচ্চ ২০MB)</span>
                                    <span x-show="uploading" class="text-xs font-bold text-pink-600 mt-2 flex items-center gap-1.5 animate-pulse">
                                        <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        আপলোড হচ্ছে...
                                    </span>
                                    <input type="file" accept="image/*" class="hidden" @change="uploadImage($event)">
                                </label>
                            </div>

                            <!-- Add Slide Via URL Bar -->
                            <div class="flex flex-col sm:flex-row items-center gap-2 p-3 rounded-2xl bg-slate-50 border border-slate-200">
                                <span class="text-xs font-bold text-slate-600 shrink-0">অথবা URL দিয়ে স্লাইড যোগ করুন:</span>
                                <input type="text" x-model="newSlideInput" @keydown.enter.prevent="addSlideFromUrl()"
                                       placeholder="e.g. /images/seminar-logo-design.jpg or https://..."
                                       class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-mono text-slate-800 bg-white focus:border-pink-500 outline-none w-full">
                                <button type="button" @click.prevent="addSlideFromUrl()"
                                        class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-pink-600 text-white font-bold text-xs transition-all shrink-0">
                                    + স্লাইড যোগ করুন
                                </button>
                            </div>
                        </div>

                        <!-- Hidden Inputs for Form Submission -->
                        <input type="hidden" name="flagship_slides" :value="JSON.stringify(slides)">
                        <input type="hidden" name="flagship_image_url" :value="slides[0] || img_url">
                        <input type="hidden" name="flagship_slideshow_interval" :value="slideshowInterval">

                        <!-- Overlay Text Settings -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
                            <h5 class="text-xs font-black uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                                <span>ইমেজের ওপরের টেক্সট ও ক্যাপসুল ব্যাজ সেটিংস (Overlay Texts on Slideshow)</span>
                            </h5>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">ক্যাপসুল ব্যাজ (Overlay Tag)</label>
                                    <input type="text" name="flagship_image_badge" x-model="img_badge"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-bold text-pink-600 bg-white outline-none">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">ওপরের হেডলাইন (Overlay Title)</label>
                                    <input type="text" name="flagship_image_title" x-model="img_title"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-bold text-slate-800 bg-white outline-none">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">ওপরের বিবরণ (Overlay Description)</label>
                                    <input type="text" name="flagship_image_desc" x-model="img_desc"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs text-slate-700 bg-white outline-none">
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Group 2: Main Skills Title & Badges -->
                    <div class="space-y-4 pt-2">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-lg bg-indigo-100 text-indigo-700 text-xs font-black">২</span>
                                <span>মূল হেডলাইন ও ব্যাজ সেটিংস (Main Title & Badges)</span>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">বামপাশের প্রধান হেডলাইন এবং উপরের ৩টি ক্যাপসুল ব্যাজ টেক্সট।</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                <span class="text-pink-600">★</span> মূল স্কিল হেডলাইন (Skills Section Headline)
                            </label>
                            <input type="text" name="flagship_skills_title" x-model="skill_title"
                                   placeholder="৬টি হাই-ইনকাম স্কিল + আন্তর্জাতিক মার্কেটপ্লেস ও ডিরেক্ট ক্লায়েন্ট অনবোর্ডিং"
                                   class="w-full px-4 py-3 rounded-2xl border-2 border-pink-300 focus:border-pink-600 font-bold text-sm text-slate-900 bg-pink-50/20 outline-none transition-all">
                            <p class="text-[10px] text-pink-600 font-semibold mt-1">ছবিতে মার্ক করা প্রধান টাইটেল</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-1">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">ব্যাজ ১ (ভর্তি স্ট্যাটাস)</label>
                                <input type="text" name="flagship_badge_admission" x-model="badge_admission"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-bold text-slate-800 bg-white outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">ব্যাজ ২ (কোর্সের মেয়াদ)</label>
                                <input type="text" name="flagship_badge_duration" x-model="badge_duration"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-bold text-slate-800 bg-white outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">ব্যাজ ৩ (রেটিং ও শিক্ষার্থী)</label>
                                <input type="text" name="flagship_badge_rating" x-model="badge_rating"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-bold text-slate-800 bg-white outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Group 3: High-Income Skills & Features Cards (Dynamic Repeater) -->
                    <div class="space-y-4 pt-2">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
                            <div>
                                <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-black">৩</span>
                                    <span>হাই-ইনকাম স্কিল ও ফিচার কার্ড ম্যানেজমেন্ট (Skills & Feature Cards)</span>
                                </h4>
                                <p class="text-xs text-slate-500 mt-0.5">এখানে যতখুশি স্কিল/ফিচার কার্ড যোগ করুন, এডিট করুন, আইকন ও কালার সিলেক্ট করুন অথবা রিমুভ করুন।</p>
                            </div>
                            <button type="button" @click="addSkill()"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black shadow-sm shadow-emerald-600/30 transition-all cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                <span>+ নতুন স্কিল / ফিচার বক্স যোগ করুন</span>
                            </button>
                        </div>

                        <!-- Hidden input to post the skills array as JSON to SiteSetting -->
                        <input type="hidden" name="flagship_skills_list" :value="JSON.stringify(skills)">

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <template x-for="(skill, idx) in skills" :key="idx">
                                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 hover:border-slate-300 transition-all space-y-3 relative group">
                                    <!-- Header with Index, Move & Delete -->
                                    <div class="flex items-center justify-between border-b border-slate-200/60 pb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2.5 h-2.5 rounded-full shrink-0" :class="getColorDotClass(skill.color)"></span>
                                            <span class="text-xs font-extrabold text-slate-800" x-text="`বক্স #${idx + 1}`"></span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <!-- Move Up -->
                                            <button type="button" @click="moveSkill(idx, -1)" :disabled="idx === 0"
                                                    class="p-1 rounded text-slate-400 hover:text-slate-700 disabled:opacity-30 disabled:cursor-not-allowed cursor-pointer" title="Move Up">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
                                            </button>
                                            <!-- Move Down -->
                                            <button type="button" @click="moveSkill(idx, 1)" :disabled="idx === skills.length - 1"
                                                    class="p-1 rounded text-slate-400 hover:text-slate-700 disabled:opacity-30 disabled:cursor-not-allowed cursor-pointer" title="Move Down">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                                            </button>
                                            <!-- Delete -->
                                            <button type="button" @click="removeSkill(idx)"
                                                    class="p-1 rounded text-rose-400 hover:text-rose-600 hover:bg-rose-50 cursor-pointer" title="Delete Card">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Title -->
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-600 mb-1">স্কিলের নাম (Title)</label>
                                        <input type="text" x-model="skill.title" placeholder="যেমন: লোগো ও ব্র্যান্ড আইডেন্টিটি"
                                               class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-bold text-slate-900 bg-white outline-none">
                                    </div>

                                    <!-- Subtitle / Tools -->
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-600 mb-1">টুলস / বিবরণ (Subtitle)</label>
                                        <input type="text" x-model="skill.subtitle" placeholder="যেমন: Adobe Illustrator, Vector Crafting"
                                               class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs text-slate-700 bg-white outline-none">
                                    </div>

                                    <!-- Icon and Color selectors -->
                                    <div class="grid grid-cols-2 gap-2 pt-1">
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-500 mb-1">আইকন (Icon)</label>
                                            <select x-model="skill.icon" class="w-full px-2 py-1.5 rounded-lg border border-slate-200 text-xs bg-white text-slate-800 outline-none cursor-pointer">
                                                <option value="logo">লোগো / পেন (Vector)</option>
                                                <option value="design">ডিজাইন / UI-UX</option>
                                                <option value="web">ওয়েব / কোডিং (Code)</option>
                                                <option value="marketing">মার্কেটিং / গ্রোথ</option>
                                                <option value="video">ভিডিও / মোশন</option>
                                                <option value="audio">ভয়েস / অডিও</option>
                                                <option value="english">ইংলিশ / চ্যাট</option>
                                                <option value="ai">AI / প্রম্পট</option>
                                                <option value="star">স্টার / স্পেশাল</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-500 mb-1">কালার একসেন্ট (Color)</label>
                                            <select x-model="skill.color" class="w-full px-2 py-1.5 rounded-lg border border-slate-200 text-xs bg-white text-slate-800 outline-none cursor-pointer">
                                                <option value="pink">গোলাপী (Pink)</option>
                                                <option value="blue">নীল (Blue)</option>
                                                <option value="emerald">পান্না সবুজ (Emerald)</option>
                                                <option value="purple">বেগুনী (Purple)</option>
                                                <option value="amber">হলুদ / আম্বর (Amber)</option>
                                                <option value="green">সবুজ (Green)</option>
                                                <option value="indigo">ইন্ডিগো (Indigo)</option>
                                                <option value="rose">রোজ রেড (Rose)</option>
                                                <option value="cyan">সায়ান (Cyan)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Group 4: Course Fee & CTA -->
                    <div class="space-y-4 pt-2">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-lg bg-amber-100 text-amber-800 text-xs font-black">৪</span>
                                <span>কোর্স ফি ও বাটন সেটিংস (Fee & CTA Button)</span>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">ফি এর পরিমাণ, সময়সীমা এবং পে নাউ বাটন টেক্সট।</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">কোর্স ফি (Program Fee)</label>
                                <input type="text" name="flagship_fee" x-model="fee"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-bold text-xs text-slate-900 bg-white outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">সময়সীমা লেবেল (Duration Label)</label>
                                <input type="text" name="flagship_fee_duration" x-model="fee_duration"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs text-slate-700 bg-white outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">বাটন টেক্সট (CTA Button)</label>
                                <input type="text" name="flagship_cta_text" x-model="cta_text"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-bold text-xs text-pink-600 bg-white outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Submit Bar -->
                    <div class="pt-5 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-2 text-xs text-slate-500">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>সংরক্ষণ করার সাথে সাথেই পরিবর্তনগুলো হোমপেজে কার্যকর হবে।</span>
                        </div>

                        <button type="submit"
                                class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-700 hover:to-rose-700 text-white font-black text-sm shadow-xl shadow-pink-500/25 transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2.5 cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>ফ্ল্যাগশিপ কোর্স ও স্কিল পরিবর্তন সংরক্ষণ করুন</span>
                        </button>
                    </div>

                </form>

            </div>

            <!-- Section 1C: Micro Jobs Program Spotlight & Motion Video Editor Card -->
            <div class="p-6 sm:p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-8"
                 x-data="{
                     media_type: {{ json_encode($settings['scholarship_media_type'] ?? 'video') }},
                     media_video: {{ json_encode($settings['scholarship_media_video'] ?? '/videos/micro-jobs-promo-video.mp4') }},
                     media_image: {{ json_encode($settings['scholarship_media_image'] ?? '/images/course-motion-graphics-sample.jpg') }},
                     badge_ribbon: {{ json_encode($settings['scholarship_badge_ribbon'] ?? 'SPECIAL ADMISSION') }},
                     badge_open: {{ json_encode($settings['scholarship_badge_open'] ?? 'NO ADMISSION FEE') }},
                     prog_tag: {{ json_encode($settings['scholarship_program_tag'] ?? 'Student Micro Earning Hub') }},
                     prog_title: {{ json_encode($settings['scholarship_program_title'] ?? 'Micro Jobs Program') }},
                     fee: {{ json_encode($settings['scholarship_fee'] ?? '') }},
                     fee_period: {{ json_encode($settings['scholarship_fee_period'] ?? '') }},
                     hl_text: {{ json_encode($settings['scholarship_highlight_text'] ?? 'জিরো অ্যাডমিশন ফি • ১০০% ফ্রি জয়েনিং') }},
                     hl_badge: {{ json_encode($settings['scholarship_highlight_badge'] ?? 'সবার জন্য উন্মুক্ত') }},
                     head_tag: {{ json_encode($settings['scholarship_heading_tag'] ?? 'মর্নিং-আইটি মাইক্রো জবস প্রোগ্রাম') }},
                     head_title: {{ json_encode($settings['scholarship_heading_title'] ?? 'Start your income journey by completing small tasks without any admission fee or admission.') }},
                     head_desc: {{ json_encode($settings['scholarship_heading_desc'] ?? 'এখানে ডিজিটাল মার্কেটিং, সোশ্যাল প্রমোশন, ওয়েবসাইট বা সফটওয়্যার প্রমোশন, ই-কমার্স প্রডাক্ট সার্ভিস রিভিউ, গুগল ম্যাপ রিভিউ এর মত ছোট ছোট কাজগুলো করতে পারবেন, কোন প্রকার শর্ত ছাড়া।') }},
                     chk_1: {{ json_encode($settings['scholarship_check_1'] ?? '১০০% পেমেন্ট গ্যারান্টি') }},
                     chk_2: {{ json_encode($settings['scholarship_check_2'] ?? 'দৈনিক সর্বোচ্চ ২ বার টাকা তোলা যায়') }},
                     chk_3: {{ json_encode($settings['scholarship_check_3'] ?? 'আবেদনের সর্বোচ্চ ৭ ঘণ্টার ভিতর ব্যালেন্স ট্রান্সফারের নিশ্চয়তা') }},
                     chk_4: {{ json_encode($settings['scholarship_check_4'] ?? '') }},
                     btn_pri_text: {{ json_encode($settings['scholarship_btn_primary_text'] ?? 'See Micro Jobs') }},
                     btn_pri_url: {{ json_encode($settings['scholarship_btn_primary_url'] ?? '/micro-job-panel') }},
                     btn_sec_text: {{ json_encode($settings['scholarship_btn_secondary_text'] ?? 'সিলেবাস ও বিস্তারিত দেখুন') }},
                     btn_sec_url: {{ json_encode($settings['scholarship_btn_secondary_url'] ?? '/courses') }},
                     uploadingVideo: false,
                     uploadingImage: false
                 }">
                
                <!-- Section Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200/80">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-pink-600 to-purple-600 text-white flex items-center justify-center font-black shadow-lg shadow-pink-500/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-heading font-black text-lg text-slate-950">কার্ড ৩: মাইক্রো জবস প্রোগ্রাম স্পটলাইট ও ভিডিও (Micro Jobs Program Video)</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-pink-100 text-pink-700">#scholarship</span>
                            </div>
                            <p class="text-xs text-slate-500">হোমপেজের নিচের 'Micro Jobs Program' কার্ড ও কোর্স পেজের প্রোমো ভিডিও এবং কনটেন্ট এখান থেকে সহজেই পরিবর্তন করুন।</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.content.update') }}" method="POST" class="space-y-8">
                    @csrf
                    <input type="hidden" name="group" value="home">
                    <input type="hidden" name="tab" value="home">

                    <!-- 1. Media Type Selector (Motion Video vs Image) -->
                    <div class="p-6 rounded-2xl bg-gradient-to-br from-slate-50 to-slate-100 border border-slate-200/80 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <h4 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>কোর্স মিডিয়া ফরম্যাট নির্বাচন করুন (Media Type)</span>
                                </h4>
                                <p class="text-xs text-slate-500">আপনি কি মোশন ভিডিও (MP4/WebM) নাকি স্ট্যাটিক ইমেজ প্রদর্শন করতে চান?</p>
                            </div>
                            <div class="inline-flex rounded-xl bg-slate-200/80 p-1">
                                <label class="cursor-pointer px-4 py-2 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5"
                                       :class="media_type === 'video' ? 'bg-pink-600 text-white shadow-md' : 'text-slate-700 hover:text-slate-950'">
                                    <input type="radio" name="scholarship_media_type" value="video" x-model="media_type" class="sr-only">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>মোশন ভিডিও (Motion Video)</span>
                                </label>
                                <label class="cursor-pointer px-4 py-2 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5"
                                       :class="media_type === 'image' ? 'bg-pink-600 text-white shadow-md' : 'text-slate-700 hover:text-slate-950'">
                                    <input type="radio" name="scholarship_media_type" value="image" x-model="media_type" class="sr-only">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>স্ট্যাটিক ব্যানার ইমেজ (Image)</span>
                                </label>
                            </div>
                        </div>

                        <!-- Motion Video Options (Show when media_type === 'video') -->
                        <div x-show="media_type === 'video'" class="pt-4 border-t border-slate-200/80 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-800">
                                    মোশন ভিডিও ফাইল আপলোড (MP4 / WebM)
                                </label>
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <label class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-pink-600 text-white font-bold text-xs cursor-pointer transition-all flex items-center gap-2 shadow-sm shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                        <span x-text="uploadingVideo ? 'ভিডিও আপলোড হচ্ছে...' : 'নতুন ভিডিও আপলোড করুন'"></span>
                                        <input type="file" @change="morningUploadCmsMedia($event.target.files[0], (v) => uploadingVideo = v, (url) => { media_video = url; media_type = 'video'; })" accept="video/mp4,video/webm,video/ogg" class="hidden" :disabled="uploadingVideo">
                                    </label>
                                    <button type="button" @click="media_video = '/videos/micro-jobs-promo-video.mp4'; media_type = 'video';" 
                                            class="px-3 py-2 rounded-xl bg-pink-50 hover:bg-pink-100 text-pink-700 font-bold text-[11px] border border-pink-200 transition-colors cursor-pointer">
                                        মাইক্রো-জবস প্রোমো ভিডিও সেট করুন
                                    </button>
                                    <button type="button" @click="media_video = '/videos/sample-course-motion.mp4'; media_type = 'video';" 
                                            class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] transition-colors cursor-pointer">
                                        স্যাম্পল ভিডিও
                                    </button>
                                </div>
                                <div class="space-y-1.5">
                                    <span class="text-[11px] text-slate-500 font-medium">অথবা সরাসরি ভিডিও লিংক (URL) লিখুন:</span>
                                    <input type="text" name="scholarship_media_video" x-model="media_video"
                                           placeholder="যেমন: /videos/micro-jobs-promo-video.mp4 বা সরাসরি MP4 লিংক"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-mono text-xs text-slate-800 bg-white outline-none">
                                    <label class="inline-flex items-center gap-2 pt-1 cursor-pointer text-[11px] font-bold text-slate-700">
                                        <input type="checkbox" name="sync_to_hero" value="1" class="w-4 h-4 text-pink-600 rounded border-slate-300">
                                        <span>সেভ করার সময় একই ভিডিও উপরের <strong>Hero Showcase</strong>-এও সিঙ্ক করুন</span>
                                    </label>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-800">
                                    ভিডিও পোস্টার / স্যাম্পল ইমেজ (Poster Image / Thumbnail)
                                </label>
                                <div class="flex items-center gap-3">
                                    <label class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-pink-600 text-white font-bold text-xs cursor-pointer transition-all flex items-center gap-2 shadow-sm shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span x-text="uploadingImage ? 'ছবি আপলোড হচ্ছে...' : 'পোস্টার ফটো আপলোড'"></span>
                                        <input type="file" @change="morningUploadCmsMedia($event.target.files[0], (v) => uploadingImage = v, (url) => { media_image = url; })" accept="image/*" class="hidden" :disabled="uploadingImage">
                                    </label>
                                    <button type="button" @click="media_image = '/images/course-motion-graphics-sample.jpg'" 
                                            class="px-3 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-[11px] border border-indigo-200 transition-colors cursor-pointer">
                                        স্যাম্পল ৩ডি ছবি সেট করুন
                                    </button>
                                </div>
                                <div class="space-y-1">
                                    <span class="text-[11px] text-slate-500 font-medium">পোস্টার বা থাম্বনেইল ছবির লিংক:</span>
                                    <input type="text" name="scholarship_media_image" x-model="media_image"
                                           placeholder="/images/course-motion-graphics-sample.jpg"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-mono text-xs text-slate-800 bg-white outline-none">
                                </div>
                            </div>
                        </div>

                        <!-- Static Image Options (Show when media_type === 'image') -->
                        <div x-show="media_type === 'image'" class="pt-4 border-t border-slate-200/80 space-y-3" style="display: none;">
                            <label class="block text-xs font-bold text-slate-800">
                                ব্যানার ফটো পরিবর্তন (Upload Image or URL)
                            </label>
                            <div class="flex flex-wrap items-center gap-3">
                                <label class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-pink-600 text-white font-bold text-xs cursor-pointer transition-all flex items-center gap-2 shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span x-text="uploadingImage ? 'ছবি আপলোড হচ্ছে...' : 'ছবি আপলোড করুন'"></span>
                                    <input type="file" @change="morningUploadCmsMedia($event.target.files[0], (v) => uploadingImage = v, (url) => { media_image = url; })" accept="image/*" class="hidden" :disabled="uploadingImage">
                                </label>
                                <button type="button" @click="media_image = '/images/course-motion-graphics-sample.jpg'" 
                                        class="px-3 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-[11px] border border-indigo-200 transition-colors cursor-pointer">
                                    স্যাম্পল ৩ডি মোশন ছবি ব্যবহার করুন
                                </button>
                                <button type="button" @click="media_image = '/images/course-graphic-design-3d.jpg'" 
                                        class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] transition-colors cursor-pointer">
                                    অরিজিনাল গ্রাফিক্স ছবি ব্যবহার করুন
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Real-Time Interactive Live Preview Card -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span>লাইভ প্রিভিউ (হোমপেজে যেভাবে হুবহু প্রদর্শিত হবে):</span>
                            </span>
                            <span class="text-[11px] text-slate-400 font-medium">রিয়েল-টাইম লাইভ পরিবর্তন</span>
                        </div>

                        <div class="bg-[#FAFAFC] p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-inner">
                            <div class="max-w-[1000px] mx-auto bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xl relative overflow-hidden">
                                
                                <!-- Top Right Ribbon -->
                                <div class="absolute -right-12 top-7 bg-gradient-to-r from-pink-600 to-rose-600 text-white font-extrabold text-[10px] uppercase tracking-widest py-1.5 px-14 rotate-45 shadow-md"
                                     x-text="badge_ribbon">
                                </div>

                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                                    
                                    <!-- Left Course Spotlight Visual (5 Cols) -->
                                    <div class="lg:col-span-5 flex justify-center">
                                        <div class="w-full max-w-[320px] bg-slate-900 rounded-3xl overflow-hidden shadow-xl border-2 border-slate-800 flex flex-col justify-between">
                                            
                                            <!-- Media Area -->
                                            <div class="relative h-40 overflow-hidden bg-slate-950">
                                                <template x-if="media_type === 'video'">
                                                    <div class="w-full h-full relative">
                                                        <video autoplay loop muted playsinline controls preload="metadata" :poster="media_image" :src="media_video" class="w-full h-full object-cover"></video>
                                                        <div class="absolute bottom-2 right-2 bg-black/70 backdrop-blur-md text-white font-bold text-[9px] px-2 py-0.5 rounded-md flex items-center gap-1">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-pink-500 animate-pulse"></span>
                                                            <span>Motion Video Playing</span>
                                                        </div>
                                                    </div>
                                                </template>
                                                <template x-if="media_type === 'image'">
                                                    <img :src="media_image" alt="Course Spotlight" class="w-full h-full object-cover">
                                                </template>

                                                <div class="absolute top-3 left-3 bg-pink-600 text-white font-extrabold text-[10px] uppercase px-3 py-1 rounded-full shadow-md"
                                                     x-text="badge_open">
                                                </div>
                                            </div>

                                            <!-- Course Info Box -->
                                            <div class="p-5 bg-white space-y-3 text-slate-800">
                                                <div>
                                                    <span class="text-[10px] font-bold text-pink-600 uppercase tracking-wider block" x-text="prog_tag"></span>
                                                    <h4 class="font-heading font-extrabold text-sm text-slate-900 leading-snug" x-text="prog_title"></h4>
                                                </div>

                                                <div class="flex items-baseline gap-2">
                                                    <span class="font-heading text-2xl font-black text-slate-950 tracking-tight" x-text="fee"></span>
                                                    <span class="text-[11px] text-slate-500 font-bold" x-text="fee_period"></span>
                                                </div>

                                                <div class="p-2.5 bg-slate-50 rounded-xl border border-dashed border-pink-300 text-[11px] font-bold text-pink-700 flex items-center justify-between">
                                                    <span x-text="hl_text"></span>
                                                    <span class="text-[9px] bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-md" x-text="hl_badge"></span>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <!-- Right Offer Details & CTA (7 Cols) -->
                                    <div class="lg:col-span-7 space-y-4 text-left">
                                        <div class="space-y-2">
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-pink-50 text-pink-700 text-xs font-bold uppercase tracking-wider">
                                                <svg class="w-3.5 h-3.5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
                                                <span x-text="head_tag"></span>
                                            </span>
                                            <h3 class="font-heading font-extrabold text-xl sm:text-2xl text-slate-900 leading-tight" x-text="head_title"></h3>
                                            <p class="text-xs text-slate-600 leading-relaxed" x-text="head_desc"></p>
                                        </div>

                                        <!-- Checklist -->
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-slate-700">
                                            <div class="flex items-center gap-2">
                                                <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-[10px]">✓</span>
                                                <span x-text="chk_1"></span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-[10px]">✓</span>
                                                <span x-text="chk_2"></span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-[10px]">✓</span>
                                                <span x-text="chk_3"></span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-[10px]">✓</span>
                                                <span x-text="chk_4"></span>
                                            </div>
                                        </div>

                                        <!-- CTA Buttons -->
                                        <div class="flex flex-wrap items-center gap-3 pt-2">
                                            <span class="px-6 py-2.5 rounded-full bg-[#E11D74] text-white font-bold text-xs shadow-md shadow-pink-500/20" x-text="btn_pri_text"></span>
                                            <span class="px-5 py-2.5 rounded-full bg-slate-900 text-white font-bold text-xs" x-text="btn_sec_text"></span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Text & Details Inputs -->
                    <div class="space-y-6">
                        <h4 class="font-bold text-sm text-slate-900 flex items-center gap-2 border-b border-slate-200 pb-3">
                            <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            <span>সেকশনের টেক্সট ও শিরোনাম সম্পাদনা (Content Fields)</span>
                        </h4>

                        <!-- Top Ribbon & Admission Badge -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">টপ-রাইট কর্নার রিবন টেক্সট (Top Ribbon)</label>
                                <input type="text" name="scholarship_badge_ribbon" x-model="badge_ribbon"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-bold text-xs text-slate-800 bg-white outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">ইমেজ/ভিডিও ব্যাজ (Card Badge)</label>
                                <input type="text" name="scholarship_badge_open" x-model="badge_open"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-bold text-xs text-pink-600 bg-white outline-none">
                            </div>
                        </div>

                        <!-- Program Tag & Title -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">কোর্স প্রোগ্রাম ট্যাগ (Program Tag)</label>
                                <input type="text" name="scholarship_program_tag" x-model="prog_tag"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-bold text-xs text-slate-800 bg-white outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">কোর্স প্রোগ্রাম টাইটেল (Program Title)</label>
                                <input type="text" name="scholarship_program_title" x-model="prog_title"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-bold text-xs text-slate-800 bg-white outline-none">
                            </div>
                        </div>

                        <!-- Price & Highlights -->
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">কোর্স ফি (Fee)</label>
                                <input type="text" name="scholarship_fee" x-model="fee"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-black text-xs text-slate-900 bg-white outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">কোর্সের মেয়াদ (Period)</label>
                                <input type="text" name="scholarship_fee_period" x-model="fee_period"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-bold text-xs text-slate-600 bg-white outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">হাইলাইট ফিচার (Highlight Text)</label>
                                <input type="text" name="scholarship_highlight_text" x-model="hl_text"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-bold text-xs text-pink-700 bg-white outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">হাইলাইট ব্যাজ (Status)</label>
                                <input type="text" name="scholarship_highlight_badge" x-model="hl_badge"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-bold text-xs text-emerald-700 bg-white outline-none">
                            </div>
                        </div>

                        <!-- Main Heading & Description -->
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div class="sm:col-span-1">
                                    <label class="block text-xs font-bold text-slate-700 mb-1">সেকশন ট্যাগলাইন (Section Tag)</label>
                                    <input type="text" name="scholarship_heading_tag" x-model="head_tag"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-bold text-xs text-pink-700 bg-white outline-none">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-bold text-slate-700 mb-1">সেকশন মূল শিরোনাম (Main Heading)</label>
                                    <input type="text" name="scholarship_heading_title" x-model="head_title"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-bold text-xs text-slate-900 bg-white outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">সেকশন বিবরণ (Description)</label>
                                <textarea name="scholarship_heading_desc" x-model="head_desc" rows="2"
                                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 font-medium text-xs text-slate-800 bg-white outline-none"></textarea>
                            </div>
                        </div>

                        <!-- 4 Checklist Items -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                            <label class="block text-xs font-bold text-slate-800">৪টি চেকলিস্ট ফিচার পয়েন্ট (Checklist Features)</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <span class="text-[10px] text-slate-500 font-bold block mb-1">পয়েন্ট ১</span>
                                    <input type="text" name="scholarship_check_1" x-model="chk_1"
                                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-pink-500 font-medium text-xs text-slate-800 bg-white outline-none">
                                </div>
                                <div>
                                    <span class="text-[10px] text-slate-500 font-bold block mb-1">পয়েন্ট ২</span>
                                    <input type="text" name="scholarship_check_2" x-model="chk_2"
                                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-pink-500 font-medium text-xs text-slate-800 bg-white outline-none">
                                </div>
                                <div>
                                    <span class="text-[10px] text-slate-500 font-bold block mb-1">পয়েন্ট ৩</span>
                                    <input type="text" name="scholarship_check_3" x-model="chk_3"
                                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-pink-500 font-medium text-xs text-slate-800 bg-white outline-none">
                                </div>
                                <div>
                                    <span class="text-[10px] text-slate-500 font-bold block mb-1">পয়েন্ট ৪</span>
                                    <input type="text" name="scholarship_check_4" x-model="chk_4"
                                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-pink-500 font-medium text-xs text-slate-800 bg-white outline-none">
                                </div>
                            </div>
                        </div>

                        <!-- CTA Buttons -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-700">প্রাইমারি বাটন (Primary CTA)</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" name="scholarship_btn_primary_text" x-model="btn_pri_text" placeholder="বাটন টেক্সট"
                                           class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-pink-500 font-bold text-xs text-pink-600 bg-white outline-none">
                                    <input type="text" name="scholarship_btn_primary_url" x-model="btn_pri_url" placeholder="বাটন লিংক"
                                           class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-pink-500 font-mono text-xs text-slate-700 bg-white outline-none">
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-700">সেকেন্ডারি বাটন (Secondary CTA)</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" name="scholarship_btn_secondary_text" x-model="btn_sec_text" placeholder="বাটন টেক্সট"
                                           class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-pink-500 font-bold text-xs text-slate-800 bg-white outline-none">
                                    <input type="text" name="scholarship_btn_secondary_url" x-model="btn_sec_url" placeholder="বাটন লিংক"
                                           class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-pink-500 font-mono text-xs text-slate-700 bg-white outline-none">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Bar -->
                    <div class="pt-5 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-2 text-xs text-slate-500">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>সেভ বাটনে চাপার সাথে সাথেই মোশন ভিডিও এবং টেক্সট হোমপেজে লাইভ হবে।</span>
                        </div>

                        <button type="submit"
                                class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-gradient-to-r from-purple-600 via-pink-600 to-rose-600 hover:from-purple-700 hover:to-rose-700 text-white font-black text-sm shadow-xl shadow-pink-500/25 transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2.5 cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>মোশন ভিডিও ও স্পটলাইট পরিবর্তন সংরক্ষণ করুন</span>
                        </button>
                    </div>

                </form>

            </div>

            <!-- Card 4: Working With & Marketplace Partners Manager (Add / Remove / Edit) -->
            @php
                $rawPartnersSettings = \App\Models\SiteSetting::get('partners_list');
                $currentPartners = !empty($rawPartnersSettings) ? json_decode($rawPartnersSettings, true) : null;
                if (empty($currentPartners) || !is_array($currentPartners)) {
                    $currentPartners = [
                        ['name' => 'Mitlance', 'badge' => 'Our Platform', 'badge_color' => 'indigo', 'preset' => 'mitlance', 'logo_url' => '/images/mitlance-logo.png', 'url' => 'https://mitlance.com'],
                        ['name' => 'fiverr.', 'badge' => '', 'badge_color' => 'emerald', 'preset' => 'custom', 'logo_url' => '/images/partners/partner-fiverr.jpg', 'url' => 'https://www.fiverr.com'],
                        ['name' => 'Freelancer', 'badge' => '', 'badge_color' => 'cyan', 'preset' => 'custom', 'logo_url' => '/images/partners/partner-freelancer.jpg', 'url' => 'https://www.freelancer.com'],
                        ['name' => 'Guru', 'badge' => '', 'badge_color' => 'blue', 'preset' => 'custom', 'logo_url' => '/images/partners/partner-guru.jpg', 'url' => 'https://www.guru.com'],
                        ['name' => 'Bismillahnokshikaj', 'badge' => 'Client', 'badge_color' => 'amber', 'preset' => 'custom', 'logo_url' => '/images/partners/partner-bismillah-nokshikaj.png', 'url' => 'http://bismillahnokshikaj.com/'],
                        ['name' => '99designs', 'badge' => '', 'badge_color' => 'amber', 'preset' => 'custom', 'logo_url' => '/images/partners/partner-99designs.jpg', 'url' => 'https://99designs.com'],
                        ['name' => 'DesignCrowd', 'badge' => '', 'badge_color' => 'cyan', 'preset' => 'custom', 'logo_url' => '/images/partners/partner-designcrowd.jpg', 'url' => 'https://www.designcrowd.com'],
                        ['name' => 'Meta', 'badge' => '', 'badge_color' => 'blue', 'preset' => 'custom', 'logo_url' => '/images/partners/partner-meta.jpg', 'url' => 'https://www.meta.com'],
                        ['name' => 'রহনপুর জেনারেল হাসপাতাল', 'badge' => 'Client', 'badge_color' => 'blue', 'preset' => 'custom', 'logo_url' => '/images/partners/partner-rohanpur-hospital.jpg', 'url' => 'https://www.facebook.com'],
                    ];
                }
            @endphp
            <div class="p-6 sm:p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-8"
                 x-data="{
                     title: {{ json_encode($settings['partners_title'] ?? 'Working With') }},
                     subtitle: {{ json_encode($settings['partners_subtitle'] ?? 'Trusted by international freelancing marketplaces, tech platforms & partner networks') }},
                     partners: {{ json_encode($currentPartners) }},
                     uploadingIndex: null,
                     presetOptions: [
                         { key: 'mitlance', label: 'Mitlance (অফিসিয়াল মার্কেটপ্লেস)' },
                         { key: 'upwork', label: 'Upwork (মার্কেটপ্লেস)' },
                         { key: 'fiverr', label: 'Fiverr (মার্কেটপ্লেস)' },
                         { key: 'freelancer', label: 'Freelancer (মার্কেটপ্লেস)' },
                         { key: 'guru', label: 'Guru.com (মার্কেটপ্লেস)' },
                         { key: 'shutterstock', label: 'Shutterstock (স্টক ও ডিজাইন)' },
                         { key: 'google', label: 'Google (সার্চ ও পার্টনার)' },
                         { key: 'google_ads', label: 'Google Ads (সার্চ ও ডিসপ্লে)' },
                         { key: 'youtube', label: 'YouTube (ভিডিও ও পার্টনার)' },
                         { key: 'meta', label: 'Meta (ফেসবুক / ইনস্টাগ্রাম)' },
                         { key: 'linkedin', label: 'LinkedIn (প্রফেশনাল নেটওয়ার্ক)' },
                         { key: 'github', label: 'GitHub (ডেভেলপার প্ল্যাটফর্ম)' },
                         { key: 'envato', label: 'Envato / ThemeForest' },
                         { key: 'behance', label: 'Behance (পোর্টফোলিও)' },
                         { key: 'dribbble', label: 'Dribbble (ডিজাইন শোকেস)' },
                         { key: 'custom', label: 'কাস্টম লোগো / ফাইল আপলোড' }
                     ],
                     badgeColorOptions: [
                         { key: 'indigo', label: 'Indigo (নীল-বেগুনী)' },
                         { key: 'pink', label: 'Pink (গোলাপী)' },
                         { key: 'emerald', label: 'Emerald (সবুজ)' },
                         { key: 'cyan', label: 'Cyan (সায়ান)' },
                         { key: 'amber', label: 'Amber (কমলা)' },
                         { key: 'blue', label: 'Blue (নীল)' },
                         { key: 'red', label: 'Red (লাল)' }
                     ],
                     addPartner() {
                         this.partners.push({
                             name: 'নতুন প্ল্যাটফর্ম / কোম্পানি',
                             badge: '',
                             badge_color: 'indigo',
                             preset: 'custom',
                             logo_url: '',
                             url: 'https://'
                         });
                     },
                     removePartner(index) {
                         if (this.partners.length <= 1) {
                             alert('কমপক্ষে একটি পার্টনার কার্ড থাকতে হবে!');
                             return;
                         }
                         if (confirm('আপনি কি নিশ্চিত এই পার্টনার কার্ডটি মুছে ফেলতে চান?')) {
                             this.partners.splice(index, 1);
                         }
                     },
                     moveUp(index) {
                         if (index > 0) {
                             const item = this.partners.splice(index, 1)[0];
                             this.partners.splice(index - 1, 0, item);
                         }
                     },
                     moveDown(index) {
                         if (index < this.partners.length - 1) {
                             const item = this.partners.splice(index, 1)[0];
                             this.partners.splice(index + 1, 0, item);
                         }
                     },
                     resetDefaults() {
                         if (confirm('সকল পার্টনার কি ডিফল্ট মার্কেটপ্লেস ও প্ল্যাটফর্মে রিসেট করতে চান?')) {
                             this.partners = [
                                 { name: 'Mitlance', badge: 'Our Platform', badge_color: 'indigo', preset: 'mitlance', logo_url: '/images/mitlance-logo.png', url: 'https://mitlance.com' },
                                 { name: 'fiverr.', badge: '', badge_color: 'emerald', preset: 'custom', logo_url: '/images/partners/partner-fiverr.jpg', url: 'https://www.fiverr.com' },
                                 { name: 'Freelancer', badge: '', badge_color: 'cyan', preset: 'custom', logo_url: '/images/partners/partner-freelancer.jpg', url: 'https://www.freelancer.com' },
                                 { name: 'Guru', badge: '', badge_color: 'blue', preset: 'custom', logo_url: '/images/partners/partner-guru.jpg', url: 'https://www.guru.com' },
                                 { name: 'Bismillahnokshikaj', badge: 'Client', badge_color: 'amber', preset: 'custom', logo_url: '/images/partners/partner-bismillah-nokshikaj.png', url: 'http://bismillahnokshikaj.com/' },
                                 { name: '99designs', badge: '', badge_color: 'amber', preset: 'custom', logo_url: '/images/partners/partner-99designs.jpg', url: 'https://99designs.com' },
                                 { name: 'DesignCrowd', badge: '', badge_color: 'cyan', preset: 'custom', logo_url: '/images/partners/partner-designcrowd.jpg', url: 'https://www.designcrowd.com' },
                                 { name: 'Meta', badge: '', badge_color: 'blue', preset: 'custom', logo_url: '/images/partners/partner-meta.jpg', url: 'https://www.meta.com' },
                                 { name: 'রহনপুর জেনারেল হাসপাতাল', badge: 'Client', badge_color: 'blue', preset: 'custom', logo_url: '/images/partners/partner-rohanpur-hospital.jpg', url: 'https://www.facebook.com' }
                             ];
                         }
                     },
                     async uploadLogo(event, index) {
                         const file = event.target.files[0];
                         if (!file) return;
                         this.uploadingIndex = index;
                         const formData = new FormData();
                         formData.append('file', file);
                         try {
                             const res = await fetch('{{ route('admin.content.upload-media') }}', {
                                 method: 'POST',
                                 headers: {
                                     'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                     'Accept': 'application/json'
                                 },
                                 body: formData
                             });
                             const data = await res.json();
                             if (data.success && data.url) {
                                 this.partners[index].logo_url = data.url;
                             } else {
                                 alert(data.message || 'Logo upload failed');
                             }
                         } catch(e) {
                             console.error(e);
                             alert('Logo upload failed');
                         } finally {
                             this.uploadingIndex = null;
                         }
                     }
                 }">
                
                <!-- Card Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200/80">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-600 via-indigo-600 to-purple-600 text-white flex items-center justify-center font-black shadow-lg shadow-indigo-500/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-heading font-black text-lg text-slate-950">কার্ড ৪: পার্টনার ও মার্কেটপ্লেস লোগো ম্যানেজার (Working With / Partners Manager — Add / Remove / Edit)</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-indigo-100 text-indigo-700">#partners</span>
                            </div>
                            <p class="text-xs text-slate-500">হোমপেজের 'Working With' সেকশনে যতখুশি নতুন মার্কেটপ্লেস/কোম্পানি যোগ করুন, লোগো পরিবর্তন করুন বা অপ্রয়োজনীয় কার্ড মুছে ফেলুন।</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <button type="button" @click="resetDefaults()"
                                class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>ডিফল্ট ৯টি পার্টনার রিস্টোর</span>
                        </button>
                        <button type="button" @click="addPartner()"
                                class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white font-bold text-xs shadow-md shadow-indigo-500/20 transition-all flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            <span>+ নতুন পার্টনার / প্ল্যাটফর্ম যোগ করুন</span>
                        </button>
                    </div>
                </div>

                <form action="{{ route('admin.content.update') }}" method="POST" class="space-y-8">
                    @csrf
                    <input type="hidden" name="group" value="home">
                    <input type="hidden" name="tab" value="home">
                    <input type="hidden" name="partners_list" :value="JSON.stringify(partners)">

                    <!-- Header Inputs -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 p-5 rounded-2xl border border-slate-200">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                <span class="text-indigo-600">★</span> সেকশন শিরোনাম (Title)
                            </label>
                            <input type="text" name="partners_title" x-model="title"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 font-extrabold text-sm text-slate-900 bg-white outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">সেকশন সাব-টাইটেল (Subtitle)</label>
                            <input type="text" name="partners_subtitle" x-model="subtitle"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 text-xs text-slate-700 bg-white outline-none">
                        </div>
                    </div>

                    <!-- Dynamic Partners Cards Grid (Add / Remove / Reorder) -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                                <span>পার্টনার ও মার্কেটপ্লেস তালিকা (<span x-text="partners.length"></span>টি কার্ড)</span>
                            </span>
                            <span class="text-[11px] text-slate-400 font-medium">উপরে/নিচে নিয়ে সাজাতে পারেন এবং প্রয়োজন অনুযায়ী নতুন যোগ বা মুছতে পারবেন</span>
                        </div>

                        <div class="space-y-4">
                            <template x-for="(partner, index) in partners" :key="index">
                                <div class="p-5 rounded-2xl bg-white border-2 border-slate-200 hover:border-indigo-400 transition-all shadow-sm space-y-4">
                                    
                                    <!-- Top Row: Card Index, Name & Action Controls -->
                                    <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                                        <div class="flex items-center gap-2">
                                            <span class="w-6 h-6 rounded-lg bg-indigo-100 text-indigo-700 font-bold text-xs flex items-center justify-center" x-text="index + 1"></span>
                                            <span class="font-heading font-extrabold text-sm text-slate-900" x-text="partner.name || 'নাম লিখুন'"></span>
                                            <template x-if="partner.badge">
                                                <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase text-white bg-indigo-600" x-text="partner.badge"></span>
                                            </template>
                                        </div>

                                        <!-- Reorder & Delete -->
                                        <div class="flex items-center gap-1.5">
                                            <button type="button" @click="moveUp(index)" :disabled="index === 0"
                                                    class="p-1.5 rounded-lg bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 text-slate-500 disabled:opacity-30 disabled:cursor-not-allowed transition-colors"
                                                    title="উপরে নিন">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                                            </button>
                                            <button type="button" @click="moveDown(index)" :disabled="index === partners.length - 1"
                                                    class="p-1.5 rounded-lg bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 text-slate-500 disabled:opacity-30 disabled:cursor-not-allowed transition-colors"
                                                    title="নিচে নিন">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                            </button>
                                            <button type="button" @click="removePartner(index)"
                                                    class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-600 hover:text-white text-red-600 text-xs font-bold transition-all flex items-center gap-1 cursor-pointer"
                                                    title="মুছে ফেলুন">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                <span>মুছে ফেলুন</span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Fields Grid -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                        
                                        <!-- Field 1: Brand / Company Name -->
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">কোম্পানি / ব্র্যান্ডের নাম</label>
                                            <input type="text" x-model="partner.name" placeholder="যেমন: Upwork, Fiverr..."
                                                   class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-indigo-500 font-bold text-xs text-slate-900 bg-white outline-none">
                                        </div>

                                        <!-- Field 2: Preset Icon / Logo -->
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">ব্র্যান্ড আইকন / প্রিসেট</label>
                                            <select x-model="partner.preset"
                                                    class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-indigo-500 text-xs font-semibold text-slate-800 bg-white outline-none">
                                                <template x-for="opt in presetOptions" :key="opt.key">
                                                    <option :value="opt.key" x-text="opt.label"></option>
                                                </template>
                                            </select>
                                        </div>

                                        <!-- Field 3: Target URL -->
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">ওয়েবসাইট লিংক (URL)</label>
                                            <input type="text" x-model="partner.url" placeholder="https://..."
                                                   class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-indigo-500 font-mono text-xs text-slate-800 bg-white outline-none">
                                        </div>

                                        <!-- Field 4: Optional Top Badge -->
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">টপ ব্যাজ (যেমন: Our Platform)</label>
                                            <div class="grid grid-cols-2 gap-1.5">
                                                <input type="text" x-model="partner.badge" placeholder="ব্যাজ (ঐচ্ছিক)"
                                                       class="w-full px-2.5 py-2 rounded-xl border border-slate-200 focus:border-indigo-500 font-bold text-xs text-indigo-600 bg-white outline-none">
                                                <select x-model="partner.badge_color"
                                                        class="w-full px-2 py-2 rounded-xl border border-slate-200 focus:border-indigo-500 text-[11px] font-semibold text-slate-700 bg-white outline-none">
                                                    <template x-for="bc in badgeColorOptions" :key="bc.key">
                                                        <option :value="bc.key" x-text="bc.label"></option>
                                                    </template>
                                                </select>
                                            </div>
                                        </div>

                                    </div>

                                    <!-- Logo Image Upload & URL Row -->
                                    <div class="pt-2 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center gap-3">
                                        <div class="flex items-center gap-2 shrink-0">
                                            <label class="px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-indigo-600 text-white font-bold text-xs cursor-pointer transition-all flex items-center gap-1.5 shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                <span x-text="uploadingIndex === index ? 'আপলোড হচ্ছে...' : 'লোগো ফটো আপলোড'"></span>
                                                <input type="file" @change="uploadLogo($event, index)" accept="image/*" class="hidden" :disabled="uploadingIndex === index">
                                            </label>
                                            <template x-if="partner.logo_url">
                                                <button type="button" @click="partner.logo_url = ''" class="text-[11px] text-red-500 hover:underline">
                                                    রিমুভ ইমেজ
                                                </button>
                                            </template>
                                        </div>

                                        <div class="flex-1 flex items-center gap-2">
                                            <span class="text-[11px] text-slate-400 shrink-0">অথবা লোগো URL:</span>
                                            <input type="text" x-model="partner.logo_url" placeholder="/images/... বা পূর্ণ ইমেজ URL"
                                                   class="w-full px-3 py-1.5 rounded-xl border border-slate-200 focus:border-indigo-500 font-mono text-[11px] text-slate-700 bg-slate-50 outline-none">
                                        </div>

                                        <!-- Thumbnail Preview -->
                                        <div class="shrink-0 flex items-center gap-2">
                                            <template x-if="partner.logo_url">
                                                <div class="h-8 px-2 py-1 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center">
                                                    <img :src="partner.logo_url" class="max-h-6 max-w-[80px] object-contain">
                                                </div>
                                            </template>
                                        </div>
                                    </div>

                                </div>
                            </template>
                        </div>

                        <!-- Add Partner Bottom Quick Action -->
                        <div class="pt-2">
                            <button type="button" @click="addPartner()"
                                    class="w-full py-3.5 rounded-2xl border-2 border-dashed border-indigo-200 hover:border-indigo-500 bg-indigo-50/50 hover:bg-indigo-50 text-indigo-700 font-bold text-xs flex items-center justify-center gap-2 transition-all cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                <span>আরও একটি পার্টনার বা মার্কেটপ্লেস কার্ড যোগ করুন</span>
                            </button>
                        </div>
                    </div>

                    <!-- Real-Time Interactive Live Preview -->
                    <div class="space-y-3 pt-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span>লাইভ প্রিভিউ (হোমপেজে যেভাবে হুবহু প্রদর্শিত হবে):</span>
                            </span>
                            <span class="text-[11px] text-slate-400 font-medium">রিয়েল-টাইম লাইভ পরিবর্তন</span>
                        </div>

                        <div class="bg-[#F8FAFC] p-6 sm:p-8 rounded-3xl border border-slate-200 space-y-6">
                            <div class="text-center space-y-2 max-w-xl mx-auto">
                                <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900" x-text="title"></h3>
                                <p class="text-xs text-slate-500" x-text="subtitle"></p>
                            </div>

                            <!-- Live Ribbon Grid -->
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-3 sm:gap-3.5 items-stretch max-w-6xl mx-auto">
                                <template x-for="(p, i) in partners" :key="i">
                                    <div class="w-full h-16 sm:h-[68px] px-3 py-2.5 rounded-2xl bg-white shadow-sm border flex items-center justify-center gap-1.5 relative text-center"
                                         :class="p.badge ? 'border-2 border-indigo-200' : 'border-slate-200'">
                                        
                                        <!-- Live Top Badge -->
                                        <template x-if="p.badge">
                                            <span class="absolute -top-2.5 px-2 py-0.5 rounded-full text-white text-[8px] font-black uppercase tracking-wider shadow-sm z-10 whitespace-nowrap bg-indigo-600"
                                                  x-text="p.badge"></span>
                                        </template>

                                        <!-- Live Image or Name -->
                                        <template x-if="p.logo_url">
                                            <img :src="p.logo_url" class="max-h-6 max-w-[100px] object-contain">
                                        </template>
                                        <template x-if="!p.logo_url">
                                            <div class="flex items-center gap-1.5">
                                                <template x-if="p.preset === 'mitlance'">
                                                    <img src="{{ asset('images/mitlance-logo.png') }}" class="max-h-6 max-w-[100px] object-contain">
                                                </template>
                                                <template x-if="p.preset === 'fiverr'">
                                                    <span class="font-heading font-black text-base text-slate-900">fiverr<span class="text-[#1DBF73] text-lg">.</span></span>
                                                </template>
                                                <template x-if="p.preset !== 'mitlance' && p.preset !== 'fiverr'">
                                                    <span class="font-heading font-extrabold text-xs text-slate-800" x-text="p.name"></span>
                                                </template>
                                            </div>
                                        </template>

                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Bar -->
                    <div class="pt-5 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-2 text-xs text-slate-500">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>সেভ বাটনে চাপার সাথে সাথেই পার্টনার ও মার্কেটপ্লেস কার্ডের সকল পরিবর্তন হোমপেজে লাইভ হবে।</span>
                        </div>

                        <button type="submit"
                                class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-600 hover:from-indigo-700 hover:to-blue-700 text-white font-black text-sm shadow-xl shadow-indigo-500/25 transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2.5 cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>পার্টনার ও মার্কেটপ্লেস পরিবর্তন সংরক্ষণ করুন</span>
                        </button>
                    </div>

                </form>

            </div>

            <!-- Card 5: Training With & Freelance Training Partners Manager (Add / Remove / Edit) -->
            @php
                $rawTrainingSettings = \App\Models\SiteSetting::get('training_partners_list');
                $currentTrainingPartners = !empty($rawTrainingSettings) ? json_decode($rawTrainingSettings, true) : null;
                if (empty($currentTrainingPartners) || !is_array($currentTrainingPartners)) {
                    $currentTrainingPartners = [
                        ['name' => 'fiverr.', 'badge' => 'Top Training', 'badge_color' => 'emerald', 'preset' => 'fiverr', 'logo_url' => '', 'url' => 'https://www.fiverr.com'],
                        ['name' => 'Upwork', 'badge' => 'Top Training', 'badge_color' => 'emerald', 'preset' => 'upwork', 'logo_url' => '', 'url' => 'https://www.upwork.com'],
                        ['name' => 'Freelancer', 'badge' => '', 'badge_color' => 'cyan', 'preset' => 'freelancer', 'logo_url' => '', 'url' => 'https://www.freelancer.com'],
                        ['name' => 'YouTube', 'badge' => '', 'badge_color' => 'red', 'preset' => 'youtube', 'logo_url' => '', 'url' => 'https://www.youtube.com'],
                        ['name' => 'Meta', 'badge' => '', 'badge_color' => 'blue', 'preset' => 'meta', 'logo_url' => '', 'url' => 'https://www.meta.com'],
                        ['name' => 'Google Ads', 'badge' => '', 'badge_color' => 'amber', 'preset' => 'google_ads', 'logo_url' => '', 'url' => 'https://ads.google.com'],
                        ['name' => 'GitHub', 'badge' => '', 'badge_color' => 'indigo', 'preset' => 'github', 'logo_url' => '', 'url' => 'https://github.com'],
                        ['name' => 'Behance', 'badge' => '', 'badge_color' => 'blue', 'preset' => 'behance', 'logo_url' => '', 'url' => 'https://www.behance.net'],
                    ];
                }
            @endphp
            <div class="p-6 sm:p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-8"
                 x-data="{
                     title: {{ json_encode($settings['training_partners_title'] ?? 'Training With') }},
                     subtitle: {{ json_encode($settings['training_partners_subtitle'] ?? 'Master international freelancing marketplaces & tech skills through hands-on practical training') }},
                     partners: {{ json_encode($currentTrainingPartners) }},
                     uploadingIndex: null,
                     presetOptions: [
                         { key: 'fiverr', label: 'Fiverr (মার্কেটপ্লেস)' },
                         { key: 'upwork', label: 'Upwork (মার্কেটপ্লেস)' },
                         { key: 'freelancer', label: 'Freelancer (মার্কেটপ্লেস)' },
                         { key: 'guru', label: 'Guru.com (মার্কেটপ্লেস)' },
                         { key: 'youtube', label: 'YouTube (ভিডিও ও পার্টনার)' },
                         { key: 'meta', label: 'Meta (ফেসবুক / ইনস্টাগ্রাম)' },
                         { key: 'google_ads', label: 'Google Ads (সার্চ ও ডিসপ্লে)' },
                         { key: 'google', label: 'Google (সার্চ ও পার্টনার)' },
                         { key: 'github', label: 'GitHub (ডেভেলপার প্ল্যাটফর্ম)' },
                         { key: 'behance', label: 'Behance (পোর্টফোলিও)' },
                         { key: 'dribbble', label: 'Dribbble (ডিজাইন শোকেস)' },
                         { key: 'shutterstock', label: 'Shutterstock (স্টক ও ডিজাইন)' },
                         { key: 'envato', label: 'Envato / ThemeForest' },
                         { key: 'linkedin', label: 'LinkedIn (প্রফেশনাল নেটওয়ার্ক)' },
                         { key: 'mitlance', label: 'Mitlance (অফিসিয়াল মার্কেটপ্লেস)' },
                         { key: 'custom', label: 'কাস্টম লোগো / ফাইল আপলোড' }
                     ],
                     badgeColorOptions: [
                         { key: 'emerald', label: 'Emerald (সবুজ)' },
                         { key: 'indigo', label: 'Indigo (নীল-বেগুনী)' },
                         { key: 'pink', label: 'Pink (গোলাপী)' },
                         { key: 'cyan', label: 'Cyan (সায়ান)' },
                         { key: 'amber', label: 'Amber (কমলা)' },
                         { key: 'blue', label: 'Blue (নীল)' },
                         { key: 'red', label: 'Red (লাল)' }
                     ],
                     addPartner() {
                         this.partners.push({
                             name: 'নতুন ট্রেনিং প্ল্যাটফর্ম',
                             badge: '',
                             badge_color: 'indigo',
                             preset: 'custom',
                             logo_url: '',
                             url: 'https://'
                         });
                     },
                     removePartner(index) {
                         if (this.partners.length <= 1) {
                             alert('কমপক্ষে একটি ট্রেনিং পার্টনার কার্ড থাকতে হবে!');
                             return;
                         }
                         if (confirm('আপনি কি নিশ্চিত এই ট্রেনিং পার্টনার কার্ডটি মুছে ফেলতে চান?')) {
                             this.partners.splice(index, 1);
                         }
                     },
                     moveUp(index) {
                         if (index > 0) {
                             const item = this.partners.splice(index, 1)[0];
                             this.partners.splice(index - 1, 0, item);
                         }
                     },
                     moveDown(index) {
                         if (index < this.partners.length - 1) {
                             const item = this.partners.splice(index, 1)[0];
                             this.partners.splice(index + 1, 0, item);
                         }
                     },
                     resetDefaults() {
                         if (confirm('সকল ট্রেনিং পার্টনার কি ডিফল্ট তালিকায় রিসেট করতে চান?')) {
                             this.partners = [
                                 { name: 'fiverr.', badge: 'Top Training', badge_color: 'emerald', preset: 'fiverr', logo_url: '', url: 'https://www.fiverr.com' },
                                 { name: 'Upwork', badge: 'Top Training', badge_color: 'emerald', preset: 'upwork', logo_url: '', url: 'https://www.upwork.com' },
                                 { name: 'Freelancer', badge: '', badge_color: 'cyan', preset: 'freelancer', logo_url: '', url: 'https://www.freelancer.com' },
                                 { name: 'YouTube', badge: '', badge_color: 'red', preset: 'youtube', logo_url: '', url: 'https://www.youtube.com' },
                                 { name: 'Meta', badge: '', badge_color: 'blue', preset: 'meta', logo_url: '', url: 'https://www.meta.com' },
                                 { name: 'Google Ads', badge: '', badge_color: 'amber', preset: 'google_ads', logo_url: '', url: 'https://ads.google.com' },
                                 { name: 'GitHub', badge: '', badge_color: 'indigo', preset: 'github', logo_url: '', url: 'https://github.com' },
                                 { name: 'Behance', badge: '', badge_color: 'blue', preset: 'behance', logo_url: '', url: 'https://www.behance.net' }
                             ];
                         }
                     },
                     async uploadLogo(event, index) {
                         const file = event.target.files[0];
                         if (!file) return;
                         this.uploadingIndex = index;
                         const formData = new FormData();
                         formData.append('file', file);
                         try {
                             const res = await fetch('{{ route('admin.content.upload-media') }}', {
                                 method: 'POST',
                                 headers: {
                                     'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                     'Accept': 'application/json'
                                 },
                                 body: formData
                             });
                             const data = await res.json();
                             if (data.success && data.url) {
                                 this.partners[index].logo_url = data.url;
                             } else {
                                 alert(data.message || 'Logo upload failed');
                             }
                         } catch(e) {
                             console.error(e);
                             alert('Logo upload failed');
                         } finally {
                             this.uploadingIndex = null;
                         }
                     }
                 }">
                
                <!-- Card Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200/80">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-emerald-600 via-teal-600 to-cyan-600 text-white flex items-center justify-center font-black shadow-lg shadow-emerald-500/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-heading font-black text-lg text-slate-950">কার্ড ৫: ট্রেনিং পার্টনার্স ও মার্কেটপ্লেস ম্যানেজার (Training With Manager — Add / Remove / Edit)</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-700">#training_partners</span>
                            </div>
                            <p class="text-xs text-slate-500">হোমপেজের 'Training with' সেকশনে Fiverr, Upwork, Freelancer ইত্যাদি মার্কেটপ্লেস ও প্ল্যাটফর্ম লোগো পরিচালনা করুন।</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <button type="button" @click="resetDefaults()"
                                class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>ডিফল্ট ৮টি প্ল্যাটফর্ম রিস্টোর</span>
                        </button>
                        <button type="button" @click="addPartner()"
                                class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold text-xs shadow-md shadow-emerald-500/20 transition-all flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            <span>+ নতুন ট্রেনিং প্ল্যাটফর্ম যোগ করুন</span>
                        </button>
                    </div>
                </div>

                <form action="{{ route('admin.content.update') }}" method="POST" class="space-y-8">
                    @csrf
                    <input type="hidden" name="group" value="home">
                    <input type="hidden" name="tab" value="home">
                    <input type="hidden" name="training_partners_list" :value="JSON.stringify(partners)">

                    <!-- Header Inputs -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 p-5 rounded-2xl border border-slate-200">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                <span class="text-emerald-600">★</span> সেকশন শিরোনাম (Title)
                            </label>
                            <input type="text" name="training_partners_title" x-model="title"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 font-extrabold text-sm text-slate-900 bg-white outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">সেকশন সাব-টাইটেল (Subtitle)</label>
                            <input type="text" name="training_partners_subtitle" x-model="subtitle"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 text-xs text-slate-700 bg-white outline-none">
                        </div>
                    </div>

                    <!-- Dynamic Partners Cards Grid (Add / Remove / Reorder) -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                <span>ট্রেনিং পার্টনার্স তালিকা (<span x-text="partners.length"></span>টি কার্ড — প্রতি সারিতে ৪টি লোগো)</span>
                            </span>
                            <span class="text-[11px] text-slate-400 font-medium">উপরে/নিচে নিয়ে সাজাতে পারেন এবং প্রয়োজন অনুযায়ী নতুন যোগ বা মুছতে পারবেন</span>
                        </div>

                        <div class="space-y-4">
                            <template x-for="(partner, index) in partners" :key="index">
                                <div class="p-5 rounded-2xl bg-white border-2 border-slate-200 hover:border-emerald-400 transition-all shadow-sm space-y-4">
                                    
                                    <!-- Top Row: Card Index, Name & Action Controls -->
                                    <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                                        <div class="flex items-center gap-2">
                                            <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-700 font-bold text-xs flex items-center justify-center" x-text="index + 1"></span>
                                            <span class="font-heading font-extrabold text-sm text-slate-900" x-text="partner.name || 'নাম লিখুন'"></span>
                                            <template x-if="partner.badge">
                                                <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase text-white bg-emerald-600" x-text="partner.badge"></span>
                                            </template>
                                        </div>

                                        <!-- Reorder & Delete -->
                                        <div class="flex items-center gap-1.5">
                                            <button type="button" @click="moveUp(index)" :disabled="index === 0"
                                                    class="p-1.5 rounded-lg bg-slate-100 hover:bg-emerald-50 hover:text-emerald-600 text-slate-500 disabled:opacity-30 disabled:cursor-not-allowed transition-colors"
                                                    title="উপরে নিন">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                                            </button>
                                            <button type="button" @click="moveDown(index)" :disabled="index === partners.length - 1"
                                                    class="p-1.5 rounded-lg bg-slate-100 hover:bg-emerald-50 hover:text-emerald-600 text-slate-500 disabled:opacity-30 disabled:cursor-not-allowed transition-colors"
                                                    title="নিচে নিন">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                            </button>
                                            <button type="button" @click="removePartner(index)"
                                                    class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-600 hover:text-white text-red-600 text-xs font-bold transition-all flex items-center gap-1 cursor-pointer"
                                                    title="মুছে ফেলুন">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                <span>মুছে ফেলুন</span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Fields Grid -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                        
                                        <!-- Field 1: Brand / Company Name -->
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">প্ল্যাটফর্ম / ব্র্যান্ডের নাম</label>
                                            <input type="text" x-model="partner.name" placeholder="যেমন: Fiverr, Upwork..."
                                                   class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-emerald-500 font-bold text-xs text-slate-900 bg-white outline-none">
                                        </div>

                                        <!-- Field 2: Preset Icon / Logo -->
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">ব্র্যান্ড আইকন / প্রিসেট</label>
                                            <select x-model="partner.preset"
                                                    class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-emerald-500 text-xs font-semibold text-slate-800 bg-white outline-none">
                                                <template x-for="opt in presetOptions" :key="opt.key">
                                                    <option :value="opt.key" x-text="opt.label"></option>
                                                </template>
                                            </select>
                                        </div>

                                        <!-- Field 3: Target URL -->
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">ওয়েবসাইট লিংক (URL)</label>
                                            <input type="text" x-model="partner.url" placeholder="https://..."
                                                   class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-emerald-500 font-mono text-xs text-slate-800 bg-white outline-none">
                                        </div>

                                        <!-- Field 4: Optional Top Badge -->
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">টপ ব্যাজ (যেমন: Top Training)</label>
                                            <div class="grid grid-cols-2 gap-1.5">
                                                <input type="text" x-model="partner.badge" placeholder="ব্যাজ (ঐচ্ছিক)"
                                                       class="w-full px-2.5 py-2 rounded-xl border border-slate-200 focus:border-emerald-500 font-bold text-xs text-emerald-600 bg-white outline-none">
                                                <select x-model="partner.badge_color"
                                                        class="w-full px-2 py-2 rounded-xl border border-slate-200 focus:border-emerald-500 text-[11px] font-semibold text-slate-700 bg-white outline-none">
                                                    <template x-for="bc in badgeColorOptions" :key="bc.key">
                                                        <option :value="bc.key" x-text="bc.label"></option>
                                                    </template>
                                                </select>
                                            </div>
                                        </div>

                                    </div>

                                    <!-- Logo Image Upload & URL Row -->
                                    <div class="pt-2 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center gap-3">
                                        <div class="flex items-center gap-2 shrink-0">
                                            <label class="px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs cursor-pointer transition-all flex items-center gap-1.5 shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                <span x-text="uploadingIndex === index ? 'আপলোড হচ্ছে...' : 'লোগো ফটো আপলোড'"></span>
                                                <input type="file" @change="uploadLogo($event, index)" accept="image/*" class="hidden" :disabled="uploadingIndex === index">
                                            </label>
                                            <template x-if="partner.logo_url">
                                                <button type="button" @click="partner.logo_url = ''" class="text-[11px] text-red-500 hover:underline">
                                                    রিমুভ ইমেজ
                                                </button>
                                            </template>
                                        </div>

                                        <div class="flex-1 flex items-center gap-2">
                                            <span class="text-[11px] text-slate-400 shrink-0">অথবা লোগো URL:</span>
                                            <input type="text" x-model="partner.logo_url" placeholder="/images/... বা পূর্ণ ইমেজ URL"
                                                   class="w-full px-3 py-1.5 rounded-xl border border-slate-200 focus:border-emerald-500 font-mono text-[11px] text-slate-700 bg-slate-50 outline-none">
                                        </div>

                                        <!-- Thumbnail Preview -->
                                        <div class="shrink-0 flex items-center gap-2">
                                            <template x-if="partner.logo_url">
                                                <div class="h-8 px-2 py-1 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center">
                                                    <img :src="partner.logo_url" class="max-h-6 max-w-[80px] object-contain">
                                                </div>
                                            </template>
                                        </div>
                                    </div>

                                </div>
                            </template>
                        </div>

                        <!-- Add Partner Bottom Quick Action -->
                        <div class="pt-2">
                            <button type="button" @click="addPartner()"
                                    class="w-full py-3.5 rounded-2xl border-2 border-dashed border-emerald-200 hover:border-emerald-500 bg-emerald-50/50 hover:bg-emerald-50 text-emerald-700 font-bold text-xs flex items-center justify-center gap-2 transition-all cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                <span>+ আরও একটি ট্রেনিং প্ল্যাটফর্ম বা মার্কেটপ্লেস কার্ড যোগ করুন</span>
                            </button>
                        </div>
                    </div>

                    <!-- Real-Time Interactive Live Preview -->
                    <div class="space-y-3 pt-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span>লাইভ প্রিভিউ (হোমপেজে ট্রেনিং উইথ যেভাবে প্রদর্শিত হবে — ৪টি প্রতি রো):</span>
                            </span>
                            <span class="text-[11px] text-slate-400 font-medium">রিয়েল-টাইম লাইভ পরিবর্তন</span>
                        </div>

                        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 space-y-6">
                            <div class="text-center space-y-2 max-w-xl mx-auto">
                                <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900" x-text="title"></h3>
                                <p class="text-xs text-slate-500" x-text="subtitle"></p>
                            </div>

                            <!-- Live 4-Column Grid -->
                            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-4 gap-3 sm:gap-3.5 items-stretch max-w-5xl mx-auto">
                                <template x-for="(p, i) in partners" :key="i">
                                    <div class="w-full h-16 sm:h-[68px] px-3 py-2.5 rounded-2xl bg-white shadow-xs border flex items-center justify-center gap-1.5 relative text-center"
                                         :class="p.badge ? 'border-2 border-emerald-200' : 'border-slate-200'">
                                        
                                        <!-- Live Top Badge -->
                                        <template x-if="p.badge">
                                            <span class="absolute -top-2.5 px-2 py-0.5 rounded-full text-white text-[8px] font-black uppercase tracking-wider shadow-sm z-10 whitespace-nowrap bg-emerald-600"
                                                  x-text="p.badge"></span>
                                        </template>

                                        <!-- Live Image or Name -->
                                        <template x-if="p.logo_url">
                                            <img :src="p.logo_url" class="max-h-6 max-w-[100px] object-contain">
                                        </template>
                                        <template x-if="!p.logo_url">
                                            <div class="flex items-center gap-1.5">
                                                <template x-if="p.preset === 'fiverr'">
                                                    <span class="font-heading font-black text-base text-slate-900">fiverr<span class="text-[#1DBF73] text-lg">.</span></span>
                                                </template>
                                                <template x-if="p.preset === 'upwork'">
                                                    <span class="font-heading font-extrabold text-sm text-[#14A800]">Upwork</span>
                                                </template>
                                                <template x-if="p.preset === 'freelancer'">
                                                    <span class="font-heading font-extrabold text-xs text-[#29B2FE]">Freelancer</span>
                                                </template>
                                                <template x-if="p.preset === 'youtube'">
                                                    <span class="font-heading font-extrabold text-xs text-[#FF0000]">YouTube</span>
                                                </template>
                                                <template x-if="p.preset === 'meta'">
                                                    <span class="font-heading font-extrabold text-xs text-[#0064E0]">Meta</span>
                                                </template>
                                                <template x-if="p.preset !== 'fiverr' && p.preset !== 'upwork' && p.preset !== 'freelancer' && p.preset !== 'youtube' && p.preset !== 'meta'">
                                                    <span class="font-heading font-extrabold text-xs text-slate-800" x-text="p.name"></span>
                                                </template>
                                            </div>
                                        </template>

                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Bar -->
                    <div class="pt-5 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-2 text-xs text-slate-500">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>সেভ বাটনে চাপার সাথে সাথেই ট্রেনিং পার্টনার্স কার্ডের সকল পরিবর্তন হোমপেজে লাইভ হবে।</span>
                        </div>

                        <button type="submit"
                                class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600 hover:from-emerald-700 hover:to-teal-700 text-white font-black text-sm shadow-xl shadow-emerald-500/25 transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2.5 cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>ট্রেনিং পার্টনার্স ও মার্কেটপ্লেস পরিবর্তন সংরক্ষণ করুন</span>
                        </button>
                    </div>

                </form>

            </div>
        </div>

        <!-- Tab 2: Services Sections (5) & Content Editor -->
        <div x-show="activeTab === 'services'" class="space-y-8" style="display: none;">
            
            <!-- Section 2A: 5 Section Visibility Switches -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="font-heading font-extrabold text-sm text-slate-800 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                        <span>১. সেকশন অন/অফ ভিজিবিলিটি (Services Visibility Switches)</span>
                    </h4>
                    <span class="text-[11px] text-slate-400 font-medium">ক্লিক করলেই সাথে সাথে সেকশন হাইড বা শো হবে</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @php
                    $serviceSections = [
                        ['key' => 'services_hero_enabled', 'title' => '১. এজেন্সি হিরো ও ইমপ্যাক্ট কাউন্টার', 'id' => '#services_hero'],
                        ['key' => 'services_grid_enabled', 'title' => '২. ৬টি কোর এজেন্সি সার্ভিসেস', 'id' => '#services_grid'],
                        ['key' => 'services_why_enabled', 'title' => '৩. কেন আমাদের সাথে কাজ করবেন', 'id' => '#services_why'],
                        ['key' => 'services_consultation_enabled', 'title' => '৪. ফ্রি কনসালটেশন ও অডিট ফর্ম', 'id' => '#consultation'],
                        ['key' => 'services_newsletter_enabled', 'title' => '৫. এজেন্সি নিউজলেটার ব্যানার', 'id' => '#services_newsletter'],
                    ];
                    @endphp

                    @foreach($serviceSections as $sec)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3 hover:bg-white hover:shadow-sm transition-all">
                        <div class="min-w-0">
                            <p class="font-bold text-xs text-slate-900 truncate">{{ $sec['title'] }}</p>
                            <span class="text-[10px] text-slate-400 font-mono">{{ $sec['id'] }}</span>
                        </div>
                        <button type="button" @click="toggle('{{ $sec['key'] }}')" 
                                :disabled="toggling['{{ $sec['key'] }}']"
                                :class="states['{{ $sec['key'] }}'] ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : 'bg-rose-50 text-rose-700 border-rose-300'"
                                class="px-3 py-1.5 rounded-full text-xs font-black border flex items-center gap-1.5 shrink-0 transition-all">
                            <span class="w-2 h-2 rounded-full" :class="states['{{ $sec['key'] }}'] ? 'bg-emerald-500' : 'bg-rose-500'"></span>
                            <span x-text="states['{{ $sec['key'] }}'] ? 'চালু (On)' : 'বন্ধ (Off)'"></span>
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Section 2B: Services Hero Content & 4 Impact Counters Form Card -->
            <div class="p-6 sm:p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-8"
                 x-data="{
                     badge: '{{ $settings['services_hero_badge'] ?? 'MORNING-IT DIGITAL AGENCY & CREATIVE FIRM' }}',
                     title_prefix: '{{ $settings['services_hero_title_prefix'] ?? 'বিজনেস গ্রোথের জন্য প্রিমিয়াম' }}',
                     title_highlight: '{{ $settings['services_hero_title_highlight'] ?? '৬টি স্পেশালাইজড ক্রিয়েটিভ সার্ভিস' }}',
                     subtitle: '{{ $settings['services_hero_subtitle'] ?? 'ব্র্যান্ডের লোগো ডিজাইন ও UI/UX থেকে শুরু করে ডিজিটাল মার্কেটিং, কমার্শিয়াল ভিডিও, ভয়েস ওভার এবং আন্তর্জাতিক বিজনেস কনটেন্ট—আপনার ব্যবসার সব ডিজিটাল সমাধান এক ছাদের নিচে।' }}',
                     stat1_num: '{{ $settings['services_stat_1_number'] ?? '৩৫০+' }}',
                     stat1_lbl: '{{ $settings['services_stat_1_label'] ?? 'প্রজেক্ট সম্পন্ন' }}',
                     stat2_num: '{{ $settings['services_stat_2_number'] ?? '১০০%' }}',
                     stat2_lbl: '{{ $settings['services_stat_2_label'] ?? 'কাস্টম কোয়ালিটি গ্যারান্টি' }}',
                     stat3_num: '{{ $settings['services_stat_3_number'] ?? '৪.৯' }}',
                     stat3_lbl: '{{ $settings['services_stat_3_label'] ?? 'ক্লায়েন্ট সন্তুষ্টি' }}',
                     stat4_num: '{{ $settings['services_stat_4_number'] ?? '২৪/৭' }}',
                     stat4_lbl: '{{ $settings['services_stat_4_label'] ?? 'সরাসরি এজেন্সি সাপোর্ট' }}',
                     cta1_text: '{{ $settings['services_hero_cta_1_text'] ?? 'সার্ভিসসমূহ দেখুন ↓' }}',
                     cta1_url: '{{ $settings['services_hero_cta_1_url'] ?? '#services_grid' }}',
                     cta2_text: '{{ $settings['services_hero_cta_2_text'] ?? 'সরাসরি ইনকোয়ারি পাঠান →' }}',
                     cta2_url: '{{ $settings['services_hero_cta_2_url'] ?? '#consultation' }}',
                     wa_text: '{{ $settings['services_hero_whatsapp_text'] ?? 'WhatsApp ইনকোয়ারি' }}',
                     consult_cta_text: '{{ $settings['services_hero_consultation_cta_text'] ?? 'Book Free Consultation' }}',
                     consult_cta_url: '{{ $settings['services_hero_consultation_cta_url'] ?? '' }}',
                     media_type: '{{ $settings['services_hero_media_type'] ?? 'slider' }}',
                     video_url: '{{ $settings['services_hero_video_url'] ?? '/videos/sample-course-motion.mp4' }}',
                     video_poster: '{{ $settings['services_hero_video_poster'] ?? '/images/course-motion-graphics-sample.jpg' }}',
                     video_badge: '{{ $settings['services_hero_video_badge'] ?? '🎥 CREATIVE SHOWREEL 2026-27' }}',
                     slide_interval: '{{ $settings['services_hero_slideshow_interval'] ?? '4000' }}'
                 }">

                <!-- Form Card Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5">
                    <div class="flex items-start gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-[#E11D74] via-rose-600 to-[#FFB800] text-white flex items-center justify-center shrink-0 shadow-md shadow-pink-500/20 font-black">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-pink-50 text-pink-700 text-[10px] font-black uppercase tracking-wider mb-1 border border-pink-200/60">
                                <span>Services Hero & Metric Controls</span>
                            </div>
                            <h3 class="font-heading font-black text-xl sm:text-2xl text-slate-950">
                                এজেন্সি সার্ভিসেস হিরো ও ইমপ্যাক্ট কাউন্টার এডিটর (Services Hero & Metrics)
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                                শীর্ষ ব্যাজ, প্রধান হেডলাইন, সার্ভিস কাউন্ট/হাইলাইট টেক্সট, সাব-টাইটেল এবং ৪টি ইমপ্যাক্ট কাউন্টার বক্সের টেক্সট ও নাম্বার এখান থেকে পরিবর্তন করুন।
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        <a href="{{ route('services') }}#services_hero" target="_blank" 
                           class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span>এজেন্সি পেইজে যান ↗</span>
                        </a>
                    </div>
                </div>

                <!-- Live Mini Preview -->
                <div class="p-6 sm:p-8 rounded-3xl bg-slate-50/90 border border-slate-200 space-y-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#E11D74] animate-pulse"></span>
                            <h4 class="font-heading font-extrabold text-xs uppercase tracking-wider text-slate-700">
                                লাইভ প্রিভিউ (Live Preview as you type)
                            </h4>
                        </div>
                        <span class="text-[11px] text-slate-400 font-medium">এজেন্সি পেজে যেমন দেখতে লাগবে</span>
                    </div>

                    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm text-center space-y-5 max-w-3xl mx-auto">
                        <!-- Badge Preview -->
                        <div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-pink-50 border border-pink-200 text-pink-600 text-[10px] font-extrabold shadow-sm" x-text="badge || 'MORNING-IT DIGITAL AGENCY & CREATIVE FIRM'"></span>
                        </div>

                        <!-- Title Preview -->
                        <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-950 tracking-tight leading-snug">
                            <span x-text="title_prefix || 'বিজনেস গ্রোথের জন্য প্রিমিয়াম'"></span> <br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#E11D74] via-rose-600 to-[#FFB800]" x-text="title_highlight || '৬টি স্পেশালাইজড ক্রিয়েটিভ সার্ভিস'"></span>
                        </h3>

                        <!-- Subtitle Preview -->
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-xl mx-auto" x-text="subtitle || 'ব্র্যান্ডের লোগো ডিজাইন ও UI/UX থেকে শুরু করে...'"></p>

                        <!-- CTA Buttons Preview -->
                        <div class="flex flex-wrap items-center justify-center gap-2.5 pt-1">
                            <span class="px-4 py-2.5 rounded-full bg-gradient-to-r from-[#FFB800] to-[#F37021] text-white font-extrabold text-xs shadow-md shadow-amber-500/30 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 2v2h1v2.5a6.5 6.5 0 1 0 6 0V4h1V2H8zm4 6a4.5 4.5 0 1 1 0 9 4.5 4.5 0 0 1 0-9zm-6.5 9.5A2.5 2.5 0 0 0 3 20v1h18v-1a2.5 2.5 0 0 0-2.5-2.5H12a7 7 0 0 1-6.5-1z"/></svg>
                                <span x-text="consult_cta_text || 'Book Free Consultation'"></span>
                            </span>
                        </div>

                        <!-- 4 Impact Counters Preview -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4">
                            <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200/90 text-center">
                                <p class="font-heading font-black text-xl text-slate-950" x-text="stat1_num || '৩৫০+'"></p>
                                <p class="text-[10px] text-slate-500 font-semibold mt-0.5" x-text="stat1_lbl || 'প্রজেক্ট সম্পন্ন'"></p>
                            </div>
                            <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200/90 text-center">
                                <p class="font-heading font-black text-xl text-pink-600" x-text="stat2_num || '১০০%'"></p>
                                <p class="text-[10px] text-slate-500 font-semibold mt-0.5" x-text="stat2_lbl || 'কাস্টম কোয়ালিটি গ্যারান্টি'"></p>
                            </div>
                            <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200/90 text-center">
                                <p class="font-heading font-black text-xl text-amber-500 flex items-center justify-center gap-1">
                                    <span x-text="stat3_num || '৪.৯'"></span>
                                    <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                </p>
                                <p class="text-[10px] text-slate-500 font-semibold mt-0.5" x-text="stat3_lbl || 'ক্লায়েন্ট সন্তুষ্টি'"></p>
                            </div>
                            <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200/90 text-center">
                                <p class="font-heading font-black text-xl text-emerald-600" x-text="stat4_num || '২৪/৭'"></p>
                                <p class="text-[10px] text-slate-500 font-semibold mt-0.5" x-text="stat4_lbl || 'সরাসরি এজেন্সি সাপোর্ট'"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('admin.content.update') }}" class="space-y-8">
                    @csrf
                    <input type="hidden" name="group" value="services">
                    <input type="hidden" name="tab" value="services">

                    <!-- Group 1: Top Badge & Main Headings -->
                    <div class="space-y-4">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-lg bg-pink-100 text-pink-700 text-xs font-black">১</span>
                                <span>শীর্ষ ব্যানার ও প্রধান হেডলাইন সেটিংস</span>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">টপ ব্যাজ, মূল হেডলাইন এবং হাইলাইটেড সার্ভিস টেক্সট সেট করুন।</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">টপ ব্যানার ব্যাজ (Top Badge)</label>
                                <input type="text" name="services_hero_badge" x-model="badge"
                                       value="{{ $settings['services_hero_badge'] ?? 'MORNING-IT DIGITAL AGENCY & CREATIVE FIRM' }}"
                                       placeholder="MORNING-IT DIGITAL AGENCY & CREATIVE FIRM"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs font-bold text-slate-800 bg-white outline-none transition-all">
                                <p class="text-[10px] text-slate-400 mt-1">হিরোর একদম উপরে ছোট ক্যাপসুল ব্যাজ</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">হেডলাইন লাইন ১ (Title Prefix)</label>
                                <input type="text" name="services_hero_title_prefix" x-model="title_prefix"
                                       value="{{ $settings['services_hero_title_prefix'] ?? 'বিজনেস গ্রোথের জন্য প্রিমিয়াম' }}"
                                       placeholder="বিজনেস গ্রোথের জন্য প্রিমিয়াম"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs font-bold text-slate-800 bg-white outline-none transition-all">
                                <p class="text-[10px] text-slate-400 mt-1">হেডলাইনের প্রথম সাধারণ লাইন</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">হেডলাইন লাইন ২ / সার্ভিস টেক্সট (Title Highlight)</label>
                                <input type="text" name="services_hero_title_highlight" x-model="title_highlight"
                                       value="{{ $settings['services_hero_title_highlight'] ?? '৬টি স্পেশালাইজড ক্রিয়েটিভ সার্ভিস' }}"
                                       placeholder="৬টি স্পেশালাইজড ক্রিয়েটিভ সার্ভিস"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs font-bold text-slate-800 bg-white outline-none transition-all">
                                <p class="text-[10px] text-slate-400 mt-1">রঙিন টেক্সট (যেমন: ৬টি স্পেশালাইজড সার্ভিস)</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">সাব-টাইটেল / বিবরণ প্যারাগ্রাফ (Subtitle Paragraph)</label>
                            <textarea name="services_hero_subtitle" rows="2" x-model="subtitle"
                                      placeholder="ব্র্যান্ডের লোগো ডিজাইন ও UI/UX থেকে শুরু করে..."
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs text-slate-800 bg-white outline-none transition-all leading-relaxed">{{ $settings['services_hero_subtitle'] ?? 'ব্র্যান্ডের লোগো ডিজাইন ও UI/UX থেকে শুরু করে ডিজিটাল মার্কেটিং, কমার্শিয়াল ভিডিও, ভয়েস ওভার এবং আন্তর্জাতিক বিজনেস কনটেন্ট—আপনার ব্যবসার সব ডিজিটাল সমাধান এক ছাদের নিচে।' }}</textarea>
                        </div>
                    </div>

                    <!-- Group 2: 4 Impact Counters -->
                    <div class="space-y-4 pt-2">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-lg bg-amber-100 text-amber-800 text-xs font-black">২</span>
                                <span>৪টি ইমপ্যাক্ট কাউন্টার সেটিংস (4 Stat Counters)</span>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">কাউন্টারের সংখ্যা এবং নিচের লেবেল পরিবর্তন করুন।</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <!-- Box 1 -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-extrabold text-slate-800">কাউন্টার ১</span>
                                    <span class="w-3 h-3 rounded-full bg-slate-900"></span>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">সংখ্যা (Number)</label>
                                    <input type="text" name="services_stat_1_number" x-model="stat1_num"
                                           value="{{ $settings['services_stat_1_number'] ?? '৩৫০+' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-black text-slate-900 bg-white outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">লেবেল (Label)</label>
                                    <input type="text" name="services_stat_1_label" x-model="stat1_lbl"
                                           value="{{ $settings['services_stat_1_label'] ?? 'প্রজেক্ট সম্পন্ন' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-medium text-slate-700 bg-white outline-none">
                                </div>
                            </div>

                            <!-- Box 2 -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-extrabold text-slate-800">কাউন্টার ২</span>
                                    <span class="w-3 h-3 rounded-full bg-pink-600"></span>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">সংখ্যা (Number)</label>
                                    <input type="text" name="services_stat_2_number" x-model="stat2_num"
                                           value="{{ $settings['services_stat_2_number'] ?? '১০০%' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-black text-pink-600 bg-white outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">লেবেল (Label)</label>
                                    <input type="text" name="services_stat_2_label" x-model="stat2_lbl"
                                           value="{{ $settings['services_stat_2_label'] ?? 'কাস্টম কোয়ালিটি গ্যারান্টি' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-medium text-slate-700 bg-white outline-none">
                                </div>
                            </div>

                            <!-- Box 3 -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-extrabold text-slate-800">কাউন্টার ৩</span>
                                    <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">সংখ্যা (Number + Star)</label>
                                    <input type="text" name="services_stat_3_number" x-model="stat3_num"
                                           value="{{ $settings['services_stat_3_number'] ?? '৪.৯' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-black text-amber-600 bg-white outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">লেবেল (Label)</label>
                                    <input type="text" name="services_stat_3_label" x-model="stat3_lbl"
                                           value="{{ $settings['services_stat_3_label'] ?? 'ক্লায়েন্ট সন্তুষ্টি' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-medium text-slate-700 bg-white outline-none">
                                </div>
                            </div>

                            <!-- Box 4 -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-extrabold text-slate-800">কাউন্টার ৪</span>
                                    <span class="w-3 h-3 rounded-full bg-emerald-600"></span>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">সংখ্যা (Number)</label>
                                    <input type="text" name="services_stat_4_number" x-model="stat4_num"
                                           value="{{ $settings['services_stat_4_number'] ?? '২৪/৭' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-black text-emerald-600 bg-white outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">লেবেল (Label)</label>
                                    <input type="text" name="services_stat_4_label" x-model="stat4_lbl"
                                           value="{{ $settings['services_stat_4_label'] ?? 'সরাসরি এজেন্সি সাপোর্ট' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-medium text-slate-700 bg-white outline-none">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Group 3: CTA Button Texts & Targets -->
                    <div class="space-y-4 pt-2">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-black">৩</span>
                                <span>অ্যাকশন বাটন টেক্সট ও লিংক সেটিংস (CTA Buttons)</span>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">বাটনগুলোর নাম এবং ক্লিক করলে কোথায় যাবে তা সেট করুন।</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">বাটন ১ টেক্সট (Button 1 Text)</label>
                                <input type="text" name="services_hero_cta_1_text" x-model="cta1_text"
                                       value="{{ $settings['services_hero_cta_1_text'] ?? 'সার্ভিসসমূহ দেখুন ↓' }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-bold text-slate-800 bg-white outline-none">
                                <div class="mt-2">
                                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">লিংক / অ্যাঙ্কর URL</label>
                                    <input type="text" name="services_hero_cta_1_url" x-model="cta1_url"
                                           value="{{ $settings['services_hero_cta_1_url'] ?? '#services_grid' }}"
                                           class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-mono text-slate-700 bg-white outline-none">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">বাটন ২ টেক্সট (Button 2 Text)</label>
                                <input type="text" name="services_hero_cta_2_text" x-model="cta2_text"
                                       value="{{ $settings['services_hero_cta_2_text'] ?? 'সরাসরি ইনকোয়ারি পাঠান →' }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-bold text-slate-800 bg-white outline-none">
                                <div class="mt-2">
                                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">লিংক / অ্যাঙ্কর URL</label>
                                    <input type="text" name="services_hero_cta_2_url" x-model="cta2_url"
                                           value="{{ $settings['services_hero_cta_2_url'] ?? '#consultation' }}"
                                           class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-mono text-slate-700 bg-white outline-none">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">বাটন ৩ টেক্সট (Book Consultation)</label>
                                <input type="text" name="services_hero_consultation_cta_text" x-model="consult_cta_text"
                                       value="{{ $settings['services_hero_consultation_cta_text'] ?? 'Book Free Consultation' }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-bold text-slate-800 bg-white outline-none">
                                <div class="mt-2">
                                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">লিংক / URL (খালি রাখলে সার্ভিস অর্ডার পেজ)</label>
                                    <input type="text" name="services_hero_consultation_cta_url" x-model="consult_cta_url"
                                           value="{{ $settings['services_hero_consultation_cta_url'] ?? '' }}"
                                           placeholder="http://127.0.0.1:8000/services/order"
                                           class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-mono text-slate-700 bg-white outline-none">
                                </div>
                                <p class="text-[10px] text-slate-400 mt-2">এই বাটনটি হিরো সেকশনের সব সার্ভিস CTA-র পাশে থাকে এবং ক্লিক করলে সার্ভিস অর্ডার ফর্ম খুলে দেয়।</p>
                            </div>
                        </div>
                    </div>

                    <!-- Group 4: Right Column Media Box (Service Image Slider vs Motion Video) -->
                    <div class="space-y-4 pt-2">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-lg bg-pink-100 text-pink-800 text-xs font-black">৪</span>
                                <span>ডানপাশের মিডিয়া বক্স সেটিংস (Service Image Scroller & Motion Video)</span>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">হিরো সেকশনের ডানপাশের বক্সে সার্ভিস ইমেজ স্ক্রলার নাকি মোশন ভিডিও প্রদর্শিত হবে তা নির্ধারণ করুন।</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">মিডিয়া ডিসপ্লে মোড (Media Type)</label>
                                <select name="services_hero_media_type" x-model="media_type"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-bold text-slate-800 bg-white outline-none">
                                    <option value="slider">🖼️ সার্ভিস ইমেজ স্ক্রলার (Service Image Slider)</option>
                                    <option value="video">🎬 মোশন ভিডিও প্লেয়ার (Motion Video Only)</option>
                                    <option value="both">🔄 উভয়টি (Both with Tab Switcher)</option>
                                </select>
                                <p class="text-[11px] text-slate-400 mt-1.5">
                                    'উভয়টি' নির্বাচন করলে ভিজিটর ইমেজ গ্যালারি ও মোশন ভিডিওর মধ্যে পরিবর্তন করতে পারবেন।
                                </p>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">স্লাইড পরিবর্তনের গতি (Interval in ms)</label>
                                <input type="number" step="500" min="2000" max="15000" name="services_hero_slideshow_interval" x-model="slide_interval"
                                       value="{{ $settings['services_hero_slideshow_interval'] ?? '4000' }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-medium text-slate-800 bg-white outline-none">
                                <p class="text-[11px] text-slate-400 mt-1.5">যেমন: 4000 = ৪ সেকেন্ড পর পর ইমেজ পরিবর্তন হবে।</p>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-4" x-show="media_type === 'video' || media_type === 'both'">
                            <div class="text-xs font-bold text-slate-800 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-pink-500"></span>
                                <span>মোশন ভিডিও কনফিগারেশন (Motion Video Settings)</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">ভিডিও ফাইল পাথ / URL</label>
                                    <input type="text" name="services_hero_video_url" x-model="video_url"
                                           value="{{ $settings['services_hero_video_url'] ?? '/videos/sample-course-motion.mp4' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-mono text-slate-800 bg-white outline-none">
                                    <p class="text-[10px] text-slate-400 mt-1">পাথ বা URL (যেমন: /videos/sample-course-motion.mp4)</p>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">ভিডিও পোস্টার ইমেজ (Poster)</label>
                                    <input type="text" name="services_hero_video_poster" x-model="video_poster"
                                           value="{{ $settings['services_hero_video_poster'] ?? '/images/course-motion-graphics-sample.jpg' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-mono text-slate-800 bg-white outline-none">
                                    <p class="text-[10px] text-slate-400 mt-1">ভিডিও লোড হওয়ার আগের থাম্বনেইল</p>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">ভিডিও ব্যাজ টেক্সট (Badge)</label>
                                    <input type="text" name="services_hero_video_badge" x-model="video_badge"
                                           value="{{ $settings['services_hero_video_badge'] ?? '🎥 CREATIVE SHOWREEL 2026-27' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-bold text-pink-600 bg-white outline-none">
                                    <p class="text-[10px] text-slate-400 mt-1">ভিডিওর উপরে প্রদর্শিত ব্যাজ</p>
                                </div>
                            </div>
                        </div>

                        <!-- 6 Service Slides Image Settings -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-slate-50/70 border border-slate-200/90 space-y-4" x-show="media_type === 'slider' || media_type === 'both'">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 border-b border-slate-200 pb-2.5">
                                <div class="text-xs font-bold text-slate-800 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span>৬টি সার্ভিস স্লাইডের ইমেজ ও বিবরণ (Service Slides Image & Details)</span>
                                </div>
                                <span class="text-[10px] text-slate-500">প্রতিটি সার্ভিসের ইমেজ পাথ/URL পরিবর্তন করে নিচের সেভ বাটনে চাপুন</span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @php
                                    $slideDefaults = [
                                        1 => ['name' => '১. ব্র্যান্ডিং ও লোগো ডিজাইন', 'img' => 'images/seminar-logo-design.jpg', 'title' => 'লোগো ও ব্র্যান্ড আইডেন্টিটি ডিজাইন', 'badge' => '১. ব্র্যান্ডিং সলিউশন', 'price' => '৳ ৩,০০০+'],
                                        2 => ['name' => '২. গ্রাফিক ও UI/UX ডিজাইন', 'img' => 'images/course-graphic-design-3d.jpg', 'title' => 'গ্রাফিক ডিজাইন ও UI/UX ইন্টারফেস', 'badge' => '২. গ্রাফিক ও UI/UX', 'price' => '৳ ২,৫০০+'],
                                        3 => ['name' => '৩. ওয়েবসাইট ও সফটওয়্যার', 'img' => 'uploads/banners/morning-it-webdev-banner.webp', 'title' => 'ওয়েবসাইট ও কাস্টম সফটওয়্যার ডেভেলপমেন্ট', 'badge' => '৩. MOST POPULAR', 'price' => '৳ ১০,০০০+'],
                                        4 => ['name' => '৪. মোশন গ্রাফিক্স ও ভিডিও', 'img' => 'images/course-motion-graphics-sample.jpg', 'title' => 'মোশন গ্রাফিক্স ও কমার্শিয়াল ভিডিও', 'badge' => '৪. ভিডিও প্রোডাকশন', 'price' => '৳ ২,০০০+'],
                                        5 => ['name' => '৫. ডিজিটাল মার্কেটিং ও বুস্টিং', 'img' => 'images/seminar-digital-marketing.jpg', 'title' => 'ডিজিটাল মার্কেটিং ও ব্র্যান্ড গ্রোথ', 'badge' => '৫. গ্রোথ ও আরওআই', 'price' => '৳ ৫,০০০+'],
                                        6 => ['name' => '৬. ক্রিয়েটিভ এজেন্সি পার্টনারশিপ', 'img' => 'images/agency-team.jpg', 'title' => 'ফুল-সার্ভিস ক্রিয়েটিভ ডিজিটাল এজেন্সি', 'badge' => '৬. ডেডিকেটেড এজেন্সি', 'price' => 'কাস্টম প্যাকেজ'],
                                    ];
                                @endphp

                                @foreach($slideDefaults as $num => $def)
                                <div class="p-3.5 rounded-xl bg-white border border-slate-200 shadow-sm space-y-2.5">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-pink-500"></span>
                                            <span>{{ $def['name'] }}</span>
                                        </span>
                                        <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-pink-50 text-pink-700 font-black">Slide {{ $num }}</span>
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-600 mb-1">ইমেজ ফাইল পাথ বা URL</label>
                                        <input type="text" name="services_hero_slide_{{ $num }}_image"
                                               value="{{ $settings['services_hero_slide_' . $num . '_image'] ?? $def['img'] }}"
                                               placeholder="{{ $def['img'] }}"
                                               class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-mono text-slate-800 bg-white outline-none focus:border-pink-500">
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-semibold text-slate-500 mb-0.5">টাইটেল (Title)</label>
                                            <input type="text" name="services_hero_slide_{{ $num }}_title"
                                                   value="{{ $settings['services_hero_slide_' . $num . '_title'] ?? $def['title'] }}"
                                                   class="w-full px-2.5 py-1 rounded border border-slate-200 text-xs text-slate-800 bg-white outline-none focus:border-pink-500">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-semibold text-slate-500 mb-0.5">শুরুর মূল্য (Price)</label>
                                            <input type="text" name="services_hero_slide_{{ $num }}_price"
                                                   value="{{ $settings['services_hero_slide_' . $num . '_price'] ?? $def['price'] }}"
                                                   class="w-full px-2.5 py-1 rounded border border-slate-200 text-xs text-slate-800 bg-white outline-none focus:border-pink-500">
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Action Submit Bar -->
                    <div class="pt-5 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-2 text-xs text-slate-500">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>সংরক্ষণ করার সাথে সাথেই পরিবর্তনগুলো লাইভ ওয়েবসাইটে কার্যকর হবে।</span>
                        </div>

                        <button type="submit"
                                class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-sm shadow-xl shadow-pink-500/25 transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2.5 cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>পরিবর্তন সংরক্ষণ করুন (Save Services Hero & Counters)</span>
                        </button>
                    </div>

                </form>

            </div>

        </div>

        <!-- Tab 3: About Us Sections (6) & Content Editor -->
        <div x-show="activeTab === 'about'" class="space-y-8" style="display: none;">
            
            <!-- Section 3A: 6 Section Visibility Switches -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="font-heading font-extrabold text-sm text-slate-800 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-pink-600"></span>
                        <span>১. সেকশন অন/অফ ভিজিবিলিটি (About Us Visibility Switches)</span>
                    </h4>
                    <span class="text-[11px] text-slate-400 font-medium">ক্লিক করলেই সাথে সাথে সেকশন হাইড বা শো হবে</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @php
                    $aboutSections = [
                        ['key' => 'about_hero_enabled', 'title' => '১. অ্যাবাউট হিরো ও মিশন কাউন্টার', 'id' => '#about_hero'],
                        ['key' => 'about_mission_vision_enabled', 'title' => '২. মিশন ও ভিশন স্টেটমেন্ট', 'id' => '#about_mission'],
                        ['key' => 'about_campus_enabled', 'title' => '৩. চাঁপাইনবাবগঞ্জ ক্যাম্পাস গ্যালারি', 'id' => '#about_campus'],
                        ['key' => 'about_pillars_enabled', 'title' => '৪. আমাদের ৪টি কোর পিলার', 'id' => '#about_pillars'],
                        ['key' => 'about_director_enabled', 'title' => '৫. ম্যানেজিং ডিরেক্টর বার্তা', 'id' => '#about_director'],
                        ['key' => 'about_newsletter_enabled', 'title' => '৬. অ্যাবাউট পেজ নিউজলেটার', 'id' => '#about_newsletter'],
                    ];
                    @endphp

                    @foreach($aboutSections as $sec)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3 hover:bg-white hover:shadow-sm transition-all">
                        <div class="min-w-0">
                            <p class="font-bold text-xs text-slate-900 truncate">{{ $sec['title'] }}</p>
                            <span class="text-[10px] text-slate-400 font-mono">{{ $sec['id'] }}</span>
                        </div>
                        <button type="button" @click="toggle('{{ $sec['key'] }}')" 
                                :disabled="toggling['{{ $sec['key'] }}']"
                                :class="states['{{ $sec['key'] }}'] ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : 'bg-rose-50 text-rose-700 border-rose-300'"
                                class="px-3 py-1.5 rounded-full text-xs font-black border flex items-center gap-1.5 shrink-0 transition-all">
                            <span class="w-2 h-2 rounded-full" :class="states['{{ $sec['key'] }}'] ? 'bg-emerald-500' : 'bg-rose-500'"></span>
                            <span x-text="states['{{ $sec['key'] }}'] ? 'চালু (On)' : 'বন্ধ (Off)'"></span>
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Section 3B: About Us Content & 4 Impact Counters Form Card -->
            <div class="p-6 sm:p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-8"
                 x-data="{
                     stat1_num: '{{ $settings['about_stat_1_number'] ?? '2,400+' }}',
                     stat1_lbl: '{{ $settings['about_stat_1_label'] ?? 'Students Trained' }}',
                     stat2_num: '{{ $settings['about_stat_2_number'] ?? '98%' }}',
                     stat2_lbl: '{{ $settings['about_stat_2_label'] ?? 'Placement Success' }}',
                     stat3_num: '{{ $settings['about_stat_3_number'] ?? '1,850+' }}',
                     stat3_lbl: '{{ $settings['about_stat_3_label'] ?? 'Successful Graduates' }}',
                     stat4_num: '{{ $settings['about_stat_4_number'] ?? '24/7' }}',
                     stat4_lbl: '{{ $settings['about_stat_4_label'] ?? 'Mentor Support' }}'
                 }">

                <!-- Form Card Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5">
                    <div class="flex items-start gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-[#E11D74] to-[#C51162] text-white flex items-center justify-center shrink-0 shadow-md shadow-pink-500/20 font-black">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-pink-50 text-pink-700 text-[10px] font-black uppercase tracking-wider mb-1 border border-pink-200/60">
                                <span>CMS Content Controls</span>
                            </div>
                            <h3 class="font-heading font-black text-xl sm:text-2xl text-slate-950">
                                About Us — ৪টি ইমপ্যাক্ট কাউন্টার ও হিরো কন্টেন্ট এডিটর
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                                ওয়েবসাইট এর About Us পেইজের ৪টি কাউন্টার কার্ড (Students Trained, Placement Success, Successful Graduates, Mentor Support) এবং শীর্ষ ব্যানার টেক্সট এখান থেকে পরিবর্তন করুন।
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        <a href="{{ route('about') }}" target="_blank" 
                           class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span>ওয়েবসাইটে দেখুন ↗</span>
                        </a>
                        <a href="{{ route('about') }}?editor=1" target="_blank" 
                           class="px-4 py-2 rounded-xl bg-pink-50 hover:bg-pink-100 text-pink-600 border border-pink-200/80 font-bold text-xs transition-all flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            <span>ভিজ্যুয়াল এডিটর</span>
                        </a>
                    </div>
                </div>

                <!-- Interactive Live Preview Box -->
                <div class="p-6 rounded-3xl bg-slate-50/90 border border-slate-200 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            <h4 class="font-heading font-extrabold text-xs uppercase tracking-wider text-slate-700">
                                লাইভ কার্ড প্রিভিউ (টাইপ করার সাথে সাথে দেখুন)
                            </h4>
                        </div>
                        <span class="text-[11px] text-slate-400 font-medium">About Us পেজে ঠিক যেমন দেখাবে</span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 max-w-4xl mx-auto">
                        <!-- Preview Card 1 -->
                        <div class="p-5 bg-white rounded-2xl border border-slate-200/90 shadow-sm text-center">
                            <p class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-950 font-mono" x-text="stat1_num || '2,400+'"></p>
                            <p class="text-[11px] text-slate-500 font-bold mt-1" x-text="stat1_lbl || 'Students Trained'"></p>
                        </div>
                        <!-- Preview Card 2 -->
                        <div class="p-5 bg-white rounded-2xl border border-slate-200/90 shadow-sm text-center">
                            <p class="font-heading font-extrabold text-2xl sm:text-3xl text-pink-600 font-mono" x-text="stat2_num || '98%'"></p>
                            <p class="text-[11px] text-slate-500 font-bold mt-1" x-text="stat2_lbl || 'Placement Success'"></p>
                        </div>
                        <!-- Preview Card 3 -->
                        <div class="p-5 bg-white rounded-2xl border border-slate-200/90 shadow-sm text-center">
                            <p class="font-heading font-extrabold text-2xl sm:text-3xl text-amber-500 font-mono" x-text="stat3_num || '1,850+'"></p>
                            <p class="text-[11px] text-slate-500 font-bold mt-1" x-text="stat3_lbl || 'Successful Graduates'"></p>
                        </div>
                        <!-- Preview Card 4 -->
                        <div class="p-5 bg-white rounded-2xl border border-slate-200/90 shadow-sm text-center">
                            <p class="font-heading font-extrabold text-2xl sm:text-3xl text-emerald-600 font-mono" x-text="stat4_num || '24/7'"></p>
                            <p class="text-[11px] text-slate-500 font-bold mt-1" x-text="stat4_lbl || 'Mentor Support'"></p>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('admin.content.update') }}" class="space-y-8">
                    @csrf
                    <input type="hidden" name="group" value="about">
                    <input type="hidden" name="tab" value="about">

                    <!-- 1. The 4 Impact Stat Cards -->
                    <div class="space-y-4">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-lg bg-pink-100 text-pink-700 text-xs font-black">১</span>
                                <span>৪টি ইমপ্যাক্ট কাউন্টার কার্ড সেটিংস (The 4 Impact Counters)</span>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">প্রতিটি কার্ডের সংখ্যা/পার্সেন্টেজ এবং নিচের টাইটেল টেক্সট সেট করুন।</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                            
                            <!-- Card 1 Input -->
                            <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-200 space-y-3.5 hover:border-slate-300 transition-colors">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-black text-slate-900">কার্ড ১ (Card 1)</span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-slate-900"></span>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">কাউন্টার মান (Number)</label>
                                    <input type="text" name="about_stat_1_number" x-model="stat1_num"
                                           value="{{ $settings['about_stat_1_number'] ?? '2,400+' }}"
                                           placeholder="2,400+"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-sm font-black text-slate-950 font-mono bg-white outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">কার্ড লেবেল (Title)</label>
                                    <input type="text" name="about_stat_1_label" x-model="stat1_lbl"
                                           value="{{ $settings['about_stat_1_label'] ?? 'Students Trained' }}"
                                           placeholder="Students Trained"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs font-bold text-slate-800 bg-white outline-none transition-all">
                                </div>
                            </div>

                            <!-- Card 2 Input -->
                            <div class="p-5 rounded-2xl bg-pink-50/40 border border-pink-200/80 space-y-3.5 hover:border-pink-300 transition-colors">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-black text-pink-900">কার্ড ২ (Card 2)</span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-pink-600"></span>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-pink-900 mb-1">কাউন্টার মান (Number)</label>
                                    <input type="text" name="about_stat_2_number" x-model="stat2_num"
                                           value="{{ $settings['about_stat_2_number'] ?? '98%' }}"
                                           placeholder="98%"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-pink-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-sm font-black text-pink-600 font-mono bg-white outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-pink-900 mb-1">কার্ড লেবেল (Title)</label>
                                    <input type="text" name="about_stat_2_label" x-model="stat2_lbl"
                                           value="{{ $settings['about_stat_2_label'] ?? 'Placement Success' }}"
                                           placeholder="Placement Success"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-pink-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs font-bold text-slate-800 bg-white outline-none transition-all">
                                </div>
                            </div>

                            <!-- Card 3 Input -->
                            <div class="p-5 rounded-2xl bg-amber-50/40 border border-amber-200/80 space-y-3.5 hover:border-amber-300 transition-colors">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-black text-amber-900">কার্ড ৩ (Card 3)</span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-amber-900 mb-1">কাউন্টার মান (Number)</label>
                                    <input type="text" name="about_stat_3_number" x-model="stat3_num"
                                           value="{{ $settings['about_stat_3_number'] ?? '1,850+' }}"
                                           placeholder="1,850+"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-amber-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-sm font-black text-amber-600 font-mono bg-white outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-amber-900 mb-1">কার্ড লেবেল (Title)</label>
                                    <input type="text" name="about_stat_3_label" x-model="stat3_lbl"
                                           value="{{ $settings['about_stat_3_label'] ?? 'Successful Graduates' }}"
                                           placeholder="Successful Graduates"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-amber-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs font-bold text-slate-800 bg-white outline-none transition-all">
                                </div>
                            </div>

                            <!-- Card 4 Input -->
                            <div class="p-5 rounded-2xl bg-emerald-50/40 border border-emerald-200/80 space-y-3.5 hover:border-emerald-300 transition-colors">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-black text-emerald-900">কার্ড ৪ (Card 4)</span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-emerald-900 mb-1">কাউন্টার মান (Number)</label>
                                    <input type="text" name="about_stat_4_number" x-model="stat4_num"
                                           value="{{ $settings['about_stat_4_number'] ?? '24/7' }}"
                                           placeholder="24/7"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-emerald-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-sm font-black text-emerald-600 font-mono bg-white outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-emerald-900 mb-1">কার্ড লেবেল (Title)</label>
                                    <input type="text" name="about_stat_4_label" x-model="stat4_lbl"
                                           value="{{ $settings['about_stat_4_label'] ?? 'Mentor Support' }}"
                                           placeholder="Mentor Support"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-emerald-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs font-bold text-slate-800 bg-white outline-none transition-all">
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- 2. About Us Hero Section Texts -->
                    <div class="space-y-4 pt-4 border-t border-slate-100">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-lg bg-pink-100 text-pink-700 text-xs font-black">২</span>
                                <span>হিরো ব্যানার টেক্সট সেটিংস (About Us Hero Headlines & Subtitle)</span>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">About Us পেইজের মূল শিরোনাম ও প্যারাগ্রাফ টেক্সট পরিবর্তন করুন।</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">টপ ব্যাজ টেক্সট (Badge)</label>
                                <input type="text" name="about_hero_badge"
                                       value="{{ $settings['about_hero_badge'] ?? 'ABOUT MORNING-IT' }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs font-bold text-slate-800 bg-white outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">মূল শিরোনাম ১ম অংশ (Heading)</label>
                                <input type="text" name="about_hero_title"
                                       value="{{ $settings['about_hero_title'] ?? 'Empowering Next-Gen Tech Talent in' }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs font-bold text-slate-800 bg-white outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">হাইলাইটেড কিওয়ার্ড/সিটি (Pink Highlight)</label>
                                <input type="text" name="about_hero_title_highlight"
                                       value="{{ $settings['about_hero_title_highlight'] ?? 'Chapainawabganj' }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs font-bold text-pink-600 bg-white outline-none transition-all">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">হিরো সাবটাইটেল (Subtitle Description)</label>
                            <textarea name="about_hero_subtitle" rows="2"
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs text-slate-800 bg-white outline-none transition-all">{{ $settings['about_hero_subtitle'] ?? 'Morning-IT is a premier IT training institute & digital agency providing hands-on project mentoring, international freelancing training, and digital solutions.' }}</textarea>
                        </div>
                    </div>

                    <!-- 3. Mission, Vision & Motto -->
                    <div class="space-y-4 pt-4 border-t border-slate-100">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-lg bg-pink-100 text-pink-700 text-xs font-black">৩</span>
                                <span>মিশন, ভিশন ও প্রাতিষ্ঠানিক মোটো (Mission, Vision & Motto)</span>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">প্রতিষ্ঠান পরিচিতির ৩টি মূল কার্ডের বক্তব্য আপডেট করুন।</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">আমাদের মিশন (Our Mission)</label>
                                <textarea name="about_mission" rows="3"
                                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs text-slate-800 bg-white outline-none transition-all">{{ $settings['about_mission'] ?? 'To bridge the regional digital skills gap and build top-rated freelance talent and IT solutions for growing businesses.' }}</textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">আমাদের ভিশন (Our Vision)</label>
                                <textarea name="about_vision" rows="3"
                                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs text-slate-800 bg-white outline-none transition-all">{{ $settings['about_vision'] ?? 'Decentralizing tech employment so students and professionals in Chapainawabganj can earn high incomes from home.' }}</textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">কোর মোটো (The Core Motto)</label>
                                <input type="text" name="about_motto"
                                       value="{{ $settings['about_motto'] ?? "IT'S NOT OVER TILL IT'S OVER" }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs font-bold text-amber-600 bg-white outline-none transition-all">
                                <p class="text-[10px] text-slate-400 mt-1">অফিসিয়াল স্লোগান ও প্রাতিষ্ঠানিক অনুপ্রেরণা বাক্য</p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Submit Bar -->
                    <div class="pt-5 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-2 text-xs text-slate-500">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>সংরক্ষণ করার সাথে সাথেই পরিবর্তনগুলো লাইভ ওয়েবসাইটে কার্যকর হবে।</span>
                        </div>

                        <button type="submit"
                                class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-sm shadow-xl shadow-pink-500/25 transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2.5">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>পরিবর্তন সংরক্ষণ করুন (Save Content & Counters)</span>
                        </button>
                    </div>

                </form>

            </div>

            <!-- Section 3C: Campus Computer Lab & Infrastructure Showcase Form Card -->
            <div class="p-6 sm:p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-8"
                 x-data="{
                     lab_img: '{{ $settings['about_campus_image'] ?? '/images/offline-class.jpg' }}',
                     lab_badge: '{{ $settings['about_campus_badge'] ?? 'CAMPUS LAB FACILITY' }}',
                     lab_tag: '{{ $settings['about_campus_tag'] ?? 'CAMPUS & INFRASTRUCTURE' }}',
                     lab_title: '{{ $settings['about_campus_title'] ?? 'Modern Practical Computer Lab in Chapainawabganj Sadar' }}',
                     lab_desc: '{{ $settings['about_campus_desc'] ?? 'Equipped with high-spec workstations, dual fiber broadband, and dedicated mentor desks for live hands-on practice.' }}',
                     feat1_title: '{{ $settings['about_campus_feat_1_title'] ?? 'Individual High-Spec PCs' }}',
                     feat1_desc: '{{ $settings['about_campus_feat_1_desc'] ?? 'Dedicated machine per student' }}',
                     feat2_title: '{{ $settings['about_campus_feat_2_title'] ?? '24/7 Power & Dual Fiber' }}',
                     feat2_desc: '{{ $settings['about_campus_feat_2_desc'] ?? 'Zero interruption in classes' }}',
                     feat3_title: '{{ $settings['about_campus_feat_3_title'] ?? '1-on-1 Mentor Desk' }}',
                     feat3_desc: '{{ $settings['about_campus_feat_3_desc'] ?? 'Live offline problem-solving' }}',
                     feat4_title: '{{ $settings['about_campus_feat_4_title'] ?? 'Live Google Meet Hub' }}',
                     feat4_desc: '{{ $settings['about_campus_feat_4_desc'] ?? 'Simultaneous remote sessions' }}'
                 }">

                <!-- Form Card Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5">
                    <div class="flex items-start gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-blue-500/20 font-black">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[10px] font-black uppercase tracking-wider mb-1 border border-blue-200/60">
                                <span>Campus & Facility Controls</span>
                            </div>
                            <h3 class="font-heading font-black text-xl sm:text-2xl text-slate-950">
                                ক্যাম্পাস কম্পিউটার ল্যাব ও ইনফ্রাস্ট্রাকচার এডিটর (Campus Lab Showcase)
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                                ল্যাব ফটো, ক্যাম্পাস ব্যাজ, মূল হেডলাইন এবং ৪টি কম্পিউটার ল্যাব ফিচার বক্সের টেক্সট ও সাবটাইটেল এখান থেকে পরিবর্তন করুন।
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        <a href="{{ route('about') }}#about_campus" target="_blank" 
                           class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span>ল্যাব সেকশনে যান ↗</span>
                        </a>
                    </div>
                </div>

                <!-- Live Mini Preview -->
                <div class="p-6 rounded-3xl bg-slate-50/90 border border-slate-200 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-500 animate-pulse"></span>
                            <h4 class="font-heading font-extrabold text-xs uppercase tracking-wider text-slate-700">
                                ল্যাব সেকশন লাইভ প্রিভিউ (Live Preview as you type)
                            </h4>
                        </div>
                        <span class="text-[11px] text-slate-400 font-medium">ওয়েবসাইটে যেমন দেখতে লাগবে</span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm items-center">
                        <!-- Left Image Preview -->
                        <div class="lg:col-span-4 relative rounded-2xl overflow-hidden border border-slate-200 max-h-48">
                            <img :src="lab_img || '{{ asset('images/offline-class.jpg') }}'" alt="Lab Photo" class="w-full h-48 object-cover">
                            <div class="absolute top-2.5 left-2.5">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-pink-600 text-white shadow" x-text="lab_badge || 'CAMPUS LAB FACILITY'"></span>
                            </div>
                        </div>

                        <!-- Right Info Preview -->
                        <div class="lg:col-span-8 space-y-3">
                            <div>
                                <span class="text-[10px] font-extrabold text-pink-600 uppercase tracking-wider block" x-text="lab_tag || 'CAMPUS & INFRASTRUCTURE'"></span>
                                <h4 class="font-heading font-black text-lg text-slate-950" x-text="lab_title || 'Modern Practical Computer Lab in Chapainawabganj Sadar'"></h4>
                                <p class="text-xs text-slate-500 line-clamp-2" x-text="lab_desc || 'Equipped with high-spec workstations...'"></p>
                            </div>

                            <div class="grid grid-cols-2 gap-2.5 pt-1">
                                <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-pink-100 text-pink-600 flex items-center justify-center shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-xs text-slate-900 truncate" x-text="feat1_title || 'Individual High-Spec PCs'"></p>
                                        <p class="text-[10px] text-slate-500 truncate" x-text="feat1_desc || 'Dedicated machine per student'"></p>
                                    </div>
                                </div>

                                <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-xs text-slate-900 truncate" x-text="feat2_title || '24/7 Power & Dual Fiber'"></p>
                                        <p class="text-[10px] text-slate-500 truncate" x-text="feat2_desc || 'Zero interruption in classes'"></p>
                                    </div>
                                </div>

                                <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-xs text-slate-900 truncate" x-text="feat3_title || '1-on-1 Mentor Desk'"></p>
                                        <p class="text-[10px] text-slate-500 truncate" x-text="feat3_desc || 'Live offline problem-solving'"></p>
                                    </div>
                                </div>

                                <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-xs text-slate-900 truncate" x-text="feat4_title || 'Live Google Meet Hub'"></p>
                                        <p class="text-[10px] text-slate-500 truncate" x-text="feat4_desc || 'Simultaneous remote sessions'"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('admin.content.update') }}" class="space-y-8">
                    @csrf
                    <input type="hidden" name="group" value="about">
                    <input type="hidden" name="tab" value="about">

                    <!-- Group 1: Photo & Top Headings -->
                    <div class="space-y-4">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-lg bg-blue-100 text-blue-700 text-xs font-black">১</span>
                                <span>ল্যাব ফটো, ব্যাজ ও শীর্ষ শিরোনাম সেটিংস</span>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">ল্যাব ফটোর ইমেজ পাথ, টপ ব্যাজ ও মূল টাইটেল সেট করুন।</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">ল্যাব ফটো ইমেজ লিংক (Image Path / URL)</label>
                                <input type="text" name="about_campus_image" x-model="lab_img"
                                       value="{{ $settings['about_campus_image'] ?? '/images/offline-class.jpg' }}"
                                       placeholder="/images/offline-class.jpg"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-xs font-bold text-slate-800 bg-white outline-none transition-all">
                                <p class="text-[10px] text-slate-400 mt-1">যেমন: /images/offline-class.jpg বা যেকোনো ইমেজ URL</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">ফটোর ওপরের ব্যাজ (Image Badge)</label>
                                <input type="text" name="about_campus_badge" x-model="lab_badge"
                                       value="{{ $settings['about_campus_badge'] ?? 'CAMPUS LAB FACILITY' }}"
                                       placeholder="CAMPUS LAB FACILITY"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-xs font-bold text-pink-600 bg-white outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">টপ ট্যাগলাইন (Section Tag)</label>
                                <input type="text" name="about_campus_tag" x-model="lab_tag"
                                       value="{{ $settings['about_campus_tag'] ?? 'CAMPUS & INFRASTRUCTURE' }}"
                                       placeholder="CAMPUS & INFRASTRUCTURE"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-xs font-bold text-slate-800 bg-white outline-none transition-all">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">মূল শিরোনাম (Section Title)</label>
                            <input type="text" name="about_campus_title" x-model="lab_title"
                                   value="{{ $settings['about_campus_title'] ?? 'Modern Practical Computer Lab in Chapainawabganj Sadar' }}"
                                   placeholder="Modern Practical Computer Lab in Chapainawabganj Sadar"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-sm font-black text-slate-900 bg-white outline-none transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">বিস্তারিত বিবরণ (Description)</label>
                            <textarea name="about_campus_desc" x-model="lab_desc" rows="2"
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-xs text-slate-800 bg-white outline-none transition-all">{{ $settings['about_campus_desc'] ?? 'Equipped with high-spec workstations, dual fiber broadband, and dedicated mentor desks for live hands-on practice.' }}</textarea>
                        </div>
                    </div>

                    <!-- Group 2: The 4 Feature Cards in the Screenshot -->
                    <div class="space-y-4 pt-4 border-t border-slate-100">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-lg bg-blue-100 text-blue-700 text-xs font-black">২</span>
                                <span>৪টি কম্পিউটার ল্যাব ফিচার বক্স সেটিংস (The 4 Feature Cards)</span>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">ছবিতে মার্ক করা ৪টি বক্সের হেডিং ও সাবটাইটেল নিচে সেট করুন।</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            
                            <!-- Feature 1: High-Spec PCs -->
                            <div class="p-5 rounded-2xl bg-pink-50/40 border border-pink-200/80 space-y-3.5 hover:border-pink-300 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-lg bg-pink-100 text-pink-600 flex items-center justify-center text-xs font-black">১</span>
                                        <span class="text-xs font-black text-pink-900">ফিচার ১ (Individual High-Spec PCs)</span>
                                    </div>
                                    <span class="w-2.5 h-2.5 rounded-full bg-pink-600"></span>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-pink-900 mb-1">ফিচার টাইটেল (Title)</label>
                                    <input type="text" name="about_campus_feat_1_title" x-model="feat1_title"
                                           value="{{ $settings['about_campus_feat_1_title'] ?? 'Individual High-Spec PCs' }}"
                                           placeholder="Individual High-Spec PCs"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-pink-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-xs font-black text-slate-900 bg-white outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-pink-900 mb-1">ফিচার বিবরণ (Subtitle)</label>
                                    <input type="text" name="about_campus_feat_1_desc" x-model="feat1_desc"
                                           value="{{ $settings['about_campus_feat_1_desc'] ?? 'Dedicated machine per student' }}"
                                           placeholder="Dedicated machine per student"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-pink-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-xs font-bold text-slate-700 bg-white outline-none transition-all">
                                </div>
                            </div>

                            <!-- Feature 2: 24/7 Power -->
                            <div class="p-5 rounded-2xl bg-amber-50/40 border border-amber-200/80 space-y-3.5 hover:border-amber-300 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-xs font-black">২</span>
                                        <span class="text-xs font-black text-amber-900">ফিচার ২ (24/7 Power & Dual Fiber)</span>
                                    </div>
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-amber-900 mb-1">ফিচার টাইটেল (Title)</label>
                                    <input type="text" name="about_campus_feat_2_title" x-model="feat2_title"
                                           value="{{ $settings['about_campus_feat_2_title'] ?? '24/7 Power & Dual Fiber' }}"
                                           placeholder="24/7 Power & Dual Fiber"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-amber-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-xs font-black text-slate-900 bg-white outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-amber-900 mb-1">ফিচার বিবরণ (Subtitle)</label>
                                    <input type="text" name="about_campus_feat_2_desc" x-model="feat2_desc"
                                           value="{{ $settings['about_campus_feat_2_desc'] ?? 'Zero interruption in classes' }}"
                                           placeholder="Zero interruption in classes"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-amber-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-xs font-bold text-slate-700 bg-white outline-none transition-all">
                                </div>
                            </div>

                            <!-- Feature 3: Mentor Desk -->
                            <div class="p-5 rounded-2xl bg-blue-50/40 border border-blue-200/80 space-y-3.5 hover:border-blue-300 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-black">৩</span>
                                        <span class="text-xs font-black text-blue-900">ফিচার ৩ (1-on-1 Mentor Desk)</span>
                                    </div>
                                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-blue-900 mb-1">ফিচার টাইটেল (Title)</label>
                                    <input type="text" name="about_campus_feat_3_title" x-model="feat3_title"
                                           value="{{ $settings['about_campus_feat_3_title'] ?? '1-on-1 Mentor Desk' }}"
                                           placeholder="1-on-1 Mentor Desk"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-blue-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-xs font-black text-slate-900 bg-white outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-blue-900 mb-1">ফিচার বিবরণ (Subtitle)</label>
                                    <input type="text" name="about_campus_feat_3_desc" x-model="feat3_desc"
                                           value="{{ $settings['about_campus_feat_3_desc'] ?? 'Live offline problem-solving' }}"
                                           placeholder="Live offline problem-solving"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-blue-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-xs font-bold text-slate-700 bg-white outline-none transition-all">
                                </div>
                            </div>

                            <!-- Feature 4: Google Meet Hub -->
                            <div class="p-5 rounded-2xl bg-emerald-50/40 border border-emerald-200/80 space-y-3.5 hover:border-emerald-300 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-black">৪</span>
                                        <span class="text-xs font-black text-emerald-900">ফিচার ৪ (Live Google Meet Hub)</span>
                                    </div>
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-emerald-900 mb-1">ফিচার টাইটেল (Title)</label>
                                    <input type="text" name="about_campus_feat_4_title" x-model="feat4_title"
                                           value="{{ $settings['about_campus_feat_4_title'] ?? 'Live Google Meet Hub' }}"
                                           placeholder="Live Google Meet Hub"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-emerald-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-xs font-black text-slate-900 bg-white outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-emerald-900 mb-1">ফিচার বিবরণ (Subtitle)</label>
                                    <input type="text" name="about_campus_feat_4_desc" x-model="feat4_desc"
                                           value="{{ $settings['about_campus_feat_4_desc'] ?? 'Simultaneous remote sessions' }}"
                                           placeholder="Simultaneous remote sessions"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-emerald-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-xs font-bold text-slate-700 bg-white outline-none transition-all">
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Action Submit Bar -->
                    <div class="pt-5 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-2 text-xs text-slate-500">
                            <svg class="w-4 h-4 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>সংরক্ষণ করার সাথে সাথেই ক্যাম্পাস ল্যাব সেকশন লাইভ ওয়েবসাইটে আপডেট হয়ে যাবে।</span>
                        </div>

                        <button type="submit"
                                class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-black text-sm shadow-xl shadow-blue-500/25 transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2.5">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>ক্যাম্পাস ল্যাব সেটিংস সংরক্ষণ করুন (Save Campus Lab Settings)</span>
                        </button>
                    </div>

                </form>

            </div>

        </div>

        <!-- Tab 4: Contact Us Page Content Editor -->
        <div x-show="activeTab === 'contact'" class="space-y-8" style="display: none;">
            
            <!-- Contact Us Hero & 4 Quick Stats Form Card -->
            <div class="p-6 sm:p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-8"
                 x-data="{
                     badge: '{{ $settings['contact_hero_badge'] ?? 'CAMPUS & ADMISSIONS SUPPORT' }}',
                     prefix: '{{ $settings['contact_hero_title_prefix'] ?? 'Visit Our' }}',
                     city: '{{ $settings['contact_hero_city'] ?? 'Chapainawabganj' }}',
                     middle: '{{ $settings['contact_hero_title_middle'] ?? 'Campus or' }}',
                     highlight: '{{ $settings['contact_hero_title_highlight'] ?? 'Connect Online' }}',
                     subtitle: '{{ $settings['contact_hero_subtitle'] ?? 'ভর্তি আবেদন, লাইভ ক্লাস শিডিউল বা ডিজিটাল এজেন্সি সল্যুশন সম্পর্কিত যেকোনো তথ্যের জন্য সরাসরি যোগাযোগ করুন।' }}',
                     stat1_val: '{{ $settings['contact_stat_1_value'] ?? '১০০%' }}',
                     stat1_lbl: '{{ $settings['contact_stat_1_label'] ?? 'ইনস্ট্যান্ট রেসপন্স' }}',
                     stat2_val: '{{ $settings['contact_stat_2_value'] ?? 'শনি–বৃহস্পতি' }}',
                     stat2_lbl: '{{ $settings['contact_stat_2_label'] ?? 'সকাল ৯টা – রাত ৯টা' }}',
                     stat3_val: '{{ $settings['contact_stat_3_value'] ?? 'সরাসরি' }}',
                     stat3_lbl: '{{ $settings['contact_stat_3_label'] ?? 'হোয়াটসঅ্যাপ হটলাইন' }}',
                     stat4_val: '{{ $settings['contact_stat_4_value'] ?? 'ফ্রি' }}',
                     stat4_lbl: '{{ $settings['contact_stat_4_label'] ?? 'ক্যারিয়ার গাইডলাইন' }}'
                 }">

                <!-- Form Card Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5">
                    <div class="flex items-start gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-pink-600 to-rose-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-pink-500/20 font-black">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-pink-50 text-pink-700 text-[10px] font-black uppercase tracking-wider mb-1 border border-pink-200/60">
                                <span>Contact & Campus Controls</span>
                            </div>
                            <h3 class="font-heading font-black text-xl sm:text-2xl text-slate-950">
                                যোগাযোগ পেজ হিরো ও কুইক সাপোর্ট কার্ড এডিটর (Contact Hero & Support Stats)
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                                ক্যাম্পাস শহর (Chapainawabganj), হেডলাইন, সাব-টাইটেল এবং ৪টি কুইক সাপোর্ট কার্ডের টেক্সট ও নাম্বার এখান থেকে পরিবর্তন করুন।
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        <a href="{{ route('contact') }}" target="_blank" 
                           class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span>কন্টাক্ট পেইজে যান ↗</span>
                        </a>
                    </div>
                </div>

                <!-- Live Mini Preview -->
                <div class="p-6 sm:p-8 rounded-3xl bg-slate-50/90 border border-slate-200 space-y-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-pink-600 animate-pulse"></span>
                            <h4 class="font-heading font-extrabold text-xs uppercase tracking-wider text-slate-700">
                                লাইভ প্রিভিউ (Live Preview as you type)
                            </h4>
                        </div>
                        <span class="text-[11px] text-slate-400 font-medium">কন্টাক্ট পেজে যেমন দেখতে লাগবে</span>
                    </div>

                    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm text-center space-y-5 max-w-3xl mx-auto">
                        <!-- Badge Preview -->
                        <div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-pink-50 border border-pink-200 text-pink-700 text-[10px] font-black uppercase tracking-wider shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-pink-600 animate-pulse"></span>
                                <span x-text="badge || 'CAMPUS & ADMISSIONS SUPPORT'"></span>
                            </span>
                        </div>

                        <!-- Title Preview -->
                        <h3 class="font-heading font-black text-2xl sm:text-4xl text-slate-950 tracking-tight leading-snug">
                            <span x-text="prefix || 'Visit Our'"></span>
                            <span class="text-slate-950 border-b-2 border-pink-500 pb-0.5" x-text="city || 'Chapainawabganj'"></span>
                            <span x-text="middle || 'Campus or'"></span> <br>
                            <span class="text-pink-600" x-text="highlight || 'Connect Online'"></span>
                        </h3>

                        <!-- Subtitle Preview -->
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-xl mx-auto" x-text="subtitle || 'ভর্তি আবেদন, লাইভ ক্লাস শিডিউল বা...'"></p>

                        <!-- 4 Quick Stats Preview -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-3">
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/90 text-center">
                                <p class="font-heading font-black text-2xl sm:text-3xl text-slate-950" x-text="stat1_val || '১০০%'"></p>
                                <p class="text-[10px] text-slate-500 font-bold mt-1" x-text="stat1_lbl || 'ইনস্ট্যান্ট রেসপন্স'"></p>
                            </div>
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/90 text-center">
                                <p class="font-heading font-black text-xl sm:text-2xl text-pink-600" x-text="stat2_val || 'শনি–বৃহস্পতি'"></p>
                                <p class="text-[10px] text-slate-500 font-bold mt-1" x-text="stat2_lbl || 'সকাল ৯টা – রাত ৯টা'"></p>
                            </div>
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/90 text-center">
                                <p class="font-heading font-black text-2xl sm:text-3xl text-emerald-600" x-text="stat3_val || 'সরাসরি'"></p>
                                <p class="text-[10px] text-slate-500 font-bold mt-1" x-text="stat3_lbl || 'হোয়াটসঅ্যাপ হটলাইন'"></p>
                            </div>
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/90 text-center">
                                <p class="font-heading font-black text-2xl sm:text-3xl text-amber-500" x-text="stat4_val || 'ফ্রি'"></p>
                                <p class="text-[10px] text-slate-500 font-bold mt-1" x-text="stat4_lbl || 'ক্যারিয়ার গাইডলাইন'"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('admin.content.update') }}" class="space-y-8">
                    @csrf
                    <input type="hidden" name="group" value="contact">
                    <input type="hidden" name="tab" value="contact">

                    <!-- Group 1: Top Badge & Main Headings -->
                    <div class="space-y-4">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-lg bg-pink-100 text-pink-700 text-xs font-black">১</span>
                                <span>শীর্ষ ব্যানার ও প্রধান হেডলাইন সেটিংস (Campus City & Title)</span>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">টপ ব্যাজ, ক্যাম্পাস শহর (City) এবং মূল হেডলাইন পরিবর্তন করুন।</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">টপ ব্যানার ব্যাজ (Top Badge)</label>
                                <input type="text" name="contact_hero_badge" x-model="badge"
                                       value="{{ $settings['contact_hero_badge'] ?? 'CAMPUS & ADMISSIONS SUPPORT' }}"
                                       placeholder="CAMPUS & ADMISSIONS SUPPORT"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs font-bold text-slate-800 bg-white outline-none transition-all">
                                <p class="text-[10px] text-slate-400 mt-1">হিরোর উপরে ছোট ক্যাপসুল ব্যাজ</p>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    <span class="text-pink-600">★</span> ক্যাম্পাস শহর / লোকেশন নাম (City Name)
                                </label>
                                <input type="text" name="contact_hero_city" x-model="city"
                                       value="{{ $settings['contact_hero_city'] ?? 'Chapainawabganj' }}"
                                       placeholder="Chapainawabganj"
                                       class="w-full px-3.5 py-2.5 rounded-xl border-2 border-pink-300 focus:border-pink-600 focus:ring-2 focus:ring-pink-500/20 text-xs font-black text-pink-700 bg-pink-50/30 outline-none transition-all">
                                <p class="text-[10px] text-pink-600 font-semibold mt-1">যেমন: Chapainawabganj / Rajshahi / Dhaka</p>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">হেডলাইন শেষ অংশ (Title Highlight)</label>
                                <input type="text" name="contact_hero_title_highlight" x-model="highlight"
                                       value="{{ $settings['contact_hero_title_highlight'] ?? 'Connect Online' }}"
                                       placeholder="Connect Online"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs font-bold text-slate-800 bg-white outline-none transition-all">
                                <p class="text-[10px] text-slate-400 mt-1">গোলাপি রঙের হাইলাইট টেক্সট</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-1">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">হেডলাইন শুরু (Title Prefix)</label>
                                <input type="text" name="contact_hero_title_prefix" x-model="prefix"
                                       value="{{ $settings['contact_hero_title_prefix'] ?? 'Visit Our' }}"
                                       placeholder="Visit Our"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs font-bold text-slate-800 bg-white outline-none transition-all">
                                <p class="text-[10px] text-slate-400 mt-1">ডিফল্ট: Visit Our</p>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">হেডলাইন মাঝের অংশ (Title Middle)</label>
                                <input type="text" name="contact_hero_title_middle" x-model="middle"
                                       value="{{ $settings['contact_hero_title_middle'] ?? 'Campus or' }}"
                                       placeholder="Campus or"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs font-bold text-slate-800 bg-white outline-none transition-all">
                                <p class="text-[10px] text-slate-400 mt-1">ডিফল্ট: Campus or</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">সাব-টাইটেল / বিবরণ প্যারাগ্রাফ (Subtitle Paragraph)</label>
                            <textarea name="contact_hero_subtitle" rows="2" x-model="subtitle"
                                      placeholder="ভর্তি আবেদন, লাইভ ক্লাস শিডিউল বা..."
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs text-slate-800 bg-white outline-none transition-all leading-relaxed">{{ $settings['contact_hero_subtitle'] ?? 'ভর্তি আবেদন, লাইভ ক্লাস শিডিউল বা ডিজিটাল এজেন্সি সল্যুশন সম্পর্কিত যেকোনো তথ্যের জন্য সরাসরি যোগাযোগ করুন।' }}</textarea>
                        </div>
                    </div>

                    <!-- Group 2: 4 Quick Stats / Support Cards -->
                    <div class="space-y-4 pt-2">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-black">২</span>
                                <span>৪টি কুইক সাপোর্ট কার্ড সেটিংস (4 Quick Stats Cards)</span>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">কার্ডের মূল টেক্সট ও নিচের লেবেল পরিবর্তন করুন।</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <!-- Card 1 -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-extrabold text-slate-800">কার্ড ১ (রেসপন্স)</span>
                                    <span class="w-3 h-3 rounded-full bg-slate-900"></span>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">মূল টেক্সট (Value)</label>
                                    <input type="text" name="contact_stat_1_value" x-model="stat1_val"
                                           value="{{ $settings['contact_stat_1_value'] ?? '১০০%' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-black text-slate-900 bg-white outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">লেবেল (Label)</label>
                                    <input type="text" name="contact_stat_1_label" x-model="stat1_lbl"
                                           value="{{ $settings['contact_stat_1_label'] ?? 'ইনস্ট্যান্ট রেসপন্স' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-medium text-slate-700 bg-white outline-none">
                                </div>
                            </div>

                            <!-- Card 2 -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-extrabold text-slate-800">কার্ড ২ (সময়সূচি)</span>
                                    <span class="w-3 h-3 rounded-full bg-pink-600"></span>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">মূল টেক্সট (Value)</label>
                                    <input type="text" name="contact_stat_2_value" x-model="stat2_val"
                                           value="{{ $settings['contact_stat_2_value'] ?? 'শনি–বৃহস্পতি' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-black text-pink-600 bg-white outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">লেবেল (Label)</label>
                                    <input type="text" name="contact_stat_2_label" x-model="stat2_lbl"
                                           value="{{ $settings['contact_stat_2_label'] ?? 'সকাল ৯টা – রাত ৯টা' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-medium text-slate-700 bg-white outline-none">
                                </div>
                            </div>

                            <!-- Card 3 -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-extrabold text-slate-800">কার্ড ৩ (হটলাইন)</span>
                                    <span class="w-3 h-3 rounded-full bg-emerald-600"></span>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">মূল টেক্সট (Value)</label>
                                    <input type="text" name="contact_stat_3_value" x-model="stat3_val"
                                           value="{{ $settings['contact_stat_3_value'] ?? 'সরাসরি' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-black text-emerald-600 bg-white outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">লেবেল (Label)</label>
                                    <input type="text" name="contact_stat_3_label" x-model="stat3_lbl"
                                           value="{{ $settings['contact_stat_3_label'] ?? 'হোয়াটসঅ্যাপ হটলাইন' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-medium text-slate-700 bg-white outline-none">
                                </div>
                            </div>

                            <!-- Card 4 -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-extrabold text-slate-800">কার্ড ৪ (গাইডলাইন)</span>
                                    <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">মূল টেক্সট (Value)</label>
                                    <input type="text" name="contact_stat_4_value" x-model="stat4_val"
                                           value="{{ $settings['contact_stat_4_value'] ?? 'ফ্রি' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-black text-amber-600 bg-white outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">লেবেল (Label)</label>
                                    <input type="text" name="contact_stat_4_label" x-model="stat4_lbl"
                                           value="{{ $settings['contact_stat_4_label'] ?? 'ক্যারিয়ার গাইডলাইন' }}"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-pink-500 text-xs font-medium text-slate-700 bg-white outline-none">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Group 3: Campus Google Map & Directions Settings -->
                    <div class="space-y-4 pt-2">
                        <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-lg bg-blue-100 text-blue-800 text-xs font-black">৩</span>
                                    <span>ক্যাম্পাস গুগল ম্যাপ ও লোকেশন সেটিংস (Campus Map &amp; Directions)</span>
                                </h4>
                                <p class="text-xs text-slate-500 mt-0.5">যেকোনো Google Maps শেয়ার লিংক, সম্পূর্ণ &lt;iframe&gt; কোড বা ঠিকানা দিন — অথবা পিন পিকার স্টুডিও ব্যবহার করুন।</p>
                            </div>
                            <a href="{{ route('admin.map.index') }}"
                               class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#E11D74] to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white text-xs font-black shadow-md shadow-pink-500/20 inline-flex items-center gap-1.5 whitespace-nowrap">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>ইন্টারঅ্যাক্টিভ ম্যাপ স্টুডিও খুলুন →</span>
                            </a>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Google Maps Share URL / Embed Code / Query</label>
                                <input type="text" name="contact_map_embed_url"
                                       value="{{ $settings['contact_map_embed_url'] ?? 'https://maps.google.com/maps?q=Chapainawabganj+Sadar,+Rajshahi,+Bangladesh&t=&z=14&ie=UTF8&iwloc=&output=embed' }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-mono text-slate-800 bg-white outline-none">
                                <p class="text-[10px] text-slate-400 mt-1">Google Maps লিংক, সম্পূর্ণ &lt;iframe&gt; কোড বা কোঅর্ডিনেট (যেমন 24.5965, 88.2775) দিলে অটো-কনভার্ট হবে।</p>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Google Maps Direct Pin / Directions Link</label>
                                <input type="url" name="contact_map_directions_url"
                                       value="{{ $settings['contact_map_directions_url'] ?? 'https://www.google.com/maps/search/?api=1&query=Chapainawabganj+Sadar,+Rajshahi,+Bangladesh' }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-mono text-slate-800 bg-white outline-none">
                                <p class="text-[10px] text-slate-400 mt-1">"গুগল ম্যাপে ডিরেকশন দেখুন" বাটনের লিংক (খালি রাখলে অটো তৈরি হবে)।</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">ক্যাম্পাস ল্যান্ডমার্ক ও দিকনির্দেশনা (Campus Landmark)</label>
                            <input type="text" name="contact_map_landmark"
                                   value="{{ $settings['contact_map_landmark'] ?? 'Morning-IT Campus, Chapainawabganj Sadar (ক্যাম্পাস ল্যাব ও স্টুডেন্ট সাপোর্ট সেন্টার)' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-semibold text-slate-800 bg-white outline-none">
                        </div>
                    </div>

                    <!-- Action Submit Bar -->
                    <div class="pt-5 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-2 text-xs text-slate-500">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>সংরক্ষণ করার সাথে সাথেই পরিবর্তনগুলো কন্টাক্ট পেজে কার্যকর হবে।</span>
                        </div>

                        <button type="submit"
                                class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-700 hover:to-rose-700 text-white font-black text-sm shadow-xl shadow-pink-500/25 transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2.5 cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>পরিবর্তন সংরক্ষণ করুন (Save Contact Hero & Stats)</span>
                        </button>
                    </div>

                </form>

            </div>

        </div>

        <!-- Tab 5: Footer & Branding Content Editor -->
        <div x-show="activeTab === 'footer'" class="space-y-8" style="display: none;">
            
            <!-- Footer & Campus Details Form Card -->
            <div class="p-6 sm:p-8 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-8"
                 x-data="adminFooterManager()">

                <!-- Form Card Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5">
                    <div class="flex items-start gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-indigo-600 to-purple-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-indigo-500/20 font-black">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                        </div>
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-[10px] font-black uppercase tracking-wider mb-1 border border-indigo-200/60">
                                <span>Footer & Branding Controls</span>
                            </div>
                            <h3 class="font-heading font-black text-xl sm:text-2xl text-slate-950">
                                ফুটার ব্র্যান্ডিং ও টেক হাব সেটিংস (Footer & Tech Hub Manager)
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                                ফুটার ব্র্যান্ডিং টেক্সট, কোর ট্র্যাকস কলাম রিমুভ বা কোর্স ডিটেইলস কন্ট্রোল এবং টেক হাব ক্যাম্পাস ঠিকানা ম্যানেজ করুন।
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        <a href="{{ route('home') }}#footer" target="_blank" 
                           class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span>লাইভ ফুটার দেখুন ↗</span>
                        </a>
                    </div>
                </div>

                <!-- Live Mini Preview -->
                <div class="p-6 sm:p-8 rounded-3xl bg-slate-900 border border-slate-800 space-y-6 shadow-2xl">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-pink-500 animate-pulse"></span>
                            <h4 class="font-heading font-extrabold text-xs uppercase tracking-wider text-slate-300">
                                লাইভ ফুটার প্রিভিউ (Live Footer Preview as you type)
                            </h4>
                        </div>
                        <span class="text-[11px] text-slate-400 font-medium">রিয়েল টাইম ডার্ক প্রিভিউ</span>
                    </div>

                    <!-- Footer Preview Box -->
                    <div class="bg-[#070B19] p-6 sm:p-8 rounded-2xl border border-slate-800 text-slate-400 space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8" :class="courses_enabled === '1' ? 'lg:grid-cols-4' : 'lg:grid-cols-3'">
                            <!-- Col 1: Brand -->
                            <div class="space-y-4 md:col-span-2 lg:col-span-1">
                                <img src="{{ asset('images/logo.png') }}?v=4" alt="Logo" class="h-8 w-auto brightness-0 invert">
                                <p class="text-xs text-slate-400 leading-relaxed" x-text="desc || 'Morning-IT® is the prominent IT training institute...'"></p>
                                <div class="flex items-center gap-1.5 pt-1 flex-wrap">
                                    <span class="w-7 h-7 rounded-full bg-[#1877F2] flex items-center justify-center text-[10px] text-white font-bold shrink-0" title="Facebook">f</span>
                                    <span class="w-7 h-7 rounded-full bg-[#FF0000] flex items-center justify-center text-[10px] text-white font-bold shrink-0" title="YouTube">yt</span>
                                    <span class="w-7 h-7 rounded-full bg-[#25D366] flex items-center justify-center text-[10px] text-white font-bold shrink-0" title="WhatsApp">wa</span>
                                    <span class="w-7 h-7 rounded-full bg-[#0A66C2] flex items-center justify-center text-[10px] text-white font-bold shrink-0" title="LinkedIn">in</span>
                                    <span class="w-7 h-7 rounded-full bg-gradient-to-tr from-[#F58529] via-[#DD2A7B] to-[#8134AF] flex items-center justify-center text-[10px] text-white font-bold shrink-0" title="Instagram">ig</span>
                                    <span class="w-7 h-7 rounded-full bg-[#229ED9] flex items-center justify-center text-[10px] text-white font-bold shrink-0" title="Telegram">tg</span>
                                    <span x-show="tw" class="w-7 h-7 rounded-full bg-black flex items-center justify-center text-[10px] text-white font-bold shrink-0" title="X">𝕏</span>

                                    <!-- Custom Social Items Preview -->
                                    <template x-for="(item, idx) in customSocials" :key="idx">
                                        <span class="w-7 h-7 rounded-full flex items-center justify-center text-[10px] text-white font-bold shadow-sm overflow-hidden shrink-0 border border-white/10"
                                              :style="'background-color: ' + (item.bg_color || '#1e293b')"
                                              :title="item.name || 'Custom Link'">
                                            <template x-if="item.image_url">
                                                <img :src="item.image_url" :alt="item.name" class="w-4 h-4 object-contain">
                                            </template>
                                            <template x-if="!item.image_url">
                                                <span x-text="(item.name ? item.name.substring(0,2) : (item.preset || 'so').substring(0,2)).toUpperCase()"></span>
                                            </template>
                                        </span>
                                    </template>
                                </div>
                            </div>

                            <!-- Col 2: Quick Links -->
                            <div class="space-y-2">
                                <h5 class="text-[11px] font-bold text-white uppercase tracking-wider">Quick Links</h5>
                                <ul class="space-y-1 text-xs text-slate-400">
                                    <li>Home</li>
                                    <li>All Courses</li>
                                    <li>Agency Services</li>
                                    <li>About Us</li>
                                    <li>Contact</li>
                                </ul>
                            </div>

                            <!-- Col 3: Core Tracks / Courses (Toggleable) -->
                            <div x-show="courses_enabled === '1'" class="space-y-2">
                                <h5 class="text-[11px] font-bold text-white uppercase tracking-wider" x-text="courses_title || 'Course Details'"></h5>
                                <ul class="space-y-1 text-xs text-pink-400">
                                    <li>• All In One Freelancing Course</li>
                                    <li>• Course Curriculum & Modules</li>
                                    <li>• Admission & Schedule</li>
                                    <li class="pt-1 text-slate-300 font-bold">সব কোর্স দেখুন →</li>
                                </ul>
                            </div>

                            <!-- Col 4: Campus & Support (Tech Hub) -->
                            <div class="space-y-2">
                                <h5 class="text-[11px] font-bold text-white uppercase tracking-wider">Campus & Support</h5>
                                <p class="text-xs text-slate-300">
                                    <strong class="text-white block">Tech Hub:</strong>
                                    <span x-text="address || 'Morning-IT Campus, Chapainawabganj Sadar...'"></span>
                                </p>
                                <div class="space-y-1 text-xs text-slate-400 pt-1">
                                    <p>Hotline: <span class="text-white font-bold" x-text="phone"></span></p>
                                    <p>Email: <span class="text-slate-300" x-text="email"></span></p>
                                    <p>Website: <span class="text-pink-400 font-bold" x-text="website"></span></p>
                                </div>
                            </div>
                        </div>

                        <!-- Preview Bottom Copyright Bar -->
                        <div class="pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                            <p class="text-slate-400">
                                © {{ date('Y') }} <strong class="text-white">{{ $settings['site_name'] ?? 'Morning-IT' }}®</strong>. All rights reserved.
                            </p>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-950/80 border border-emerald-500/40 text-emerald-400 text-[10px] font-bold">
                                <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>ডেভেলপার ক্রেডিট (DiGi Invention) রিমুভ করা হয়েছে</span>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('admin.content.update') }}" class="space-y-8">
                    @csrf
                    <input type="hidden" name="group" value="footer">
                    <input type="hidden" name="tab" value="footer">

                    <!-- Group 1: Left Brand Description ("edit option lagbe") -->
                    <div class="space-y-4">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-lg bg-pink-100 text-pink-700 text-xs font-black">১</span>
                                <span>ফুটার ব্র্যান্ড পরিচিতি বিবরণী (Footer Brand Description)</span>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">ফুটারের বাম পাশে মার্নিং-আইটি লোগোর নিচে প্রদর্শিত মূল ভূমিকা/বিবরণ টেক্সট।</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                <span class="text-pink-600">★</span> ব্র্যান্ড পরিচিতি টেক্সট (Brand Description)
                            </label>
                            <textarea name="footer_description" rows="3" x-model="desc"
                                      placeholder="Morning-IT® is the prominent IT training institute and digital solutions firm..."
                                      class="w-full px-4 py-3 rounded-2xl border-2 border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs sm:text-sm text-slate-800 bg-white outline-none transition-all leading-relaxed"></textarea>
                            <p class="text-[11px] text-slate-400 mt-1">প্রয়োজনে &lt;strong&gt;ট্যাগ&lt;/strong&gt; ব্যবহার করে যেকোনো শব্দ বোল্ড করতে পারবেন।</p>
                        </div>
                    </div>

                    <!-- Group 2: Core Tracks / Courses Column ("remove or cource details add") -->
                    <div class="space-y-4 pt-2">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-lg bg-indigo-100 text-indigo-700 text-xs font-black">২</span>
                                <span>কোর ট্র্যাকস / কোর্স কলাম কন্ট্রোল (Core Tracks / Course Details Column)</span>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">কলামটি ফুটার থেকে মুছে ফেলুন (Remove) অথবা রিয়েল কোর্স ডিটেইলস প্রদর্শন করুন (Course Details Add)।</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Option 1: Remove / Hide -->
                            <label class="relative flex items-center gap-3 p-4 rounded-2xl border-2 cursor-pointer transition-all"
                                   :class="courses_enabled === '0' ? 'border-pink-500 bg-pink-50/30 shadow-sm' : 'border-slate-200 bg-slate-50 hover:bg-white'">
                                <input type="radio" name="footer_courses_enabled" value="0" x-model="courses_enabled" class="text-pink-600 focus:ring-pink-500">
                                <div>
                                    <p class="font-bold text-xs text-slate-900 flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        <span>কলামটি রিমুভ রাখুন (Remove / Hide Column)</span>
                                    </p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">ফুটার থেকে Core Tracks কলাম সম্পূর্ণ বাদ যাবে এবং লেআউট সমানভাবে অ্যাডজাস্ট হবে।</p>
                                </div>
                            </label>

                            <!-- Option 2: Show Real Course Details -->
                            <label class="relative flex items-center gap-3 p-4 rounded-2xl border-2 cursor-pointer transition-all"
                                   :class="courses_enabled === '1' ? 'border-emerald-500 bg-emerald-50/30 shadow-sm' : 'border-slate-200 bg-slate-50 hover:bg-white'">
                                <input type="radio" name="footer_courses_enabled" value="1" x-model="courses_enabled" class="text-emerald-600 focus:ring-emerald-500">
                                <div>
                                    <p class="font-bold text-xs text-slate-900 flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>রিয়েল কোর্স ডিটেইলস চালু করুন (Show Course Details)</span>
                                    </p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স, কারিকুলাম ও এডমিশন লিঙ্ক সক্রিয়ভাবে দেখানো হবে।</p>
                                </div>
                            </label>
                        </div>

                        <!-- Course Column Title (Only if enabled) -->
                        <div x-show="courses_enabled === '1'" class="pt-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">কলামের শিরোনাম (Column Title)</label>
                            <input type="text" name="footer_courses_title" x-model="courses_title"
                                   placeholder="Course Details"
                                   class="w-full sm:w-80 px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs font-bold text-slate-800 bg-white outline-none">
                            <p class="text-[10px] text-slate-400 mt-1">ডিফল্ট: Course Details বা Core Tracks</p>
                        </div>
                    </div>

                    <!-- Group 3: Tech Hub & Campus Support Details -->
                    <div class="space-y-4 pt-2">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-black">৩</span>
                                <span>টেক হাব ক্যাম্পাস ও যোগাযোগ সেটিংস (Tech Hub & Campus Details)</span>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">ফুটারের Campus & Support সেকশনের Tech Hub ক্যাম্পাস ঠিকানা ও হটলাইন তথ্য।</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                <span class="text-pink-600">★</span> টেক হাব ক্যাম্পাস ঠিকানা (Tech Hub Campus Address)
                            </label>
                            <input type="text" name="site_address" x-model="address"
                                   placeholder="Morning-IT Campus, Chapainawabganj Sadar, Rajshahi Division, Bangladesh"
                                   class="w-full px-4 py-3 rounded-2xl border-2 border-emerald-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 text-xs sm:text-sm font-bold text-slate-900 bg-emerald-50/20 outline-none transition-all">
                            <p class="text-[11px] text-slate-400 mt-1">Tech Hub-এর নিচে এই ঠিকানাটি সরাসরি প্রদর্শিত হয়।</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 pt-1">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">হটলাইন নম্বর (Hotline Phone)</label>
                                <input type="text" name="site_phone" x-model="phone"
                                       placeholder="+880 1707-240307"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-bold text-slate-800 bg-white outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">সাপোর্ট ইমেইল (Support Email)</label>
                                <input type="text" name="site_email" x-model="email"
                                       placeholder="support@morning-it.com"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-bold text-slate-800 bg-white outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">অফিসিয়াল ওয়েবসাইট (Official Website)</label>
                                <input type="text" name="site_website" x-model="website"
                                       placeholder="https://mitlance.com"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-bold text-slate-800 bg-white outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Group 4: Official Social Media Links (অফিসিয়াল সোশ্যাল মিডিয়া লিঙ্কস) -->
                    <div class="space-y-4 pt-2">
                        <div class="border-b border-slate-100 pb-2">
                            <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-lg bg-purple-100 text-purple-800 text-xs font-black">৪</span>
                                <span>অফিসিয়াল সোশ্যাল মিডিয়া লিঙ্কস (Official Social Media Links)</span>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">ফুটারের ব্র্যান্ড পরিচিতির নিচে প্রদর্শিত সোশ্যাল মিডিয়া আইকনগুলোর লিঙ্ক এখান থেকে খুব সহজে পরিবর্তন ও ম্যানেজ করুন।</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <!-- Facebook -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2 hover:border-blue-300 transition-colors">
                                <div class="flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-full bg-[#1877F2] text-white flex items-center justify-center font-bold text-xs shadow-sm">f</span>
                                    <label class="text-xs font-bold text-slate-800">Facebook Page / Group</label>
                                </div>
                                <input type="url" name="social_facebook" x-model="fb" placeholder="https://facebook.com/morningitbd"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-mono font-medium text-slate-900 focus:border-pink-500 outline-none">
                                <p class="text-[10px] text-slate-400">ডিফল্ট: https://facebook.com/morningitbd</p>
                            </div>

                            <!-- YouTube -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2 hover:border-red-300 transition-colors">
                                <div class="flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-full bg-[#FF0000] text-white flex items-center justify-center font-bold text-xs shadow-sm">yt</span>
                                    <label class="text-xs font-bold text-slate-800">YouTube Channel URL</label>
                                </div>
                                <input type="url" name="social_youtube" x-model="yt" placeholder="https://youtube.com/@morningit"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-mono font-medium text-slate-900 focus:border-pink-500 outline-none">
                                <p class="text-[10px] text-slate-400">ডিফল্ট: https://youtube.com/@morningit</p>
                            </div>

                            <!-- WhatsApp -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2 hover:border-emerald-300 transition-colors">
                                <div class="flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-full bg-[#25D366] text-white flex items-center justify-center font-bold text-xs shadow-sm">wa</span>
                                    <label class="text-xs font-bold text-slate-800">WhatsApp Link / Chat</label>
                                </div>
                                <input type="url" name="social_whatsapp" x-model="wa" placeholder="https://wa.me/8801707240307"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-mono font-medium text-slate-900 focus:border-pink-500 outline-none">
                                <p class="text-[10px] text-slate-400">ডিফল্ট: https://wa.me/8801707240307</p>
                            </div>

                            <!-- LinkedIn -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2 hover:border-blue-400 transition-colors">
                                <div class="flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-full bg-[#0A66C2] text-white flex items-center justify-center font-bold text-xs shadow-sm">in</span>
                                    <label class="text-xs font-bold text-slate-800">LinkedIn Company / Profile</label>
                                </div>
                                <input type="url" name="social_linkedin" x-model="li" placeholder="https://linkedin.com/company/morning-it"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-mono font-medium text-slate-900 focus:border-pink-500 outline-none">
                                <p class="text-[10px] text-slate-400">ডিফল্ট: https://linkedin.com/company/morning-it</p>
                            </div>

                            <!-- Instagram -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2 hover:border-pink-300 transition-colors">
                                <div class="flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-full bg-gradient-to-tr from-[#F58529] via-[#DD2A7B] to-[#8134AF] text-white flex items-center justify-center font-bold text-xs shadow-sm">ig</span>
                                    <label class="text-xs font-bold text-slate-800">Instagram Profile URL</label>
                                </div>
                                <input type="url" name="social_instagram" x-model="ig" placeholder="https://instagram.com/morningitbd"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-mono font-medium text-slate-900 focus:border-pink-500 outline-none">
                                <p class="text-[10px] text-slate-400">ডিফল্ট: https://instagram.com/morningitbd</p>
                            </div>

                            <!-- Telegram -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2 hover:border-sky-300 transition-colors">
                                <div class="flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-full bg-[#229ED9] text-white flex items-center justify-center font-bold text-xs shadow-sm">tg</span>
                                    <label class="text-xs font-bold text-slate-800">Telegram Channel / Group</label>
                                </div>
                                <input type="url" name="social_telegram" x-model="tg" placeholder="https://t.me/morningit"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-mono font-medium text-slate-900 focus:border-pink-500 outline-none">
                                <p class="text-[10px] text-slate-400">ডিফল্ট: https://t.me/morningit</p>
                            </div>

                            <!-- X (Twitter) -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2 sm:col-span-2 lg:col-span-3 hover:border-slate-400 transition-colors">
                                <div class="flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-full bg-black text-white flex items-center justify-center font-bold text-xs shadow-sm">𝕏</span>
                                    <label class="text-xs font-bold text-slate-800">X (Twitter) Profile URL (ঐচ্ছিক)</label>
                                </div>
                                <input type="url" name="social_twitter" x-model="tw" placeholder="https://x.com/morningitbd"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-mono font-medium text-slate-900 focus:border-pink-500 outline-none">
                                <p class="text-[10px] text-slate-400">প্রযোজ্য হলে এক্স (টুইটার) প্রোফাইল লিঙ্ক দিন। ফাঁকা রাখলে ফুটার থেকে লুকানো থাকবে।</p>
                            </div>
                        </div>
                    </div>

                    <!-- Group 5: Custom Social Media & Platform Logos (অতিরিক্ত কাস্টম সোশ্যাল মিডিয়া ও লোগো) -->
                    <div class="space-y-4 pt-2">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
                            <div>
                                <h4 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-lg bg-pink-100 text-pink-700 text-xs font-black">৫</span>
                                    <span>অতিরিক্ত কাস্টম সোশ্যাল মিডিয়া ও লোগো (Custom Social Media & Platform Logos)</span>
                                </h4>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    অফিসিয়াল ৭টি ছাড়াও যেকোনো সোশ্যাল মিডিয়া লিঙ্ক (TikTok, Discord, GitHub, Threads, Pinterest, ইত্যাদি) অথবা নিজস্ব লোগো ও ছবি আপলোড করে যোগ করুন। ফুটারের পাশে সুন্দরভাবে প্রদর্শিত হবে।
                                </p>
                            </div>
                            <button type="button" @click="addCustomSocial()"
                                    class="px-4 py-2 rounded-xl bg-pink-50 hover:bg-pink-100 text-pink-700 border border-pink-200 font-bold text-xs flex items-center gap-1.5 transition-all shadow-sm cursor-pointer shrink-0">
                                <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>+ নতুন লিঙ্ক / লোগো যোগ করুন</span>
                            </button>
                        </div>

                        <!-- Hidden input to post JSON data -->
                        <input type="hidden" name="custom_social_links" :value="JSON.stringify(customSocials)">

                        <!-- Empty state -->
                        <div x-show="customSocials.length === 0" class="p-8 rounded-2xl border-2 border-dashed border-slate-200 text-center bg-slate-50/50">
                            <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 mb-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                            </div>
                            <p class="text-xs font-bold text-slate-700">এখনও কোনো কাস্টম সোশ্যাল মিডিয়া বা লোগো যোগ করা হয়নি</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">TikTok, Discord, GitHub, Threads বা যেকোনো কাস্টম লোগো/ইমেজ যোগ করতে উপরের বোতামে ক্লিক করুন।</p>
                            <button type="button" @click="addCustomSocial()" class="mt-3 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-md transition-all cursor-pointer">
                                + প্রথম সোশ্যাল লিঙ্ক যোগ করুন
                            </button>
                        </div>

                        <!-- List of custom social items -->
                        <div class="space-y-4" x-show="customSocials.length > 0">
                            <template x-for="(item, index) in customSocials" :key="index">
                                <div class="p-5 rounded-2xl bg-white border-2 border-slate-200/90 shadow-sm space-y-4 hover:border-pink-300 transition-all">
                                    <!-- Item Card Header -->
                                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                                        <div class="flex items-center gap-2.5">
                                            <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs text-white font-black shrink-0 shadow-sm overflow-hidden"
                                                  :style="'background-color: ' + (item.bg_color || '#334155')">
                                                <template x-if="item.image_url">
                                                    <img :src="item.image_url" class="w-4 h-4 object-contain">
                                                </template>
                                                <template x-if="!item.image_url">
                                                    <span x-text="(item.name ? item.name.substring(0,2) : (item.preset || 'so').substring(0,2)).toUpperCase()"></span>
                                                </template>
                                            </span>
                                            <h5 class="font-heading font-extrabold text-xs text-slate-900" x-text="item.name || ('কাস্টম লিঙ্ক #' + (index + 1))"></h5>
                                        </div>
                                        <button type="button" @click="removeCustomSocial(index)"
                                                class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition-all flex items-center gap-1 cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>মুছে ফেলুন</span>
                                        </button>
                                    </div>

                                    <!-- Item Fields -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                        <!-- 1: Name -->
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                                প্ল্যাটফর্মের নাম (Name)
                                            </label>
                                            <input type="text" x-model="item.name" placeholder="যেমন: TikTok / Discord / GitHub"
                                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-900 focus:border-pink-500 outline-none">
                                        </div>

                                        <!-- 2: URL -->
                                        <div class="lg:col-span-2">
                                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                                লিঙ্ক ইউআরএল (Target URL)
                                            </label>
                                            <input type="url" x-model="item.url" placeholder="https://tiktok.com/@morningit"
                                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-mono font-medium text-slate-900 focus:border-pink-500 outline-none">
                                        </div>

                                        <!-- 3: Background Color -->
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                                আইকন ব্যাকগ্রাউন্ড কালার
                                            </label>
                                            <div class="flex items-center gap-2">
                                                <input type="color" x-model="item.bg_color"
                                                       class="w-10 h-10 p-0.5 rounded-xl border border-slate-200 cursor-pointer bg-white">
                                                <input type="text" x-model="item.bg_color" placeholder="#000000"
                                                       class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono font-medium text-slate-900 focus:border-pink-500 outline-none uppercase">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Logo / Icon Selection Section -->
                                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-3">
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                            <div>
                                                <span class="text-xs font-bold text-slate-800">লোগো / ছবি অথবা প্রিসেট আইকন নির্বাচন করুন</span>
                                                <p class="text-[10px] text-slate-400">আপনি যেকোনো নিজস্ব ছবি/লোগো ফাইল আপলোড করতে পারেন অথবা জনপ্রিয় প্রিসেট আইকন বেছে নিতে পারেন।</p>
                                            </div>
                                            <div class="flex items-center gap-1 bg-white p-1 rounded-lg border border-slate-200 shrink-0">
                                                <button type="button" @click="item.icon_type = 'image'"
                                                        :class="item.icon_type === 'image' || item.image_url ? 'bg-pink-600 text-white font-bold' : 'text-slate-600 hover:text-slate-900'"
                                                        class="px-2.5 py-1 rounded text-[11px] transition-all cursor-pointer">
                                                    🖼️ ছবি / লোগো (Custom Image)
                                                </button>
                                                <button type="button" @click="item.icon_type = 'preset'; item.image_url = ''"
                                                        :class="item.icon_type === 'preset' && !item.image_url ? 'bg-indigo-600 text-white font-bold' : 'text-slate-600 hover:text-slate-900'"
                                                        class="px-2.5 py-1 rounded text-[11px] transition-all cursor-pointer">
                                                    ⚡ প্রিসেট আইকন (Preset SVG)
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Mode A: Custom Image / Logo -->
                                        <div x-show="item.icon_type === 'image' || item.image_url" class="space-y-3 pt-1">
                                            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                                                <!-- Direct File Upload Button -->
                                                <label class="px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border-2 border-indigo-200 hover:border-indigo-400 text-indigo-700 font-bold text-xs flex items-center gap-2 cursor-pointer shadow-sm transition-all shrink-0">
                                                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                                    <span x-show="uploadingCustomIdx !== index">📁 কম্পিউটার থেকে লোগো আপলোড করুন</span>
                                                    <span x-show="uploadingCustomIdx === index" class="flex items-center gap-1.5 text-pink-600">
                                                        <svg class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                                        আপলোড হচ্ছে...
                                                    </span>
                                                    <input type="file" @change="uploadCustomIcon($event, index)" accept="image/*,.svg" class="hidden" :disabled="uploadingCustomIdx === index">
                                                </label>

                                                <!-- Image URL text box -->
                                                <div class="flex-1 w-full flex items-center gap-2">
                                                    <input type="text" x-model="item.image_url" placeholder="অথবা লোগোর ইমেজ URL পেস্ট করুন (e.g. https://.../logo.png)"
                                                           class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-mono text-slate-800 focus:border-pink-500 outline-none">
                                                    <button type="button" x-show="item.image_url" @click="item.image_url = ''" title="ইমেজ মুছে ফেলুন"
                                                            class="p-2 rounded-lg bg-slate-200 hover:bg-rose-100 hover:text-rose-600 text-slate-600 text-xs transition-colors cursor-pointer">
                                                        ✕
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Image Preview Badge -->
                                            <div x-show="item.image_url" class="flex items-center gap-3 p-2.5 rounded-xl bg-white border border-slate-200 w-fit">
                                                <span class="text-[11px] font-bold text-slate-500">লোগো প্রিভিউ:</span>
                                                <div class="w-8 h-8 rounded-full flex items-center justify-center p-1 shadow-sm overflow-hidden"
                                                     :style="'background-color: ' + (item.bg_color || '#334155')">
                                                    <img :src="item.image_url" alt="Logo preview" class="w-5 h-5 object-contain">
                                                </div>
                                                <span class="text-[11px] text-emerald-600 font-bold flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                    সক্রিয় লোগো
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Mode B: Preset Vector Icons -->
                                        <div x-show="!(item.icon_type === 'image' || item.image_url)" class="space-y-2 pt-1">
                                            <label class="block text-[11px] font-bold text-slate-600">রেডিমেড আইকন নির্বাচন করুন (Preset Platform Icons):</label>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <label class="px-3 py-1.5 rounded-lg border text-xs font-bold cursor-pointer transition-all flex items-center gap-1.5"
                                                       :class="item.preset === 'tiktok' ? 'bg-black text-white border-black shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300'">
                                                    <input type="radio" value="tiktok" x-model="item.preset" @change="item.bg_color = item.bg_color || '#000000'" class="hidden">
                                                    <span>TikTok</span>
                                                </label>
                                                <label class="px-3 py-1.5 rounded-lg border text-xs font-bold cursor-pointer transition-all flex items-center gap-1.5"
                                                       :class="item.preset === 'discord' ? 'bg-[#5865F2] text-white border-[#5865F2] shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300'">
                                                    <input type="radio" value="discord" x-model="item.preset" @change="item.bg_color = item.bg_color || '#5865F2'" class="hidden">
                                                    <span>Discord</span>
                                                </label>
                                                <label class="px-3 py-1.5 rounded-lg border text-xs font-bold cursor-pointer transition-all flex items-center gap-1.5"
                                                       :class="item.preset === 'github' ? 'bg-[#24292e] text-white border-[#24292e] shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300'">
                                                    <input type="radio" value="github" x-model="item.preset" @change="item.bg_color = item.bg_color || '#24292e'" class="hidden">
                                                    <span>GitHub</span>
                                                </label>
                                                <label class="px-3 py-1.5 rounded-lg border text-xs font-bold cursor-pointer transition-all flex items-center gap-1.5"
                                                       :class="item.preset === 'threads' ? 'bg-black text-white border-black shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300'">
                                                    <input type="radio" value="threads" x-model="item.preset" @change="item.bg_color = item.bg_color || '#000000'" class="hidden">
                                                    <span>Threads</span>
                                                </label>
                                                <label class="px-3 py-1.5 rounded-lg border text-xs font-bold cursor-pointer transition-all flex items-center gap-1.5"
                                                       :class="item.preset === 'pinterest' ? 'bg-[#E60023] text-white border-[#E60023] shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300'">
                                                    <input type="radio" value="pinterest" x-model="item.preset" @change="item.bg_color = item.bg_color || '#E60023'" class="hidden">
                                                    <span>Pinterest</span>
                                                </label>
                                                <label class="px-3 py-1.5 rounded-lg border text-xs font-bold cursor-pointer transition-all flex items-center gap-1.5"
                                                       :class="item.preset === 'reddit' ? 'bg-[#FF4500] text-white border-[#FF4500] shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300'">
                                                    <input type="radio" value="reddit" x-model="item.preset" @change="item.bg_color = item.bg_color || '#FF4500'" class="hidden">
                                                    <span>Reddit</span>
                                                </label>
                                                <label class="px-3 py-1.5 rounded-lg border text-xs font-bold cursor-pointer transition-all flex items-center gap-1.5"
                                                       :class="item.preset === 'globe' ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300'">
                                                    <input type="radio" value="globe" x-model="item.preset" @change="item.bg_color = item.bg_color || '#4F46E5'" class="hidden">
                                                    <span>🌐 Website / Globe</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Action Submit Bar -->
                    <div class="pt-5 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-2 text-xs text-slate-500">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>সংরক্ষণ করার সাথে সাথেই পরিবর্তনগুলো সম্পূর্ণ ওয়েবসাইটে লাইভ কার্যকর হবে।</span>
                        </div>

                        <button type="submit"
                                class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-black text-sm shadow-xl shadow-indigo-500/25 transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2.5 cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>ফুটার সেটিংস সংরক্ষণ করুন (Save Footer Settings)</span>
                        </button>
                    </div>

                </form>

            </div>

        </div>

        <!-- ================= Tab 6: Tracking & Analytics (Live Connection Test & Suite) ================= -->
        <div x-show="activeTab === 'tracking'" class="space-y-8" style="display: none;">
            
            <!-- Header Guidance Card -->
            <div class="p-6 sm:p-7 rounded-3xl bg-gradient-to-br from-amber-500/10 via-purple-500/5 to-indigo-500/10 border-2 border-amber-300/80 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-5">
                <div class="flex items-start gap-4">
                    <div class="w-13 h-13 rounded-2xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-amber-500/25 p-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-black uppercase tracking-wider mb-1">
                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                            <span>Live Connection & Real Event Firing Suite</span>
                        </div>
                        <h3 class="font-heading font-black text-xl text-slate-950">
                            ট্র্যাকিং ও অ্যানালিটিক্স লাইভ ভেরিফায়ার (Live Tracking Verification)
                        </h3>
                        <p class="text-xs text-slate-600 mt-1 max-w-2xl leading-relaxed">
                            এখানে আপনার গুগল অ্যানালিটিক্স (GA4) ও ফেসবুক (Meta) পিক্সেল আইডি দিন এবং <strong>"⚡ টেস্ট কানেকশন ও লাইভ ইভেন্ট"</strong> বাটনে ক্লিক করে সরাসরি গুগল ও মেটা সার্ভারে লাইভ টেস্ট ইভেন্ট পাঠিয়ে নিশ্চিত হোন যে ট্র্যাকিং সফলভাবে কানেক্ট হয়েছে।
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('admin.analytics.index') }}" 
                       class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-black text-white text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm">
                        <span>ফুলস্ক্রিন অ্যানালিটিক্স হাব ↗</span>
                    </a>
                </div>
            </div>

            <!-- Configuration & Test Form -->
            <form method="POST" action="{{ route('admin.analytics.update') }}" class="space-y-7">
                @csrf
                <input type="hidden" name="redirect_to" value="{{ route('admin.content.index', ['tab' => 'tracking']) }}">

                <!-- 1. Google Analytics 4 (GA4) Card -->
                <div class="p-6 sm:p-7 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-5 hover:border-amber-400 transition-colors">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center font-black text-base shadow-sm">
                                GA4
                            </div>
                            <div>
                                <h4 class="font-heading font-black text-base text-slate-900">
                                    ১. গুগল অ্যানালিটিক্স ৪ (Google Analytics 4 / GA4)
                                </h4>
                                <p class="text-[11px] text-slate-500">
                                    ভিজিটর ট্রাফিক, লাইভ ইউজার, পেইজ ভিউ ও কনভার্সন ট্র্যাকিংয়ের মেজারমেন্ট আইডি।
                                </p>
                            </div>
                        </div>

                        <!-- Toggle -->
                        <div class="flex items-center gap-2.5">
                            <input type="hidden" name="google_analytics_enabled" :value="gaEnabled ? '1' : '0'" value="{{ ($settings['google_analytics_enabled'] ?? '0') === '1' ? '1' : '0' }}">
                            <button type="button" @click="gaEnabled = !gaEnabled"
                                    class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                                    :class="gaEnabled ? 'bg-amber-500' : 'bg-slate-200'" role="switch" :aria-checked="gaEnabled">
                                <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-sm ring-0 transition duration-200 ease-in-out"
                                      :class="gaEnabled ? 'translate-x-5' : 'translate-x-0'"></span>
                            </button>
                            <span class="ml-1 text-xs font-bold" :class="gaEnabled ? 'text-amber-700 font-extrabold' : 'text-slate-400'" 
                                  x-text="gaEnabled ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Disabled)'">
                                {{ ($settings['google_analytics_enabled'] ?? '0') === '1' ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Disabled)' }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
                        <!-- Input & Live Test Trigger -->
                        <div class="lg:col-span-2 space-y-3">
                            <label class="block text-xs font-bold text-slate-700">
                                মেজারমেন্ট আইডি (Measurement ID)
                            </label>
                            <div class="space-y-3">
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <span class="text-xs font-black font-mono px-2 py-0.5 rounded bg-amber-100 text-amber-800">ID</span>
                                    </div>
                                    <input type="text" name="google_analytics_id" x-model="gaId" 
                                           value="{{ $settings['google_analytics_id'] ?? '' }}"
                                           placeholder="G-XXXXXXXXXX"
                                           class="w-full pl-14 pr-4 py-3.5 rounded-2xl border-2 border-slate-200 bg-slate-50/50 font-mono font-bold text-sm text-slate-900 focus:bg-white focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 outline-none uppercase tracking-wider transition-all">
                                </div>

                                <!-- Dedicated Unsquishable Action Row -->
                                <div class="flex flex-wrap items-center gap-3 pt-1">
                                    <button type="button" @click="testConnection('google_analytics', gaId)" :disabled="testingService === 'google_analytics'"
                                            class="px-5 py-3 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 active:scale-[0.98] text-white font-black text-xs flex items-center gap-2 shadow-md shadow-amber-500/20 transition-all cursor-pointer whitespace-nowrap">
                                        <template x-if="testingService !== 'google_analytics'">
                                            <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        </template>
                                        <template x-if="testingService === 'google_analytics'">
                                            <svg class="animate-spin w-4 h-4 text-white shrink-0" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        </template>
                                        <span x-text="testingService === 'google_analytics' ? 'গুগল সার্ভারে টেস্ট হচ্ছে...' : '⚡ কানেকশন ও লাইভ ইভেন্ট টেস্ট করুন'"></span>
                                    </button>

                                    <button type="button" @click="triggerBrowserSignal('ga')"
                                            class="px-4 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs flex items-center gap-1.5 transition-all cursor-pointer whitespace-nowrap">
                                        <span>🌐 ব্রাউজার থেকে টেস্ট</span>
                                    </button>

                                    <a href="https://analytics.google.com" target="_blank" rel="noopener noreferrer"
                                       class="px-4 py-3 rounded-xl text-amber-700 hover:text-amber-900 hover:bg-amber-50 font-bold text-xs flex items-center gap-1 transition-all sm:ml-auto whitespace-nowrap">
                                        <span>Google Analytics ড্যাশবোর্ড ↗</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Interactive Live Test Response Box -->
                            <template x-if="testResults.google_analytics">
                                <div class="p-4 rounded-2xl border transition-all space-y-2.5"
                                     :class="testResults.google_analytics.success ? 'bg-emerald-50/90 border-emerald-300 text-emerald-950' : 'bg-rose-50/90 border-rose-300 text-rose-950'">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-2 font-black text-xs">
                                            <span class="w-5 h-5 rounded-full flex items-center justify-center text-white text-[10px]"
                                                  :class="testResults.google_analytics.success ? 'bg-emerald-600' : 'bg-rose-600'"
                                                  x-text="testResults.google_analytics.success ? '✓' : '✕'"></span>
                                            <span x-text="testResults.google_analytics.success ? 'গুগল সার্ভার রেসপন্স: কানেকশন ভেরিফাইড' : 'টেস্ট ব্যর্থ হয়েছে'"></span>
                                        </div>
                                        <template x-if="testResults.google_analytics.http_code">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-white/80 border border-emerald-300 text-emerald-800"
                                                  x-text="'HTTP ' + testResults.google_analytics.http_code"></span>
                                        </template>
                                    </div>
                                    <p class="text-xs leading-relaxed" x-text="testResults.google_analytics.message"></p>
                                    
                                    <!-- Interactive Action Links -->
                                    <div class="pt-2 border-t border-emerald-200/60 flex flex-wrap items-center gap-2">
                                        <template x-if="testResults.google_analytics.deep_link">
                                            <a :href="testResults.google_analytics.deep_link" target="_blank"
                                               class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold inline-flex items-center gap-1 shadow-sm">
                                                <span x-text="testResults.google_analytics.deep_link_text || 'Google Analytics Realtime খুলুন ↗'"></span>
                                            </a>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Guide Column -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2 text-xs">
                            <p class="font-bold text-slate-800 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>গুগল অ্যানালিটিক্স টেস্ট নির্দেশিকা:</span>
                            </p>
                            <p class="text-slate-600 leading-relaxed text-[11px]">
                                টেস্ট বাটনে ক্লিক করলে সরাসরি গুগলের <strong>Measurement Protocol Collect</strong> এন্ডপয়েন্টে <em>admin_connection_test</em> ইভেন্ট পাঠানো হয়। আপনার GA4 এর <strong>Reports ➔ Realtime</strong> ট্যাবে তাৎক্ষণিক ইউজার কাউন্ট বৃদ্ধি দেখতে পাবেন।
                            </p>
                            <a href="https://analytics.google.com" target="_blank"
                               class="text-amber-700 hover:text-amber-900 font-bold inline-flex items-center gap-1 text-[11px] hover:underline">
                                <span>Analytics ড্যাশবোর্ড দেখুন ↗</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 2. Facebook (Meta) Pixel Card -->
                <div class="p-6 sm:p-7 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-5 hover:border-blue-400 transition-colors">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#1877F2] text-white flex items-center justify-center font-black text-base shadow-sm">
                                FB
                            </div>
                            <div>
                                <h4 class="font-heading font-black text-base text-slate-900">
                                    ২. ফেসবুক (মেটা) পিক্সেল (Facebook Meta Pixel)
                                </h4>
                                <p class="text-[11px] text-slate-500">
                                    ফেসবুক অ্যাডস রিটার্গেটিং, পেজভিউ ও লিড কনভার্সন ট্র্যাকিং আইডি।
                                </p>
                            </div>
                        </div>

                        <!-- Toggle -->
                        <div class="flex items-center gap-2.5">
                            <input type="hidden" name="facebook_pixel_enabled" :value="pixelEnabled ? '1' : '0'" value="{{ ($settings['facebook_pixel_enabled'] ?? '0') === '1' ? '1' : '0' }}">
                            <button type="button" @click="pixelEnabled = !pixelEnabled"
                                    class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                                    :class="pixelEnabled ? 'bg-[#1877F2]' : 'bg-slate-200'" role="switch" :aria-checked="pixelEnabled">
                                <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-sm ring-0 transition duration-200 ease-in-out"
                                      :class="pixelEnabled ? 'translate-x-5' : 'translate-x-0'"></span>
                            </button>
                            <span class="ml-1 text-xs font-bold" :class="pixelEnabled ? 'text-blue-700 font-extrabold' : 'text-slate-400'" 
                                  x-text="pixelEnabled ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Disabled)'">
                                {{ ($settings['facebook_pixel_enabled'] ?? '0') === '1' ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Disabled)' }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
                        <!-- Input & Live Test Trigger -->
                        <div class="lg:col-span-2 space-y-3">
                            <label class="block text-xs font-bold text-slate-700">
                                মেটা পিক্সেল আইডি (Pixel ID)
                            </label>
                            <div class="space-y-3">
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <span class="text-xs font-black font-mono px-2 py-0.5 rounded bg-blue-100 text-blue-800">PIXEL</span>
                                    </div>
                                    <input type="text" name="facebook_pixel_id" x-model="pixelId" 
                                           value="{{ $settings['facebook_pixel_id'] ?? '' }}"
                                           placeholder="যেমন: 123456789012345"
                                           class="w-full pl-18 pr-4 py-3.5 rounded-2xl border-2 border-slate-200 bg-slate-50/50 font-mono font-bold text-sm text-slate-900 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none tracking-wider transition-all">
                                </div>

                                <!-- Dedicated Unsquishable Action Row -->
                                <div class="flex flex-wrap items-center gap-3 pt-1">
                                    <button type="button" @click="testConnection('facebook_pixel', pixelId)" :disabled="testingService === 'facebook_pixel'"
                                            class="px-5 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 active:scale-[0.98] text-white font-black text-xs flex items-center gap-2 shadow-md shadow-blue-500/20 transition-all cursor-pointer whitespace-nowrap">
                                        <template x-if="testingService !== 'facebook_pixel'">
                                            <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        </template>
                                        <template x-if="testingService === 'facebook_pixel'">
                                            <svg class="animate-spin w-4 h-4 text-white shrink-0" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        </template>
                                        <span x-text="testingService === 'facebook_pixel' ? 'মেটা সার্ভারে টেস্ট হচ্ছে...' : '⚡ টেস্ট পিক্সেল ও লাইভ সিগন্যাল'"></span>
                                    </button>

                                    <button type="button" @click="triggerBrowserSignal('pixel')"
                                            class="px-4 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs flex items-center gap-1.5 transition-all cursor-pointer whitespace-nowrap">
                                        <span>🌐 ব্রাউজার থেকে fbq টেস্ট</span>
                                    </button>

                                    <a href="https://business.facebook.com/events_manager2" target="_blank" rel="noopener noreferrer"
                                       class="px-4 py-3 rounded-xl text-blue-700 hover:text-blue-900 hover:bg-blue-50 font-bold text-xs flex items-center gap-1 transition-all sm:ml-auto whitespace-nowrap">
                                        <span>Events Manager ↗</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Interactive Live Test Response Box -->
                            <template x-if="testResults.facebook_pixel">
                                <div class="p-4 rounded-2xl border transition-all space-y-2.5"
                                     :class="testResults.facebook_pixel.success ? 'bg-emerald-50/90 border-emerald-300 text-emerald-950' : 'bg-rose-50/90 border-rose-300 text-rose-950'">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-2 font-black text-xs">
                                            <span class="w-5 h-5 rounded-full flex items-center justify-center text-white text-[10px]"
                                                  :class="testResults.facebook_pixel.success ? 'bg-emerald-600' : 'bg-rose-600'"
                                                  x-text="testResults.facebook_pixel.success ? '✓' : '✕'"></span>
                                            <span x-text="testResults.facebook_pixel.success ? 'মেটা পিক্সেল সার্ভার রেসপন্স: কানেকশন ভেরিফাইড' : 'টেস্ট ব্যর্থ হয়েছে'"></span>
                                        </div>
                                        <template x-if="testResults.facebook_pixel.http_code">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-white/80 border border-emerald-300 text-emerald-800"
                                                  x-text="'HTTP ' + testResults.facebook_pixel.http_code"></span>
                                        </template>
                                    </div>
                                    <p class="text-xs leading-relaxed" x-text="testResults.facebook_pixel.message"></p>
                                    
                                    <!-- Interactive Action Links -->
                                    <div class="pt-2 border-t border-emerald-200/60 flex flex-wrap items-center gap-2">
                                        <template x-if="testResults.facebook_pixel.deep_link">
                                            <a :href="testResults.facebook_pixel.deep_link" target="_blank"
                                               class="px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-bold inline-flex items-center gap-1 shadow-sm">
                                                <span x-text="testResults.facebook_pixel.deep_link_text || 'Meta Events Manager Test Events খুলুন ↗'"></span>
                                            </a>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Guide Column -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2 text-xs">
                            <p class="font-bold text-slate-800 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>মেটা পিক্সেল টেস্ট নির্দেশিকা:</span>
                            </p>
                            <p class="text-slate-600 leading-relaxed text-[11px]">
                                টেস্ট বাটনে ক্লিক করলে সরাসরি ফেসবুকের <strong>tr/ gateway</strong>-তে <em>TestConnection</em> ইভেন্ট পাঠানো হয়। আপনার <strong>Meta Events Manager ➔ Test Events</strong> ট্যাবে লাইভ সিগন্যাল রিসিভ দেখতে পারবেন।
                            </p>
                            <a href="https://business.facebook.com/events_manager2" target="_blank"
                               class="text-blue-700 hover:text-blue-900 font-bold inline-flex items-center gap-1 text-[11px] hover:underline">
                                <span>Events Manager খুলুন ↗</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 3. Google Tag Manager (GTM) Card -->
                <div class="p-6 sm:p-7 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-5 hover:border-indigo-300 transition-colors">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-black text-base shadow-sm">
                                GTM
                            </div>
                            <div>
                                <h4 class="font-heading font-black text-base text-slate-900">
                                    ৩. গুগল ট্যাগ ম্যানেজার (Google Tag Manager / GTM)
                                </h4>
                                <p class="text-[11px] text-slate-500">
                                    ওয়েবসাইটে কোড পরিবর্তন ছাড়াই যেকোনো থার্ড পার্টি ট্যাগ বা স্ক্রিপ্ট ম্যানেজ করার কন্টেইনার।
                                </p>
                            </div>
                        </div>

                        <!-- Toggle -->
                        <div class="flex items-center gap-2.5">
                            <input type="hidden" name="google_tag_manager_enabled" :value="gtmEnabled ? '1' : '0'" value="{{ ($settings['google_tag_manager_enabled'] ?? '0') === '1' ? '1' : '0' }}">
                            <button type="button" @click="gtmEnabled = !gtmEnabled"
                                    class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                                    :class="gtmEnabled ? 'bg-indigo-600' : 'bg-slate-200'" role="switch" :aria-checked="gtmEnabled">
                                <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-sm ring-0 transition duration-200 ease-in-out"
                                      :class="gtmEnabled ? 'translate-x-5' : 'translate-x-0'"></span>
                            </button>
                            <span class="ml-1 text-xs font-bold" :class="gtmEnabled ? 'text-indigo-700 font-extrabold' : 'text-slate-400'" 
                                  x-text="gtmEnabled ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Disabled)'">
                                {{ ($settings['google_tag_manager_enabled'] ?? '0') === '1' ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Disabled)' }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
                        <div class="lg:col-span-2 space-y-3">
                            <label class="block text-xs font-bold text-slate-700">
                                কন্টেইনার আইডি (Container ID)
                            </label>
                            <div class="space-y-3">
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <span class="text-xs font-black font-mono px-2 py-0.5 rounded bg-blue-100 text-blue-800">GTM</span>
                                    </div>
                                    <input type="text" name="google_tag_manager_id" x-model="gtmId" 
                                           value="{{ $settings['google_tag_manager_id'] ?? '' }}"
                                           placeholder="GTM-XXXXXXX"
                                           class="w-full pl-16 pr-4 py-3.5 rounded-2xl border-2 border-slate-200 bg-slate-50/50 font-mono font-bold text-sm text-slate-900 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none uppercase tracking-wider transition-all">
                                </div>

                                <!-- Dedicated Unsquishable Action Row -->
                                <div class="flex flex-wrap items-center gap-3 pt-1">
                                    <button type="button" @click="testConnection('google_tag_manager', gtmId)" :disabled="testingService === 'google_tag_manager'"
                                            class="px-5 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 active:scale-[0.98] text-white font-black text-xs flex items-center gap-2 shadow-md shadow-blue-500/20 transition-all cursor-pointer whitespace-nowrap">
                                        <template x-if="testingService !== 'google_tag_manager'">
                                            <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        </template>
                                        <template x-if="testingService === 'google_tag_manager'">
                                            <svg class="animate-spin w-4 h-4 text-white shrink-0" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        </template>
                                        <span x-text="testingService === 'google_tag_manager' ? 'সিডিএন চেক হচ্ছে...' : '⚡ কন্টেইনার সিডিএন টেস্ট করুন'"></span>
                                    </button>

                                    <a href="https://tagmanager.google.com" target="_blank" rel="noopener noreferrer"
                                       class="px-4 py-3 rounded-xl text-indigo-700 hover:text-indigo-900 hover:bg-indigo-50 font-bold text-xs flex items-center gap-1 transition-all sm:ml-auto whitespace-nowrap">
                                        <span>GTM ড্যাশবোর্ড ↗</span>
                                    </a>
                                </div>
                            </div>

                            <template x-if="testResults.google_tag_manager">
                                <div class="p-4 rounded-2xl border transition-all space-y-2"
                                     :class="testResults.google_tag_manager.success ? 'bg-emerald-50/90 border-emerald-300 text-emerald-950' : 'bg-rose-50/90 border-rose-300 text-rose-950'">
                                    <div class="flex items-center gap-2 font-black text-xs">
                                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-white text-[10px]"
                                              :class="testResults.google_tag_manager.success ? 'bg-emerald-600' : 'bg-rose-600'"
                                              x-text="testResults.google_tag_manager.success ? '✓' : '✕'"></span>
                                        <span x-text="testResults.google_tag_manager.message"></span>
                                    </div>
                                    <template x-if="testResults.google_tag_manager.deep_link">
                                        <a :href="testResults.google_tag_manager.deep_link" target="_blank"
                                           class="px-3 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-[11px] font-bold inline-flex items-center gap-1 shadow-sm mt-1">
                                            <span>GTM Workspace ওপেন করুন ↗</span>
                                        </a>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2 text-xs">
                            <p class="font-bold text-slate-800">GTM নির্দেশনা:</p>
                            <p class="text-slate-600 leading-relaxed text-[11px]">
                                গুগল ট্যাগ ম্যানেজার কন্টেইনারে সরাসরি লাইভ JS ফাইল গুগলের CDN-এ হোস্ট করা থাকে। টেস্ট বাটনে ক্লিক করলে তা সরাসরি যাচাই করা হয়।
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 4. Google Search Console Card -->
                <div class="p-6 sm:p-7 rounded-3xl bg-white border-2 border-slate-200/90 shadow-sm space-y-5 hover:border-emerald-300 transition-colors">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-black text-base shadow-sm">
                                GSC
                            </div>
                            <div>
                                <h4 class="font-heading font-black text-base text-slate-900">
                                    ৪. গুগল সার্চ কনসোল ও সাইটম্যাপ ভেরিফিকেশন (Google Search Console)
                                </h4>
                                <p class="text-[11px] text-slate-500">
                                    গুগল সার্চে ওয়েবসাইট ইনডেক্স ও ওনারশিপ নিশ্চিত করার এইচটিএমএল ভেরিফিকেশন কোড।
                                </p>
                            </div>
                        </div>

                        <!-- Toggle -->
                        <div class="flex items-center gap-2.5">
                            <input type="hidden" name="google_search_console_enabled" :value="gscEnabled ? '1' : '0'" value="{{ ($settings['google_search_console_enabled'] ?? '0') === '1' ? '1' : '0' }}">
                            <button type="button" @click="gscEnabled = !gscEnabled"
                                    class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                                    :class="gscEnabled ? 'bg-emerald-600' : 'bg-slate-200'" role="switch" :aria-checked="gscEnabled">
                                <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-sm ring-0 transition duration-200 ease-in-out"
                                      :class="gscEnabled ? 'translate-x-5' : 'translate-x-0'"></span>
                            </button>
                            <span class="ml-1 text-xs font-bold" :class="gscEnabled ? 'text-emerald-700 font-extrabold' : 'text-slate-400'" 
                                  x-text="gscEnabled ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Disabled)'">
                                {{ ($settings['google_search_console_enabled'] ?? '0') === '1' ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Disabled)' }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
                        <div class="lg:col-span-2 space-y-3">
                            <label class="block text-xs font-bold text-slate-700">
                                ভেরিফিকেশন টোকেন বা মেটা ট্যাগ
                            </label>
                            <div class="space-y-3">
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <span class="text-xs font-black font-mono px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">META</span>
                                    </div>
                                    <input type="text" name="google_search_console_token" x-model="gscToken" 
                                           value="{{ $settings['google_search_console_token'] ?? '' }}"
                                           placeholder="google-site-verification কোড বা সম্পূর্ণ meta ট্যাগ"
                                           class="w-full pl-18 pr-4 py-3.5 rounded-2xl border-2 border-slate-200 bg-slate-50/50 font-mono text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition-all">
                                </div>

                                <!-- Dedicated Unsquishable Action Row -->
                                <div class="flex flex-wrap items-center gap-3 pt-1">
                                    <button type="button" @click="testConnection('google_search_console', gscToken)" :disabled="testingService === 'google_search_console'"
                                            class="px-5 py-3 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 active:scale-[0.98] text-white font-black text-xs flex items-center gap-2 shadow-md shadow-emerald-500/20 transition-all cursor-pointer whitespace-nowrap">
                                        <template x-if="testingService !== 'google_search_console'">
                                            <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        </template>
                                        <template x-if="testingService === 'google_search_console'">
                                            <svg class="animate-spin w-4 h-4 text-white shrink-0" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        </template>
                                        <span x-text="testingService === 'google_search_console' ? 'হেডার চেক হচ্ছে...' : '⚡ মেটা ট্যাগ ভেরিফিকেশন টেস্ট'"></span>
                                    </button>

                                    <a href="https://search.google.com/search-console" target="_blank" rel="noopener noreferrer"
                                       class="px-4 py-3 rounded-xl text-emerald-700 hover:text-emerald-900 hover:bg-emerald-50 font-bold text-xs flex items-center gap-1 transition-all sm:ml-auto whitespace-nowrap">
                                        <span>Search Console প্রোপার্টি ↗</span>
                                    </a>
                                </div>
                            </div>

                            <template x-if="testResults.google_search_console">
                                <div class="p-4 rounded-2xl border transition-all space-y-2"
                                     :class="testResults.google_search_console.success ? 'bg-emerald-50/90 border-emerald-300 text-emerald-950' : 'bg-rose-50/90 border-rose-300 text-rose-950'">
                                    <div class="flex items-center gap-2 font-black text-xs">
                                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-white text-[10px]"
                                              :class="testResults.google_search_console.success ? 'bg-emerald-600' : 'bg-rose-600'"
                                              x-text="testResults.google_search_console.success ? '✓' : '✕'"></span>
                                        <span x-text="testResults.google_search_console.message"></span>
                                    </div>
                                    <template x-if="testResults.google_search_console.deep_link">
                                        <a :href="testResults.google_search_console.deep_link" target="_blank"
                                           class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold inline-flex items-center gap-1 shadow-sm mt-1">
                                            <span>Search Console প্রোপার্টি দেখুন ↗</span>
                                        </a>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2 text-xs">
                            <p class="font-bold text-slate-800">HTML টোকেন বা ফাইল:</p>
                            <p class="text-slate-600 leading-relaxed text-[11px]">
                                আপনি মেটা ট্যাগ বা সার্চ কনসোলের <code>googleXXXX.html</code> ফাইলের নাম দিলেও সিস্টেম স্বয়ংক্রিয়ভাবে হ্যান্ডেল করবে।
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 5. Advanced Tracking Settings -->
                <div class="p-5 rounded-3xl bg-slate-50 border-2 border-slate-200/90 space-y-3">
                    <label class="flex items-start gap-3.5 cursor-pointer">
                        <input type="hidden" name="tracking_exclude_admin" :value="trackingExcludeAdmin ? '1' : '0'" value="{{ ($settings['tracking_exclude_admin'] ?? '1') === '1' ? '1' : '0' }}">
                        <input type="checkbox" :checked="trackingExcludeAdmin" @change="trackingExcludeAdmin = $event.target.checked"
                               class="mt-1 w-4 h-4 text-pink-600 rounded border-slate-300 focus:ring-pink-500">
                        <div>
                            <span class="font-bold text-xs text-slate-900">লগইন থাকা অ্যাডমিন ট্রাফিক ট্র্যাকিং থেকে বাদ দিন (Exclude Admin & Staff Traffic)</span>
                            <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                এটি সক্রিয় থাকলে অ্যাডমিন লগইন অবস্থায় নিজের ভিজিটে কোনো ফেসবুক পিক্সেল বা গুগল অ্যানালিটিক্স ইভেন্ট কাউন্ট হবে না, ফলে আপনার মার্কেটিং ডাটা শতভাগ নির্ভুল থাকবে।
                            </p>
                        </div>
                    </label>
                </div>

                <!-- 6. Live Diagnostic Log Console -->
                <div class="p-5 rounded-3xl bg-slate-950 text-slate-100 space-y-3 shadow-lg font-mono text-xs">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span>
                            <span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span>
                            <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span>
                            <span class="ml-2 font-bold text-slate-300">Live Diagnostic & Test Console</span>
                        </div>
                        <button type="button" @click="testLogs = []" 
                                class="text-[10px] text-slate-400 hover:text-white px-2 py-1 rounded bg-slate-800 hover:bg-slate-700">
                            লগ ক্লিয়ার করুন
                        </button>
                    </div>

                    <div class="space-y-1.5 max-h-48 overflow-y-auto pr-2 text-[11px]">
                        <template x-if="testLogs.length === 0">
                            <div class="text-slate-500 italic py-2">
                                কোনো টেস্ট ইভেন্ট এখনো চালানো হয়নি। উপরে "⚡ টেস্ট কানেকশন" বাটনে ক্লিক করে লাইভ রেসপন্স দেখুন।
                            </div>
                        </template>
                        <template x-for="(log, idx) in testLogs" :key="idx">
                            <div class="leading-relaxed font-mono" 
                                 :class="log.includes('✅') ? 'text-emerald-400' : (log.includes('❌') ? 'text-rose-400' : 'text-slate-300')" 
                                 x-text="log"></div>
                        </template>
                    </div>
                </div>

                <!-- Submit Action Bar -->
                <div class="pt-5 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>সেভ করার সাথে সাথেই নতুন ট্র্যাকিং কোড সম্পূর্ণ ওয়েবসাইটে লাইভ চালু হয়ে যাবে।</span>
                    </div>

                    <button type="submit"
                            class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-gradient-to-r from-amber-600 to-pink-600 hover:from-amber-700 hover:to-pink-700 text-white font-black text-sm shadow-xl shadow-amber-500/25 transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2.5 cursor-pointer">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        <span>ট্র্যাকিং ও অ্যানালিটিক্স সেটিংস সংরক্ষণ করুন (Save Tracking Settings)</span>
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

<script>
window.morningUploadCmsMedia = async function (file, setLoading, onUrl) {
    if (!file) return;
    setLoading(true);
    const formData = new FormData();
    formData.append('file', file);
    try {
        const res = await fetch('{{ route('admin.content.upload-media') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        });
        let data = {};
        try { data = await res.json(); } catch (e) {}
        if (res.ok && data.success && data.url) {
            onUrl(data.url);
        } else {
            alert(data.message || 'মিডিয়া আপলোড ব্যর্থ হয়েছে। অনুগ্রহ করে ফাইলের ফরম্যাট ও সাইজ (সর্বোচ্চ ৫০MB) যাচাই করুন।');
        }
    } catch (e) {
        console.error(e);
        alert('নেটওয়ার্ক ত্রুটি হয়েছে, অনুগ্রহ করে আবার চেষ্টা করুন।');
    } finally {
        setLoading(false);
    }
};

function adminContentManager() {
    return {
        activeTab: '{{ $tab ?? 'home' }}',
        toggling: {},
        async toggle(key) {
            this.toggling[key] = true;
            try {
                const res = await fetch('{{ route('admin.content.toggle-section') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ section_key: key })
                });
                const data = await res.json();
                if (data.success) {
                    this.states[key] = data.status === '1';
                }
            } catch (e) {
                console.error('Toggle failed', e);
            } finally {
                this.toggling[key] = false;
            }
        },
        states: {
            section_hero_enabled: {{ ($settings['section_hero_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            section_lab_enabled: {{ ($settings['section_lab_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            section_categories_enabled: {{ ($settings['section_categories_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            section_feedback_enabled: {{ ($settings['section_feedback_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            section_popular_courses_enabled: {{ ($settings['section_popular_courses_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            section_seminars_enabled: {{ ($settings['section_seminars_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            section_success_enabled: {{ ($settings['section_success_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            section_admission_banner_enabled: {{ ($settings['section_admission_banner_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            section_blog_enabled: {{ ($settings['section_blog_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            section_partners_enabled: {{ ($settings['section_partners_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            section_training_partners_enabled: {{ ($settings['section_training_partners_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            section_scholarship_enabled: {{ ($settings['section_scholarship_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            section_newsletter_enabled: {{ ($settings['section_newsletter_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            
            services_hero_enabled: {{ ($settings['services_hero_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            services_grid_enabled: {{ ($settings['services_grid_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            services_why_enabled: {{ ($settings['services_why_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            services_consultation_enabled: {{ ($settings['services_consultation_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            services_newsletter_enabled: {{ ($settings['services_newsletter_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},

            about_hero_enabled: {{ ($settings['about_hero_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            about_mission_vision_enabled: {{ ($settings['about_mission_vision_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            about_campus_enabled: {{ ($settings['about_campus_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            about_pillars_enabled: {{ ($settings['about_pillars_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            about_director_enabled: {{ ($settings['about_director_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            about_newsletter_enabled: {{ ($settings['about_newsletter_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
            footer_courses_enabled: {{ ($settings['footer_courses_enabled'] ?? '0') !== '0' ? 'true' : 'false' }}
        },

        /* Tracking & Analytics State */
        gaId: {!! json_encode($settings['google_analytics_id'] ?? '') !!},
        gaEnabled: {{ ($settings['google_analytics_enabled'] ?? '0') === '1' ? 'true' : 'false' }},
        pixelId: {!! json_encode($settings['facebook_pixel_id'] ?? '') !!},
        pixelEnabled: {{ ($settings['facebook_pixel_enabled'] ?? '0') === '1' ? 'true' : 'false' }},
        gtmId: {!! json_encode($settings['google_tag_manager_id'] ?? '') !!},
        gtmEnabled: {{ ($settings['google_tag_manager_enabled'] ?? '0') === '1' ? 'true' : 'false' }},
        gscToken: {!! json_encode($settings['google_search_console_token'] ?? '') !!},
        gscEnabled: {{ ($settings['google_search_console_enabled'] ?? '0') === '1' ? 'true' : 'false' }},
        trackingExcludeAdmin: {{ ($settings['tracking_exclude_admin'] ?? '1') === '1' ? 'true' : 'false' }},

        testingService: null,
        testResults: {},
        testLogs: [],

        async testConnection(service, id) {
            this.testingService = service;
            this.testResults[service] = null;
            const now = new Date().toLocaleTimeString();
            this.addLog(`[${now}] 🚀 Testing ${service} with ID: "${id || ''}"...`);
            try {
                const res = await fetch('{{ route('admin.analytics.test-connection') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ service, id })
                });
                const data = await res.json();
                this.testResults[service] = data;
                const endNow = new Date().toLocaleTimeString();
                if (data.success) {
                    this.addLog(`[${endNow}] ✅ ${data.message} ${data.http_code ? '(HTTP ' + data.http_code + ')' : ''}`);
                } else {
                    this.addLog(`[${endNow}] ❌ Test Failed: ${data.message}`);
                }
            } catch (err) {
                this.testResults[service] = {
                    success: false,
                    message: 'কানেকশন টেস্ট রিকোয়েস্টে ত্রুটি হয়েছে। অনুগ্রহ করে নেটওয়ার্ক ও সার্ভার চেক করুন।'
                };
                this.addLog(`[${new Date().toLocaleTimeString()}] ❌ Network error during test.`);
            } finally {
                this.testingService = null;
            }
        },

        triggerBrowserSignal(type) {
            const timeStr = new Date().toLocaleTimeString();
            if (type === 'ga') {
                if (typeof window.gtag === 'function') {
                    window.gtag('event', 'admin_browser_test_event', {
                        event_category: 'Admin Live Test',
                        event_label: 'Content Manager Test Trigger',
                        value: 1
                    });
                    alert("🎉 ব্রাউজারে gtag('event', 'admin_browser_test_event') সফলভাবে ফায়ার হয়েছে! Google Analytics Realtime ড্যাশবোর্ডে এটি দেখুন।");
                    this.addLog(`[${timeStr}] 🌐 Client event gtag('event', 'admin_browser_test_event') fired successfully.`);
                } else {
                    alert('⚠️ বর্তমান ব্রাউজার উইন্ডোতে gtag লোড হয়নি। আপনি যদি "Exclude Admin" অন করে থাকেন, তবে অ্যাডমিন লগইন অবস্থায় ট্র্যাকার লোড হয় না (যা সাধারণ ভিজিটরের ডাটা নিরাপদ রাখে)। ইনকগনিটো ট্যাবে সাইটটি দেখে নিশ্চিত হোন।');
                    this.addLog(`[${timeStr}] ⚠️ gtag function not detected in current admin session.`);
                }
            } else if (type === 'pixel') {
                if (typeof window.fbq === 'function') {
                    window.fbq('trackCustom', 'AdminPixelTestEvent', {
                        test_timestamp: new Date().toISOString()
                    });
                    alert("🎉 ব্রাউজারে fbq('trackCustom', 'AdminPixelTestEvent') সফলভাবে ফায়ার হয়েছে! Meta Pixel Helper এক্সটেনশনে চেক করুন।");
                    this.addLog(`[${timeStr}] 🌐 Client event fbq('trackCustom', 'AdminPixelTestEvent') fired successfully.`);
                } else {
                    alert('⚠️ বর্তমান ব্রাউজার উইন্ডোতে fbq লোড হয়নি। ইনকগনিটো ট্যাবে সাইট ভিজিট করে Meta Pixel Helper দিয়ে চেক করুন।');
                    this.addLog(`[${timeStr}] ⚠️ fbq function not detected in current admin session.`);
                }
            }
        },

        addLog(msg) {
            this.testLogs.unshift(msg);
            if (this.testLogs.length > 25) this.testLogs.pop();
        }
    };
}

function adminFooterManager() {
    return {
        desc: {!! json_encode($settings['footer_description'] ?? 'Morning-IT® is the prominent IT training institute and digital solutions firm based in Chapainawabganj Sadar, Bangladesh. Empowering students with project-based freelancing skills and helping local enterprises grow online.') !!},
        courses_enabled: '{{ $settings['footer_courses_enabled'] ?? '0' }}',
        courses_title: {!! json_encode($settings['footer_courses_title'] ?? 'Course Details') !!},
        address: {!! json_encode($settings['site_address'] ?? 'Morning-IT Campus, Chapainawabganj Sadar, Rajshahi Division, Bangladesh') !!},
        phone: {!! json_encode($settings['site_phone'] ?? '+880 1707-240307') !!},
        email: {!! json_encode($settings['site_email'] ?? 'support@morning-it.com') !!},
        website: {!! json_encode($settings['site_website'] ?? 'https://mitlance.com') !!},
        fb: {!! json_encode($settings['social_facebook'] ?? 'https://facebook.com/morningitbd') !!},
        yt: {!! json_encode($settings['social_youtube'] ?? 'https://youtube.com/@morningit') !!},
        wa: {!! json_encode($settings['social_whatsapp'] ?? 'https://wa.me/8801707240307') !!},
        li: {!! json_encode($settings['social_linkedin'] ?? 'https://linkedin.com/company/morning-it') !!},
        ig: {!! json_encode($settings['social_instagram'] ?? 'https://instagram.com/morningitbd') !!},
        tg: {!! json_encode($settings['social_telegram'] ?? 'https://t.me/morningit') !!},
        tw: {!! json_encode($settings['social_twitter'] ?? '') !!},
        customSocials: {!! json_encode(\App\Models\SiteSetting::getJson('custom_social_links', [])) !!},
        uploadingCustomIdx: null,
        addCustomSocial() {
            this.customSocials.push({
                name: '',
                url: '',
                icon_type: 'image',
                preset: 'tiktok',
                image_url: '',
                bg_color: '#000000'
            });
        },
        removeCustomSocial(idx) {
            this.customSocials.splice(idx, 1);
        },
        async uploadCustomIcon(event, idx) {
            const file = event.target.files[0];
            if (!file) return;
            this.uploadingCustomIdx = idx;
            const formData = new FormData();
            formData.append('file', file);
            try {
                const res = await fetch('{{ route('admin.content.upload-media') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await res.json();
                if (data.success && data.url) {
                    this.customSocials[idx].image_url = data.url;
                    this.customSocials[idx].icon_type = 'image';
                } else {
                    alert(data.message || 'Image upload failed');
                }
            } catch (e) {
                console.error(e);
                alert('Image upload failed');
            } finally {
                this.uploadingCustomIdx = null;
            }
        }
    };
}
</script>

@endsection
