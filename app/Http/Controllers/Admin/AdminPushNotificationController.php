<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PushDelivery;
use App\Models\PushNotificationCampaign;
use App\Models\PushNotificationSetting;
use App\Models\PushSubscription;
use App\Services\MinishlinkPushNotificationSender;
use App\Services\PushNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Minishlink\WebPush\VAPID;

class AdminPushNotificationController extends Controller
{
    private const TOPICS = [
        'new_micro_jobs',
        'submission_updates',
        'payout_updates',
        'live_class_updates',
        'admission_updates',
    ];

    public function index(): View
    {
        $settings = PushNotificationSetting::current();
        $campaigns = PushNotificationCampaign::with('creator')->latest()->paginate(10, ['*'], 'campaigns');
        $subscriptions = PushSubscription::with('user')->latest('updated_at')->paginate(10, ['*'], 'devices');
        $stats = [
            'subscriptions' => PushSubscription::count(),
            'campaigns' => PushNotificationCampaign::count(),
            'sent' => PushDelivery::where('status', 'sent')->count(),
            'failed' => PushDelivery::where('status', 'failed')->count(),
            'queued' => PushNotificationCampaign::whereIn('status', ['queued', 'preparing', 'sending'])->count(),
        ];

        return view('admin.push_notifications.index', compact('settings', 'campaigns', 'subscriptions', 'stats'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'enabled' => 'nullable|boolean',
            'vapid_public_key' => 'nullable|string|max:255',
            'vapid_private_key' => 'nullable|string|max:255',
            'vapid_subject' => 'nullable|string|max:255',
            'topics' => 'nullable|array',
            'topics.*' => ['string', Rule::in(self::TOPICS)],
        ]);

        $settings = PushNotificationSetting::query()->first() ?? new PushNotificationSetting();
        $publicKey = $data['vapid_public_key'] ?? null;
        if ($publicKey === null || trim($publicKey) === '') {
            $publicKey = $settings->vapid_public_key;
        }
        $privateKey = $data['vapid_private_key'] ?? null;
        if ($privateKey === null || trim($privateKey) === '') {
            $privateKey = $settings->vapid_private_key;
        }
        $subject = $data['vapid_subject'] ?? null;
        if ($subject === null || trim($subject) === '') {
            $subject = $settings->vapid_subject;
        }

        if ($request->boolean('enabled')) {
            $missingConfiguration = [];
            foreach ([
                'vapid_public_key' => $publicKey,
                'vapid_private_key' => $privateKey,
                'vapid_subject' => $subject,
            ] as $field => $value) {
                if (!$value) {
                    $missingConfiguration[$field] = 'Push চালু করতে সম্পূর্ণ VAPID configuration দিন অথবা নতুন key pair তৈরি করুন।';
                }
            }
            if ($missingConfiguration) {
                throw ValidationException::withMessages($missingConfiguration);
            }

            try {
                VAPID::validate([
                    'subject' => $subject,
                    'publicKey' => $publicKey,
                    'privateKey' => $privateKey,
                ]);
            } catch (\Throwable $exception) {
                throw ValidationException::withMessages([
                    'vapid_public_key' => 'VAPID public/private key pair সঠিক নয়। Admin panel থেকে নতুন pair তৈরি করুন।',
                ]);
            }
        }

        $topics = array_fill_keys(self::TOPICS, false);
        foreach ($data['topics'] ?? [] as $topic) {
            $topics[$topic] = true;
        }

        $settings->update([
            'enabled' => $request->boolean('enabled'),
            'vapid_public_key' => $publicKey,
            'vapid_private_key' => $privateKey,
            'vapid_subject' => $subject,
            'topics' => $topics,
        ]);

        return back()->with('success', 'Push notification settings সংরক্ষণ করা হয়েছে।');
    }

    public function generateVapidKeys(MinishlinkPushNotificationSender $sender): RedirectResponse
    {
        $keys = $sender->createVapidKeys();
        $settings = PushNotificationSetting::current();
        $settings->update([
            'vapid_public_key' => $keys['publicKey'],
            'vapid_private_key' => $keys['privateKey'],
        ]);

        return back()->with('success', 'নতুন VAPID key pair তৈরি হয়েছে। Public key সংরক্ষণ করুন; private key কেবল encrypted অবস্থায় রাখা হয়।');
    }

    public function storeCampaign(Request $request, PushNotificationService $push): RedirectResponse
    {
        $settings = PushNotificationSetting::current();
        if (!$settings->enabled || !$settings->vapid_public_key || !$settings->vapid_private_key || !$settings->vapid_subject) {
            return back()->withErrors([
                'push_configuration' => 'Campaign পাঠানোর আগে Push Settings-এ VAPID keys তৈরি করে notification চালু করুন.',
            ])->withInput();
        }

        $data = $request->validate([
            'title' => 'required|string|max:120',
            'body' => 'required|string|max:500',
            'url' => 'nullable|url|max:500',
            'audience' => ['required', Rule::in(['students', 'approved_students'])],
            'scheduled_at' => 'nullable|date|after:now',
        ]);

        if (!empty($data['url'])) {
            $targetHost = parse_url($data['url'], PHP_URL_HOST);
            if (!$targetHost || !hash_equals(strtolower($request->getHost()), strtolower($targetHost))) {
                throw ValidationException::withMessages([
                    'url' => 'Push notification link অবশ্যই এই সাইটের অভ্যন্তরীণ URL হতে হবে।',
                ]);
            }
        }

        $campaign = $push->createCampaign($data + ['created_by' => $request->user()->id]);

        return back()->with('success', $campaign->scheduled_at
            ? 'Campaign schedule করা হয়েছে; নির্ধারিত সময়ে background queue থেকে পাঠানো হবে।'
            : 'Campaign queue-তে পাঠানো হয়েছে; push request admin page load-কে আটকে রাখবে না।');
    }

    public function showCampaign(int $id): View
    {
        $campaign = PushNotificationCampaign::with('creator')->findOrFail($id);
        $deliveries = $campaign->deliveries()->with('user')->latest('id')->paginate(50);

        return view('admin.push_notifications.campaign', compact('campaign', 'deliveries'));
    }

    public function cancelCampaign(int $id): RedirectResponse
    {
        $campaign = PushNotificationCampaign::whereKey($id)
            ->where('status', 'queued')
            ->firstOrFail();
        $campaign->update(['status' => 'cancelled', 'completed_at' => now()]);

        return back()->with('success', 'নির্ধারিত campaign বাতিল করা হয়েছে।');
    }

    public function deleteSubscription(int $id): RedirectResponse
    {
        PushSubscription::findOrFail($id)->delete();

        return back()->with('success', 'Browser subscription সরিয়ে দেওয়া হয়েছে।');
    }
}
