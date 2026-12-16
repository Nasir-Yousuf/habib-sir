@extends('layouts.public')

@section('title', $archive['title'] . ' | Tour Archive | ' . ($siteSettings['company_name'] ?? 'Bongo Tanbo Travels'))
@section('meta_description', $archive['excerpt'] ?: ($archive['title'] . ' archived tour campaign by ' . ($siteSettings['company_name'] ?? 'Bongo Tanbo Travels')))

@section('content')
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(rgba(14,27,39,0.85), rgba(14,27,39,0.85)), url('{{ asset($archive['image']) }}') center/cover;">
    <div class="container py-4 text-center">
        <span class="badge bg-success px-3 py-2 rounded-pill mb-2">{{ $archive['badge'] }}</span>
        <h1 class="display-5 fw-bold text-white mb-2">{{ $archive['title'] }}</h1>
        <p class="lead text-white-50 mb-0">{{ $archive['subtitle'] }}</p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center text-white-50">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('archive.index') }}" class="text-white-50 text-decoration-none">Archive</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ $archive['title'] }}</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4">
                    <h2 class="h4 fw-bold mb-3">Campaign Overview</h2>
                    <p class="text-muted mb-4" style="line-height: 1.8;">{{ $archive['overview'] }}</p>

                    <h3 class="h5 fw-bold mb-3">Key Highlights</h3>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-4">
                        @foreach($archive['highlights'] as $hl)
                            <li class="d-flex align-items-start gap-2">
                                <i class="fas fa-check-circle text-success mt-1"></i>
                                <span>{{ $hl }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <h3 class="h5 fw-bold mb-3">Gallery &amp; Visuals</h3>
                    <div class="row g-3">
                        @foreach($archive['gallery'] as $img)
                            <div class="col-6 col-md-4">
                                <a href="#"
                                   class="d-block rounded-3 overflow-hidden shadow-sm archive-lightbox-trigger"
                                   data-bs-toggle="modal"
                                   data-bs-target="#archiveLightboxModal"
                                   data-img="{{ asset($img) }}"
                                   style="height: 160px;">
                                    <img src="{{ asset($img) }}" alt="{{ $archive['title'] }}" loading="lazy" decoding="async" class="w-100 h-100 object-fit-cover">
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <h3 class="h5 fw-bold mb-3">Tour Quick Facts</h3>
                    <ul class="list-group list-group-flush">
                        @foreach($archive['details'] as $detail)
                            <li class="list-group-item px-0 py-3">
                                <span class="d-block text-muted small">{{ $detail['label'] }}</span>
                                <strong class="text-dark small">{{ $detail['value'] }}</strong>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-4 d-grid gap-2">
                        <a href="{{ route('tailor-made') }}" class="theme-btn justify-content-center">
                            <span>Request Similar Tour</span> <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                        <a href="{{ route('archive.index') }}" class="btn btn-outline-secondary rounded-pill fw-semibold">
                            Back to Archive
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Archive Lightbox Modal -->
<div class="modal fade" id="archiveLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 bg-dark text-white rounded-4 overflow-hidden">
            <div class="modal-header border-0 py-2 px-3">
                <h6 class="mb-0 fw-bold text-white">{{ $archive['title'] }}</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 text-center bg-black">
                <img src="" id="archiveLightboxImage" alt="{{ $archive['title'] }}" class="img-fluid" style="max-height: 75vh;">
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script nonce="{{ $cspNonce ?? '' }}">
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.archive-lightbox-trigger').forEach(function (trigger) {
        trigger.addEventListener('click', function (e) {
            e.preventDefault();
            var targetImg = document.getElementById('archiveLightboxImage');
            if (targetImg) {
                targetImg.src = this.dataset.img || '';
            }
        });
    });
});
</script>
@endsection
