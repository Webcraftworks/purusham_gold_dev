<style>
   .badge, .product-badge {margin-top: 10px !important;}
</style>
<style>
.nav-shop-cta{border:1px solid rgba(212,175,55,.55);color:var(--pg-gold)!important;padding-right:14px!important;padding-left:14px!important}.nav-shop-cta:hover{background:var(--pg-gold);color:#080808!important}
</style>
<header class="site-header">

    <nav class="navbar navbar-expand-lg navbar-dark">

        <div class="container">

            
            <a class="navbar-brand" href="<?php echo e(route('home')); ?>">
                <img src="<?php echo e(asset('assets/frontend/images/logo.png')); ?>"
                     alt="Purusham Gold"
                     class="site-logo">
            </a>


            
            <div class="mobile-header-actions d-lg-none">

                
                <a href="<?php echo e(route('cart.index')); ?>"
                   class="mobile-header-cart position-relative"
                   aria-label="Shopping Cart">

                    <i class="bi bi-cart3"></i>

                    <span
                        class="mobile-header-cart-count cart-count"
                        style="<?php echo e(($cartCount ?? 0) > 0 ? '' : 'display:none;'); ?>"
                    >
                        <?php echo e($cartCount ?? 0); ?>

                    </span>

                </a>


                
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


            
            <div class="collapse navbar-collapse"
                 id="mainNavbar">

                <button type="button" class="mobile-menu-close d-lg-none" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-label="Close menu">
                    <i class="bi bi-x-lg"></i>
                </button>

                <ul class="navbar-nav ms-auto align-items-lg-center">


                    
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>"
                           href="<?php echo e(route('home')); ?>">
                            Home
                        </a>
                    </li>


                    
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('about') ? 'active' : ''); ?>"
                           href="<?php echo e(route('about')); ?>">
                            About Us
                        </a>
                    </li>

                     
                    <li class="nav-item">
                        <a href="<?php echo e(route('products.index')); ?>"
                        class="nav-link <?php echo e(request()->routeIs('products.*') ? 'active' : ''); ?>">
                            Our Products
                        </a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <a href="<?php echo e(route('products.index')); ?>" class="nav-link nav-shop-cta">
                            Shop Now <i class="bi bi-arrow-right"></i>
                        </a>
                    </li>
                    <!-- 
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('how-to-order') ? 'active' : ''); ?>"
                           href="<?php echo e(route('how-to-order')); ?>">
                            How To Order
                        </a>
                    </li> -->

                    
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('contact') ? 'active' : ''); ?>"
                           href="<?php echo e(route('contact')); ?>">
                            Contact Us
                        </a>
                    </li>

                    
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('blogs.*') ? 'active' : ''); ?>"
                           href="<?php echo e(route('blogs.index')); ?>">
                            Blogs
                        </a>
                    </li>

                    
                    <li class="nav-item ms-lg-3 d-none d-lg-block">

                        <a href="<?php echo e(route('cart.index')); ?>"
                           class="nav-link cart-link position-relative <?php echo e(request()->routeIs('cart.*') ? 'active' : ''); ?>"
                           aria-label="Shopping Cart">

                            <i class="bi bi-cart3 fs-5"></i>

                            <span
                                class="cart-count badge rounded-pill bg-warning text-dark position-absolute top-0 start-100 translate-middle"
                                style="<?php echo e(($cartCount ?? 0) > 0 ? '' : 'display:none;'); ?>"
                            >
                                <?php echo e($cartCount ?? 0); ?>

                            </span>

                        </a>

                    </li>


                    
                    <?php if(auth()->guard('web')->guest()): ?>

                        
                        <li class="nav-item ms-lg-2">
                            <a class="nav-link <?php echo e(request()->routeIs('login') ? 'active' : ''); ?>"
                               href="<?php echo e(route('login')); ?>">
                                Login
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('register') ? 'active' : ''); ?>"
                               href="<?php echo e(route('register')); ?>">
                                Register
                            </a>
                        </li>

                    <?php endif; ?>


                    
                    <?php if(auth()->guard('web')->check()): ?>

                        
                        <li class="nav-item ms-lg-2">

                            <a class="nav-link <?php echo e(request()->routeIs('account.*') ? 'active' : ''); ?>"
                               href="<?php echo e(route('account.dashboard')); ?>">

                                <i class="bi bi-person-circle me-1"></i>
                                <?php echo e(auth()->user()->name ?? 'Account'); ?>



                            </a>

                        </li>


                        
                        <li class="nav-item">

                            <form action="<?php echo e(route('logout')); ?>"
                                  method="POST"
                                  class="d-inline">

                                <?php echo csrf_field(); ?>

                                <button type="submit"
                                        class="nav-link logout-btn">
                                     <i class="bi bi-box-arrow-right me-1"></i>
                                    Logout
                                </button>

                            </form>

                        </li>

                    <?php endif; ?>

                </ul>

            </div>

        </div>

    </nav>

    <div class="mobile-menu-backdrop" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-hidden="true"></div>

</header>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views/frontend/partials/header.blade.php ENDPATH**/ ?>