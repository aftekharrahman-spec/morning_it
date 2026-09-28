@php
    $excludeAdmin = \App\Models\SiteSetting::get('tracking_exclude_admin', '1') === '1';
    $isStaffOrAdmin = auth()->check() && (auth()->user()->isAdmin() || in_array(auth()->user()->role, ['admin', 'superadmin']));
@endphp

{{-- Google Search Console Verification Meta Tag (Always rendered for search crawlers) --}}
@if(\App\Models\SiteSetting::get('google_search_console_enabled', '0') === '1' && \App\Models\SiteSetting::get('google_search_console_token'))
    <!-- Google Search Console Verification -->
    <meta name="google-site-verification" content="{{ \App\Models\SiteSetting::get('google_search_console_token') }}" />
@endif

{{-- Marketing Tracking Scripts (Skip if user is Admin and excludeAdmin is enabled) --}}
@if(!$excludeAdmin || !$isStaffOrAdmin)

    {{-- 1. Google Tag Manager (GTM) --}}
    @if(\App\Models\SiteSetting::get('google_tag_manager_enabled', '0') === '1' && \App\Models\SiteSetting::get('google_tag_manager_id'))
        <!-- Google Tag Manager -->
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','{{ \App\Models\SiteSetting::get('google_tag_manager_id') }}');</script>
        <!-- End Google Tag Manager -->
    @endif

    {{-- 2. Google Analytics 4 (GA4) --}}
    @if(\App\Models\SiteSetting::get('google_analytics_enabled', '0') === '1' && \App\Models\SiteSetting::get('google_analytics_id'))
        <!-- Google Analytics 4 (GA4) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ \App\Models\SiteSetting::get('google_analytics_id') }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ \App\Models\SiteSetting::get('google_analytics_id') }}', {
                'send_page_view': true
            });
        </script>
        <!-- End Google Analytics 4 -->
    @endif

    {{-- 3. Facebook / Meta Pixel --}}
    @if(\App\Models\SiteSetting::get('facebook_pixel_enabled', '0') === '1' && \App\Models\SiteSetting::get('facebook_pixel_id'))
        <!-- Meta Pixel Code -->
        <script>
            !function(f,b,e,v,n,t,s)
            {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};
            if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
            n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t,s)}(window, document,'script',
            'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '{{ \App\Models\SiteSetting::get('facebook_pixel_id') }}');
            fbq('track', 'PageView');
        </script>
        <!-- End Meta Pixel Code -->
    @endif

@endif
