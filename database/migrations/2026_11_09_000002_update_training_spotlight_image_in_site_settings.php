<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations to update the training spotlight image to the Graphic Design & Brand Identity Training banner.
     */
    public function up(): void
    {
        $now = Carbon::now();

        DB::table('site_settings')->updateOrInsert(
            ['key' => 'training_spotlight_image'],
            [
                'value' => '/images/graphic-design-brand-identity-training.jpg',
                'group' => 'training',
                'updated_at' => $now,
            ]
        );

        // Also ensure flagship course in courses table reflects the new branding thumbnail
        DB::table('courses')
            ->where('slug', 'all-in-one-freelancing-course')
            ->orWhere('id', 1)
            ->update([
                'thumbnail' => '/images/graphic-design-brand-identity-training.jpg',
                'updated_at' => $now,
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op to preserve operational settings
    }
};
