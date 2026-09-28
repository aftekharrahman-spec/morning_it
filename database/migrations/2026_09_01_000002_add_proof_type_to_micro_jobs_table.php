<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('micro_jobs', function (Blueprint $table) {
            if (!Schema::hasColumn('micro_jobs', 'proof_type')) {
                $table->string('proof_type')->default('both')->after('proof_required');
            }
        });
    }

    public function down(): void
    {
        Schema::table('micro_jobs', function (Blueprint $table) {
            if (Schema::hasColumn('micro_jobs', 'proof_type')) {
                $table->dropColumn('proof_type');
            }
        });
    }
};
