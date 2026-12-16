@extends('layouts.admin')

@section('title', 'Manage Tour Archive')
@section('header_title', 'Tour Archive & Campaigns')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white mb-4">
    <div class="row g-3 align-items-center">
        <div class="col-12 col-lg-8">
            <form action="{{ route('admin.archives.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-12 col-sm-5">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Search archives..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-outline-secondary" aria-label="Search"><i class="fas fa-search"></i></button>
                    </div>
                </div>
                <div class="col-8 col-sm-4">
                    <select name="is_active" class="form-select form-select-sm" data-auto-submit="1">
                        <option value="">All Statuses</option>
                        <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Hidden</option>
                    </select>
                </div>
                @if(request()->anyFilled(['search', 'is_active']))
                    <div class="col-4 col-sm-3">
                        <a href="{{ route('admin.archives.index') }}" class="btn btn-sm btn-outline-danger w-100 btn-touch">Reset</a>
                    </div>
                @endif
            </form>
        </div>
        <div class="col-12 col-lg-4 text-lg-end">
            <button type="button" class="btn btn-success rounded-pill px-4 w-100 w-lg-auto btn-touch" data-bs-toggle="modal" data-bs-target="#addArchiveModal">
                <i class="fas fa-plus me-1"></i> Add Campaign
            </button>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden d-none d-md-block">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase text-muted">
                <tr>
                    <th>Image</th>
                    <th>Title &amp; Subtitle</th>
                    <th>Dates &amp; Duration</th>
                    <th>Badge</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($archives as $arch)
                    @php
                        $detailsLines = collect($arch->details ?? [])->map(fn($d) => ($d['label'] ?? '') . ': ' . ($d['value'] ?? ''))->implode("\n");
                    @endphp
                    <tr>
                        <td style="width: 72px;">
                            <img src="{{ asset($arch->image ?? 'assets/images/sundorbon.webp') }}" alt="{{ $arch->title }}" class="rounded-3 object-fit-cover" width="60" height="45">
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $arch->title }}</div>
                            <span class="text-muted">{{ Str::limit($arch->subtitle, 55) }}</span>
                        </td>
                        <td>
                            <div>{{ $arch->dates ?? '—' }}</div>
                            <span class="text-muted">{{ $arch->duration ?? '' }}</span>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $arch->badge ?? 'Archive' }}</span></td>
                        <td>
                            @if($arch->is_active)
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Active</span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">Hidden</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <button type="button"
                                class="btn btn-sm btn-outline-primary rounded-pill me-1 edit-archive-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#editArchiveModal"
                                data-action="{{ route('admin.archives.update', $arch->id) }}"
                                data-title="{{ $arch->title }}"
                                data-subtitle="{{ $arch->subtitle }}"
                                data-badge="{{ $arch->badge }}"
                                data-dates="{{ $arch->dates }}"
                                data-duration="{{ $arch->duration }}"
                                data-highlight="{{ $arch->highlight }}"
                                data-image="{{ $arch->image }}"
                                data-excerpt="{{ $arch->excerpt }}"
                                data-overview="{{ $arch->overview }}"
                                data-highlights="{{ is_array($arch->highlights) ? implode("\n", $arch->highlights) : '' }}"
                                data-details="{{ $detailsLines }}"
                                data-gallery="{{ json_encode(array_values($arch->gallery ?? [])) }}"
                                data-gallery-delete-url="{{ route('admin.archives.gallery.destroy', $arch->id) }}"
                                data-sort="{{ $arch->sort_order }}"
                                data-active="{{ $arch->is_active ? '1' : '0' }}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.archives.destroy', $arch->id) }}" method="POST" class="d-inline" data-confirm="Delete this archive campaign?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">No archive campaigns found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top d-flex justify-content-center">{{ $archives->links('pagination::bootstrap-5') }}</div>
</div>

