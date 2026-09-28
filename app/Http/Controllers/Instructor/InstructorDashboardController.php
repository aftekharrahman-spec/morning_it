<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Enrollment;

class InstructorDashboardController extends Controller
{
    /**
     * Display Instructor Dashboard Overview
     */
    public function index()
    {
        $user = auth()->user();

        $myCourses = Course::where('instructor_id', $user->id)->latest('id')->get();
        $totalCourses = $myCourses->count();
        $approvedCourses = $myCourses->where('status', 'approved')->count();
        $pendingCourses = $myCourses->where('status', 'pending')->count();
        $rejectedCourses = $myCourses->where('status', 'rejected')->count();

        $courseIds = $myCourses->pluck('id');
        $totalStudents = Enrollment::whereIn('course_id', $courseIds)->where('status', 'approved')->count();

        $recentCourses = $myCourses->take(5);

        return view('instructor.dashboard', compact(
            'user',
            'totalCourses',
            'approvedCourses',
            'pendingCourses',
            'rejectedCourses',
            'totalStudents',
            'recentCourses'
        ));
    }
}
