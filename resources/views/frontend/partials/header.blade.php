<style>
   .badge, .product-badge {margin-top: 10px !important;}
</style>
<style>
.nav-shop-cta{border:1px solid rgba(212,175,55,.55);color:var(--pg-gold)!important;padding-right:14px!important;padding-left:14px!important}.nav-shop-cta:hover{background:var(--pg-gold);color:#080808!important}
.lang-switch{display:inline-flex;overflow:hidden;margin-right:10px;border:1px solid rgba(212,175,55,.5);border-radius:10px}
.lang-switch a{display:grid;min-width:44px;height:42px;padding:0 10px;place-items:center;color:#d8d1c5;font-size:14px;font-weight:700;text-decoration:none}
.lang-switch a[aria-current]{color:#0a0a0a;background:#d4af37}
@media (min-width:992px){.lang-switch{margin:0 0 0 12px}.lang-switch a{height:36px}}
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

                @include('frontend.partials.language-switch')


                {{-- Mobile Menu --}}
                <button class="navbar-toggler"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#mainNavbar"
                        aria-controls="mainNavbar"
                        aria-expanded="false"
                        aria-label="{{ __('Toggle navigation') }}">

                    <i class="bi bi-list"></i>

                </button>

            </div>


            {{-- Desktop / Collapsed Menu --}}
            <div class="collapse navbar-collapse"
                 id="mainNavbar">

                <button type="button" class="mobile-menu-close d-lg-none" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-label="{{ __('Close menu') }}">
                    <i class="bi bi-x-lg"></i>
                </button>

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    {{-- Home --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                           href="{{ route('home') }}">
                            {{ __('Home') }}
                        </a>
                    </li>


                    {{-- About --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                           href="{{ route('about') }}">
                            {{ __('About Us') }}
                        </a>
                    </li>

                     {{-- Shop --}}
                    <li class="nav-item">
                        <a href="{{ route('products.index') }}"
                        class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                            {{ __('Our Products') }}
                        </a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <a href="{{ route('products.index') }}" class="nav-link nav-shop-cta">
                            {{ __('Shop Now') }} <i class="bi bi-arrow-right"></i>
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
                            {{ __('Contact Us') }}
                        </a>
                    </li>

                    {{-- Blogs --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('blogs.*') ? 'active' : '' }}"
                           href="{{ route('blogs.index') }}">
                            {{ __('Blogs') }}
                        </a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <a href="{{ \App\Support\WhatsAppOrder::url() }}" target="_blank" rel="noopener" class="nav-link nav-whatsapp">
                            <i class="bi bi-whatsapp"></i> {{ __('WhatsApp') }}
                        </a>
                    </li>

                    <li class="nav-item d-none d-lg-block">
                        @include('frontend.partials.language-switch')
                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <div class="mobile-menu-backdrop" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-hidden="true"></div>

</header>
