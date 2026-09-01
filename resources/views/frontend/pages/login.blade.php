@extends('layouts.frontend.app')

@section('title', 'Login | Purusham Gold')

@section('content')

<div class="auth-section">

    <div class="container">

        <div class="auth-card">

            <div class="text-center mb-4">

                <small class="gold-text">
                    WELCOME BACK
                </small>

                <h1>
                    Login
                </h1>

            </div>


            <form id="loginForm">

                @csrf

                <div class="mb-3">

                    <label>
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           required>

                </div>


                <div class="mb-3">

                    <label>
                        Password
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           required>

                </div>


                <div class="d-flex justify-content-between
                            align-items-center mb-4">

                    <label class="remember-label">

                        <input type="checkbox"
                               name="remember"
                               value="1">

                        Remember me

                    </label>


                    <a href="{{ route('password.request') }}">
                        Forgot Password?
                    </a>

                </div>


                <button type="submit"
                        class="btn btn-gold w-100">

                    Login

                </button>

            </form>
            <div class="text-center my-4">

                    <span class="text-secondary">
                        OR
                    </span>

                </div>


                <a
                    href="{{ route('google.redirect') }}"
                    class="btn btn-outline-light w-100"
                >
                    Continue with Google
                </a>

            <div class="text-center mt-4">

                Don't have an account?

                <a href="{{ route('register') }}">
                    Create Account
                </a>

            </div>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>

$('#loginForm').on('submit', function (e) {

    e.preventDefault();

    const form = $(this);

    const button = form.find('button[type="submit"]');

    button.prop('disabled', true);

    $.ajax({

        url: "{{ route('login.store') }}",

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

            const message =
                xhr.responseJSON?.message ||
                'Unable to login.';

            showToast(
                'error',
                message
            );

        },

        complete: function () {

            button.prop('disabled', false);

        }

    });

});

</script>

@endpush