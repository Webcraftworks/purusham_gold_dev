@if($subscribers->count())
<div class="table-responsive">
<table class="table admin-table align-middle mb-0">
    <thead>
        <tr>
            <th>#</th>
            <th>Email</th>
            <th>Status</th>
            <th>Subscribed</th>
        </tr>
    </thead>
    <tbody>
    @foreach($subscribers as $subscriber)
        <tr>
            <td>{{ $subscribers->firstItem() + $loop->index }}</td>
            <td><strong>{{ $subscriber->email }}</strong></td>
            <td>
                <span class="badge {{ $subscriber->is_active ? 'bg-success' : 'bg-secondary' }}">
                    {{ $subscriber->is_active ? 'Active' : 'Inactive' }}
                </span>
            </td>
            <td>{{ $subscriber->created_at?->format('d M Y, h:i A') }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@else
<div class="text-center py-5">
    <h5>No subscribers found</h5>
    <p class="text-muted mb-0">New newsletter subscribers will appear here.</p>
</div>
@endif
