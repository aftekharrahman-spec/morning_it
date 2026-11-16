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

        $now = now();

        foreach (['home_stat_1_number', 'home_stat_3_number'] as $key) {
            $row = DB::table('site_settings')->where('key', $key)->first();
            $legacyValues = $key === 'home_stat_1_number'
                ? ['', '2400+']
                : ['', '1,850+', '1850+', '1,875+', '1875+', '2400+'];

            if (!$row || in_array(trim((string) $row->value), $legacyValues, true)) {
                DB::table('site_settings')->updateOrInsert(
                    ['key' => $key],
                    ['value' => '2,400+', 'group' => 'home', 'updated_at' => $now]
                );
            }
        }
    }

    public function down(): void
    {
        // Preserve updated homepage graduate statistics
    }
};
