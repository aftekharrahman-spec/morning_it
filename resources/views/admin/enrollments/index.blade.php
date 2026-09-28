@extends('layouts.admin')

@section('title', 'Course Admissions & Payment Verification — Morning-IT Admin')

@section('content')
<div class="space-y-6">

    <!-- Header & Status Filter -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <span>Admin</span>
                <span>/</span>
                <span class="text-pink-600">Admissions</span>
            </div>
            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 tracking-tight">Course Admissions & Payments</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Verify student course fee payments (bKash, Nagad, Bangla QR, Islami Bank, Bank Asia) and grant official course admission.</p>
        </div>

        <!-- Filter Status Pills -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
            <a href="{{ route('admin.enrollments.index') }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap {{ !request('status') || request('status') === 'all' ? 'bg-[#0A1128] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition-all">
                All ({{ \App\Models\Enrollment::count() }})
            </a>
            <a href="{{ route('admin.enrollments.index', ['status' => 'pending']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap {{ request('status') === 'pending' ? 'bg-pink-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-pink-50 hover:text-pink-700' }} transition-all">
                Pending ({{ \App\Models\Enrollment::where('status', 'pending')->count() }})
            </a>
            <a href="{{ route('admin.enrollments.index', ['status' => 'approved']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap {{ request('status') === 'approved' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }} transition-all">
                Approved ({{ \App\Models\Enrollment::where('status', 'approved')->count() }})
            </a>
        </div>
    </div>

    <!-- Enrollments Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs whitespace-nowrap">
                <thead class="bg-slate-50/80 border-b border-slate-200/80 text-slate-400 font-extrabold uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-4 px-6">Applicant</th>
                        <th class="py-4 px-6">Course Name</th>
                        <th class="py-4 px-6">Payment / TxID</th>
                        <th class="py-4 px-6">Fee Amount</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($enrollments as $item)
                    <tr class="hover:bg-pink-50/30 transition-colors group">
                        <td class="py-4 px-6">
                            <div class="space-y-0.5">
                                <p class="font-bold text-sm text-slate-900 group-hover:text-pink-600 transition-colors">{{ $item->name }}</p>
                                <div class="flex items-center gap-1.5 text-[11px] text-slate-500 font-mono">
                                    <span>{{ $item->phone }} • {{ $item->email }}</span>
                                    @php $cleanWa = preg_replace('/[^0-9]/', '', (string)$item->phone); @endphp
                                    @if($cleanWa)
                                    <a href="https://wa.me/{{ $cleanWa }}" target="_blank" title="WhatsApp এ চ্যাট করুন" 
                                       class="px-1.5 py-0.5 rounded bg-emerald-100 hover:bg-emerald-200 text-emerald-800 text-[10px] font-bold transition-colors">
                                        WA
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="space-y-0.5">
                                <p class="font-bold text-slate-800 text-xs">{{ $item->course->title ?? 'Course #' . $item->course_id }}</p>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $item->created_at->format('M d, Y • h:i A') }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="space-y-1">
                                <span class="px-2.5 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-slate-100 text-slate-700">
                                    {{ $item->payment_method }}
                                </span>
                                <p class="font-mono text-[11px] text-slate-600">TxID: <strong class="text-slate-900 font-bold">{{ $item->transaction_id ?? 'N/A' }}</strong></p>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-mono font-extrabold text-sm text-pink-600 bg-pink-50 px-3 py-1 rounded-xl">
                                ৳ {{ number_format($item->amount, 0) }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            @if($item->status === 'approved')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>Confirmed</span>
                                </span>
                            @elseif($item->status === 'rejected')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200">
                                    <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    <span>Rejected</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-amber-50 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    <span>Pending Verification</span>
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @if($item->status === 'pending')
                                <form action="{{ route('admin.enrollments.approve', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-all flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span>Approve</span>
                                    </button>
                                </form>
                                <form action="{{ route('admin.enrollments.reject', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition-all">
                                        Reject
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('admin.enrollments.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete enrollment record?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">No course enrollment applications found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($enrollments->hasPages())
        <div class="p-5 border-t border-slate-100 bg-slate-50/50">
            {{ $enrollments->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
