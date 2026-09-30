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
            if (!Schema::hasColumn('micro_jobs', 'job_type')) {
                $table->string('job_type', 50)->default('micro_action')->after('category');
            }
            if (!Schema::hasColumn('micro_jobs', 'deliverable_format')) {
                $table->string('deliverable_format', 255)->nullable()->after('proof_type');
            }
            if (!Schema::hasColumn('micro_jobs', 'max_file_size_mb')) {
                $table->integer('max_file_size_mb')->default(25)->after('deliverable_format');
            }
            if (!Schema::hasColumn('micro_jobs', 'reference_assets_url')) {
                $table->string('reference_assets_url', 500)->nullable()->after('target_url');
            }
        });

        Schema::table('job_submissions', function (Blueprint $table) {
            if (!Schema::hasColumn('job_submissions', 'deliverable_url')) {
                $table->string('deliverable_url', 500)->nullable()->after('proof_link');
            }
            if (!Schema::hasColumn('job_submissions', 'storage_disk')) {
                $table->string('storage_disk', 50)->default('public')->after('deliverable_url');
            }
            if (!Schema::hasColumn('job_submissions', 'file_type')) {
                $table->string('file_type', 50)->nullable()->after('storage_disk');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('micro_jobs', function (Blueprint $table) {
            $cols = ['job_type', 'deliverable_format', 'max_file_size_mb', 'reference_assets_url'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('micro_jobs', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('job_submissions', function (Blueprint $table) {
            $cols = ['deliverable_url', 'storage_disk', 'file_type'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('job_submissions', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
