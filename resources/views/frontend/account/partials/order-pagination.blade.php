@if($orders->hasPages())

    <div class="frontend-pagination d-flex justify-content-center mt-4">

        {{ $orders->links() }}

    </div>

@endif
