@if ($admins->hasPages())
<nav aria-label="Admin pagination">
    <ul class="pagination justify-content-end flex-wrap mb-0">
        @if ($admins->onFirstPage())
            <li class="page-item disabled"><span class="page-link">Previous</span></li>
        @else
            <li class="page-item"><a class="page-link" href="{{ $admins->previousPageUrl() }}">Previous</a></li>
        @endif

        @foreach ($admins->getUrlRange(max(1, $admins->currentPage() - 2), min($admins->lastPage(), $admins->currentPage() + 2)) as $page => $url)
            <li class="page-item {{ $page == $admins->currentPage() ? 'active' : '' }}">
                @if ($page == $admins->currentPage())
                    <span class="page-link">{{ $page }}</span>
                @else
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                @endif
            </li>
        @endforeach

        @if ($admins->hasMorePages())
            <li class="page-item"><a class="page-link" href="{{ $admins->nextPageUrl() }}">Next</a></li>
        @else
            <li class="page-item disabled"><span class="page-link">Next</span></li>
        @endif
    </ul>
</nav>
@endif
