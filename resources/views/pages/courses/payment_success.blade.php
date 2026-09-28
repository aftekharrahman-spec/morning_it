@extends('layouts.app')

@section('title', 'Payment Completed Successfully — Morning-IT')

@section('content')
<div class="py-20 md:py-28 bg-[#FAFAFC] min-h-[70vh] flex items-center justify-center">
    <div class="max-w-xl w-full mx-auto px-4 sm:px-6">
        
        <div class="bg-white rounded-3xl p-8 sm:p-12 border-2 border-emerald-200 shadow-2xl text-center space-y-6 relative overflow-hidden">
            
            <div class="w-20 h-20 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto shadow-lg shadow-emerald-500/20">
                <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
            </div>

            <div class="space-y-2">
                <span class="px-3.5 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-black uppercase tracking-wider border border-emerald-200">
                    PAYMENT SUCCESSFUL
                </span>
                <h1 class="font-heading font-black text-2xl sm:text-3xl text-slate-950">
                    অভিনন্দন! আপনার ভর্তি সম্পন্ন হয়েছে
                </h1>
                <p class="text-xs sm:text-sm text-slate-600">
                    অনলাইন পেমেন্ট সফলভাবে গ্রহণ ও আপনার ভর্তি কনফার্ম করা হয়েছে।
                </p>
            </div>

            <!-- Receipt Breakdown Box -->
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/90 text-left space-y-3 text-xs">
                <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                    <span class="text-slate-500">ইনভয়েস আইডি:</span>
                    <strong class="font-mono text-slate-900 font-bold">{{ $invoiceId ?? 'N/A' }}</strong>
                </div>
                <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                    <span class="text-slate-500">লেনদেন আইডি (TrxID):</span>
                    <strong class="font-mono text-emerald-700 font-black">{{ $paymentData['transaction_id'] ?? ($enrollment->transaction_id ?? 'VERIFIED') }}</strong>
                </div>
                <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                    <span class="text-slate-500">পরিশোধিত ফি:</span>
                    <strong class="font-mono text-slate-950 font-black text-sm">৳ {{ number_format($paymentData['amount'] ?? ($enrollment->amount ?? 21000), 0) }}</strong>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">পেমেন্ট মেথড:</span>
                    <span class="font-bold text-pink-600 uppercase">{{ $paymentData['payment_method'] ?? 'Online Gateway' }}</span>
                </div>
            </div>

            <div class="space-y-3 pt-2">
                @if(isset($invoice) && $invoice)
                <!-- View / Download Invoice -->
                <a href="{{ route('invoices.show', $invoice->invoice_no) }}" target="_blank"
                   class="w-full py-4 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-black text-sm text-center block shadow-lg shadow-pink-500/25 transition-all flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>অফিসিয়াল ইনভয়েস দেখুন ও প্রিন্ট করুন</span>
                </a>

                <!-- Send on WhatsApp -->
                <a href="{{ $invoice->whatsapp_share_url }}" target="_blank" 
                   class="w-full py-3.5 rounded-2xl bg-[#25D366] hover:bg-[#20ba59] text-white font-bold text-xs text-center block shadow-md transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    <span>হোয়াটসঅ্যাপে ইনভয়েস লিংক সংরক্ষণ করুন</span>
                </a>
                @else
                <a href="{{ route('home') }}" class="w-full py-4 rounded-2xl bg-[#E11D74] hover:bg-[#C51162] text-white font-black text-sm text-center block shadow-lg shadow-pink-500/25 transition-all">
                    হোমপেজে ফিরে যান →
                </a>
                @endif

                <p class="text-[11px] text-emerald-700 font-medium flex items-center justify-center gap-1.5">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>আপনার ইমেইলে (<strong>{{ $enrollment->email ?? 'Registered Email' }}</strong>) ডিজিটাল মানি রিসিট পাঠিয়ে দেওয়া হয়েছে।</span>
                </p>

                <div class="pt-2">
                    <a href="{{ route('student.dashboard') }}" class="text-xs text-slate-500 hover:text-slate-900 font-bold underline">
                        স্টুডেন্ট ড্যাশবোর্ডে প্রবেশ করুন →
                    </a>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection
