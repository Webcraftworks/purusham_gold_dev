@extends('layouts.frontend.app')

@section('title', 'Reset Password | Purusham Gold')

@section('content')

<div class="auth-section">

    <div class="container">

        <div class="auth-card">

            <div class="text-center mb-4">

                <small class="gold-text">
                    ACCOUNT RECOVERY
                </small>

                <h1>
                    Reset Password
                </h1>

            </div>


            <form id="resetPasswordForm">

                @csrf

                <input
                    type="hidden"
                    name="token"
                    value="{{ $token }}"
                >


                <div class="mb-3">

                    <label>
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ $email }}"
                        class="form-control"
                        required
                    >

                </div>


                <div class="mb-3">

                    <label>
                        New Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required
                    >

                </div>


                <div class="mb-4">

                    <label>
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="btn btn-gold w-100"
                >
                    Reset Password
                </button>

            </form>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>

$('#resetPasswordForm').on('submit', function (e) {

    e.preventDefault();

    const form = $(this);

    const button = form.find('button');

    button.prop('disabled', true);

    $.ajax({

        url: "{{ route('password.update') }}",

        type: "POST",

        data: form.serialize(),

        success: function (response) {

            showToast(
                'success',
                response.message
            );

            setTimeout(function () {

                window.location.href =
                    response.redirect;

            }, 1000);

        },

        error: function (xhr) {

            showToast(
                'error',
                xhr.responseJSON?.message ||
                'Unable to reset password.'
            );

        },

        complete: function () {

            button.prop('disabled', false);

        }

    });

});

</script>

@endpush