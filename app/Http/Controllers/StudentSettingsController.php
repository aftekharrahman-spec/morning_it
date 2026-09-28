<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class StudentSettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('student.settings', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $rawWhatsapp = trim($request->input('whatsapp', $request->input('phone', '')));
        
        if (preg_match('/[\s\.\,\-_]/', $rawWhatsapp)) {
            return back()->withErrors([
                'whatsapp' => 'হোয়াটসঅ্যাপ নাম্বারে কোনো ডট (.), স্পেস বা হাইফেন থাকা যাবে না।'
            ])->withInput();
        }

        $cleanNumber = preg_replace('/[^0-9+]/', '', $rawWhatsapp);
        if (!empty($cleanNumber) && !str_starts_with($cleanNumber, '+')) {
            if (str_starts_with($cleanNumber, '880')) {
                $cleanNumber = '+' . $cleanNumber;
            } elseif (str_starts_with($cleanNumber, '01')) {
                $cleanNumber = '+880' . substr($cleanNumber, 1);
            } else {
                $cleanNumber = '+' . $cleanNumber;
            }
        }

        $request->merge([
            'phone' => $cleanNumber ?: $user->phone,
            'whatsapp' => $cleanNumber ?: $user->whatsapp,
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:25|unique:users,phone,' . $user->id,
            'whatsapp' => 'nullable|string|max:25|unique:users,whatsapp,' . $user->id,
            'headline' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
        ]);

        $user->update($validated);

        return back()->with('success', 'প্রোফাইল ও হোয়াটসঅ্যাপ নাম্বার সফলভাবে আপডেট হয়েছে!');
    }

    public function updateAvatar(Request $request)
    {
        $user = Auth::user();

        // 1. If file uploaded
        if ($request->hasFile('avatar_file')) {
            $request->validate([
                'avatar_file' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            ]);

            $uploadDir = public_path('uploads/avatars');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0777, true, true);
            }

            $file = $request->file('avatar_file');
            $fileName = 'avatar_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);

            $user->update([
                'avatar' => 'uploads/avatars/' . $fileName
            ]);

            return back()->with('success', 'Profile photo uploaded successfully!');
        }

        // 2. If AI / Preset selected
        if ($request->filled('avatar_preset')) {
            $preset = $request->input('avatar_preset');
            $user->update([
                'avatar' => $preset
            ]);

            return back()->with('success', 'Avatar style updated successfully!');
        }

        return back()->with('error', 'Please choose a photo file or select an avatar style.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Your password has been changed successfully!');
    }
}
