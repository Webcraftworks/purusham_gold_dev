{{-- Needs $product. Optional: $variant, $class, $id --}}
@php $soldOut = \App\Support\WhatsAppOrder::isSoldOut($product); @endphp
@if($product->status === 'coming_soon')
    <button type="button" class="btn btn-outline-gold {{ $class ?? '' }}" disabled>
        <i class="bi bi-clock"></i>
        Coming Soon
    </button>
@else
    <a
        href="{{ \App\Support\WhatsAppOrder::productUrl($product, $variant ?? null) }}"
        target="_blank"
        rel="noopener"
        class="btn btn-whatsapp {{ $class ?? '' }}"
        onclick="event.stopPropagation()"
    >
        <i class="bi bi-whatsapp"></i>
        {{ $soldOut ? 'Ask on WhatsApp' : 'Order on WhatsApp' }}
    </a>
@endif
