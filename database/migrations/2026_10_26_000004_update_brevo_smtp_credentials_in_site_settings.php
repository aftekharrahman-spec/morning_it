<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations to sync active Brevo credentials into site_settings on production.
     */
    public function up(): void
    {
        $settings = [
            'mail_mailer' => 'smtp',
            'mail_host' => 'smtp-relay.brevo.com',
            'mail_port' => '587',
            'mail_username' => 'c01013001@smtp-brevo.com',
            'mail_password' => 'xsmtpsib-c17caa4673ea7f58d9da274ef7e450d7a6fe1f483965649a2e9902a462a02db5-ANyT5PwMyNC3MV0c',
            'mail_encryption' => 'tls',
            'mail_from_address' => 'aftekharrahman@gmail.com',
            'mail_from_name' => 'Morning-IT',
            'smtp_host' => 'smtp-relay.brevo.com',
            'smtp_port' => '587',
            'smtp_username' => 'c01013001@smtp-brevo.com',
            'smtp_password' => 'xsmtpsib-c17caa4673ea7f58d9da274ef7e450d7a6fe1f483965649a2e9902a462a02db5-ANyT5PwMyNC3MV0c',
            'smtp_encryption' => 'tls',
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
