<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Update "Working With" section partners list with the newly provided official badge logos.
     */
    public function up(): void
    {
        if (!Schema::hasTable('site_settings')) {
            return;
        }

        $now = Carbon::now();

        $partnersList = [
            [
                'name' => 'Mitlance',
                'badge' => 'Our Platform',
                'badge_color' => 'indigo',
                'preset' => 'mitlance',
                'logo_url' => '/images/mitlance-logo.png',
                'url' => 'https://mitlance.com',
            ],
            [
                'name' => 'fiverr.',
                'badge' => '',
                'badge_color' => 'emerald',
                'preset' => 'custom',
                'logo_url' => '/images/partners/partner-fiverr.jpg',
                'url' => 'https://www.fiverr.com',
            ],
            [
                'name' => 'Freelancer',
                'badge' => '',
                'badge_color' => 'cyan',
                'preset' => 'custom',
                'logo_url' => '/images/partners/partner-freelancer.jpg',
                'url' => 'https://www.freelancer.com',
            ],
            [
                'name' => 'Guru',
                'badge' => '',
                'badge_color' => 'blue',
                'preset' => 'custom',
                'logo_url' => '/images/partners/partner-guru.jpg',
                'url' => 'https://www.guru.com',
            ],
            [
                'name' => 'Bismillahnokshikaj',
                'badge' => 'Client',
                'badge_color' => 'amber',
                'preset' => 'custom',
                'logo_url' => '/images/partners/partner-bismillah-nokshikaj.png',
                'url' => 'http://bismillahnokshikaj.com/',
            ],
            [
                'name' => '99designs',
                'badge' => '',
                'badge_color' => 'amber',
                'preset' => 'custom',
                'logo_url' => '/images/partners/partner-99designs.jpg',
                'url' => 'https://99designs.com',
            ],
            [
                'name' => 'DesignCrowd',
                'badge' => '',
                'badge_color' => 'cyan',
                'preset' => 'custom',
                'logo_url' => '/images/partners/partner-designcrowd.jpg',
                'url' => 'https://www.designcrowd.com',
            ],
            [
                'name' => 'Meta',
                'badge' => '',
                'badge_color' => 'blue',
                'preset' => 'custom',
                'logo_url' => '/images/partners/partner-meta.jpg',
                'url' => 'https://www.meta.com',
            ],
            [
                'name' => 'রহনপুর জেনারেল হাসপাতাল',
                'badge' => 'Client',
                'badge_color' => 'blue',
                'preset' => 'custom',
                'logo_url' => '/images/partners/partner-rohanpur-hospital.jpg',
                'url' => 'https://www.facebook.com',
            ],
        ];

        DB::table('site_settings')->updateOrInsert(
            ['key' => 'partners_list'],
            [
                'value' => json_encode($partnersList, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'group' => 'home',
                'updated_at' => $now,
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op for content updates
    }
};
