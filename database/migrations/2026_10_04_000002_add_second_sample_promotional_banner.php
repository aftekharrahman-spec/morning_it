<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Insert second active promotional banner to activate multi-slide auto-carousel
        if (DB::table('promotional_banners')->where('image_url', 'like', '%morning-it-webdev-banner%')->doesntExist()) {
            DB::table('promotional_banners')->insert([
                'title' => 'Full Stack Web Development & Freelancing Batch',
                'subtitle' => 'Special 50% Scholarship — Limited Seats Available',
                'badge_text' => 'SPECIAL 50% OFF',
                'image_url' => '/uploads/banners/morning-it-webdev-banner.webp',
                'link_url' => '/courses',
                'button_text' => 'Register Now',
                'target' => '_self',
                'is_active' => true,
                'sort_order' => 2,
                'clicks_count' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('promotional_banners')->where('image_url', 'like', '%morning-it-webdev-banner%')->delete();
    }
};
