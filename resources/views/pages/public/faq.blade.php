@extends('layouts.public')

@section('title', 'Frequently Asked Questions | FAQ | Bongo Tanbo Travels')
@section('meta_description', 'Find answers to common questions about booking tours, customizing itineraries, travel insurance, visas, and traveling across Bangladesh and Japan.')

@section('content')
<!-- Page Banner -->
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(rgba(14,27,39,0.84), rgba(14,27,39,0.84)), url('{{ asset('assets/images/tea-garden.webp') }}') center/cover;">
    <div class="container py-4 text-center">
        <h1 class="display-5 fw-bold text-white mb-2">Frequently Asked Questions</h1>
        <p class="lead text-white-50 mb-0">Transforming Vision into Reality Together</p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center text-white-50">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('about') }}" class="text-white-50 text-decoration-none">About Us</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">FAQ</li>
            </ol>
        </nav>
    </div>
</div>

<!-- FAQ Accordion -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                @php
                    $faqs = [
                        [
                            'q' => 'How do I book a trip?',
                            'a' => 'Booking your trip is simple and hassle-free. Choose your preferred destination or tour package, customize your dates and group size, and submit your inquiry through our website. Our Dhaka and Fukuoka travel coordinators will contact you promptly to confirm details and guide you through the booking process.',
                        ],
                        [
                            'q' => 'Can I customize my itinerary?',
                            'a' => 'Yes, absolutely! With our Tailor-Made Packages, you can fully customize your itinerary based on your preferences, budget, hotel category, meal plan, travel dates, and places of interest. Share your requirements through our Tailor-Made Package request form and our experts will design a personalized travel plan for you.',
                        ],
                        [
                            'q' => 'Is travel insurance included in the package?',
                            'a' => 'Travel insurance is not always included by default in standard packages. However, we can arrange comprehensive travel insurance for you upon request—covering medical emergencies, trip delays, and baggage protection—to ensure a safe and worry-free journey.',
                        ],
                        [
                            'q' => 'How do I make changes to my booking?',
                            'a' => 'If you need to modify your booking, please contact our support team as soon as possible via email or WhatsApp. We will assist you with date adjustments, guest updates, or itinerary changes subject to airline, hotel, and service provider availability.',
                        ],
                        [
                            'q' => 'What’s included in my travel package?',
                            'a' => 'Our travel packages are designed to provide a complete, seamless experience—typically including verified hotel or eco-resort accommodations, private air-conditioned ground transportation, guided sightseeing, and entry permits. Each tour page clearly lists exact Inclusions and Exclusions.',
                        ],
                        [
                            'q' => 'Do you assist with Bangladesh and Japan visas?',
                            'a' => 'Yes. Our dedicated Visa Assistance and Visa Processing desk helps travelers with invitation letters, document checklists, hotel/flight reservations, and embassy appointment coordination for both outbound trips to Japan and inbound visits to Bangladesh.',
                        ],
                        [
                            'q' => 'When is the best season to visit Bangladesh?',
                            'a' => 'Winter (December to January) and Spring (February to March) offer cool, dry, pleasant weather ideal for Sundarbans cruises, Srimangal tea estates, hill tracts, and heritage expeditions. Autumn (September to October) is also wonderful with clear skies and lush green landscapes.',
                        ],
                    ];
                @endphp

                <div class="accordion shadow-sm rounded-4 overflow-hidden bg-white" id="faqAccordion">
                    @foreach($faqs as $idx => $item)
                        <div class="accordion-item border-0 border-bottom">
                            <h2 class="accordion-header" id="faqHeading{{ $idx }}">
                                <button class="accordion-button {{ $idx === 0 ? '' : 'collapsed' }} fw-bold py-4 px-4"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#faqCollapse{{ $idx }}"
                                        aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                                        aria-controls="faqCollapse{{ $idx }}">
                                    <span class="badge bg-success bg-opacity-10 text-success me-3 rounded-pill">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    {{ $item['q'] }}
                                </button>
                            </h2>
                            <div id="faqCollapse{{ $idx }}"
                                 class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}"
                                 aria-labelledby="faqHeading{{ $idx }}"
                                 data-bs-parent="#faqAccordion">
                                <div class="accordion-body px-4 pb-4 pt-1 text-muted" style="line-height: 1.8;">
                                    {{ $item['a'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Still have questions CTA -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mt-5 bg-white text-center">
                    <h3 class="h4 fw-bold mb-2">Still Have Questions?</h3>
                    <p class="text-muted mb-4">Our Bangladesh and Japan travel specialists are ready to help you plan every detail of your trip.</p>
                    <div class="d-flex justify-content-center flex-wrap gap-3">
                        <a href="{{ route('contact.index') }}" class="theme-btn">
                            <i class="far fa-envelope me-2"></i> Contact Support
                        </a>
                        <a href="{{ route('tailor-made') }}" class="btn btn-outline-success rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center">
                            Request Tailor-Made Tour
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
