<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeBlogCarouselTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_blog_carousel_displays_all_published_posts_and_excludes_drafts(): void
    {
        foreach (range(1, 5) as $number) {
            BlogPost::create([
                'title' => "Published article {$number}",
                'slug' => "published-article-{$number}",
                'category' => 'Tutorial',
                'author' => 'Morning-IT',
                'read_time' => '৫ মিনিট পাঠ',
                'excerpt' => "Article excerpt {$number}",
                'content' => "Article content {$number}",
                'is_published' => true,
            ]);
        }

        BlogPost::create([
            'title' => 'Draft article not shown',
            'slug' => 'draft-article-not-shown',
            'is_published' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('aria-label="Latest blog articles"', false)
            ->assertSee('aria-label="Scroll to more articles"', false)
            ->assertSee('scrollBy({ left: direction * track.clientWidth * 0.85', false)
            ->assertSeeInOrder([
                'Published article 5',
                'Published article 4',
                'Published article 3',
                'Published article 2',
                'Published article 1',
            ])
            ->assertDontSee('Draft article not shown');
    }
}
