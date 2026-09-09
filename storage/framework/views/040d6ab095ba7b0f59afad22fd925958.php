<?php $__env->startSection('title', 'Purusham Gold | Premium Herbal Wellness'); ?>

<?php
    $featuredProduct = $homeProducts->first();
    $featuredVariant = $featuredProduct?->variants
        ?->sortBy(fn ($variant) => $variant->sale_price ?? $variant->price)
        ->first();
    $featuredImage = $featuredProduct?->featured_image
        ?: $featuredProduct?->images?->first()?->image;
    $featuredFaqs = $featuredProduct?->faqs ?? collect();
?>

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

                    <h2>Premium Herbal Wellness For Modern Men</h2>

                    <p>
                        A premium herbal wellness formula crafted with traditionally
                        used herbs to support everyday energy, stamina and vitality.
                    </p>

                    <div class="pg-hero-actions">

                        <a href="<?php echo e(route('products.index')); ?>"
                           class="btn btn-gold">
                            Shop Now
                            <i class="bi bi-arrow-right"></i>
                        </a>

                                <a href="#ingredients"
                                    class="btn btn-outline-gold">
                                     Explore Ingredients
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

                    
                    <div class="pg-hero-logo pg-hero-product">
                        <img
                            src="<?php echo e($featuredImage ? asset('storage/' . ltrim($featuredImage, '/')) : asset('assets/frontend/images/purusham-gold-home-hero.png')); ?>"
                            alt="<?php echo e($featuredProduct?->name ?? 'Purusham Gold herbal wellness product'); ?>"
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
                        <strong>DAILY WELLNESS</strong>
                        <span>Support your everyday routine</span>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="pg-benefit-item">
                    <div class="pg-benefit-icon">
                        <i class="bi bi-activity"></i>
                    </div>

                    <div>
                        <strong>MEN'S WELLNESS</strong>
                        <span>Designed for modern men</span>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="pg-benefit-item">
                    <div class="pg-benefit-icon">
                        <i class="bi bi-star-fill"></i>
                    </div>

                    <div>
                        <strong>12 HERBAL INGREDIENTS</strong>
                        <span>Traditionally used herbs</span>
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


