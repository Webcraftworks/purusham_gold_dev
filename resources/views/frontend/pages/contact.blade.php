@extends('layouts.frontend.app')

@section('title', 'Contact Us | Purusham Gold')

@section('content')

<section class="page-hero">

    <div class="container text-center">

        <span class="gold-label">
            GET IN TOUCH
        </span>

        <h1 class="mt-2">
            Contact <span>Purusham Gold</span>
        </h1>

        <p>
            Have a question about an order or product? We're here to help.
        </p>

    </div>

</section>

<section class="py-5">

    <div class="container">

        <div class="row g-4">

            <div class="col-lg-5">

                <div class="contact-card">

                    <span class="gold-label">
                        CONTACT INFORMATION
                    </span>

                    <h2 class="mt-2">
                        We're Here To Help
                    </h2>

                    {{-- ACTUAL BUSINESS DETAILS YAHAN LAGENGE --}}

                    <div class="contact-item">
                        <strong>Phone</strong>
                        <p>YOUR PHONE NUMBER</p>
                    </div>

                    <div class="contact-item">
                        <strong>WhatsApp</strong>
                        <p>YOUR WHATSAPP NUMBER</p>
                    </div>

                    <div class="contact-item">
                        <strong>Email</strong>
                        <p>YOUR EMAIL ADDRESS</p>
                    </div>

                    <div class="contact-item">
                        <strong>Address</strong>
                        <p>
                            YOUR COMPLETE BUSINESS ADDRESS
                        </p>
                    </div>

                </div>

            </div>

            <div class="col-lg-7">

                <div class="contact-card">

                    <span class="gold-label">
                        SEND US A MESSAGE
                    </span>

                    <h2 class="mt-2">
                        How Can We Help?
                    </h2>

                    <form
                        id="contactForm"
                        method="POST"
                        action="{{ route('contact.enquiry.store') }}"
                    >

                        @csrf

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label>
                                    Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    placeholder="Your Name"
                                    required
                                >

                            </div>

                            <div class="col-md-6">

                                <label>
                                    Mobile
                                </label>

                                <input
                                    type="text"
                                    name="mobile"
                                    class="form-control"
                                    placeholder="Mobile Number"
                                    required
                                >

                            </div>

                            <div class="col-12">

                                <label>
                                    Subject
                                </label>

                                <input
                                    type="text"
                                    name="subject"
                                    class="form-control"
                                    placeholder="What can we help with?"
                                >

                            </div>

                            <div class="col-12">

                                <label>
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Email Address"
                                    required
                                >

                            </div>

                            <div class="col-12">

                                <label>
                                    Message
                                </label>

                                <textarea
                                    name="message"
                                    rows="5"
                                    class="form-control"
                                    placeholder="How can we help?"
                                    required
                                ></textarea>

                            </div>

                            <div class="col-12">

                                <button
                                    type="submit"
                                    class="btn btn-gold"
                                >
                                    Send Enquiry
                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection

@push('scripts')
<script>
$('#contactForm').on('submit', function (e) {
    e.preventDefault();

    const form = $(this);
    const button = form.find('button[type="submit"]');

    button.prop('disabled', true).html(
        '<span class="spinner-border spinner-border-sm me-2"></span> Sending...'
    );

    $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: form.serialize(),
        success: function (response) {
            if (response.success) {
                showToast('success', response.message);
                form[0].reset();
            }
        },
        error: function (xhr) {
            showToast('error', xhr.responseJSON?.message || 'Unable to send enquiry.');
        },
        complete: function () {
            button.prop('disabled', false).html('Send Enquiry');
        }
    });
});
</script>
@endpush
