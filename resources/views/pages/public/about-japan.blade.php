@extends('layouts.public')

@section('title', 'About Japan | Land of the Rising Sun & Cultural Precision | Bongo Tanbo Travels')
@section('meta_description', 'Discover Japan with Bongo Tanbo Travels: Tokyo, Kyoto, Mount Fuji, Osaka, and our Fukuoka branch office—seamless Shinkansen travel and authentic Japanese hospitality.')
@section('canonical_url', route('about.japan'))

@section('content')
@php
    $jpCms = $cmsSections['about_japan'] ?? null;
    $jpContent = $jpCms?->content ?? [];
    $jpHighlights = !empty($jpContent['highlights']) ? $jpContent['highlights'] : [
        ['title' => 'Tokyo & Mt. Fuji:', 'desc' => 'Senso-ji, Shibuya, Skytree, and Lake Kawaguchi views.'],
        ['title' => 'Kyoto & Nara:', 'desc' => 'Fushimi Inari torii gates, Kinkaku-ji, and Arashiyama Bamboo Grove.'],
        ['title' => 'Fukuoka & Kyushu:', 'desc' => 'Kushida Shrine, Ohori Park, Canal City, and our local support desk.'],
        ['title' => 'Four Distinct Seasons:', 'desc' => 'Spring Sakura blossoms, summer festivals, autumn Momiji foliage, and winter snowscapes.'],
    ];
@endphp
<div class="page-banner bg-dark text-white d-flex align-items-center position-relative" style="min-height: 350px; padding: 54px 0; background: linear-gradient(135deg, rgba(0, 56, 38, 0.90) 0%, rgba(14, 27, 39, 0.86) 60%, rgba(128, 158, 64, 0.78) 100%), url('{{ asset($siteSettings['about_japan_banner'] ?? 'assets/images/japan-banner-collage.webp') }}') center center / cover no-repeat;">
    <div class="container py-4 text-center">
        <span class="badge bg-success px-3 py-2 rounded-pill mb-2">{{ $jpContent['badge'] ?? 'Bangladesh–Japan Joint Venture' }}</span>
        <h1 class="display-5 fw-bold text-white mb-2">{{ $jpCms?->title ?? 'About Japan' }}</h1>
        <p class="lead text-white-50 mb-0">{{ $jpCms?->subtitle ?? 'Timeless Shrines, Bullet Trains & Our Fukuoka Home Base' }}</p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center text-white-50">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('about') }}" class="text-white-50 text-decoration-none">About Us</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">About Japan</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-4 align-items-stretch mb-5">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white h-100">
                    <span class="text-uppercase fw-bold small mb-2" style="color: var(--theme-color);">{{ $jpContent['intro_subtitle'] ?? 'Where Tradition Meets Innovation' }}</span>
                    <h2 class="fw-bold mb-3">{{ $jpContent['intro_title'] ?? ('Why Travel to Japan with ' . ($siteSettings['company_name'] ?? 'Bongo Tanbo Travels') . '?') }}</h2>
                    <p class="text-muted mb-3" style="line-height: 1.75;">
                        {{ $jpContent['intro_p1'] ?? ('As a Bangladesh–Japan joint venture with an active branch office in ' . ($siteSettings['jp_office_address'] ?? 'Fukuoka City') . ', ' . ($siteSettings['company_name'] ?? 'Bongo Tanbo Travels') . ' connects travelers directly to Japan’s cultural heartlands with local precision and bilingual care.') }}
                    </p>
                    <p class="text-muted mb-0" style="line-height: 1.75;">
                        {{ $jpContent['intro_p2'] ?? 'From Tokyo’s neon skylines and Asakusa’s Senso-ji Temple to Mount Fuji’s volcanic panoramas, Kyoto’s golden pavilions, and Fukuoka’s celebrated culinary streets, every itinerary is coordinated with seamless Shinkansen passes, curated hotels or traditional ryokans, and dedicated ground support.' }}
                    </p>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                    <h3 class="h5 fw-bold mb-3"><i class="fas fa-compass text-success me-2"></i> Key Japan Highlights</h3>
                    <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                        @foreach($jpHighlights as $hl)
                            <li class="d-flex align-items-start gap-2">
                                <i class="fas fa-check-circle text-success mt-1"></i>
                                <span><strong>{{ $hl['title'] ?? '' }}</strong> {{ $hl['desc'] ?? '' }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        @if($japanTours->isNotEmpty())
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <h3 class="fw-bold mb-0">Featured Japan Tour Packages</h3>
                <a href="{{ route('tours.index') }}" class="btn btn-outline-success rounded-pill btn-sm px-3">View All Tours</a>
            </div>
            <div class="row g-4">
                @foreach($japanTours as $tour)
                    <div class="col-12 col-sm-6 col-lg-4">
                        @include('components.tour-card', ['tour' => $tour])
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
