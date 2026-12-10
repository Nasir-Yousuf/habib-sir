@extends('layouts.public')

@section('title', 'Explore Bangladesh by Division & District | Tourist Attractions | Bongo Tanbo Travels')
@section('meta_description', 'Discover Bangladesh across all 8 divisions and 64 districts: Dhaka, Chattogram, Khulna, Sylhet, Rajshahi, Barisal, Rangpur, and Mymensingh.')

@section('content')
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(135deg, rgba(0, 56, 38, 0.90) 0%, rgba(14, 27, 39, 0.86) 60%, rgba(128, 158, 64, 0.78) 100%), url('{{ asset($siteSettings['attractions_banner'] ?? 'assets/images/hero-bandarban.webp') }}') center/cover no-repeat;">
    <div class="container py-4 text-center">
        <span class="badge bg-success px-3 py-2 rounded-pill mb-2">Explore Bangladesh</span>
        <h1 class="display-5 fw-bold text-white mb-2">Tourist Attractions by Division</h1>
        <p class="lead text-white-50 mb-0">8 Administrative Divisions · 64 Districts · Endless Natural &amp; Cultural Wonders</p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center text-white-50">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('about.bangladesh') }}" class="text-white-50 text-decoration-none">About Bangladesh</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Tourist Attractions</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-4">
            @forelse($divisions as $slug => $div)
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white">
                        <div class="position-relative" style="height: 190px;">
                            <img src="{{ asset($div['image']) }}" alt="{{ $div['name'] }} Division" loading="lazy" decoding="async" class="w-100 h-100 object-fit-cover">
                            <span class="position-absolute top-0 end-0 m-3 badge bg-dark bg-opacity-75 rounded-pill px-3 py-1">
                                {{ count($div['districts']) }} Districts
                            </span>
                            <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white" style="background: linear-gradient(transparent, rgba(0,0,0,0.8));">
                                <h2 class="h5 fw-bold text-white mb-0">
                                    <i class="{{ $div['icon'] }} me-2 text-warning"></i>{{ $div['name'] }}
                                </h2>
                            </div>
                        </div>
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div>
                                <p class="text-success small fw-semibold mb-2">{{ $div['tagline'] }}</p>
                                <p class="text-muted small mb-3">{{ Str::limit($div['description'], 105) }}</p>
                                <div class="d-flex flex-wrap gap-1 mb-3">
                                    @foreach(array_slice($div['districts'], 0, 4) as $dist)
                                        <span class="badge bg-light text-dark border small">{{ $dist }}</span>
                                    @endforeach
                                    @if(count($div['districts']) > 4)
                                        <span class="badge bg-light text-muted border small">+{{ count($div['districts']) - 4 }} more</span>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ route('attractions.show', $slug) }}" class="theme-btn w-100 justify-content-center py-2 px-3 fs-7 text-nowrap">
                                <span>Explore {{ $div['name'] }}</span> <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                        <i class="fas fa-compass text-muted display-5 mb-3"></i>
                        <h3 class="h5 fw-bold mb-1">No Divisions Configured Yet</h3>
                        <p class="text-muted mb-3">Bangladesh regional guides will appear here once active.</p>
                        <div>
                            <a href="{{ route('tours.index') }}" class="theme-btn">Explore Tour Packages</a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
