@extends('layouts.frontend.app')

@section('title', __('Privacy Policy | Purusham Gold'))

@section('content')

<div class="pdp home">
    <div class="container home-narrow">

        <div class="page-intro">
            <h1>{{ __('Privacy policy') }}</h1>
            <p>{{ __('What information we collect and how we use it.') }}</p>
        </div>

        <div class="legal-short">
            <h2>{{ __('In short') }}</h2>
            <ul>
                <li>{{ __('We use your name, number and address to handle your order and answer your questions.') }}</li>
                <li>{{ __('We do not take payments on this website.') }}</li>
                <li>{{ __('We share delivery details with courier partners so your parcel can reach you.') }}</li>
                <li>{{ __('Never share your UPI PIN, card PIN or OTP with anyone, including us.') }}</li>
                <li>{{ __('You can contact us about seeing, correcting or deleting your information.') }}</li>
            </ul>
        </div>

        <details class="legal-toc">
            <summary>{{ __('Find a section') }} <i class="bi bi-chevron-down"></i></summary>
            <ol>
                <li><a href="#section-1">{{ __('Information We Collect') }}</a></li>
                <li><a href="#section-2">{{ __('Payment Information') }}</a></li>
                <li><a href="#section-3">{{ __('How We Use Your Information') }}</a></li>
                <li><a href="#section-4">{{ __('Cookies and Website Data') }}</a></li>
                <li><a href="#section-5">{{ __('Order and Delivery Information') }}</a></li>
                <li><a href="#section-6">{{ __('Communications') }}</a></li>
                <li><a href="#section-7">{{ __('Data Security') }}</a></li>
                <li><a href="#section-8">{{ __('Third-Party Services') }}</a></li>
                <li><a href="#section-9">{{ __('Reviews and Public Information') }}</a></li>
                <li><a href="#section-10">{{ __('Product Authenticity Verification') }}</a></li>
                <li><a href="#section-11">{{ __('Data Retention') }}</a></li>
                <li><a href="#section-12">{{ __('Your Information') }}</a></li>
                <li><a href="#section-13">{{ __('Children\'s Privacy') }}</a></li>
                <li><a href="#section-14">{{ __('Changes to This Policy') }}</a></li>
                <li><a href="#section-15">{{ __('Contact Us') }}</a></li>
            </ol>
        </details>

        @if(app()->getLocale() === 'hi')
            <p class="legal-language-note">यह हिंदी अनुवाद आपकी सुविधा के लिए है। कोई अंतर होने पर अंग्रेज़ी वाली पॉलिसी मान्य होगी।</p>
        @endif

        <div class="legal-text">
            <p>
                {{ __('This Privacy Policy explains how Purusham Gold collects, uses, stores and protects information when you visit our website, place an order or contact us.') }}
            </p>

            <p>
                {{ __('By using our website, you agree to the practices described in this Privacy Policy.') }}
            </p>

            <h2 id="section-1">{{ __('1. Information We Collect') }}</h2>

            <p>
                {{ __('When you use our website, we may collect information necessary to provide our products and services, including:') }}
            </p>

            <ul>
                <li>{{ __('Name') }}</li>
                <li>{{ __('Email address') }}</li>
                <li>{{ __('Mobile number') }}</li>
                <li>{{ __('Billing and shipping address') }}</li>
                <li>{{ __('City, state, country and PIN code') }}</li>
                <li>{{ __('Order and purchase information') }}</li>
                <li>{{ __('Product reviews and ratings submitted by you') }}</li>
                <li>{{ __('Customer enquiries and messages') }}</li>
                <li>{{ __('Payment-related transaction information') }}</li>
            </ul>

            <h2 id="section-2">{{ __('2. Payment Information') }}</h2>

            <p>
                {{ __('We do not take payments on this website. Available payment options are shared with you on WhatsApp when your order is confirmed.') }}
            </p>

            <p>
                {{ __('Please do not share your card PIN, UPI PIN, OTP or banking password with anyone, including in a WhatsApp chat. Your bank or payment app handles your payment under its own privacy policy.') }}
            </p>

            <h2 id="section-3">{{ __('3. How We Use Your Information') }}</h2>

            <p>
                {{ __('We may use the information collected from you to:') }}
            </p>

            <ul>
                <li>{{ __('Process and fulfil your orders.') }}</li>
                <li>{{ __('Arrange shipping and delivery.') }}</li>
                <li>{{ __('Send order confirmations and order-related updates.') }}</li>
                <li>{{ __('Respond to customer support requests.') }}</li>
                <li>{{ __('Process returns, cancellations or eligible refunds.') }}</li>
                <li>{{ __('Manage product reviews and ratings.') }}</li>
                <li>{{ __('Improve our website, products and customer experience.') }}</li>
                <li>{{ __('Prevent fraudulent or unauthorised activity.') }}</li>
                <li>{{ __('Comply with applicable legal and regulatory requirements.') }}</li>
            </ul>

            <h2 id="section-4">{{ __('4. Cookies and Website Data') }}</h2>

            <p>
                {{ __('Our website may use cookies, sessions and similar technologies to remember preferences and improve the functionality of the website.') }}
            </p>

            <p>
                {{ __('Disabling certain cookies may affect some website functionality.') }}
            </p>

            <h2 id="section-5">{{ __('5. Order and Delivery Information') }}</h2>

            <p>
                {{ __('Orders are placed through WhatsApp, and the details you share in the chat are also handled under WhatsApp\'s own privacy policy. When you place an order, relevant customer and shipping information may be shared with logistics, courier or delivery partners to fulfil and deliver your order.') }}
            </p>

            <h2 id="section-6">{{ __('6. Communications') }}</h2>

            <p>
                {{ __('We may contact you regarding your order, payment, delivery, cancellation, refund or customer support request.') }}
            </p>

            <p>
                {{ __('Promotional communications, where applicable, may be sent only through permitted communication channels and subject to applicable requirements.') }}
            </p>

            <h2 id="section-7">{{ __('7. Data Security') }}</h2>

            <p>
                {{ __('We take reasonable technical and organisational measures to protect personal information against unauthorised access, misuse, alteration or disclosure.') }}
            </p>

            <p>
                {{ __('However, no internet transmission or electronic storage system can be guaranteed to be completely secure.') }}
            </p>

            <h2 id="section-8">{{ __('8. Third-Party Services') }}</h2>

            <p>
                {{ __('Our website may use third-party services such as WhatsApp, analytics services or delivery partners. These providers may process information according to their respective policies.') }}
            </p>

            <h2 id="section-9">{{ __('9. Reviews and Public Information') }}</h2>

            <p>
                {{ __('Information submitted as part of a product review may be displayed publicly on the website after moderation or approval.') }}
            </p>

            <p>
                {{ __('Please avoid including sensitive personal information in a review.') }}
            </p>

            <h2 id="section-10">{{ __('10. Product Authenticity Verification') }}</h2>

            <p>
                {{ __('Purusham Gold products may include a QR code, unique authentication code or similar verification feature to help customers verify product authenticity.') }}
            </p>

            <p>
                {{ __('When a customer scans the QR code or enters an authentication code, the verification system may process the submitted code and related verification information to determine whether the code is valid and whether the product can be verified through our website.') }}
            </p>

            <p>
                {{ __('Authentication codes are intended for product verification purposes and should not be shared publicly or with unauthorised persons.') }}
            </p>

            <p>
                {{ __('A successful verification result indicates that the submitted authentication code has been recognised by our verification system at the time of verification. Verification results may be subject to our records, security checks and system availability.') }}
            </p>

            <h2 id="section-11">{{ __('11. Data Retention') }}</h2>

            <p>
                {{ __('We may retain customer, order, transaction and support information for as long as reasonably necessary for business operations, customer service, accounting, dispute resolution and applicable legal requirements.') }}
            </p>

            <h2 id="section-12">{{ __('12. Your Information') }}</h2>

            <p>
                {{ __('Depending on applicable law, you may have rights relating to your personal information, including requesting access, correction or deletion where applicable.') }}
            </p>

            <p>
                {{ __('To make a privacy-related request, please contact us using the contact details published on our website.') }}
            </p>

            <h2 id="section-13">{{ __('13. Children\'s Privacy') }}</h2>

            <p>
                {{ __('Our website and products are intended for adults. We do not knowingly seek to collect personal information from children.') }}
            </p>

            <h2 id="section-14">{{ __('14. Changes to This Policy') }}</h2>

            <p>
                {{ __('We may update this Privacy Policy from time to time to reflect changes in our website, services or applicable requirements. The updated version will be published on this page with the revised date.') }}
            </p>

            <h2 id="section-15">{{ __('15. Contact Us') }}</h2>

            <p>
                {{ __('For questions regarding this Privacy Policy, please contact Purusham Gold through the contact information provided on our Contact Us page.') }}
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
