<?php

namespace Tests\Feature;

use App\Models\MicroJob;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MicroJobCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_instagram_app_install_and_blog_posting_jobs(): void
    {
        $admin = User::create([
            'name' => 'Micro-job Admin',
            'email' => 'micro-job-admin@example.test',
            'phone' => '01700000010',
            'role' => 'admin',
            'password' => 'password',
            'is_active' => true,
            'is_approved' => true,
        ]);

        $jobs = [
            ['category' => 'instagram', 'title' => 'Instagram engagement'],
            ['category' => 'app_install', 'title' => 'Install and verify app'],
            ['category' => 'content_writing', 'title' => 'Write a blog post'],
            ['category' => 'blog_posting', 'title' => 'Publish a blog post'],
        ];

        foreach ($jobs as $job) {
            $this->actingAs($admin)
                ->post(route('admin.micro-jobs.store'), [
                    'title' => $job['title'],
                    'category' => $job['category'],
                    'job_type' => 'micro_action',
                    'reward_amount' => 10,
                    'total_slots' => 5,
                    'instructions' => 'Complete the task and submit proof.',
                    'proof_required' => 'Screenshot showing completion.',
                ])
                ->assertRedirect();
        }

        foreach ($jobs as $job) {
            $this->assertDatabaseHas('micro_jobs', [
                'title' => $job['title'],
                'category' => $job['category'],
                'estimated_minutes' => 2,
                'status' => 'active',
            ]);
        }

        $this->assertSame(count($jobs), MicroJob::count());
    }

    public function test_updating_a_non_reading_job_keeps_estimated_minutes_non_null(): void
    {
        $admin = User::create([
            'name' => 'Micro-job Update Admin',
            'email' => 'micro-job-update-admin@example.test',
            'phone' => '01700000011',
            'role' => 'admin',
            'password' => 'password',
            'is_active' => true,
            'is_approved' => true,
        ]);

        $job = MicroJob::create([
            'title' => 'Existing task',
            'category' => 'instagram',
            'job_type' => 'micro_action',
            'reward_amount' => 10,
            'currency' => 'BDT',
            'total_slots' => 5,
            'completed_slots' => 0,
            'instructions' => 'Complete the task.',
            'target_url' => '',
            'timer_seconds' => 0,
            'estimated_minutes' => 2,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.micro-jobs.update', $job->id), [
                'title' => 'Updated task',
                'category' => 'app_install',
                'job_type' => 'micro_action',
                'reward_amount' => 10,
                'total_slots' => 5,
                'instructions' => 'Install the app and submit proof.',
                'target_url' => '',
                'status' => 'active',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('micro_jobs', [
            'id' => $job->id,
            'category' => 'app_install',
            'estimated_minutes' => 2,
        ]);
    }
}
