@extends('layouts.admin')

@section('title', 'Edit Blog Article')
@section('header_title', 'Edit Article: ' . $blog->title)

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-3 p-md-5 bg-white">
    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-md-5">
                <label class="form-label fs-7 fw-bold text-muted">Article Title *</label>
                <input type="text" name="title" class="form-control rounded-3" required value="{{ old('title', $blog->title) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label fs-7 fw-bold text-muted">URL Slug</label>
                <input type="text" name="slug" class="form-control rounded-3 font-monospace" value="{{ old('slug', $blog->slug) }}">
            </div>

            <div class="col-md-3">
                <label class="form-label fs-7 fw-bold text-muted">Category *</label>
                <input type="text" name="category" class="form-control rounded-3" required value="{{ old('category', $blog->category) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label fs-7 fw-bold text-muted">Upload New Cover Image</label>
                <input type="file" name="featured_image_file" class="form-control rounded-3" accept="image/*">
            </div>

            <div class="col-md-6">
                <label class="form-label fs-7 fw-bold text-muted">Cover Image Path</label>
                <input type="text" name="featured_image" class="form-control rounded-3" value="{{ old('featured_image', $blog->featured_image) }}">
            </div>

            <div class="col-12">
                <label class="form-label fs-7 fw-bold text-muted">Short Excerpt</label>
                <textarea name="excerpt" class="form-control rounded-3" rows="2">{{ old('excerpt', $blog->excerpt) }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label fs-7 fw-bold text-muted">Article Content *</label>
                <textarea name="content" class="form-control rounded-3" rows="8" required>{{ old('content', $blog->content) }}</textarea>
            </div>

            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_published" id="isPublished" value="1" {{ old('is_published', $blog->is_published) ? 'checked' : '' }}>
                    <label class="form-check-label fw-bold fs-7 text-dark" for="isPublished">Published Publicly</label>
                </div>
            </div>

            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
                <button type="submit" class="btn btn-success rounded-pill px-5">Update Article</button>
            </div>
        </div>
    </form>
</div>
@endsection
