@extends('layouts.admin')

@section('title', 'Manage FAQs')
@section('header_title', 'Frequently Asked Questions')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white mb-4">
    <div class="row g-3 align-items-center">
        <div class="col-12 col-lg-8">
            <form action="{{ route('admin.faqs.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-12 col-sm-5">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Search FAQs..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-outline-secondary" aria-label="Search"><i class="fas fa-search"></i></button>
                    </div>
                </div>
                <div class="col-8 col-sm-4">
                    <select name="is_active" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Hidden</option>
                    </select>
                </div>
                @if(request()->anyFilled(['search', 'is_active']))
                    <div class="col-4 col-sm-3">
                        <a href="{{ route('admin.faqs.index') }}" class="btn btn-sm btn-outline-danger w-100 btn-touch">Reset</a>
                    </div>
                @endif
            </form>
        </div>
        <div class="col-12 col-lg-4 text-lg-end">
            <button type="button" class="btn btn-success rounded-pill px-4 w-100 w-lg-auto btn-touch" data-bs-toggle="modal" data-bs-target="#addFaqModal">
                <i class="fas fa-plus me-1"></i> Add FAQ
            </button>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden d-none d-md-block">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase text-muted">
                <tr>
                    <th>Order</th>
                    <th>Question &amp; Answer</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($faqs as $faq)
                    <tr>
                        <td><span class="badge bg-light text-dark border">{{ $faq->sort_order }}</span></td>
                        <td>
                            <div class="fw-bold text-dark">{{ $faq->question }}</div>
                            <span class="text-muted">{{ Str::limit($faq->answer, 110) }}</span>
                        </td>
                        <td>
                            @if($faq->is_active)
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Active</span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">Hidden</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <button type="button"
                                class="btn btn-sm btn-outline-primary rounded-pill me-1 edit-faq-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#editFaqModal"
                                data-action="{{ route('admin.faqs.update', $faq->id) }}"
                                data-question="{{ $faq->question }}"
                                data-answer="{{ $faq->answer }}"
                                data-sort="{{ $faq->sort_order }}"
                                data-active="{{ $faq->is_active ? '1' : '0' }}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.faqs.destroy', $faq->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this FAQ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-5">No FAQs found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top d-flex justify-content-center">{{ $faqs->links('pagination::bootstrap-5') }}</div>
</div>

<!-- Mobile FAQ Cards (< 768px) -->
<div class="d-md-none d-flex flex-column gap-3">
    @forelse($faqs as $faq)
        <div class="admin-mobile-card">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                <h6 class="fw-bold text-dark mb-0">{{ $faq->question }}</h6>
                @if($faq->is_active)
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill flex-shrink-0">Active</span>
                @else
                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill flex-shrink-0">Hidden</span>
                @endif
            </div>
            <p class="small text-muted mb-2">{{ Str::limit($faq->answer, 110) }}</p>
            <div class="d-flex gap-2">
                <button type="button"
                    class="btn btn-sm btn-outline-primary rounded-pill flex-grow-1 btn-touch edit-faq-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#editFaqModal"
                    data-action="{{ route('admin.faqs.update', $faq->id) }}"
                    data-question="{{ $faq->question }}"
                    data-answer="{{ $faq->answer }}"
                    data-sort="{{ $faq->sort_order }}"
                    data-active="{{ $faq->is_active ? '1' : '0' }}">
                    <i class="fas fa-edit me-1"></i> Edit
                </button>
                <form action="{{ route('admin.faqs.destroy', $faq->id) }}" method="POST" onsubmit="return confirm('Delete this FAQ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 btn-touch"><i class="fas fa-trash-alt"></i></button>
                </form>
            </div>
        </div>
    @empty
        <div class="admin-mobile-card text-center text-muted py-5">No FAQs found.</div>
    @endforelse
    @if($faqs->hasPages())
        <div class="pt-2 d-flex justify-content-center">{{ $faqs->links('pagination::bootstrap-5') }}</div>
    @endif
</div>

<!-- Add FAQ Modal -->
<div class="modal fade" id="addFaqModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="{{ route('admin.faqs.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_modal_target" value="addFaqModal">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold">Add FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Question *</label>
                        <input type="text" name="question" class="form-control rounded-3" value="{{ old('question') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Answer *</label>
                        <textarea name="answer" class="form-control rounded-3" rows="4" required>{{ old('answer') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control rounded-3" value="0" min="0">
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="addFaqActive" value="1" checked>
                        <label class="form-check-label small fw-bold" for="addFaqActive">Active</label>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">Add FAQ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit FAQ Modal -->
<div class="modal fade" id="editFaqModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form id="editFaqForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold">Edit FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Question *</label>
                        <input type="text" name="question" id="editFaqQ" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Answer *</label>
                        <textarea name="answer" id="editFaqA" class="form-control rounded-3" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Sort Order</label>
                        <input type="number" name="sort_order" id="editFaqSort" class="form-control rounded-3" min="0">
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="editFaqActive" value="1">
                        <label class="form-check-label small fw-bold" for="editFaqActive">Active</label>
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
    document.querySelectorAll('.edit-faq-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('editFaqForm').action = this.dataset.action;
            document.getElementById('editFaqQ').value = this.dataset.question || '';
            document.getElementById('editFaqA').value = this.dataset.answer || '';
            document.getElementById('editFaqSort').value = this.dataset.sort || 0;
            document.getElementById('editFaqActive').checked = this.dataset.active === '1';
        });
    });
});
</script>
@endsection
