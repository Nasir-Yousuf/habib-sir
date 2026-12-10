@extends('layouts.admin')

@section('title', 'Manage Partners')
@section('header_title', 'Leadership & Partners')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white mb-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h5 class="fw-bold mb-1">Partners &amp; Leadership Profiles</h5>
            <p class="text-muted small mb-0">Manage partner profiles displayed on the About Partners page.</p>
        </div>
        <button type="button" class="btn btn-success rounded-pill px-4 w-100 w-sm-auto btn-touch" data-bs-toggle="modal" data-bs-target="#addPartnerModal">
            <i class="fas fa-plus me-1"></i> Add Partner
        </button>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase text-muted">
                <tr>
                    <th>Photo</th>
                    <th>Name &amp; Role</th>
                    <th>Experience</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($partners as $p)
                    @php
                        $tagsText = collect($p->tags ?? [])->pluck('label')->implode(', ');
                        $biosText = implode("\n", $p->bios ?? []);
                        $rolesText = collect($p->roles ?? [])->map(fn($r) => ($r['title'] ?? '') . ' | ' . ($r['org'] ?? ''))->implode("\n");
                    @endphp
                    <tr>
                        <td style="width: 64px;">
                            <img src="{{ asset($p->photo ?? 'assets/images/about-img.webp') }}" alt="{{ $p->name }}" class="rounded-circle object-fit-cover" width="48" height="48">
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $p->name }}</div>
                            <span class="text-muted">{{ $p->role }}</span>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $p->experience ?? '—' }}</span></td>
                        <td>{{ $p->sort_order }}</td>
                        <td>
                            @if($p->is_active)
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Active</span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">Hidden</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <button type="button"
                                class="btn btn-sm btn-outline-primary rounded-pill me-1 edit-partner-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#editPartnerModal"
                                data-action="{{ route('admin.partners.update', $p->id) }}"
                                data-name="{{ $p->name }}"
                                data-role="{{ $p->role }}"
                                data-experience="{{ $p->experience }}"
                                data-photo="{{ $p->photo }}"
                                data-tags="{{ $tagsText }}"
                                data-bios="{{ $biosText }}"
                                data-roles="{{ $rolesText }}"
                                data-edu-title="{{ $p->edu_title }}"
                                data-edu-desc="{{ $p->edu_desc }}"
                                data-sort="{{ $p->sort_order }}"
                                data-active="{{ $p->is_active ? '1' : '0' }}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.partners.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this partner?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">No partner profiles found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top d-flex justify-content-center">{{ $partners->links('pagination::bootstrap-5') }}</div>
</div>

<!-- Add Partner Modal -->
<div class="modal fade" id="addPartnerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="{{ route('admin.partners.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold">Add Partner Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Full Name *</label>
                            <input type="text" name="name" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Role / Title *</label>
                            <input type="text" name="role" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Experience</label>
                            <input type="text" name="experience" class="form-control rounded-3" placeholder="e.g. 15+ Years Experience">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Upload Photo</label>
                            <input type="file" name="photo_file" class="form-control rounded-3" accept="image/*">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Or Photo Path</label>
                            <input type="text" name="photo" class="form-control rounded-3" value="assets/images/about-img.webp">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Tags (Comma separated)</label>
                            <input type="text" name="tags_text" class="form-control rounded-3" placeholder="Inbound Tourism, Outbound Tourism, Corporate Travel">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Biography Paragraphs (One per line)</label>
                            <textarea name="bios_text" class="form-control rounded-3" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Key Leadership Roles (Title | Organization per line)</label>
                            <textarea name="roles_text" class="form-control rounded-3" rows="3" placeholder="Managing Director | Company Name"></textarea>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-muted">Education Title</label>
                            <input type="text" name="edu_title" class="form-control rounded-3">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-muted">Education Details</label>
                            <input type="text" name="edu_desc" class="form-control rounded-3">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold text-muted">Order</label>
                            <input type="number" name="sort_order" class="form-control rounded-3" value="0" min="0">
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="addPartnerActive" value="1" checked>
                                <label class="form-check-label small fw-bold" for="addPartnerActive">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">Create Partner</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Partner Modal -->
<div class="modal fade" id="editPartnerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form id="editPartnerForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold">Edit Partner Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Full Name *</label>
                            <input type="text" name="name" id="editPartnerName" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Role / Title *</label>
                            <input type="text" name="role" id="editPartnerRole" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Experience</label>
                            <input type="text" name="experience" id="editPartnerExp" class="form-control rounded-3">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Upload New Photo</label>
                            <input type="file" name="photo_file" class="form-control rounded-3" accept="image/*">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Or Photo Path</label>
                            <input type="text" name="photo" id="editPartnerPhoto" class="form-control rounded-3">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Tags (Comma separated)</label>
                            <input type="text" name="tags_text" id="editPartnerTags" class="form-control rounded-3">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Biography Paragraphs (One per line)</label>
                            <textarea name="bios_text" id="editPartnerBios" class="form-control rounded-3" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Key Leadership Roles (Title | Organization per line)</label>
                            <textarea name="roles_text" id="editPartnerRoles" class="form-control rounded-3" rows="3"></textarea>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-muted">Education Title</label>
                            <input type="text" name="edu_title" id="editPartnerEduTitle" class="form-control rounded-3">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-muted">Education Details</label>
                            <input type="text" name="edu_desc" id="editPartnerEduDesc" class="form-control rounded-3">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold text-muted">Order</label>
                            <input type="number" name="sort_order" id="editPartnerSort" class="form-control rounded-3" min="0">
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="editPartnerActive" value="1">
                                <label class="form-check-label small fw-bold" for="editPartnerActive">Active</label>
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
    document.querySelectorAll('.edit-partner-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('editPartnerForm').action = this.dataset.action;
            document.getElementById('editPartnerName').value = this.dataset.name || '';
            document.getElementById('editPartnerRole').value = this.dataset.role || '';
            document.getElementById('editPartnerExp').value = this.dataset.experience || '';
            document.getElementById('editPartnerPhoto').value = this.dataset.photo || '';
            document.getElementById('editPartnerTags').value = this.dataset.tags || '';
            document.getElementById('editPartnerBios').value = this.dataset.bios || '';
            document.getElementById('editPartnerRoles').value = this.dataset.roles || '';
            document.getElementById('editPartnerEduTitle').value = this.dataset.eduTitle || '';
            document.getElementById('editPartnerEduDesc').value = this.dataset.eduDesc || '';
            document.getElementById('editPartnerSort').value = this.dataset.sort || 0;
            document.getElementById('editPartnerActive').checked = this.dataset.active === '1';
        });
    });
});
</script>
@endsection
