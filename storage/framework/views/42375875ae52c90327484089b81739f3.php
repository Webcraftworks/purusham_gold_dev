<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Shipping Label - <?php echo e($order->order_number); ?>

    </title>

    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/frontend/images/favicon.png')); ?>">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #fff;
            color: #000;
            font-family: Arial, sans-serif;
        }

        .label {
            width: 100mm;
            max-width: 100mm;
            min-height: 150mm;
            margin: 0 auto;
            border: 2px solid #000;
            padding: 5mm;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 18px;
            margin-bottom: 20px;
            padding: 10px;
            background: #080808;
            border-bottom-color: #d4a43c;
        }

        .brand-logo {
            display: block;
            width: 190px;
            height: 68px;
            object-fit: contain;
        }

        .label-number {
            width: 125px;
            text-align: right;
            color: #f0cf70;
            overflow-wrap: anywhere;
        }

        .label-number small {
            display: block;
            font-size: 11px;
        }

        .label-number strong {
            display: block;
            color: #fff;
            font-size: 14px;
            line-height: 1.25;
        }

        .section {
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            border-bottom: 1px solid #999;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }

        .address {
            font-size: 18px;
            line-height: 1.7;
        }

        .meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .meta-box {
            border: 1px solid #bbb;
            padding: 12px;
        }

        .meta-box small {
            display: block;
            color: #555;
            margin-bottom: 4px;
        }

        .meta-box strong {
            font-size: 15px;
        }

        .amount-box {
            border: 2px solid #d4a43c;
            background: #fffaf0;
            padding: 18px;
            margin-top: 20px;
        }

        .amount-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
        }

        .amount-row.total {
            border-top: 1px solid #000;
            margin-top: 8px;
            padding-top: 12px;
            font-size: 20px;
            font-weight: 800;
        }

        .footer {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #999;
            font-size: 12px;
            color: #444;
        }

        .print-btn {
            display: block;
            margin: 0 auto 20px;
            padding: 10px 20px;
            border: 0;
            background: #000;
            color: #fff;
            cursor: pointer;
        }

        @media print {

            @page {
                size: A4 portrait;
                margin: 0;
            }

            html,
            body {
                width: 100%;
                height: auto;
                margin: 0;
                padding: 0;
                overflow: visible;
            }

            .label {
                width: 100mm;
                height: auto;
                min-height: 150mm;
                max-width: 100mm;
                margin: 0;
                padding: 4mm;
                border: 2px solid #d4a43c;
                background: #fffaf0;
                overflow: visible;
                page-break-inside: avoid;
                page-break-after: avoid;
                break-after: avoid-page;
            }
        }

        @media (max-width: 600px) {

            body {
                padding: 10px;
            }

            .header {
                flex-direction: column;
            }

            .label-number {
                text-align: left;
            }

            .meta {
                grid-template-columns: 1fr;
            }

            .address {
                font-size: 16px;
            }
        }

    </style>

</head>

<body>

<button
    type="button"
    class="print-btn"
    onclick="window.print()"
>
    Print Shipping Label
</button>

<div class="label">

    <div class="header">

        <img
            src="<?php echo e(asset('assets/frontend/images/horizontel.png')); ?>"
            alt="Purusham Gold"
            class="brand-logo"
        >

        <div class="label-number">

            <small>LABEL NUMBER</small>

            <strong>
                <?php echo e($order->shippingLabel->label_number); ?>

            </strong>

        </div>

    </div>

    <div class="section">

        <div class="section-title">
            Ship To
        </div>

        <div class="address">

            <strong>
                <?php echo e($order->customer_name); ?>

            </strong>

            <br>

            <?php echo e($order->shipping_address); ?>


            <?php if($order->shipping_landmark): ?>
                <br>
                Landmark:
                <?php echo e($order->shipping_landmark); ?>

            <?php endif; ?>

            <br>

            <?php echo e($order->shipping_city); ?>,
            <?php echo e($order->shipping_state); ?>

            -
            <?php echo e($order->shipping_pincode); ?>


            <br>

            <?php echo e($order->shipping_country); ?>


            <br>

            Mobile:
            <?php echo e($order->customer_mobile); ?>


        </div>

    </div>

    <div class="meta">

        <div class="meta-box">

            <small>ORDER NUMBER</small>

            <strong>
                <?php echo e($order->order_number); ?>

            </strong>

        </div>

        <div class="meta-box">

            <small>COURIER</small>

            <strong>
                <?php echo e($order->shippingLabel->courier_name ?? '-'); ?>

            </strong>

        </div>

        <div class="meta-box">

            <small>TRACKING NUMBER</small>

            <strong>
                <?php echo e($order->shippingLabel->tracking_number ?? '-'); ?>

            </strong>

        </div>

        <div class="meta-box">

            <small>GENERATED DATE</small>

            <strong>
                <?php echo e(optional($order->shippingLabel->generated_at)->format('d M Y') ?? '-'); ?>

            </strong>

        </div>

    </div>

   <div class="amount-box">

    <div class="amount-row">

        <span>
            Payment Method
        </span>

        <strong>
            <?php echo e(strtoupper($order->payment_method ?? '-')); ?>

        </strong>

    </div>

    <div class="amount-row">

        <span>
            Order Total
        </span>

        <strong>
            ₹<?php echo e(number_format($order->total_amount ?? 0, 2)); ?>

        </strong>

    </div>

    <?php if($order->payment_method === 'cod'): ?>

        <div class="amount-row">

            <span>
                Advance Paid
            </span>

            <strong>
                ₹<?php echo e(number_format($order->advance_amount ?? 0, 2)); ?>

            </strong>

        </div>

        <div class="amount-row">

            <span>
                Remaining COD
            </span>

            <strong>
                ₹<?php echo e(number_format($order->cod_amount ?? 0, 2)); ?>

            </strong>

        </div>

        <div class="cod-note">
            ADVANCE PAID — COLLECT
            ₹<?php echo e(number_format($order->cod_amount ?? 0, 2)); ?>

            ON DELIVERY
        </div>

    <?php else: ?>

        <div class="amount-row total">

            <span>
                Paid Amount
            </span>

            <strong>
                ₹<?php echo e(number_format($order->total_amount ?? 0, 2)); ?>

            </strong>

        </div>

    <?php endif; ?>

</div>

    <div class="footer">

        Order:
        <?php echo e($order->order_number); ?>

        |
        Generated:
        <?php echo e(optional($order->shippingLabel->generated_at)->format('d M Y, h:i A')); ?>


    </div>

</div>

</body>

</html>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\orders\shipping-label.blade.php ENDPATH**/ ?>