<!-- Mobile Archive Cards (< 768px) -->
<div class="d-md-none d-flex flex-column gap-3">
    @forelse($archives as $arch)
        @php
            $detailsLines = collect($arch->details ?? [])->map(fn($d) => ($d['label'] ?? '') . ': ' . ($d['value'] ?? ''))->implode("\n");
        @endphp
        <div class="admin-mobile-card">
            <div class="d-flex gap-3 mb-2">
                <img src="{{ asset($arch->image ?? 'assets/images/sundorbon.webp') }}" alt="{{ $arch->title }}" class="rounded-3 object-fit-cover flex-shrink-0" width="76" height="64">
                <div class="min-w-0 flex-grow-1">
                    <span class="badge bg-light text-dark border mb-1">{{ $arch->badge ?? 'Archive' }}</span>
                    @if($arch->is_active)
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Active</span>
                    @else
                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">Hidden</span>
                    @endif
                    <h6 class="fw-bold text-dark mb-1">{{ $arch->title }}</h6>
                    <div class="small text-muted">{{ $arch->dates ?? '—' }} {{ $arch->duration ? '· ' . $arch->duration : '' }}</div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="button"
                    class="btn btn-sm btn-outline-primary rounded-pill flex-grow-1 btn-touch edit-archive-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#editArchiveModal"
                    data-action="{{ route('admin.archives.update', $arch->id) }}"
                    data-title="{{ $arch->title }}"
                    data-subtitle="{{ $arch->subtitle }}"
                    data-badge="{{ $arch->badge }}"
                    data-dates="{{ $arch->dates }}"
                    data-duration="{{ $arch->duration }}"
                    data-highlight="{{ $arch->highlight }}"
                    data-image="{{ $arch->image }}"
                    data-excerpt="{{ $arch->excerpt }}"
                    data-overview="{{ $arch->overview }}"
                    data-highlights="{{ is_array($arch->highlights) ? implode("\n", $arch->highlights) : '' }}"
                    data-details="{{ $detailsLines }}"
                    data-gallery="{{ json_encode(array_values($arch->gallery ?? [])) }}"
                    data-gallery-delete-url="{{ route('admin.archives.gallery.destroy', $arch->id) }}"
                    data-sort="{{ $arch->sort_order }}"
                    data-active="{{ $arch->is_active ? '1' : '0' }}">
                    <i class="fas fa-edit me-1"></i> Edit
                </button>
                <form action="{{ route('admin.archives.destroy', $arch->id) }}" method="POST" data-confirm="Delete this archive campaign?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 btn-touch"><i class="fas fa-trash-alt"></i></button>
                </form>
            </div>
        </div>
    @empty
        <div class="admin-mobile-card text-center text-muted py-5">No archive campaigns found.</div>
    @endforelse
    @if($archives->hasPages())
        <div class="pt-2 d-flex justify-content-center">{{ $archives->links('pagination::bootstrap-5') }}</div>
    @endif
</div>

