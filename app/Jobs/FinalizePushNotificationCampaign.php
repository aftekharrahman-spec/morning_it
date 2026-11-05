<?php

namespace App\Jobs;

use App\Models\PushNotificationCampaign;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class FinalizePushNotificationCampaign implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public readonly int $campaignId)
    {
    }

    public function handle(): void
    {
        $campaign = PushNotificationCampaign::find($this->campaignId);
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
    }
}
