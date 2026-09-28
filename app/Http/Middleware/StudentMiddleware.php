<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StudentMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login')->with('info', 'Please sign in to access your student portal.');
        }

        // Check if account is suspended / inactive
        if (!$user->is_active && !$user->isAdmin()) {
            \Illuminate\Support\Facades\Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'আপনার একাউন্টটি বর্তমানে স্থগিত (Suspended) রয়েছে। বিস্তারিত তথ্যের জন্য অ্যাডমিনের সাথে যোগাযোগ করুন।');
        }

        // Gate sensitive student operational features if student is not approved yet
        if ($user->isStudent() && !$user->isApproved()) {
            $gatedRoutes = [
                'student.tasks',
                'student.live-classes',
                'student.wallet',
                'student.payout.request',
                'student.wallet.withdraw',
                'student.submissions',
            ];

            $currentRoute = $request->route()?->getName();
            if (in_array($currentRoute, $gatedRoutes)) {
                return redirect()->route('student.dashboard')->with('warning', 'আপনার অ্যাকাউন্টটি বর্তমানে অ্যাডমিন অনুমোদনের অপেক্ষায় রয়েছে। অ্যাডমিন অনুমোদন (Approve) করার পর লাইভ ক্লাস এবং মাইক্রো জব ফিচারসমূহ উন্মুক্ত হবে।');
            }
        }

        return $next($request);
    }
}
