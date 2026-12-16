@extends('layouts.public')

@section('title', 'Discover Unique Travel Experiences | ' . ($siteSettings['company_name'] ?? 'Bongo Tanbo Travels'))
@section('meta_description', 'Bongo Tanbo Travels is a premier Bangladesh-Japan joint venture travel agency offering tailor-made inbound, outbound, cultural, and eco tours.')
@section('canonical_url', route('home'))

@section('structured_data')
@php
    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'TravelAgency',
        'name' => $siteSettings['company_name'] ?? 'Bongo Tanbo Travels',
        'url' => url('/'),
        'logo' => asset($siteSettings['site_logo'] ?? 'assets/images/logo.webp'),
        'email' => $siteSettings['bd_email'] ?? 'bongotanbo@gmail.com',
        'telephone' => $siteSettings['bd_phone'] ?? '+88028991482',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $siteSettings['bd_office_address'] ?? 'House No. 6, Road No. 8, Sector 11, Uttara',
            'addressLocality' => 'Dhaka',
            'postalCode' => '1230',
            'addressCountry' => 'BD',
        ],
        'sameAs' => array_values(array_filter([
            $siteSettings['facebook_url'] ?? null,
            $siteSettings['instagram_url'] ?? null,
        ])),
    ];
    $websiteSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $siteSettings['company_name'] ?? 'Bongo Tanbo Travels',
        'url' => url('/'),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => url('/tours') . '?search={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ];
@endphp
<script type="application/ld+json">@json($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
<script type="application/ld+json">@json($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
@endsection

@section('content')
@php
    $heroDestinations = ($destinations ?? collect())->take(5);
    $cmsRiverine = $cmsSections['home_riverine'] ?? null;
    $cmsAbout = $cmsSections['home_about'] ?? null;
    $cmsWhy = $cmsSections['home_why_choose_us'] ?? null;
    $cmsPromo = $cmsSections['home_promo_deals'] ?? null;
    $cmsCollage = $cmsSections['home_popular_collage'] ?? null;
    $cmsCta = $cmsSections['home_cta_highlight'] ?? null;
    $cmsHeaders = $cmsSections['home_section_headers'] ?? null;
@endphp

<!-- ==========================================================================
   SECTION 1: HERO SLIDER SECTION (Dynamic from Featured Destinations)
========================================================================== -->
<section class="hero-section" id="hero">
    <!-- Carousel Controls Arrows -->
    <div class="hero-slider-nav">
        <button class="slider-arrow-btn" id="heroPrevBtn" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Previous Slide">
            <i class="fas fa-long-arrow-alt-left"></i>
        </button>
        <button class="slider-arrow-btn" id="heroNextBtn" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Next Slide">
            <i class="fas fa-long-arrow-alt-right"></i>
        </button>
    </div>

    <!-- Carousel Container -->
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6000">
        <!-- Indicators -->
        <div class="carousel-indicators">
            @if($heroDestinations->isNotEmpty())
                @foreach($heroDestinations as $idx => $dest)
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $idx }}" class="{{ $idx === 0 ? 'active' : '' }}" @if($idx === 0) aria-current="true" @endif aria-label="Slide {{ $idx + 1 }}"></button>
                @endforeach
            @else
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            @endif
        </div>

        <div class="carousel-inner">
            @forelse($heroDestinations as $idx => $dest)
                @php
                    $nameParts = explode(' ', $dest->name, 2);
                    $firstWord = $nameParts[0] ?? $dest->name;
                    $restWords = $nameParts[1] ?? '';
                    $heroImg = \App\Services\SiteCacheService::responsiveHeroImage($dest->banner_image ?? 'assets/images/sundorbon.webp');
                @endphp
                <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                    <div class="hero-slider-item">
                        <img src="{{ $heroImg['src'] }}"
                             @if($heroImg['srcset']) srcset="{{ $heroImg['srcset'] }}" sizes="100vw" @endif
                             alt="{{ $dest->name }}"
                             width="1920"
                             height="1080"
                             class="hero-bg-img"
                             @if($idx === 0) fetchpriority="high" decoding="sync" @else loading="lazy" decoding="async" @endif>
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-10">
                                    <div class="hero-content">
                                        <span class="hero-badge">{{ $dest->tagline ?? $dest->country }}</span>
                                        @if($idx === 0)
                                            <h1 class="hero-title">
                                                <span class="shape-text">{{ $firstWord }}</span>
                                                @if($restWords !== '')
                                                    <span>{{ $restWords }}</span>
                                                @endif
                                            </h1>
                                        @else
                                            <h2 class="hero-title">
                                                <span class="shape-text">{{ $firstWord }}</span>
                                                @if($restWords !== '')
                                                    <span>{{ $restWords }}</span>
                                                @endif
                                            </h2>
                                        @endif
                                        <p class="hero-desc">{{ Str::limit($dest->description, 175) }}</p>
                                        <a href="{{ route('tours.index', ['destination' => $dest->slug]) }}" class="theme-btn">
                                            <span>Explore Tours</span> <i class="fas fa-long-arrow-alt-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                @php
                    $fallbackHeroImg = \App\Services\SiteCacheService::responsiveHeroImage('assets/images/sundorbon.webp');
                @endphp
                <div class="carousel-item active">
                    <div class="hero-slider-item">
                        <img src="{{ $fallbackHeroImg['src'] }}"
                             @if($fallbackHeroImg['srcset']) srcset="{{ $fallbackHeroImg['srcset'] }}" sizes="100vw" @endif
                             alt="The Sundarbans"
                             width="1920"
                             height="1080"
                             class="hero-bg-img"
                             fetchpriority="high"
                             decoding="sync">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-10">
                                    <div class="hero-content">
                                        <span class="hero-badge">UNESCO World Heritage Site</span>
                                        <h1 class="hero-title"><span class="shape-text">The</span> <span>Sundarbans</span></h1>
                                        <p class="hero-desc">Explore the world's largest mangrove forest, home of the majestic Royal Bengal Tiger, mystical waterways, and unspoiled wilderness.</p>
                                        <a href="{{ route('tours.index') }}" class="theme-btn">
                                            <span>Explore Tours</span> <i class="fas fa-long-arrow-alt-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Floating Decorative Planes (rendered once for desktop hero) -->
    <div class="plane-shape-1" aria-hidden="true"><img src="{{ asset('assets/images/plane-2.png') }}" alt="" width="70" height="80" loading="lazy" decoding="async"></div>
    <div class="plane-shape-2" aria-hidden="true"><img src="{{ asset('assets/images/plane-3.png') }}" alt="" width="90" height="45" loading="lazy" decoding="async"></div>
