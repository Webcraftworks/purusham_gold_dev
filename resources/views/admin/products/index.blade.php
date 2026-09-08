@extends('layouts.admin.app')

@section('title', 'Products | Admin Panel')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

        <div>
            <h2 class="mb-1">
                Products
            </h2>

            <p class="text-muted mb-0">
                Manage Purusham Gold products.
            </p>
        </div>

        @if(auth('admin')->user()?->hasPermission('products.add'))
        <a
            href="{{ route('admin.products.create') }}"
            class="btn btn-gold"
        >
            + Add Product
        </a>
        @endif

    </div>


    {{-- Search --}}
    <div class="admin-card mb-4">

        <div class="row g-3 align-items-center">

            <div class="col-12 col-md-8">

                <input
                    type="search"
                    id="productSearch"
                    class="form-control"
                    placeholder="Search product name or slug..."
                    autocomplete="off"
                >

            </div>

            <div class="col-12 col-md-4 text-md-end">

                <button
                    type="button"
                    id="clearProductSearch"
                    class="btn btn-outline-secondary"
                >
                    Clear
                </button>

            </div>

        </div>

    </div>


    {{-- Products --}}
    <div class="admin-card">

        <div
            id="productTableWrapper"
            class="table-responsive"
        >

            <div class="text-center py-5">
                Loading products...
            </div>

        </div>

        <div
            id="productPagination"
            class="mt-4"
        ></div>

    </div>

</div>

@endsection


@push('scripts')

<script>

$(document).ready(function () {

    loadProducts();

    let searchTimer;

    $('#productSearch').on('input', function () {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
            loadProducts(1);
        }, 350);

    });


    $('#clearProductSearch').on('click', function () {

        $('#productSearch').val('');

        loadProducts(1);

    });


    $(document).on('click', '#productPagination a', function (e) {

        e.preventDefault();

        const url = new URL($(this).attr('href'));

        const page = url.searchParams.get('page') || 1;

        loadProducts(page);

    });

});


function loadProducts(page = 1)
{
    const search = $('#productSearch').val();

    $('#productTableWrapper').html(`
        <div class="text-center py-5">
            Loading products...
        </div>
    `);

    $.ajax({

        url: "{{ route('admin.products.data') }}",

        type: "GET",

        data: {
            search: search,
            page: page
        },

        success: function (response) {

            if (!response.success) {

                showToast(
                    'error',
                    'Unable to load products.'
                );

                return;
            }

            $('#productTableWrapper')
                .html(response.html);

            $('#productPagination')
                .html(response.pagination);

        },

        error: function (xhr) {

            console.error(xhr.responseText);

            showToast(
                'error',
                'Unable to load products.'
            );

        }

    });
}


function deleteProduct(productId)
{
    if (!confirm('Are you sure you want to delete this product?')) {
        return;
    }

    $.ajax({

        url: "{{ url('/admin/products') }}/" + productId,

        type: "DELETE",

        data: {
            _token: "{{ csrf_token() }}"
        },

        success: function (response) {

            if (response.success) {

                showToast(
                    'success',
                    response.message
                );

                loadProducts();

            } else {

                showToast(
                    'error',
                    response.message ||
                    'Unable to delete product.'
                );

            }

        },

        error: function (xhr) {

            showToast(
                'error',
                xhr.responseJSON?.message ||
                'Unable to delete product.'
            );

        }

    });
}

</script>

@endpush
