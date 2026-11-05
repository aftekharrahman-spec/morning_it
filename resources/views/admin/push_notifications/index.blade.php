@extends('layouts.admin')

@section('title', 'Push Notifications')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <p class="text-xs font-black uppercase tracking-wider text-pink-600">Communication center</p>
        <div class="mt-1 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <h1 class="font-heading text-3xl font-black text-slate-950">Push notifications</h1>
                <p class="mt-1 max-w-3xl text-sm text-slate-500">Manage browser opt-ins, VAPID keys, event alerts, campaigns, schedules, and per-device delivery results.</p>
            </div>
            <span class="rounded-full px-3 py-1 text-xs font-black {{ $settings->enabled ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                {{ $settings->enabled ? 'PUSH ENABLED' : 'PUSH DISABLED' }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-bold text-emerald-800">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div role="alert" class="space-y-1 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm font-bold text-rose-800">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <section class="grid grid-cols-2 gap-3 lg:grid-cols-5">
        @foreach([
            'Opted-in devices' => $stats['subscriptions'],
            'Campaigns' => $stats['campaigns'],
            'Delivered' => $stats['sent'],
            'Failed deliveries' => $stats['failed'],
            'In queue' => $stats['queued'],
        ] as $label => $value)
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-500">{{ $label }}</p>
                <p class="mt-1 font-heading text-2xl font-black text-slate-900">{{ number_format($value) }}</p>
            </div>
        @endforeach
    </section>

    <div class="grid gap-6 xl:grid-cols-2">
        <section class="space-y-5 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div>
                <h2 class="font-heading text-xl font-black text-slate-900">Delivery settings</h2>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">VAPID identifies this site to browser push services. The private key is encrypted at rest and never shown again.</p>
            </div>

            <div class="rounded-2xl border border-sky-200 bg-sky-50 p-4 text-sm text-sky-950">
                <h3 class="font-extrabold">সহজ নির্দেশনা</h3>
                <ol class="mt-2 list-inside list-decimal space-y-1.5 text-xs leading-relaxed">
                    <li>প্রথমবার <strong>Generate / rotate VAPID key pair</strong> চাপুন। তৈরি হওয়া key স্বয়ংক্রিয়ভাবে সংরক্ষিত হবে—আবার key তৈরি করবেন না, এতে কিছু শিক্ষার্থীকে নতুন করে notification চালু করতে হতে পারে।</li>
                    <li><strong>Enable browser push delivery</strong> চালু রাখুন, যে বিষয়গুলোর খবর দিতে চান সেগুলো নির্বাচন করুন, তারপর <strong>Save settings</strong> চাপুন।</li>
                    <li>শিক্ষার্থীদের Student Portal-এ <strong>Enable notifications</strong> চাপতে এবং browser-এর অনুমতি দিতে হবে। অনুমতি দেওয়া browser-গুলোতেই notification পৌঁছাবে।</li>
                    <li>সবার জন্য বার্তা দিতে পাশের <strong>Create a campaign</strong> অংশে শিরোনাম ও বার্তা লিখে পাঠান বা সময় ঠিক করুন। তালিকা থেকে পাঠানোর অবস্থা দেখুন।</li>
                </ol>
                <p class="mt-2 border-t border-sky-200 pt-2 text-[11px] leading-relaxed text-sky-800">নির্ধারিত সময়ে notification পাঠাতে সার্ভারের queue worker চালু থাকতে হবে।</p>
            </div>

            <form method="POST" action="{{ route('admin.push-notifications.settings') }}" class="space-y-4">
                @csrf
                <label class="flex items-start gap-3 rounded-2xl bg-slate-50 p-4">
                    <input type="checkbox" name="enabled" value="1" @checked(old('enabled', $settings->enabled)) class="mt-0.5 rounded border-slate-300 text-pink-600 focus:ring-pink-500">
                    <span><span class="block text-sm font-extrabold text-slate-900">Enable browser push delivery</span><span class="mt-0.5 block text-xs text-slate-500">Turning this off stops queued jobs before delivery.</span></span>
                </label>

                <div class="space-y-1">
                    <label for="vapid_public_key" class="text-xs font-bold text-slate-700">VAPID public key</label>
                    <textarea id="vapid_public_key" name="vapid_public_key" rows="2" required class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 font-mono text-xs text-slate-800" autocomplete="off">{{ old('vapid_public_key', $settings->vapid_public_key) }}</textarea>
                </div>
                <div class="space-y-1">
                    <label for="vapid_private_key" class="text-xs font-bold text-slate-700">VAPID private key</label>
                    <input id="vapid_private_key" type="password" name="vapid_private_key" value="" placeholder="{{ $settings->vapid_private_key ? 'Saved securely — leave blank to keep current key' : 'Generate a key pair below' }}" autocomplete="new-password" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 font-mono text-xs text-slate-800">
                </div>
                <div class="space-y-1">
                    <label for="vapid_subject" class="text-xs font-bold text-slate-700">Contact subject (mailto: or HTTPS URL)</label>
                    <input id="vapid_subject" type="text" name="vapid_subject" value="{{ old('vapid_subject', $settings->vapid_subject ?: 'mailto:' . config('mail.from.address')) }}" required placeholder="mailto:admin@example.com" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800">
                </div>

                <div class="space-y-2 rounded-2xl border border-slate-200 p-4">
                    <h3 class="text-xs font-black uppercase tracking-wide text-slate-700">Automatic student alerts</h3>
                    @foreach([
                        'new_micro_jobs' => ['New tasks', 'Notify opted-in students when a new micro-job is published.'],
                        'submission_updates' => ['Task reviews', 'Notify the student when an administrator approves or rejects a proof.'],
                        'payout_updates' => ['Payout updates', 'Notify the student when a payout request is approved or rejected.'],
                        'live_class_updates' => ['Live classes', 'Notify opted-in students when a class goes live.'],
                        'admission_updates' => ['Admission updates', 'Notify the student when an enrollment is approved or rejected.'],
                    ] as $topic => [$label, $description])
                        <label class="flex items-start gap-3 rounded-xl px-2 py-2 hover:bg-slate-50">
                            <input type="checkbox" name="topics[]" value="{{ $topic }}" @checked(old('topics', $settings->topics ?? []) && in_array($topic, old('topics', array_keys(array_filter($settings->topics ?? [])), true), true)) class="mt-0.5 rounded border-slate-300 text-pink-600 focus:ring-pink-500">
                            <span><span class="block text-xs font-extrabold text-slate-800">{{ $label }}</span><span class="block text-[11px] text-slate-500">{{ $description }}</span></span>
                        </label>
                    @endforeach
                </div>

                <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-3 text-sm font-black text-white hover:bg-slate-800">Save settings</button>
            </form>

            <form method="POST" action="{{ route('admin.push-notifications.generate-keys') }}" onsubmit="return confirm('Create a new key pair? Existing browser subscriptions may need to opt in again.')">
                @csrf
                <button type="submit" class="w-full rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-xs font-black text-amber-900 hover:bg-amber-100">Generate / rotate VAPID key pair</button>
            </form>
        </section>

        <section class="space-y-5 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div>
                <h2 class="font-heading text-xl font-black text-slate-900">Create a campaign</h2>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">Campaigns are queued and delivered in small background batches. Students receive notifications only on devices they explicitly enable.</p>
            </div>

            <form method="POST" action="{{ route('admin.push-notifications.campaigns.store') }}" class="space-y-4">
                @csrf
                <div class="space-y-1">
                    <label for="campaign_title" class="text-xs font-bold text-slate-700">Notification title</label>
                    <input id="campaign_title" name="title" value="{{ old('title') }}" maxlength="120" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" placeholder="A new class is starting">
                </div>
                <div class="space-y-1">
                    <label for="campaign_body" class="text-xs font-bold text-slate-700">Message</label>
                    <textarea id="campaign_body" name="body" rows="3" maxlength="500" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" placeholder="Write a concise message for the notification.">{{ old('body') }}</textarea>
                </div>
                <div class="space-y-1">
                    <label for="campaign_url" class="text-xs font-bold text-slate-700">Internal destination URL (optional)</label>
                    <input id="campaign_url" type="url" name="url" value="{{ old('url') }}" maxlength="500" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" placeholder="{{ url('/') }}">
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="space-y-1">
                        <label for="campaign_audience" class="text-xs font-bold text-slate-700">Audience</label>
                        <select id="campaign_audience" name="audience" required class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                            <option value="students" @selected(old('audience', 'students') === 'students')>All active students</option>
                            <option value="approved_students" @selected(old('audience') === 'approved_students')>Approved students</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label for="campaign_schedule" class="text-xs font-bold text-slate-700">Schedule (optional)</label>
                        <input id="campaign_schedule" type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                    </div>
                </div>
                <button type="submit" @disabled(!$settings->enabled) class="w-full rounded-xl bg-pink-600 px-4 py-3 text-sm font-black text-white hover:bg-pink-700 disabled:cursor-not-allowed disabled:opacity-50">Queue campaign</button>
                @unless($settings->enabled)
                    <p class="text-xs font-bold text-amber-800">Save valid VAPID keys and enable push delivery before creating campaigns.</p>
                @endunless
            </form>

            <div class="rounded-2xl border border-indigo-200 bg-indigo-50 p-4 text-xs leading-relaxed text-indigo-950">
                <p class="font-black">Background queue required</p>
                <p class="mt-1">Apply database migrations and keep a worker running for the <code>push-notifications</code> queue. Example: <code>php artisan queue:work database --queue=push-notifications --sleep=3 --tries=3</code>. Never use the synchronous queue for campaigns.</p>
            </div>
        </section>
    </div>

    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
            <div><h2 class="font-heading text-xl font-black text-slate-900">Campaign history</h2><p class="mt-1 text-xs text-slate-500">Open a campaign to inspect each endpoint's delivery status and failure details.</p></div>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($campaigns as $campaign)
                <div class="flex flex-col justify-between gap-3 px-6 py-4 sm:flex-row sm:items-center">
                    <div class="min-w-0">
                        <a href="{{ route('admin.push-notifications.campaigns.show', $campaign->id) }}" class="font-bold text-slate-900 hover:text-pink-700">{{ $campaign->title }}</a>
                        <p class="mt-1 truncate text-xs text-slate-500">{{ $campaign->body }}</p>
                        <p class="mt-1 text-[11px] text-slate-400">{{ ucfirst(str_replace('_', ' ', $campaign->audience)) }} · {{ $campaign->scheduled_at ? 'Scheduled ' . $campaign->scheduled_at->format('M j, Y H:i') : $campaign->created_at->format('M j, Y H:i') }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="rounded-full px-3 py-1 text-[10px] font-black uppercase {{ in_array($campaign->status, ['completed', 'partial']) ? 'bg-emerald-100 text-emerald-800' : (in_array($campaign->status, ['failed', 'cancelled']) ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">{{ $campaign->status }}</span>
                        <span class="whitespace-nowrap text-xs font-bold text-slate-600">✓ {{ $campaign->sent_count }} · ✕ {{ $campaign->failed_count }}</span>
                        @if($campaign->status === 'queued')
                            <form method="POST" action="{{ route('admin.push-notifications.campaigns.cancel', $campaign->id) }}" onsubmit="return confirm('Cancel this queued campaign?')">
                                @csrf
                                <button class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-[10px] font-bold text-rose-700">Cancel</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="px-6 py-10 text-center text-sm text-slate-500">No campaigns yet.</p>
            @endforelse
        </div>
        <div class="border-t border-slate-100 px-6 py-4">{{ $campaigns->links() }}</div>
    </section>

    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-5">
            <h2 class="font-heading text-xl font-black text-slate-900">Subscribed browsers</h2>
            <p class="mt-1 text-xs text-slate-500">Endpoints and cryptographic keys are never displayed here.</p>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($subscriptions as $subscription)
                <div class="flex flex-col justify-between gap-3 px-6 py-4 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-bold text-slate-900">{{ $subscription->user?->name ?? 'Deleted user' }} <span class="font-normal text-slate-500">{{ $subscription->user?->email }}</span></p>
                        <p class="mt-1 text-xs text-slate-500">{{ $subscription->device_label ?: 'Browser device' }} · Added {{ $subscription->created_at->format('M j, Y') }} · Last delivery {{ $subscription->last_used_at?->diffForHumans() ?? 'not sent yet' }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.push-notifications.subscriptions.destroy', $subscription->id) }}" onsubmit="return confirm('Remove this device subscription?')">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-bold text-rose-700 hover:bg-rose-50">Revoke device</button>
                    </form>
                </div>
            @empty
                <p class="px-6 py-10 text-center text-sm text-slate-500">No students have enabled browser notifications yet.</p>
            @endforelse
        </div>
        <div class="border-t border-slate-100 px-6 py-4">{{ $subscriptions->links() }}</div>
    </section>
</div>
@endsection
