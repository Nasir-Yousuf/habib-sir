@extends('layouts.public')

@section('title', $folder['title'] . ' | Photo Gallery | ' . ($siteSettings['company_name'] ?? 'Bongo Tanbo Travels'))
@section('meta_description', $folder['subtitle'] ?: ($folder['title'] . ' photo collection by ' . ($siteSettings['company_name'] ?? 'Bongo Tanbo Travels')))

@section('content')
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(rgba(14,27,39,0.85), rgba(14,27,39,0.85)), url('{{ asset($folder['banner']) }}') center/cover;">
    <div class="container py-4 text-center">
        <span class="badge bg-success px-3 py-1 rounded-pill mb-2">Folder Collection</span>
        <h1 class="display-5 fw-bold text-white mb-2">{{ $folder['title'] }}</h1>
        <p class="lead text-white-50 mb-0" style="max-width: 720px; margin: 0 auto;">{{ $folder['subtitle'] }}</p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center text-white-50">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('gallery.index') }}" class="text-white-50 text-decoration-none">Gallery</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ $folder['title'] }}</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding bg-light">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <a href="{{ route('gallery.index') }}" class="btn btn-outline-success rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i> Back to Gallery
            </a>
            <div class="d-flex flex-wrap gap-2">
                @foreach($allFolders as $folderId => $item)
                    <a href="{{ route('gallery.folder', $folderId) }}"
                       class="btn btn-sm rounded-pill px-3 {{ (string) $folderId === (string) $id ? 'btn-success' : 'btn-outline-secondary' }}">
                        <i class="far fa-folder-open me-1"></i> {{ $item['title'] }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="row g-4">
            @forelse($folder['photos'] as $photo)
                <div class="col-sm-6 col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white">
                        <a href="#" class="d-block overflow-hidden folder-lightbox-trigger"
                           data-bs-toggle="modal"
                           data-bs-target="#folderLightboxModal"
                           data-img="{{ asset($photo['image']) }}"
                           data-title="{{ $photo['title'] }}"
                           data-caption="{{ $photo['caption'] }}">
                            <img src="{{ asset($photo['image']) }}" alt="{{ $photo['title'] }}" loading="lazy" decoding="async" class="w-100" style="height: 240px; object-fit: cover;">
                        </a>
                        <div class="card-body p-3">
                            <h2 class="h6 fw-bold mb-1">{{ $photo['title'] }}</h2>
                            <p class="text-muted small mb-0">{{ $photo['caption'] }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-white rounded-4 shadow-sm">
                        <i class="far fa-folder-open text-muted display-4 mb-3"></i>
                        <h2 class="h4 fw-bold">No Photos in This Folder Yet</h2>
                        <p class="text-muted mb-0">Photos assigned to this folder from Admin Gallery will appear here automatically.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Folder Lightbox Modal -->
<div class="modal fade" id="folderLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 bg-dark text-white rounded-4 overflow-hidden">
            <div class="modal-header border-0 py-2 px-3">
                <div>
                    <p class="mb-0 fw-bold text-white" id="folderLightboxTitle"></p>
                    <small class="text-white-50" id="folderLightboxCaption"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 text-center bg-black">
                <img src="" id="folderLightboxImage" alt="Folder Photo Preview" class="img-fluid" style="max-height: 75vh;">
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script nonce="{{ $cspNonce ?? '' }}">
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.folder-lightbox-trigger').forEach(trigger => {
        trigger.addEventListener('click', function (e) {
            e.preventDefault();
            document.getElementById('folderLightboxImage').src = this.dataset.img;
            document.getElementById('folderLightboxTitle').textContent = this.dataset.title || '';
            document.getElementById('folderLightboxCaption').textContent = this.dataset.caption || '';
        });
    });
});
</script>
@endsection
