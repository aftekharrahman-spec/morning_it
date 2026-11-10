<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Database\Seeders\BlogPostSeeder;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('blog_posts')) {
            // 1. Remove the 6 old placeholder articles so only the 3 main blog posts remain
            DB::table('blog_posts')
                ->whereIn('slug', [
                    'mastering-professional-logo-design-branding-guide',
                    'meta-google-ads-high-converting-funnel-strategy',
                    'commercial-video-editing-premiere-pro-reels-roadmap',
                    'ui-ux-figma-photoshop-creative-design-mastery',
                    'winning-client-proposals-english-communication-guide',
                    'voice-over-audio-production-freelancing-starter-guide',
                ])
                ->delete();

            // 2. Upsert the 3 core blog posts (Graphic Design, Digital Marketing, Web Design & Development)
            $articles = BlogPostSeeder::getCoreArticles();
            foreach ($articles as $article) {
                $existing = DB::table('blog_posts')->where('slug', $article['slug'])->first();
                if ($existing) {
                    DB::table('blog_posts')
                        ->where('slug', $article['slug'])
                        ->update([
                            'title' => $article['title'],
                            'category' => $article['category'],
                            'author' => $article['author'],
                            'read_time' => $article['read_time'],
                            'thumbnail' => $article['thumbnail'],
                            'excerpt' => $article['excerpt'],
                            'content' => $article['content'],
                            'is_published' => true,
                            'published_at' => $article['published_at'],
                            'updated_at' => $article['updated_at'],
                        ]);
                } else {
                    DB::table('blog_posts')->insert($article);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Non-destructive down migration
    }
};

