<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use App\Services\WhatsAppService;
use Exception;

class AdminWhatsAppController extends Controller
{
    /**
     * Display WhatsApp Gateway Settings & Test Console
     */
    public function index()
    {
        $settings = [
            'kothasender_enabled' => SiteSetting::get('kothasender_enabled', '1'),
            'kothasender_api_key' => SiteSetting::get('kothasender_api_key', env('KOTHASENDER_API_KEY', '')),
            'kothasender_sender_number' => SiteSetting::get('kothasender_sender_number', '+8801707240307'),
            'kothasender_notify_admission' => SiteSetting::get('kothasender_notify_admission', '1'),
            'kothasender_notify_invoice' => SiteSetting::get('kothasender_notify_invoice', '1'),
            'kothasender_notify_live_class' => SiteSetting::get('kothasender_notify_live_class', '1'),
            'kothasender_notify_payout' => SiteSetting::get('kothasender_notify_payout', '1'),
        ];

        return view('admin.whatsapp.index', compact('settings'));
    }

    /**
     * Save WhatsApp API Configuration
     */
    public function update(Request $request)
    {
        $request->validate([
            'kothasender_api_key' => 'nullable|string|max:500',
            'kothasender_sender_number' => 'nullable|string|max:30',
        ]);

        SiteSetting::set('kothasender_enabled', $request->has('kothasender_enabled') ? '1' : '0', 'whatsapp');
        SiteSetting::set('kothasender_api_key', trim($request->kothasender_api_key ?? ''), 'whatsapp');
        SiteSetting::set('kothasender_sender_number', trim($request->kothasender_sender_number ?? ''), 'whatsapp');
        SiteSetting::set('kothasender_notify_admission', $request->has('kothasender_notify_admission') ? '1' : '0', 'whatsapp');
        SiteSetting::set('kothasender_notify_invoice', $request->has('kothasender_notify_invoice') ? '1' : '0', 'whatsapp');
        SiteSetting::set('kothasender_notify_live_class', $request->has('kothasender_notify_live_class') ? '1' : '0', 'whatsapp');
        SiteSetting::set('kothasender_notify_payout', $request->has('kothasender_notify_payout') ? '1' : '0', 'whatsapp');

        return back()->with('success', 'Kotha Sender WhatsApp গেটওয়ে কনফিগারেশন সফলভাবে ডাটাবেজে সংরক্ষিত হয়েছে!');
    }

    /**
     * Send Live Test WhatsApp Message / Media
     */
    public function sendTest(Request $request)
    {
        $request->validate([
            'test_phone' => 'required|string',
            'test_message' => 'required|string|max:1000',
            'test_media_url' => 'nullable|url',
        ]);

        $phone = trim($request->test_phone);
        $message = trim($request->test_message);
        $mediaUrl = trim($request->test_media_url ?? '');

        // If an API key is passed in the form, use it immediately
        if ($request->filled('kothasender_api_key')) {
            SiteSetting::set('kothasender_api_key', trim($request->kothasender_api_key), 'whatsapp');
        }

        if (!empty($mediaUrl)) {
            $result = WhatsAppService::sendMediaMessage($phone, $mediaUrl, 'file', $message);
        } else {
            $result = WhatsAppService::sendTextMessage($phone, $message);
        }

        if ($result['success']) {
            return back()->with('success', "🎉 টেস্ট হোয়াটসঅ্যাপ মেসেজ সফলভাবে {$phone} নম্বরে প্রেরণ করা হয়েছে!");
        }

        return back()->with('error', "হোয়াটসঅ্যাপ মেসেজ প্রেরণ ব্যর্থ হয়েছে: " . ($result['message'] ?? 'API Key বা নম্বর যাচাই করুন।'));
    }
}
