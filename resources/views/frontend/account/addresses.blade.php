@extends('layouts.frontend.app')

@section('title', 'My Addresses | Purusham Gold')

@section('content')

<div class="container py-5">

    <div class="d-flex justify-content-between
                align-items-center mb-4">

        <div>

            <small class="gold-text">
                ACCOUNT
            </small>

            <h1>
                My Addresses
            </h1>

        </div>

        <button
            class="btn btn-gold"
            data-bs-toggle="modal"
            data-bs-target="#addressModal"
        >
            Add Address
        </button>

    </div>


    <div
        id="addressList"
        class="row g-4"
    >

        @forelse($addresses as $address)

            <div
                class="col-md-6"
                id="address-{{ $address->id }}"
            >

                <div class="account-card">

                    @if($address->is_default)

                        <span class="badge bg-warning text-dark mb-3">
                            Default
                        </span>

                    @endif

                    <h5>
                        {{ $address->name }}
                    </h5>

                    <p class="mb-1">
                        {{ $address->mobile }}
                    </p>

                    <p class="text-secondary mb-3">

                        {{ $address->address }}

                        @if($address->landmark)
                            , {{ $address->landmark }}
                        @endif

                        <br>

                        {{ $address->city }},
                        {{ $address->state }}
                        - {{ $address->pincode }}

                    </p>


                    <div class="d-flex gap-2">

                        @if(!$address->is_default)

                            <button
                                class="btn btn-sm btn-outline-light"
                                onclick="setDefaultAddress({{ $address->id }})"
                            >
                                Set Default
                            </button>

                        @endif


                        <button
                            class="btn btn-sm btn-outline-danger"
                            onclick="deleteAddress({{ $address->id }})"
                        >
                            Delete
                        </button>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="account-card">

                    <p class="mb-0 text-secondary">
                        No saved addresses yet.
                    </p>

                </div>

            </div>

        @endforelse

    </div>

</div>


{{-- Address Modal --}}

<div
    class="modal fade"
    id="addressModal"
    tabindex="-1"
>

    <div class="modal-dialog modal-lg">

        <div class="modal-content bg-dark text-light">

            <form id="addressForm">

                @csrf

                <div class="modal-header">

                    <h5 class="modal-title">
                        Add Address
                    </h5>

                    <button
                        type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                    ></button>

                </div>


                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">
                                Name
                            </label>

                            <input
                                name="name"
                                class="form-control"
                                required
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Mobile
                            </label>

                            <input
                                name="mobile"
                                class="form-control"
                                required
                            >

                        </div>


                        <div class="col-12">

                            <label class="form-label">
                                Address
                            </label>

                            <textarea
                                name="address"
                                class="form-control"
                                rows="3"
                                required
                            ></textarea>

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Landmark
                            </label>

                            <input
                                name="landmark"
                                class="form-control"
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                City
                            </label>

                            <input
                                name="city"
                                class="form-control"
                                required
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                State
                            </label>

                            <input
                                name="state"
                                class="form-control"
                                required
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Pincode
                            </label>

                            <input
                                name="pincode"
                                class="form-control"
                                required
                            >

                        </div>

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="btn btn-gold"
                    >
                        Save Address
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>

$('#addressForm').on('submit', function (e) {

    e.preventDefault();

    const form = $(this);

    $.ajax({

        url: "{{ route('account.addresses.store') }}",

        type: "POST",

        data: form.serialize(),

        success: function (response) {

            showToast(
                'success',
                response.message
            );

            location.reload();

        },

        error: function (xhr) {

            showToast(
                'error',
                xhr.responseJSON?.message ||
                'Unable to save address.'
            );

        }

    });

});


function deleteAddress(id)
{
    $.ajax({

        url: `/account/addresses/${id}`,

        type: 'DELETE',

        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },

        success: function (response) {

            $(`#address-${id}`).remove();

            showToast(
                'success',
                response.message
            );

        },

        error: function () {

            showToast(
                'error',
                'Unable to delete address.'
            );

        }

    });
}


function setDefaultAddress(id)
{
    $.ajax({

        url: `/account/addresses/${id}/default`,

        type: 'POST',

        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },

        success: function (response) {

            showToast(
                'success',
                response.message
            );

            location.reload();

        },

        error: function () {

            showToast(
                'error',
                'Unable to update default address.'
            );

        }

    });
}

</script>

@endpush