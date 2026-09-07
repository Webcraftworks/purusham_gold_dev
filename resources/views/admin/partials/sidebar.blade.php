<aside class="admin-sidebar">

    <div class="admin-brand">

        <a href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('assets/frontend/images/logo.png') }}"
                 alt="Purusham Gold"
                 class="admin-logo">
              <img src="{{ asset('assets/frontend/images/favicon.png') }}"
                  alt="Purusham Gold"
                  class="admin-favicon">

        </a>

    </div>


    <div class="sidebar-menu">

        <div class="menu-label">
            MAIN
        </div>


        <a href="{{ route('admin.dashboard') }}"
              class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

            <span>▦</span>
            Dashboard

        </a>


        <div class="menu-label">
            STORE
        </div>


        <a href="{{ route('admin.products.index') }}"
              class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">

            <span>◈</span>
            Products

        </a>
        <a href="{{ route('admin.coupons.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">

            <i class="bi bi-ticket-perforated"></i>
            Coupons

        </a>


        <a href="{{ route('admin.orders.index') }}"
              class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">

            <span>▤</span>
            Orders

        </a>

                <a href="{{ route('admin.analytics.index') }}"
                            class="sidebar-link {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}">
                        <i class="bi bi-graph-up-arrow"></i>
                        Analytics
                </a>


          <a href="{{ route('admin.customers.index') }}"
              class="sidebar-link {{ request()->routeIs('admin.customers.index') ? 'active' : '' }}">

            <span>♙</span>
            Customers

        </a>

                <a href="{{ route('admin.qr-code') }}"
                            class="sidebar-link {{ request()->routeIs('admin.qr-code') ? 'active' : '' }}">
                        <i class="bi bi-qr-code"></i>
                        QR Code
                </a>


        <div class="menu-label">
            CONTENT
        </div>


          <a href="{{ route('admin.reviews.index') }}"
              class="sidebar-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">

            <span>✦</span>
            Reviews

        </a>


          <a href="#"
           class="sidebar-link">

            <span>♡</span>
            Testimonials

        </a>


        <a href="{{ route('admin.blogs.index') }}"
              class="sidebar-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">

            <span>▧</span>
            Blogs

        </a>


        <div class="menu-label">
            COMMUNICATION
        </div>


           <a href="{{ route('admin.enquiries.index') }}"
              class="sidebar-link {{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}">

            <span>✉</span>
            Enquiries

        </a>

        <a href="{{ route('admin.campaign-enquiries.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.campaign-enquiries.*') ? 'active' : '' }}">
            <span><i class="bi bi-megaphone"></i></span>
            Campaign Enquiries
        </a>


        <a href="{{ route('admin.subscribers.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.subscribers.*') ? 'active' : '' }}">

            <span>✉</span>
            Subscribers

        </a>


        <div class="menu-label">
            SETTINGS
        </div>


          <a href="{{ route('admin.seo.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.seo.*') ? 'active' : '' }}">

            <span>⌕</span>
            SEO

        </a>


        <a href="{{ route('admin.settings.index') }}"
              class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">

            <span>⚙</span>
            Settings

        </a>

    </div>


    <div class="sidebar-footer">

        <a href="{{ route('home') }}"
           target="_blank">

            View Website ↗

        </a>

    </div>

</aside>
