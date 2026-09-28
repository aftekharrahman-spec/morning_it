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
        Schema::create('agency_services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('english_title')->nullable();
            $table->string('slug')->unique();
            $table->string('badge_text')->nullable()->default('স্পেশালাইজড সার্ভিস');
            $table->string('badge_color')->default('pink'); // pink, purple, blue, rose, amber, emerald, indigo
            $table->string('icon_key')->default('design'); // logo, design, web, marketing, video, audio, content, custom
            $table->text('tagline')->nullable();
            $table->longText('description')->nullable();
            $table->json('features')->nullable(); // Bullet points array
            $table->string('starting_price')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agency_services');
    }
};