</section>

<!-- ==========================================================================
   FLOATING BOOKING & SEARCH FILTER BAR
========================================================================== -->
@include('components.booking-filter')

<!-- ==========================================================================
   SECTION 2: BANGLADESH SHOWCASE ("A RIVERINE COUNTRY")
========================================================================== -->
@php
    $riverineDesc = str_replace(
        ['{bd_area}', '{bd_population}', '{bd_capital}'],
        [$siteSettings['bd_area'] ?? '147,570 km²', $siteSettings['bd_population'] ?? '170 Million+', $siteSettings['bd_capital'] ?? 'Dhaka'],
        $cmsRiverine?->content['description'] ?? 'Bangladesh, located in South Asia, is a beautiful riverine country blessed with natural diversity and cultural richness.'
    );
@endphp
<section class="bdt-intro-section" id="riverine-section">
    <div class="container">
        <div class="bdt-intro-inner">
            <div class="bdt-intro-label">
                <span class="bd-flag-icon"></span>
                <span>{{ $cmsRiverine?->content['badge'] ?? 'Bangladesh' }}</span>
            </div>

            <h2 class="bdt-intro-heading">
                <span class="bdt-title-main">{{ $cmsRiverine?->title ?? 'A Riverine' }}</span><br />
                <span class="bdt-title-cursive">{{ $cmsRiverine?->subtitle ?? 'Country' }}</span>
            </h2>

            <p class="bdt-intro-text">{{ $riverineDesc }}</p>

            <!-- 3 Stat Cards -->
            <div class="bdt-intro-stats">
                <div class="bdt-intro-stat-card">
                    <div class="bdt-intro-stat-icon"><i class="fas fa-map-marked-alt"></i></div>
                    <div>
                        <div class="bdt-intro-stat-val">{{ $siteSettings['bd_area'] ?? '147,570 km²' }}</div>
                        <div class="bdt-intro-stat-lbl">Total area</div>
                    </div>
                </div>

                <div class="bdt-intro-stat-card">
                    <div class="bdt-intro-stat-icon"><i class="fas fa-users"></i></div>
                    <div>
                        <div class="bdt-intro-stat-val">{{ $siteSettings['bd_population'] ?? '170 Million+' }}</div>
                        <div class="bdt-intro-stat-lbl">Population</div>
                    </div>
                </div>

                <div class="bdt-intro-stat-card">
                    <div class="bdt-intro-stat-icon"><i class="fas fa-city"></i></div>
                    <div>
                        <div class="bdt-intro-stat-val">{{ $siteSettings['bd_capital'] ?? 'Dhaka' }}</div>
                        <div class="bdt-intro-stat-lbl">Capital city</div>
                    </div>
                </div>
            </div>

            <!-- Tags & CTA -->
            <div class="bdt-intro-bottom">
                <div class="bdt-intro-tags">
                    @foreach(($cmsRiverine?->content['tags'] ?? ['Green Landscape', 'Fertile Plains', 'Bay of Bengal', 'Vibrant Culture', 'Friendly People']) as $rTag)
                        <span class="bdt-intro-tag">{{ $rTag }}</span>
                    @endforeach
                </div>

                <a href="{{ route('about.bangladesh') }}" class="bdt-intro-btn">
                    <span>Read More</span><span class="visually-hidden"> about Bangladesh</span> <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
   SECTION 3: ABOUT US SECTION
