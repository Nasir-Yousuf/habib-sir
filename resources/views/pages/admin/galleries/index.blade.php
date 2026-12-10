@extends('layouts.admin')

@section('title', 'Manage Photo Gallery')
@section('header_title', 'Photo Gallery Manager')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white mb-4">
    <div class="row g-3 align-items-center mb-3">
        <div class="col-12 col-lg-8">
            <form action="{{ route('admin.galleries.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-12 col-sm-4">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Search title or tag..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-outline-secondary" aria-label="Search"><i class="fas fa-search"></i></button>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <select name="folder_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Folders</option>
                        @foreach(($folders ?? collect()) as $folder)
                            <option value="{{ $folder->id }}" {{ request('folder_id') == $folder->id ? 'selected' : '' }}>{{ $folder->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-sm-3">
                    <select name="destination_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Destinations</option>
                        @foreach($destinations as $dest)
                            <option value="{{ $dest->id }}" {{ request('destination_id') == $dest->id ? 'selected' : '' }}>{{ $dest->name }}</option>
                        @endforeach
                    </select>
                </div>
                @if(request()->anyFilled(['search', 'folder_id', 'destination_id']))
                    <div class="col-12 col-sm-2">
                        <a href="{{ route('admin.galleries.index') }}" class="btn btn-sm btn-outline-danger w-100 btn-touch">Reset</a>
                    </div>
                @endif
            </form>
        </div>
        <div class="col-12 col-lg-4 d-flex flex-wrap justify-content-lg-end gap-2">
            <button type="button" class="btn btn-outline-success rounded-pill px-4 btn-touch" data-bs-toggle="modal" data-bs-target="#addFolderModal">
                <i class="fas fa-folder-plus me-1"></i> Add Folder
            </button>
            <button type="button" class="btn btn-success rounded-pill px-4 btn-touch" data-bs-toggle="modal" data-bs-target="#addGalleryModal">
                <i class="fas fa-plus me-1"></i> Add Photo
            </button>
        </div>
    </div>

    @if(($folders ?? collect())->isNotEmpty())
        <div class="mt-3 pt-3 border-top">
            <div class="small fw-bold text-muted mb-2"><i class="far fa-folder-open text-success me-1"></i> Gallery Folder Collections:</div>
            <div class="d-flex flex-wrap gap-2">
                @foreach($folders as $folder)
                    <div class="d-inline-flex align-items-center gap-2 bg-light border rounded-pill px-3 py-1 small">
                        <span class="fw-semibold text-dark {{ $folder->is_active ? '' : 'text-decoration-line-through text-muted' }}">{{ $folder->title }}</span>
                        <button type="button"
                                class="btn btn-link text-primary p-0 border-0 lh-1 edit-folder-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#editFolderModal"
                                data-action="{{ route('admin.gallery-folders.update', $folder->id) }}"
                                data-title="{{ $folder->title }}"
                                data-subtitle="{{ $folder->subtitle }}"
                                data-banner="{{ $folder->banner_image }}"
                                data-sort="{{ $folder->sort_order }}"
                                data-active="{{ $folder->is_active ? '1' : '0' }}"
                                title="Edit folder">
                            <i class="fas fa-edit" style="font-size: 11px;"></i>
                        </button>
                        <form action="{{ route('admin.gallery-folders.destroy', $folder->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this folder? Photos inside will remain in main gallery.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-link text-danger p-0 border-0 lh-1" title="Delete folder">&times;</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<div class="row g-3">
    @forelse($galleries as $item)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white">
                <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" class="w-100 object-fit-cover" style="height: 180px;" loading="lazy">
                <div class="card-body p-3 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-light text-success border mb-1">{{ $item->tag ?? 'Archive' }}</span>
                        <h6 class="fw-bold text-dark mb-1">{{ $item->title }}</h6>
                        <p class="text-muted small mb-2">{{ $item->destination->name ?? 'General' }} · Order #{{ $item->sort_order }}</p>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button"
                                class="btn btn-sm btn-outline-primary rounded-pill flex-grow-1 edit-gallery-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#editGalleryModal"
                                data-action="{{ route('admin.galleries.update', $item->id) }}"
                                data-title="{{ $item->title }}"
                                data-tag="{{ $item->tag }}"
                                data-destination="{{ $item->destination_id }}"
                                data-folder="{{ $item->folder_id }}"
                                data-sort="{{ $item->sort_order }}"
                                data-path="{{ $item->image_path }}">
                            <i class="fas fa-edit me-1"></i> Edit
                        </button>
                        <form action="{{ route('admin.galleries.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete this photo from gallery?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" title="Delete">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center text-muted bg-white">
                No photos in gallery yet. Click <strong>Add Photo</strong> to upload one.
            </div>
        </div>
    @endforelse
</div>

@if($galleries->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $galleries->links('pagination::bootstrap-5') }}
    </div>
@endif

<!-- Add Gallery Modal -->
<div class="modal fade" id="addGalleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_modal_target" value="addGalleryModal">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold">Add Gallery Photo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Photo Title *</label>
                        <input type="text" name="title" class="form-control rounded-3" required placeholder="e.g. Sundarbans Sunrise" value="{{ old('title') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Upload Photo</label>
                        <input type="file" name="image_file" class="form-control rounded-3" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Or Existing Asset Path</label>
                        <input type="text" name="image_path" class="form-control rounded-3" placeholder="assets/images/sundorbon.webp">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">Tag / Theme</label>
                            <input type="text" name="tag" class="form-control rounded-3" placeholder="e.g. Wilderness">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control rounded-3" value="0" min="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Destination</label>
                        <select name="destination_id" class="form-select rounded-3">
                            <option value="">General</option>
                            @foreach($destinations as $dest)
                                <option value="{{ $dest->id }}">{{ $dest->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold text-muted">Folder Collection (Optional)</label>
                        <select name="folder_id" class="form-select rounded-3">
                            <option value="">None</option>
                            @foreach(($folders ?? collect()) as $folder)
                                <option value="{{ $folder->id }}">{{ $folder->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">Add Photo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Gallery Modal -->
<div class="modal fade" id="editGalleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form id="editGalleryForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold">Edit Gallery Photo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Photo Title *</label>
                        <input type="text" name="title" id="editGalTitle" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Replace Photo (Optional)</label>
                        <input type="file" name="image_file" class="form-control rounded-3" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Image Path</label>
                        <input type="text" name="image_path" id="editGalPath" class="form-control rounded-3">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">Tag / Theme</label>
                            <input type="text" name="tag" id="editGalTag" class="form-control rounded-3">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">Sort Order</label>
                            <input type="number" name="sort_order" id="editGalSort" class="form-control rounded-3" min="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Destination</label>
                        <select name="destination_id" id="editGalDest" class="form-select rounded-3">
                            <option value="">General</option>
                            @foreach($destinations as $dest)
                                <option value="{{ $dest->id }}">{{ $dest->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold text-muted">Folder Collection (Optional)</label>
                        <select name="folder_id" id="editGalFolder" class="form-select rounded-3">
                            <option value="">None</option>
                            @foreach(($folders ?? collect()) as $folder)
                                <option value="{{ $folder->id }}">{{ $folder->title }}</option>
                            @endforeach
                        </select>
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

<!-- Add Folder Modal -->
<div class="modal fade" id="addFolderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="{{ route('admin.gallery-folders.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_modal_target" value="addFolderModal">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold">Create Gallery Folder</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Folder Title *</label>
                        <input type="text" name="title" class="form-control rounded-3" required placeholder="e.g. Autumn Delegation 2026">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Subtitle</label>
                        <input type="text" name="subtitle" class="form-control rounded-3">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Upload Banner Image</label>
                        <input type="file" name="banner_image_file" class="form-control rounded-3" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Or Banner Path</label>
                        <input type="text" name="banner_image" class="form-control rounded-3" value="assets/images/gov-bg.webp">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold text-muted">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control rounded-3" value="0" min="0">
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">Create Folder</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Folder Modal -->
<div class="modal fade" id="editFolderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form id="editFolderForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold">Edit Gallery Folder</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Folder Title *</label>
                        <input type="text" name="title" id="editFolderTitle" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Subtitle</label>
                        <input type="text" name="subtitle" id="editFolderSubtitle" class="form-control rounded-3">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Upload New Banner Image</label>
                        <input type="file" name="banner_image_file" class="form-control rounded-3" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Or Banner Path</label>
                        <input type="text" name="banner_image" id="editFolderBanner" class="form-control rounded-3">
                    </div>
                    <div class="row g-2 align-items-center">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">Sort Order</label>
                            <input type="number" name="sort_order" id="editFolderSort" class="form-control rounded-3" min="0">
                        </div>
                        <div class="col-6 pt-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="editFolderActive" value="1">
                                <label class="form-check-label small fw-bold" for="editFolderActive">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Save Folder</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.edit-gallery-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('editGalleryForm').action = this.dataset.action;
            document.getElementById('editGalTitle').value = this.dataset.title || '';
            document.getElementById('editGalTag').value = this.dataset.tag || '';
            document.getElementById('editGalSort').value = this.dataset.sort || 0;
            document.getElementById('editGalPath').value = this.dataset.path || '';
            document.getElementById('editGalDest').value = this.dataset.destination || '';
            document.getElementById('editGalFolder').value = this.dataset.folder || '';
        });
    });

    document.querySelectorAll('.edit-folder-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('editFolderForm').action = this.dataset.action;
            document.getElementById('editFolderTitle').value = this.dataset.title || '';
            document.getElementById('editFolderSubtitle').value = this.dataset.subtitle || '';
            document.getElementById('editFolderBanner').value = this.dataset.banner || '';
            document.getElementById('editFolderSort').value = this.dataset.sort || 0;
            document.getElementById('editFolderActive').checked = this.dataset.active === '1';
        });
    });
});
</script>
@endsection
