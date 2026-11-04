<!DOCTYPE html>
<html lang="bn" class="min-h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $article->title }} — Blog Reading</title>
    <script>
        function blogReadingSession(config) {
            return {
                ...config,
                activeSeconds: config.activeSeconds,
                status: config.status,
                scrollPercent: config.scrollPercent,
                focusLossCount: config.focusLossCount,
                message: '',
                busy: false,
                pendingEvent: null,
                stopped: false,
                init() {
                    this.updateScroll();
                    document.addEventListener('scroll', () => this.updateScroll(), { passive: true });
                    document.addEventListener('visibilitychange', () => {
                        if (document.hidden) this.send('pause');
                        else if (document.hasFocus()) this.send('resume');
                    });
                    window.addEventListener('blur', () => this.send('pause'));
                    window.addEventListener('focus', () => {
                        if (!document.hidden) this.send('resume');
                    });
                    window.addEventListener('pagehide', () => this.sendBeaconPause());
                    document.querySelectorAll('#article-content a').forEach((link) => {
                        link.target = '_blank';
                        link.rel = 'noopener noreferrer';
                    });
                    this.secondTimer = window.setInterval(() => {
                        if (this.status === 'active' && !this.stopped) this.activeSeconds++;
                    }, 1000);
                    this.heartbeatTimer = window.setInterval(() => this.send('heartbeat'), 10000);
                    this.send(this.status === 'paused' && document.hasFocus() ? 'resume' : 'heartbeat');
                },
                get timeProgress() {
                    return this.minimumSeconds > 0
                        ? Math.min(100, Math.floor((this.activeSeconds / this.minimumSeconds) * 100))
                        : 0;
                },
                get canSubmit() {
                    return this.status === 'active'
                        && this.activeSeconds >= this.minimumSeconds
                        && this.scrollPercent >= 90
                        && !this.stopped;
                },
                formatSeconds(seconds) {
                    const minutes = Math.floor(seconds / 60);
                    const remainingSeconds = seconds % 60;
                    return `${minutes}:${String(remainingSeconds).padStart(2, '0')}`;
                },
                updateScroll() {
                    const article = document.getElementById('article-content');
                    if (!article) return;
                    const articleTop = article.getBoundingClientRect().top + window.scrollY;
                    const visibleBottom = window.scrollY + window.innerHeight;
                    this.scrollPercent = Math.min(100, Math.max(
                        0,
                        Math.floor(((visibleBottom - articleTop) / article.offsetHeight) * 100)
                    ));
                },
                async send(event) {
                    if (this.stopped) return;
                    if (this.busy) {
                        if (event !== 'heartbeat') this.pendingEvent = event;
                        return;
                    }

                    this.busy = true;
                    try {
                        const response = await fetch(this.heartbeatUrl, {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({ event, scroll_percent: this.scrollPercent }),
                        });
                        const state = await response.json();
                        if (!response.ok) throw new Error(state.error || 'Reading session update failed.');
                        this.status = state.status;
                        this.activeSeconds = state.active_seconds;
                        this.scrollPercent = Math.max(this.scrollPercent, state.scroll_percent);
                        this.focusLossCount = state.focus_loss_count;
                        this.message = state.status === 'paused'
                            ? 'Page focus হারিয়েছে—timer pause আছে। Reading page-এ ফিরে এলে আবার চালু হবে।'
                            : '';
                    } catch (error) {
                        this.stopped = true;
                        this.message = error.message || 'Server-এর সঙ্গে session যাচাই করা যায়নি। Page reload করে আবার চেষ্টা করুন।';
                    } finally {
                        this.busy = false;
                        if (this.pendingEvent && !this.stopped) {
                            const nextEvent = this.pendingEvent;
                            this.pendingEvent = null;
                            this.send(nextEvent);
                        }
                    }
                },
                sendBeaconPause() {
                    if (this.stopped || this.status !== 'active') return;
                    const formData = new FormData();
                    formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                    formData.append('event', 'pause');
                    formData.append('scroll_percent', this.scrollPercent);
                    navigator.sendBeacon(this.heartbeatUrl, formData);
                },
            };
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        [x-cloak] { display: none !important; }
        #article-content { line-height: 1.9; overflow-wrap: anywhere; }
        #article-content img, #article-content video { max-width: 100%; height: auto; margin: 1rem auto; border-radius: 0.75rem; }
        #article-content h2, #article-content h3 { margin-top: 1.75rem; margin-bottom: 0.75rem; font-weight: 800; }
        #article-content p, #article-content ul, #article-content ol, #article-content blockquote { margin: 1rem 0; }
        #article-content ul, #article-content ol { padding-left: 1.5rem; }
        #article-content ul { list-style: disc; }
        #article-content ol { list-style: decimal; }
        #article-content a { color: #be185d; text-decoration: underline; }
    </style>
</head>
<body
    class="min-h-screen text-slate-900"
    x-data="blogReadingSession(JSON.parse($el.dataset.config))"
    data-config="{{ json_encode([
        'heartbeatUrl' => route('student.blog-reading.heartbeat', $readingSession->id),
        'minimumSeconds' => $job->timer_seconds,
        'activeSeconds' => $readingSession->active_seconds,
        'scrollPercent' => $readingSession->max_scroll_percent,
        'focusLossCount' => $readingSession->focus_loss_count,
        'status' => $readingSession->status,
    ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}"
