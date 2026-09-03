@if($orders->hasPages())

<div class="admin-pagination d-flex justify-content-between align-items-center">

    <div class="text-muted small">

        Showing
        {{ $orders->firstItem() }}
        -
        {{ $orders->lastItem() }}

        of

        {{ $orders->total() }}

        orders

    </div>

    <nav aria-label="Order pagination">
        <ul class="pagination justify-content-end mb-0">
            @php
                $pageLinks = $orders->getUrlRange(1, $orders->lastPage());
            @endphp

            @if ($orders->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">Previous</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $orders->previousPageUrl() }}">Previous</a>
                </li>
            @endif

            @foreach ($pageLinks as $page => $url)
                @if ($page == $orders->currentPage())
                    <li class="page-item active">
                        <span class="page-link">{{ $page }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endif
            @endforeach

            @if ($orders->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $orders->nextPageUrl() }}">Next</a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">Next</span>
                </li>
            @endif
        </ul>
    </nav>

</div>

@endif
