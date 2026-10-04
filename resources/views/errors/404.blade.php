<!DOCTYPE html>
<html lang="bn" class="h-full bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>পেইজটি পাওয়া যায়নি — Morning-IT</title>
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
        <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-pink-500 to-rose-600 text-white flex items-center justify-center mx-auto shadow-lg shadow-pink-500/25">
            <span class="font-heading font-black text-2xl">404</span>
        </div>

        <div class="space-y-2">
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-white">
                অনুরোধকৃত পেইজটি খুঁজে পাওয়া যায়নি
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                আপনি যে পেইজটিতে প্রবেশের চেষ্টা করছেন সেটি হয়তো মুছে ফেলা হয়েছে বা লিংকটি পরিবর্তিত হয়েছে।
            </p>
        </div>

        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ url('/') }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-bold text-xs shadow-lg shadow-pink-500/25 transition-all text-center">
                ← হোমপেজে ফিরে যান
            </a>
            @auth
            <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('student.dashboard') }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs border border-slate-700 transition-all text-center">
                ড্যাশবোর্ডে যান
            </a>
            @endauth
        </div>
    </div>
</body>
</html>
