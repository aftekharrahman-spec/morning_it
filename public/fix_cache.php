<?php
/**
 * Morning IT - Emergency Cache & Orphaned Record Cleaner
 * Run by visiting: https://morningit.org/fix_cache.php
 * After running, delete this file for security.
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>System Cache Fix</title>';
echo '<style>body{font-family:sans-serif;padding:30px;background:#0A1128;color:#fff;} .card{background:#111936;padding:25px;border-radius:16px;max-width:600px;margin:auto;box-shadow:0 10px 30px rgba(0,0,0,0.5);} .ok{color:#10b981;font-weight:bold;} .warn{color:#f59e0b;} a{color:#ec4899;text-decoration:none;font-weight:bold;}</style></head><body>';
echo '<div class="card">';
echo '<h2>Morning IT — ক্যাশ ক্লিয়ার ও ফিক্স টুল</h2>';

// 1. Identify paths
$baseDir = __DIR__;
if (!is_dir($baseDir . '/storage') && is_dir($baseDir . '/../storage')) {
    $baseDir = dirname($baseDir);
}

// 2. Clear Blade compiled views
$viewsPath = $baseDir . '/storage/framework/views';
$viewCount = 0;
if (is_dir($viewsPath)) {
    foreach (glob($viewsPath . '/*.php') as $file) {
        if (is_file($file)) {
            @unlink($file);
            $viewCount++;
        }
    }
    echo "<p class='ok'>✔ {$viewCount} টি কম্পাইল্ড ব্লেড ক্যাশ ফাইল সফলভাবে ডিলিট করা হয়েছে (storage/framework/views)</p>";
} else {
    echo "<p class='warn'>⚠ ভিউ ক্যাশ ডিরেক্টরি পাওয়া যায়নি: {$viewsPath}</p>";
}

// 3. Clear Bootstrap Route & Config Cache
$bootPath = $baseDir . '/bootstrap/cache';
$bootCount = 0;
if (is_dir($bootPath)) {
    foreach (glob($bootPath . '/*.php') as $file) {
        if (is_file($file) && basename($file) !== 'empty') {
            @unlink($file);
            $bootCount++;
        }
    }
    echo "<p class='ok'>✔ {$bootCount} টি বুটস্ট্র্যাপ রাউট/কনফিগ ক্যাশ ফাইল ডিলিট করা হয়েছে (bootstrap/cache)</p>";
}

// 4. Reset PHP OPcache
if (function_exists('opcache_reset')) {
    @opcache_reset();
    echo "<p class='ok'>✔ PHP OPcache মেমোরি রিসেট সম্পন্ন হয়েছে।</p>";
}

// 5. Bootstrap Laravel to clean orphaned job submissions in database
$cleanedCount = 0;
try {
    $autoload = $baseDir . '/vendor/autoload.php';
    $appBootstrap = $baseDir . '/bootstrap/app.php';

    if (file_exists($autoload) && file_exists($appBootstrap)) {
        require $autoload;
        $app = require_once $appBootstrap;
        $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
        $kernel->bootstrap();

        // Delete submissions whose user_id does not exist in users table
        $cleanedCount = \App\Models\JobSubmission::whereNotIn('user_id', \App\Models\User::select('id'))->delete();
        echo "<p class='ok'>✔ ডাটাবেজ থেকে মোট {$cleanedCount} টি অচল/ডিলিট হওয়া ইউজারের সাবমিশন রেকর্ড স্বয়ংক্রিয়ভাবে মুছে দেওয়া হয়েছে!</p>";
    }
} catch (\Throwable $e) {
    echo "<p class='warn'>⚠ ডাটাবেজ অটো-ক্লিন নোট: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<hr style='border:0;border-top:1px solid #222e5a;margin:20px 0;'>";
echo "<p style='color:#cbd5e1;'>সবকিছু সফলভাবে পরিষ্কার হয়েছে! এখন নিচের লিংকে ক্লিক করে অ্যাডমিন সাবমিশন পেজে প্রবেশ করুন:</p>";
echo "<p><a href='/admin/submissions' style='font-size:16px;background:#ec4899;color:#fff;padding:10px 20px;border-radius:10px;display:inline-block;'>👉 Micro Job Proofs পেজে যান</a></p>";
echo "<p style='font-size:11px;color:#64748b;margin-top:15px;'>* কাজ শেষে নিরাপত্তার স্বার্থে public_html ডিরেক্টরি থেকে fix_cache.php ফাইলটি মুছে ফেলুন।</p>";
echo "</div></body></html>";