>
<header class="sticky top-0 z-10 border-b border-slate-200 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-4xl flex-wrap items-center justify-between gap-3 px-4 py-3">
        <a href="{{ route('student.tasks') }}" class="text-xs font-bold text-slate-600 hover:text-pink-700">← Task portal</a>
        <div class="flex items-center gap-4 text-xs font-bold">
            <span>Active time: <span x-text="formatSeconds(activeSeconds)" class="font-mono text-pink-700"></span> / {{ sprintf('%02d:%02d', intdiv($job->timer_seconds, 60), $job->timer_seconds % 60) }}</span>
            <span>Article progress: <span x-text="scrollPercent"></span>%</span>
        </div>
    </div>
    <div class="h-1 bg-slate-100">
        <div class="h-1 bg-pink-600 transition-all" :style="`width: ${Math.min(timeProgress, scrollPercent)}%`"></div>
    </div>
</header>

<main class="mx-auto max-w-4xl space-y-5 px-4 py-6 sm:py-10">
    @if(session('error'))
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-3 text-xs font-bold text-rose-800">{{ session('error') }}</div>
    @endif
    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-xs leading-relaxed text-amber-950">
        Focus/visibility changes pause the server timer; repeated interruptions or long pauses can invalidate this attempt. This page cannot lock your browser or other apps. Progress signals are best-effort, and your written answers remain subject to Admin review.
    </div>
    <div x-show="message" x-cloak class="rounded-xl border border-rose-200 bg-rose-50 p-3 text-xs font-bold text-rose-800" x-text="message"></div>

    <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-9">
        <div class="mb-6 border-b border-slate-100 pb-5">
            <p class="mb-2 text-[11px] font-black uppercase tracking-wide text-pink-700">Morning-IT verified reading</p>
            <h1 class="text-2xl font-black leading-tight sm:text-3xl">{{ $article->title }}</h1>
            @if($article->excerpt)
                <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $article->excerpt }}</p>
            @endif
        </div>
        <div id="article-content" class="prose max-w-none text-sm text-slate-800">
            {!! $article->content !!}
        </div>
    </article>

    <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="mb-5">
            <h2 class="text-lg font-black">Comprehension questions</h2>
            <p class="mt-1 text-xs text-slate-600">Finish the minimum active time and reach at least 90% page progress before submitting. Provide your own answers; Admin will review them.</p>
        </div>
        <form method="POST" action="{{ route('student.blog-reading.submit', $readingSession->id) }}" class="space-y-4">
            @csrf
            @foreach($job->reading_questions as $questionIndex => $question)
                <div class="space-y-2">
                    <label for="answer-{{ $questionIndex }}" class="block text-sm font-bold">{{ $questionIndex + 1 }}. {{ $question }}</label>
                    <textarea id="answer-{{ $questionIndex }}" name="answers[{{ $questionIndex }}]" rows="3" minlength="20" maxlength="2000" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-100">{{ old('answers.' . $questionIndex) }}</textarea>
                    @error('answers.' . $questionIndex)
                        <p class="text-xs font-bold text-rose-700">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
            <button type="submit" :disabled="!canSubmit" class="w-full rounded-xl bg-pink-700 px-5 py-3 text-sm font-black text-white hover:bg-pink-800 disabled:cursor-not-allowed disabled:bg-slate-300">
                <span x-show="canSubmit">Submit answers for Admin review</span>
                <span x-show="!canSubmit">Waiting for active time and 90% article progress…</span>
            </button>
        </form>
    </section>
</main>
</body>
</html>
