<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('assets/frontend/images/favicon.png') }}">

    <title>
        @yield('title', 'Admin Panel | Purusham Gold')
    </title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

        <link rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <link rel="stylesheet"
            href="{{ asset('assets/admin/css/app.css') }}?v={{ filemtime(public_path('assets/admin/css/app.css')) }}">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @stack('styles')

</head>

<body class="admin-body">

<div class="admin-wrapper">


    {{-- Sidebar --}}
    @include('admin.partials.sidebar')


    <div class="admin-content-wrapper">


        {{-- Topbar --}}
        @include('admin.partials.topbar')


        {{-- Page Content --}}
        <main class="admin-content">

            @yield('content')

        </main>


    </div>

</div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script src="{{ asset('assets/admin/js/app.js') }}"></script>

@stack('scripts')

</body>

</html>
