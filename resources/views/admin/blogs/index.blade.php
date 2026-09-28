@extends('layouts.admin')

@section('title', 'Blog Posts & Articles Manager — Morning-IT Admin')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <span>Admin</span>
                <span>/</span>
                <span class="text-pink-600">Blog Posts</span>
            </div>
            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 tracking-tight">Blog & Articles Manager</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">কোর্সের স্কিল গাইডলাইন, মার্কেটপ্লেস স্ট্র্যাটেজি ও ব্লগ পোস্ট তৈরি, এডিট এবং পাবলিশ পরিচালনা করুন।</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('blog.index') }}" target="_blank" 
               class="px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-xs transition-all flex items-center gap-1.5 shadow-sm">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>View Live Blog</span>
            </a>

            <a href="{{ route('admin.blogs.create') }}" 
               class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-extrabold text-xs shadow-md shadow-pink-500/20 transition-all flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Add New Blog Post</span>
            </a>
        </div>
    </div>

    <!-- 4 Summary Metric Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- Total Posts -->
        <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex items-center gap-4 hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Articles</span>
                <p class="font-heading font-black text-2xl text-slate-900 tracking-tight">{{ $stats['total'] }}</p>
            </div>
        </div>

        <!-- Published & Live -->
        <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex items-center gap-4 hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Published (Live)</span>
                <p class="font-heading font-black text-2xl text-emerald-600 tracking-tight">{{ $stats['published'] }}</p>
            </div>
        </div>

        <!-- Drafts -->
        <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex items-center gap-4 hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Drafts</span>
                <p class="font-heading font-black text-2xl text-amber-600 tracking-tight">{{ $stats['draft'] }}</p>
            </div>
        </div>

        <!-- Total Views -->
        <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex items-center gap-4 hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-2xl bg-pink-50 text-pink-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Views</span>
                <p class="font-heading font-black text-2xl text-pink-600 tracking-tight">{{ number_format($stats['total_views'] ?? 0) }}</p>
            </div>
        </div>

    </div>

    <!-- Search, Filter & Table Container -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        
        <!-- Filter and Search Bar -->
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            
            <!-- Status & Category Pills -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0">
                <a href="{{ route('admin.blogs.index') }}" 
                   class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all {{ !request('status') && !request('category') ? 'bg-[#0A1128] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    All ({{ $stats['total'] }})
                </a>
                <a href="{{ route('admin.blogs.index', ['status' => 'published', 'category' => request('category'), 'search' => request('search')]) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all {{ request('status') === 'published' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
                    Published ({{ $stats['published'] }})
                </a>
                <a href="{{ route('admin.blogs.index', ['status' => 'draft', 'category' => request('category'), 'search' => request('search')]) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all {{ request('status') === 'draft' ? 'bg-amber-500 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-amber-50 hover:text-amber-700' }}">
                    Drafts ({{ $stats['draft'] }})
                </a>
            </div>

            <!-- Search Form -->
            <form method="GET" action="{{ route('admin.blogs.index') }}" class="flex items-center gap-2">
                @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
                @endif

                <div class="relative min-w-[240px] sm:min-w-[300px]">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles, author, topic..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:outline-none focus:bg-white focus:border-pink-500 focus:ring-2 focus:ring-pink-500/10 transition-all">
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-[#0A1128] hover:bg-pink-600 text-white font-extrabold text-xs shadow-sm transition-all shrink-0">
                    Search
                </button>
                @if(request('search') || request('status') || request('category'))
                <a href="{{ route('admin.blogs.index') }}" class="p-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition-all flex items-center justify-center" title="Reset Filters">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
                @endif
            </form>

        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs whitespace-nowrap">
                <thead class="bg-slate-50/90 border-b border-slate-200/80 text-slate-500 font-extrabold uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-4 px-5">Article & Details</th>
                        <th class="py-4 px-5">Category</th>
                        <th class="py-4 px-5">Author & Read Time</th>
                        <th class="py-4 px-5">Views</th>
                        <th class="py-4 px-5">Status</th>
                        <th class="py-4 px-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($posts as $post)
                    <tr class="hover:bg-pink-50/40 transition-colors group">
                        
                        <!-- Thumbnail + Title + Excerpt -->
                        <td class="py-4 px-5 max-w-md">
                            <div class="flex items-center gap-3.5">
                                <div class="w-14 h-11 rounded-xl bg-slate-900 overflow-hidden shrink-0 border border-slate-200 shadow-sm">
                                    <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                </div>
                                <div class="space-y-0.5 overflow-hidden">
                                    <a href="{{ route('admin.blogs.edit', $post->id) }}" class="font-bold text-sm text-slate-900 group-hover:text-pink-600 transition-colors line-clamp-1 block">
                                        {{ $post->title }}
                                    </a>
                                    <div class="flex items-center gap-2 text-[11px] text-slate-400">
                                        <span class="font-mono">/blog/{{ $post->slug }}</span>
                                        <span>•</span>
                                        <span>{{ $post->created_at ? \Carbon\Carbon::parse($post->created_at)->format('M d, Y') : date('M d, Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Category -->
                        <td class="py-4 px-5 whitespace-nowrap">
                            <a href="{{ route('admin.blogs.index', ['category' => $post->category]) }}" 
                               class="inline-block px-3 py-1 rounded-full text-[11px] font-extrabold bg-pink-50 text-pink-700 border border-pink-200 hover:bg-pink-100 transition-colors">
                                {{ $post->category }}
                            </a>
                        </td>

                        <!-- Author & Read Time -->
                        <td class="py-4 px-5 whitespace-nowrap text-slate-600">
                            <div class="space-y-0.5">
                                <p class="font-bold text-slate-800 text-xs">{{ $post->author }}</p>
                                <p class="text-slate-400 text-[11px]">{{ $post->read_time }}</p>
                            </div>
                        </td>

                        <!-- Views -->
                        <td class="py-4 px-5 whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 font-mono font-bold text-xs">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <span>{{ number_format($post->views_count) }}</span>
                            </div>
                        </td>

                        <!-- Status Badge -->
                        <td class="py-4 px-5 whitespace-nowrap">
                            @if($post->is_published)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span>Live & Published</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-amber-50 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    <span>Draft</span>
                                </span>
                            @endif
                        </td>

                        <!-- Quick Actions -->
                        <td class="py-4 px-5 whitespace-nowrap text-right">
                            <div class="inline-flex items-center justify-end gap-2">
                                
                                <!-- View Live -->
                                <a href="{{ route('blog.show', $post->slug) }}" target="_blank"
                                   class="p-2 rounded-xl border border-slate-200 hover:border-pink-500 hover:text-pink-600 bg-white text-slate-600 text-xs font-bold transition-all flex items-center justify-center" 
                                   title="Open Live Article">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>

                                <!-- Edit -->
                                <a href="{{ route('admin.blogs.edit', $post->id) }}" 
                                   class="px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-sm transition-all flex items-center gap-1"
                                   title="Edit Blog Post">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    <span>Edit</span>
                                </a>

                                <!-- 1-Click Toggle Publish -->
                                <form action="{{ route('admin.blogs.toggle-publish', $post->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="px-3 py-1.5 rounded-xl {{ $post->is_published ? 'border border-slate-200 hover:bg-slate-100 text-slate-700' : 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm' }} text-xs font-bold transition-all shrink-0"
                                            title="Toggle publish / draft state">
                                        {{ $post->is_published ? 'Draft' : 'Publish' }}
                                    </button>
                                </form>

                                <!-- Delete -->
                                <form action="{{ route('admin.blogs.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this blog post?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-xl text-rose-500 hover:bg-rose-50 hover:text-rose-700 text-xs font-bold transition-colors" title="Delete Article">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center">
                            <div class="max-w-xs mx-auto space-y-3">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                                    <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                </div>
                                <p class="text-slate-800 font-bold text-sm">কোনো ব্লগ আর্টিকেল পাওয়া যায়নি</p>
                                <p class="text-xs text-slate-400">নতুন আর্টিকেল যোগ করতে উপরের "Add New Blog Post" বাটনে ক্লিক করুন।</p>
                                <a href="{{ route('admin.blogs.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-pink-600 text-white font-bold text-xs shadow-md">
                                    <span>+ তৈরি করুন</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($posts->hasPages())
        <div class="p-5 border-t border-slate-100">
            {{ $posts->links() }}
        </div>
        @endif

    </div>

</div>
@endsection
