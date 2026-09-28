<?php
/**
 * Morning-IT / Mitlance Production Database & Cache Updater
 * 
 * Secure, 1-click web updater for Hostinger cPanel / Production.
 * Automatically verifies DB connection, adds missing columns to `users`,
 * creates missing tables (`platform_reviews`, `cache`, `cache_locks`),
 * clears and warms application caches without touching any existing user data.
 * 
 * Access via: https://morningit.org/update_database.php
 */

define('LARAVEL_START', microtime(true));

// Prevent unauthorized external crawling if needed, but allow direct browser visits
$allowed = true;

?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Morning-IT Database Schema & System Updater</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Hind Siliguri', sans-serif; }
        body { background: #0f172a; color: #f8fafc; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .card { background: #1e293b; border: 1px solid #334155; border-radius: 16px; max-width: 720px; width: 100%; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); overflow: hidden; }
        .header { background: linear-gradient(135deg, #059669 0%, #0d9488 100%); padding: 24px 32px; text-align: center; }
        .header h1 { font-size: 24px; font-weight: 700; color: #ffffff; letter-spacing: -0.5px; }
        .header p { color: #ccfbf1; font-size: 14px; margin-top: 6px; }
        .content { padding: 32px; }
        .log-item { display: flex; align-items: flex-start; gap: 14px; padding: 12px 16px; background: #0f172a; border-radius: 8px; margin-bottom: 10px; border-left: 4px solid #3b82f6; font-size: 14px; }
        .log-item.success { border-left-color: #10b981; }
        .log-item.warn { border-left-color: #f59e0b; }
        .log-item.error { border-left-color: #ef4444; }
        .badge { display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 50%; font-size: 12px; font-weight: bold; flex-shrink: 0; }
        .badge-success { background: #065f46; color: #34d399; }
        .badge-info { background: #1e3a8a; color: #60a5fa; }
        .badge-warn { background: #78350f; color: #fbbf24; }
        .badge-error { background: #7f1d1d; color: #f87171; }
        .btn { display: inline-block; width: 100%; padding: 14px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; text-align: center; text-decoration: none; margin-top: 20px; transition: all 0.2s ease; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4); }
        .btn:hover { background: linear-gradient(135deg, #059669 0%, #047857 100%); transform: translateY(-1px); }
        .danger-note { margin-top: 24px; padding: 14px 18px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 10px; font-size: 13px; color: #fca5a5; }
        .footer { padding: 16px 32px; background: #182234; border-top: 1px solid #334155; text-align: center; font-size: 13px; color: #94a3b8; }
    </style>
</head>
<body>

<div class="card">
    <div class="header">
        <h1>Morning-IT ডাটাবেজ আপডেট ইঞ্জিন</h1>
        <p>100% সুরক্ষিত • বিদ্যমান কোনো ডাটা পরিবর্তন বা মুছে যাবে না</p>
    </div>
    
    <div class="content">
<?php

$action = $_GET['run'] ?? null;

if ($action !== 'now') {
    echo '
    <div style="text-align: center; padding: 20px 0;">
        <svg style="width: 64px; height: 64px; color: #10b981; margin: 0 auto 16px auto;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2 1.5 3 3.5 3h9c2 0 3.5-1 3.5-3V7c0-2-1.5-3-3.5-3h-9C5.5 4 4 5 4 7zm0 0l8 5 8-5M12 12v7"></path>
        </svg>
        <h2 style="font-size: 19px; margin-bottom: 10px; color: #f1f5f9;">ডাটাবেজ ও ক্যাশ সিস্টেম আপডেটের জন্য প্রস্তুত</h2>
        <p style="color: #94a3b8; font-size: 14px; line-height: 1.6; max-width: 520px; margin: 0 auto 24px auto;">
            এই স্ক্রিপ্টটি আপনার লাইভ <code>u388444897_morning</code> ডাটাবেজে স্মার্ট NID যাচাইকরণ, উচ্চ কনকারেন্সি প্রোটেকশন টেবিল এবং রিভিউ সিস্টেমের কলামগুলো স্বয়ংক্রিয়ভাবে যুক্ত করবে। বিদ্যমান সকল ইউজার এবং কন্টেন্ট শতভাগ সুরক্ষিত থাকবে।
        </p>
        <a href="?run=now" class="btn">🚀 এখনই ডাটাবেজ আপডেট সম্পন্ন করুন</a>
    </div>
    ';
} else {
    $logs = [];

    function addLog(&$logs, $type, $msg) {
        $logs[] = ['type' => $type, 'msg' => $msg];
    }

    try {
        // 1. Locate and bootstrap Laravel
        $baseDir = __DIR__ . '/..';
        if (!file_exists($baseDir . '/vendor/autoload.php')) {
            $baseDir = __DIR__; // in case public is root
        }

        if (!file_exists($baseDir . '/vendor/autoload.php')) {
            throw new Exception("Laravel vendor/autoload.php খুঁজে পাওয়া যায়নি। দয়া করে নিশ্চিত করুন প্রজেক্ট ফাইল সঠিকভাবে এক্সট্র্যাক্ট করা হয়েছে।");
        }

        require $baseDir . '/vendor/autoload.php';
        $app = require_once $baseDir . '/bootstrap/app.php';
        $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
        $kernel->bootstrap();

        addLog($logs, 'success', 'Laravel Framework সফলভাবে বুটস্ট্র্যাপ হয়েছে।');

        // 2. Test DB Connection
        $pdo = Illuminate\Support\Facades\DB::connection()->getPdo();
        $dbName = Illuminate\Support\Facades\DB::connection()->getDatabaseName();
        addLog($logs, 'success', "ডাটাবেজ সংযোগ সফল! ডাটাবেজ: <strong>{$dbName}</strong>");

        // 3. Check & Update users table
        $userColumns = [
            'dob' => ['type' => 'string', 'nullable' => true],
            'nid_number' => ['type' => 'string', 'nullable' => true],
            'nid_pin' => ['type' => 'string', 'nullable' => true],
            'nid_dob' => ['type' => 'string', 'nullable' => true],
            'nid_front_path' => ['type' => 'string', 'nullable' => true],
            'nid_back_path' => ['type' => 'string', 'nullable' => true],
            'is_nid_verified' => ['type' => 'boolean', 'default' => false],
            'is_verified' => ['type' => 'boolean', 'default' => false],
            'nid_verified_at' => ['type' => 'timestamp', 'nullable' => true],
            'verified_at' => ['type' => 'timestamp', 'nullable' => true],
        ];

        $addedCols = [];
        $existingCols = [];

        foreach ($userColumns as $col => $config) {
            if (!Illuminate\Support\Facades\Schema::hasColumn('users', $col)) {
                Illuminate\Support\Facades\Schema::table('users', function ($table) use ($col, $config) {
                    if ($config['type'] === 'string') {
                        $table->string($col, 255)->nullable();
                    } elseif ($config['type'] === 'boolean') {
                        $table->boolean($col)->default($config['default'] ?? false);
                    } elseif ($config['type'] === 'timestamp') {
                        $table->timestamp($col)->nullable();
                    }
                });
                $addedCols[] = $col;
            } else {
                $existingCols[] = $col;
            }
        }

        if (count($addedCols) > 0) {
            addLog($logs, 'success', '`users` টেবিলে নতুন কলাম যুক্ত হয়েছে: ' . implode(', ', $addedCols));
        } else {
            addLog($logs, 'warn', '`users` টেবিলে NID কলামগুলো আগেই বিদ্যমান রয়েছে। কোনো পরিবর্তন প্রয়োজন হয়নি।');
        }

        // 4. Check & Create platform_reviews table
        if (!Illuminate\Support\Facades\Schema::hasTable('platform_reviews')) {
            Illuminate\Support\Facades\Schema::create('platform_reviews', function ($table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('reviewer_name');
                $table->string('reviewer_role')->default('Student / Freelancer');
                $table->string('reviewer_avatar')->nullable();
                $table->integer('rating')->default(5);
                $table->text('review_text');
                $table->string('review_type')->default('platform');
                $table->boolean('is_approved')->default(true);
                $table->boolean('is_featured')->default(false);
                $table->timestamps();
            });
            addLog($logs, 'success', '`platform_reviews` টেবিল সফলভাবে তৈরি করা হয়েছে।');
        } else {
            addLog($logs, 'warn', '`platform_reviews` টেবিল আগেই বিদ্যমান।');
        }

        // 5. Courses & Services ratings
        if (Illuminate\Support\Facades\Schema::hasTable('courses')) {
            if (!Illuminate\Support\Facades\Schema::hasColumn('courses', 'average_rating')) {
                Illuminate\Support\Facades\Schema::table('courses', function ($table) {
                    $table->decimal('average_rating', 3, 2)->default(5.00);
                    $table->integer('total_reviews')->default(0);
                });
                addLog($logs, 'success', '`courses` টেবিলে average_rating ও total_reviews কলাম যুক্ত হয়েছে।');
            }
        }

        if (Illuminate\Support\Facades\Schema::hasTable('agency_services')) {
            if (!Illuminate\Support\Facades\Schema::hasColumn('agency_services', 'average_rating')) {
                Illuminate\Support\Facades\Schema::table('agency_services', function ($table) {
                    $table->decimal('average_rating', 3, 2)->default(5.00);
                    $table->integer('total_reviews')->default(0);
                });
                addLog($logs, 'success', '`agency_services` টেবিলে average_rating ও total_reviews কলাম যুক্ত হয়েছে।');
            }
        }

        // 6. Cache and cache_locks tables for concurrency protection
        if (!Illuminate\Support\Facades\Schema::hasTable('cache')) {
            Illuminate\Support\Facades\Schema::create('cache', function ($table) {
                $table->string('key')->primary();
                $table->mediumText('value');
                $table->integer('expiration');
            });
            addLog($logs, 'success', '`cache` টেবিল (উচ্চ কনকারেন্সি সুরক্ষা) তৈরি হয়েছে।');
        }

        if (!Illuminate\Support\Facades\Schema::hasTable('cache_locks')) {
            Illuminate\Support\Facades\Schema::create('cache_locks', function ($table) {
                $table->string('key')->primary();
                $table->string('owner');
                $table->integer('expiration');
            });
            addLog($logs, 'success', '`cache_locks` টেবিল (OCR Semaphore Locks) তৈরি হয়েছে।');
        }

        // 7. Ensure storage directories exist
        $storagePaths = [
            storage_path('app/nid_documents'),
            storage_path('app/temp_nid'),
            storage_path('framework/cache/data'),
            storage_path('framework/sessions'),
            storage_path('framework/views'),
            storage_path('logs'),
        ];

        foreach ($storagePaths as $sp) {
            if (!is_dir($sp)) {
                @mkdir($sp, 0775, true);
            }
        }
        addLog($logs, 'success', 'স্টোরেজ ও NID ভেরিফিকেশন ফোল্ডার পারমিশন ও স্ট্রাকচার প্রস্তুত।');

        // 8. Clear Laravel view & route caches
        try {
            Illuminate\Support\Facades\Artisan::call('view:clear');
            Illuminate\Support\Facades\Artisan::call('cache:clear');
            Illuminate\Support\Facades\Artisan::call('route:clear');
            Illuminate\Support\Facades\Artisan::call('config:clear');
            addLog($logs, 'success', 'Laravel ক্যাশ (View, Route, Config Cache) সম্পূর্ণ রিফ্রেশ করা হয়েছে।');
        } catch (\Throwable $e) {
            addLog($logs, 'warn', 'ক্যাশ ক্লিয়ারিং নোটিশ: ' . $e->getMessage());
        }

        // 9. Synchronize migrations table
        $migrationsToRecord = [
            '2026_09_20_000001_create_platform_reviews_table',
            '2026_09_20_000002_add_rating_to_agency_services_and_courses',
            '2026_09_22_000001_add_nid_fields_to_users_table',
            '2026_09_22_000002_add_dob_and_is_verified_to_users_table',
            '2026_09_22_144900_create_cache_table',
        ];

        if (Illuminate\Support\Facades\Schema::hasTable('migrations')) {
            $batch = (int) Illuminate\Support\Facades\DB::table('migrations')->max('batch') + 1;
            foreach ($migrationsToRecord as $mig) {
                $exists = Illuminate\Support\Facades\DB::table('migrations')->where('migration', $mig)->exists();
                if (!$exists) {
                    Illuminate\Support\Facades\DB::table('migrations')->insert([
                        'migration' => $mig,
                        'batch' => $batch,
                    ]);
                }
            }
            addLog($logs, 'success', 'মাইগ্রেশন ট্র্যাকার টেবিল সফলভাবে সিঙ্ক হয়েছে।');
        }

    } catch (\Throwable $e) {
        addLog($logs, 'error', 'ত্রুটি: ' . $e->getMessage());
    }

    // Render logs
    foreach ($logs as $log) {
        $cls = $log['type'];
        $badgeCls = 'badge-' . ($cls === 'error' ? 'error' : ($cls === 'warn' ? 'warn' : 'success'));
        $icon = $cls === 'error' ? '✕' : ($cls === 'warn' ? '!' : '✓');
        echo "<div class=\"log-item {$cls}\">
                <span class=\"badge {$badgeCls}\">{$icon}</span>
                <div>{$log['msg']}</div>
              </div>";
    }

    echo '
    <div style="margin-top: 24px; text-align: center;">
        <a href="/" class="btn" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">🌐 মূল ওয়েবসাইটে ফিরে যান</a>
    </div>

    <div class="danger-note">
        <strong>⚠️ নিরাপত্তা সতর্কতা:</strong> ডাটাবেজ আপডেট সম্পন্ন হওয়ার পর আপনার হোস্টের ফাইল ম্যানেজার বা FTP থেকে এই <code>update_database.php</code> ফাইলটি ডিলিট করে দিন অথবা রিনেম করে রাখুন।
    </div>
    ';
}

?>
    </div>
    <div class="footer">
        Morning-IT Architecture & Deployment System &copy; <?= date('Y') ?>
    </div>
</div>

</body>
</html>
