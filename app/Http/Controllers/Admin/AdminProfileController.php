<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminProfileController extends Controller
{
    /**
     * Show dedicated Admin / Staff Change Password & Security Form
     */
    public function showPasswordForm()
    {
        return view('admin.security.password', [
            'user' => auth()->user(),
        ]);
    }

    /**
     * Update authenticated Admin / Staff password after verifying current password
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'অনুগ্রহ করে আপনার বর্তমান পাসওয়ার্ড লিখুন।',
            'current_password.current_password' => 'বর্তমান পাসওয়ার্ডটি সঠিক নয়। অনুগ্রহ করে সঠিক পাসওয়ার্ড দিন।',
            'password.required' => 'নতুন পাসওয়ার্ড লিখুন।',
            'password.min' => 'নতুন পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের হতে হবে।',
            'password.confirmed' => 'নতুন পাসওয়ার্ড এবং কনফার্ম পাসওয়ার্ড মিলছে না।',
            'password.different' => 'নতুন পাসওয়ার্ডটি অবশ্যই বর্তমান পাসওয়ার্ড থেকে আলাদা হতে হবে।',
        ]);

        $user = $request->user();

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ])->save();

        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        return redirect()->route('admin.password.edit')
            ->with('success', 'আপনার অ্যাডমিন অ্যাকাউন্টের পাসওয়ার্ড সফলভাবে পরিবর্তন করা হয়েছে!');
    }
    /**
     * Update Admin / Staff Profile Info & Avatar
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'headline' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
            'current_password' => 'nullable|string',
            'new_password' => 'nullable|string|min:6|confirmed',
        ]);

        // 1. Handle Avatar File Upload
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            
            $inspection = \App\Services\SecurityUploadService::inspectUploadedFile(
                $file,
                ['jpeg', 'png', 'jpg', 'webp', 'gif']
            );

            if (!$inspection['safe']) {
                return back()->with('error', $inspection['error'])->withInput();
            }

            $uploadPath = public_path('uploads/avatars');
            if (!File::isDirectory($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true, true);
            }

            // Delete old avatar if custom uploaded
            if ($user->avatar && str_starts_with($user->avatar, '/uploads/avatars/') && File::exists(public_path(ltrim($user->avatar, '/')))) {
                @File::delete(public_path(ltrim($user->avatar, '/')));
            }

            $filename = 'avatar_' . $user->id . '_' . time() . '.' . $inspection['extension'];
            $file->move($uploadPath, $filename);
            $user->avatar = '/uploads/avatars/' . $filename;
        }

        // 2. Update Profile Fields
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('phone')) {
            $user->phone = $request->phone;
        }
        $user->whatsapp = $request->whatsapp;
        $user->headline = $request->headline;
        $user->bio = $request->bio;

        // 3. Handle Password Change (Strict Authentication Check)
        if ($request->filled('new_password')) {
            if (!$request->filled('current_password') || !Hash::check($request->current_password, $user->password)) {
                return back()->with('error', 'আপনার বর্তমান পাসওয়ার্ডটি সঠিক নয়। নতুন পাসওয়ার্ড সেট করতে বর্তমান পাসওয়ার্ড সঠিকভাবে প্রদান করা আবশ্যক।');
            }
            $user->password = Hash::make($request->new_password);
            $user->remember_token = Str::random(60);
        }

        $user->save();

        return back()->with('success', 'আপনার প্রোফাইল ছবি ও তথ্য সফলভাবে আপডেট করা হয়েছে!');
    }
}
