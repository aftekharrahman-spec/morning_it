@extends('layouts.instructor')

@section('title', 'নতুন কোর্স তৈরি করুন (Create Course) — Morning-IT')

@section('content')
<div class="space-y-6 max-w-5xl mx-auto" x-data="{
    title: '{{ old('title', '') }}',
    price: '{{ old('price', '') }}',
    discountPrice: '{{ old('discount_price', '') }}',
    thumbnailType: 'file',
    thumbnailPreview: null,
    modules: [
        {
            title: 'Module 1: ফাউন্ডেশন ও বেসিক কনসেপ্ট',
            topics: ['কোর্স পরিচিতি ও সফটওয়্যার ইন্সটলেশন', 'টুলস ও এনভায়রনমেন্ট সেটআপ', 'প্রাথমিক প্রজেক্ট ওয়ার্কফ্লো']
        },
        {
            title: 'Module 2: অ্যাডভান্সড স্কিলস ও রিয়েল-ওয়ার্ল্ড প্রজেক্ট',
            topics: ['লাইভ প্রজেক্ট ডেভেলপমেন্ট', 'সমস্যা সমাধান ও সেরা উপায়সমূহ', 'ক্লায়েন্ট ডেলিভারি টেকনিক']
        }
    ],

    addModule() {
        this.modules.push({
            title: 'Module ' + (this.modules.length + 1) + ': নতুন মডিউলের শিরোনাম',
            topics: ['প্রথম পাঠ বা বিষয়ের নাম']
        });
    },

    removeModule(index) {
        if (this.modules.length > 1) {
            this.modules.splice(index, 1);
        } else {
            alert('কমপক্ষে একটি মডিউল থাকা আবশ্যক।');
        }
    },

    addTopic(moduleIndex) {
        this.modules[moduleIndex].topics.push('নতুন লেসন বা বিষয়ের বিবরণ');
    },

    removeTopic(moduleIndex, topicIndex) {
        if (this.modules[moduleIndex].topics.length > 1) {
            this.modules[moduleIndex].topics.splice(topicIndex, 1);
        } else {
            alert('প্রতিটি মডিউলে কমপক্ষে একটি টপিক থাকা আবশ্যক।');
        }
    },

    previewImage(e) {
        const file = e.target.files[0];
        if (file) {
            this.thumbnailPreview = URL.createObjectURL(file);
        }
    }
}">

    <!-- Page Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <a href="{{ route('instructor.courses.index') }}" class="hover:text-purple-600">কোর্সসমূহ</a>
                <span>/</span>
                <span class="text-purple-600">নতুন কোর্স তৈরি</span>
            </div>
            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 tracking-tight">নতুন কোর্স তৈরি ও কারিকুলাম বিল্ডার</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">মর্নিং-আইটি স্ট্যান্ডার্ডে কোর্সের বিস্তারিত তথ্য ও অধ্যায়ভিত্তিক কারিকুলাম সাজিয়ে সাবমিট করুন।</p>
        </div>

        <a href="{{ route('instructor.courses.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-bold transition-colors shrink-0">
            ← ফিরে যান
        </a>
    </div>

    @if($errors->any())
    <div class="p-5 rounded-3xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-semibold space-y-1 shadow-sm">
        <strong class="font-bold flex items-center gap-1 text-sm">
            <span>⚠ কিছু তথ্য সংশোধন করতে হবে:</span>
        </strong>
        <ul class="list-disc pl-5 space-y-0.5 text-xs">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Main Course Builder Form -->
    <form method="POST" action="{{ route('instructor.courses.store') }}" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <!-- SECTION 1: Basic Information -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-6">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-black text-sm">1</div>
                <div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900">প্রাথমিক কোর্স পরিচিতি (Basic Information)</h3>
                    <p class="text-xs text-slate-500">কোর্সের শিরোনাম, ক্যাটাগরি এবং আকর্ষক ব্যাজ নির্বাচন করুন।</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-5">
                <!-- Course Title -->
                <div class="sm:col-span-12 space-y-1.5">
                    <label class="text-xs font-bold text-slate-800 block">কোর্সের পুরো নাম (Course Title) <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" x-model="title" required placeholder="যেমন: Professional Web Development & Full-Stack Freelancing Mastercourse" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:border-purple-500 outline-none">
                </div>

                <!-- Category -->
                <div class="sm:col-span-6 space-y-1.5">
                    <label class="text-xs font-bold text-slate-800 block">কোর্স ক্যাটাগরি <span class="text-rose-500">*</span></label>
                    <select name="category" required class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-800 focus:bg-white focus:border-purple-500 outline-none cursor-pointer">
                        <option value="Web Development" {{ old('category') === 'Web Development' ? 'selected' : '' }}>ওয়েব ডেভেলপমেন্ট (Web Development)</option>
                        <option value="Graphic & UI/UX Design" {{ old('category') === 'Graphic & UI/UX Design' ? 'selected' : '' }}>গ্রাফিক্স ও ইউআই/ইউএক্স (Graphic & UI/UX)</option>
                        <option value="Digital Marketing & Ads" {{ old('category') === 'Digital Marketing & Ads' ? 'selected' : '' }}>ডিজিটাল মার্কেটিং ও মেটা অ্যাডস (Digital Marketing)</option>
                        <option value="Video Editing & Motion" {{ old('category') === 'Video Editing & Motion' ? 'selected' : '' }}>ভিডিও এডিটিং ও মোশন ডিজাইন (Video Editing)</option>
                        <option value="AI & Prompt Engineering" {{ old('category') === 'AI & Prompt Engineering' ? 'selected' : '' }}>এআই ও প্রম্পট ইঞ্জিনিয়ারিং (AI Tools)</option>
                        <option value="Freelancing & Marketplace" {{ old('category') === 'Freelancing & Marketplace' ? 'selected' : '' }}>ফ্রিল্যান্সিং ও মার্কেটপ্লেস গাইডলাইন</option>
                        <option value="Other Custom Program" {{ old('category') === 'Other Custom Program' ? 'selected' : '' }}>অন্যান্য বিশেষ কোর্স</option>
                    </select>
                </div>

                <!-- Badge -->
                <div class="sm:col-span-6 space-y-1.5">
                    <label class="text-xs font-bold text-slate-800 block">কোর্স ব্যাজ (Optional Badge)</label>
                    <input type="text" name="badge" value="{{ old('badge', 'Career Track') }}" placeholder="যেমন: Bestseller, Trending, Exclusive, Career Track" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-purple-500 outline-none">
                </div>
            </div>
        </div>

        <!-- SECTION 2: Pricing & Duration -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-6">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-black text-sm">2</div>
                <div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900">ফি ও ক্লাসের সময়সীমা (Pricing & Duration)</h3>
                    <p class="text-xs text-slate-500">কোর্সের নিয়মিত ফি, ছাড়কৃত অফার মূল্য ও সময় নির্ধারণ করুন।</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
                <!-- Regular Price -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-800 block">রেগুলার ফি (৳) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price" x-model="price" required min="0" step="50" placeholder="যেমন: 5000" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-mono text-slate-900 focus:bg-white focus:border-purple-500 outline-none">
                </div>

                <!-- Discount Price -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-800 block">অফার / ডিসকাউন্ট ফি (৳)</label>
                    <input type="number" name="discount_price" x-model="discountPrice" min="0" step="50" placeholder="যেমন: 2500" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-mono text-slate-900 focus:bg-white focus:border-purple-500 outline-none">
                </div>

                <!-- Duration Weeks -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-800 block">সময়সীমা (সপ্তাহে) <span class="text-rose-500">*</span></label>
                    <input type="number" name="duration_weeks" value="{{ old('duration_weeks', 12) }}" required min="1" max="52" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-mono text-slate-900 focus:bg-white focus:border-purple-500 outline-none">
                    <span class="text-[10px] text-slate-400">যেমন: 12 সপ্তাহ (৩ মাস)</span>
                </div>

                <!-- Total Lessons -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-800 block">মোট ক্লাস সংখ্যা <span class="text-rose-500">*</span></label>
                    <input type="number" name="total_lessons" value="{{ old('total_lessons', 36) }}" required min="1" max="200" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-mono text-slate-900 focus:bg-white focus:border-purple-500 outline-none">
                    <span class="text-[10px] text-slate-400">লাইভ সেশনের মোট সংখ্যা</span>
                </div>
            </div>
        </div>

        <!-- SECTION 3: Visuals & Overview -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-6">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-black text-sm">3</div>
                <div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900">থাম্বনেইল ও সারসংক্ষেপ (Media & Summary)</h3>
                    <p class="text-xs text-slate-500">কোর্সের ব্যানার ছবি ও আকর্ষণীয় বিবরণ প্রদান করুন।</p>
                </div>
            </div>

            <!-- Thumbnail Input (File or URL) -->
            <div class="space-y-3">
                <div class="flex items-center gap-4">
                    <label class="text-xs font-bold text-slate-800">কোর্স থাম্বনেইল ইমেজ:</label>
                    <div class="flex items-center gap-2 text-xs">
                        <button type="button" @click="thumbnailType = 'file'" 
                                :class="thumbnailType === 'file' ? 'bg-purple-100 text-purple-800 font-bold' : 'text-slate-500 hover:text-slate-800'"
                                class="px-3 py-1 rounded-lg transition-colors">
                            ইমেজ ফাইল আপলোড
                        </button>
                        <button type="button" @click="thumbnailType = 'url'" 
                                :class="thumbnailType === 'url' ? 'bg-purple-100 text-purple-800 font-bold' : 'text-slate-500 hover:text-slate-800'"
                                class="px-3 py-1 rounded-lg transition-colors">
                            ইমেজ লিংক (URL)
                        </button>
                    </div>
                </div>

                <div x-show="thumbnailType === 'file'" class="space-y-2">
                    <input type="file" name="thumbnail_file" accept="image/*" @change="previewImage($event)"
                           class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 cursor-pointer">
                    <p class="text-[11px] text-slate-400">অনুমোদিত ফরম্যাট: JPG, PNG, WEBP (সাইজ সর্বোচ্চ 4MB, প্রস্তাবিত রেশিও 16:9 বা 1200x675px)।</p>
                </div>

                <div x-show="thumbnailType === 'url'" class="space-y-2" x-cloak>
                    <input type="url" name="thumbnail_url" placeholder="https://example.com/course-thumbnail.jpg" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-purple-500 outline-none">
                </div>

                <!-- Live Preview of Thumbnail -->
                <div x-show="thumbnailPreview" class="pt-2" x-cloak>
                    <span class="text-[11px] font-bold text-slate-400 block mb-1">ইমেজ প্রিভিউ:</span>
                    <img :src="thumbnailPreview" alt="Thumbnail Preview" class="w-64 h-36 object-cover rounded-2xl border border-slate-200 shadow-sm">
                </div>
            </div>

            <!-- Short Description -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-800 block">কোর্সের বিবরণ ও উদ্দেশ্য (Short Description) <span class="text-rose-500">*</span></label>
                <textarea name="short_description" rows="4" required placeholder="এই কোর্সে শিক্ষার্থীরা কী শিখবে, কাজের সুযোগ কেমন এবং কোর্সটির বিশেষত্ব কী সংক্ষেপে লিখুন..."
                          class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-purple-500 outline-none leading-relaxed">{{ old('short_description') }}</textarea>
            </div>
        </div>

        <!-- SECTION 4: Interactive Dynamic Curriculum Builder -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-black text-sm">4</div>
                    <div>
                        <h3 class="font-heading font-extrabold text-lg text-slate-900">অধ্যায়ভিত্তিক পূর্ণাঙ্গ কারিকুলাম (Curriculum Builder)</h3>
                        <p class="text-xs text-slate-500">মডিউল ও প্রতিটি মডিউলের অন্তর্গত বিষয়াবলি সুন্দরভাবে যুক্ত করুন।</p>
                    </div>
                </div>

                <button type="button" @click="addModule()" 
                        class="px-4 py-2 rounded-xl bg-purple-50 hover:bg-purple-100 text-purple-700 font-extrabold text-xs transition-colors flex items-center gap-1.5 shrink-0 self-start sm:self-auto">
                    <span class="text-base leading-none">+</span>
                    <span>নতুন মডিউল যোগ করুন</span>
                </button>
            </div>

            <!-- Modules List (Alpine Reactive Loop) -->
            <div class="space-y-5">
                <template x-for="(module, mIndex) in modules" :key="mIndex">
                    <div class="p-5 sm:p-6 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-4 relative group">
                        
                        <!-- Module Header & Title Input -->
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5 flex-1">
                                <span class="w-7 h-7 rounded-xl bg-[#E11D74] text-white font-black text-xs flex items-center justify-center shrink-0" x-text="mIndex + 1"></span>
                                <input type="text" 
                                       :name="'modules[' + mIndex + '][title]'" 
                                       x-model="module.title" 
                                       required 
                                       placeholder="মডিউলের শিরোনাম লিখুন..." 
                                       class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm font-bold text-slate-900 focus:border-purple-500 outline-none">
                            </div>

                            <button type="button" @click="removeModule(mIndex)" 
                                    class="text-rose-500 hover:text-rose-700 hover:bg-rose-50 p-2 rounded-xl text-xs font-bold transition-colors" title="মডিউল মুছুন">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>

                        <!-- Topics inside this Module -->
                        <div class="space-y-2 pl-9">
                            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">এই মডিউলের পাঠ / বিষয়সমূহ:</span>
                            
                            <template x-for="(topic, tIndex) in module.topics" :key="tIndex">
                                <div class="flex items-center gap-2">
                                    <span class="text-slate-300 font-bold">•</span>
                                    <input type="text" 
                                           :name="'modules[' + mIndex + '][topics][]'" 
                                           x-model="module.topics[tIndex]" 
                                           required 
                                           placeholder="পাঠের বিবরণ বা টপিক..." 
                                           class="flex-1 px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs text-slate-800 focus:border-purple-500 outline-none">
                                    <button type="button" @click="removeTopic(mIndex, tIndex)" 
                                            class="text-slate-400 hover:text-rose-500 p-1 rounded-lg transition-colors">
                                        ✕
                                    </button>
                                </div>
                            </template>

                            <!-- Add Topic Button -->
                            <div class="pt-1">
                                <button type="button" @click="addTopic(mIndex)" 
                                        class="inline-flex items-center gap-1 text-xs font-bold text-purple-700 hover:text-purple-900 py-1">
                                    <span>+ আরও পাঠ বা বিষয় যোগ করুন</span>
                                </button>
                            </div>
                        </div>

                    </div>
                </template>
            </div>

            <!-- Bottom Add Module Helper -->
            <div class="text-center pt-2">
                <button type="button" @click="addModule()" 
                        class="px-5 py-2.5 rounded-xl border-2 border-dashed border-purple-200 text-purple-700 hover:bg-purple-50 hover:border-purple-300 font-bold text-xs transition-all inline-flex items-center gap-2">
                    <span>+ আরেকটি নতুন মডিউল যুক্ত করুন</span>
                </button>
            </div>
        </div>

        <!-- Submit & Notice Card -->
        <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-3xl p-6 sm:p-8 border border-purple-200/80 space-y-4">
            <div class="flex items-start gap-3">
                <span class="text-xl mt-0.5">ℹ️</span>
                <div class="text-xs text-slate-700 space-y-1">
                    <strong class="font-bold block text-sm text-slate-900">অনুমোদন ও লাইভ নোটিশ:</strong>
                    <p>কোর্সটি সাবমিট করার পর এটি অ্যাডমিন অনুমোদনের (Pending Approval) তালিকায় যাবে। মর্নিং-আইটি অ্যাডমিন প্যানেল থেকে যাচাই-বাছাইয়ের পর অনুমোদন প্রদান করলে কোর্সটি সরাসরি শিক্ষার্থীদের জন্য উন্মুক্ত হবে এবং স্টুডেন্টদের অ্যাফিলিয়েট প্যানেলে যুক্ত হবে।</p>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" 
                        class="w-full py-4 rounded-2xl bg-gradient-to-r from-purple-700 via-[#E11D74] to-[#C51162] hover:opacity-95 text-white font-extrabold text-sm sm:text-base shadow-xl shadow-purple-500/25 transition-all flex items-center justify-center gap-2">
                    <span>কোর্সটি পর্যালোচনার জন্য জমা দিন (Submit Course for Review)</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
        </div>

    </form>

</div>
@endsection
