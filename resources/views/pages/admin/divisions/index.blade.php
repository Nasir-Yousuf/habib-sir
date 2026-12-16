@extends('layouts.admin')

@section('title', 'Manage Divisions')
@section('header_title', 'Bangladesh Divisions & Attractions')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white mb-4">
    <h5 class="fw-bold mb-1">Bangladesh Divisions</h5>
    <p class="text-muted small mb-0">Edit division descriptions, banner images, districts, and key tourist highlights.</p>
</div>

<div class="row g-4">
    @foreach($divisions as $div)
        @php
            $highlightsText = collect($div->highlights ?? [])->map(fn($h) => ($h['title'] ?? '') . ' | ' . ($h['place'] ?? '') . ' | ' . ($h['desc'] ?? ''))->implode("\n");
        @endphp
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white">
                <img src="{{ asset($div->image ?? 'assets/images/sundorbon.webp') }}" alt="{{ $div->name }}" class="w-100 object-fit-cover" style="height: 160px;">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="fw-bold mb-1"><i class="{{ $div->icon }} text-success me-1"></i> {{ $div->name }} Division</h6>
                        <p class="text-success small fw-semibold mb-2">{{ $div->tagline }}</p>
                        <p class="text-muted small mb-3">{{ Str::limit($div->description, 100) }}</p>
                    </div>
                    <button type="button"
                        class="btn btn-sm btn-outline-primary rounded-pill w-100 edit-div-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#editDivisionModal"
                        data-action="{{ route('admin.divisions.update', $div->id) }}"
                        data-name="{{ $div->name }}"
                        data-tagline="{{ $div->tagline }}"
                        data-icon="{{ $div->icon }}"
                        data-image="{{ $div->image }}"
                        data-description="{{ $div->description }}"
                        data-districts="{{ implode(', ', $div->districts ?? []) }}"
                        data-highlights="{{ $highlightsText }}"
                        data-destinations='@json($div->destination_slugs ?? [])'
                        data-tours='@json($div->tour_slugs ?? [])'
                        data-sort="{{ $div->sort_order }}">
                        <i class="fas fa-edit me-1"></i> Edit Division
                    </button>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Edit Division Modal -->
<div class="modal fade" id="editDivisionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form id="editDivisionForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="sync_links" value="1">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold">Edit Division</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-muted">Division Name *</label>
                            <input type="text" name="name" id="editDivName" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-muted">Tagline</label>
                            <input type="text" name="tagline" id="editDivTagline" class="form-control rounded-3">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold text-muted">Order</label>
                            <input type="number" name="sort_order" id="editDivSort" class="form-control rounded-3" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Icon Class</label>
                            <input type="text" name="icon" id="editDivIcon" class="form-control rounded-3">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Upload Banner</label>
                            <input type="file" name="image_file" class="form-control rounded-3" accept="image/*">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Or Image Path</label>
                            <input type="text" name="image" id="editDivImage" class="form-control rounded-3">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Description</label>
                            <textarea name="description" id="editDivDesc" class="form-control rounded-3" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Districts (Comma separated)</label>
                            <input type="text" name="districts_text" id="editDivDistricts" class="form-control rounded-3">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Highlights (Title | Place | Description per line)</label>
                            <textarea name="highlights_text" id="editDivHighlights" class="form-control rounded-3" rows="4"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Linked Destinations</label>
                            <div class="border rounded-3 p-2 bg-light" style="max-height: 150px; overflow-y: auto;">
                                @foreach($destinations as $dest)
                                    <div class="form-check small">
                                        <input class="form-check-input edit-div-dest-cb" type="checkbox" name="destination_slugs[]" value="{{ $dest->slug }}" id="divDest_{{ $dest->slug }}">
                                        <label class="form-check-label" for="divDest_{{ $dest->slug }}">{{ $dest->name }} ({{ $dest->country }})</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Linked Tour Packages</label>
                            <div class="border rounded-3 p-2 bg-light" style="max-height: 150px; overflow-y: auto;">
                                @foreach($tours as $tour)
                                    <div class="form-check small">
                                        <input class="form-check-input edit-div-tour-cb" type="checkbox" name="tour_slugs[]" value="{{ $tour->slug }}" id="divTour_{{ $tour->slug }}">
                                        <label class="form-check-label" for="divTour_{{ $tour->slug }}">{{ $tour->title }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Save Division</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script nonce="{{ $cspNonce ?? '' }}">
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.edit-div-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('editDivisionForm').action = this.dataset.action;
            document.getElementById('editDivName').value = this.dataset.name || '';
            document.getElementById('editDivTagline').value = this.dataset.tagline || '';
            document.getElementById('editDivIcon').value = this.dataset.icon || '';
            document.getElementById('editDivImage').value = this.dataset.image || '';
            document.getElementById('editDivDesc').value = this.dataset.description || '';
            document.getElementById('editDivDistricts').value = this.dataset.districts || '';
            document.getElementById('editDivHighlights').value = this.dataset.highlights || '';
            document.getElementById('editDivSort').value = this.dataset.sort || 0;

            const destSlugs = JSON.parse(this.dataset.destinations || '[]');
            document.querySelectorAll('.edit-div-dest-cb').forEach(cb => {
                cb.checked = destSlugs.includes(cb.value);
            });

            const tourSlugs = JSON.parse(this.dataset.tours || '[]');
            document.querySelectorAll('.edit-div-tour-cb').forEach(cb => {
                cb.checked = tourSlugs.includes(cb.value);
            });
        });
    });
});
</script>
@endsection
