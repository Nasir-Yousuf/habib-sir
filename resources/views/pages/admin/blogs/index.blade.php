@extends('layouts.admin')

@section('title', 'Manage Travel Blog')
@section('header_title', 'Travel Blog Articles')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white mb-4">
    <div class="row g-3 align-items-center">
        <div class="col-12 col-lg-8">
            <form action="{{ route('admin.blogs.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-12 col-sm-5">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Search blog articles..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-outline-secondary" aria-label="Search"><i class="fas fa-search"></i></button>
                    </div>
                </div>
                <div class="col-8 col-sm-4">
                    <select name="is_published" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="1" {{ request('is_published') === '1' ? 'selected' : '' }}>Published</option>
                        <option value="0" {{ request('is_published') === '0' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>
                @if(request()->anyFilled(['search', 'is_published']))
                    <div class="col-4 col-sm-3">
                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-sm btn-outline-danger w-100 btn-touch">Reset</a>
                    </div>
                @endif
            </form>
        </div>

        <div class="col-12 col-lg-4 text-lg-end">
            <a href="{{ route('admin.blogs.create') }}" class="btn btn-success rounded-pill px-4 w-100 w-lg-auto btn-touch">
                <i class="fas fa-plus me-1"></i> Write New Article
            </a>
        </div>
    </div>
</div>

<!-- Desktop Table -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden d-none d-md-block">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase text-muted">
                <tr>
                    <th>Cover</th>
                    <th>Title &amp; Excerpt</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Published</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($blogs as $blog)
                    <tr>
                        <td style="width: 75px;">
                            <img src="{{ asset($blog->featured_image ?? 'assets/images/blog-1.webp') }}" alt="{{ $blog->title }}" class="rounded-3 object-fit-cover" width="65" height="45" loading="lazy">
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $blog->title }}</div>
                            <span class="text-muted">{{ Str::limit($blog->excerpt, 65) }}</span>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $blog->category }}</span></td>
                        <td>
                            @if($blog->is_published)
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Published</span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">Draft</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $blog->published_at ? $blog->published_at->format('M d, Y') : '—' }}</td>
                        <td class="text-end text-nowrap">
                            @if($blog->is_published)
                                <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill me-1" title="View Article">
                                    <i class="fas fa-eye"></i>
                                </a>
                            @endif
                            <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-sm btn-outline-primary rounded-pill me-1" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this blog article?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">No blog articles found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top d-flex justify-content-center">
        {{ $blogs->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Mobile Cards -->
<div class="d-md-none d-flex flex-column gap-3">
    @forelse($blogs as $blog)
        <div class="admin-mobile-card">
            <div class="d-flex gap-3 mb-3">
                <img src="{{ asset($blog->featured_image ?? 'assets/images/blog-1.webp') }}" alt="{{ $blog->title }}" class="rounded-3 object-fit-cover flex-shrink-0" width="76" height="76" loading="lazy">
                <div class="min-w-0 flex-grow-1">
                    <span class="badge bg-light text-dark border mb-1">{{ $blog->category }}</span>
                    @if($blog->is_published)
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Published</span>
                    @else
                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">Draft</span>
                    @endif
                    <h6 class="fw-bold text-dark mb-1">{{ $blog->title }}</h6>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-sm btn-outline-primary rounded-pill flex-grow-1 btn-touch">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('Delete this article?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 btn-touch">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="admin-mobile-card text-center text-muted py-5">No blog articles found.</div>
    @endforelse

    @if($blogs->hasPages())
        <div class="pt-2 d-flex justify-content-center">
            {{ $blogs->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
