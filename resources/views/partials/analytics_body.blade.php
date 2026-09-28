@php
    $excludeAdmin = \App\Models\SiteSetting::get('tracking_exclude_admin', '1') === '1';
    $isStaffOrAdmin = auth()->check() && (auth()->user()->isAdmin() || in_array(auth()->user()->role, ['admin', 'superadmin']));
@endphp

@if(!$excludeAdmin || !$isStaffOrAdmin)

    {{-- Google Tag Manager (noscript body iframe) --}}
    @if(\App\Models\SiteSetting::get('google_tag_manager_enabled', '0') === '1' && \App\Models\SiteSetting::get('google_tag_manager_id'))
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ \App\Models\SiteSetting::get('google_tag_manager_id') }}"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
    @endif

    {{-- Facebook / Meta Pixel (noscript image) --}}
    @if(\App\Models\SiteSetting::get('facebook_pixel_enabled', '0') === '1' && \App\Models\SiteSetting::get('facebook_pixel_id'))
        <!-- Meta Pixel (noscript) -->
        <noscript><img height="1" width="1" style="display:none"
        src="https://www.facebook.com/tr?id={{ \App\Models\SiteSetting::get('facebook_pixel_id') }}&ev=PageView&noscript=1"
        /></noscript>
        <!-- End Meta Pixel (noscript) -->
    @endif

@endif
