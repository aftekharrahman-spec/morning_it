<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add the UI/UX Designer Workstation banner to the Homepage Flagship Slideshow.
     */
    public function up(): void
    {
        if (!Schema::hasTable('site_settings')) {
            return;
        }

        $now = Carbon::now();

        $homeSlides = [
            '/images/flagship-high-income-skills-banner.jpg',
            '/images/flagship-uiux-designer-workstation.jpg',
            '/images/digital-marketing-growth-training.jpg',
        ];

        DB::table('site_settings')->updateOrInsert(
            ['key' => 'flagship_slides'],
            [
                'value' => json_encode($homeSlides, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                'group' => 'home',
                'updated_at' => $now,
            ]
        );

        DB::table('site_settings')->updateOrInsert(
            ['key' => 'flagship_image_url'],
            [
                'value' => '/images/flagship-high-income-skills-banner.jpg',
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
