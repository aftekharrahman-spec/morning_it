<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Enrollment;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $flagshipCourse = Course::where('status', 'approved')->where('is_featured', true)->first() 
                       ?? Course::where('slug', 'all-in-one-freelancing-course')->where('status', 'approved')->first() 
                       ?? Course::where('status', 'approved')->first();

        $category = $request->input('category', 'all');
        $query = Course::where('status', 'approved')->with(['instructor', 'enrollments'])->latest('id');

        if ($category !== 'all') {
            $query->where('category', $category);
        }

        $courses = $query->paginate(9)->appends(['category' => $category]);
        $totalAvailable = Course::where('status', 'approved')->count();

        // Get unique categories of all approved courses
        $categories = Course::where('status', 'approved')->pluck('category')->unique()->filter()->values();

        return view('pages.courses.index', compact(
            'courses',
            'totalAvailable',
            'flagshipCourse',
            'categories',
            'category'
        ));
    }

    public function show(string $slug)
    {
        $course = Course::where('slug', $slug)->where('status', 'approved')->with(['instructor', 'liveClasses'])->first() 
               ?? Course::where('status', 'approved')->firstOrFail();

        $relatedCourses = Course::where('status', 'approved')->where('id', '!=', $course->id)->take(3)->get();

        return view('pages.courses.show', compact('course', 'relatedCourses'));
    }

    public function enroll(Request $request, string $slug)
    {
        $course = Course::where('slug', $slug)->where('status', 'approved')->first() 
               ?? Course::where('status', 'approved')->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:100',
        ]);

        Enrollment::create([
            'course_id' => $course->id,
            'user_id' => auth()->id(),
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'payment_method' => $request->input('payment_method', 'bkash'),
            'transaction_id' => $request->input('transaction_id', 'TRX' . strtoupper(uniqid())),
            'amount' => $course->discount_price ?? $course->price,
            'status' => 'pending',
            'notes' => $request->input('notes', 'Admission application for ' . $course->title),
        ]);

        return back()->with('success', 'Registration application submitted for ' . $course->title . ' (৳ ' . number_format($course->discount_price ?? $course->price, 0) . ')! Our admissions team will verify your transaction and send your batch confirmation on WhatsApp.');
    }
}
