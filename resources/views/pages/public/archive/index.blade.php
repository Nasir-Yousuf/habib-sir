@extends('layouts.public')

@section('title', 'Tour Archive | Past & Special Campaigns | Bongo Tanbo Travels')
@section('meta_description', 'Browse Bongo Tanbo Travels archived tour campaigns, cultural delegations, and past group expeditions.')
@section('canonical_url', route('archive.index'))

@section('content')
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(rgba(14,27,39,0.85), rgba(14,27,39,0.85)), url('{{ asset($siteSettings['archive_banner'] ?? 'assets/images/archive/japan-to-bd-2026.webp') }}') center/cover;">
    <div class="container py-4 text-center">
        <span class="badge bg-success px-3 py-2 rounded-pill mb-2">Expeditions &amp; Campaigns</span>
        <h1 class="display-5 fw-bold text-white mb-2">Tour Archive</h1>
        <p class="lead text-white-50 mb-0">Memorable Past Delegations, Cultural Exchanges &amp; Seasonal Campaigns</p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center text-white-50">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Archive</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-4">
            @forelse($archives as $slug => $item)
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white">
                        <div class="row g-0 h-100">
                            <div class="col-sm-5 position-relative" style="min-height: 260px;">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" loading="lazy" decoding="async" class="w-100 h-100 object-fit-cover">
                                <span class="position-absolute top-0 start-0 m-3 badge bg-success rounded-pill px-3 py-1">
                                    {{ $item['badge'] }}
                                </span>
                            </div>
                            <div class="col-sm-7 p-4 d-flex flex-column justify-content-between">
                                <div>
                                    <span class="text-muted small d-block mb-1"><i class="far fa-calendar-alt text-success me-1"></i> {{ $item['dates'] }}</span>
                                    <h2 class="h5 fw-bold mb-2">
                                        <a href="{{ route('archive.show', $slug) }}" class="text-dark text-decoration-none">{{ $item['title'] }}</a>
                                    </h2>
                                    <p class="text-success small fw-semibold mb-2">{{ $item['subtitle'] }}</p>
                                    <p class="text-muted small mb-3">{{ $item['excerpt'] }}</p>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <span class="small text-muted"><i class="far fa-clock me-1"></i> {{ $item['duration'] }}</span>
                                    <a href="{{ route('archive.show', $slug) }}" class="theme-btn py-2 px-3">
                                        <span>Explore Tour</span> <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                        <i class="fas fa-archive text-muted display-5 mb-3"></i>
                        <h3 class="h5 fw-bold mb-1">No Archived Expeditions Yet</h3>
                        <p class="text-muted mb-3">Past cultural delegations and seasonal tour highlights will appear here once published.</p>
                        <div>
                            <a href="{{ route('tours.index') }}" class="theme-btn">Browse Upcoming Tours</a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('gallery.index') }}" class="btn btn-outline-success rounded-pill px-4 py-2 fw-bold">
                <i class="far fa-images me-2"></i> Visit Photo Gallery
            </a>
        </div>
    </div>
</section>
@endsection
