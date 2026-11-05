<?php

namespace Tests\Feature;

use App\Jobs\BuildPushNotificationCampaign;
use App\Jobs\SendPushNotificationBatch;
use App\Models\PushDelivery;
use App\Models\PushNotificationCampaign;
use App\Models\PushNotificationSetting;
use App\Models\PushSubscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use App\Services\PushNotificationSender;
use App\Services\MinishlinkPushNotificationSender;
use App\Services\PushNotificationService;
use Tests\TestCase;

class PushNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_push_settings_and_private_key_is_encrypted(): void
    {
        $admin = $this->admin();
        $keys = $this->vapidKeys();

        $this->actingAs($admin)
            ->get(route('admin.push-notifications.index'))
            ->assertOk()
            ->assertSee('Delivery settings')
            ->assertSee('সহজ নির্দেশনা')
            ->assertSee('শিক্ষার্থীদের Student Portal-এ')
            ->assertSee('Create a campaign')
            ->assertSee('Subscribed browsers');

        $this->actingAs($admin)
            ->post(route('admin.push-notifications.settings'), [
                'enabled' => '1',
                'vapid_public_key' => $keys['publicKey'],
                'vapid_private_key' => $keys['privateKey'],
                'vapid_subject' => 'mailto:admin@morning-it.test',
                'topics' => ['new_micro_jobs', 'submission_updates'],
            ])
            ->assertRedirect();

        $settings = PushNotificationSetting::firstOrFail();
        $this->assertTrue($settings->enabled);
        $this->assertSame($keys['publicKey'], $settings->vapid_public_key);
        $this->assertSame($keys['privateKey'], $settings->vapid_private_key);
        $this->assertSame([
            'new_micro_jobs' => true,
            'submission_updates' => true,
            'payout_updates' => false,
            'live_class_updates' => false,
            'admission_updates' => false,
        ], $settings->topics);
        $this->assertNotSame($keys['privateKey'], $settings->getRawOriginal('vapid_private_key'));

        $this->actingAs($admin)
            ->post(route('admin.push-notifications.settings'), [
                'enabled' => '1',
                'vapid_public_key' => $keys['publicKey'],
                'vapid_private_key' => '',
                'vapid_subject' => 'mailto:admin@morning-it.test',
                'topics' => ['new_micro_jobs'],
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSame($keys['privateKey'], $settings->fresh()->vapid_private_key);
    }

    public function test_enabling_push_requires_complete_vapid_configuration(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.push-notifications.settings'), [
                'enabled' => '1',
                'vapid_public_key' => '',
                'vapid_private_key' => '',
                'vapid_subject' => '',
                'topics' => [],
            ])
            ->assertSessionHasErrors(['vapid_public_key', 'vapid_private_key', 'vapid_subject']);

        $this->assertDatabaseCount('push_notification_settings', 0);
    }

    public function test_admin_can_generate_and_store_a_vapid_key_pair(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.push-notifications.generate-keys'))
            ->assertRedirect();

        $settings = PushNotificationSetting::firstOrFail();
        $this->assertNotEmpty($settings->vapid_public_key);
        $this->assertNotEmpty($settings->vapid_private_key);
        $this->assertNotSame($settings->vapid_private_key, $settings->getRawOriginal('vapid_private_key'));
        $validatedKeys = \Minishlink\WebPush\VAPID::validate([
            'subject' => 'mailto:admin@morning-it.test',
            'publicKey' => $settings->vapid_public_key,
            'privateKey' => $settings->vapid_private_key,
        ]);
        $this->assertSame(65, strlen($validatedKeys['publicKey']));
        $this->assertSame(32, strlen($validatedKeys['privateKey']));
    }

    public function test_admin_can_schedule_a_targeted_campaign_without_sending_in_the_request(): void
    {
        Queue::fake();
        $admin = $this->admin();
        $student = $this->student('push-student@example.test');
        $this->enablePush();
        $this->subscribe($student);

        $scheduledAt = now()->addHour()->startOfMinute();
        $this->actingAs($admin)
            ->post(route('admin.push-notifications.campaigns.store'), [
                'title' => 'New live class',
                'body' => 'Your class starts soon.',
                'url' => route('student.live-classes'),
                'audience' => 'students',
                'scheduled_at' => $scheduledAt->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect();

        $campaign = PushNotificationCampaign::firstOrFail();
        $this->assertSame('queued', $campaign->status);
        $this->assertSame('students', $campaign->audience);
        $this->assertSame($scheduledAt->toDateTimeString(), $campaign->scheduled_at->toDateTimeString());
        Queue::assertPushed(BuildPushNotificationCampaign::class, function ($job) use ($campaign) {
            return $job->campaignId === $campaign->id;
        });
        $this->assertDatabaseCount('push_deliveries', 0);
    }

    public function test_event_alerts_respect_topic_settings_and_opted_in_devices(): void
    {
        Queue::fake();
        $this->enablePush();
        $student = $this->student('event-push@example.test');
        $this->subscribe($student);
        $push = app(PushNotificationService::class);

        $campaign = $push->notifyStudents(
            'new_micro_jobs',
            'New task',
            'A new task is available.',
            route('student.tasks'),
        );

        $this->assertNotNull($campaign);
        $this->assertSame('new_micro_jobs', $campaign->topic);
        Queue::assertPushed(BuildPushNotificationCampaign::class, fn ($job) => $job->campaignId === $campaign->id);
        $this->assertNull($push->notifyStudents('payout_updates', 'Payout update', 'No alert expected.'));
    }

    public function test_campaign_creation_rejects_unsupported_audiences(): void
    {
        $this->enablePush();

        $this->actingAs($this->admin())
            ->post(route('admin.push-notifications.campaigns.store'), [
                'title' => 'Unsupported audience',
                'body' => 'This should not be queued.',
                'audience' => 'all_users',
            ])
            ->assertSessionHasErrors('audience');

        $this->assertDatabaseCount('push_notification_campaigns', 0);
    }

    public function test_campaign_preparation_only_targets_active_users_with_opted_in_devices(): void
    {
        Queue::fake();
        $this->enablePush();
        $activeStudent = $this->student('active-push@example.test');
        $inactiveStudent = $this->student('inactive-push@example.test');
        $inactiveStudent->update(['is_active' => false]);
        $this->subscribe($activeStudent);
        $this->subscribe($inactiveStudent);
        $campaign = PushNotificationCampaign::create([
            'title' => 'Task available',
            'body' => 'A new task is ready.',
            'audience' => 'students',
            'status' => 'queued',
        ]);

        (new BuildPushNotificationCampaign($campaign->id))->handle();

        $this->assertDatabaseCount('push_deliveries', 1);
        $this->assertDatabaseHas('push_deliveries', [
            'campaign_id' => $campaign->id,
            'user_id' => $activeStudent->id,
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('push_notification_campaigns', [
            'id' => $campaign->id,
            'status' => 'sending',
        ]);
        Queue::assertPushed(SendPushNotificationBatch::class, fn ($job) => $job->campaignId === $campaign->id);
    }

    public function test_delivery_results_are_logged_and_expired_browser_devices_are_removed(): void
    {
        $this->enablePush();
        $successfulStudent = $this->student('delivery-success@example.test');
        $expiredStudent = $this->student('delivery-expired@example.test');
        $this->subscribe($successfulStudent);
        $this->subscribe($expiredStudent);
        $successfulSubscription = PushSubscription::where('user_id', $successfulStudent->id)->firstOrFail();
        $expiredSubscription = PushSubscription::where('user_id', $expiredStudent->id)->firstOrFail();
        $campaign = PushNotificationCampaign::create([
            'title' => 'Class update',
            'body' => 'The class is live.',
            'audience' => 'students',
            'status' => 'sending',
        ]);
        $deliveries = collect([$successfulSubscription, $expiredSubscription])->map(
            fn (PushSubscription $subscription) => PushDelivery::create([
                'campaign_id' => $campaign->id,
                'subscription_id' => $subscription->id,
                'user_id' => $subscription->user_id,
                'endpoint_hash' => $subscription->endpoint_hash,
                'status' => 'pending',
            ]),
        );

        $sender = new class($successfulStudent->id) implements PushNotificationSender {
            public function __construct(private readonly int $successfulUserId)
            {
            }

            public function send(iterable $subscriptions, array $payload): array
            {
                $results = [];
                foreach ($subscriptions as $subscription) {
                    $success = str_ends_with($subscription->endpoint, '/' . $this->successfulUserId);
                    $results[$subscription->endpoint_hash] = [
                        'success' => $success,
                        'expired' => !$success,
                        'response_code' => $success ? 201 : 410,
                        'error' => $success ? null : 'Subscription expired.',
                    ];
                }

                return $results;
            }
        };

        (new SendPushNotificationBatch($campaign->id, $deliveries->pluck('id')->all()))->handle($sender);

        $this->assertDatabaseHas('push_notification_campaigns', [
            'id' => $campaign->id,
            'status' => 'partial',
            'sent_count' => 1,
            'failed_count' => 1,
        ]);
        $this->assertDatabaseHas('push_deliveries', [
            'id' => $deliveries[0]->id,
            'status' => 'sent',
            'response_code' => 201,
        ]);
        $this->assertDatabaseHas('push_deliveries', [
            'id' => $deliveries[1]->id,
            'status' => 'failed',
            'response_code' => 410,
        ]);
        $this->assertDatabaseMissing('push_subscriptions', ['id' => $expiredSubscription->id]);
    }

    public function test_students_can_opt_in_and_remove_only_their_own_device_subscription(): void
    {
        $this->enablePush();
        $student = $this->student('subscribed@example.test');
        $endpoint = 'https://fcm.googleapis.com/subscription/one';

        $this->actingAs($student)
            ->postJson(route('student.push-subscriptions.store'), [
                'endpoint' => $endpoint,
                'keys' => ['p256dh' => str_repeat('A', 87), 'auth' => str_repeat('B', 22)],
                'device_label' => 'Chrome on laptop',
            ])
            ->assertCreated()
            ->assertJsonPath('subscribed', true);

        $subscription = PushSubscription::firstOrFail();
        $this->assertSame($student->id, $subscription->user_id);
        $this->assertSame(hash('sha256', $endpoint), $subscription->endpoint_hash);

        $otherStudent = $this->student('other-subscriber@example.test');
        $this->actingAs($otherStudent)
            ->deleteJson(route('student.push-subscriptions.destroy'), ['endpoint' => $endpoint])
            ->assertNotFound();

        $this->assertDatabaseHas('push_subscriptions', ['id' => $subscription->id]);

        $this->actingAs($student)
            ->deleteJson(route('student.push-subscriptions.destroy'), ['endpoint' => $endpoint])
            ->assertOk()
            ->assertJsonPath('subscribed', false);

        $this->assertDatabaseCount('push_subscriptions', 0);
    }

    public function test_non_admin_cannot_manage_push_settings_or_campaigns(): void
    {
        $this->actingAs($this->student('not-admin@example.test'))
            ->get(route('admin.push-notifications.index'))
            ->assertRedirect(route('login'));
    }

    private function admin(): User
    {
        return User::create([
            'name' => 'Push Admin',
            'email' => 'push-admin@example.test',
            'phone' => '01700000020',
            'role' => 'admin',
            'password' => 'password',
            'is_active' => true,
            'is_approved' => true,
        ]);
    }

    private function student(string $email): User
    {
        return User::create([
            'name' => 'Push Student',
            'email' => $email,
            'phone' => '017' . str_pad((string) (User::count() + 21), 8, '0', STR_PAD_LEFT),
            'role' => 'student',
            'password' => 'password',
            'is_active' => true,
            'is_approved' => true,
        ]);
    }

    private function enablePush(): void
    {
        $keys = $this->vapidKeys();
        PushNotificationSetting::create([
            'enabled' => true,
            'vapid_public_key' => $keys['publicKey'],
            'vapid_private_key' => $keys['privateKey'],
            'vapid_subject' => 'mailto:admin@morning-it.test',
            'topics' => ['new_micro_jobs' => true],
        ]);
    }

    private function subscribe(User $student): void
    {
        $endpoint = 'https://fcm.googleapis.com/subscription/' . $student->id;
        PushSubscription::create([
            'user_id' => $student->id,
            'endpoint_hash' => hash('sha256', $endpoint),
            'endpoint' => $endpoint,
            'public_key' => 'browser-public-key',
            'auth_token' => 'browser-auth-token',
            'content_encoding' => 'aes128gcm',
        ]);
    }

    /**
     * @return array{publicKey: string, privateKey: string}
     */
    private function vapidKeys(): array
    {
        return app(MinishlinkPushNotificationSender::class)->createVapidKeys();
    }
}
