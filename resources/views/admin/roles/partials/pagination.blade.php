@if ($roles->hasPages())
<nav aria-label="Role pagination">
    <ul class="pagination justify-content-end flex-wrap mb-0">
        @if ($roles->onFirstPage())
            <li class="page-item disabled"><span class="page-link">Previous</span></li>
        @else
            <li class="page-item"><a class="page-link" href="{{ $roles->previousPageUrl() }}">Previous</a></li>
        @endif

        @foreach ($roles->getUrlRange(max(1, $roles->currentPage() - 2), min($roles->lastPage(), $roles->currentPage() + 2)) as $page => $url)
            <li class="page-item {{ $page == $roles->currentPage() ? 'active' : '' }}">
                @if ($page == $roles->currentPage())
                    <span class="page-link">{{ $page }}</span>
                @else
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                @endif
            </li>
        @endforeach

        @if ($roles->hasMorePages())
            <li class="page-item"><a class="page-link" href="{{ $roles->nextPageUrl() }}">Next</a></li>
        @else
            <li class="page-item disabled"><span class="page-link">Next</span></li>
        @endif
    </ul>
</nav>
@endif
