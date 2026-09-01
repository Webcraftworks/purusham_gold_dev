@extends('layouts.frontend.app')

@section('title', 'Create Account | Purusham Gold')

@section('content')

<div class="auth-section">

    <div class="container">

        <div class="auth-card">

            <div class="text-center mb-4">

                <small class="gold-text">
                    PURUSHAM GOLD
                </small>

                <h1>
                    Create Account
                </h1>

            </div>


            <form id="registerForm">

                @csrf


                <div class="mb-3">

                    <label>
                        Full Name
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           required>

                </div>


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
                        Mobile Number
                    </label>

                    <input type="text"
                           name="mobile"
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


                <div class="mb-4">

                    <label>
                        Confirm Password
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           required>

                </div>


                <button type="submit"
                        class="btn btn-gold w-100">

                    Create Account

                </button>

            </form>


            <div class="text-center mt-4">

                Already have an account?

                <a href="{{ route('login') }}">
                    Login
                </a>

            </div>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>

$('#registerForm').on('submit', function (e) {

    e.preventDefault();

    const form = $(this);

    const button =
        form.find('button[type="submit"]');

    button.prop('disabled', true);

    $.ajax({

        url: "{{ route('register.store') }}",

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
                'Unable to create account.';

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