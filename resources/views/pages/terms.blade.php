@extends('layouts.app')

@section('title', 'Terms of Service & Earning Policy — Morning-IT')

@section('content')
<section class="py-16 bg-slate-50 border-b border-slate-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <h1 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900">
            Terms of Service & <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#F37021] to-[#FFAA33]">Micro-Earning Policy</span>
        </h1>
        <p class="text-xs sm:text-sm text-slate-500">Last updated: August 2026</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="card-clean p-8 space-y-6 text-sm text-slate-600 leading-relaxed">
            <div>
                <h3 class="font-heading font-bold text-lg text-slate-900 mb-2">1. Micro-Job Anti-Fraud & Integrity Rules</h3>
                <p>
                    All micro-job task submissions undergo automated anti-duplicate checks and manual moderator inspection. Submitting fraudulent screenshots, inspecting element edits, or spoofing verification codes will result in immediate wallet forfeiture and account termination.
                </p>
            </div>

            <div>
                <h3 class="font-heading font-bold text-lg text-slate-900 mb-2">2. Student Withdrawal & Payout Policy</h3>
                <p>
                    The minimum payout threshold is ৳ 100 BDT. Withdrawals can be made via bKash, Nagad, Islami Bank, Bank Asia, or direct Bank transfer. Legitimate withdrawal requests are disbursed daily within 2 to 4 business hours.
                </p>
            </div>

            <div>
                <h3 class="font-heading font-bold text-lg text-slate-900 mb-2">3. Live Class Attendance & Code of Conduct</h3>
                <p>
                    Students must maintain professional conduct during interactive Google Meet classes. Microphones should remain muted unless permitted by the host mentor.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