========================================================================== -->
<section class="about-section" id="about-section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <!-- Left Column: Photo & Experience Counter -->
            <div class="col-lg-5">
                <div class="about-image-wrapper">
                    @php
                        $aboutImgRel = ltrim((string) ($cmsAbout?->image_path ?? 'assets/images/about-img.webp'), '/');
                        $isDefaultAboutImg = $aboutImgRel === 'assets/images/about-img.webp';
                        $hasRespAbout = $isDefaultAboutImg && file_exists(public_path('assets/images/responsive/about-img-400.webp'));
                    @endphp
                    <img src="{{ $hasRespAbout ? asset('assets/images/responsive/about-img-640w.webp') : asset($aboutImgRel) }}"
                         @if($hasRespAbout)
                             srcset="{{ asset('assets/images/responsive/about-img-400.webp') }} 400w, {{ asset('assets/images/responsive/about-img-480w.webp') }} 480w, {{ asset('assets/images/responsive/about-img-640w.webp') }} 640w, {{ asset('assets/images/responsive/about-img-680w.webp') }} 680w, {{ asset('assets/images/responsive/about-img-765w.webp') }} 765w"
                             sizes="(max-width: 991px) 92vw, 460px"
                         @endif
                         alt="Bongo Tanbo Travels Journey"
                         class="main-about-img"
                         loading="lazy"
                         decoding="async"
                         width="540"
                         height="723">
                    <div class="about-experience-box">
                        <h2><span class="counter-value" data-count="{{ (int) ($siteSettings['experience_years'] ?? 12) }}">{{ $siteSettings['experience_years'] ?? '12' }}</span>+</h2>
                        <p>Years of Experience</p>
                    </div>
                </div>
            </div>

            <!-- Right Column: Story & Features -->
            <div class="col-lg-7">
                <div class="about-content-wrapper">
                    <div class="section-title mb-3">
                        <span class="sub-title">{{ $cmsAbout?->subtitle ?? 'About Us' }}</span>
                        <h2>{{ $cmsAbout?->title ?? ($siteSettings['company_tagline'] ?? 'A Bridge of Warm Hospitality & Precision') }}</h2>
                    </div>

                    <p class="text-muted">
                        {{ $cmsAbout?->content['description'] ?? 'Bongo Tanbo Travels is a trusted Bangladesh–Japan joint venture travel agency delivering seamless journeys across Bangladesh, Japan, and beyond.' }}
                    </p>

                    <div class="about-tagline-quote">
                        <p class="about-tagline-quote-text">{{ $cmsAbout?->content['quote'] ?? '“Bangladeshi hospitality and Japanese precision make every journey a lifetime memory.”' }}</p>
                    </div>

                    <!-- Checklist -->
                    @php
                        $aboutFeatures = $cmsAbout?->content['features'] ?? ['Trusted local travel experts', 'Many years of experience', 'Flexible, hassle-free booking', 'Real-time itinerary updates'];
                    @endphp
                    <div class="row">
                        @foreach(array_chunk($aboutFeatures, max(1, (int) ceil(count($aboutFeatures) / 2))) as $featureChunk)
                            <div class="col-sm-6">
                                <ul class="about-features-list">
                                    @foreach($featureChunk as $feat)
                                        <li>
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M23.1 4.5L13.9 13.8C13.3 14.3 12.6 14.6 11.8 14.6C11.7 14.6 11.7 14.6 11.7 14.6C10.9 14.6 10.1 14.2 9.6 13.6L7 10.3C6.7 9.9 6.8 9.3 7.2 8.9C7.6 8.6 8.2 8.7 8.5 9.1L11.1 12.3C11.3 12.5 11.5 12.7 11.8 12.7C12 12.7 12.3 12.6 12.5 12.4L21.7 3.2C22.1 2.8 22.8 2.8 23.1 3.2C23.5 3.5 23.5 4.2 23.1 4.5Z" fill="#006a4e"/><path d="M20.1 12.8C19.9 15.3 18.7 17.6 16.9 19.2C15.2 20.8 12.9 21.8 10.4 21.8C5 21.8 0.6 17.4 0.6 12C0.6 6.6 5 2.2 10.4 2.2C12.6 2.2 14.9 3.1 16.6 4.5C17 4.9 17.1 5.5 16.8 5.9C16.4 6.3 15.8 6.4 15.4 6C12.1 3.3 7.1 3.7 4.4 7C1.6 10.3 2 15.2 5.3 18C8.7 20.8 13.6 20.3 16.3 17C17.4 15.8 18 14.3 18.1 12.7C18.2 12.1 18.6 11.7 19.2 11.8C19.7 11.8 20.1 12.3 20.1 12.8Z" fill="#006a4e"/></svg>
                                            <span>{{ $feat }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>

                    <!-- CTA -->
                    <div class="about-bottom-cta d-flex align-items-center gap-4 mt-4">
                        <a href="{{ route('about') }}" class="theme-btn">
                            <span>Read More</span><span class="visually-hidden"> about {{ $siteSettings['company_name'] ?? 'Bongo Tanbo Travels' }}</span> <i class="fas fa-long-arrow-alt-right ms-1" aria-hidden="true"></i>
                        </a>
                        <div class="client-group">
                            <img src="{{ asset('assets/images/client-avatars.webp') }}" alt="Satisfied Travelers" width="142" height="48" loading="lazy" decoding="async">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
   SECTION 4: WHY CHOOSE US
========================================================================== -->
<section class="choose-us-section-custom section-padding" id="choose-us" style="background-image: url('{{ \App\Services\SiteCacheService::optimizedAssetUrl($cmsWhy?->image_path, 'assets/images/bg-choose-us.webp') }}');">
    <div class="container">
        <div class="section-title-custom text-center mb-5">
            <span>{{ $cmsWhy?->subtitle ?? 'Bongo Tanbo Travels' }}</span>
            <h2>{{ $cmsWhy?->title ?? 'Why Choose Us?' }}</h2>
            <p>{{ $cmsWhy?->content['intro'] ?? 'Because you deserve more than just a trip—you deserve an experience that stays with you for a lifetime.' }}</p>
        </div>

        <div class="row g-4">
            @foreach(($cmsWhy?->content['cards'] ?? []) as $cIdx => $whyCard)
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="choose-card" data-number="{{ str_pad((string) ($cIdx + 1), 2, '0', STR_PAD_LEFT) }}">
                        <div class="card-icon"><i class="{{ $whyCard['icon'] ?? 'fas fa-star' }}"></i></div>
                        <h3>{{ $whyCard['title'] ?? '' }}</h3>
                        <p>{{ $whyCard['description'] ?? '' }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ==========================================================================
   SECTION 5: OUR TOUR PACKAGES (DYNAMIC FROM MYSQL)
========================================================================== -->
<section class="tour-section section-padding" id="tour-packages">
    <div class="container-fluid px-lg-5">
        <div class="section-title text-center mb-5">
            <span class="sub-title">{{ $cmsHeaders?->subtitle ?? 'Explore Best Offers' }}</span>
            <h2>{{ $cmsHeaders?->title ?? 'Our Tour Packages' }}</h2>
        </div>

        <div class="row g-4">
            @forelse($featuredTours as $tour)
                <div class="col-6 col-md-4 col-lg-3">
                    @include('components.tour-card', ['tour' => $tour])
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    <p>No featured tours currently available. Check back soon!</p>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('tours.index') }}" class="theme-btn">
                <span>View All Tour Packages</span> <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>

