@extends('layouts.admin.app')

@section('title', 'Subscribers | Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Subscribers</h2>
            <p class="text-muted mb-0">View email addresses subscribed to the newsletter.</p>
        </div>
        <span class="admin-page-count" id="subscriberTotal">Loading subscribers...</span>
    </div>

    <div class="admin-card mb-4">
        <form id="subscriberSearchForm">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-10">
                    <label for="subscriberSearch" class="form-label">Search Subscribers</label>
                    <input type="search" id="subscriberSearch" name="search" class="form-control" placeholder="Search by email...">
                </div>
                <div class="col-12 col-md-2 d-flex justify-content-md-end">
                    <a href="{{ route('admin.subscribers.index') }}" id="clearSubscriberSearch" class="btn btn-outline-light">Clear</a>
                </div>
            </div>
        </form>
    </div>

    <div class="admin-card">
        <div id="subscriberTableWrapper">
            <div class="text-center py-5">Loading subscribers...</div>
        </div>
        <div id="subscriberPagination" class="mt-4"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    let searchTimer;
    loadSubscribers();

    $('#subscriberSearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () { loadSubscribers(1); }, 350);
    });

    $('#subscriberSearchForm').on('submit', function (event) {
        event.preventDefault();
        loadSubscribers(1);
    });

    $('#clearSubscriberSearch').on('click', function () {
        $('#subscriberSearch').val('');
        loadSubscribers(1);
    });

    $(document).on('click', '#subscriberPagination a', function (event) {
        event.preventDefault();
        const url = new URL($(this).attr('href'));
        loadSubscribers(url.searchParams.get('page') || 1);
    });
});

function loadSubscribers(page = 1) {
    $('#subscriberTableWrapper').html('<div class="text-center py-5">Loading subscribers...</div>');

    $.ajax({
        url: "{{ route('admin.subscribers.data') }}",
        type: 'GET',
        data: {
            search: $('#subscriberSearch').val(),
            page: page
        },
        success: function (response) {
            if (!response.success) {
                showToast('error', 'Unable to load subscribers.');
                return;
            }

            $('#subscriberTableWrapper').html(response.html);
            $('#subscriberPagination').html(response.pagination);
            $('#subscriberTotal').text(response.total + ' total subscribers');
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            showToast('error', 'Unable to load subscribers.');
        }
    });
}
</script>
@endpush
