<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'name' => 'nullable|string|max:100',
        ]);

        $email = strtolower(trim($request->email));

        $subscriber = NewsletterSubscriber::where('email', $email)->first();

        if ($subscriber) {
            if (!$subscriber->is_active) {
                $subscriber->update(['is_active' => true]);
                $message = 'আপনার নিউজলেটার সাবস্ক্রিপশন পুনরায় চালু করা হয়েছে। ধন্যবাদ!';
            } else {
                $message = 'আপনি ইতিমধ্যে আমাদের নিউজলেটার তালিকায় যুক্ত আছেন। নতুন আপডেট শীঘ্রই পাবেন!';
            }

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'already' => true,
                ]);
            }

            return back()->with('success', $message);
        }

        // Create new subscriber
        $subscriber = NewsletterSubscriber::create([
            'email' => $email,
            'name' => $request->name,
            'ip_address' => $request->ip(),
            'is_active' => true,
        ]);

        // Send Welcome Email if SMTP is available
        try {
            Mail::send('emails.newsletter_welcome', ['email' => $email], function ($m) use ($email) {
                $m->to($email)
                  ->subject('Welcome to Morning-IT Newsletter!');
            });
        } catch (\Throwable $e) {
            Log::warning('Failed to send newsletter welcome email: ' . $e->getMessage());
        }

        $message = 'ধন্যবাদ! মর্নিং-আইটি নিউজলেটার সফলভাবে সাবস্ক্রাইব হয়েছে।';

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'already' => false,
            ]);
        }

        return back()->with('success', $message);
    }
}
