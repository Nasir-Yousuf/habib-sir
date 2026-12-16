@extends('layouts.public')

@section('title', 'Privacy Policy | Bongo Tanbo Travels')
@section('meta_description', 'Read the Bongo Tanbo Travels Privacy Policy and General Service Policy covering booking data protection, cookies, and traveler rights.')
@section('canonical_url', route('privacy'))

@section('content')
@php
    $privacyCms = $cmsSections['privacy_policy'] ?? null;
    $pContent = $privacyCms?->content ?? [];
@endphp
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(rgba(14,27,39,0.85), rgba(14,27,39,0.85)), url('{{ asset($siteSettings['about_banner'] ?? 'assets/images/divisions/dhaka.webp') }}') center/cover;">
    <div class="container py-4 text-center">
        <h1 class="display-5 fw-bold text-white mb-2">Privacy &amp; Service Policy</h1>
        <p class="lead text-white-50 mb-0">{{ $privacyCms?->subtitle ?? 'Transparency, Trust & Data Protection' }}</p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center text-white-50">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Privacy Policy</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <h2 class="h3 fw-bold mb-3">{{ $privacyCms?->title ?? 'Privacy Policy – Bongo Tanbo Travels' }}</h2>
                    <p class="text-muted">{{ $pContent['intro'] ?? 'Your privacy is important to us. We are committed to protecting your personal information and ensuring transparency in how we use it.' }}</p>

                    <h3 class="h5 fw-bold mt-4 mb-2">Information We Collect</h3>
                    <ul class="text-muted">
                        @foreach(($pContent['collect_items'] ?? ['Personal details (name, phone number, email address)', 'Passport and travel-related information']) as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>

                    <h3 class="h5 fw-bold mt-4 mb-2">How We Use Your Information</h3>
                    <ul class="text-muted">
                        @foreach(($pContent['use_items'] ?? ['Process bookings, tailor-made inquiries, and travel arrangements']) as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>

                    <h3 class="h5 fw-bold mt-4 mb-2">Data Protection &amp; Sharing</h3>
                    <p class="text-muted">{{ $pContent['protection_text'] ?? 'We never sell or rent your personal information to third parties.' }}</p>

                    <h3 class="h5 fw-bold mt-4 mb-2">Your Rights &amp; User Responsibility</h3>
                    <p class="text-muted">{{ !empty($pContent['rights_text']) ? $pContent['rights_text'] : 'You have the right to request access to your personal data, ask for corrections, or request deletion where applicable. Travelers are responsible for providing accurate personal and passport information during booking.' }}</p>

                    <hr class="my-4">

                    <h2 class="h4 fw-bold mb-3">Service Policy (General Policies)</h2>
                    @php
                        $servicePolicies = !empty($pContent['service_policy_items']) ? $pContent['service_policy_items'] : [
                            'All services are subject to availability and final confirmation.',
                            'Prices may change based on availability and external providers.',
                            'Valid travel documents (passport, visa, permits) are the responsibility of the traveler.',
                            'Delays or disruptions caused by airlines, weather, or external factors are beyond our control.',
                            'Customers must follow international and local travel rules and regulations.',
                        ];
                    @endphp
                    <ul class="text-muted mb-4">
                        @foreach($servicePolicies as $sp)
                            <li>{{ $sp }}</li>
                        @endforeach
                    </ul>

                    <div class="p-4 rounded-3" style="background: #f1f7f1;">
                        <strong class="d-block text-success mb-1">Our Commitment</strong>
                        <p class="text-muted small mb-0">{{ !empty($pContent['commitment_text']) ? $pContent['commitment_text'] : 'At ' . ($siteSettings['company_name'] ?? 'Bongo Tanbo Travels') . ', we are dedicated to maintaining trust, transparency, and customer satisfaction in every service we provide.' }} <a href="{{ route('contact.index') }}" class="text-success fw-bold">Contact us</a> with any privacy questions.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