<!-- ==========================================================================
   PROMOTIONAL DEALS & DISCOUNT BANNERS
========================================================================== -->
<section class="promo-deals-area" style="background-image: url('{{ \App\Services\SiteCacheService::optimizedAssetUrl($cmsPromo?->image_path, 'assets/images/deal-bg.webp') }}');">
    <div class="container">
        <div class="row g-4">
            @foreach(($cmsPromo?->content['cards'] ?? []) as $deal)
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="tour-box-items-3" style="background-image: url('{{ asset($deal['bg_image'] ?? 'assets/images/deal-1.webp') }}');">
                        <div class="tour-content">
                            <h3>{!! nl2br(e($deal['title'] ?? '')) !!}</h3>
                        </div>
                        @if(!empty($deal['badge_image']))
                            <div class="percent-image"><img src="{{ asset($deal['badge_image']) }}" alt="Special Discount Badge" loading="lazy" decoding="async" width="90" height="90"></div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ==========================================================================
   SECTION 6: TOP DESTINATION PACKAGES & HIGHLIGHT CTA
========================================================================== -->
<section class="top-destination-section" id="top-destinations">
    <div class="container">
        <div class="section-title-area d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
            <div class="section-title mb-0">
                <span class="sub-title">{{ $cmsHeaders?->content['categories_subtitle'] ?? 'Our Top Destination Packages' }}</span>
                <h2>{{ $cmsHeaders?->content['categories_title'] ?? 'Inspiration For Future Travel' }}</h2>
                <p class="text-muted mt-2 mb-0">{{ $cmsHeaders?->content['categories_desc'] ?? 'Our curated destination passes save you more than individual tickets for your tailored holiday experience.' }}</p>
            </div>
            <a href="{{ route('tailor-made') }}" class="theme-btn theme-btn-2">
                <span>Tailor-made Packages</span> <i class="fas fa-long-arrow-alt-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3">
            @foreach($categories as $cat)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="{{ route('tours.index', ['category' => $cat->slug]) }}" class="d-block h-100 text-decoration-none">
                        <div class="destination-feature-box">
                            <div class="icon">
                                <img class="topCatImg" src="{{ asset($cat->icon ?? 'assets/images/cat-specialized.webp') }}" alt="{{ $cat->name }}" loading="lazy" decoding="async" width="72" height="72">
                            </div>
                            <div class="content">
                                <h3 class="text-dark">{{ $cat->name }}</h3>
                                <span class="cat-link-hint">Explore tours <i class="fas fa-arrow-right ms-1"></i></span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <!-- Travel Highlight CTA -->
        <div class="cta-wrapper-4 mt-5" style="background-image: url('{{ \App\Services\SiteCacheService::optimizedAssetUrl($cmsCta?->image_path, 'assets/images/cta-bg.webp') }}');">
            <div class="section-title text-center mb-4">
                <span class="sub-title text-white bg-dark bg-opacity-50">{{ $cmsCta?->subtitle ?? 'Travel Highlight' }}</span>
                <h2 class="text-white">{{ $cmsCta?->title ?? 'Dream Trip Starts Here — Tailored Trips For You' }}</h2>
            </div>
            @php $ctaHref = $cmsCta?->content['button_url'] ?? '#heroBookingForm'; @endphp
            <a href="{{ $ctaHref }}" class="theme-btn" @if(str_starts_with((string) $ctaHref, '#')) aria-label="Jump to tour booking search bar" @endif>
                <span>{{ $cmsCta?->content['button_text'] ?? 'Book Now' }}</span> <i class="fas fa-long-arrow-alt-right ms-1" aria-hidden="true"></i>
            </a>
            <div class="discount-shape"><img src="{{ asset('assets/images/discount-shape.webp') }}" alt="" loading="lazy" decoding="async" width="90" height="90"></div>
            <div class="bag-shape"><img src="{{ asset('assets/images/bag-shape.webp') }}" alt="" loading="lazy" decoding="async" width="90" height="90"></div>
            <div class="plane-shape"><img src="{{ asset('assets/images/plane-shape.png') }}" alt="" loading="lazy" decoding="async" width="90" height="86"></div>
        </div>
    </div>
