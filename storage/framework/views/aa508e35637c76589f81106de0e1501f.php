<aside class="admin-sidebar">

    <div class="admin-brand">

        <a href="<?php echo e(route('admin.dashboard')); ?>">
            <img src="<?php echo e(asset('assets/frontend/images/logo.png')); ?>"
                 alt="Purusham Gold"
                 class="admin-logo">
              <img src="<?php echo e(asset('assets/frontend/images/favicon.png')); ?>"
                  alt="Purusham Gold"
                  class="admin-favicon">

        </a>

    </div>


    <div class="sidebar-menu">

        <?php if(auth('admin')->user()?->hasPermission('dashboard.view')): ?>
        <div class="menu-label">MAIN</div>

        <?php if(auth('admin')->user()?->hasPermission('dashboard.view')): ?>
        <a href="<?php echo e(route('admin.dashboard')); ?>"
              class="sidebar-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">

            <span>▦</span>
            Dashboard

        </a>
        <?php endif; ?>
        <?php endif; ?>


        <?php if(
            auth('admin')->user()?->hasPermission('products.view') ||
            auth('admin')->user()?->hasPermission('coupons.view') ||
            auth('admin')->user()?->hasPermission('orders.view') ||
            auth('admin')->user()?->hasPermission('analytics.view') ||
            auth('admin')->user()?->hasPermission('customers.view') ||
            auth('admin')->user()?->hasPermission('qr-code.view')
        ): ?>
        <div class="menu-label">STORE</div>

        <?php if(auth('admin')->user()?->hasPermission('products.view')): ?>
        <a href="<?php echo e(route('admin.products.index')); ?>"
              class="sidebar-link <?php echo e(request()->routeIs('admin.products.*') ? 'active' : ''); ?>">

            <span>◈</span>
            Products

        </a>
        <?php endif; ?>
        <?php if(auth('admin')->user()?->hasPermission('coupons.view')): ?>
        <a href="<?php echo e(route('admin.coupons.index')); ?>"
           class="sidebar-link <?php echo e(request()->routeIs('admin.coupons.*') ? 'active' : ''); ?>">

            <i class="bi bi-ticket-perforated"></i>
            Coupons

        </a>
        <?php endif; ?>


        <?php if(auth('admin')->user()?->hasPermission('orders.view')): ?>
        <a href="<?php echo e(route('admin.orders.index')); ?>"
              class="sidebar-link <?php echo e(request()->routeIs('admin.orders.*') ? 'active' : ''); ?>">

            <span>▤</span>
            Orders

        </a>
        <?php endif; ?>

        <?php if(auth('admin')->user()?->hasPermission('analytics.view')): ?>
            <a href="<?php echo e(route('admin.analytics.index')); ?>"
                            class="sidebar-link <?php echo e(request()->routeIs('admin.analytics.*') ? 'active' : ''); ?>">
                        <i class="bi bi-graph-up-arrow"></i>
                        Analytics
                </a>
            <?php endif; ?>


          <?php if(auth('admin')->user()?->hasPermission('customers.view')): ?>
          <a href="<?php echo e(route('admin.customers.index')); ?>"
              class="sidebar-link <?php echo e(request()->routeIs('admin.customers.index') ? 'active' : ''); ?>">

            <span>♙</span>
            Customers

        </a>
        <?php endif; ?>

        <?php if(auth('admin')->user()?->hasPermission('qr-code.view')): ?>
            <a href="<?php echo e(route('admin.qr-code')); ?>"
                            class="sidebar-link <?php echo e(request()->routeIs('admin.qr-code') ? 'active' : ''); ?>">
                        <i class="bi bi-qr-code"></i>
                        QR Code
                </a>
            <?php endif; ?>
        <?php endif; ?>


        <?php if(
            auth('admin')->user()?->hasPermission('reviews.view') ||
            auth('admin')->user()?->hasPermission('blogs.view')
        ): ?>
        <div class="menu-label">CONTENT</div>

        <?php if(auth('admin')->user()?->hasPermission('reviews.view')): ?>
        <a href="<?php echo e(route('admin.reviews.index')); ?>"
              class="sidebar-link <?php echo e(request()->routeIs('admin.reviews.*') ? 'active' : ''); ?>">

            <span>✦</span>
            Reviews

        </a>
        <?php endif; ?>


        <?php if(auth('admin')->user()?->hasPermission('blogs.view')): ?>
        <a href="<?php echo e(route('admin.blogs.index')); ?>"
              class="sidebar-link <?php echo e(request()->routeIs('admin.blogs.*') ? 'active' : ''); ?>">

            <span>▧</span>
            Blogs

        </a>
        <?php endif; ?>
        <?php endif; ?>


        <?php if(
            auth('admin')->user()?->hasPermission('enquiries.view') ||
            auth('admin')->user()?->hasPermission('campaign-enquiries.view') ||
            auth('admin')->user()?->hasPermission('subscribers.view')
        ): ?>
        <div class="menu-label">COMMUNICATION</div>

        <?php if(auth('admin')->user()?->hasPermission('enquiries.view')): ?>
           <a href="<?php echo e(route('admin.enquiries.index')); ?>"
              class="sidebar-link <?php echo e(request()->routeIs('admin.enquiries.*') ? 'active' : ''); ?>">

            <span>✉</span>
            Enquiries

        </a>
        <?php endif; ?>

        <?php if(auth('admin')->user()?->hasPermission('campaign-enquiries.view')): ?>
        <a href="<?php echo e(route('admin.campaign-enquiries.index')); ?>"
           class="sidebar-link <?php echo e(request()->routeIs('admin.campaign-enquiries.*') ? 'active' : ''); ?>">
            <span><i class="bi bi-megaphone"></i></span>
            Campaign Enquiries
        </a>
        <?php endif; ?>

        <?php if(auth('admin')->user()?->hasPermission('subscribers.view')): ?>
        <a href="<?php echo e(route('admin.subscribers.index')); ?>"
           class="sidebar-link <?php echo e(request()->routeIs('admin.subscribers.*') ? 'active' : ''); ?>">

            <span>✉</span>
            Subscribers

        </a>
        <?php endif; ?>
        <?php endif; ?>


        <?php if(
            auth('admin')->user()?->hasPermission('seo.view') ||
            auth('admin')->user()?->hasPermission('settings.view') ||
            auth('admin')->user()?->role === 'super_admin'
        ): ?>
        <div class="menu-label">SETTINGS</div>

          <?php if(auth('admin')->user()?->hasPermission('seo.view')): ?>
          <a href="<?php echo e(route('admin.seo.index')); ?>"
           class="sidebar-link <?php echo e(request()->routeIs('admin.seo.*') ? 'active' : ''); ?>">

            <span>⌕</span>
            SEO

        </a>
        <?php endif; ?>


        <?php if(auth('admin')->user()?->hasPermission('settings.view')): ?>
        <a href="<?php echo e(route('admin.settings.index')); ?>"
              class="sidebar-link <?php echo e(request()->routeIs('admin.settings.*') ? 'active' : ''); ?>">

            <span>⚙</span>
            Settings

        </a>
        <?php endif; ?>

        <?php if(auth('admin')->user()?->role === 'super_admin'): ?>
            <a href="<?php echo e(route('admin.admins.index')); ?>"
               class="sidebar-link <?php echo e(request()->routeIs('admin.admins.*') ? 'active' : ''); ?>">
                <i class="bi bi-person-gear"></i>
                Admins
            </a>
            <a href="<?php echo e(route('admin.roles.index')); ?>"
               class="sidebar-link <?php echo e(request()->routeIs('admin.roles.*') ? 'active' : ''); ?>">
                <i class="bi bi-person-badge"></i>
                Role Master
            </a>
        <?php endif; ?>
        <?php endif; ?>

    </div>


    <div class="sidebar-footer">

        <a href="<?php echo e(route('home')); ?>"
           target="_blank" class="btn btn-gold">

            View Website ↗

        </a>

    </div>

</aside>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views/admin/partials/sidebar.blade.php ENDPATH**/ ?>