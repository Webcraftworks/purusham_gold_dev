@extends('layouts.frontend.app')

@section('title', 'Shop | Purusham Gold')

@section('content')

<style>
    .products-page {
        background: #050505;
        min-height: 70vh;
    }

    .products-intro {
        text-align: center;
    }

    .products-intro .section-subtitle {
        display: inline-block;
        color: #d4af37;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: .18em;
    }

    .products-intro .section-title {
        color: #f0cf70;
        font-weight: 800;
    }

    .products-intro p {
        color: #999;
        font-size: 13px;
    }

    /* Horizontal Filter */
    .products-filter-wrap {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 35px;
    }

    .products-filter-panel {
        width: 100%;
        display: flex;
        align-items: flex-end;
        justify-content: flex-end;
        gap: 14px;
        padding: 16px;
        border: 1px solid rgba(212, 175, 55, .18);
        border-radius: 8px;
        background: #0b0a09;
    }

    .products-filter-heading {
        margin-right: auto;
    }

    .products-filter-heading span {
        display: block;
        margin-bottom: 4px;
        color: #d4af37;
        font-size: 9px;
        font-weight: 900;
        letter-spacing: .16em;
    }

    .products-filter-heading h2 {
        margin: 0;
        color: #eeeeee;
        font-size: 16px;
        font-weight: 800;
    }

    .product-search {
        position: relative;
        width: 280px;
    }

    .product-search .form-control {
        height: 43px;
        padding-right: 42px;
        color: #eeeeee;
        background: #050505;
        border: 1px solid rgba(212, 175, 55, .22);
        border-radius: 5px;
        font-size: 12px;
    }

    .product-search .form-control::placeholder {
        color: #777;
    }

    .product-search .form-control:focus {
        color: #eeeeee;
        background: #050505;
        border-color: #d4af37;
        box-shadow: 0 0 0 .15rem rgba(212, 175, 55, .08);
    }

    .product-search i {
        position: absolute;
        top: 50%;
        right: 14px;
        transform: translateY(-50%);
        color: #d4af37;
        font-size: 14px;
        pointer-events: none;
    }

    .products-filter-sort {
        width: 190px;
    }

    .products-filter-label {
        display: block;
        margin-bottom: 6px;
        color: #999;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .products-filter-sort .form-select {
        height: 43px;
        color: #eeeeee;
        background-color: #050505;
        border: 1px solid rgba(212, 175, 55, .22);
        border-radius: 5px;
        font-size: 11px;
    }

    .products-filter-sort .form-select:focus {
        color: #eeeeee;
        background-color: #050505;
        border-color: #d4af37;
        box-shadow: 0 0 0 .15rem rgba(212, 175, 55, .08);
    }

    .products-filter-note {
        display: none;
    }

    #productsContainer {
        min-height: 300px;
    }

    #productsPagination {
        display: flex;
        justify-content: center;
    }

    @media (max-width: 767.98px) {

        .products-page {
            padding-top: 35px !important;
        }

        .products-intro {
            margin-bottom: 30px !important;
        }

        .products-intro .section-subtitle {
            font-size: 8px;
        }

        .products-intro .section-title {
            font-size: 27px;
        }

        .products-intro p {
            font-size: 11px;
        }

        .products-filter-wrap {
            margin-bottom: 25px;
        }

        .products-filter-panel {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            padding: 12px;
        }

        .products-filter-heading {
            grid-column: 1 / -1;
            margin-right: 0;
            padding-bottom: 3px;
        }

        .products-filter-heading span {
            font-size: 8px;
        }

        .products-filter-heading h2 {
            font-size: 14px;
        }

        .product-search {
            width: 100%;
        }

        .products-filter-sort {
            width: 100%;
        }

        .product-search .form-control,
        .products-filter-sort .form-select {
            height: 40px;
            font-size: 10px;
        }

        .products-filter-label {
            font-size: 8px;
        }
    }

    @media (max-width: 420px) {

        .products-filter-panel {
            grid-template-columns: 1fr;
        }

        .products-filter-heading {
            grid-column: auto;
        }

        .product-search,
        .products-filter-sort {
            width: 100%;
        }
    }
</style>
<style>
@media (max-width: 767.98px) {
    .products-page{padding-bottom:35px!important}
    .products-intro{margin-bottom:20px!important}.products-intro .section-title{font-size:22px;margin-top:8px!important}.products-intro p{font-size:11px;line-height:1.5}
    .products-filter-wrap{margin-bottom:18px}.products-filter-panel{gap:8px;padding:10px}.products-filter-heading h2{font-size:13px}.product-search .form-control,.products-filter-sort .form-select{height:36px;font-size:10px}
    #productsContainer{min-height:220px}
    #productsContainer .row{--bs-gutter-x:.65rem;--bs-gutter-y:.8rem}
    #productsContainer .product-card-image{height:auto;aspect-ratio:1 / 1;padding:8px}
    #productsContainer .product-card-image a{display:flex;align-items:center;justify-content:center}
    #productsContainer .product-card-img{padding:6px;object-fit:contain}
    #productsContainer .product-card-content{padding:12px 10px}
    #productsContainer .product-card-title{margin-bottom:6px;font-size:13px;line-height:1.3}
    #productsContainer .product-rating{font-size:11px;margin-bottom:6px}
    #productsContainer .product-card-price{margin-bottom:10px;font-size:15px;margin-top: 0}
    #productsContainer .product-view-btn{min-height:34px;padding:7px 6px;font-size:10px}
}
</style>
<!-- <div class="cover-image">
    <img src="{{ asset('assets/frontend/images/cover.jpg') }}" alt="Cover Image" class="img-fluid w-100">
</div> -->
<section class="products-page">

    <div class="container">

        {{-- Page Header --}}
        <div class="products-intro my-3">

            <span class="section-subtitle">
                PURUSHAM GOLD / THE COLLECTION
            </span>

            <h1 class="section-title mt-2">
                Shop Our Collection
            </h1>

            <p class="mb-0">
                Explore our premium collection crafted for the modern man.
            </p>

        </div>


        {{-- Search Results Filter --}}
        <div class="products-filter-wrap">

            <div class="products-filter-panel">

                <div class="products-filter-heading">

                    <span>REFINE</span>

                        <h2>
                            Search Products
                    </h2>

                        @if(request('search'))
                            <small class="text-muted">Showing results for: {{ request('search') }}</small>
                        @endif

                </div>


                <div class="product-search">

                    <input
                        type="text"
                        id="productSearch"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Search by product name or badge..."
                    >

                    <i class="bi bi-search"></i>

                </div>


                <div class="products-filter-sort">

                    <label
                        for="productSort"
                        class="products-filter-label"
                    >
                        Sort By
                    </label>

                    <select
                        id="productSort"
                        class="form-select"
                    >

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
        <div class="row">

            <div class="col-12">

                <div id="productsContainer">

                    <div class="text-center py-5">

                        <div class="spinner-border text-warning"></div>

                        <p class="mt-3 text-muted">
                            Loading products...
                        </p>

                    </div>

                </div>


                {{-- Pagination --}}
                <div
                    id="productsPagination"
                    class="mt-5"
                ></div>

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
    const initialSearch = @json(request('search', ''));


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
                search: $('#productSearch').val() || initialSearch,
                sort: $('#productSort').val(),
                page: page
            },

            success: function (response) {

                if (response.success) {

                    $('#productsContainer').html(
                        response.html
                    );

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

            let url = new URL(
                $(this).attr('href'),
                window.location.origin
            );

            let page = url.searchParams.get('page');

            loadProducts(page || 1);

        }
    );

});

</script>

@endpush
