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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'nid_number')) {
                $table->string('nid_number', 50)->nullable()->unique()->after('whatsapp');
            }
            if (!Schema::hasColumn('users', 'nid_pin')) {
                $table->string('nid_pin', 50)->nullable()->after('nid_number');
            }
            if (!Schema::hasColumn('users', 'nid_dob')) {
                $table->string('nid_dob', 50)->nullable()->after('nid_pin');
            }
            if (!Schema::hasColumn('users', 'nid_front_path')) {
                $table->string('nid_front_path', 255)->nullable()->after('nid_dob');
            }
            if (!Schema::hasColumn('users', 'nid_back_path')) {
                $table->string('nid_back_path', 255)->nullable()->after('nid_front_path');
            }
            if (!Schema::hasColumn('users', 'is_nid_verified')) {
                $table->boolean('is_nid_verified')->default(false)->after('nid_back_path');
            }
            if (!Schema::hasColumn('users', 'nid_verified_at')) {
                $table->timestamp('nid_verified_at')->nullable()->after('is_nid_verified');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columnsToDrop = [];
            foreach (['nid_number', 'nid_pin', 'nid_dob', 'nid_front_path', 'nid_back_path', 'is_nid_verified', 'nid_verified_at'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $columnsToDrop[] = $col;
                }
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
