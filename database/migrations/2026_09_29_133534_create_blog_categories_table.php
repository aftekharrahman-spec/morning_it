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
        if (!Schema::hasTable('blog_categories')) {
            Schema::create('blog_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->string('slug')->unique();
                $table->boolean('is_default')->default(false);
                $table->timestamps();
            });

            // Seed default categories
            $defaults = [
                'লোগো ও ব্র্যান্ডিং',
                'ডিজিটাল মার্কেটিং',
                'ভিডিও এডিটিং',
                'UI/UX ও গ্রাফিক্স',
                'মার্কেটপ্লেস ও ক্যারিয়ার',
                'ভয়েস ওভার ও অডিও',
                'টিউটোরিয়াল ও টিপস',
                'গ্রাফিক ও UI ডিজাইন',
                'ফ্রিল্যান্সিং ক্যারিয়ার',
                'ভয়েস ওভার',
                'ওয়েব ডেভেলপমেন্ট',
                'সোশ্যাল মিডিয়া মার্কেটিং',
                'এসইও ও ব্যাকলিংক',
            ];

            $now = now();
            foreach ($defaults as $cat) {
                $slug = Str::slug($cat);
                if (empty($slug)) {
                    $slug = 'cat-' . md5($cat);
                }
                DB::table('blog_categories')->insertOrIgnore([
                    'name' => $cat,
                    'slug' => $slug,
                    'is_default' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_categories');
    }
};
