@extends('layouts.admin')

@section('title', 'Cloudinary Cloud Storage & CDN Settings — Morning-IT Admin')

@section('content')
<div class="space-y-8 max-w-5xl mx-auto" x-data="{
    showSecret: false,
    testing: false,
    testStatus: null,
    testMessage: '',
    testLatency: null,
    testCloudName: '',
    parsedInfo: '',
    
    // Auto-parse full CLOUDINARY_URL if user pastes it
    parseUrl() {
        const url = document.getElementById('cloudinary_url').value.trim();
        const match = url.match(/^cloudinary:\/\/([^:]+):([^@]+)@([^/?]+)/i);
        if (match) {
            document.getElementById('cloudinary_api_key').value = match[1].trim();
            document.getElementById('cloudinary_api_secret').value = match[2].trim();
            document.getElementById('cloudinary_cloud_name').value = match[3].trim();
            this.parsedInfo = '✓ Connection URL থেকে Cloud Name, API Key ও Secret স্বয়ংক্রিয়ভাবে আলাদা করা হয়েছে!';
            setTimeout(() => this.parsedInfo = '', 4000);
        }
    },

    // Live AJAX Ping Test
    async runLiveTest() {
        this.testing = true;
        this.testStatus = null;
        this.testMessage = '';
        this.testLatency = null;

        const url = document.getElementById('cloudinary_url').value.trim();
        const cloudName = document.getElementById('cloudinary_cloud_name').value.trim();
        const apiKey = document.getElementById('cloudinary_api_key').value.trim();
        const apiSecret = document.getElementById('cloudinary_api_secret').value.trim();
        const folder = document.getElementById('cloudinary_folder').value.trim();

        try {
            const res = await fetch('{{ route('admin.cloudinary.test') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    url: url,
                    cloud_name: cloudName,
                    api_key: apiKey,
                    api_secret: apiSecret,
                    folder: folder
                })
            });

            const data = await res.json();
            this.testStatus = data.success ? 'success' : 'error';
            this.testMessage = data.message;
            this.testLatency = data.latency_ms;
            this.testCloudName = data.cloud_name;
        } catch (e) {
            this.testStatus = 'error';
            this.testMessage = 'সার্ভারের সাথে সংযোগ স্থাপন করা সম্ভব হয়নি। নেটওয়ার্ক চেক করুন।';
        } finally {
            this.testing = false;
        }
    }
}">

    <!-- Top Clean Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider">
                <span>Admin</span>
                <span>/</span>
                <span>Integrations</span>
                <span>/</span>
                <span class="text-pink-600">Cloud Storage</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950 flex items-center gap-3">
                <span>☁️ Cloudinary স্টোরেজ কন্ট্রোল সেন্টার</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500">
                সার্ভারের কোনো <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 font-mono text-xs">.env</code> ফাইল বারবার এডিট না করেই সরাসরি এখান থেকে যেকোনো নতুন Cloudinary অ্যাকাউন্ট যুক্ত করুন, লাইভ কানেকশন টেস্ট করুন এবং স্ট্যাটাস দেখুন।
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            @if($isConfigured)
                <div class="px-4 py-2.5 rounded-2xl bg-emerald-50 text-emerald-800 font-black text-xs border border-emerald-200 flex items-center gap-2 shadow-sm">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>সক্রিয়: {{ $creds['cloud_name'] }}</span>
                </div>
            @else
                <div class="px-4 py-2.5 rounded-2xl bg-amber-50 text-amber-800 font-black text-xs border border-amber-200 flex items-center gap-2 shadow-sm">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                    <span>সেটআপ প্রয়োজন (Inactive)</span>
                </div>
            @endif
        </div>
    </div>

    <!-- 4 High-Tech Status Overview Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Cloud Name -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm space-y-1.5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Active Cloud Name</span>
            <div class="flex items-center justify-between">
                <span class="text-lg font-black text-slate-900 font-mono">{{ $creds['cloud_name'] ?: 'Not Set' }}</span>
                <span class="text-xs px-2 py-0.5 rounded-lg bg-pink-50 text-pink-700 font-bold border border-pink-100">Live</span>
            </div>
            <p class="text-[11px] text-slate-500">Cloudinary প্রোডাক্ট এনভায়রনমেন্ট</p>
        </div>

        <!-- Card 2: Active Disk -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm space-y-1.5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Storage Driver</span>
            <div class="flex items-center justify-between">
                <span class="text-lg font-black text-indigo-700 font-mono capitalize">{{ $activeDisk }}</span>
                <span class="text-xs px-2 py-0.5 rounded-lg bg-indigo-50 text-indigo-700 font-bold border border-indigo-100">CDN</span>
            </div>
            <p class="text-[11px] text-slate-500">গ্লোবাল হাই-স্পিড সিডিএন ডেলিভারি</p>
        </div>

        <!-- Card 3: Storage Folder -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm space-y-1.5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Target Asset Folder</span>
            <div class="flex items-center justify-between">
                <span class="text-lg font-black text-slate-900 font-mono">{{ $creds['folder'] }}</span>
                <span class="text-xs px-2 py-0.5 rounded-lg bg-slate-100 text-slate-700 font-bold">Isolated</span>
            </div>
            <p class="text-[11px] text-slate-500">ক্লাউডের মূল ফোল্ডার ডিরেক্টরি</p>
        </div>

        <!-- Card 4: Stored Deliverables -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm space-y-1.5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Cloud Deliverables</span>
            <div class="flex items-center justify-between">
                <span class="text-lg font-black text-emerald-600 font-mono">{{ $stats['total_cloudinary_submissions'] }} টি</span>
                <span class="text-xs px-2 py-0.5 rounded-lg bg-emerald-50 text-emerald-700 font-bold border border-emerald-100">Synced</span>
            </div>
            <p class="text-[11px] text-slate-500">ক্লাউডে সংরক্ষিত শিক্ষার্থীর প্রুফ ফাইল</p>
        </div>
    </div>

    <!-- Active Source Indicator -->
    @if($stats['is_database_override'])
        <div class="p-4 rounded-2xl bg-gradient-to-r from-pink-50 to-purple-50 border border-pink-200/90 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-pink-600 text-white flex items-center justify-center shrink-0 font-bold">
                    ⚙️
                </div>
                <div>
                    <strong class="text-pink-900 font-black">অ্যাডমিন প্যানেল ডাটাবেজ কনফিগারেশন সক্রিয় রয়েছে</strong>
                    <p class="text-slate-600">বর্তমানে এই প্যানেল থেকে সেভ করা Cloudinary অ্যাকাউন্টটি কার্যকর রয়েছে (সার্ভারের .env ফাইল ওভাররাইড করা হয়েছে)।</p>
                </div>
            </div>
            <form action="{{ route('admin.cloudinary.reset') }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত যে ডাটাবেজ সেটিংস মুছে ফেলে মূল .env ফাইলের ডিফল্ট ক্রেডেনশিয়াল ফিরিয়ে আনতে চান?');">
                @csrf
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 hover:text-pink-600 font-extrabold border border-slate-200 shadow-sm transition-all whitespace-nowrap">
                    🔄 Reset to .env Default
                </button>
            </form>
        </div>
    @endif

    <!-- Live Test Diagnostic Feedback Banner -->
    <div x-show="testStatus !== null" x-cloak x-transition class="rounded-3xl p-6 border transition-all"
         :class="testStatus === 'success' ? 'bg-emerald-950 text-emerald-100 border-emerald-500/40 shadow-xl shadow-emerald-500/10' : 'bg-rose-950 text-rose-100 border-rose-500/40 shadow-xl shadow-rose-500/10'">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 text-xl font-bold"
                     :class="testStatus === 'success' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/40' : 'bg-rose-500/20 text-rose-400 border border-rose-500/40'">
                    <span x-text="testStatus === 'success' ? '✔' : '✖'"></span>
                </div>
                <div class="space-y-1">
                    <h4 class="font-heading font-black text-lg" :class="testStatus === 'success' ? 'text-emerald-300' : 'text-rose-300'"
                        x-text="testStatus === 'success' ? 'Cloudinary ক্লাউড স্টোরেজ লাইভ টেস্ট সফল!' : 'Cloudinary কানেকশন টেস্ট ব্যর্থ হয়েছে!'"></h4>
                    <p class="text-xs sm:text-sm text-slate-300" x-text="testMessage"></p>
                </div>
            </div>
            <template x-if="testLatency">
                <div class="px-4 py-2.5 rounded-2xl bg-white/10 backdrop-blur border border-white/20 text-center shrink-0">
                    <span class="text-[10px] font-bold uppercase tracking-wider block text-slate-400">Response Ping</span>
                    <span class="font-mono font-black text-sm text-emerald-400" x-text="testLatency + ' ms'"></span>
                </div>
            </template>
        </div>
    </div>

    <!-- Main Credentials Form -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm space-y-6">
        <div class="border-b border-slate-100 pb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="font-heading font-black text-xl text-slate-950 flex items-center gap-2">
                    <span>🔑 Cloudinary অ্যাকাউন্ট ক্রেডেনশিয়াল কনফিগারেশন</span>
                </h3>
                <p class="text-xs text-slate-500 mt-1">
                    নিচের যে কোনো একটি পদ্ধতিতে ক্রেডেনশিয়াল প্রদান করুন। <code class="font-bold text-pink-600">CLOUDINARY_URL</code> পেস্ট করলে স্বয়ংক্রিয়ভাবে সবগুলো ফিল্ড পূরণ হয়ে যাবে।
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.micro-jobs.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors">
                    ← Back to Micro Jobs
                </a>
            </div>
        </div>

        <form action="{{ route('admin.cloudinary.update') }}" method="POST" class="space-y-6" id="cloudinaryForm">
            @csrf

            <!-- Option 1: 1-Click Connection String -->
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/90 space-y-2">
                <div class="flex items-center justify-between">
                    <label for="cloudinary_url" class="block text-xs font-black text-slate-800">
                        ⚡ পদ্ধতি ১: সম্পূর্ণ Connection String (CLOUDINARY_URL) পেস্ট করুন
                    </label>
                    <span class="text-[11px] text-pink-600 font-bold">সবচেয়ে সহজ ও দ্রুত</span>
                </div>
                <div class="relative">
                    <input type="text" 
                           id="cloudinary_url" 
                           name="cloudinary_url" 
                           value="{{ old('cloudinary_url', $creds['url']) }}"
                           @input="parseUrl()"
                           placeholder="cloudinary://<api_key>:<api_secret>@<cloud_name>"
                           class="w-full px-4 py-3 rounded-xl bg-white border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-xs font-mono text-slate-800 transition-all outline-none">
                </div>
                <p class="text-[11px] text-slate-500">
                    উদাহরণ: <code class="font-mono text-[10px] text-slate-700">cloudinary://945113489772551:m5l73p6..._NlCDIfnGSw@dfim2aryr</code> — এটি পেস্ট করলে নিচের ফিল্ডগুলো একা একাই পূরণ হয়ে যাবে।
                </p>
                <div x-show="parsedInfo" x-cloak class="text-xs font-black text-emerald-600 bg-emerald-50 p-2.5 rounded-xl border border-emerald-200 transition-all" x-text="parsedInfo"></div>
            </div>

            <!-- Divider -->
            <div class="relative flex items-center justify-center">
                <div class="border-t border-slate-200 w-full"></div>
                <span class="bg-white px-4 text-xs font-bold text-slate-400 uppercase tracking-wider absolute">অথবা পৃথকভাবে পূরণ করুন</span>
            </div>

            <!-- Option 2: Individual Fields -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Cloud Name -->
                <div class="space-y-2">
                    <label for="cloudinary_cloud_name" class="block text-xs font-black text-slate-800">
                        Cloud Name <span class="text-pink-600">*</span>
                    </label>
                    <input type="text" 
                           id="cloudinary_cloud_name" 
                           name="cloudinary_cloud_name" 
                           value="{{ old('cloudinary_cloud_name', $creds['cloud_name']) }}"
                           required
                           placeholder="e.g. dfim2aryr"
                           class="w-full px-4 py-3 rounded-xl bg-white border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-xs font-mono text-slate-800 transition-all outline-none">
                    <p class="text-[10px] text-slate-400">Cloudinary Product Environment নাম</p>
                </div>

                <!-- API Key -->
                <div class="space-y-2">
                    <label for="cloudinary_api_key" class="block text-xs font-black text-slate-800">
                        API Key <span class="text-pink-600">*</span>
                    </label>
                    <input type="text" 
                           id="cloudinary_api_key" 
                           name="cloudinary_api_key" 
                           value="{{ old('cloudinary_api_key', $creds['api_key']) }}"
                           required
                           placeholder="e.g. 945113489772551"
                           class="w-full px-4 py-3 rounded-xl bg-white border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-xs font-mono text-slate-800 transition-all outline-none">
                    <p class="text-[10px] text-slate-400">আপনার অ্যাকাউন্টের পাবলিক API Key</p>
                </div>

                <!-- API Secret -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label for="cloudinary_api_secret" class="block text-xs font-black text-slate-800">
                            API Secret <span class="text-pink-600">*</span>
                        </label>
                        <button type="button" 
                                @click="showSecret = !showSecret" 
                                class="text-[11px] font-bold text-pink-600 hover:underline flex items-center gap-1">
                            <span x-text="showSecret ? '🙈 হাইড করুন' : '👁️ দেখুন'"></span>
                        </button>
                    </div>
                    <div class="relative">
                        <input :type="showSecret ? 'text' : 'password'" 
                               id="cloudinary_api_secret" 
                               name="cloudinary_api_secret" 
                               value="{{ old('cloudinary_api_secret', $creds['api_secret']) }}"
                               required
                               placeholder="e.g. m5l73p6HhDaLEmFt_NlCDIfnGSw"
                               class="w-full px-4 py-3 rounded-xl bg-white border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-xs font-mono text-slate-800 transition-all outline-none">
                    </div>
                    <p class="text-[10px] text-slate-400">গোপন API Secret (সার্ভারে নিরাপদভাবে সংরক্ষিত থাকে)</p>
                </div>

                <!-- Folder Name -->
                <div class="space-y-2">
                    <label for="cloudinary_folder" class="block text-xs font-black text-slate-800">
                        Storage Asset Folder (ডিফল্ট: morning_it)
                    </label>
                    <input type="text" 
                           id="cloudinary_folder" 
                           name="cloudinary_folder" 
                           value="{{ old('cloudinary_folder', $creds['folder']) }}"
                           placeholder="morning_it"
                           class="w-full px-4 py-3 rounded-xl bg-white border border-slate-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 text-xs font-mono text-slate-800 transition-all outline-none">
                    <p class="text-[10px] text-slate-400">ক্লাউডিনারির ভেতরের রুট ফোল্ডার পাথ</p>
                </div>
            </div>

            <!-- Secure HTTPS Toggle -->
            <div class="flex items-center gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                <input type="checkbox" 
                       id="cloudinary_secure" 
                       name="cloudinary_secure" 
                       value="1" 
                       {{ $creds['secure'] ? 'checked' : '' }}
                       class="w-4 h-4 text-pink-600 border-slate-300 rounded focus:ring-pink-500">
                <label for="cloudinary_secure" class="text-xs font-bold text-slate-800 cursor-pointer select-none">
                    এনফোর্স সিকিউর HTTPS CDN ডেলিভারি (Enforce Secure HTTPS URLs) — সর্বদা সক্রিয় রাখা বাঞ্ছনীয়।
                </label>
            </div>

            <!-- Bottom Actions -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-4 border-t border-slate-100">
                <!-- Live Test Button (without saving) -->
                <button type="button" 
                        @click="runLiveTest()" 
                        :disabled="testing"
                        class="px-6 py-3.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs transition-all shadow-md flex items-center justify-center gap-2 cursor-pointer disabled:opacity-60">
                    <svg class="w-4 h-4 text-pink-400" :class="testing ? 'animate-spin' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    <span x-text="testing ? 'টেস্ট কানেকশন যাচাই হচ্ছে...' : '⚡ Test Connection (লাইভ পিং টেস্ট)'"></span>
                </button>

                <!-- Submit Button -->
                <button type="submit" 
                        class="px-8 py-3.5 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-black text-xs transition-all shadow-lg shadow-pink-500/25 flex items-center justify-center gap-2 cursor-pointer hover:scale-[1.01]">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Save & Connect (সংরক্ষণ ও সক্রিয় করুন)</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Instructions & Help Card -->
    <div class="bg-gradient-to-br from-slate-900 to-indigo-950 rounded-3xl p-6 sm:p-8 text-white border border-slate-800 space-y-4">
        <h4 class="font-heading font-black text-lg text-white flex items-center gap-2">
            <span>ℹ️ কীভাবে আপনার Cloudinary ক্রেডেনশিয়াল পাবেন?</span>
        </h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs text-slate-300">
            <div class="p-4 rounded-2xl bg-white/5 border border-white/10 space-y-1">
                <span class="font-black text-pink-400 block text-sm">১. লগইন করুন</span>
                <p><a href="https://cloudinary.com/console" target="_blank" class="text-pink-300 underline font-bold">cloudinary.com/console</a>-এ আপনার নতুন বা বিদ্যমান অ্যাকাউন্টে প্রবেশ করুন।</p>
            </div>
            <div class="p-4 rounded-2xl bg-white/5 border border-white/10 space-y-1">
                <span class="font-black text-pink-400 block text-sm">২. কপি করুন</span>
                <p>Dashboard-এ থাকা <strong>Product Environment Credentials</strong> থেকে <strong>API Environment variable</strong> বা Cloud Name, API Key ও Secret কপি করুন।</p>
            </div>
            <div class="p-4 rounded-2xl bg-white/5 border border-white/10 space-y-1">
                <span class="font-black text-pink-400 block text-sm">৩. ১-ক্লিকে টেস্ট</span>
                <p>উপরে পেস্ট করে <strong>Test Connection</strong> বাটনে ক্লিক করে নিশ্চিত হোন। এরপর <strong>Save</strong> করলেই সাথে সাথে তা কার্যকর হবে।</p>
            </div>
        </div>
    </div>

</div>
@endsection