</section>

<!-- ==========================================================================
   POPULAR IN BANGLADESH (RECOMMENDATION COLLAGE WITH FILTERED LINKS)
========================================================================== -->
<section class="government-style-area" id="popular-section" style="background-image: url('{{ asset($cmsCollage?->image_path ?? 'assets/images/gov-bg.webp') }}');">
    <div class="container text-center mb-4">
        <div class="section-title mb-0">
            <p class="gov-sub">{{ $cmsCollage?->subtitle ?? 'Our Recommendations' }}</p>
            <h2 class="gov-main">{{ $cmsCollage?->title ?? 'Popular In Bangladesh' }}</h2>
        </div>
    </div>

    <div class="container">
        <div class="gov-collage-wrapper">
            @foreach(($cmsCollage?->content['items'] ?? []) as $cIdx => $colItem)
                <div class="gov-item item-{{ $cIdx + 1 }}">
                    <a href="{{ route('tours.index', [($colItem['query_key'] ?? 'search') => ($colItem['query_val'] ?? '')]) }}" class="gov-link">
                        <div class="gov-img-box">
                            <img src="{{ asset($colItem['image'] ?? 'assets/images/gov-waterfalls.webp') }}" alt="{{ $colItem['title'] ?? '' }}" loading="lazy" decoding="async" width="320" height="380">
                            <div class="gov-overlay"></div>
                            <div class="gov-content"><span class="gov-tag">{{ $colItem['tag'] ?? '' }}</span><h3 class="gov-title">{{ $colItem['title'] ?? '' }}</h3></div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ==========================================================================
   SECTION 7: LATEST TRAVEL INSIGHTS & BLOG
