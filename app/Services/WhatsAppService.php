<?php

namespace App\Services;

use App\Models\SiteSetting;
use App\Models\Invoice;
use App\Models\Enrollment;
use App\Models\PayoutRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class WhatsAppService
{
    protected static string $apiUrl = 'https://api.kothasender.com/v1/api/send-message';
    protected static string $mediaApiUrl = 'https://api.kothasender.com/v1/api/send-media';

    /**
     * Format phone number to international BD format (e.g., 8801700000000)
     */
    public static function formatNumber(?string $phone): string
    {
        if (empty($phone)) {
            return '';
        }

        $clean = preg_replace('/[^0-9]/', '', (string)$phone);

        if (str_starts_with($clean, '880')) {
            return $clean;
        }

        if (str_starts_with($clean, '01')) {
            return '88' . $clean;
        }

        return $clean;
    }

    /**
     * Send plain text WhatsApp message via Kotha Sender
     */
    public static function sendTextMessage(string $phone, string $message): array
    {
        try {
            $enabled = SiteSetting::get('kothasender_enabled', '1');
            if ($enabled !== '1' && $enabled !== true) {
                return ['success' => false, 'message' => 'WhatsApp gateway is disabled in settings.'];
            }

            $apiKey = SiteSetting::get('kothasender_api_key', env('KOTHASENDER_API_KEY', ''));
            if (empty($apiKey)) {
                return ['success' => false, 'message' => 'Kotha Sender API Key is not configured.'];
            }

            $formattedPhone = self::formatNumber($phone);
            if (empty($formattedPhone)) {
                return ['success' => false, 'message' => 'Invalid recipient phone number.'];
            }

            $senderNumber = SiteSetting::get('kothasender_sender_number', env('KOTHASENDER_SENDER_NUMBER', ''));

            $response = Http::timeout(15)->post(self::$apiUrl, [
                'api_key' => $apiKey,
                'sender' => $senderNumber,
                'number' => $formattedPhone,
                'message' => $message,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'message' => $data['message'] ?? 'Message sent successfully.',
                    'data' => $data,
                ];
            }

            Log::warning("Kotha Sender Text Error: " . $response->body());
            return [
                'success' => false,
                'message' => 'API Error: ' . $response->status() . ' - ' . $response->body(),
            ];
        } catch (Exception $e) {
            Log::error("Kotha Sender Exception: " . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Send media WhatsApp message (PDF, image, document)
     */
    public static function sendMediaMessage(string $phone, string $mediaUrl, string $type = 'file', string $caption = ''): array
    {
        try {
            $enabled = SiteSetting::get('kothasender_enabled', '1');
            if ($enabled !== '1' && $enabled !== true) {
                return ['success' => false, 'message' => 'WhatsApp gateway is disabled in settings.'];
            }

            $apiKey = SiteSetting::get('kothasender_api_key', env('KOTHASENDER_API_KEY', ''));
            if (empty($apiKey)) {
                return ['success' => false, 'message' => 'Kotha Sender API Key is not configured.'];
            }

            $formattedPhone = self::formatNumber($phone);
            if (empty($formattedPhone)) {
                return ['success' => false, 'message' => 'Invalid recipient phone number.'];
            }

            $senderNumber = SiteSetting::get('kothasender_sender_number', env('KOTHASENDER_SENDER_NUMBER', ''));

            $response = Http::timeout(25)->post(self::$mediaApiUrl, [
                'api_key' => $apiKey,
                'sender' => $senderNumber,
                'number' => $formattedPhone,
                'media_url' => $mediaUrl,
                'type' => $type,
                'caption' => $caption,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'message' => $data['message'] ?? 'Media message sent successfully.',
                    'data' => $data,
                ];
            }

            Log::warning("Kotha Sender Media Error: " . $response->body());
            return [
                'success' => false,
                'message' => 'API Error: ' . $response->status() . ' - ' . $response->body(),
            ];
        } catch (Exception $e) {
            Log::error("Kotha Sender Media Exception: " . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Send Invoice Money Receipt to student WhatsApp
     */
    public static function sendInvoiceReceipt(Invoice $invoice): array
    {
        if (SiteSetting::get('kothasender_notify_invoice', '1') !== '1') {
            return ['success' => false, 'message' => 'Invoice notifications disabled.'];
        }

        $phone = $invoice->customer_whatsapp ?: $invoice->customer_phone;
        if (empty($phone)) {
            return ['success' => false, 'message' => 'No phone number for invoice.'];
        }

        $invoiceUrl = route('invoices.show', $invoice->invoice_no);
        $printUrl = route('invoices.print', $invoice->invoice_no);

        $msg = "✅ *Morning-IT® — মানি রিসিট ও ইনভয়েস নিশ্চিতকরণ*\n\n"
             . "প্রিয় {$invoice->customer_name},\n"
             . "Morning-IT-তে আপনার পেমেন্ট সফলভাবে গৃহীত হয়েছে।\n\n"
             . "📄 *ইনভয়েস নং:* {$invoice->invoice_no}\n"
             . "💰 *পরিশোধিত অর্থ:* ৳ " . number_format($invoice->amount, 2) . " BDT\n"
             . "💳 *পেমেন্ট মাধ্যম:* " . strtoupper($invoice->payment_method) . "\n"
             . "🆔 *TrxID:* {$invoice->transaction_id}\n\n"
             . "🔗 *ডিজিটাল ইনভয়েস লিংক:*\n{$invoiceUrl}\n\n"
             . "🖨️ *প্রিন্টযোগ্য মানি রিসিট:*\n{$printUrl}\n\n"
             . "যেকোনো প্রয়োজনে আমাদের হেল্পলাইনে যোগাযোগ করুন। ধন্যবাদ!\n"
             . "— Morning-IT Skill Development Center\n"
             . "🌐 https://morningit.org";

        return self::sendTextMessage($phone, $msg);
    }

    /**
     * Send Admission Confirmation to student WhatsApp
     */
    public static function sendAdmissionNotice(Enrollment $enrollment): array
    {
        if (SiteSetting::get('kothasender_notify_admission', '1') !== '1') {
            return ['success' => false, 'message' => 'Admission notifications disabled.'];
        }

        $phone = $enrollment->whatsapp ?: $enrollment->phone;
        if (empty($phone)) {
            return ['success' => false, 'message' => 'No phone number for admission.'];
        }

        $courseTitle = $enrollment->course->title ?? 'Morning-IT কোর্স';
        $loginUrl = route('login');

        $msg = "🎉 *অভিনন্দন! Morning-IT-তে আপনার ভর্তি নিশ্চিত হয়েছে*\n\n"
             . "প্রিয় {$enrollment->name},\n"
             . "আপনি সফলভাবে *{$courseTitle}* কোর্সে এনরোল হয়েছেন।\n\n"
             . "🎓 *কোর্স:* {$courseTitle}\n"
             . "📱 *লগইন ইমেইল:* {$enrollment->email}\n"
             . "🌐 *স্টুডেন্ট পোর্টাল:* {$loginUrl}\n\n"
             . "ক্লাসের সময়সূচি ও গুগল মিট লিংক আপনার স্টুডেন্ট ড্যাশবোর্ডে পাবেন।\n"
             . "— Morning-IT Skill Development Center\n"
             . "🔥 *\"IT'S NOT OVER TILL IT'S OVER\"*";

        return self::sendTextMessage($phone, $msg);
    }

    /**
     * Send Payout Request Approval notice to student WhatsApp
     */
    public static function sendPayoutNotice(PayoutRequest $payout): array
    {
        if (SiteSetting::get('kothasender_notify_payout', '1') !== '1') {
            return ['success' => false, 'message' => 'Payout notifications disabled.'];
        }

        $user = $payout->user;
        $phone = $user->whatsapp ?: ($user->phone ?: $payout->account_number);
        if (empty($phone)) {
            return ['success' => false, 'message' => 'No phone number for payout.'];
        }

        $method = strtoupper($payout->payment_method);

        $msg = "💸 *Morning-IT — উইথড্র বা পে-আউট পেমেন্ট সম্পন্ন!*\n\n"
             . "প্রিয় {$user->name},\n"
             . "আপনার মাইক্রো-জব আয়ের উইথড্রয়াল রিকোয়েস্ট সফলভাবে প্রসেস করা হয়েছে।\n\n"
             . "💰 *টাকার পরিমাণ:* ৳ " . number_format($payout->amount, 2) . " BDT\n"
             . "🏦 *পদ্ধতি:* {$method} ({$payout->account_type})\n"
             . "📱 *অ্যাকাউন্ট নং:* {$payout->account_number}\n"
             . "🆔 *TrxID:* {$payout->trx_id}\n\n"
             . "টাকা আপনার অ্যাকাউন্টে যোগ হয়েছে। আরও টাস্ক সম্পন্ন করে নিয়মিত আয় চালিয়ে যান!\n"
             . "— Morning-IT Micro-Job Team";

        return self::sendTextMessage($phone, $msg);
    }
}
