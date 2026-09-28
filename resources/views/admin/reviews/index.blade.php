@extends('layouts.admin')

@section('title', 'Customer Reviews & Social Proof — Morning-IT Admin')

@section('content')
<div class="space-y-8 max-w-7xl mx-auto" x-data="reviewManager()">

    <!-- Top Master Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider">
                <span>Admin</span>
                <span>/</span>
                <span class="text-pink-600">Homepage Social Proof</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950 flex items-center gap-3">
                <span>Customer Reviews Manager</span>
                <span class="px-3 py-1 rounded-full text-xs font-black bg-pink-100 text-pink-700">Google • Facebook • Trustpilot</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500">
                হোমপেজের হিরো সেকশনে Google Business Profile, Facebook ও Trustpilot-এর রিয়েল রিভিউ ও রেটিং স্বয়ংক্রিয়ভাবে প্রদর্শন ও নিয়ন্ত্রণ করুন।
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}#reviews" target="_blank" 
               class="px-4 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                <span>Live Preview</span>
            </a>
            <button @click="openAddModal()" 
                    class="px-6 py-3.5 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-xs shadow-lg shadow-pink-500/25 transition-all transform hover:scale-105 flex items-center gap-2">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>নতুন রিভিউ যোগ করুন</span>
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            <span>{{ session('success') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">✕</button>
    </div>
    @endif

    <!-- 4 Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Total Active -->
        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm space-y-2">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-xs font-bold uppercase tracking-wider">মোট সক্রিয় রিভিউ</span>
                <div class="w-8 h-8 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </div>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl font-black text-slate-950">{{ $stats['active_total'] }}</span>
                <span class="text-xs text-slate-400 font-semibold">/ মোট {{ $stats['total'] }} টি</span>
            </div>
            <p class="text-[11px] text-slate-500 font-medium">হোমপেজের হিরো সেকশনে রোটেট হচ্ছে</p>
        </div>

        <!-- Card 2: Google Business Profile -->
        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm space-y-2">
            <div class="flex items-center justify-between text-slate-400">
                <div class="flex items-center gap-1.5">
                    <!-- Google G Icon -->
                    <svg class="w-4 h-4" viewBox="0 0 24 24">
                        <path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.7l3.1-3.1C17.3 1.8 14.8 1 12 1 7.4 1 3.5 3.6 1.6 7.4l3.7 2.9C6.2 7.3 8.9 5 12 5z"/>
                        <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.6h6.5c-.3 1.5-1.1 2.8-2.4 3.7l3.7 2.9c2.2-2 3.7-5 3.7-8.9z"/>
                        <path fill="#FBBC05" d="M5.3 14.7c-.2-.7-.4-1.5-.4-2.3 0-.8.2-1.6.4-2.3L1.6 7.2C.6 9.2 0 11.5 0 14s.6 4.8 1.6 6.8l3.7-2.9z"/>
                        <path fill="#34A853" d="M12 23c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3.1 0-5.8-2.3-6.7-5.3L1.6 16c1.9 3.8 5.8 6.4 10.4 6.4z"/>
                    </svg>
                    <span class="text-xs font-bold text-slate-800">Google Business</span>
                </div>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $settings['google_reviews_enabled'] === '1' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                    {{ $settings['google_reviews_enabled'] === '1' ? 'Active' : 'Disabled' }}
                </span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl font-black text-slate-950">{{ $stats['google_active'] }}</span>
                <span class="text-xs text-amber-500 font-black">★ {{ $settings['google_overall_rating'] }}</span>
            </div>
            <p class="text-[11px] text-slate-500 font-medium">কাউন্ট: {{ $settings['google_total_reviews_count'] }}</p>
        </div>

        <!-- Card 3: Facebook Reviews -->
        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm space-y-2">
            <div class="flex items-center justify-between text-slate-400">
                <div class="flex items-center gap-1.5">
                    <!-- Facebook Logo -->
                    <svg class="w-4 h-4 text-[#1877F2]" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    <span class="text-xs font-bold text-slate-800">Facebook</span>
                </div>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $settings['facebook_reviews_enabled'] === '1' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                    {{ $settings['facebook_reviews_enabled'] === '1' ? 'Active' : 'Disabled' }}
                </span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl font-black text-slate-950">{{ $stats['facebook_active'] }}</span>
                <span class="text-xs text-amber-500 font-black">★ {{ $settings['facebook_overall_rating'] }}</span>
            </div>
            <p class="text-[11px] text-slate-500 font-medium">কাউন্ট: {{ $settings['facebook_total_reviews_count'] }}</p>
        </div>

        <!-- Card 4: Trustpilot Reviews -->
        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm space-y-2">
            <div class="flex items-center justify-between text-slate-400">
                <div class="flex items-center gap-1.5">
                    <!-- Trustpilot Star -->
                    <svg class="w-4 h-4 text-[#00B67A]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 .587l3.668 7.431 8.2 1.192-5.934 5.784 1.399 8.169L12 18.896l-7.333 3.857 1.399-8.169-5.934-5.784 8.2-1.192zm0 5.701l-2.223 4.505-4.972.723 3.598 3.507-.849 4.953L12 17.625l4.446 2.351-.849-4.953 3.598-3.507-4.972-.723z"/></svg>
                    <span class="text-xs font-bold text-slate-800">Trustpilot</span>
                </div>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $settings['trustpilot_reviews_enabled'] === '1' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                    {{ $settings['trustpilot_reviews_enabled'] === '1' ? 'Active' : 'Disabled' }}
                </span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl font-black text-slate-950">{{ $stats['trustpilot_active'] }}</span>
                <span class="text-xs text-amber-500 font-black">★ {{ $settings['trustpilot_overall_rating'] }}</span>
            </div>
            <p class="text-[11px] text-slate-500 font-medium">কাউন্ট: {{ $settings['trustpilot_total_reviews_count'] }}</p>
        </div>
    </div>

    <!-- Platform Settings & Master Tick-Mark Toggles Accordion -->
    <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-7 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-4">
            <div>
                <h3 class="font-heading font-black text-lg text-slate-950 flex items-center gap-2">
                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>প্ল্যাটফর্মভিত্তিক কন্ট্রোল ও সেটিংস (Active / Deactivate Tick-marks)</span>
                </h3>
                <p class="text-xs text-slate-500">
                    কোন কোন প্ল্যাটফর্ম হোমপেজে দেখাবেন তা টিক-মার্ক দিয়ে চালু বা বন্ধ করুন এবং ওভারঅল স্কোর ও কাউন্ট নির্ধারণ করুন।
                </p>
            </div>
            <span class="text-xs text-slate-400 font-medium">Auto-synced across Homepage</span>
        </div>

        <form action="{{ route('admin.reviews.settings') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- 1. Google Business Profile Settings Box -->
                <div class="p-5 rounded-2xl bg-slate-50/70 border-2 {{ $settings['google_reviews_enabled'] === '1' ? 'border-blue-300 bg-blue-50/30' : 'border-slate-200' }} space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" viewBox="0 0 24 24">
                                <path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.7l3.1-3.1C17.3 1.8 14.8 1 12 1 7.4 1 3.5 3.6 1.6 7.4l3.7 2.9C6.2 7.3 8.9 5 12 5z"/>
                                <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.6h6.5c-.3 1.5-1.1 2.8-2.4 3.7l3.7 2.9c2.2-2 3.7-5 3.7-8.9z"/>
                                <path fill="#FBBC05" d="M5.3 14.7c-.2-.7-.4-1.5-.4-2.3 0-.8.2-1.6.4-2.3L1.6 7.2C.6 9.2 0 11.5 0 14s.6 4.8 1.6 6.8l3.7-2.9z"/>
                                <path fill="#34A853" d="M12 23c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3.1 0-5.8-2.3-6.7-5.3L1.6 16c1.9 3.8 5.8 6.4 10.4 6.4z"/>
                            </svg>
                            <span class="font-heading font-black text-sm text-slate-900">Google Business Review</span>
                        </div>
                        
                        <!-- Tick Mark Toggle -->
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="google_reviews_enabled" value="1" {{ $settings['google_reviews_enabled'] === '1' ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <div class="space-y-3 pt-2">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="text-[11px] font-bold text-slate-700 block mb-1">ওভারঅল রেটিং স্কোর</label>
                                <input type="text" name="google_overall_rating" value="{{ $settings['google_overall_rating'] }}" 
                                       class="w-full px-3 py-2 text-xs rounded-xl bg-white border border-slate-200 font-bold focus:border-blue-500 outline-none">
                            </div>
                            <div>
                                <label class="text-[11px] font-bold text-slate-700 block mb-1">মোট রিভিউ টেক্সট</label>
                                <input type="text" name="google_total_reviews_count" value="{{ $settings['google_total_reviews_count'] }}" 
                                       class="w-full px-3 py-2 text-xs rounded-xl bg-white border border-slate-200 font-bold focus:border-blue-500 outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="text-[11px] font-bold text-slate-700 block mb-1">Google Maps / Review URL</label>
                            <input type="url" name="google_profile_url" value="{{ $settings['google_profile_url'] }}" 
                                   class="w-full px-3 py-2 text-xs rounded-xl bg-white border border-slate-200 focus:border-blue-500 outline-none" placeholder="https://maps.app.goo.gl/...">
                        </div>
                    </div>
                </div>

                <!-- 2. Facebook Reviews Settings Box -->
                <div class="p-5 rounded-2xl bg-slate-50/70 border-2 {{ $settings['facebook_reviews_enabled'] === '1' ? 'border-blue-400 bg-blue-50/30' : 'border-slate-200' }} space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-[#1877F2]" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            <span class="font-heading font-black text-sm text-slate-900">Facebook Review</span>
                        </div>
                        
                        <!-- Tick Mark Toggle -->
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="facebook_reviews_enabled" value="1" {{ $settings['facebook_reviews_enabled'] === '1' ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#1877F2]"></div>
                        </label>
                    </div>

                    <div class="space-y-3 pt-2">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="text-[11px] font-bold text-slate-700 block mb-1">ওভারঅল রেটিং স্কোর</label>
                                <input type="text" name="facebook_overall_rating" value="{{ $settings['facebook_overall_rating'] }}" 
                                       class="w-full px-3 py-2 text-xs rounded-xl bg-white border border-slate-200 font-bold focus:border-[#1877F2] outline-none">
                            </div>
                            <div>
                                <label class="text-[11px] font-bold text-slate-700 block mb-1">মোট রিভিউ টেক্সট</label>
                                <input type="text" name="facebook_total_reviews_count" value="{{ $settings['facebook_total_reviews_count'] }}" 
                                       class="w-full px-3 py-2 text-xs rounded-xl bg-white border border-slate-200 font-bold focus:border-[#1877F2] outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="text-[11px] font-bold text-slate-700 block mb-1">Facebook Page / Reviews URL</label>
                            <input type="url" name="facebook_page_url" value="{{ $settings['facebook_page_url'] }}" 
                                   class="w-full px-3 py-2 text-xs rounded-xl bg-white border border-slate-200 focus:border-[#1877F2] outline-none" placeholder="https://facebook.com/morningit/reviews">
                        </div>
                    </div>
                </div>

                <!-- 3. Trustpilot Reviews Settings Box -->
                <div class="p-5 rounded-2xl bg-slate-50/70 border-2 {{ $settings['trustpilot_reviews_enabled'] === '1' ? 'border-emerald-400 bg-emerald-50/30' : 'border-slate-200' }} space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-[#00B67A]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 .587l3.668 7.431 8.2 1.192-5.934 5.784 1.399 8.169L12 18.896l-7.333 3.857 1.399-8.169-5.934-5.784 8.2-1.192zm0 5.701l-2.223 4.505-4.972.723 3.598 3.507-.849 4.953L12 17.625l4.446 2.351-.849-4.953 3.598-3.507-4.972-.723z"/></svg>
                            <span class="font-heading font-black text-sm text-slate-900">Trustpilot Review</span>
                        </div>
                        
                        <!-- Tick Mark Toggle -->
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="trustpilot_reviews_enabled" value="1" {{ $settings['trustpilot_reviews_enabled'] === '1' ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#00B67A]"></div>
                        </label>
                    </div>

                    <div class="space-y-3 pt-2">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="text-[11px] font-bold text-slate-700 block mb-1">ওভারঅল রেটিং স্কোর</label>
                                <input type="text" name="trustpilot_overall_rating" value="{{ $settings['trustpilot_overall_rating'] }}" 
                                       class="w-full px-3 py-2 text-xs rounded-xl bg-white border border-slate-200 font-bold focus:border-[#00B67A] outline-none">
                            </div>
                            <div>
                                <label class="text-[11px] font-bold text-slate-700 block mb-1">মোট রিভিউ টেক্সট</label>
                                <input type="text" name="trustpilot_total_reviews_count" value="{{ $settings['trustpilot_total_reviews_count'] }}" 
                                       class="w-full px-3 py-2 text-xs rounded-xl bg-white border border-slate-200 font-bold focus:border-[#00B67A] outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="text-[11px] font-bold text-slate-700 block mb-1">Trustpilot Profile URL</label>
                            <input type="url" name="trustpilot_profile_url" value="{{ $settings['trustpilot_profile_url'] }}" 
                                   class="w-full px-3 py-2 text-xs rounded-xl bg-white border border-slate-200 focus:border-[#00B67A] outline-none" placeholder="https://trustpilot.com/review/morningit.com">
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom Save Bar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-3 border-t border-slate-100">
                <div class="flex items-center gap-3">
                    <label class="text-xs font-bold text-slate-600">অ্যানিমেশন স্ক্রলিং স্পিড (মিলিসেকেন্ড):</label>
                    <select name="hero_reviews_autoplay_speed" class="px-3 py-2 text-xs rounded-xl bg-slate-100 border border-slate-200 font-bold text-slate-800 outline-none">
                        <option value="3000" {{ $settings['hero_reviews_autoplay_speed'] == '3000' ? 'selected' : '' }}>৩ সেকেন্ড (দ্রুত)</option>
                        <option value="4500" {{ $settings['hero_reviews_autoplay_speed'] == '4500' ? 'selected' : '' }}>৪.৫ সেকেন্ড (প্রস্তাবিত / ব্যালেন্সড)</option>
                        <option value="6000" {{ $settings['hero_reviews_autoplay_speed'] == '6000' ? 'selected' : '' }}>৬ সেকেন্ড (স্বাভাবিক)</option>
                        <option value="8000" {{ $settings['hero_reviews_autoplay_speed'] == '8000' ? 'selected' : '' }}>৮ সেকেন্ড (ধীর)</option>
                    </select>
                </div>

                <button type="submit" class="px-6 py-2.5 rounded-xl bg-slate-900 hover:bg-pink-600 text-white font-bold text-xs shadow-md transition-all">
                    সেটিংস সংরক্ষণ করুন (Save Settings)
                </button>
            </div>
        </form>
    </div>

    <!-- Review Management Section: Tabs & Table -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
        
        <!-- Tabs Header -->
        <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h3 class="font-heading font-black text-lg text-slate-950">রিভিউ তালিকা ও অ্যাক্টিভেশন কন্ট্রোল</h3>
                <p class="text-xs text-slate-500">নিচের প্রতিটি রিভিউয়ের পাশের টিক-মার্কে ক্লিক করে ইনস্ট্যান্ট Active বা Deactivate করুন।</p>
            </div>

            <!-- Platform Filters -->
            <div class="flex items-center gap-1.5 p-1 bg-slate-100 rounded-2xl overflow-x-auto">
                <a href="{{ route('admin.reviews.index', ['platform' => 'all']) }}" 
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ $platform === 'all' ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                    All ({{ $stats['total'] }})
                </a>
                <a href="{{ route('admin.reviews.index', ['platform' => 'google']) }}" 
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 {{ $platform === 'google' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24">
                        <path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.7l3.1-3.1C17.3 1.8 14.8 1 12 1 7.4 1 3.5 3.6 1.6 7.4l3.7 2.9C6.2 7.3 8.9 5 12 5z"/>
                        <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.6h6.5c-.3 1.5-1.1 2.8-2.4 3.7l3.7 2.9c2.2-2 3.7-5 3.7-8.9z"/>
                        <path fill="#FBBC05" d="M5.3 14.7c-.2-.7-.4-1.5-.4-2.3 0-.8.2-1.6.4-2.3L1.6 7.2C.6 9.2 0 11.5 0 14s.6 4.8 1.6 6.8l3.7-2.9z"/>
                        <path fill="#34A853" d="M12 23c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3.1 0-5.8-2.3-6.7-5.3L1.6 16c1.9 3.8 5.8 6.4 10.4 6.4z"/>
                    </svg>
                    <span>Google ({{ $stats['google_total'] }})</span>
                </a>
                <a href="{{ route('admin.reviews.index', ['platform' => 'facebook']) }}" 
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 {{ $platform === 'facebook' ? 'bg-white text-[#1877F2] shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                    <svg class="w-3.5 h-3.5 text-[#1877F2]" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    <span>Facebook ({{ $stats['facebook_total'] }})</span>
                </a>
                <a href="{{ route('admin.reviews.index', ['platform' => 'trustpilot']) }}" 
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 {{ $platform === 'trustpilot' ? 'bg-white text-[#00B67A] shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                    <svg class="w-3.5 h-3.5 text-[#00B67A]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 .587l3.668 7.431 8.2 1.192-5.934 5.784 1.399 8.169L12 18.896l-7.333 3.857 1.399-8.169-5.934-5.784 8.2-1.192zm0 5.701l-2.223 4.505-4.972.723 3.598 3.507-.849 4.953L12 17.625l4.446 2.351-.849-4.953 3.598-3.507-4.972-.723z"/></svg>
                    <span>Trustpilot ({{ $stats['trustpilot_total'] }})</span>
                </a>
            </div>
        </div>

        <!-- Reviews Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/50 text-[11px] font-black uppercase tracking-wider text-slate-400">
                        <th class="py-3.5 px-6">রিভিউয়ার ও প্ল্যাটফর্ম</th>
                        <th class="py-3.5 px-6">রেটিং ও মন্তব্য (Review Content)</th>
                        <th class="py-3.5 px-6">তারিখ</th>
                        <th class="py-3.5 px-6 text-center">Active (টিক-মার্ক)</th>
                        <th class="py-3.5 px-6 text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($reviews as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        
                        <!-- Reviewer Info & Platform -->
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <img src="{{ $item->avatar_url }}" alt="{{ $item->reviewer_name }}" class="w-11 h-11 rounded-full object-cover border-2 border-white shadow-sm shrink-0">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-extrabold text-slate-900">{{ $item->reviewer_name }}</span>
                                        @if($item->is_featured)
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-black bg-pink-100 text-pink-700 uppercase">Featured</span>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-1.5 text-xs text-slate-400 font-medium">
                                        @if(strtolower($item->platform) === 'google')
                                        <span class="inline-flex items-center gap-1 text-blue-600 font-bold text-[11px]">
                                            <svg class="w-3 h-3" viewBox="0 0 24 24"><path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.7l3.1-3.1C17.3 1.8 14.8 1 12 1 7.4 1 3.5 3.6 1.6 7.4l3.7 2.9C6.2 7.3 8.9 5 12 5z"/><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.6h6.5c-.3 1.5-1.1 2.8-2.4 3.7l3.7 2.9c2.2-2 3.7-5 3.7-8.9z"/><path fill="#FBBC05" d="M5.3 14.7c-.2-.7-.4-1.5-.4-2.3 0-.8.2-1.6.4-2.3L1.6 7.2C.6 9.2 0 11.5 0 14s.6 4.8 1.6 6.8l3.7-2.9z"/><path fill="#34A853" d="M12 23c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3.1 0-5.8-2.3-6.7-5.3L1.6 16c1.9 3.8 5.8 6.4 10.4 6.4z"/></svg>
                                            Google
                                        </span>
                                        @elseif(strtolower($item->platform) === 'facebook')
                                        <span class="inline-flex items-center gap-1 text-[#1877F2] font-bold text-[11px]">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                            Facebook
                                        </span>
                                        @else
                                        <span class="inline-flex items-center gap-1 text-[#00B67A] font-bold text-[11px]">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 .587l3.668 7.431 8.2 1.192-5.934 5.784 1.399 8.169L12 18.896l-7.333 3.857 1.399-8.169-5.934-5.784 8.2-1.192zm0 5.701l-2.223 4.505-4.972.723 3.598 3.507-.849 4.953L12 17.625l4.446 2.351-.849-4.953 3.598-3.507-4.972-.723z"/></svg>
                                            Trustpilot
                                        </span>
                                        @endif
                                        <span>•</span>
                                        <span>{{ $item->reviewer_title ?? 'Verified Client' }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Rating & Review Text -->
                        <td class="py-4 px-6 max-w-md">
                            <div class="space-y-1">
                                <div class="flex items-center gap-1 text-amber-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-3.5 h-3.5 {{ $i <= $item->rating ? 'fill-current' : 'text-slate-200 fill-current' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                    <span class="text-xs font-bold text-slate-800 ml-1">{{ number_format($item->rating, 1) }}</span>
                                </div>
                                <p class="text-xs text-slate-700 line-clamp-2 leading-relaxed font-normal">
                                    “{{ $item->review_text }}”
                                </p>
                                @if($item->review_url)
                                <a href="{{ $item->review_url }}" target="_blank" class="text-[11px] text-pink-600 hover:underline flex items-center gap-1 font-bold">
                                    <span>মূল রিভিউ দেখুন</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                                @endif
                            </div>
                        </td>

                        <!-- Date -->
                        <td class="py-4 px-6 text-xs text-slate-500 whitespace-nowrap">
                            {{ $item->review_date ?? $item->created_at->diffForHumans() }}
                        </td>

                        <!-- Active / Deactivate Tick-mark Toggle -->
                        <td class="py-4 px-6 text-center">
                            <form action="{{ route('admin.reviews.toggle', $item->id) }}" method="POST" class="inline-block"
                                  @submit.prevent="toggleStatus($event, {{ $item->id }})">
                                @csrf
                                <button type="submit" 
                                        id="status-btn-{{ $item->id }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold transition-all transform hover:scale-105 {{ $item->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-200 text-slate-600 hover:bg-slate-300' }}">
                                    <svg class="w-3.5 h-3.5 {{ $item->is_active ? 'text-emerald-600' : 'text-slate-400' }}" fill="currentColor" viewBox="0 0 20 20">
                                        @if($item->is_active)
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        @else
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                        @endif
                                    </svg>
                                    <span id="status-text-{{ $item->id }}">{{ $item->is_active ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Off)' }}</span>
                                </button>
                            </form>
                        </td>

                        <!-- Actions -->
                        <td class="py-4 px-6 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                <button @click="openEditModal({{ json_encode($item) }})" 
                                        class="p-2 rounded-xl bg-slate-100 hover:bg-pink-100 text-slate-600 hover:text-pink-600 transition-colors" title="এডিট করুন">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </button>
                                
                                <form action="{{ route('admin.reviews.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই রিভিউটি মুছে ফেলতে চান?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-xl bg-slate-100 hover:bg-rose-100 text-slate-600 hover:text-rose-600 transition-colors" title="মুছে ফেলুন">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400 font-bold text-sm">
                            কোনো রিভিউ পাওয়া যায়নি। উপরের "নতুন রিভিউ যোগ করুন" বাটনে ক্লিক করে প্রথম রিভিউ যুক্ত করুন।
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reviews->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $reviews->links() }}
        </div>
        @endif
    </div>

    <!-- Modal: Add New Review -->
    <div x-show="showAddModal" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/60 backdrop-blur-sm flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl space-y-6 relative"
             @click.away="showAddModal = false">
            
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 rounded-2xl bg-pink-50 text-pink-600 flex items-center justify-center font-black">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <div>
                        <h3 class="font-heading font-black text-lg text-slate-950">নতুন কাস্টমার রিভিউ যুক্ত করুন</h3>
                        <p class="text-xs text-slate-500">Google, Facebook বা Trustpilot-এর বাস্তব রিভিউ যোগ করুন</p>
                    </div>
                </div>
                <button @click="showAddModal = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold">✕</button>
            </div>

            <form action="{{ route('admin.reviews.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <!-- Platform Selector -->
                <div>
                    <label class="text-xs font-bold text-slate-800 block mb-1.5">রিভিউ প্ল্যাটফর্ম নির্বাচন করুন *</label>
                    <div class="grid grid-cols-3 gap-3">
                        <label class="flex items-center justify-center gap-2 p-3 rounded-2xl border-2 cursor-pointer transition-all text-xs font-bold"
                               :class="newReview.platform === 'google' ? 'border-blue-500 bg-blue-50 text-blue-900' : 'border-slate-200 hover:border-slate-300 text-slate-600'">
                            <input type="radio" name="platform" value="google" x-model="newReview.platform" class="sr-only">
                            <svg class="w-4 h-4" viewBox="0 0 24 24"><path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.7l3.1-3.1C17.3 1.8 14.8 1 12 1 7.4 1 3.5 3.6 1.6 7.4l3.7 2.9C6.2 7.3 8.9 5 12 5z"/><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.6h6.5c-.3 1.5-1.1 2.8-2.4 3.7l3.7 2.9c2.2-2 3.7-5 3.7-8.9z"/><path fill="#FBBC05" d="M5.3 14.7c-.2-.7-.4-1.5-.4-2.3 0-.8.2-1.6.4-2.3L1.6 7.2C.6 9.2 0 11.5 0 14s.6 4.8 1.6 6.8l3.7-2.9z"/><path fill="#34A853" d="M12 23c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3.1 0-5.8-2.3-6.7-5.3L1.6 16c1.9 3.8 5.8 6.4 10.4 6.4z"/></svg>
                            <span>Google</span>
                        </label>

                        <label class="flex items-center justify-center gap-2 p-3 rounded-2xl border-2 cursor-pointer transition-all text-xs font-bold"
                               :class="newReview.platform === 'facebook' ? 'border-[#1877F2] bg-blue-50 text-[#1877F2]' : 'border-slate-200 hover:border-slate-300 text-slate-600'">
                            <input type="radio" name="platform" value="facebook" x-model="newReview.platform" class="sr-only">
                            <svg class="w-4 h-4 text-[#1877F2]" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            <span>Facebook</span>
                        </label>

                        <label class="flex items-center justify-center gap-2 p-3 rounded-2xl border-2 cursor-pointer transition-all text-xs font-bold"
                               :class="newReview.platform === 'trustpilot' ? 'border-[#00B67A] bg-emerald-50 text-[#00B67A]' : 'border-slate-200 hover:border-slate-300 text-slate-600'">
                            <input type="radio" name="platform" value="trustpilot" x-model="newReview.platform" class="sr-only">
                            <svg class="w-4 h-4 text-[#00B67A]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 .587l3.668 7.431 8.2 1.192-5.934 5.784 1.399 8.169L12 18.896l-7.333 3.857 1.399-8.169-5.934-5.784 8.2-1.192zm0 5.701l-2.223 4.505-4.972.723 3.598 3.507-.849 4.953L12 17.625l4.446 2.351-.849-4.953 3.598-3.507-4.972-.723z"/></svg>
                            <span>Trustpilot</span>
                        </label>
                    </div>
                </div>

                <!-- Reviewer Name & Title -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-bold text-slate-800 block mb-1">রিভিউয়ারের নাম *</label>
                        <input type="text" name="reviewer_name" required placeholder="e.g. Tanvir Ahmed" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-pink-500 outline-none">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-800 block mb-1">পদবি / ব্যাজ (ঐচ্ছিক)</label>
                        <input type="text" name="reviewer_title" placeholder="e.g. Local Guide • 15 reviews" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-pink-500 outline-none">
                    </div>
                </div>

                <!-- Rating & Date -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-bold text-slate-800 block mb-1">রেটিং (স্টার) *</label>
                        <select name="rating" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold focus:border-pink-500 outline-none">
                            <option value="5.0" selected>★★★★★ ৫.০ স্টার (Excellent)</option>
                            <option value="4.8">★★★★☆ ৪.৮ স্টার</option>
                            <option value="4.5">★★★★☆ ৪.৫ স্টার</option>
                            <option value="4.0">★★★★☆ ৪.০ স্টার (Good)</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-800 block mb-1">রিভিউ এর সময় / তারিখ</label>
                        <input type="text" name="review_date" placeholder="e.g. ২ দিন আগে / 3 days ago" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-pink-500 outline-none">
                    </div>
                </div>

                <!-- Review Text -->
                <div>
                    <label class="text-xs font-bold text-slate-800 block mb-1">রিভিউ মন্তব্য (Review Text) *</label>
                    <textarea name="review_text" rows="3" required placeholder="ক্লায়েন্ট বা শিক্ষার্থীর আসল রিভিউ টেক্সট লিখুন..." 
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-pink-500 outline-none"></textarea>
                </div>

                <!-- Avatar Upload & Review URL -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-bold text-slate-800 block mb-1">রিভিউয়ার ছবি (ফাইল আপলোড)</label>
                        <input type="file" name="avatar_file" accept="image/*" 
                               class="w-full text-xs text-slate-500 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-800 block mb-1">মূল রিভিউ লিঙ্ক (URL)</label>
                        <input type="url" name="review_url" placeholder="https://..." 
                               class="w-full px-4 py-2 rounded-xl border border-slate-200 text-xs focus:border-pink-500 outline-none">
                    </div>
                </div>

                <!-- Active Status Checkbox (Tick mark) -->
                <div class="pt-2 flex items-center justify-between border-t border-slate-100">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-pink-600 focus:ring-pink-500">
                        <span class="text-xs font-bold text-slate-800">হোমপেজে সক্রিয় (Active) রাখুন</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" class="w-4 h-4 rounded text-pink-600 focus:ring-pink-500">
                        <span class="text-xs font-bold text-slate-700">ফিচার্ড (Featured) হিসেবে মার্ক করুন</span>
                    </label>
                </div>

                <div class="pt-3 flex items-center justify-end gap-3">
                    <button type="button" @click="showAddModal = false" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">বাতিল</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-bold text-xs shadow-md">রিভিউ সংরক্ষণ করুন</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Edit Review -->
    <div x-show="showEditModal" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/60 backdrop-blur-sm flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl space-y-6 relative"
             @click.away="showEditModal = false">
            
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-black">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-heading font-black text-lg text-slate-950">রিভিউ এডিট করুন</h3>
                        <p class="text-xs text-slate-500">রিভিউয়ের তথ্য ও অ্যাক্টিভেশন স্ট্যাটাস পরিবর্তন করুন</p>
                    </div>
                </div>
                <button @click="showEditModal = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold">✕</button>
            </div>

            <form :action="'{{ url('admin/reviews') }}/' + editingReview.id" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Platform Selector -->
                <div>
                    <label class="text-xs font-bold text-slate-800 block mb-1.5">রিভিউ প্ল্যাটফর্ম *</label>
                    <div class="grid grid-cols-3 gap-3">
                        <label class="flex items-center justify-center gap-2 p-3 rounded-2xl border-2 cursor-pointer transition-all text-xs font-bold"
                               :class="editingReview.platform === 'google' ? 'border-blue-500 bg-blue-50 text-blue-900' : 'border-slate-200 text-slate-600'">
                            <input type="radio" name="platform" value="google" x-model="editingReview.platform" class="sr-only">
                            <span>Google</span>
                        </label>
                        <label class="flex items-center justify-center gap-2 p-3 rounded-2xl border-2 cursor-pointer transition-all text-xs font-bold"
                               :class="editingReview.platform === 'facebook' ? 'border-[#1877F2] bg-blue-50 text-[#1877F2]' : 'border-slate-200 text-slate-600'">
                            <input type="radio" name="platform" value="facebook" x-model="editingReview.platform" class="sr-only">
                            <span>Facebook</span>
                        </label>
                        <label class="flex items-center justify-center gap-2 p-3 rounded-2xl border-2 cursor-pointer transition-all text-xs font-bold"
                               :class="editingReview.platform === 'trustpilot' ? 'border-[#00B67A] bg-emerald-50 text-[#00B67A]' : 'border-slate-200 text-slate-600'">
                            <input type="radio" name="platform" value="trustpilot" x-model="editingReview.platform" class="sr-only">
                            <span>Trustpilot</span>
                        </label>
                    </div>
                </div>

                <!-- Reviewer Name & Title -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-bold text-slate-800 block mb-1">রিভিউয়ারের নাম *</label>
                        <input type="text" name="reviewer_name" x-model="editingReview.reviewer_name" required 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-pink-500 outline-none">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-800 block mb-1">পদবি / ব্যাজ</label>
                        <input type="text" name="reviewer_title" x-model="editingReview.reviewer_title" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-pink-500 outline-none">
                    </div>
                </div>

                <!-- Rating & Date -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-bold text-slate-800 block mb-1">রেটিং (স্টার) *</label>
                        <input type="number" step="0.1" min="1" max="5" name="rating" x-model="editingReview.rating" required 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold focus:border-pink-500 outline-none">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-800 block mb-1">তারিখ</label>
                        <input type="text" name="review_date" x-model="editingReview.review_date" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-pink-500 outline-none">
                    </div>
                </div>

                <!-- Review Text -->
                <div>
                    <label class="text-xs font-bold text-slate-800 block mb-1">রিভিউ মন্তব্য *</label>
                    <textarea name="review_text" rows="3" x-model="editingReview.review_text" required 
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-pink-500 outline-none"></textarea>
                </div>

                <!-- URL & Status -->
                <div>
                    <label class="text-xs font-bold text-slate-800 block mb-1">মূল রিভিউ লিঙ্ক (URL)</label>
                    <input type="url" name="review_url" x-model="editingReview.review_url" 
                           class="w-full px-4 py-2 rounded-xl border border-slate-200 text-xs focus:border-pink-500 outline-none">
                </div>

                <!-- Active Status Checkbox (Tick mark) -->
                <div class="pt-2 flex items-center justify-between border-t border-slate-100">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" :checked="editingReview.is_active" class="w-4 h-4 rounded text-pink-600 focus:ring-pink-500">
                        <span class="text-xs font-bold text-slate-800">হোমপেজে সক্রিয় (Active) রাখুন</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" :checked="editingReview.is_featured" class="w-4 h-4 rounded text-pink-600 focus:ring-pink-500">
                        <span class="text-xs font-bold text-slate-700">ফিচার্ড (Featured)</span>
                    </label>
                </div>

                <div class="pt-3 flex items-center justify-end gap-3">
                    <button type="button" @click="showEditModal = false" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">বাতিল</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-bold text-xs shadow-md">আপডেট সংরক্ষণ করুন</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function reviewManager() {
    return {
        showAddModal: false,
        showEditModal: false,
        newReview: {
            platform: 'google',
        },
        editingReview: {},

        openAddModal() {
            this.showAddModal = true;
        },

        openEditModal(review) {
            this.editingReview = Object.assign({}, review);
            this.showEditModal = true;
        },

        async toggleStatus(event, id) {
            const form = event.target;
            const btn = document.getElementById(`status-btn-${id}`);
            const text = document.getElementById(`status-text-${id}`);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || form.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();
                if (data.success) {
                    if (data.is_active) {
                        btn.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold transition-all transform hover:scale-105 bg-emerald-100 text-emerald-800 hover:bg-emerald-200';
                        text.innerText = 'সক্রিয় (Active)';
                    } else {
                        btn.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold transition-all transform hover:scale-105 bg-slate-200 text-slate-600 hover:bg-slate-300';
                        text.innerText = 'নিষ্ক্রিয় (Off)';
                    }
                }
            } catch (err) {
                form.submit();
            }
        }
    }
}
</script>
@endsection
