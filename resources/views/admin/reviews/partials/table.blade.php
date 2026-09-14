@if($reviews->count())

<div class="table-responsive">
<table class="table admin-table align-middle mb-0">

    <thead>
        <tr>
            <th>Customer</th>
            <th>Product</th>
            <th>Rating</th>
            <th>Review</th>
            <th>Status</th>
            <th>Date</th>
            <th class="text-end">Action</th>
        </tr>
    </thead>

    <tbody>

    @foreach($reviews as $review)

        <tr>
            <td>
                <strong>{{ $review->name }}</strong>
                @if($review->email)
                    <small class="d-block text-muted">{{ $review->email }}</small>
                @endif
            </td>

            <td>{{ $review->product?->name ?? 'Deleted product' }}</td>

            <td>
                <span class="review-rating">
                    {{ str_repeat('*', $review->rating) }}
                </span>
                <small class="d-block text-muted">{{ $review->rating }}/5</small>
            </td>

            <td class="review-content">
                {{ \Illuminate\Support\Str::limit($review->review, 100) }}
            </td>

            <td>
                <span class="badge {{ $review->is_approved ? 'bg-success' : 'bg-warning' }}">
                    {{ $review->is_approved ? 'Approved' : 'Pending' }}
                </span>
            </td>

            <td>{{ $review->created_at?->format('d M Y') }}</td>

            <td class="text-end">
                @if(auth('admin')->user()?->hasPermission('reviews.edit'))
                <button
                    type="button"
                    class="btn btn-sm {{ $review->is_approved ? 'btn-outline-danger' : 'btn-gold' }} toggle-review-approval"
                    data-url="{{ route('admin.reviews.toggle-approval', $review) }}"
                >
                    <i class="bi {{ $review->is_approved ? 'bi-x-circle' : 'bi-check-circle' }}" aria-hidden="true"></i>
                    <span class="visually-hidden">{{ $review->is_approved ? 'Unapprove' : 'Approve' }}</span>
                </button>
                @endif
            </td>
        </tr>

    @endforeach

    </tbody>

</table>
</div>

@else

<div class="text-center py-5">
    <h5>No reviews found</h5>
    <p class="text-muted mb-0">Customer reviews will appear here.</p>
</div>

@endif
