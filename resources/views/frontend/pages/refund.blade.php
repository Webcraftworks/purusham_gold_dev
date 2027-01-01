@extends('layouts.frontend.app')

@section('title', 'Refund & Cancellation Policy | Purusham Gold')

@section('content')

<section class="page-hero">
    <div class="container text-center">

        <span class="gold-label">
            RETURNS & REFUNDS
        </span>

        <h1 class="mt-2">
            Refund & <span>Cancellation Policy</span>
        </h1>

        <p>
            Please review our cancellation, return, replacement and
            refund terms before placing your order.
        </p>

    </div>
</section>


<section class="py-5 legal-page">

    <div class="container">

        <div class="legal-content">

            <h2>1. Order Cancellation</h2>

            <p>
                You may request cancellation of an order before the order
                has been processed for dispatch.
            </p>

            <p>
                Cancellation requests can be made on WhatsApp or by contacting our
                customer support team with your order details.
            </p>

            <p>
                Once an order has been shipped, cancellation may no longer
                be possible.
            </p>


            <h2>2. Prepaid Orders</h2>

            <p>
                If an eligible prepaid order is successfully cancelled
                before dispatch, the refundable amount will be processed
                through the applicable payment/refund process.
            </p>

            <p>
                The time taken for the amount to reflect in your account
                may depend on your bank or payment provider.
            </p>


            <h2>3. COD Orders with Advance Payment</h2>

            <p>
                For eligible Cash on Delivery orders, an advance payment
                may be required before the order is processed.
            </p>

            <p>
                The advance payment is refunded in full if you cancel before the
                order is dispatched, or if we cancel the order or the product is
                unavailable.
            </p>

            <p>
                If the product arrives damaged, defective or is not the product
                you ordered, we will provide a replacement or a full refund,
                including the advance, after verification.
            </p>

            <p>
                The advance payment is not refunded if you cancel after dispatch
                or refuse the delivery without a valid reason, as it is used to
                cover courier charges.
            </p>

            <p>
                The remaining COD amount is payable only at the time of
                delivery and is not charged in advance.
            </p>


            <h2>4. Damaged Product</h2>

            <p>
                If your package arrives visibly damaged, please contact us
                as soon as possible with your order details and clear
                photographs/videos of the package and product.
            </p>

            <p>
                We may ask for more information to verify the damage. Once it is
                verified, we will provide a replacement or a full refund.
            </p>


            <h2>5. Wrong Product</h2>

            <p>
                If you receive a product different from the product
                ordered, please contact us promptly with your order details and photographs of the product received.
            </p>

            <p>
                After verification, we will provide a replacement or a full refund.
            </p>


            <h2>6. Defective or Quality Issue</h2>

            <p>
                If you believe that a product has a manufacturing defect
                or other genuine product-related issue, contact us with
                details of the issue and supporting photographs/videos.
            </p>

            <p>
                We will review the issue. If the defect is verified, we will provide
                a replacement or a full refund.
            </p>


            <h2>7. Opened or Used Products</h2>

            <p>
                For hygiene, safety and product-integrity reasons, opened,
                used or tampered wellness products may generally not be
                eligible for return or refund, except where required by
                applicable law or where the product qualifies due to a
                verified defect, damage or incorrect fulfilment.
            </p>


            <h2>8. Change of Mind</h2>

            <p>
                Returns or refunds solely because a customer has changed
                their mind may not be available for products that have
                been opened or used.
            </p>


            <h2>9. Delivery Refusal</h2>

            <p>
                Customers are requested not to refuse delivery without a
                valid reason after placing an order.
            </p>

            <p>
                Repeated delivery refusal, incorrect address information
                or failure to accept a shipment may affect eligibility
                for future COD orders and may result in applicable
                shipping-related deductions where permitted.
            </p>


            <h2>10. Refund Processing</h2>

            <p>
                Once a refund is approved, the refund will be initiated
                through the applicable payment method or process.
            </p>

            <p>
                The time required for the refund to appear in your account
                depends on your bank or payment provider.
            </p>


            <h2>11. Shipping Charges</h2>

            <p>
                Shipping charges, if separately charged, may not always be
                refundable, particularly where an order has already been
                processed or shipped, except where applicable law or the
                specific resolution requires otherwise.
            </p>


            <h2>12. Discounted Orders</h2>

            <p>
                If a promotional discount was applied to an
                order, the refund calculation may take the actual amount
                paid and applicable discount terms into consideration.
            </p>


            <h2>13. How to Request a Refund or Replacement</h2>

            <p>
                To request a cancellation, return, replacement or refund,
                please contact our support team with:
            </p>

            <ul>
                <li>Order details (product and order date)</li>
                <li>Customer name</li>
                <li>Mobile number used for the order</li>
                <li>Reason for the request</li>
                <li>Photographs/videos where applicable</li>
            </ul>

            <p>
                Requests should be submitted through the contact details
                published on our website.
            </p>


            <h2>14. Verification</h2>

            <p>
                We reserve the right to verify a return, damage, defect,
                wrong-product or refund claim before approving a
                replacement or refund.
            </p>


            <h2>15. Policy Changes</h2>

            <p>
                This Refund & Cancellation Policy may be updated from
                time to time. The latest version published on this page
                will apply to future orders.
            </p>


            <h2>16. Contact Us</h2>

            <p>
                For cancellation, refund, return or replacement requests,
                please contact Purusham Gold through our
                <a href="{{ route('contact') }}">Contact Us</a> page.
            </p>


            <p class="legal-disclaimer">
                Nothing in this policy is intended to limit or exclude
                any rights or remedies available to customers under
                applicable law.
            </p>

        </div>

    </div>

</section>

@endsection
