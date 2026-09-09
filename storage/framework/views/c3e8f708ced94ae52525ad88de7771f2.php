<!doctype html>
<html>
<head><meta charset="utf-8"><title>Order confirmed</title></head>
<body style="font-family:Arial,sans-serif;color:#222;line-height:1.5">
    <h2>Thank you for your order, <?php echo e($order->customer_name); ?>.</h2>
    <p>Your order <strong><?php echo e($order->order_number); ?></strong> has been confirmed.</p>
    <p>Total: <strong>Rs. <?php echo e(number_format((float) $order->total_amount, 2)); ?></strong></p>
    <p>Your invoice is attached to this email.</p>
    <p>We will share shipping and tracking updates as your order progresses.</p>
</body>
</html>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\emails\orders\confirmation.blade.php ENDPATH**/ ?>