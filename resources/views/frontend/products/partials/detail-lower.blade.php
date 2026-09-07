<div class="product-detail-lower">

    @if($product->description)
        <div class="product-description text-center">
            <h4>Purusham Gold {{ $product->name }}</h4>
            <div class="mt-3">
                <p>{!! nl2br(e($product->description)) !!}</p>  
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

        <section class="product-reviews-section">

    @php
        $reviews = $product->reviews;
        $totalReviews = $reviews->count();

        $averageRating = $totalReviews > 0
            ? round($reviews->avg('rating'), 2)
            : 0;
    @endphp

    <!-- ================= REVIEW SUMMARY ================= -->
    <div class="product-reviews-section__summary">

        <h2 class="product-reviews-section__heading">
            Customer Reviews
        </h2>

        <div class="product-reviews-section__summary-row">

            <!-- Overall Rating -->
            <div class="product-reviews-section__overall">

                <div class="product-reviews-section__overall-rating">
                    <span class="product-reviews-section__stars">
                        @for($i = 1; $i <= 5; $i++)
                            {{ $i <= round($averageRating) ? '★' : '☆' }}
                        @endfor
                    </span>

                    <span class="product-reviews-section__rating-number">
                        {{ number_format($averageRating, 2) }} out of 5
                    </span>
                </div>

                <div class="product-reviews-section__based">
                    Based on {{ $totalReviews }} {{ $totalReviews == 1 ? 'review' : 'reviews' }}
                </div>

            </div>


            <!-- Rating Breakdown -->
            <div class="product-reviews-section__breakdown">

                @for($rating = 5; $rating >= 1; $rating--)
                    @php
                        $count = $reviews->where('rating', $rating)->count();

                        $percentage = $totalReviews > 0
                            ? ($count / $totalReviews) * 100
                            : 0;
                    @endphp

                    <div class="product-reviews-section__rating-row">

                        <span class="product-reviews-section__rating-stars">
                            @for($i = 1; $i <= 5; $i++)
                                {{ $i <= $rating ? '★' : '☆' }}
                            @endfor
                        </span>

                        <div class="product-reviews-section__progress">
                            <div
                                class="product-reviews-section__progress-fill"
                                style="width: {{ $percentage }}%;">
                            </div>
                        </div>

                        <span class="product-reviews-section__rating-count">
                            {{ $count }}
                        </span>

                    </div>

                @endfor

            </div>


            <!-- Write Review Button -->
            <div class="product-reviews-section__write">

                @auth
                    <button
                        type="button"
                        class="product-reviews-section__write-btn"
                        id="openReviewFormBtn">
                        Write a review
                    </button>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="product-reviews-section__write-btn">
                        Write a review
                    </a>
                @endauth

            </div>

        </div>

    </div>


    <!-- ================= SORT ================= -->
    @if($totalReviews > 0)

        <div class="product-reviews-section__sort-box">

            <button
                type="button"
                class="product-reviews-section__sort-btn"
                id="productReviewSortBtn">

                <span id="productReviewSortText">Most Recent</span>

                <i class="bi bi-chevron-down"></i>

            </button>

            <div
                class="product-reviews-section__sort-menu"
                id="productReviewSortMenu">

                <button type="button" data-sort="recent">
                    Most Recent
                </button>

                <button type="button" data-sort="highest">
                    Highest Rated
                </button>

                <button type="button" data-sort="lowest">
                    Lowest Rated
                </button>

            </div>

        </div>

    @endif


    <!-- ================= REVIEWS ================= -->
        @if($totalReviews > 0)

            <div
                class="product-reviews-section__grid"
                id="productReviewsGrid">

                @foreach($reviews as $index => $review)

                    <article
                        class="product-reviews-section__review-card"
                        data-index="{{ $index }}"
                        data-rating="{{ $review->rating }}"
                        data-date="{{ $review->created_at ? $review->created_at->timestamp : 0 }}">

                        <!-- Top -->
                        <div class="product-reviews-section__card-top">

                            <div class="product-reviews-section__card-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    {{ $i <= $review->rating ? '★' : '☆' }}
                                @endfor
                            </div>

                            <div class="product-reviews-section__date">
                                {{ $review->created_at ? $review->created_at->format('d/m/Y') : '' }}
                            </div>

                        </div>


                        <!-- User -->
                        <div class="product-reviews-section__user">

                            <div class="product-reviews-section__avatar">
                                <i class="bi bi-person"></i>
                            </div>

                            <div class="product-reviews-section__user-name">
                                {{ $review->name }}

                                @if($review->is_verified ?? false)
                                    <span class="product-reviews-section__verified">
                                        <i class="bi bi-check"></i>
                                    </span>
                                @endif
                            </div>

                        </div>


                        <!-- Review -->
                        <h3 class="product-reviews-section__review-title">
                            {{ $review->title ?? 'Good product' }}
                        </h3>

                        <p class="product-reviews-section__review-text">
                            {{ $review->review }}
                        </p>


                        <!-- Media -->
                        @if($review->image)

                            <div class="product-reviews-section__media">

                                @if(
                                    $review->media_type === 'video' ||
                                    (
                                        !$review->media_type &&
                                        \Illuminate\Support\Str::endsWith(
                                            strtolower($review->image),
                                            ['.mp4', '.mov', '.webm', '.avi']
                                        )
                                    )
                                )

                                    <video
                                        controls
                                        playsinline
                                        preload="metadata">
                                        <source src="{{ asset('storage/' . $review->image) }}">
                                    </video>

                                @else

                                    <img
                                        src="{{ asset('storage/' . $review->image) }}"
                                        alt="Review by {{ $review->name }}"
                                        loading="lazy">

                                @endif

                            </div>

                        @endif

                    </article>

                @endforeach

            </div>


            <!-- ================= PAGINATION ================= -->
            @if($totalReviews > 8)

                <div
                    class="product-reviews-section__pagination"
                    id="productReviewsPagination">

                    <button
                        type="button"
                        class="product-reviews-section__page-btn product-reviews-section__page-prev"
                        disabled>
                        <i class="bi bi-chevron-left"></i>
                    </button>

                    <div
                        class="product-reviews-section__page-numbers"
                        id="productReviewPageNumbers">
                    </div>

                    <button
                        type="button"
                        class="product-reviews-section__page-btn product-reviews-section__page-next">
                        <i class="bi bi-chevron-right"></i>
                    </button>

                </div>

            @endif


        @else

            <div class="product-reviews-section__empty">
                <i class="bi bi-chat-square-text"></i>
                <h3>No reviews yet</h3>
                <p>Be the first to review this product.</p>
            </div>

        @endif


        <!-- ================= WRITE REVIEW FORM ================= -->
        @auth

            <div
                class="product-reviews-section__form-wrapper"
                id="productReviewForm">

                <h3 class="product-reviews-section__form-heading">
                    Write a Review
                </h3>

                <form id="reviewForm">

                    @csrf

                    <div class="product-reviews-section__form-group">

                        <label>Rating</label>

                        <select
                            name="rating"
                            class="product-reviews-section__form-control"
                            required>

                            <option value="">Select Rating</option>
                            <option value="5">★★★★★ — Excellent</option>
                            <option value="4">★★★★ — Very Good</option>
                            <option value="3">★★★ — Good</option>
                            <option value="2">★★ — Fair</option>
                            <option value="1">★ — Poor</option>

                        </select>

                    </div>


                    <div class="product-reviews-section__form-group">

                        <label>Your Review</label>

                        <textarea
                            name="review"
                            class="product-reviews-section__form-control"
                            rows="5"
                            required></textarea>

                    </div>


                    <div class="product-reviews-section__form-group">

                        <label>
                            Photo or Video
                            <span>(optional)</span>
                        </label>

                        <label
                            class="product-reviews-section__upload"
                            for="reviewMedia">

                            <i class="bi bi-cloud-arrow-up"></i>

                            <strong>
                                Add a photo or video
                            </strong>

                            <small>
                                JPG, PNG, WebP up to 1 MB or video up to 15 MB
                            </small>

                        </label>

                        <input
                            type="file"
                            name="media"
                            id="reviewMedia"
                            class="d-none"
                            accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm,video/x-msvideo">

                    </div>


                    <button
                        type="submit"
                        class="product-reviews-section__submit-btn">
                        Submit Review
                    </button>

                </form>

            </div>

        @else

            <div class="product-reviews-section__login">

                <p>Please login to write a review.</p>

                <a
                    href="{{ route('login') }}"
                    class="product-reviews-section__write-btn">
                    Login to Review
                </a>

            </div>

        @endauth

    </section>
    </section>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const grid = document.getElementById('productReviewsGrid');

    if (!grid) return;

    const cards = Array.from(
        grid.querySelectorAll('.product-reviews-section__review-card')
    );

    const perPage = 8;
    let currentPage = 1;
    let currentSort = 'recent';

    const pagination = document.getElementById('productReviewsPagination');
    const pageNumbers = document.getElementById('productReviewPageNumbers');
    const prevBtn = document.querySelector('.product-reviews-section__page-prev');
    const nextBtn = document.querySelector('.product-reviews-section__page-next');

    const sortBtn = document.getElementById('productReviewSortBtn');
    const sortMenu = document.getElementById('productReviewSortMenu');
    const sortText = document.getElementById('productReviewSortText');


    function getSortedCards() {

        let sorted = [...cards];

        if (currentSort === 'recent') {

            sorted.sort((a, b) => {
                return parseInt(b.dataset.date || 0)
                     - parseInt(a.dataset.date || 0);
            });

        }

        if (currentSort === 'highest') {

            sorted.sort((a, b) => {
                return parseInt(b.dataset.rating || 0)
                     - parseInt(a.dataset.rating || 0);
            });

        }

        if (currentSort === 'lowest') {

            sorted.sort((a, b) => {
                return parseInt(a.dataset.rating || 0)
                     - parseInt(b.dataset.rating || 0);
            });

        }

        return sorted;
    }


    function renderReviews() {

        const sortedCards = getSortedCards();

        const totalPages = Math.ceil(sortedCards.length / perPage);

        if (currentPage > totalPages) {
            currentPage = totalPages;
        }

        const start = (currentPage - 1) * perPage;
        const end = start + perPage;

        const visibleCards = sortedCards.slice(start, end);

        // Remove all cards from grid
        grid.innerHTML = '';

        // Add current page cards
        visibleCards.forEach(card => {
            grid.appendChild(card);
        });

        renderPagination(totalPages);
    }


    function renderPagination(totalPages) {

        if (!pagination) return;

        pageNumbers.innerHTML = '';

        if (totalPages <= 1) {

            pagination.style.display = 'none';
            return;

        }

        pagination.style.display = 'flex';

        prevBtn.disabled = currentPage === 1;
        nextBtn.disabled = currentPage === totalPages;


        for (let page = 1; page <= totalPages; page++) {

            const button = document.createElement('button');

            button.type = 'button';

            button.className =
                'product-reviews-section__page-number' +
                (page === currentPage ? ' active' : '');

            button.textContent = page;

            button.addEventListener('click', function () {

                currentPage = page;

                renderReviews();

                scrollToReviews();

            });

            pageNumbers.appendChild(button);
        }

    }


    function scrollToReviews() {

        const offset = 100;

        const position =
            grid.getBoundingClientRect().top +
            window.pageYOffset -
            offset;

        window.scrollTo({
            top: position,
            behavior: 'smooth'
        });

    }


    // Previous
    if (prevBtn) {

        prevBtn.addEventListener('click', function () {

            if (currentPage > 1) {

                currentPage--;

                renderReviews();

                scrollToReviews();
            }

        });

    }


    // Next
    if (nextBtn) {

        nextBtn.addEventListener('click', function () {

            const totalPages =
                Math.ceil(getSortedCards().length / perPage);

            if (currentPage < totalPages) {

                currentPage++;

                renderReviews();

                scrollToReviews();
            }

        });

    }


    // Sort dropdown
    if (sortBtn && sortMenu) {

        sortBtn.addEventListener('click', function (e) {

            e.stopPropagation();

            sortMenu.classList.toggle('show');

        });


        sortMenu.querySelectorAll('button').forEach(button => {

            button.addEventListener('click', function () {

                currentSort = this.dataset.sort;

                sortText.textContent = this.textContent.trim();

                currentPage = 1;

                sortMenu.classList.remove('show');

                renderReviews();

            });

        });


        document.addEventListener('click', function () {

            sortMenu.classList.remove('show');

        });

    }


    // Initial render
    renderReviews();

});


// Write a review expand
const openReviewFormBtn = document.getElementById('openReviewFormBtn');
const reviewForm = document.getElementById('productReviewForm');

if (openReviewFormBtn && reviewForm) {

    openReviewFormBtn.addEventListener('click', function () {

        reviewForm.classList.toggle('is-open');

        if (reviewForm.classList.contains('is-open')) {

            setTimeout(() => {
                reviewForm.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }, 100);

            openReviewFormBtn.textContent = 'Close review form';

        } else {

            openReviewFormBtn.textContent = 'Write a review';

        }

    });

}
</script>
@endpush
