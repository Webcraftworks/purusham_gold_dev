@if($customers->count())

<div class="table-responsive">
<table class="table admin-table align-middle mb-0">

    <thead>
        <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Mobile</th>
            <th>Orders</th>
            <th>Status</th>
            <th>Joined</th>
        </tr>
    </thead>

    <tbody>

    @foreach($customers as $customer)

        <tr>
            <td>
                {{ $customers->firstItem() + $loop->index }}
            </td>

            <td>
                <strong>{{ $customer->name }}</strong>
                <small class="d-block text-muted">
                    {{ $customer->email }}
                </small>
            </td>

            <td>
                {{ $customer->mobile ?: 'Not provided' }}
            </td>

            <td>
                {{ $customer->orders_count }}
            </td>

            <td>
                <span class="badge {{ $customer->status ? 'bg-success' : 'bg-secondary' }}">
                    {{ $customer->status ? 'Active' : 'Inactive' }}
                </span>
            </td>

            <td>
                {{ $customer->created_at?->format('d M Y') }}
            </td>
        </tr>

    @endforeach

    </tbody>

</table>
</div>

@else

<div class="text-center py-5">
    <h5>No customers found</h5>
    <p class="text-muted mb-0">
        Registered customers will appear here.
    </p>
</div>

@endif
