<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MicroJob;
use App\Models\BlogPost;
use App\Models\SiteSetting;
use App\Services\PushNotificationService;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminMicroJobController extends Controller
{
    public function index()
    {
        $jobs = MicroJob::with('blogPost')->withCount(['submissions as pending_submissions_count' => function ($q) {
            $q->where('status', 'pending');
        }, 'submissions as approved_submissions_count' => function ($q) {
            $q->where('status', 'approved');
        }])->latest()->paginate(15);

        $totalJobsCount = MicroJob::count();
        $activeJobsCount = MicroJob::where('status', 'active')->count();
        $totalSlotsCount = MicroJob::sum('total_slots');
        $completedSlotsCount = MicroJob::sum('completed_slots');
        $cloudinaryActive = \App\Services\CloudStorageService::isCloudinaryConfigured();
        $s3Active = $cloudinaryActive; // backward compatibility for view
        $activeDisk = \App\Services\CloudStorageService::getActiveDisk();
        $blogPosts = BlogPost::where('is_published', true)
            ->orderBy('title')
            ->get(['id', 'title', 'slug']);

        return view('admin.micro_jobs.index', compact(
            'jobs',
            'totalJobsCount',
            'activeJobsCount',
            'totalSlotsCount',
            'completedSlotsCount',
            'cloudinaryActive',
            's3Active',
            'activeDisk',
            'blogPosts'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:50',
            'job_type' => 'nullable|string|max:50',
            'reward_amount' => 'required|numeric|min:0.50',
            'total_slots' => 'required|integer|min:1',
            'instructions' => 'required|string',
            'proof_required' => 'nullable|string|max:255',
            'proof_type' => 'nullable|string|in:screenshot,text,both,file_upload,all',
            'deliverable_format' => 'nullable|string|max:255',
            'max_file_size_mb' => 'nullable|integer|min:1|max:500',
            'target_url' => 'nullable|url|max:500',
            'reference_assets_url' => 'nullable|url|max:500',
            'timer_seconds' => $request->input('category') === 'blog_read'
                ? 'required|integer|min:30|max:7200'
                : 'nullable|integer|min:0',
            'blog_post_id' => [
                'required_if:category,blog_read',
                'nullable',
                Rule::exists('blog_posts', 'id')->where('is_published', true),
            ],
            'reading_questions' => 'required_if:category,blog_read|array|size:3',
            'reading_questions.*' => 'required_if:category,blog_read|string|min:10|max:500',
            'badge' => 'nullable|string|max:50',
        ]);

        $category = $data['category'];
        $jobType = $data['job_type'] ?: match ($category) {
            'graphics', 'graphics_design' => 'graphics_design',
            'video_editing', 'motion_graphics' => 'video_editing',
            default => 'micro_action',
        };
        $blogPost = $category === 'blog_read'
            ? BlogPost::where('is_published', true)->findOrFail($data['blog_post_id'])
            : null;
        if ($blogPost && blank(trim(strip_tags((string) $blogPost->content)))) {
            throw ValidationException::withMessages([
                'blog_post_id' => 'নির্বাচিত published article-এ পড়ার মতো content নেই।',
            ]);
        }

        $job = MicroJob::create([
            'title' => $data['title'],
            'category' => $category,
            'blog_post_id' => $blogPost?->id,
            'reading_questions' => $blogPost ? array_values(array_map('trim', $data['reading_questions'])) : null,
            'job_type' => $jobType,
            'reward_amount' => $data['reward_amount'],
            'currency' => 'BDT',
            'total_slots' => $data['total_slots'],
            'completed_slots' => 0,
            'instructions' => $data['instructions'],
            'proof_required' => $data['proof_required'] ?? 'প্রুফ হিসেবে প্রয়োজনীয় তথ্য বা স্ক্রিনশট',
            'proof_type' => $data['proof_type'] ?? ($jobType !== 'micro_action' ? 'file_upload' : 'both'),
            'deliverable_format' => $data['deliverable_format'] ?? ($jobType === 'graphics_design' ? 'png,jpg,svg,ai,psd,zip' : ($jobType === 'video_editing' ? 'mp4,mov,zip' : 'jpg,png,webp')),
            'max_file_size_mb' => $data['max_file_size_mb'] ?? ($jobType === 'video_editing' ? 100 : 25),
            'target_url' => $blogPost ? route('blog.show', $blogPost->slug) : ($data['target_url'] ?? ''),
            'reference_assets_url' => $data['reference_assets_url'] ?? null,
            'timer_seconds' => $category === 'blog_read' ? $data['timer_seconds'] : ($data['timer_seconds'] ?? 0),
            'estimated_minutes' => $category === 'blog_read'
                ? (int) ceil($data['timer_seconds'] / 60)
                : 2,
            'badge' => $data['badge'] ?? null,
            'status' => 'active',
        ]);

        app(PushNotificationService::class)->notifyStudents(
            'new_micro_jobs',
            'নতুন মাইক্রো জব',
            $job->title . ' — নতুন কাজটি এখন শিক্ষার্থী পোর্টালে পাওয়া যাচ্ছে।',
            route('student.tasks'),
        );

        return back()->with('success', 'নতুন মাইক্রো জব সফলভাবে তৈরি ও শিক্ষার্থীদের জন্য প্রকাশ করা হয়েছে!');
    }

    public function update(Request $request, int $id)
    {
        $job = MicroJob::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:50',
            'job_type' => 'nullable|string|max:50',
            'reward_amount' => 'required|numeric|min:0.01',
            'total_slots' => 'required|integer|min:1',
            'instructions' => 'required|string',
            'proof_required' => 'nullable|string|max:255',
            'proof_type' => 'nullable|string|in:screenshot,text,both,file_upload,all',
            'deliverable_format' => 'nullable|string|max:255',
            'max_file_size_mb' => 'nullable|integer|min:1|max:500',
            'target_url' => 'nullable|url|max:500',
            'reference_assets_url' => 'nullable|url|max:500',
            'timer_seconds' => $request->input('category') === 'blog_read'
                ? 'required|integer|min:30|max:7200'
                : 'nullable|integer|min:0',
            'blog_post_id' => [
                'required_if:category,blog_read',
                'nullable',
                Rule::exists('blog_posts', 'id')->where('is_published', true),
            ],
            'reading_questions' => 'required_if:category,blog_read|array|size:3',
            'reading_questions.*' => 'required_if:category,blog_read|string|min:10|max:500',
            'badge' => 'nullable|string|max:50',
            'status' => 'required|in:active,paused,completed',
        ]);

        $blogPost = $data['category'] === 'blog_read'
            ? BlogPost::where('is_published', true)->findOrFail($data['blog_post_id'])
            : null;
        if ($blogPost && blank(trim(strip_tags((string) $blogPost->content)))) {
            throw ValidationException::withMessages([
                'blog_post_id' => 'নির্বাচিত published article-এ পড়ার মতো content নেই।',
            ]);
        }

        DB::transaction(function () use ($job, $data, $blogPost) {
            if ($job->isBlogReading() || $data['category'] === 'blog_read') {
                $job->blogReadingSessions()
                    ->whereIn('status', ['active', 'paused'])
                    ->update([
                        'status' => 'invalid',
                        'invalid_reason' => 'task_configuration_changed',
                        'updated_at' => now(),
                    ]);
            }

            $job->update([
                'title' => $data['title'],
                'category' => $data['category'],
                'blog_post_id' => $data['category'] === 'blog_read' ? $data['blog_post_id'] : null,
                'reading_questions' => $data['category'] === 'blog_read' ? array_values(array_map('trim', $data['reading_questions'])) : null,
                'job_type' => ($data['job_type'] ?? null) ?: $job->job_type,
                'reward_amount' => $data['reward_amount'],
                'total_slots' => $data['total_slots'],
                'instructions' => $data['instructions'],
                'proof_required' => $data['proof_required'] ?? $job->proof_required,
                'proof_type' => ($data['proof_type'] ?? null) ?: $job->proof_type,
                'deliverable_format' => ($data['deliverable_format'] ?? null) ?: $job->deliverable_format,
                'max_file_size_mb' => ($data['max_file_size_mb'] ?? null) ?: $job->max_file_size_mb,
                'target_url' => $data['category'] === 'blog_read'
                    ? route('blog.show', $blogPost->slug)
                    : ($data['target_url'] ?? ''),
                'reference_assets_url' => $data['reference_assets_url'] ?? null,
                'timer_seconds' => $data['timer_seconds'] ?? 0,
                'estimated_minutes' => $data['category'] === 'blog_read'
                    ? (int) ceil($data['timer_seconds'] / 60)
                    : ($job->estimated_minutes ?: 2),
                'badge' => $data['badge'] ?? null,
                'status' => $data['status'],
            ]);
        });

        return back()->with('success', 'মাইক্রো জব সফলভাবে আপডেট করা হয়েছে!');
    }

    public function configureBlogReading(Request $request, int $id)
    {
        $data = $request->validate([
            'blog_post_id' => [
                'required',
                Rule::exists('blog_posts', 'id')->where('is_published', true),
            ],
            'timer_seconds' => 'required|integer|min:30|max:7200',
            'reading_questions' => 'required|array|size:3',
            'reading_questions.*' => 'required|string|min:10|max:500',
        ]);

        $job = MicroJob::where('category', 'blog_read')->findOrFail($id);
        $blogPost = BlogPost::where('is_published', true)->findOrFail($data['blog_post_id']);
        if (blank(trim(strip_tags((string) $blogPost->content)))) {
            throw ValidationException::withMessages([
                'blog_post_id' => 'নির্বাচিত published article-এ পড়ার মতো content নেই।',
            ]);
        }

        DB::transaction(function () use ($job, $blogPost, $data) {
            $job->blogReadingSessions()
                ->whereIn('status', ['active', 'paused'])
                ->update([
                    'status' => 'invalid',
                    'invalid_reason' => 'task_configuration_changed',
                    'updated_at' => now(),
                ]);

            $job->update([
                'blog_post_id' => $blogPost->id,
                'reading_questions' => array_values(array_map('trim', $data['reading_questions'])),
                'timer_seconds' => $data['timer_seconds'],
                'estimated_minutes' => (int) ceil($data['timer_seconds'] / 60),
                'target_url' => route('blog.show', $blogPost->slug),
            ]);
        });

        return back()->with('success', 'ব্লগ রিডিং টাস্কের article, সময় ও প্রশ্ন আপডেট করা হয়েছে।');
    }

    public function testCloudinary(Request $request)
    {
        $result = \App\Services\CloudStorageService::testCloudinaryConnection();

        if ($result['status'] === 'success') {
            return back()->with('success', $result['message']);
        }

        return back()->with('error', $result['message']);
    }

    public function testS3(Request $request)
    {
        return $this->testCloudinary($request);
    }

    public function toggleStatus(int $id)
    {
        $job = MicroJob::findOrFail($id);
        $job->status = $job->status === 'active' ? 'paused' : 'active';
        $job->save();

        return back()->with('success', 'মাইক্রো জব স্ট্যাটাস পরিবর্তন করে ' . ucfirst($job->status) . ' করা হয়েছে।');
    }

    public function toggle(int $id)
    {
        return $this->toggleStatus($id);
    }

    public function destroy(int $id)
    {
        $job = MicroJob::findOrFail($id);
        $job->delete();

        return back()->with('success', 'মাইক্রো জব সফলভাবে মুছে ফেলা হয়েছে।');
    }
}
