<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\BlogReadingSession;
use App\Models\JobSubmission;
use App\Models\MicroJob;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogReadingSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_generic_proof_submission_cannot_bypass_blog_reading_session(): void
    {
        $user = $this->student();
        $job = $this->blogReadingJob();

        $this->actingAs($user)
            ->post(route('micro-jobs.submit', $job->id), [
                'proof_text' => 'I read the blog.',
                'proof_link' => 'https://example.test/proof',
            ])
            ->assertRedirect(route('student.tasks'));

        $this->assertDatabaseCount('job_submissions', 0);
    }

    public function test_submission_is_rejected_until_server_time_and_progress_thresholds_are_met(): void
    {
        $user = $this->student();
        $job = $this->blogReadingJob();
        $sessionId = $this->createReadingSession($user, $job);

        $heartbeatResponse = $this->postJson(route('student.blog-reading.heartbeat', $sessionId), [
            'event' => 'heartbeat',
            'scroll_percent' => 100,
        ]);
        $heartbeatResponse->assertOk();
        $this->assertLessThan($job->timer_seconds, $heartbeatResponse->json('active_seconds'));

        $this->post(route('student.blog-reading.submit', $sessionId), [
            'answers' => ['This is a sufficiently detailed answer.', 'Another detailed answer here.', 'A third detailed answer here.'],
        ])->assertRedirect(route('student.blog-reading.show', $sessionId));

        $this->assertDatabaseCount('job_submissions', 0);
    }

    public function test_active_time_pauses_on_focus_loss_and_repeated_interruptions_invalidate_attempt(): void
    {
        $user = $this->student();
        $job = $this->blogReadingJob();
        $sessionId = $this->createReadingSession($user, $job);
        $heartbeatUrl = route('student.blog-reading.heartbeat', $sessionId);

        $this->travel(10)->seconds();
        $res = $this->postJson($heartbeatUrl, ['event' => 'heartbeat', 'scroll_percent' => 20])->assertOk();
        $this->assertContains($res->json('active_seconds'), [10, 11]);
        $activeSec = $res->json('active_seconds');

        $this->postJson($heartbeatUrl, ['event' => 'pause'])->assertOk()->assertJsonPath('status', 'paused');
        $this->travel(60)->seconds();
        $this->postJson($heartbeatUrl, ['event' => 'resume'])->assertOk()->assertJsonPath('active_seconds', $activeSec);

        $this->postJson($heartbeatUrl, ['event' => 'pause'])->assertOk();
        $this->postJson($heartbeatUrl, ['event' => 'resume'])->assertOk();
        $this->postJson($heartbeatUrl, ['event' => 'pause'])
            ->assertStatus(409)
            ->assertJsonPath('error', 'বারবার reading page থেকে সরে যাওয়ায় এই attempt বাতিল হয়েছে।');

        $this->assertDatabaseHas('blog_reading_sessions', [
            'id' => $sessionId,
            'status' => 'invalid',
            'invalid_reason' => 'too_many_focus_losses',
            'active_seconds' => 10,
        ]);
    }

    public function test_valid_reading_creates_pending_submission_for_admin_review(): void
    {
        $user = $this->student();
        $job = $this->blogReadingJob();
        $sessionId = $this->createReadingSession($user, $job);
        $heartbeatUrl = route('student.blog-reading.heartbeat', $sessionId);

        $this->postJson($heartbeatUrl, ['event' => 'heartbeat', 'scroll_percent' => 100])->assertOk();
        $this->travel(20)->seconds();
        $this->postJson($heartbeatUrl, ['event' => 'heartbeat'])->assertJsonPath('active_seconds', 20);
        $this->travel(10)->seconds();
        $this->postJson($heartbeatUrl, ['event' => 'heartbeat'])
            ->assertJsonPath('active_seconds', 30)
            ->assertJsonPath('scroll_percent', 100)
            ->assertJsonPath('status', 'active')
            ->assertJsonPath('can_submit', true);

        $this->post(route('student.blog-reading.submit', $sessionId), [
            'answers' => [
                'This answer explains the first key learning in detail.',
                'This answer explains a second key point from the text.',
                'This answer describes the practical example in detail.',
            ],
        ])->assertRedirect(route('student.tasks'));

        $this->assertDatabaseHas('job_submissions', [
            'job_id' => $job->id,
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('blog_reading_sessions', [
            'id' => $sessionId,
            'status' => 'completed',
            'active_seconds' => 30,
            'max_scroll_percent' => 100,
        ]);
        $submission = JobSubmission::where('job_id', $job->id)->where('user_id', $user->id)->firstOrFail();
        $this->assertSame('blog_reading', $submission->proof_data['type']);
    }

    public function test_unconfigured_legacy_blog_read_job_cannot_start_a_session(): void
    {
        $user = $this->student();
        $job = MicroJob::create([
            'title' => 'Legacy article task',
            'category' => 'blog_read',
            'job_type' => 'micro_action',
            'reward_amount' => 1,
            'currency' => 'BDT',
            'total_slots' => 5,
            'completed_slots' => 0,
            'instructions' => 'Read the blog.',
            'target_url' => 'https://example.test/blog',
            'timer_seconds' => 0,
            'status' => 'active',
        ]);

        $this->actingAs($user)
            ->post(route('student.blog-reading.start', $job->id))
            ->assertRedirect(route('student.tasks'));

        $this->assertDatabaseCount('blog_reading_sessions', 0);
    }

    public function test_reader_route_is_owner_scoped_and_renders_the_first_party_article(): void
    {
        $owner = $this->student();
        $job = $this->blogReadingJob();
        $sessionId = $this->createReadingSession($owner, $job);

        $this->actingAs($owner)
            ->get(route('student.blog-reading.show', $sessionId))
            ->assertOk()
            ->assertSee('Test reading article');

        $otherStudent = User::create([
            'name' => 'Other Student',
            'email' => 'other@example.test',
            'phone' => '01700000002',
            'role' => 'student',
            'password' => 'password',
            'is_active' => true,
            'is_approved' => true,
        ]);

        $this->actingAs($otherStudent)
            ->get(route('student.blog-reading.show', $sessionId))
            ->assertNotFound();
    }

    public function test_admin_can_configure_legacy_job_and_old_sessions_are_invalidated(): void
    {
        $student = $this->student();
        $job = $this->blogReadingJob();
        $sessionId = $this->createReadingSession($student, $job);
        $replacementArticle = BlogPost::create([
            'title' => 'Replacement article',
            'slug' => 'replacement-article',
            'category' => 'Testing',
            'author' => 'Morning-IT',
            'read_time' => '2 minutes',
            'content' => '<p>Replacement article content for reading.</p>',
            'is_published' => true,
        ]);
        $admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@example.test',
            'phone' => '01700000003',
            'role' => 'admin',
            'password' => 'password',
            'is_active' => true,
            'is_approved' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.micro-jobs.blog-reading.configure', $job->id), [
                'blog_post_id' => $replacementArticle->id,
                'timer_seconds' => 60,
                'reading_questions' => [
                    'What is the first key idea in this replacement article?',
                    'Which detail supports the main idea in this article?',
                    'How would you apply this article in practice?',
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('micro_jobs', [
            'id' => $job->id,
            'blog_post_id' => $replacementArticle->id,
            'timer_seconds' => 60,
            'estimated_minutes' => 1,
        ]);
        $this->assertDatabaseHas('blog_reading_sessions', [
            'id' => $sessionId,
            'status' => 'invalid',
            'invalid_reason' => 'task_configuration_changed',
        ]);
    }

    public function test_admin_can_create_a_configured_blog_read_task(): void
    {
        $article = BlogPost::create([
            'title' => 'Admin-created task article',
            'slug' => 'admin-created-task-article',
            'category' => 'Testing',
            'author' => 'Morning-IT',
            'read_time' => '2 minutes',
            'content' => '<p>Published article content for student reading.</p>',
            'is_published' => true,
        ]);
        $admin = User::create([
            'name' => 'Task Admin',
            'email' => 'task-admin@example.test',
            'phone' => '01700000004',
            'role' => 'admin',
            'password' => 'password',
            'is_active' => true,
            'is_approved' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.micro-jobs.store'), [
                'title' => 'Read the published article',
                'category' => 'blog_read',
                'job_type' => 'micro_action',
                'reward_amount' => 1,
                'total_slots' => 5,
                'instructions' => 'Read the article and answer the questions.',
                'proof_required' => 'Answer the comprehension questions.',
                'blog_post_id' => $article->id,
                'timer_seconds' => 300,
                'reading_questions' => [
                    'What is the main idea presented in this article?',
                    'Which detail from the article supports that main idea?',
                    'How could you apply the article in a practical situation?',
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('micro_jobs', [
            'title' => 'Read the published article',
            'category' => 'blog_read',
            'blog_post_id' => $article->id,
            'timer_seconds' => 300,
            'estimated_minutes' => 5,
            'target_url' => route('blog.show', $article->slug),
        ]);
    }

    public function test_admin_micro_job_page_renders_reading_configuration_for_legacy_task(): void
    {
        $this->blogReadingJob();
        $admin = User::create([
            'name' => 'View Admin',
            'email' => 'view-admin@example.test',
            'phone' => '01700000005',
            'role' => 'admin',
            'password' => 'password',
            'is_active' => true,
            'is_approved' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.micro-jobs.index'))
            ->assertOk()
            ->assertSee('Blog reading security configuration');
    }

    private function student(): User
    {
        return User::create([
            'name' => 'Test Student',
            'email' => 'student@example.test',
            'phone' => '01700000001',
            'role' => 'student',
            'password' => 'password',
            'is_active' => true,
            'is_approved' => true,
        ]);
    }

    private function blogReadingJob(): MicroJob
    {
        $article = BlogPost::create([
            'title' => 'Test reading article',
            'slug' => 'test-reading-article',
            'category' => 'Testing',
            'author' => 'Morning-IT',
            'read_time' => '1 minute',
            'excerpt' => 'A test article.',
            'content' => '<p>This article contains enough text to read and understand.</p>',
            'is_published' => true,
        ]);

        return MicroJob::create([
            'title' => 'Read the test article',
            'category' => 'blog_read',
            'blog_post_id' => $article->id,
            'reading_questions' => [
                'What is the first key idea in the article?',
                'Which example or detail supports the main idea?',
                'How could you apply the article in practice?',
            ],
            'job_type' => 'micro_action',
            'reward_amount' => 1,
            'currency' => 'BDT',
            'total_slots' => 5,
            'completed_slots' => 0,
            'instructions' => 'Read the article and answer the questions.',
            'proof_required' => 'Comprehension answers',
            'proof_type' => 'text',
            'target_url' => route('blog.show', $article->slug),
            'timer_seconds' => 30,
            'estimated_minutes' => 1,
            'status' => 'active',
        ]);
    }

    private function createReadingSession(User $user, MicroJob $job): string
    {
        $this->actingAs($user)
            ->post(route('student.blog-reading.start', $job->id))
            ->assertRedirect();

        return BlogReadingSession::where('job_id', $job->id)
            ->where('user_id', $user->id)
            ->value('id');
    }
}
