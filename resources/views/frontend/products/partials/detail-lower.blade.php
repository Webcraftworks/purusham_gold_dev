<div class="product-detail-lower">

    @if($product->description)
        <div class="product-description">
            <h4>Description</h4>
            <div class="mt-3">
                {!! nl2br(e($product->description)) !!}
            </div>
        </div>
    @endif

    @if($product->faqs->count())
        <section class="product-faqs mt-5">
            <span class="section-subtitle">PRODUCT FAQS</span>
            <h2 class="section-title">Questions & Answers</h2>

            <div class="accordion mt-4" id="productFaqAccordion">
                @foreach($product->faqs as $index => $faq)
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="productFaqHeading{{ $faq->id }}">
                            <button class="accordion-button {{ $index ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#productFaq{{ $faq->id }}" aria-expanded="{{ $index ? 'false' : 'true' }}" aria-controls="productFaq{{ $faq->id }}">
                                {{ $faq->question }}
                            </button>
                        </h3>
                        <div id="productFaq{{ $faq->id }}" class="accordion-collapse collapse {{ $index ? '' : 'show' }}" data-bs-parent="#productFaqAccordion">
                            <div class="accordion-body">{{ $faq->answer }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="product-reviews mt-5">
        <div class="reviews-header mb-4">
            <span class="section-subtitle">CUSTOMER REVIEWS</span>
            <h2 class="section-title">Reviews & Ratings</h2>
        </div>

        <!-- <div class="review-summary mb-5">
            <div class="rating-number">{{ number_format($averageRating, 1) }}</div>
            <div>
                <div class="rating-stars">
                    @for($i = 1; $i <= 5; $i++)
                        {{ $i <= round($averageRating) ? '★' : '☆' }}
                    @endfor
                </div>
                <small>{{ $approvedReviewsCount }} reviews</small>
            </div>
        </div> -->

        <div id="productReviewCarousel" class="review-slider carousel slide" data-bs-ride="carousel" data-bs-interval="6000">
            <div class="carousel-inner">
                @forelse($product->reviews as $index => $review)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <div class="review-item">
                            <div class="review-top">
                                <strong>{{ $review->name }}</strong>
                                <span class="review-stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        {{ $i <= $review->rating ? '★' : '☆' }}
                                    @endfor
                                </span>
                            </div>

                            <p class="mt-2 mb-0">{{ $review->review }}</p>

                            @if($review->image)
                                @if($review->media_type === 'video' || (!$review->media_type && \Illuminate\Support\Str::endsWith(strtolower($review->image), ['.mp4', '.mov', '.webm', '.avi'])))
                                    <video class="review-media mt-3" controls playsinline preload="metadata">
                                        <source src="{{ asset('storage/' . $review->image) }}">
                                    </video>
                                @else
                                    <img class="review-media mt-3" src="{{ asset('storage/' . $review->image) }}" alt="Review by {{ $review->name }}" loading="lazy">
                                @endif
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="carousel-item active">
                        <p class="text-muted mb-0">No reviews yet. Be the first to review this product.</p>
                    </div>
                @endforelse
            </div>

            @if($product->reviews->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#productReviewCarousel" data-bs-slide="prev" aria-label="Previous review">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#productReviewCarousel" data-bs-slide="next" aria-label="Next review">
                    <span class="carousel-control-next-icon"></span>
                </button>
            @endif
        </div>

        @auth
            <div class="review-form mt-5">
                <h3>Write a Review</h3>
                <form id="reviewForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <select name="rating" class="form-select" required>
                            <option value="">Select Rating</option>
                            <option value="5">★★★★★ — Excellent</option>
                            <option value="4">★★★★ — Very Good</option>
                            <option value="3">★★★ — Good</option>
                            <option value="2">★★ — Fair</option>
                            <option value="1">★ — Poor</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Your Review</label>
                        <textarea name="review" class="form-control" rows="5" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Photo or Video <span class="text-muted">(optional)</span></label>
                        <label class="review-upload-zone" for="reviewMedia">
                            <i class="bi bi-cloud-arrow-up"></i>
                            <span class="review-upload-title">Add a photo or video</span>
                            <span class="review-upload-subtitle">Tap to choose a file</span>
                            <span class="review-upload-file" id="reviewMediaName">JPG, PNG, WebP up to 1 MB or video up to 15 MB</span>
                        </label>
                        <input type="file" name="media" id="reviewMedia" class="visually-hidden" accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm,video/x-msvideo">
                    </div>
                    <button type="submit" class="btn btn-gold">Submit Review</button>
                </form>
            </div>
        @else
            <div class="review-login-box mt-5">
                <p>Please login to write a review.</p>
                <a href="{{ route('login') }}" class="btn btn-gold">Login to Review</a>
            </div>
        @endauth
    </section>

</div>
