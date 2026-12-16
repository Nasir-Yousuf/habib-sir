@php
    $routeVariantMap = [
        'home' => 'v1',
        'tours.index' => 'v2',
        'tailor-made' => 'v2',
        'destinations.index' => 'v3',
        'attractions.index' => 'v3',
        'about' => 'v4',
        'about.us' => 'v4',
        'about.bangladesh' => 'v4',
        'about.partners' => 'v8',
        'gallery.index' => 'v5',
        'services.index' => 'v6',
        'blog.index' => 'v7',
        'archive.index' => 'v8',
        'faq' => 'v8',
        'privacy' => 'v8',
        'terms' => 'v8',
        'contact.index' => 'v9',
        'my-bookings' => 'v9',
        'login' => 'v9',
        'register' => 'v9',
    ];

    $routeName = request()->route()?->getName() ?? '';
    $variants = ['v1', 'v2', 'v3', 'v4', 'v5', 'v6', 'v7', 'v8', 'v9'];

    if (isset($routeVariantMap[$routeName])) {
        $variant = $routeVariantMap[$routeName];
    } else {
        // Detail pages (tours.show, destinations.show, blog.show, etc.) get a deterministic
        // variant per URL path so each destination/tour/story feels distinct.
        $hash = abs(crc32(request()->path()));
        $variant = $variants[$hash % count($variants)];
    }

    $bgColors = [
        'v1' => '#f7fbff',
        'v2' => 'linear-gradient(to bottom, #ff7e5f, #feb47b)',
        'v3' => 'radial-gradient(circle at center, #1b2735 0%, #090a0f 100%)',
        'v4' => '#fdf5e6',
        'v5' => 'linear-gradient(180deg, #00c9ff 0%, #0077b6 45%, #03045e 100%)',
        'v6' => '#010b14',
        'v7' => 'linear-gradient(to bottom, #0f0c29, #302b63, #24243e)',
        'v8' => 'linear-gradient(to bottom, #1a1a2e, #16213e)',
        'v9' => 'linear-gradient(135deg, #0a2e0a 0%, #1a4a1a 100%)',
    ];
    $initialBg = $bgColors[$variant] ?? '#f7fbff';
    $customShortName = trim((string) ($siteSettings['preloader_short_name'] ?? ''));
    if ($customShortName !== '') {
        $preloaderBrand = $customShortName;
    } else {
        $rawCompany = trim((string) ($siteSettings['company_name'] ?? 'Bongo Tanbo Travels'));
        $preloaderBrand = strcasecmp($rawCompany, 'Bongo Tanbo Travels') === 0 ? 'Bongotanbo' : \Illuminate\Support\Str::words($rawCompany, 2, '');
    }
@endphp

<!-- Page Preloader ({{ strtoupper($variant) }}) -->
@if($variant !== 'v1' && file_exists(public_path('css/preloader-variants.min.css')))
    <link rel="stylesheet" href="{{ asset('css/preloader-variants.min.css') }}?v={{ filemtime(public_path('css/preloader-variants.min.css')) }}">
