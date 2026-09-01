@extends('layouts.admin.app')

@section('title', 'Dashboard | Admin Panel')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Dashboard</h2>
            <p class="text-muted mb-0">
                Welcome to Purusham Gold Admin Panel.
            </p>
        </div>
    </div>


    <div class="row g-4">

        <div class="col-6 col-xl-3">
            <div class="admin-stat-card">
                <span>Products</span>
                <h3 id="statProducts">0</h3>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="admin-stat-card">
                <span>Orders</span>
                <h3 id="statOrders">0</h3>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="admin-stat-card">
                <span>Customers</span>
                <h3 id="statCustomers">0</h3>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="admin-stat-card">
                <span>Enquiries</span>
                <h3 id="statEnquiries">0</h3>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="admin-stat-card">
                <span>Reviews</span>
                <h3 id="statReviews">0</h3>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="admin-stat-card">
                <span>Blogs</span>
                <h3 id="statBlogs">0</h3>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="admin-stat-card">
                <span>Pending Orders</span>
                <h3 id="statPendingOrders">0</h3>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="admin-stat-card">
                <span>Pending Reviews</span>
                <h3 id="statPendingReviews">0</h3>
            </div>
        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>

$(document).ready(function () {

    loadDashboardStats();

});


function loadDashboardStats()
{
    $.ajax({

        url: "{{ route('admin.dashboard.stats') }}",

        type: "GET",

        success: function (response) {

            if (!response.success) {
                return;
            }

            const data = response.data;

            $('#statProducts').text(data.products);
            $('#statOrders').text(data.orders);
            $('#statCustomers').text(data.customers);
            $('#statEnquiries').text(data.enquiries);
            $('#statReviews').text(data.reviews);
            $('#statBlogs').text(data.blogs);
            $('#statPendingOrders').text(data.pending_orders);
            $('#statPendingReviews').text(data.pending_reviews);

        },

        error: function () {

            showToast(
                'error',
                'Unable to load dashboard statistics.'
            );

        }

    });
}

</script>

@endpush