<!DOCTYPE html>
<html lang="bn" class="h-full bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>সাময়িক কারিগরি ত্রুটি — Morning-IT</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&family=Outfit:wght@600;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Hind Siliguri', sans-serif; }
        .font-heading { font-family: 'Outfit', 'Hind Siliguri', sans-serif; }
    </style>
</head>
<body class="h-full flex items-center justify-center p-4 text-slate-100 antialiased">
    <div class="max-w-lg w-full bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 text-center space-y-6 shadow-2xl relative overflow-hidden">
        <div class="absolute -top-12 -right-12 w-36 h-36 bg-pink-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-12 -left-12 w-36 h-36 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-[#E11D74] to-[#C51162] text-white flex items-center justify-center mx-auto shadow-lg shadow-pink-500/25">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>

        <div class="space-y-2">
            <span class="px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-rose-500/20 text-rose-300 border border-rose-500/30">
                Server Maintenance / 500
            </span>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-white">
                সাময়িক কারিগরি সমস্যা হচ্ছে
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                অনাকাঙ্ক্ষিত ত্রুটির জন্য আমরা দুঃখিত। আমাদের সিস্টেম অটোমেটিক এই সমস্যার লগ সংরক্ষণ করেছে এবং টেকনিক্যাল টিম খুব দ্রুত এটি পর্যবেক্ষণ করছে।
            </p>

            @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'superadmin']))
            <div class="mt-4 p-4 bg-slate-950/90 rounded-2xl border border-rose-500/40 text-left font-mono text-xs text-rose-300 overflow-x-auto max-h-60 space-y-1">
                <p class="font-bold text-rose-400">⚠️ Admin Error Trace (Only visible to Admin):</p>
                <p class="text-white break-words">{{ $exception?->getMessage() ?: 'No specific error message provided.' }}</p>
                @if($exception?->getFile())
                <p class="text-[10px] text-slate-400 mt-1 break-all">{{ $exception?->getFile() }}:{{ $exception?->getLine() }}</p>
                @endif
            </div>
            @endif
        </div>

        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ url('/') }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-bold text-xs shadow-lg shadow-pink-500/25 transition-all text-center">
                ← হোমপেজে ফিরে যান
            </a>
            <a href="https://wa.me/8801700000000" target="_blank" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs border border-slate-700 transition-all text-center flex items-center justify-center gap-2">
                <span>সাপোর্টে মেসেজ দিন</span>
            </a>
        </div>
    </div>
</body>
</html>
