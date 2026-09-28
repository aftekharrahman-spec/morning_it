@extends('layouts.admin')

@section('title', 'Agency Services Manager')

@section('content')
<div class="space-y-6" x-data="{
    createModal: false,
    editModal: false,
    currentService: null,
    openEdit(service) {
        this.currentService = service;
        this.editModal = true;
    }
}">

    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs">
        <div>
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-pink-600 to-rose-500 text-white flex items-center justify-center font-bold shadow-sm shadow-pink-500/25">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div>
                    <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-slate-900">
                        এজেন্সি সার্ভিস ক্যাটালগ ও কন্টেন্ট ম্যানেজার
                    </h1>
                    <p class="text-xs text-slate-500">পাবলিক সার্ভিস পেজের (Website Services) সব সার্ভিস ডাইনামিকভাবে তৈরি, এডিট ও পরিবর্তন করুন</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('services') }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>লাইভ পেজ দেখুন</span>
            </a>

            <button @click="createModal = true" type="button"
                    class="px-5 py-2.5 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white text-xs font-extrabold shadow-md shadow-pink-500/25 transition-all flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>+ নতুন সার্ভিস যোগ করুন</span>
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center justify-between">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('success') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-emerald-700">&times;</button>
    </div>
    @endif

    <!-- 3 Quick Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">মোট সার্ভিস</p>
                <p class="text-2xl font-black text-slate-900">{{ $stats['total'] }}টি</p>
            </div>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider">সক্রিয় / লাইভ</p>
                <p class="text-2xl font-black text-slate-900">{{ $stats['active'] }}টি</p>
            </div>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-amber-600 uppercase tracking-wider">ফিচার্ড / হাইলাইটেড</p>
                <p class="text-2xl font-black text-slate-900">{{ $stats['featured'] }}টি</p>
            </div>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-rose-600 uppercase tracking-wider">ড্রাফট / নিষ্ক্রিয়</p>
                <p class="text-2xl font-black text-slate-900">{{ $stats['inactive'] }}টি</p>
            </div>
        </div>
    </div>

    <!-- Services Table List -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/80 bg-slate-50/70 text-[11px] font-black uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-5">ক্রম</th>
                        <th class="py-3.5 px-5">সার্ভিসের নাম ও ব্যাজ</th>
                        <th class="py-3.5 px-5">রেটিং ও রিভিউ</th>
                        <th class="py-3.5 px-5">সংক্ষিপ্ত বিবরণ</th>
                        <th class="py-3.5 px-5">ডেলিভারেবলস / ফিচার</th>
                        <th class="py-3.5 px-5">স্টার্টিং প্রাইস</th>
                        <th class="py-3.5 px-5">স্ট্যাটাস</th>
                        <th class="py-3.5 px-5 text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($services as $srv)
                    <tr class="hover:bg-slate-50/50 transition-colors {{ !$srv->is_active ? 'opacity-60 bg-slate-50/30' : '' }}">
                        
                        <!-- Order # -->
                        <td class="py-4 px-5 align-top font-bold text-slate-400 font-mono">
                            #{{ $srv->sort_order }}
                        </td>

                        <!-- Title & Badge -->
                        <td class="py-4 px-5 align-top space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-slate-900 text-sm block">
                                    {{ $srv->title }}
                                </span>
                                @if($srv->is_featured)
                                    <span class="px-2 py-0.2 rounded-full text-[9px] font-extrabold bg-amber-100 text-amber-900">Featured</span>
                                @endif
                            </div>
                            @if($srv->english_title)
                                <p class="text-[11px] text-slate-400 font-medium">{{ $srv->english_title }}</p>
                            @endif
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $srv->getBadgeClass() }}">
                                {{ $srv->badge_text }}
                            </span>
                        </td>

                        <!-- Rating & Reviews -->
                        <td class="py-4 px-5 align-top whitespace-nowrap">
                            <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-900 font-bold text-xs">
                                <svg class="w-3.5 h-3.5 text-amber-500 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span>{{ number_format($srv->rating ?? 5.0, 1) }}</span>
                                <span class="text-[10px] text-amber-700 font-medium">({{ $srv->reviews_count ?? '২৮+ রিভিউ' }})</span>
                            </div>
                        </td>

                        <!-- Tagline -->
                        <td class="py-4 px-5 align-top max-w-xs">
                            <p class="text-[11px] text-slate-600 line-clamp-2 leading-relaxed">
                                {{ $srv->tagline }}
                            </p>
                        </td>

                        <!-- Features -->
                        <td class="py-4 px-5 align-top">
                            @if($srv->features && is_array($srv->features))
                                <ul class="space-y-1 text-[11px] text-slate-700">
                                    @foreach(array_slice($srv->features, 0, 3) as $f)
                                        <li class="flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-pink-500 shrink-0"></span>
                                            <span class="truncate max-w-[200px]">{{ $f }}</span>
                                        </li>
                                    @endforeach
                                    @if(count($srv->features) > 3)
                                        <li class="text-[10px] text-slate-400">+ আরও {{ count($srv->features) - 3 }}টি</li>
                                    @endif
                                </ul>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>

                        <!-- Price -->
                        <td class="py-4 px-5 align-top">
                            <span class="font-extrabold text-slate-800 text-xs bg-slate-100 px-2 py-1 rounded-md">
                                {{ $srv->starting_price ?: 'কাস্টম কোটেশন' }}
                            </span>
                        </td>

                        <!-- Active Toggle -->
                        <td class="py-4 px-5 align-top">
                            <form action="{{ route('admin.agency-services.toggle', $srv->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold transition-all {{ $srv->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 border border-slate-200 hover:bg-slate-200' }}">
                                    <span class="w-2 h-2 rounded-full {{ $srv->is_active ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400' }}"></span>
                                    <span>{{ $srv->is_active ? 'লাইভ (Active)' : 'লুকানো (Hidden)' }}</span>
                                </button>
                            </form>
                        </td>

                        <!-- Actions -->
                        <td class="py-4 px-5 align-top text-right space-x-2">
                            <button @click="openEdit({{ json_encode($srv) }})" type="button"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-pink-100 text-slate-700 hover:text-pink-700 text-xs font-bold transition-colors cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                <span>এডিট</span>
                            </button>

                            <form action="{{ route('admin.agency-services.destroy', $srv->id) }}" method="POST" class="inline" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই সার্ভিসটি মুছে ফেলতে চান?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400 text-xs">
                            <p class="font-bold text-slate-600 text-sm">কোনো সার্ভিস পাওয়া যায়নি</p>
                            <p class="text-xs text-slate-400 mt-1">উপরের "+ নতুন সার্ভিস যোগ করুন" বাটনে ক্লিক করে নতুন সার্ভিস যোগ করুন।</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ADD SERVICE MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 border border-slate-200 shadow-2xl space-y-6 max-h-[90vh] overflow-y-auto">
            
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-pink-100 text-pink-700 flex items-center justify-center font-bold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900">নতুন এজেন্সি সার্ভিস যোগ করুন</h3>
                </div>
                <button @click="createModal = false" type="button" class="text-slate-400 hover:text-slate-700 text-lg font-bold">&times;</button>
            </div>

            <form action="{{ route('admin.agency-services.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">সার্ভিসের শিরোনাম (বাংলা) *</label>
                        <input type="text" name="title" required placeholder="যেমন: ওয়েবসাইট ও সফটওয়্যার ডেভেলপমেন্ট"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">ইংরেজি সাবটাইটেল</label>
                        <input type="text" name="english_title" placeholder="যেমন: Web & Software Development"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">ব্যাজ টেক্সট</label>
                        <input type="text" name="badge_text" value="স্পেশালাইজড সার্ভিস"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">কালার থিম</label>
                        <select name="badge_color" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                            <option value="pink">Pink (গোলাপী)</option>
                            <option value="blue">Blue (নীল)</option>
                            <option value="purple">Purple (বেগুনি)</option>
                            <option value="rose">Rose (লালচে)</option>
                            <option value="amber">Amber (হলুদ)</option>
                            <option value="emerald">Emerald (সবুজ)</option>
                            <option value="indigo">Indigo (গাঢ় নীল)</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">আইকন টাইপ</label>
                        <select name="icon_key" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                            <option value="web">Web / Coding</option>
                            <option value="design">UI/UX & Graphics</option>
                            <option value="logo">Logo & Identity</option>
                            <option value="marketing">Digital Marketing</option>
                            <option value="video">Video Editing</option>
                            <option value="audio">Voice / Audio</option>
                            <option value="content">Content & English</option>
                            <option value="custom">Custom Tool</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="font-bold text-slate-700">সংক্ষিপ্ত বিবরণ / ট্যাগলাইন *</label>
                    <textarea name="tagline" rows="3" required placeholder="এই সার্ভিসটি ক্লায়েন্টের কী ধরণের ব্যবসায়িক সমস্যা সমাধান করে..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none"></textarea>
                </div>

                <div class="space-y-1.5">
                    <label class="font-bold text-slate-700">
                        মূল ফিচার ও ডেলিভারেবলস
                        <span class="text-[10px] text-slate-400 font-normal">(প্রতি লাইনে ১টি করে ৩-৪টি পয়েন্ট লিখুন)</span>
                    </label>
                    <textarea name="features_text" rows="4" placeholder="১০০% রেস্পন্সিভ ও আল্ট্রাফাস্ট ওয়েবসাইট&#10;অ্যাডমিন ড্যাশবোর্ড ও কন্টেন্ট ম্যানেজমেন্ট&#10;পেমেন্ট গেটওয়ে ও কাস্টম API ইন্টিগ্রেশন"
                              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-mono text-[11px]"></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">রেটিং স্কোর (Rating 1.0 - 5.0)</label>
                        <input type="number" step="0.1" min="1" max="5" name="rating" value="5.0"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">রিভিউ সংখ্যা / সন্তুষ্টি টেক্সট</label>
                        <input type="text" name="reviews_count" value="২৮+ ক্লায়েন্ট রিভিউ" placeholder="যেমন: ২৮+ ক্লায়েন্ট রিভিউ বা 100% Satisfied"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">স্টার্টিং প্রাইস (ঐচ্ছিক)</label>
                        <input type="text" name="starting_price" placeholder="যেমন: ৳ ১০,০০০+"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">প্রদর্শন ক্রম (Sort Order)</label>
                        <input type="number" name="sort_order" value="{{ (App\Models\AgencyService::max('sort_order') ?? 0) + 1 }}"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                    </div>
                </div>

                <div class="flex items-center gap-6 pt-2">
                    <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                        <input type="checkbox" name="is_featured" value="1" class="w-4 h-4 rounded text-pink-600 focus:ring-pink-500">
                        <span>ফিচার্ড ও মোস্ট পপুলার হিসেবে হাইলাইট করুন</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500">
                        <span>সরাসরি ওয়েবসাইটে লাইভ করুন (Active)</span>
                    </label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button @click="createModal = false" type="button" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200 transition-colors">
                        বাতিল
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-bold shadow-md shadow-pink-500/20 transition-all">
                        সার্ভিস সেভ ও পাবলিশ করুন
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- EDIT SERVICE MODAL -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 border border-slate-200 shadow-2xl space-y-6 max-h-[90vh] overflow-y-auto">
            
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    </div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900">সার্ভিস এডিট করুন</h3>
                </div>
                <button @click="editModal = false" type="button" class="text-slate-400 hover:text-slate-700 text-lg font-bold">&times;</button>
            </div>

            <template x-if="currentService">
                <form :action="'{{ url('admin/agency-services') }}/' + currentService.id" method="POST" class="space-y-4 text-xs">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">সার্ভিসের শিরোনাম (বাংলা) *</label>
                            <input type="text" name="title" x-model="currentService.title" required
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">ইংরেজি সাবটাইটেল</label>
                            <input type="text" name="english_title" x-model="currentService.english_title"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">ব্যাজ টেক্সট</label>
                            <input type="text" name="badge_text" x-model="currentService.badge_text"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">কালার থিম</label>
                            <select name="badge_color" x-model="currentService.badge_color" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                                <option value="pink">Pink (গোলাপী)</option>
                                <option value="blue">Blue (নীল)</option>
                                <option value="purple">Purple (বেগুনি)</option>
                                <option value="rose">Rose (লালচে)</option>
                                <option value="amber">Amber (হলুদ)</option>
                                <option value="emerald">Emerald (সবুজ)</option>
                                <option value="indigo">Indigo (গাঢ় নীল)</option>
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">আইকন টাইপ</label>
                            <select name="icon_key" x-model="currentService.icon_key" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                                <option value="web">Web / Coding</option>
                                <option value="design">UI/UX & Graphics</option>
                                <option value="logo">Logo & Identity</option>
                                <option value="marketing">Digital Marketing</option>
                                <option value="video">Video Editing</option>
                                <option value="audio">Voice / Audio</option>
                                <option value="content">Content & English</option>
                                <option value="custom">Custom Tool</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">সংক্ষিপ্ত বিবরণ / ট্যাগলাইন *</label>
                        <textarea name="tagline" x-model="currentService.tagline" rows="3" required
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none"></textarea>
                    </div>

                    <div class="space-y-1.5">
                        <label class="font-bold text-slate-700">
                            মূল ফিচার ও ডেলিভারেবলস
                            <span class="text-[10px] text-slate-400 font-normal">(প্রতি লাইনে ১টি করে পয়েন্ট লিখুন)</span>
                        </label>
                        <textarea name="features_text" :value="Array.isArray(currentService.features) ? currentService.features.join('\n') : currentService.features" rows="4"
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-mono text-[11px]"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">রেটিং স্কোর (Rating 1.0 - 5.0)</label>
                            <input type="number" step="0.1" min="1" max="5" name="rating" x-model="currentService.rating"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none font-bold">
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">রিভিউ সংখ্যা / সন্তুষ্টি টেক্সট</label>
                            <input type="text" name="reviews_count" x-model="currentService.reviews_count" placeholder="যেমন: ২৮+ ক্লায়েন্ট রিভিউ"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">স্টার্টিং প্রাইস</label>
                            <input type="text" name="starting_price" x-model="currentService.starting_price"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-700">প্রদর্শন ক্রম (Sort Order)</label>
                            <input type="number" name="sort_order" x-model="currentService.sort_order"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <div class="flex items-center gap-6 pt-2">
                        <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                            <input type="checkbox" name="is_featured" value="1" :checked="currentService.is_featured" class="w-4 h-4 rounded text-pink-600 focus:ring-pink-500">
                            <span>ফিচার্ড ও মোস্ট পপুলার হিসেবে হাইলাইট করুন</span>
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                            <input type="checkbox" name="is_active" value="1" :checked="currentService.is_active" class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500">
                            <span>সরাসরি ওয়েবসাইটে লাইভ করুন (Active)</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <button @click="editModal = false" type="button" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200 transition-colors">
                            বাতিল
                        </button>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-bold shadow-md shadow-pink-500/20 transition-all">
                            পরিবর্তন সেভ করুন
                        </button>
                    </div>
                </form>
            </template>

        </div>
    </div>

</div>
@endsection
