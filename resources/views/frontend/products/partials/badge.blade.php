@if($product->badge_label)
    <span class="{{ $class ?? 'product-badge custom-product-badge' }}">
        {{ $product->badge_label }}
    </span>
@endif
