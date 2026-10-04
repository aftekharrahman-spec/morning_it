<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Course;
use App\Models\Enrollment;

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
     * Show form to manually create a new student account (without requiring NID).
     */
    public function create()
    {
        $courses = rescue(function () {
            return Course::where('is_published', true)
                ->orWhere('status', 'published')
                ->orderBy('title', 'asc')
                ->get(['id', 'title', 'price']);
        }, collect());

        return view('admin.students.create', compact('courses'));
    }

    /**
     * Store newly created student account with instant full access.
     */
    public function store(Request $request)
    {
        // 1. Phone / WhatsApp normalization
        $rawPhone = trim($request->input('phone', $request->input('whatsapp', '')));
        $cleanNumber = preg_replace('/[^0-9+]/', '', $rawPhone);

        if (!str_starts_with($cleanNumber, '+')) {
            if (str_starts_with($cleanNumber, '880')) {
                $cleanNumber = '+' . $cleanNumber;
            } elseif (str_starts_with($cleanNumber, '01')) {
                $cleanNumber = '+880' . substr($cleanNumber, 1);
            } elseif (str_starts_with($cleanNumber, '1') && strlen($cleanNumber) === 10) {
                $cleanNumber = '+880' . $cleanNumber;
            } else {
                $cleanNumber = '+880' . ltrim($cleanNumber, '0');
            }
        }

        // 2. Email handling: if empty, auto-generate deterministic unique email
        $inputEmail = trim($request->input('email', ''));
        if (empty($inputEmail)) {
            $numericPhone = preg_replace('/[^0-9]/', '', $cleanNumber);
            $inputEmail = 'student.' . $numericPhone . '@morning-it.com';
        }

        // 3. Password handling: if empty, auto-generate readable password
        $plainPassword = trim($request->input('password', ''));
        if (empty($plainPassword)) {
            $plainPassword = 'Mit#' . rand(10000, 99999);
        }

        // Merge normalized values into request for validation
        $request->merge([
            'phone' => $cleanNumber,
            'whatsapp' => $cleanNumber,
            'email' => $inputEmail,
            'password' => $plainPassword,
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => [
                'required',
                'string',
                'regex:/^\+[1-9][0-9]{8,14}$/',
                'unique:users,phone',
                'unique:users,whatsapp',
            ],
            'password' => 'required|string|min:6',
            'dob' => 'nullable|string|max:50',
            'course_id' => 'nullable|exists:courses,id',
            'initial_balance' => 'nullable|numeric|min:0|max:50000',
        ], [
            'name.required' => 'শিক্ষার্থীর পুরো নাম লিখুন।',
            'email.required' => 'ইমেইল এড্রেস প্রদান করুন।',
            'email.unique' => 'এই ইমেইল এড্রেস দিয়ে ইতিমধ্যে একটি অ্যাকাউন্ট তৈরি করা হয়েছে।',
            'phone.required' => 'মোবাইল বা হোয়াটসঅ্যাপ নাম্বার আবশ্যক।',
            'phone.regex' => 'সঠিক মোবাইল নাম্বার দিন (যেমন: 017XXXXXXXX)।',
            'phone.unique' => 'এই মোবাইল বা হোয়াটসঅ্যাপ নাম্বার দিয়ে ইতিমধ্যে একটি অ্যাকাউন্ট রয়েছে।',
            'password.required' => 'পাসওয়ার্ড প্রদান করুন।',
            'password.min' => 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।',
        ]);

        $isInstantAccess = $request->boolean('instant_access', true);

        $user = DB::transaction(function () use ($request, $cleanNumber, $inputEmail, $plainPassword, $isInstantAccess) {
            $student = User::create([
                'name' => trim($request->name),
                'email' => strtolower($inputEmail),
                'phone' => $cleanNumber,
                'whatsapp' => $cleanNumber,
                'dob' => $request->input('dob') ?: null,
                'role' => 'student',
                'password' => Hash::make($plainPassword),
                'is_active' => true,
                'is_approved' => $isInstantAccess,
                'is_verified' => $isInstantAccess,
                'verified_at' => $isInstantAccess ? now() : null,
                'is_nid_verified' => false,
                'nid_verified_at' => null,
                'nid_number' => null,
                'nid_pin' => null,
            ]);

            // Initialize Student Wallet
            $wallet = $student->getOrCreateWallet();
            if ($request->filled('initial_balance') && (float)$request->initial_balance > 0) {
                $wallet->increment('balance', (float)$request->initial_balance);
            }

            // Generate unique affiliate referral code
            $student->getOrCreateAffiliateCode();

            // Optional direct course enrollment
            if ($request->filled('course_id')) {
                $course = Course::find($request->course_id);
                if ($course) {
                    Enrollment::create([
                        'course_id' => $course->id,
                        'user_id' => $student->id,
                        'name' => $student->name,
                        'email' => $student->email,
                        'phone' => $student->phone,
                        'payment_method' => 'admin_direct',
                        'transaction_id' => 'ADMIN-' . strtoupper(Str::random(8)),
                        'amount' => 0.00,
                        'status' => 'approved',
                        'notes' => 'অ্যাডমিন কর্তৃক অ্যাকাউন্ট তৈরির সময় সরাসরি কোর্সে যুক্ত করা হয়েছে।',
                    ]);
                }
            }

            // Auto-link any existing orphan enrollments matching email or phone
            $rawDigits = preg_replace('/[^0-9]/', '', $cleanNumber);
            $localDigits = str_starts_with($rawDigits, '880') ? '0' . substr($rawDigits, 3) : $rawDigits;
            Enrollment::where(function ($q) use ($student, $cleanNumber, $localDigits) {
                $q->where('email', $student->email)
                  ->orWhere('phone', $cleanNumber)
                  ->orWhere('phone', $localDigits);
            })->whereNull('user_id')->update(['user_id' => $student->id]);

            return $student;
        });

        // Store credentials in session flash to display in modal
        session()->flash('new_student_credentials', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'whatsapp' => $user->whatsapp,
            'password' => $plainPassword,
            'is_approved' => (bool)$user->is_approved,
            'clean_whatsapp' => preg_replace('/[^0-9]/', '', $user->whatsapp),
            'login_url' => route('login'),
            'login_as_url' => route('admin.students.login-as', $user->id),
        ]);

        return redirect()->route('admin.students.index')->with('success', "🎉 শিক্ষার্থী {$user->name}-এর অ্যাকাউন্ট সফলভাবে তৈরি ও সক্রিয় করা হয়েছে!");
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

