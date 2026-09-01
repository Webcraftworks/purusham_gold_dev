@extends('layouts.frontend.app')

@section('title', 'Forgot Password | Purusham Gold')

@section('content')

<div class="auth-section">

    <div class="container">

        <div class="auth-card">

            <div class="text-center mb-4">

                <small class="gold-text">
                    ACCOUNT RECOVERY
                </small>

                <h1>
                    Forgot Password?
                </h1>

                <p class="text-secondary">
                    Enter your email and we'll send you
                    a password reset link.
                </p>

            </div>


            <form id="forgotPasswordForm">

                @csrf

                <div class="mb-4">

                    <label>
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="btn btn-gold w-100"
                >
                    Send Reset Link
                </button>

            </form>


            <div class="text-center mt-4">

                <a href="{{ route('login') }}">
                    ← Back to Login
                </a>

            </div>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>

$('#forgotPasswordForm').on('submit', function (e) {

    e.preventDefault();

    const form = $(this);

    const button = form.find('button');

    button.prop('disabled', true);

    $.ajax({

        url: "{{ route('password.email') }}",

        type: "POST",

        data: form.serialize(),

        success: function (response) {

            showToast(
                'success',
                response.message
            );

            form[0].reset();

        },

        error: function (xhr) {

            showToast(
                'error',
                xhr.responseJSON?.message ||
                'Unable to send reset link.'
            );

        },

        complete: function () {

            button.prop('disabled', false);

        }

    });

});

</script>

@endpush