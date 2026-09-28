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
                if (!Schema::hasColumn('agency_services', 'rating')) {
                    $table->decimal('rating', 2, 1)->default(5.0)->after('starting_price');
                }
                if (!Schema::hasColumn('agency_services', 'reviews_count')) {
                    $table->string('reviews_count')->default('২৮+ ক্লায়েন্ট রিভিউ')->after('rating');
                }
            });
        }

        if (Schema::hasTable('courses')) {
            Schema::table('courses', function (Blueprint $table) {
                if (!Schema::hasColumn('courses', 'rating')) {
                    $table->decimal('rating', 2, 1)->default(4.9)->after('badge');
                }
                if (!Schema::hasColumn('courses', 'reviews_count')) {
                    $table->string('reviews_count')->default('২৫+ রিভিউ')->after('rating');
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
                $table->dropColumn(['rating', 'reviews_count']);
            });
        }

        if (Schema::hasTable('courses')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->dropColumn(['rating', 'reviews_count']);
            });
        }
    }
};
