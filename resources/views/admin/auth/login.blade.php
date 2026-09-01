@extends('layouts.admin.app')

@section('title', 'Admin Login | Purusham Gold')

@section('content')

<div class="admin-auth">

    <div class="admin-auth-card">

        <div class="text-center mb-4">

            <h1>
                Purusham Gold
            </h1>

            <p>
                Admin Panel
            </p>

        </div>


        <form id="adminLoginForm">

            @csrf

            <div class="mb-3">

                <label class="form-label">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    required
                    autocomplete="email"
                >

            </div>


            <div class="mb-3">

                <label class="form-label">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                    autocomplete="current-password"
                >

            </div>


            <div class="mb-4">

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


            <button
                type="submit"
                class="btn btn-gold w-100"
            >
                Login
            </button>

        </form>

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

    button.prop('disabled', true);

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

            button.prop('disabled', false);

        }

    });

});

</script>

@endpush