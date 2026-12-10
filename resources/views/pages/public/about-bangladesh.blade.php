@extends('layouts.public')

@section('title', 'About Bangladesh | Land of Rivers, Heritage & Districts | Bongo Tanbo Travels')
@section('meta_description', 'Discover Bangladesh: 8 divisions, 64 districts, 700+ rivers, 120 km+ Cox’s Bazar sea beach, UNESCO heritage sites, six unique seasons, and vibrant festivals.')

@section('extra_css')
<style>
    .bd-hero {
        background: linear-gradient(135deg, rgba(0, 56, 38, 0.90) 0%, rgba(14, 27, 39, 0.86) 60%, rgba(128, 158, 64, 0.78) 100%),
                    url('{{ asset($siteSettings['about_bangladesh_banner'] ?? 'assets/images/sundorbon.webp') }}') center/cover no-repeat;
        padding: 48px 0 42px;
    }
    .bd-stat-pill {
        background: rgba(255, 255, 255, 0.10);
        border: 1px solid rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(8px);
        border-radius: 16px;
        padding: 18px 22px;
        transition: transform 0.25s ease, background 0.25s ease;
    }
    .bd-stat-pill:hover {
        transform: translateY(-4px);
        background: rgba(255, 255, 255, 0.16);
    }
    .bd-fact-card {
        border: 1px solid rgba(0, 106, 78, 0.12);
        border-radius: 16px;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .bd-fact-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08) !important;
    }
    .bd-icon-circle {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(128, 158, 64, 0.14);
        color: #006a4e;
        font-size: 22px;
        flex-shrink: 0;
    }
    .bd-division-btn {
        border: 1px solid #dee2e6;
        background: #fff;
        color: #1e293b;
        border-radius: 50px;
        padding: 8px 18px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s ease;
    }
    .bd-division-btn.active, .bd-division-btn:hover {
        background: #006a4e;
        border-color: #006a4e;
        color: #fff;
    }
    .bd-culture-banner {
        background: linear-gradient(135deg, #004d38 0%, #0f2922 65%, #1e3a2f 100%);
    }
    .bd-culture-item {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 16px;
        padding: 24px;
        height: 100%;
    }
    .bd-season-card {
        border-radius: 16px;
        padding: 22px;
        height: 100%;
        border: 1px solid rgba(0, 0, 0, 0.06);
        transition: transform 0.25s ease;
    }
    .bd-season-card:hover {
        transform: translateY(-4px);
    }
</style>
@endsection

@section('content')
@php
    $bdCms = $cmsSections['about_bangladesh'] ?? null;
    $bdContent = $bdCms?->content ?? [];
    $bdStats = !empty($bdContent['stats']) ? $bdContent['stats'] : [
        ['value' => '120 km+', 'label' => 'Longest Sea Beach'],
        ['value' => '6', 'label' => 'Unique Seasons'],
        ['value' => '700+', 'label' => 'Rivers'],
        ['value' => '2', 'label' => 'UNESCO Heritage Sites'],
    ];
    $bdArch = !empty($bdContent['archaeology']) ? $bdContent['archaeology'] : [
        ['badge' => 'UNESCO World Heritage', 'title' => 'Somapura Mahavihara — Paharpur', 'icon' => 'fas fa-university', 'desc' => 'One of the largest Buddhist monasteries south of the Himalayas, dating to the 8th century CE. Renowned for intricate terracotta artwork and architectural brilliance.'],
        ['badge' => '3rd Century BCE', 'title' => 'Mahasthangarh — Bogura', 'icon' => 'fas fa-gopuram', 'desc' => 'One of the oldest known urban archaeological sites in South Asia, bearing witness to ancient Pundranagar and centuries of empires.'],
        ['badge' => 'UNESCO World Heritage', 'title' => 'Sixty Dome Mosque — Bagerhat', 'icon' => 'fas fa-mosque', 'desc' => 'A breathtaking 15th-century masterpiece of Islamic brick and terracotta architecture reflecting the golden era of the Bengal Sultanate.'],
        ['badge' => 'Mughal Era — 17th Century', 'title' => 'Lalbagh Fort — Old Dhaka', 'icon' => 'fas fa-fort-awesome', 'desc' => 'A magnificent 17th-century Mughal fortress complex begun in 1678, featuring serene Persian-inspired gardens, a mosque, and the tomb of Bibi Pari.'],
    ];
    $bdFestivals = !empty($bdContent['festivals']) ? $bdContent['festivals'] : [
        ['icon' => 'fas fa-gift', 'title' => 'Pohela Boishakh', 'desc' => 'Celebrated with vibrant processions, traditional music, and festive fairs across the nation every April 14th.'],
        ['icon' => 'fas fa-music', 'title' => 'Baul & Folk Music', 'desc' => 'Rooted in mystical Sufi and Bengali spiritual traditions, performed by wandering minstrels with ektara and dotara.'],
        ['icon' => 'fas fa-th', 'title' => 'Jamdani Weaving', 'desc' => 'A UNESCO-recognized intangible cultural heritage — handloom muslin art among the finest textiles ever crafted.'],
        ['icon' => 'fas fa-palette', 'title' => 'Nakshi Kantha', 'desc' => 'Intricately hand-stitched embroidered quilts rich with rural folk motifs, poetry, and generational storytelling.'],
    ];
    $bdLandscapes = !empty($bdContent['landscapes']) ? $bdContent['landscapes'] : [
        ['tag' => 'World Record', 'title' => "Cox's Bazar", 'icon' => 'fas fa-umbrella-beach', 'img' => 'assets/images/hero-coxs-bazar.jpg', 'slug' => 'coxs-bazar', 'desc' => "The world's longest unbroken natural sandy sea beach, stretching over 120 kilometers along the Bay of Bengal."],
        ['tag' => 'UNESCO Site', 'title' => 'The Sundarbans', 'icon' => 'fas fa-tree', 'img' => 'assets/images/sundorbon.webp', 'slug' => 'the-sundarbans', 'desc' => 'The largest mangrove forest on Earth, home to the Royal Bengal Tiger, spotted deer, and extraordinary birdlife.'],
        ['tag' => 'Hill Tracts', 'title' => 'Bandarban', 'icon' => 'fas fa-mountain', 'img' => 'assets/images/hero-bandarban.webp', 'slug' => 'bandarban-hill-district', 'desc' => 'A dramatic landscape of cloud-kissed rolling hills, cascading waterfalls, and indigenous tribal cultures.'],
        ['tag' => 'Tea Country', 'title' => 'Srimangal', 'icon' => 'fas fa-leaf', 'img' => 'assets/images/tea-garden.webp', 'slug' => 'srimangal-tea-garden', 'desc' => 'Vast rolling tea gardens and lush rainforest wetlands. The "Tea Capital" is a paradise for nature lovers.'],
        ['tag' => 'River Life', 'title' => 'Padma River', 'icon' => 'fas fa-water', 'img' => 'assets/images/kaptai-lake.webp', 'slug' => 'kaptai-lake-rangamati', 'desc' => 'Mighty river deltas and serene waterways showcasing vibrant fishing culture, wooden boats, and sunsets.'],
        ['tag' => 'Village Life', 'title' => 'Rural Bangladesh', 'icon' => 'fas fa-seedling', 'img' => 'assets/images/divisions/mymensingh.webp', 'slug' => null, 'desc' => 'Experience the authentic charm of traditional village life with emerald paddy fields, artisans, and warm hospitality.'],
    ];
    $bdSeasons = !empty($bdContent['seasons']) ? $bdContent['seasons'] : [
        ['name' => 'Summer', 'period' => 'April – June', 'icon' => 'fas fa-sun', 'bg' => '#fff7ed', 'color' => '#ea580c', 'desc' => 'Warm sunshine with tropical flavors of sweet mango, lychee, and jackfruit.'],
        ['name' => 'Monsoon', 'period' => 'June – August', 'icon' => 'fas fa-cloud-showers-heavy', 'bg' => '#ecfeff', 'color' => '#0891b2', 'desc' => 'Refreshing rains transform rivers, haors, and tea gardens into a lush emerald paradise.'],
        ['name' => 'Autumn', 'period' => 'Sep – Oct', 'icon' => 'fas fa-cloud-sun', 'bg' => '#eff6ff', 'color' => '#2563eb', 'desc' => 'Crystal-clear blue skies and riverbanks blanketed in white Kash flowers.'],
        ['name' => 'Late Autumn', 'period' => 'Oct – Nov', 'icon' => 'fas fa-wheat-awn', 'bg' => '#fefce8', 'color' => '#ca8a04', 'desc' => 'Golden paddy fields, Nabanna harvest rituals, and pleasant cool breezes.'],
        ['name' => 'Winter', 'period' => 'Dec – Jan', 'icon' => 'fas fa-snowflake', 'bg' => '#f0fdf4', 'color' => '#16a34a', 'desc' => 'Peak travel season with misty mornings, migratory birds, and warm Pitha festivals.'],
        ['name' => 'Spring', 'period' => 'Feb – Mar', 'icon' => 'fas fa-spa', 'bg' => '#fdf2f8', 'color' => '#db2777', 'desc' => 'Nature awakens with blooming Shimul & Palash blossoms and Pohela Falgun festivities.'],
    ];
@endphp
<!-- Hero Banner -->
<section class="bd-hero text-white">
    <div class="container">
        <div class="text-center mx-auto" style="max-width: 820px;">
            <span class="badge rounded-pill px-3 py-2 mb-3 fw-semibold" style="background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.25); font-size: 13px;">
                <i class="fas fa-globe-asia me-2"></i>{{ $bdContent['hero_badge'] ?? "Discover South Asia's Hidden Gem" }}
            </span>
            <h1 class="display-4 fw-bold text-white mb-3">
                Welcome to <span style="color: #ffd166;">Bangladesh</span>
            </h1>
            <p class="lead text-white-50 mb-4">
                {{ $bdContent['hero_lead'] ?? ('A riverine nation of extraordinary beauty — where ancient civilizations, six seasons of nature, 64 vibrant districts, and the warmth of ' . ($siteSettings['bd_population'] ?? '170 Million+') . ' people come together to create one of Asia\'s most authentic travel destinations.') }}
            </p>
        </div>

        <div class="row g-3 mt-3 justify-content-center">
            @foreach($bdStats as $st)
                <div class="col-6 col-md-3">
                    <div class="bd-stat-pill text-center h-100">
                        <div class="fs-2 fw-bold text-white">{{ $st['value'] ?? '' }}</div>
                        <div class="small text-white-50 fw-semibold">{{ $st['label'] ?? '' }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Land of Rivers & Key Facts -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <span class="sub-title text-success fw-bold">{{ $bdCms?->subtitle ?? 'ABOUT BANGLADESH' }}</span>
                <h2 class="display-6 fw-bold mb-3">{{ $bdCms?->title ?? 'The Land of Rivers & Timeless Beauty' }}</h2>
                <p class="text-muted mb-3" style="line-height: 1.8;">
                    {{ $bdContent['intro_p1'] ?? 'Bangladesh is a land of timeless beauty, rich heritage, and remarkable diversity. Situated in the heart of South Asia, this riverine country is woven together by hundreds of rivers, fertile plains, lush greenery, and a vibrant cultural identity that stretches back thousands of years.' }}
                </p>
                <p class="text-muted mb-4" style="line-height: 1.8;">
                    {{ $bdContent['intro_p2'] ?? 'Often called the "Land of Rivers," Bangladesh offers an authentic and immersive travel experience that combines nature, history, culture, and human warmth in a way few destinations can match.' }}
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#divisions-explorer" class="theme-btn">
                        <span>Explore Divisions &amp; Districts</span> <i class="fas fa-map-marked-alt ms-2"></i>
                    </a>
                    <a href="{{ route('tours.index', ['category' => 'inbound-tour-packages']) }}" class="btn btn-outline-success rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center">
                        Browse Bangladesh Tours
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="bd-fact-card p-4 shadow-sm bg-white h-100">
                            <div class="bd-icon-circle mb-3"><i class="fas fa-globe-asia"></i></div>
                            <h3 class="h5 fw-bold mb-1">South Asian Heartland</h3>
                            <p class="text-muted small mb-0">Located at the Bay of Bengal delta, bordering India and Myanmar ({{ $siteSettings['bd_area'] ?? '147,570 km²' }}).</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="bd-fact-card p-4 shadow-sm bg-white h-100">
                            <div class="bd-icon-circle mb-3"><i class="fas fa-water"></i></div>
                            <h3 class="h5 fw-bold mb-1">700+ Rivers</h3>
                            <p class="text-muted small mb-0">One of the world's most river-dense and water-rich nations, anchored by the Padma, Meghna, and Jamuna.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="bd-fact-card p-4 shadow-sm bg-white h-100">
                            <div class="bd-icon-circle mb-3"><i class="fas fa-calendar-alt"></i></div>
                            <h3 class="h5 fw-bold mb-1">Six Seasons</h3>
                            <p class="text-muted small mb-0">A rare six-season climate cycle experienced nowhere else on Earth, shaping harvests and festivals.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="bd-fact-card p-4 shadow-sm bg-white h-100">
                            <div class="bd-icon-circle mb-3"><i class="fas fa-star"></i></div>
                            <h3 class="h5 fw-bold mb-1">UNESCO World Heritage</h3>
                            <p class="text-muted small mb-0">The Sundarbans mangrove forest, the Mosque City of Bagerhat, and Somapura Mahavihara at Paharpur.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Divisions, Districts & Tourist Objects Explorer -->
<section class="section-padding" id="divisions-explorer" style="background-color: #f8fafc;">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 760px;">
            <span class="sub-title text-success fw-bold">EXPLORE BANGLADESH</span>
            <h2 class="display-6 fw-bold mb-2">8 Divisions, 64 Districts &amp; Iconic Highlights</h2>
            <p class="text-muted mb-0">Select any administrative division below to discover its districts, heritage landmarks, natural wonders, and curated tour routes.</p>
        </div>

        <!-- Division Selector Tabs -->
        <ul class="nav justify-content-center gap-2 mb-4" id="divisionTabs" role="tablist">
            @foreach($divisions as $key => $div)
                <li class="nav-item" role="presentation">
                    <button class="bd-division-btn {{ $loop->first ? 'active' : '' }}"
                            id="tab-{{ $key }}"
                            data-bs-toggle="pill"
                            data-bs-target="#pane-{{ $key }}"
                            type="button"
                            role="tab"
                            aria-controls="pane-{{ $key }}"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                        <i class="{{ $div['icon'] }} me-1"></i> {{ $div['name'] }}
                        <span class="badge bg-secondary bg-opacity-25 text-dark ms-1">{{ count($div['districts']) }}</span>
                    </button>
                </li>
            @endforeach
        </ul>

        <div class="tab-content" id="divisionTabsContent">
            @foreach($divisions as $key => $div)
                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="pane-{{ $key }}" role="tabpanel" aria-labelledby="tab-{{ $key }}">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                        <div class="row g-0">
                            <div class="col-lg-5 position-relative" style="min-height: 280px;">
                                <img src="{{ asset($div['image']) }}" alt="{{ $div['name'] }} Division" loading="lazy" decoding="async" class="w-100 h-100 object-fit-cover">
                                <div class="position-absolute bottom-0 start-0 end-0 p-4 text-white" style="background: linear-gradient(transparent, rgba(0,0,0,0.82));">
                                    <span class="badge bg-success mb-2">{{ $div['name'] }} Division</span>
                                    <h3 class="h4 fw-bold text-white mb-1">{{ $div['tagline'] }}</h3>
                                    <p class="small text-white-50 mb-0">{{ count($div['districts']) }} Districts</p>
                                </div>
                            </div>
                            <div class="col-lg-7 p-4 p-md-5 d-flex flex-column justify-content-between">
                                <div>
                                    <p class="text-muted mb-3">{{ $div['description'] }}</p>

                                    <h4 class="h6 fw-bold text-uppercase text-success mb-2">Districts in {{ $div['name'] }} Division</h4>
                                    <div class="d-flex flex-wrap gap-2 mb-4">
                                        @foreach($div['districts'] as $district)
                                            <span class="badge rounded-pill bg-light text-dark border px-3 py-2 fw-semibold">{{ $district }}</span>
                                        @endforeach
                                    </div>

                                    <h4 class="h6 fw-bold text-uppercase text-success mb-2">Notable Landmarks &amp; Attractions</h4>
                                    <div class="row g-2 mb-4">
                                        @foreach($div['highlights'] as $item)
                                            <div class="col-12">
                                                <div class="p-3 rounded-3 bg-light border-start border-3 border-success">
                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                        <strong class="text-dark">{{ $item['title'] }}</strong>
                                                        <span class="badge bg-success bg-opacity-10 text-success small">{{ $item['place'] }}</span>
                                                    </div>
                                                    <p class="text-muted small mb-0">{{ $item['desc'] }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                                    <a href="{{ route('attractions.show', $key) }}" class="theme-btn py-2 px-4">
                                        <span>Explore {{ $div['name'] }} Division</span> <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                    <a href="{{ route('attractions.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold">
                                        View All 8 Divisions
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Historical Heritage: Archaeological Wonders -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 720px;">
            <span class="sub-title text-success fw-bold">HISTORICAL HERITAGE</span>
            <h2 class="display-6 fw-bold mb-2">Archaeological Wonders</h2>
            <p class="text-muted mb-0">Thousands of years of Buddhist, Hindu, and Islamic civilizations have left a magnificent architectural and cultural legacy across Bangladesh.</p>
        </div>

        <div class="row g-4">
            @foreach($bdArch as $arch)
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-light">
                        <div class="d-flex gap-3 align-items-start">
                            <div class="bd-icon-circle"><i class="{{ $arch['icon'] ?? 'fas fa-landmark' }}"></i></div>
                            <div>
                                <span class="badge bg-success mb-2">{{ $arch['badge'] ?? 'Heritage' }}</span>
                                <h3 class="h5 fw-bold mb-1">{{ $arch['title'] ?? '' }}</h3>
                                <p class="text-muted small mb-0">{{ $arch['desc'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Cultural Heritage & Vibrant Festivals -->
<section class="section-padding bd-culture-banner text-white">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 760px;">
            <span class="badge rounded-pill px-3 py-2 mb-2" style="background: rgba(255,255,255,0.14);">LIVING TRADITIONS</span>
            <h2 class="display-6 fw-bold text-white mb-2">Cultural Heritage &amp; Vibrant Festivals</h2>
            <p class="text-white-50 mb-0">From colorful Pohela Boishakh New Year processions and soulful Baul folk music to the globally admired craft of Jamdani weaving — Bangladesh's culture is a living mosaic of tradition.</p>
        </div>

        <div class="row g-4">
            @foreach($bdFestivals as $fest)
                <div class="col-sm-6 col-lg-3">
                    <div class="bd-culture-item text-center">
                        <div class="fs-2 text-warning mb-3"><i class="{{ $fest['icon'] ?? 'fas fa-star' }}"></i></div>
                        <h3 class="h5 fw-bold text-white mb-2">{{ $fest['title'] ?? '' }}</h3>
                        <p class="small text-white-50 mb-0">{{ $fest['desc'] ?? '' }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Landscapes & Biodiversity -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 720px;">
            <span class="sub-title text-success fw-bold">NATURAL BEAUTY</span>
            <h2 class="display-6 fw-bold mb-2">Landscapes &amp; Biodiversity</h2>
            <p class="text-muted mb-0">From the world's longest sea beach to the largest mangrove forest on Earth — Bangladesh's natural landscapes are unforgettable.</p>
        </div>

        <div class="row g-4">
            @foreach($bdLandscapes as $item)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                        <div class="position-relative" style="height: 200px;">
                            <img src="{{ asset($item['img'] ?? 'assets/images/sundorbon.webp') }}" alt="{{ $item['title'] ?? '' }}" loading="lazy" decoding="async" class="w-100 h-100 object-fit-cover">
                            <span class="position-absolute top-0 start-0 m-3 badge bg-success rounded-pill px-3 py-1">
                                <i class="{{ $item['icon'] ?? 'fas fa-leaf' }} me-1"></i> {{ $item['tag'] ?? '' }}
                            </span>
                        </div>
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div>
                                <h3 class="h5 fw-bold mb-2">{{ $item['title'] ?? '' }}</h3>
                                <p class="text-muted small mb-3">{{ $item['desc'] ?? '' }}</p>
                            </div>
                            @if(!empty($item['slug']) && isset($destinations[$item['slug']]))
                                <a href="{{ route('destinations.show', $item['slug']) }}" class="text-success fw-bold small text-decoration-none">
                                    Explore {{ $item['title'] ?? '' }} <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            @else
                                <a href="{{ route('tours.index') }}" class="text-success fw-bold small text-decoration-none">
                                    Discover Related Tours <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Climate: Six Unique Seasons -->
<section class="section-padding" style="background-color: #f8fafc;">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 720px;">
            <span class="sub-title text-success fw-bold">CLIMATE</span>
            <h2 class="display-6 fw-bold mb-2">Six Unique Seasons</h2>
            <p class="text-muted mb-0">Unlike most of the world's four seasons, Bangladesh celebrates six distinct seasonal moods throughout the year.</p>
        </div>

        <div class="row g-3">
            @foreach($bdSeasons as $s)
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="bd-season-card shadow-sm text-center" style="background: {{ $s['bg'] ?? '#f8fafc' }};">
                        <div class="fs-2 mb-2" style="color: {{ $s['color'] ?? '#16a34a' }};"><i class="{{ $s['icon'] ?? 'fas fa-sun' }}"></i></div>
                        <h3 class="h6 fw-bold mb-1">{{ $s['name'] ?? '' }}</h3>
                        <span class="d-block small fw-semibold mb-2" style="color: {{ $s['color'] ?? '#16a34a' }};">{{ $s['period'] ?? '' }}</span>
                        <p class="text-muted small mb-0">{{ $s['desc'] ?? '' }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Bottom CTA -->
<section class="py-5 text-white text-center" style="background: linear-gradient(135deg, #0e1b27 0%, #004d38 100%);">
    <div class="container py-3">
        <h2 class="display-6 fw-bold text-white mb-2">Explore with <span style="color: #ffd166;">{{ $siteSettings['company_name'] ?? 'Bongo Tanbo Travels' }}</span></h2>
        <p class="lead text-white-50 mx-auto mb-4" style="max-width: 640px;">
            Our expert local team crafts fully personalized journeys that reveal the true essence of Bangladesh.
        </p>
        <div class="d-flex justify-content-center flex-wrap gap-3">
            <a href="{{ route('tailor-made') }}" class="theme-btn">
                <i class="fas fa-plane me-2"></i> Plan Your Journey
            </a>
            <a href="{{ route('attractions.index') }}" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center">
                Explore by Division
            </a>
        </div>
    </div>
</section>
@endsection
