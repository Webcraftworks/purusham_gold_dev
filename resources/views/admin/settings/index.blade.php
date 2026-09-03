@extends('layouts.admin.app')

@section('title', 'Settings | Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="mb-1">Settings</h2>
        <p class="text-muted mb-0">Manage the announcement bar shown on the website.</p>
    </div>

    <div class="admin-card">
        <form id="announcementForm">
            @csrf
            <label for="announcement" class="form-label">Announcement Messages</label>
            <textarea
                id="announcement"
                name="announcement"
                class="form-control"
                rows="6"
                placeholder="Free shipping on orders above Rs. 999&#10;Use coupon GOLD10 for 10% off"
            >{{ $announcement }}</textarea>
            <small class="d-block text-muted mt-2">Write one message per line. The bar will scroll from left to right.</small>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-gold" id="saveAnnouncementBtn">
                    <i class="bi bi-check2"></i> Save Announcements
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$('#announcementForm').on('submit', function (e) {
    e.preventDefault();

    const button = $('#saveAnnouncementBtn');
    button.prop('disabled', true).text('Saving...');

    $.ajax({
        url: "{{ route('admin.settings.announcement.update') }}",
        type: 'POST',
        data: $(this).serialize(),
        success: function (response) {
            showToast(response.success ? 'success' : 'error', response.message);
        },
        error: function (xhr) {
            showToast('error', xhr.responseJSON?.message || 'Unable to save announcements.');
        },
        complete: function () {
            button.prop('disabled', false).html('<i class="bi bi-check2"></i> Save Announcements');
        }
    });
});
</script>
@endpush