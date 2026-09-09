<?php $__env->startSection('title', 'Purusham Gold | Premium Herbal Wellness'); ?>

<?php $__env->startSection('content'); ?>


<section class="pg-hero">
    <div class="pg-hero-glow"></div>

    <div class="container">
        <div class="row align-items-center pg-hero-row">

            
            <div class="col-lg-7">
                <div class="pg-hero-content">

                    <div class="pg-hero-kicker">
                        <span></span>
                        PURUSHAM GOLD
                        <span></span>
                    </div>
                    <h1>
                        Strength.<br>
                        Stamina.<br>
                        <strong>Vitality.</strong>
                    </h1>

                    <h2>
                        12 Powerful Herbs Enriched With Shilajit
                    </h2>

                    <p>
                        A premium herbal blend crafted with traditionally
                        used Indian herbs for men's daily wellness.
                    </p>

                    <div class="pg-hero-actions">

                        <a href="<?php echo e(route('products.index')); ?>"
                           class="btn btn-gold">
                            Shop Now
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="<?php echo e(route('products.index')); ?>"
                           class="btn btn-gold">
                            Explore Product
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                    </div>

                    <div class="pg-hero-trust">

                        <div>
                            <i class="bi bi-star-fill"></i>
                            <span>12 Powerful Herbs</span>
                        </div>

                        <div>
                            <i class="bi bi-gem"></i>
                            <span>Premium Blend</span>
                        </div>

                        <div>
                            <i class="bi bi-shield-check"></i>
                            <span>Secure Checkout</span>
                        </div>

                    </div>

                </div>
            </div>


            
            <div class="col-lg-5">

                <div class="pg-hero-visual">

                    <div class="pg-orbit pg-orbit-outer"></div>
                    <div class="pg-orbit pg-orbit-middle"></div>

                    
                    <div class="pg-hero-logo">
                        <img
                            src="<?php echo e(asset('assets/frontend/images/favicon.png')); ?>"
                            alt="Purusham Gold"
                        >
                    </div>

                    <div class="pg-circle-tag">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                        12 POWERFUL HERBS
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>
<section class="pg-benefits">
    <div class="container-fluid px-0">
        <div class="row g-0">

            <div class="col-6 col-lg-3">
                <div class="pg-benefit-item">
                    <div class="pg-benefit-icon">
                        <i class="bi bi-lightning-charge"></i>
                    </div>

                    <div>
                        <strong>BOOSTS STAMINA</strong>
                        <span>Daily vitality support</span>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="pg-benefit-item">
                    <div class="pg-benefit-icon">
                        <i class="bi bi-activity"></i>
                    </div>

                    <div>
                        <strong>ENHANCES VITALITY</strong>
                        <span>Made for men's wellness</span>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="pg-benefit-item">
                    <div class="pg-benefit-icon">
                        <i class="bi bi-star-fill"></i>
                    </div>

                    <div>
                        <strong>HERBAL WELLNESS BLEND</strong>
                        <span>12 traditionally used herbs</span>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="pg-benefit-item">
                    <div class="pg-benefit-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div>
                        <strong>QUALITY & TRUST</strong>
                        <span>Secure online ordering</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="pg-products">
    <div class="container">

        <div class="pg-section-head">
            <div>
                <span class="pg-section-kicker">PURUSHAM GOLD</span>
                <h2>Our Premium Products</h2>
            </div>

            <a href="<?php echo e(route('products.index')); ?>" class="pg-view-all">
                VIEW ALL
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </div>

        <div class="row g-4 pg-product-grid">

            <?php $__currentLoopData = $homeProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $variant = $product->variants->sortBy(function ($item) {
                        return $item->sale_price ?? $item->price;
                    })->first();

                    $sellingPrice = $variant
                        ? ($variant->sale_price ?? $variant->price)
                        : 0;

                    $regularPrice = $variant
                        ? $variant->price
                        : 0;

                    $hasSale = $variant
                        && $variant->sale_price
                        && $variant->sale_price < $variant->price;
                ?>

                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="pg-product-card">

                        
                        <div class="pg-product-image">

                            <?php if($hasSale): ?>
                                <span class="pg-sale-badge">SALE</span>
                            <?php endif; ?>

                            <?php if($product->featured_image): ?>
                                <img src="<?php echo e(asset('storage/' . $product->featured_image)); ?>"
                                     alt="<?php echo e($product->name); ?>">
                            <?php else: ?>
                                <div class="pg-product-placeholder">
                                    <i class="bi bi-box-seam"></i>
                                </div>
                            <?php endif; ?>

                        </div>

                        
                        <div class="pg-product-content">

                            <h3><?php echo e($product->name); ?></h3>

                            <?php if($product->reviews->count()): ?>
                                <div class="pg-product-rating">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star-fill"></i>
                                    <?php endfor; ?>

                                    <span>
                                        (<?php echo e($product->reviews->where('is_approved', 1)->count()); ?>)
                                    </span>
                                </div>
                            <?php endif; ?>

                            <div class="pg-product-price">

                                <strong>
                                    ₹<?php echo e(number_format($sellingPrice, 2)); ?>

                                </strong>

                                <?php if($hasSale): ?>
                                    <del>
                                        ₹<?php echo e(number_format($regularPrice, 2)); ?>

                                    </del>
                                <?php endif; ?>

                            </div>

                            <a href="<?php echo e(route('products.show', $product->slug)); ?>"
                               class="btn btn-gold">
                                View Product
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </div>

                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

    </div>
