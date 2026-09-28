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
            if (!Schema::hasColumn('micro_jobs', 'estimated_minutes')) {
                $table->integer('estimated_minutes')->default(2)->after('timer_seconds');
            }
            if (!Schema::hasColumn('micro_jobs', 'warning_rules')) {
                $table->text('warning_rules')->nullable()->after('instructions');
            }
            if (!Schema::hasColumn('micro_jobs', 'step_instructions')) {
                $table->json('step_instructions')->nullable()->after('instructions');
            }
        });

        Schema::table('job_submissions', function (Blueprint $table) {
            if (!Schema::hasColumn('job_submissions', 'submitted_ip')) {
                $table->string('submitted_ip', 45)->nullable()->after('screenshot_path');
            }
            if (!Schema::hasColumn('job_submissions', 'proof_data')) {
                $table->json('proof_data')->nullable()->after('proof_link');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('micro_jobs', function (Blueprint $table) {
            $table->dropColumn(['estimated_minutes', 'warning_rules', 'step_instructions']);
        });

        Schema::table('job_submissions', function (Blueprint $table) {
            $table->dropColumn(['submitted_ip', 'proof_data']);
        });
    }
};
