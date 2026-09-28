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
        Schema::table('micro_jobs', function (Blueprint $table) {
            if (!Schema::hasColumn('micro_jobs', 'proof_required')) {
                $table->string('proof_required', 255)->nullable()->after('instructions');
            }
            if (!Schema::hasColumn('micro_jobs', 'currency')) {
                $table->string('currency', 10)->default('USD')->after('reward_amount');
            }
        });

        Schema::table('job_submissions', function (Blueprint $table) {
            if (Schema::hasColumn('job_submissions', 'screenshot_path')) {
                $table->string('screenshot_path', 255)->nullable()->change();
            }
            if (!Schema::hasColumn('job_submissions', 'proof_link')) {
                $table->string('proof_link', 500)->nullable()->after('proof_text');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('micro_jobs', function (Blueprint $table) {
            $table->dropColumn(['proof_required', 'currency']);
        });

        Schema::table('job_submissions', function (Blueprint $table) {
            $table->dropColumn(['proof_link']);
        });
    }
};
