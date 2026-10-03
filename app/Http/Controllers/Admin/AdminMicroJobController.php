<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MicroJob;
use App\Models\SiteSetting;

class AdminMicroJobController extends Controller
{
    public function index()
    {
        $jobs = MicroJob::withCount(['submissions as pending_submissions_count' => function ($q) {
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

        return view('admin.micro_jobs.index', compact(
            'jobs',
            'totalJobsCount',
            'activeJobsCount',
            'totalSlotsCount',
            'completedSlotsCount',
            'cloudinaryActive',
            's3Active',
            'activeDisk'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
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
            'timer_seconds' => 'nullable|integer|min:0',
            'badge' => 'nullable|string|max:50',
        ]);

        $category = $request->category;
        $jobType = $request->job_type ?: match ($category) {
            'graphics', 'graphics_design' => 'graphics_design',
            'video_editing', 'motion_graphics' => 'video_editing',
            default => 'micro_action',
        };

        MicroJob::create([
            'title' => $request->title,
            'category' => $category,
            'job_type' => $jobType,
            'reward_amount' => $request->reward_amount,
            'currency' => 'BDT',
            'total_slots' => $request->total_slots,
            'completed_slots' => 0,
            'instructions' => $request->instructions,
            'proof_required' => $request->proof_required ?? 'প্রুফ হিসেবে প্রয়োজনীয় তথ্য বা স্ক্রিনশট',
            'proof_type' => $request->proof_type ?? ($jobType !== 'micro_action' ? 'file_upload' : 'both'),
            'deliverable_format' => $request->deliverable_format ?? ($jobType === 'graphics_design' ? 'png,jpg,svg,ai,psd,zip' : ($jobType === 'video_editing' ? 'mp4,mov,zip' : 'jpg,png,webp')),
            'max_file_size_mb' => $request->max_file_size_mb ?: ($jobType === 'video_editing' ? 100 : 25),
            'target_url' => $request->target_url ?: '',
            'reference_assets_url' => $request->reference_assets_url,
            'timer_seconds' => $request->timer_seconds ?? 0,
            'badge' => $request->badge,
            'status' => 'active',
        ]);

        return back()->with('success', 'নতুন মাইক্রো জব সফলভাবে তৈরি ও শিক্ষার্থীদের জন্য প্রকাশ করা হয়েছে!');
    }

    public function update(Request $request, int $id)
    {
        $job = MicroJob::findOrFail($id);

        $request->validate([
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
            'timer_seconds' => 'nullable|integer|min:0',
            'badge' => 'nullable|string|max:50',
            'status' => 'required|in:active,paused,completed',
        ]);

        $job->update([
            'title' => $request->title,
            'category' => $request->category,
            'job_type' => $request->job_type ?: $job->job_type,
            'reward_amount' => $request->reward_amount,
            'total_slots' => $request->total_slots,
            'instructions' => $request->instructions,
            'proof_required' => $request->proof_required,
            'proof_type' => $request->proof_type ?: $job->proof_type,
            'deliverable_format' => $request->deliverable_format ?: $job->deliverable_format,
            'max_file_size_mb' => $request->max_file_size_mb ?: $job->max_file_size_mb,
            'target_url' => $request->target_url ?: '',
            'reference_assets_url' => $request->reference_assets_url,
            'timer_seconds' => $request->timer_seconds ?? 0,
            'badge' => $request->badge,
            'status' => $request->status,
        ]);

        return back()->with('success', 'মাইক্রো জব সফলভাবে আপডেট করা হয়েছে!');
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
