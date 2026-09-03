<footer class="pg-footer">

    <div class="container">

        <div class="pg-footer-main">

            {{-- BRAND --}}
            <div class="pg-footer-brand">

                <div class="pg-footer-logo">
                    <img src="{{ asset('assets/frontend/images/horizontel.png') }}"
                         alt="Purusham Gold">
                </div>

                <div class="pg-footer-line"></div>

                <p>
                    Premium Ayurvedic wellness crafted for modern men.
                    Discover a refined blend of tradition, quality and
                    everyday vitality.
                </p>

                <div class="pg-footer-badges">

                    <div>
                        <i class="bi bi-leaf"></i>
                        <span>Ayurvedic<br>Blend</span>
                    </div>

                    <div>
                        <i class="bi bi-shield-check"></i>
                        <span>Secure<br>Checkout</span>
                    </div>

                    <div>
                        <i class="bi bi-truck"></i>
                        <span>Reliable<br>Delivery</span>
                    </div>

                </div>

            </div>


            {{-- COMPANY --}}
            <div class="pg-footer-links">

                <h6>COMPANY</h6>

                <a href="{{ route('home') }}">
                    Home
                </a>

                <a href="{{ route('about') }}">
                    About Us
                </a>

                <a href="{{ route('blogs.index') }}">
                    Blogs
                </a>

                <a href="{{ route('products.index') }}">
                    Shop
                </a>

                <a href="{{ route('contact') }}">
                    Contact Us
                </a>

            </div>


            {{-- POLICIES --}}
            <div class="pg-footer-links">

                <h6>POLICIES</h6>

                <a href="{{ route('privacy') }}">
                    Privacy Policy
                </a>

                <a href="{{ route('refund') }}">
                    Refund Policy
                </a>

                <a href="{{ route('terms') }}">
                    Terms & Conditions
                </a>

            </div>


            {{-- ORDER --}}
            <div class="pg-footer-links">

                <h6>ORDER</h6>

                <a href="{{ route('how-to-order') }}">
                    How To Order
                </a>

                @auth
                    <a href="{{ route('account.orders') }}">
                        My Orders
                    </a>
                @else
                    <a href="{{ route('login') }}">
                        Track Order
                    </a>
                @endauth

                <a href="{{ route('products.index') }}">
                    Shop Now
                </a>

            </div>

        </div>


        {{-- FOOTER TRUST BAR --}}
        <div class="pg-footer-trust">

            <div>
                <i class="bi bi-lock-fill"></i>
                <span>SECURE PAYMENTS</span>
            </div>

            <div>
                <i class="bi bi-patch-check-fill"></i>
                <span>QUALITY FOCUSED</span>
            </div>

            <div>
                <i class="bi bi-headset"></i>
                <span>CUSTOMER SUPPORT</span>
            </div>

        </div>


        {{-- BOTTOM --}}
        <div class="pg-footer-bottom">

            <div>
                © {{ date('Y') }} <strong>PURUSHAM GOLD</strong>.
                All Rights Reserved.
            </div>

            <div class="pg-footer-credit">
                Designed &amp; Developed by
                <a href="https://www.instagram.com/elitewebsdesign_?igsi=MXNjZzAwZXV0cnp6&amp;utm_source=qr"
                   target="_blank"
                   rel="noopener noreferrer">
                    <strong>Elite Webs</strong>
                </a>
            </div>

            <div class="pg-footer-social">

                <a href="#" aria-label="Instagram">
                    <i class="bi bi-instagram"></i>
                </a>

                <a href="#" aria-label="Facebook">
                    <i class="bi bi-facebook"></i>
                </a>

            </div>

        </div>

    </div>

</footer>
