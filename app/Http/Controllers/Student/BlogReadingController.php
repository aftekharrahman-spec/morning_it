<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\BlogReadingSession;
use App\Models\JobSubmission;
use App\Models\MicroJob;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BlogReadingController extends Controller
{
    private const MAX_HEARTBEAT_GAP_SECONDS = 25;
    private const MAX_PAUSE_SECONDS = 300;
    private const MAX_FOCUS_LOSSES = 3;
    private const SESSION_LIFETIME_SECONDS = 10800;

    public function start(Request $request, int $jobId): RedirectResponse
    {
        $user = $request->user();
        if (!$this->isEligibleStudent($user)) {
            return redirect()->route('student.tasks')
                ->with('error', 'শুধু অনুমোদিত শিক্ষার্থীরা ব্লগ রিডিং টাস্ক শুরু করতে পারবেন।');
        }

        $job = MicroJob::where('category', 'blog_read')->findOrFail($jobId);
        $article = $job->blogPost;

        if (
            $job->status !== 'active'
            || $job->remaining_slots <= 0
            || !$article
            || !$article->is_published
            || blank(trim(strip_tags((string) $article->content)))
            || $job->timer_seconds < 30
            || count($job->reading_questions ?? []) !== 3
        ) {
            return redirect()->route('student.tasks')
                ->with('error', 'এই ব্লগ রিডিং টাস্কটি এখন শুরু করা যাচ্ছে না। Admin-এর কাছে task configuration যাচাই করতে বলুন।');
        }

        if (JobSubmission::where('job_id', $job->id)->where('user_id', $user->id)->exists()) {
            return redirect()->route('student.tasks')
                ->with('error', 'আপনি ইতিমধ্যেই এই কাজের submission দিয়েছেন।');
        }

        $session = DB::transaction(function () use ($job, $user) {
            BlogReadingSession::where('job_id', $job->id)
                ->where('user_id', $user->id)
                ->whereIn('status', ['active', 'paused'])
                ->lockForUpdate()
                ->get();

            $lockedJob = MicroJob::whereKey($job->id)->lockForUpdate()->firstOrFail();
            $lockedArticle = BlogPost::whereKey($lockedJob->blog_post_id)->lockForUpdate()->first();
            if (
                $lockedJob->status !== 'active'
                || $lockedJob->remaining_slots <= 0
                || $lockedJob->timer_seconds < 30
                || count($lockedJob->reading_questions ?? []) !== 3
                || !$lockedArticle
                || !$lockedArticle->is_published
                || blank(trim(strip_tags((string) $lockedArticle->content)))
                || JobSubmission::where('job_id', $lockedJob->id)->where('user_id', $user->id)->exists()
            ) {
                return null;
            }

            BlogReadingSession::where('job_id', $job->id)
                ->where('user_id', $user->id)
                ->whereIn('status', ['active', 'paused'])
                ->update([
                    'status' => 'invalid',
                    'invalid_reason' => 'superseded_by_new_attempt',
                    'updated_at' => now(),
                ]);

            return BlogReadingSession::create([
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'job_id' => $job->id,
                'user_id' => $user->id,
                'blog_post_id' => $lockedArticle->id,
                'status' => 'active',
                'started_at' => now(),
                'last_heartbeat_at' => now(),
                'active_seconds' => 0,
                'max_scroll_percent' => 0,
                'focus_loss_count' => 0,
                'content_checksum' => $this->contentChecksum($lockedArticle),
            ]);
        });

        if (!$session) {
            return redirect()->route('student.tasks')
                ->with('error', 'এই কাজের submission আর গ্রহণ করা যাচ্ছে না।');
        }

        return redirect()->route('student.blog-reading.show', $session->id);
    }

    public function show(Request $request, string $sessionId): View|RedirectResponse
    {
        if (!$this->isEligibleStudent($request->user())) {
            return redirect()->route('student.dashboard')
                ->with('warning', 'এই reading session দেখতে অনুমোদিত student account প্রয়োজন।');
        }

        $session = BlogReadingSession::with(['job', 'blogPost'])
            ->where('user_id', $request->user()->id)
            ->findOrFail($sessionId);

        if (!$this->sessionIsUsable($session)) {
            return redirect()->route('student.tasks')
                ->with('error', 'এই রিডিং সেশনটি আর সক্রিয় নেই।');
        }

        return view('student.blog_reading', [
            'readingSession' => $session,
            'job' => $session->job,
            'article' => $session->blogPost,
        ]);
    }

    public function heartbeat(Request $request, string $sessionId): JsonResponse
    {
        if (!$this->isEligibleStudent($request->user())) {
            return response()->json(['error' => 'এই reading session ব্যবহারের অনুমতি নেই।'], 403);
        }

        $data = $request->validate([
            'event' => 'required|in:heartbeat,pause,resume',
            'scroll_percent' => 'nullable|integer|min:0|max:100',
        ]);

        $session = BlogReadingSession::where('user_id', $request->user()->id)->findOrFail($sessionId);
        $result = DB::transaction(function () use ($session, $data) {
            $session = BlogReadingSession::whereKey($session->id)->lockForUpdate()->firstOrFail();

            if (!$this->sessionIsUsable($session, lockJob: true)) {
                return ['error' => 'এই রিডিং সেশনটি মেয়াদোত্তীর্ণ বা আর বৈধ নেই।'];
            }

            $now = now();
            if ((int) floor($session->started_at->diffInSeconds($now)) > self::SESSION_LIFETIME_SECONDS) {
                $this->invalidate($session, 'session_expired');
                return ['error' => 'সেশনের সময়সীমা শেষ হয়েছে।'];
            }

            $scrollUpdated = isset($data['scroll_percent'])
                && $data['scroll_percent'] > $session->max_scroll_percent;
            if ($scrollUpdated) {
                $session->max_scroll_percent = $data['scroll_percent'];
            }

            if ($data['event'] === 'pause') {
                if ($session->status === 'active') {
                    $session->focus_loss_count++;
                    if ($session->focus_loss_count >= self::MAX_FOCUS_LOSSES) {
                        $this->invalidate($session, 'too_many_focus_losses');
                        return ['error' => 'বারবার reading page থেকে সরে যাওয়ায় এই attempt বাতিল হয়েছে।'];
                    }

                    $session->status = 'paused';
                    $session->paused_at = $now;
                    $session->last_heartbeat_at = null;
                    $session->save();
                }

                return $this->sessionState($session);
            }

            if ($session->status === 'paused') {
                if ($data['event'] !== 'resume') {
                    return $this->sessionState($session);
                }

                if ($session->paused_at && (int) floor($session->paused_at->diffInSeconds($now)) > self::MAX_PAUSE_SECONDS) {
                    $this->invalidate($session, 'pause_timeout');
                    return ['error' => 'দীর্ঘ সময় page-এর বাইরে থাকায় এই attempt বাতিল হয়েছে।'];
                }

                $session->status = 'active';
                $session->paused_at = null;
                $session->last_heartbeat_at = $now;
                $session->save();

                return $this->sessionState($session);
            }

            $gap = $session->last_heartbeat_at
                ? (int) floor($session->last_heartbeat_at->diffInSeconds($now))
                : 0;

            if ($gap > self::MAX_HEARTBEAT_GAP_SECONDS) {
                $session->focus_loss_count++;
                if ($session->focus_loss_count >= self::MAX_FOCUS_LOSSES) {
                    $this->invalidate($session, 'too_many_missed_heartbeats');
                    return ['error' => 'বারবার reading activity হারিয়ে যাওয়ায় এই attempt বাতিল হয়েছে।'];
                }

                $session->status = 'paused';
                $session->paused_at = $now;
                $session->last_heartbeat_at = null;
                $session->save();

                return $this->sessionState($session);
            }

            if ($gap >= 1) {
                $session->active_seconds += min($gap, self::MAX_HEARTBEAT_GAP_SECONDS);
                $session->last_heartbeat_at = $now;
                $session->save();
            } elseif ($scrollUpdated) {
                $session->save();
            }

            return $this->sessionState($session);
        });

        if (isset($result['error'])) {
            return response()->json($result, 409);
        }

        return response()->json($result);
    }

    public function submit(Request $request, string $sessionId): RedirectResponse
    {
        if (!$this->isEligibleStudent($request->user())) {
            return redirect()->route('student.dashboard')
                ->with('error', 'এই reading session জমা দিতে অনুমোদিত student account প্রয়োজন।');
        }

        $data = $request->validate([
            'answers' => 'required|array|size:3',
            'answers.0' => 'required|string|min:20|max:2000',
            'answers.1' => 'required|string|min:20|max:2000',
            'answers.2' => 'required|string|min:20|max:2000',
        ]);

        $result = DB::transaction(function () use ($request, $sessionId, $data) {
            $session = BlogReadingSession::where('user_id', $request->user()->id)
                ->whereKey($sessionId)
                ->lockForUpdate()
                ->firstOrFail();
            $job = MicroJob::whereKey($session->job_id)->lockForUpdate()->firstOrFail();

            if ($session->status !== 'active' || !$this->sessionIsUsable($session, lockJob: true)) {
                return ['error' => 'সেশনটি সক্রিয় নয় বা article/task পরিবর্তিত হয়েছে।'];
            }

            if ((int) floor($session->started_at->diffInSeconds(now())) > self::SESSION_LIFETIME_SECONDS) {
                $this->invalidate($session, 'session_expired');
                return ['error' => 'সেশনের সময়সীমা শেষ হয়েছে। নতুন attempt শুরু করুন।'];
            }

            if ($session->active_seconds < $job->timer_seconds || $session->max_scroll_percent < 90) {
                return ['error' => 'ন্যূনতম সক্রিয় পড়ার সময় ও article-এর ৯০% অগ্রগতি সম্পন্ন করুন।'];
            }

            if (
                $job->status !== 'active'
                || $job->remaining_slots <= 0
                || JobSubmission::where('job_id', $job->id)->where('user_id', $request->user()->id)->exists()
            ) {
                return ['error' => 'এই কাজের submission আর গ্রহণ করা যাচ্ছে না।'];
            }

            $questions = array_values($job->reading_questions ?? []);
            if (count($questions) !== 3) {
                return ['error' => 'এই task-এর comprehension questions configure করা নেই।'];
            }

            $answers = array_map('trim', $data['answers']);
            $proofText = collect($questions)->map(
                fn ($question, $index) => ($index + 1) . '. ' . $question . "\n" . $answers[$index]
            )->implode("\n\n");

            $submission = JobSubmission::create([
                'job_id' => $job->id,
                'user_id' => $request->user()->id,
                'proof_text' => $proofText,
                'proof_data' => [
                    'type' => 'blog_reading',
                    'session_id' => $session->id,
                    'blog_post_id' => $session->blog_post_id,
                    'active_seconds' => $session->active_seconds,
                    'max_scroll_percent' => $session->max_scroll_percent,
                    'focus_loss_count' => $session->focus_loss_count,
                    'content_checksum' => $session->content_checksum,
                    'questions' => $questions,
                    'answers' => $answers,
                ],
                'submitted_ip' => $request->ip(),
                'status' => 'pending',
            ]);

            $session->status = 'completed';
            $session->completed_at = now();
            $session->save();

            return ['submission_id' => $submission->id];
        });

        if (isset($result['error'])) {
            return redirect()->route('student.blog-reading.show', $sessionId)
                ->with('error', $result['error']);
        }

        return redirect()->route('student.tasks')
            ->with('success', 'আপনার blog reading উত্তর review-এর জন্য জমা হয়েছে। Admin অনুমোদনের আগে reward যোগ হবে না।');
    }

    private function sessionIsUsable(BlogReadingSession $session, bool $lockJob = false): bool
    {
        if (!in_array($session->status, ['active', 'paused'], true)) {
            return false;
        }

        $jobQuery = MicroJob::whereKey($session->job_id);
        if ($lockJob) {
            $jobQuery->lockForUpdate();
        }
        $job = $jobQuery->first();
        $article = BlogPost::whereKey($session->blog_post_id)->first();

        if (
            !$job
            || $job->status !== 'active'
            || $job->remaining_slots <= 0
            || !$article
            || !$article->is_published
            || blank(trim(strip_tags((string) $article->content)))
            || $job->category !== 'blog_read'
        ) {
            $this->invalidate($session, 'task_or_article_unavailable');
            return false;
        }

        if (
            (int) $job->blog_post_id !== (int) $article->id
            || $session->content_checksum !== $this->contentChecksum($article)
        ) {
            $this->invalidate($session, 'article_content_changed');
            return false;
        }

        return true;
    }

    private function sessionState(BlogReadingSession $session): array
    {
        $job = $session->job ?? MicroJob::find($session->job_id);
        $minimumSeconds = (int) ($job?->timer_seconds ?? 0);

        return [
            'status' => $session->status,
            'active_seconds' => $session->active_seconds,
            'minimum_seconds' => $minimumSeconds,
            'scroll_percent' => $session->max_scroll_percent,
            'focus_loss_count' => $session->focus_loss_count,
            'can_submit' => $session->status === 'active'
                && $session->active_seconds >= $minimumSeconds
                && $session->max_scroll_percent >= 90,
        ];
    }

    private function contentChecksum(BlogPost $article): string
    {
        return hash('sha256', $article->title . "\n" . $article->excerpt . "\n" . $article->content);
    }

    private function isEligibleStudent(?User $user): bool
    {
        return $user && $user->isStudent() && $user->hasApprovedAdmission();
    }

    private function invalidate(BlogReadingSession $session, string $reason): void
    {
        $session->status = 'invalid';
        $session->invalid_reason = $reason;
        $session->paused_at = null;
        $session->save();
    }
}
