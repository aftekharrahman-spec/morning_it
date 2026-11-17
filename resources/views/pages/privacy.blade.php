@extends('layouts.app')

@section('title', 'Privacy Policy — Morning-IT')
@section('meta_description', 'Read the official Morning-IT Privacy Policy detailing how student records, NID verification data, course enrollment details, payments, and micro-job proof submissions are protected.')

@section('content')
<section class="py-16 bg-slate-50 border-b border-slate-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-pink-50 border border-pink-200 text-pink-700 text-xs font-extrabold uppercase tracking-wider">
            Data Protection &amp; Confidentiality
        </span>
        <h1 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900">
            Privacy <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#E11D74] to-[#FFB800]">Policy</span>
        </h1>
        <p class="text-xs sm:text-sm text-slate-500">Last updated: November 2026 • Morning-IT® Official Privacy Standard</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="card-clean p-6 sm:p-8 space-y-6 text-sm text-slate-600 leading-relaxed">
            <div>
                <h2 class="font-heading font-bold text-lg text-slate-900 mb-2">1. Information We Collect</h2>
                <p>
                    When you register on <strong>Morning-IT®</strong> (<a href="{{ route('home') }}" class="text-pink-600 hover:underline font-semibold">morningit.org</a>), enroll in training courses, submit agency service inquiries, or participate in student micro-jobs, we collect only the information necessary to deliver our services—such as your full name, phone number, email address, course selection, payment transaction reference, and payout destination details.
                </p>
            </div>

            <div>
                <h2 class="font-heading font-bold text-lg text-slate-900 mb-2">2. NID Identity &amp; Micro-Job Verification Data</h2>
                <p>
                    To keep our student micro-earning ecosystem fair and prevent duplicate or automated accounts, identity verification records and submitted task proofs are encrypted in transit and inspected solely by authorized Morning-IT moderators. We never sell, rent, or publicly expose your National ID or personal documents to third parties.
                </p>
            </div>

            <div>
                <h2 class="font-heading font-bold text-lg text-slate-900 mb-2">3. Course Payments &amp; Financial Security</h2>
                <p>
                    Online admission and service payments are processed through verified payment gateways including UddoktaPay, bKash, Nagad, and Rocket. Morning-IT stores only invoice records and verified transaction IDs needed to confirm your admission, issue digital money receipts, and disburse approved student wallet withdrawals (minimum payout threshold: <strong>৳100</strong>).
                </p>
            </div>

            <div>
                <h2 class="font-heading font-bold text-lg text-slate-900 mb-2">4. Cookies, Analytics &amp; Platform Communications</h2>
                <p>
                    We use essential session cookies to keep you signed in securely and optional analytics or push notification subscriptions to improve course recommendations, seminar alerts, and live class updates. You may opt out of browser push notifications or newsletter emails at any time from your account preferences.
                </p>
            </div>

            <div>
                <h2 class="font-heading font-bold text-lg text-slate-900 mb-2">5. Data Retention &amp; Contact Us</h2>
                <p>
                    You may request correction or deletion of your account data or inquire about your stored information by contacting our support desk at <a href="mailto:{{ \App\Models\SiteSetting::get('site_email', 'support@morning-it.com') }}" class="text-pink-600 hover:underline font-semibold">{{ \App\Models\SiteSetting::get('site_email', 'support@morning-it.com') }}</a> or calling our hotline at <strong>{{ \App\Models\SiteSetting::get('site_phone', '+880 1707-240307') }}</strong>. For payout and anti-fraud rules, please also review our <a href="{{ route('terms') }}" class="text-pink-600 hover:underline font-semibold">Terms of Service</a>.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
