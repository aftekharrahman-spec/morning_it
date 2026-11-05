<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\PushNotificationSetting;
use App\Models\PushSubscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PushSubscriptionController extends Controller
{
    public function publicKey(Request $request): JsonResponse
    {
        abort_unless($request->user()->isStudent(), 403);

        $settings = PushNotificationSetting::current();

        return response()->json([
            'enabled' => $settings->enabled && filled($settings->vapid_public_key),
            'public_key' => $settings->enabled ? $settings->vapid_public_key : null,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()->isStudent(), 403);

        $data = $request->validate([
            'endpoint' => ['required', 'url', 'max:2000'],
            'keys.p256dh' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]{80,100}$/'],
            'keys.auth' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]{20,30}$/'],
            'device_label' => 'nullable|string|max:100',
        ]);
        $endpoint = parse_url($data['endpoint']);
        $host = strtolower($endpoint['host'] ?? '');
        $trustedPushDomains = ['fcm.googleapis.com', 'push.services.mozilla.com', 'notify.windows.com', 'push.apple.com'];
        $isTrustedPushHost = collect($trustedPushDomains)->contains(
            fn (string $domain) => $host === $domain || str_ends_with($host, '.' . $domain),
        );

        abort_unless(
            ($endpoint['scheme'] ?? null) === 'https'
                && !isset($endpoint['user'])
                && !isset($endpoint['pass'])
                && (!isset($endpoint['port']) || $endpoint['port'] === 443)
                && $isTrustedPushHost,
            422,
            'Browser push endpoint must use HTTPS and a supported public push service.',
        );

        $settings = PushNotificationSetting::current();
        abort_unless($settings->enabled && $settings->vapid_public_key, 409, 'Push notifications are not configured.');

        $endpointHash = hash('sha256', $data['endpoint']);
        $existing = PushSubscription::where('endpoint_hash', $endpointHash)->first();
        abort_if($existing && $existing->user_id !== $request->user()->id, 409, 'This browser subscription is already linked to another account.');

        PushSubscription::updateOrCreate(
            ['endpoint_hash' => $endpointHash],
            [
                'user_id' => $request->user()->id,
                'endpoint' => $data['endpoint'],
                'public_key' => $data['keys']['p256dh'],
                'auth_token' => $data['keys']['auth'],
                'content_encoding' => 'aes128gcm',
                'device_label' => $data['device_label'] ?? null,
                'last_used_at' => now(),
            ],
        );

        return response()->json(['subscribed' => true], 201);
    }

    public function destroy(Request $request): JsonResponse
    {
        abort_unless($request->user()->isStudent(), 403);

        $data = $request->validate(['endpoint' => 'required|url|max:2000']);
        $subscription = PushSubscription::where('user_id', $request->user()->id)
            ->where('endpoint_hash', hash('sha256', $data['endpoint']))
            ->firstOrFail();
        $subscription->delete();

        return response()->json(['subscribed' => false]);
    }
}
