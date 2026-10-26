<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class AdminProfileController extends Controller
{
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
        $user->phone = $request->phone;
        $user->whatsapp = $request->whatsapp;
        $user->headline = $request->headline;
        $user->bio = $request->bio;

        // 3. Handle Password Change (Strict Authentication Check)
        if ($request->filled('new_password')) {
            if (!$request->filled('current_password') || !Hash::check($request->current_password, $user->password)) {
                return back()->with('error', 'আপনার বর্তমান পাসওয়ার্ডটি সঠিক নয়। নতুন পাসওয়ার্ড সেট করতে বর্তমান পাসওয়ার্ড সঠিকভাবে প্রদান করা আবশ্যক।');
            }
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return back()->with('success', 'আপনার প্রোফাইল ছবি ও তথ্য সফলভাবে আপডেট করা হয়েছে!');
    }
}
