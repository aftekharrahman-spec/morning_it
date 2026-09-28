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
        Schema::create('live_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->nullable()->constrained('courses')->onDelete('set null');
            $table->string('title');
            $table->string('category')->default('General');
            $table->text('topic_outline');
            $table->string('instructor_name');
            $table->string('instructor_avatar')->nullable();
            $table->string('meet_link', 500);
            $table->string('platform')->default('Google Meet'); // Google Meet, Zoom
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->boolean('is_live')->default(false);
            $table->string('recording_url', 500)->nullable();
            $table->json('resource_links')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('live_classes');
    }
};