@endif
<div id="preloader" class="preloader {{ $variant }}" style="background: {{ $initialBg }};" aria-hidden="true">
    @if ($variant === 'v1')
        <div class="clouds">
            <i class="fas fa-cloud cloud"></i>
            <i class="fas fa-cloud cloud"></i>
            <i class="fas fa-cloud cloud"></i>
        </div>
        <div class="travel-hero mx-auto">
            <div class="plane-wrapper">
                <i class="fas fa-plane"></i>
            </div>
            <div class="earth-wrapper">
                <i class="fas fa-globe-asia"></i>
            </div>
        </div>
        <div class="txt-loading">
            @foreach(mb_str_split($preloaderBrand) as $idx => $letter)
                <span style="animation-delay: {{ $idx * 0.1 }}s;">{{ $letter }}</span>
            @endforeach
        </div>
        <p class="mt-3 text-uppercase fw-bold preloader-subtitle">Adventure</p>

    @elseif ($variant === 'v2')
        <div class="sun"></div>
        <div class="birds-wrapper">
            <i class="fas fa-dove bird" style="top: 0;"></i>
            <i class="fas fa-dove bird" style="top: 25px;"></i>
            <i class="fas fa-dove bird" style="top: -10px;"></i>
        </div>
        <div class="balloon">
            <svg width="90" height="104" viewBox="0 0 64 74" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M32 4C17.64 4 8 14.5 8 27.5C8 39.2 19.5 49.5 24 54H40C44.5 49.5 56 39.2 56 27.5C56 14.5 46.36 4 32 4Z" fill="white" fill-opacity="0.95"/>
                <path d="M32 4C25 4 20 14.5 20 27.5C20 39.2 26 49.5 28 54H36C38 49.5 44 39.2 44 27.5C44 14.5 39 4 32 4Z" fill="#ff7e5f" fill-opacity="0.35"/>
                <line x1="25" y1="54" x2="27" y2="61" stroke="white" stroke-width="2" stroke-linecap="round"/>
                <line x1="39" y1="54" x2="37" y2="61" stroke="white" stroke-width="2" stroke-linecap="round"/>
                <rect x="25" y="61" width="14" height="9" rx="2" fill="white"/>
            </svg>
        </div>
        <div class="text-box">
            <div class="site-title">{{ $preloaderBrand }}</div>
            <div class="sub-title">Curated Journeys</div>
        </div>

    @elseif ($variant === 'v3')
        <div class="stars">
            <span class="star"></span>
            <span class="star"></span>
            <span class="star"></span>
            <span class="star"></span>
            <span class="star"></span>
        </div>
        <div class="rocket-wrapper">
            <div class="ring"></div>
            <i class="fas fa-rocket rocket"></i>
        </div>
        <div class="text-box">
            <div class="site-title">{{ $preloaderBrand }}</div>
            <div class="sub-title">Explore Destinations</div>
        </div>

    @elseif ($variant === 'v4')
        <div class="compass-wrapper">
            <i class="far fa-compass compass"></i>
        </div>
        <div class="text-box">
            <div class="site-title">{{ $preloaderBrand }}</div>
            <div class="sub-title">Bangladesh &bull; Japan Heritage</div>
        </div>

    @elseif ($variant === 'v5')
        <div class="bubbles">
            <span class="bubble"></span>
            <span class="bubble"></span>
            <span class="bubble"></span>
            <span class="bubble"></span>
            <span class="bubble"></span>
        </div>
        <div class="diver">
            <i class="fas fa-anchor"></i>
        </div>
        <div class="text-box">
            <div class="site-title">{{ $preloaderBrand }}</div>
            <div class="sub-title">Coastal &amp; Riverine Wonders</div>
        </div>
        <div class="waves">
            <div class="wave wave1"></div>
            <div class="wave wave2"></div>
            <div class="wave wave3"></div>
        </div>

    @elseif ($variant === 'v6')
        <div class="aurora">
            <div class="aurora-band"></div>
            <div class="aurora-band"></div>
            <div class="aurora-band"></div>
        </div>
        <div class="v6-stars">
            @for ($i = 0; $i < 8; $i++)
                <span class="v6-star"></span>
            @endfor
        </div>
        <div class="icon-group">
            <i class="fas fa-mountain mountain"></i>
            <i class="fas fa-hiking hiker"></i>
        </div>
        <div class="text-box">
            <div class="site-title">{{ $preloaderBrand }}</div>
            <div class="sub-title">Tailored Travel Services</div>
        </div>

    @elseif ($variant === 'v7')
        <div class="stars-v7">
            <span class="star-v7" style="left:12%; top:18%; animation-delay:0.2s;"></span>
            <span class="star-v7" style="left:28%; top:32%; animation-delay:0.8s;"></span>
            <span class="star-v7" style="left:45%; top:14%; animation-delay:1.2s;"></span>
            <span class="star-v7" style="left:62%; top:26%; animation-delay:0.5s;"></span>
            <span class="star-v7" style="left:78%; top:40%; animation-delay:1.5s;"></span>
            <span class="star-v7" style="left:18%; top:55%; animation-delay:0.9s;"></span>
        </div>
        <div class="shooting-star"></div>
        <i class="fas fa-moon moon"></i>
        <div class="text-box">
            <div class="site-title">{{ $preloaderBrand }}</div>
            <div class="sub-title">Travel Journal &amp; Stories</div>
        </div>
        <div class="pyramids">
            <div class="pyramid small"></div>
            <div class="pyramid"></div>
            <div class="pyramid small"></div>
        </div>
        <div class="camel-path">
            <div class="camel">
                <svg width="48" height="40" viewBox="0 0 64 52" fill="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M54 14c-1.5-2-4-2-5.5 0l-2.5 3.5-4 5.5c-2.5-3.5-6-8-10.5-8-4.5 0-7.5 3.5-9.5 7-2-2.5-4.5-4.5-7.5-4.5-3.5 0-6.5 3-7.5 6.5L5 25c-1.5.5-2 2-1.5 3.5.5 1 1.5 1.5 2.5 1.5h2l2 14c0 1.5 1 2.5 2.5 2.5S15 45.5 15 44l1-10h5l1 10c0 1.5 1 2.5 2.5 2.5S27 45.5 27 44l1-11h9l1 11c0 1.5 1 2.5 2.5 2.5S43 45.5 43 44l1-11h3c2 0 4-1.5 5-3.5l4-9.5 1.5-1c1.5-1 1.5-3.5.5-5z"/>
                </svg>
            </div>
        </div>

    @elseif ($variant === 'v8')
        <div class="mist-container">
            <div class="mist"></div>
            <div class="mist"></div>
        </div>
        @foreach ([12, 28, 44, 62, 78, 88] as $idx => $leftPos)
            <span class="sakura" style="left: {{ $leftPos }}%; animation-duration: {{ 6 + ($idx % 3) * 2 }}s; animation-delay: {{ $idx * 0.6 }}s;">&#10047;</span>
        @endforeach
        <div class="zen-scene">
            <div class="enso-ring"></div>
            <i class="fas fa-torii-gate zen-icon"></i>
        </div>
        <div class="text-box">
            <div class="site-title">{{ $preloaderBrand }}</div>
            <div class="sub-title">Japan &amp; Cultural Archive</div>
        </div>
        <div class="mountain-line"></div>

    @elseif ($variant === 'v9')
        <div class="trees-container">
            <i class="fas fa-tree tree"></i>
            <i class="fas fa-tree tree"></i>
            <i class="fas fa-tree tree"></i>
        </div>
        <span class="firefly" style="left: 25%; top: 35%; animation-delay: 0s;"></span>
        <span class="firefly" style="left: 65%; top: 45%; animation-delay: 1.5s;"></span>
        <span class="firefly" style="left: 45%; top: 25%; animation-delay: 3s;"></span>
        <div class="camp-scene">
            <i class="fas fa-fire campfire"></i>
        </div>
        <div class="text-box">
            <div class="site-title">{{ $preloaderBrand }}</div>
            <div class="sub-title">Connect With Us</div>
        </div>
    @endif
</div>
