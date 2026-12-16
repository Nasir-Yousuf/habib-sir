@extends('layouts.public')

@section('title', 'Our Services | Flight, Visa, Logistics & Resort Stays | Bongo Tanbo Travels')
@section('meta_description', 'Comprehensive travel services by Bongo Tanbo Travels: air ticketing, ground logistics, travel insurance, visa assistance & processing, and eco-resort stays.')
@section('canonical_url', route('services.index'))

@section('content')
<div class="page-banner services-page-banner bg-dark text-white position-relative" style="background: linear-gradient(135deg, rgba(0, 56, 38, 0.78) 0%, rgba(0, 82, 54, 0.68) 55%, rgba(102, 134, 46, 0.58) 100%), url('{{ asset($siteSettings['services_banner'] ?? 'assets/images/services/services-overview.webp') }}') center/cover no-repeat;">
    <div class="container py-3 text-center">
        <span class="badge rounded-pill px-3 py-2 mb-3 fw-semibold" style="background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.28); font-size: 13px;">
            <i class="fas fa-concierge-bell me-2"></i>End-to-End Travel Support
        </span>
        <h1 class="display-5 fw-bold text-white mb-2">Our Travel Services</h1>
        <p class="lead mb-3">
            From air ticketing, ground transportation, and travel insurance to visa assistance, application processing, and handpicked eco-resorts across Bangladesh, Japan &amp; beyond.
        </p>
        <div class="d-flex justify-content-center flex-wrap gap-2 mb-3">
            <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background: rgba(0, 56, 38, 0.55); border: 1px solid rgba(255,255,255,0.2);">
                <i class="fas fa-layer-group me-1"></i> {{ $services->count() }} Core Services
            </span>
            <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background: rgba(0, 56, 38, 0.55); border: 1px solid rgba(255,255,255,0.2);">
                <i class="fas fa-globe-asia me-1"></i> Dhaka &amp; Fukuoka Desks
            </span>
            <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background: rgba(0, 56, 38, 0.55); border: 1px solid rgba(255,255,255,0.2);">
                <i class="fas fa-headset me-1"></i> 24/7 Traveler Care
            </span>
        </div>
        <nav aria-label="breadcrumb" class="mt-2">
            <ol class="breadcrumb justify-content-center text-white-50 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Services</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-4">
            @forelse($services as $slug => $service)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white service-overview-card d-flex flex-column">
                        <a href="{{ route('services.show', $slug) }}" class="service-card-cover-wrap d-block text-decoration-none">
                            <img src="{{ asset($service->resolvedCoverImage($siteSettings['services_banner'] ?? null)) }}"
                                 alt="{{ $service->title }}"
                                 loading="lazy"
                                 decoding="async"
                                 class="service-card-cover">
                            <div class="service-card-cover-overlay"></div>
                            <span class="service-card-icon-badge" aria-hidden="true">
                                <i class="{{ $service->icon }}"></i>
                            </span>
                        </a>
                        <div class="card-body p-4 d-flex flex-column justify-content-between flex-grow-1">
                            <div>
                                <h2 class="h5 fw-bold mb-2">
                                    <a href="{{ route('services.show', $slug) }}" class="text-dark text-decoration-none">{{ $service->title }}</a>
                                </h2>
                                <p class="text-success small fw-semibold mb-2">{{ $service->tagline }}</p>
                                <p class="text-muted small mb-4">{{ Str::limit($service->description, 145) }}</p>
                            </div>
                            <a href="{{ route('services.show', $slug) }}" class="theme-btn justify-content-center py-2">
                                <span>View Service Details</span> <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                        <i class="fas fa-concierge-bell text-muted display-5 mb-3"></i>
                        <h3 class="h5 fw-bold mb-1">No Services Listed Yet</h3>
                        <p class="text-muted mb-3">Please contact our Dhaka or Fukuoka desk directly for visa, ticketing, or custom logistics inquiries.</p>
                        <div>
                            <a href="{{ route('contact.index') }}" class="theme-btn">Contact Our Team</a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Bottom Consultation CTA -->
<section class="py-5 text-white text-center" style="background: linear-gradient(135deg, #004d38 0%, #0e1b27 100%);">
    <div class="container py-2">
        <h2 class="h3 fw-bold text-white mb-2">Need a Combined Travel Service Package?</h2>
        <p class="text-white-50 mx-auto mb-4" style="max-width: 640px;">
            Combine flights, visa support, airport transfers, insurance, and eco-resort reservations into one coordinated plan with our Dhaka and Fukuoka desks.
        </p>
        <div class="d-flex justify-content-center flex-wrap gap-3">
            <a href="{{ route('contact.index') }}" class="theme-btn">
                <i class="far fa-envelope me-2"></i> Speak with a Specialist
            </a>
            <a href="{{ route('tailor-made') }}" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center">
                Request Tailor-Made Trip
            </a>
        </div>
    </div>
</section>
@endsection
