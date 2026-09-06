<div class="pg-review-marquee-item">
    <div class="pg-review-card">
        <div class="pg-review-top">
            <div class="pg-review-avatar">
                @if($review->image)
                    @if($review->media_type === 'video' || (!$review->media_type && \Illuminate\Support\Str::endsWith(strtolower($review->image), ['.mp4', '.mov', '.webm', '.avi'])))
                        <video src="{{ asset('storage/' . $review->image) }}" muted playsinline preload="metadata" aria-label="Review video by {{ $review->name }}"></video>
                    @else
                        <img src="{{ asset('storage/' . $review->image) }}" alt="{{ $review->name }}">
                    @endif
                @else
                    {{ strtoupper(substr($review->name, 0, 1)) }}
                @endif
            </div>

            <div>
                <h3>{{ $review->name }}</h3>
                <span class="pg-review-product">
                    {{ $review->product->name ?? 'Purusham Gold' }}
                </span>
            </div>
        </div>

        <div class="pg-review-stars">
            @for($i = 1; $i <= 5; $i++)
                <i class="bi bi-star-fill" style="{{ $i <= $review->rating ? '' : 'opacity:.25;' }}"></i>
            @endfor
        </div>

        <p class="pg-review-text">“{{ \Illuminate\Support\Str::limit($review->review, 100) }}”</p>

        <div class="pg-review-footer">
            <span><i class="bi bi-patch-check-fill"></i> Verified Review</span>
            <span>{{ $review->created_at->format('d M Y') }}</span>
        </div>
    </div>
</div>
