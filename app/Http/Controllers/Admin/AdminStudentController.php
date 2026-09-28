<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Models\User;
use App\Models\Wallet;

class AdminStudentController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'student')->with('wallet');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active' || $request->status === 'approved') {
                $query->where('is_active', true)->where('is_approved', true);
            } elseif ($request->status === 'pending' || $request->status === 'inactive') {
                $query->where('is_active', true)->where('is_approved', false);
            } elseif ($request->status === 'suspended') {
                $query->where('is_active', false);
            }
        }

        $students = $query->latest()->paginate(15);

        // Calculate summary metrics for the header cards
        $stats = [
            'total' => User::where('role', 'student')->count(),
            'active' => User::where('role', 'student')->where('is_active', true)->where('is_approved', true)->count(),
            'pending' => User::where('role', 'student')->where('is_active', true)->where('is_approved', false)->count(),
            'suspended' => User::where('role', 'student')->where('is_active', false)->count(),
            'total_balance' => Wallet::sum('balance') ?? 0,
        ];

        return view('admin.students.index', compact('students', 'stats'));
    }

    /**
     * 1-Click Direct Impersonation: Login as Student
     */
    public function loginAsStudent(int $id)
    {
        $student = User::where('role', 'student')->findOrFail($id);

        // Store original admin information in session
        $adminUser = Auth::user();
        session()->put('impersonated_by_admin', $adminUser->id);
        session()->put('impersonated_admin_name', $adminUser->name);

        // Authenticate as student
        Auth::login($student);

        return redirect()->route('student.dashboard')->with('success', "✨ Logged into student account: {$student->name} (Admin Mode).");
    }

    /**
     * Manually approve a registered student
     */
    public function approve(int $id)
    {
        $student = User::where('role', 'student')->findOrFail($id);
        $student->is_approved = true;
        $student->is_active = true;
        $student->is_verified = true;
        $student->verified_at = now();
        $student->save();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "✅ শিক্ষার্থী {$student->name}-এর অ্যাকাউন্ট সফলভাবে অনুমোদন (Approved) করা হয়েছে! স্টুডেন্ট প্যানেলের সকল ফিচার এখন সক্রিয় ও আনলকড।",
                'student' => $student,
            ]);
        }

        return back()->with('success', "✅ শিক্ষার্থী {$student->name}-এর অ্যাকাউন্ট সফলভাবে অনুমোদন (Approved) করা হয়েছে! স্টুডেন্ট প্যানেলের সকল ফিচার এখন সক্রিয় ও আনলকড।");
    }

    public function toggleActive(int $id)
    {
        $student = User::where('role', 'student')->findOrFail($id);
        $student->is_active = !$student->is_active;
        $student->save();

        $status = $student->is_active ? 'সক্রিয় (Reactivated)' : 'স্থগিত (Suspended)';
        return back()->with('success', "শিক্ষার্থী {$student->name}-এর অ্যাকাউন্ট {$status} করা হয়েছে।");
    }

    public function updatePassword(Request $request, int $id)
    {
        $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ], [
            'password.required' => 'নতুন পাসওয়ার্ড প্রদান করুন।',
            'password.min' => 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।',
            'password.confirmed' => 'পাসওয়ার্ড নিশ্চিতকরণ মেলেনি।',
        ]);

        $student = User::where('role', 'student')->findOrFail($id);
        $student->password = \Illuminate\Support\Facades\Hash::make($request->password);
        $student->save();

        return back()->with('success', "শিক্ষার্থী {$student->name}-এর পাসওয়ার্ড সফলভাবে পরিবর্তন ও রিসেট করা হয়েছে।");
    }

    public function destroy(int $id)
    {
        $student = User::where('role', 'student')->findOrFail($id);
        $student->delete();

        return back()->with('success', "Student account removed successfully.");
    }

    /**
     * API endpoint returning student NID verification details and secure image URLs for the Admin Modal.
     */
    public function showNidData(int $id)
    {
        $student = User::where('role', 'student')->findOrFail($id);

        $hasFront = false;
        if (!empty($student->nid_front_path)) {
            $fullFront = storage_path('app/' . $student->nid_front_path);
            $hasFront = File::exists($fullFront);
        }

        $hasBack = false;
        if (!empty($student->nid_back_path)) {
            $fullBack = storage_path('app/' . $student->nid_back_path);
            $hasBack = File::exists($fullBack);
        }

        return response()->json([
            'success' => true,
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'phone' => $student->whatsapp ?: ($student->phone ?? 'N/A'),
                'whatsapp' => $student->whatsapp,
                'nid_number' => $student->nid_number,
                'nid_pin' => $student->nid_pin,
                'nid_dob' => $student->nid_dob ?: $student->dob,
                'dob' => $student->dob,
                'is_nid_verified' => (bool)$student->is_nid_verified,
                'is_approved' => (bool)$student->is_approved,
                'is_active' => (bool)$student->is_active,
                'nid_verified_at' => $student->nid_verified_at ? $student->nid_verified_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') : ($student->verified_at ? $student->verified_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') : null),
                'created_at' => $student->created_at ? $student->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') : null,
                'has_front' => $hasFront,
                'has_back' => $hasBack,
                'front_url' => $hasFront ? route('admin.students.nid-document', ['id' => $student->id, 'side' => 'front']) : null,
                'back_url' => $hasBack ? route('admin.students.nid-document', ['id' => $student->id, 'side' => 'back']) : null,
            ],
        ]);
    }

    /**
     * Securely stream private NID document images to authenticated administrators.
     * Prevents public access to sensitive government ID cards while enabling browser caching.
     */
    public function viewNidDocument(int $id, string $side)
    {
        $student = User::where('role', 'student')->findOrFail($id);

        if (!in_array($side, ['front', 'back'])) {
            abort(404, 'Invalid document side.');
        }

        $relativePath = ($side === 'front') ? $student->nid_front_path : $student->nid_back_path;

        if (empty($relativePath)) {
            abort(404, 'NID card image not found for this student.');
        }

        $fullPath = storage_path('app/' . $relativePath);

        // Security check: ensure path is within storage/app
        $realPath = realpath($fullPath);
        $allowedBase = realpath(storage_path('app'));

        if (!$realPath || !str_starts_with($realPath, $allowedBase) || !File::exists($realPath)) {
            abort(404, 'NID card document file not found.');
        }

        // Return file with private caching
        return response()->file($realPath, [
            'Cache-Control' => 'private, max-age=86400, must-revalidate',
            'Content-Disposition' => 'inline; filename="' . basename($realPath) . '"',
        ]);
    }
}

