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
    <div>Order: <strong><?php echo e($order->order_number); ?></strong></div>
    <div>Date: <?php echo e(optional($order->created_at)->format('d M Y, h:i A')); ?></div>
    <div>Payment status: <strong><?php echo e($order->payment_status === 'paid' ? 'Paid in Full' : ucfirst($order->payment_status ?? 'Pending')); ?></strong></div>
    <div class="address">
        <strong>Ship to</strong><br>
        <?php echo e($order->customer_name); ?><br>
        <?php echo e($order->shipping_address); ?><br>
        <?php echo e($order->shipping_city); ?>, <?php echo e($order->shipping_state); ?> - <?php echo e($order->shipping_pincode); ?><br>
        <?php echo e($order->shipping_country); ?><br>
        <?php echo e($order->customer_mobile); ?>

    </div>
    <table>
        <thead><tr><th>Item</th><th>SKU</th><th>Qty</th><th class="right">Price</th><th class="right">Total</th></tr></thead>
        <tbody>
        <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($item->product_name); ?></td>
                <td><?php echo e($item->sku); ?></td>
                <td><?php echo e($item->quantity); ?></td>
                <td class="right">Rs. <?php echo e(number_format((float) $item->unit_price, 2)); ?></td>
                <td class="right">Rs. <?php echo e(number_format((float) $item->total_price, 2)); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
        <tfoot>
            <tr><td colspan="4" class="right">Subtotal</td><td class="right">Rs. <?php echo e(number_format((float) $order->subtotal, 2)); ?></td></tr>
            <tr><td colspan="4" class="right">Discount<?php echo e($order->coupon_code ? ' (' . $order->coupon_code . ')' : ''); ?></td><td class="right">- Rs. <?php echo e(number_format((float) $order->discount_amount, 2)); ?></td></tr>
            <tr><td colspan="4" class="right">Shipping</td><td class="right">Rs. <?php echo e(number_format((float) $order->shipping_amount, 2)); ?></td></tr>
            <tr><td colspan="4" class="right"><strong>Total</strong></td><td class="right"><strong>Rs. <?php echo e(number_format((float) $order->total_amount, 2)); ?></strong></td></tr>
            <?php if($order->payment_method === 'cod'): ?>
                <tr><td colspan="4" class="right">Advance Paid</td><td class="right">Rs. <?php echo e(number_format((float) $order->advance_amount, 2)); ?></td></tr>
                <tr><td colspan="4" class="right"><strong>Remaining COD</strong></td><td class="right"><strong>Rs. <?php echo e(number_format((float) $order->cod_amount, 2)); ?></strong></td></tr>
            <?php endif; ?>
        </tfoot>
    </table>
</body>
</html>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\emails\orders\invoice.blade.php ENDPATH**/ ?>