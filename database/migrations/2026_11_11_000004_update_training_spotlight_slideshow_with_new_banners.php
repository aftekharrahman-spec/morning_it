<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations to configure:
     * 1) Training Hero Section slideshow (Tech Lab image + all promotional track banners)
     * 2) Training Spotlight Section slideshow (Graphic Design & Brand Identity + UI/UX Design banner only)
     */
    public function up(): void
    {
        if (!Schema::hasTable('site_settings')) {
            return;
        }

        $now = Carbon::now();

        // 1. Hero Slideshow: starts with Tech Lab photo + all professional track banners
        $heroSlides = [
            '/images/morning-it-training-lab-banner.jpg',
            '/images/training/training-graphic-design-admission-open.jpg',
            '/images/training/training-video-editing.jpg',
            '/images/training/training-digital-marketing-growth.jpg',
            '/images/training/training-web-design-development.jpg',
            '/images/training/training-graphic-design-brand-identity.jpg',
        ];

        $heroSettings = [
            'training_hero_banner' => '/images/morning-it-training-lab-banner.jpg',
            'training_hero_slides' => json_encode($heroSlides),
            'training_hero_slideshow_interval' => '4000',
        ];

        foreach ($heroSettings as $key => $val) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => $val,
                    'group' => 'training_page',
                    'updated_at' => $now,
                ]
            );
        }

        // 2. Spotlight Slideshow: strictly 2 slides (Graphic Design & Brand Identity + UI/UX Design banner)
        $spotlightSlides = [
            '/images/graphic-design-brand-identity-training.jpg',
            '/images/training-uiux-design-banner.jpg',
        ];

        $spotlightSettings = [
            'training_spotlight_image' => '/images/graphic-design-brand-identity-training.jpg',
            'training_spotlight_slides' => json_encode($spotlightSlides),
            'training_spotlight_slideshow_interval' => '4000',
        ];

        foreach ($spotlightSettings as $key => $val) {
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
        if (!Schema::hasTable('site_settings')) {
            return;
        }

        DB::table('site_settings')->where('key', 'training_hero_slides')->delete();
        DB::table('site_settings')->where('key', 'training_hero_slideshow_interval')->delete();
    }
};
