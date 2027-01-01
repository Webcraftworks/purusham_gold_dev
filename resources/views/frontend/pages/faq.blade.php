@extends('layouts.frontend.app')

@section('title', __('Frequently Asked Questions | Purusham Gold'))

@section('content')

<div class="pdp home">
    <div class="container home-narrow">

        <div class="page-intro">
            <h1>{{ __('Common questions') }}</h1>
            <p>{{ __('Ordering, payment, delivery and how to use our products.') }}</p>
        </div>

        <div>
            <details class="pdp-faq">
                <summary>{{ __('What is Purusham Gold?') }} <i class="bi bi-plus-lg"></i></summary>
                <p>{{ __('Purusham Gold is a premium men\'s wellness product made with a blend of traditionally used Indian herbs and selected natural ingredients. It is intended to complement a balanced lifestyle and daily wellness routine.') }}</p>
            </details>
            <details class="pdp-faq">
                <summary>{{ __('How should I use the product?') }} <i class="bi bi-plus-lg"></i></summary>
                <p>{{ __('Please follow the recommended usage and serving instructions provided on the product packaging. Do not exceed the recommended daily usage.') }}</p>
            </details>
            <details class="pdp-faq">
                <summary>{{ __('Is Purusham Gold a medicine?') }} <i class="bi bi-plus-lg"></i></summary>
                <p>{{ __('No. Purusham Gold is positioned as a wellness product and is not intended to diagnose, treat, cure or prevent any disease or medical condition.') }}</p>
            </details>
            <details class="pdp-faq">
                <summary>{{ __('How can I place an order?') }} <i class="bi bi-plus-lg"></i></summary>
                <p>{{ __('Open the product you want and tap Order on WhatsApp. Send the message, then share your quantity and delivery address in the chat.') }}</p>
            </details>
            <details class="pdp-faq">
                <summary>{{ __('What payment methods are available?') }} <i class="bi bi-plus-lg"></i></summary>
                <p>{{ __('We share the available payment options in the WhatsApp chat when we confirm your order. Cash on Delivery may be available for eligible products and orders.') }}</p>
            </details>
            <details class="pdp-faq">
                <summary>{{ __('How does Cash on Delivery work?') }} <i class="bi bi-plus-lg"></i></summary>
                <p>{{ __('For eligible COD orders, an advance payment may be required when you confirm your order. The remaining amount is collected when the order is delivered.') }}</p>
                <p>{{ __('The exact advance and remaining amount are shared on WhatsApp before you pay.') }}</p>
                <p>{{ __('The COD advance payment is refunded in full if the order is cancelled before dispatch. It is not refunded if you cancel after dispatch or refuse the delivery without a valid reason, subject to applicable law and our Refund & Cancellation Policy.') }}</p>
            </details>
            <details class="pdp-faq">
                <summary>{{ __('How can I track my order?') }} <i class="bi bi-plus-lg"></i></summary>
                <p>{{ __('Message us on WhatsApp with your name and mobile number and we will share your order status and available shipment details.') }}</p>
            </details>
            <details class="pdp-faq">
                <summary>{{ __('How long does delivery take?') }} <i class="bi bi-plus-lg"></i></summary>
                <p>{{ __('Delivery time can vary depending on the destination, courier service and order processing time. The available tracking information can be used to follow your shipment.') }}</p>
            </details>
            <details class="pdp-faq">
                <summary>{{ __('Can I cancel my order?') }} <i class="bi bi-plus-lg"></i></summary>
                <p>{{ __('Yes, you can cancel before your order is dispatched, and any advance you paid is refunded in full. Message us on WhatsApp as soon as possible. After dispatch, the advance is not refunded.') }}</p>
            </details>
            <details class="pdp-faq">
                <summary>{{ __('How can I verify that my product is authentic?') }} <i class="bi bi-plus-lg"></i></summary>
                <p>{{ __('Selected Purusham Gold products may include a QR code or unique authentication code.') }}</p>
                <p>{{ __('Scan the QR code or enter the authentication code on our product verification page to check the product verification status.') }}</p>
                <p>{{ __('If the submitted code is recognised as valid by our verification system, the page will display the applicable authenticity verification result.') }}</p>
                <p>{{ __('Each authentication code is intended for product verification and should not be shared publicly.') }}</p>
            </details>
            <details class="pdp-faq">
                <summary>{{ __('Where should I contact you for help?') }} <i class="bi bi-plus-lg"></i></summary>
                <p>{{ __('If you have a question about an order, payment, delivery or product information, please use the contact details provided on our Contact page.') }}</p>
            </details>
        </div>

        <div class="legal-help">
            <h2>{{ __('Still have a question?') }}</h2>
            <p>{{ __('Message us on WhatsApp.') }}</p>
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
