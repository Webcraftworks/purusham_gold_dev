@extends('layouts.frontend.app')

@section('title', __('Shop | Purusham Gold'))

@section('content')

<div class="pdp home shop">
    <div class="container">

        <div class="page-intro">
            <h1>{{ __('Our products') }}</h1>
            <p>{{ __('Choose a product and tap the WhatsApp button to order.') }}</p>
        </div>

        {{-- Search and sorting only help once there are several products --}}
        @if($products->total() > 3 || filled($search))
            <div class="shop-tools">
                <div>
                    <label for="productSearch">{{ __('Search') }}</label>
                    <input type="search" id="productSearch" value="{{ $search }}" placeholder="{{ __('Product name') }}">
                </div>
                <div>
                    <label for="productSort">{{ __('Sort by') }}</label>
                    <select id="productSort">
                        <option value="latest">{{ __('Newest') }}</option>
                        <option value="price_low">{{ __('Price: low to high') }}</option>
                        <option value="price_high">{{ __('Price: high to low') }}</option>
                    </select>
                </div>
            </div>
        @endif

        <div id="productsContainer" aria-live="polite">
            @include('frontend.products.partials.cards')
        </div>

        <div id="productsPagination">
            @include('frontend.products.partials.pagination')
        </div>

    </div>
</div>

@endsection

@push('styles')
@foreach(['product', 'home'] as $sheet)
<link rel="stylesheet" href="{{ asset("assets/frontend/css/{$sheet}.css") }}?v={{ filemtime(public_path("assets/frontend/css/{$sheet}.css")) }}">
@endforeach
@endpush

@push('scripts')
<script>
$(document).ready(function () {
    const container = $('#productsContainer');
    let searchTimer = null;
    let request = null;

    function loadProducts(page) {
        request?.abort();
        container.addClass('is-loading');

        request = $.ajax({
            url: "{{ route('products.data') }}",
            data: {
                search: $('#productSearch').val(),
                sort: $('#productSort').val(),
                page: page
            }
        }).done(function (response) {
            container.html(response.html);
            $('#productsPagination').html(response.pagination);
            container.removeClass('is-loading');
        }).fail(function (xhr) {
            if (xhr.statusText === 'abort') {
                return;
            }

            container.removeClass('is-loading');
            showToast('error', @json(__('Products could not be loaded. Please try again.')));
        });
    }

    $('#productSearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadProducts(1), 400);
    });

    $('#productSort').on('change', () => loadProducts(1));

    $('#productsPagination').on('click', 'a', function (event) {
        event.preventDefault();
        loadProducts(new URL(this.href, window.location.origin).searchParams.get('page') || 1);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});
</script>
@endpush
