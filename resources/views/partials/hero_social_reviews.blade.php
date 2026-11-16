@php
    $googleEnabled = \App\Models\SiteSetting::get('google_reviews_enabled', '1') === '1';
    $facebookEnabled = \App\Models\SiteSetting::get('facebook_reviews_enabled', '1') === '1';
    $trustpilotEnabled = \App\Models\SiteSetting::get('trustpilot_reviews_enabled', '1') === '1';

    $googleRating = \App\Models\SiteSetting::get('google_overall_rating', '4.9');
    $googleCount = \App\Models\SiteSetting::get('google_total_reviews_count', '180+');
    $googleUrl = \App\Models\SiteSetting::get('google_profile_url', 'https://maps.google.com');

    $facebookRating = \App\Models\SiteSetting::get('facebook_overall_rating', '5.0');
    $facebookCount = \App\Models\SiteSetting::get('facebook_total_reviews_count', '95+');
    $facebookUrl = \App\Models\SiteSetting::get('facebook_page_url', 'https://facebook.com');

    $trustpilotRating = \App\Models\SiteSetting::get('trustpilot_overall_rating', '4.8');
    $trustpilotCount = \App\Models\SiteSetting::get('trustpilot_total_reviews_count', '64+');
    $trustpilotUrl = \App\Models\SiteSetting::get('trustpilot_profile_url', 'https://trustpilot.com');

    $autoplaySpeed = (int) \App\Models\SiteSetting::get('hero_reviews_autoplay_speed', '4500');

    // Filter active platforms
    $activePlatforms = [];
    if ($googleEnabled) $activePlatforms[] = 'google';
    if ($facebookEnabled) $activePlatforms[] = 'facebook';
    if ($trustpilotEnabled) $activePlatforms[] = 'trustpilot';

    try {
        $platformReviews = \Illuminate\Support\Facades\Schema::hasTable('platform_reviews')
            ? \App\Models\PlatformReview::active()
                ->whereIn('platform', $activePlatforms)
                ->orderBy('order', 'asc')
                ->latest()
                ->get()
            : collect();
    } catch (\Throwable $e) {
        $platformReviews = collect();
    }

    // Prepare JSON for Alpine.js
    if ($platformReviews->isEmpty()) {
        $reviewsData = [
            [
                'id' => 100,
                'platform' => 'google',
                'platform_label' => 'Google Business',
                'name' => 'Nusrat Jahan',
                'avatar' => 'https://ui-avatars.com/api/?name=Nusrat+Jahan&background=4285F4&color=ffffff&bold=true&rounded=true&size=128',
                'title' => 'Freelancer',
                'rating' => 5.0,
                'text' => 'সেরা ট্রেইনিং ইন্সটিটিউট! লাইভ প্রজেক্ট সাপোর্ট এবং মেন্টরদের ডেডিকেশন ১০০ তে ১০০। সবাইকে রিকমেন্ড করব!',
                'date' => '২ সপ্তাহ আগে',
                'url' => 'https://maps.google.com',
            ],
            [
                'id' => 1,
                'platform' => 'google',
                'platform_label' => 'Google Business',
                'name' => 'তানভীর হাসান',
                'avatar' => 'https://ui-avatars.com/api/?name=Tanvir+Hasan&background=4285F4&color=ffffff&bold=true&rounded=true&size=128',
                'title' => 'Local Guide • ১৮টি রিভিউ',
                'rating' => 5.0,
                'text' => 'চাঁপাইনবাবগঞ্জে সেরা আইটি ট্রেনিং ইনস্টিটিউট। এখানকার প্র্যাকটিক্যাল ল্যাব ও মেন্টরদের ডেডিকেশন সত্যিই অসাধারণ!',
                'date' => '৩ দিন আগে',
                'url' => 'https://maps.google.com',
            ],
            [
                'id' => 5,
                'platform' => 'facebook',
                'platform_label' => 'Facebook',
                'name' => 'নুসরাত জাহান রিয়া',
                'avatar' => 'https://ui-avatars.com/api/?name=Nusrat+Ria&background=1877F2&color=ffffff&bold=true&rounded=true&size=128',
                'title' => 'UI/UX Designer',
                'rating' => 5.0,
                'text' => 'Morning-IT এর ল্যাব সাপোর্ট ও প্রতিটি টপিকের গভীর ব্যাখ্যা আমাকে আন্তর্জাতিক ক্লায়েন্টের সাথে কাজ করতে সক্ষম করেছে।',
                'date' => '১ সপ্তাহ আগে',
                'url' => 'https://facebook.com',
            ],
        ];
    } else {
        $reviewsData = $platformReviews->map(function ($r) {
            return [
                'id' => $r->id,
                'platform' => $r->platform,
                'platform_label' => $r->platform_label,
                'name' => $r->reviewer_name,
                'avatar' => $r->avatar_url,
                'title' => $r->reviewer_title ?? 'Verified Reviewer',
                'rating' => (float) $r->rating,
                'text' => $r->review_text,
                'date' => $r->review_date ?? 'Recently',
                'url' => $r->review_url,
            ];
        })->values()->all();
    }
