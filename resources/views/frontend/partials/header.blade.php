<header class="site-header">

    <nav class="navbar navbar-expand-lg navbar-dark">

        <div class="container">

            {{-- Logo --}}
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('assets/frontend/images/horizontel.png') }}"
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

                <ul class="navbar-nav ms-auto align-items-lg-center">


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


                    {{-- How To Order --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('how-to-order') ? 'active' : '' }}"
                           href="{{ route('how-to-order') }}">
                            How To Order
                        </a>
                    </li>


                    {{-- Blogs --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('blogs.*') ? 'active' : '' }}"
                           href="{{ route('blogs.index') }}">
                            Blogs
                        </a>
                    </li>


                    {{-- Contact --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                           href="{{ route('contact') }}">
                            Contact
                        </a>
                    </li>


                    {{-- Shop --}}
                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('products.index') }}"
                           class="btn btn-gold {{ request()->routeIs('products.*') ? 'active' : '' }}">
                            Shop Now
                        </a>
                    </li>


                    {{-- Desktop Cart --}}
                    <li class="nav-item ms-lg-3 d-none d-lg-block">

                        <a href="{{ route('cart.index') }}"
                           class="nav-link cart-link position-relative {{ request()->routeIs('cart.*') ? 'active' : '' }}"
                           aria-label="Shopping Cart">

                            <i class="bi bi-cart3 fs-5"></i>

                            <span class="ms-1">
                                Cart
                            </span>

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

                                Account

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
                                    Logout
                                </button>

                            </form>

                        </li>

                    @endauth

                </ul>

            </div>

        </div>

    </nav>

</header>