<!-- Add Archive Modal -->
<div class="modal fade" id="addArchiveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="{{ route('admin.archives.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_modal_target" value="addArchiveModal">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold">Add Archive Campaign</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-muted">Campaign Title *</label>
                            <input type="text" name="title" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Badge</label>
                            <input type="text" name="badge" class="form-control rounded-3" value="Special Campaign">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Subtitle</label>
                            <input type="text" name="subtitle" class="form-control rounded-3">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Dates</label>
                            <input type="text" name="dates" class="form-control rounded-3" placeholder="e.g. 15–19 June, 2026">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Duration</label>
                            <input type="text" name="duration" class="form-control rounded-3" placeholder="e.g. 5 Days, 4 Nights">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Upload Cover Image</label>
                            <input type="file" name="image_file" class="form-control rounded-3" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Or Image Asset Path</label>
                            <input type="text" name="image" class="form-control rounded-3" value="assets/images/sundorbon.webp">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Highlight Callout</label>
                            <input type="text" name="highlight" class="form-control rounded-3" placeholder="e.g. Cultural Delegation">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Additional Gallery Photos (Multiple)</label>
                            <input type="file" name="gallery_files[]" class="form-control rounded-3" accept="image/*" multiple>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Short Excerpt</label>
                            <textarea name="excerpt" class="form-control rounded-3" rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Overview</label>
                            <textarea name="overview" class="form-control rounded-3" rows="3"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Key Highlights (One per line)</label>
                            <textarea name="highlights_text" class="form-control rounded-3" rows="3"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Quick Facts (Label: Value per line)</label>
                            <textarea name="details_text" class="form-control rounded-3" rows="3" placeholder="Company: Bongo Tanbo Travels"></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control rounded-3" value="0" min="0">
                        </div>
                        <div class="col-md-8 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="addArchActive" value="1" checked>
                                <label class="form-check-label small fw-bold" for="addArchActive">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">Create Campaign</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Archive Modal -->
<div class="modal fade" id="editArchiveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form id="editArchiveForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold">Edit Archive Campaign</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-muted">Campaign Title *</label>
                            <input type="text" name="title" id="editArchTitle" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Badge</label>
                            <input type="text" name="badge" id="editArchBadge" class="form-control rounded-3">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Subtitle</label>
                            <input type="text" name="subtitle" id="editArchSubtitle" class="form-control rounded-3">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Dates</label>
                            <input type="text" name="dates" id="editArchDates" class="form-control rounded-3">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Duration</label>
                            <input type="text" name="duration" id="editArchDuration" class="form-control rounded-3">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Upload New Image</label>
                            <input type="file" name="image_file" class="form-control rounded-3" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Or Image Asset Path</label>
                            <input type="text" name="image" id="editArchImage" class="form-control rounded-3">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Highlight Callout</label>
                            <input type="text" name="highlight" id="editArchHighlight" class="form-control rounded-3">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Add More Gallery Photos (Multiple)</label>
                            <input type="file" name="gallery_files[]" class="form-control rounded-3" accept="image/*" multiple>
                        </div>
                        <div class="col-12" id="editArchGalleryWrapper" style="display: none;">
                            <label class="form-label small fw-bold text-muted">Existing Archive Gallery Photos</label>
                            <div class="d-flex flex-wrap gap-2" id="editArchGalleryList"></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Short Excerpt</label>
                            <textarea name="excerpt" id="editArchExcerpt" class="form-control rounded-3" rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Overview</label>
                            <textarea name="overview" id="editArchOverview" class="form-control rounded-3" rows="3"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Key Highlights (One per line)</label>
                            <textarea name="highlights_text" id="editArchHighlights" class="form-control rounded-3" rows="3"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Quick Facts (Label: Value per line)</label>
                            <textarea name="details_text" id="editArchDetails" class="form-control rounded-3" rows="3"></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Sort Order</label>
                            <input type="number" name="sort_order" id="editArchSort" class="form-control rounded-3" min="0">
                        </div>
                        <div class="col-md-8 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="editArchActive" value="1">
                                <label class="form-check-label small fw-bold" for="editArchActive">Active</label>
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

<form id="deleteArchGalleryForm" method="POST" class="d-none">
    @csrf
    @method('DELETE')
    <input type="hidden" name="image_path" id="deleteArchGalleryPath">
</form>
@endsection

@section('extra_js')
<script nonce="{{ $cspNonce ?? '' }}">
document.addEventListener('DOMContentLoaded', function () {
    const assetBase = "{{ rtrim(asset(''), '/') }}/";
    const galleryWrapper = document.getElementById('editArchGalleryWrapper');
    const galleryList = document.getElementById('editArchGalleryList');
    const deleteGalleryForm = document.getElementById('deleteArchGalleryForm');
    const deleteGalleryPath = document.getElementById('deleteArchGalleryPath');

    document.querySelectorAll('.edit-archive-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('editArchiveForm').action = this.dataset.action;
            document.getElementById('editArchTitle').value = this.dataset.title || '';
            document.getElementById('editArchSubtitle').value = this.dataset.subtitle || '';
            document.getElementById('editArchBadge').value = this.dataset.badge || '';
            document.getElementById('editArchDates').value = this.dataset.dates || '';
            document.getElementById('editArchDuration').value = this.dataset.duration || '';
            document.getElementById('editArchImage').value = this.dataset.image || '';
            document.getElementById('editArchHighlight').value = this.dataset.highlight || '';
            document.getElementById('editArchExcerpt').value = this.dataset.excerpt || '';
            document.getElementById('editArchOverview').value = this.dataset.overview || '';
            document.getElementById('editArchHighlights').value = this.dataset.highlights || '';
            document.getElementById('editArchDetails').value = this.dataset.details || '';
            document.getElementById('editArchSort').value = this.dataset.sort || 0;
            document.getElementById('editArchActive').checked = this.dataset.active === '1';

            galleryList.innerHTML = '';
            let photos = [];
            try { photos = JSON.parse(this.dataset.gallery || '[]'); } catch (_) {}
            const deleteUrl = this.dataset.galleryDeleteUrl || '';

            if (Array.isArray(photos) && photos.length > 0) {
                galleryWrapper.style.display = '';
                photos.forEach(path => {
                    const box = document.createElement('div');
                    box.className = 'position-relative border rounded-3 p-1 bg-light';
                    box.style.width = '96px';

                    const img = document.createElement('img');
                    img.src = /^https?:\/\//i.test(path) ? path : assetBase + path.replace(/^\/+/, '');
                    img.className = 'w-100 rounded-2 object-fit-cover';
                    img.style.height = '64px';
                    img.alt = 'Archive photo';

                    const delBtn = document.createElement('button');
                    delBtn.type = 'button';
                    delBtn.className = 'btn btn-danger btn-sm position-absolute top-0 end-0 m-1 py-0 px-1 rounded-circle';
                    delBtn.title = 'Remove gallery photo';
                    delBtn.innerHTML = '&times;';
                    delBtn.addEventListener('click', function () {
                        window.adminConfirmAction('Remove this image from the archive gallery?', function () {
                            deleteGalleryForm.action = deleteUrl;
                            deleteGalleryPath.value = path;
                            deleteGalleryForm.submit();
                        });
                    });

                    box.appendChild(img);
                    box.appendChild(delBtn);
                    galleryList.appendChild(box);
                });
            } else {
                galleryWrapper.style.display = 'none';
            }
        });
    });
});
</script>
@endsection
