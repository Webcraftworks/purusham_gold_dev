@extends('layouts.frontend.app')

@section('title', 'About Us | Purusham Gold')

@section('content')

<!-- Page Hero -->
<section class="page-hero">
    <div class="container text-center">

        <span class="gold-label">
            ABOUT PURUSHAM GOLD
        </span>

        <h1 class="mt-2">
            Natural Wellness.
            <span>Traditional Strength.</span>
        </h1>

        <p>
            Discover thoughtfully formulated Ayurvedic wellness products
            inspired by traditional Indian herbs and ingredients.
        </p>

    </div>
</section>


<!-- About Content -->
<section class="py-5">
    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <span class="gold-label">
                    WHO WE ARE
                </span>

                <h2 class="section-title mt-2">
                    Welcome to Purusham Gold
                </h2>

                <p>
                    Purusham Gold is a men's wellness brand focused on
                    bringing traditional Ayurvedic herbs and carefully
                    selected natural ingredients into modern everyday
                    wellness.
                </p>

                <p>
                    Our products are inspired by the traditional use of
                    herbs such as Ashwagandha, Safed Musli and other
                    Ayurvedic ingredients that have long been valued in
                    Indian wellness traditions.
                </p>

                <p>
                    We believe wellness should be simple, trustworthy and
                    convenient. That's why we focus on thoughtfully
                    presented products, quality ingredients and a smooth
                    customer experience from browsing to delivery.
                </p>

            </div>


            <div class="col-lg-6">

                <div class="about-highlight">

                    <div>
                        <strong>Ayurvedic</strong>
                        <span>Inspired Wellness</span>
                    </div>

                    <div>
                        <strong>Natural</strong>
                        <span>Selected Ingredients</span>
                    </div>

                    <div>
                        <strong>Trusted</strong>
                        <span>Customer Experience</span>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>


<!-- Our Approach -->
<section class="py-5 about-values">

    <div class="container">

        <div class="text-center mb-5">

            <span class="gold-label">
                OUR APPROACH
            </span>

            <h2 class="section-title mt-2">
                Wellness Inspired by Tradition
            </h2>

            <p class="mx-auto" style="max-width: 700px;">
                We combine the heritage of Ayurvedic ingredients with
                the convenience expected from a modern wellness brand.
            </p>

        </div>


        <div class="row g-4">

            <div class="col-md-4">

                <div class="info-card">

                    <h3>
                        Traditional Ingredients
                    </h3>

                    <p>
                        We work around traditionally valued Ayurvedic
                        ingredients such as Ashwagandha and Safed Musli,
                        selected for men's wellness-focused formulations.
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="info-card">

                    <h3>
                        Quality Focus
                    </h3>

                    <p>
                        We aim to maintain a consistent focus on product
                        quality, presentation and a reliable purchasing
                        experience for our customers.
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="info-card">

                    <h3>
                        Customer First
                    </h3>

                    <p>
                        From product selection and secure checkout to
                        order updates and delivery, we keep the customer
                        experience at the centre of our platform.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- Product Focus -->
<section class="py-5">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-9 text-center">

                <span class="gold-label">
                    OUR WELLNESS FOCUS
                </span>

                <h2 class="section-title mt-2">
                    Supporting Your Everyday Wellness Journey
                </h2>

                <p>
                    Purusham Gold is built around men's wellness products
                    inspired by Ayurvedic traditions. Our range may include
                    products featuring ingredients such as Ashwagandha,
                    Safed Musli and other traditionally used herbs.
                </p>

                <p>
                    Product information, ingredients and usage instructions
                    are provided with each product so customers can make
                    informed choices according to their individual needs.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- Closing CTA -->
<section class="py-5 about-values">

    <div class="container text-center">

        <span class="gold-label">
            PURUSHAM GOLD
        </span>

        <h2 class="section-title mt-2">
            Make Wellness Part of Your Routine
        </h2>

        <p class="mx-auto" style="max-width: 650px;">
            Explore our Ayurvedic-inspired men's wellness collection
            and find products that fit your everyday routine.
        </p>

        <a
            href="{{ route('products.index') }}"
            class="btn btn-gold mt-3"
        >
            Explore Products
        </a>

    </div>

</section>

@endsection
