@extends('layouts.admin.app')

@section('title', 'Product Badge Master | Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Product Badge Master</h2>
            <p class="text-muted mb-0">These badges are available in the product add/edit form.</p>
        </div>

        <a href="{{ route('admin.products.index') }}" class="btn btn-gold">
            <i class="bi bi-box-seam"></i> Products
        </a>
    </div>

    <div class="admin-card">
        <form id="addBadgeForm" method="POST" action="{{ route('admin.product-badges.store') }}" class="row g-3 align-items-end mb-4">
            @csrf
            <div class="col-12 col-md-8">
                <label for="badgeLabel" class="form-label">Add New Badge</label>
                <input type="text" id="badgeLabel" name="label" class="form-control" placeholder="e.g. New Arrival" maxlength="50" required>
            </div>
            <div class="col-12 col-md-4">
                <button type="submit" class="btn btn-gold w-100">
                    <i class="bi bi-plus-lg"></i> Add Badge
                </button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Badge Name</th>
                        <th>Value</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($badges as $value => $label)
                        <tr>
                            <td>
                                <span class="product-master-badge">{{ $label }}</span>
                            </td>
                            <td><code>{{ $value }}</code></td>
                            <td>
                                <span class="badge bg-success">Available</span>
                                <form method="POST" action="{{ route('admin.product-badges.destroy', $value) }}" class="d-inline ms-2 remove-badge-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove badge" aria-label="Remove badge">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">No product badges configured.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.product-master-badge {
    display: inline-block;
    padding: 6px 10px;
    color: #080808;
    background: #d4af37;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .06em;
}
</style>
@endpush

@push('scripts')
<script>
$(function () {
    $('#addBadgeForm').on('submit', function (event) {
        event.preventDefault();

        const form = $(this);
        const button = form.find('button[type="submit"]');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            headers: { Accept: 'application/json' },
            dataType: 'json',
            beforeSend: function () {
                button.prop('disabled', true);
            },
            success: function (response) {
                showToast(response.success ? 'success' : 'error', response.message);
                if (response.success) {
                    window.location.reload();
                }
            },
            error: function (xhr) {
                showToast('error', xhr.responseJSON?.message || Object.values(xhr.responseJSON?.errors || {}).flat().join('<br>') || 'Unable to add badge.');
            },
            complete: function () {
                button.prop('disabled', false);
            }
        });
    });

    $('.remove-badge-form').on('submit', function (event) {
        event.preventDefault();

        const form = $(this);
        const button = form.find('button[type="submit"]');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            headers: { Accept: 'application/json' },
            dataType: 'json',
            beforeSend: function () {
                button.prop('disabled', true);
            },
            success: function (response) {
                showToast(response.success ? 'success' : 'error', response.message);
                if (response.success) {
                    window.location.reload();
                }
            },
            error: function (xhr) {
                showToast('error', xhr.responseJSON?.message || 'Unable to remove badge.');
                button.prop('disabled', false);
            }
        });
    });
});
</script>
@endpush
