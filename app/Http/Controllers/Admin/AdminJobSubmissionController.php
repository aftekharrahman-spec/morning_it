<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobSubmission;
use App\Models\MicroJob;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminJobSubmissionController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');

        $query = JobSubmission::with(['job', 'user', 'reviewer'])->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($request->filled('job_id')) {
            $query->where('job_id', $request->job_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($subQ) use ($search) {
                $subQ->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%')
                      ->orWhere('phone', 'like', '%' . $search . '%')
                      ->orWhere('whatsapp', 'like', '%' . $search . '%');
                })->orWhere('proof_text', 'like', '%' . $search . '%')
                  ->orWhere('proof_link', 'like', '%' . $search . '%')
                  ->orWhere('submitted_ip', 'like', '%' . $search . '%');
            });
        }

        $submissions = $query->paginate(20)->withQueryString();

        $counts = [
            'pending' => JobSubmission::where('status', 'pending')->count(),
            'approved' => JobSubmission::where('status', 'approved')->count(),
            'rejected' => JobSubmission::where('status', 'rejected')->count(),
        ];

        $allJobs = MicroJob::select('id', 'title', 'category')->get();

        return view('admin.submissions.index', compact('submissions', 'status', 'counts', 'allJobs'));
    }

    public function approve(Request $request, int $id)
    {
        $submission = JobSubmission::with(['job', 'user.wallet'])->findOrFail($id);

        if ($submission->status === 'approved') {
            return back()->with('info', 'এই সাবমিশনটি ইতোমধ্যেই অনুমোদিত হয়েছে।');
        }

        if (!$submission->user) {
            return back()->with('error', 'ত্রুটি: এই সাবমিশনের সাথে সংশ্লিষ্ট শিক্ষার্থী অ্যাকাউন্ট ডাটাবেজে পাওয়া যায়নি।');
        }

        if (!$submission->job) {
            return back()->with('error', 'ত্রুটি: সংশ্লিষ্ট মাইক্রো জব টাস্কটি খুঁজে পাওয়া যায়নি।');
        }

        DB::transaction(function () use ($submission, $request) {
            $job = $submission->job;
            $user = $submission->user;
            $wallet = $user->getOrCreateWallet();

            // Credit to available balance
            $wallet->credit(
                $job->reward_amount,
                'Reward for task #' . $job->id . ': ' . $job->title,
                'TASK-' . $job->id . '-SUB-' . $submission->id
            );

            // Increment completed slots
            $job->increment('completed_slots');

            $submission->update([
                'status' => 'approved',
                'admin_feedback' => $request->get('admin_feedback', 'প্রুফ যাচাইপূর্বক সফলভাবে অনুমোদন ও রিওয়ার্ড প্রদান করা হয়েছে।'),
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);
        });

        app(\App\Services\PushNotificationService::class)->notifyStudent(
            $submission->user_id,
            'submission_updates',
            'টাস্ক submission অনুমোদিত',
            'আপনার "' . $submission->job->title . '" কাজের প্রুফ অনুমোদিত হয়েছে এবং reward wallet-এ জমা হয়েছে।',
            route('student.submissions'),
        );

        return back()->with('success', 'সাবমিশন #' . $submission->id . ' অনুমোদিত হয়েছে! ৳ ' . number_format($submission->job->reward_amount, 2) . ' শিক্ষার্থীর ওয়ালেটে জমা করা হয়েছে।');
    }

    public function bulkApprove(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids) || !is_array($ids)) {
            return back()->with('error', 'দয়া করে অনুমোদন করার জন্য অন্তত একটি সাবমিশন সিলেক্ট করুন।');
        }

        $submissions = JobSubmission::with(['job', 'user.wallet'])
            ->whereIn('id', $ids)
            ->where('status', 'pending')
            ->get();

        $approvedCount = 0;
        $skippedCount = 0;

        foreach ($submissions as $submission) {
            if (!$submission->user || !$submission->job) {
                $skippedCount++;
                continue;
            }

            DB::transaction(function () use ($submission) {
                $job = $submission->job;
                $user = $submission->user;
                $wallet = $user->getOrCreateWallet();

                $wallet->credit(
                    $job->reward_amount,
                    'Reward for task #' . $job->id . ': ' . $job->title,
                    'TASK-' . $job->id . '-SUB-' . $submission->id
                );
                $job->increment('completed_slots');
                $job->increment('completed_slots');

                $submission->update([
                    'status' => 'approved',
                    'admin_feedback' => 'বাল্ক ভেরিফিকেশন ও অনুমোদন সম্পন্ন।',
                    'reviewed_by' => Auth::id(),
                    'reviewed_at' => now(),
                ]);
            });

            app(\App\Services\PushNotificationService::class)->notifyStudent(
                $submission->user_id,
                'submission_updates',
                'টাস্ক submission অনুমোদিত',
                'আপনার "' . $submission->job->title . '" কাজের প্রুফ অনুমোদিত হয়েছে এবং reward wallet-এ জমা হয়েছে।',
                route('student.submissions'),
            );
            $approvedCount++;
        }

        $msg = "একসাথে {$approvedCount} টি সাবমিশন সফলভাবে অনুমোদন ও রিওয়ার্ড পেআউট করা হয়েছে!";
        if ($skippedCount > 0) {
            $msg .= " ({$skippedCount} টি সাবমিশনে ইউজার বা টাস্ক না থাকায় বাদ দেওয়া হয়েছে)";
        }

        return back()->with('success', $msg);
    }

    public function reject(Request $request, int $id)
    {
        $request->validate([
            'admin_feedback' => 'required|string|max:500',
        ]);

        $submission = JobSubmission::with(['job', 'user.wallet'])->findOrFail($id);

        if ($submission->status === 'approved') {
            return back()->with('error', 'অনুমোদিত সাবমিশন বাতিল করা যাবে না।');
        }

        $wasPending = $submission->status === 'pending';
        $submission->update([
            'status' => 'rejected',
            'admin_feedback' => $request->admin_feedback,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        if ($wasPending) {
            app(\App\Services\PushNotificationService::class)->notifyStudent(
                $submission->user_id,
                'submission_updates',
                'টাস্ক submission-এ update',
                'আপনার "' . ($submission->job?->title ?? 'মাইক্রো জব') . '" কাজের submission-এ admin feedback দেওয়া হয়েছে।',
                route('student.submissions'),
            );
        }

        return back()->with('success', 'সাবমিশন #' . $submission->id . ' বাতিল করা হয়েছে এবং ফিডব্যাক সংরক্ষণ করা হয়েছে।');
    }

    public function destroy(int $id)
    {
        $submission = JobSubmission::findOrFail($id);

        // Delete deliverables from Cloudinary and local storage
        \App\Services\CloudStorageService::deleteSubmissionFiles($submission);

        $submission->delete();

        return back()->with('success', 'সাবমিশন রেকর্ড #' . $id . ' এবং সংশ্লিষ্ট ক্লাউড/লোকাল ফাইলসমূহ সফলভাবে মুছে ফেলা হয়েছে।');
    }

    /**
     * Download or stream student deliverable file with original filename and binary headers.
     */
    public function download(int $id)
    {
        $submission = JobSubmission::findOrFail($id);

        return \App\Services\CloudStorageService::downloadDeliverable($submission);
    }
}
