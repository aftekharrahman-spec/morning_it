<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SiteSetting;

class AdminRoleController extends Controller
{
    /**
     * Define default system permission keys
     */
    public static function defaultPermissions(): array
    {
        return [
            'manager' => [
                'view_students' => true,
                'view_admissions' => true,
                'view_invoices' => false,
                'view_expenses' => false,
                'manage_live_classes' => true,
                'manage_tasks' => true,
                'review_task_proofs' => true,
                'view_payouts' => false,
                'manage_support_tickets' => true,
                'manage_newsletter' => false,
                'manage_cms' => false,
                'manage_payments' => false,
                'manage_smtp' => false,
            ],
            'instructor' => [
                'view_students' => true,
                'view_admissions' => false,
                'view_invoices' => false,
                'view_expenses' => false,
                'manage_live_classes' => true,
                'manage_tasks' => true,
                'review_task_proofs' => true,
                'view_payouts' => false,
                'manage_support_tickets' => true,
                'manage_newsletter' => false,
                'manage_cms' => false,
                'manage_payments' => false,
                'manage_smtp' => false,
            ],
        ];
    }

    /**
     * All controllable module permissions
     */
    public static function permissionModules(): array
    {
        return [
            'students' => [
                'key' => 'view_students',
                'label' => 'Students (শিক্ষার্থী তালিকা)',
                'description' => 'শিক্ষার্থীদের প্রোফাইল, তথ্য ও অ্যাকাউন্ট দেখা',
                'category' => 'Core Operations',
            ],
            'admissions' => [
                'key' => 'view_admissions',
                'label' => 'Admissions (কোর্স ভর্তি আবেদন)',
                'description' => 'কোর্স ভর্তি আবেদন দেখা ও অনুমোদন করা',
                'category' => 'Core Operations',
            ],
            'invoices' => [
                'key' => 'view_invoices',
                'label' => 'Invoices (ইনভয়েস ও রসিদ)',
                'description' => 'পেমেন্ট ইনভয়েস দেখা, তৈরি ও PDF ডাউনলোড করা',
                'category' => 'Financials',
            ],
            'expenses' => [
                'key' => 'view_expenses',
                'label' => 'Expenses (অফিস ও ল্যাব ব্যয়)',
                'description' => 'ব্যবসায়িক খরচ, ভাউচার ও আয়-ব্যয় খতিয়ান দেখা',
                'category' => 'Financials',
            ],
            'live_classes' => [
                'key' => 'manage_live_classes',
                'label' => 'Live Classes (ফ্রি সেমিনার ও ক্লাস)',
                'description' => 'লাইভ ক্লাস ও সেমিনার শিডিউল এবং লিংক পরিচালনা',
                'category' => 'Academic & Sessions',
            ],
            'tasks' => [
                'key' => 'manage_tasks',
                'label' => 'Micro Jobs (মাইক্রো জব)',
                'description' => 'নতুন মাইক্রো জব তৈরি, এডিট ও পরিচালনা',
                'category' => 'Core Operations',
            ],
            'task_proofs' => [
                'key' => 'review_task_proofs',
                'label' => 'Micro Job Proofs (মাইক্রো জব প্রুফ ও অনুমোদন)',
                'description' => 'শিক্ষার্থীদের জমা দেওয়া কাজের প্রুফ ও স্ক্রিনশট যাচাই ও অনুমোদন',
                'category' => 'Core Operations',
            ],
            'payouts' => [
                'key' => 'view_payouts',
                'label' => 'Payouts (পে-আউট উইথড্র রিকোয়েস্ট)',
                'description' => 'স্টুডেন্ট ওয়ালেট উইথড্র দেখা ও টাকা বিতরণ',
                'category' => 'Financials',
            ],
            'tickets' => [
                'key' => 'manage_support_tickets',
                'label' => 'Support Tickets (হেল্পডেস্ক ও টিকিট)',
                'description' => 'শিক্ষার্থীদের সাপোর্ট মেসেজ ও টিকেটের রিপ্লাই দেওয়া',
                'category' => 'Community & Support',
            ],
            'newsletter' => [
                'key' => 'manage_newsletter',
                'label' => 'Newsletter (নিউজলেটার ও ব্রডকাস্ট)',
                'description' => 'সাবস্ক্রাইবার দেখা ও মার্কেটিং ইমেইল পাঠানো',
                'category' => 'Marketing & System',
            ],
            'cms' => [
                'key' => 'manage_cms',
                'label' => 'Website Content (ওয়েবসাইট কন্টেন্ট)',
                'description' => 'ওয়েবসাইটের টেক্সট, ব্যানার ও ভিজ্যুয়াল এডিটিং',
                'category' => 'Marketing & System',
            ],
            'payments' => [
                'key' => 'manage_payments',
                'label' => 'Payment Gateway (পেমেন্ট গেটওয়ে)',
                'description' => 'UddoktaPay গেটওয়ে সেটিংস ও মার্চেন্ট কি পরিচালনা',
                'category' => 'System & Security',
            ],
            'smtp' => [
                'key' => 'manage_smtp',
                'label' => 'SMTP Settings (ইমেইল কনফিগারেশন)',
                'description' => 'Brevo ও সিস্টেম SMTP সেটিংস পরিচালনা',
                'category' => 'System & Security',
            ],
        ];
    }

