@extends('layouts.admin')

@section('title', 'Student Support Tickets & Helpdesk — Morning-IT Admin')

@section('content')
<div class="space-y-6">
    
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <span>Admin</span>
                <span>/</span>
                <span class="text-pink-600">Support Tickets</span>
            </div>
            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-950 tracking-tight">Student Support Helpdesk</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Manage and respond to student technical queries, course issues, and academic help tickets.</p>
        </div>

        <!-- Filter tabs -->
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('admin.tickets.index', ['status' => 'all']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all {{ $status === 'all' ? 'bg-[#0A1128] text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                All ({{ $tickets->total() }})
            </a>
            <a href="{{ route('admin.tickets.index', ['status' => 'open']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all flex items-center gap-1.5 {{ $status === 'open' ? 'bg-amber-500 text-white shadow-sm' : 'bg-slate-100 text-amber-700 hover:bg-amber-50' }}">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                <span>Open ({{ $openCount }})</span>
            </a>
            <a href="{{ route('admin.tickets.index', ['status' => 'in_progress']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all flex items-center gap-1.5 {{ $status === 'in_progress' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-blue-700 hover:bg-blue-50' }}">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>In Progress ({{ $inProgressCount }})</span>
            </a>
            <a href="{{ route('admin.tickets.index', ['status' => 'resolved']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all flex items-center gap-1.5 {{ $status === 'resolved' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-emerald-700 hover:bg-emerald-50' }}">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>Resolved ({{ $resolvedCount }})</span>
            </a>
        </div>
    </div>

    <!-- Tickets List -->
    <div class="space-y-4">
        @forelse($tickets as $ticket)
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-sm space-y-5" x-data="{ replyBox: {{ $ticket->status === 'open' ? 'true' : 'false' }} }">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="font-mono text-xs font-black px-3 py-1 rounded-xl bg-slate-900 text-white shadow-sm">
                        {{ $ticket->ticket_number }}
                    </span>
                    @if($ticket->user)
                    <span class="font-bold text-sm text-slate-900">{{ $ticket->user->name }}</span>
                    <span class="text-xs text-slate-400 font-mono">({{ $ticket->user->email }})</span>
                    @else
                    <span class="font-bold text-sm text-rose-600">ইউজার (#{{ $ticket->user_id }})</span>
                    @endif
                    <span class="px-3 py-0.5 rounded-full text-[11px] font-extrabold bg-pink-50 text-pink-700">{{ $ticket->category }}</span>
                    
                    @if($ticket->priority === 'urgent')
                        <span class="px-3 py-0.5 rounded-full text-[11px] font-extrabold bg-rose-100 text-rose-800 flex items-center gap-1">
                            <svg class="w-3 h-3 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            <span>Urgent</span>
                        </span>
                    @endif
                </div>

                <div class="flex items-center gap-3">
                    <span class="text-xs text-slate-400 font-mono">{{ $ticket->created_at->format('M d, Y • h:i A') }}</span>
                    @if($ticket->status === 'resolved')
                        <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1">
                            <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Resolved</span>
                        </span>
                    @elseif($ticket->status === 'in_progress')
                        <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-blue-50 text-blue-700 border border-blue-200 flex items-center gap-1">
                            <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>In Progress</span>
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-amber-50 text-amber-700 border border-amber-200 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            <span>Open</span>
                        </span>
                    @endif
                </div>
            </div>

            <!-- Ticket Message -->
            <div class="space-y-2">
                <h3 class="font-heading font-extrabold text-base text-slate-900">{{ $ticket->subject }}</h3>
                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line bg-slate-50 p-4 rounded-2xl border border-slate-100 font-medium">
                    {{ $ticket->message }}
                </p>

                @if($ticket->attachment)
                <div class="pt-1">
                    <a href="{{ asset($ticket->attachment) }}" target="_blank" class="text-xs font-bold text-pink-600 hover:underline inline-flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                        <span>View Student Attachment</span>
                    </a>
                </div>
                @endif
            </div>

            <!-- Existing Reply Display if any -->
            @if($ticket->admin_reply)
            <div class="p-4 sm:p-5 rounded-2xl bg-emerald-50/80 border border-emerald-200/80 text-xs space-y-2">
                <p class="font-extrabold text-emerald-950 flex items-center justify-between">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                        <span>Mentor Solution:</span>
                    </span>
                    <span class="text-[10px] font-mono text-emerald-700">{{ $ticket->replied_at?->format('M d, Y • h:i A') }}</span>
                </p>
                <p class="text-emerald-900 whitespace-pre-line leading-relaxed">{{ $ticket->admin_reply }}</p>
            </div>
            @endif

            <!-- Reply Form Trigger -->
            <div>
                <button @click="replyBox = !replyBox" class="text-xs font-extrabold text-pink-600 hover:underline flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-pink-600 transform transition-transform" :class="replyBox ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    <span x-text="replyBox ? 'Hide Reply Form' : 'Write / Update Mentor Reply'"></span>
                </button>
            </div>

            <!-- Reply Form -->
            <form x-show="replyBox" action="{{ route('admin.tickets.reply', $ticket->id) }}" method="POST" class="space-y-4 pt-2" x-cloak>
                @csrf
                <div class="space-y-1.5">
                    <label class="text-xs font-extrabold text-slate-800 block">Mentor Solution / Reply Message *</label>
                    <textarea name="admin_reply" rows="3" required 
                              class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-pink-500">{{ $ticket->admin_reply }}</textarea>
                </div>

                <div class="flex items-center gap-3 flex-wrap sm:flex-nowrap">
                    <div class="w-full sm:w-56">
                        <select name="status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-800 focus:bg-white outline-none">
                            <option value="resolved" {{ $ticket->status === 'resolved' ? 'selected' : '' }}>Mark as Resolved</option>
                            <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>Mark as In Progress</option>
                            <option value="open" {{ $ticket->status === 'open' ? 'selected' : '' }}>Keep Open</option>
                            <option value="closed" {{ $ticket->status === 'closed' ? 'selected' : '' }}>Close Ticket</option>
                        </select>
                    </div>

                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-extrabold text-xs shadow-md shadow-pink-500/20 transition-all shrink-0">
                        Send Reply & Update Status
                    </button>
                </div>
            </form>

        </div>
        @empty
        <div class="py-16 text-center text-slate-400 bg-white rounded-3xl border border-slate-200">
            No support tickets found in this filter.
        </div>
        @endforelse
    </div>

    @if($tickets->hasPages())
    <div class="pt-3">
        {{ $tickets->links() }}
    </div>
    @endif

</div>
@endsection
