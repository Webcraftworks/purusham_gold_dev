@if ($products->hasPages())
    <nav class="pg-products-pagination" aria-label="Products pagination">
        <ul class="pagination justify-content-center mb-0">

            {{-- Previous --}}
            @if ($products->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="bi bi-chevron-left"></i>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a
                        class="page-link"
                        href="{{ $products->previousPageUrl() }}"
                    >
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>
            @endif

            {{-- Pages --}}
            @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                @if ($page == $products->currentPage())
                    <li class="page-item active">
                        <span class="page-link">
                            {{ $page }}
                        </span>
                    </li>
                @else
                    <li class="page-item">
                        <a
                            class="page-link"
                            href="{{ $url }}"
                        >
                            {{ $page }}
                        </a>
                    </li>
                @endif
            @endforeach

            {{-- Next --}}
            @if ($products->hasMorePages())
                <li class="page-item">
                    <a
                        class="page-link"
                        href="{{ $products->nextPageUrl() }}"
                    >
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </li>
            @endif

        </ul>
    </nav>
@endif
