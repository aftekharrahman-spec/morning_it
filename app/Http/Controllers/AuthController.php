<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Services\NidVerificationService;
use App\Services\AuditLoggerService;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isAdmin() || $user->isManager()) {
                return redirect()->route('admin.dashboard');
            }
            if ($user->isInstructor()) {
                return redirect()->route('instructor.dashboard');
            }
            return redirect()->route('student.wallet');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        // 1. If password was set via phpMyAdmin using MD5 function, verify and auto-upgrade to Bcrypt
        if ($user && strlen($user->password) === 32 && ctype_xdigit($user->password)) {
            if (md5($credentials['password']) === strtolower($user->password)) {
                $user->password = Hash::make($credentials['password']);
                $user->save();

                Auth::login($user, $request->filled('remember'));
                if ($request->hasSession()) {
                    $request->session()->regenerate();
                }

                if (!$user->is_active && !$user->isAdmin()) {
                    AuditLoggerService::logAuth('login_blocked', $user, $request, 'failed', 'Account suspended by admin');
                    Auth::logout();
                    return back()->withErrors([
                        'email' => 'আপনার অ্যাকাউন্টটি স্থগিত (Suspended) রয়েছে। অ্যাডমিনের সাথে যোগাযোগ করুন।',
                    ])->onlyInput('email');
                }

                if ($user->isInstructor() && !$user->is_approved) {
                    AuditLoggerService::logAuth('login_blocked', $user, $request, 'failed', 'Instructor account pending admin review');
                    Auth::logout();
                    return back()->withErrors([
                        'email' => 'আপনার ইন্সট্রাক্টর অ্যাকাউন্টটি অ্যাডমিন পর্যালোচনার অধীনে রয়েছে। অ্যাডমিন অনুমোদন (Approval) সম্পন্ন করলে আপনি ড্যাশবোর্ডে লগইন করতে পারবেন।',
                    ])->onlyInput('email');
                }

                AuditLoggerService::logAuth('login', $user, $request, 'success', 'Logged in successfully (MD5 auto-upgraded)');

                if ($user->isAdmin() || $user->isManager()) {
                    return redirect()->intended(route('admin.dashboard'));
                }

                if ($user->isInstructor()) {
                    return redirect()->intended(route('instructor.dashboard'));
                }

                return redirect()->intended(route('student.dashboard'));
            }
        }

        // 2. Standard Laravel attempt with safety catch for algorithm mismatches
        try {
            if (Auth::attempt($credentials, $request->filled('remember'))) {
                if ($request->hasSession()) {
                    $request->session()->regenerate();
                }

                $authUser = Auth::user();

                if (!$authUser->is_active && !$authUser->isAdmin()) {
                    AuditLoggerService::logAuth('login_blocked', $authUser, $request, 'failed', 'Account suspended by admin');
                    Auth::logout();
                    return back()->withErrors([
                        'email' => 'আপনার অ্যাকাউন্টটি স্থগিত (Suspended) রয়েছে। অ্যাডমিনের সাথে যোগাযোগ করুন।',
                    ])->onlyInput('email');
                }

                if ($authUser->isInstructor() && !$authUser->is_approved) {
                    AuditLoggerService::logAuth('login_blocked', $authUser, $request, 'failed', 'Instructor account pending admin review');
                    Auth::logout();
                    return back()->withErrors([
                        'email' => 'আপনার ইন্সট্রাক্টর অ্যাকাউন্টটি অ্যাডমিন পর্যালোচনার অধীনে রয়েছে। অ্যাডমিন অনুমোদন (Approval) সম্পন্ন করলে আপনি ড্যাশবোর্ডে লগইন করতে পারবেন।',
                    ])->onlyInput('email');
                }

                AuditLoggerService::logAuth('login', $authUser, $request, 'success', 'Logged in successfully');

                if ($authUser->isAdmin() || $authUser->isManager()) {
                    return redirect()->intended(route('admin.dashboard'));
                }

                if ($authUser->isInstructor()) {
                    return redirect()->intended(route('instructor.dashboard'));
                }

                return redirect()->intended(route('student.dashboard'));
            }
        } catch (\Throwable $e) {
            // Catches RuntimeException: This password does not use the Bcrypt algorithm
        }

        AuditLoggerService::logAuth('login_failed', $user, $request, 'failed', 'Invalid credentials attempt for: ' . ($credentials['email'] ?? ''));

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('student.wallet');
        }
        return view('auth.register');
    }

    public function verifyNid(Request $request)
    {
        if (function_exists('ini_set')) {
            @ini_set('max_execution_time', '180');
        }
        if (function_exists('set_time_limit')) {
            @set_time_limit(180);
        }

        $request->validate([
            'nid_front' => 'required|image|mimes:jpeg,png,jpg,webp|max:8192',
            'nid_back' => 'required|image|mimes:jpeg,png,jpg,webp|max:8192',
            'dob' => 'nullable|string|max:50',
        ], [
            'nid_front.required' => 'স্মার্ট এনআইডি কার্ডের সামনের অংশের ছবি আপলোড করুন।',
            'nid_front.image' => 'এনআইডি সামনের ছবিটি অবশ্যই একটি বৈধ ছবি (JPG/PNG/WEBP) হতে হবে।',
            'nid_back.required' => 'স্মার্ট এনআইডি কার্ডের পেছনের অংশের ছবি (PDF417 বারকোড) আপলোড করুন।',
            'nid_back.image' => 'এনআইডি পেছনের ছবিটি অবশ্যই একটি বৈধ ছবি হতে হবে।',
        ]);

        $res = NidVerificationService::verify(
            $request->file('nid_front'),
            $request->file('nid_back'),
            $request->input('dob'),
            $request->only(['client_name', 'client_nid', 'client_dob', 'client_pin'])
        );

        if (!$res['success']) {
            return response()->json([
                'success' => false,
                'status' => $res['status'] ?? 'REJECTED',
                'message' => $res['message'],
                'errors' => $res['errors'] ?? [],
                'result' => $res['result'] ?? null,
            ], 422);
        }

        $smartNid = $res['extracted_data']['smart_nid_no'] ?? null;
        $pinNo = $res['extracted_data']['pin_no'] ?? null;

        // Prevent duplicate NID registration
        if ($smartNid && User::where('nid_number', $smartNid)->exists()) {
            return response()->json([
                'success' => false,
                'status' => 'REJECTED (Duplicate NID)',
                'message' => "এই জাতীয় পরিচয়পত্র (NID: {$smartNid}) দিয়ে ইতিমধ্যে একটি অ্যাকাউন্ট নিবন্ধিত রয়েছে। অনুগ্রহ করে আপনার পূর্ববর্তী অ্যাকাউন্টে লগইন করুন।",
                'errors' => ['Duplicate NID card registration not permitted.'],
            ], 422);
        }

        if ($pinNo && User::where('nid_pin', $pinNo)->exists()) {
            return response()->json([
                'success' => false,
                'status' => 'REJECTED (Duplicate PIN)',
                'message' => "এই জাতীয় পরিচয়পত্র পিন (PIN: {$pinNo}) দিয়ে ইতিমধ্যে একটি অ্যাকাউন্ট নিবন্ধিত রয়েছে।",
                'errors' => ['Duplicate NID PIN registration not permitted.'],
            ], 422);
        }

        return response()->json([
            'success' => true,
            'status' => 'VERIFIED',
            'message' => 'স্মার্ট জাতীয় পরিচয়পত্র সফলভাবে যাচাই করা হয়েছে!',
            'extracted_data' => $res['extracted_data'],
            'verification_details' => $res['verification_details'],
            'verification_token' => $res['verification_token'],
        ]);
    }

    public function register(Request $request)
    {
        // 1. Mandatory Smart NID Verification Validation
        $nidToken = $request->input('nid_verification_token');
        $tokenData = null;

        if (!empty($nidToken)) {
            $tokenData = NidVerificationService::validateToken($nidToken);
            if (!$tokenData) {
                return back()->withErrors([
                    'nid' => 'এনআইডি ভেরিফিকেশন টোকেন অবৈধ বা মেয়াদোত্তীর্ণ। অনুগ্রহ করে পুনরায় এনআইডি কার্ড যাচাই করুন।'
                ])->withInput();
            }
        } elseif ($request->hasFile('nid_front') && $request->hasFile('nid_back')) {
            // Direct submission verification fallback
            $verifyRes = NidVerificationService::verify(
                $request->file('nid_front'),
                $request->file('nid_back'),
                $request->input('dob')
            );
            if (!$verifyRes['success']) {
                return back()->withErrors([
                    'nid' => $verifyRes['message']
                ])->withInput();
            }
            $tokenData = NidVerificationService::validateToken($verifyRes['verification_token']);
        } else {
            return back()->withErrors([
                'nid' => 'রেজিস্ট্রেশন সম্পন্ন করতে অবশ্যই আপনার স্মার্ট জাতীয় পরিচয়পত্র (NID) যাচাই করা আবশ্যক।'
            ])->withInput();
        }

        $nidExtracted = $tokenData['data'] ?? [];
        $smartNid = $nidExtracted['smart_nid_no'] ?? null;
        $pinNo = $nidExtracted['pin_no'] ?? null;
        $verifiedName = !empty($nidExtracted['name']) ? $nidExtracted['name'] : trim($request->name);
        $nidDob = $nidExtracted['dob'] ?? null;

        // Tri-Party Verification Enforcement
        // Rule: barcode_year === front_dob_year && barcode_year === form_birth_year
        $formBirthYear = NidVerificationService::extractBirthYear($request->input('dob'));
        $barcodeYear = $tokenData['barcode_year'] ?? ($nidExtracted['barcode_year'] ?? ($nidExtracted['birth_year'] ?? null));
        $frontDobYear = $tokenData['front_dob_year'] ?? ($nidExtracted['front_dob_year'] ?? null);

        if (!$formBirthYear) {
            return back()->withErrors([
                'dob' => 'সঠিক জন্ম তারিখ (Date of Birth) প্রদান করুন (যেমন: YYYY-MM-DD অথবা DD-MM-YYYY)।'
            ])->withInput();
        }

        if ($barcodeYear && $frontDobYear && ($barcodeYear !== $frontDobYear || $barcodeYear !== $formBirthYear)) {
            return back()->withErrors([
                'dob' => "REJECTED (DOB / Year mismatch): আপনার ফর্মের জন্ম সাল ({$formBirthYear}), স্মার্ট এনআইডি ফ্রন্ট কার্ড সাল ({$frontDobYear}) এবং বারকোড সাল ({$barcodeYear}) পরস্পরের সাথে মিলেনি।"
            ])->withInput();
        }

        // Strict Day, Month, Year Match with NID Document
        if ($nidDob && !NidVerificationService::doDobsMatch($request->input('dob'), $nidDob)) {
            return back()->withErrors([
                'dob' => "আপনার প্রদানকৃত জন্ম তারিখ (" . $request->input('dob') . ") যাচাইকৃত এনআইডি কার্ডের তথ্যের (" . $nidDob . ") সাথে মেলেনি। অনুগ্রহ করে এনআইডি অনুযায়ী সঠিক জন্ম তারিখ প্রদান করুন।"
            ])->withInput();
        }

        // Check for duplicate NID number in database
        if ($smartNid && User::where('nid_number', $smartNid)->exists()) {
            return back()->withErrors([
                'nid' => "এই জাতীয় পরিচয়পত্র (NID: {$smartNid}) দিয়ে ইতিমধ্যে একটি অ্যাকাউন্ট নিবন্ধিত রয়েছে।"
            ])->withInput();
        }

        if ($pinNo && User::where('nid_pin', $pinNo)->exists()) {
            return back()->withErrors([
                'nid' => "এই জাতীয় পরিচয়পত্র পিন (PIN: {$pinNo}) দিয়ে ইতিমধ্যে একটি অ্যাকাউন্ট নিবন্ধিত রয়েছে।"
            ])->withInput();
        }

        // Get raw WhatsApp / Phone input
        $rawWhatsapp = trim($request->input('whatsapp', $request->input('phone', '')));
        $countryCode = trim($request->input('country_code', '+880'));

        // Reject if contains whitespace or dots explicitly
        if (preg_match('/[\s\.\,\-_]/', $rawWhatsapp)) {
            return back()->withErrors([
                'whatsapp' => 'হোয়াটসঅ্যাপ নাম্বারে কোনো ডট (.), ফাঁকা স্থান (Space) বা হাইফেন (-) থাকা যাবে না। সম্পূর্ণ নাম্বার কান্ট্রি কোড সহ একসাথে লিখুন।'
            ])->withInput();
        }

        // Clean & normalize to standard international E.164 (+88017XXXXXXXX)
        $cleanNumber = preg_replace('/[^0-9+]/', '', $rawWhatsapp);
        
        if (!str_starts_with($cleanNumber, '+')) {
            if (str_starts_with($cleanNumber, '880')) {
                $cleanNumber = '+' . $cleanNumber;
            } elseif (str_starts_with($cleanNumber, '01')) {
                $cleanNumber = '+880' . substr($cleanNumber, 1);
            } elseif (str_starts_with($cleanNumber, '1') && strlen($cleanNumber) === 10) {
                $cleanNumber = '+880' . $cleanNumber;
            } else {
                $cleanPrefix = preg_replace('/[^0-9+]/', '', $countryCode);
                $cleanNumber = (str_starts_with($cleanPrefix, '+') ? $cleanPrefix : '+' . $cleanPrefix) . ltrim($cleanNumber, '0');
            }
        }

        // Merge normalized whatsapp & phone into request for validation
        $request->merge([
            'whatsapp' => $cleanNumber,
            'phone' => $cleanNumber,
            'name' => $verifiedName,
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'required|string|max:50',
            'email' => 'required|string|email|max:255|unique:users,email',
            'whatsapp' => [
                'required',
                'string',
                'regex:/^\+[1-9][0-9]{8,14}$/',
                'unique:users,phone',
                'unique:users,whatsapp',
            ],
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'শিক্ষার্থীর পুরো নাম লিখুন।',
            'dob.required' => 'জন্ম তারিখ (Date of Birth) প্রদান করা আবশ্যক।',
            'email.required' => 'ইমেইল এড্রেস প্রদান করুন।',
            'email.unique' => 'এই ইমেইল এড্রেস দিয়ে ইতিমধ্যে একটি অ্যাকাউন্ট রয়েছে।',
            'whatsapp.required' => 'হোয়াটসঅ্যাপ নাম্বার প্রদান করা আবশ্যক।',
            'whatsapp.regex' => 'সঠিক কান্ট্রি কোড সহ হোয়াটসঅ্যাপ নাম্বার দিন (যেমন: +8801700000000)। কোনো ডট বা ফাঁকা স্থান গ্রহণযোগ্য নয়।',
            'whatsapp.unique' => 'এই হোয়াটসঅ্যাপ / মোবাইল নাম্বার দিয়ে ইতিমধ্যে একটি অ্যাকাউন্ট তৈরি করা হয়েছে।',
            'password.required' => 'পাসওয়ার্ড প্রদান করুন।',
            'password.confirmed' => 'পাসওয়ার্ড কনফার্মেশন মিলেনি।',
            'password.min' => 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।',
        ]);

        // Detect Affiliate Referrer from Cookie, Session or Input
        $refCode = $request->input('ref_code') ?? session('affiliate_ref_code') ?? $request->cookie('mit_affiliate_ref');
        $referredById = null;
        if ($refCode) {
            $referrer = User::where('affiliate_code', strtoupper(trim($refCode)))->first();
            if ($referrer) {
                $referredById = $referrer->id;
            }
        }

        // Create Verified User
        $user = User::create([
            'name' => $verifiedName,
            'email' => $request->email,
            'phone' => $cleanNumber,
            'whatsapp' => $cleanNumber,
            'dob' => $tokenData['nid_dob_iso'] ?? $request->dob,
            'role' => 'student',
            'password' => Hash::make($request->password),
            'is_active' => true,
            'is_approved' => false, // Requires manual approval from Admin
            'is_verified' => false, // Manually verified by Admin upon reviewing NID
            'is_nid_verified' => true, // Automated Smart NID verification passed
            'verified_at' => null,
            'nid_verified_at' => now(),
            'referred_by' => $referredById,
            'nid_number' => $smartNid,
            'nid_pin' => $pinNo,
            'nid_dob' => $nidDob,
        ]);

        // Securely store NID card documents
        if (!empty($tokenData['front_temp']) && !empty($tokenData['back_temp'])) {
            $storedDocs = NidVerificationService::finalizeStorage(
                $tokenData['front_temp'],
                $tokenData['back_temp'],
                $user->id
            );
            $user->nid_front_path = $storedDocs['front_path'];
            $user->nid_back_path = $storedDocs['back_path'];
            $user->save();
        }

        // Generate unique affiliate code for new user
        $user->getOrCreateAffiliateCode();

        // Initialize wallet
        $user->getOrCreateWallet();

        // Connect any existing enrollment matched by email or phone
        $rawNumber = preg_replace('/[^0-9]/', '', $cleanNumber);
        $localNumber = str_starts_with($rawNumber, '880') ? '0' . substr($rawNumber, 3) : $rawNumber;

        \App\Models\Enrollment::where(function ($q) use ($user, $cleanNumber, $localNumber) {
            $q->where('email', $user->email)
              ->orWhere('phone', $cleanNumber)
              ->orWhere('phone', $localNumber);
        })->whereNull('user_id')->update(['user_id' => $user->id]);

        Auth::login($user);

        return redirect()->route('student.dashboard')->with('success', "🎉 স্বাগতম {$user->name}! আপনার স্মার্ট জাতীয় পরিচয়পত্র (NID) সফলভাবে যাচাই করা হয়েছে। আপনার অ্যাকাউন্টটি বর্তমানে অ্যাডমিন অনুমোদনের অপেক্ষায় রয়েছে। অ্যাডমিন অনুমোদন সম্পন্ন করলে সকল ফিচার সক্রিয় হবে।");
    }

    /**
     * Display Instructor Registration Form
     */
    public function showInstructorRegister()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isAdmin() || $user->isManager()) {
                return redirect()->route('admin.dashboard');
            }
            if ($user->isInstructor()) {
                return redirect()->route('instructor.dashboard');
            }
            return redirect()->route('student.dashboard');
        }
        return view('auth.instructor-register');
    }

    /**
     * Process Instructor Application & Registration
     */
    public function instructorRegister(Request $request)
    {
        $rawWhatsapp = trim($request->input('whatsapp', $request->input('phone', '')));
        $countryCode = trim($request->input('country_code', '+880'));

        if (preg_match('/[\s\.\,\-_]/', $rawWhatsapp)) {
            return back()->withErrors([
                'whatsapp' => 'মোবাইল / হোয়াটসঅ্যাপ নাম্বারে কোনো ডট (.), ফাঁকা স্থান (Space) বা হাইফেন (-) থাকা যাবে না।'
            ])->withInput();
        }

        $cleanNumber = preg_replace('/[^0-9+]/', '', $rawWhatsapp);
        if (!str_starts_with($cleanNumber, '+')) {
            if (str_starts_with($cleanNumber, '880')) {
                $cleanNumber = '+' . $cleanNumber;
            } elseif (str_starts_with($cleanNumber, '01')) {
                $cleanNumber = '+880' . substr($cleanNumber, 1);
            } elseif (str_starts_with($cleanNumber, '1') && strlen($cleanNumber) === 10) {
                $cleanNumber = '+880' . $cleanNumber;
            } else {
                $cleanPrefix = preg_replace('/[^0-9+]/', '', $countryCode);
                $cleanNumber = (str_starts_with($cleanPrefix, '+') ? $cleanPrefix : '+' . $cleanPrefix) . ltrim($cleanNumber, '0');
            }
        }

        $request->merge([
            'whatsapp' => $cleanNumber,
            'phone' => $cleanNumber,
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'whatsapp' => [
                'required',
                'string',
                'regex:/^\+[1-9][0-9]{8,14}$/',
                'unique:users,phone',
                'unique:users,whatsapp',
            ],
            'headline' => 'required|string|max:180',
            'bio' => 'required|string|min:20|max:2500',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'আপনার পূর্ণ নাম প্রদান করুন।',
            'email.required' => 'ইমেইল এড্রেস প্রদান করুন।',
            'email.unique' => 'এই ইমেইল এড্রেস দিয়ে ইতিমধ্যে একটি অ্যাকাউন্ট রয়েছে।',
            'whatsapp.required' => 'হোয়াটসঅ্যাপ বা মোবাইল নাম্বার প্রদান করা আবশ্যক।',
            'whatsapp.regex' => 'সঠিক কান্ট্রি কোড সহ নাম্বার প্রদান করুন (যেমন: +8801700000000)।',
            'whatsapp.unique' => 'এই নাম্বারটি ইতিমধ্যে ব্যবহার করা হয়েছে।',
            'headline.required' => 'আপনার প্রফেশনাল পদবী / দক্ষতা উল্লেখ করুন (যেমন: Senior Full-Stack Web Developer & Mentor)।',
            'bio.required' => 'আপনার শিক্ষকতা বা কাজের অভিজ্ঞতা ও বায়ো বিস্তারিত লিখুন।',
            'bio.min' => 'অভিজ্ঞতার বিবরণ কমপক্ষে ২০ অক্ষরের হতে হবে।',
            'password.required' => 'পাসওয়ার্ড প্রদান করুন।',
            'password.confirmed' => 'পাসওয়ার্ড কনফার্মেশন মিলেনি।',
            'password.min' => 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $cleanNumber,
            'whatsapp' => $cleanNumber,
            'headline' => $request->headline,
            'bio' => $request->bio,
            'role' => 'instructor',
            'password' => Hash::make($request->password),
            'is_active' => true,
            'is_approved' => false,
        ]);

        $user->getOrCreateAffiliateCode();
        $user->getOrCreateWallet();

        return redirect()->route('login')->with('success', '🎉 আপনার ইন্সট্রাক্টর আবেদনটি সফলভাবে জমা হয়েছে! মর্নিং-আইটি অ্যাডমিন প্যানেল থেকে পর্যালোচনা ও অনুমোদন (Approve) সম্পন্ন করার সাথে সাথে আপনি লগইন করে ড্যাশবোর্ডে কোর্স তৈরি করতে পারবেন।');
    }

    /**
     * Demo Fast-Login helper for instant evaluation
     */
    public function demoLogin(string $role)
    {
        if ($role === 'instructor') {
            $user = User::where('role', 'instructor')->where('is_approved', true)->first();
            if ($user) {
                Auth::login($user);
                return redirect()->route('instructor.dashboard');
            }
        }

        $email = $role === 'admin' ? 'admin@morning-it.com' : 'student@morning-it.com';
        $user = User::where('email', $email)->first();

        if ($user) {
            Auth::login($user);
            return $role === 'admin' ? redirect()->route('admin.dashboard') : redirect()->route('student.dashboard');
        }

        return redirect()->route('login')->with('error', 'Demo user not seeded yet. Please run database migrations.');
    }

    /**
     * Switch back to original Admin account from Student impersonation
     */
    public function returnToAdmin(Request $request)
    {
        if (session()->has('impersonated_by_admin')) {
            $adminId = session()->get('impersonated_by_admin');
            $admin = User::find($adminId);

            session()->forget(['impersonated_by_admin', 'impersonated_admin_name']);

            if ($admin && $admin->isAdmin()) {
                Auth::login($admin);
                return redirect()->route('admin.students.index')->with('success', '🛡️ Switched back to Admin Panel successfully.');
            }
        }

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            AuditLoggerService::logAuth('logout', $user, $request, 'info', 'User logged out successfully');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'You have been signed out.');
    }
}
