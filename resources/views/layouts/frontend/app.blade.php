<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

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

    <title>
            {{ $seoTitle }}
    </title>

    <meta name="description"
              content="{{ $seoDescription }}">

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

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="{{ asset('assets/frontend/css/app.css') }}">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
          <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @stack('styles')

</head>

<body>

      @include('frontend.partials.announcement-bar')

    {{-- Header --}}
    @include('frontend.partials.header')


    {{-- Main Content --}}
    <main>

        @yield('content')

    </main>


    {{-- Footer --}}
    @include('frontend.partials.footer')


    {{-- Mobile Navigation --}}
    @include('frontend.partials.mobile-nav')


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script src="{{ asset('assets/frontend/js/app.js') }}"></script>

    @stack('scripts')

</body>

</html>
