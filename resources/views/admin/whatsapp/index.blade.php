@extends('layouts.admin')

@section('title', 'Kotha Sender WhatsApp Gateway — Morning-IT Admin')

@section('content')
<div class="space-y-8 max-w-5xl mx-auto" x-data="{
    showApiKey: false,
    testPhone: '',
    testMessage: 'Hello from Morning-IT! This is a live test WhatsApp message via Kotha Sender REST API.',
    testMediaUrl: '',
    testStatus: null,
    testFeedback: '',
    testing: false
}">

    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-emerald-500 to-teal-600 text-white flex items-center justify-center shadow-lg shadow-emerald-500/25 shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800">WhatsApp Automation</span>
                    <span class="text-xs text-slate-400">•</span>
                    <span class="text-xs text-slate-500 font-bold">Kotha Sender Gateway</span>
                </div>
                <h1 class="font-heading font-black text-2xl text-slate-900 mt-1">Kotha Sender WhatsApp API গেটওয়ে</h1>
                <p class="text-xs sm:text-sm text-slate-500">ভর্তি নিশ্চিতকরণ, পেমেন্ট রসিদ, লাইভ ক্লাস রিমাইন্ডার ও নোটিফিকেশন স্বয়ংক্রিয়ভাবে শিক্ষার্থীর হোয়াটসঅ্যাপে প্রেরণ করুন।</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="https://kothasender.com/dashboard/rest-api" target="_blank" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-700 font-bold text-xs transition-colors flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Kotha Sender API Portal ↗</span>
            </a>
        </div>
    </div>

    <!-- Alert / Status Banner -->
    @if(!empty($settings['kothasender_api_key']))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-center justify-between gap-3 text-xs font-bold">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>Kotha Sender API কী কনফিগার করা আছে। স্বয়ংক্রিয় নোটিফিকেশন সিস্টেম সক্রিয়।</span>
        </div>
        <span class="px-2.5 py-1 rounded-full bg-emerald-200/60 text-emerald-800 font-mono text-[11px]">ACTIVE GATEWAY</span>
    </div>
    @else
    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 flex items-center gap-3 text-xs font-bold">
        <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span>Kotha Sender API Key এখনো সেট করা হয়নি। নিচে আপনার Kotha Sender অ্যাকাউন্ট থেকে API Key প্রদান করে সংরক্ষণ করুন।</span>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left: Configuration Form (7 Cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
            
            <div class="border-b border-slate-100 pb-4">
                <h2 class="font-heading font-black text-lg text-slate-900">API সংযোগ ও অটোমেশন সেটিংস</h2>
                <p class="text-xs text-slate-500">আপনার Kotha Sender ড্যাশবোর্ড থেকে ডিভাইসের API Key প্রদান করুন।</p>
            </div>

            <form method="POST" action="{{ route('admin.whatsapp.update') }}" class="space-y-6">
                @csrf

                <!-- Enable/Disable Gateway Toggle -->
                <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <div>
                        <span class="font-bold text-xs sm:text-sm text-slate-900 block">WhatsApp অটোমেশন সক্রিয় রাখুন</span>
                        <span class="text-[11px] text-slate-500">সক্রিয় থাকলে ভর্তি, ইনভয়েস ও ক্লাসের মেসেজ স্বয়ংক্রিয়ভাবে যাবে।</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="kothasender_enabled" value="1" {{ $settings['kothasender_enabled'] === '1' ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                    </label>
                </div>

                <!-- API Key -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="kothasender_api_key" class="block text-xs font-black text-slate-700 uppercase tracking-wider">Kotha Sender Device API Key</label>
                        <button type="button" @click="showApiKey = !showApiKey" class="text-[11px] font-bold text-pink-600 hover:underline">
                            <span x-text="showApiKey ? 'Hide' : 'Show Key'"></span>
                        </button>
                    </div>
                    <div class="relative">
                        <input :type="showApiKey ? 'text' : 'password'" 
                               id="kothasender_api_key" 
                               name="kothasender_api_key" 
                               value="{{ old('kothasender_api_key', $settings['kothasender_api_key']) }}" 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-mono text-slate-900 focus:bg-white focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 transition-all">
                    </div>
                    <p class="text-[11px] text-slate-400">Kotha Sender ড্যাশবোর্ডের <strong>Rest Api</strong> বা <strong>Device List</strong> সেকশন থেকে পাবেন।</p>
                </div>

                <!-- Sender WhatsApp Number -->
                <div class="space-y-1.5">
                    <label for="kothasender_sender_number" class="block text-xs font-black text-slate-700 uppercase tracking-wider">Morning-IT প্রেরক হোয়াটসঅ্যাপ নম্বর</label>
                    <input type="text" 
                           id="kothasender_sender_number" 
                           name="kothasender_sender_number" 
                           value="{{ old('kothasender_sender_number', $settings['kothasender_sender_number']) }}" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-mono text-slate-900 focus:bg-white focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 transition-all">
                    <p class="text-[11px] text-slate-400">যে নম্বরের WhatsApp Kotha Sender ডিভাইসে কিউআর কোড দিয়ে কানেক্ট করা আছে।</p>
                </div>

                <!-- Automated Notification Trigger Toggles -->
                <div class="space-y-3 pt-2">
                    <span class="block text-xs font-black text-slate-700 uppercase tracking-wider">স্বয়ংক্রিয় নোটিফিকেশন ট্রিগারসমূহ:</span>
                    
                    <div class="space-y-2.5">
                        <label class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 cursor-pointer hover:bg-slate-100/70 transition-colors">
                            <span class="text-xs font-bold text-slate-800">১. শিক্ষার্থী নতুন ভর্তি হলে কনফার্মেশন ও লগইন লিঙ্ক পাঠানো</span>
                            <input type="checkbox" name="kothasender_notify_admission" value="1" {{ $settings['kothasender_notify_admission'] === '1' ? 'checked' : '' }} class="rounded border-slate-300 text-pink-600 focus:ring-pink-500 w-4 h-4">
                        </label>

                        <label class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 cursor-pointer hover:bg-slate-100/70 transition-colors">
                            <span class="text-xs font-bold text-slate-800">২. কোর্স পেমেন্ট সম্পন্ন হলে মানি রিসিট ও ইনভয়েস লিংক পাঠানো</span>
                            <input type="checkbox" name="kothasender_notify_invoice" value="1" {{ $settings['kothasender_notify_invoice'] === '1' ? 'checked' : '' }} class="rounded border-slate-300 text-pink-600 focus:ring-pink-500 w-4 h-4">
                        </label>

                        <label class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 cursor-pointer hover:bg-slate-100/70 transition-colors">
                            <span class="text-xs font-bold text-slate-800">৩. লাইভ গুগল মিট ক্লাস শুরু হলে শিক্ষার্থীদের ক্লাসের লিঙ্ক পাঠানো</span>
                            <input type="checkbox" name="kothasender_notify_live_class" value="1" {{ $settings['kothasender_notify_live_class'] === '1' ? 'checked' : '' }} class="rounded border-slate-300 text-pink-600 focus:ring-pink-500 w-4 h-4">
                        </label>

                        <label class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 cursor-pointer hover:bg-slate-100/70 transition-colors">
                            <span class="text-xs font-bold text-slate-800">৪. মাইক্রো জব উইথড্র বা পে-আউট অনুমোদিত হলে মেসেজ পাঠানো</span>
                            <input type="checkbox" name="kothasender_notify_payout" value="1" {{ $settings['kothasender_notify_payout'] === '1' ? 'checked' : '' }} class="rounded border-slate-300 text-pink-600 focus:ring-pink-500 w-4 h-4">
                        </label>
                    </div>
                </div>

                <div class="pt-3">
                    <button type="submit" class="w-full py-3.5 rounded-2xl bg-[#0A1128] hover:bg-[#E11D74] text-white font-black text-sm shadow-md transition-all">
                        সেটিংস সংরক্ষণ করুন (Save Configuration)
                    </button>
                </div>
            </form>

        </div>

        <!-- Right: Test Sending Console & API Reference (5 Cols) -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Live Test Message Console -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-sm space-y-5">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="font-heading font-black text-base text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        <span>লাইভ টেস্ট মেসেজ পাঠান</span>
                    </h3>
                    <p class="text-[11px] text-slate-400">যেকোনো নম্বরে টেস্ট হোয়াটসঅ্যাপ মেসেজ পাঠিয়ে সংযোগ পরীক্ষা করুন।</p>
                </div>

                <form method="POST" action="{{ route('admin.whatsapp.test') }}" class="space-y-4">
                    @csrf

                    <div class="space-y-1">
                        <label for="test_phone" class="block text-xs font-bold text-slate-700">প্রাপকের হোয়াটসঅ্যাপ নম্বর</label>
                        <input type="text" 
                               id="test_phone" 
                               name="test_phone" 
                               value="{{ old('test_phone', '+8801707240307') }}" 
                               required
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-mono text-slate-900 focus:bg-white focus:border-emerald-500">
                    </div>

                    <div class="space-y-1">
                        <label for="test_message" class="block text-xs font-bold text-slate-700">মেসেজের বিবরণ (Message Text)</label>
                        <textarea id="test_message" 
                                  name="test_message" 
                                  rows="3" 
                                  required
                                  class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-emerald-500">Hello from Morning-IT! This is a live test message from Kotha Sender WhatsApp Gateway.</textarea>
                    </div>

                    <div class="space-y-1">
                        <label for="test_media_url" class="block text-xs font-bold text-slate-700">মিডিয়া / PDF ফাইল লিংক (ঐচ্ছিক)</label>
                        <input type="url" 
                               id="test_media_url" 
                               name="test_media_url" 
                               value="{{ old('test_media_url') }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-emerald-500">
                        <p class="text-[10px] text-slate-400">ছবি বা PDF পাঠাতে চাইলে সরাসরি লিঙ্ক দিতে পারেন।</p>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-extrabold text-xs shadow-md shadow-emerald-500/25 transition-all flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        <span>Send Test WhatsApp Message</span>
                    </button>
                </form>
            </div>

            <!-- API Quick Reference Box -->
            <div class="p-6 rounded-3xl bg-slate-900 text-white space-y-3 shadow-md border border-slate-800">
                <span class="text-[10px] uppercase font-bold text-emerald-400 tracking-wider block">Kotha Sender Integration Specs</span>
                <p class="font-bold text-xs text-slate-200">কীভাবে কাজ করে?</p>
                <ul class="text-[11px] text-slate-400 space-y-2 list-disc list-inside leading-relaxed">
                    <li><strong class="text-white">API URL:</strong> <code class="text-emerald-300 font-mono">https://api.kothasender.com/v1/api/send-message</code></li>
                    <li><strong class="text-white">Media URL:</strong> <code class="text-emerald-300 font-mono">https://api.kothasender.com/v1/api/send-media</code></li>
                    <li>বাংলাদেশের যেকোনো নম্বর (যেমন <code class="text-pink-300">01707...</code>) স্বয়ংক্রিয়ভাবে <code class="text-emerald-300">+88017...</code> ফরম্যাটে রূপান্তরিত হয়ে মেসেজ চলে যায়।</li>
                    <li>পেমেন্ট ইনভয়েস জেনারেট হওয়ার সাথে সাথে ছাত্রের হোয়াটসঅ্যাপে অফিসিয়াল রসিদ চলে যায়।</li>
                </ul>
            </div>

        </div>

    </div>

</div>
@endsection
