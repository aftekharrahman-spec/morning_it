<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Morning-IT Official Invoice - {{ $invoice->invoice_no }}</title>
    <style>
        body { margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; background-color: #f8fafc; color: #1e293b; -webkit-font-smoothing: antialiased; }
        .wrapper { width: 100%; table-layout: fixed; background-color: #f8fafc; padding: 30px 0; }
        .main-card { max-width: 620px; margin: 0 auto; background: #ffffff; border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .header { background: linear-gradient(135deg, #0A1128 0%, #1e1b4b 100%); padding: 35px 30px; text-align: center; color: #ffffff; }
        .logo-title { font-size: 26px; font-weight: 900; color: #ffffff; margin: 0; letter-spacing: 0.5px; }
        .logo-title span { color: #E11D74; }
        .tagline { font-size: 13px; color: #cbd5e1; margin: 6px 0 0 0; }
        .content { padding: 35px 30px; }
        .status-badge { display: inline-block; background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; padding: 6px 16px; border-radius: 9999px; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px; }
        .welcome-text { font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0; }
        .sub-text { font-size: 14px; color: #64748b; margin: 0 0 25px 0; line-height: 1.5; }
        .meta-box { background: #f8fafc; border-radius: 14px; border: 1px solid #e2e8f0; padding: 20px; margin-bottom: 25px; }
        .meta-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .meta-table td { padding: 6px 0; }
        .meta-label { color: #64748b; font-weight: 600; }
        .meta-value { color: #0f172a; font-weight: 700; text-align: right; font-family: monospace, sans-serif; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        .items-table th { background: #f1f5f9; color: #475569; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 700; padding: 12px; text-align: left; }
        .items-table td { padding: 14px 12px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
        .total-row td { font-weight: 800; font-size: 15px; color: #0f172a; border-top: 2px solid #e2e8f0; padding-top: 14px; }
        .btn-primary { display: block; background: #E11D74; color: #ffffff !important; text-decoration: none; text-align: center; padding: 14px 24px; border-radius: 12px; font-weight: 800; font-size: 14px; margin: 25px 0 15px 0; box-shadow: 0 6px 20px rgba(225, 29, 116, 0.35); }
        .btn-whatsapp { display: block; background: #25D366; color: #ffffff !important; text-decoration: none; text-align: center; padding: 12px 24px; border-radius: 12px; font-weight: 700; font-size: 13px; margin-bottom: 25px; }
        .footer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 25px 30px; text-align: center; font-size: 12px; color: #94a3b8; line-height: 1.6; }
        .footer strong { color: #475569; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="main-card">
            <!-- Brand Header -->
            <div class="header">
                <h1 class="logo-title">Morning-<span>IT</span></h1>
                <p class="tagline">Skill Development & Freelancing Center • Chapainawabganj</p>
            </div>

            <!-- Main Content Area -->
            <div class="content">
                <div style="text-align: center;">
                    <span class="status-badge">
                        পেমেন্ট সম্পন্ন (PAID)
                    </span>
                    <h2 class="welcome-text">অভিনন্দন {{ $invoice->customer_name }}!</h2>
                    <p class="sub-text">Morning-IT-তে আপনার কোর্স ভর্তি ও ফি সফলভাবে গ্রহণ করা হয়েছে। নিচে আপনার অফিসিয়াল ইনভয়েস বিবরণ দেওয়া হলো:</p>
                </div>

                <!-- Invoice Meta Details -->
                <div class="meta-box">
                    <table class="meta-table">
                        <tr>
                            <td class="meta-label">ইনভয়েস নাম্বার:</td>
                            <td class="meta-value">{{ $invoice->invoice_no }}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">তারিখ ও সময়:</td>
                            <td class="meta-value">{{ ($invoice->payment_date ?? $invoice->created_at)->format('d M Y, h:i A') }}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">পেমেন্ট মেথড:</td>
                            <td class="meta-value" style="text-transform: uppercase; color: #E11D74;">{{ $invoice->payment_method }}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">ট্রানজেকশন আইডি:</td>
                            <td class="meta-value" style="color: #059669;">{{ $invoice->transaction_id ?? 'VERIFIED' }}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">হোয়াটসঅ্যাপ নাম্বার:</td>
                            <td class="meta-value">{{ $invoice->customer_whatsapp ?: $invoice->customer_phone }}</td>
                        </tr>
                    </table>
                </div>

                <!-- Itemized Breakdown -->
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>কোর্স / বিবরণ</th>
                            <th style="text-align: right;">পরিমাণ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($invoice->items) && is_array($invoice->items))
                            @foreach($invoice->items as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item['title'] ?? 'Course Admission' }}</strong>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 2px;">{{ $item['subtitle'] ?? 'Live interactive classes with lab access & portfolio projects' }}</div>
                                </td>
                                <td style="text-align: right; font-weight: 700; font-family: monospace;">৳ {{ number_format($item['price'] ?? $invoice->amount, 2) }}</td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td>
                                    <strong>{{ $invoice->course->title ?? 'Morning-IT Practical IT Course' }}</strong>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 2px;">১০০% প্র্যাকটিক্যাল লাইভ ক্লাস, ল্যাব সাপোর্ট ও ফ্রিল্যান্সিং মেন্টরশিপ</div>
                                </td>
                                <td style="text-align: right; font-weight: 700; font-family: monospace;">৳ {{ number_format($invoice->amount, 2) }}</td>
                            </tr>
                        @endif
                        <tr class="total-row">
                            <td>সর্বমোট পরিশোধিত (Total Paid)</td>
                            <td style="text-align: right; color: #059669;">৳ {{ number_format($invoice->amount, 2) }}</td>
                        </tr>
                    </tbody>
                </table>

                <!-- Action CTAs -->
                <a href="{{ route('invoices.show', $invoice->invoice_no) }}" class="btn-primary" target="_blank">
                    ইনভয়েস ভিউ এবং প্রিন্ট করুন (View Online Invoice)
                </a>

                @if($invoice->clean_whatsapp)
                <a href="{{ $invoice->whatsapp_share_url }}" class="btn-whatsapp" target="_blank">
                    হোয়াটসঅ্যাপে ইনভয়েস কপি সংরক্ষণ করুন
                </a>
                @endif

                <div style="background: #f0fdf4; border: 1px dashed #86efac; border-radius: 12px; padding: 14px; text-align: center; font-size: 12px; color: #166534;">
                    আপনার ক্লাসের শিডিউল, গুগল মিট লিংক ও ক্লাস নোটিশ আপনার স্টুডেন্ট ড্যাশবোর্ড ও হোয়াটসঅ্যাপ গ্রুপে জানানো হবে।
                </div>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p style="margin: 0 0 4px 0;"><strong>Morning-IT Skill Development Center</strong></p>
                <p style="margin: 0 0 4px 0;">হেড অফিস: চাঁপাইনবাবগঞ্জ সদর, রাজশাহী বিভাগ, বাংলাদেশ</p>
                <p style="margin: 0;">হটলাইন: {{ \App\Models\SiteSetting::get('site_phone', '+880 1700-000000') }} • ওয়েবসাইট: <a href="https://mitlance.org" style="color: #E11D74; text-decoration: none;">mitlance.org</a></p>
            </div>
        </div>
    </div>
</body>
</html>
