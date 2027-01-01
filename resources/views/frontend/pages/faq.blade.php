@extends('layouts.frontend.app')

@section('title', 'Frequently Asked Questions | Purusham Gold')

@section('content')

<div class="pdp home">
    <div class="container home-narrow">

        <div class="page-intro">
            <h1>Common questions</h1>
            <p>Ordering, payment, delivery and how to use our products.</p>
        </div>

        <div>
            <details class="pdp-faq">
                <summary>What is Purusham Gold? <i class="bi bi-plus-lg"></i></summary>
                <p>Purusham Gold is a premium men's wellness product made with a blend of traditionally used Indian herbs and selected natural ingredients. It is intended to complement a balanced lifestyle and daily wellness routine.</p>
            </details>
            <details class="pdp-faq">
                <summary>How should I use the product? <i class="bi bi-plus-lg"></i></summary>
                <p>Please follow the recommended usage and serving instructions provided on the product packaging. Do not exceed the recommended daily usage.</p>
            </details>
            <details class="pdp-faq">
                <summary>Is Purusham Gold a medicine? <i class="bi bi-plus-lg"></i></summary>
                <p>No. Purusham Gold is positioned as a wellness product and is not intended to diagnose, treat, cure or prevent any disease or medical condition.</p>
            </details>
            <details class="pdp-faq">
                <summary>How can I place an order? <i class="bi bi-plus-lg"></i></summary>
                <p>Open the product you want and tap Order on WhatsApp. Send the message, then share your quantity and delivery address in the chat.</p>
            </details>
            <details class="pdp-faq">
                <summary>What payment methods are available? <i class="bi bi-plus-lg"></i></summary>
                <p>We share the available payment options in the WhatsApp chat when we confirm your order. Cash on Delivery may be available for eligible products and orders.</p>
            </details>
            <details class="pdp-faq">
                <summary>How does Cash on Delivery work? <i class="bi bi-plus-lg"></i></summary>
                <p>For eligible COD orders, an advance payment may be required when you confirm your order. The remaining amount is collected when the order is delivered.</p>
                <p>The exact advance and remaining amount are shared on WhatsApp before you pay.</p>
                <p>The COD advance payment is refunded in full if the order is cancelled before dispatch. It is not refunded if you cancel after dispatch or refuse the delivery without a valid reason, subject to applicable law and our Refund & Cancellation Policy.</p>
            </details>
            <details class="pdp-faq">
                <summary>How can I track my order? <i class="bi bi-plus-lg"></i></summary>
                <p>Message us on WhatsApp with your name and mobile number and we will share your order status and available shipment details.</p>
            </details>
            <details class="pdp-faq">
                <summary>How long does delivery take? <i class="bi bi-plus-lg"></i></summary>
                <p>Delivery time can vary depending on the destination, courier service and order processing time. The available tracking information can be used to follow your shipment.</p>
            </details>
            <details class="pdp-faq">
                <summary>Can I cancel my order? <i class="bi bi-plus-lg"></i></summary>
                <p>Yes, you can cancel before your order is dispatched, and any advance you paid is refunded in full. Message us on WhatsApp as soon as possible. After dispatch, the advance is not refunded.</p>
            </details>
            <details class="pdp-faq">
                <summary>How can I verify that my product is authentic? <i class="bi bi-plus-lg"></i></summary>
                <p>Selected Purusham Gold products may include a QR code or unique authentication code.</p>
                <p>Scan the QR code or enter the authentication code on our product verification page to check the product verification status.</p>
                <p>If the submitted code is recognised as valid by our verification system, the page will display the applicable authenticity verification result.</p>
                <p>Each authentication code is intended for product verification and should not be shared publicly.</p>
            </details>
            <details class="pdp-faq">
                <summary>Where should I contact you for help? <i class="bi bi-plus-lg"></i></summary>
                <p>If you have a question about an order, payment, delivery or product information, please use the contact details provided on our Contact page.</p>
            </details>
        </div>

        <div class="legal-help">
            <h2>Still have a question?</h2>
            <p>Message us on WhatsApp.</p>
            <a href="{{ \App\Support\WhatsAppOrder::url('Hi Purusham Gold, I have a question.') }}" target="_blank" rel="noopener" class="btn btn-whatsapp">
                <i class="bi bi-whatsapp"></i> Chat on WhatsApp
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
