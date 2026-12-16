<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    @php
        $siteBrandName = $siteSettings['company_name'] ?? 'Bongo Tanbo Travels';
        $rawLogo = $siteSettings['site_logo'] ?? 'assets/images/logo.webp';
        $siteLogoUrl = asset($rawLogo);
        $uiLogoUrl = \App\Services\SiteCacheService::uiLogoUrl($rawLogo);
        $heroPreloadImg = (isset($destinations) && $destinations->isNotEmpty())
            ? ($destinations->first()->banner_image ?? 'assets/images/sundorbon.webp')
            : ($navDestinations?->where('is_featured', true)->first()?->banner_image ?? 'assets/images/sundorbon.webp');
        $heroPreloadData = \App\Services\SiteCacheService::responsiveHeroImage($heroPreloadImg);
        $styleRelPath = file_exists(public_path('css/style.min.css')) ? 'css/style.min.css' : 'css/style.css';
        $mainJsRelPath = file_exists(public_path('js/main.min.js')) ? 'js/main.min.js' : 'js/main.js';
        $isBnLang = str_contains((string) request()->cookie('googtrans', ''), '/bn');
    @endphp

    <!-- Early Resource Hints & Preload LCP Hero Image on Homepage -->
    @if(request()->routeIs('home'))
        <link rel="preload"
              as="image"
              href="{{ $heroPreloadData['src'] }}"
              @if($heroPreloadData['srcset']) imagesrcset="{{ $heroPreloadData['srcset'] }}" imagesizes="100vw" @endif
              fetchpriority="high">
    @endif
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <title>@yield('title', 'Discover Unique Travel Experiences | ' . $siteBrandName)</title>
    <meta name="description" content="@yield('meta_description', $siteBrandName . ' is a premier Bangladesh-Japan joint venture travel agency offering tailor-made inbound, outbound, cultural, and eco tours.')">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <meta name="theme-color" content="#d34038">

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $siteBrandName }}">
    <meta property="og:locale" content="en_US">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', $siteBrandName . ' | Bangladesh & Japan Tour Specialist')">
    <meta property="og:description" content="@yield('meta_description', 'Discover unique tailor-made travel packages across Bangladesh and Japan.')">
    <meta property="og:image" content="@yield('meta_image', $siteLogoUrl)">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $siteBrandName . ' | Bangladesh & Japan Tour Specialist')">
    <meta name="twitter:description" content="@yield('meta_description', 'Discover unique tailor-made travel packages across Bangladesh and Japan.')">
    <meta name="twitter:image" content="@yield('meta_image', $siteLogoUrl)">

    <!-- Canonical URL -->
    <link rel="canonical" href="@yield('canonical_url', url()->current())">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ $siteLogoUrl }}" type="image/x-icon">

    <!-- CSS Frameworks & Google Fonts -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap-public.min.css') }}?v={{ filemtime(public_path('css/bootstrap-public.min.css')) }}">
    <link id="btFaStylesLink" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet" media="print" data-deferred-style="1">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"></noscript>

    <link id="btGoogleFontsLink" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet" media="print" data-async-style="1">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet"></noscript>

    @if($isBnLang)
        <link id="btBengaliFontLink" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;600;700&display=swap" rel="stylesheet" media="print" data-async-style="1">
    @else
        <link id="btBengaliGlyphLink" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;600;700&text=%E0%A6%AC%E0%A6%BE%E0%A6%82%E0%A6%B2%E0%A6%BE%E0%A7%B3&display=swap" rel="stylesheet" media="print" data-async-style="1">
    @endif
    <noscript><link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;600;700&display=swap" rel="stylesheet"></noscript>

    <link id="btSecondaryFontsLink" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Prompt:wght@600;700&family=Seaweed+Script&display=swap" rel="stylesheet" media="print" data-deferred-style="1">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Prompt:wght@600;700&family=Seaweed+Script&display=swap" rel="stylesheet"></noscript>

    <script nonce="{{ $cspNonce ?? '' }}">
        (function(){
            document.querySelectorAll('link[data-async-style]').forEach(function(link){
                if (link.sheet) { link.media = 'all'; }
                link.addEventListener('load', function(){ this.media = 'all'; });
            });
            var activateDeferred = function(){
                document.querySelectorAll('link[data-deferred-style]').forEach(function(link){
                    link.media = 'all';
                });
            };
            if (document.readyState === 'complete') {
                activateDeferred();
            } else {
                window.addEventListener('load', activateDeferred, { once: true });
            }
        })();
    </script>

    <!-- Custom Brand Stylesheet (Cache-busted) -->
    <link rel="stylesheet" href="{{ asset($styleRelPath) }}?v={{ filemtime(public_path($styleRelPath)) }}">
    <style>
        /* Critical preloader layout to prevent unstyled flash before external CSS paints */
        .preloader { position: fixed; inset: 0; width: 100%; min-height: 100vh; z-index: 9999999; display: flex; flex-direction: column; align-items: center; justify-content: center; pointer-events: none; }
        .preloader.loaded { opacity: 0; visibility: hidden; }
    </style>

    @yield('extra_css')
    @yield('structured_data')
