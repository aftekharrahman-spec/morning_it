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

        $request->validate([
            'proof_text' => 'nullable|string|max:2000',
            'proof_link' => 'nullable|url|max:500',
            'screenshot' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120', // 5MB max
        ]);

        if (empty($request->proof_text) && empty($request->proof_link) && !$request->hasFile('screenshot')) {
            return back()->with('error', 'দয়া করে প্রুফ হিসেবে টেক্সট বিবরণ, লিংক অথবা স্ক্রিনশটের মধ্যে অন্তত যেকোনো একটি প্রদান করুন।');
        }

        $screenshotPath = null;
        if ($request->hasFile('screenshot')) {
            $file = $request->file('screenshot');
            $filename = 'proof_' . $job->id . '_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('proofs', $filename, 'public');
            $screenshotPath = '/storage/' . $path;
        }

        JobSubmission::create([
            'job_id' => $job->id,
            'user_id' => $user->id,
            'proof_text' => $request->proof_text,
            'proof_link' => $request->proof_link,
            'screenshot_path' => $screenshotPath,
            'submitted_ip' => $request->ip(),
            'status' => 'pending',
        ]);

        return back()->with('success', 'আপনার কাজের প্রুফ সফলভাবে জমা হয়েছে! অ্যাডমিন/মেন্টর ভেরিফাই করলেই রিওয়ার্ড অ্যামাউন্ট আপনার ওয়ালেটে যুক্ত হবে।');
    }
}
