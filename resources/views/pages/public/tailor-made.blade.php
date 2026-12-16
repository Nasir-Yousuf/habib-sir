@extends('layouts.public')

@section('title', 'Tailor-Made Packages | Custom Tour Request | Bongo Tanbo Travels')
@section('meta_description', 'Design your personalized Bangladesh or Japan tour itinerary with Bongo Tanbo Travels. Choose dates, hotel category, meal plan, and destinations.')
@section('canonical_url', route('tailor-made'))

@section('content')
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(rgba(14,27,39,0.85), rgba(14,27,39,0.85)), url('{{ asset($siteSettings['tailor_made_banner'] ?? 'assets/images/gov-luxury.webp') }}') center/cover;">
    <div class="container py-4 text-center">
        <span class="badge bg-success px-3 py-2 rounded-pill mb-2">Bespoke Travel Planning</span>
        <h1 class="display-5 fw-bold text-white mb-2">Customized Tour Just for You</h1>
        <p class="lead text-white-50 mx-auto mb-0" style="max-width: 660px;">
            Tell us your dream vacation details, and we will craft the perfect itinerary for you and your companions.
        </p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center text-white-50">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('tours.index') }}" class="text-white-50 text-decoration-none">Tour Packages</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Tailor-Made Package</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-5 align-items-start">
            <!-- Left Info -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <span class="sub-title text-success fw-bold">WHY TAILOR-MADE?</span>
                    <h2 class="h4 fw-bold mb-3">Your Journey, Your Pace</h2>
                    <p class="text-muted small mb-4">Whether it’s a private family holiday across Bangladesh, a photography &amp; wildlife expedition in the Sundarbans, or a multi-city Japan trip, our Dhaka and Fukuoka planners build everything around you.</p>

                    <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                        <li class="d-flex align-items-start gap-3">
                            <span class="badge bg-success bg-opacity-10 text-success p-2 rounded-circle"><i class="fas fa-route"></i></span>
                            <div>
                                <strong class="d-block small">Personalized Itinerary</strong>
                                <span class="text-muted small">Flexible pacing, private AC transport, and curated stops.</span>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <span class="badge bg-success bg-opacity-10 text-success p-2 rounded-circle"><i class="fas fa-user-tie"></i></span>
                            <div>
                                <strong class="d-block small">Expert Guidance</strong>
                                <span class="text-muted small">Licensed English, Bengali, and Japanese tour specialists.</span>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <span class="badge bg-success bg-opacity-10 text-success p-2 rounded-circle"><i class="fas fa-hotel"></i></span>
                            <div>
                                <strong class="d-block small">Verified Stays</strong>
                                <span class="text-muted small">From 5-star city hotels to authentic eco-resorts and ryokans.</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Form -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <h2 class="h4 fw-bold mb-1">Request a Tailor-Made Package</h2>
                    <p class="text-muted small mb-4">Fill in the form below and our experts will contact you with a customized proposal.</p>

                    <form action="{{ route('tailor-made.store') }}" method="POST" data-submit-guard="true">
                        @csrf
                        <div class="d-none" aria-hidden="true">
                            <label for="tm_website">Website</label>
                            <input type="text" id="tm_website" name="website" tabindex="-1" autocomplete="off">
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tm-name" class="form-label small fw-bold">Full Name *</label>
                                <input id="tm-name" type="text" name="name" value="{{ old('name', Auth::user()?->name) }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="tm-email" class="form-label small fw-bold">Email Address *</label>
                                <input id="tm-email" type="email" name="email" value="{{ old('email', Auth::user()?->email) }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="tm-mobile" class="form-label small fw-bold">Mobile Number *</label>
                                <input id="tm-mobile" type="text" name="mobile" value="{{ old('mobile') }}" placeholder="+880 1XXX-XXXXXX" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="tm-date" class="form-label small fw-bold">Travel Date *</label>
                                <input id="tm-date" type="date" name="date" value="{{ old('date') }}" min="{{ date('Y-m-d') }}" class="form-control" required>
                            </div>

                            <div class="col-4 col-md-3">
                                <label for="tm-adults" class="form-label small fw-bold">Adults *</label>
                                <input id="tm-adults" type="number" name="adults" min="1" max="50" value="{{ old('adults', 2) }}" class="form-control" required>
                            </div>
                            <div class="col-4 col-md-3">
                                <label for="tm-children" class="form-label small fw-bold">Children</label>
                                <input id="tm-children" type="number" name="children" min="0" max="50" value="{{ old('children', 0) }}" class="form-control">
                            </div>
                            <div class="col-4 col-md-3">
                                <label for="tm-infants" class="form-label small fw-bold">Infants</label>
                                <input id="tm-infants" type="number" name="infants" min="0" max="20" value="{{ old('infants', 0) }}" class="form-control">
                            </div>
                            <div class="col-12 col-md-3">
                                <label for="tm-nights" class="form-label small fw-bold">Number of Nights *</label>
                                <input id="tm-nights" type="number" name="nights" min="1" max="60" value="{{ old('nights', 5) }}" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label for="tm-hotel" class="form-label small fw-bold">Hotel Category *</label>
                                <select id="tm-hotel" name="hotel_category" class="form-select" required>
                                    <option value="">Select Category</option>
                                    @foreach(['5 Star Hotel', '4 Star Hotel', '3 Star Hotel', 'Budget Hotel / Guesthouse', 'Eco Resort'] as $cat)
                                        <option value="{{ $cat }}" {{ old('hotel_category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6 col-md-3">
                                <label for="tm-double" class="form-label small fw-bold">Double Rooms</label>
                                <input id="tm-double" type="number" name="double_rooms" min="0" max="30" value="{{ old('double_rooms', 1) }}" class="form-control">
                            </div>
                            <div class="col-6 col-md-3">
                                <label for="tm-single" class="form-label small fw-bold">Single Rooms</label>
                                <input id="tm-single" type="number" name="single_rooms" min="0" max="30" value="{{ old('single_rooms', 0) }}" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label for="tm-meal" class="form-label small fw-bold">Meal Plan *</label>
                                <select id="tm-meal" name="meal_plan" class="form-select" required>
                                    <option value="">Select Plan</option>
                                    @foreach([
                                        'AP (American Plan) - 3 Meals (B+L+D)',
                                        'MAP (Modified American Plan) - 2 Meals (B + L/D)',
                                        'CP (Continental Plan) - Breakfast Only',
                                        'EP (European Plan) - Room Only',
                                    ] as $plan)
                                        <option value="{{ $plan }}" {{ old('meal_plan') === $plan ? 'selected' : '' }}>{{ $plan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="tm-places" class="form-label small fw-bold">Places You Want to Visit *</label>
                                <input id="tm-places" type="text" name="places" value="{{ old('places') }}" placeholder="E.g. Sundarbans, Sylhet, Cox's Bazar, Kyoto..." class="form-control" required>
                            </div>

                            <div class="col-12">
                                <label for="tm-message" class="form-label small fw-bold">Additional Requirements</label>
                                <textarea id="tm-message" name="message" rows="4" placeholder="Anything else we should know (dietary needs, guide language, special occasions)?" class="form-control">{{ old('message') }}</textarea>
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="theme-btn px-5 py-3">
                                    <span>Submit My Request</span> <i class="fas fa-paper-plane ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