<section class="home-funnel-section home-about-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="home-funnel-image">
                    <img src="<?php echo e($featuredImage ? asset('storage/' . ltrim($featuredImage, '/')) : asset('assets/frontend/images/purusham-gold-home-hero1.png')); ?>" alt="<?php echo e($featuredProduct?->name ?? 'Purusham Gold product'); ?>" loading="lazy">
                </div>
            </div>
            <div class="col-lg-6">
                <span class="pg-section-kicker">THE PURUSHAM APPROACH</span>
                <h2>What Is <span>Purusham Gold?</span></h2>
                <h3>Men's Wellness, Made Simple.</h3>
                <p>Purusham Gold is a premium herbal wellness formula created for men who want to make strength, stamina, vitality and everyday wellness part of their routine.</p>
                <ul class="home-check-list">
                    <li>Made with traditionally used herbal ingredients</li>
                    <li>Designed specifically for men's wellness</li>
                    <li>Easy to include in a daily routine</li>
                    <li>Premium product presentation</li>
                    <li>Created for modern lifestyles</li>
                </ul>
                <a href="<?php echo e($featuredProduct ? route('products.show', $featuredProduct->slug) : route('products.index')); ?>" class="btn btn-gold">Discover The Formula <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<section class="home-funnel-section home-audience-section">
    <div class="container">
        <div class="home-funnel-heading text-center">
            <span class="pg-section-kicker">MADE FOR REAL ROUTINES</span>
            <h2>Built For The <span>Modern Man</span></h2>
            <p>Wellness support that fits into the days you already live.</p>
        </div>
        <div class="row g-4">
            <?php $__currentLoopData = [
                ['01', 'Busy Workdays', 'For men managing demanding work and daily responsibilities.', 'bi-briefcase'],
                ['02', 'Active Lifestyle', 'For men who want wellness to complement an active lifestyle.', 'bi-activity'],
                ['03', 'Daily Energy & Vitality', 'For men looking to support everyday vitality.', 'bi-lightning-charge'],
                ['04', 'Consistent Wellness', 'For men who want to build a simple daily wellness routine.', 'bi-arrow-repeat'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $audience): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-12 col-md-6 col-lg-3">
                    <article class="home-audience-card"><span><?php echo e($audience[0]); ?></span><i class="bi <?php echo e($audience[3]); ?>"></i><h3><?php echo e($audience[1]); ?></h3><p><?php echo e($audience[2]); ?></p></article>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<section id="ingredients" class="home-funnel-section home-ingredients-section">
    <div class="container">
        <div class="home-funnel-heading">
            <span class="pg-section-kicker">FORMULA TRANSPARENCY</span>
            <h2>12 Powerful Herbs. <span>One Complete Wellness Formula.</span></h2>
            <p>Carefully selected traditionally used ingredients brought together for a modern men's wellness routine.</p>
        </div>
        <div class="row g-3">
            <?php $__currentLoopData = [
                ['Traditionally Used', 'Herbal ingredients selected for a considered daily routine.', 'bi-flower1'],
                ['12 Ingredients', 'A thoughtfully brought-together wellness formula.', 'bi-layers'],
                ["Men's Wellness", "Created around everyday strength, stamina and vitality.", 'bi-person-heart'],
                ['Clear Details', 'Check the product page and label for complete information.', 'bi-file-earmark-text'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ingredient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-6 col-lg-3"><div class="home-ingredient-card"><i class="bi <?php echo e($ingredient[2]); ?>"></i><strong><?php echo e($ingredient[0]); ?></strong><span><?php echo e($ingredient[1]); ?></span></div></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="text-center mt-4"><a href="<?php echo e($featuredProduct ? route('products.show', $featuredProduct->slug) : route('products.index')); ?>" class="pg-view-all">View Ingredient Details <i class="bi bi-arrow-up-right"></i></a></div>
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

                    <div class="pg-product-card" onclick="window.location='<?php echo e(route('products.show', $product->slug)); ?>'" style="cursor: pointer;">

                        

                        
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

<section class="home-funnel-section home-routine-section">
    <div class="container">
        <div class="home-funnel-heading text-center">
            <span class="pg-section-kicker">HOW TO USE</span>
            <h2>Make Purusham Gold Part Of Your <span>Daily Routine</span></h2>
            <p>Enjoy one simple serving as part of your daily wellness routine.</p>
        </div>
        <div class="row g-4">
            <?php $__currentLoopData = [
                ['01', 'Measure Your Serving', 'Take approximately 1 tablespoon (10 g) of Purusham Gold powder.', 'bi-flower3'],
                ['02', 'Consume Directly', 'Place the measured powder directly into your mouth and consume it comfortably.', 'bi-hand-index-thumb'],
                ['03', 'Follow With Milk Or Water', 'Drink water or milk after consumption. For the best experience, enjoy it with milk.', 'bi-cup-hot'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-4"><article class="home-routine-card"><span><?php echo e($step[0]); ?></span><i class="bi <?php echo e($step[3]); ?>"></i><h3><?php echo e($step[1]); ?></h3><p><?php echo e($step[2]); ?></p></article></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<section class="home-funnel-section home-quality-section">
    <div class="container">
        <div class="home-funnel-heading text-center"><span class="pg-section-kicker">A REFINED DAILY EXPERIENCE</span><h2>Why Choose <span>Purusham Gold?</span></h2></div>
        <div class="row g-4">
            <?php $__currentLoopData = [
                ["12 Herbal Ingredients", "Traditionally used herbs selected for a complete men's wellness formula.", 'bi-flower1'],
                ["Men's Wellness Focus", "Created specifically around modern men's everyday wellness.", 'bi-person-check'],
                ['Premium Experience', 'Thoughtfully presented from formulation to packaging.', 'bi-gem'],
                ['Simple Daily Routine', 'Designed to fit easily into your everyday lifestyle.', 'bi-arrow-repeat'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reason): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-12 col-md-6 col-lg-3"><article class="home-quality-card"><i class="bi <?php echo e($reason[2]); ?>"></i><h3><?php echo e($reason[0]); ?></h3><p><?php echo e($reason[1]); ?></p></article></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<section class="home-funnel-section home-faq-section">
    <div class="container">
        <div class="home-funnel-heading text-center"><span class="pg-section-kicker">NEED TO KNOW</span><h2>Frequently Asked <span>Questions</span></h2></div>
        <div class="accordion home-faq-accordion" id="homeFaqAccordion">
            <?php $__empty_1 = true; $__currentLoopData = $featuredFaqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button <?php echo e($loop->first ? '' : 'collapsed'); ?>" type="button" data-bs-toggle="collapse" data-bs-target="#homeFaq<?php echo e($faq->id); ?>" aria-expanded="<?php echo e($loop->first ? 'true' : 'false'); ?>"><?php echo e($faq->question); ?></button></h3><div id="homeFaq<?php echo e($faq->id); ?>" class="accordion-collapse collapse <?php echo e($loop->first ? 'show' : ''); ?>" data-bs-parent="#homeFaqAccordion"><div class="accordion-body"><?php echo e($faq->answer); ?></div></div></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php $__currentLoopData = [
                    ['What is Purusham Gold?', "Purusham Gold is a premium herbal wellness formula designed for men's everyday strength, stamina and vitality routine."],
                    ['How should I use it?', 'Follow the recommended serving and directions provided on the product label.'],
                    ['Who is it designed for?', "It is designed for adult men who want to make a simple wellness routine part of their lifestyle."],
                    ['Can I use it with medicines or supplements?', 'If you take medicines, have a health condition or are unsure about compatibility, consult a qualified healthcare professional before use.'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button <?php echo e($loop->first ? '' : 'collapsed'); ?>" type="button" data-bs-toggle="collapse" data-bs-target="#homeFallbackFaq<?php echo e($loop->index); ?>" aria-expanded="<?php echo e($loop->first ? 'true' : 'false'); ?>"><?php echo e($faq[0]); ?></button></h3><div id="homeFallbackFaq<?php echo e($loop->index); ?>" class="accordion-collapse collapse <?php echo e($loop->first ? 'show' : ''); ?>" data-bs-parent="#homeFaqAccordion"><div class="accordion-body"><?php echo e($faq[1]); ?></div></div></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>
        <div class="text-center mt-4"><a href="<?php echo e(route('faq')); ?>" class="pg-view-all">View More FAQs <i class="bi bi-arrow-up-right"></i></a></div>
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
                    <h2>Men's Wellness Guide</h2>
            </div>

            <a href="<?php echo e(route('blogs.index')); ?>" class="btn btn-gold">
                    View All Articles <i class="bi bi-arrow-up-right"></i>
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
                    Make Men's Wellness A
                    <span>Daily Ritual.</span>
                </h2>

                <p>
                    Discover Purusham Gold - a premium herbal wellness formula designed to support men's everyday strength, stamina and vitality.
                </p>

                <a href="<?php echo e(route('products.index')); ?>"
                   class="btn btn-gold">
                    Shop Purusham Gold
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
<?php $__env->startPush('styles'); ?>
<style>
.home-funnel-section{padding:96px 0;background:#0d0c0a;color:#f5eee2}
.home-funnel-section:nth-of-type(even){background:#12100d}
.home-funnel-section h2{margin:12px 0 14px;color:#f5eee2;font-size:clamp(2rem,4vw,3.6rem);font-weight:500;line-height:1.08}
.home-funnel-section h2 span{color:var(--pg-gold)}
.home-funnel-section h3{color:#f5eee2;font-size:1.2rem;font-weight:600}
.home-funnel-section p{color:var(--pg-muted);line-height:1.75}
.home-funnel-heading{max-width:760px;margin-bottom:42px}
.home-funnel-heading.text-center{margin-right:auto;margin-left:auto}
.home-funnel-heading>p{margin-bottom:0}
.home-funnel-image{display:grid;min-height:430px;place-items:center;border:1px solid rgba(212,175,55,.28);background:radial-gradient(circle,rgba(212,175,55,.16),transparent 58%),#090909}
.home-funnel-image img{width:100%;height:430px;object-fit:contain}
.home-check-list{display:grid;gap:11px;margin:24px 0;padding:0;list-style:none;color:#f5eee2;font-size:14px}
.home-check-list li:before{margin-right:10px;color:var(--pg-gold);content:'\2713';font-weight:800}
.home-audience-card,.home-ingredient-card,.home-routine-card,.home-quality-card{height:100%;padding:26px;border:1px solid rgba(212,175,55,.2);background:linear-gradient(145deg,rgba(212,175,55,.08),rgba(17,16,12,.92));transition:transform .2s ease,border-color .2s ease}
.home-audience-card:hover,.home-ingredient-card:hover,.home-routine-card:hover,.home-quality-card:hover{transform:translateY(-4px);border-color:var(--pg-gold)}
.home-audience-card>span,.home-routine-card>span{display:block;color:var(--pg-gold);font-size:12px;letter-spacing:.18em}
.home-audience-card i,.home-ingredient-card i,.home-routine-card i,.home-quality-card i{display:block;margin:24px 0 18px;color:var(--pg-gold);font-size:28px}
.home-audience-card h3,.home-ingredient-card strong,.home-routine-card h3,.home-quality-card h3{display:block;margin-bottom:8px;color:#f5eee2;font-size:17px}
.home-audience-card p,.home-ingredient-card span,.home-routine-card p,.home-quality-card p{margin:0;font-size:13px}
.home-ingredient-disclosure{display:flex;gap:14px;margin-bottom:24px;padding:18px;border-left:2px solid var(--pg-gold);background:rgba(212,175,55,.07)}
.home-ingredient-disclosure i{color:var(--pg-gold);font-size:22px}.home-ingredient-disclosure strong{color:#f5eee2}.home-ingredient-disclosure p{margin:5px 0 0;font-size:13px}
.home-faq-accordion{max-width:860px;margin:0 auto}.home-faq-accordion .accordion-item{border-color:rgba(212,175,55,.2);background:#0b0a08}.home-faq-accordion .accordion-button{color:#f5eee2;background:#0b0a08;box-shadow:none}.home-faq-accordion .accordion-button:not(.collapsed){color:#080808;background:var(--pg-gold)}.home-faq-accordion .accordion-body{color:var(--pg-muted)}
.pg-hero-product img{width:100%;height:100%;object-fit:contain;filter:drop-shadow(0 20px 28px rgba(0,0,0,.55))}.pg-hero-product{display:grid;place-items:center;min-height:320px}
.home-section-link{color:var(--pg-gold);font-weight:700}
@media (max-width:767.98px){.home-funnel-section{padding:68px 0}.home-funnel-image,.home-funnel-image img{min-height:300px;height:300px}.home-funnel-heading{margin-bottom:28px}.home-ingredient-disclosure{font-size:13px}.pg-hero-product{min-height:265px}}
</style>
<?php $__env->stopPush(); ?>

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

<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\sohrab\purusham_gold_dev\resources\views/frontend/pages/home.blade.php ENDPATH**/ ?>