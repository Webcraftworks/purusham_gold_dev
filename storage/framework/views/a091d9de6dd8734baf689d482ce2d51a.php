<?php if($products->count()): ?>

    <div class="row g-4">

        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <?php
                $variant = $product->variants
                    ->sortBy(function ($variant) {
                        return $variant->sale_price ?? $variant->price;
                    })
                    ->first();

                $price = $variant
                    ? ($variant->sale_price ?? $variant->price)
                    : null;

                $originalPrice = ($variant && $variant->sale_price)
                    ? $variant->price
                    : null;

                $hasSale = $variant && $variant->sale_price !== null;

                $inStock = $product->variants->sum('stock') > 0;
                $isComingSoon = $product->status === 'coming_soon';
                $canPurchase = $product->status === 'active' && $inStock;
                $image = $product->featured_image;

                if (!$image && $product->images->count()) {
                    $image = $product->images->sortBy('sort_order')->first()->image;
                }

                $approvedReviews = $product->reviews
                    ? $product->reviews->where('is_approved', true)
                    : collect();

                $reviewCount = $approvedReviews->count();

                $averageRating = $reviewCount
                    ? round($approvedReviews->avg('rating'), 1)
                    : 0;
            ?>


            <div class="col-12 col-md-6 col-xl-3">

                <div class="product-card h-100">

                    
                    <div class="product-card-image">

                        <a href="<?php echo e(route('products.show', $product->slug)); ?>">

                          <?php if($image): ?>

                                <img
                                    src="<?php echo e(asset('storage/' . ltrim($image, '/'))); ?>"
                                    alt="<?php echo e($product->name); ?>"
                                    class="product-card-img"
                                    loading="lazy"
                                >

                            <?php else: ?>

                                <div class="product-no-image">
                                    <i class="bi bi-image"></i>
                                </div>

                            <?php endif; ?>

                        </a>


                        
                        <?php if($hasSale): ?>

                            <span class="product-badge sale-badge">
                                SALE
                            </span>

                        <?php endif; ?>

                        <?php if($product->badge): ?>
                            <span class="product-badge custom-product-badge">
                                <?php echo e(str_replace('_', ' ', strtoupper($product->badge))); ?>

                            </span>
                        <?php endif; ?>


                        
                        <?php if($isComingSoon): ?>
                            <span class="product-badge coming-soon-badge">
                                COMING SOON
                            </span>
                        <?php elseif(!$inStock): ?>
                            <span class="product-badge stock-badge">
                                OUT OF STOCK
                            </span>
                        <?php endif; ?>

                    </div>


                    
                    <div class="product-card-content">

                        <h3 class="product-card-title">

                            <a href="<?php echo e(route('products.show', $product->slug)); ?>">
                                <?php echo e($product->name); ?>

                            </a>

                        </h3>


                        
                        <?php if($reviewCount > 0): ?>

                            <div class="product-rating">

                                <span class="stars">

                                    <?php for($i = 1; $i <= 5; $i++): ?>

                                        <?php if($i <= floor($averageRating)): ?>
                                            ★
                                        <?php elseif($i - $averageRating < 1): ?>
                                            ★
                                        <?php else: ?>
                                            ☆
                                        <?php endif; ?>

                                    <?php endfor; ?>

                                </span>
                                <span class="totalRating">4.8</span>
                                <span class="review-count">
                                    (<?php echo e($reviewCount); ?>)
                                </span>

                            </div>

                        <?php endif; ?>


                        
                        <?php if($price !== null): ?>

                            <div class="product-card-price">

                                ₹<?php echo e(number_format($price, 2)); ?>


                                <?php if($originalPrice): ?>

                                    <del>
                                        ₹<?php echo e(number_format($originalPrice, 2)); ?>

                                    </del>

                                <?php endif; ?>

                            </div>

                        <?php endif; ?>


                        
                        <?php if($isComingSoon): ?>

                            <a
                                href="<?php echo e(route('products.show', $product->slug)); ?>"
                                class="btn btn-outline-gold product-view-btn"
                            >
                                Coming Soon
                                <i class="bi bi-clock"></i>
                            </a>

                        <?php elseif($inStock): ?>

                            <a
                                href="<?php echo e(route('products.show', $product->slug)); ?>"
                                class="btn btn-gold product-view-btn"
                                style="background:#d4af3c !important;color:#000 !important"
                            >
                                View Product
                                <i class="bi bi-arrow-up-right"></i>
                            </a>

                        <?php else: ?>

                            <a
                                href="<?php echo e(route('products.show', $product->slug)); ?>"
                                class="btn btn-outline-secondary product-view-btn"
                            >
                                View Product
                                <i class="bi bi-arrow-up-right"></i>
                            </a>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>

<?php else: ?>

    <div class="text-center py-5">

        <div class="empty-products-icon">
            <i class="bi bi-box-seam"></i>
        </div>

        <h3 class="text-white mt-3">
            No Products Found
        </h3>

        <p class="text-muted">
            Try searching with a different keyword.
        </p>

    </div>

<?php endif; ?>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views/frontend/products/partials/cards.blade.php ENDPATH**/ ?>