</head>
<body>
    @include('components.preloader')
    <script nonce="{{ $cspNonce ?? '' }}">
        try {
            if (sessionStorage.getItem('bt_preloader_seen') === '1' || sessionStorage.getItem('bt_nav_pending')) {
                var pl = document.getElementById('preloader');
                if (pl) pl.classList.add('loaded');
            }
        } catch (e) {}
    </script>
    @include('components.nav-loader', ['mode' => 'public', 'brand' => $siteBrandName, 'logo' => $uiLogoUrl])

    <!-- Plane Cursor SVG (Bangladesh-Japan Joint Venture Livery, nose pointing +X) -->
    <svg id="plane-cursor-svg" width="54" height="54" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" style="left:0;top:0;display:none;">
        <defs>
            <linearGradient id="planeBodyGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" stop-color="#ffffff"/>
                <stop offset="65%" stop-color="#f8fafc"/>
                <stop offset="100%" stop-color="#cbd5e1"/>
            </linearGradient>
            <linearGradient id="planeWingGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#ffffff"/>
                <stop offset="100%" stop-color="#94a3b8"/>
            </linearGradient>
        </defs>
        <!-- Far Wing, Wingtip & Engine -->
        <path d="M26 29 L17 8 L23 8 L36 27 Z" fill="url(#planeWingGrad)" stroke="#64748b" stroke-width="0.6" stroke-linejoin="round"/>
        <path d="M17 8 L20.5 8 L21.5 11.5 L18.5 11.5 Z" fill="#006a4e"/>
        <ellipse cx="27" cy="20" rx="3.4" ry="1.9" fill="#006a4e" stroke="#1e293b" stroke-width="0.4"/>
        <!-- Vertical Tail Fin (Bangladesh Forest Green + Hinomaru/Lal-Sobuj Red Sun) -->
        <path d="M12 29 L5 16 L12.5 16 L19.5 28 Z" fill="#006a4e" stroke="#004d38" stroke-width="0.6" stroke-linejoin="round"/>
        <circle cx="11.8" cy="21.5" r="2.7" fill="#d34038"/>
        <!-- Horizontal Tail Stabilizer (Bottom) -->
        <path d="M13 35 L8 42 L13 42 L18 35 Z" fill="#cbd5e1" stroke="#64748b" stroke-width="0.6" stroke-linejoin="round"/>
        <!-- Fuselage -->
        <path d="M8 32 C8 29.3 12 27.3 20 27.3 L47 27.3 C54 27.3 59 29.8 60.5 32 C59 34.2 54 36.7 47 36.7 L20 36.7 C12 36.7 8 34.7 8 32 Z" fill="url(#planeBodyGrad)" stroke="#64748b" stroke-width="0.7"/>
        <!-- Dual Bangladesh Green & Japan Crimson Livery Stripes -->
        <path d="M13 31.1 L53.5 31.1" stroke="#006a4e" stroke-width="1.15" stroke-linecap="round"/>
        <path d="M13 32.9 L53.5 32.9" stroke="#d34038" stroke-width="1.15" stroke-linecap="round"/>
        <!-- Cockpit Windshield -->
        <path d="M51 29.1 C54.5 29.4 56.8 30.5 57.6 31.8 L52.5 31.8 C51.8 30.8 51.2 29.9 51 29.1 Z" fill="#0f172a"/>
        <path d="M52 29.5 C54 29.7 55.6 30.4 56.2 31.1" stroke="#7dd3fc" stroke-width="0.7" stroke-linecap="round" fill="none"/>
        <!-- Near Wing, Wingtip & Engine -->
        <path d="M26 35 L16 56 L23 56 L37 36 Z" fill="url(#planeWingGrad)" stroke="#64748b" stroke-width="0.6" stroke-linejoin="round"/>
        <path d="M16 56 L19.8 56 L21 52.5 L17.6 52.5 Z" fill="#d34038"/>
        <ellipse cx="27" cy="44" rx="3.5" ry="2.0" fill="#006a4e" stroke="#1e293b" stroke-width="0.4"/>
        <ellipse cx="29.9" cy="44" rx="0.9" ry="1.5" fill="#cbd5e1"/>
    </svg>

    <!-- Header -->
    @include('components.header')

    <!-- Flash Alert Banners (rendered only when present) -->
    @if(session()->hasAny(['success', 'info', 'warning', 'error']) || (isset($errors) && $errors->any()))
        <div class="pt-3">
            @include('components.alert')
        </div>
    @endif

    <!-- Main Dynamic Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('components.footer')

    <!-- Fullscreen Search Modal -->
    @include('components.search-modal')

    <!-- Mobile Drawer -->
    @include('components.mobile-drawer')

    <!-- Floating Social & Travel AI Assistant Stack -->
    @include('components.travel-ai')

    <!-- Plane Cursor Effect Toggle -->
    <div class="cursor-toggle-wrapper">
        <label class="cursor-switch" aria-label="Toggle plane cursor effect">
            <input type="checkbox" id="cursor-effect-toggle">
            <span class="cursor-slider">
                <i class="fas fa-plane"></i>
            </span>
        </label>
        <span class="toggle-label">Cursor Effect</span>
    </div>

    <!-- Scripts (Deferred for non-blocking FCP) -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}" nonce="{{ $cspNonce ?? '' }}" defer></script>
    <script src="{{ asset($mainJsRelPath) }}?v={{ filemtime(public_path($mainJsRelPath)) }}" nonce="{{ $cspNonce ?? '' }}" defer></script>
    @yield('extra_js')
</body>
</html>
