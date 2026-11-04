<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\LiveClass;
use App\Models\MicroJob;
use App\Models\JobSubmission;
use App\Models\Wallet;
use App\Models\PayoutRequest;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $wallet = $user->getOrCreateWallet();

        // Enrolled or Recommended Courses
        $enrolledCourses = rescue(fn() => Course::take(3)->get(), collect());

        // Batch Live Classes (Google Meet)
        $liveClasses = rescue(fn() => LiveClass::orderBy('start_at', 'asc')->take(5)->get(), collect());
        $nextLiveClass = rescue(fn() => LiveClass::where('start_at', '>=', now()->subHours(2))->orderBy('start_at', 'asc')->first(), null);

        // Practical Tasks / Micro Work
        $availableTasks = rescue(fn() => MicroJob::where('status', 'active')->latest()->take(6)->get(), collect());
        $mySubmissions = rescue(fn() => JobSubmission::where('user_id', $user->id)->with(['job', 'microJob'])->latest()->get(), collect());

        $completedCount = $mySubmissions->where('status', 'approved')->count();
        $pendingCount = $mySubmissions->where('status', 'pending')->count();
        $runningCount = count($availableTasks);
        $totalProjects = $completedCount + $pendingCount + $runningCount;

        // Payout Requests
        $payoutRequests = rescue(fn() => PayoutRequest::where('user_id', $user->id)->latest()->take(5)->get(), collect());

        // Student's Invoices & Payment Receipts
        $myInvoices = rescue(fn() => \App\Models\Invoice::where(function ($q) use ($user) {
            $q->where('user_id', $user->id);
            if (!empty($user->email)) {
                $q->orWhere('customer_email', $user->email);
            }
        })->latest()->get(), collect());

        // Admission & Enrollment Status
        $hasApprovedAdmission = $user->isApproved();
        $latestEnrollment = $user->getLatestEnrollment();
        $admissionStatus = $user->getAdmissionStatus(); // 'approved', 'pending', 'rejected', 'none'

        return view('student.dashboard', compact(
            'user',
            'wallet',
            'enrolledCourses',
            'liveClasses',
            'nextLiveClass',
            'availableTasks',
            'mySubmissions',
            'completedCount',
            'pendingCount',
            'runningCount',
            'totalProjects',
            'payoutRequests',
            'myInvoices',
            'hasApprovedAdmission',
            'latestEnrollment',
            'admissionStatus'
        ));
    }

    public function tasks(Request $request)
    {
        $user = Auth::user();

        if ($user->isStudent() && !$user->isApproved()) {
            return redirect()->route('student.dashboard')->with('warning', 'আপনার অ্যাকাউন্টটি বর্তমানে অ্যাডমিন অনুমোদনের অপেক্ষায় রয়েছে। অ্যাডমিন অনুমোদন (Approve) করার পর মাইক্রো জব ও টাস্ক উন্মুক্ত হবে।');
        }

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
            });

        // Category filter
        if ($request->filled('category') && $request->category !== 'all') {
            $cat = $request->category;
            $query->where(function ($q) use ($cat) {
                $q->where('category', $cat)
                  ->orWhere('job_type', $cat);
            });
        }

        // Search query
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('instructions', 'like', '%' . $request->search . '%');
            });
        }

        // Sorting
        $sort = $request->get('sort', 'newest');
        if ($sort === 'highest_reward') {
            $query->orderBy('reward_amount', 'desc');
        } elseif ($sort === 'slots_remaining') {
            $query->orderByRaw('(total_slots - completed_slots) desc');
        } else {
            $query->latest();
        }

        $tasks = $query->paginate(12)->withQueryString();
        $mySubmissions = JobSubmission::where('user_id', $user->id)->pluck('status', 'job_id')->toArray();
        
        $categories = [
            'all' => 'সকল কাজ (All Tasks)',
            'graphics_design' => '🎨 গ্রাফিক্স ডিজাইন (Graphics)',
            'video_editing' => '🎬 মোশন ও ভিডিও (Motion Video)',
            'facebook' => 'Facebook (Like & Follow)',
            'youtube' => 'YouTube (Subscribe & Watch)',
            'instagram' => '📸 Instagram Account Services',
            'linkedin' => '💼 LinkedIn Account Services',
            'account_signin' => '🔐 Account Sign-in Service',
            'app_install' => '📲 App Install Service',
            'review' => 'Google / App Reviews',
            'smm' => 'Social Media (Instagram/TikTok)',
            'seo' => 'SEO & Backlinks',
            'blog_read' => 'Blog Reading Timer',
        ];

        // Leaderboard: Top 5 Active Earners
        $topEarners = User::where('role', 'student')
            ->whereHas('jobSubmissions', function ($q) {
                $q->where('status', 'approved');
            })
            ->withCount(['jobSubmissions as approved_tasks_count' => function ($q) {
                $q->where('status', 'approved');
            }])
            ->orderBy('approved_tasks_count', 'desc')
            ->take(5)
            ->get();

        return view('student.tasks', compact('user', 'tasks', 'mySubmissions', 'categories', 'sort', 'topEarners'));
    }

    public function liveClasses()
    {
        $user = Auth::user();

        if ($user->isStudent() && !$user->isApproved()) {
            return redirect()->route('student.dashboard')->with('warning', 'আপনার অ্যাকাউন্টটি বর্তমানে অ্যাডমিন অনুমোদনের অপেক্ষায় রয়েছে। অ্যাডমিন অনুমোদন (Approve) করার পর লাইভ ক্লাসের গুগল মিট লিংক দেখতে পাবেন।');
        }

        $classes = LiveClass::orderBy('start_at', 'asc')->paginate(9);

        return view('student.live_classes', compact('user', 'classes'));
    }
}
