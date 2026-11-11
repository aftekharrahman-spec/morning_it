<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations to update the Training Page Spotlight Section slideshow
     * with the complete set of professional course banners.
     */
    public function up(): void
    {
        if (!Schema::hasTable('site_settings')) {
            return;
        }

        $now = Carbon::now();

        $trainingSlides = [
            '/images/graphic-design-brand-identity-training.jpg',
            '/images/training-graphic-design-admission-open.jpg',
            '/images/training-video-editing.jpg',
            '/images/training-digital-marketing-growth.jpg',
            '/images/training-web-design-development.jpg',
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
        if (!Schema::hasTable('site_settings')) {
            return;
        }

        $legacySlides = [
            '/images/graphic-design-brand-identity-training.jpg',
            '/images/training-uiux-design-banner.jpg',
        ];

        DB::table('site_settings')->where('key', 'training_spotlight_slides')->update([
            'value' => json_encode($legacySlides),
            'updated_at' => Carbon::now(),
        ]);
    }
};
