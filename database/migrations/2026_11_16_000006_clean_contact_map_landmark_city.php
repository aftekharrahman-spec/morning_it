<?php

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

        $landmark = DB::table('site_settings')->where('key', 'contact_map_landmark')->first();
        if ($landmark && trim((string) $landmark->value) === 'Morning-IT Campus, Chapainawabganj Sadar (ক্যাম্পাস ল্যাব ও স্টুডেন্ট সাপোর্ট সেন্টার)') {
            DB::table('site_settings')
                ->where('key', 'contact_map_landmark')
                ->update([
                    'value' => 'Morning-IT Campus (ক্যাম্পাস ল্যাব ও স্টুডেন্ট সাপোর্ট সেন্টার)',
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        // Keep updated contact map landmark text
    }
};
