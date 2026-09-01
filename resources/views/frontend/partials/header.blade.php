<header class="site-header">

    <nav class="navbar navbar-expand-lg navbar-dark">

        <div class="container">

            <a class="navbar-brand"
               href="{{ route('home') }}">

                PURUSHAM
                <span>GOLD</span>

            </a>


            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar">

                <span class="navbar-toggler-icon"></span>

            </button>


            <div class="collapse navbar-collapse"
                 id="mainNavbar">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('home') }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('about') }}">
                            About Us
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('how-to-order') }}">
                            How To Order
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('contact') }}">
                            Contact
                        </a>
                    </li>

                    <li class="nav-item ms-lg-3">

                       <a href="{{ route('products.index') }}" class="btn btn-gold">

                            Shop Now

                        </a>

                    </li>

                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('cart.index') }}"
                        class="nav-link cart-link position-relative"
                        aria-label="Shopping Cart">

                            <i class="bi bi-cart3 fs-5"></i>
                            <span class="ms-1">Cart</span>

                            <span class="cart-count badge rounded-pill bg-warning text-dark position-absolute top-0 start-100 translate-middle"
                                style="{{ ($cartCount ?? 0) > 0 ? '' : 'display:none;' }}">
                                {{ $cartCount ?? 0 }}
                            </span>
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>

</header>