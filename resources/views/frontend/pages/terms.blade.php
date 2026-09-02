@extends('layouts.frontend.app')

@section('title', 'Terms & Conditions | Purusham Gold')

@section('content')

<section class="page-hero">
    <div class="container text-center">

        <span class="gold-label">
            WEBSITE TERMS
        </span>

        <h1 class="mt-2">
            Terms & <span>Conditions</span>
        </h1>

        <p>
            Please read these terms carefully before using our website
            or placing an order.
        </p>

    </div>
</section>


<section class="py-5 legal-page">

    <div class="container">

        <div class="legal-content">

            <p>
                These Terms & Conditions govern your use of the Purusham
                Gold website and your purchase of products through the
                website.
            </p>

            <p>
                By accessing the website or placing an order, you agree
                to be bound by these terms.
            </p>


            <h2>1. About Our Products</h2>

            <p>
                Purusham Gold offers Ayurvedic-inspired men's wellness
                products featuring traditionally used herbs and
                ingredients such as Ashwagandha, Safed Musli and other
                ingredients depending on the product.
            </p>

            <p>
                Product descriptions, ingredients, usage information,
                quantity and other details are provided on the respective
                product pages.
            </p>


            <h2>2. Health and Wellness Disclaimer</h2>

            <p>
                Our products are intended for wellness purposes and
                should be used strictly according to the product label
                and instructions.
            </p>

            <p>
                Product information available on this website is not
                intended to replace advice from a qualified doctor,
                healthcare professional or other appropriately qualified
                professional.
            </p>

            <p>
                Customers should review the ingredients and usage
                information before purchasing or using a product.
            </p>


            <h2>3. Eligibility</h2>

            <p>
                By using this website, you confirm that the information
                provided by you is accurate and that you are legally
                capable of entering into a transaction under applicable
                law.
            </p>


            <h2>4. Product Availability</h2>

            <p>
                Products are subject to availability. We reserve the
                right to limit quantities or discontinue a product
                without prior notice.
            </p>


            <h2>5. Product Price</h2>

            <p>
                Product prices displayed on the website are applicable at
                the time of purchase and may change from time to time.
            </p>

            <p>
                The final amount payable will be displayed during
                checkout before the order is placed.
            </p>


            <h2>6. Account Information</h2>

            <p>
                If you create an account, you are responsible for keeping
                your login information secure and for ensuring that the
                information associated with your account remains accurate.
            </p>


            <h2>7. Orders</h2>

            <p>
                An order is placed when you successfully complete the
                checkout process and the order is accepted by our system.
            </p>

            <p>
                We reserve the right to cancel an order in situations
                including incorrect pricing, product unavailability,
                suspected fraud, inaccurate customer information or
                delivery-related limitations.
            </p>


            <h2>8. Payment</h2>

            <p>
                We may provide online payment and Cash on Delivery
                options depending on product and order eligibility.
            </p>

            <p>
                Online payments are processed through the payment gateway
                available during checkout.
            </p>

            <p>
                For eligible COD orders, an advance payment may be
                required. The remaining amount will be payable at the
                time of delivery.
            </p>


            <h2>9. Coupons and Offers</h2>

            <p>
                Coupons and promotional offers are subject to their
                individual terms, validity period, minimum order value,
                usage limits and other restrictions displayed by us.
            </p>

            <p>
                Only one coupon may be applied to an order unless
                specifically stated otherwise.
            </p>


            <h2>10. Shipping and Delivery</h2>

            <p>
                Orders are shipped to the address provided by the
                customer during checkout.
            </p>

            <p>
                Customers are responsible for providing a complete and
                accurate shipping address, mobile number and PIN code.
            </p>

            <p>
                Delivery timelines may vary depending on destination,
                courier availability, operational conditions and other
                circumstances beyond our reasonable control.
            </p>


            <h2>11. Incorrect Address or Contact Information</h2>

            <p>
                If an order cannot be delivered because of an incorrect,
                incomplete or unreachable address or contact information
                provided by the customer, additional shipping or
                re-delivery charges may apply where permitted.
            </p>


            <h2>12. Order Cancellation</h2>

            <p>
                Cancellation requests may be accepted only before the
                order reaches a stage where cancellation is no longer
                possible.
            </p>

            <p>
                Once an order has been shipped or processed for dispatch,
                cancellation may no longer be available.
            </p>


            <h2>13. Returns and Refunds</h2>

            <p>
                Returns, replacements and refunds are governed by our
                Refund & Cancellation Policy.
            </p>

            <p>
                Due to the nature of wellness products, opened or used
                products may not be eligible for return unless the product
                is defective, damaged or otherwise qualifies under our
                applicable return policy.
            </p>


            <h2>14. Intellectual Property</h2>

            <p>
                Website content including text, graphics, logos, images,
                product presentation, design and other material belongs
                to Purusham Gold or its respective licensors and may not
                be reproduced, copied or commercially used without
                permission.
            </p>


            <h2>15. Prohibited Use</h2>

            <p>
                You must not use the website for fraudulent, unlawful,
                abusive or unauthorised activities, attempt to interfere
                with website security, or access information that you are
                not authorised to access.
            </p>


            <h2>16. Limitation of Liability</h2>

            <p>
                To the extent permitted by applicable law, Purusham Gold
                will not be responsible for losses resulting from misuse
                of products, incorrect information supplied by customers,
                unauthorised account access caused by customer negligence,
                or circumstances outside our reasonable control.
            </p>


            <h2>17. Changes to These Terms</h2>

            <p>
                We may update these Terms & Conditions when required.
                Updated terms will be published on this page.
            </p>


            <h2>18. Contact</h2>

            <p>
                If you have questions about these Terms & Conditions,
                please contact us through the Contact Us page.
            </p>


            <p class="legal-updated">
                Last Updated:
                {{ now()->format('d M Y') }}
            </p>

        </div>

    </div>

</section>

@endsection
