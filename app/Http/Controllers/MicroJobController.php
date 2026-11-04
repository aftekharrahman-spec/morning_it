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

        $query = MicroJob::where('status', 'active')
            ->where(function ($query) {
                $query->where('category', '!=', 'blog_read')
                    ->orWhere(function ($blogQuery) {
                        $blogQuery->where('category', 'blog_read')
                            ->whereNotNull('blog_post_id')
                            ->whereNotNull('reading_questions')
                            ->where('timer_seconds', '>=', 30)
                            ->whereHas('blogPost', fn ($postQuery) => $postQuery->where('is_published', true));
                    });
            })
            ->orderBy('id', 'desc');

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
            'instagram' => 'Instagram Account Services',
            'linkedin' => 'LinkedIn Account Services',
            'account_signin' => 'Account Sign-in Service',
            'app_install' => 'App Install Service',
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
        if ($job->isBlogReading()) {
            return redirect()->route(Auth::check() && Auth::user()->isStudent() ? 'student.tasks' : 'login')
                ->with('info', 'Blog reading task শুরু করতে student task portal ব্যবহার করুন।');
        }

        $userSubmission = null;

        if (Auth::check()) {
            $userSubmission = JobSubmission::where('job_id', $job->id)
                ->where('user_id', Auth::id())
                ->first();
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

        if ($job->isBlogReading()) {
            return redirect()->route('student.tasks')
                ->with('error', 'Blog reading submission কেবল verified reading session থেকে গ্রহণ করা হয়।');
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

        $maxMb = $job->max_file_size_mb ?: 25;
        $maxKb = $maxMb * 1024;

        $request->validate([
            'proof_text' => 'nullable|string|max:3000',
            'proof_link' => 'nullable|url|max:500',
            'deliverable_link' => 'nullable|url|max:500',
            'screenshot' => 'nullable|file|max:' . min($maxKb, 51200),
            'source_file' => 'nullable|file|max:' . $maxKb,
        ], [
            'screenshot.max' => 'প্রিভিউ ফাইলের সাইজ সর্বোচ্চ ৫০ মেগাবাইটের মধ্যে হতে হবে।',
            'source_file.max' => "ডেলিভারেবল ফাইলের সাইজ সর্বোচ্চ {$maxMb} মেগাবাইটের মধ্যে হতে হবে।",
        ]);

        $dangerousExtensions = [
            'php', 'php3', 'php4', 'php5', 'php7', 'phtml', 'phar', 'phps',
            'exe', 'bat', 'cmd', 'sh', 'bash', 'bin', 'dll', 'so', 'vbs', 'vbe',
            'js', 'jse', 'wsf', 'wsh', 'msc', 'cgi', 'pl', 'py', 'asp', 'aspx',
            'jsp', 'htaccess', 'htpasswd', 'env', 'ini', 'conf'
        ];

        if ($request->hasFile('screenshot')) {
            $file = $request->file('screenshot');
            $previewExt = strtolower($file->getClientOriginalExtension());
            $previewMime = strtolower($file->getMimeType() ?: '');

            if (in_array($previewExt, $dangerousExtensions)) {
                return back()->with('error', 'নিরাপত্তাজনিত কারণে এই ধরনের ফাইল আপলোড করা নিষিদ্ধ।')->withInput();
            }

            if (!in_array($previewExt, ['jpeg', 'png', 'jpg', 'webp', 'gif', 'svg', 'mp4', 'mov', 'webm'])) {
                return back()->with('error', 'প্রিভিউ ফাইল অবশ্যই JPG, PNG, WEBP, GIF, SVG অথবা MP4 ভিডিও হতে হবে।')->withInput();
            }

            // SVG Script Injection / XSS Defense
            if ($previewExt === 'svg' || str_contains($previewMime, 'svg')) {
                $content = @file_get_contents($file->getRealPath(), false, null, 0, 500000);
                if ($content && preg_match('/<script|javascript:|onerror\s*=|onload\s*=|onclick\s*=|xlink:href\s*=\s*["\']javascript:/i', $content)) {
                    return back()->with('error', 'নিরাপত্তাজনিত কারণে স্ক্রিপ্ট বা ক্ষতিকর কোডযুক্ত SVG ফাইল গ্রহণ করা যাবে না।')->withInput();
                }
            }
        }

        if ($request->hasFile('source_file')) {
            $file = $request->file('source_file');
            $sourceExt = strtolower($file->getClientOriginalExtension());
            $sourceMime = strtolower($file->getMimeType() ?: '');

            if (in_array($sourceExt, $dangerousExtensions)) {
                return back()->with('error', 'নিরাপত্তাজনিত কারণে এই ধরনের এক্সিকিউটেবল ফাইল আপলোড করা সম্পূর্ণ নিষিদ্ধ।')->withInput();
            }

            $allowedSource = ['zip', 'rar', '7z', 'tar', 'gz', 'ai', 'psd', 'eps', 'svg', 'cdr', 'fig', 'xd', 'pdf', 'mp4', 'mov', 'webm', 'png', 'jpg', 'jpeg', 'webp'];
            if (!in_array($sourceExt, $allowedSource)) {
                return back()->with('error', 'প্রজেক্ট ফাইল অবশ্যই ZIP, RAR, 7Z, AI, PSD, EPS, SVG, PDF অথবা MP4 ফরম্যাটের হতে হবে।')->withInput();
            }

            // SVG Script Injection / XSS Defense
            if ($sourceExt === 'svg' || str_contains($sourceMime, 'svg')) {
                $content = @file_get_contents($file->getRealPath(), false, null, 0, 500000);
                if ($content && preg_match('/<script|javascript:|onerror\s*=|onload\s*=|onclick\s*=|xlink:href\s*=\s*["\']javascript:/i', $content)) {
                    return back()->with('error', 'নিরাপত্তাজনিত কারণে স্ক্রিপ্ট বা ক্ষতিকর কোডযুক্ত SVG ফাইল গ্রহণ করা যাবে না।')->withInput();
                }
            }
        }

        // Sanitize external project & deliverable URLs to strictly allow http/https protocols
        $sanitizeUrl = function(?string $url): ?string {
            if (empty($url)) return null;
            $url = trim($url);
            if (!preg_match('#^https?://#i', $url)) {
                return null;
            }
            return filter_var($url, FILTER_VALIDATE_URL) ?: null;
        };

        $safeProofLink = $sanitizeUrl($request->proof_link);
        $safeDeliverableLink = $sanitizeUrl($request->deliverable_link);

        $hasPreview = $request->hasFile('screenshot');
        $hasSource = $request->hasFile('source_file');
        $hasLink = !empty($safeProofLink) || !empty($safeDeliverableLink);
        $hasText = !empty($request->proof_text);

        if (!$hasPreview && !$hasSource && !$hasLink && !$hasText) {
            return back()->with('error', 'দয়া করে প্রুফ হিসেবে টেক্সট বিবরণ, কাজের ভ্যালিড ওয়েব লিংক অথবা ফাইল/স্ক্রিনশটের মধ্যে অন্তত যেকোনো একটি প্রদান করুন।');
        }

        $folder = "microjobs/{$job->id}/user_{$user->id}";
        $previewMeta = null;
        $sourceMeta = null;
        $storageDisk = 'public';
        $fileType = 'text';

        $uploadMeta = [
            'user' => $user,
            'job' => $job,
        ];

        // 1. Upload Preview File to Cloud Storage
        if ($hasPreview) {
            $previewMeta = \App\Services\CloudStorageService::uploadDeliverable(
                $request->file('screenshot'), 
                $folder, 
                'preview',
                array_merge($uploadMeta, ['purpose' => 'proof_preview'])
            );
            $storageDisk = $previewMeta['disk'];
            $fileType = $previewMeta['is_video'] ? 'video' : 'image';
        }

        // 2. Upload Raw Deliverable / Source File to Cloud Storage
        if ($hasSource) {
            $sourceMeta = \App\Services\CloudStorageService::uploadDeliverable(
                $request->file('source_file'), 
                $folder, 
                'source',
                array_merge($uploadMeta, ['purpose' => 'source_deliverable'])
            );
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
        $deliverableUrl = $sourceMeta['url'] 
            ?? ($previewMeta['url'] 
            ?? ($safeDeliverableLink ?: null));

        JobSubmission::create([
            'job_id' => $job->id,
            'user_id' => $user->id,
            'proof_text' => $request->proof_text,
            'proof_link' => $safeProofLink ?: $safeDeliverableLink,
            'deliverable_url' => $deliverableUrl,
            'storage_disk' => $storageDisk,
            'file_type' => $fileType,
            'proof_data' => [
                'preview_file' => $previewMeta,
                'source_file' => $sourceMeta,
                'source_original_name' => $sourceMeta['original_name'] ?? null,
                'source_size_formatted' => $sourceMeta['size_formatted'] ?? null,
                'deliverable_link' => $request->deliverable_link ?: $request->proof_link,
                'job_type' => $job->job_type,
                'uploaded_at' => now()->toIso8601String(),
            ],
            'screenshot_path' => $screenshotPath,
            'submitted_ip' => $request->ip(),
            'status' => 'pending',
        ]);

        $cloudNote = ($storageDisk === 'cloudinary') ? ' এবং ফাইলসমূহ Cloudinary ক্লাউড স্টোরেজে সুরক্ষিতভাবে সংরক্ষিত হয়েছে' : '';
        return back()->with('success', 'আপনার কাজের প্রুফ ও ডেলিভারেবল সফলভাবে জমা হয়েছে' . $cloudNote . '! মেন্টর/অ্যাডমিন ভেরিফাই করলেই রিওয়ার্ড অ্যামাউন্ট আপনার ওয়ালেটে ক্রেডিট হবে।');
    }
}
