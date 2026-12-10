@extends('layouts.public')

@section('title', $division['name'] . ' Division Attractions & Districts | ' . ($siteSettings['company_name'] ?? 'Bongo Tanbo Travels'))
@section('meta_description', $division['description'] ?: ($division['name'] . ' Division tourist attractions and districts.'))

@section('content')
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(135deg, rgba(0, 56, 38, 0.90) 0%, rgba(14, 27, 39, 0.86) 60%, rgba(128, 158, 64, 0.78) 100%), url('{{ asset($division['image']) }}') center/cover no-repeat;">
    <div class="container py-4 text-center">
        <span class="badge bg-success px-3 py-2 rounded-pill mb-2">{{ $division['name'] }} Division</span>
        <h1 class="display-5 fw-bold text-white mb-2">{{ $division['name'] }}</h1>
        <p class="lead text-white-50 mb-0">{{ $division['tagline'] }}</p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center text-white-50">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('attractions.index') }}" class="text-white-50 text-decoration-none">Tourist Attractions</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ $division['name'] }}</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-5">
            <!-- Main Column -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4">
                    <h2 class="h4 fw-bold mb-3">Overview of {{ $division['name'] }} Division</h2>
                    <p class="text-muted mb-4" style="line-height: 1.8;">{{ $division['description'] }}</p>

                    <h3 class="h6 fw-bold text-uppercase text-success mb-3">Districts in {{ $division['name'] }} ({{ count($division['districts']) }})</h3>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        @foreach($division['districts'] as $dist)
                            <span class="badge rounded-pill bg-light text-dark border px-3 py-2 fw-semibold">{{ $dist }}</span>
                        @endforeach
                    </div>

                    <h3 class="h5 fw-bold mb-3">Key Attractions &amp; Landmarks</h3>
                    <div class="d-flex flex-column gap-3">
                        @foreach($division['highlights'] as $item)
                            <div class="p-4 rounded-4 bg-light border-start border-4 border-success">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                    <h4 class="h6 fw-bold mb-0">{{ $item['title'] }}</h4>
                                    <span class="badge bg-success bg-opacity-10 text-success">{{ $item['place'] }}</span>
                                </div>
                                <p class="text-muted small mb-0">{{ $item['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if($destinations->isNotEmpty())
                    <h3 class="h4 fw-bold mb-3">Featured Destinations in {{ $division['name'] }}</h3>
                    <div class="row g-4 mb-4">
                        @foreach($destinations as $dest)
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white">
                                    <div style="height: 180px;">
                                        <img src="{{ asset($dest->banner_image ?? 'assets/images/sundorbon.webp') }}" alt="{{ $dest->name }}" loading="lazy" decoding="async" class="w-100 h-100 object-fit-cover">
                                    </div>
                                    <div class="card-body p-4">
                                        <h4 class="h5 fw-bold mb-1">{{ $dest->name }}</h4>
                                        <p class="text-muted small mb-3">{{ Str::limit($dest->description, 100) }}</p>
                                        <a href="{{ route('destinations.show', $dest->slug) }}" class="text-success fw-bold small text-decoration-none">
                                            View Destination <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($tours->isNotEmpty())
                    <h3 class="h4 fw-bold mb-3">Tours Covering {{ $division['name'] }}</h3>
                    <div class="row g-4">
                        @foreach($tours as $tour)
                            <div class="col-md-6">
                                @include('components.tour-card', ['tour' => $tour])
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <h3 class="h5 fw-bold mb-3">All Bangladesh Divisions</h3>
                    <div class="list-group list-group-flush">
                        @foreach($allDivisions as $slug => $item)
                            <a href="{{ route('attractions.show', $slug) }}"
                               class="list-group-item list-group-item-action border-0 rounded-3 px-3 py-2 mb-1 d-flex justify-content-between align-items-center {{ $slug === $divisionKey ? 'fw-bold text-white' : '' }}"
                               style="{{ $slug === $divisionKey ? 'background: var(--theme-color);' : '' }}">
                                <span><i class="{{ $item['icon'] }} fa-fw me-2"></i>{{ $item['name'] }}</span>
                                <span class="badge {{ $slug === $divisionKey ? 'bg-white text-dark' : 'bg-light text-muted' }}">{{ count($item['districts']) }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 text-white" style="background: linear-gradient(135deg, #004d38, #0e1b27);">
                    <h4 class="h5 fw-bold text-white mb-2">Want to Visit {{ $division['name'] }}?</h4>
                    <p class="small text-white-50 mb-3">Let our local specialists design a personalized trip across {{ $division['name'] }} and nearby districts.</p>
                    <a href="{{ route('tailor-made') }}" class="theme-btn w-100 justify-content-center">
                        <span>Request Custom Itinerary</span> <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
