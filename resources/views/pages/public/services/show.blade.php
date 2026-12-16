@extends('layouts.public')

@section('title', $service->title . ' | Services | ' . ($siteSettings['company_name'] ?? 'Bongo Tanbo Travels'))
@section('meta_description', $service->description ?: ($service->title . ' travel service by ' . ($siteSettings['company_name'] ?? 'Bongo Tanbo Travels')))
@section('canonical_url', route('services.show', $slug))

@section('content')
@php
    $bannerImage = $service->resolvedCoverImage($siteSettings['services_banner'] ?? null);
    $waHref = 'https://wa.me/' . \App\Services\SiteCacheService::formatWhatsAppNumber($siteSettings['bd_whatsapp_number'] ?? '+8801577509112');
@endphp
<!-- Page Header Banner -->
<div class="page-banner services-page-banner bg-dark text-white position-relative" style="background: linear-gradient(135deg, rgba(0, 56, 38, 0.78) 0%, rgba(0, 82, 54, 0.68) 55%, rgba(102, 134, 46, 0.58) 100%), url('{{ asset($bannerImage) }}') center/cover no-repeat;">
    <div class="container py-3 text-center">
        <span class="badge rounded-pill px-3 py-2 mb-3 fw-semibold" style="background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.28); font-size: 13px;">
            <i class="{{ $service->icon }} me-2"></i>{{ $siteSettings['company_name'] ?? 'Bongo Tanbo Travels' }} Service
        </span>
        <h1 class="display-5 fw-bold text-white mb-2">{{ $service->title }}</h1>
        <p class="lead mb-3">{{ $service->tagline }}</p>
        <nav aria-label="breadcrumb" class="mt-2">
            <ol class="breadcrumb justify-content-center text-white-50 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('services.index') }}" class="text-white-50 text-decoration-none">Services</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ $service->title }}</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Service Details -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle text-white flex-shrink-0" style="width: 56px; height: 56px; background: var(--theme-color); font-size: 22px;">
                            <i class="{{ $service->icon }}"></i>
                        </div>
                        <div>
                            <span class="text-uppercase fw-bold small" style="color: var(--theme-color); letter-spacing: 0.8px;">Service Overview</span>
                            <h2 class="h3 fw-bold mb-0">{{ $service->title }}</h2>
                        </div>
                    </div>

                    <p class="text-muted fs-6 mb-4" style="line-height: 1.8;">
                        {{ $service->description }}
                    </p>

                    <h3 class="h5 fw-bold mb-3">What’s Included</h3>
                    <div class="d-flex flex-column gap-2 mb-4">
                        @foreach($service->highlights ?? [] as $item)
                            <div class="p-3 rounded-3 bg-light border-start border-3 border-success d-flex align-items-start gap-2">
                                <i class="fas fa-check-circle mt-1 flex-shrink-0" style="color: var(--theme-color);"></i>
                                <span class="text-dark">{{ $item }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex flex-wrap gap-3 pt-2 border-top mt-2">
                        <a href="{{ route('contact.index') }}" class="theme-btn">
                            <span>Request This Service</span> <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                        <a href="{{ route('tours.index') }}" class="btn btn-outline-success rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center">
                            Explore Tour Packages
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <h2 class="h5 fw-bold mb-3">All Services</h2>
                    <div class="list-group list-group-flush">
                        @foreach($allServices as $serviceSlug => $item)
                            <a href="{{ route('services.show', $serviceSlug) }}"
                               class="list-group-item list-group-item-action border-0 rounded-3 px-3 py-2 mb-1 d-flex align-items-center gap-2 {{ $serviceSlug === $slug ? 'fw-bold text-white' : '' }}"
                               style="{{ $serviceSlug === $slug ? 'background: var(--theme-color);' : '' }}">
                                <i class="{{ $item->icon }} fa-fw"></i>
                                <span>{{ $item->title }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 text-white" style="background: linear-gradient(135deg, #004d38 0%, #0e1b27 100%);">
                    <h2 class="h5 fw-bold text-white mb-2">Need Quick Assistance?</h2>
                    <p class="small text-white-50 mb-3">
                        Speak directly with our Bangladesh or Japan travel coordinators for personalized support with {{ strtolower($service->title) }}.
                    </p>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('contact.index') }}" class="theme-btn w-100 justify-content-center">
                            <i class="far fa-envelope me-1"></i> Send an Inquiry
                        </a>
                        <a href="{{ $waHref }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light rounded-pill w-100 py-2 fw-semibold">
                            <i class="fab fa-whatsapp me-1"></i> Chat on WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
