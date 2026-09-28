@extends('layouts.admin')

@section('title', 'Manager Accounts & Role Management — Morning-IT Admin')

@section('content')
<div class="space-y-8 max-w-7xl mx-auto">
    
    <!-- Top Clean Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider">
                <span>Management</span>
                <span>/</span>
                <span class="text-pink-600">Managers</span>
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">ম্যানেজার অ্যাকাউন্ট ও অ্যাক্সেস</h1>
            <p class="text-xs sm:text-sm text-slate-500">
                ম্যানেজার যুক্ত করুন এবং রোল পারমিশন ম্যাট্রিক্স থেকে টিক চিহ্ন দিয়ে কাজের পরিধি নির্ধারণ করুন।
            </p>
        </div>

        <a href="{{ route('admin.roles.index') }}" class="px-5 py-2.5 rounded-2xl bg-[#0A1128] hover:bg-[#E11D74] text-white font-extrabold text-xs shadow-md transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            <span>রোল ও পারমিশন কন্ট্রোল →</span>
        </a>
    </div>

    <!-- Manager Permission Info Banner -->
    <div class="p-5 sm:p-6 rounded-3xl bg-gradient-to-r from-pink-50 via-rose-50 to-amber-50 border-2 border-pink-200/80 shadow-sm">
        <div class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-2xl bg-[#E11D74] text-white flex items-center justify-center shrink-0 shadow-md shadow-pink-500/25">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <div class="space-y-1.5">
                <h4 class="font-heading font-bold text-sm text-slate-900">ম্যানেজারের নির্দিষ্ট কাজের পরিধি (Role Boundaries):</h4>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-1 text-xs font-semibold text-slate-700">
                    <div class="flex items-center gap-1.5 text-emerald-700">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>টাস্ক যোগ ও পরিচালনা (Tasks)</span>
                    </div>
                    <div class="flex items-center gap-1.5 text-emerald-700">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>ক্লাস ও সেমিনার শিডিউল (Classes)</span>
                    </div>
                    <div class="flex items-center gap-1.5 text-emerald-700">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>টাস্ক প্রুফ যাচাই ও অনুমোদন (Proofs)</span>
                    </div>
                </div>
                <p class="text-[11px] text-slate-500 pt-1 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <em>পেমেন্ট গেটওয়ে, আয়-ব্যয় হিসাব (Expenses), কোর্স ভর্তি, পেমেন্ট ও CMS এডিটর ম্যানেজারের জন্য সম্পূর্ণ ব্লক ও সুরক্ষিত থাকবে।</em>
                </p>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2">
        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold space-y-1">
        @foreach($errors->all() as $err)
        <p>• {{ $err }}</p>
        @endforeach
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left: Create New Manager Form (5 Cols) -->
        <div class="lg:col-span-5">
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-sm space-y-6 sticky top-24">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="font-heading font-black text-lg text-slate-950">+ নতুন ম্যানেজার যুক্ত করুন</h3>
                    <p class="text-xs text-slate-400">লগইন তথ্য দিয়ে ম্যানেজার অ্যাকাউন্ট তৈরি করুন</p>
                </div>

                <form method="POST" action="{{ route('admin.managers.store') }}" class="space-y-4">
                    @csrf

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">ম্যানেজারের পূর্ণ নাম *</label>
                        <input type="text" name="name" required 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">ইমেইল অ্যাড্রেস (Login Email) *</label>
                        <input type="email" name="email" required 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">ফোন নম্বর (ঐচ্ছিক)</label>
                        <input type="text" name="phone" 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">লগইন পাসওয়ার্ড *</label>
                        <input type="password" name="password" required 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">
                    </div>

                    <button type="submit" 
                            class="w-full py-3.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-black text-xs shadow-lg shadow-pink-500/25 transition-all">
                        + ম্যানেজার অ্যাকাউন্ট তৈরি করুন
                    </button>
                </form>
            </div>
        </div>

        <!-- Right: Managers List Table (7 Cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden space-y-4 p-6 sm:p-7">
            
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="font-heading font-black text-lg text-slate-950">বর্তমান ম্যানেজার তালিকা</h3>
                    <p class="text-xs text-slate-400">মোট ম্যানেজার: {{ $managers->total() }} জন</p>
                </div>
            </div>

            <div class="space-y-3.5">
                @forelse($managers as $m)
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/90 space-y-3 hover:bg-white hover:shadow-md transition-all">
                    
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#E11D74] to-[#FFAA33] text-white flex items-center justify-center font-heading font-extrabold text-base shadow-md shrink-0">
                                {{ substr($m->name, 0, 1) }}
                            </div>
                            <div class="space-y-0.5">
                                <div class="flex items-center gap-2">
                                    <h4 class="font-heading font-bold text-sm text-slate-900">{{ $m->name }}</h4>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black {{ $m->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                        {{ $m->is_active ? 'Active' : 'Suspended' }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500 font-mono">{{ $m->email }} • {{ $m->phone ?? 'No Phone' }}</p>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2 shrink-0">
                            <!-- Toggle Active -->
                            <form action="{{ route('admin.managers.toggle-active', $m->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ $m->is_active ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' }} transition-all">
                                    {{ $m->is_active ? 'পজ / নিষ্ক্রিয়' : 'সক্রিয় করুন' }}
                                </button>
                            </form>

                            <!-- Delete -->
                            <form action="{{ route('admin.managers.destroy', $m->id) }}" method="POST" onsubmit="return confirm('এই ম্যানেজার অ্যাকাউন্টটি ডিলিট করতে চান?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold transition-all" title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Role Badge Breakdown -->
                    <div class="flex items-center gap-2 pt-2 border-t border-slate-200/80 text-[11px] text-slate-500 font-medium">
                        <span class="font-bold text-slate-700">অনুমোদিত এক্সেস:</span>
                        <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-pink-700 font-bold">Tasks</span>
                        <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-pink-700 font-bold">Classes</span>
                        <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-pink-700 font-bold">Proofs</span>
                    </div>

                </div>
                @empty
                <div class="p-8 text-center text-slate-400 text-xs">
                    এখনও কোনো ম্যানেজার অ্যাকাউন্ট যুক্ত করা হয়নি। বামপাশের ফর্ম থেকে প্রথম ম্যানেজার অ্যাকাউন্ট তৈরি করুন।
                </div>
                @endforelse
            </div>

            <div class="pt-4">
                {{ $managers->links() }}
            </div>

        </div>

    </div>

</div>
@endsection