</section>

<section class="pg-why">
    <div class="container">

        <div class="pg-why-head">
            <span class="pg-section-kicker">WHY PURUSHAM GOLD</span>

            <h2>
                Crafted For Your
                <span>Daily Wellness</span>
            </h2>

            <p>
                A premium herbal wellness blend made with carefully
                selected ingredients and crafted for everyday use.
            </p>
        </div>

        <div class="row g-4">

            
            <div class="col-12 col-md-4">
                <div class="pg-why-card">

                    <div class="pg-why-number">01</div>

                    <div class="pg-why-icon">
                        <i class="bi bi-star-fill"></i>
                    </div>

                    <h3>12 Powerful Herbs</h3>

                    <p>
                        A carefully crafted blend featuring 12 selected
                        herbs enriched with Shilajit.
                    </p>

                </div>
            </div>

            
            <div class="col-12 col-md-4">
                <div class="pg-why-card">

                    <div class="pg-why-number">02</div>

                    <div class="pg-why-icon">
                        <i class="bi bi-gem"></i>
                    </div>

                    <h3>Premium Quality</h3>

                    <p>
                        Made with attention to quality, presentation and
                        a premium everyday wellness experience.
                    </p>

                </div>
            </div>

            
            <div class="col-12 col-md-4">
                <div class="pg-why-card">

                    <div class="pg-why-number">03</div>

                    <div class="pg-why-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <h3>Trusted Experience</h3>

                    <p>
                        Simple online ordering with secure checkout and
                        reliable order tracking.
                    </p>

                </div>
            </div>

        </div>

    </div>
</section>

<section class="pg-power">
    <div class="container">

        <div class="row align-items-center g-5">

            
            <div class="col-lg-6">
                <div class="pg-power-image">

                    <div class="pg-power-glow"></div>

                    <div class="pg-power-frame">
                        <img src="<?php echo e(asset('assets/frontend/images/purusham-gold-home-hero.png')); ?>"
                             alt="Purusham Gold">
                    </div>

                    <div class="pg-power-badge">
                        <strong>12</strong>
                        <span>POWERFUL<br>HERBS</span>
                    </div>

                </div>
            </div>

            
            <div class="col-lg-6">
                <div class="pg-power-content">

                    <span class="pg-section-kicker">
                        THE PURUSHAM GOLD FORMULA
                    </span>

                    <h2>
                          Traditional Herbs.
                        <span>Premium Wellness.</span>
                    </h2>

                    <p class="pg-power-intro">
                        Purusham Gold brings together a carefully selected
                        blend of traditionally used Indian herbs enriched
                        with Shilajit for a premium daily wellness experience.
                    </p>

                    <div class="pg-power-points">

                        <div class="pg-power-point">
                            <div class="pg-power-point-icon">
                                <i class="bi bi-star-fill"></i>
                            </div>

                            <div>
                                <strong>12 Powerful Herbs</strong>
                                <span>
                                    Carefully selected herbal ingredients.
                                </span>
                            </div>
                        </div>

                        <div class="pg-power-point">
                            <div class="pg-power-point-icon">
                                <i class="bi bi-lightning-charge"></i>
                            </div>

                            <div>
                                <strong>Daily Vitality Support</strong>
                                <span>
                                    Crafted for everyday men's wellness.
                                </span>
                            </div>
                        </div>

                        <div class="pg-power-point">
                            <div class="pg-power-point-icon">
                                <i class="bi bi-gem"></i>
                            </div>

                            <div>
                                <strong>Premium Blend</strong>
                                <span>
                                    A refined wellness formula with a premium feel.
                                </span>
                            </div>
                        </div>

                    </div>

                    <a href="<?php echo e(route('products.index')); ?>"
                       class="btn btn-gold">
                        Discover Purusham Gold
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>
            </div>

        </div>

    </div>
</section>

