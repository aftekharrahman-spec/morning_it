<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('seminars')) {
            Schema::create('seminars', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('category')->default('ফ্রিল্যান্সিং ক্যারিয়ার');
                $table->string('speaker_name')->default('জাকির হোসাইন ও মেন্টর প্যানেল');
                $table->string('platform')->default('Google Meet + ক্যাম্পাস ল্যাব');
                $table->string('meet_link', 500)->default('https://meet.google.com/mit-free-seminar');
                $table->dateTime('start_at');
                $table->dateTime('end_at')->nullable();
                $table->text('topic_outline')->nullable();
                $table->string('thumbnail')->nullable();
                $table->string('recording_url', 500)->nullable();
                $table->boolean('is_live')->default(false);
                $table->unsignedInteger('registered_count')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('seminars');
    }
};
