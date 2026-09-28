@extends('layouts.admin')

@section('title', 'Newsletter Subscribers & Broadcast')

@section('content')
<div class="space-y-8" x-data="{ activeTab: 'subscribers' }">

    <!-- 1. Header with Title & Action Tabs -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-1.5">
            <div class="flex items-center gap-3">
                <span class="p-2.5 rounded-2xl bg-gradient-to-tr from-[#E11D74] to-[#FFB800] text-white shadow-md shadow-pink-500/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </span>
                <div>
                    <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-900 tracking-tight">
                        নিউজলেটার ও ইমেইল ব্রডকাস্ট
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500">
                        Manage website subscribers & broadcast marketing emails to students & subscribers via Brevo SMTP
                    </p>
                </div>
            </div>
        </div>

        <!-- Tab Toggle Buttons -->
        <div class="flex items-center bg-slate-100 p-1.5 rounded-2xl border border-slate-200/80 shrink-0">
            <button @click="activeTab = 'subscribers'" 
                    :class="activeTab === 'subscribers' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20 font-black' : 'text-slate-600 hover:text-slate-900 font-bold'"
                    class="px-5 py-2.5 rounded-xl text-xs transition-all flex items-center gap-2">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span>সাবস্ক্রাইবার তালিকা</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] bg-pink-100 text-pink-700 font-mono">{{ $stats['total_subscribers'] }}</span>
            </button>
            <button @click="activeTab = 'broadcast'"
                    :class="activeTab === 'broadcast' ? 'bg-[#E11D74] text-white shadow-md shadow-pink-500/20 font-black' : 'text-slate-600 hover:text-slate-900 font-bold'"
                    class="px-5 py-2.5 rounded-xl text-xs transition-all flex items-center gap-2">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                <span>ইমেইল ব্রডকাস্ট পাঠান</span>
            </button>
        </div>
    </div>

    <!-- 2. Statistics Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        
        <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-sm space-y-2">
            <div class="flex items-center justify-between text-xs font-black uppercase text-slate-400">
                <span>মোট সাবস্ক্রাইবার</span>
                <span class="w-2 h-2 rounded-full bg-pink-500"></span>
            </div>
            <div class="font-heading font-black text-2xl sm:text-3xl text-slate-900 font-mono">
                {{ number_format($stats['total_subscribers']) }}
            </div>
            <p class="text-[11px] text-slate-500">ওয়েবসাইট ফর্ম থেকে সাবস্ক্রাইব করা</p>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-sm space-y-2">
            <div class="flex items-center justify-between text-xs font-black uppercase text-slate-400">
                <span>সক্রিয় সাবস্ক্রাইবার</span>
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            </div>
            <div class="font-heading font-black text-2xl sm:text-3xl text-emerald-600 font-mono">
                {{ number_format($stats['active_subscribers']) }}
            </div>
            <p class="text-[11px] text-slate-500">সক্রিয় রিসিভার হিসেবে চিহ্নিত</p>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-sm space-y-2">
            <div class="flex items-center justify-between text-xs font-black uppercase text-slate-400">
                <span>রেজিস্টার্ড স্টুডেন্ট/ইউজার</span>
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
            </div>
            <div class="font-heading font-black text-2xl sm:text-3xl text-blue-600 font-mono">
                {{ number_format($stats['registered_users']) }}
            </div>
            <p class="text-[11px] text-slate-500">পোর্টাল অ্যাকাউন্টধারী ইউজার</p>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-sm space-y-2 bg-gradient-to-br from-pink-50/50 to-white">
            <div class="flex items-center justify-between text-xs font-black uppercase text-pink-700">
                <span>সর্বমোট সম্ভাব্য রিচ</span>
                <span class="w-2 h-2 rounded-full bg-[#E11D74]"></span>
            </div>
            <div class="font-heading font-black text-2xl sm:text-3xl text-slate-950 font-mono">
                {{ number_format($stats['total_reach']) }}
            </div>
            <p class="text-[11px] text-slate-500">ইউনিক ইমেইল গ্রাহক সংখ্যা</p>
        </div>

    </div>

    <!-- TAB 1: SUBSCRIBERS LIST -->
    <div x-show="activeTab === 'subscribers'" class="space-y-6">
        
        <!-- Filter & Search Bar -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
            <form action="{{ route('admin.newsletter.index') }}" method="GET" class="relative w-full sm:w-80">
                <input type="text" name="search" value="{{ request('search') }}" 
                       class="w-full pl-10 pr-4 py-2.5 rounded-full bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:outline-none focus:border-pink-500 focus:bg-white">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </form>

            <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                @if(request('search'))
                <a href="{{ route('admin.newsletter.index') }}" class="px-4 py-2 rounded-full text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200">
                    রিসেট
                </a>
                @endif
                <a href="{{ route('admin.newsletter.export') }}" class="px-5 py-2.5 rounded-full text-xs font-black text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 shadow-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>CSV ডাউনলোড</span>
                </a>
            </div>
        </div>

        <!-- Subscribers Table -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-black uppercase tracking-wider text-slate-500">
                            <th class="py-4 px-6">ইমেইল এড্রেস</th>
                            <th class="py-4 px-6">আইপি এড্রেস</th>
                            <th class="py-4 px-6">সাবস্ক্রাইব তারিখ</th>
                            <th class="py-4 px-6">স্ট্যাটাস</th>
                            <th class="py-4 px-6 text-right">একশন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($subscribers as $sub)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-pink-100 text-pink-700 font-bold flex items-center justify-center text-xs shrink-0">
                                        {{ strtoupper(substr($sub->email, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $sub->email }}</div>
                                        @if($sub->name)
                                        <div class="text-[10px] text-slate-400">{{ $sub->name }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 font-mono text-slate-500">
                                {{ $sub->ip_address ?? '—' }}
                            </td>
                            <td class="py-4 px-6 font-mono text-slate-600">
                                {{ $sub->created_at->format('d M, Y — h:i A') }}
                            </td>
                            <td class="py-4 px-6">
                                @if($sub->is_active)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span>Active</span>
                                </span>
                                @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black bg-slate-100 text-slate-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                    <span>Inactive</span>
                                </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <form action="{{ route('admin.newsletter.toggle', $sub->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-[11px] font-bold text-slate-700">
                                            {{ $sub->is_active ? 'নিষ্ক্রিয় করুন' : 'সক্রিয় করুন' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.newsletter.destroy', $sub->id) }}" method="POST" onsubmit="return confirm('আপনি কি এই সাবস্ক্রাইবার মুছে ফেলতে চান?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-16 text-center text-slate-500">
                                <div class="space-y-2">
                                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                                        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                    </div>
                                    <p class="font-bold text-sm">কোনো সাবস্ক্রাইবার পাওয়া যায়নি</p>
                                    <p class="text-xs text-slate-400">ভিজিটররা ওয়েবসাইটে তাদের ইমেইল দিয়ে সাবস্ক্রাইব করলে এখানে তালিকাভুক্ত হবে।</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($subscribers->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $subscribers->links() }}
            </div>
            @endif
        </div>

    </div>

    <!-- TAB 2: BROADCAST EMAIL COMPOSER -->
    <div x-show="activeTab === 'broadcast'" class="space-y-8" x-cloak>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Broadcast Form (2 Cols) -->
            <div class="lg:col-span-2 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm space-y-6">
                <div>
                    <h3 class="font-heading font-black text-xl text-slate-900">
                        নতুন ইমেইল ক্যাম্পেইন তৈরি ও প্রেরণ
                    </h3>
                    <p class="text-xs text-slate-500">
                        আপনার সমস্ত সাবস্ক্রাইবার বা রেজিস্টার্ড স্টুডেন্টদের একসাথে আকর্ষণীয় ইমেইল বার্তা পাঠান।
                    </p>
                </div>

                <form action="{{ route('admin.newsletter.broadcast') }}" method="POST" class="space-y-6" x-data="{ target: 'all_subscribers' }">
                    @csrf

                    <!-- Target Group Selection -->
                    <div class="space-y-2">
                        <label class="block text-xs font-black uppercase text-slate-700">প্রাপক নির্বাচন করুন (Target Audience) *</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            
                            <label :class="target === 'all_subscribers' ? 'border-pink-500 bg-pink-50/50' : 'border-slate-200 hover:border-slate-300 bg-white'" 
                                   class="p-4 rounded-2xl border-2 cursor-pointer transition-all flex items-start gap-3">
                                <input type="radio" name="target_group" value="all_subscribers" x-model="target" class="mt-1 text-pink-600 focus:ring-pink-500">
                                <div>
                                    <div class="font-bold text-xs text-slate-900">সকল সাবস্ক্রাইবার</div>
                                    <div class="text-[11px] text-slate-500">নিউজলেটার লিস্ট ({{ $stats['active_subscribers'] }} Recipients)</div>
                                </div>
                            </label>

                            <label :class="target === 'all_users' ? 'border-pink-500 bg-pink-50/50' : 'border-slate-200 hover:border-slate-300 bg-white'" 
                                   class="p-4 rounded-2xl border-2 cursor-pointer transition-all flex items-start gap-3">
                                <input type="radio" name="target_group" value="all_users" x-model="target" class="mt-1 text-pink-600 focus:ring-pink-500">
                                <div>
                                    <div class="font-bold text-xs text-slate-900">সকল স্টুডেন্ট ও ইউজার</div>
                                    <div class="text-[11px] text-slate-500">রেজিস্টার্ড পোর্টাল অ্যাকাউন্ট ({{ $stats['registered_users'] }} Recipients)</div>
                                </div>
                            </label>

                            <label :class="target === 'both' ? 'border-pink-500 bg-pink-50/50' : 'border-slate-200 hover:border-slate-300 bg-white'" 
                                   class="p-4 rounded-2xl border-2 cursor-pointer transition-all flex items-start gap-3">
                                <input type="radio" name="target_group" value="both" x-model="target" class="mt-1 text-pink-600 focus:ring-pink-500">
                                <div>
                                    <div class="font-bold text-xs text-slate-900">উভয় গ্রুপ (সবাইকে)</div>
                                    <div class="text-[11px] text-slate-500">সাবস্ক্রাইবার + স্টুডেন্ট ({{ $stats['total_reach'] }} Recipients)</div>
                                </div>
                            </label>

                            <label :class="target === 'custom' ? 'border-pink-500 bg-pink-50/50' : 'border-slate-200 hover:border-slate-300 bg-white'" 
                                   class="p-4 rounded-2xl border-2 cursor-pointer transition-all flex items-start gap-3">
                                <input type="radio" name="target_group" value="custom" x-model="target" class="mt-1 text-pink-600 focus:ring-pink-500">
                                <div>
                                    <div class="font-bold text-xs text-slate-900">নির্দিষ্ট টেস্ট ইমেইল</div>
                                    <div class="text-[11px] text-slate-500">পরীক্ষামূলক একক প্রেরণ</div>
                                </div>
                            </label>

                        </div>
                    </div>

                    <!-- Custom Single Email Input (Conditional) -->
                    <div x-show="target === 'custom'" x-cloak class="space-y-1.5">
                        <label class="block text-xs font-black uppercase text-slate-700">টেস্ট ইমেইল এড্রেস *</label>
                        <input type="email" name="custom_email" 
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 text-xs text-slate-900 focus:outline-none focus:border-pink-500">
                    </div>

                    <!-- Subject Line -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-black uppercase text-slate-700">ইমেইল সাবজেক্ট (Subject Line) *</label>
                        <input type="text" name="subject" required 
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 text-xs font-medium text-slate-900 focus:outline-none focus:border-pink-500">
                    </div>

                    <!-- Email Body / Content -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-black uppercase text-slate-700">ইমেইলের মূল বিষয়বস্তু (Email Content) *</label>
                            <span class="text-[10px] text-slate-400">Plain text বা HTML ট্যাগ ব্যবহারযোগ্য</span>
                        </div>
                        <textarea name="content" rows="10" required 
                                  class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-xs text-slate-900 leading-relaxed focus:outline-none focus:border-pink-500 font-sans"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" 
                                onclick="return confirm('আপনি কি নিশ্চিতভাবে এই ইমেইল ব্রডকাস্ট পাঠাতে চান?')" 
                                class="w-full sm:w-auto px-8 py-3.5 rounded-full bg-gradient-to-r from-[#E11D74] to-[#FFB800] hover:brightness-110 text-white font-black text-xs shadow-xl shadow-pink-500/25 transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            <span>ইমেইল ব্রডকাস্ট প্রেরণ করুন (Send via Brevo SMTP)</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Email Tips & Brevo Status (1 Col) -->
            <div class="space-y-6">
                
                <!-- Brevo SMTP Connection Status Card -->
                <div class="bg-slate-900 text-white rounded-3xl p-6 border border-slate-800 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-black uppercase tracking-wider text-pink-400">SMTP Gateway</span>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] font-bold">Connected</span>
                    </div>

                    <div class="space-y-1">
                        <h4 class="font-bold text-sm text-white">Brevo SMTP Relay</h4>
                        <p class="text-xs text-slate-400 font-mono">smtp-relay.brevo.com:587</p>
                    </div>

                    <div class="pt-3 border-t border-slate-800 flex items-center justify-between text-xs">
                        <span class="text-slate-400">যেকোনো সময় সেটিংস আপডেট করুন:</span>
                        <a href="{{ route('admin.mail.index') }}" class="text-pink-400 font-bold hover:underline">
                            কনফিগার →
                        </a>
                    </div>
                </div>

                <!-- Best Practice Guidelines -->
                <div class="bg-amber-50/70 border border-amber-200/80 rounded-3xl p-6 space-y-3">
                    <h4 class="font-heading font-black text-xs uppercase text-amber-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                        <span>মার্কেটিং ও ইনবক্স ডেলিভারি টিপস</span>
                    </h4>
                    <ul class="text-xs text-amber-800/90 space-y-2 leading-relaxed list-disc list-inside">
                        <li>স্প্যামিং এড়াতে আকর্ষণীয় কিন্তু জেনুইন সাবজেক্ট লিখুন।</li>
                        <li>খুব বড় ক্যাপিটাল লেটার বা অতিরিক্ত বিস্ময়সূচক চিহ্ন (!!!) পরিহার করুন।</li>
                        <li>বড় কোনো ক্যাম্পেইন পাঠানোর আগে প্রথমে <strong>"নির্দিষ্ট টেস্ট ইমেইল"</strong> সিলেক্ট করে নিজের ইনবক্সে পাঠিয়ে দেখে নিন।</li>
                    </ul>
                </div>

            </div>

        </div>

        <!-- Recent Broadcast Campaigns Table -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden space-y-4 p-6">
            <h3 class="font-heading font-black text-lg text-slate-900">
                পূর্বে প্রেরিত ক্যাম্পেইন হিস্টোরি (Campaign Logs)
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-black uppercase tracking-wider text-slate-500">
                            <th class="py-3 px-4">তারিখ ও সময়</th>
                            <th class="py-3 px-4">সাবজেক্ট</th>
                            <th class="py-3 px-4">টার্গেট গ্রুপ</th>
                            <th class="py-3 px-4">সফল প্রাপক</th>
                            <th class="py-3 px-4">প্রেরক</th>
                            <th class="py-3 px-4">স্ট্যাটাস</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($campaigns as $camp)
                        <tr class="hover:bg-slate-50/60">
                            <td class="py-3 px-4 font-mono text-slate-500">
                                {{ $camp->created_at->format('d M, Y h:i A') }}
                            </td>
                            <td class="py-3 px-4 font-bold text-slate-900">
                                {{ $camp->subject }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                                    {{ $camp->target_group }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-mono font-bold text-emerald-600">
                                {{ $camp->recipients_count }} জন
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ $camp->sender->name ?? 'Admin' }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                    {{ ucfirst($camp->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-xs text-slate-400">
                                পূর্বে কোনো ব্রডকাস্ট ইমেইল ক্যাম্পেইন পাঠানো হয়নি।
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection
