@extends('layouts.public')

@section('title', 'Explore Destinations | Bongo Tanbo Travels')
@section('meta_description', 'Discover iconic travel destinations in Bangladesh and Japan, from the mangrove waterways of Sundarbans to the neon skylines of Tokyo.')
@section('canonical_url', route('destinations.index'))

@section('content')
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(rgba(14,27,39,0.85), rgba(14,27,39,0.85)), url('{{ asset($siteSettings['destinations_banner'] ?? 'assets/images/kaptai-lake.webp') }}') center/cover;">
    <div class="container py-4 text-center">
        <h1 class="display-5 fw-bold text-white mb-2">Featured Destinations</h1>
        <p class="lead text-white-50 mb-0">From Riverine Deltas &amp; Hill Tracts to Modern Japan</p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center text-white-50">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Destinations</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-4">
            @forelse($destinations as $dest)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white">
                        <div class="position-relative overflow-hidden" style="height: 220px;">
                            <img src="{{ asset($dest->banner_image ?? 'assets/images/sundorbon.webp') }}" alt="{{ $dest->name }}" loading="lazy" decoding="async" width="400" height="220" class="w-100 h-100 object-fit-cover" style="transition: transform 0.4s ease;">
                            <span class="position-absolute top-0 end-0 m-3 badge bg-dark bg-opacity-75 text-white px-2 py-1 fs-7">
                                {{ $dest->country }}
                            </span>
                        </div>
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div>
                                <h2 class="fs-5 fw-bold mb-1">
                                    <a href="{{ route('destinations.show', $dest->slug) }}" class="text-dark text-decoration-none">
                                        {{ $dest->name }}
                                    </a>
                                </h2>
                                @if($dest->tagline)
                                    <p class="destination-tagline text-success fs-7 fw-semibold mb-2">{{ $dest->tagline }}</p>
                                @endif
                                <p class="text-muted fs-7 mb-3">{{ Str::limit($dest->description, 110) }}</p>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <span class="text-muted fs-7"><i class="fas fa-route text-success me-1"></i> {{ $dest->tours_count }} Tour Packages</span>
                                <a href="{{ route('destinations.show', $dest->slug) }}" class="theme-btn py-1 px-3 fs-7">
                                    <span>Explore</span> <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                        <i class="fas fa-map-marked-alt text-muted display-5 mb-3"></i>
                        <h2 class="h5 fw-bold mb-1">No Destinations Available Right Now</h2>
                        <p class="text-muted mb-3">Destinations across Bangladesh and Japan will be published soon.</p>
                        <div>
                            <a href="{{ route('tailor-made') }}" class="theme-btn">Request Custom Itinerary</a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
