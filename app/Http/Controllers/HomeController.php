<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\LiveClass;
use App\Models\Seminar;
use App\Models\MicroJob;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Notice;
use App\Models\BlogPost;
use App\Models\AgencyService;

class HomeController extends Controller
{
    public function index()
    {
        $courses = Course::with('instructor')->get();

        $activeLiveClass = Seminar::active()->where('is_live', true)
            ->orderBy('sort_order')
            ->orderBy('start_at', 'asc')
            ->first();

        // Primary Source: Admin-managed active Seminars (live + featured + upcoming first, falling back to LiveClass only if empty)
        $upcomingLiveClasses = Seminar::active()
            ->where(function ($q) {
                $q->where('is_live', true)
                  ->orWhere('end_at', '>=', now())
                  ->orWhere('start_at', '>=', now()->subDay());
            })
            ->ordered()
            ->take(6)
            ->get();

        if ($upcomingLiveClasses->isEmpty()) {
            $upcomingLiveClasses = Seminar::active()->ordered()->take(6)->get();
        }

        if ($upcomingLiveClasses->isEmpty() && Seminar::count() === 0) {
            $upcomingLiveClasses = LiveClass::orderBy('is_live', 'desc')
                ->orderBy('start_at', 'asc')
                ->take(6)
                ->get();
        }

        if (!$activeLiveClass && Seminar::count() === 0) {
            $activeLiveClass = LiveClass::where('is_live', true)
                ->orWhere(function ($q) {
                    $q->where('start_at', '<=', now())
                      ->where('end_at', '>=', now());
                })
                ->orderBy('start_at', 'asc')
                ->first();
        }

        $recentNotices = Notice::orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        $testimonials = Testimonial::where('is_featured', true)->take(6)->get();

        $instructors = User::whereIn('role', ['instructor', 'admin'])->take(5)->get();

        $latestBlogPosts = BlogPost::where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $agencyServices = AgencyService::where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->get();

        // Institutional Key Metrics
        $stats = [
            'total_students' => '2,850+',
            'freelance_success' => '94.6%',
            'agency_projects' => '180+',
            'regional_batches' => '12+',
        ];

        return view('pages.home', compact(
            'courses',
            'activeLiveClass',
            'upcomingLiveClasses',
            'recentNotices',
            'testimonials',
            'instructors',
            'stats',
            'latestBlogPosts',
            'agencyServices'
        ));
    }
}
