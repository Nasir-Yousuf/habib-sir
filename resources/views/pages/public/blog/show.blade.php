@extends('layouts.public')

@section('title', $blog->title . ' | Bongo Tanbo Travels')
@section('meta_description', Str::limit(strip_tags($blog->excerpt), 160))
@section('meta_image', asset($blog->featured_image ?? 'assets/images/blog-1.webp'))
@section('og_type', 'article')
@section('canonical_url', route('blog.show', $blog->slug))

@section('structured_data')
@php
    $blogSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $blog->title,
        'description' => Str::limit(strip_tags((string) $blog->excerpt), 160),
        'image' => asset($blog->featured_image ?? 'assets/images/blog-1.webp'),
        'datePublished' => optional($blog->published_at ?? $blog->created_at)->toIso8601String(),
        'dateModified' => optional($blog->updated_at)->toIso8601String(),
        'author' => ['@type' => 'Organization', 'name' => $siteSettings['company_name'] ?? 'Bongo Tanbo Travels'],
        'publisher' => ['@type' => 'Organization', 'name' => $siteSettings['company_name'] ?? 'Bongo Tanbo Travels'],
    ];
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blog.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $blog->title, 'item' => url()->current()],
        ],
    ];
@endphp
<script type="application/ld+json">@json($blogSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
<script type="application/ld+json">@json($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
@endsection

@section('content')
<div class="page-banner bg-dark text-white py-5 position-relative" style="background: linear-gradient(rgba(14,27,39,0.85), rgba(14,27,39,0.85)), url('{{ asset($blog->featured_image ?? 'assets/images/blog-bg.webp') }}') center/cover;">
    <div class="container py-4">
        <span class="badge bg-success px-3 py-1 rounded-pill mb-2">{{ $blog->category }}</span>
        <h1 class="display-6 fw-bold text-white mb-2" style="max-width: 850px;">{{ $blog->title }}</h1>
        <div class="text-white-50 fs-7 mt-2">
            <span><i class="far fa-calendar-alt text-success me-1"></i> {{ $blog->published_at ? $blog->published_at->format('F d, Y') : 'Recent' }}</span>
            <span class="ms-3"><i class="far fa-user text-success me-1"></i> {{ $blog->user?->name ?? ($siteSettings['company_name'] ?? 'Bongo Tanbo Editorial') }}</span>
        </div>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb text-white-50">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('blog.index') }}" class="text-white-50 text-decoration-none">Blog</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ Str::limit($blog->title, 30) }}</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <article class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <img src="{{ asset($blog->featured_image ?? 'assets/images/blog-1.webp') }}" alt="{{ $blog->title }}" class="img-fluid rounded-4 mb-4 w-100" style="max-height: 420px; object-fit: cover;">
                    <div class="text-dark leading-relaxed fs-6">
                        {!! nl2br(e($blog->content)) !!}
                    </div>
                </article>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <h2 class="h5 fw-bold mb-3">Recent Stories</h2>
                    <div class="d-flex flex-column gap-3">
                        @foreach($recentBlogs as $rb)
                            <div class="d-flex gap-3 align-items-center">
                                <img src="{{ asset($rb->featured_image ?? 'assets/images/blog-1.webp') }}" alt="{{ $rb->title }}" loading="lazy" decoding="async" class="rounded-3 object-fit-cover" width="70" height="70">
                                <div>
                                    <h3 class="fs-7 fw-bold mb-1">
                                        <a href="{{ route('blog.show', $rb->slug) }}" class="text-dark text-decoration-none">
                                            {{ Str::limit($rb->title, 45) }}
                                        </a>
                                    </h3>
                                    <span class="fs-8 text-muted">{{ $rb->published_at ? $rb->published_at->format('M d, Y') : '' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 text-white" style="background-color: var(--theme-dark-green, #006a4e);">
                    <h2 class="h5 fw-bold text-white mb-2">Plan Your Custom Journey</h2>
                    <p class="text-white-50 fs-7 mb-3">Looking for a tailored tour based on this guide? Inquire now with our advisors.</p>
                    <a href="{{ route('contact.index') }}" class="btn btn-light text-success fw-bold rounded-pill w-100">
                        Inquire Today
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
