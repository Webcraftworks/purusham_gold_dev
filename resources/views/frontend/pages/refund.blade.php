@extends('layouts.frontend.app')

@section('title', __('Refund & Cancellation Policy | Purusham Gold'))

@section('content')

<div class="pdp home">
    <div class="container home-narrow">

        <div class="page-intro">
            <h1>{{ __('Refunds and cancellation') }}</h1>
            <p>{{ __('When you can cancel, and when you get your money back.') }}</p>
        </div>

        <div class="legal-short">
            <h2>{{ __('In short') }}</h2>
            <ul>
                <li><strong>{{ __('Cancel before dispatch:') }}</strong> {{ __('any advance you paid is refunded in full.') }}</li>
                <li><strong>{{ __('We cancel, or the product is unavailable:') }}</strong> {{ __('full refund.') }}</li>
                <li><strong>{{ __('Damaged, defective or wrong product:') }}</strong> {{ __('replacement or full refund once we verify it.') }}</li>
                <li><strong>{{ __('Cancel after dispatch, or refuse delivery without a valid reason:') }}</strong> {{ __('the advance is not refunded.') }}</li>
                <li><strong>{{ __('Opened or used products:') }}</strong> {{ __('generally not returnable unless damaged, defective or wrong.') }}</li>
            </ul>
        </div>

        <details class="legal-toc">
            <summary>{{ __('Find a section') }} <i class="bi bi-chevron-down"></i></summary>
            <ol>
                <li><a href="#section-1">{{ __('Order Cancellation') }}</a></li>
                <li><a href="#section-2">{{ __('Prepaid Orders') }}</a></li>
                <li><a href="#section-3">{{ __('COD Orders with Advance Payment') }}</a></li>
                <li><a href="#section-4">{{ __('Damaged Product') }}</a></li>
                <li><a href="#section-5">{{ __('Wrong Product') }}</a></li>
                <li><a href="#section-6">{{ __('Defective or Quality Issue') }}</a></li>
                <li><a href="#section-7">{{ __('Opened or Used Products') }}</a></li>
                <li><a href="#section-8">{{ __('Change of Mind') }}</a></li>
                <li><a href="#section-9">{{ __('Delivery Refusal') }}</a></li>
                <li><a href="#section-10">{{ __('Refund Processing') }}</a></li>
                <li><a href="#section-11">{{ __('Shipping Charges') }}</a></li>
                <li><a href="#section-12">{{ __('Discounted Orders') }}</a></li>
                <li><a href="#section-13">{{ __('How to Request a Refund or Replacement') }}</a></li>
                <li><a href="#section-14">{{ __('Verification') }}</a></li>
                <li><a href="#section-15">{{ __('Policy Changes') }}</a></li>
                <li><a href="#section-16">{{ __('Contact Us') }}</a></li>
            </ol>
        </details>

        @if(app()->getLocale() === 'hi')
            <p class="legal-language-note">यह हिंदी अनुवाद आपकी सुविधा के लिए है। कोई अंतर होने पर अंग्रेज़ी वाली पॉलिसी मान्य होगी।</p>
        @endif

        <div class="legal-text">
            <h2 id="section-1">{{ __('1. Order Cancellation') }}</h2>

            <p>
                {{ __('You may request cancellation of an order before the order has been processed for dispatch.') }}
            </p>

            <p>
                {{ __('Cancellation requests can be made on WhatsApp or by contacting our customer support team with your order details.') }}
            </p>

            <p>
                {{ __('Once an order has been shipped, cancellation may no longer be possible.') }}
            </p>

            <h2 id="section-2">{{ __('2. Prepaid Orders') }}</h2>

            <p>
                {{ __('If an eligible prepaid order is successfully cancelled before dispatch, the refundable amount will be processed through the applicable payment/refund process.') }}
            </p>

            <p>
                {{ __('The time taken for the amount to reflect in your account may depend on your bank or payment provider.') }}
            </p>

            <h2 id="section-3">{{ __('3. COD Orders with Advance Payment') }}</h2>

            <p>
                {{ __('For eligible Cash on Delivery orders, an advance payment may be required before the order is processed.') }}
            </p>

            <p>
                {{ __('The advance payment is refunded in full if you cancel before the order is dispatched, or if we cancel the order or the product is unavailable.') }}
            </p>

            <p>
                {{ __('If the product arrives damaged, defective or is not the product you ordered, we will provide a replacement or a full refund, including the advance, after verification.') }}
            </p>

            <p>
                {{ __('The advance payment is not refunded if you cancel after dispatch or refuse the delivery without a valid reason, as it is used to cover courier charges.') }}
            </p>

            <p>
                {{ __('The remaining COD amount is payable only at the time of delivery and is not charged in advance.') }}
            </p>

            <h2 id="section-4">{{ __('4. Damaged Product') }}</h2>

            <p>
                {{ __('If your package arrives visibly damaged, please contact us as soon as possible with your order details and clear photographs/videos of the package and product.') }}
            </p>

            <p>
                {{ __('We may ask for more information to verify the damage. Once it is verified, we will provide a replacement or a full refund.') }}
            </p>

            <h2 id="section-5">{{ __('5. Wrong Product') }}</h2>

            <p>
                {{ __('If you receive a product different from the product ordered, please contact us promptly with your order details and photographs of the product received.') }}
            </p>

            <p>
                {{ __('After verification, we will provide a replacement or a full refund.') }}
            </p>

            <h2 id="section-6">{{ __('6. Defective or Quality Issue') }}</h2>

            <p>
                {{ __('If you believe that a product has a manufacturing defect or other genuine product-related issue, contact us with details of the issue and supporting photographs/videos.') }}
            </p>

            <p>
                {{ __('We will review the issue. If the defect is verified, we will provide a replacement or a full refund.') }}
            </p>

            <h2 id="section-7">{{ __('7. Opened or Used Products') }}</h2>

            <p>
                {{ __('For hygiene, safety and product-integrity reasons, opened, used or tampered wellness products may generally not be eligible for return or refund, except where required by applicable law or where the product qualifies due to a verified defect, damage or incorrect fulfilment.') }}
            </p>

            <h2 id="section-8">{{ __('8. Change of Mind') }}</h2>

            <p>
                {{ __('Returns or refunds solely because a customer has changed their mind may not be available for products that have been opened or used.') }}
            </p>

            <h2 id="section-9">{{ __('9. Delivery Refusal') }}</h2>

            <p>
                {{ __('Customers are requested not to refuse delivery without a valid reason after placing an order.') }}
            </p>

            <p>
                {{ __('Repeated delivery refusal, incorrect address information or failure to accept a shipment may affect eligibility for future COD orders and may result in applicable shipping-related deductions where permitted.') }}
            </p>

            <h2 id="section-10">{{ __('10. Refund Processing') }}</h2>

            <p>
                {{ __('Once a refund is approved, the refund will be initiated through the applicable payment method or process.') }}
            </p>

            <p>
                {{ __('The time required for the refund to appear in your account depends on your bank or payment provider.') }}
            </p>

            <h2 id="section-11">{{ __('11. Shipping Charges') }}</h2>

            <p>
                {{ __('Shipping charges, if separately charged, may not always be refundable, particularly where an order has already been processed or shipped, except where applicable law or the specific resolution requires otherwise.') }}
            </p>

            <h2 id="section-12">{{ __('12. Discounted Orders') }}</h2>

            <p>
                {{ __('If a promotional discount was applied to an order, the refund calculation may take the actual amount paid and applicable discount terms into consideration.') }}
            </p>

            <h2 id="section-13">{{ __('13. How to Request a Refund or Replacement') }}</h2>

            <p>
                {{ __('To request a cancellation, return, replacement or refund, please contact our support team with:') }}
            </p>

            <ul>
                <li>{{ __('Order details (product and order date)') }}</li>
                <li>{{ __('Customer name') }}</li>
                <li>{{ __('Mobile number used for the order') }}</li>
                <li>{{ __('Reason for the request') }}</li>
                <li>{{ __('Photographs/videos where applicable') }}</li>
            </ul>

            <p>
                {{ __('Requests should be submitted through the contact details published on our website.') }}
            </p>

            <h2 id="section-14">{{ __('14. Verification') }}</h2>

            <p>
                {{ __('We reserve the right to verify a return, damage, defect, wrong-product or refund claim before approving a replacement or refund.') }}
            </p>

            <h2 id="section-15">{{ __('15. Policy Changes') }}</h2>

            <p>
                {{ __('This Refund & Cancellation Policy may be updated from time to time. The latest version published on this page will apply to future orders.') }}
            </p>

            <h2 id="section-16">{{ __('16. Contact Us') }}</h2>

            <p>
                {{ __('For cancellation, refund, return or replacement requests, please contact Purusham Gold through our') }}
                <a href="{{ route('contact') }}">{{ __('Contact Us') }}</a> {{ __('page.') }}
            </p>

            <p class="legal-disclaimer">
                {{ __('Nothing in this policy is intended to limit or exclude any rights or remedies available to customers under applicable law.') }}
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
