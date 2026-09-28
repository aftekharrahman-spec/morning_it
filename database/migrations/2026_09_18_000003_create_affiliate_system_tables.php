<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add affiliate columns to users table if not exists
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'affiliate_code')) {
                $table->string('affiliate_code', 50)->nullable()->unique()->after('remember_token');
            }
            if (!Schema::hasColumn('users', 'referred_by')) {
                $table->unsignedBigInteger('referred_by')->nullable()->after('affiliate_code');
            }
        });

        // Generate unique affiliate codes for existing users
        $existingUsers = DB::table('users')->whereNull('affiliate_code')->get(['id', 'name']);
        foreach ($existingUsers as $u) {
            $prefix = 'MIT' . str_pad((string)$u->id, 4, '0', STR_PAD_LEFT);
            $code = $prefix . strtoupper(Str::random(3));
            DB::table('users')->where('id', $u->id)->update(['affiliate_code' => $code]);
        }

        // 2. Create affiliate_leads table (Students bringing external client projects / agency deals)
        if (!Schema::hasTable('affiliate_leads')) {
            Schema::create('affiliate_leads', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->comment('Affiliate student who referred this deal');
                $table->string('client_name');
                $table->string('client_phone');
                $table->string('client_email')->nullable();
                $table->string('service_type')->default('গ্রাফিক ও ব্র্যান্ড ডিজাইন');
                $table->string('project_title');
                $table->text('project_description')->nullable();
                $table->decimal('estimated_budget', 12, 2)->default(0.00);
                $table->decimal('deal_amount', 12, 2)->nullable()->comment('Agreed final deal amount closed with client');
                $table->decimal('commission_rate', 5, 2)->default(10.00)->comment('Commission percentage or rate');
                $table->decimal('commission_amount', 12, 2)->default(0.00)->comment('Final commission credited to student');
                $table->enum('status', ['pending', 'in_progress', 'completed_paid', 'rejected'])->default('pending');
                $table->text('admin_notes')->nullable();
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }

        // 3. Create affiliate_commissions table (Audit log of all earned commissions)
        if (!Schema::hasTable('affiliate_commissions')) {
            Schema::create('affiliate_commissions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('affiliate_id')->comment('Student earning commission');
                $table->string('source_type')->default('client_project')->comment('client_project, course_admission, custom_bonus');
                $table->unsignedBigInteger('source_id')->nullable()->comment('ID in affiliate_leads or enrollments');
                $table->unsignedBigInteger('referred_user_id')->nullable()->comment('Referred student user ID if course enrollment');
                $table->decimal('sale_amount', 12, 2)->default(0.00);
                $table->decimal('commission_rate', 5, 2)->default(10.00);
                $table->decimal('commission_amount', 12, 2)->default(0.00);
                $table->string('status')->default('pending')->comment('pending, approved, rejected');
                $table->string('payout_status')->default('pending')->comment('pending, credited_to_wallet');
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->foreign('affiliate_id')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affiliate_commissions');
        Schema::dropIfExists('affiliate_leads');

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'referred_by')) {
                $table->dropColumn('referred_by');
            }
            if (Schema::hasColumn('users', 'affiliate_code')) {
                $table->dropColumn('affiliate_code');
            }
        });
    }
};
