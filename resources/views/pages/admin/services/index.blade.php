@extends('layouts.admin')

@section('title', 'Manage Services')
@section('header_title', 'Services Management')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white mb-4">
    <div class="row g-3 align-items-center">
        <div class="col-12 col-lg-8">
            <form action="{{ route('admin.services.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-12 col-sm-5">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Search services..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-outline-secondary" aria-label="Search"><i class="fas fa-search"></i></button>
                    </div>
                </div>
                <div class="col-8 col-sm-4">
                    <select name="is_active" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                @if(request()->anyFilled(['search', 'is_active']))
                    <div class="col-4 col-sm-3">
                        <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-outline-danger w-100 btn-touch">Reset</a>
                    </div>
                @endif
            </form>
        </div>
        <div class="col-12 col-lg-4 text-lg-end">
            <button type="button" class="btn btn-success rounded-pill px-4 w-100 w-lg-auto btn-touch" data-bs-toggle="modal" data-bs-target="#addServiceModal">
                <i class="fas fa-plus me-1"></i> Add Service
            </button>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden d-none d-md-block">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase text-muted">
                <tr>
                    <th>Icon</th>
                    <th>Title &amp; Tagline</th>
                    <th>Slug</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($services as $svc)
                    <tr>
                        <td><span class="badge bg-success bg-opacity-10 text-success p-2 rounded-circle"><i class="{{ $svc->icon }}"></i></span></td>
                        <td>
                            <div class="fw-bold text-dark">{{ $svc->title }}</div>
                            <span class="text-muted">{{ Str::limit($svc->tagline, 60) }}</span>
                        </td>
                        <td><span class="text-muted font-monospace">{{ $svc->slug }}</span></td>
                        <td><span class="badge bg-light text-dark border">{{ $svc->sort_order }}</span></td>
                        <td>
                            @if($svc->is_active)
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Active</span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <button type="button"
                                class="btn btn-sm btn-outline-primary rounded-pill me-1 edit-service-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#editServiceModal"
                                data-action="{{ route('admin.services.update', $svc->id) }}"
                                data-title="{{ $svc->title }}"
                                data-icon="{{ $svc->icon }}"
                                data-cover="{{ $svc->cover_image }}"
                                data-tagline="{{ $svc->tagline }}"
                                data-description="{{ $svc->description }}"
                                data-highlights="{{ is_array($svc->highlights) ? implode("\n", $svc->highlights) : '' }}"
                                data-sort="{{ $svc->sort_order }}"
                                data-active="{{ $svc->is_active ? '1' : '0' }}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.services.destroy', $svc->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this service?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">No services found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top d-flex justify-content-center">{{ $services->links('pagination::bootstrap-5') }}</div>
</div>

<!-- Mobile Service Cards (< 768px) -->
<div class="d-md-none d-flex flex-column gap-3">
    @forelse($services as $svc)
        <div class="admin-mobile-card">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success bg-opacity-10 text-success p-2 rounded-circle"><i class="{{ $svc->icon }}"></i></span>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">{{ $svc->title }}</h6>
                        <span class="small text-muted">{{ $svc->tagline }}</span>
                    </div>
                </div>
                @if($svc->is_active)
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Active</span>
                @else
                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">Inactive</span>
                @endif
            </div>
            <div class="d-flex gap-2 mt-2">
                <button type="button"
                    class="btn btn-sm btn-outline-primary rounded-pill flex-grow-1 btn-touch edit-service-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#editServiceModal"
                    data-action="{{ route('admin.services.update', $svc->id) }}"
                    data-title="{{ $svc->title }}"
                    data-icon="{{ $svc->icon }}"
                    data-cover="{{ $svc->cover_image }}"
                    data-tagline="{{ $svc->tagline }}"
                    data-description="{{ $svc->description }}"
                    data-highlights="{{ is_array($svc->highlights) ? implode("\n", $svc->highlights) : '' }}"
                    data-sort="{{ $svc->sort_order }}"
                    data-active="{{ $svc->is_active ? '1' : '0' }}">
                    <i class="fas fa-edit me-1"></i> Edit
                </button>
                <form action="{{ route('admin.services.destroy', $svc->id) }}" method="POST" onsubmit="return confirm('Delete this service?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 btn-touch"><i class="fas fa-trash-alt"></i></button>
                </form>
            </div>
        </div>
    @empty
        <div class="admin-mobile-card text-center text-muted py-5">No services found.</div>
    @endforelse
    @if($services->hasPages())
        <div class="pt-2 d-flex justify-content-center">{{ $services->links('pagination::bootstrap-5') }}</div>
    @endif
