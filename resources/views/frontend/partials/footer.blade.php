<footer class="pg-footer">

    {{-- FOOTER TRUST MARQUEE --}}
    <div class="pg-footer-trust">

        <div class="pg-footer-trust-track">

            {{-- GROUP 1 --}}
            <div class="pg-footer-trust-group">

                <div class="pg-footer-trust-card">
                    <div class="pg-footer-trust-icon">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <div class="pg-footer-trust-text">
                        <strong>{{ __('ORDER ON WHATSAPP') }}</strong>
                        <span>{{ __('Quick and simple ordering') }}</span>
                    </div>
                </div>

                <div class="pg-footer-trust-card">
                    <div class="pg-footer-trust-icon">
                        <i class="bi bi-patch-check"></i>
                    </div>
                    <div class="pg-footer-trust-text">
                        <strong>{{ __('QUALITY FOCUSED') }}</strong>
                        <span>{{ __('Premium wellness products') }}</span>
                    </div>
                </div>

                <div class="pg-footer-trust-card">
                    <div class="pg-footer-trust-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="pg-footer-trust-text">
                        <strong>{{ __('RELIABLE DELIVERY') }}</strong>
                        <span>{{ __('Delivered to your address') }}</span>
                    </div>
                </div>

                <div class="pg-footer-trust-card">
                    <div class="pg-footer-trust-icon">
                        <i class="bi bi-headset"></i>
                    </div>
                    <div class="pg-footer-trust-text">
                        <strong>{{ __('CUSTOMER SUPPORT') }}</strong>
                        <span>{{ __('We\'re here to help') }}</span>
                    </div>
                </div>

            </div>

            {{-- GROUP 2 --}}
            <div class="pg-footer-trust-group" aria-hidden="true">

                <div class="pg-footer-trust-card">
                    <div class="pg-footer-trust-icon">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <div class="pg-footer-trust-text">
                        <strong>{{ __('ORDER ON WHATSAPP') }}</strong>
                        <span>{{ __('Quick and simple ordering') }}</span>
                    </div>
                </div>

                <div class="pg-footer-trust-card">
                    <div class="pg-footer-trust-icon">
                        <i class="bi bi-patch-check"></i>
                    </div>
                    <div class="pg-footer-trust-text">
                        <strong>{{ __('QUALITY FOCUSED') }}</strong>
                        <span>{{ __('Premium wellness products') }}</span>
                    </div>
                </div>

                <div class="pg-footer-trust-card">
                    <div class="pg-footer-trust-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="pg-footer-trust-text">
                        <strong>{{ __('RELIABLE DELIVERY') }}</strong>
                        <span>{{ __('Delivered to your address') }}</span>
                    </div>
                </div>

                <div class="pg-footer-trust-card">
                    <div class="pg-footer-trust-icon">
                        <i class="bi bi-headset"></i>
                    </div>
                    <div class="pg-footer-trust-text">
                        <strong>{{ __('CUSTOMER SUPPORT') }}</strong>
                        <span>{{ __('We\'re here to help') }}</span>
                    </div>
                </div>

            </div>

        </div>

    </div>


    {{-- FOOTER CONTENT --}}
    <div class="container">

        <div class="pg-footer-main">

            {{-- BRAND --}}
            <div class="pg-footer-brand">

                <div class="pg-footer-logo">
                    <img src="{{ asset('assets/frontend/images/logo.png') }}"
                         alt="Purusham Gold">
                </div>

                <div class="pg-footer-line"></div>

                <p>
                    {{ __('Premium herbal wellness crafted for modern men. Discover a refined blend of tradition, quality and everyday vitality.') }}
                </p>

                <div class="pg-footer-badges">

                    <div>
                        <i class="bi bi-star-fill"></i>
                        <span>{{ __('Herbal') }}<br>{{ __('Blend') }}</span>
                    </div>

                    <div>
                        <i class="bi bi-whatsapp"></i>
                        <span>{{ __('WhatsApp') }}<br>{{ __('Ordering') }}</span>
                    </div>

                    <div>
                        <i class="bi bi-truck"></i>
                        <span>{{ __('Reliable') }}<br>{{ __('Delivery') }}</span>
                    </div>

                </div>

            </div>


            {{-- COMPANY --}}
            <div class="pg-footer-links">

                <h6>{{ __('COMPANY') }}</h6>

                <a href="{{ route('home') }}">{{ __('Home') }}</a>
                <a href="{{ route('about') }}">{{ __('About Us') }}</a>
                <a href="{{ route('blogs.index') }}">{{ __('Blogs') }}</a>
                <a href="{{ route('products.index') }}">{{ __('Shop') }}</a>
                <a href="{{ route('contact') }}">{{ __('Contact Us') }}</a>

            </div>


            {{-- POLICIES --}}
            <div class="pg-footer-links">

                <h6>{{ __('POLICIES') }}</h6>

                <a href="{{ route('faq') }}">{{ __('FAQ') }}</a>
                <a href="{{ route('privacy') }}">{{ __('Privacy Policy') }}</a>
                <a href="{{ route('refund') }}">{{ __('Cancellation & Refund Policy') }}</a>
                <a href="{{ route('terms') }}">{{ __('Terms & Conditions') }}</a>

            </div>


            {{-- ORDER --}}
            <div class="pg-footer-links">

                <h6>{{ __('ORDER') }}</h6>

                <a href="{{ route('how-to-order') }}">{{ __('How To Order') }}</a>

                <a href="{{ \App\Support\WhatsAppOrder::url() }}" target="_blank" rel="noopener">{{ __('Order on WhatsApp') }}</a>

                <a href="{{ route('products.index') }}">{{ __('Shop Now') }}</a>

            </div>

        </div>


        {{-- BOTTOM --}}
        <div class="pg-footer-bottom">

            <div>
                © {{ date('Y') }}
                <strong>PURUSHAM GOLD</strong>{{ __('. All Rights Reserved.') }}
            </div>

            <div class="pg-footer-credit">
                {{ __('Designed & Developed by') }}

                <a href="https://www.instagram.com/elitewebsdesign_?igsi=MXNjZzAwZXV0cnp6&utm_source=qr"
                   target="_blank"
                   rel="noopener noreferrer">
                    <strong>Elite Webs</strong>
                </a>
            </div>

            <div class="pg-footer-social">

                <a href="https://www.instagram.com/purushamgold"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="{{ __('Purusham Gold on Instagram') }}">
                    <i class="bi bi-instagram"></i>
                </a>

            </div>

        </div>

    </div>

</footer>
