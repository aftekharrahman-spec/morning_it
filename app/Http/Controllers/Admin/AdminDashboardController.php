<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\MicroJob;
use App\Models\JobSubmission;
use App\Models\PayoutRequest;
use App\Models\LiveClass;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\NewsletterSubscriber;
use App\Models\SupportTicket;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = (float) Enrollment::where('status', 'approved')->sum('amount');
        $totalExpenses = (float) Expense::sum('amount');
        $netProfit = $totalRevenue - $totalExpenses;

        $stats = [
            'total_students' => User::where('role', 'student')->count(),
            'total_teachers' => User::where('role', 'instructor')->count(),
            'total_enrollments' => Enrollment::count(),
            'approved_enrollments' => Enrollment::where('status', 'approved')->count(),
            'pending_enrollments' => Enrollment::where('status', 'pending')->count(),
            'active_jobs' => MicroJob::where('status', 'active')->count(),
            'pending_submissions' => JobSubmission::where('status', 'pending')->count(),
            'approved_submissions' => JobSubmission::where('status', 'approved')->count(),
            'pending_payouts' => PayoutRequest::where('status', 'pending')->count(),
            'pending_payouts_amount' => (float) PayoutRequest::where('status', 'pending')->sum('amount'),
            'total_paid_out' => (float) PayoutRequest::where('status', 'approved')->sum('amount'),
            'total_revenue' => $totalRevenue,
            'total_expenses' => $totalExpenses,
            'net_profit' => $netProfit,
            'live_classes_today' => LiveClass::whereDate('start_at', today())->count(),
            'total_subscribers' => NewsletterSubscriber::count(),
            'open_tickets' => SupportTicket::where('status', 'open')->count(),
        ];

        // Recent Course Admissions
        $recentEnrollments = Enrollment::with('course')
            ->latest()
            ->take(6)
            ->get();

        // Pending Submissions
        $pendingSubmissions = JobSubmission::with(['job', 'user'])
            ->latest()
            ->take(6)
            ->get();

        // Pending Payouts
        $pendingPayouts = PayoutRequest::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // Recent Financial Expenses
        $recentExpenses = Expense::latest()->take(5)->get();

        // Recent Invoices
        $recentInvoices = Invoice::latest()->take(5)->get();

        // Recent Registered Students
        $recentStudents = User::where('role', 'student')->latest()->take(6)->get();

        // Live Classes & Seminars
        $liveClasses = LiveClass::orderBy('start_at', 'desc')->take(4)->get();

        // Active Micro Jobs
        $topMicroJobs = MicroJob::where('status', 'active')->latest()->take(4)->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentEnrollments',
            'pendingSubmissions',
            'pendingPayouts',
            'recentExpenses',
            'recentInvoices',
            'recentStudents',
            'liveClasses',
            'topMicroJobs'
        ));
    }
}
