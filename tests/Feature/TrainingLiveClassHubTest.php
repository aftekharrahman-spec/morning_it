<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainingLiveClassHubTest extends TestCase
{
    use RefreshDatabase;

    private function createMentorAndCourse(): Course
    {
        $mentor = User::create([
            'name' => 'Suit Ahmed',
            'email' => 'mentor_live@example.test',
            'phone' => '01700000088',
            'role' => 'admin',
            'password' => 'password',
            'is_active' => true,
            'is_approved' => true,
        ]);

        return Course::create([
            'title' => 'Graphics Design With Personal Branding & Brand Marketing',
            'slug' => 'all-in-one-freelancing-course',
            'category' => 'All In One Freelancing Mastercourse',
            'instructor_id' => $mentor->id,
            'thumbnail' => '/images/graphic-design-brand-identity-training.jpg',
            'short_description' => 'Graphic Design and Personal Branding complete course.',
            'full_curriculum' => '[]',
            'duration_weeks' => 52,
            'price' => 21000.00,
            'status' => 'approved',
            'is_featured' => true,
        ]);
    }

    public function test_training_page_renders_live_class_hub_with_ongoing_status_and_google_meet_link(): void
    {
        $this->createMentorAndCourse();

        SiteSetting::set('training_live_class_enabled', '1');
        SiteSetting::set('training_live_class_status', 'ongoing');
        SiteSetting::set('training_live_class_link', 'https://meet.google.com/abc-ongoing-room');
        SiteSetting::set('training_live_class_topic', 'মার্কেটপ্লেস ও ডিরেক্ট বায়ার হান্টিং লাইভ ক্লাস');
        SiteSetting::set('training_live_class_schedule', 'আজ রাত ৯:০০ টা');

        $response = $this->get(route('training'));

        $response->assertOk();
        $response->assertSee('🔴 ক্লাস অনগোয়িং চলছে (Class Ongoing)');
        $response->assertSee('https://meet.google.com/abc-ongoing-room');
        $response->assertSee('সরাসরি ক্লাসে যোগ দিন');
        $response->assertSee('মার্কেটপ্লেস ও ডিরেক্ট বায়ার হান্টিং লাইভ ক্লাস');
        $response->assertSee('Google Meet');
    }

    public function test_training_page_renders_live_class_hub_with_off_going_status(): void
    {
        $this->createMentorAndCourse();

        SiteSetting::set('training_live_class_enabled', '1');
        SiteSetting::set('training_live_class_status', 'off_going');
        SiteSetting::set('training_live_class_link', 'https://meet.google.com/abc-offgoing-room');
        SiteSetting::set('training_live_class_schedule', 'আগামীকাল রাত ৯:০০ টা');

        $response = $this->get(route('training'));

        $response->assertOk();
        $response->assertSee('⏳ ক্লাস অফগোয়িং (Class Off-going / Upcoming)');
        $response->assertSee('আগামীকাল রাত ৯:০০ টা');
        $response->assertSee('মিট রুম প্রিভিউ ও বুকমার্ক');
        $response->assertDontSee('ক্লাস সরাসরি সম্প্রচার হচ্ছে!');
    }

    public function test_training_page_renders_live_class_hub_with_ended_status(): void
    {
        $this->createMentorAndCourse();

        SiteSetting::set('training_live_class_enabled', '1');
        SiteSetting::set('training_live_class_status', 'ended');

        $response = $this->get(route('training'));

        $response->assertOk();
        $response->assertSee('আজকের সেশন সমাপ্ত (Class Ended)');
    }

    public function test_admin_can_update_live_class_link_and_status(): void
    {
        $admin = User::create([
            'name' => 'Admin Live Manager',
            'email' => 'admin_live@example.test',
            'phone' => '01700000087',
            'role' => 'admin',
            'password' => 'password',
            'is_active' => true,
            'is_approved' => true,
        ]);

        $newMeetLink = 'https://meet.google.com/new-batch-live-room';

        $response = $this->actingAs($admin)->post(route('admin.training-page.update'), [
            'training_live_class_enabled' => '1',
            'training_live_class_status' => 'ongoing',
            'training_live_class_link' => $newMeetLink,
            'training_live_class_topic' => 'নতুন লাইভ ক্লাস: ভিডিও এডিটিং মাস্টারক্লাস',
            'training_live_class_schedule' => 'আজ রাত ১০:০০ টা',
        ]);

        $response->assertRedirect(route('admin.training-page.index'));
        $this->assertEquals($newMeetLink, SiteSetting::get('training_live_class_link'));
        $this->assertEquals('ongoing', SiteSetting::get('training_live_class_status'));

        // Visit public page and assert updated link and topic are live
        $pageResponse = $this->get(route('training'));
        $pageResponse->assertOk();
        $pageResponse->assertSee($newMeetLink);
        $pageResponse->assertSee('নতুন লাইভ ক্লাস: ভিডিও এডিটিং মাস্টারক্লাস');
        $pageResponse->assertSee('🔴 ক্লাস অনগোয়িং চলছে (Class Ongoing)');
    }

    public function test_admin_can_toggle_live_class_to_off_going(): void
    {
        $admin = User::create([
            'name' => 'Admin Live Manager 2',
            'email' => 'admin_live2@example.test',
            'phone' => '01700000086',
            'role' => 'admin',
            'password' => 'password',
            'is_active' => true,
            'is_approved' => true,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.training-page.update'), [
            'training_live_class_status' => 'off_going',
            'training_live_class_link' => 'https://meet.google.com/scheduled-room',
        ]);

        $response->assertRedirect(route('admin.training-page.index'));
        $this->assertEquals('off_going', SiteSetting::get('training_live_class_status'));

        $pageResponse = $this->get(route('training'));
        $pageResponse->assertOk();
        $pageResponse->assertSee('⏳ ক্লাস অফগোয়িং (Class Off-going / Upcoming)');
    }

    public function test_migration_persists_live_class_hub_defaults(): void
    {
        $this->assertEquals('ongoing', SiteSetting::get('training_live_class_status'));
        $this->assertEquals('https://meet.google.com/morning-it-live', SiteSetting::get('training_live_class_link'));
        $this->assertEquals('Google Meet', SiteSetting::get('training_live_class_platform'));
    }
}
