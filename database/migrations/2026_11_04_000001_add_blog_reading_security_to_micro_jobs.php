<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('micro_jobs', function (Blueprint $table) {
            $table->foreignId('blog_post_id')
                ->nullable()
                ->after('category')
                ->constrained('blog_posts')
                ->nullOnDelete();
            $table->json('reading_questions')->nullable()->after('step_instructions');
        });

        Schema::create('blog_reading_sessions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('job_id')->constrained('micro_jobs')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('blog_post_id')->nullable()->constrained('blog_posts')->nullOnDelete();
            $table->string('status', 20)->default('active');
            $table->timestamp('started_at');
            $table->timestamp('last_heartbeat_at')->nullable();
            $table->timestamp('paused_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->unsignedInteger('active_seconds')->default(0);
            $table->unsignedTinyInteger('max_scroll_percent')->default(0);
            $table->unsignedTinyInteger('focus_loss_count')->default(0);
            $table->string('content_checksum', 64);
            $table->string('invalid_reason', 100)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'job_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_reading_sessions');

        Schema::table('micro_jobs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('blog_post_id');
            $table->dropColumn('reading_questions');
        });
    }
};