========================================================================== -->
<section class="news-section section-padding" id="blog-section" style="background-image: url('{{ \App\Services\SiteCacheService::optimizedAssetUrl($cmsHeaders?->image_path, 'assets/images/blog-bg.webp') }}');">
    <div class="container-fluid px-lg-5">
        <div class="section-title text-center mb-5">
            <span class="sub-title">{{ $cmsHeaders?->content['blogs_subtitle'] ?? 'Latest Blog & Experience' }}</span>
            <h2>{!! nl2br(e($cmsHeaders?->content['blogs_title'] ?? "Latest Travel Insights and\nDestination Guides")) !!}</h2>
        </div>

        <div class="row g-4">
            @foreach($latestBlogs as $blog)
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="news-card-items h-100 d-flex flex-column bg-white shadow-sm rounded-4 overflow-hidden">
                        <div class="news-image overflow-hidden" style="height: 200px;">
                            <img src="{{ asset($blog->featured_image ?? 'assets/images/blog-1.webp') }}" alt="{{ $blog->title }}" loading="lazy" decoding="async" width="360" height="200" class="w-100 h-100 object-fit-cover">
                        </div>
                        <div class="news-content p-4 flex-grow-1 d-flex flex-column justify-content-between">
                            <div>
                                <span class="badge blog-cat-badge mb-2">{{ $blog->category }}</span>
                                <h3 class="fs-6 fw-bold mb-2">
                                    <a href="{{ route('blog.show', $blog->slug) }}" class="text-dark text-decoration-none">
                                        {{ Str::limit($blog->title, 55) }}
                                    </a>
                                </h3>
                                <p class="text-muted fs-7 mb-3">{{ Str::limit($blog->excerpt, 100) }}</p>
                            </div>
                            <a href="{{ route('blog.show', $blog->slug) }}" class="theme-btn py-2 px-3 fs-7 align-self-start">
                                <span>Read More</span><span class="visually-hidden">: {{ $blog->title }}</span> <i class="fas fa-long-arrow-alt-right ms-1" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
