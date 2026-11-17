@php
    $showCourses = \App\Models\SiteSetting::get('footer_courses_enabled', '0') === '1';
    $footerCourses = $showCourses ? \App\Models\Course::take(5)->get() : collect();

    // Some pages (e.g. Agency Services) replace direct WhatsApp CTAs with an
    // in-page "Book Free Consultation" order button, so the social icon is hidden there.
    $waHiddenRoutes = array_filter(array_map('trim', explode(',', (string) \App\Models\SiteSetting::get('whatsapp_widget_hidden_routes', ''))));
    $waCurrentPath = trim((string) parse_url(request()->getRequestUri(), PHP_URL_PATH), '/');
    $hideWhatsappSocial = $waCurrentPath !== '' && in_array($waCurrentPath, $waHiddenRoutes, true);
@endphp
<footer class="bg-[#070B19] text-slate-400 pt-12 sm:pt-16 pb-24 md:pb-12 border-t border-slate-800">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Main Footer Links Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 {{ $showCourses ? 'lg:grid-cols-5' : 'lg:grid-cols-4' }} gap-8 sm:gap-10 pb-10 sm:pb-12 border-b border-slate-800">
            
            <!-- Column 1: Brand & Official Social Icons (2 Cols) -->
            <div class="lg:col-span-2 space-y-5">
                <a href="{{ route('home') }}" class="inline-block">
                    <img src="{{ asset('images/logo-white.png') }}?v=4" alt="Morning-IT Logo" class="h-10 sm:h-11 w-auto object-contain">
                </a>
                
                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed md:pr-6" data-cms-text="footer_description">
                    @php
                        $footerDescRaw = \App\Models\SiteSetting::get('footer_description', '<strong>Morning-IT®</strong> is the prominent IT training institute and digital solutions firm based in <strong>Chapainawabganj Sadar, Bangladesh</strong>. Empowering students with project-based freelancing skills and helping local enterprises grow online.');
                        $footerDescClean = str_ireplace(['grow there ', 'there online presence'], ['grow their ', 'their online presence'], (string) $footerDescRaw);
                    @endphp
                    {!! $footerDescClean !!}
                </p>

                <!-- Official Vector Social Media Icons -->
                <div class="space-y-2.5 pt-1">
                    <div class="flex items-center gap-3 flex-wrap">
                        
                        <!-- Facebook -->
                        <a href="{{ \App\Models\SiteSetting::get('social_facebook', 'https://facebook.com') }}" target="_blank" rel="noopener noreferrer" 
                           class="w-10 h-10 rounded-full bg-[#1877F2] hover:brightness-110 transition-all flex items-center justify-center shadow-md transform hover:scale-105 shrink-0" title="Facebook">
                            <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>

                        <!-- YouTube -->
                        <a href="{{ \App\Models\SiteSetting::get('social_youtube', 'https://youtube.com') }}" target="_blank" rel="noopener noreferrer" 
                           class="w-10 h-10 rounded-full bg-[#FF0000] hover:brightness-110 transition-all flex items-center justify-center shadow-md transform hover:scale-105 shrink-0" title="YouTube">
                            <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                        </a>

                        <!-- WhatsApp -->
                        @if(!$hideWhatsappSocial)
                        <a href="{{ \App\Models\SiteSetting::get('social_whatsapp', 'https://wa.me/8801707240307') }}" target="_blank" rel="noopener noreferrer" 
                           class="w-10 h-10 rounded-full bg-[#25D366] hover:brightness-110 transition-all flex items-center justify-center shadow-md transform hover:scale-105 shrink-0" title="WhatsApp">
                            <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24">
                                <path d="M12.031 0C5.394 0 .017 5.378.017 12.016c0 2.121.554 4.189 1.607 6.012L0 24l6.164-1.616a11.96 11.96 0 0 0 5.867 1.532h.005c6.637 0 12.014-5.378 12.014-12.016 0-3.21-1.25-6.226-3.52-8.497A11.942 11.942 0 0 0 12.031 0zm0 22.017a10.01 10.01 0 0 1-5.1-1.395l-.366-.217-3.791.994 1.012-3.696-.238-.379a9.986 9.986 0 0 1-1.536-5.308c0-5.53 4.501-10.03 10.035-10.03 2.68 0 5.198 1.045 7.092 2.94 1.895 1.895 2.938 4.415 2.938 7.095 0 5.53-4.501 10.026-10.044 10.026zm5.503-7.519c-.302-.151-1.787-.882-2.064-.983-.277-.101-.478-.151-.68.151-.202.302-.782.983-.958 1.185-.177.202-.353.227-.655.076-.302-.151-1.275-.47-2.428-1.499-.897-.8-1.503-1.788-1.68-2.09-.176-.302-.019-.465.132-.616.136-.136.302-.353.453-.529.151-.177.202-.302.302-.504.101-.202.05-.378-.025-.529-.076-.151-.68-1.639-.933-2.245-.246-.59-.496-.51-.68-.52l-.58-.01c-.201 0-.528.076-.804.378-.277.302-1.057 1.033-1.057 2.52 0 1.487 1.082 2.924 1.233 3.125.151.202 2.13 3.252 5.16 4.561.721.312 1.284.498 1.723.638.724.23 1.383.198 1.904.12.58-.087 1.787-.73 2.039-1.436.252-.705.252-1.31.176-1.436-.075-.126-.277-.202-.579-.353z"/>
                            </svg>
                        </a>
                        @endif

                        <!-- LinkedIn -->
                        <a href="{{ \App\Models\SiteSetting::get('social_linkedin', 'https://linkedin.com') }}" target="_blank" rel="noopener noreferrer" 
                           class="w-10 h-10 rounded-full bg-[#0A66C2] hover:brightness-110 transition-all flex items-center justify-center shadow-md transform hover:scale-105 shrink-0" title="LinkedIn">
                            <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24">
                                <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                            </svg>
                        </a>

                        <!-- Instagram -->
                        <a href="{{ \App\Models\SiteSetting::get('social_instagram', 'https://instagram.com') }}" target="_blank" rel="noopener noreferrer" 
                           class="w-10 h-10 rounded-full bg-gradient-to-tr from-[#F58529] via-[#DD2A7B] to-[#8134AF] hover:brightness-110 transition-all flex items-center justify-center shadow-md transform hover:scale-105 shrink-0" title="Instagram">
                            <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>

                        <!-- Telegram -->
                        <a href="{{ \App\Models\SiteSetting::get('social_telegram', 'https://t.me') }}" target="_blank" rel="noopener noreferrer" 
                           class="w-10 h-10 rounded-full bg-[#229ED9] hover:brightness-110 transition-all flex items-center justify-center shadow-md transform hover:scale-105 shrink-0" title="Telegram">
                            <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24">
                                <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
                            </svg>
                        </a>

                        @if(\App\Models\SiteSetting::get('social_twitter'))
                        <!-- X (Twitter) -->
                        <a href="{{ \App\Models\SiteSetting::get('social_twitter') }}" target="_blank" rel="noopener noreferrer" 
                           class="w-10 h-10 rounded-full bg-black hover:bg-slate-900 border border-slate-700 hover:brightness-110 transition-all flex items-center justify-center shadow-md transform hover:scale-105 shrink-0" title="X (Twitter)">
                            <svg class="w-3.5 h-3.5 fill-white" viewBox="0 0 24 24">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 24.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                        </a>
                        @endif

                        <!-- Additional Custom Social Media Links & Logos -->
                        @php
                            $customSocialLinks = \App\Models\SiteSetting::getJson('custom_social_links', []);
                        @endphp

                        @foreach($customSocialLinks as $cSocial)
                            @if(!empty($cSocial['url']))
                                <a href="{{ $cSocial['url'] }}" target="_blank" rel="noopener noreferrer" 
                                   class="w-10 h-10 rounded-full hover:brightness-110 transition-all flex items-center justify-center shadow-md transform hover:scale-105 overflow-hidden shrink-0" 
                                   style="background-color: {{ $cSocial['bg_color'] ?? '#1e293b' }};" 
                                   title="{{ $cSocial['name'] ?? 'Social Link' }}">
                                    @if(!empty($cSocial['image_url']))
                                        <img src="{{ str_starts_with($cSocial['image_url'], 'http') ? $cSocial['image_url'] : asset(ltrim($cSocial['image_url'], '/')) }}" alt="{{ $cSocial['name'] ?? 'Social' }}" class="w-5 h-5 object-contain">
                                    @elseif(($cSocial['preset'] ?? '') === 'tiktok')
                                        <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-1.01-.02 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 2.89 3.5 2.72 1.56-.07 2.88-1.24 3.11-2.78.08-.66.07-1.33.07-2V.02z"/></svg>
                                    @elseif(($cSocial['preset'] ?? '') === 'discord')
                                        <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994.021-.041.001-.09-.041-.106a13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.929 1.793 8.18 1.793 12.061 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.894.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.028zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>
                                    @elseif(($cSocial['preset'] ?? '') === 'github')
                                        <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg>
                                    @elseif(($cSocial['preset'] ?? '') === 'threads')
                                        <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M12.186 24C5.46 24 0 18.665 0 12.052 0 5.44 5.46.104 12.186.104c6.64 0 11.956 5.216 12.054 11.838v.678h-3.414v-.678c-.09-4.757-3.92-8.583-8.64-8.583-4.81 0-8.772 3.937-8.772 8.693 0 4.756 3.962 8.693 8.772 8.693 3.498 0 6.541-2.072 7.893-5.111l3.076 1.488C21.464 21.056 17.158 24 12.186 24zm2.146-8.54c-1.077 1.134-2.529 1.76-4.103 1.76-3.158 0-5.728-2.482-5.728-5.534 0-3.053 2.57-5.535 5.728-5.535 3.159 0 5.729 2.482 5.729 5.535 0 .866-.21 1.704-.608 2.448l-1.018-1.374zm-4.103-.96c1.298 0 2.404-.848 2.766-2.028a3.176 3.176 0 0 0-.58-.337 2.378 2.378 0 0 0-2.186.337 2.383 2.383 0 0 0 0 2.028z"/></svg>
                                    @elseif(($cSocial['preset'] ?? '') === 'pinterest')
                                        <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.372 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738.098.119.112.224.083.345-.09.375-.291 1.199-.334 1.357-.056.208-.182.253-.419.151-1.564-.728-2.541-3.013-2.541-4.851 0-3.947 2.868-7.575 8.271-7.575 4.341 0 7.714 3.094 7.714 7.228 0 4.313-2.719 7.784-6.491 7.784-1.267 0-2.459-.659-2.868-1.439l-.779 2.968c-.282 1.077-1.045 2.427-1.558 3.255C9.88 23.834 10.924 24 12 24c6.627 0 12-5.373 12-12 0-6.628-5.373-12-12-12z"/></svg>
                                    @elseif(($cSocial['preset'] ?? '') === 'reddit')
                                        <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M12 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0zm5.01 4.744c.688 0 1.25.561 1.25 1.249a1.25 1.25 0 0 1-2.498.056l-2.597-.547-.8 3.747c1.824.07 3.48.632 4.674 1.488.308-.309.73-.491 1.207-.491.968 0 1.754.786 1.754 1.754 0 .716-.435 1.333-1.01 1.614a3.111 3.111 0 0 1 .042.52c0 2.694-3.13 4.87-7.004 4.87-3.874 0-7.004-2.176-7.004-4.87 0-.183.015-.366.043-.534A1.748 1.748 0 0 1 4.028 12c0-.968.786-1.754 1.754-1.754.463 0 .898.196 1.207.49 1.207-.883 2.878-1.43 4.744-1.487l.885-4.182a.342.342 0 0 1 .14-.197.35.35 0 0 1 .238-.042l2.906.617a1.214 1.214 0 0 1 1.108-.703zM9.25 12C8.561 12 8 12.562 8 13.25c0 .687.561 1.248 1.25 1.248.687 0 1.248-.561 1.248-1.249 0-.688-.561-1.249-1.249-1.249zm5.5 0c-.687 0-1.248.561-1.248 1.25 0 .687.561 1.248 1.249 1.248.688 0 1.249-.561 1.249-1.249 0-.687-.562-1.249-1.25-1.249zm-5.466 3.99a.327.327 0 0 0-.231.094.33.33 0 0 0 0 .463c.842.842 2.484.913 2.961.913.477 0 2.105-.056 2.961-.913a.361.361 0 0 0 .029-.463.33.33 0 0 0-.464 0c-.547.533-1.684.73-2.512.73-.828 0-1.979-.196-2.512-.73a.326.326 0 0 0-.232-.095z"/></svg>
                                    @else
                                        <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
                                    @endif
                                </a>
                            @endif
                        @endforeach

                    </div>
                </div>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold text-white uppercase tracking-wider font-heading">Quick Links</h4>
                <ul class="space-y-2 text-xs text-slate-400">
                    <li><a href="{{ route('home') }}" class="hover:text-pink-400 transition-colors">Home</a></li>
                    <li><a href="{{ route('courses.index') }}" class="hover:text-pink-400 transition-colors">All Courses</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-pink-400 transition-colors">Agency Services</a></li>
                    <li><a href="{{ route('training') }}" class="hover:text-pink-400 transition-colors">Professional Training</a></li>
                    <li>
                        <a href="https://mitlance.com/" target="_blank" rel="noopener noreferrer" class="hover:text-emerald-400 transition-colors flex items-center gap-1.5 group">
                            <span>Freelance Job</span>
                            <span class="px-1.5 py-0.2 rounded-full bg-emerald-500/20 group-hover:bg-emerald-500/30 text-emerald-400 text-[9px] font-extrabold flex items-center gap-0.5 border border-emerald-500/30 transition-colors">
                                <span>Earn</span>
                                <span>$</span>
                            </span>
                        </a>
                    </li>
                    <li><a href="{{ route('about') }}" class="hover:text-pink-400 transition-colors">About Us</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-pink-400 transition-colors">Contact</a></li>
                    <li><a href="https://bloodmap.morningit.org/" target="_blank" rel="noopener noreferrer" class="hover:text-pink-400 transition-colors flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse shrink-0"></span><span>Blood Map</span></a></li>
                </ul>
            </div>

            @if($showCourses)
            <!-- Column 3: Courses & Curriculum -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold text-white uppercase tracking-wider font-heading" data-cms-text="footer_courses_title">
                    {{ \App\Models\SiteSetting::get('footer_courses_title', 'Course Details') }}
                </h4>
                <ul class="space-y-2 text-xs text-slate-400">
                    @forelse($footerCourses as $fc)
                        <li>
                            <a href="{{ route('courses.show', $fc->slug) }}" class="hover:text-pink-400 transition-colors flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-pink-500 shrink-0"></span>
                                <span class="truncate">{{ $fc->title }}</span>
                            </a>
                        </li>
                    @empty
                        <li>
                            <a href="{{ route('courses.show', 'all-in-one-freelancing-course') }}" class="hover:text-pink-400 transition-colors flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-pink-500 shrink-0"></span>
                                <span>All In One Freelancing Course</span>
                            </a>
                        </li>
                    @endforelse
                    <li>
                        <a href="{{ route('courses.show', 'all-in-one-freelancing-course') }}#curriculum" class="hover:text-pink-400 transition-colors flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-pink-500/60 shrink-0"></span>
                            <span>Course Curriculum & Modules</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('courses.show', 'all-in-one-freelancing-course') }}#pricing" class="hover:text-pink-400 transition-colors flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-pink-500/60 shrink-0"></span>
                            <span>Admission & Schedule</span>
                        </a>
                    </li>
                    <li class="pt-1">
                        <a href="{{ route('courses.index') }}" class="text-pink-400 hover:text-pink-300 hover:underline font-bold inline-flex items-center gap-1">
                            <span>সব কোর্স দেখুন</span>
                            <span>→</span>
                        </a>
                    </li>
                </ul>
            </div>
            @endif

            <!-- Column 4: Contact & Campus -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold text-white uppercase tracking-wider font-heading">Campus & Support</h4>
                <p class="text-xs text-slate-400 leading-relaxed">
                    <strong class="text-white block">Tech Hub:</strong>
                    <span data-cms-text="site_address">{{ \App\Models\SiteSetting::get('site_address', 'Morning-IT Campus, Chapainawabganj Sadar, Rajshahi Division, Bangladesh') }}</span>
                </p>
                <div class="pt-1 space-y-1.5 text-xs text-slate-400">
                    <p><span class="text-slate-500">Hotline:</span> <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\SiteSetting::get('site_phone', '+880 1707-240307')) }}" class="text-white font-bold hover:text-pink-400" data-cms-text="site_phone">{{ \App\Models\SiteSetting::get('site_phone', '+880 1707-240307') }}</a></p>
                    <p><span class="text-slate-500">Email:</span> <a href="mailto:{{ \App\Models\SiteSetting::get('site_email', 'support@morning-it.com') }}" class="text-slate-300 hover:text-pink-400 break-all" data-cms-text="site_email">{{ \App\Models\SiteSetting::get('site_email', 'support@morning-it.com') }}</a></p>
                    <p><span class="text-slate-500">Website:</span> <a href="{{ \App\Models\SiteSetting::get('site_website', 'https://mitlance.com') }}" target="_blank" rel="noopener noreferrer" class="text-pink-400 hover:underline font-bold break-all" data-cms-text="site_website">{{ \App\Models\SiteSetting::get('site_website', 'https://mitlance.com') }}</a></p>
                </div>
            </div>

        </div>

        <!-- Bottom Copyright Bar -->
        <div class="pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-500 text-center md:text-left">
            
            <!-- Left: Institute Copyright (Developer credit removed) -->
            <p class="text-slate-400">
                © {{ date('Y') }} <strong class="text-white">{{ \App\Models\SiteSetting::get('site_name', 'Morning-IT') }}®</strong>. All rights reserved.
            </p>

            <!-- Right: Secondary Legal Links -->
            <div class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-xs">
                <a href="{{ route('about') }}" class="hover:text-slate-300 transition-colors">About Us</a>
                <a href="{{ route('privacy') }}" class="hover:text-slate-300 transition-colors">Privacy Policy</a>
                <a href="{{ route('terms') }}" class="hover:text-slate-300 transition-colors">Terms of Service</a>
                <a href="{{ route('contact') }}#campus-map" class="hover:text-slate-300 transition-colors">Campus Map</a>
            </div>

        </div>

    </div>
</footer>
