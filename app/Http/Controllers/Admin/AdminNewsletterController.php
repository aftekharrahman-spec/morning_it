<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use App\Models\NewsletterCampaign;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AdminNewsletterController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $subscribersQuery = NewsletterSubscriber::query();
        if ($search) {
            $subscribersQuery->where(function($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }
        $subscribers = $subscribersQuery->latest()->paginate(20)->withQueryString();

        $campaigns = NewsletterCampaign::with('sender')->latest()->take(15)->get();

        $stats = [
            'total_subscribers' => NewsletterSubscriber::count(),
            'active_subscribers' => NewsletterSubscriber::where('is_active', true)->count(),
            'registered_users' => User::whereNotNull('email')->count(),
            'total_reach' => collect(NewsletterSubscriber::where('is_active', true)->pluck('email'))
                                ->merge(User::whereNotNull('email')->pluck('email'))
                                ->unique()
                                ->count(),
        ];

        return view('admin.newsletter.index', compact('subscribers', 'campaigns', 'stats', 'search'));
    }

    public function toggle($id)
    {
        $subscriber = NewsletterSubscriber::findOrFail($id);
        $subscriber->update(['is_active' => !$subscriber->is_active]);

        return back()->with('success', 'সাবস্ক্রাইবার স্ট্যাটাস সফলভাবে পরিবর্তন করা হয়েছে।');
    }

    public function destroy($id)
    {
        $subscriber = NewsletterSubscriber::findOrFail($id);
        $subscriber->delete();

        return back()->with('success', 'সাবস্ক্রাইবার সফলভাবে ডিলিট করা হয়েছে।');
    }

    public function export()
    {
        $subscribers = NewsletterSubscriber::latest()->get();
        $csvHeader = ['ID', 'Email', 'Name', 'IP Address', 'Status', 'Subscribed At'];
        
        $callback = function() use ($subscribers, $csvHeader) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $csvHeader);

            foreach ($subscribers as $s) {
                fputcsv($file, [
                    $s->id,
                    $s->email,
                    $s->name ?? 'N/A',
                    $s->ip_address ?? 'N/A',
                    $s->is_active ? 'Active' : 'Inactive',
                    $s->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="morning_it_subscribers_' . date('Y-m-d') . '.csv"',
        ];

        return response()->stream($callback, 200, $headers);
    }

    public function sendBroadcast(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'target_group' => 'required|in:all_subscribers,all_users,both,custom',
            'custom_email' => 'nullable|required_if:target_group,custom|email',
            'content' => 'required|string',
        ]);

        $subject = $request->subject;
        $content = $request->content;
        $targetGroup = $request->target_group;

        $emails = collect();

        if ($targetGroup === 'custom') {
            $emails = collect([strtolower(trim($request->custom_email))]);
        } elseif ($targetGroup === 'all_subscribers') {
            $emails = NewsletterSubscriber::where('is_active', true)->pluck('email');
        } elseif ($targetGroup === 'all_users') {
            $emails = User::whereNotNull('email')->pluck('email');
        } elseif ($targetGroup === 'both') {
            $subEmails = NewsletterSubscriber::where('is_active', true)->pluck('email');
            $userEmails = User::whereNotNull('email')->pluck('email');
            $emails = $subEmails->merge($userEmails)->unique();
        }

        $emails = $emails->filter()->map(fn($e) => strtolower(trim($e)))->unique()->values();

        if ($emails->isEmpty()) {
            return back()->with('error', 'নির্ধারিত গ্রুপে কোনো সক্রিয় ইমেইল পাওয়া যায়নি।');
        }

        $successCount = 0;
        $failedCount = 0;

        foreach ($emails as $recipient) {
            try {
                Mail::send('emails.newsletter_broadcast', [
                    'subject' => $subject,
                    'content' => $content,
                    'email' => $recipient
                ], function ($m) use ($recipient, $subject) {
                    $m->to($recipient)
                      ->subject($subject);
                });
                $successCount++;
            } catch (\Throwable $e) {
                $failedCount++;
                Log::error("Newsletter broadcast failed for {$recipient}: " . $e->getMessage());
            }
        }

        NewsletterCampaign::create([
            'subject' => $subject,
            'target_group' => $targetGroup,
            'recipients_count' => $successCount,
            'content' => $content,
            'status' => $failedCount > 0 ? ($successCount > 0 ? 'partial' : 'failed') : 'sent',
            'sent_by' => auth()->id(),
        ]);

        if ($successCount > 0) {
            return back()->with('success', "নিউজলেটার সফলভাবে {$successCount} জন গ্রাহকের কাছে পাঠানো হয়েছে!" . ($failedCount > 0 ? " ({$failedCount} টি ইমেইলে ডেলিভারি ব্যর্থ হয়েছে)" : ""));
        } else {
            return back()->with('error', "ইমেইল পাঠাতে ব্যর্থ হয়েছে। অনুগ্রহ করে Brevo SMTP সেটিংস চেক করুন।");
        }
    }
}