</div>

<!-- Add Service Modal -->
<div class="modal fade" id="addServiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_modal_target" value="addServiceModal">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold">Add New Service</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-muted">Service Title *</label>
                            <input type="text" name="title" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">FontAwesome Icon</label>
                            <input type="text" name="icon" class="form-control rounded-3" value="fas fa-concierge-bell">
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-bold text-muted">Cover Image Path (Optional)</label>
                            <input type="text" name="cover_image" class="form-control rounded-3" placeholder="assets/images/services/...">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-muted">Or Upload Cover Image</label>
                            <input type="file" name="cover_image_file" class="form-control rounded-3" accept="image/jpeg,image/png,image/webp">
                        </div>
                        <div class="col-md-9">
                            <label class="form-label small fw-bold text-muted">Tagline</label>
                            <input type="text" name="tagline" class="form-control rounded-3">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control rounded-3" value="0" min="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Description</label>
                            <textarea name="description" class="form-control rounded-3" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Highlights / What's Included (One per line)</label>
                            <textarea name="highlights_text" class="form-control rounded-3" rows="4"></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="addSvcActive" value="1" checked>
                                <label class="form-check-label small fw-bold" for="addSvcActive">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">Create Service</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Service Modal -->
<div class="modal fade" id="editServiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form id="editServiceForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold">Edit Service</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-muted">Service Title *</label>
                            <input type="text" name="title" id="editSvcTitle" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">FontAwesome Icon</label>
                            <input type="text" name="icon" id="editSvcIcon" class="form-control rounded-3">
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-bold text-muted">Cover Image Path</label>
                            <input type="text" name="cover_image" id="editSvcCover" class="form-control rounded-3" placeholder="assets/images/services/...">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-muted">Upload New Cover</label>
                            <input type="file" name="cover_image_file" class="form-control rounded-3" accept="image/jpeg,image/png,image/webp">
                        </div>
                        <div class="col-md-9">
                            <label class="form-label small fw-bold text-muted">Tagline</label>
                            <input type="text" name="tagline" id="editSvcTagline" class="form-control rounded-3">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Sort Order</label>
                            <input type="number" name="sort_order" id="editSvcSort" class="form-control rounded-3" min="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Description</label>
                            <textarea name="description" id="editSvcDesc" class="form-control rounded-3" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Highlights / What's Included (One per line)</label>
                            <textarea name="highlights_text" id="editSvcHighlights" class="form-control rounded-3" rows="4"></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="editSvcActive" value="1">
                                <label class="form-check-label small fw-bold" for="editSvcActive">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.edit-service-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('editServiceForm').action = this.dataset.action;
            document.getElementById('editSvcTitle').value = this.dataset.title || '';
            document.getElementById('editSvcIcon').value = this.dataset.icon || '';
            document.getElementById('editSvcCover').value = this.dataset.cover || '';
            document.getElementById('editSvcTagline').value = this.dataset.tagline || '';
            document.getElementById('editSvcDesc').value = this.dataset.description || '';
            document.getElementById('editSvcHighlights').value = this.dataset.highlights || '';
            document.getElementById('editSvcSort').value = this.dataset.sort || 0;
            document.getElementById('editSvcActive').checked = this.dataset.active === '1';
        });
    });
});
</script>
@endsection
