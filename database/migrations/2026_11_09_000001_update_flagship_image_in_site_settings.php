<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations to update the flagship section image and slides to the Digital Marketing & Growth Training banner.
     */
    public function up(): void
    {
        $now = Carbon::now();

        $settings = [
            'flagship_image_url' => '/images/digital-marketing-growth-training.jpg',
            'flagship_slides' => json_encode(['/images/digital-marketing-growth-training.jpg']),
            'flagship_image_badge' => '',
            'flagship_image_title' => '',
            'flagship_image_desc' => '',
        ];

        foreach ($settings as $key => $val) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => $val,
                    'group' => 'home',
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
