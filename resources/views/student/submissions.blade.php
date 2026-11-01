<!DOCTYPE html>
<html lang="bn" class="h-full bg-[#F8FAFC]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>আমার জমাকৃত কাজ ও প্রুফ হিস্ট্রি — Morning-IT</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=2">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/morning-theme.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Hind Siliguri', 'Plus Jakarta Sans', 'Noto Sans Bengali', sans-serif; -webkit-font-smoothing: antialiased; }
        h1, h2, h3, h4, h5, h6, .font-heading { font-family: 'Outfit', 'Hind Siliguri', 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="h-full antialiased text-slate-800" x-data="{ sidebarOpen: false }">

<div class="min-h-screen flex flex-col lg:flex-row p-3 sm:p-5 gap-4 sm:gap-5">

    <!-- Left Sidebar -->
    @include('student.partials.sidebar')

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col space-y-5 min-w-0">
        
        <!-- Top App Bar & Profile Panel -->
        @include('student.partials.topbar', ['pageTitle' => 'Task Submissions'])

        <header class="bg-white rounded-3xl px-6 py-5 border border-slate-200/80 shadow-[0_4px_25px_rgba(0,0,0,0.03)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading font-black text-2xl text-slate-950">আমার জমাকৃত কাজ ও প্রুফ হিস্ট্রি</h1>
                <p class="text-xs text-slate-500">আপনার সম্পন্ন করা সকল মাইক্রো জব সাবমিশন, ভেরিফিকেশন স্ট্যাটাস ও মেন্টর ফিডব্যাক।</p>
            </div>
            <a href="{{ route('student.tasks') }}" class="px-5 py-2.5 rounded-2xl bg-orange-50 hover:bg-orange-100 text-orange-800 font-extrabold text-xs border border-orange-200 flex items-center gap-2">
                <span>← নতুন কাজ দেখুন</span>
            </a>
        </header>

        <!-- Submissions Table -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-black text-slate-400 uppercase tracking-wider">
                            <th class="py-3 px-4">কাজের নাম ও ক্যাটাগরি</th>
                            <th class="py-3 px-4">রিওয়ার্ড ফি</th>
                            <th class="py-3 px-4">জমা দেওয়ার তারিখ</th>
                            <th class="py-3 px-4">সাবমিট করা প্রুফ</th>
                            <th class="py-3 px-4 text-center">স্ট্যাটাস</th>
                            <th class="py-3 px-4">মেন্টর ফিডব্যাক</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($submissions as $sub)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-4 px-4">
                                <p class="font-bold text-slate-900">{{ ($sub->job ?? $sub->microJob)?->title ?? 'Micro-Task' }}</p>
                                <span class="text-[10px] text-slate-400 font-mono uppercase">{{ ($sub->job ?? $sub->microJob)?->category ?? 'Action' }}</span>
                            </td>
                            <td class="py-4 px-4 font-mono font-bold text-emerald-700">
                                ৳ {{ number_format($sub->earned_amount ?? (($sub->job ?? $sub->microJob)?->reward_amount ?? 0), 2) }}
                            </td>
                            <td class="py-4 px-4 font-mono text-slate-500">
                                {{ $sub->created_at->format('d M Y, h:i A') }}
                            </td>
                            <td class="py-4 px-4 max-w-xs">
                                @if($sub->proof_text)
                                <p class="text-slate-700 line-clamp-2">{{ $sub->proof_text }}</p>
                                @endif
                                @if($sub->proof_link)
                                <a href="{{ $sub->proof_link }}" target="_blank" class="text-pink-600 font-bold hover:underline inline-flex items-center gap-1 mt-0.5 truncate max-w-[200px]">
                                    <svg class="w-3.5 h-3.5 text-pink-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    <span>{{ $sub->proof_link }}</span>
                                </a>
                                @endif
                                @if($sub->preview_url || $sub->screenshot_path)
                                @php
                                    $studentMediaUrl = $sub->preview_url ?: \App\Services\CloudStorageService::getUrl($sub->screenshot_path, $sub->storage_disk);
                                @endphp
                                <a href="{{ $studentMediaUrl }}" target="_blank" class="text-xs font-bold text-blue-600 hover:underline inline-flex items-center gap-1 mt-1">
                                    <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>প্রিভিউ দেখুন</span>
                                </a>
                                @endif
                                @if($sub->has_downloadable_file || $sub->source_download_url)
                                <a href="{{ route('student.submissions.download', $sub->id) }}" class="text-xs font-bold text-indigo-600 hover:underline inline-flex items-center gap-1 mt-1">
                                    <svg class="w-3.5 h-3.5 text-indigo-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    <span>ডাউনলোড ({{ $sub->download_file_size ?? 'ফাইল' }})</span>
                                </a>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase {{ $sub->status_badge }}">
                                    {{ $sub->status }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-slate-600 text-xs">
                                {{ $sub->admin_feedback ?: 'পর্যালোচনা চলছে...' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400">
                                আপনি এখনও কোনো মাইক্রো জবের প্রুফ জমা দেননি।
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-4">
                {{ $submissions->links() }}
            </div>
        </div>
    </main>
</div>

</body>
</html>
