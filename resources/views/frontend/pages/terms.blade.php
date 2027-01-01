@extends('layouts.frontend.app')

@section('title', __('Terms & Conditions | Purusham Gold'))

@section('content')

<div class="pdp home">
    <div class="container home-narrow">

        <div class="page-intro">
            <h1>{{ __('Terms and conditions') }}</h1>
            <p>{{ __('The rules for using this website and ordering from us.') }}</p>
        </div>

        <div class="legal-short">
            <h2>{{ __('In short') }}</h2>
            <ul>
                <li>{{ __('Orders are placed on WhatsApp and are final only when we confirm them in the chat.') }}</li>
                <li>{{ __('We share the full amount, including any delivery charge, before you confirm.') }}</li>
                <li>{{ __('Our products are for adults and are for wellness. They are not medicine.') }}</li>
                <li>{{ __('Ask a doctor first if you have a health condition, take medicine, or are pregnant or breastfeeding.') }}</li>
                <li>{{ __('Please give a correct address and mobile number so your parcel can reach you.') }}</li>
            </ul>
        </div>

        <details class="legal-toc">
            <summary>{{ __('Find a section') }} <i class="bi bi-chevron-down"></i></summary>
            <ol>
                <li><a href="#section-1">{{ __('About Our Products') }}</a></li>
                <li><a href="#section-2">{{ __('Health and Wellness Disclaimer') }}</a></li>
                <li><a href="#section-3">{{ __('Eligibility') }}</a></li>
                <li><a href="#section-4">{{ __('Product Availability') }}</a></li>
                <li><a href="#section-5">{{ __('Product Price') }}</a></li>
                <li><a href="#section-6">{{ __('Orders') }}</a></li>
                <li><a href="#section-7">{{ __('Payment') }}</a></li>
                <li><a href="#section-8">{{ __('Offers') }}</a></li>
                <li><a href="#section-9">{{ __('Shipping and Delivery') }}</a></li>
                <li><a href="#section-10">{{ __('Incorrect Address or Contact Information') }}</a></li>
                <li><a href="#section-11">{{ __('Order Cancellation') }}</a></li>
                <li><a href="#section-12">{{ __('Returns and Refunds') }}</a></li>
                <li><a href="#section-13">{{ __('Product Authenticity Verification') }}</a></li>
                <li><a href="#section-14">{{ __('Intellectual Property') }}</a></li>
                <li><a href="#section-15">{{ __('Prohibited Use') }}</a></li>
                <li><a href="#section-16">{{ __('Limitation of Liability') }}</a></li>
                <li><a href="#section-17">{{ __('Third-Party Services') }}</a></li>
                <li><a href="#section-18">{{ __('Changes to These Terms') }}</a></li>
                <li><a href="#section-19">{{ __('Contact') }}</a></li>
            </ol>
        </details>

        @if(app()->getLocale() === 'hi')
            <p class="legal-language-note">यह हिंदी अनुवाद आपकी सुविधा के लिए है। कोई अंतर होने पर अंग्रेज़ी वाली पॉलिसी मान्य होगी।</p>
        @endif

        <div class="legal-text">
            <p>
                {{ __('These Terms & Conditions govern your use of the Purusham Gold website and your purchase of products through the website.') }}
            </p>

            <p>
                {{ __('By accessing the website or placing an order, you acknowledge that you have read and understood these terms and agree to be bound by them, subject to applicable law.') }}
            </p>

            <h2 id="section-1">{{ __('1. About Our Products') }}</h2>

            <p>
                {{ __('Purusham Gold offers men\'s wellness products featuring traditionally used herbs and ingredients such as Ashwagandha, Safed Musli and other ingredients depending on the product.') }}
            </p>

            <p>
                {{ __('Product descriptions, ingredients, usage information, quantity, pricing and other relevant details are provided on the respective product pages.') }}
            </p>

            <p>
                {{ __('Customers should carefully review the product information, ingredients, label instructions and applicable warnings before purchasing or using any product.') }}
            </p>

            <h2 id="section-2">{{ __('2. Health and Wellness Disclaimer') }}</h2>

            <p>
                {{ __('Our products are intended for wellness purposes and should be used strictly according to the product label and instructions.') }}
            </p>

            <p>
                {{ __('Product information available on this website is provided for general informational and wellness purposes and is not intended to replace advice from a qualified doctor, healthcare professional or other appropriately qualified professional.') }}
            </p>

            <p>
                {{ __('Customers should review the ingredients, recommended usage and product information before purchasing or using a product.') }}
            </p>

            <p>
                {{ __('If you have any medical condition, are taking medication, are pregnant or breastfeeding, or have any concern about using a product, you should consult an appropriately qualified healthcare professional before use.') }}
            </p>

            <h2 id="section-3">{{ __('3. Eligibility') }}</h2>

            <p>
                {{ __('By using this website, you confirm that the information provided by you is accurate and that you are legally capable of entering into a transaction under applicable law.') }}
            </p>

            <p>
                {{ __('Our products and website are intended for adult customers. We may refuse or cancel an order where we reasonably believe that the transaction does not comply with applicable requirements.') }}
            </p>

            <h2 id="section-4">{{ __('4. Product Availability') }}</h2>

            <p>
                {{ __('Products are subject to availability. We reserve the right to limit quantities, temporarily suspend availability or discontinue a product without prior notice.') }}
            </p>

            <h2 id="section-5">{{ __('5. Product Price') }}</h2>

            <p>
                {{ __('Product prices displayed on the website are applicable at the time of purchase and may change from time to time.') }}
            </p>

            <p>
                {{ __('The final amount payable, including applicable discounts, shipping charges, taxes or other applicable charges, will be shared with you on WhatsApp before the order is confirmed.') }}
            </p>

            <h2 id="section-6">{{ __('6. Orders') }}</h2>

            <p>
                {{ __('Orders are placed through WhatsApp. An order is placed when we confirm it to you in the WhatsApp chat.') }}
            </p>

            <p>
                {{ __('An order may remain subject to payment verification, product availability, address verification and other applicable checks.') }}
            </p>

            <p>
                {{ __('We reserve the right to cancel or decline an order in situations including incorrect pricing, product unavailability, suspected fraud, inaccurate customer information, payment-related issues or delivery-related limitations.') }}
            </p>

            <h2 id="section-7">{{ __('7. Payment') }}</h2>

            <p>
                {{ __('We may provide online payment and Cash on Delivery options depending on product and order eligibility.') }}
            </p>

            <p>
                {{ __('Payment options are shared with you when your order is confirmed. Payment transactions may also be subject to the terms and policies of the applicable payment service provider.') }}
            </p>

            <p>
                {{ __('For eligible COD orders, an advance payment may be required before the order is processed. The remaining amount will be payable at the time of delivery.') }}
            </p>

            <p>
                {{ __('The COD advance payment is refunded in full if the order is cancelled before dispatch. It is not refunded if you cancel after dispatch or refuse the delivery without a valid reason, subject to applicable law and the terms of our Refund & Cancellation Policy.') }}
            </p>

            <h2 id="section-8">{{ __('8. Offers') }}</h2>

            <p>
                {{ __('Promotional offers are subject to their individual terms, validity period, minimum order value and other restrictions shared by us.') }}
            </p>

            <p>
                {{ __('We reserve the right to withdraw, modify or restrict a promotional offer where permitted under applicable terms.') }}
            </p>

            <h2 id="section-9">{{ __('9. Shipping and Delivery') }}</h2>

            <p>
                {{ __('Orders are shipped to the address provided by the customer when placing the order.') }}
            </p>

            <p>
                {{ __('Customers are responsible for providing a complete and accurate shipping address, mobile number and PIN code.') }}
            </p>

            <p>
                {{ __('Delivery timelines may vary depending on destination, courier availability, operational conditions and other circumstances beyond our reasonable control.') }}
            </p>

            <h2 id="section-10">{{ __('10. Incorrect Address or Contact Information') }}</h2>

            <p>
                {{ __('If an order cannot be delivered because of an incorrect, incomplete or unreachable address or contact information provided by the customer, additional shipping or re-delivery charges may apply where permitted.') }}
            </p>

            <p>
                {{ __('Customers are responsible for ensuring that someone is available to receive the shipment at the provided delivery address where required.') }}
            </p>

            <h2 id="section-11">{{ __('11. Order Cancellation') }}</h2>

            <p>
                {{ __('Cancellation requests may be accepted only before the order reaches a stage where cancellation is no longer possible.') }}
            </p>

            <p>
                {{ __('Once an order has been shipped or processed for dispatch, cancellation may no longer be available.') }}
            </p>

            <p>
                {{ __('For COD orders where an advance payment has already been successfully collected, the advance payment will be governed by the applicable terms stated in our Refund & Cancellation Policy.') }}
            </p>

            <h2 id="section-12">{{ __('12. Returns and Refunds') }}</h2>

            <p>
                {{ __('Returns, replacements and refunds are governed by our Refund & Cancellation Policy.') }}
            </p>

            <p>
                {{ __('Due to the nature of wellness products, opened or used products may not be eligible for return unless the product is defective, damaged, incorrectly supplied or otherwise qualifies under our applicable return policy or applicable law.') }}
            </p>

            <h2 id="section-13">{{ __('13. Product Authenticity Verification') }}</h2>

            <p>
                {{ __('Certain Purusham Gold products may include a QR code, unique authentication code or similar verification feature to help customers verify product authenticity.') }}
            </p>

            <p>
                {{ __('Customers may scan the QR code or enter the unique authentication code through the verification facility provided on our website.') }}
            </p>

            <p>
                {{ __('A successful verification result indicates that the submitted authentication code has been recognised as valid by our verification system at the time of verification.') }}
            </p>

            <p>
                {{ __('Authentication codes are intended for product verification purposes and should not be shared publicly or with unauthorised persons.') }}
            </p>

            <p>
                {{ __('Verification results are based on the information available in our verification system and may be subject to security checks, records and system availability.') }}
            </p>

            <h2 id="section-14">{{ __('14. Intellectual Property') }}</h2>

            <p>
                {{ __('Website content including text, graphics, logos, images, product presentation, design and other material belongs to Purusham Gold or its respective licensors and may not be reproduced, copied, modified, distributed or commercially used without appropriate permission.') }}
            </p>

            <h2 id="section-15">{{ __('15. Prohibited Use') }}</h2>

            <p>
                {{ __('You must not use the website for fraudulent, unlawful, abusive or unauthorised activities.') }}
            </p>

            <p>
                {{ __('You must not attempt to interfere with website security, introduce malicious code, access information that you are not authorised to access, misuse authentication or verification features, or interfere with the normal operation of the website.') }}
            </p>

            <h2 id="section-16">{{ __('16. Limitation of Liability') }}</h2>

            <p>
                {{ __('To the extent permitted by applicable law, Purusham Gold will not be responsible for losses resulting from misuse of products, failure to follow product label instructions, incorrect information supplied by customers, or circumstances outside our reasonable control.') }}
            </p>

            <p>
                {{ __('Nothing in these Terms & Conditions is intended to exclude or limit any liability or customer rights that cannot be excluded or limited under applicable law.') }}
            </p>

            <h2 id="section-17">{{ __('17. Third-Party Services') }}</h2>

            <p>
                {{ __('Our website may use third-party service providers for messaging, shipping, analytics or other website-related services.') }}
            </p>

            <p>
                {{ __('The use of such services may also be subject to the terms and privacy policies of the respective third-party providers.') }}
            </p>

            <h2 id="section-18">{{ __('18. Changes to These Terms') }}</h2>

            <p>
                {{ __('We may update these Terms & Conditions from time to time to reflect changes in our website, products, services or applicable requirements.') }}
            </p>

            <p>
                {{ __('Updated terms will be published on this page. The latest version published on the website will apply to future use of the website and future orders, subject to applicable law.') }}
            </p>

            <h2 id="section-19">{{ __('19. Contact') }}</h2>

            <p>
                {{ __('If you have questions about these Terms & Conditions, please contact Purusham Gold through the Contact Us page.') }}
            </p>

            <p class="legal-disclaimer">
                {{ __('Nothing in these Terms & Conditions is intended to limit or exclude any rights or remedies available to customers under applicable law.') }}
            </p>
        </div>

        <div class="legal-help">
            <h2>{{ __('Need help?') }}</h2>
            <p>{{ __('Message us and we will explain anything on this page.') }}</p>
            <a href="{{ \App\Support\WhatsAppOrder::url('Hi Purusham Gold, I have a question.') }}" target="_blank" rel="noopener" class="btn btn-whatsapp">
                <i class="bi bi-whatsapp"></i> {{ __('Chat on WhatsApp') }}
            </a>
        </div>

    </div>
</div>

@endsection

@push('styles')
@foreach(['product', 'home'] as $sheet)
<link rel="stylesheet" href="{{ asset("assets/frontend/css/{$sheet}.css") }}?v={{ filemtime(public_path("assets/frontend/css/{$sheet}.css")) }}">
@endforeach
@endpush
