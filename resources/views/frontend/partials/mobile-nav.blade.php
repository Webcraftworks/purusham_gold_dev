<div class="mobile-bottom-nav d-lg-none">

    {{-- Home --}}
    <a href="{{ route('home') }}">
        <span class="nav-icon">⌂</span>
        <small>Home</small>
    </a>

    {{-- Shop --}}
   <a href="{{ route('products.index') }}" class="btn btn-gold">
        <span class="nav-icon">🛍</span>
        <small>Shop</small>
    </a>

    {{-- Cart --}}
    <a href="{{ route('cart.index') }}" class="mobile-cart-link position-relative">

        <span class="nav-icon">🛒</span>
        <small>Cart</small>

        <span class="mobile-cart-count cart-count"
              style="{{ ($cartCount ?? 0) > 0 ? '' : 'display:none;' }}">
            {{ $cartCount ?? 0 }}
        </span>

    </a>

    {{-- Account --}}
    <a href="{{ route('account.dashboard') }}">
        <span class="nav-icon">👤</span>
        <small>Account</small>
    </a>

</div>