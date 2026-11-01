<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F8FAFC]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Help & Support Ticket Center — Morning-IT</title>
    <!-- Favicon (Morning-IT Official M Mark) -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=2">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">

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
<body class="h-full antialiased text-slate-800" x-data="{ sidebarOpen: false, openNewModal: false, activeFaq: null }">

<div class="min-h-screen flex flex-col lg:flex-row p-3 sm:p-5 gap-4 sm:gap-5">
    <!-- 1. Left Sidebar Navigation -->
    @include('student.partials.sidebar')

    <!-- 2. Main Content Area -->
    <main class="flex-1 flex flex-col space-y-6 min-w-0">
        
        <!-- Top App Bar & Profile Panel -->
        @include('student.partials.topbar', ['pageTitle' => 'Help & Support Desk'])

        <!-- Header with Open Ticket CTA -->
        <header class="bg-white rounded-3xl px-6 py-5 border border-slate-200/80 shadow-[0_4px_25px_rgba(0,0,0,0.03)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-950">Help, Support & Ticket Desk</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Need assistance with courses, live classes, assignments, or wallet? We are here 24/7.</p>
            </div>
            
            <button @click="openNewModal = true" 
                    class="px-6 py-3 rounded-2xl bg-gradient-to-r from-[#EA580C] via-[#F97316] to-[#FF8A00] hover:from-[#C2410C] hover:to-[#EA580C] text-white font-extrabold text-xs shadow-lg shadow-orange-500/25 hover:scale-[1.02] transition-all flex items-center gap-2 shrink-0 self-start sm:self-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Open Support Ticket (টিকেট খুলুন)</span>
            </button>
        </header>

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

        <!-- 3-Column Fast Channel Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            
            <!-- Channel 1: Formal Support Ticket -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm hover:border-orange-300 transition-all space-y-3">
                <div class="w-10 h-10 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-base text-slate-900">Support Ticket</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Submit technical, course, or payment issue for official mentor review.</p>
                </div>
                <button @click="openNewModal = true" class="text-xs font-extrabold text-orange-600 hover:text-orange-700 flex items-center gap-1">
                    <span>Create New Ticket</span>
                    <span>→</span>
                </button>
            </div>

            <!-- Channel 2: WhatsApp Mentor Chat -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm hover:border-emerald-300 transition-all space-y-3">
                <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.275.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/></svg>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-base text-slate-900">WhatsApp Live Desk</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Chat directly with the academic coordination team in real time.</p>
                </div>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\SiteSetting::get('site_whatsapp', '8801707240307')) }}" target="_blank" class="text-xs font-extrabold text-emerald-600 hover:text-emerald-700 flex items-center gap-1">
                    <span>Message on WhatsApp</span>
                    <span>→</span>
                </a>
            </div>

            <!-- Channel 3: Campus & Hotline -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-base text-slate-900">Direct Hotline & Lab</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Shantir Mor, Chapainawabganj • 10:00 AM - 08:00 PM</p>
                </div>
                <a href="tel:{{ \App\Models\SiteSetting::get('site_phone', '+880 1707-240307') }}" class="text-xs font-extrabold text-blue-600 hover:text-blue-700 flex items-center gap-1">
                    <span>{{ \App\Models\SiteSetting::get('site_phone', '+880 1707-240307') }}</span>
                </a>
            </div>

        </div>

        <!-- Support Tickets List / Ledger -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-heading font-extrabold text-xl text-slate-950">My Support Tickets (আমার টিকেটসমূহ)</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Track open queries and mentor solutions.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-slate-100 text-xs font-extrabold text-slate-700">
                    Total: {{ $tickets->total() }}
                </span>
            </div>

            <div class="space-y-4">
                @forelse($tickets as $ticket)
                <div class="p-5 sm:p-6 rounded-3xl bg-slate-50 border border-slate-200/80 space-y-4 hover:border-orange-300 transition-all" x-data="{ expanded: true }">
                    
                    <!-- Ticket Header Row -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <span class="font-mono text-xs font-extrabold px-2.5 py-1 rounded-lg bg-slate-900 text-white">
                                {{ $ticket->ticket_number }}
                            </span>
                            
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-orange-100 text-orange-800">
                                {{ $ticket->category }}
                            </span>

                            @if($ticket->priority === 'urgent')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-800 flex items-center gap-1">
                                    <svg class="w-3 h-3 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    <span>Urgent</span>
                                </span>
                            @elseif($ticket->priority === 'high')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">High Priority</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-200 text-slate-700">Normal</span>
                            @endif
                        </div>

                        <!-- Status Badge -->
                        <div>
                            @if($ticket->status === 'resolved')
                                <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-emerald-100 text-emerald-800 flex items-center gap-1">
                                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>Resolved (সমাধান হয়েছে)</span>
                                </span>
                            @elseif($ticket->status === 'in_progress')
                                <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-blue-100 text-blue-800 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                                    <span>Under Mentor Review</span>
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-amber-100 text-amber-800 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                    <span>Open (অপেক্ষমান)</span>
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Subject & Content -->
                    <div class="space-y-1.5">
                        <h4 class="font-heading font-extrabold text-base text-slate-950">
                            {{ $ticket->subject }}
                        </h4>
                        <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">
                            {{ $ticket->message }}
                        </p>

                        @if($ticket->attachment)
                        <div class="pt-2">
                            <a href="{{ asset($ticket->attachment) }}" target="_blank" 
                               class="inline-flex items-center gap-1.5 text-xs font-bold text-orange-600 hover:underline bg-orange-50 px-3 py-1.5 rounded-xl border border-orange-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                <span>View Attachment</span>
                            </a>
                        </div>
                        @endif
                    </div>

                    <!-- Admin / Mentor Official Reply Box -->
                    @if($ticket->admin_reply)
                    <div class="p-4 rounded-2xl bg-emerald-50/80 border border-emerald-200 space-y-2 mt-3">
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-[10px]">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <span class="font-extrabold text-emerald-950">Official Response from Morning-IT Mentor Team</span>
                            </div>
                            <span class="text-[10px] text-emerald-700 font-mono">{{ $ticket->replied_at?->format('M d, Y • h:i A') }}</span>
                        </div>
                        <p class="text-xs text-emerald-900 leading-relaxed pl-8 whitespace-pre-line font-medium">
                            {{ $ticket->admin_reply }}
                        </p>
                    </div>
                    @endif

                    <div class="text-[10px] text-slate-400 font-mono pt-1">
                        Opened on {{ $ticket->created_at->format('M d, Y • h:i A') }}
                    </div>

                </div>
                @empty
                <div class="py-16 text-center text-slate-400 space-y-3">
                    <div class="w-14 h-14 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-slate-800">No support tickets opened yet.</p>
                        <p class="text-xs text-slate-400">If you encounter any issues with classes, tasks, or payments, click below to open a ticket.</p>
                    </div>
                    <button @click="openNewModal = true" class="px-5 py-2.5 rounded-xl bg-[#0A1128] text-white font-bold text-xs hover:bg-[#EA580C] transition-all">
                        + Open Your First Ticket
                    </button>
                </div>
                @endforelse
            </div>

            @if($tickets->hasPages())
            <div class="pt-3 border-t border-slate-100">
                {{ $tickets->links() }}
            </div>
            @endif
        </div>

    </main>

    <!-- NEW SUPPORT TICKET MODAL -->
    <div x-show="openNewModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full space-y-5 shadow-2xl border border-slate-200" @click.away="openNewModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-950">Open Support Ticket (টিকেট খুলুন)</h3>
                    <p class="text-xs text-slate-500">Provide details so our mentors can resolve your issue quickly.</p>
                </div>
                <button @click="openNewModal = false" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('student.support.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <!-- Subject -->
                <div class="space-y-1.5">
                    <label class="text-xs font-extrabold text-slate-700 block">Ticket Subject / Title *</label>
                    <input type="text" name="subject" required 
                           class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-orange-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Category -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-extrabold text-slate-700 block">Problem Category *</label>
                        <select name="category" required class="w-full px-3.5 py-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:outline-none focus:border-orange-500">
                            <option value="Live Google Meet Class">Live Class & Google Meet</option>
                            <option value="Micro-Job & Assignment">Assignment & Task Proof</option>
                            <option value="Wallet & Withdrawal">Wallet & bKash Payout</option>
                            <option value="Course Materials & Drive">Course Videos & Drive</option>
                            <option value="Account & Login">Account & Login</option>
                            <option value="General Query">General Question</option>
                        </select>
                    </div>

                    <!-- Priority -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-extrabold text-slate-700 block">Priority Level *</label>
                        <select name="priority" required class="w-full px-3.5 py-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:outline-none focus:border-orange-500">
                            <option value="medium">Medium Priority</option>
                            <option value="high">High Priority</option>
                            <option value="urgent">Urgent (Class / Payment)</option>
                            <option value="low">Low Priority</option>
                        </select>
                    </div>
                </div>

                <!-- Detailed Message -->
                <div class="space-y-1.5">
                    <label class="text-xs font-extrabold text-slate-700 block">Detailed Explanation of Issue *</label>
                    <textarea name="message" rows="4" required 
                              class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-orange-500"></textarea>
                </div>

                <!-- Screenshot / Attachment -->
                <div class="space-y-1.5">
                    <label class="text-xs font-extrabold text-slate-700 block">Attachment (Optional Screenshot / PDF)</label>
                    <input type="file" name="attachment" accept="image/*,.pdf,.zip" 
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 cursor-pointer border border-slate-200 rounded-xl p-1.5 bg-slate-50">
                </div>

                <div class="pt-2">
                    <button type="submit" 
                            class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-[#EA580C] via-[#F97316] to-[#FF8A00] hover:from-[#C2410C] hover:to-[#EA580C] text-white font-extrabold text-xs shadow-lg shadow-orange-500/25 transition-all flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        <span>Submit Support Ticket</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

</body>
</html>
