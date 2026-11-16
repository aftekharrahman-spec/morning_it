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

    public function test_home_partner_scrollers_render_bold_borderless_logos(): void
    {
        $response = $this->get(route('home'))->assertOk();

        // Verify partner marquee tracks exist
        $response->assertSee('partner-marquee-left', false)
            ->assertSee('partner-marquee-right', false);

        // Verify key bold brand logos and custom partner badges are present
        $response->assertSee('upwork', false)
            ->assertSee('fiverr', false)
            ->assertSee('freelancer', false)
            ->assertSee('YouTube', false)
            ->assertSee('Meta', false)
            ->assertSee('partner-99designs.jpg', false)
            ->assertSee('partner-guru.jpg', false)
            ->assertSee('partner-rohanpur-hospital.jpg', false)
            ->assertSee('partner-bismillah-nokshikaj.png', false)
            ->assertSee('partner-designcrowd.jpg', false)
            ->assertSee('partner-fiverr.jpg', false)
            ->assertSee('partner-freelancer.jpg', false)
            ->assertSee('partner-meta.jpg', false);

        // Verify bold colorful styling is used
        $response->assertSee('text-[#14A800]', false)
            ->assertSee('text-[#1DBF73]', false)
            ->assertSee('text-[#29B2FE]', false)
            ->assertSee('text-[#FF0000]', false);

        // Verify old white card box classes are NOT used on partner logo cards
        $response->assertDontSee('rounded-2xl bg-white shadow-xs', false);
    }

    public function test_three_core_blogs_and_individual_blog_switching_work_properly(): void
    {
        // All 3 core blogs + 6 course/reel-aligned tutorial guides should be published from migrations
        $this->assertEquals(9, BlogPost::where('is_published', true)->count());

        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSee('প্রিমিয়াম গ্রাফিক ডিজাইন সার্ভিস ও এক্সপার্ট ট্রেনিং')
            ->assertSee('প্রফেশনাল ডিজিটাল মার্কেটিং সার্ভিস ও এক্সপার্ট ট্রেনিং')
            ->assertSee('আধুনিক ওয়েব ডিজাইন ও ডেভেলপমেন্ট সার্ভিস এবং এক্সপার্ট ট্রেনিং')
            ->assertSee('blog-graphic-design.jpg')
            ->assertSee('blog-digital-marketing.jpg')
            ->assertSee('blog-web-development.jpg')
            ->assertDontSee('mastering-professional-logo-design-branding-guide');

        // Individual blog show page should have related blogs, category switcher, and See More links
        $this->get(route('blog.show', 'graphic-design-service-expert-training-elevate-branding'))
            ->assertOk()
            ->assertSee('প্রিমিয়াম গ্রাফিক ডিজাইন সার্ভিস ও এক্সপার্ট ট্রেনিং')
            ->assertSee('অন্যান্য ব্লগে সুইচ করুন:')
            ->assertSee('অন্যান্য ব্লগ আর্টিকেল')
            ->assertSee('আমাদের অন্যান্য ব্লগ ও ক্যারিয়ার গাইডলাইন')
            ->assertSee('সকল ব্লগ দেখুন (See More)')
            ->assertSee('ডিজিটাল মার্কেটিং')
            ->assertSee('ওয়েব ডিজাইন ও ডেভেলপমেন্ট')
            ->assertSee(route('blog.show', 'digital-marketing-service-expert-training-business-growth'), false)
            ->assertSee(route('blog.show', 'web-design-development-service-expert-training-modern-tech'), false);
    }

    public function test_flagship_section_renders_automatic_two_image_slideshow(): void
    {
        $response = $this->get(route('home'))->assertOk();

        $response->assertSee('aria-label="Flagship course visual slideshow"', false)
            ->assertSee('digital-marketing-growth-training.jpg', false)
            ->assertSee('flagship-high-income-skills-banner.jpg', false)
            ->assertSee('flagship-uiux-designer-workstation.jpg', false)
            ->assertSee('totalSlides: 3', false)
            ->assertSee('transform: translateX(-${activeSlide * 100}%)', false);
    }
}
