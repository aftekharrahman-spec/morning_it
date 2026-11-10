<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('agency_services')) {
            DB::table('agency_services')
                ->where('slug', 'product-package-design')
                ->orWhere('slug', 'like', '%packag%')
                ->orWhere('english_title', 'like', '%packag%')
                ->orWhere('title', 'like', '%প্যাকেজ%')
                ->orWhere('gig_title', 'like', '%package design%')
                ->orWhere('image_url', '/images/gigs/gig-packaging-design.jpg')
                ->update([
                    'image_url' => '/images/gigs/gig-product-packaging-design.jpg',
                    'gallery_images' => json_encode(['/images/gigs/gig-product-packaging-design.jpg']),
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No destructive rollback needed for asset path upgrade
    }
};

