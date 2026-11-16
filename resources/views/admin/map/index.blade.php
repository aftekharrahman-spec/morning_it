@extends('layouts.admin')

@section('title', 'Campus Map & Location Studio — Morning-IT Admin')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<style>
    .leaflet-container {
        font-family: 'Plus Jakarta Sans', 'Hind Siliguri', sans-serif !important;
        z-index: 10 !important;
    }
</style>
@endpush

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="adminMapStudio()">

    <!-- Studio Header -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <div class="space-y-1.5">
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider">
                <a href="{{ route('admin.content.index') }}" class="hover:text-pink-600 transition-colors">Admin CMS</a>
                <span>/</span>
                <span class="text-pink-600">Interactive Map &amp; Location Studio</span>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">Campus Map &amp; Location Control</h1>
                <span class="px-3 py-1 rounded-full text-[11px] font-black"
                      :class="enabled ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600'"
                      x-text="enabled ? '● Live on Contact Page' : '○ Hidden from Public'"></span>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 max-w-2xl">
                ম্যাপে সরাসরি ক্লিক/পিন ড্র্যাগ করে, ঠিকানা সার্চ করে অথবা যেকোনো Google Maps শেয়ার লিংক/Iframe পেস্ট করে কন্টাক্ট পেজের ম্যাপ লোকেশন প্রফেশনালি পরিবর্তন করুন।
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('contact') }}#campus-map" target="_blank" rel="noopener noreferrer"
               class="px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-extrabold text-xs transition-all flex items-center gap-2 border border-slate-200">
                <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>কন্টাক্ট পেজে লাইভ ম্যাপ দেখুন ↗</span>
            </a>
        </div>
    </div>

    <form action="{{ route('admin.map.update') }}" method="POST" class="space-y-6">
        @csrf
        <input type="hidden" name="contact_map_enabled" :value="enabled ? '1' : '0'">
        <input type="hidden" name="input_mode" :value="inputMode">
        <input type="hidden" name="raw_map_input" :value="rawMapInput">
        <input type="hidden" name="contact_map_directions_url" :value="directionsUrl">

        <!-- Main Workspace Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Left Column: Interactive Map Pin Picker + Smart Link Parser (7 Cols) -->
            <div class="lg:col-span-7 bg-white rounded-3xl border-2 border-slate-200/90 shadow-sm p-6 sm:p-7 space-y-5">

                <!-- Quick Campus / City Presets -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-black uppercase tracking-wider text-slate-500">কুইক লোকেশন প্রিসেট (১-ক্লিক সেট):</span>
                        <span class="text-[11px] font-mono font-bold text-pink-600" x-text="`Pin: ${lat}, ${lng} • Zoom ${zoom}`"></span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($presets as $preset)
                        <button type="button"
                                @click='applyPreset(@json($preset))'
                                class="px-3 py-1.5 rounded-xl bg-slate-50 hover:bg-pink-50 border border-slate-200 hover:border-pink-300 text-slate-700 hover:text-pink-700 text-[11px] font-bold transition-all cursor-pointer">
                            📍 {{ $preset['name'] }}
                        </button>
                        @endforeach
                    </div>
                </div>

                <!-- Control Method Tabs -->
                <div class="flex flex-wrap gap-2 p-1.5 rounded-2xl bg-slate-100 border border-slate-200/80 text-xs font-bold">
                    <button type="button" @click="activePanel = 'picker'"
                            :class="activePanel === 'picker' ? 'bg-white text-pink-600 shadow-sm border border-slate-200/70' : 'text-slate-600 hover:text-slate-900'"
                            class="px-4 py-2 rounded-xl transition-all cursor-pointer flex items-center gap-1.5">
                        <span>🗺️ ম্যাপ পিন ও সার্চ পিকার</span>
                    </button>
                    <button type="button" @click="activePanel = 'smart_link'"
                            :class="activePanel === 'smart_link' ? 'bg-white text-pink-600 shadow-sm border border-slate-200/70' : 'text-slate-600 hover:text-slate-900'"
                            class="px-4 py-2 rounded-xl transition-all cursor-pointer flex items-center gap-1.5">
                        <span>🔗 Google Maps লিংক / Embed পেস্ট</span>
                    </button>
                </div>

                <!-- Panel 1: Interactive Map Picker & Address Geocoding -->
                <div x-show="activePanel === 'picker'" class="space-y-4">

                    <!-- Place Search Bar + GPS Locator -->
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <div class="relative flex-1">
                            <input type="text"
                                   x-model="searchText"
                                   @keydown.enter.prevent="searchAddress()"
                                   placeholder="জায়গার নাম লিখুন (যেমন: Chapainawabganj Sadar, New Market...)"
                                   class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 focus:border-pink-500 text-xs font-semibold text-slate-800 outline-none bg-slate-50/70 focus:bg-white">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <button type="button" @click="searchAddress()" :disabled="searching"
                                class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-pink-600 text-white text-xs font-black transition-colors cursor-pointer whitespace-nowrap disabled:opacity-60">
                            <span x-text="searching ? 'খুঁজছি...' : 'লোকেশন খুঁজুন'"></span>
                        </button>
                        <button type="button" @click="useCurrentGps()" :disabled="locating"
                                title="আমার বর্তমান GPS লোকেশন নিন"
                                class="px-3.5 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 text-xs font-black transition-colors cursor-pointer whitespace-nowrap">
                            <span x-text="locating ? 'GPS...' : '📡 আমার GPS'"></span>
                        </button>
                    </div>

                    <!-- Search Result Suggestions -->
                    <template x-if="searchResults.length > 0">
                        <div class="p-3 rounded-2xl bg-pink-50/70 border border-pink-200 space-y-1.5">
                            <div class="flex items-center justify-between text-[11px] font-black text-pink-700">
                                <span>সার্চ ফলাফল (যেকোনো একটি ক্লিক করে ম্যাপে সেট করুন):</span>
                                <button type="button" @click="searchResults = []" class="text-slate-500 hover:text-slate-800">✕</button>
                            </div>
                            <div class="space-y-1 max-h-40 overflow-y-auto">
                                <template x-for="(item, idx) in searchResults" :key="idx">
                                    <button type="button" @click="pickSearchResult(item)"
                                            class="w-full text-left px-3 py-2 rounded-xl bg-white hover:bg-pink-100/70 border border-pink-100 text-xs font-semibold text-slate-800 flex items-center justify-between gap-2 cursor-pointer transition-colors">
                                        <span class="truncate" x-text="'📍 ' + item.display_name"></span>
                                        <span class="text-[10px] font-mono text-slate-400 shrink-0" x-text="Number(item.lat).toFixed(4) + ', ' + Number(item.lon).toFixed(4)"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>

                    <template x-if="searchMessage">
                        <p class="text-[11px] font-bold text-slate-600 bg-slate-50 border border-slate-200 px-3 py-2 rounded-xl" x-text="searchMessage"></p>
                    </template>

                    <!-- Interactive Leaflet Pin Picker Map -->
                    <div class="relative rounded-2xl overflow-hidden border-2 border-slate-200 bg-slate-100">
                        <div id="adminLeafletMap" class="w-full h-[330px]"></div>
                        <div class="bg-slate-900/90 text-white px-3.5 py-2 text-[11px] font-semibold flex flex-wrap items-center justify-between gap-2">
                            <span>💡 ম্যাপের যেকোনো জায়গায় ক্লিক করুন অথবা নীল/গোলাপি পিনটি টেনে সঠিক বিল্ডিংয়ের ওপর বসান।</span>
                            <button type="button" @click="applyQueryTextOnly()"
                                    class="text-pink-300 hover:text-pink-200 underline font-bold cursor-pointer">
                                শুধু ঠিকানা টেক্সট দিয়ে গুগল ম্যাপে দেখান
                            </button>
                        </div>
                    </div>

                    <!-- Coordinates + Query + Zoom + Map Style Controls -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-1">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Latitude (অক্ষাংশ)</label>
                            <input type="number" step="0.000001" name="contact_map_lat" x-model="lat"
                                   @change="onManualCoordinateChange()"
                                   class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-mono font-bold text-slate-800 bg-slate-50 outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Longitude (দ্রাঘিমাংশ)</label>
                            <input type="number" step="0.000001" name="contact_map_lng" x-model="lng"
                                   @change="onManualCoordinateChange()"
                                   class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-mono font-bold text-slate-800 bg-slate-50 outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Zoom Level (<span x-text="zoom"></span>x)</label>
                            <input type="range" min="10" max="20" name="contact_map_zoom" x-model="zoom"
                                   @input="onZoomOrTypeChange()"
                                   class="w-full accent-[#E11D74] mt-2 cursor-pointer">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Map View Style</label>
                            <select name="contact_map_type" x-model="mapType" @change="onZoomOrTypeChange()"
                                    class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-bold text-slate-800 bg-slate-50 outline-none">
                                <option value="roadmap">🗺️ Standard Road Map</option>
                                <option value="satellite">🛰️ Satellite / Aerial View</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">গুগল ম্যাপ লোকেশন লেবেল / কুয়েরি (Place Name / Search Query)</label>
                        <input type="text" name="contact_map_query" x-model="queryText"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-semibold text-slate-800 bg-slate-50 outline-none"
                               placeholder="e.g. Chapainawabganj Sadar, Rajshahi, Bangladesh">
                    </div>
                </div>

                <!-- Panel 2: Smart Google Maps Link / Embed Code Extractor -->
                <div x-show="activePanel === 'smart_link'" x-cloak class="space-y-4">
                    <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200 space-y-2">
                        <h3 class="text-xs font-black text-blue-900">যেকোনো Google Maps লিংক বা Embed HTML পেস্ট করুন</h3>
                        <p class="text-[11px] text-blue-800 leading-relaxed">
                            Google Maps থেকে <strong>Share Link</strong> (যেমন: <code>https://www.google.com/maps/place/.../@24.5965,88.2775,17z</code>), সম্পূর্ণ <code>&lt;iframe src="..."&gt;</code> কোড অথবা শুধু কোঅর্ডিনেট (<code>24.5965, 88.2775</code>) পেস্ট করে নিচের বাটনে ক্লিক করুন — সিস্টেম স্বয়ংক্রিয়ভাবে প্রফেশনাল এমবেড ও ডিরেকশন লিংক তৈরি করে দেবে।
                        </p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Google Maps Share URL / Embed Code / Coordinates</label>
                        <textarea x-model="smartPasteText" rows="4"
                                  placeholder='<iframe src="https://www.google.com/maps/embed?pb=..." width="600" height="450"></iframe> অথবা https://www.google.com/maps/place/.../@24.5965,88.2775,17z'
                                  class="w-full px-4 py-3 rounded-2xl border-2 border-slate-200 focus:border-pink-500 font-mono text-xs text-slate-800 bg-slate-50 focus:bg-white outline-none"></textarea>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <button type="button" @click="extractAndApplyLink()" :disabled="parsing"
                                class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#E11D74] to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white text-xs font-black shadow-md shadow-pink-500/20 cursor-pointer disabled:opacity-60">
                            <span x-text="parsing ? 'এক্সট্র্যাক্ট হচ্ছে...' : '⚡ স্মার্ট কনভার্ট ও প্রিভিউ আপডেট করুন'"></span>
                        </button>
                        <span class="text-[11px] font-bold text-emerald-700" x-show="parseNotice" x-text="parseNotice"></span>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-1.5 text-[11px]">
                        <div class="font-bold text-slate-700">বর্তমান সক্রিয় Embed URL:</div>
                        <div class="font-mono text-slate-500 break-all" x-text="embedPreviewUrl"></div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Campus Card Info, Visibility & Customization (5 Cols) -->
            <div class="lg:col-span-5 bg-white rounded-3xl border-2 border-slate-200/90 shadow-sm p-6 sm:p-7 space-y-5">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="font-heading font-black text-lg text-slate-950">ক্যাম্পাস কার্ড ও ডিসপ্লে সেটিংস</h2>
                        <p class="text-[11px] text-slate-500">কন্টাক্ট পেজের ম্যাপের বাম পাশের তথ্য কাস্টমাইজ করুন</p>
                    </div>

                    <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                        <span class="text-xs font-black" :class="enabled ? 'text-emerald-700' : 'text-slate-400'" x-text="enabled ? 'Active' : 'Hidden'"></span>
                        <button type="button" @click="enabled = !enabled" role="switch" :aria-checked="enabled"
                                class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200"
                                :class="enabled ? 'bg-emerald-500' : 'bg-slate-300'">
                            <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow transition duration-200"
                                  :class="enabled ? 'translate-x-5' : 'translate-x-0'"></span>
                        </button>
                    </label>
                </div>

                <div class="space-y-3.5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">টপ ব্যাজ টেক্সট (Badge)</label>
                            <input type="text" name="contact_map_badge" x-model="badge"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-bold text-slate-800 bg-slate-50/70 focus:bg-white outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">ডিরেকশন বাটন টেক্সট</label>
                            <input type="text" name="contact_map_btn_text" x-model="btnText"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-bold text-slate-800 bg-slate-50/70 focus:bg-white outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">ম্যাপ সেকশন শিরোনাম (Title)</label>
                        <input type="text" name="contact_map_title" x-model="title"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-bold text-slate-800 bg-slate-50/70 focus:bg-white outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">ল্যান্ডমার্ক ও চেনার উপায় (Campus Landmark)</label>
                        <textarea name="contact_map_landmark" x-model="landmark" rows="2"
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-medium text-slate-800 bg-slate-50/70 focus:bg-white outline-none"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">ক্যাম্পাস ঠিকানা (Site Address)</label>
                        <input type="text" name="site_address" x-model="address"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-semibold text-slate-800 bg-slate-50/70 focus:bg-white outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">ভিজিটিং আওয়ার (Visiting Hours)</label>
                            <input type="text" name="contact_map_hours" x-model="hours"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-semibold text-slate-800 bg-slate-50/70 focus:bg-white outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">ক্যাম্পাস হটলাইন ফোন</label>
                            <input type="text" name="site_phone" x-model="phone"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-pink-500 text-xs font-bold text-slate-800 bg-slate-50/70 focus:bg-white outline-none">
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <button type="submit"
                            class="w-full py-3.5 px-6 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-sm shadow-xl shadow-pink-500/25 transition-all hover:scale-[1.01] flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>ক্যাম্পাস ম্যাপ ও লোকেশন সেভ করুন (Publish Live)</span>
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- Live Mirror Preview (Matches Public Contact Page 1:1) -->
    <div class="bg-white rounded-3xl border-2 border-slate-200/90 shadow-sm p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-pink-600">REAL-TIME GOOGLE MAPS PREVIEW</span>
                <h3 class="font-heading font-black text-base text-slate-950">কন্টাক্ট পেজে ভিজিটররা যেভাবে ম্যাপটি দেখতে পাবেন</h3>
            </div>
            <a :href="directionsUrl" target="_blank" rel="noopener noreferrer" class="text-xs font-black text-pink-600 hover:underline">
                টেস্ট ডিরেকশন লিংক খুলুন ↗
            </a>
        </div>

        <div class="rounded-3xl border border-slate-200 shadow-lg overflow-hidden grid grid-cols-1 lg:grid-cols-12 items-stretch"
             :class="!enabled ? 'opacity-50 grayscale' : ''">
            <div class="lg:col-span-4 bg-gradient-to-br from-[#0A1128] via-[#141E38] to-[#0A1128] text-white p-7 flex flex-col justify-between space-y-5">
                <div class="space-y-3">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-pink-500/20 border border-pink-500/40 text-pink-300 text-[10px] font-black uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span x-text="badge"></span>
                    </span>
                    <h4 class="font-heading font-black text-xl text-white leading-snug" x-text="title"></h4>
                    <p class="text-xs text-slate-300 leading-relaxed" x-text="landmark"></p>
                    <div class="space-y-2 pt-2 border-t border-white/10 text-[11px] text-slate-200">
                        <div>📍 <span x-text="address"></span></div>
                        <div>🕒 <span x-text="hours"></span></div>
                        <div>📞 <strong x-text="phone"></strong></div>
                    </div>
                </div>
                <span class="w-full inline-flex items-center justify-center px-5 py-3 rounded-xl bg-[#E11D74] text-white font-black text-xs" x-text="btnText"></span>
            </div>

            <div class="lg:col-span-8 min-h-[340px] bg-slate-100">
                <iframe :src="embedPreviewUrl"
                        class="w-full h-full min-h-[340px] border-0"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
function adminMapStudio() {
    return {
        enabled: {{ $mapConfig['enabled'] ? 'true' : 'false' }},
        activePanel: 'picker',
        inputMode: 'coordinates',

        badge: {!! json_encode($mapConfig['badge']) !!},
        title: {!! json_encode($mapConfig['title']) !!},
        landmark: {!! json_encode($mapConfig['landmark']) !!},
        address: {!! json_encode($mapConfig['address']) !!},
        hours: {!! json_encode($mapConfig['hours']) !!},
        phone: {!! json_encode($mapConfig['phone']) !!},
        btnText: {!! json_encode($mapConfig['btn_text']) !!},

        lat: {!! json_encode($mapConfig['latitude']) !!},
        lng: {!! json_encode($mapConfig['longitude']) !!},
        zoom: {{ (int) $mapConfig['zoom'] }},
        mapType: {!! json_encode($mapConfig['map_type']) !!},
        queryText: {!! json_encode($mapConfig['query']) !!},
        rawMapInput: {!! json_encode($mapConfig['embed_url']) !!},
        embedPreviewUrl: {!! json_encode($mapConfig['embed_url']) !!},
        directionsUrl: {!! json_encode($mapConfig['directions_url']) !!},

        searchText: {!! json_encode($mapConfig['query']) !!},
        searchResults: [],
        searchMessage: '',
        searching: false,
        locating: false,

        smartPasteText: '',
        parsing: false,
        parseNotice: '',

        leafletMap: null,
        leafletMarker: null,

        init() {
            this.$nextTick(() => this.initLeafletWithRetry(0));
        },

        initLeafletWithRetry(attempt) {
            if (typeof window.L === 'undefined') {
                if (attempt < 20) {
                    setTimeout(() => this.initLeafletWithRetry(attempt + 1), 250);
                }
                return;
            }
            const el = document.getElementById('adminLeafletMap');
            if (!el || this.leafletMap) return;

            const startLat = parseFloat(this.lat) || 24.5965;
            const startLng = parseFloat(this.lng) || 88.2775;

            this.leafletMap = window.L.map('adminLeafletMap').setView([startLat, startLng], parseInt(this.zoom, 10) || 15);

            window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(this.leafletMap);

            this.leafletMarker = window.L.marker([startLat, startLng], { draggable: true }).addTo(this.leafletMap);

            this.leafletMap.on('click', (e) => {
                this.setCoordinates(e.latlng.lat, e.latlng.lng, true);
            });

            this.leafletMarker.on('dragend', () => {
                const pos = this.leafletMarker.getLatLng();
                this.setCoordinates(pos.lat, pos.lng, true);
            });

            this.leafletMap.on('zoomend', () => {
                const z = this.leafletMap.getZoom();
                if (z >= 10 && z <= 20) {
                    this.zoom = z;
                    this.rebuildPreviewFromCurrentMode();
                }
            });
        },

        setCoordinates(newLat, newLng, panMap = false) {
            this.lat = Number(newLat).toFixed(6);
            this.lng = Number(newLng).toFixed(6);
            this.inputMode = 'coordinates';

            if (this.leafletMarker) {
                this.leafletMarker.setLatLng([parseFloat(this.lat), parseFloat(this.lng)]);
            }
            if (panMap && this.leafletMap) {
                this.leafletMap.panTo([parseFloat(this.lat), parseFloat(this.lng)]);
            }
            this.rebuildPreviewFromCurrentMode();
        },

        onManualCoordinateChange() {
            const nLat = parseFloat(this.lat);
            const nLng = parseFloat(this.lng);
            if (!isNaN(nLat) && !isNaN(nLng)) {
                this.inputMode = 'coordinates';
                if (this.leafletMarker && this.leafletMap) {
                    this.leafletMarker.setLatLng([nLat, nLng]);
                    this.leafletMap.setView([nLat, nLng], parseInt(this.zoom, 10) || 15);
                }
                this.rebuildPreviewFromCurrentMode();
            }
        },

        onZoomOrTypeChange() {
            if (this.leafletMap) {
                this.leafletMap.setZoom(parseInt(this.zoom, 10) || 15);
            }
            if (this.inputMode === 'embed') {
                this.inputMode = 'coordinates';
            }
            this.rebuildPreviewFromCurrentMode();
        },

        rebuildPreviewFromCurrentMode() {
            const t = this.mapType === 'satellite' ? 'k' : 'm';
            const z = Math.max(10, Math.min(20, parseInt(this.zoom, 10) || 15));

            if (this.inputMode === 'query' && this.queryText.trim()) {
                const qEnc = encodeURIComponent(this.queryText.trim());
                this.embedPreviewUrl = `https://maps.google.com/maps?q=${qEnc}&t=${t}&z=${z}&ie=UTF8&iwloc=&output=embed`;
                this.directionsUrl = `https://www.google.com/maps/search/?api=1&query=${qEnc}`;
                this.rawMapInput = this.embedPreviewUrl;
                return;
            }

            if (this.inputMode !== 'embed') {
                const coords = `${this.lat},${this.lng}`;
                this.embedPreviewUrl = `https://maps.google.com/maps?q=${coords}&t=${t}&z=${z}&ie=UTF8&iwloc=B&output=embed`;
                this.directionsUrl = `https://www.google.com/maps/dir/?api=1&destination=${coords}`;
                this.rawMapInput = this.embedPreviewUrl;
            }
        },

        applyQueryTextOnly() {
            if (!this.queryText.trim()) return;
            this.inputMode = 'query';
            this.rebuildPreviewFromCurrentMode();
        },

        applyPreset(preset) {
            this.queryText = preset.query || '';
            this.searchText = preset.query || '';
            this.zoom = preset.zoom || 15;
            if (preset.landmark) {
                this.landmark = preset.landmark;
            }
            this.inputMode = 'coordinates';
            this.lat = Number(preset.lat).toFixed(6);
            this.lng = Number(preset.lng).toFixed(6);
            if (this.leafletMarker && this.leafletMap) {
                this.leafletMarker.setLatLng([parseFloat(this.lat), parseFloat(this.lng)]);
                this.leafletMap.setView([parseFloat(this.lat), parseFloat(this.lng)], this.zoom);
            }
            this.rebuildPreviewFromCurrentMode();
        },

        async searchAddress() {
            const q = (this.searchText || '').trim();
            if (!q) return;
            this.searching = true;
            this.searchMessage = '';
            this.searchResults = [];

            try {
                const url = `https://nominatim.openstreetmap.org/search?format=json&limit=5&q=${encodeURIComponent(q)}`;
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) throw new Error('Geocoder unavailable');
                const items = await res.json();
                if (Array.isArray(items) && items.length > 0) {
                    this.searchResults = items;
                    this.pickSearchResult(items[0], false);
                } else {
                    this.queryText = q;
                    this.inputMode = 'query';
                    this.rebuildPreviewFromCurrentMode();
                    this.searchMessage = 'ওপেন-স্ট্রিট-ম্যাপে সুনির্দিষ্ট ম্যাচ পাওয়া যায়নি, তবে ঠিকানাটি সরাসরি Google Maps কুয়েরিতে সেট করা হয়েছে!';
                }
            } catch (e) {
                this.queryText = q;
                this.inputMode = 'query';
                this.rebuildPreviewFromCurrentMode();
                this.searchMessage = 'লোকেশন কুয়েরি সরাসরি Google Maps প্রিভিউতে প্রয়োগ করা হয়েছে।';
            } finally {
                this.searching = false;
            }
        },

        pickSearchResult(item, clearList = true) {
            this.queryText = item.display_name || this.searchText;
            if (clearList) {
                this.searchResults = [];
            }
            this.lat = Number(item.lat).toFixed(6);
            this.lng = Number(item.lon).toFixed(6);
            this.inputMode = 'coordinates';
            if (this.leafletMarker && this.leafletMap) {
                this.leafletMarker.setLatLng([parseFloat(this.lat), parseFloat(this.lng)]);
                this.leafletMap.setView([parseFloat(this.lat), parseFloat(this.lng)], Math.max(15, parseInt(this.zoom, 10) || 15));
            }
            this.rebuildPreviewFromCurrentMode();
        },

        useCurrentGps() {
            if (!navigator.geolocation) {
                this.searchMessage = 'আপনার ব্রাউজার GPS লোকেশন সাপোর্ট করে না।';
                return;
            }
            this.locating = true;
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    this.locating = false;
                    this.zoom = 17;
                    this.setCoordinates(pos.coords.latitude, pos.coords.longitude, true);
                    if (this.leafletMap) {
                        this.leafletMap.setView([parseFloat(this.lat), parseFloat(this.lng)], 17);
                    }
                    this.searchMessage = 'আপনার বর্তমান GPS লোকেশন ম্যাপে পিন করা হয়েছে!';
                },
                () => {
                    this.locating = false;
                    this.searchMessage = 'ব্রাউজার থেকে লোকেশন অনুমতি পাওয়া যায়নি — অনুগ্রহ করে ম্যাপে ক্লিক করে পিন বসান।';
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        },

        async extractAndApplyLink() {
            const raw = (this.smartPasteText || '').trim();
            if (!raw) return;
            this.parsing = true;
            this.parseNotice = '';

            try {
                const res = await fetch('{{ route('admin.map.parse') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        raw_input: raw,
                        zoom: this.zoom,
                        map_type: this.mapType,
                        mode: 'auto',
                    }),
                });
                const data = await res.json();
                if (data.success && data.map) {
                    const m = data.map;
                    this.rawMapInput = m.embed_url;
                    this.embedPreviewUrl = m.embed_url;
                    this.directionsUrl = m.directions_url;
                    this.lat = m.latitude;
                    this.lng = m.longitude;
                    this.zoom = m.zoom;
                    this.queryText = m.query;
                    this.inputMode = m.embed_url.includes('/maps/embed?') ? 'embed' : 'auto';
                    if (this.leafletMarker && this.leafletMap) {
                        this.leafletMarker.setLatLng([parseFloat(this.lat), parseFloat(this.lng)]);
                        this.leafletMap.setView([parseFloat(this.lat), parseFloat(this.lng)], this.zoom);
                    }
                    this.parseNotice = '✓ লিংক/কোড সফলভাবে প্রিভিউতে প্রয়োগ হয়েছে — সেভ বাটনে ক্লিক করে পাবলিশ করুন!';
                }
            } catch (e) {
                this.parseNotice = '⚠️ পার্স করতে সমস্যা হয়েছে, অনুগ্রহ করে সঠিক Google Maps লিংক দিন।';
            } finally {
                this.parsing = false;
            }
        }
    };
}
</script>
@endpush
