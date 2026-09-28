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
        // 1. Add course commission fields to courses table
        Schema::table('courses', function (Blueprint $table) {
            if (!Schema::hasColumn('courses', 'affiliate_commission_type')) {
                $table->string('affiliate_commission_type', 20)->default('percentage')->after('discount_price')->comment('percentage or fixed');
            }
            if (!Schema::hasColumn('courses', 'affiliate_commission_rate')) {
                $table->decimal('affiliate_commission_rate', 8, 2)->nullable()->after('affiliate_commission_type')->comment('Custom rate override; if null falls back to global default');
            }
        });

        // 2. Create affiliate_link_clicks table for live tracking & telemetry
        if (!Schema::hasTable('affiliate_link_clicks')) {
            Schema::create('affiliate_link_clicks', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('affiliate_id')->comment('Referring affiliate student');
                $table->string('affiliate_code', 50)->index();
                $table->string('target_url', 500)->default('/');
                $table->string('ip_address', 45)->nullable();
                $table->string('device_type', 50)->default('Desktop');
                $table->text('user_agent')->nullable();
                $table->timestamp('clicked_at')->useCurrent();
                $table->timestamp('expires_at')->nullable()->comment('Cookie expiry date, e.g. 30 days');
                $table->boolean('is_converted')->default(false);
                $table->timestamp('converted_at')->nullable();
                $table->unsignedBigInteger('converted_user_id')->nullable();
                $table->unsignedBigInteger('converted_enrollment_id')->nullable();
                $table->decimal('commission_amount', 12, 2)->default(0.00);
                $table->timestamps();

                $table->foreign('affiliate_id')->references('id')->on('users')->onDelete('cascade');
                $table->index(['affiliate_id', 'is_converted']);
                $table->index('expires_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affiliate_link_clicks');

        Schema::table('courses', function (Blueprint $table) {
            if (Schema::hasColumn('courses', 'affiliate_commission_rate')) {
                $table->dropColumn('affiliate_commission_rate');
            }
            if (Schema::hasColumn('courses', 'affiliate_commission_type')) {
                $table->dropColumn('affiliate_commission_type');
            }
        });
    }
};
