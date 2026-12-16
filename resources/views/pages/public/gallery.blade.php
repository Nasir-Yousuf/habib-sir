@extends('layouts.public')

@section('title', 'Photo Gallery & Travel Archive | Bongo Tanbo Travels')
@section('meta_description', 'Explore moments, cultural festivals, wilderness landscapes, and traveler memories captured across Bangladesh and Japan.')
@section('canonical_url', route('gallery.index'))

@section('content')
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(rgba(14,27,39,0.85), rgba(14,27,39,0.85)), url('{{ asset($siteSettings['gallery_banner'] ?? 'assets/images/cat-photography.webp') }}') center/cover;">
    <div class="container py-4 text-center">
        <h1 class="display-5 fw-bold text-white mb-2">Travel Photo Archive</h1>
        <p class="lead text-white-50 mb-0">Moments of Discovery, Heritage, and Wilderness</p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center text-white-50">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Gallery</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding bg-light">
    <div class="container">
        <!-- Folder Collections -->
        @if(!empty($folders))
            <div class="d-flex flex-wrap justify-content-center gap-3 mb-4">
                @foreach($folders as $folderId => $folder)
                    <a href="{{ route('gallery.folder', $folderId) }}" class="btn btn-outline-dark rounded-pill px-4 py-2 fw-semibold">
                        <i class="far fa-folder-open text-success me-2"></i> {{ $folder['title'] }}
                    </a>
                @endforeach
            </div>
        @endif

        <!-- Dynamic Filter Pills -->
        @if(($tags ?? collect())->isNotEmpty() || ($destinations ?? collect())->isNotEmpty())
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-5" id="galleryFilters">
                <button type="button" class="btn btn-sm btn-success rounded-pill px-3 gallery-filter-btn active" data-filter="all">
                    All Photos
                </button>
                @foreach(($tags ?? collect()) as $tag)
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 gallery-filter-btn" data-filter="tag:{{ Str::slug($tag) }}">
                        {{ $tag }}
                    </button>
                @endforeach
                @foreach(($destinations ?? collect()) as $dest)
                    @if($galleries->contains('destination_id', $dest->id))
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 gallery-filter-btn" data-filter="dest:{{ $dest->id }}">
                            <i class="fas fa-map-marker-alt me-1"></i>{{ $dest->name }}
                        </button>
                    @endif
                @endforeach
            </div>
        @endif

        <!-- Dynamic Database Gallery Grid -->
        <div class="row g-4" id="galleryGrid">
            @forelse($galleries as $photo)
                @php
                    $tagSlug = $photo->tag ? Str::slug($photo->tag) : 'general';
                    $destFilterVal = $photo->destination_id ? 'dest:' . $photo->destination_id : '';
                @endphp
                <div class="col-sm-6 col-md-4 col-lg-3 gallery-card-col" data-tag="tag:{{ $tagSlug }}" data-dest="{{ $destFilterVal }}">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white">
                        <a href="#" class="d-block overflow-hidden gallery-lightbox-trigger"
                           data-bs-toggle="modal"
                           data-bs-target="#galleryLightboxModal"
                           data-img="{{ asset($photo->image_path) }}"
                           data-title="{{ $photo->title }}"
                           data-meta="{{ $photo->tag ?? 'Travel' }}{{ $photo->destination ? ' · ' . $photo->destination->name : '' }}">
                            <img src="{{ asset($photo->image_path) }}"
                                 alt="{{ $photo->title }}"
                                 loading="lazy"
                                 decoding="async"
                                 width="320"
                                 height="240"
                                 class="w-100 object-fit-cover"
                                 style="height: 240px; transition: transform 0.4s ease;">
                        </a>
                        <div class="p-3 bg-white">
                            <div class="d-flex justify-content-between align-items-center mb-1 gap-1">
                                <span class="badge blog-cat-badge fs-8">{{ $photo->tag ?? 'Archive' }}</span>
                                @if($photo->destination)
                                    <a href="{{ route('destinations.show', $photo->destination->slug) }}" class="text-muted fs-8 text-decoration-none text-truncate">
                                        <i class="fas fa-map-marker-alt text-danger me-1"></i>{{ $photo->destination->name }}
                                    </a>
                                @endif
                            </div>
                            <h2 class="fs-7 fw-bold text-dark mb-0">{{ $photo->title }}</h2>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-white rounded-4 shadow-sm">
                        <i class="fas fa-images text-muted display-4 mb-3"></i>
                        <h2 class="h4 fw-bold">No Gallery Photos Yet</h2>
                        <p class="text-muted mb-0">Photos uploaded from the Admin Dashboard will appear here automatically.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div class="modal fade" id="galleryLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 bg-dark text-white rounded-4 overflow-hidden">
            <div class="modal-header border-0 py-2 px-3">
                <div>
                    <p class="mb-0 fw-bold text-white" id="lightboxTitle"></p>
                    <small class="text-white-50" id="lightboxMeta"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 text-center bg-black">
                <img src="" id="lightboxImage" alt="Gallery Preview" class="img-fluid" style="max-height: 75vh;">
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script nonce="{{ $cspNonce ?? '' }}">
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.gallery-filter-btn');
    const items = document.querySelectorAll('.gallery-card-col');

    buttons.forEach(btn => {
        btn.addEventListener('click', function () {
            buttons.forEach(b => {
                const isDest = (b.dataset.filter || '').startsWith('dest:');
                b.classList.remove('active', 'btn-success', 'btn-secondary');
                b.classList.add(isDest ? 'btn-outline-secondary' : 'btn-outline-success');
            });
            const isSelfDest = (this.dataset.filter || '').startsWith('dest:');
            this.classList.add('active', isSelfDest ? 'btn-secondary' : 'btn-success');
            this.classList.remove('btn-outline-success', 'btn-outline-secondary');

            const filter = this.dataset.filter;
            items.forEach(item => {
                if (filter === 'all' || item.dataset.tag === filter || item.dataset.dest === filter) {
                    item.classList.remove('d-none');
                } else {
                    item.classList.add('d-none');
                }
            });
        });
    });

    document.querySelectorAll('.gallery-lightbox-trigger').forEach(trigger => {
        trigger.addEventListener('click', function (e) {
            e.preventDefault();
            document.getElementById('lightboxImage').src = this.dataset.img;
            document.getElementById('lightboxTitle').textContent = this.dataset.title || '';
            document.getElementById('lightboxMeta').textContent = this.dataset.meta || '';
        });
    });
});
</script>
@endsection
