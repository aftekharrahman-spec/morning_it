<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Testimonial;
use App\Models\Course;
use App\Models\JobSubmission;
use App\Models\Wallet;

class PageController extends Controller
{
    public function about()
    {
        $instructors = User::whereIn('role', ['instructor', 'admin'])->get();
        return view('pages.about', compact('instructors'));
    }

    public function services()
    {
        $services = \App\Models\AgencyService::active()->get();
        return view('pages.services', compact('services'));
    }

    public function training()
    {
        $featuredCourseId = \App\Models\SiteSetting::get('training_featured_course_id', '1');
        $flagshipCourse = Course::find($featuredCourseId)
            ?: Course::where('price', '>=', 20000)->first()
            ?: Course::first();

        $allCourses = Course::approved()->orderBy('is_featured', 'desc')->orderBy('price', 'desc')->get();
        $reviews = \App\Models\PlatformReview::where('is_active', true)->orderBy('order', 'asc')->get();

        return view('pages.training', compact('flagshipCourse', 'allCourses', 'reviews'));
    }

    public function ourStudents()
    {
        return redirect()->route('home');
    }

    public function instructors()
    {
        $instructors = User::whereIn('role', ['instructor', 'admin'])->with('courses')->get();
        return view('pages.instructors', compact('instructors'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'required|string|max:20',
            'subject' => 'nullable|string|max:150',
            'company' => 'nullable|string|max:150',
            'service' => 'nullable|string|max:150',
            'message' => 'required|string|max:2000',
        ]);

        return back()->with('success', 'ধন্যবাদ! আপনার ইনকোয়ারি ও তথ্য সফলভাবে জমা হয়েছে। আমাদের এজেন্সি টিম খুব শীঘ্রই আপনার সাথে যোগাযোগ করবে।');
    }

    public function terms()
    {
        return view('pages.terms');
    }

    public function privacy()
    {
        return view('pages.privacy');
    }
}
