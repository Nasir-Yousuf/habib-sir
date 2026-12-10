@extends('layouts.admin')

@section('title', 'Manage Services')
@section('header_title', 'Services Management')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white mb-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h5 class="fw-bold mb-1">Travel Services Catalog</h5>
            <p class="text-muted small mb-0">Manage services displayed in the top navigation menu and on the public Services pages.</p>
        </div>
        <button type="button" class="btn btn-success rounded-pill px-4 w-100 w-sm-auto btn-touch" data-bs-toggle="modal" data-bs-target="#addServiceModal">
            <i class="fas fa-plus me-1"></i> Add Service
        </button>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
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

<!-- Add Service Modal -->
<div class="modal fade" id="addServiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="{{ route('admin.services.store') }}" method="POST">
                @csrf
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
            <form id="editServiceForm" method="POST">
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
