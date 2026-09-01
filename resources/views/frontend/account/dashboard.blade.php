@extends('layouts.frontend.app')

@section('title', 'My Account | Purusham Gold')

@section('content')

<div class="container py-5">

    <div class="mb-4">

        <small class="gold-text">
            MY ACCOUNT
        </small>

        <h1>
            Welcome, {{ auth()->user()->name }}
        </h1>

    </div>


    <div class="row g-4">

        <div class="col-md-4">

            <div class="account-card">

                <small>
                    PROFILE
                </small>

                <h4>
                    {{ auth()->user()->name }}
                </h4>

                <p>
                    {{ auth()->user()->email }}
                </p>

                <a href="{{ route('account.profile') }}">
                    Manage Profile →
                </a>

            </div>

        </div>


        <div class="col-md-4">

            <div class="account-card">

                <small>
                    ORDERS
                </small>

                <h4>
                    My Orders
                </h4>

                <a href="{{ route('account.orders') }}">
                    View Orders →
                </a>

            </div>

        </div>


        <div class="col-md-4">

            <div class="account-card">

                <small>
                    ACCOUNT
                </small>

                <h4>
                    Secure Account
                </h4>

                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                            class="btn btn-gold">
                        Logout
                    </button>

                </form>

            </div>

        </div>

        <div class="col-md-4">

            <div class="account-card">

                <small>
                    DELIVERY
                </small>

                <h4>
                    My Addresses
                </h4>

                <a href="{{ route('account.addresses') }}">
                    Manage Addresses →
                </a>

            </div>

        </div>

    </div>

</div>

@endsection