<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminTeacherController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'all'); // 'all', 'pending', 'approved'
        $query = User::where('role', 'instructor')->latest();

        if ($status === 'pending') {
            $query->where('is_approved', false);
        } elseif ($status === 'approved') {
            $query->where('is_approved', true);
        }

        $teachers = $query->paginate(15)->appends(['status' => $status]);
        $pendingCount = User::where('role', 'instructor')->where('is_approved', false)->count();
        $approvedCount = User::where('role', 'instructor')->where('is_approved', true)->count();
        $totalCount = User::where('role', 'instructor')->count();

        return view('admin.teachers.index', compact('teachers', 'status', 'pendingCount', 'approvedCount', 'totalCount'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users',
            'phone' => 'required|string|max:20|unique:users',
            'headline' => 'nullable|string|max:150',
            'bio' => 'nullable|string|max:1000',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'whatsapp' => $request->phone,
            'headline' => $request->headline ?? 'Senior Course Instructor & Mentor',
            'bio' => $request->bio,
            'role' => 'instructor',
            'password' => Hash::make($request->password),
            'is_active' => true,
            'is_approved' => true, // Admin manual creations are pre-approved
        ]);

        return back()->with('success', 'নতুন শিক্ষক/ইন্সট্রাক্টর সফলভাবে যুক্ত হয়েছে এবং অ্যাকাউন্টটি প্রি-অ্যাপ্রুভড হিসেবে সক্রিয় করা হয়েছে।');
    }

    public function approve(int $id)
    {
        $teacher = User::where('role', 'instructor')->findOrFail($id);
        $teacher->is_approved = true;
        $teacher->is_active = true;
        $teacher->save();

        return back()->with('success', "🎉 ইন্সট্রাক্টর '{$teacher->name}' এর আবেদন সফলভাবে অনুমোদিত (Approved) হয়েছে! তিনি এখন লগইন করে কোর্স তৈরি করতে পারবেন।");
    }

    public function reject(int $id)
    {
        $teacher = User::where('role', 'instructor')->findOrFail($id);
        $teacher->is_approved = false;
        $teacher->save();

        return back()->with('info', "ইন্সট্রাক্টর '{$teacher->name}' এর অনুমোদন প্রত্যাহার করা হয়েছে।");
    }

    public function toggleActive(int $id)
    {
        $teacher = User::where('role', 'instructor')->findOrFail($id);
        $teacher->is_active = !$teacher->is_active;
        $teacher->save();

        $status = $teacher->is_active ? 'সক্রিয় (Activated)' : 'স্থগিত (Suspended)';
        return back()->with('success', "ইন্সট্রাক্টর {$teacher->name} এর একাউন্ট স্ট্যাটাস {$status} করা হয়েছে।");
    }

    public function destroy(int $id)
    {
        $teacher = User::where('role', 'instructor')->findOrFail($id);
        $name = $teacher->name;
        $teacher->delete();

        return back()->with('success', "ইন্সট্রাক্টর '{$name}' এর একাউন্ট ও ডেটা সফলভাবে মুছে ফেলা হয়েছে।");
    }
}
