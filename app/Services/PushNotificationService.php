<?php

namespace App\Services;

use App\Jobs\BuildPushNotificationCampaign;
use App\Models\PushNotificationCampaign;
use App\Models\PushNotificationSetting;
use App\Models\PushSubscription;

class PushNotificationService
{
    public function configuration(): PushNotificationSetting
    {
        return PushNotificationSetting::current();
    }

    public function createCampaign(array $attributes): PushNotificationCampaign
    {
        $campaign = PushNotificationCampaign::create($attributes + ['status' => 'queued']);

        BuildPushNotificationCampaign::dispatch($campaign->id)
            ->onConnection('database')
            ->onQueue('push-notifications')
            ->delay($campaign->scheduled_at);

        return $campaign;
    }

    public function notifyStudent(int $userId, string $topic, string $title, string $body, ?string $url = null): ?PushNotificationCampaign
    {
        $settings = $this->configuration();
        if (
            !$settings->enabled
            || empty($settings->topics[$topic])
            || !PushSubscription::where('user_id', $userId)->exists()
        ) {
            return null;
        }

        return $this->createCampaign([
            'title' => $title,
            'body' => $body,
            'url' => $url,
            'audience' => 'students',
            'target_user_id' => $userId,
            'topic' => $topic,
        ]);
    }

    public function notifyStudents(string $topic, string $title, string $body, ?string $url = null): ?PushNotificationCampaign
    {
        $settings = $this->configuration();
        if (
            !$settings->enabled
            || empty($settings->topics[$topic])
            || !PushSubscription::whereHas('user', fn ($query) => $query->where('role', 'student')->where('is_active', true))->exists()
        ) {
            return null;
        }

        return $this->createCampaign([
            'title' => $title,
            'body' => $body,
            'url' => $url,
            'audience' => 'students',
            'topic' => $topic,
        ]);
    }
}
