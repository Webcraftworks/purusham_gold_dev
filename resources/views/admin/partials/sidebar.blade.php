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

        @if(auth('admin')->user()?->hasPermission('dashboard.view'))
        <div class="menu-label">MAIN</div>

        @if(auth('admin')->user()?->hasPermission('dashboard.view'))
        <a href="{{ route('admin.dashboard') }}"
              class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

            <span>▦</span>
            Dashboard

        </a>
        @endif
        @endif


        @if(
            auth('admin')->user()?->hasPermission('products.view') ||
            auth('admin')->user()?->hasPermission('coupons.view') ||
            auth('admin')->user()?->hasPermission('orders.view') ||
            auth('admin')->user()?->hasPermission('analytics.view') ||
            auth('admin')->user()?->hasPermission('customers.view') ||
            auth('admin')->user()?->hasPermission('qr-code.view')
        )
        <div class="menu-label">STORE</div>

        @if(auth('admin')->user()?->hasPermission('products.view'))
        <a href="{{ route('admin.products.index') }}"
              class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">

            <span>◈</span>
            Products

        </a>
        @endif
        @if(auth('admin')->user()?->hasPermission('products.view'))
        <a href="{{ route('admin.product-badges.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.product-badges.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i>
            Product Badge Master
        </a>
        @endif
        @if(auth('admin')->user()?->hasPermission('coupons.view'))
        <a href="{{ route('admin.coupons.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">

            <i class="bi bi-ticket-perforated"></i>
            Coupons

        </a>
        @endif


        @if(auth('admin')->user()?->hasPermission('orders.view'))
        <a href="{{ route('admin.orders.index') }}"
              class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">

            <span>▤</span>
            Orders

        </a>
        @endif

        @if(auth('admin')->user()?->hasPermission('analytics.view'))
            <a href="{{ route('admin.analytics.index') }}"
                            class="sidebar-link {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}">
                        <i class="bi bi-graph-up-arrow"></i>
                        Analytics
                </a>
            @endif


          @if(auth('admin')->user()?->hasPermission('customers.view'))
          <a href="{{ route('admin.customers.index') }}"
              class="sidebar-link {{ request()->routeIs('admin.customers.index') ? 'active' : '' }}">

            <span>♙</span>
            Customers

        </a>
        @endif

        @if(auth('admin')->user()?->hasPermission('qr-code.view'))
            <a href="{{ route('admin.qr-code') }}"
                            class="sidebar-link {{ request()->routeIs('admin.qr-code') ? 'active' : '' }}">
                        <i class="bi bi-qr-code"></i>
                        QR Code
                </a>
            @endif
        @endif


        @if(
            auth('admin')->user()?->hasPermission('reviews.view') ||
            auth('admin')->user()?->hasPermission('blogs.view')
        )
        <div class="menu-label">CONTENT</div>

        @if(auth('admin')->user()?->hasPermission('reviews.view'))
        <a href="{{ route('admin.reviews.index') }}"
              class="sidebar-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">

            <span>✦</span>
            Reviews

        </a>
        @endif


        @if(auth('admin')->user()?->hasPermission('blogs.view'))
        <a href="{{ route('admin.blogs.index') }}"
              class="sidebar-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">

            <span>▧</span>
            Blogs

        </a>
        @endif
        @endif


        @if(
            auth('admin')->user()?->hasPermission('enquiries.view') ||
            auth('admin')->user()?->hasPermission('campaign-enquiries.view') ||
            auth('admin')->user()?->hasPermission('subscribers.view')
        )
        <div class="menu-label">COMMUNICATION</div>

        @if(auth('admin')->user()?->hasPermission('enquiries.view'))
           <a href="{{ route('admin.enquiries.index') }}"
              class="sidebar-link {{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}">

            <span>✉</span>
            Enquiries

        </a>
        <a href="{{ route('admin.enquiries.products') }}"
           class="sidebar-link {{ request()->routeIs('admin.enquiries.products*') ? 'active' : '' }}">
            <span><i class="bi bi-chat-square-text"></i></span>
            Product Enquiries
        </a>
        @endif

        @if(auth('admin')->user()?->hasPermission('campaign-enquiries.view'))
        <a href="{{ route('admin.campaign-enquiries.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.campaign-enquiries.*') ? 'active' : '' }}">
            <span><i class="bi bi-megaphone"></i></span>
            Campaign Enquiries
        </a>
        @endif

        @if(auth('admin')->user()?->hasPermission('subscribers.view'))
        <a href="{{ route('admin.subscribers.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.subscribers.*') ? 'active' : '' }}">

            <span>✉</span>
            Subscribers

        </a>
        @endif
        @endif


        @if(
            auth('admin')->user()?->hasPermission('seo.view') ||
            auth('admin')->user()?->hasPermission('settings.view') ||
            auth('admin')->user()?->role === 'super_admin'
        )
        <div class="menu-label">SETTINGS</div>

          @if(auth('admin')->user()?->hasPermission('seo.view'))
          <a href="{{ route('admin.seo.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.seo.*') ? 'active' : '' }}">

            <span>⌕</span>
            SEO

        </a>
        @endif


        @if(auth('admin')->user()?->hasPermission('settings.view'))
        <a href="{{ route('admin.settings.index') }}"
              class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">

            <span>⚙</span>
            Settings

        </a>
        @endif

        @if(auth('admin')->user()?->role === 'super_admin')
            <a href="{{ route('admin.admins.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i>
                Admins
            </a>
            <a href="{{ route('admin.roles.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i>
                Role Master
            </a>
        @endif
        @endif

    </div>


    <div class="sidebar-footer">

        <a href="{{ route('home') }}"
           target="_blank" class="btn btn-gold">

            View Website ↗

        </a>

    </div>

</aside>
