@extends('layouts.admin')

@section('title', 'Edit Tour Package')
@section('header_title', 'Edit Tour: ' . $tour->title)

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-3 p-md-5 bg-white">
    <form action="{{ route('admin.tours.update', $tour->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <!-- Basic Details -->
            <div class="col-md-5">
                <label class="form-label fs-7 fw-bold text-muted">Tour Title *</label>
                <input type="text" name="title" class="form-control rounded-3" required value="{{ old('title', $tour->title) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label fs-7 fw-bold text-muted">URL Slug</label>
                <input type="text" name="slug" class="form-control rounded-3 font-monospace" value="{{ old('slug', $tour->slug) }}">
            </div>

            <div class="col-md-3">
                <label class="form-label fs-7 fw-bold text-muted">Badge Text (Optional)</label>
                <input type="text" name="badge_text" class="form-control rounded-3" value="{{ old('badge_text', $tour->badge_text) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label fs-7 fw-bold text-muted">Category</label>
                <select name="category_id" class="form-select rounded-3">
                    <option value="">Select Category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $tour->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fs-7 fw-bold text-muted">Destination Region</label>
                <select name="destination_id" class="form-select rounded-3">
                    <option value="">Select Destination</option>
                    @foreach($destinations as $dest)
                        <option value="{{ $dest->id }}" {{ old('destination_id', $tour->destination_id) == $dest->id ? 'selected' : '' }}>{{ $dest->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Duration, Places, Price, Currency -->
            <div class="col-md-2">
                <label class="form-label fs-7 fw-bold text-muted">Duration (Days) *</label>
                <input type="number" name="duration_days" class="form-control rounded-3" min="1" required value="{{ old('duration_days', $tour->duration_days) }}">
            </div>

            <div class="col-md-2">
                <label class="form-label fs-7 fw-bold text-muted">Duration (Nights)</label>
                <input type="number" name="duration_nights" class="form-control rounded-3" min="0" value="{{ old('duration_nights', $tour->duration_nights) }}">
            </div>

            <div class="col-md-2">
                <label class="form-label fs-7 fw-bold text-muted">Places Count</label>
                <input type="number" name="places_count" class="form-control rounded-3" min="1" value="{{ old('places_count', $tour->places_count) }}">
            </div>

            <div class="col-md-3">
                <label class="form-label fs-7 fw-bold text-muted">Starting Price</label>
                <input type="number" step="0.01" name="starting_price" class="form-control rounded-3" value="{{ old('starting_price', $tour->starting_price) }}">
            </div>

            <div class="col-md-3">
                <label class="form-label fs-7 fw-bold text-muted">Currency</label>
                @php $curr = old('currency', $tour->currency ?? 'BDT'); @endphp
                <select name="currency" class="form-select rounded-3">
                    <option value="BDT" {{ $curr === 'BDT' ? 'selected' : '' }}>BDT (৳)</option>
                    <option value="USD" {{ $curr === 'USD' ? 'selected' : '' }}>USD ($)</option>
                    <option value="JPY" {{ $curr === 'JPY' ? 'selected' : '' }}>JPY (¥)</option>
                    <option value="EUR" {{ $curr === 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                    <option value="GBP" {{ $curr === 'GBP' ? 'selected' : '' }}>GBP (£)</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fs-7 fw-bold text-muted">Difficulty Level</label>
                <select name="difficulty" class="form-select rounded-3">
                    <option value="Easy" {{ old('difficulty', $tour->difficulty) == 'Easy' ? 'selected' : '' }}>Easy</option>
                    <option value="Moderate" {{ old('difficulty', $tour->difficulty) == 'Moderate' ? 'selected' : '' }}>Moderate</option>
                    <option value="Challenging" {{ old('difficulty', $tour->difficulty) == 'Challenging' ? 'selected' : '' }}>Challenging</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fs-7 fw-bold text-muted">Upload New Featured Image</label>
                <input type="file" name="featured_image_file" id="featuredImageFileInput" class="form-control rounded-3" accept="image/*">
            </div>

            <div class="col-md-8">
                <label class="form-label fs-7 fw-bold text-muted">Featured Image Path</label>
                <input type="text" name="featured_image" id="featuredImagePathInput" class="form-control rounded-3" value="{{ old('featured_image', $tour->featured_image) }}">
                <small class="text-muted fs-8">Main hero photo shown on tour cards and at the top of the tour overview page.</small>
            </div>

            <div class="col-md-4">
                <label class="form-label fs-7 fw-bold text-muted">Featured Photo Preview</label>
                <div class="border rounded-3 p-2 bg-light d-flex align-items-center gap-3">
                    <img src="{{ asset($tour->resolvedFeaturedImage()) }}"
                         id="featuredImagePreview"
                         alt="{{ $tour->title }}"
                         class="rounded-2 object-fit-cover flex-shrink-0"
                         style="width: 110px; height: 68px;">
                    <span class="fs-8 text-muted">Live preview of the main tour overview photo.</span>
                </div>
            </div>

            <!-- Tour Map Location & Custom Embed -->
            <div class="col-md-6">
                <label class="form-label fs-7 fw-bold text-muted">Tour Map Location (Place / Route Query)</label>
                <input type="text" name="map_location" class="form-control rounded-3" placeholder="e.g. Old Dhaka, Sonargaon, Srimangal, Bangladesh" value="{{ old('map_location', $tour->map_location) }}">
                <small class="text-muted fs-8">Pinpoints the embedded map to this tour's exact location. Falls back to Destination Region if blank.</small>
            </div>

            <div class="col-md-6">
                <label class="form-label fs-7 fw-bold text-muted">Custom Google Maps Embed URL (Optional)</label>
                <input type="text" name="map_embed_url" class="form-control rounded-3 map-embed-url-input" placeholder="https://www.google.com/maps/embed?pb=..." value="{{ old('map_embed_url', $tour->map_embed_url) }}">
                <small class="text-muted fs-8">Optional: paste a Google Maps embed URL (or iframe snippet; URL is auto-extracted) to override the automatic map.</small>
            </div>

            <!-- Secondary Tour Gallery Photos -->
            <div class="col-12">
                <label class="form-label fs-7 fw-bold text-muted">Add Gallery Photos (Multiple)</label>
                <input type="file" name="gallery_files[]" class="form-control rounded-3" accept="image/*" multiple>
                @if($tour->images->count() > 0)
                    <div class="d-flex flex-wrap gap-3 mt-3">
                        @foreach($tour->images as $img)
                            <div class="position-relative border rounded-3 p-1 bg-light" style="width: 110px;">
                                <img src="{{ asset($img->image_path) }}" alt="{{ $img->caption ?? $tour->title }}" class="w-100 rounded-2 object-fit-cover" style="height: 75px;">
                                <button type="button"
                                        class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 py-0 px-1 rounded-circle delete-tour-img-btn"
                                        data-action="{{ route('admin.tours.images.destroy', $img->id) }}"
                                        title="Remove photo">&times;</button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Overview -->
            <div class="col-12">
                <label class="form-label fs-7 fw-bold text-muted">Tour Overview &amp; Highlights</label>
                <textarea name="overview" class="form-control rounded-3" rows="4">{{ old('overview', $tour->overview) }}</textarea>
            </div>

            <!-- Inclusions & Exclusions -->
            <div class="col-md-6">
                <label class="form-label fs-7 fw-bold text-muted">Inclusions (One per line)</label>
                <textarea name="inclusions_text" class="form-control rounded-3" rows="4">{{ old('inclusions_text', is_array($tour->inclusions) ? implode("\n", $tour->inclusions) : '') }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label fs-7 fw-bold text-muted">Exclusions (One per line)</label>
                <textarea name="exclusions_text" class="form-control rounded-3" rows="4">{{ old('exclusions_text', is_array($tour->exclusions) ? implode("\n", $tour->exclusions) : '') }}</textarea>
            </div>

            <!-- Toggles -->
            <div class="col-12">
                <div class="d-flex flex-wrap gap-3 gap-md-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1" {{ old('is_active', $tour->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold fs-7 text-dark" for="isActive">Publish Tour (Active Publicly)</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured" value="1" {{ old('is_featured', $tour->is_featured) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold fs-7 text-dark" for="isFeatured">Feature on Homepage</label>
                    </div>
                </div>
            </div>

            <!-- Day-by-Day Itinerary Repeater -->
            <div class="col-12 mt-4 pt-3 border-top">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-route text-success me-2"></i> Day-by-Day Itinerary</h5>
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3" id="addItineraryBtn">
                        <i class="fas fa-plus me-1"></i> Add Day
                    </button>
                </div>

                @php
                    $itineraryRows = old('itineraries');
                    if (!is_array($itineraryRows)) {
                        $itineraryRows = $tour->itineraries->map(fn($it) => [
                            'title' => $it->title,
                            'accommodation' => $it->accommodation,
                            'meals' => $it->meals,
                            'description' => $it->description,
                        ])->toArray();
                    }
                @endphp
                <div id="itineraryContainer" class="d-flex flex-column gap-3">
                    @foreach($itineraryRows as $idx => $it)
                        <div class="p-3 border rounded-3 bg-light itinerary-item">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-success fs-7 day-number-label">Day {{ $idx + 1 }}</span>
                                <button type="button" class="btn btn-sm btn-outline-danger remove-day-btn py-0 px-2" aria-label="Remove Day">&times;</button>
                            </div>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <input type="text" name="itineraries[{{ $idx }}][title]" class="form-control form-control-sm" value="{{ $it['title'] ?? '' }}" placeholder="Day Title">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="itineraries[{{ $idx }}][accommodation]" class="form-control form-control-sm" value="{{ $it['accommodation'] ?? '' }}" placeholder="Hotel Stay">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="itineraries[{{ $idx }}][meals]" class="form-control form-control-sm" value="{{ $it['meals'] ?? '' }}" placeholder="Meals">
                                </div>
                                <div class="col-12">
                                    <textarea name="itineraries[{{ $idx }}][description]" class="form-control form-control-sm" rows="2" placeholder="Activities...">{{ $it['description'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Submit -->
            <div class="col-12 mt-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <a href="{{ route('tours.show', $tour->slug) }}" target="_blank" class="btn btn-outline-info rounded-pill px-4">
                    <i class="fas fa-external-link-alt me-1"></i> Preview Public Page
                </a>
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <a href="{{ route('admin.tours.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
                    <button type="submit" class="btn btn-success rounded-pill px-5">Update Tour Package</button>
                </div>
            </div>
        </div>
    </form>
</div>

<form id="deleteTourImageForm" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection

@section('extra_js')
<script nonce="{{ $cspNonce ?? '' }}">
document.addEventListener("DOMContentLoaded", function () {
    const fileInput = document.getElementById("featuredImageFileInput");
    const pathInput = document.getElementById("featuredImagePathInput");
    const previewImg = document.getElementById("featuredImagePreview");
    if (fileInput && previewImg) {
        fileInput.addEventListener("change", function () {
            if (this.files && this.files[0]) {
                previewImg.src = URL.createObjectURL(this.files[0]);
            }
        });
    }
    if (pathInput && previewImg) {
        pathInput.addEventListener("input", function () {
            const val = this.value.trim();
            if (!val) return;
            previewImg.src = val.startsWith("http") ? val : ("{{ asset('') }}" + val.replace(/^\/+/, ""));
        });
    }
    document.querySelectorAll(".map-embed-url-input").forEach(input => {
        input.addEventListener("input", function () {
            const match = this.value.match(/src=["']([^"']+)["']/i);
            if (match && match[1]) {
                this.value = match[1].trim();
            }
        });
    });

    document.querySelectorAll(".delete-tour-img-btn").forEach(btn => {
        btn.addEventListener("click", function () {
            const actionUrl = this.dataset.action;
            window.adminConfirmAction("Remove this gallery photo?", function () {
                const form = document.getElementById("deleteTourImageForm");
                form.action = actionUrl;
                form.submit();
            });
        });
    });
    const container = document.getElementById("itineraryContainer");
    const addBtn = document.getElementById("addItineraryBtn");
    function reindexItineraries() {
        const items = container.querySelectorAll(".itinerary-item");
        items.forEach((item, idx) => {
            const label = item.querySelector(".day-number-label");
            if (label) label.textContent = "Day " + (idx + 1);
            item.querySelectorAll("input, textarea").forEach(input => {
                input.name = input.name.replace(/itineraries\[\d+\]/, `itineraries[${idx}]`);
            });
        });
    }

    addBtn.addEventListener("click", function () {
        const index = container.querySelectorAll(".itinerary-item").length;
        const dayNum = index + 1;
        const html = `
            <div class="p-3 border rounded-3 bg-light itinerary-item">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold text-success fs-7 day-number-label">Day ${dayNum}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-day-btn py-0 px-2">&times;</button>
                </div>
                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="text" name="itineraries[${index}][title]" class="form-control form-control-sm" placeholder="Day Title">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="itineraries[${index}][accommodation]" class="form-control form-control-sm" placeholder="Hotel Stay">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="itineraries[${index}][meals]" class="form-control form-control-sm" placeholder="Meals">
                    </div>
                    <div class="col-12">
                        <textarea name="itineraries[${index}][description]" class="form-control form-control-sm" rows="2" placeholder="Activities..."></textarea>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML("beforeend", html);
    });

    container.addEventListener("click", function (e) {
        if (e.target.classList.contains("remove-day-btn")) {
            e.target.closest(".itinerary-item").remove();
            reindexItineraries();
        }
    });
});
</script>
@endsection
