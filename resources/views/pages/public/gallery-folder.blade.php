@extends('layouts.public')

@section('title', $folder['title'] . ' | Photo Gallery | Bongo Tanbo Travels')
@section('meta_description', $folder['subtitle'])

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
            @foreach($folder['photos'] as $photo)
                <div class="col-sm-6 col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white">
                        <img src="{{ asset($photo['image']) }}" alt="{{ $photo['title'] }}" class="w-100" style="height: 240px; object-fit: cover;">
                        <div class="card-body p-3">
                            <h5 class="h6 fw-bold mb-1">{{ $photo['title'] }}</h5>
                            <p class="text-muted small mb-0">{{ $photo['caption'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
