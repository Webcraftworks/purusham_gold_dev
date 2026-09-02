<footer class="site-footer">

    <div class="container">

        <div class="row g-4 py-5">

            <div class="col-lg-5">

                <h4 class="brand-title">
                    PURUSHAM <span>GOLD</span>
                </h4>

                <p class="footer-description">
                    Premium Ayurvedic wellness with a modern,
                    refined and customer-first experience.
                </p>

            </div>


            <div class="col-6 col-lg-2">

                <h6>Company</h6>

                <a href="{{ route('about') }}">
                    About Us
                </a>

                <a href="{{ route('contact') }}">
                    Contact Us
                </a>

            </div>


            <div class="col-6 col-lg-2">

                <h6>Policies</h6>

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


            <div class="col-lg-3">

                <h6>Order</h6>

                <a href="{{ route('how-to-order') }}">
                    How To Order
                </a>

                <a href="#">
                    Track Order
                </a>

            </div>

        </div>

    </div>


    <div class="footer-bottom">

        © {{ date('Y') }} Purusham Gold.
        All Rights Reserved.

    </div>

</footer>