    /**
     * Display Role Permission Matrix & Role Management Center
     */
    public function index(Request $request)
    {
        $modules = self::permissionModules();
        $defaults = self::defaultPermissions();

        $savedRaw = SiteSetting::get('role_permissions');
        $permissions = $savedRaw ? json_decode($savedRaw, true) : $defaults;

        // Fetch users for role assignment
        $query = User::query();
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        if ($request->filled('role_filter') && $request->role_filter !== 'all') {
            $query->where('role', $request->role_filter);
        }

        $users = $query->latest()->paginate(15);
        $roleCounts = [
            'admin' => User::where('role', 'admin')->count(),
            'manager' => User::where('role', 'manager')->count(),
            'instructor' => User::where('role', 'instructor')->count(),
            'student' => User::where('role', 'student')->count(),
        ];

        return view('admin.roles.index', compact('modules', 'permissions', 'users', 'roleCounts'));
    }

    /**
     * Update Role Permissions Matrix (Tick / Untick Access Boundaries)
     */
    public function updatePermissions(Request $request)
    {
        $submitted = $request->input('permissions', []);
        
        $roles = ['manager', 'instructor'];
        $matrix = [];
        $modules = self::permissionModules();

        foreach ($roles as $role) {
            $matrix[$role] = [];
            foreach ($modules as $mod) {
                $matrix[$role][$mod['key']] = isset($submitted[$role][$mod['key']]) && $submitted[$role][$mod['key']] == '1';
            }
        }

        SiteSetting::set('role_permissions', json_encode($matrix), 'security');

        return back()->with('success', 'রোল পারমিশন সফলভাবে আপডেট করা হয়েছে! এখন টিক চিহ্ন অনুযায়ী প্রতিটি রোলের অ্যাক্সেস নিয়ন্ত্রিত হবে।');
    }

    /**
     * Assign / Change a User's Role directly
     */
    public function assignUserRole(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|in:admin,manager,instructor,student',
        ]);

        $user = User::findOrFail($request->user_id);
        
        // Prevent demoting the master super admin (ID 1)
        if ($user->id === 1 && $request->role !== 'admin') {
            return back()->with('error', 'মূল সুপার অ্যাডমিন (Zakir Hossain)-এর রোল পরিবর্তন করা যাবে না।');
        }

        $oldRole = $user->role;
        $user->update(['role' => $request->role]);

        return back()->with('success', "ব্যবহারকারী '{$user->name}'-এর রোল '{$oldRole}' থেকে '{$request->role}' হিসেবে সফলভাবে আপডেট করা হয়েছে!");
    }
}
