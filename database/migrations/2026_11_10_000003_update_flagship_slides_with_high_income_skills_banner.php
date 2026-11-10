<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations to update both:
     * 1) Homepage Flagship Section slideshow (Digital Marketing + High-Income Skills & Global Marketplace banner)
     * 2) Training Page Spotlight Section slideshow (Graphic Design & Brand Identity + UI/UX Design banner)
     */
    public function up(): void
    {
        if (!Schema::hasTable('site_settings')) {
            return;
        }

        $now = Carbon::now();

        $homeSlides = [
            '/images/digital-marketing-growth-training.jpg',
            '/images/flagship-high-income-skills-banner.jpg',
        ];

        $homeSettings = [
            'flagship_image_url' => '/images/digital-marketing-growth-training.jpg',
            'flagship_slides' => json_encode($homeSlides),
            'flagship_slideshow_interval' => '4000',
            'flagship_image_badge' => '',
            'flagship_image_title' => '',
            'flagship_image_desc' => '',
        ];

        foreach ($homeSettings as $key => $val) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => $val,
                    'group' => 'home',
                    'updated_at' => $now,
                ]
            );
        }

        $trainingSlides = [
            '/images/graphic-design-brand-identity-training.jpg',
            '/images/training-uiux-design-banner.jpg',
        ];

        $trainingSettings = [
            'training_spotlight_image' => '/images/graphic-design-brand-identity-training.jpg',
            'training_spotlight_slides' => json_encode($trainingSlides),
            'training_spotlight_slideshow_interval' => '4000',
        ];

        foreach ($trainingSettings as $key => $val) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => $val,
                    'group' => 'training_page',
                    'updated_at' => $now,
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op to preserve operational settings
    }
};
