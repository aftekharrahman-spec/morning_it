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
        if (!Schema::hasTable('platform_reviews')) {
            Schema::create('platform_reviews', function (Blueprint $table) {
                $table->id();
                $table->string('platform'); // 'google', 'facebook', 'trustpilot'
                $table->string('reviewer_name');
                $table->string('reviewer_avatar')->nullable();
                $table->string('reviewer_title')->nullable(); // e.g. "Local Guide", "Verified Student", "Full-Stack Dev"
                $table->decimal('rating', 2, 1)->default(5.0); // 1.0 - 5.0
                $table->text('review_text');
                $table->string('review_date')->nullable(); // e.g. "2 days ago", "1 week ago"
                $table->string('review_url', 500)->nullable(); // Link to original review
                $table->boolean('is_active')->default(true); // Active / Deactivate tick mark
                $table->boolean('is_featured')->default(false);
                $table->integer('order')->default(0);
                $table->timestamps();

                $table->index(['platform', 'is_active']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('platform_reviews');
    }
};
