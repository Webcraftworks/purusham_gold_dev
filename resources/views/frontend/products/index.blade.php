@extends('layouts.frontend.app')

@section('title', 'Shop | Purusham Gold')

@section('content')

<section class="products-page py-5">

    <div class="container">

        {{-- Page Header --}}
        <div class="text-center mb-5">
            <span class="section-subtitle">PURUSHAM GOLD</span>

            <h1 class="section-title mt-2">
                Shop Our Collection
            </h1>

            <p class="text-muted">
                Explore our premium collection crafted for the modern man.
            </p>
        </div>


        {{-- Search / Sort --}}
        <div class="products-toolbar mb-4">

            <div class="row g-3 align-items-center">

                <div class="col-lg-6">

                    <div class="product-search">
                        <input
                            type="text"
                            id="productSearch"
                            class="form-control"
                            placeholder="Search products..."
                        >

                        <i class="bi bi-search"></i>
                    </div>

                </div>


                <div class="col-lg-3 ms-lg-auto">

                    <select id="productSort" class="form-select">

                        <option value="latest">
                            Newest
                        </option>

                        <option value="price_low">
                            Price: Low to High
                        </option>

                        <option value="price_high">
                            Price: High to Low
                        </option>

                        <option value="oldest">
                            Oldest
                        </option>

                    </select>

                </div>

            </div>

        </div>


        {{-- Products --}}
        <div id="productsContainer">

            <div class="text-center py-5">
                <div class="spinner-border text-warning"></div>
                <p class="mt-3 text-muted">
                    Loading products...
                </p>
            </div>

        </div>


        {{-- Pagination --}}
        <div id="productsPagination" class="mt-5"></div>

    </div>

</section>

@endsection



@push('scripts')

<script>

$(document).ready(function () {

    let currentPage = 1;
    let searchTimer = null;


    function loadProducts(page = 1) {

        currentPage = page;

        $('#productsContainer').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-warning"></div>
                <p class="mt-3 text-muted">
                    Loading products...
                </p>
            </div>
        `);

        $.ajax({

            url: "{{ route('products.data') }}",

            type: "GET",

            data: {
                search: $('#productSearch').val(),
                sort: $('#productSort').val(),
                page: page
            },

            success: function (response) {

                if (response.success) {

                    $('#productsContainer').html(response.html);

                    $('#productsPagination').html(
                        response.pagination
                    );

                } else {

                    $('#productsContainer').html(`
                        <div class="text-center py-5">
                            <p class="text-muted">
                                Unable to load products.
                            </p>
                        </div>
                    `);

                }

            },

            error: function () {

                $('#productsContainer').html(`
                    <div class="text-center py-5">
                        <p class="text-danger">
                            Something went wrong while loading products.
                        </p>
                    </div>
                `);

            }

        });

    }


    // Initial Load
    loadProducts();


    // Search
    $('#productSearch').on('keyup', function () {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {

            loadProducts(1);

        }, 400);

    });


    // Sort
    $('#productSort').on('change', function () {

        loadProducts(1);

    });


    // AJAX Pagination
    $(document).on(
        'click',
        '#productsPagination .pagination a',
        function (e) {

            e.preventDefault();

            let url = new URL($(this).attr('href'));

            let page = url.searchParams.get('page');

            loadProducts(page || 1);

        }
    );

});

</script>

@endpush