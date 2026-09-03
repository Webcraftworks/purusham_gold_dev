@if($enquiries->count())
<table class="table admin-table align-middle mb-0">
    <thead>
        <tr>
            <th>Customer</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Status</th>
            <th>Received</th>
            <th class="text-end">Action</th>
        </tr>
    </thead>
    <tbody>
    @foreach($enquiries as $enquiry)
        <tr class="{{ $enquiry->status === 'new' ? 'enquiry-unread' : '' }}">
            <td>
                <strong>{{ $enquiry->name }}</strong>
                <small class="d-block text-muted">{{ $enquiry->email }}</small>
                <small class="d-block text-muted">{{ $enquiry->mobile }}</small>
            </td>
            <td>{{ $enquiry->subject ?: 'General enquiry' }}</td>
            <td class="enquiry-message">{{ \Illuminate\Support\Str::limit($enquiry->message, 120) }}</td>
            <td>
                <span class="badge {{ $enquiry->status === 'new' ? 'bg-warning' : 'bg-success' }}">
                    {{ ucfirst($enquiry->status) }}
                </span>
            </td>
            <td>{{ $enquiry->created_at?->format('d M Y, h:i A') }}</td>
            <td class="text-end">
                @if($enquiry->status === 'new')
                    <button
                        type="button"
                        class="btn btn-sm btn-gold mark-enquiry-read"
                        data-url="{{ route('admin.enquiries.read', $enquiry) }}"
                    >
                        Mark Read
                    </button>
                @else
                    <span class="text-muted small">Read</span>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@else
<div class="text-center py-5">
    <h5>No enquiries found</h5>
    <p class="text-muted mb-0">Customer messages will appear here.</p>
</div>
@endif
