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
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('student_designation')->nullable(); // e.g. "SEO Specialist at Fiverr", "Batch 12 Student"
            $table->string('course_name');
            $table->string('student_photo')->nullable();
            $table->text('review_text');
            $table->string('earnings_badge')->nullable(); // e.g. "Earned $520+", "৳ 12,000 via Micro-jobs"
            $table->string('video_url', 500)->nullable();
            $table->integer('rating')->default(5);
            $table->boolean('is_featured')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
