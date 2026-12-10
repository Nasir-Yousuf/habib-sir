@extends('layouts.admin')

@section('title', 'Manage Categories')
@section('header_title', 'Tour Categories Taxonomy')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white mb-4">
    <div class="row g-3 align-items-center">
        <div class="col-12 col-lg-8">
            <form action="{{ route('admin.categories.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-12 col-sm-5">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Search categories..." value="{{ request('search') }}">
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
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-danger w-100 btn-touch">Reset</a>
                    </div>
                @endif
            </form>
        </div>
        <div class="col-12 col-lg-4 text-lg-end">
            <button type="button" class="btn btn-success rounded-pill px-4 w-100 w-lg-auto btn-touch" data-bs-toggle="modal" data-bs-target="#addCatModal">
                <i class="fas fa-plus me-1"></i> Add Category
            </button>
        </div>
    </div>
</div>

<!-- Tour Packages Navigation Order (Drag & Drop) -->
<div class="card border-0 shadow-sm rounded-4 bg-white mb-4" id="nav-order">
    <div class="card-header bg-white border-bottom p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="fw-bold mb-1 text-dark">
                <i class="fas fa-arrows-alt text-success me-2"></i> Tour Packages Dropdown Order
            </h5>
            <p class="small text-muted mb-0">
                Drag and drop rows (or use the <i class="fas fa-arrow-up"></i> <i class="fas fa-arrow-down"></i> buttons) to control the exact customer navigation menu sequence under <strong>Tour Packages</strong>.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span id="navOrderStatus" class="badge bg-light text-muted border px-3 py-2 rounded-pill">
                <i class="fas fa-check-circle text-success me-1"></i> Synced
            </span>
        </div>
    </div>

    <div class="card-body p-3 p-md-4">
        <div class="list-group">
            <div class="list-group-item d-flex align-items-center justify-content-between bg-light border rounded-top-3 py-2 px-3">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <span class="text-muted px-1" title="Pinned at top"><i class="fas fa-thumbtack"></i></span>
                    <span class="badge bg-dark rounded-pill">Top</span>
                    <span class="fw-bold text-dark text-truncate">All Tour Packages</span>
                    <span class="badge bg-secondary bg-opacity-10 text-secondary border d-none d-sm-inline">Always First</span>
                </div>
                <span class="small text-muted">Pinned</span>
            </div>
        </div>

        <ul id="navOrderList" class="list-group mt-1">
            @foreach($navOrderItems as $navItem)
                <li class="list-group-item d-flex align-items-center justify-content-between gap-2 py-2 px-3 nav-sort-item"
                    draggable="true"
                    data-token="{{ $navItem['token'] }}"
                    style="cursor: grab; transition: background-color 0.15s ease;">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <span class="drag-handle text-muted px-1" aria-hidden="true"><i class="fas fa-grip-vertical"></i></span>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill nav-pos-badge">{{ $loop->iteration }}</span>
                        <span class="fw-semibold text-dark text-truncate">{{ $navItem['name'] }}</span>
                        @if($navItem['type'] === 'tailor-made')
                            <span class="badge bg-info bg-opacity-10 text-info border border-info-subtle d-none d-sm-inline">Custom Page</span>
                        @else
                            <span class="small text-muted font-monospace d-none d-md-inline">{{ $navItem['slug'] }}</span>
                        @endif
                    </div>
                    <div class="d-flex align-items-center gap-1 flex-shrink-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 nav-move-up" title="Move Up" aria-label="Move {{ $navItem['name'] }} Up">
                            <i class="fas fa-arrow-up"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 nav-move-down" title="Move Down" aria-label="Move {{ $navItem['name'] }} Down">
                            <i class="fas fa-arrow-down"></i>
                        </button>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</div>

