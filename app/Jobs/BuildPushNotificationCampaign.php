<?php

namespace App\Jobs;

use App\Models\PushNotificationCampaign;
use App\Models\PushSubscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class BuildPushNotificationCampaign implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public readonly int $campaignId)
    {
    }

    public function handle(): void
    {
        $campaign = PushNotificationCampaign::query()
            ->whereKey($this->campaignId)
            ->where('status', 'queued')
            ->first();

        if (!$campaign) {
            return;
        }

        $campaign->update(['status' => 'preparing', 'started_at' => now()]);

        $subscriptions = PushSubscription::query()
            ->whereHas('user', function ($query) use ($campaign) {
                $query->where('is_active', true);

                if ($campaign->target_user_id) {
                    $query->whereKey($campaign->target_user_id);
                    return;
                }

                match ($campaign->audience) {
                    'students' => $query->where('role', 'student'),
                    'approved_students' => $query->where('role', 'student')->where('is_approved', true),
                    default => $query->whereRaw('1 = 0'),
                };
            });

        $subscriptions->chunkById(100, function ($batch) use ($campaign) {
            $deliveryIds = [];

            foreach ($batch as $subscription) {
                $delivery = $campaign->deliveries()->firstOrCreate(
                    ['endpoint_hash' => $subscription->endpoint_hash],
                    [
                        'subscription_id' => $subscription->id,
                        'user_id' => $subscription->user_id,
                        'status' => 'pending',
                    ],
                );

                if ($delivery->wasRecentlyCreated || $delivery->status === 'pending') {
                    $deliveryIds[] = $delivery->id;
                }
            }

            if ($deliveryIds !== []) {
                SendPushNotificationBatch::dispatch($campaign->id, $deliveryIds)
                    ->onConnection('database')
                    ->onQueue('push-notifications');
            }
        });

        if (!$campaign->deliveries()->exists()) {
            $campaign->update(['status' => 'completed', 'completed_at' => now()]);
            return;
        }

        $campaign->update(['status' => 'sending']);
        FinalizePushNotificationCampaign::dispatch($campaign->id)
            ->onConnection('database')
            ->onQueue('push-notifications');
    }

    public function failed(\Throwable $exception): void
    {
        PushNotificationCampaign::whereKey($this->campaignId)
            ->whereIn('status', ['queued', 'preparing', 'sending'])
            ->update([
                'status' => 'failed',
                'failed_count' => PushNotificationCampaign::find($this->campaignId)?->deliveries()->count() ?? 0,
                'completed_at' => now(),
            ]);
    }
}
