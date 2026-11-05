<?php

namespace App\Services;

use App\Models\PushNotificationSetting;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class MinishlinkPushNotificationSender implements PushNotificationSender
{
    public function send(iterable $subscriptions, array $payload): array
    {
        $settings = PushNotificationSetting::current();
        if (!$settings->enabled || !$settings->vapid_public_key || !$settings->vapid_private_key || !$settings->vapid_subject) {
            throw new \RuntimeException('Web Push is disabled or its VAPID configuration is incomplete.');
        }

        $webPush = new WebPush([
            'VAPID' => [
                'subject' => $settings->vapid_subject,
                'publicKey' => $settings->vapid_public_key,
                'privateKey' => $settings->vapid_private_key,
            ],
        ], [
            'TTL' => 86400,
            'urgency' => 'normal',
            'batchSize' => 100,
        ]);
        $reportsByEndpoint = [];
        $serializedPayload = json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        foreach ($subscriptions as $subscription) {
            $webPush->queueNotification(
                new Subscription(
                    $subscription->endpoint,
                    $subscription->public_key,
                    $subscription->auth_token,
                    $subscription->content_encoding,
                ),
                $serializedPayload,
            );
        }

        foreach ($webPush->flush(100) as $report) {
            $endpointHash = hash('sha256', $report->getEndpoint());
            $responseCode = $report->getResponse()?->getStatusCode();
            $reason = str_replace($report->getEndpoint(), '[push endpoint]', $report->getReason());

            $reportsByEndpoint[$endpointHash] = [
                'success' => $report->isSuccess(),
                'expired' => $report->isSubscriptionExpired(),
                'response_code' => $responseCode,
                'error' => $report->isSuccess() ? null : mb_substr($reason, 0, 1000),
            ];
        }

        return $reportsByEndpoint;
    }

    /**
     * @return array{publicKey: string, privateKey: string}
     */
    public function createVapidKeys(): array
    {
        $options = [
            'curve_name' => 'prime256v1',
            'private_key_type' => OPENSSL_KEYTYPE_EC,
        ];

        if (PHP_OS_FAMILY === 'Windows' && !getenv('OPENSSL_CONF')) {
            $configPath = dirname(PHP_BINARY) . DIRECTORY_SEPARATOR . 'extras' . DIRECTORY_SEPARATOR . 'ssl' . DIRECTORY_SEPARATOR . 'openssl.cnf';
            if (is_file($configPath)) {
                $options['config'] = $configPath;
            }
        }

        $key = openssl_pkey_new($options);
        if ($key === false) {
            throw new \RuntimeException('Unable to generate VAPID keys with OpenSSL.');
        }

        $details = openssl_pkey_get_details($key);
        if ($details === false || !isset($details['ec']['x'], $details['ec']['y'], $details['ec']['d'])) {
            throw new \RuntimeException('Unable to read generated VAPID key details.');
        }

        $encode = static fn (string $value): string => rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
        $coordinateLength = 32;

        return [
            'publicKey' => $encode(
                "\x04"
                    . str_pad($details['ec']['x'], $coordinateLength, "\0", STR_PAD_LEFT)
                    . str_pad($details['ec']['y'], $coordinateLength, "\0", STR_PAD_LEFT),
            ),
            'privateKey' => $encode(str_pad($details['ec']['d'], $coordinateLength, "\0", STR_PAD_LEFT)),
        ];
    }
}
