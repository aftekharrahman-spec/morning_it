@extends('layouts.app')

@section('title', $course->title . ' — Morning-IT')
@section('meta_description', $course->short_description)

@section('content')
<!-- Course Header -->
<section class="py-10 md:py-16 bg-white border-b border-slate-100">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs -->
        <div class="flex items-center gap-2 text-xs text-slate-400 font-medium mb-6">
            <a href="{{ route('home') }}" class="hover:text-orange-600">Home</a>
            <span>/</span>
            <a href="{{ route('courses.index') }}" class="hover:text-orange-600">Courses</a>
            <span>/</span>
            <span class="text-slate-800 font-bold truncate">{{ $course->title }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            
            <!-- Left Course Details (8 Cols) -->
            <div class="lg:col-span-8 space-y-8">
                
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="px-3.5 py-1 rounded-full bg-orange-50 text-orange-700 text-xs font-extrabold uppercase border border-orange-200">
                            {{ $course->category }}
                        </span>
                        @if($course->badge)
                        <span class="px-3.5 py-1 rounded-full bg-amber-50 text-amber-900 text-xs font-bold border border-amber-200">
                            {{ $course->badge }}
                        </span>
                        @endif
                        <span class="px-3.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                            <span>Admission Open (Online & Offline)</span>
                        </span>
                    </div>

                    <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-slate-950 leading-tight">
                        {{ $course->title }}
                    </h1>

                    <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
                        {{ $course->short_description }}
                    </p>
                </div>

                <!-- Course Meta Stats Bar -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-6 rounded-3xl bg-slate-50 border border-slate-200/80 shadow-sm">
                    <div class="space-y-0.5">
                        <span class="text-slate-400 block text-[11px] font-bold uppercase tracking-wider">Lead Instructor</span>
                        <strong class="text-slate-900 text-xs sm:text-sm font-extrabold">{{ $course->instructor->name ?? 'Morning-IT Faculty' }}</strong>
                    </div>
                    <div class="space-y-0.5">
                        <span class="text-slate-400 block text-[11px] font-bold uppercase tracking-wider">Course Duration</span>
                        <strong class="text-slate-900 text-xs sm:text-sm font-extrabold">{{ $course->duration_weeks }} সপ্তাহ{{ $course->duration_weeks >= 48 ? ' (১ বছর সম্পূর্ণ)' : '' }}</strong>
                    </div>
                    <div class="space-y-0.5">
                        <span class="text-slate-400 block text-[11px] font-bold uppercase tracking-wider">Total Classes & Trained</span>
                        <strong class="text-slate-900 text-xs sm:text-sm font-extrabold font-mono">{{ $course->total_lessons }} Lessons • {{ $course->display_students_count > 0 ? number_format($course->display_students_count) . '+ Students' : 'Admission Open' }}</strong>
                    </div>
                    <div class="space-y-0.5">
                        <span class="text-slate-400 block text-[11px] font-bold uppercase tracking-wider">Delivery Mode</span>
                        <strong class="text-orange-600 text-xs sm:text-sm font-extrabold">Offline Lab + Live Meet</strong>
                    </div>
                </div>

                <!-- Course Curriculum Overview (Premium Beautiful Redesign) -->
                <div class="space-y-6 pt-4" x-data="{ openModule: 0 }">
                    
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5">
                        <div>
                            <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-950 flex items-center gap-2.5">
                                <svg class="w-6 h-6 text-orange-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                <span>Program Modules & Curriculum</span>
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1">Structured week-by-week actionable training with live lab practical assignments.</p>
                        </div>
                        
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-3 py-1.5 rounded-xl bg-orange-50 text-orange-800 text-xs font-extrabold border border-orange-200">
                                {{ count($course->curriculum_array) }} Full Modules
                            </span>
                            <span class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 text-xs font-extrabold border border-emerald-200">
                                Real-World Projects
                            </span>
                        </div>
                    </div>

                    <!-- Modern Module Accordion Cards -->
                    <div class="space-y-4">
                        @foreach($course->curriculum_array as $index => $module)
                        @php
                            $moduleTitle = is_array($module) ? ($module['title'] ?? 'Module ' . ($index + 1)) : $module;
                            $moduleTopics = is_array($module) && isset($module['topics']) ? $module['topics'] : [];
                            $cleanTitle = preg_replace('/^\d+[\.\)]\s*/', '', $moduleTitle);
                        @endphp
                        <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm hover:border-orange-300 hover:shadow-md transition-all group">
                            
                            <!-- Accordion Header Button -->
                            <button @click="openModule = (openModule === {{ $index }} ? null : {{ $index }})" 
                                    class="w-full p-5 sm:p-6 flex items-center justify-between text-left transition-colors"
                                    :class="openModule === {{ $index }} ? 'bg-orange-50/40' : 'bg-white'">
                                
                                <div class="flex items-center gap-4 min-w-0">
                                    <!-- Number Badge -->
                                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#EA580C] via-[#F97316] to-[#FF8A00] text-white flex items-center justify-center font-black text-sm shrink-0 shadow-md shadow-orange-500/20">
                                        {{ sprintf('%02d', $index + 1) }}
                                    </div>
                                    
                                    <div class="min-w-0">
                                        <span class="text-[10px] font-black uppercase tracking-wider text-orange-600 block">
                                            WEEK {{ ($index * 2) + 1 }}-{{ ($index * 2) + 2 }} • MODULE {{ sprintf('%02d', $index + 1) }}
                                        </span>
                                        <h3 class="font-heading font-extrabold text-base sm:text-lg text-slate-950 group-hover:text-orange-600 transition-colors truncate">
                                            {{ $cleanTitle }}
                                        </h3>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3 shrink-0 pl-3">
                                    <span class="hidden sm:inline-block px-3 py-1 rounded-full bg-slate-100 text-slate-600 font-bold text-[11px]">
                                        {{ count($moduleTopics) > 0 ? count($moduleTopics) . ' Lessons' : '3 Lessons' }} • 1 Project
                                    </span>
                                    <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 transition-transform duration-200"
                                         :class="{ 'rotate-180 bg-orange-100 text-orange-700': openModule === {{ $index }} }">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                            </button>

                            <!-- Accordion Expanded Body -->
                            <div x-show="openModule === {{ $index }}" x-collapse class="px-6 pb-6 pt-2 space-y-4 border-t border-slate-100 bg-white">
                                
                                <!-- Core Topics List -->
                                <div class="space-y-2 pt-2">
                                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 block">Core Lessons & Topics:</span>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-slate-700 font-medium">
                                        @if(count($moduleTopics) > 0)
                                            @foreach($moduleTopics as $topic)
                                            <div class="flex items-center gap-2 p-2 rounded-xl bg-slate-50 border border-slate-100">
                                                <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                                    <svg class="w-2.5 h-2.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                </span>
                                                <span>{{ $topic }}</span>
                                            </div>
                                            @endforeach
                                        @else
                                            <div class="flex items-center gap-2 p-2 rounded-xl bg-slate-50 border border-slate-100">
                                                <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                                    <svg class="w-2.5 h-2.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                </span>
                                                <span>Foundational theory, setup & architecture</span>
                                            </div>
                                            <div class="flex items-center gap-2 p-2 rounded-xl bg-slate-50 border border-slate-100">
                                                <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                                    <svg class="w-2.5 h-2.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                </span>
                                                <span>Live coding demonstration & best practices</span>
                                            </div>
                                            <div class="flex items-center gap-2 p-2 rounded-xl bg-slate-50 border border-slate-100">
                                                <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                                    <svg class="w-2.5 h-2.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                </span>
                                                <span>Industry workflow & problem solving</span>
                                            </div>
                                            <div class="flex items-center gap-2 p-2 rounded-xl bg-slate-50 border border-slate-100">
                                                <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                                    <svg class="w-2.5 h-2.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                </span>
                                                <span>Student Q&A, debugging & live review</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Hands-on Practical Project Highlight -->
                                <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/80 flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-sm shrink-0">
                                        <svg class="w-4 h-4 text-amber-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-amber-950">Hands-on Practical Lab Assignment:</p>
                                        <p class="text-[11px] text-amber-800 mt-0.5">Build and submit an actionable milestone project reviewed 1-on-1 by your lead mentor.</p>
                                    </div>
                                </div>

                                <!-- Included Resources Bar -->
                                <div class="flex flex-wrap items-center gap-4 text-[11px] text-slate-500 font-medium pt-1">
                                    <span class="flex items-center gap-1 text-slate-700 font-bold">
                                        <svg class="w-3.5 h-3.5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        Full HD Class Replay
                                    </span>
                                    <span class="flex items-center gap-1 text-slate-700 font-bold">
                                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        Source Codes & Cheatsheet
                                    </span>
                                    <span class="flex items-center gap-1 text-slate-700 font-bold">
                                        <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>
                                        Mentor 1-on-1 Feedback
                                    </span>
                                </div>

                            </div>

                        </div>
                        @endforeach
                    </div>

                </div>

                <!-- Admission Assistance & Helpline Card (Spacious on PC, Clean on Mobile) -->
                <div class="rounded-3xl bg-gradient-to-r from-orange-50 via-amber-50/60 to-white border-2 border-orange-200/90 p-5 sm:p-7 shadow-sm hover:shadow-md transition-all">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-gradient-to-tr from-[#EA580C] via-[#F97316] to-[#FFAA33] text-white flex items-center justify-center font-black text-xl shrink-0 shadow-lg shadow-orange-500/25">
                                <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            </div>
                            <div class="space-y-0.5">
                                <span class="text-[11px] font-black uppercase tracking-wider text-orange-600 block">
                                    Morning-IT Student Admission Helpline
                                </span>
                                <h4 class="font-heading font-black text-slate-950 text-base sm:text-lg md:text-xl leading-tight">
                                    ভর্তি সহায়তায় সরাসরি কল বা WhatsApp করুন
                                </h4>
                                <p class="text-xs sm:text-sm text-slate-600 font-medium">
                                    কোর্সের সিলেবাস, ল্যাব সুবিধা বা ভর্তি সংক্রান্ত যেকোনো তথ্যের জন্য আমাদের সাথে যোগাযোগ করুন।
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5 sm:gap-3 shrink-0 flex-wrap sm:flex-nowrap">
                            <a href="https://wa.me/8801707240307" target="_blank" 
                               class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-3 sm:py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs sm:text-sm shadow-md shadow-emerald-600/25 hover:shadow-lg transition-all transform hover:scale-[1.03] whitespace-nowrap">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.144.39-.086s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824z"/></svg>
                                <span>WhatsApp করুন</span>
                            </a>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\SiteSetting::get('site_phone', '+880 1707-240307')) }}" 
                               class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-3 sm:py-3.5 rounded-2xl bg-white hover:bg-slate-50 text-slate-900 border border-slate-200/90 font-extrabold text-xs sm:text-sm shadow-sm hover:shadow transition-all whitespace-nowrap">
                                <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span>{{ \App\Models\SiteSetting::get('site_phone', '+880 1707-240307') }}</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Sticky Enrollment Card (Rich, High-Converting EdTech Checkout) -->
            <div class="lg:col-span-4 sticky top-24" x-data="{ selectedMethod: 'bkash' }">
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-2xl space-y-6">
                    
                    <!-- Media Thumbnail & Badge Header -->
                    <div class="rounded-2xl overflow-hidden aspect-video bg-slate-900 relative shadow-inner group">
                        <img src="{{ asset(ltrim($course->thumbnail, '/')) }}" alt="{{ $course->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/20"></div>
                        
                        <div class="absolute top-3 right-3">
                            <span class="px-3 py-1 rounded-full bg-gradient-to-r from-[#EA580C] to-[#FF8A00] text-white text-[11px] font-black shadow-lg">
                                COURSE ADMISSION
                            </span>
                        </div>
                        <div class="absolute bottom-3 left-3 text-white text-xs font-extrabold flex items-center gap-1.5">
                            <div class="flex items-center text-amber-400">
                                @for($i=0; $i<5; $i++)
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                            <span class="text-[11px] text-white/90">(4.9/5 • ১৫+ রিভিউ)</span>
                        </div>
                    </div>

                    <!-- Pricing & Special Offer Pill -->
                    @php
                        $hasCourseDiscount = $course->discount_price
                            && (float) $course->discount_price > 0
                            && (float) $course->discount_price < (float) $course->price;
                        $effectiveCourseFee = $hasCourseDiscount ? $course->discount_price : $course->price;
                    @endphp
                    <div class="p-4 rounded-2xl bg-gradient-to-br from-orange-50/80 via-amber-50/50 to-orange-50/80 border border-orange-200/80 space-y-2">
                        <div class="flex items-baseline justify-between">
                            <div>
                                <span class="text-xs text-slate-400 block font-bold">কোর্স ফি (Course Fee)</span>
                                <div class="flex items-baseline gap-2">
                                    <span class="text-3xl font-black text-slate-950 font-mono">
                                        ৳ {{ number_format($effectiveCourseFee, 0) }}
                                    </span>
                                    @if($hasCourseDiscount)
                                    <span class="text-xs text-slate-400 line-through font-mono font-bold">৳ {{ number_format($course->price, 0) }}</span>
                                    @endif
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-black border border-emerald-300 flex items-center gap-1">
                                <svg class="w-3 h-3 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>ভর্তি চলছে</span>
                            </span>
                        </div>

                        <div class="flex items-center gap-1.5 text-[11px] font-bold text-orange-800 pt-1">
                            <svg class="w-3.5 h-3.5 text-orange-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V4m0 4l-4-4m4 4l4-4M3 12h18M3 12a9 9 0 0118 0M3 12a9 9 0 0018 0"/></svg>
                            <span>সীমিত সময়ের জন্য বিশেষ স্কলারশিপ অফার!</span>
                        </div>
                    </div>

                    <!-- What's Included Checklist (কোর্সে যা যা পাচ্ছেন) -->
                    <div class="space-y-2 text-xs text-slate-700 font-medium border-b border-slate-100 pb-4">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 block">কোর্সের প্রধান সুবিধাসমূহ:</span>
                        <div class="space-y-1.5">
                            <div class="flex items-center gap-2">
                                <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                    <svg class="w-2.5 h-2.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>{{ $course->total_lessons }}টি প্র্যাকটিক্যাল ল্যাব ও লাইভ ক্লাস</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                    <svg class="w-2.5 h-2.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>লাইফটাইম মেন্টরশিপ ও প্রজেক্ট কোড রিভিউ</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                    <svg class="w-2.5 h-2.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>কোর্স সমাপ্তির পর ভেরিফায়েড সার্টিফিকেট</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                    <svg class="w-2.5 h-2.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>মাইক্রো-টাস্ক পোর্টফোলিও ও আর্নিং সুবিধা</span>
                            </div>
                        </div>
                    </div>

                    @if(session('success'))
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    @endif

                    <!-- 100% Automated Online Enrollment Form -->
                    <form method="POST" action="{{ route('uddoktapay.initiate', $course->slug) }}" class="space-y-4">
                        @csrf
                        
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700 block">আপনার নাম (Full Name) *</label>
                            <input type="text" name="name" value="{{ auth()->user()->name ?? '' }}" required 
                                   class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">
                        </div>

                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700 block">মোবাইল / WhatsApp *</label>
                            <input type="text" name="phone" value="{{ auth()->user()->phone ?? '' }}" required 
                                   class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">
                        </div>

                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700 block">ইমেইল অ্যাড্রেস *</label>
                            <input type="email" name="email" value="{{ auth()->user()->email ?? '' }}" required 
                                   class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">
                        </div>

                        <!-- Supported Badges -->
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-slate-600">
                            <span class="font-bold text-[11px]">পেমেন্ট মেথডস:</span>
                            <div class="flex flex-wrap items-center gap-1.5 font-bold text-[10px]">
                                <span class="px-2 py-0.5 rounded-lg bg-pink-50 text-pink-700 border border-pink-200">বিকাশ (bKash)</span>
                                <span class="px-2 py-0.5 rounded-lg bg-orange-50 text-orange-700 border border-orange-200">নগদ (Nagad)</span>
                                <span class="px-2 py-0.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200">বাংলা QR</span>
                                <span class="px-2 py-0.5 rounded-lg bg-teal-50 text-teal-800 border border-teal-200">ইসলামী ব্যাংক</span>
                                <span class="px-2 py-0.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200">ব্যাংক এশিয়া</span>
                            </div>
                        </div>

                        <button type="submit" 
                                class="w-full h-14 sm:h-16 py-4 px-8 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-base sm:text-lg shadow-xl shadow-pink-500/25 transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2 cursor-pointer"
                                style="min-height: 60px;">
                            <span>Pay Now (ফি ৳ {{ number_format($effectiveCourseFee, 0) }}) →</span>
                        </button>
                    </form>

                    <!-- Trust Footer -->
                    <div class="pt-1 text-center space-y-1">
                        <div class="flex items-center justify-center gap-3 text-[11px] text-slate-500 font-medium">
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                <span>১০০% নিরাপদ ভর্তি</span>
                            </span>
                            <span>•</span>
                            <span>তাৎক্ষণিক কোর্স অ্যাক্সেস</span>
                        </div>
                        <p class="text-[11px] text-slate-400">
                            ভর্তি সহায়তায় কল বা WhatsApp করুন: <a href="https://wa.me/8801707240307" target="_blank" class="text-pink-600 font-bold hover:underline">{{ \App\Models\SiteSetting::get('site_phone', '+880 1707-240307') }}</a>
                        </p>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>
@endsection
