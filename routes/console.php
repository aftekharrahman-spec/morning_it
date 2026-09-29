<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment("IT'S NOT OVER TILL IT'S OVER — Morning-IT");
})->purpose('Display an inspiring Morning-IT quote');

/**
 * Baseline Database Synchronizer for Safe Hostinger / Production Deployments.
 * Ensures that any tables already present in the database (with live user data)
 * are recognized by Laravel's migrations system, preventing "Table already exists"
 * errors while keeping 100% of existing data completely intact.
 */
Artisan::command('db:sync-baseline', function () {
    $this->info("🔍 Inspecting database to preserve existing tables and user data...");

    // 1. Ensure migrations table exists
    if (!Schema::hasTable('migrations')) {
        Schema::create('migrations', function ($table) {
            $table->increments('id');
            $table->string('migration');
            $table->integer('batch');
        });
        $this->info("✓ Initialized 'migrations' tracking table.");
    }

    // Mapping of all existing tables to their corresponding migration filenames
    $tableToMigration = [
        'users' => '2026_01_01_000001_create_users_table',
        'courses' => '2026_01_01_000002_create_courses_table',
        'live_classes' => '2026_01_01_000003_create_live_classes_table',
        'micro_jobs' => '2026_01_01_000004_create_micro_jobs_table',
        'job_submissions' => '2026_01_01_000005_create_job_submissions_table',
        'wallets' => '2026_01_01_000006_create_wallets_table',
        'wallet_transactions' => '2026_01_01_000007_create_wallet_transactions_table',
        'payout_requests' => '2026_01_01_000008_create_payout_requests_table',
        'notices' => '2026_01_01_000009_create_notices_table',
        'testimonials' => '2026_01_01_000010_create_testimonials_table',
        'enrollments' => '2026_01_01_000011_create_enrollments_table',
        'site_settings' => '2026_01_01_000012_create_site_settings_table',
        'support_tickets' => '2026_01_01_000013_create_support_tickets_table',
        'expenses' => '2026_01_01_000014_create_expenses_table',
        'invoices' => '2026_01_01_000017_create_invoices_table',
        'newsletter_subscribers' => '2026_01_01_000020_create_newsletter_tables',
        'seminars' => '2026_09_01_000001_create_seminars_table',
        'blog_posts' => '2026_09_18_000002_create_blog_posts_table',
        'affiliate_leads' => '2026_09_18_000003_create_affiliate_system_tables',
        'affiliate_link_clicks' => '2026_09_18_000004_add_course_commissions_and_click_tracking',
        'service_orders' => '2026_09_19_000001_create_service_orders_table',
        'service_order_messages' => '2026_09_19_000002_create_service_order_messages_table',
        'agency_services' => '2026_09_19_000003_create_agency_services_table',
        'platform_reviews' => '2026_09_20_000001_create_platform_reviews_table',
        'cache' => '2026_09_22_144900_create_cache_table',
    ];

    $existingMigrations = DB::table('migrations')->pluck('migration')->toArray();
    $synced = 0;

    foreach ($tableToMigration as $table => $migrationName) {
        if (Schema::hasTable($table) && !in_array($migrationName, $existingMigrations)) {
            DB::table('migrations')->insert([
                'migration' => $migrationName,
                'batch' => 1
            ]);
            $synced++;
        }
    }

    $this->info("✓ Baseline synchronization complete: {$synced} existing tables recognized without touching existing data.");
})->purpose('Safely synchronize existing production database tables with Laravel migrations table to prevent duplicate table errors');
