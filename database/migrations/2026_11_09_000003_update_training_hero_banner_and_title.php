<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations to update the training hero title (remove dash) and update hero banner image.
     */
    public function up(): void
    {
        $now = Carbon::now();

        $settings = [
            'training_hero_title' => 'শুধু কোর্স নয়, প্র্যাকটিক্যাল ল্যাব, লাইভ প্রজেক্ট ও রিয়েল ক্যারিয়ার ট্রেইনিং',
            'training_hero_banner' => '/images/morning-it-training-lab-banner.jpg',
        ];

        foreach ($settings as $key => $val) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => $val,
                    'group' => 'training',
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
