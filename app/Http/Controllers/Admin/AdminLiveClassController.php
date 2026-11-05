<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LiveClass;
use App\Models\Course;

class AdminLiveClassController extends Controller
{
    public function index()
    {
        $classes = LiveClass::with('course')->orderBy('start_at', 'desc')->paginate(15);
        $courses = Course::all();
        return view('admin.live_classes.index', compact('classes', 'courses'));
    }

    public function store(Request $request)
    {
        $meetLink = $request->meet_link ?? $request->meeting_url ?? 'https://meet.google.com/mit-live-seminar';

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'instructor_name' => 'required|string|max:255',
            'topic_outline' => 'nullable|string',
            'platform' => 'nullable|string',
            'start_at' => 'required|date',
            'end_at' => 'nullable|date',
            'course_id' => 'nullable|exists:courses,id',
            'recording_url' => 'nullable|url|max:500',
        ]);

        $endAt = $request->end_at ?: \Carbon\Carbon::parse($request->start_at)->addHours(2);

        $liveClass = LiveClass::create([
            'title' => $request->title,
            'category' => $request->category,
            'instructor_name' => $request->instructor_name,
            'topic_outline' => $request->topic_outline ?? 'ফ্রি সেমিনার ও লাইভ ক্যারিয়ার গাইডলাইন সেশন।',
            'meet_link' => $meetLink,
            'platform' => $request->platform ?? 'Google Meet + Campus Lab',
            'start_at' => $request->start_at,
            'end_at' => $endAt,
            'course_id' => $request->course_id,
            'is_live' => $request->boolean('is_live'),
            'recording_url' => $request->recording_url,
        ]);

        if ($liveClass->is_live) {
            app(\App\Services\PushNotificationService::class)->notifyStudents(
                'live_class_updates',
                'লাইভ ক্লাস শুরু হয়েছে',
                $liveClass->title . ' এখন লাইভ।',
                route('student.live-classes'),
            );
        }

        return back()->with('success', 'ফ্রি সেমিনার সফলভাবে শিডিউল করা হয়েছে!');
    }

    public function updateLink(Request $request, int $id)
    {
        $request->validate([
            'meet_link' => 'required|url|max:500',
        ]);

        $liveClass = LiveClass::findOrFail($id);
        $liveClass->update([
            'meet_link' => $request->meet_link,
        ]);

        return back()->with('success', 'Google Meet / Zoom link updated instantly for "' . $liveClass->title . '"');
    }

    public function toggleLive(int $id)
    {
        $liveClass = LiveClass::findOrFail($id);
        $liveClass->is_live = !$liveClass->is_live;
        $liveClass->save();

        if ($liveClass->is_live) {
            app(\App\Services\PushNotificationService::class)->notifyStudents(
                'live_class_updates',
                'লাইভ ক্লাস শুরু হয়েছে',
                $liveClass->title . ' এখন লাইভ।',
                route('student.live-classes'),
            );
        }

        $statusText = $liveClass->is_live ? 'is now LIVE!' : 'is now offline.';
        return back()->with('success', 'Class "' . $liveClass->title . '" ' . $statusText);
    }

    public function destroy(int $id)
    {
        $liveClass = LiveClass::findOrFail($id);
        $liveClass->delete();

        return back()->with('success', 'Live class record deleted.');
    }
}
