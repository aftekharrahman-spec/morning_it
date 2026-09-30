<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MicroJob;
use App\Models\JobSubmission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MicroJobController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category', 'all');

        $query = MicroJob::where('status', 'active')->orderBy('id', 'desc');

        if ($category !== 'all') {
            $query->where('category', $category);
        }

        $jobs = $query->paginate(12);

        $userSubmissions = [];
        if (Auth::check()) {
            $userSubmissions = JobSubmission::where('user_id', Auth::id())
                ->pluck('status', 'job_id')
                ->toArray();
        }

        $categories = [
            'all' => 'সকল কাজ (All Tasks)',
            'facebook' => 'Facebook (Like & Follow)',
            'youtube' => 'YouTube (Subscribe & Watch)',
            'smm' => 'Social Media Action',
            'review' => 'Google / App Reviews',
            'seo' => 'SEO & Backlinks',
            'blog_read' => 'Article Reading Timer',
        ];

        return view('pages.micro_jobs.index', compact('jobs', 'category', 'categories', 'userSubmissions'));
    }

    public function show(int $id)
    {
        $job = MicroJob::findOrFail($id);
        $userSubmission = null;

        if (Auth::check()) {
            $userSubmission = JobSubmission::where('job_id', $job->id)
                ->where('user_id', Auth::id())
                ->first();
        }

        // For blog reading timer jobs, issue a timer session start timestamp
        $timerSessionKey = 'job_timer_' . $job->id;
        if ($job->category === 'blog_read' && !session()->has($timerSessionKey)) {
            session([$timerSessionKey => now()->timestamp]);
        }

        return view('pages.micro_jobs.show', compact('job', 'userSubmission'));
    }

    public function submitProof(Request $request, int $id)
    {
        $job = MicroJob::findOrFail($id);
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('info', 'কাজের প্রুফ জমা দেওয়ার জন্য আগে লগইন করুন।');
        }

        if ($user->isStudent() && !$user->hasApprovedAdmission()) {
            return back()->with('error', 'মাইক্রো জব প্রুফ জমা দিতে হলে আপনার কোর্স ভর্তি অ্যাডমিন কর্তৃক অনুমোদিত (Approved) হতে হবে। আপনার আবেদনটি বর্তমানে ভেরিফিকেশন প্রক্রিয়াধীন রয়েছে।');
        }

        // Check if already submitted
        $existing = JobSubmission::where('job_id', $job->id)->where('user_id', $user->id)->first();
        if ($existing) {
            return back()->with('error', 'আপনি ইতোমধ্যেই এই কাজের প্রুফ জমা দিয়েছেন। বর্তমান স্ট্যাটাস: ' . $existing->status_label);
        }

        // Check remaining slots
        if ($job->remaining_slots <= 0) {
            return back()->with('error', 'দুঃখিত, এই কাজের সকল স্লট পূর্ণ হয়ে গেছে।');
        }

        // Timer validation for blog_read tasks
        if ($job->category === 'blog_read' && $job->timer_seconds > 0) {
            $timerStart = session('job_timer_' . $job->id);
            if (!$timerStart || (now()->timestamp - $timerStart) < ($job->timer_seconds - 3)) {
                return back()->with('error', 'টাইমার রিকোয়ারমেন্ট পূরণ হয়নি। কাজটির জন্য নির্দিষ্ট ' . $job->timer_seconds . ' সেকেন্ড অপেক্ষা করে প্রুফ জমা দিন।');
            }
        }

        $maxMb = $job->max_file_size_mb ?: 25;
        $maxKb = $maxMb * 1024;

        $request->validate([
            'proof_text' => 'nullable|string|max:3000',
            'proof_link' => 'nullable|url|max:500',
            'deliverable_link' => 'nullable|url|max:500',
            'screenshot' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif,svg,mp4,mov,webm|max:' . min($maxKb, 51200),
            'source_file' => 'nullable|file|mimes:zip,rar,7z,tar,gz,ai,psd,eps,svg,pdf,mp4,mov,webp,png,jpg,jpeg|max:' . $maxKb,
        ], [
            'screenshot.max' => 'প্রিভিউ ফাইলের সাইজ সর্বোচ্চ ৫০ মেগাবাইটের মধ্যে হতে হবে।',
            'source_file.max' => "ডেলিভারেবল ফাইলের সাইজ সর্বোচ্চ {$maxMb} মেগাবাইটের মধ্যে হতে হবে।",
            'source_file.mimes' => 'প্রজেক্ট ফাইল অবশ্যই ZIP, RAR, AI, PSD, SVG, PDF অথবা MP4 ফরম্যাটের হতে হবে।',
        ]);

        $hasPreview = $request->hasFile('screenshot');
        $hasSource = $request->hasFile('source_file');
        $hasLink = !empty($request->proof_link) || !empty($request->deliverable_link);
        $hasText = !empty($request->proof_text);

        if (!$hasPreview && !$hasSource && !$hasLink && !$hasText) {
            return back()->with('error', 'দয়া করে প্রুফ হিসেবে টেক্সট বিবরণ, কাজের লিংক অথবা ফাইল/স্ক্রিনশটের মধ্যে অন্তত যেকোনো একটি প্রদান করুন।');
        }

        $folder = "microjobs/{$job->id}/user_{$user->id}";
        $previewMeta = null;
        $sourceMeta = null;
        $storageDisk = 'public';
        $fileType = 'text';

        // 1. Upload Preview File to S3 / Cloud Storage
        if ($hasPreview) {
            $previewMeta = \App\Services\CloudStorageService::uploadDeliverable($request->file('screenshot'), $folder, 'preview');
            $storageDisk = $previewMeta['disk'];
            $fileType = $previewMeta['is_video'] ? 'video' : 'image';
        }

        // 2. Upload Raw Deliverable / Source File to S3 / Cloud Storage
        if ($hasSource) {
            $sourceMeta = \App\Services\CloudStorageService::uploadDeliverable($request->file('source_file'), $folder, 'source');
            $storageDisk = $sourceMeta['disk'];
            if ($sourceMeta['is_video']) {
                $fileType = 'video';
            } elseif ($sourceMeta['is_source_archive']) {
                $fileType = 'archive';
            } elseif ($sourceMeta['is_vector']) {
                $fileType = 'vector';
            }
        }

        if (!$hasPreview && !$hasSource && $hasLink) {
            $fileType = 'link';
        }

        $screenshotPath = $previewMeta['path'] ?? ($sourceMeta['path'] ?? null);
        $deliverableUrl = $request->deliverable_link ?: ($request->proof_link ?: ($sourceMeta['url'] ?? null));

        JobSubmission::create([
            'job_id' => $job->id,
            'user_id' => $user->id,
            'proof_text' => $request->proof_text,
            'proof_link' => $request->proof_link ?: $request->deliverable_link,
            'deliverable_url' => $deliverableUrl,
            'storage_disk' => $storageDisk,
            'file_type' => $fileType,
            'proof_data' => [
                'preview_file' => $previewMeta,
                'source_file' => $sourceMeta,
                'deliverable_link' => $request->deliverable_link ?: $request->proof_link,
                'job_type' => $job->job_type,
                'uploaded_at' => now()->toIso8601String(),
            ],
            'screenshot_path' => $screenshotPath,
            'submitted_ip' => $request->ip(),
            'status' => 'pending',
        ]);

        $cloudNote = ($storageDisk === 's3') ? ' এবং ফাইলসমূহ Amazon AWS ক্লাউড স্টোরেজে সুরক্ষিতভাবে সংরক্ষিত হয়েছে' : '';
        return back()->with('success', 'আপনার কাজের প্রুফ ও ডেলিভারেবল সফলভাবে জমা হয়েছে' . $cloudNote . '! মেন্টর/অ্যাডমিন ভেরিফাই করলেই রিওয়ার্ড অ্যামাউন্ট আপনার ওয়ালেটে ক্রেডিট হবে।');
    }
}
