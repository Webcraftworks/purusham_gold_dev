<style>
   .badge, .product-badge {margin-top: 10px !important;}
</style>
<style>
.nav-shop-cta{border:1px solid rgba(212,175,55,.55);color:var(--pg-gold)!important;padding-right:14px!important;padding-left:14px!important}.nav-shop-cta:hover{background:var(--pg-gold);color:#080808!important}
.header-search-toggle{display:inline-grid;place-items:center;width:38px;height:38px;margin:0 6px;padding:0;border:1px solid rgba(212,175,55,.42);border-radius:50%;color:#d4af37;background:rgba(212,175,55,.06);transition:background .2s ease,border-color .2s ease,transform .2s ease}
.header-search-toggle:hover,.header-search-toggle[aria-expanded="true"]{border-color:#d4af37;color:#080808;background:#d4af37;transform:translateY(-1px)}
.header-search-panel{display:none;padding:14px 0;border-top:1px solid rgba(212,175,55,.16);background:linear-gradient(180deg,#11100d,#080808);box-shadow:0 12px 24px rgba(0,0,0,.28)}
.header-search-panel.is-open{display:block}
.header-product-search{display:flex;max-width:620px;margin:0 auto;padding:0 16px}
.header-product-search input{width:100%;height:46px;padding:0 16px;color:#eee;background:#050505;border:1px solid rgba(212,175,55,.5);border-right:0;border-radius:6px 0 0 6px;font-size:13px;box-shadow:inset 0 0 18px rgba(212,175,55,.04)}
.header-product-search input::placeholder{color:#888}
.header-product-search input:focus{outline:none;border-color:#d4af37;box-shadow:0 0 0 .15rem rgba(212,175,55,.1)}
.header-product-search button{width:52px;height:46px;padding:0;border:1px solid #d4af37;border-radius:0 6px 6px 0;color:#080808;background:#d4af37;font-size:16px}
@media (max-width: 991.98px){.header-search-toggle{margin-right:10px}.header-search-panel{padding:12px 0}.header-product-search{max-width:none}.header-product-search input,.header-product-search button{height:44px}}
</style>
<header class="site-header">

    <nav class="navbar navbar-expand-lg navbar-dark">

        <div class="container">

            {{-- Logo --}}
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('assets/frontend/images/logo.png') }}"
                     alt="Purusham Gold"
                     class="site-logo">
            </a>


            {{-- MOBILE ACTIONS --}}
            <div class="mobile-header-actions d-lg-none">

                {{-- Mobile Cart --}}
                <a href="{{ route('cart.index') }}"
                   class="mobile-header-cart position-relative"
                   aria-label="Shopping Cart">

                    <i class="bi bi-cart3"></i>

                    <span
                        class="mobile-header-cart-count cart-count"
                        style="{{ ($cartCount ?? 0) > 0 ? '' : 'display:none;' }}"
                    >
                        {{ $cartCount ?? 0 }}
                    </span>

                </a>

                <button
                    type="button"
                    class="header-search-toggle d-lg-none"
                    aria-label="Open product search"
                    aria-expanded="false"
                >
                    <i class="bi bi-search"></i>
                </button>


                {{-- Mobile Menu --}}
                <button class="navbar-toggler"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#mainNavbar"
                        aria-controls="mainNavbar"
                        aria-expanded="false"
                        aria-label="Toggle navigation">

                    <i class="bi bi-list"></i>

                </button>

            </div>


            {{-- Desktop / Collapsed Menu --}}
            <div class="collapse navbar-collapse"
                 id="mainNavbar">

                <button type="button" class="mobile-menu-close d-lg-none" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-label="Close menu">
                    <i class="bi bi-x-lg"></i>
                </button>

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <button
                            type="button"
                            id="headerSearchToggle"
                            class="header-search-toggle d-none d-lg-inline-grid"
                            aria-label="Open product search"
                            aria-expanded="false"
                        >
                            <i class="bi bi-search"></i>
                        </button>
                    </li>

                    {{-- Home --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                           href="{{ route('home') }}">
                            Home
                        </a>
                    </li>


                    {{-- About --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                           href="{{ route('about') }}">
                            About Us
                        </a>
                    </li>

                     {{-- Shop --}}
                    <li class="nav-item">
                        <a href="{{ route('products.index') }}"
                        class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                            Our Products
                        </a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <a href="{{ route('products.index') }}" class="nav-link nav-shop-cta">
                            Shop Now <i class="bi bi-arrow-right"></i>
                        </a>
                    </li>
                    <!-- {{-- How To Order --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('how-to-order') ? 'active' : '' }}"
                           href="{{ route('how-to-order') }}">
                            How To Order
                        </a>
                    </li> -->

                    {{-- Contact --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                           href="{{ route('contact') }}">
                            Contact Us
                        </a>
                    </li>

                    {{-- Blogs --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('blogs.*') ? 'active' : '' }}"
                           href="{{ route('blogs.index') }}">
                            Blogs
                        </a>
                    </li>

                    {{-- Desktop Cart --}}
                    <li class="nav-item ms-lg-3 d-none d-lg-block">

                        <a href="{{ route('cart.index') }}"
                           class="nav-link cart-link position-relative {{ request()->routeIs('cart.*') ? 'active' : '' }}"
                           aria-label="Shopping Cart">

                            <i class="bi bi-cart3 fs-5"></i>

                            <span
                                class="cart-count badge rounded-pill bg-warning text-dark position-absolute top-0 start-100 translate-middle"
                                style="{{ ($cartCount ?? 0) > 0 ? '' : 'display:none;' }}"
                            >
                                {{ $cartCount ?? 0 }}
                            </span>

                        </a>

                    </li>


                    {{-- Guest --}}
                    @guest('web')

                        {{-- Login --}}
                        <li class="nav-item ms-lg-2">
                            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                               href="{{ route('login') }}">
                                Login
                            </a>
                        </li>
                        {{-- Register --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}"
                               href="{{ route('register') }}">
                                Register
                            </a>
                        </li>

                    @endguest


                    {{-- Logged In Customer --}}
                    @auth('web')

                        {{-- Account --}}
                        <li class="nav-item ms-lg-2">

                            <a class="nav-link {{ request()->routeIs('account.*') ? 'active' : '' }}"
                               href="{{ route('account.dashboard') }}">

                                <i class="bi bi-person-circle me-1"></i>
                                {{ auth()->user()->name ?? 'Account' }}


                            </a>

                        </li>


                        {{-- Logout --}}
                        <li class="nav-item">

                            <form action="{{ route('logout') }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf

                                <button type="submit"
                                        class="nav-link logout-btn">
                                     <i class="bi bi-box-arrow-right me-1"></i>
                                    Logout
                                </button>

                            </form>

                        </li>

                    @endauth

                </ul>

            </div>

        </div>

    </nav>

    <div id="headerSearchPanel" class="header-search-panel" aria-hidden="true">
        <form action="{{ route('products.index') }}" method="GET" class="header-product-search">
            <input
                type="search"
                id="headerProductSearch"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search by product name or badge..."
                aria-label="Search by product name or badge"
                required
            >
            <button type="submit" aria-label="Search products">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>

    <div class="mobile-menu-backdrop" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-hidden="true"></div>

</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggles = document.querySelectorAll('.header-search-toggle');
    const panel = document.getElementById('headerSearchPanel');
    const input = document.getElementById('headerProductSearch');

    if (!toggles.length || !panel || !input) {
        return;
    }

    toggles.forEach(function (toggle) {
        toggle.addEventListener('click', function () {
        const isOpen = panel.classList.toggle('is-open');
        toggles.forEach(function (searchToggle) {
            searchToggle.setAttribute('aria-expanded', String(isOpen));
        });
        panel.setAttribute('aria-hidden', String(!isOpen));

        if (isOpen) {
            input.focus();
        }
        });
    });

    input.form.addEventListener('submit', function (event) {
        if (!input.value.trim()) {
            event.preventDefault();
            input.focus();
        }
    });
});
</script>