@endphp

<div id="reviews" class="pt-2 max-w-lg w-full" x-data="heroReviewsHandler({
    reviews: {{ json_encode($reviewsData) }},
    autoplaySpeed: {{ $autoplaySpeed }}
})" x-init="init()">

    <!-- Top Platform Aggregate Badges Bar -->
    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-2">
        
        <!-- Overall Star Rating -->
        <div class="flex items-center text-amber-400 gap-0.5 shrink-0 py-0.5">
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <span class="text-[11px] sm:text-xs font-black text-slate-800 ml-1">4.9/5</span>
        </div>

        <span class="text-slate-300 hidden sm:inline">•</span>

        <!-- Google Business Pill -->
        @if($googleEnabled)
        <a href="{{ $googleUrl }}" target="_blank" rel="noopener noreferrer" 
           class="inline-flex items-center gap-1 sm:gap-1.5 px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full bg-slate-50 hover:bg-blue-50/80 border border-slate-200/90 hover:border-blue-300 text-[10px] sm:text-[11px] font-bold text-slate-700 hover:text-blue-700 transition-all group/badge"
           :class="currentReview && currentReview.platform === 'google' ? 'border-blue-400 bg-blue-50/70 text-blue-700 shadow-sm' : ''"
           title="Google Business Profile Reviews">
            <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 shrink-0" viewBox="0 0 24 24">
                <path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.7l3.1-3.1C17.3 1.8 14.8 1 12 1 7.4 1 3.5 3.6 1.6 7.4l3.7 2.9C6.2 7.3 8.9 5 12 5z"/>
                <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.6h6.5c-.3 1.5-1.1 2.8-2.4 3.7l3.7 2.9c2.2-2 3.7-5 3.7-8.9z"/>
                <path fill="#FBBC05" d="M5.3 14.7c-.2-.7-.4-1.5-.4-2.3 0-.8.2-1.6.4-2.3L1.6 7.2C.6 9.2 0 11.5 0 14s.6 4.8 1.6 6.8l3.7-2.9z"/>
                <path fill="#34A853" d="M12 23c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3.1 0-5.8-2.3-6.7-5.3L1.6 16c1.9 3.8 5.8 6.4 10.4 6.4z"/>
            </svg>
            <span>Google <b>{{ $googleRating }}★</b> <span class="text-slate-400">({{ $googleCount }})</span></span>
        </a>
        @endif

        <!-- Facebook Pill -->
        @if($facebookEnabled)
        <a href="{{ $facebookUrl }}" target="_blank" rel="noopener noreferrer" 
           class="inline-flex items-center gap-1 sm:gap-1.5 px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full bg-slate-50 hover:bg-blue-50/80 border border-slate-200/90 hover:border-blue-400 text-[10px] sm:text-[11px] font-bold text-slate-700 hover:text-[#1877F2] transition-all group/badge"
           :class="currentReview && currentReview.platform === 'facebook' ? 'border-blue-400 bg-blue-50/70 text-[#1877F2] shadow-sm' : ''"
           title="Facebook Page Reviews">
            <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-[#1877F2] shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            <span>Facebook <b>{{ $facebookRating }}★</b> <span class="text-slate-400">({{ $facebookCount }})</span></span>
        </a>
        @endif

        <!-- Trustpilot Pill -->
        @if($trustpilotEnabled)
        <a href="{{ $trustpilotUrl }}" target="_blank" rel="noopener noreferrer" 
           class="inline-flex items-center gap-1 sm:gap-1.5 px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full bg-slate-50 hover:bg-emerald-50/80 border border-slate-200/90 hover:border-emerald-300 text-[10px] sm:text-[11px] font-bold text-slate-700 hover:text-emerald-700 transition-all group/badge"
           :class="currentReview && currentReview.platform === 'trustpilot' ? 'border-emerald-400 bg-emerald-50/70 text-emerald-800 shadow-sm' : ''"
           title="Trustpilot Reviews">
            <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-[#00B67A] shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 .587l3.668 7.431 8.2 1.192-5.934 5.784 1.399 8.169L12 18.896l-7.333 3.857 1.399-8.169-5.934-5.784 8.2-1.192zm0 5.701l-2.223 4.505-4.972.723 3.598 3.507-.849 4.953L12 17.625l4.446 2.351-.849-4.953 3.598-3.507-4.972-.723z"/></svg>
            <span>Trustpilot <b>{{ $trustpilotRating }}★</b> <span class="text-slate-400">({{ $trustpilotCount }})</span></span>
        </a>
        @endif

    </div>

    <!-- Animated Dynamic Review Rotating Ticker Card -->
    <template x-if="reviews.length > 0">
        <div class="relative bg-gradient-to-r from-slate-50 via-white to-pink-50/30 rounded-2xl p-3 sm:p-4 border border-slate-200/90 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden group/card"
             @mouseenter="pauseAutoplay()"
             @mouseleave="startAutoplay()">
            
            <!-- Progress Line Indicator -->
            <div class="absolute top-0 left-0 h-[2.5px] bg-gradient-to-r from-pink-500 via-amber-400 to-emerald-400 transition-all duration-100 ease-linear rounded-t-2xl"
                 :style="`width: ${progressPercent}%`"></div>

            <div class="flex items-start justify-between gap-2 sm:gap-3">
                
                <!-- Left: Reviewer Avatar & Details -->
                <div class="flex items-start gap-2.5 sm:gap-3 min-w-0">
                    
                    <!-- Avatar with Verified Tick Badge -->
                    <div class="relative shrink-0 mt-0.5">
                        <img :src="currentReview.avatar" 
                             :alt="currentReview.name" 
                             class="w-9 h-9 sm:w-11 sm:h-11 rounded-full object-cover border-2 border-white shadow-sm ring-1 ring-slate-200/80">
                        
                        <!-- Mini Platform Badge Overlay -->
                        <div class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full bg-white shadow-md flex items-center justify-center p-0.5 border border-slate-100">
                            <!-- Google G -->
                            <template x-if="currentReview.platform === 'google'">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.7l3.1-3.1C17.3 1.8 14.8 1 12 1 7.4 1 3.5 3.6 1.6 7.4l3.7 2.9C6.2 7.3 8.9 5 12 5z"/><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.6h6.5c-.3 1.5-1.1 2.8-2.4 3.7l3.7 2.9c2.2-2 3.7-5 3.7-8.9z"/><path fill="#FBBC05" d="M5.3 14.7c-.2-.7-.4-1.5-.4-2.3 0-.8.2-1.6.4-2.3L1.6 7.2C.6 9.2 0 11.5 0 14s.6 4.8 1.6 6.8l3.7-2.9z"/><path fill="#34A853" d="M12 23c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3.1 0-5.8-2.3-6.7-5.3L1.6 16c1.9 3.8 5.8 6.4 10.4 6.4z"/></svg>
                            </template>
                            <!-- Facebook -->
                            <template x-if="currentReview.platform === 'facebook'">
                                <svg class="w-3 h-3 text-[#1877F2]" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </template>
                            <!-- Trustpilot -->
                            <template x-if="currentReview.platform === 'trustpilot'">
                                <svg class="w-3 h-3 text-[#00B67A]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 .587l3.668 7.431 8.2 1.192-5.934 5.784 1.399 8.169L12 18.896l-7.333 3.857 1.399-8.169-5.934-5.784 8.2-1.192zm0 5.701l-2.223 4.505-4.972.723 3.598 3.507-.849 4.953L12 17.625l4.446 2.351-.849-4.953 3.598-3.507-4.972-.723z"/></svg>
                            </template>
                        </div>
                    </div>

                    <!-- Content Details -->
                    <div class="min-w-0 space-y-1">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="text-xs sm:text-sm font-black text-slate-900 truncate" x-text="currentReview.name"></span>
                            
                            <!-- Verified Checkmark -->
                            <svg class="w-3.5 h-3.5 text-blue-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            
                            <span class="text-[10px] text-slate-400 font-medium truncate" x-text="'• ' + currentReview.title"></span>
                        </div>

                        <!-- 5 Gold Stars & Time -->
                        <div class="flex items-center gap-1.5 text-amber-400">
                            <div class="flex items-center gap-0.5">
                                <template x-for="i in 5" :key="i">
                                    <svg class="w-3 h-3" :class="i <= currentReview.rating ? 'fill-current text-amber-400' : 'text-slate-200 fill-current'" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                </template>
                            </div>
                            <span class="text-[11px] font-black text-slate-800" x-text="currentReview.rating.toFixed(1)"></span>
                            <span class="text-[10px] text-slate-400" x-text="'• ' + currentReview.date"></span>
                        </div>

                        <!-- Review Text Quote with Animation -->
                        <p class="text-xs text-slate-700 font-medium leading-snug line-clamp-2 pt-0.5" 
                           x-text="'“' + currentReview.text + '”'"
                           :title="currentReview.text">
                        </p>
                    </div>
                </div>

                <!-- Right: Navigation Controls & Dots -->
                <div class="flex flex-col items-end justify-between shrink-0 self-stretch pl-1 space-y-2">
                    
                    <!-- Micro Next / Prev Buttons -->
                    <div class="flex items-center gap-1 opacity-70 group-hover/card:opacity-100 transition-opacity">
                        <button @click="prev()" 
                                class="w-6 h-6 rounded-full bg-white hover:bg-pink-50 border border-slate-200 text-slate-500 hover:text-pink-600 flex items-center justify-center transition-colors shadow-xs" 
                                title="পূর্ববর্তী রিভিউ">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button @click="next()" 
                                class="w-6 h-6 rounded-full bg-white hover:bg-pink-50 border border-slate-200 text-slate-500 hover:text-pink-600 flex items-center justify-center transition-colors shadow-xs" 
                                title="পরবর্তী রিভিউ">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>

                    <!-- Slide Dots -->
                    <div class="flex items-center gap-1">
                        <template x-for="(r, idx) in reviews" :key="idx">
                            <button @click="goTo(idx)" 
                                    class="h-1 rounded-full transition-all duration-300"
                                    :class="currentIndex === idx ? 'w-4 bg-pink-600' : 'w-1 bg-slate-300 hover:bg-slate-400'"></button>
                        </template>
                    </div>

                </div>

            </div>

        </div>
    </template>

</div>

<script>
function heroReviewsHandler(config) {
    return {
        reviews: config.reviews || [],
        currentIndex: 0,
        autoplaySpeed: config.autoplaySpeed || 4500,
        timer: null,
        progressTimer: null,
        progressPercent: 0,
        isPaused: false,

        get currentReview() {
            if (!this.reviews.length) return null;
            return this.reviews[this.currentIndex] || this.reviews[0];
        },

        init() {
            if (this.reviews.length > 1) {
                this.startAutoplay();
            }
        },

        startAutoplay() {
            this.isPaused = false;
            this.clearTimers();
            
            const stepMs = 50;
            const totalSteps = this.autoplaySpeed / stepMs;
            let currentStep = 0;
            this.progressPercent = 0;

            this.progressTimer = setInterval(() => {
                if (this.isPaused) return;
                currentStep++;
                this.progressPercent = Math.min(100, (currentStep / totalSteps) * 100);

                if (currentStep >= totalSteps) {
                    this.next();
                    currentStep = 0;
                    this.progressPercent = 0;
                }
            }, stepMs);
        },

        pauseAutoplay() {
            this.isPaused = true;
        },

        clearTimers() {
            if (this.progressTimer) clearInterval(this.progressTimer);
            if (this.timer) clearInterval(this.timer);
        },

        next() {
            if (!this.reviews.length) return;
            this.currentIndex = (this.currentIndex + 1) % this.reviews.length;
            this.progressPercent = 0;
        },

        prev() {
            if (!this.reviews.length) return;
            this.currentIndex = (this.currentIndex - 1 + this.reviews.length) % this.reviews.length;
            this.progressPercent = 0;
        },

        goTo(index) {
            this.currentIndex = index;
            this.progressPercent = 0;
        }
    }
}
</script>
