<!DOCTYPE html>
<html lang="en" class="scroll-smooth bg-white overflow-x-clip">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Morning-IT — Looking For Best IT Course in Bangladesh? | Chapainawabganj')</title>
    <meta name="description" content="@yield('meta_description', 'Morning-IT is Chapainawabganj\'s premier IT training institute & software agency offering offline and online courses in Web Development, Digital Marketing, Graphic Design, Video Editing, and Office Computing.')">

    <!-- Favicon (Morning-IT Official M Mark) -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=2">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">

    <!-- Google Fonts: Hind Siliguri (Bengali), Noto Sans Bengali, Outfit & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    screens: {
                        'xs': '480px',
                    },
                    colors: {
                        pink: {
                            500: '#E11D74',
                            600: '#C51162',
                            700: '#A00D50',
                        },
                        yellow: {
                            400: '#FFC727',
                            500: '#FFB800',
                            600: '#F5A623',
                        },
                        navy: {
                            800: '#141E38',
                            900: '#0A1128',
                            950: '#070B19',
                        }
                    },
                    fontFamily: {
                        sans: ['Hind Siliguri', 'Plus Jakarta Sans', 'Noto Sans Bengali', 'Inter', 'sans-serif'],
                        heading: ['Outfit', 'Hind Siliguri', 'Plus Jakarta Sans', 'sans-serif'],
                        bengali: ['Hind Siliguri', 'Noto Sans Bengali', 'sans-serif'],
                        mono: ['Plus Jakarta Sans', 'Outfit', 'Hind Siliguri', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Custom Theme Styles -->
    <link rel="stylesheet" href="{{ asset('css/morning-theme.css') }}">

    <!-- Alpine.js for Reactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- App Scripts -->
    <script src="{{ asset('js/morning-app.js') }}"></script>

    @stack('styles')

    <!-- Tracking, Meta Verification & Analytics (GA4, GTM, Pixel, Search Console) -->
    @include('partials.analytics_head')
</head>
<body class="bg-white text-slate-900 antialiased selection:bg-pink-500 selection:text-white min-h-screen flex flex-col justify-between overflow-x-clip" x-data="{ videoModal: false, videoSrc: '' }">

    <!-- Tracking NoScript Fallbacks (GTM noscript, Meta Pixel noscript) -->
    @include('partials.analytics_body')

    <!-- Top Gradient Scroll Progress Indicator -->
    <div id="scroll-progress"></div>



    <!-- Visual Builder Engine for Admin -->
    @include('partials.visual_builder')

    <!-- Sticky Motion Navigation Bar (Direct body child so position:sticky spans full scroll) -->
    @include('partials.navbar')

    <div class="flex-1">
        <!-- Flash Alerts -->
        @include('partials.alerts')

        <!-- Main Page Content -->
        <main>
            @yield('content')
        </main>
    </div>

    <!-- Main Footer -->
    @include('partials.footer')

    <!-- Video Modal Player -->
    <div x-show="videoModal" x-transition class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4" style="display: none;">
        <div class="relative bg-slate-900 rounded-2xl sm:rounded-3xl overflow-hidden max-w-3xl w-full border border-slate-700 shadow-2xl" @click.away="videoModal = false; videoSrc = ''">
            <div class="p-3 sm:p-4 bg-slate-800 flex items-center justify-between border-b border-slate-700">
                <span class="text-xs sm:text-sm font-bold text-white truncate pr-2">Morning-IT — Student & Course Video Preview</span>
                <button @click="videoModal = false; videoSrc = ''" aria-label="Close Video Modal" class="text-slate-400 hover:text-white p-1 rounded-lg transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="aspect-video bg-black flex items-center justify-center">
                <template x-if="videoModal && videoSrc && (videoSrc.includes('youtube.com') || videoSrc.includes('youtube-nocookie.com') || videoSrc.includes('vimeo.com'))">
                    <iframe class="w-full h-full" :src="videoSrc" title="Video Player" frameborder="0" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
                </template>
                <template x-if="videoModal && (!videoSrc || (!videoSrc.includes('youtube.com') && !videoSrc.includes('youtube-nocookie.com') && !videoSrc.includes('vimeo.com')))">
                    <video class="w-full h-full object-contain bg-black" controls autoplay muted playsinline webkit-playsinline poster="{{ asset('images/micro-jobs-video-poster.jpg') }}" :src="videoSrc || '{{ asset('videos/micro-jobs-promo-video.mp4') }}'">
                        Your browser does not support video playback.
                    </video>
                </template>
            </div>
        </div>
    </div>

    <!-- WhatsApp Live Chat Floating Widget -->
    @include('partials.whatsapp_widget')

    <!-- Admin Floating Visual Editor Mode Activator -->
    @if(auth()->check() && (auth()->user()->isAdmin() || in_array(auth()->user()->role, ['admin', 'superadmin'])) && !request()->has('editor'))
    <div class="fixed bottom-4 left-4 z-40 select-none">
        <a href="{{ request()->fullUrlWithQuery(['editor' => 1]) }}" 
           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-slate-950/95 hover:bg-slate-900 text-white border border-pink-500/60 shadow-2xl hover:scale-105 transition-all text-[11px] font-black backdrop-blur-md group">
            <svg class="w-3.5 h-3.5 text-pink-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
            <span>Visual Edit: OFF (Click to Edit)</span>
        </a>
    </div>
    @endif

    @stack('scripts')
</body>
</html>
