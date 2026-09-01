@if($orders->hasPages())

<div class="d-flex justify-content-between align-items-center">

    <div class="text-muted small">

        Showing
        {{ $orders->firstItem() }}
        -
        {{ $orders->lastItem() }}

        of

        {{ $orders->total() }}

        orders

    </div>

    <div>

        {{ $orders->links() }}

    </div>

</div>

@endif