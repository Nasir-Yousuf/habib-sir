@extends('layouts.public')

@section('title', 'Travel Blog & Destination Guides | Bongo Tanbo Travels')
@section('meta_description', 'Read authentic travel insights, wildlife sanctuary guides, and traveler stories from Bongo Tanbo Travels.')
@section('canonical_url', route('blog.index'))

@section('content')
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(rgba(14,27,39,0.85), rgba(14,27,39,0.85)), url('{{ asset($siteSettings['blog_banner'] ?? 'assets/images/blog-bg.webp') }}') center/cover;">
    <div class="container py-4 text-center">
        <h1 class="display-5 fw-bold text-white mb-2">Travel Insights &amp; Guides</h1>
        <p class="lead text-white-50 mb-0">Stories, Experiences, and Local Recommendations</p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center text-white-50">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Blog</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding bg-light">
    <div class="container">
        <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 mb-4 bg-white">
            <div class="row g-3 align-items-center justify-content-between">
                <div class="col-lg-8">
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('blog.index', array_filter(['search' => request('search')])) }}"
                           class="btn btn-sm rounded-pill px-3 fw-semibold {{ !request('category') ? 'btn-success' : 'btn-outline-success' }}">
                            All Stories
                        </a>
                        @foreach(($blogCategories ?? collect()) as $catName)
                            <a href="{{ route('blog.index', array_filter(['category' => $catName, 'search' => request('search')])) }}"
                               class="btn btn-sm rounded-pill px-3 fw-semibold {{ request('category') === $catName ? 'btn-success' : 'btn-outline-success' }}">
                                {{ $catName }}
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-4">
                    <form action="{{ route('blog.index') }}" method="GET" class="d-flex gap-2">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <input type="text" name="search" class="form-control form-control-sm rounded-pill px-3" placeholder="Search articles..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="row g-4">
            @forelse($blogs as $post)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white">
                        <div class="overflow-hidden" style="height: 220px;">
                            <img src="{{ asset($post->featured_image ?? 'assets/images/blog-1.webp') }}" alt="{{ $post->title }}" loading="lazy" class="w-100 h-100 object-fit-cover" style="transition: transform 0.4s ease;">
                        </div>
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div>
                                <span class="badge blog-cat-badge mb-2">{{ $post->category }}</span>
                                <h2 class="fs-5 fw-bold mb-2">
                                    <a href="{{ route('blog.show', $post->slug) }}" class="text-dark text-decoration-none">
                                        {{ $post->title }}
                                    </a>
                                </h2>
                                <p class="text-muted fs-7 mb-3">{{ Str::limit($post->excerpt, 110) }}</p>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <span class="text-muted fs-8"><i class="far fa-calendar-alt text-success me-1"></i> {{ $post->published_at ? $post->published_at->format('M d, Y') : 'Recent' }}</span>
                                <a href="{{ route('blog.show', $post->slug) }}" class="theme-btn py-1 px-3 fs-7">
                                    <span>Read More</span><span class="visually-hidden">: {{ $post->title }}</span> <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No blog articles published yet.</p>
                </div>
            @endforelse
        </div>

        @if($blogs->hasPages())
            <div class="pagination-wrapper mt-5 pt-2">
                {{ $blogs->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</section>
@endsection
