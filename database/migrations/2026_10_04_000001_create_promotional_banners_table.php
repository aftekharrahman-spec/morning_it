<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('promotional_banners')) {
            Schema::create('promotional_banners', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->string('subtitle')->nullable();
                $table->string('badge_text')->nullable();
                $table->text('image_url');
                $table->text('mobile_image_url')->nullable();
                $table->string('link_url')->nullable();
                $table->string('button_text')->nullable();
                $table->string('target', 20)->default('_self');
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->dateTime('start_date')->nullable();
                $table->dateTime('end_date')->nullable();
                $table->unsignedBigInteger('clicks_count')->default(0);
                $table->timestamps();
            });

            // Seed initial flagship Morning-IT Masterclass banner
            DB::table('promotional_banners')->insert([
                'title' => 'Master Freelancing & High-Income IT Skills — Admission Open 2026-27',
                'subtitle' => 'Special 50% Early Bird Scholarship on Practical Project Training',
                'badge_text' => 'ADMISSION OPEN',
                'image_url' => '/uploads/banners/morning-it-masterclass-banner.webp',
                'link_url' => '/courses',
                'button_text' => 'Enroll Now',
                'target' => '_self',
                'is_active' => true,
                'sort_order' => 1,
                'clicks_count' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotional_banners');
    }
};
