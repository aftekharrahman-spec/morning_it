<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;

class AdminCourseApprovalController extends Controller
{
    /**
     * List all courses with pending approval tabs
     */
    public function index(Request $request)
    {
        $status = $request->input('status', 'all'); // 'all', 'pending', 'approved', 'rejected'
        $query = Course::with('instructor')->latest('id');

        if ($status === 'pending') {
            $query->where('status', 'pending');
        } elseif ($status === 'approved') {
            $query->where('status', 'approved');
        } elseif ($status === 'rejected') {
            $query->where('status', 'rejected');
        }

        $courses = $query->paginate(12)->appends(['status' => $status]);

        $pendingCount = Course::where('status', 'pending')->count();
        $approvedCount = Course::where('status', 'approved')->count();
        $rejectedCount = Course::where('status', 'rejected')->count();
        $totalCount = Course::count();

        return view('admin.courses.index', compact(
            'courses',
            'status',
            'pendingCount',
            'approvedCount',
            'rejectedCount',
            'totalCount'
        ));
    }

    /**
     * Preview single course details with curriculum
     */
    public function preview(int $id)
    {
        $course = Course::with(['instructor', 'liveClasses'])->findOrFail($id);
        return view('admin.courses.preview', compact('course'));
    }

    /**
     * Approve course and make it live across platform
     */
    public function approve(int $id)
    {
        $course = Course::findOrFail($id);
        $course->status = 'approved';
        $course->is_published = true;
        $course->save();

        return back()->with('success', "🎉 '{$course->title}' কোর্সটি সফলভাবে অনুমোদিত (Approved) হয়েছে! এটি এখন মূল ওয়েবসাইটে ও স্টুডেন্টদের অ্যাফিলিয়েট প্যানেলে লাইভ প্রদর্শিত হচ্ছে।");
    }

    /**
     * Reject course with admin revision feedback
     */
    public function reject(Request $request, int $id)
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $course = Course::findOrFail($id);
        $course->status = 'rejected';
        $course->is_published = false;
        $course->admin_notes = $request->input('admin_notes', 'অ্যাডমিন পর্যালোচনায় কোর্সটিতে কিছু পরিমার্জন বা সংশোধন প্রয়োজন বলে চিহ্নিত করা হয়েছে।');
        $course->save();

        return back()->with('info', "কোর্সটি প্রত্যাখ্যাত (Rejected) হয়েছে এবং ইন্সট্রাক্টরের জন্য সংশোধনী বার্তা সংরক্ষণ করা হয়েছে।");
    }

    /**
     * Toggle featured badge
     */
    public function toggleFeatured(int $id)
    {
        $course = Course::findOrFail($id);
        $course->is_featured = !$course->is_featured;
        $course->save();

        $status = $course->is_featured ? 'ফিচার্ড (Featured)' : 'সাধারণ (Unfeatured)';
        return back()->with('success', "কোর্সটি {$status} করা হয়েছে।");
    }

    /**
     * Update enrolled/displayed student count for a course
     */
    public function updateStudents(Request $request, int $id)
    {
        $request->validate([
            'total_students' => 'required|integer|min:0|max:500000',
        ]);

        $course = Course::findOrFail($id);
        $course->update(['total_students' => (int) $request->total_students]);

        return back()->with('success', "কোর্স '{$course->title}'-এর শিক্ষার্থী সংখ্যা আপডেট করা হয়েছে (" . number_format($course->total_students) . ")।");
    }

    /**
     * Delete course
     */
    public function destroy(int $id)
    {
        $course = Course::findOrFail($id);
        $title = $course->title;
        $course->delete();

        return back()->with('success', "কোর্স '{$title}' সফলভাবে মুছে ফেলা হয়েছে।");
    }
}
