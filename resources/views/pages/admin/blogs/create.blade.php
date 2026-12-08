@extends('layouts.admin')

@section('title', 'Write Blog Article')
@section('header_title', 'Write New Travel Article')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-3 p-md-5 bg-white">
    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-4">
            <div class="col-md-8">
                <label class="form-label fs-7 fw-bold text-muted">Article Title *</label>
                <input type="text" name="title" class="form-control rounded-3" required value="{{ old('title') }}" placeholder="e.g. Exploring the Hidden Waterfalls of Bandarban">
            </div>

            <div class="col-md-4">
                <label class="form-label fs-7 fw-bold text-muted">Category *</label>
                <input type="text" name="category" class="form-control rounded-3" required value="{{ old('category', 'Travel Guide') }}" placeholder="e.g. Eco Tourism">
            </div>

            <div class="col-md-6">
                <label class="form-label fs-7 fw-bold text-muted">Upload Cover Image</label>
                <input type="file" name="featured_image_file" class="form-control rounded-3" accept="image/*">
            </div>

            <div class="col-md-6">
                <label class="form-label fs-7 fw-bold text-muted">Or Asset Path</label>
                <input type="text" name="featured_image" class="form-control rounded-3" value="{{ old('featured_image', 'assets/images/blog-1.webp') }}">
            </div>

            <div class="col-12">
                <label class="form-label fs-7 fw-bold text-muted">Short Excerpt</label>
                <textarea name="excerpt" class="form-control rounded-3" rows="2" placeholder="Concise summary for cards and SEO meta description...">{{ old('excerpt') }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label fs-7 fw-bold text-muted">Article Content *</label>
                <textarea name="content" class="form-control rounded-3" rows="8" required placeholder="Full article story...">{{ old('content') }}</textarea>
            </div>

            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_published" id="isPublished" value="1" {{ old('is_published', true) ? 'checked' : '' }}>
                    <label class="form-check-label fw-bold fs-7 text-dark" for="isPublished">Publish Immediately</label>
                </div>
            </div>

            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
                <button type="submit" class="btn btn-success rounded-pill px-5">Publish Article</button>
            </div>
        </div>
    </form>
</div>
@endsection
