@extends('layouts.public')

@section('title', 'Frequently Asked Questions | FAQ | Bongo Tanbo Travels')
@section('meta_description', 'Find answers to common questions about booking tours, customizing itineraries, travel insurance, visas, and traveling across Bangladesh and Japan.')
@section('canonical_url', route('faq'))

@section('content')
<!-- Page Banner -->
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(135deg, rgba(0, 56, 38, 0.90) 0%, rgba(14, 27, 39, 0.86) 60%, rgba(128, 158, 64, 0.78) 100%), url('{{ asset($siteSettings['faq_banner'] ?? 'assets/images/gov-waterfalls.webp') }}') center/cover no-repeat;">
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
                <div class="accordion shadow-sm rounded-4 overflow-hidden bg-white" id="faqAccordion">
                    @forelse($faqs as $idx => $item)
                        <div class="accordion-item border-0 border-bottom">
                            <h2 class="accordion-header" id="faqHeading{{ $idx }}">
                                <button class="accordion-button {{ $idx === 0 ? '' : 'collapsed' }} fw-bold py-4 px-4"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#faqCollapse{{ $idx }}"
                                        aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                                        aria-controls="faqCollapse{{ $idx }}">
                                    <span class="badge bg-success bg-opacity-10 text-success me-3 rounded-pill">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    {{ $item->question }}
                                </button>
                            </h2>
                            <div id="faqCollapse{{ $idx }}"
                                 class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}"
                                 aria-labelledby="faqHeading{{ $idx }}"
                                 data-bs-parent="#faqAccordion">
                                <div class="accordion-body px-4 pb-4 pt-1 text-muted" style="line-height: 1.8;">
                                    {{ $item->answer }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-5 text-center">
                            <i class="far fa-question-circle text-muted display-5 mb-3"></i>
                            <h3 class="h5 fw-bold mb-1">No FAQs Published Yet</h3>
                            <p class="text-muted mb-0">Have a travel question right now? Use the Contact link below and our specialists will reply shortly.</p>
                        </div>
                    @endforelse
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
