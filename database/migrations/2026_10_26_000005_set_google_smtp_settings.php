<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run migration to set active high-speed Google SMTP credentials in site_settings.
     */
    public function up(): void
    {
        $settings = [
            'mail_mailer' => 'smtp',
            'mail_host' => 'smtp.gmail.com',
            'mail_port' => '587',
            'mail_username' => 'rouhithmini1@gmail.com',
            'mail_password' => 'ucwttfofmlvjauxk',
            'mail_encryption' => 'tls',
            'mail_from_address' => 'rouhithmini1@gmail.com',
            'mail_from_name' => 'Morning-IT',
            'smtp_host' => 'smtp.gmail.com',
            'smtp_port' => '587',
            'smtp_username' => 'rouhithmini1@gmail.com',
            'smtp_password' => 'ucwttfofmlvjauxk',
            'smtp_encryption' => 'tls',
            'mail_provider' => 'smtp',
        ];

        foreach ($settings as $key => $val) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => $val,
                    'group' => 'mail',
                    'updated_at' => Carbon::now(),
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op to preserve operational settings
    }
};
