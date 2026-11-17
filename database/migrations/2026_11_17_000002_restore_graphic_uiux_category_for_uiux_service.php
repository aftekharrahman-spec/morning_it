<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('agency_services')) {
            return;
        }

        DB::table('agency_services')
            ->where(function ($q) {
                $q->where('slug', 'like', '%uiux%')
                  ->orWhere('slug', 'like', '%ui-ux%')
                  ->orWhere('title', 'like', '%গ্রাফিক%')
                  ->orWhere('title', 'like', '%UI/UX%');
            })
            ->where('category', '!=', 'uiux')
            ->update([
                'category' => 'uiux',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // Non-destructive category restoration
    }
};
