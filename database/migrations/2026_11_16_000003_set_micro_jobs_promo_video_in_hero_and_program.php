<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('site_settings')) {
            return;
        }

        $now = Carbon::now();
        $videoSettings = [
            'hero_media_type' => [
                'value' => 'video',
                'group' => 'home',
            ],
            'hero_media_video' => [
                'value' => '/videos/micro-jobs-promo-video.mp4',
                'group' => 'home',
            ],
            'scholarship_media_type' => [
                'value' => 'video',
                'group' => 'home',
            ],
            'scholarship_media_video' => [
                'value' => '/videos/micro-jobs-promo-video.mp4',
                'group' => 'home',
            ],
        ];

        foreach ($videoSettings as $key => $cfg) {
            $exists = DB::table('site_settings')->where('key', $key)->exists();
            if ($exists) {
                DB::table('site_settings')->where('key', $key)->update([
                    'value' => $cfg['value'],
                    'group' => $cfg['group'],
                    'updated_at' => $now,
                ]);
            } else {
                DB::table('site_settings')->insert([
                    'key' => $key,
                    'value' => $cfg['value'],
                    'group' => $cfg['group'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        // Preserve configured media settings safely on rollback
    }
};
