@if($products->count())
    <div class="home-products {{ $products->total() === 1 ? 'is-single' : '' }}">
        @foreach($products as $product)
            @include('frontend.products.partials.card', ['product' => $product])
        @endforeach
    </div>
@else
    <div class="shop-empty">
        <h2>{{ __('No products found') }}</h2>
        <p>{{ __('Try another word, or ask us on WhatsApp.') }}</p>
        <a href="{{ \App\Support\WhatsAppOrder::url('Hi Purusham Gold, I am looking for a product.') }}" target="_blank" rel="noopener" class="btn btn-whatsapp">
            <i class="bi bi-whatsapp"></i> {{ __('Ask on WhatsApp') }}
        </a>
    </div>
@endif
