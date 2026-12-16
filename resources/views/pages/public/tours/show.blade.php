@extends('layouts.public')

@php
    $heroImage = $tour->resolvedFeaturedImage();
    $mapLocation = $tour->resolvedMapLocation();
    $mapEmbedUrl = $tour->resolvedMapEmbedUrl();
    $mapExternalUrl = $tour->resolvedMapExternalUrl();
    $waNumber = \App\Services\SiteCacheService::formatWhatsAppNumber($siteSettings['bd_whatsapp_number'] ?? '+8801577509112');
    $waText = rawurlencode('Hello! I would like to inquire about the "' . $tour->title . '" tour package.');
    $waHref = 'https://wa.me/' . $waNumber . '?text=' . $waText;
    $currencySymbols = ['BDT' => '৳', 'USD' => '$', 'JPY' => '¥', 'EUR' => '€', 'GBP' => '£'];
    $currCode = strtoupper((string) ($tour->currency ?: 'BDT'));
    $currSymbol = $currencySymbols[$currCode] ?? ($currCode . ' ');
@endphp

@section('title', $tour->title . ' | ' . ($siteSettings['company_name'] ?? 'Bongo Tanbo Travels'))
@section('meta_description', Str::limit(strip_tags($tour->overview), 160))
@section('meta_image', asset($heroImage))
@section('canonical_url', route('tours.show', $tour->slug))

@section('structured_data')
@php
    $tripSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'TouristTrip',
        'name' => $tour->title,
        'description' => Str::limit(strip_tags((string) $tour->overview), 160),
        'touristType' => $tour->category->name ?? 'General',
        'image' => asset($heroImage),
        'offers' => [
            '@type' => 'Offer',
            'price' => $tour->starting_price !== null ? (string) $tour->starting_price : '0',
            'priceCurrency' => $currCode,
            'availability' => 'https://schema.org/InStock',
        ],
    ];
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tour Packages', 'item' => route('tours.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $tour->title, 'item' => url()->current()],
        ],
    ];
@endphp
<script type="application/ld+json">@json($tripSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
<script type="application/ld+json">@json($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
@endsection

@section('content')
<!-- Page Banner Header -->
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(rgba(14,27,39,0.85), rgba(14,27,39,0.88)), url('{{ asset($heroImage) }}') center/cover;">
    <div class="container py-3">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb text-white-50 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('tours.index') }}" class="text-white-50 text-decoration-none">Tour Packages</a></li>
                @if($tour->category)
                    <li class="breadcrumb-item"><a href="{{ route('tours.index', ['category' => $tour->category->slug]) }}" class="text-white-50 text-decoration-none">{{ $tour->category->name }}</a></li>
                @endif
                <li class="breadcrumb-item active text-white" aria-current="page">{{ Str::limit($tour->title, 40) }}</li>
            </ol>
        </nav>

        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    @if($tour->badge_text)
                        <span class="badge px-3 py-1 rounded-pill fs-7 fw-bold text-white" style="background-color: var(--theme-color);">{{ $tour->badge_text }}</span>
                    @endif
                    @if($tour->destination)
                        <span class="badge bg-white bg-opacity-10 border border-white border-opacity-25 px-3 py-1 rounded-pill fs-7 fw-semibold text-white">
                            <i class="fas fa-map-marker-alt text-danger me-1"></i> {{ $tour->destination->name }}
                        </span>
                    @endif
                </div>
                <h1 class="display-6 fw-bold text-white mb-2">{{ $tour->title }}</h1>
                <div class="d-flex flex-wrap gap-3 gap-md-4 text-white-50 fs-7">
                    <span><i class="far fa-clock text-success me-1"></i> {{ $tour->duration_days }} Days @if($tour->duration_nights)/ {{ $tour->duration_nights }} Nights @endif</span>
                    <span><i class="fas fa-map-pin text-danger me-1"></i> {{ $tour->places_count }} Key Destinations</span>
                    <span><i class="fas fa-mountain text-warning me-1"></i> Difficulty: {{ $tour->difficulty }}</span>
                    @if($tour->category)
                        <span><i class="fas fa-tag text-info me-1"></i> {{ $tour->category->name }}</span>
                    @endif
                </div>
            </div>
            <div class="col-lg-4 text-lg-end">
                @if($tour->starting_price)
                    <div class="bg-white px-4 py-2 rounded-4 shadow-sm d-inline-block text-dark text-center">
                        <span class="text-muted fs-8 d-block">Starting from</span>
                        <span class="fs-4 fw-bold text-success">{{ $tour->formattedPrice() }}</span>
                        <span class="fs-8 text-muted d-block">per person</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Tour Details Body -->
