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
        Schema::create('micro_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category', 50)->default('facebook');
            $table->decimal('reward_amount', 8, 2);
            $table->integer('total_slots');
            $table->integer('completed_slots')->default(0);
            $table->longText('instructions');
            $table->string('target_url', 500);
            $table->integer('timer_seconds')->default(0);
            $table->string('badge')->nullable(); // e.g. "Instant Pay", "High Reward"
            $table->enum('status', ['active', 'paused', 'completed'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('micro_jobs');
    }
};
