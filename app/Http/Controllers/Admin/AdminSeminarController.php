<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seminar;

class AdminSeminarController extends Controller
{
    public function index()
    {
        $seminars = Seminar::orderBy('start_at', 'desc')->paginate(15);
        $totalSeminarsCount = Seminar::count();
        $liveNowCount = Seminar::where('is_live', true)->count();
        $upcomingCount = Seminar::where('start_at', '>=', now())->count();

        return view('admin.seminars.index', compact(
            'seminars',
            'totalSeminarsCount',
            'liveNowCount',
            'upcomingCount'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'speaker_name' => 'required|string|max:255',
            'platform' => 'required|string|max:100',
            'meet_link' => 'required|url|max:500',
            'start_at' => 'required|date',
            'end_at' => 'nullable|date',
            'topic_outline' => 'nullable|string',
            'recording_url' => 'nullable|url|max:500',
        ]);

        $endAt = $request->end_at ?: \Carbon\Carbon::parse($request->start_at)->addHours(2);

        Seminar::create([
            'title' => $request->title,
            'category' => $request->category,
            'speaker_name' => $request->speaker_name,
            'platform' => $request->platform,
            'meet_link' => $request->meet_link,
            'start_at' => $request->start_at,
            'end_at' => $endAt,
            'topic_outline' => $request->topic_outline ?? 'ফ্রি ক্যারিয়ার সেমিনার ও গাইডলাইন সেশন।',
            'recording_url' => $request->recording_url,
            'is_live' => $request->boolean('is_live'),
            'registered_count' => rand(15, 45),
        ]);

        return back()->with('success', 'ফ্রি সেমিনার সফলভাবে তৈরি ও পাবলিশ করা হয়েছে!');
    }

    public function updateLink(Request $request, int $id)
    {
        $request->validate([
            'meet_link' => 'required|url|max:500',
        ]);

        $seminar = Seminar::findOrFail($id);
        $seminar->update(['meet_link' => $request->meet_link]);

        return back()->with('success', '"' . $seminar->title . '" সেমিনারের লাইভ লিংক আপডেট করা হয়েছে।');
    }

    public function toggleLive(int $id)
    {
        $seminar = Seminar::findOrFail($id);
        $seminar->update(['is_live' => !$seminar->is_live]);

        $msg = $seminar->is_live ? 'সেমিনারটি এখন সরাসরি লাইভ ব্রডকাস্টিং হচ্ছে!' : 'সেমিনার লাইভ বন্ধ করা হয়েছে।';
        return back()->with('success', $msg);
    }

    public function destroy(int $id)
    {
        $seminar = Seminar::findOrFail($id);
        $seminar->delete();

        return back()->with('success', 'সেমিনার সফলভাবে মুছে ফেলা হয়েছে।');
    }
}
