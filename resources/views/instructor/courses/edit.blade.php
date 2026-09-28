@extends('layouts.instructor')

@section('title', 'কোর্স সম্পাদনা (Edit Course) — Morning-IT')

@section('content')
@php
    $curriculumArray = $course->curriculum_array;
    $initialModules = [];
    foreach ($curriculumArray as $index => $item) {
        if (is_array($item)) {
            $initialModules[] = [
                'title' => $item['title'] ?? 'Module ' . ($index + 1),
                'topics' => $item['topics'] ?? ['পাঠ্য বিষয়']
            ];
        } else {
            $initialModules[] = [
                'title' => (string)$item,
                'topics' => ['পাঠ্য বিষয়']
            ];
        }
    }
    if (empty($initialModules)) {
        $initialModules = [
            ['title' => 'Module 1: পরিচিতি', 'topics' => ['প্রাথমিক ধারণা']]
        ];
    }
@endphp

<div class="space-y-6 max-w-5xl mx-auto" x-data="{
    title: `{{ addslashes($course->title) }}`,
    price: '{{ (float)$course->price }}',
    discountPrice: '{{ (float)($course->discount_price ?? '') }}',
    thumbnailType: 'file',
    thumbnailPreview: '{{ $course->thumbnail ? (str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : asset($course->thumbnail)) : '' }}',
    modules: {{ json_encode($initialModules) }},

    addModule() {
        this.modules.push({
            title: 'Module ' + (this.modules.length + 1) + ': নতুন মডিউলের শিরোনাম',
            topics: ['নতুন লেসন বা বিষয়ের নাম']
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
                <span class="text-purple-600">কোর্স সম্পাদনা</span>
            </div>
            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 tracking-tight">কোর্স তথ্য ও কারিকুলাম সম্পাদনা</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">প্রয়োজনীয় পরিবর্তন শেষে সংরক্ষণ করে অ্যাডমিন পর্যালোচনার জন্য পুনরায় জমা দিন।</p>
        </div>

        <a href="{{ route('instructor.courses.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-bold transition-colors shrink-0">
            ← ফিরে যান
        </a>
    </div>

    @if($course->status === 'rejected' && $course->admin_notes)
    <div class="p-5 rounded-3xl bg-rose-50 border border-rose-200 text-rose-900 text-xs sm:text-sm space-y-1.5 shadow-sm">
        <strong class="font-bold flex items-center gap-1.5 text-rose-700 text-sm">
            <span>⚠ অ্যাডমিনের রিজেকশন ফিডব্যাক:</span>
        </strong>
        <p class="leading-relaxed bg-white/70 p-3 rounded-2xl border border-rose-200 text-xs">{{ $course->admin_notes }}</p>
        <span class="text-[11px] text-rose-600 font-medium block pt-1">অনুগ্রহ করে উপরোক্ত বিষয়গুলো সংশোধন করে সেভ করুন। সেভ করলে কোর্সটি স্বয়ংক্রিয়ভাবে পুনরায় অ্যাডমিন অনুমোদনের জন্য পেন্ডিং হবে।</span>
    </div>
    @endif

    <!-- Form -->
    <form method="POST" action="{{ route('instructor.courses.update', $course->id) }}" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <!-- SECTION 1: Basic Information -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-6">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-black text-sm">1</div>
                <div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900">প্রাথমিক কোর্স পরিচিতি</h3>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-5">
                <div class="sm:col-span-12 space-y-1.5">
                    <label class="text-xs font-bold text-slate-800 block">কোর্সের পুরো নাম <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" x-model="title" required 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:border-purple-500 outline-none">
                </div>

                <div class="sm:col-span-6 space-y-1.5">
                    <label class="text-xs font-bold text-slate-800 block">কোর্স ক্যাটাগরি <span class="text-rose-500">*</span></label>
                    <select name="category" required class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-800 focus:bg-white focus:border-purple-500 outline-none cursor-pointer">
                        <option value="Web Development" {{ $course->category === 'Web Development' ? 'selected' : '' }}>ওয়েব ডেভেলপমেন্ট (Web Development)</option>
                        <option value="Graphic & UI/UX Design" {{ $course->category === 'Graphic & UI/UX Design' ? 'selected' : '' }}>গ্রাফিক্স ও ইউআই/ইউএক্স (Graphic & UI/UX)</option>
                        <option value="Digital Marketing & Ads" {{ $course->category === 'Digital Marketing & Ads' ? 'selected' : '' }}>ডিজিটাল মার্কেটিং ও মেটা অ্যাডস (Digital Marketing)</option>
                        <option value="Video Editing & Motion" {{ $course->category === 'Video Editing & Motion' ? 'selected' : '' }}>ভিডিও এডিটিং ও মোশন ডিজাইন (Video Editing)</option>
                        <option value="AI & Prompt Engineering" {{ $course->category === 'AI & Prompt Engineering' ? 'selected' : '' }}>এআই ও প্রম্পট ইঞ্জিনিয়ারিং (AI Tools)</option>
                        <option value="Freelancing & Marketplace" {{ $course->category === 'Freelancing & Marketplace' ? 'selected' : '' }}>ফ্রিল্যান্সিং ও মার্কেটপ্লেস গাইডলাইন</option>
                        <option value="Other Custom Program" {{ $course->category === 'Other Custom Program' ? 'selected' : '' }}>অন্যান্য বিশেষ কোর্স</option>
                    </select>
                </div>

                <div class="sm:col-span-6 space-y-1.5">
                    <label class="text-xs font-bold text-slate-800 block">কোর্স ব্যাজ</label>
                    <input type="text" name="badge" value="{{ old('badge', $course->badge) }}" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-purple-500 outline-none">
                </div>
            </div>
        </div>

        <!-- SECTION 2: Pricing & Duration -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-6">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-black text-sm">2</div>
                <div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900">ফি ও ক্লাসের সময়সীমা</h3>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-800 block">রেগুলার ফি (৳) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price" x-model="price" required min="0" step="50" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-mono text-slate-900 focus:bg-white focus:border-purple-500 outline-none">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-800 block">অফার / ডিসকাউন্ট ফি (৳)</label>
                    <input type="number" name="discount_price" x-model="discountPrice" min="0" step="50" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-mono text-slate-900 focus:bg-white focus:border-purple-500 outline-none">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-800 block">সময়সীমা (সপ্তাহে) <span class="text-rose-500">*</span></label>
                    <input type="number" name="duration_weeks" value="{{ old('duration_weeks', $course->duration_weeks) }}" required min="1" max="52" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-mono text-slate-900 focus:bg-white focus:border-purple-500 outline-none">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-800 block">মোট ক্লাস সংখ্যা <span class="text-rose-500">*</span></label>
                    <input type="number" name="total_lessons" value="{{ old('total_lessons', $course->total_lessons) }}" required min="1" max="200" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-mono text-slate-900 focus:bg-white focus:border-purple-500 outline-none">
                </div>
            </div>
        </div>

        <!-- SECTION 3: Visuals & Overview -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-6">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-black text-sm">3</div>
                <div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900">থাম্বনেইল ও সারসংক্ষেপ</h3>
                </div>
            </div>

            <div class="space-y-3">
                <label class="text-xs font-bold text-slate-800 block">কোর্স থাম্বনেইল পরিবর্তন:</label>
                
                <input type="file" name="thumbnail_file" accept="image/*" @change="previewImage($event)"
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 cursor-pointer">

                <div x-show="thumbnailPreview" class="pt-2">
                    <span class="text-[11px] font-bold text-slate-400 block mb-1">বর্তমান থাম্বনেইল:</span>
                    <img :src="thumbnailPreview" alt="Course Thumbnail" class="w-64 h-36 object-cover rounded-2xl border border-slate-200 shadow-sm">
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-800 block">কোর্সের বিবরণ ও উদ্দেশ্য <span class="text-rose-500">*</span></label>
                <textarea name="short_description" rows="4" required 
                          class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-purple-500 outline-none leading-relaxed">{{ old('short_description', $course->short_description) }}</textarea>
            </div>
        </div>

        <!-- SECTION 4: Interactive Dynamic Curriculum Builder -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-black text-sm">4</div>
                    <div>
                        <h3 class="font-heading font-extrabold text-lg text-slate-900">অধ্যায়ভিত্তিক পূর্ণাঙ্গ কারিকুলাম</h3>
                    </div>
                </div>

                <button type="button" @click="addModule()" 
                        class="px-4 py-2 rounded-xl bg-purple-50 hover:bg-purple-100 text-purple-700 font-extrabold text-xs transition-colors flex items-center gap-1.5 shrink-0 self-start sm:self-auto">
                    <span>+ নতুন মডিউল যোগ করুন</span>
                </button>
            </div>

            <!-- Modules List -->
            <div class="space-y-5">
                <template x-for="(module, mIndex) in modules" :key="mIndex">
                    <div class="p-5 sm:p-6 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-4 relative group">
                        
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
                                    class="text-rose-500 hover:text-rose-700 hover:bg-rose-50 p-2 rounded-xl text-xs font-bold transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>

                        <!-- Topics inside this Module -->
                        <div class="space-y-2 pl-9">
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

                            <div class="pt-1">
                                <button type="button" @click="addTopic(mIndex)" 
                                        class="inline-flex items-center gap-1 text-xs font-bold text-purple-700 hover:text-purple-900 py-1">
                                    <span>+ আরও পাঠ যোগ করুন</span>
                                </button>
                            </div>
                        </div>

                    </div>
                </template>
            </div>
        </div>

        <!-- Submit Card -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm text-right">
            <button type="submit" 
                    class="px-8 py-3.5 rounded-2xl bg-purple-700 hover:bg-purple-800 text-white font-extrabold text-xs sm:text-sm shadow-md transition-all">
                পরিবর্তন সংরক্ষণ করুন (Save Changes)
            </button>
        </div>

    </form>

</div>
@endsection