<section class="pg-reviews">
    <div class="container">

        <div class="pg-reviews-head">
            <span class="pg-section-kicker">CUSTOMER REVIEWS</span>

            <h2>
                What Our Customers
                <span>Say About Us</span>
            </h2>

            <p>
                Real experiences from customers who chose Purusham Gold
                for their daily wellness routine.
            </p>
        </div>

        <div class="pg-review-section-content">

            <?php
                $homeReviews = \App\Models\Review::with('product')
                    ->where('is_approved', 1)
                    ->latest()
                    ->take(10)
                    ->get();
            ?>

            <?php if($homeReviews->count()): ?>
                <div class="pg-review-marquee">
                    <div class="pg-review-marquee-track">
                        <div class="pg-review-marquee-group">
                            <?php $__currentLoopData = $homeReviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo $__env->make('frontend.partials.review-card', compact('review'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <div class="pg-review-marquee-group" aria-hidden="true">
                            <?php $__currentLoopData = $homeReviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo $__env->make('frontend.partials.review-card', compact('review'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            <?php else: ?>

                <div class="col-12">
                    <div class="pg-review-empty">
                        <i class="bi bi-chat-quote"></i>
                        <p>Customer reviews will appear here.</p>
                    </div>
                </div>

            <?php endif; ?>

        </div>

    </div>
</section>

<section class="pg-blog-home">
    <div class="container">
        <div class="pg-section-head">
            <div>
                <span class="pg-section-kicker">FROM THE JOURNAL</span>
                <h2>Wellness Insights</h2>
            </div>

            <a href="<?php echo e(route('blogs.index')); ?>" class="btn btn-gold">
                View All Blogs <i class="bi bi-arrow-up-right"></i>
            </a>
        </div>

        <div id="homeBlogsCarousel" class="carousel slide" data-bs-ride="false">
            <div class="carousel-inner">
                <?php $__currentLoopData = $homeBlogs->chunk(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blogChunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="carousel-item <?php echo e($loop->first ? 'active' : ''); ?>">
                        <div class="row g-4">
                            <?php $__currentLoopData = $blogChunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <?php echo $__env->make('frontend.blogs.partials.card', compact('blog'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <?php if($homeBlogs->count() > 3): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#homeBlogsCarousel" data-bs-slide="prev" aria-label="Previous blogs">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#homeBlogsCarousel" data-bs-slide="next" aria-label="Next blogs">
                    <i class="bi bi-chevron-right"></i>
                </button>
            <?php endif; ?>
        </div>
    </div>
</section>
<section class="pg-cta">
    <div class="container">

        <div class="pg-cta-box">

            <div class="pg-cta-glow"></div>

            <div class="pg-cta-content">

                <span class="pg-section-kicker">
                    PURUSHAM GOLD
                </span>

                <h2>
                    Make Wellness A
                    <span>Daily Ritual.</span>
                </h2>

                <p>
                    Discover our premium herbal wellness range
                    crafted for men's daily vitality.
                </p>

                <a href="<?php echo e(route('products.index')); ?>"
                   class="btn btn-gold">
                    Shop Now
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

            <div class="pg-cta-circle">
                <span>12</span>
                <small>POWERFUL<br>HERBS</small>
            </div>

        </div>

    </div>
</section>

<section class="pg-newsletter">
    <div class="container">
        <div class="pg-newsletter-box">
            <div class="pg-newsletter-content">
                <span class="pg-section-kicker">STAY CONNECTED</span>
                <h2>Join The <span>Purusham Community</span></h2>
                <p>Get product updates, wellness insights and exclusive offers directly in your inbox.</p>
            </div>

            <form class="pg-newsletter-form" id="newsletterForm" action="<?php echo e(route('newsletter.subscribe')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="pg-newsletter-input">
                    <i class="bi bi-envelope"></i>
                    <input type="email" name="email" placeholder="Enter your email address" required>
                </div>
                <button type="submit" class="btn btn-gold">
                    Subscribe
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</section>
<?php $__env->startPush('scripts'); ?>
<script>
$('#newsletterForm').on('submit', function (event) {
    event.preventDefault();

    const form = $(this);
    const button = form.find('button[type="submit"]');

    button.prop('disabled', true).html(
        '<span class="spinner-border spinner-border-sm me-2"></span> Subscribing...'
    );

    $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: form.serialize(),
        success: function (response) {
            if (response.success) {
                showToast('success', response.message);
                form[0].reset();
            }
        },
        error: function (xhr) {
            showToast('error', xhr.responseJSON?.message || 'Unable to subscribe right now.');
        },
        complete: function () {
            button.prop('disabled', false).html(
                'Subscribe <i class="bi bi-arrow-right"></i>'
            );
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\pages\home.blade.php ENDPATH**/ ?>