<section class="section-padding bg-light">
    <div class="container">
        @include('components.alert')

        <div class="row g-4 g-xl-5 align-items-start">
            <!-- Left Main Column -->
            <div class="col-lg-8">
                <!-- Featured Tour Photo & Quick Highlights -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
                    <div class="tour-hero-photo-wrap">
                        <a href="#"
                           class="d-block w-100 h-100 tour-gallery-item"
                           data-bs-toggle="modal"
                           data-bs-target="#tourLightboxModal"
                           data-img="{{ asset($heroImage) }}"
                           data-caption="{{ $tour->title }}">
                            <img src="{{ asset($heroImage) }}"
                                 alt="{{ $tour->title }}"
                                 class="tour-hero-photo-img">
                        </a>
                        <div class="tour-hero-photo-overlay d-flex flex-wrap justify-content-between align-items-end gap-2 pe-none">
                            <div class="text-white">
                                <span class="badge bg-success bg-opacity-75 rounded-pill px-3 py-1 mb-1">
                                    <i class="fas fa-map-marker-alt me-1"></i> {{ $mapLocation }}
                                </span>
                            </div>
                            <div class="d-flex gap-2 pe-auto">
                                @if($tour->images->count() > 0)
                                    <a href="#tour-gallery" class="btn btn-sm btn-light rounded-pill px-3 fw-semibold shadow-sm">
                                        <i class="fas fa-images text-success me-1"></i> {{ $tour->images->count() }} Photos
                                    </a>
                                @endif
                                <a href="#tour-location-map" class="btn btn-sm btn-dark bg-opacity-75 rounded-pill px-3 fw-semibold shadow-sm text-white border border-white border-opacity-25">
                                    <i class="fas fa-map-marked-alt text-warning me-1"></i> Map
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 p-md-4">
                        <div class="tour-quick-specs">
                            <div class="tour-quick-spec-item">
                                <span class="tour-quick-spec-icon"><i class="far fa-clock"></i></span>
                                <div class="lh-sm">
                                    <div class="fs-8 text-muted">Duration</div>
                                    <div class="fw-bold fs-7 text-dark">{{ $tour->duration_days }}D @if($tour->duration_nights)/ {{ $tour->duration_nights }}N @endif</div>
                                </div>
                            </div>
                            <div class="tour-quick-spec-item">
                                <span class="tour-quick-spec-icon"><i class="fas fa-map-marked-alt"></i></span>
                                <div class="lh-sm">
                                    <div class="fs-8 text-muted">Destinations</div>
                                    <div class="fw-bold fs-7 text-dark">{{ $tour->places_count }} Places</div>
                                </div>
                            </div>
                            <div class="tour-quick-spec-item">
                                <span class="tour-quick-spec-icon"><i class="fas fa-hiking"></i></span>
                                <div class="lh-sm">
                                    <div class="fs-8 text-muted">Difficulty</div>
                                    <div class="fw-bold fs-7 text-dark">{{ $tour->difficulty }}</div>
                                </div>
                            </div>
                            <div class="tour-quick-spec-item">
                                <span class="tour-quick-spec-icon"><i class="fas fa-compass"></i></span>
                                <div class="lh-sm">
                                    <div class="fs-8 text-muted">Category</div>
                                    <div class="fw-bold fs-7 text-dark">{{ $tour->category->name ?? 'Curated Tour' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Overview Card -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4">
                    <h2 class="h3 fw-bold mb-3"><i class="fas fa-info-circle text-success me-2"></i> Tour Overview</h2>
                    <div class="text-muted leading-relaxed fs-6">
                        {!! nl2br(e($tour->overview)) !!}
                    </div>
                </div>

                <!-- Day-by-Day Itinerary Accordion -->
                @if($tour->itineraries->count() > 0)
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                            <h2 class="h3 fw-bold mb-0"><i class="fas fa-route text-success me-2"></i> Day-by-Day Itinerary</h2>
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold" id="toggleAllItineraryBtn">
                                <i class="fas fa-expand-alt me-1"></i> Expand All
                            </button>
                        </div>
                        <div class="accordion" id="itineraryAccordion">
                            @foreach($tour->itineraries as $index => $item)
                                <div class="accordion-item border rounded-3 mb-3 overflow-hidden shadow-none">
                                    <h3 class="accordion-header" id="heading{{ $item->id }}">
                                        <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }} fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $item->id }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="collapse{{ $item->id }}">
                                            <span class="badge bg-success bg-opacity-10 text-success me-3 px-2 py-1">Day {{ $item->day_number }}</span>
                                            {{ $item->title }}
                                        </button>
                                    </h3>
                                    <div id="collapse{{ $item->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="heading{{ $item->id }}" data-bs-parent="#itineraryAccordion">
                                        <div class="accordion-body text-muted leading-relaxed">
                                            <p class="mb-3">{{ $item->description }}</p>
                                            @if($item->accommodation || $item->meals)
                                                <div class="d-flex flex-wrap gap-4 pt-2 border-top fs-7 text-dark">
                                                    @if($item->accommodation)
                                                        <div><i class="fas fa-hotel text-success me-1"></i> <b>Stay:</b> {{ $item->accommodation }}</div>
                                                    @endif
                                                    @if($item->meals)
                                                        <div><i class="fas fa-utensils text-success me-1"></i> <b>Meals:</b> {{ $item->meals }}</div>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Tour Photo Gallery (Secondary Tour Images from DB) -->
                @if($tour->images->count() > 0)
                    <div id="tour-gallery" class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4" style="scroll-margin-top: 100px;">
                        <h2 class="h3 fw-bold mb-4"><i class="fas fa-images text-success me-2"></i> Tour Photo Gallery</h2>
                        <div class="row g-3">
                            @foreach($tour->images as $img)
                                <div class="col-6 col-md-4">
                                    <a href="#" class="d-block rounded-3 overflow-hidden border shadow-sm tour-gallery-item"
                                       data-bs-toggle="modal"
                                       data-bs-target="#tourLightboxModal"
                                       data-img="{{ asset($img->image_path) }}"
                                       data-caption="{{ $img->caption ?? $tour->title }}">
                                        <img src="{{ asset($img->image_path) }}"
                                             alt="{{ $img->caption ?? $tour->title }}"
                                             loading="lazy"
                                             decoding="async"
                                             width="280"
                                             height="180"
                                             class="w-100 object-fit-cover"
                                             style="height: 160px;">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Tour Location Map Window (Dynamic from Tour / Destination DB) -->
                <div id="tour-location-map" class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4" style="scroll-margin-top: 100px;">
                    <div class="p-4 p-md-5 pb-3 pb-md-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h2 class="h3 fw-bold mb-1"><i class="fas fa-map-marked-alt text-success me-2"></i> Tour Location Map</h2>
                            <p class="text-muted fs-7 mb-0"><i class="fas fa-map-pin text-danger me-1"></i> {{ $mapLocation }}</p>
                        </div>
                        <a href="{{ $mapExternalUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
                            <i class="fas fa-external-link-alt me-1"></i> Open in Google Maps
                        </a>
                    </div>
                    <div class="tour-map-frame-wrap w-100 border-top">
                        <iframe
                            src="{{ $mapEmbedUrl }}"
                            class="w-100 h-100 border-0"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="{{ $tour->title }} Location Map">
                        </iframe>
                    </div>
                </div>

                <!-- Inclusions & Exclusions -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4">
                    <h2 class="h3 fw-bold mb-4"><i class="fas fa-clipboard-check text-success me-2"></i> Inclusions &amp; Exclusions</h2>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <h3 class="h5 fw-bold text-success mb-3"><i class="fas fa-check-circle me-1"></i> What's Included</h3>
                            <ul class="list-unstyled ps-0 mb-0">
                                @if(!empty($tour->inclusions) && is_array($tour->inclusions))
                                    @foreach($tour->inclusions as $inc)
                                        <li class="mb-2 text-muted d-flex align-items-start">
                                            <i class="fas fa-check text-success me-2 mt-1"></i> {{ $inc }}
                                        </li>
                                    @endforeach
                                @else
                                    <li class="text-muted">Contact our travel advisor for full inclusion details.</li>
                                @endif
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h3 class="h5 fw-bold text-danger mb-3"><i class="fas fa-times-circle me-1"></i> What's Excluded</h3>
                            <ul class="list-unstyled ps-0 mb-0">
                                @if(!empty($tour->exclusions) && is_array($tour->exclusions))
                                    @foreach($tour->exclusions as $exc)
                                        <li class="mb-2 text-muted d-flex align-items-start">
                                            <i class="fas fa-times text-danger me-2 mt-1"></i> {{ $exc }}
                                        </li>
                                    @endforeach
                                @else
                                    <li class="text-muted">Contact our travel advisor for exclusion details.</li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Compact Sticky Sidebar -->
            <div class="col-lg-4">
                <div class="tour-sticky-sidebar">
                    <div id="book-tour" class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white tour-inquiry-card" style="scroll-margin-top: 90px;">
                        <!-- Compact Price & Title Header -->
                        <div class="tour-booking-header p-3 px-4 d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <h2 class="h5 fw-bold mb-0 text-white">Book / Inquire Tour</h2>
                                <span class="fs-8 text-white-50">Fast confirmation within 24 hrs</span>
                            </div>
                            @if($tour->starting_price)
                                <div class="text-end lh-sm">
                                    <span class="fs-8 text-white-50 d-block">From</span>
                                    <span class="fs-5 fw-bold text-white">{{ $tour->formattedPrice() }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-3 p-sm-4">
                            @if($errors->any())
                                <div class="alert alert-danger py-2 px-3 fs-8 rounded-3 mb-3">
                                    <ul class="mb-0 ps-3">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('bookings.store') }}" method="POST" data-submit-guard="true">
                                @csrf
                                <input type="hidden" name="tour_id" value="{{ $tour->id }}">
                                <div class="d-none" aria-hidden="true">
                                    <label for="booking_website">Website</label>
                                    <input type="text" id="booking_website" name="website" tabindex="-1" autocomplete="off">
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-sm-6">
                                        <label class="form-label fw-bold text-muted">Full Name *</label>
                                        <input type="text" name="customer_name" class="form-control rounded-3" placeholder="Your Name" required value="{{ old('customer_name', auth()->user()->name ?? '') }}">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label fw-bold text-muted">Phone / WhatsApp *</label>
                                        <input type="text" name="customer_phone" class="form-control rounded-3" placeholder="+8801..." required value="{{ old('customer_phone') }}">
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label fw-bold text-muted">Email Address *</label>
                                    <input type="email" name="customer_email" class="form-control rounded-3" placeholder="name@domain.com" required value="{{ old('customer_email', auth()->user()->email ?? '') }}">
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label class="form-label fw-bold text-muted">Departure Date</label>
                                        <input type="date" name="departure_date" min="{{ date('Y-m-d') }}" class="form-control rounded-3" value="{{ old('departure_date', request('departure_date')) }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-bold text-muted">Time Slot</label>
                                        @php $prefSlot = old('time_slot', request('slot', 'Flexible Schedule')); @endphp
                                        <select name="time_slot" class="form-select rounded-3">
                                            <option value="Flexible Schedule" {{ $prefSlot === 'Flexible Schedule' ? 'selected' : '' }}>Flexible</option>
                                            <option value="Morning (09:00 AM)" {{ $prefSlot === 'Morning (09:00 AM)' ? 'selected' : '' }}>Morning</option>
                                            <option value="Afternoon (02:00 PM)" {{ $prefSlot === 'Afternoon (02:00 PM)' ? 'selected' : '' }}>Afternoon</option>
                                            <option value="Evening (06:00 PM)" {{ $prefSlot === 'Evening (06:00 PM)' ? 'selected' : '' }}>Evening</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label class="form-label fw-bold text-muted">Adults</label>
                                        <input type="number" name="adults_count" id="adultsCountInput" class="form-control rounded-3" min="1" max="50" value="{{ old('adults_count', 1) }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-bold text-muted">Children</label>
                                        <input type="number" name="children_count" class="form-control rounded-3" min="0" max="50" value="{{ old('children_count', 0) }}">
                                    </div>
                                </div>

                                @if($tour->starting_price)
                                    <div class="d-flex justify-content-between align-items-center bg-light rounded-3 px-3 py-2 mb-2 border">
                                        <span class="fs-8 text-muted fw-semibold">Estimated Total (<span id="adultsEstimateCount">{{ max(1, (int) old('adults_count', 1)) }}</span> adult)</span>
                                        <span class="fw-bold text-success fs-7" id="estimatedTotalDisplay">{{ $tour->formattedPrice(max(1, (int) old('adults_count', 1))) }}</span>
                                    </div>
                                @endif

                                <div class="mb-3">
                                    <label class="form-label fw-bold text-muted">Special Requests</label>
                                    <textarea name="special_requests" class="form-control rounded-3" rows="2" placeholder="Hotel preference, dietary needs, or questions...">{{ old('special_requests') }}</textarea>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="theme-btn w-100 py-2 justify-content-center">
                                        <span>Send Tour Inquiry</span> <i class="far fa-paper-plane ms-2"></i>
                                    </button>
                                    <a href="{{ $waHref }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success rounded-pill py-2 fw-bold fs-7">
                                        <i class="fab fa-whatsapp me-1"></i> Quick Inquire on WhatsApp
                                    </a>
                                </div>
                            </form>

                            <div class="border-top mt-3 pt-2 d-flex flex-wrap justify-content-between align-items-center gap-2 fs-8 text-muted">
                                <span><i class="fas fa-phone text-success me-1"></i> {{ $siteSettings['bd_phone'] ?? '+88028991482' }}</span>
                                <span><i class="far fa-envelope text-success me-1"></i> {{ $siteSettings['bd_email'] ?? 'bongotanbo@gmail.com' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Tours Row -->
        @if($relatedTours->count() > 0)
            <div class="mt-5 pt-4">
                <h2 class="h3 fw-bold mb-4">You May Also Like</h2>
                <div class="row g-4">
                    @foreach($relatedTours as $rel)
                        <div class="col-md-4">
                            @include('components.tour-card', ['tour' => $rel, 'headingTag' => 'h3'])
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Tour Gallery Lightbox Modal -->
<div class="modal fade" id="tourLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 bg-dark text-white rounded-4 overflow-hidden">
            <div class="modal-header border-0 py-2 px-3">
                <span class="small fw-semibold" id="tourLightboxCaption"></span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 text-center bg-black">
                <img src="" id="tourLightboxImg" alt="Tour Gallery Image" class="img-fluid" style="max-height: 75vh;">
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script nonce="{{ $cspNonce ?? '' }}">
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.tour-gallery-item').forEach(el => {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            document.getElementById('tourLightboxImg').src = this.dataset.img;
            document.getElementById('tourLightboxCaption').textContent = this.dataset.caption || '';
        });
    });

    const toggleAllBtn = document.getElementById('toggleAllItineraryBtn');
    const accordion = document.getElementById('itineraryAccordion');
    if (toggleAllBtn && accordion) {
        let allExpanded = false;
        toggleAllBtn.addEventListener('click', function () {
            allExpanded = !allExpanded;
            accordion.querySelectorAll('.accordion-collapse').forEach(panel => {
                const existing = bootstrap.Collapse.getInstance(panel);
                if (allExpanded) {
                    panel.removeAttribute('data-bs-parent');
                    if (existing && existing._config) existing._config.parent = null;
                    const instance = existing || bootstrap.Collapse.getOrCreateInstance(panel, { toggle: false });
                    instance.show();
                } else {
                    const instance = existing || bootstrap.Collapse.getOrCreateInstance(panel, { toggle: false });
                    instance.hide();
                    panel.setAttribute('data-bs-parent', '#itineraryAccordion');
                    if (instance._config) instance._config.parent = accordion;
                }
            });
            toggleAllBtn.innerHTML = allExpanded
                ? '<i class="fas fa-compress-alt me-1"></i> Collapse All'
                : '<i class="fas fa-expand-alt me-1"></i> Expand All';
        });
    }

    const adultsInput = document.getElementById('adultsCountInput');
    const totalDisplay = document.getElementById('estimatedTotalDisplay');
    const countDisplay = document.getElementById('adultsEstimateCount');
    const unitPrice = {{ $tour->starting_price !== null ? (float) $tour->starting_price : 0 }};
    const currencySymbol = @json($currSymbol);
    if (adultsInput && totalDisplay && unitPrice > 0) {
        adultsInput.addEventListener('input', function () {
            const count = Math.max(1, parseInt(this.value || '1', 10));
            const total = Math.round(unitPrice * count);
            if (countDisplay) countDisplay.textContent = count;
            totalDisplay.textContent = currencySymbol + total.toLocaleString();
        });
    }
});
</script>
@endsection
