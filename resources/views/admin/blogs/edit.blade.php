@extends('layouts.admin')

@section('title', 'Edit Blog Post: ' . $post->title . ' — Morning-IT Admin')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="{
    title: {{ Js::from(old('title', $post->title)) }},
    slug: {{ Js::from(old('slug', $post->slug)) }},
    customSlug: true,
    category: {{ Js::from(old('category', $post->category)) }},
    categories: {{ Js::from($categories ?? \App\Models\BlogPost::getAllCategories()) }},
    showAddCategory: false,
    newCategoryInput: '',
    addingCategory: false,
    categoryFeedback: '',
    categoryFeedbackType: '',
    async addCustomCategory() {
        const name = this.newCategoryInput.trim();
        if (!name) return;
        this.addingCategory = true;
        this.categoryFeedback = '';
        try {
            const res = await fetch('{{ route('admin.blogs.categories.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ name: name, _token: '{{ csrf_token() }}' })
            });
            const data = await res.json();
            if (data.success) {
                if (data.categories && Array.isArray(data.categories)) {
                    this.categories = data.categories;
                } else if (!this.categories.some(c => c.name === name)) {
                    this.categories.push({ name: name, is_default: false });
                }
                this.category = name;
                this.newCategoryInput = '';
                this.showAddCategory = false;
                this.categoryFeedback = data.message;
                this.categoryFeedbackType = 'success';
                setTimeout(() => { this.categoryFeedback = ''; }, 4000);
            } else {
                this.categoryFeedback = data.message || 'ত্রুটি ঘটেছে। আবার চেষ্টা করুন।';
                this.categoryFeedbackType = 'error';
            }
        } catch (e) {
            this.categoryFeedback = 'সার্ভার সংযোগ সমস্যা। আবার চেষ্টা করুন।';
            this.categoryFeedbackType = 'error';
        } finally {
            this.addingCategory = false;
        }
    },
    async deleteCustomCategory(name) {
        if (!confirm(`আপনি কি নিশ্চিত যে '${name}' ক্যাটাগরিটি তালিকা থেকে মুছে ফেলতে চান?`)) return;
        try {
            const res = await fetch('{{ route('admin.blogs.categories.destroy') }}', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ name: name, _token: '{{ csrf_token() }}' })
            });
            const data = await res.json();
            if (data.success) {
                if (data.categories && Array.isArray(data.categories)) {
                    this.categories = data.categories;
                } else {
                    this.categories = this.categories.filter(c => c.name !== name);
                }
                if (this.category === name) {
                    this.category = this.categories.length > 0 ? this.categories[0].name : '';
                }
                this.categoryFeedback = data.message;
                this.categoryFeedbackType = 'success';
                setTimeout(() => { this.categoryFeedback = ''; }, 4000);
            } else {
                alert(data.message || 'মুছে ফেলা সম্ভব হয়নি');
            }
        } catch (e) {
            alert('সার্ভার ত্রুটি! আবার চেষ্টা করুন।');
        }
    },
    thumbnailType: 'file',
    imagePreview: null,
    selectedFileName: '',
    selectedFileSize: '',
    previewUploadedImage(event) {
        const file = event.target.files[0];
        if (file) {
            this.imagePreview = URL.createObjectURL(file);
            this.selectedFileName = file.name;
            const sizeInMb = (file.size / (1024 * 1024)).toFixed(2);
            this.selectedFileSize = sizeInMb > 0.05 ? `${sizeInMb} MB` : `${(file.size / 1024).toFixed(1)} KB`;
        }
    },
    clearUploadedImage() {
        this.imagePreview = null;
        this.selectedFileName = '';
        this.selectedFileSize = '';
        const fileInput = document.getElementById('thumbnail_file_input_edit');
        if (fileInput) fileInput.value = '';
    }
}">

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <a href="{{ route('admin.blogs.index') }}" class="hover:text-pink-600 transition-colors">Blog Posts</a>
                <span>/</span>
                <span class="text-pink-600">Edit #{{ $post->id }}</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-900 tracking-tight">Edit Blog Article</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 line-clamp-1">আর্টিকেলের শিরোনাম, ক্যাটাগরি, থাম্বনেইল বা পূর্ণাঙ্গ কন্টেন্ট সংশোধন করুন।</p>
        </div>

        <div class="flex items-center gap-3">
            @if($post->is_published)
            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" 
               class="px-4 py-2.5 rounded-2xl bg-pink-50 hover:bg-pink-100 text-pink-700 font-bold text-xs transition-all flex items-center gap-1.5 shadow-xs">
                <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>View Live Post</span>
            </a>
            @endif

            <a href="{{ route('admin.blogs.index') }}" 
               class="px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Back to List</span>
            </a>
        </div>
    </div>

    @if (isset($errors) && $errors->any())
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
        <div class="font-bold flex items-center gap-2 mb-2">
            <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span>নিচের ত্রুটিগুলো সংশোধন করুন:</span>
        </div>
        <ul class="list-disc list-inside space-y-1 text-xs sm:text-sm text-rose-700">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Form -->
    <form action="{{ route('admin.blogs.update', $post->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            <!-- Left: Main Content (2 Columns) -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Title & Slug Card -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm space-y-5">
                    <div>
                        <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Article Title (শিরোনাম) <span class="text-pink-600">*</span>
                        </label>
                        <input type="text" 
                               name="title" 
                               id="title" 
                               required
                               x-model="title"
                               value="{{ old('title', $post->title) }}"
                               class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500 text-slate-800 text-base sm:text-lg font-semibold placeholder:text-slate-300 transition-all">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="slug" class="block text-xs font-bold text-slate-500 uppercase tracking-wider">
                                URL Slug (পার্মালিংক)
                            </label>
                            <span class="text-[11px] text-amber-600 font-semibold">সতর্কতা: স্ল্যাগ পরিবর্তন করলে পূর্বের লিংক পরিবর্তিত হবে</span>
                        </div>
                        <div class="flex items-center rounded-2xl border border-slate-200 bg-slate-50/70 overflow-hidden focus-within:ring-2 focus-within:ring-pink-500/20 focus-within:border-pink-500 transition-all">
                            <span class="px-3.5 py-2.5 text-xs text-slate-400 font-mono bg-slate-100/60 border-r border-slate-200 shrink-0">/blog/</span>
                            <input type="text" 
                                   name="slug" 
                                   id="slug" 
                                   x-model="slug"
                                   value="{{ old('slug', $post->slug) }}"
                                   class="w-full px-3.5 py-2.5 text-xs sm:text-sm font-mono border-0 focus:outline-none bg-transparent text-slate-800">
                        </div>
                    </div>

                    <!-- Category Selector (Full Interactive + Native Fallback) -->
                    <div class="pt-2 border-t border-slate-100">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                Category (ক্যাটাগরি) <span class="text-pink-600">*</span>
                            </label>
                            <span class="text-[11px] text-slate-400">ক্লিক করে সিলেক্ট করুন অথবা নতুন ক্যাটাগরি তৈরি করুন</span>
                        </div>

                        <!-- Real-time Status Alert -->
                        <div x-show="categoryFeedback" x-transition class="mb-3 p-3 rounded-2xl text-xs font-bold flex items-center gap-2 shadow-xs"
                             :class="categoryFeedbackType === 'success' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200'">
                            <svg x-show="categoryFeedbackType === 'success'" class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <svg x-show="categoryFeedbackType === 'error'" class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            <span x-text="categoryFeedback"></span>
                        </div>

                        <!-- Category Pills Container -->
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <template x-for="cat in categories" :key="cat.name">
                                <div class="inline-flex items-center rounded-xl transition-all select-none"
                                     :class="category === cat.name ? 'bg-[#E11D74] text-white shadow-sm shadow-pink-500/25 ring-2 ring-pink-400/30' : 'bg-slate-100 hover:bg-slate-200 text-slate-700'">
                                    <button type="button" 
                                            @click="category = cat.name"
                                            class="px-3.5 py-2 text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer">
                                        <span x-text="cat.name"></span>
                                        <span x-show="category === cat.name" class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                    </button>
                                    <!-- Delete button only for custom added categories (protected defaults cannot be deleted) -->
                                    <button type="button" 
                                            x-show="!cat.is_default"
                                            @click.stop="deleteCustomCategory(cat.name)"
                                            title="এই ক্যাটাগরিটি ডিলিট করুন"
                                            class="pr-2.5 pl-0.5 text-xs opacity-60 hover:opacity-100 hover:text-red-300 transition-opacity cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            </template>

                            <!-- Add New Category Trigger Button -->
                            <button type="button" 
                                    @click="showAddCategory = !showAddCategory; if(showAddCategory) $nextTick(() => $refs.newCatInput.focus())"
                                    class="px-3.5 py-2 rounded-xl text-xs font-extrabold border-2 border-dashed border-pink-400/90 hover:border-pink-600 bg-pink-50/70 hover:bg-pink-100 text-pink-700 transition-all flex items-center gap-1.5 shadow-xs cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                <span>+ নতুন ক্যাটাগরি</span>
                            </button>
                        </div>

                        <!-- Smooth Inline Quick-Add Box -->
                        <div x-show="showAddCategory" x-transition class="p-4 rounded-2xl bg-gradient-to-r from-pink-50/80 to-slate-50 border border-pink-200 mb-3 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-extrabold text-slate-800 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-pink-600"></span>
                                    <span>নতুন ক্যাটাগরির নাম লিখুন (ডাটাবেজে সংরক্ষিত হবে)</span>
                                </span>
                                <button type="button" @click="showAddCategory = false; newCategoryInput = ''" class="text-xs text-slate-400 hover:text-slate-600 cursor-pointer">✕ বাতিল</button>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="text" 
                                       x-ref="newCatInput"
                                       x-model="newCategoryInput" 
                                       @keydown.enter.prevent="addCustomCategory()"
                                       placeholder="যেমন: কৃত্রিম বুদ্ধিমত্তা, সাইবার সিকিউরিটি, পাইথন..."
                                       class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 text-xs text-slate-800 outline-none transition-all">
                                <button type="button" 
                                        @click="addCustomCategory()" 
                                        :disabled="addingCategory || !newCategoryInput.trim()"
                                        class="px-5 py-2.5 rounded-xl bg-[#E11D74] hover:bg-[#C51162] disabled:opacity-50 text-white text-xs font-extrabold shrink-0 shadow-sm transition-all flex items-center gap-1.5 cursor-pointer">
                                    <span x-show="addingCategory" class="w-3.5 h-3.5 rounded-full border-2 border-white border-t-transparent animate-spin"></span>
                                    <span x-text="addingCategory ? 'যোগ হচ্ছে...' : 'যোগ করুন'"></span>
                                </button>
                            </div>
                        </div>

                        <!-- Active Selected Category Input & Dropdown -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                            <div>
                                <label for="category_select" class="block text-[11px] font-bold text-slate-500 mb-1">ড্রপডাউন থেকে নির্বাচন করুন:</label>
                                <select id="category_select" 
                                        x-model="category" 
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500">
                                    <template x-for="cat in categories" :key="cat.name">
                                        <option :value="cat.name" x-text="cat.name" :selected="category === cat.name"></option>
                                    </template>
                                </select>
                            </div>

                            <div>
                                <label for="category" class="block text-[11px] font-bold text-slate-500 mb-1">সিলেক্টেড ক্যাটাগরি (ফরম ইনপুট):</label>
                                <div class="relative">
                                    <input type="text" 
                                           name="category" 
                                           id="category" 
                                           required
                                           x-model="category"
                                           value="{{ old('category', $post->category) }}"
                                           placeholder="ক্যাটাগরির নাম..."
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500 text-slate-800 text-xs font-bold transition-all">
                                    <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[10px] font-extrabold px-2 py-0.5 rounded-lg bg-pink-100 text-pink-700 pointer-events-none">
                                        Active
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Excerpt Card -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm space-y-3">
                    <div class="flex items-center justify-between">
                        <label for="excerpt" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Short Summary / Excerpt (সংক্ষিপ্ত বিবরণ)
                        </label>
                        <span class="text-[11px] text-slate-400 font-medium">কার্ড ও হোমপেজে প্রদর্শিত হবে (ঐচ্ছিক)</span>
                    </div>
                    <textarea name="excerpt" 
                              id="excerpt" 
                              rows="3" 
                              class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500 text-slate-800 text-sm placeholder:text-slate-300 transition-all">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>

                <!-- Full Content Card -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm space-y-3">
                    <div class="flex items-center justify-between">
                        <label for="content" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Full Article Content (মূল বিষয়বস্তু) <span class="text-pink-600">*</span>
                        </label>
                        <span class="text-[11px] text-slate-400 font-mono">HTML & Markdown Supported</span>
                    </div>
                    <textarea name="content" 
                              id="content" 
                              rows="18" 
                              required
                              class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500 text-slate-800 text-sm font-sans leading-relaxed placeholder:text-slate-300 transition-all">{{ old('content', $post->content) }}</textarea>
                </div>

            </div>

            <!-- Right: Sidebar Settings (1 Column) -->
            <div class="space-y-6">

                <!-- Publishing Card -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm space-y-5">
                    <h3 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Publish Settings</span>
                    </h3>

                    <!-- Status Toggle -->
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-700">Status</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider"
                                  :class="$refs.isPublishedCheckbox && $refs.isPublishedCheckbox.checked ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'">
                                <span x-text="$refs.isPublishedCheckbox && $refs.isPublishedCheckbox.checked ? 'Published' : 'Draft'"></span>
                            </span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" 
                                   name="is_published" 
                                   value="1" 
                                   x-ref="isPublishedCheckbox"
                                   {{ old('is_published', $post->is_published ? '1' : '0') == '1' ? 'checked' : '' }}
                                   class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                            <span class="ml-3 text-xs font-bold text-slate-700">Make Article Public</span>
                        </label>
                    </div>

                    <!-- Publish Date -->
                    <div>
                        <label for="published_at" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                            Publish Date (তারিখ)
                        </label>
                        <input type="date" 
                               name="published_at" 
                               id="published_at" 
                               value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d') : date('Y-m-d')) }}"
                               class="w-full px-3.5 py-2.5 rounded-2xl border border-slate-200 text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500">
                    </div>

                    <!-- Author Name -->
                    <div>
                        <label for="author" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                            Author (লেখক) <span class="text-pink-600">*</span>
                        </label>
                        <input type="text" 
                               name="author" 
                               id="author" 
                               required
                               value="{{ old('author', $post->author) }}"
                               class="w-full px-3.5 py-2.5 rounded-2xl border border-slate-200 text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500">
                    </div>

                    <!-- Reading Time -->
                    <div>
                        <label for="read_time" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                            Reading Time (পাঠের সময়)
                        </label>
                        <input type="text" 
                               name="read_time" 
                               id="read_time" 
                               value="{{ old('read_time', $post->read_time) }}"
                               class="w-full px-3.5 py-2.5 rounded-2xl border border-slate-200 text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500">
                    </div>

                    <!-- Submit Buttons -->
                    <div class="pt-2 border-t border-slate-100 flex flex-col gap-2.5">
                        <button type="submit" 
                                class="w-full py-3.5 px-4 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-extrabold text-sm shadow-md shadow-pink-500/25 hover:scale-[1.01] transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Save Changes (আপডেট করুন)</span>
                        </button>
                        
                        <a href="{{ route('admin.blogs.index') }}" 
                           class="w-full py-2.5 px-4 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs text-center transition-all">
                            Cancel
                        </a>
                    </div>
                </div>

                <!-- Featured Image / Thumbnail Card -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Featured Thumbnail</span>
                        </h3>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">Cover</span>
                    </div>

                    <!-- Current Thumbnail Preview -->
                    @if($post->thumbnail)
                    <div class="space-y-1.5">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">বর্তমান ছবি (Current Image):</span>
                        <div class="rounded-xl overflow-hidden border border-slate-200 shadow-xs max-h-40 bg-slate-950">
                            <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" class="w-full h-36 object-cover">
                        </div>
                    </div>
                    @endif

                    <!-- Tab Switcher: Replace File vs Replace URL -->
                    <div class="flex items-center p-1 bg-slate-100 rounded-xl">
                        <button type="button" 
                                @click="thumbnailType = 'file'" 
                                :class="thumbnailType === 'file' ? 'bg-white text-slate-900 shadow-sm font-bold' : 'text-slate-600 font-medium'"
                                class="flex-1 py-1.5 text-xs rounded-lg transition-all text-center cursor-pointer">
                            Upload New File
                        </button>
                        <button type="button" 
                                @click="thumbnailType = 'url'" 
                                :class="thumbnailType === 'url' ? 'bg-white text-slate-900 shadow-sm font-bold' : 'text-slate-600 font-medium'"
                                class="flex-1 py-1.5 text-xs rounded-lg transition-all text-center cursor-pointer">
                            Change URL / Path
                        </button>
                    </div>

                    <!-- File Upload Input (Native Label + File Drag/Click) -->
                    <div x-show="thumbnailType === 'file'" class="space-y-3">
                        <label for="thumbnail_file_input_edit" class="flex flex-col items-center justify-center p-5 border-2 border-dashed border-slate-200 hover:border-pink-500 rounded-2xl cursor-pointer bg-slate-50/60 hover:bg-pink-50/20 transition-all group">
                            <div class="w-10 h-10 rounded-xl bg-pink-50 text-pink-600 group-hover:scale-110 flex items-center justify-center transition-transform mb-1.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            </div>
                            <span class="text-xs font-bold text-slate-800">নতুন ছবি প্রতিস্থাপন করতে ক্লিক করুন</span>
                            <span class="text-[10px] text-slate-400 mt-0.5">PNG, JPG, WEBP, GIF (সর্বোচ্চ ১০MB)</span>
                            <input type="file" 
                                   id="thumbnail_file_input_edit"
                                   name="thumbnail_file" 
                                   accept="image/*" 
                                   @change="previewUploadedImage($event)"
                                   class="sr-only">
                        </label>

                        <!-- Selected File Info & Live Preview -->
                        <div x-show="imagePreview" x-transition class="p-3 rounded-2xl border border-emerald-200 bg-emerald-50/60 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 min-w-0">
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-emerald-950 truncate" x-text="selectedFileName || 'New Image Chosen'"></p>
                                        <p class="text-[10px] text-emerald-700" x-text="selectedFileSize"></p>
                                    </div>
                                </div>
                                <button type="button" @click="clearUploadedImage()" class="text-xs text-rose-600 hover:text-rose-800 font-bold px-2 py-1 rounded-lg hover:bg-rose-100/50 transition-colors cursor-pointer">
                                    ✕ বাতিল
                                </button>
                            </div>
                            <div class="rounded-xl overflow-hidden border border-emerald-200 shadow-sm max-h-48 bg-slate-950">
                                <img :src="imagePreview" alt="Thumbnail Preview" class="w-full h-44 object-cover">
                            </div>
                        </div>
                    </div>

                    <!-- Image URL Input -->
                    <div x-show="thumbnailType === 'url'" class="space-y-2">
                        <label for="thumbnail_url_input" class="block text-xs font-bold text-slate-600">
                            Image URL or Asset Path
                        </label>
                        <input type="text" 
                               name="thumbnail_url" 
                               id="thumbnail_url_input" 
                               value="{{ old('thumbnail_url', $post->thumbnail) }}"
                               placeholder="e.g. images/banners/graphic.webp or https://..."
                               class="w-full px-3.5 py-2.5 rounded-2xl border border-slate-200 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500">
                    </div>
                </div>

                <!-- Danger Zone / Delete Post -->
                <div class="bg-rose-50/60 rounded-3xl p-6 border border-rose-200/80 space-y-3">
                    <h4 class="text-xs font-black text-rose-700 uppercase tracking-wider">Danger Zone</h4>
                    <p class="text-xs text-rose-600 leading-relaxed">এই ব্লগ পোস্টটি ডিলিট করলে এটি ওয়েবসাইট থেকে সম্পূর্ণভাবে মুছে যাবে।</p>
                    
                    <button type="button"
                            onclick="if(confirm('Are you sure you want to permanently delete this blog post? This action cannot be undone.')) { document.getElementById('delete-post-form').submit(); }"
                            class="w-full py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs transition-all shadow-sm cursor-pointer">
                        Delete This Article
                    </button>
                </div>

            </div>

        </div>
    </form>

    <form id="delete-post-form" action="{{ route('admin.blogs.destroy', $post->id) }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

</div>
@endsection