<!-- Desktop Categories Table (md and up) -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden d-none d-md-block">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase text-muted">
                <tr>
                    <th>Icon</th>
                    <th>Category Name</th>
                    <th>Slug</th>
                    <th>Sort Order</th>
                    <th>Tours Count</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($categories as $cat)
                    <tr>
                        <td style="width: 60px;">
                            <img src="{{ asset($cat->icon ?? 'assets/images/cat-specialized.webp') }}" alt="{{ $cat->name }}" width="35" height="35" class="rounded" loading="lazy">
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $cat->name }}</div>
                            <span class="text-muted">{{ Str::limit($cat->description, 60) }}</span>
                        </td>
                        <td><span class="text-muted font-monospace">{{ $cat->slug }}</span></td>
                        <td><span class="badge bg-light text-dark border">{{ $cat->sort_order }}</span></td>
                        <td><span class="fw-bold text-success">{{ $cat->tours_count }} Tours</span></td>
                        <td>
                            @if($cat->is_active)
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Active</span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <button type="button"
                                class="btn btn-sm btn-outline-primary rounded-pill me-1 edit-cat-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#editCatModal"
                                data-action="{{ route('admin.categories.update', $cat->id) }}"
                                data-name="{{ $cat->name }}"
                                data-icon="{{ $cat->icon }}"
                                data-sort="{{ $cat->sort_order }}"
                                data-description="{{ $cat->description }}"
                                data-active="{{ $cat->is_active ? '1' : '0' }}"
                                title="Edit Category">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this category?');">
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
                        <td colspan="7" class="text-center text-muted py-5">No categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3 border-top d-flex justify-content-center">
        {{ $categories->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Mobile Category Cards (< 768px) -->
<div class="d-md-none d-flex flex-column gap-3">
    @forelse($categories as $cat)
        <div class="admin-mobile-card">
            <div class="d-flex align-items-center gap-3 mb-2">
                <img src="{{ asset($cat->icon ?? 'assets/images/cat-specialized.webp') }}" alt="{{ $cat->name }}" width="44" height="44" class="rounded flex-shrink-0" loading="lazy">
                <div class="min-w-0 flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <h6 class="fw-bold text-dark mb-0 text-truncate">{{ $cat->name }}</h6>
                        @if($cat->is_active)
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill flex-shrink-0">Active</span>
                        @else
                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill flex-shrink-0">Inactive</span>
                        @endif
                    </div>
                    <div class="small text-muted font-monospace text-truncate">{{ $cat->slug }}</div>
                </div>
            </div>

            @if($cat->description)
                <p class="small text-muted mb-2">{{ Str::limit($cat->description, 90) }}</p>
            @endif

            <div class="d-flex justify-content-between align-items-center py-2 px-3 bg-light rounded-3 small mb-3">
                <span class="text-muted">Sort Order: <strong>{{ $cat->sort_order }}</strong></span>
                <span class="fw-bold text-success">{{ $cat->tours_count }} Tours</span>
            </div>

            <div class="d-flex gap-2">
                <button type="button"
                    class="btn btn-sm btn-outline-primary rounded-pill flex-grow-1 btn-touch edit-cat-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#editCatModal"
                    data-action="{{ route('admin.categories.update', $cat->id) }}"
                    data-name="{{ $cat->name }}"
                    data-icon="{{ $cat->icon }}"
                    data-sort="{{ $cat->sort_order }}"
                    data-description="{{ $cat->description }}"
                    data-active="{{ $cat->is_active ? '1' : '0' }}">
                    <i class="fas fa-edit me-1"></i> Edit
                </button>
                <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this category?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 btn-touch" title="Delete">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="admin-mobile-card text-center text-muted py-5">
            No categories found.
        </div>
    @endforelse

    @if($categories->hasPages())
        <div class="pt-2">
            {{ $categories->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCatModal" tabindex="-1" aria-labelledby="addCatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_modal_target" value="addCatModal">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold" id="addCatModalLabel">Add New Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Category Name *</label>
                        <input type="text" name="name" class="form-control rounded-3" placeholder="e.g. Wildlife Safari" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Upload Icon Image</label>
                        <input type="file" name="icon_file" class="form-control rounded-3" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Or Icon Asset Path</label>
                        <input type="text" name="icon" class="form-control rounded-3" value="assets/images/cat-specialized.webp">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control rounded-3" value="{{ $nextSortOrder ?? 0 }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Description</label>
                        <textarea name="description" class="form-control rounded-3" rows="3" placeholder="Short description..."></textarea>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="modalCatActive" value="1" checked>
                        <label class="form-check-label small fw-bold" for="modalCatActive">Active</label>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">Create Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCatModal" tabindex="-1" aria-labelledby="editCatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form id="editCatForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold" id="editCatModalLabel">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Category Name *</label>
                        <input type="text" name="name" id="editCatName" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Upload New Icon</label>
                        <input type="file" name="icon_file" class="form-control rounded-3" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Or Icon Asset Path</label>
                        <input type="text" name="icon" id="editCatIcon" class="form-control rounded-3">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Sort Order</label>
                        <input type="number" name="sort_order" id="editCatSort" class="form-control rounded-3">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Description</label>
                        <textarea name="description" id="editCatDescription" class="form-control rounded-3" rows="3"></textarea>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="editCatActive" value="1">
                        <label class="form-check-label small fw-bold" for="editCatActive">Active</label>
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
    document.querySelectorAll('.edit-cat-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('editCatForm').action = this.dataset.action;
            document.getElementById('editCatName').value = this.dataset.name || '';
            document.getElementById('editCatIcon').value = this.dataset.icon || '';
            document.getElementById('editCatSort').value = this.dataset.sort || 0;
            document.getElementById('editCatDescription').value = this.dataset.description || '';
            document.getElementById('editCatActive').checked = this.dataset.active === '1';
        });
    });

    const navList = document.getElementById('navOrderList');
    const statusBadge = document.getElementById('navOrderStatus');
    const reorderUrl = @json(route('admin.categories.reorder'));
    const csrfToken = @json(csrf_token());

    if (!navList) return;

    let draggedEl = null;

    function updateBadgesAndButtons() {
        const rows = Array.from(navList.querySelectorAll('.nav-sort-item'));
        rows.forEach((row, idx) => {
            const badge = row.querySelector('.nav-pos-badge');
            if (badge) badge.textContent = String(idx + 1);
            const upBtn = row.querySelector('.nav-move-up');
            const downBtn = row.querySelector('.nav-move-down');
            if (upBtn) upBtn.disabled = idx === 0;
            if (downBtn) downBtn.disabled = idx === rows.length - 1;
        });
    }

    async function persistNavOrder() {
        const items = Array.from(navList.querySelectorAll('.nav-sort-item'))
            .map(row => row.dataset.token)
            .filter(Boolean);

        if (statusBadge) {
            statusBadge.className = 'badge bg-warning bg-opacity-25 text-dark border px-3 py-2 rounded-pill';
            statusBadge.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Saving...';
        }

        try {
            const res = await fetch(reorderUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ items }),
            });

            if (!res.ok) throw new Error('Save failed');

            if (statusBadge) {
                statusBadge.className = 'badge bg-success bg-opacity-10 text-success border border-success-subtle px-3 py-2 rounded-pill';
                statusBadge.innerHTML = '<i class="fas fa-check-circle me-1"></i> Saved &amp; Live';
            }
        } catch (err) {
            if (statusBadge) {
                statusBadge.className = 'badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-3 py-2 rounded-pill';
                statusBadge.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i> Save Failed';
            }
        }
    }

    navList.addEventListener('click', function (e) {
        const upBtn = e.target.closest('.nav-move-up');
        const downBtn = e.target.closest('.nav-move-down');
        if (!upBtn && !downBtn) return;

        const row = e.target.closest('.nav-sort-item');
        if (!row) return;

        if (upBtn && row.previousElementSibling) {
            navList.insertBefore(row, row.previousElementSibling);
        } else if (downBtn && row.nextElementSibling) {
            navList.insertBefore(row.nextElementSibling, row);
        } else {
            return;
        }

        updateBadgesAndButtons();
        persistNavOrder();
    });

    navList.addEventListener('dragstart', function (e) {
        const row = e.target.closest('.nav-sort-item');
        if (!row) return;
        draggedEl = row;
        row.classList.add('opacity-50', 'bg-light');
        if (e.dataTransfer) {
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', row.dataset.token || '');
        }
    });

    navList.addEventListener('dragover', function (e) {
        e.preventDefault();
        const target = e.target.closest('.nav-sort-item');
        if (!target || !draggedEl || target === draggedEl) return;

        const rect = target.getBoundingClientRect();
        const after = (e.clientY - rect.top) > (rect.height / 2);
        if (after) {
            navList.insertBefore(draggedEl, target.nextElementSibling);
        } else {
            navList.insertBefore(draggedEl, target);
        }
    });

    navList.addEventListener('dragend', function () {
        if (draggedEl) {
            draggedEl.classList.remove('opacity-50', 'bg-light');
            draggedEl = null;
            updateBadgesAndButtons();
            persistNavOrder();
        }
    });

    updateBadgesAndButtons();
});
</script>
@endsection
