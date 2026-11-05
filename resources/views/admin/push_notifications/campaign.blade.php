@extends('layouts.admin')

@section('title', 'Push campaign delivery log')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <a href="{{ route('admin.push-notifications.index') }}" class="text-sm font-bold text-pink-700 hover:text-pink-900">← Back to push notifications</a>
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
            <div>
                <p class="text-xs font-black uppercase tracking-wider text-pink-600">Campaign #{{ $campaign->id }}</p>
                <h1 class="mt-1 font-heading text-2xl font-black text-slate-950">{{ $campaign->title }}</h1>
                <p class="mt-2 text-sm text-slate-600">{{ $campaign->body }}</p>
                @if($campaign->url)<p class="mt-2 break-all text-xs text-slate-500">Destination: {{ $campaign->url }}</p>@endif
                <p class="mt-2 text-xs text-slate-400">Audience: {{ $campaign->audience }} · Created {{ $campaign->created_at->format('M j, Y H:i') }}</p>
            </div>
            <div class="flex gap-2">
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-black uppercase text-slate-700">{{ $campaign->status }}</span>
                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-black text-emerald-800">{{ $campaign->sent_count }} delivered</span>
                <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-black text-rose-800">{{ $campaign->failed_count }} failed</span>
            </div>
        </div>
    </section>

    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-5">
            <h2 class="font-heading text-xl font-black text-slate-900">Per-device delivery log</h2>
            <p class="mt-1 text-xs text-slate-500">Only the browser push response status and a redacted diagnostic are stored; subscription secrets are not shown.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-xs">
                <thead class="bg-slate-50 text-slate-500"><tr><th class="px-6 py-3">Student</th><th class="px-4 py-3">Endpoint fingerprint</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">HTTP</th><th class="px-6 py-3">Result / attempted</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($deliveries as $delivery)
                        <tr>
                            <td class="px-6 py-3 font-bold text-slate-800">{{ $delivery->user?->name ?? 'Deleted user' }}<span class="block font-normal text-slate-500">{{ $delivery->user?->email }}</span></td>
                            <td class="px-4 py-3 font-mono text-slate-500">{{ substr($delivery->endpoint_hash, 0, 12) }}…</td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-1 font-black uppercase {{ $delivery->status === 'sent' ? 'bg-emerald-100 text-emerald-800' : ($delivery->status === 'failed' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">{{ $delivery->status }}</span></td>
                            <td class="px-4 py-3 text-slate-600">{{ $delivery->response_code ?? '—' }}</td>
                            <td class="px-6 py-3 text-slate-600">{{ $delivery->error_message ?: 'Delivered successfully' }}<span class="block text-slate-400">{{ $delivery->attempted_at?->format('M j, Y H:i:s') ?? 'Not attempted yet' }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-10 text-center text-slate-500">Recipients are being prepared, or no devices match this audience.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-6 py-4">{{ $deliveries->links() }}</div>
    </section>
</div>
@endsection
