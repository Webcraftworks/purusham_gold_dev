@extends('layouts.frontend.app')

@section('title', 'Shop | Purusham Gold')

@section('content')

<section class="products-page py-5">

    <div class="container">

        {{-- Page Header --}}
        <div class="products-intro mb-5">
            <span class="section-subtitle">PURUSHAM GOLD / THE COLLECTION</span>

            <h1 class="section-title mt-2">
                Shop Our Collection
            </h1>

            <p class="text-muted mb-0">
                Explore our premium collection crafted for the modern man.
            </p>
        </div>


        <div class="row g-4 align-items-start">

            {{-- Filters --}}
            <aside class="col-12 col-lg-3">

                <div class="products-filter-panel">

                    <div class="products-filter-heading">
                        <span>REFINE</span>
                        <h2>Find Your Product</h2>
                    </div>

                    <div class="product-search">
                        <input
                            type="text"
                            id="productSearch"
                            class="form-control"
                            placeholder="Search products..."
                        >

                        <i class="bi bi-search"></i>
                    </div>

                    <label for="productSort" class="products-filter-label">
                        Sort By
                    </label>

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

                    <div class="products-filter-note">
                        <i class="bi bi-shield-check"></i>
                        Premium quality, carefully selected for everyday wellness.
                    </div>
                </div>

            </aside>

            {{-- Products --}}
            <div class="col-12 col-lg-9">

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

        </div>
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
