<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // 1. Must be logged in and either Admin or Manager
        if (!$user || (!$user->isAdmin() && !$user->isManager())) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['error' => 'Unauthorized. Admin or Manager privileges required.'], 403);
            }
            return redirect()->route('login')->with('error', 'শুধুমাত্র অ্যাডমিন বা ম্যানেজার অ্যাকাউন্ট থেকে প্রবেশ করা সম্ভব।');
        }

        // 2. If user is a Manager, strictly restrict to: Tasks, Classes/Seminars, Task Submissions, and their own Profile/Password
        if ($user->isManager()) {
            $isPermitted = $request->routeIs(
                'admin.dashboard',
                'admin.live-classes.*',
                'admin.micro-jobs.*',
                'admin.submissions.*',
                'admin.password.*',
                'admin.profile.*'
            ) || $request->is(
                'admin/dashboard',
                'admin/live-classes*',
                'admin/micro-jobs*',
                'admin/submissions*',
                'admin/change-password*',
                'admin/profile*'
            );

            if (!$isPermitted) {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['error' => 'Forbidden. Managers can only manage tasks, seminars/classes, and task submissions.'], 403);
                }
                return redirect()->route('admin.dashboard')->with('error', 'ম্যানেজার হিসেবে আপনি শুধুমাত্র টাস্ক যোগ করা, ক্লাস যোগ করা এবং টাস্ক প্রুফ সাবমিশন চেক করার অনুমতিপ্রাপ্ত।');
            }
        }

        return $next($request);
    }
}
