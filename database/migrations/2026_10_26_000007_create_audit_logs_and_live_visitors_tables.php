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
        // 1. Audit Logs Table (Auth events, security monitoring, software actions)
        if (!Schema::hasTable('audit_logs')) {
            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('user_name')->nullable();
                $table->string('user_email')->nullable()->index();
                $table->string('user_role')->nullable()->index(); // admin, student, instructor, guest
                $table->string('event_type', 50)->index(); // auth.login, auth.failed, auth.logout, auth.password_reset, system.action
                $table->string('action', 100); // Login, Failed Login, Logout, Password Reset, etc.
                $table->text('description')->nullable();
                $table->string('ip_address', 45)->nullable()->index();
                $table->string('location', 100)->nullable();
                $table->string('device', 50)->nullable(); // Desktop, Mobile, Tablet
                $table->string('browser', 50)->nullable(); // Chrome, Safari, Firefox, Edge, etc.
                $table->string('platform', 50)->nullable(); // Windows, macOS, Android, iOS, Linux
                $table->text('user_agent')->nullable();
                $table->text('url')->nullable();
                $table->string('status', 20)->default('success')->index(); // success, failed, warning, info
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            });
        }

        // 2. Live Visitors Table (Real-time online visitor monitor & page traffic)
        if (!Schema::hasTable('live_visitors')) {
            Schema::create('live_visitors', function (Blueprint $table) {
                $table->id();
                $table->string('session_id', 100)->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('user_name')->nullable();
                $table->string('user_email')->nullable();
                $table->string('user_role')->nullable();
                $table->string('ip_address', 45)->index();
                $table->string('url', 500);
                $table->string('page_title', 255)->nullable();
                $table->string('referrer', 500)->nullable();
                $table->string('device', 50)->nullable();
                $table->string('browser', 50)->nullable();
                $table->string('platform', 50)->nullable();
                $table->string('location', 100)->nullable();
                $table->integer('hits_count')->default(1);
                $table->timestamp('first_seen_at')->nullable();
                $table->timestamp('last_activity_at')->nullable()->index();
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('live_visitors');
        Schema::dropIfExists('audit_logs');
    }
};
