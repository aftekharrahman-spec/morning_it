<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminManagerController extends Controller
{
    public function index()
    {
        $managers = User::where('role', 'manager')
            ->latest()
            ->paginate(15);

        return view('admin.managers.index', compact('managers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? '01700000000',
            'password' => Hash::make($validated['password']),
            'role' => 'manager',
            'is_active' => true,
        ]);

        return redirect()->route('admin.managers.index')
            ->with('success', 'নতুন ম্যানেজার অ্যাকাউন্ট সফলভাবে তৈরি হয়েছে! ম্যানেজার এখন লগইন করে টাস্ক, ক্লাস ও প্রুফ রিভিউ করতে পারবেন।');
    }

    public function toggleActive($id)
    {
        $manager = User::where('role', 'manager')->findOrFail($id);
        $manager->is_active = !$manager->is_active;
        $manager->save();

        $status = $manager->is_active ? 'অ্যাক্টিভ' : 'নিষ্ক্রিয়';
        return redirect()->back()->with('success', "ম্যানেজার অ্যাকাউন্ট সফলভাবে {$status} করা হয়েছে!");
    }

    public function destroy($id)
    {
        $manager = User::where('role', 'manager')->findOrFail($id);
        $manager->delete();

        return redirect()->back()->with('success', 'ম্যানেজার অ্যাকাউন্ট সফলভাবে মুছে ফেলা হয়েছে!');
    }
}
