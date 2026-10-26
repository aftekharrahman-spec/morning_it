<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('agency_services')) {
            Schema::table('agency_services', function (Blueprint $table) {
                if (!Schema::hasColumn('agency_services', 'image_url')) {
                    $table->string('image_url')->nullable()->after('icon_key');
                }
                if (!Schema::hasColumn('agency_services', 'gallery_images')) {
                    $table->json('gallery_images')->nullable()->after('image_url');
                }
                if (!Schema::hasColumn('agency_services', 'gig_title')) {
                    $table->string('gig_title')->nullable()->after('english_title');
                }
                if (!Schema::hasColumn('agency_services', 'category')) {
                    $table->string('category')->default('design')->after('icon_key');
                }
                if (!Schema::hasColumn('agency_services', 'delivery_time')) {
                    $table->string('delivery_time')->default('২-৩ দিন')->after('starting_price');
                }
                if (!Schema::hasColumn('agency_services', 'revisions')) {
                    $table->string('revisions')->default('আনলিমিটেড রিভিশন')->after('delivery_time');
                }
                if (!Schema::hasColumn('agency_services', 'seller_level')) {
                    $table->string('seller_level')->default('Top Rated Agency')->after('badge_text');
                }
                if (!Schema::hasColumn('agency_services', 'orders_in_queue')) {
                    $table->integer('orders_in_queue')->default(3)->after('reviews_count');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('agency_services')) {
            Schema::table('agency_services', function (Blueprint $table) {
                $columns = ['image_url', 'gallery_images', 'gig_title', 'category', 'delivery_time', 'revisions', 'seller_level', 'orders_in_queue'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('agency_services', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
