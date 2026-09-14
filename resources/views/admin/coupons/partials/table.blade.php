<div class="table-responsive">
<table class="table table-dark table-hover align-middle mb-0">

    <thead>
        <tr>

            <th>
                #
            </th>

            <th>
                Coupon Code
            </th>

            <th>
                Discount
            </th>

            <th>
                Minimum Order
            </th>

            <th>
                Usage
            </th>

            <th>
                Validity
            </th>

            <th>
                Status
            </th>

            <th class="text-end">
                Action
            </th>

        </tr>
    </thead>


    <tbody>

        @forelse($coupons as $coupon)

            @php

                $isExpired =
                    $coupon->expiry_date &&
                    $coupon->expiry_date->isPast();

            @endphp

            <tr>

                <td>
                    {{ $coupons->firstItem() + $loop->index }}
                </td>


                <td>

                    <div class="fw-semibold text-gold">
                        {{ $coupon->code }}
                    </div>

                    @if($coupon->first_order_only)

                        <small class="text-muted">
                            First order only
                        </small>

                    @endif

                </td>


                <td>

                    @if($coupon->discount_type === 'percentage')

                        <span class="fw-semibold">
                            {{ number_format($coupon->discount_value, 2) }}%
                        </span>

                        @if($coupon->maximum_discount)

                            <small class="d-block text-muted">
                                Max ₹{{ number_format($coupon->maximum_discount, 2) }}
                            </small>

                        @endif

                    @else

                        <span class="fw-semibold">
                            ₹{{ number_format($coupon->discount_value, 2) }}
                        </span>

                    @endif

                </td>


                <td>
                    ₹{{ number_format($coupon->minimum_order_amount ?? 0, 2) }}
                </td>


                <td>

                    {{ $coupon->used_count }}

                    @if($coupon->usage_limit)

                        / {{ $coupon->usage_limit }}

                    @else

                        / Unlimited

                    @endif

                </td>


                <td>

                    @if($coupon->start_date)

                        <small class="d-block">
                            From:
                            {{ $coupon->start_date->format('d M Y H:i') }}
                        </small>

                    @endif


                    @if($coupon->expiry_date)

                        <small
                            class="
                                d-block
                                {{ $isExpired ? 'text-danger' : 'text-muted' }}
                            "
                        >
                            Until:
                            {{ $coupon->expiry_date->format('d M Y H:i') }}
                        </small>

                    @else

                        <small class="text-muted">
                            No expiry
                        </small>

                    @endif

                </td>


                <td>

                    @php
                        $now = now();

                        if (! $coupon->is_active) {
                            $status = 'Inactive';
                            $statusClass = 'bg-secondary';
                        } elseif ($coupon->start_date && $now->lt($coupon->start_date)) {
                            $status = 'Scheduled';
                            $statusClass = 'bg-warning text-dark';
                        } elseif ($coupon->expiry_date && $now->gt($coupon->expiry_date)) {
                            $status = 'Expired';
                            $statusClass = 'bg-danger';
                        } else {
                            $status = 'Active';
                            $statusClass = 'bg-success';
                        }
                    @endphp

                    <span class="badge {{ $statusClass }}">
                        {{ $status }}
                    </span>

                </td>


                <td class="text-end">

                    <div class="d-flex justify-content-end gap-2">

                        @if(auth('admin')->user()?->hasPermission('coupons.edit'))
                        <a
                            href="{{ route('admin.coupons.edit', $coupon) }}"
                            class="btn btn-sm btn-outline-light"
                            title="Edit coupon"
                            aria-label="Edit coupon"
                        >
                            <i class="bi bi-pencil" aria-hidden="true"></i>
                        </a>
                        @endif


                        @if(!$isExpired && auth('admin')->user()?->hasPermission('coupons.toggle_status'))

                            <button
                                type="button"
                                class="btn btn-sm toggle-coupon-status
                                    {{ $coupon->is_active
                                        ? 'btn-outline-danger'
                                        : 'btn-outline-success'
                                    }}"
                                data-url="{{ route('admin.coupons.toggle-status', $coupon) }}"
                                title="{{ $coupon->is_active ? 'Disable coupon' : 'Enable coupon' }}"
                                aria-label="{{ $coupon->is_active ? 'Disable coupon' : 'Enable coupon' }}"
                            >
                                <i class="bi {{ $coupon->is_active ? 'bi-toggle-off' : 'bi-toggle-on' }}" aria-hidden="true"></i>

                            </button>

                        @endif

                    </div>

                </td>

            </tr>

        @empty

            <tr>

                <td
                    colspan="8"
                    class="text-center py-5 text-muted"
                >
                    No coupons found.
                </td>

            </tr>

        @endforelse

    </tbody>

</table>
</div>
