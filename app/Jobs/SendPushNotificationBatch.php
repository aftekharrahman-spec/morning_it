<?php

namespace App\Jobs;

use App\Models\PushDelivery;
use App\Models\PushNotificationCampaign;
use App\Models\PushNotificationSetting;
use App\Models\PushSubscription;
use App\Services\PushNotificationSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class SendPushNotificationBatch implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 120;
    public array $backoff = [30, 120];

    /**
     * @param array<int> $deliveryIds
     */
    public function __construct(
        public readonly int $campaignId,
        public readonly array $deliveryIds,
    ) {
    }

    public function handle(PushNotificationSender $sender): void
    {
        $campaign = PushNotificationCampaign::find($this->campaignId);
        if (!$campaign || !in_array($campaign->status, ['preparing', 'sending'], true)) {
            return;
        }

        $deliveries = PushDelivery::query()
            ->where('campaign_id', $campaign->id)
            ->whereIn('id', $this->deliveryIds)
            ->where('status', 'pending')
            ->with('subscription')
            ->get();

        if ($deliveries->isEmpty()) {
            $this->finalizeCampaign($campaign->id);
            return;
        }

        $settings = PushNotificationSetting::current();
        if (!$settings->enabled || ($campaign->topic && empty($settings->topics[$campaign->topic]))) {
            $this->markBatchFailed($deliveries, 'Push delivery or this notification topic was disabled before delivery.');
            $this->finalizeCampaign($campaign->id);
            return;
        }

        $sendable = $deliveries->filter(fn (PushDelivery $delivery) => $delivery->subscription !== null);
        $results = $sender->send(
            $sendable->pluck('subscription'),
            [
                'title' => $campaign->title,
                'body' => $campaign->body,
                'url' => $campaign->url,
                'campaign_id' => $campaign->id,
            ],
        );

        foreach ($deliveries as $delivery) {
            $result = $results[$delivery->endpoint_hash] ?? null;

            if (!$delivery->subscription) {
                $delivery->update([
                    'status' => 'failed',
                    'error_message' => 'The browser subscription is no longer available.',
                    'attempted_at' => now(),
                ]);
                continue;
            }

            $delivery->update([
                'status' => !empty($result['success']) ? 'sent' : 'failed',
                'response_code' => $result['response_code'] ?? null,
                'error_message' => !empty($result['success'])
                    ? null
                    : ($result['error'] ?? 'The push service returned no delivery report.'),
                'attempted_at' => now(),
            ]);

            if (!empty($result['expired'])) {
                $delivery->subscription->delete();
            } elseif (!empty($result['success'])) {
                $delivery->subscription->update(['last_used_at' => now()]);
            }
        }

        $this->finalizeCampaign($campaign->id);
    }

    public function failed(\Throwable $exception): void
    {
        $deliveries = PushDelivery::query()
            ->where('campaign_id', $this->campaignId)
            ->whereIn('id', $this->deliveryIds)
            ->where('status', 'pending')
            ->get();

        $this->markBatchFailed($deliveries, 'Push delivery failed after retrying. Check server logs for details.');
        $this->finalizeCampaign($this->campaignId);
    }

    private function markBatchFailed(iterable $deliveries, string $message): void
    {
        foreach ($deliveries as $delivery) {
            $delivery->update([
                'status' => 'failed',
                'error_message' => $message,
                'attempted_at' => now(),
            ]);
        }
    }

    private function finalizeCampaign(int $campaignId): void
    {
        DB::transaction(function () use ($campaignId) {
            $campaign = PushNotificationCampaign::whereKey($campaignId)->lockForUpdate()->first();
            if (!$campaign || $campaign->status !== 'sending') {
                return;
            }

            $counts = $campaign->deliveries()
                ->selectRaw('status, COUNT(*) as aggregate')
                ->groupBy('status')
                ->pluck('aggregate', 'status');

            if ((int) ($counts['pending'] ?? 0) > 0) {
                return;
            }

            $sent = (int) ($counts['sent'] ?? 0);
            $failed = (int) ($counts['failed'] ?? 0);

            $campaign->update([
                'sent_count' => $sent,
                'failed_count' => $failed,
                'status' => $failed === 0 ? 'completed' : ($sent === 0 ? 'failed' : 'partial'),
                'completed_at' => now(),
            ]);
        });
    }
}
