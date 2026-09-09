<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Order confirmed - {{ $order->order_number }}</title>
</head>
<body style="margin:0;padding:0;background:#0d0d0d;color:#e9e3d5;font-family:Arial,Helvetica,sans-serif;line-height:1.6;">
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">Your Purusham Gold order {{ $order->order_number }} is confirmed.</div>
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background:#0d0d0d;">
        <tr>
            <td align="center" style="padding:36px 14px;">
                <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="max-width:680px;background:#171717;border:1px solid #3d321b;border-radius:12px;overflow:hidden;">
                    <tr>
                        <td style="padding:28px 34px;background:#111;border-bottom:1px solid #4a3b1b;">
                            <img src="https://purushamgold.com/assets/frontend/images/logo.png" width="170" alt="Purusham Gold" style="display:block;max-width:170px;height:auto;">
                            <div style="margin-top:18px;color:#d4af37;font-size:11px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;">Order confirmation</div>
                            <h1 style="margin:7px 0 0;color:#fff;font-size:27px;line-height:1.25;font-weight:700;">Thank you for your order</h1>
                            <div style="display:inline-block;margin-top:16px;padding:6px 11px;border:1px solid #8e7425;border-radius:20px;color:#e4c45c;font-size:11px;font-weight:bold;letter-spacing:1px;text-transform:uppercase;">Confirmed</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px 34px;">
                            <p style="margin:0;color:#f5f1e9;font-size:17px;">Hello {{ $order->customer_name }},</p>
                            <p style="margin:8px 0 24px;color:#b8b1a4;font-size:14px;">Your order has been confirmed successfully. We will share shipping and tracking updates as your order progresses.</p>

                            @if($accountPassword)
                                <div style="margin-bottom:24px;padding:18px 20px;background:#211d14;border:1px solid #51401f;border-radius:8px;">
                                    <div style="margin-bottom:8px;color:#d4af37;font-size:11px;font-weight:bold;letter-spacing:1.5px;text-transform:uppercase;">Your account is ready</div>
                                    <p style="margin:0;color:#cfc7b8;font-size:13px;">We created an account for you so you can track future orders.</p>
                                    <p style="margin:12px 0 0;color:#fff;font-size:13px;"><strong>Login email:</strong> {{ $order->customer_email }}<br><strong>Temporary password:</strong> {{ $accountPassword }}</p>
                                    <p style="margin:10px 0 0;color:#9b927f;font-size:12px;">Please change this password after your first login.</p>
                                </div>
                            @endif

                            <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="border-collapse:collapse;background:#211d14;border:1px solid #51401f;border-radius:8px;">
                                <tr>
                                    <td style="padding:16px;color:#9b927f;font-size:12px;letter-spacing:1px;text-transform:uppercase;">Order number</td>
                                    <td align="right" style="padding:16px;color:#d4af37;font-size:15px;font-weight:bold;">{{ $order->order_number }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:0 16px 16px;color:#9b927f;font-size:12px;letter-spacing:1px;text-transform:uppercase;">Payment</td>
                                    <td align="right" style="padding:0 16px 16px;color:#fff;font-size:14px;text-transform:capitalize;">{{ $order->payment_method ?: 'Online payment' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:0 16px 16px;color:#9b927f;font-size:12px;letter-spacing:1px;text-transform:uppercase;">Placed on</td>
                                    <td align="right" style="padding:0 16px 16px;color:#fff;font-size:14px;">{{ $order->created_at?->format('d M Y, h:i A') }}</td>
                                </tr>
                            </table>

                            <h2 style="margin:28px 0 12px;color:#fff;font-size:18px;">Order summary</h2>
                            <p style="margin:-4px 0 12px;color:#9b927f;font-size:13px;">{{ $order->items->sum('quantity') }} {{ $order->items->sum('quantity') === 1 ? 'item' : 'items' }} in this order</p>
                            <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="border-collapse:collapse;border:1px solid #352d20;">
                                @foreach($order->items as $item)
                                    <tr>
                                        <td style="padding:14px 12px;border-bottom:1px solid #2c271e;color:#f5f1e9;font-size:14px;">
                                            <strong>{{ $item->product_name }}</strong>
                                            @if($item->weight)<br><span style="color:#9b927f;font-size:12px;">{{ $item->weight }}</span>@endif
                                        </td>
                                        <td align="center" style="padding:14px 8px;border-bottom:1px solid #2c271e;color:#b8b1a4;font-size:13px;">x{{ $item->quantity }}</td>
                                        <td align="right" style="padding:14px 12px;border-bottom:1px solid #2c271e;color:#f5f1e9;font-size:14px;">Rs. {{ number_format((float) $item->total_price, 2) }}</td>
                                    </tr>
                                @endforeach
                            </table>

                            <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="margin-top:18px;border-collapse:collapse;">
                                <tr><td style="padding:5px 0;color:#9b927f;font-size:13px;">Subtotal</td><td align="right" style="padding:5px 0;color:#e9e3d5;font-size:13px;">Rs. {{ number_format((float) $order->subtotal, 2) }}</td></tr>
                                @if((float) $order->discount_amount > 0)
                                    <tr><td style="padding:5px 0;color:#9b927f;font-size:13px;">Discount{{ $order->coupon_code ? ' (' . $order->coupon_code . ')' : '' }}</td><td align="right" style="padding:5px 0;color:#9bcf83;font-size:13px;">- Rs. {{ number_format((float) $order->discount_amount, 2) }}</td></tr>
                                @endif
                                <tr><td style="padding:5px 0;color:#9b927f;font-size:13px;">Shipping</td><td align="right" style="padding:5px 0;color:#e9e3d5;font-size:13px;">Rs. {{ number_format((float) $order->shipping_amount, 2) }}</td></tr>
                                <tr><td style="padding:12px 0 0;color:#fff;font-size:16px;font-weight:bold;border-top:1px solid #4a3b1b;">Total</td><td align="right" style="padding:12px 0 0;color:#d4af37;font-size:18px;font-weight:bold;border-top:1px solid #4a3b1b;">Rs. {{ number_format((float) $order->total_amount, 2) }}</td></tr>
                            </table>

                            @if($order->payment_method === 'cod')
                                <div style="margin-top:24px;padding:20px;background:#211d14;border:1px solid #8e7425;border-radius:8px;">
                                    <div style="margin-bottom:12px;color:#d4af37;font-size:11px;font-weight:bold;letter-spacing:1.5px;text-transform:uppercase;">Cash on delivery payment</div>
                                    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="border-collapse:collapse;">
                                        <tr><td style="padding:5px 0;color:#b8b1a4;font-size:13px;">Paid today</td><td align="right" style="padding:5px 0;color:#9bcf83;font-size:14px;font-weight:bold;">Rs. {{ number_format((float) $order->advance_amount, 2) }}</td></tr>
                                        <tr><td style="padding:5px 0;color:#b8b1a4;font-size:13px;">Pay on delivery</td><td align="right" style="padding:5px 0;color:#f0cf70;font-size:14px;font-weight:bold;">Rs. {{ number_format((float) $order->cod_amount, 2) }}</td></tr>
                                        <tr><td style="padding:10px 0 0;border-top:1px solid #51401f;color:#fff;font-size:14px;font-weight:bold;">Total order value</td><td align="right" style="padding:10px 0 0;border-top:1px solid #51401f;color:#fff;font-size:15px;font-weight:bold;">Rs. {{ number_format((float) $order->total_amount, 2) }}</td></tr>
                                    </table>
                                    <p style="margin:12px 0 0;color:#b8b1a4;font-size:12px;">Please keep the remaining amount ready when your order is delivered.</p>
                                </div>
                            @else
                                <div style="margin-top:24px;padding:16px 20px;background:#172016;border:1px solid #385c39;border-radius:8px;color:#b9d8b8;font-size:13px;">
                                    <strong style="color:#d5efd0;">Paid in full:</strong> Rs. {{ number_format((float) $order->total_amount, 2) }}
                                </div>
                            @endif

                            <h2 style="margin:28px 0 12px;color:#fff;font-size:18px;">Delivery address</h2>
                            <div style="padding:16px 18px;background:#111;border-left:3px solid #d4af37;color:#cfc7b8;font-size:14px;">
                                <strong style="color:#fff;">{{ $order->customer_name }}</strong><br>
                                {{ $order->shipping_address }}@if($order->shipping_landmark), {{ $order->shipping_landmark }}@endif<br>
                                {{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_pincode }}<br>
                                {{ $order->shipping_country }}<br>
                                <span style="color:#d4af37;">{{ $order->customer_mobile }}</span>
                            </div>
                            <p style="margin:24px 0 0;color:#9b927f;font-size:13px;">Need help with your order? Reply to this email and our team will assist you.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 34px;background:#111;border-top:1px solid #30281b;color:#827a6c;font-size:12px;">
                            Thank you for choosing {{ config('app.name') }}.<br>
                            Premium herbal wellness for modern men.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
