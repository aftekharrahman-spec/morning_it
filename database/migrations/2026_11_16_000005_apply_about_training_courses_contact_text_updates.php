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

        // 1. About page: align Graduate stat card cleanly to 2,400+
        $aboutStat3 = DB::table('site_settings')->where('key', 'about_stat_3_number')->first();
        if (!$aboutStat3 || in_array(trim((string) $aboutStat3->value), ['', '1,850+', '1850+', '1,875+', '1875+', '2400+'], true)) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => 'about_stat_3_number'],
                ['value' => '2,400+', 'group' => 'about', 'updated_at' => $now]
            );
        }

        // 2. Contact page: remove Chapainawabganj from hero city & map title while preserving address
        $contactCity = DB::table('site_settings')->where('key', 'contact_hero_city')->first();
        if (!$contactCity || in_array(strtolower(trim((string) $contactCity->value)), ['chapainawabganj', 'চাঁপাইনবাবগঞ্জ'], true)) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => 'contact_hero_city'],
                ['value' => '', 'group' => 'contact', 'updated_at' => $now]
            );
        }

        $contactMapTitle = DB::table('site_settings')->where('key', 'contact_map_title')->first();
        if ($contactMapTitle && preg_match('/chapainawabganj|চাঁপাইনবাবগঞ্জ/i', (string) $contactMapTitle->value)) {
            $cleanedTitle = trim((string) preg_replace('/,?\s*(Chapainawabganj(\s+Sadar)?|চাঁপাইনবাবগঞ্জ(\s+সদর)?)/iu', '', (string) $contactMapTitle->value));
            DB::table('site_settings')
                ->where('key', 'contact_map_title')
                ->update([
                    'value' => $cleanedTitle !== '' ? $cleanedTitle : 'Morning-IT Campus (ক্যাম্পাস ল্যাব ও স্টুডেন্ট সাপোর্ট সেন্টার)',
                    'updated_at' => $now,
                ]);
        }
    }

    public function down(): void
    {
        // Preserve updated CMS texts safely
    }
};
