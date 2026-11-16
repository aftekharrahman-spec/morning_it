<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('seminars')) {
            return;
        }

        Schema::table('seminars', function (Blueprint $table) {
            if (!Schema::hasColumn('seminars', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('is_live');
            }
            if (!Schema::hasColumn('seminars', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('is_active');
            }
            if (!Schema::hasColumn('seminars', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('is_featured');
            }
            if (!Schema::hasColumn('seminars', 'banner_badge')) {
                $table->string('banner_badge', 100)->nullable()->after('thumbnail');
            }
            if (!Schema::hasColumn('seminars', 'speaker_title')) {
                $table->string('speaker_title', 191)->nullable()->after('speaker_name');
            }
            if (!Schema::hasColumn('seminars', 'venue')) {
                $table->string('venue', 255)->nullable()->after('platform');
            }
            if (!Schema::hasColumn('seminars', 'max_seats')) {
                $table->unsignedInteger('max_seats')->nullable()->after('registered_count');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('seminars')) {
            return;
        }

        Schema::table('seminars', function (Blueprint $table) {
            $cols = array_filter([
                'is_active',
                'is_featured',
                'sort_order',
                'banner_badge',
                'speaker_title',
                'venue',
                'max_seats',
            ], fn ($c) => Schema::hasColumn('seminars', $c));

            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
