<footer class="pg-footer">

    
    <div class="pg-footer-trust">

        <div class="pg-footer-trust-track">

            
            <div class="pg-footer-trust-group">

                <div class="pg-footer-trust-card">
                    <div class="pg-footer-trust-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <div class="pg-footer-trust-text">
                        <strong>SECURE CHECKOUT</strong>
                        <span>Safe &amp; secure payments</span>
                    </div>
                </div>

                <div class="pg-footer-trust-card">
                    <div class="pg-footer-trust-icon">
                        <i class="bi bi-patch-check"></i>
                    </div>
                    <div class="pg-footer-trust-text">
                        <strong>QUALITY FOCUSED</strong>
                        <span>Premium wellness products</span>
                    </div>
                </div>

                <div class="pg-footer-trust-card">
                    <div class="pg-footer-trust-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="pg-footer-trust-text">
                        <strong>RELIABLE DELIVERY</strong>
                        <span>Track your order easily</span>
                    </div>
                </div>

                <div class="pg-footer-trust-card">
                    <div class="pg-footer-trust-icon">
                        <i class="bi bi-headset"></i>
                    </div>
                    <div class="pg-footer-trust-text">
                        <strong>CUSTOMER SUPPORT</strong>
                        <span>We're here to help</span>
                    </div>
                </div>

            </div>

            
            <div class="pg-footer-trust-group" aria-hidden="true">

                <div class="pg-footer-trust-card">
                    <div class="pg-footer-trust-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <div class="pg-footer-trust-text">
                        <strong>SECURE CHECKOUT</strong>
                        <span>Safe &amp; secure payments</span>
                    </div>
                </div>

                <div class="pg-footer-trust-card">
                    <div class="pg-footer-trust-icon">
                        <i class="bi bi-patch-check"></i>
                    </div>
                    <div class="pg-footer-trust-text">
                        <strong>QUALITY FOCUSED</strong>
                        <span>Premium wellness products</span>
                    </div>
                </div>

                <div class="pg-footer-trust-card">
                    <div class="pg-footer-trust-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="pg-footer-trust-text">
                        <strong>RELIABLE DELIVERY</strong>
                        <span>Track your order easily</span>
                    </div>
                </div>

                <div class="pg-footer-trust-card">
                    <div class="pg-footer-trust-icon">
                        <i class="bi bi-headset"></i>
                    </div>
                    <div class="pg-footer-trust-text">
                        <strong>CUSTOMER SUPPORT</strong>
                        <span>We're here to help</span>
                    </div>
                </div>

            </div>

        </div>

    </div>


    
    <div class="container">

        <div class="pg-footer-main">

            
            <div class="pg-footer-brand">

                <div class="pg-footer-logo">
                    <img src="<?php echo e(asset('assets/frontend/images/logo.png')); ?>"
                         alt="Purusham Gold">
                </div>

                <div class="pg-footer-line"></div>

                <p>
                    Premium herbal wellness crafted for modern men.
                    Discover a refined blend of tradition, quality and
                    everyday vitality.
                </p>

                <div class="pg-footer-badges">

                    <div>
                        <i class="bi bi-star-fill"></i>
                        <span>Herbal<br>Blend</span>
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


            
            <div class="pg-footer-links">

                <h6>COMPANY</h6>

                <a href="<?php echo e(route('home')); ?>">Home</a>
                <a href="<?php echo e(route('about')); ?>">About Us</a>
                <a href="<?php echo e(route('blogs.index')); ?>">Blogs</a>
                <a href="<?php echo e(route('products.index')); ?>">Shop</a>
                <a href="<?php echo e(route('contact')); ?>">Contact Us</a>

            </div>


            
            <div class="pg-footer-links">

                <h6>POLICIES</h6>

                <a href="<?php echo e(route('faq')); ?>">FAQ</a>
                <a href="<?php echo e(route('privacy')); ?>">Privacy Policy</a>
                <a href="<?php echo e(route('refund')); ?>">Cancellation & Refund Policy</a>
                <a href="<?php echo e(route('terms')); ?>">Terms &amp; Conditions</a>

            </div>


            
            <div class="pg-footer-links">

                <h6>ORDER</h6>

                <a href="<?php echo e(route('how-to-order')); ?>">How To Order</a>

                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('account.orders')); ?>">My Orders</a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>">Track Order</a>
                <?php endif; ?>

                <a href="<?php echo e(route('products.index')); ?>">Shop Now</a>

            </div>

        </div>


        
        <div class="pg-footer-bottom">

            <div>
                © <?php echo e(date('Y')); ?>

                <strong>PURUSHAM GOLD</strong>.
                All Rights Reserved.
            </div>

            <div class="pg-footer-credit">
                Designed &amp; Developed by

                <a href="https://www.instagram.com/elitewebsdesign_?igsi=MXNjZzAwZXV0cnp6&utm_source=qr"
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
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\partials\footer.blade.php ENDPATH**/ ?>