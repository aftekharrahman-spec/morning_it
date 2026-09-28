<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class InstructorMiddleware
{
    /**
     * Handle an incoming request for Instructor portal.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login')->with('info', 'ইন্সট্রাক্টর পোর্টালে প্রবেশ করতে প্রথমে আপনার অ্যাকাউন্টে লগইন করুন।');
        }

        // Allow Superadmin/Admin to preview and access instructor portal
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return $next($request);
        }

        // Ensure role is instructor
        if (!$user->isInstructor()) {
            return redirect()->route('dashboard')->with('error', 'এই সেকশনে শুধুমাত্র অনুমোদিত কোর্স ইন্সট্রাক্টরগণ প্রবেশ করতে পারবেন।');
        }

        // Check if account is suspended / inactive
        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'আপনার ইন্সট্রাক্টর একাউন্টটি বর্তমানে স্থগিত (Suspended) রয়েছে। বিস্তারিত তথ্যের জন্য অ্যাডমিনের সাথে যোগাযোগ করুন।');
        }

        // Enforce admin approval requirement
        if (!$user->is_approved) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('warning', 'আপনার ইন্সট্রাক্টর আবেদনটি বর্তমানে অ্যাডমিন পর্যালোচনার অধীনে রয়েছে। অ্যাডমিন অনুমোদন (Approve) সম্পন্ন করলে আপনি ড্যাশবোর্ডে প্রবেশ করে কোর্স তৈরি করতে পারবেন।');
        }

        return $next($request);
    }
}
