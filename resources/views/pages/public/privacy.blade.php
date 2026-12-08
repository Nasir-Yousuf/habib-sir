@extends('layouts.public')

@section('title', 'Privacy Policy | Bongo Tanbo Travels')
@section('meta_description', 'Read the Bongo Tanbo Travels Privacy Policy and General Service Policy covering booking data protection, cookies, and traveler rights.')

@section('content')
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(rgba(14,27,39,0.85), rgba(14,27,39,0.85)), url('{{ asset('assets/images/sundorbon.webp') }}') center/cover;">
    <div class="container py-4 text-center">
        <h1 class="display-5 fw-bold text-white mb-2">Privacy &amp; Service Policy</h1>
        <p class="lead text-white-50 mb-0">Transparency, Trust &amp; Data Protection</p>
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
                    <h2 class="h3 fw-bold mb-3">Privacy Policy – Bongo Tanbo Travels</h2>
                    <p class="text-muted">Your privacy is important to us. We are committed to protecting your personal information and ensuring transparency in how we use it. At Bongo Tanbo Travels, we collect and use your information only to provide better travel services and improve your overall experience.</p>

                    <h3 class="h5 fw-bold mt-4 mb-2">Information We Collect</h3>
                    <ul class="text-muted">
                        <li>Personal details (name, phone number, email address)</li>
                        <li>Passport and travel-related information (when required for booking or visa processing)</li>
                        <li>Payment-related details (processed securely through verified payment channels)</li>
                        <li>Browsing data (essential cookies, IP address, and device information)</li>
                    </ul>

                    <h3 class="h5 fw-bold mt-4 mb-2">How We Use Your Information</h3>
                    <ul class="text-muted">
                        <li>Process bookings, tailor-made inquiries, and travel arrangements</li>
                        <li>Provide customer support and bilingual coordinator communication</li>
                        <li>Improve our website performance and travel services</li>
                        <li>Send important itinerary updates and booking notifications</li>
                    </ul>

                    <h3 class="h5 fw-bold mt-4 mb-2">Data Protection &amp; Sharing</h3>
                    <p class="text-muted">We take appropriate security measures to protect your personal data from unauthorized access, misuse, or disclosure. We only share information when necessary with airlines, hotels, visa processing authorities, and payment providers. <strong>We never sell or rent your personal information to third parties.</strong></p>

                    <h3 class="h5 fw-bold mt-4 mb-2">Your Rights &amp; User Responsibility</h3>
                    <p class="text-muted">You have the right to request access to your personal data, ask for corrections, or request deletion where applicable. Travelers are responsible for providing accurate personal and passport information during booking.</p>

                    <hr class="my-4">

                    <h2 class="h4 fw-bold mb-3">Service Policy (General Policies)</h2>
                    <ul class="text-muted mb-4">
                        <li>All services are subject to availability and final confirmation.</li>
                        <li>Prices may change based on availability and external providers.</li>
                        <li>Valid travel documents (passport, visa, permits) are the responsibility of the traveler.</li>
                        <li>Delays or disruptions caused by airlines, weather, or external factors are beyond our control.</li>
                        <li>Customers must follow international and local travel rules and regulations.</li>
                    </ul>

                    <div class="p-4 rounded-3" style="background: #f1f7f1;">
                        <strong class="d-block text-success mb-1">Our Commitment</strong>
                        <p class="text-muted small mb-0">At Bongo Tanbo Travels, we are dedicated to maintaining trust, transparency, and customer satisfaction in every service we provide. <a href="{{ route('contact.index') }}" class="text-success fw-bold">Contact us</a> with any privacy questions.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
