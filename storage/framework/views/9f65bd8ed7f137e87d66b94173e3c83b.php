<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>
        Shipping Label - <?php echo e($order->order_number); ?>

    </title>

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            background: #fff;
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
        }

        .label {
            width: 100mm;
            min-height: 150mm;
            padding: 5mm;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #d4a43c;
            box-shadow: 0 10px 30px rgba(0,0,0,.12);
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 4mm;
            padding: 3mm;
            margin: -5mm -5mm 4mm;
            color: #f0cf70;
            background: #080808;
            border-bottom: 2px solid #d4a43c;
        }

        .brand-logo {
            display: block;
            width: 42mm;
            height: 18mm;
            object-fit: contain;
        }

        .header-meta {
            text-align: right;
            font-size: 8px;
            line-height: 1.5;
            letter-spacing: .6px;
        }

        .header-meta strong {
            display: block;
            color: #fff;
            font-size: 10px;
        }

        .section {
            border-bottom: 1px solid #000;
            padding: 3mm 0;
        }

        .section:last-child {
            border-bottom: 0;
        }

        .section-title {
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 2mm;
        }

        .customer-name {
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 1.5mm;
        }

        .address {
            font-size: 11px;
            line-height: 1.45;
        }

        .contact {
            font-size: 10px;
            margin-top: 2mm;
            line-height: 1.5;
        }

        .order-row {
            display: flex;
            justify-content: space-between;
            gap: 5mm;
            font-size: 10px;
            margin-bottom: 1.5mm;
        }

        .order-row:last-child {
            margin-bottom: 0;
        }

        .order-label {
            font-weight: 600;
        }

        .order-value {
            font-weight: 800;
            text-align: right;
        }

        .payment-box {
            border: 2px solid #d4a43c;
            background: #fffaf0;
            padding: 2.5mm;
            text-align: center;
            margin-top: 2mm;
        }

        .payment-type {
            font-size: 16px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .payment-amount {
            font-size: 13px;
            font-weight: 800;
            margin-top: 1mm;
        }

        .cod-details {
            display: flex;
            justify-content: space-between;
            gap: 3mm;
            margin-top: 2mm;
            font-size: 9px;
        }

        .cod-detail {
            flex: 1;
            border-top: 1px solid #000;
            padding-top: 1.5mm;
        }

        .cod-detail strong {
            display: block;
            font-size: 11px;
            margin-top: 1mm;
        }

        .tracking-box {
            text-align: center;
            border: 2px solid #d4a43c;
            background: #fffaf0;
            padding: 3mm 2mm;
        }

        .courier {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 2mm;
        }

        .tracking-label {
            font-size: 8px;
            text-transform: uppercase;
            margin-bottom: 1mm;
        }

        .tracking-number {
            font-size: 18px;
            font-weight: 900;
            letter-spacing: 2px;
            word-break: break-all;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }

        .items th,
        .items td {
            border: 1px solid #000;
            padding: 1.5mm;
            text-align: left;
        }

        .items th {
            font-weight: 800;
        }

        .items .qty {
            width: 12mm;
            text-align: center;
        }

        .items .amount {
            width: 22mm;
            text-align: right;
        }

        .footer {
            text-align: center;
            font-size: 8px;
            line-height: 1.4;
            padding-top: 3mm;
        }

        .print-actions {
            width: 100%;
            text-align: center;
            padding: 15px 0;
        }

        .print-btn {
            display: inline-block;
            padding: 10px 20px;
            border: 0;
            background: #111;
            color: #fff;
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
            border-radius: 4px;
        }

        @media print {

            @page {
                size: A4 portrait;
                margin: 0;
            }

            html,
            body {
                width: 100%;
                min-width: 100mm;
                height: auto;
                margin: 0;
                padding: 0;
                overflow: visible;
            }

            .label {
                width: 100mm;
                min-height: 150mm;
                height: auto;
                margin: 0;
                border: 1px solid #d4a43c;
                padding: 4mm;
                overflow: visible;
                page-break-inside: avoid;
                page-break-after: auto;
                break-after: avoid-page;
            }

            .header {
                margin: -4mm -4mm 2mm;
                padding: 2mm;
            }

            .brand-logo {
                width: 38mm;
                height: 14mm;
            }

            .section {
                padding: 1.8mm 0;
            }

            .customer-name {
                font-size: 13px;
            }

            .address {
                font-size: 10px;
                line-height: 1.3;
            }

            .contact {
                margin-top: 1mm;
            }

            .payment-box,
            .tracking-box {
                padding: 1.8mm;
                margin-top: 1mm;
            }

            .payment-type {
                font-size: 13px;
            }

            .tracking-number {
                font-size: 15px;
            }

            .items th,
            .items td {
                padding: 1mm;
            }

            .footer {
                padding-top: 1.5mm;
            }

            .print-actions {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="print-actions">
        <button
            type="button"
            class="print-btn"
            onclick="window.print()"
        >
            🖨 Print / Save PDF
        </button>
    </div>

    <div class="label">

        
        <div class="header">

            <img
                src="<?php echo e(asset('assets/frontend/images/horizontel.png')); ?>"
                alt="Purusham Gold"
                class="brand-logo"
            >

            <div class="header-meta">
                <strong>SHIPPING LABEL</strong>
                <?php echo e($order->order_number); ?>

            </div>

        </div>


        
        <div class="section">

            <div class="section-title">
                Ship To
            </div>

            <div class="customer-name">
                <?php echo e($order->customer_name); ?>

            </div>

            <div class="address">

                <?php echo e($order->shipping_address); ?>


                <?php if($order->shipping_landmark): ?>
                    <br>
                    <?php echo e($order->shipping_landmark); ?>

                <?php endif; ?>

                <br>

                <?php echo e($order->shipping_city); ?>,
                <?php echo e($order->shipping_state); ?>


                -
                <?php echo e($order->shipping_pincode); ?>


                <?php if($order->shipping_country): ?>
                    <br>
                    <?php echo e($order->shipping_country); ?>

                <?php endif; ?>

            </div>

            <div class="contact">

                <strong>Mobile:</strong>
                <?php echo e($order->customer_mobile); ?>


                <?php if($order->customer_email): ?>
                    <br>
                    <strong>Email:</strong>
                    <?php echo e($order->customer_email); ?>

                <?php endif; ?>

            </div>

        </div>


        
        <div class="section">

            <div class="section-title">
                Order Details
            </div>

            <div class="order-row">

                <span class="order-label">
                    Order No.
                </span>

                <span class="order-value">
                    <?php echo e($order->order_number); ?>

                </span>

            </div>

            <div class="order-row">

                <span class="order-label">
                    Label No.
                </span>

                <span class="order-value">
                    <?php echo e($order->shippingLabel->label_number); ?>

                </span>

            </div>

            <div class="order-row">

                <span class="order-label">
                    Generated
                </span>

                <span class="order-value">
                    <?php echo e(optional($order->shippingLabel->generated_at)->format('d M Y')); ?>

                </span>

            </div>

        </div>


        
        <div class="section">

            <div class="tracking-box">

                <div class="courier">
                    Courier:
                    <?php echo e($order->shippingLabel->courier_name ?: 'N/A'); ?>

                </div>

                <div class="tracking-label">
                    Tracking / AWB
                </div>

                <div class="tracking-number">
                    <?php echo e($order->shippingLabel->tracking_number ?: 'N/A'); ?>

                </div>

            </div>

        </div>


        
        <div class="section">

            <?php if($order->payment_method === 'cod'): ?>

                <div class="payment-box">

                    <div class="payment-type">
                        CASH ON DELIVERY
                    </div>

                    <div class="payment-amount">
                        Collect:
                        ₹<?php echo e(number_format((float) ($order->cod_amount ?? 0), 2)); ?>

                    </div>

                    <div class="cod-details">

                        <div class="cod-detail">

                            Advance Paid

                            <strong>
                                ₹<?php echo e(number_format((float) ($order->advance_amount ?? 0), 2)); ?>

                            </strong>

                        </div>

                        <div class="cod-detail">

                            Pay on Delivery

                            <strong>
                                ₹<?php echo e(number_format((float) ($order->cod_amount ?? 0), 2)); ?>

                            </strong>

                        </div>

                    </div>

                </div>

            <?php else: ?>

                <div class="payment-box">

                    <div class="payment-type">
                        PREPAID
                    </div>

                    <div class="payment-amount">
                        Paid:
                        ₹<?php echo e(number_format((float) $order->total_amount, 2)); ?>

                    </div>

                </div>

            <?php endif; ?>

        </div>


        
        <?php if($order->items->count()): ?>

            <div class="section">

                <div class="section-title">
                    Items
                </div>

                <table class="items">

                    <thead>
                        <tr>
                            <th>
                                Product
                            </th>

                            <th class="qty">
                                Qty
                            </th>

                            <th class="amount">
                                Amount
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <tr>

                                <td>

                                    <?php echo e($item->product_name); ?>


                                    <?php if($item->weight): ?>
                                        <br>
                                        <?php echo e($item->weight); ?>

                                    <?php endif; ?>

                                    <?php if($item->sku): ?>
                                        <br>
                                        SKU: <?php echo e($item->sku); ?>

                                    <?php endif; ?>

                                </td>

                                <td class="qty">
                                    <?php echo e($item->quantity); ?>

                                </td>

                                <td class="amount">
                                    ₹<?php echo e(number_format((float) $item->total_price, 2)); ?>

                                </td>

                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>


        
        <div class="footer">

            <strong>PURUSHAM GOLD</strong>

            <br>

            Thank you for shopping with us.

            <br>

            Handle with care.

        </div>

    </div>

</body>
</html>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\orders\shipping-label\print.blade.php ENDPATH**/ ?>