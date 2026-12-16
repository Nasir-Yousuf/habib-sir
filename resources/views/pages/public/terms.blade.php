@extends('layouts.public')

@section('title', 'Terms & Conditions & Refund Policy | Bongo Tanbo Travels')
@section('meta_description', 'Review Bongo Tanbo Travels Terms & Conditions, booking rules, cancellation policies, and refund guidelines.')
@section('canonical_url', route('terms'))

@section('content')
@php
    $termsCms = $cmsSections['terms_conditions'] ?? null;
    $tContent = $termsCms?->content ?? [];
@endphp
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(rgba(14,27,39,0.85), rgba(14,27,39,0.85)), url('{{ asset($siteSettings['about_banner'] ?? 'assets/images/gov-green.webp') }}') center/cover;">
    <div class="container py-4 text-center">
        <h1 class="display-5 fw-bold text-white mb-2">{{ $termsCms?->title ?? 'Terms & Conditions' }}</h1>
        <p class="lead text-white-50 mb-0">{{ $termsCms?->subtitle ?? 'Booking Guidelines, Client Responsibilities & Refund Policy' }}</p>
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
                        <strong>Before You Book:</strong> {{ $tContent['notice'] ?? 'Please read these Terms & Conditions carefully.' }}
                    </div>

                    <h2 class="h4 fw-bold mb-3">General Terms &amp; Conditions</h2>
                    <ol class="text-muted d-flex flex-column gap-2 mb-4">
                        @foreach(($tContent['terms_list'] ?? []) as $term)
                            <li>{{ $term }}</li>
                        @endforeach
                    </ol>

                    <hr class="my-4">

                    <h2 class="h4 fw-bold mb-3">Refund Policy</h2>
                    @php
                        $refundItems = !empty($tContent['refund_policy_items']) ? $tContent['refund_policy_items'] : [
                            'General Refund Terms: Refund eligibility depends on the policies of airlines, hotels, and local service providers communicated at booking.',
                            'Cancellation & Refund Process: Requests must be submitted within the applicable timeframe; refunds are processed after confirmation from service providers.',
                            'Deductions & Charges: Administrative fees, service charges, and processing costs may be deducted. Promotional or non-refundable fares are excluded.',
                            'Flight Ticket Refunds: Subject to airline fare rules and airline processing timelines.',
                            'Visa-Related Cases: Visa processing fees and associated administrative charges are non-refundable.',
                            'No-Show & Unused Services: No refunds apply for no-shows or unused services once a trip has commenced.',
                            'Processing Time: Refund timelines depend on banks, payment gateways, and third-party providers.',
                        ];
                    @endphp
                    <ol class="text-muted d-flex flex-column gap-2 mb-4">
                        @foreach($refundItems as $rItem)
                            <li>{{ $rItem }}</li>
                        @endforeach
                    </ol>

                    <div class="p-4 rounded-3" style="background: #f1f7f1;">
                        <strong class="d-block text-success mb-1">Our Commitment</strong>
                        <p class="text-muted small mb-0">{{ !empty($tContent['commitment_text']) ? $tContent['commitment_text'] : 'At ' . ($siteSettings['company_name'] ?? 'Bongo Tanbo Travels') . ', we are dedicated to delivering honest, transparent, and customer-focused travel services.' }} Reach out via our <a href="{{ route('contact.index') }}" class="text-success fw-bold">Contact page</a> for any booking questions.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
