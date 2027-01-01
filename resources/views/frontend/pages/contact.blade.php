@extends('layouts.frontend.app')

@section('title', 'Contact Us | Purusham Gold')

@section('content')

<div class="pdp home">
    <div class="container">

        <div class="page-intro">
            <h1>Contact us</h1>
            <p>Questions about a product, an order or a delivery? WhatsApp is the easiest way to reach us.</p>
        </div>

        <div class="contact-grid">

            <div>
                <a href="{{ \App\Support\WhatsAppOrder::url('Hi Purusham Gold, I have a question.') }}" target="_blank" rel="noopener" class="btn btn-whatsapp btn-lg w-100">
                    <i class="bi bi-whatsapp"></i> Chat on WhatsApp
                </a>

                <dl class="pdp-points contact-details">
                    <div>
                        <dt>Phone and WhatsApp</dt>
                        <dd><a href="tel:+{{ \App\Support\WhatsAppOrder::number() }}">{{ \App\Support\WhatsAppOrder::displayNumber() }}</a></dd>
                    </div>
                    <div>
                        <dt>Email</dt>
                        <dd>
                            <a href="mailto:support@purushamgold.com">support@purushamgold.com</a>
                            <a href="mailto:purushamgold@gmail.com">purushamgold@gmail.com</a>
                        </dd>
                    </div>
                    <div>
                        <dt>Address</dt>
                        <dd>The Mall Road, Shimla, District Shimla, Himachal Pradesh 171001, India</dd>
                    </div>
                </dl>
            </div>

            <form id="contactForm" class="contact-form" method="POST" action="{{ route('contact.enquiry.store') }}">
                @csrf
                <h2>Send a message</h2>

                <div>
                    <label for="contactName">Name</label>
                    <input type="text" id="contactName" name="name" autocomplete="name" maxlength="150" required>
                </div>
                <div>
                    <label for="contactMobile">Mobile number</label>
                    <input type="tel" id="contactMobile" name="mobile" autocomplete="tel" maxlength="20" required>
                </div>
                <div>
                    <label for="contactEmail">Email</label>
                    <input type="email" id="contactEmail" name="email" autocomplete="email" maxlength="255" required>
                </div>
                <div>
                    <label for="contactMessage">Message</label>
                    <textarea id="contactMessage" name="message" rows="5" maxlength="3000" required></textarea>
                </div>

                <button type="submit">Send message</button>
            </form>

        </div>

    </div>
</div>

@endsection

@push('styles')
@foreach(['product', 'home'] as $sheet)
<link rel="stylesheet" href="{{ asset("assets/frontend/css/{$sheet}.css") }}?v={{ filemtime(public_path("assets/frontend/css/{$sheet}.css")) }}">
@endforeach
@endpush

@push('scripts')
<script>
$('#contactForm').on('submit', function (event) {
    event.preventDefault();

    const form = $(this);
    const button = form.find('button[type="submit"]');

    button.prop('disabled', true).text('Sending...');

    $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: form.serialize()
    }).done(function (response) {
        showToast(response.success ? 'success' : 'error', response.message);

        if (response.success) {
            form[0].reset();
        }
    }).fail(function (xhr) {
        showToast('error', xhr.responseJSON?.message || 'Your message could not be sent. Please use WhatsApp.');
    }).always(function () {
        button.prop('disabled', false).text('Send message');
    });
});
</script>
@endpush
