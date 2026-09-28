@extends('layouts.admin')

@section('title', 'Teacher & Instructor Access Management — Morning-IT Admin')

@section('content')
<div class="space-y-6" x-data="{ createModal: false, viewBioModal: false, selectedBio: '', selectedName: '', selectedHeadline: '' }">

    <!-- Header with Add Teacher Button -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <span>Admin</span>
                <span>/</span>
                <span class="text-pink-600">Teachers</span>
            </div>
            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 tracking-tight">Teacher & Mentor Access</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">ইন্সট্রাক্টর আবেদন পর্যালোচনা, অনুমোদন এবং শিক্ষক প্যানেল এক্সেস ম্যানেজমেন্ট।</p>
        </div>

        <button @click="createModal = true" 
                class="px-5 py-3 rounded-2xl bg-gradient-to-r from-[#E11D74] to-[#C51162] hover:from-[#C51162] hover:to-[#A00D50] text-white font-extrabold text-xs shadow-lg shadow-pink-500/25 transition-all flex items-center gap-2 shrink-0">
            <span>+ Add New Teacher</span>
        </button>
    </div>

    <!-- Filter Tabs -->
    <div class="flex items-center gap-2 border-b border-slate-200 overflow-x-auto pb-1">
        <a href="{{ route('admin.teachers.index', ['status' => 'all']) }}" 
           class="py-3 px-4 border-b-2 text-sm flex items-center gap-2 whitespace-nowrap transition-all {{ $status === 'all' ? 'border-[#E11D74] text-[#E11D74] font-black' : 'border-transparent text-slate-500 hover:text-slate-800 font-bold' }}">
            <span>সকল শিক্ষক (All Teachers)</span>
            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $status === 'all' ? 'bg-pink-100 text-pink-700' : 'bg-slate-100 text-slate-600' }}">
                {{ $totalCount }}
            </span>
        </a>

        <a href="{{ route('admin.teachers.index', ['status' => 'pending']) }}" 
           class="py-3 px-4 border-b-2 text-sm flex items-center gap-2 whitespace-nowrap transition-all {{ $status === 'pending' ? 'border-amber-500 text-amber-700 font-black' : 'border-transparent text-slate-500 hover:text-slate-800 font-bold' }}">
            <span>⏳ অনুমোদনের অপেক্ষায় (Pending Review)</span>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-black {{ $pendingCount > 0 ? 'bg-amber-500 text-white animate-pulse' : 'bg-slate-100 text-slate-600' }}">
                {{ $pendingCount }}
            </span>
        </a>

        <a href="{{ route('admin.teachers.index', ['status' => 'approved']) }}" 
           class="py-3 px-4 border-b-2 text-sm flex items-center gap-2 whitespace-nowrap transition-all {{ $status === 'approved' ? 'border-emerald-600 text-emerald-700 font-black' : 'border-transparent text-slate-500 hover:text-slate-800 font-bold' }}">
            <span>✅ অনুমোদিত শিক্ষক (Approved)</span>
            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                {{ $approvedCount }}
            </span>
        </a>
    </div>

    <!-- Teachers Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50/80 border-b border-slate-200/80 text-slate-400 font-extrabold uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-4 px-6">Instructor Profile</th>
                        <th class="py-4 px-6">Contact & Phone</th>
                        <th class="py-4 px-6">Headline / Bio</th>
                        <th class="py-4 px-6">Approval Status</th>
                        <th class="py-4 px-6">Account</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($teachers as $teacher)
                    <tr class="hover:bg-pink-50/30 transition-colors group">
                        <!-- Profile -->
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3.5">
                                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#E11D74] to-[#FFAA33] text-white flex items-center justify-center font-heading font-extrabold text-sm shadow-md shadow-pink-500/20 shrink-0">
                                    {{ substr($teacher->name, 0, 1) }}
                                </div>
                                <div class="space-y-0.5">
                                    <p class="font-bold text-sm text-slate-900 group-hover:text-pink-600 transition-colors">{{ $teacher->name }}</p>
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-mono text-[10px] font-bold">ID: #{{ $teacher->id }}</span>
                                </div>
                            </div>
                        </td>

                        <!-- Contact -->
                        <td class="py-4 px-6 text-slate-600">
                            <div class="space-y-1">
                                <p class="font-mono text-slate-800 text-xs">{{ $teacher->email }}</p>
                                <p class="text-[11px] text-slate-500 font-mono flex items-center gap-1">
                                    <span>📱 {{ $teacher->phone ?? 'N/A' }}</span>
                                    @if($teacher->whatsapp)
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $teacher->whatsapp) }}" target="_blank" class="text-emerald-600 font-bold hover:underline" title="Chat on WhatsApp">💬</a>
                                    @endif
                                </p>
                            </div>
                        </td>

                        <!-- Headline & Bio -->
                        <td class="py-4 px-6 text-slate-700">
                            <div class="space-y-1 max-w-xs">
                                <span class="px-2.5 py-0.5 rounded-lg bg-slate-100 text-slate-800 text-[11px] font-bold block truncate" title="{{ $teacher->headline }}">
                                    {{ $teacher->headline ?? 'Senior Mentor' }}
                                </span>
                                @if($teacher->bio)
                                <button type="button" 
                                        @click="selectedBio = `{{ addslashes($teacher->bio) }}`; selectedName = `{{ addslashes($teacher->name) }}`; selectedHeadline = `{{ addslashes($teacher->headline ?? '') }}`; viewBioModal = true"
                                        class="text-[11px] text-pink-600 font-bold hover:underline flex items-center gap-1">
                                    <span>📄 ভিউ বায়ো ও অভিজ্ঞতা</span>
                                </button>
                                @endif
                            </div>
                        </td>

                        <!-- Approval Status -->
                        <td class="py-4 px-6">
                            @if($teacher->is_approved)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span>অনুমোদিত (Approved)</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black bg-amber-50 text-amber-700 border border-amber-200 animate-pulse">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    <span>অনুমোদনের অপেক্ষায় (Pending)</span>
                                </span>
                            @endif
                        </td>

                        <!-- Account Status -->
                        <td class="py-4 px-6">
                            @if($teacher->is_active)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                                    <span>Active</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    <span>Suspended</span>
                                </span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                @if(!$teacher->is_approved)
                                <form action="{{ route('admin.teachers.approve', $teacher->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black shadow-sm transition-all flex items-center gap-1">
                                        <span>✓ Approve</span>
                                    </button>
                                </form>
                                @else
                                <form action="{{ route('admin.teachers.reject', $teacher->id) }}" method="POST" onsubmit="return confirm('অনুমোদন প্রত্যাহার করতে চান?');">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1.5 rounded-xl border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-800 text-[11px] font-bold transition-all" title="Revoke Approval">
                                        <span>Revoke</span>
                                    </button>
                                </form>
                                @endif

                                <form action="{{ route('admin.teachers.toggle-active', $teacher->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1.5 rounded-xl {{ $teacher->is_active ? 'border border-slate-200 hover:bg-slate-100 text-slate-700' : 'bg-slate-800 hover:bg-slate-900 text-white' }} text-[11px] font-bold transition-all">
                                        {{ $teacher->is_active ? 'Suspend' : 'Activate' }}
                                    </button>
                                </form>

                                <form action="{{ route('admin.teachers.destroy', $teacher->id) }}" method="POST" onsubmit="return confirm('এই শিক্ষক অ্যাকাউন্টটি স্থায়ীভাবে মুছে ফেলতে চান?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-xl text-rose-500 hover:bg-rose-50 text-xs font-bold transition-colors" title="Delete Mentor">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">
                            কোন শিক্ষক পাওয়া যায়নি।
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($teachers->hasPages())
        <div class="p-5 border-t border-slate-100 bg-slate-50/50">
            {{ $teachers->links() }}
        </div>
        @endif
    </div>

    <!-- View Bio Modal -->
    <div x-show="viewBioModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full space-y-4 shadow-2xl border border-slate-200" @click.away="viewBioModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900" x-text="selectedName"></h3>
                    <p class="text-xs text-pink-600 font-bold mt-0.5" x-text="selectedHeadline"></p>
                </div>
                <button @click="viewBioModal = false" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-xl hover:bg-slate-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="space-y-2">
                <span class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">শিক্ষক পরিচিতি ও অভিজ্ঞতা:</span>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs text-slate-700 leading-relaxed max-h-64 overflow-y-auto whitespace-pre-wrap font-sans" x-text="selectedBio"></div>
            </div>

            <div class="pt-2 text-right">
                <button type="button" @click="viewBioModal = false" class="px-5 py-2.5 rounded-xl bg-slate-900 text-white font-bold text-xs hover:bg-slate-800 transition-colors">
                    বন্ধ করুন
                </button>
            </div>
        </div>
    </div>

    <!-- Create Teacher Modal -->
    <div x-show="createModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full space-y-6 shadow-2xl border border-slate-200" @click.away="createModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="font-heading font-extrabold text-xl text-slate-900">Add New Teacher / Instructor</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Provide instructor details and initial login credentials.</p>
                </div>
                <button @click="createModal = false" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-xl hover:bg-slate-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('admin.teachers.store') }}" method="POST" class="space-y-4">
                @csrf
                
                <div class="space-y-1.5">
                    <label class="text-xs font-extrabold text-slate-800">Full Name *</label>
                    <input type="text" name="name" required 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-xs font-extrabold text-slate-800">Email Address *</label>
                        <input type="email" name="email" required 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-extrabold text-slate-800">Phone Number *</label>
                        <input type="text" name="phone" required 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-extrabold text-slate-800">Headline / Specialization</label>
                    <input type="text" name="headline" placeholder="যেমন: Senior Web Developer & Mentor"
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-extrabold text-slate-800">Bio & Experience</label>
                    <textarea name="bio" rows="2" placeholder="সংক্ষিপ্ত অভিজ্ঞতা ও পরিচিতি..."
                              class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none"></textarea>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-extrabold text-slate-800">Login Password *</label>
                    <input type="password" name="password" required 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                </div>

                <div class="pt-3">
                    <button type="submit" 
                            class="w-full py-3.5 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-md shadow-pink-500/25 transition-all">
                        Create Teacher Account →
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
