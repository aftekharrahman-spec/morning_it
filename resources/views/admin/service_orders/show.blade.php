@extends('layouts.admin')

@section('title', 'Service Order #' . $order->order_number)

@section('content')
<div class="space-y-6">

    <!-- Top Breadcrumb & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-3xl border border-slate-200/90 shadow-xs">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.service-orders.index') }}" class="p-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-mono text-xs font-bold text-pink-700 bg-pink-100 px-2.5 py-0.5 rounded-lg">#{{ $order->order_number }}</span>
                    <h1 class="font-heading font-extrabold text-lg sm:text-xl text-slate-900">{{ $order->service_name }}</h1>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">অর্ডার গ্রহণের সময়: {{ $order->created_at->format('d M, Y • h:i A') }} ({{ $order->created_at->diffForHumans() }})</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <!-- 1-Click WhatsApp -->
            <a href="{{ $order->getWhatsAppUrl() }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                <span>WhatsApp মেসেজ</span>
            </a>

            <!-- Direct Call -->
            <a href="tel:{{ $order->client_phone }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-900 hover:bg-pink-600 text-white text-xs font-bold shadow-xs transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                <span>সরাসরি কল</span>
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center justify-between">
        <span>{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="text-emerald-700">&times;</button>
    </div>
    @endif

    <!-- Two Column Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left Column: Customer Profile & Order Management (5 Cols) -->
        <div class="lg:col-span-5 space-y-6">

            <!-- Customer Profile Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                <h3 class="font-heading font-extrabold text-sm text-slate-900 uppercase tracking-wide border-b border-slate-100 pb-3 flex items-center justify-between">
                    <span>কাস্টমার প্রোফাইল ও যোগাযোগ</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-pink-50 text-pink-700">Client ID: #{{ $order->user_id }}</span>
                </h3>

                <div class="space-y-2.5 text-xs">
                    <div class="flex items-center justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">নাম:</span>
                        <span class="font-bold text-slate-900">{{ $order->client_name }}</span>
                    </div>

                    <div class="flex items-center justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">ফোন নম্বর (আইডি):</span>
                        <a href="tel:{{ $order->client_phone }}" class="font-mono font-bold text-pink-600 hover:underline">{{ $order->client_phone }}</a>
                    </div>

                    @if($order->client_email)
                    <div class="flex items-center justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">ইমেইল:</span>
                        <a href="mailto:{{ $order->client_email }}" class="font-semibold text-slate-800 hover:underline">{{ $order->client_email }}</a>
                    </div>
                    @endif

                    @if($order->company_name)
                    <div class="flex items-center justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">প্রতিষ্ঠান / ব্র্যান্ড:</span>
                        <span class="font-bold text-slate-900">{{ $order->company_name }}</span>
                    </div>
                    @endif

                    @if($order->budget)
                    <div class="flex items-center justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">কাস্টমারের বাজেট:</span>
                        <span class="font-bold text-slate-900">{{ $order->budget }}</span>
                    </div>
                    @endif
                </div>

                <!-- Attached File -->
                @if($order->attachment_path)
                <div class="pt-2">
                    <span class="text-[11px] text-slate-400 font-bold block mb-1.5">সংযুক্ত রেফারেন্স ফাইল:</span>
                    <a href="{{ asset('storage/' . $order->attachment_path) }}" target="_blank"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-50 hover:bg-pink-50 border border-slate-200 text-xs font-bold text-slate-800 hover:text-pink-600 transition-colors w-full">
                        <svg class="w-4 h-4 text-pink-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                        <span class="truncate">সংযুক্ত ফাইল ডাউনলোড / ওপেন করুন</span>
                    </a>
                </div>
                @endif

                <!-- Requirements -->
                <div class="pt-2">
                    <span class="text-[11px] text-slate-400 font-bold block mb-1.5">কাজের বিবরণ (Client Requirements):</span>
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 text-xs text-slate-800 leading-relaxed whitespace-pre-line max-h-48 overflow-y-auto">
                        {{ $order->requirements }}
                    </div>
                </div>
            </div>

            <!-- Status & Commercial Management Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                <h3 class="font-heading font-extrabold text-sm text-slate-900 uppercase tracking-wide border-b border-slate-100 pb-3">
                    প্রজেক্ট স্ট্যাটাস ও প্রাইস কন্ট্রোল
                </h3>

                <form action="{{ route('admin.service-orders.update', $order->id) }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Status Selector -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">বর্তমান অবস্থা (Order Status)</label>
                        <select name="status" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>⏳ অপেক্ষমান / যাচাই (Pending)</option>
                            <option value="in_progress" {{ $order->status === 'in_progress' ? 'selected' : '' }}>⚡ কাজ চলমান (In Progress)</option>
                            <option value="review" {{ $order->status === 'review' ? 'selected' : '' }}>🔍 ক্লায়েন্ট রিভিউ (Under Review)</option>
                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>✅ সফলভাবে সম্পন্ন (Completed)</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>❌ বাতিল (Cancelled)</option>
                        </select>
                    </div>

                    <!-- Final Price & Deadline -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">চূড়ান্ত ফি (৳)</label>
                            <input type="number" step="0.01" name="final_price" value="{{ $order->final_price }}"
                                   placeholder="যেমন: ৫০০০"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none font-mono">
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">ডেলিভারি ডেডলাইন</label>
                            <input type="date" name="delivery_deadline" 
                                   value="{{ $order->delivery_deadline ? $order->delivery_deadline->format('Y-m-d') : '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none">
                        </div>
                    </div>

                    <!-- Internal Admin Notes -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">
                            অভ্যন্তরীণ অ্যাডমিন নোট
                            <span class="text-[10px] text-slate-400 font-normal">(শুধুমাত্র অ্যাডমিনরা দেখতে পাবে)</span>
                        </label>
                        <textarea name="admin_notes" rows="3" placeholder="যেমন: ক্লায়েন্টকে ফোনে কনফার্ম করা হয়েছে, ডেডলাইন ২৫ তারিখ..."
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:border-pink-500 outline-none">{{ $order->admin_notes }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#E11D74] hover:bg-[#C51162] text-white font-bold text-xs shadow-xs transition-all cursor-pointer">
                        স্ট্যাটাস ও সেটিংস সেভ করুন
                    </button>
                </form>
            </div>

        </div>

        <!-- Right Column: Direct Live Chat Stream with Client (7 Cols) -->
        <div class="lg:col-span-7">
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs flex flex-col h-[700px] overflow-hidden">
                
                <!-- Chat Header -->
                <div class="p-4 sm:p-5 border-b border-slate-200/80 bg-slate-50/70 flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-slate-900 text-white flex items-center justify-center font-bold text-xs shadow-xs">
                            {{ mb_substr($order->client_name, 0, 1) }}
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-heading font-extrabold text-sm text-slate-900">{{ $order->client_name }}</h3>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">কাস্টমার চ্যাট</span>
                            </div>
                            <p class="text-[11px] text-slate-400 font-mono">{{ $order->client_phone }}</p>
                        </div>
                    </div>

                    <button type="button" onclick="location.reload()" title="চ্যাট রিফ্রেশ করুন" class="p-2 rounded-xl text-slate-400 hover:text-pink-600 hover:bg-slate-100 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </button>
                </div>

                <!-- Chat Messages Stream (Scrollable) -->
                <div id="adminChatStream" class="flex-1 p-4 sm:p-6 overflow-y-auto space-y-4 bg-slate-50/40">
                    
                    <div class="flex justify-center">
                        <div class="px-4 py-1.5 rounded-full bg-slate-200/70 text-slate-600 text-[11px] font-semibold">
                            অর্ডার তৈরি হয়েছে: {{ $order->created_at->format('d M, Y • h:i A') }}
                        </div>
                    </div>

                    @forelse($messages as $msg)
                        @if($msg->isFromAdmin())
                            <!-- Admin Message (Right aligned, Slate-900 / Pink theme) -->
                            <div class="flex justify-end items-end gap-2 pl-12">
                                <div class="space-y-1 text-right max-w-md">
                                    <div class="p-3.5 rounded-2xl rounded-tr-xs bg-[#E11D74] text-white text-xs sm:text-sm shadow-xs leading-relaxed text-left">
                                        {{ $msg->message }}

                                        @if($msg->attachment_path)
                                        <div class="mt-2 pt-2 border-t border-pink-400/50">
                                            <a href="{{ asset('storage/' . $msg->attachment_path) }}" target="_blank"
                                               class="inline-flex items-center gap-1.5 text-xs text-pink-100 underline hover:text-white">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                                <span>ডেলিভারি ফাইল প্রিভিউ</span>
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                    <span class="text-[10px] text-slate-400 font-mono pr-1 block">
                                        {{ $msg->created_at->format('h:i A') }} • Admin ({{ $msg->sender->name ?? 'Admin' }})
                                    </span>
                                </div>
                                <div class="w-7 h-7 rounded-full bg-pink-100 text-pink-700 text-xs font-bold flex items-center justify-center shrink-0">
                                    A
                                </div>
                            </div>
                        @else
                            <!-- Client Message (Left aligned, White card with border) -->
                            <div class="flex justify-start items-end gap-2 pr-12">
                                <div class="w-8 h-8 rounded-2xl bg-slate-200 text-slate-700 text-xs font-bold flex items-center justify-center shrink-0 shadow-xs">
                                    {{ mb_substr($order->client_name, 0, 1) }}
                                </div>
                                <div class="space-y-1 text-left max-w-md">
                                    <div class="p-3.5 rounded-2xl rounded-tl-xs bg-white border border-slate-200 text-slate-800 text-xs sm:text-sm shadow-xs leading-relaxed">
                                        <div class="text-[10px] font-bold text-slate-500 mb-1 flex items-center gap-1">
                                            <span>{{ $order->client_name }}</span>
                                            <span class="text-[9px] bg-emerald-50 text-emerald-700 px-1.5 py-0.2 rounded font-semibold">কাস্টমার</span>
                                        </div>
                                        {{ $msg->message }}

                                        @if($msg->attachment_path)
                                        <div class="mt-2 pt-2 border-t border-slate-100">
                                            <a href="{{ asset('storage/' . $msg->attachment_path) }}" target="_blank"
                                               class="inline-flex items-center gap-1.5 text-xs text-pink-600 font-bold hover:underline">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                                <span>ক্লায়েন্ট ফাইল ডাউনলোড</span>
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                    <span class="text-[10px] text-slate-400 font-mono pl-1 block">
                                        {{ $msg->created_at->format('h:i A') }} • কাস্টমার
                                    </span>
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="text-center py-10 space-y-2 text-slate-400 text-xs">
                            <p>এখনও কোনো মেসেজ নেই।</p>
                            <p class="text-[11px]">নিচের বক্সে কাস্টমারকে উত্তর লিখুন বা প্রজেক্ট আপডেট দিন।</p>
                        </div>
                    @endforelse

                </div>

                <!-- Admin Chat Input Footer -->
                <div class="p-3 sm:p-4 border-t border-slate-200/90 bg-white">
                    <form action="{{ route('admin.service-orders.reply', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-2">
                        @csrf
                        <div class="flex items-center gap-2">
                            <input type="text" name="message" required
                                   placeholder="কাস্টমারকে উত্তর দিন বা কাজের আপডেট জানান..."
                                   class="flex-1 px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-pink-500 outline-none transition-all">

                            <label title="ফাইল / ডেলিভারি সংযুক্ত করুন" class="p-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 cursor-pointer transition-colors shrink-0">
                                <input type="file" name="attachment" class="hidden" onchange="document.getElementById('adminAttachedFileName').innerText = this.files[0]?.name || ''">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            </label>

                            <button type="submit"
                                    class="px-5 py-3 rounded-2xl bg-slate-900 hover:bg-pink-600 text-white font-bold text-xs sm:text-sm shadow-md transition-all flex items-center gap-1.5 shrink-0 cursor-pointer">
                                <span>উত্তর পাঠান</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </div>
                        <div id="adminAttachedFileName" class="text-[11px] text-pink-600 font-bold truncate pl-1"></div>
                    </form>
                </div>

            </div>
        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const stream = document.getElementById('adminChatStream');
        if (stream) {
            stream.scrollTop = stream.scrollHeight;
        }
    });
</script>
@endsection
