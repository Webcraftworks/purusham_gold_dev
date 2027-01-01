@extends('layouts.frontend.app')

@section('title', __('Discover Purusham Gold'))
@section('meta_description', __('Discover Purusham Gold and request more information from our team.'))

@section('content')

<div class="pdp home">

    <div class="home-hero">
        <div class="container">
            <div class="home-hero-text">
                <h1>{{ __('Crafted for your daily wellness') }}</h1>
                <p>{{ __('Traditional Indian herbs for men who want energy, strength and vitality in a simple routine.') }}</p>
                <div class="home-actions">
                    <a href="#campaign-lead" class="btn btn-gold btn-lg">{{ __('Get a call back') }}</a>
                    <a href="{{ route('products.index') }}" class="home-link">{{ __('See products') }} <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>

            @if($photo)
                <div class="pdp-gallery">
                    <div class="carousel-inner">
                        <img src="{{ asset('storage/' . ltrim($photo, '/')) }}" alt="{{ $product->name }}" class="pdp-photo">
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="home-part">
        <div class="container about-split">
            <h2>{{ __('Why Purusham Gold') }}</h2>
            <dl class="pdp-points">
                <div>
                    <dt>{{ __('Supports stamina') }}</dt>
                    <dd>{{ __('Made to support everyday energy and strength.') }}</dd>
                </div>
                <div>
                    <dt>{{ __('Herbal blend') }}</dt>
                    <dd>{{ __('Made with traditionally used herbs.') }}</dd>
                </div>
                <div>
                    <dt>{{ __('Easy to follow') }}</dt>
                    <dd>{{ __('One simple serving fits into your day.') }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="home-part" id="campaign-lead">
        <div class="container contact-grid">
            <div>
                <h2>{{ __('Get a call back') }}</h2>
                <p class="campaign-lead-text">{{ __('Leave your number and our team will contact you. Want an answer now? Message us on WhatsApp.') }}</p>
                <a href="{{ \App\Support\WhatsAppOrder::url('Hi Purusham Gold, I have a question.') }}" target="_blank" rel="noopener" class="btn btn-whatsapp btn-lg">
                    <i class="bi bi-whatsapp"></i> {{ __('Chat on WhatsApp') }}
                </a>
            </div>

            <form id="campaignLeadForm" class="contact-form" method="POST" action="{{ route('campaign.enquiry.store') }}">
                @csrf
                <div>
                    <label for="campaignName">{{ __('Name') }}</label>
                    <input id="campaignName" name="name" type="text" autocomplete="name" maxlength="150" required>
                </div>
                <div>
                    <label for="campaignMobile">{{ __('10-digit mobile number') }}</label>
                    <input id="campaignMobile" name="mobile" type="tel" inputmode="numeric" autocomplete="tel-national" pattern="[0-9]{10}" maxlength="10" required>
                </div>
                <div>
                    <label for="campaignEmail">{{ __('Email (optional)') }}</label>
                    <input id="campaignEmail" name="email" type="email" autocomplete="email" maxlength="255">
                </div>
                <button type="submit">{{ __('Request a call') }}</button>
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
$('#campaignLeadForm').on('submit', function (event) {
    event.preventDefault();

    const form = $(this);
    const button = form.find('button[type="submit"]');

    button.prop('disabled', true).text(@json(__('Sending...')));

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
        showToast('error', xhr.responseJSON?.message || @json(__('Your message could not be sent. Please use WhatsApp.')));
    }).always(function () {
        button.prop('disabled', false).text(@json(__('Request a call')));
    });
});
</script>
@endpush
