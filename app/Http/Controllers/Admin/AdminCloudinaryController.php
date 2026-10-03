<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use App\Models\JobSubmission;
use App\Services\CloudStorageService;

class AdminCloudinaryController extends Controller
{
    /**
     * Display the Cloudinary Cloud Storage configuration & live diagnostics center.
     */
    public function index()
    {
        $creds = CloudStorageService::getCredentials();
        $isConfigured = CloudStorageService::isCloudinaryConfigured();
        $activeDisk = CloudStorageService::getActiveDisk();

        $stats = [
            'total_cloudinary_submissions' => JobSubmission::where('storage_disk', 'cloudinary')->count(),
            'total_local_submissions' => JobSubmission::where('storage_disk', '!=', 'cloudinary')->count(),
            'is_database_override' => $creds['is_database_override'] ?? false,
        ];

        $maskedCreds = [
            'url' => $creds['url'] ? preg_replace('/(:)([^@]+)(@)/', ':$3', $creds['url']) : '',
            'cloud_name' => $creds['cloud_name'] ?? '',
            'api_key' => $creds['api_key'] ?? '',
            'api_key_masked' => CloudStorageService::maskKey($creds['api_key'] ?? ''),
            'api_secret' => $creds['api_secret'] ?? '',
            'api_secret_masked' => CloudStorageService::maskKey($creds['api_secret'] ?? ''),
            'folder' => $creds['folder'] ?? 'morning_it',
            'secure' => $creds['secure'] ?? true,
        ];

        return view('admin.cloudinary.index', compact(
            'creds',
            'maskedCreds',
            'isConfigured',
            'activeDisk',
            'stats'
        ));
    }

    /**
     * Save new Cloudinary credentials to database SiteSetting.
     */
    public function update(Request $request)
    {
        $inputUrl = trim($request->input('cloudinary_url', ''));
        $cloudName = trim($request->input('cloudinary_cloud_name', ''));
        $apiKey = trim($request->input('cloudinary_api_key', ''));
        $apiSecret = trim($request->input('cloudinary_api_secret', ''));
        $folder = trim($request->input('cloudinary_folder', 'morning_it')) ?: 'morning_it';
        $secure = $request->has('cloudinary_secure') ? '1' : '0';

        // 1. If connection string provided, parse missing components
        if (!empty($inputUrl)) {
            $parsed = CloudStorageService::parseCloudinaryUrl($inputUrl);
            if ($parsed) {
                $cloudName = $cloudName ?: $parsed['cloud_name'];
                $apiKey = $apiKey ?: $parsed['api_key'];
                $apiSecret = $apiSecret ?: $parsed['api_secret'];
            }
        }

        // 2. Validate essential fields
        if (empty($cloudName) || empty($apiKey) || empty($apiSecret)) {
            return back()->withInput()->with('error', 'Cloud Name, API Key এবং API Secret পূরণ করা বাধ্যতামূলক।');
        }

        // Reconstruct unified URL if missing
        if (empty($inputUrl) && $cloudName && $apiKey && $apiSecret) {
            $inputUrl = "cloudinary://{$apiKey}:{$apiSecret}@{$cloudName}";
        }

        // 3. Perform a live connectivity pre-flight test before committing
        $testResult = CloudStorageService::testCloudinaryConnection([
            'url' => $inputUrl,
            'cloud_name' => $cloudName,
            'api_key' => $apiKey,
            'api_secret' => $apiSecret,
            'folder' => $folder,
            'secure' => $secure === '1',
        ]);

        if (!$testResult['success']) {
            return back()->withInput()->with('error', 'প্রদত্ত ক্রেডেনশিয়াল দিয়ে Cloudinary-তে সংযোগ স্থাপন করা যায়নি: ' . $testResult['message']);
        }

        // 4. Save to database SiteSetting
        SiteSetting::set('cloudinary_url', $inputUrl, 'cloudinary');
        SiteSetting::set('cloudinary_cloud_name', $cloudName, 'cloudinary');
        SiteSetting::set('cloudinary_api_key', $apiKey, 'cloudinary');
        SiteSetting::set('cloudinary_api_secret', $apiSecret, 'cloudinary');
        SiteSetting::set('cloudinary_folder', $folder, 'cloudinary');
        SiteSetting::set('cloudinary_secure', $secure, 'cloudinary');

        // Reset runtime client to pick up new credentials immediately
        CloudStorageService::resetClient();

        return back()->with('success', "Cloudinary নতুন অ্যাকাউন্ট '{$cloudName}' সফলভাবে সংযুক্ত ও সক্রিয় করা হয়েছে! (Latency: {$testResult['latency_ms']}ms)");
    }

    /**
     * AJAX Live Diagnostic Ping Test (tests form input or currently active settings).
     */
    public function testConnection(Request $request)
    {
        $inputUrl = trim($request->input('url', ''));
        $cloudName = trim($request->input('cloud_name', ''));
        $apiKey = trim($request->input('api_key', ''));
        $apiSecret = trim($request->input('api_secret', ''));
        $folder = trim($request->input('folder', 'morning_it')) ?: 'morning_it';

        // If connection string given, parse it
        if (!empty($inputUrl)) {
            $parsed = CloudStorageService::parseCloudinaryUrl($inputUrl);
            if ($parsed) {
                $cloudName = $cloudName ?: $parsed['cloud_name'];
                $apiKey = $apiKey ?: $parsed['api_key'];
                $apiSecret = $apiSecret ?: $parsed['api_secret'];
            }
        }

        $customCreds = null;
        if (!empty($cloudName) && !empty($apiKey) && !empty($apiSecret)) {
            $customCreds = [
                'url' => $inputUrl ?: "cloudinary://{$apiKey}:{$apiSecret}@{$cloudName}",
                'cloud_name' => $cloudName,
                'api_key' => $apiKey,
                'api_secret' => $apiSecret,
                'folder' => $folder,
                'secure' => true,
            ];
        }

        $result = CloudStorageService::testCloudinaryConnection($customCreds);

        return response()->json($result);
    }

    /**
     * Clear database overrides and revert to server .env configuration.
     */
    public function resetToEnv()
    {
        SiteSetting::where('group', 'cloudinary')->delete();
        CloudStorageService::resetClient();

        $activeCreds = CloudStorageService::getCredentials();
        $cloudName = $activeCreds['cloud_name'] ?: 'ডিফল্ট';

        return back()->with('success', "ডাটাবেজ ওভাররাইড মুছে ফেলা হয়েছে। এখন .env ফাইলের কনফিগারেশন ('{$cloudName}') কার্যকর রয়েছে।");
    }
}
