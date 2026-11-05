<?php

namespace App\Services;

use App\Models\PushSubscription;

interface PushNotificationSender
{
    /**
     * @param array{title: string, body: string, url: ?string, campaign_id: int} $payload
     * @return array<string, array{success: bool, expired: bool, response_code: ?int, error: ?string}>
     */
    public function send(iterable $subscriptions, array $payload): array;
}
