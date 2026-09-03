@extends('layouts.admin.auth')

@section('title', 'Admin Login | Purusham Gold')

@section('content')

<div class="admin-auth">

    <div class="admin-auth-shell">
        <div class="admin-auth-brand-panel">
            <a href="{{ route('home') }}" class="admin-auth-logo">
                <img src="{{ asset('assets/frontend/images/horizontel.png') }}"
                     alt="Purusham Gold"
                     class="admin-auth-logo-image">
            </a>

            <div class="admin-auth-brand-copy">
                <span class="admin-auth-kicker">CONTROL CENTRE</span>
                <h1>Everything your store needs, in one place.</h1>
                <p>Manage products, orders, content and customer relationships with clarity.</p>
            </div>

            <div class="admin-auth-brand-mark" aria-hidden="true">
                <span>PG</span>
            </div>
        </div>

        <div class="admin-auth-card">
            <div class="admin-auth-heading">
                <span class="admin-auth-mobile-kicker">PURUSHAM GOLD ADMIN</span>
                <h2>Welcome back</h2>
                <p>Sign in to continue to your dashboard.</p>
            </div>

            <form id="adminLoginForm">

            @csrf

            <div class="mb-3">

                <label class="form-label" for="adminEmail">Email address</label>

                <input
                    id="adminEmail"
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="you@company.com"
                    required
                    autocomplete="email"
                >

            </div>


            <div class="mb-3">

                <label class="form-label" for="adminPassword">Password</label>

                <div class="admin-password-field">
                    <input
                        id="adminPassword"
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >
                    <button type="button" class="admin-password-toggle" id="toggleAdminPassword" aria-label="Show password" title="Show password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>

            </div>


            <div class="admin-auth-options mb-4">

                <label class="d-flex gap-2 align-items-center">

                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                    >

                    <span>
                        Remember me
                    </span>

                </label>

            </div>


            <button type="submit" class="btn btn-gold w-100" id="adminLoginButton">
                <span>Sign in to dashboard</span>
                <i class="bi bi-arrow-right"></i>
            </button>

            </form>

            <div class="admin-auth-footer">
                <i class="bi bi-shield-check"></i>
                Secure administrator access
            </div>

        </div>
    </div>

</div>

@endsection


@push('scripts')

<script>

$('#adminLoginForm').on('submit', function (e) {

    e.preventDefault();

    const form = $(this);

    const button =
        form.find('button[type="submit"]');

    button.prop('disabled', true).html(
        '<span class="spinner-border spinner-border-sm me-2"></span> Signing in...'
    );

    $.ajax({

        url: "{{ route('admin.login.store') }}",

        type: "POST",

        data: form.serialize(),

        success: function (response) {

            if (response.success) {

                showToast(
                    'success',
                    response.message
                );

                window.location.href =
                    response.redirect;
            }

        },

        error: function (xhr) {

            showToast(
                'error',
                xhr.responseJSON?.message ||
                'Unable to login.'
            );

        },

        complete: function () {

            button.prop('disabled', false).html(
                '<span>Sign in to dashboard</span><i class="bi bi-arrow-right"></i>'
            );

        }

    });

});

$('#toggleAdminPassword').on('click', function () {
    const password = $('#adminPassword');
    const icon = $(this).find('i');
    const showing = password.attr('type') === 'text';

    password.attr('type', showing ? 'password' : 'text');
    icon.toggleClass('bi-eye bi-eye-slash');
    $(this).attr('aria-label', showing ? 'Show password' : 'Hide password');
    $(this).attr('title', showing ? 'Show password' : 'Hide password');
});

</script>

@endpush
