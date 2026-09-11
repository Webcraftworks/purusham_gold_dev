<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta name="csrf-token" content="{{ csrf_token() }}">
      <meta property="og:type" content="website">
      <meta property="og:title" content="Purusham Gold – Premium Herbal Wellness for Modern Men">
      <meta property="og:description" content="A premium herbal wellness formula crafted with traditionally used herbs to support everyday energy, stamina and vitality.">
      <meta property="og:url" content="https://purushamgold.com/">
      <meta property="og:image" content="https://purushamgold.com/assets/frontend/images/logo.png">
      <meta property="og:site_name" content="Purusham Gold">
      <link rel="icon" type="image/png" href="{{ asset('assets/frontend/images/favicon.png') }}">

    @php
        $seoSettings = \App\Models\Setting::whereIn('key', [
              'site_title', 'site_meta_description', 'site_meta_keywords',
              'site_og_title', 'site_og_description', 'site_og_image',
              'site_canonical_url', 'site_robots',
        ])->pluck('value', 'key');
        $seoTitle = trim($__env->yieldContent('title', $seoSettings->get('site_title', 'Purusham Gold')));
        $seoDescription = trim($__env->yieldContent('meta_description', $seoSettings->get('site_meta_description', 'Purusham Gold - Premium Ayurvedic Wellness')));
        $seoImage = trim($__env->yieldContent('og_image')) ?: $seoSettings->get('site_og_image');
    @endphp

    <title>{{ $seoTitle }} </title>

    <meta name="description" content="{{ $seoDescription }}">

    @if($seoSettings->get('site_meta_keywords') || $__env->yieldContent('meta_keywords'))
    <meta name="keywords" content="{{ trim($__env->yieldContent('meta_keywords', $seoSettings->get('site_meta_keywords'))) }}">
    @endif

    <meta name="robots" content="{{ trim($__env->yieldContent('robots', $seoSettings->get('site_robots', 'index,follow'))) }}">
    <link rel="canonical" href="{{ trim($__env->yieldContent('canonical_url', $seoSettings->get('site_canonical_url', url()->current()))) ?: url()->current() }}">
    <meta property="og:type" content="{{ $__env->yieldContent('og_type', 'website') }}">
    <meta property="og:title" content="{{ trim($__env->yieldContent('og_title', $seoSettings->get('site_og_title', $seoTitle))) }}">
    <meta property="og:description" content="{{ trim($__env->yieldContent('og_description', $seoSettings->get('site_og_description', $seoDescription))) }}">
    @if($seoImage)
    <meta property="og:image" content="{{ trim($seoImage) }}">
    @endif
    <meta name="google-site-verification" content="0GM7OH_Zn2UmjY1mTSQSxiuswNWzqyDMIT_R3SvaSeQ" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="{{ asset('assets/frontend/css/app.css') }}?v={{ filemtime(public_path('assets/frontend/css/app.css')) }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('styles')
</head>

<body class="{{ request()->routeIs('account.*') ? 'account-layout ' : '' }}{{ request()->routeIs('products.show') ? 'product-layout' : '' }}">

      @include('frontend.partials.announcement-bar')

    {{-- Header --}}
    @include('frontend.partials.header')
      @include('frontend.partials.product-enquiry-modal')


    {{-- Main Content --}}
    <main>

            @if(request()->routeIs('account.*'))
                  <div class="account-back-wrap">
                        <button type="button" class="account-back-button" id="accountBackButton">
                              <i class="bi bi-arrow-left"></i>
                              Back
                        </button>
                  </div>
            @endif

        @yield('content')

    </main>


    {{-- Footer --}}
    @include('frontend.partials.footer')


    {{-- Mobile Navigation --}}
    @include('frontend.partials.mobile-nav')


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

      <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js"></script>

    <script src="{{ asset('assets/frontend/js/app.js') }}"></script>
      <script src="{{ asset('assets/frontend/js/gsap-animations.js') }}?v={{ filemtime(public_path('assets/frontend/js/gsap-animations.js')) }}"></script>

      <script>
            (function () {
                  const menu = document.getElementById('mainNavbar');
                  if (!menu) return;

                  menu.addEventListener('show.bs.collapse', function () {
                        document.body.classList.add('mobile-menu-open');
                  });

                  menu.addEventListener('hide.bs.collapse', function () {
                        document.body.classList.remove('mobile-menu-open');
                  });
            })();
      </script>

      @if(request()->routeIs('account.*'))
            <script>
                  document.getElementById('accountBackButton').addEventListener('click', function () {
                        if (document.referrer.indexOf(window.location.origin) === 0) {
                              window.history.back();
                              return;
                        }

                        window.location.href = '{{ route('account.dashboard') }}';
                  });
            </script>
      @endif

    @stack('scripts')

      @if(auth()->check() && auth()->user()->google_id && blank(auth()->user()->mobile))
            <script>
                  document.addEventListener('DOMContentLoaded', function () {
                        Swal.fire({
                              customClass: {
                                    popup: 'pg-phone-popup'
                              },
                              title: 'Add your phone number',
                              text: 'Please add your phone number to continue using Purusham Gold.',
                              input: 'tel',
                              inputLabel: 'Phone number',
                              inputPlaceholder: 'Enter your phone number',
                              inputAttributes: {
                                    maxlength: 20,
                                    autocomplete: 'tel'
                              },
                              showCancelButton: false,
                              allowOutsideClick: false,
                              allowEscapeKey: false,
                              confirmButtonText: 'Update & Continue',
                              confirmButtonColor: '#d4a43c',
                              inputValidator: function (value) {
                                    if (!value || !/^[0-9+()\-\s]{7,20}$/.test(value)) {
                                          return 'Please enter a valid phone number.';
                                    }
                              },
                              preConfirm: function (mobile) {
                                    return fetch('{{ route('account.mobile.update') }}', {
                                          method: 'POST',
                                          headers: {
                                                'Content-Type': 'application/json',
                                                'Accept': 'application/json',
                                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                          },
                                          body: JSON.stringify({ mobile: mobile })
                                    }).then(function (response) {
                                          if (!response.ok) {
                                                throw new Error('Unable to update phone number.');
                                          }

                                          return response.json();
                                    }).catch(function (error) {
                                          Swal.showValidationMessage(error.message);
                                    });
                              }
                        }).then(function (result) {
                              if (result.isConfirmed) {
                                    window.location.reload();
                              }
                        });
                  });
            </script>
      @endif

</body>

</html>
