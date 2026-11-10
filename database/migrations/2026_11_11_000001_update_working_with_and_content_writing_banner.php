<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update "Working With" partners list in site_settings
        if (Schema::hasTable('site_settings')) {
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
                    'name' => 'রহনপুর জেনারেল হাসপাতাল',
                    'badge' => 'Client',
                    'badge_color' => 'blue',
                    'preset' => 'custom',
                    'logo_url' => '/images/partners/partner-rohanpur-hospital.jpg',
                    'url' => 'https://www.facebook.com',
                ],
                [
                    'name' => 'fiverr.',
                    'badge' => '',
                    'badge_color' => 'emerald',
                    'preset' => 'fiverr',
                    'logo_url' => '',
                    'url' => 'https://www.fiverr.com',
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
                    'name' => 'Guru',
                    'badge' => '',
                    'badge_color' => 'blue',
                    'preset' => 'custom',
                    'logo_url' => '/images/partners/partner-guru.jpg',
                    'url' => 'https://www.guru.com',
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
                    'preset' => 'meta',
                    'logo_url' => '',
                    'url' => 'https://www.meta.com',
                ],
            ];

            DB::table('site_settings')->updateOrInsert(
                ['key' => 'partners_list'],
                [
                    'value' => json_encode($partnersList, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'group' => 'home',
                    'updated_at' => now(),
                ]
            );
        }

        // 2. Update English Content Writing Agency Service banner in agency_services
        if (Schema::hasTable('agency_services')) {
            DB::table('agency_services')
                ->where('slug', 'client-english-business-content')
                ->orWhere('category', 'content')
                ->orWhere('english_title', 'like', '%content%')
                ->orWhere('title', 'like', '%কনটেন্ট%')
                ->orWhere('title', 'like', '%কন্টেন্ট%')
                ->orWhere('gig_title', 'like', '%content writing%')
                ->orWhere('image_url', 'like', '%gig-content-writing%')
                ->update([
                    'image_url' => '/images/gigs/gig-content-writing.jpg',
                    'gallery_images' => json_encode([
                        '/images/gigs/gig-content-writing.jpg',
                        '/images/agency-team.jpg',
                        '/images/hero-real-students.jpg',
                    ]),
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op for content updates
    }
};

