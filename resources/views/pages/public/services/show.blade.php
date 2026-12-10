@extends('layouts.public')

@section('title', $service['title'] . ' | Services | ' . ($siteSettings['company_name'] ?? 'Bongo Tanbo Travels'))
@section('meta_description', $service['description'] ?: ($service['title'] . ' travel service by ' . ($siteSettings['company_name'] ?? 'Bongo Tanbo Travels')))

@section('content')
<!-- Page Header Banner -->
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(rgba(14,27,39,0.82), rgba(14,27,39,0.82)), url('{{ asset($siteSettings['services_banner'] ?? 'assets/images/sundorbon.webp') }}') center/cover;">
    <div class="container py-4 text-center">
        <h1 class="display-5 fw-bold text-white mb-2">{{ $service['title'] }}</h1>
        <p class="lead text-white-50 mb-0">{{ $service['tagline'] }}</p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center text-white-50">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item text-white-50">Services</li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ $service['title'] }}</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Service Details -->
<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle text-white flex-shrink-0" style="width: 54px; height: 54px; background: var(--theme-color); font-size: 22px;">
                            <i class="{{ $service['icon'] }}"></i>
                        </div>
                        <div>
                            <span class="text-uppercase fw-bold small" style="color: var(--theme-color); letter-spacing: 0.8px;">{{ $siteSettings['company_name'] ?? 'Bongo Tanbo Travels' }} Service</span>
                            <h2 class="h3 fw-bold mb-0">{{ $service['title'] }}</h2>
                        </div>
                    </div>

                    <p class="text-muted fs-6 mb-3" style="line-height: 1.7;">
                        {{ $service['description'] }}
                    </p>

                    <h3 class="h5 fw-bold mb-2">What’s Included</h3>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-4">
                        @foreach($service['highlights'] as $item)
                            <li class="d-flex align-items-start gap-2">
                                <i class="fas fa-check-circle mt-1 flex-shrink-0" style="color: var(--theme-color);"></i>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="d-flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('contact.index') }}" class="theme-btn">
                            Request This Service <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                        <a href="{{ route('tours.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center">
                            Explore Tour Packages
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h4 class="h5 fw-bold mb-3">All Services</h4>
                    <div class="list-group list-group-flush">
                        @foreach($allServices as $serviceSlug => $item)
                            <a href="{{ route('services.show', $serviceSlug) }}"
                               class="list-group-item list-group-item-action border-0 rounded-3 px-3 py-2 mb-1 d-flex align-items-center gap-2 {{ $serviceSlug === $slug ? 'fw-bold text-white' : '' }}"
                               style="{{ $serviceSlug === $slug ? 'background: var(--theme-color);' : '' }}">
                                <i class="{{ $item['icon'] }} fa-fw"></i>
                                <span>{{ $item['title'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
