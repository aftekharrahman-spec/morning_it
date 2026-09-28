<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use App\Library\UddoktaPay;
use Exception;

class AdminPaymentGatewayController extends Controller
{
    /**
     * Display the Payment Gateway settings & management panel
     */
    public function index()
    {
        $settings = [
            'uddoktapay_enabled' => SiteSetting::get('uddoktapay_enabled', '1'),
            'uddoktapay_domain' => SiteSetting::get('uddoktapay_domain', env('UDDOKTAPAY_PAYMENT_DOMAIN', 'https://mitlanceorg.paymently.io')),
            'uddoktapay_api_key' => SiteSetting::get('uddoktapay_api_key', env('UDDOKTAPAY_API_KEY', '')),
            'uddoktapay_mode' => SiteSetting::get('uddoktapay_mode', 'live'),
        ];

        return view('admin.payments.index', compact('settings'));
    }

    /**
     * Update Payment Gateway configuration
     */
    public function update(Request $request)
    {
        $request->validate([
            'uddoktapay_domain' => 'required|url',
            'uddoktapay_api_key' => 'nullable|string',
            'uddoktapay_mode' => 'required|in:sandbox,live',
        ]);

        SiteSetting::set('uddoktapay_enabled', $request->has('uddoktapay_enabled') ? '1' : '0');
        SiteSetting::set('uddoktapay_domain', rtrim($request->uddoktapay_domain, '/'));
        SiteSetting::set('uddoktapay_api_key', trim($request->uddoktapay_api_key ?? ''));
        SiteSetting::set('uddoktapay_mode', $request->uddoktapay_mode);

        return back()->with('success', 'উদ্যোক্তা পে (UddoktaPay) পেমেন্ট গেটওয়ে সেটিংস সফলভাবে আপডেট ও সংরক্ষিত হয়েছে!');
    }

    /**
     * Test connection to UddoktaPay API
     */
    public function testConnection(Request $request)
    {
        $domain = rtrim($request->input('domain', SiteSetting::get('uddoktapay_domain', 'https://sandbox.uddoktapay.com')), '/');
        $apiKey = trim($request->input('api_key', SiteSetting::get('uddoktapay_api_key', '')));

        if (empty($apiKey)) {
            return response()->json([
                'success' => false,
                'message' => 'API Key প্রদান করা হয়নি। দয়া করে আপনার UddoktaPay API Key দিন।'
            ], 422);
        }

        // Clean domain
        $domain = preg_replace('/\/api$/i', '', $domain);
        $host = parse_url($domain, PHP_URL_HOST) ?: str_replace(['http://', 'https://'], '', $domain);
        $scheme = parse_url($domain, PHP_URL_SCHEME) ?: 'https';
        $apiUrl = "{$scheme}://{$host}/api/checkout-v2";

        $testPayload = [
            'full_name' => 'Gateway Ping Test',
            'email' => 'ping@morningit.org',
            'amount' => 10,
            'metadata' => ['test_mode' => 'ping_test'],
            'redirect_url' => url('/uddoktapay/success'),
            'cancel_url' => url('/uddoktapay/cancel'),
            'return_type' => 'GET'
        ];

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($testPayload),
            CURLOPT_HTTPHEADER => [
                "RT-UDDOKTAPAY-API-KEY: " . $apiKey,
                "accept: application/json",
                "content-type: application/json"
            ],
        ]);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            return response()->json([
                'success' => false,
                'message' => 'সার্ভার সংযোগ ত্রুটি (cURL Error): ' . $err
            ], 500);
        }

        $result = json_decode($response, true);

        // Check if checkout URL is generated successfully
        if (isset($result['status']) && $result['status'] === true && !empty($result['payment_url'])) {
            return response()->json([
                'success' => true,
                'message' => 'অভিনন্দন! UddoktaPay গেটওয়ে সফলভাবে সংযুক্ত এবং আসল পেমেন্ট লিংক তৈরি করতে সক্ষম হয়েছে। (HTTP 200 OK)',
                'payment_url' => $result['payment_url']
            ]);
        }

        $errorMessage = $result['message'] ?? 'পেমেন্ট গেটওয়েতে সংযোগ করতে ব্যর্থ হয়েছে।';
        return response()->json([
            'success' => false,
            'message' => 'সংযোগ ব্যর্থ: ' . $errorMessage . ' (HTTP ' . $httpCode . ')। দয়া করে আপনার সঠিক API Key ও Domain যাচাই করুন।'
        ], 422);
    }
}
