@extends('layouts.public')

@section('title', 'Our Services | Flight, Visa, Logistics & Resort Stays | Bongo Tanbo Travels')
@section('meta_description', 'Comprehensive travel services by Bongo Tanbo Travels: air ticketing, ground logistics, travel insurance, visa assistance & processing, and eco-resort stays.')

@section('content')
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(rgba(14,27,39,0.84), rgba(14,27,39,0.84)), url('{{ asset($siteSettings['services_banner'] ?? 'assets/images/sundorbon.webp') }}') center/cover;">
    <div class="container py-4 text-center">
        <h1 class="display-5 fw-bold text-white mb-2">Our Travel Services</h1>
        <p class="lead text-white-50 mb-0">End-to-End Logistics &amp; Support Across Bangladesh, Japan &amp; Beyond</p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center text-white-50">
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
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle text-white mb-3" style="width: 56px; height: 56px; background: var(--theme-color); font-size: 22px;">
                                <i class="{{ $service['icon'] }}"></i>
                            </div>
                            <h2 class="h5 fw-bold mb-2">{{ $service['title'] }}</h2>
                            <p class="text-success small fw-semibold mb-2">{{ $service['tagline'] }}</p>
                            <p class="text-muted small mb-4">{{ $service['description'] }}</p>
                        </div>
                        <a href="{{ route('services.show', $slug) }}" class="theme-btn justify-content-center py-2">
                            <span>View Service Details</span> <i class="fas fa-arrow-right ms-1"></i>
                        </a>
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
@endsection
