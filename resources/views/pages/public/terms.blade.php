@extends('layouts.public')

@section('title', 'Terms & Conditions & Refund Policy | Bongo Tanbo Travels')
@section('meta_description', 'Review Bongo Tanbo Travels Terms & Conditions, booking rules, cancellation policies, and refund guidelines.')

@section('content')
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(rgba(14,27,39,0.85), rgba(14,27,39,0.85)), url('{{ asset('assets/images/sundorbon.webp') }}') center/cover;">
    <div class="container py-4 text-center">
        <h1 class="display-5 fw-bold text-white mb-2">Terms &amp; Conditions</h1>
        <p class="lead text-white-50 mb-0">Booking Guidelines, Client Responsibilities &amp; Refund Policy</p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center text-white-50">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Terms &amp; Conditions</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <div class="alert alert-warning border-0 rounded-3 mb-4">
                        <strong>Before You Book:</strong> Please read these Terms &amp; Conditions carefully. By booking with Bongo Tanbo Travels, you acknowledge and agree to the policies below, designed to ensure transparency and fairness.
                    </div>

                    <h2 class="h4 fw-bold mb-3">General Terms &amp; Conditions</h2>
                    <ol class="text-muted d-flex flex-column gap-2 mb-4">
                        <li><strong>Booking &amp; Confirmation:</strong> All bookings are subject to availability and confirmation from airlines, hotels, and service providers. A booking is confirmed upon receipt of required full or partial payment.</li>
                        <li><strong>Pricing &amp; Payments:</strong> Prices may vary due to airfare, hotel rates, exchange rates, or seasonal demand. Final pricing is confirmed at booking.</li>
                        <li><strong>Client Responsibilities:</strong> Clients must provide accurate personal and passport information and ensure passport validity and destination entry compliance.</li>
                        <li><strong>Visa &amp; Travel Documentation:</strong> Visa approval rests solely with the respective embassy or authority; Bongo Tanbo Travels is not liable for embassy delays or rejections.</li>
                        <li><strong>Changes &amp; Cancellations:</strong> Change or cancellation requests must be submitted in writing via official channels and are subject to provider fees and availability.</li>
                        <li><strong>Third-Party Services:</strong> Bongo Tanbo Travels acts as an intermediary for airlines, hotels, and transport providers and is not liable for delays or disruptions caused by third parties.</li>
                        <li><strong>Travel Risks &amp; Insurance:</strong> We strongly recommend purchasing comprehensive travel insurance to cover unforeseen weather, health, or travel disruptions.</li>
                        <li><strong>Conduct &amp; Compliance:</strong> Travelers must respect local laws, customs, and regulations at all destinations.</li>
                        <li><strong>Force Majeure:</strong> We are not liable for delays or cancellations resulting from natural disasters, pandemics, strikes, or government restrictions.</li>
                        <li><strong>Policy Updates:</strong> Terms may be updated periodically on this page.</li>
                    </ol>

                    <hr class="my-4">

                    <h2 class="h4 fw-bold mb-3">Refund Policy</h2>
                    <ol class="text-muted d-flex flex-column gap-2 mb-4">
                        <li><strong>General Refund Terms:</strong> Refund eligibility depends on the policies of airlines, hotels, and local service providers communicated at booking.</li>
                        <li><strong>Cancellation &amp; Refund Process:</strong> Requests must be submitted within the applicable timeframe; refunds are processed after confirmation from service providers.</li>
                        <li><strong>Deductions &amp; Charges:</strong> Administrative fees, service charges, and processing costs may be deducted. Promotional or non-refundable fares are excluded.</li>
                        <li><strong>Flight Ticket Refunds:</strong> Subject to airline fare rules and airline processing timelines.</li>
                        <li><strong>Visa-Related Cases:</strong> Visa processing fees and associated administrative charges are non-refundable.</li>
                        <li><strong>No-Show &amp; Unused Services:</strong> No refunds apply for no-shows or unused services once a trip has commenced.</li>
                        <li><strong>Processing Time:</strong> Refund timelines depend on banks, payment gateways, and third-party providers.</li>
                    </ol>

                    <div class="p-4 rounded-3" style="background: #f1f7f1;">
                        <strong class="d-block text-success mb-1">Our Commitment</strong>
                        <p class="text-muted small mb-0">At Bongo Tanbo Travels, we are dedicated to delivering honest, transparent, and customer-focused travel services. Reach out via our <a href="{{ route('contact.index') }}" class="text-success fw-bold">Contact page</a> for any booking questions.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
