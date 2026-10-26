<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice_{{ $invoice->invoice_no }} — Morning-IT</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Outfit:wght@500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Hind Siliguri', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #F1F5F9;
            color: #0F172A;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .font-heading {
            font-family: 'Outfit', 'Hind Siliguri', sans-serif;
        }

        /* Screen Top Bar */
        .top-action-bar {
            max-width: 820px;
            margin: 20px auto 12px;
            padding: 0 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            text-decoration: none;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            transition: all 0.2s;
        }
        .btn-back:hover {
            background: #F8FAFC;
            color: #0F172A;
        }

        .btn-print {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            background: #E11D74;
            color: #FFFFFF;
            border: none;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 10px 20px -5px rgba(225, 29, 116, 0.4);
            transition: all 0.2s;
        }
        .btn-print:hover {
            background: #C51162;
            transform: translateY(-1px);
        }

        /* Main Invoice Document Sheet */
        .invoice-sheet {
            max-width: 820px;
            width: 100%;
            margin: 0 auto 40px;
            background: #FFFFFF;
            border-radius: 24px;
            padding: 40px 48px;
            box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.08);
            border: 1px solid #E2E8F0;
        }

        /* Header Section */
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            padding-bottom: 24px;
            border-bottom: 2px solid #F1F5F9;
        }

        .brand-block {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 12px;
        }

        .brand-logo {
            height: 48px;
            width: auto;
            object-fit: contain;
        }

        .brand-name {
            font-size: 24px;
            font-weight: 900;
            color: #0F172A;
            line-height: 1.1;
        }

        .brand-tagline {
            font-size: 11px;
            font-weight: 700;
            color: #64748B;
        }

        .brand-address {
            font-size: 12px;
            color: #475569;
            line-height: 1.6;
        }

        .invoice-meta {
            text-align: right;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .status-paid {
            background-color: #ECFDF5;
            color: #065F46;
            border: 1px solid #A7F3D0;
        }

        .status-pending {
            background-color: #FFFBEB;
            color: #92400E;
            border: 1px solid #FDE68A;
        }

        .invoice-number {
            font-size: 22px;
            font-weight: 900;
            color: #0F172A;
            letter-spacing: -0.5px;
            margin-bottom: 4px;
        }

        .invoice-date {
            font-size: 12px;
            color: #64748B;
            font-weight: 600;
        }

        /* 2-Columns Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 24px 0;
        }

        .info-card {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            padding: 16px 20px;
        }

        .info-card-title {
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #E11D74;
            margin-bottom: 8px;
            display: block;
        }

        .info-card-name {
            font-size: 15px;
            font-weight: 800;
            color: #0F172A;
            margin-bottom: 6px;
        }

        .info-card-list {
            font-size: 12px;
            color: #334155;
            line-height: 1.7;
        }

        .info-card-list strong {
            color: #0F172A;
        }

        /* Items Table */
        .items-table-wrapper {
            margin: 24px 0;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #E2E8F0;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13px;
        }

        .items-table th {
            background-color: #0F172A;
            color: #FFFFFF;
            font-weight: 800;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 18px;
        }

        .items-table td {
            padding: 16px 18px;
            border-bottom: 1px solid #F1F5F9;
            color: #1E293B;
        }

        .items-table tbody tr:last-child td {
            border-bottom: none;
        }

        .item-title {
            font-weight: 800;
            color: #0F172A;
            font-size: 14px;
        }

        .item-sub {
            font-size: 11px;
            color: #64748B;
            margin-top: 2px;
        }

        /* Total & Summary Block */
        .summary-block {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            padding-top: 20px;
            border-top: 2px solid #F1F5F9;
            margin-top: 10px;
        }

        .terms-box {
            max-width: 380px;
            font-size: 11px;
            color: #64748B;
            line-height: 1.6;
        }

        .terms-box strong {
            color: #1E293B;
            display: block;
            margin-bottom: 4px;
            font-size: 12px;
        }

        .grand-total-card {
            background: #0A1128;
            color: #FFFFFF;
            border-radius: 18px;
            padding: 18px 24px;
            min-width: 250px;
            text-align: right;
        }

        .total-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #94A3B8;
            display: block;
            margin-bottom: 2px;
        }

        .total-amount {
            font-size: 28px;
            font-weight: 900;
            color: #FFB800;
            line-height: 1.1;
            letter-spacing: -0.5px;
        }

        .total-status {
            font-size: 11px;
            font-weight: 700;
            color: #34D399;
            display: block;
            margin-top: 4px;
        }

        /* Signature Footer */
        .invoice-footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 36px;
            padding-top: 20px;
            border-top: 1px dashed #CBD5E1;
            font-size: 11px;
            color: #64748B;
        }

        .footer-left strong {
            color: #0F172A;
            font-size: 12px;
        }

        .signatory-box {
            text-align: right;
        }

        .signatory-line {
            display: inline-block;
            border-bottom: 2px solid #64748B;
            padding: 0 20px 4px;
            font-weight: 800;
            color: #0F172A;
            font-size: 12px;
            margin-bottom: 4px;
        }

        /* PERFECT A4 PRINT STYLES */
        @media print {
            @page {
                size: A4 portrait;
                margin: 12mm 14mm 14mm 14mm;
            }

            html, body {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #FFFFFF !important;
                font-size: 12px !important;
            }

            .top-action-bar, .no-print {
                display: none !important;
            }

            .invoice-sheet {
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                box-shadow: none !important;
                border-radius: 0 !important;
            }

            .info-grid {
                display: flex !important;
                flex-direction: row !important;
                gap: 16px !important;
            }

            .info-card {
                flex: 1 !important;
                background: #F8FAFC !important;
                border: 1px solid #E2E8F0 !important;
                -webkit-print-color-adjust: exact !important;
            }

            .items-table th {
                background-color: #0F172A !important;
                color: #FFFFFF !important;
                -webkit-print-color-adjust: exact !important;
            }

            .grand-total-card {
                background: #0A1128 !important;
                color: #FFFFFF !important;
                -webkit-print-color-adjust: exact !important;
            }

            .total-amount {
                color: #FFB800 !important;
                -webkit-print-color-adjust: exact !important;
            }

            .status-paid {
                background-color: #ECFDF5 !important;
                color: #065F46 !important;
                border: 1px solid #A7F3D0 !important;
                -webkit-print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>

    <!-- Top Action Bar (Hide on Print) -->
    <div class="top-action-bar no-print">
        <a href="javascript:history.back()" class="btn-back">
            <span>← ফিরে যান</span>
        </a>
        <div style="display: flex; align-items: center; gap: 10px;">
            <button onclick="window.print()" class="btn-print" style="display: inline-flex; align-items: center; gap: 6px;">
                <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>প্রিন্ট / PDF সংরক্ষণ করুন</span>
            </button>
        </div>
    </div>

    <!-- Main Printable Invoice Document -->
    <div class="invoice-sheet">
        
        <!-- Header: Logo & Institution Info -->
        <div class="invoice-header">
            <div>
                <div class="brand-block">
                    <img src="{{ asset('images/logo.png') }}?v=4" alt="Morning-IT" class="brand-logo">
                    <div>
                        <h1 class="brand-name font-heading">Morning-IT</h1>
                        <p class="brand-tagline">Skill Development & Freelancing Center</p>
                    </div>
                </div>
                <p class="brand-address">
                    <strong>ক্যাম্পাস:</strong> চাঁপাইনবাবগঞ্জ সদর, রাজশাহী বিভাগ, বাংলাদেশ<br>
                    <strong>হটলাইন:</strong> 01707240307 • <strong>ইমেইল:</strong> support@morning-it.com<br>
                    <strong>ওয়েবসাইট:</strong> https://morning-it.com
                </p>
            </div>

            <!-- Invoice Meta Badge -->
            <div class="invoice-meta">
                <span class="status-badge {{ $invoice->status === 'paid' ? 'status-paid' : 'status-pending' }} font-heading">
                    {{ $invoice->status === 'paid' ? 'PAID & VERIFIED' : strtoupper($invoice->status) }}
                </span>
                <h2 class="invoice-number font-heading">{{ $invoice->invoice_no }}</h2>
                <p class="invoice-date">
                    তারিখ: <strong style="color: #0F172A;">{{ ($invoice->payment_date ?? $invoice->created_at)->format('d M Y, h:i A') }}</strong>
                </p>
            </div>
        </div>

        <!-- 2-Col Info: Student & Payment Info -->
        <div class="info-grid">
            <!-- Student Box -->
            <div class="info-card">
                <span class="info-card-title">প্রাপক / শিক্ষার্থীর তথ্য (Billed To):</span>
                <h3 class="info-card-name font-heading">{{ $invoice->customer_name }}</h3>
                <div class="info-card-list">
                    <p>ইমেইল: <strong>{{ ($isAuthorized ?? false) ? ($invoice->customer_email ?: 'N/A') : $invoice->masked_email }}</strong></p>
                    <p>মোবাইল: <strong>{{ ($isAuthorized ?? false) ? $invoice->customer_phone : $invoice->masked_phone }}</strong></p>
                    @if($invoice->user_id)
                    <p style="color: #64748B;">Student ID: #{{ $invoice->user_id }}</p>
                    @endif
                </div>
            </div>

            <!-- Payment Box -->
            <div class="info-card">
                <span class="info-card-title">পেমেন্ট ও লেনদেন বিবরণ (Payment Info):</span>
                <div class="info-card-list">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #64748B;">পেমেন্ট মেথড:</span>
                        <strong style="color: #E11D74; text-transform: uppercase;">{{ $invoice->payment_method }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #64748B;">ট্রানজেকশন আইডি:</span>
                        <strong style="color: #047857; font-family: monospace;">{{ $invoice->transaction_id ?? 'VERIFIED' }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #64748B;">স্ট্যাটাস:</span>
                        <strong style="color: #047857;">{{ $invoice->status === 'paid' ? 'পরিশোধিত (PAID)' : 'পেন্ডিং (PENDING)' }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="items-table-wrapper">
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 60%;">আইটেম ও কোর্সের বিবরণ</th>
                        <th style="width: 15%; text-align: center;">পরিমাণ</th>
                        <th style="width: 25%; text-align: right;">মোট মূল্য</th>
                    </tr>
                </thead>
                <tbody>
                    @if(!empty($invoice->items) && is_array($invoice->items))
                        @foreach($invoice->items as $item)
                        <tr>
                            <td>
                                <p class="item-title font-heading">{{ $item['title'] ?? 'Course Fee' }}</p>
                                <p class="item-sub">{{ $item['subtitle'] ?? 'Live Classes, Computer Lab Access & Mentorship Training' }}</p>
                            </td>
                            <td style="text-align: center; font-weight: 700; color: #475569;">
                                {{ $item['qty'] ?? 1 }}
                            </td>
                            <td style="text-align: right; font-weight: 900; font-size: 14px;" class="font-heading">
                                ৳ {{ number_format($item['price'] ?? $invoice->amount, 2) }}
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td>
                                <p class="item-title font-heading">{{ $invoice->description ?: 'All In One Freelancing Course (অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স)' }}</p>
                                <p class="item-sub">Live Classes, Computer Lab Access & Mentorship Project Training</p>
                            </td>
                            <td style="text-align: center; font-weight: 700; color: #475569;">1</td>
                            <td style="text-align: right; font-weight: 900; font-size: 14px;" class="font-heading">
                                ৳ {{ number_format($invoice->amount, 2) }}
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Total Calculation & Summary -->
        <div class="summary-block">
            <div class="terms-box">
                <strong>শর্তাবলী ও নির্দেশিকা:</strong>
                <p>এটি একটি ডিজিটালভাবে ভেরিফাইড অফিসিয়াল মানি রিসিট। কোর্সের ক্লাস ও ক্যাম্পাস ল্যাব সুবিধার জন্য রসিদের কপি সংরক্ষণ করুন।</p>
            </div>

            <!-- Grand Total Box -->
            <div class="grand-total-card">
                <span class="total-label">সর্বমোট পরিশোধিত (GRAND TOTAL):</span>
                <p class="total-amount font-heading">
                    ৳ {{ number_format($invoice->amount, 2) }}
                </p>
                <span class="total-status">সম্পূর্ণ পরিশোধিত (Paid)</span>
            </div>
        </div>

        <!-- Official Stamp & Authorization Footer -->
        <div class="invoice-footer">
            <div class="footer-left">
                <p><strong>Morning-IT Official Accounting</strong></p>
                <p>System Verified & Electronically Generated</p>
            </div>
            <div class="signatory-box">
                <div class="signatory-line">
                    Authorized Signatory
                </div>
                <p>Morning-IT Accounts Division</p>
            </div>
        </div>

    </div>

</body>
</html>
