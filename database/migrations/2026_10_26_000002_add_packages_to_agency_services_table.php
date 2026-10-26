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
                if (!Schema::hasColumn('agency_services', 'packages')) {
                    $table->json('packages')->nullable()->after('features');
                }
                if (!Schema::hasColumn('agency_services', 'about_gig')) {
                    $table->longText('about_gig')->nullable()->after('tagline');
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
                if (Schema::hasColumn('agency_services', 'packages')) {
                    $table->dropColumn('packages');
                }
                if (Schema::hasColumn('agency_services', 'about_gig')) {
                    $table->dropColumn('about_gig');
                }
            });
        }
    }
};
