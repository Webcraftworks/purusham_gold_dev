<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h1 { margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f5f1e7; }
        .right { text-align: right; }
        .address { margin-top: 18px; }
    </style>
</head>
<body>
    <h1>Purusham Gold - Invoice</h1>
    <div>Order: <strong>{{ $order->order_number }}</strong></div>
    <div>Date: {{ optional($order->created_at)->format('d M Y, h:i A') }}</div>
    <div>Payment status: <strong>{{ $order->payment_status === 'paid' ? 'Paid in Full' : ucfirst($order->payment_status ?? 'Pending') }}</strong></div>
    <div class="address">
        <strong>Ship to</strong><br>
        {{ $order->customer_name }}<br>
        {{ $order->shipping_address }}<br>
        {{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_pincode }}<br>
        {{ $order->shipping_country }}<br>
        {{ $order->customer_mobile }}
    </div>
    <table>
        <thead><tr><th>Item</th><th>SKU</th><th>Qty</th><th class="right">Price</th><th class="right">Total</th></tr></thead>
        <tbody>
        @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product_name }}</td>
                <td>{{ $item->sku }}</td>
                <td>{{ $item->quantity }}</td>
                <td class="right">Rs. {{ number_format((float) $item->unit_price, 2) }}</td>
                <td class="right">Rs. {{ number_format((float) $item->total_price, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr><td colspan="4" class="right">Subtotal</td><td class="right">Rs. {{ number_format((float) $order->subtotal, 2) }}</td></tr>
            <tr><td colspan="4" class="right">Discount{{ $order->coupon_code ? ' (' . $order->coupon_code . ')' : '' }}</td><td class="right">- Rs. {{ number_format((float) $order->discount_amount, 2) }}</td></tr>
            <tr><td colspan="4" class="right">Shipping</td><td class="right">Rs. {{ number_format((float) $order->shipping_amount, 2) }}</td></tr>
            <tr><td colspan="4" class="right"><strong>Total</strong></td><td class="right"><strong>Rs. {{ number_format((float) $order->total_amount, 2) }}</strong></td></tr>
            @if($order->payment_method === 'cod')
                <tr><td colspan="4" class="right">Advance Paid</td><td class="right">Rs. {{ number_format((float) $order->advance_amount, 2) }}</td></tr>
                <tr><td colspan="4" class="right"><strong>Remaining COD</strong></td><td class="right"><strong>Rs. {{ number_format((float) $order->cod_amount, 2) }}</strong></td></tr>
            @endif
        </tfoot>
    </table>
</body>
</html>
