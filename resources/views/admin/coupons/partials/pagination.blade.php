@if ($coupons->hasPages())
    <nav aria-label="Coupon pagination">
        <ul class="pagination pagination-sm justify-content-end mb-0">

            {{-- Previous --}}
            @if ($coupons->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">Previous</span>
                </li>
            @else
                <li class="page-item">
                    <a href="{{ $coupons->previousPageUrl() }}"
                       class="page-link ajax-pagination">
                        Previous
                    </a>
                </li>
            @endif

            {{-- Pages --}}
            @foreach ($coupons->getUrlRange(1, $coupons->lastPage()) as $page => $url)
                @if ($page == $coupons->currentPage())
                    <li class="page-item active">
                        <span class="page-link">{{ $page }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a href="{{ $url }}"
                           class="page-link ajax-pagination">
                            {{ $page }}
                        </a>
                    </li>
                @endif
            @endforeach

            {{-- Next --}}
            @if ($coupons->hasMorePages())
                <li class="page-item">
                    <a href="{{ $coupons->nextPageUrl() }}"
                       class="page-link ajax-pagination">
                        Next
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">Next</span>
                </li>
            @endif

        </ul>
    </nav>
@endif
