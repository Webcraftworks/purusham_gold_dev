@extends('layouts.admin.app')

@section('title', 'Settings | Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="mb-1">Settings</h2>
        <p class="text-muted mb-0">Manage the WhatsApp order number and announcement bar.</p>
    </div>

    <div class="admin-card mb-4">
        <form id="whatsappForm">
            @csrf
            <label for="whatsapp_number" class="form-label">WhatsApp Order Number</label>
            <input
                id="whatsapp_number"
                name="whatsapp_number"
                type="tel"
                class="form-control"
                value="{{ $whatsappNumber }}"
                required
            >
            <small class="d-block text-muted mt-2">Every "Order on WhatsApp" button on the website opens a chat with this number.</small>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-gold" id="saveWhatsappBtn">
                    <i class="bi bi-check2"></i> Save Number
                </button>
            </div>
        </form>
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
                placeholder="Free shipping on orders above Rs. 999&#10;Order easily on WhatsApp"
            >{{ $announcement }}</textarea>
            <small class="d-block text-muted mt-2">Write one message per line. The bar will scroll from left to right.</small>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-gold" id="saveAnnouncementBtn">
                    <i class="bi bi-check2"></i> Save Announcements
                </button>
            </div>
        </form>
    </div>

    <div class="admin-card mt-4">
        <h5 class="mb-3">Order Notifications</h5>
        <p class="text-muted">Customer receives the order email and WhatsApp notification. Active admins receive the same notification privately.</p>
        <form id="notificationForm">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="wati_endpoint" class="form-label">WATI API Endpoint</label>
                    <input id="wati_endpoint" name="wati_endpoint" class="form-control" value="{{ $notificationSettings['wati_endpoint'] ?? '' }}" placeholder="https://live-mt-server.wati.io/.../api/v1">
                </div>
                <div class="col-md-6">
                    <label for="wati_template" class="form-label">WATI Template Name</label>
                    <input id="wati_template" name="wati_template" class="form-control" value="{{ $notificationSettings['wati_template'] ?? 'order_confirmation' }}">
                </div>
                <div class="col-12">
                    <label for="wati_token" class="form-label">WATI Bearer Token</label>
                    <input id="wati_token" name="wati_token" type="password" class="form-control" value="{{ $notificationSettings['wati_token'] ?? '' }}" autocomplete="new-password">
                </div>
            </div>
            <hr class="my-4">
            <h6>Admin Recipients</h6>
            @foreach($admins as $admin)
                <div class="row g-3 align-items-center mb-2">
                    <div class="col-md-5"><strong>{{ $admin->name }}</strong><br><small>{{ $admin->email }}</small></div>
                    <div class="col-md-7"><input name="admins[{{ $loop->index }}][id]" type="hidden" value="{{ $admin->id }}"><input name="admins[{{ $loop->index }}][phone]" class="form-control" value="{{ $admin->phone }}" placeholder="WhatsApp number with country code"></div>
                </div>
            @endforeach
            <div class="text-end mt-3"><button type="submit" class="btn btn-gold" id="saveNotificationBtn">Save Notification Settings</button></div>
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

$('#whatsappForm').on('submit', function (e) {
    e.preventDefault();
    const button = $('#saveWhatsappBtn');
    button.prop('disabled', true);
    $.ajax({
        url: "{{ route('admin.settings.whatsapp.update') }}",
        type: 'POST',
        data: $(this).serialize(),
        success: response => showToast(response.success ? 'success' : 'error', response.message),
        error: xhr => showToast('error', xhr.responseJSON?.message || 'Unable to save WhatsApp number.'),
        complete: () => button.prop('disabled', false)
    });
});

$('#notificationForm').on('submit', function (e) {
    e.preventDefault();
    const button = $('#saveNotificationBtn');
    button.prop('disabled', true).text('Saving...');
    $.ajax({
        url: "{{ route('admin.settings.notifications.update') }}",
        type: 'POST',
        data: $(this).serialize(),
        success: response => showToast(response.success ? 'success' : 'error', response.message),
        error: xhr => showToast('error', xhr.responseJSON?.message || 'Unable to save notification settings.'),
        complete: () => button.prop('disabled', false).text('Save Notification Settings')
    });
});
</script>
@endpush