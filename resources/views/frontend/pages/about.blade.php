@extends('layouts.frontend.app')

@section('title', 'About Us | Purusham Gold')

@section('content')

<section class="pg-about-page">

    {{-- =====================================================
         HERO
         ===================================================== --}}

    <section class="pg-about-hero">
        <div class="container">
            <div class="pg-about-hero-inner">

                <span class="pg-about-kicker">
                    ABOUT PURUSHAM GOLD
                </span>

                <h1>
                    Wellness Inspired By
                    <span>Tradition.</span>
                </h1>

                <p>
                    Thoughtfully presented men's wellness products made with
                    traditionally used Indian herbs for everyday wellness.
                </p>

            </div>
        </div>
    </section>


    {{-- =====================================================
         INTRO
         ===================================================== --}}

    <section class="pg-about-intro">
        <div class="container">

            <div class="pg-about-intro-grid">

                {{-- LEFT --}}
                <div class="pg-about-intro-content">

                    <span class="pg-about-label">
                        WHO WE ARE
                    </span>

                    <h2>
                        Welcome to
                        <span>Purusham Gold</span>
                    </h2>

                    <p>
                        Purusham Gold is a men's wellness brand focused on
                        bringing traditionally used Indian herbs and natural
                        ingredients into modern everyday wellness.
                    </p>

                    <p>
                        Our products may feature traditionally used herbs and
                        natural ingredients such as Ashwagandha, Safed Musli
                        and other selected ingredients depending on the product.
                    </p>

                    <p>
                        We believe wellness should feel simple, trustworthy
                        and convenient. From discovering a product to
                        placing an order and receiving it, we focus on
                        creating a smooth customer experience.
                    </p>

                </div>


                {{-- RIGHT --}}
                <div class="pg-about-brand-card">

                   <div class="pg-about-brand-symbol">
                        <img
                            src="{{ asset('assets/frontend/images/favicon.png') }}"
                            alt="Purusham Gold"
                        >
                    </div>

                    <span>
                        PURUSHAM GOLD
                    </span>

                    <strong>
                        MEN'S WELLNESS
                    </strong>

                    <div class="pg-about-brand-line">
                        <i class="bi bi-stars"></i>
                    </div>

                    <p>
                        Tradition meets modern
                        everyday wellness.
                    </p>

                </div>

            </div>

        </div>
    </section>


    {{-- =====================================================
         VALUES
         ===================================================== --}}

    <section class="pg-about-values">
        <div class="container">

            <div class="pg-about-section-heading">

                <span>
                    WHAT WE STAND FOR
                </span>

                <h2>
                    Our Approach
                </h2>

                <p>
                    A simple philosophy built around thoughtful products,
                    quality and customer experience.
                </p>

            </div>


            <div class="row g-3">

                {{-- CARD 1 --}}
                <div class="col-md-4">

                    <div class="pg-about-value-card">

                        <div class="pg-about-value-icon">
                            <i class="bi bi-star-fill"></i>
                        </div>

                        <span>
                            01
                        </span>

                        <h3>
                            Traditional Inspiration
                        </h3>

                        <p>
                            Our product approach is inspired by traditionally
                            used Indian herbs and natural ingredients valued
                            in traditional wellness practices.
                        </p>

                    </div>

                </div>


                {{-- CARD 2 --}}
                <div class="col-md-4">

                    <div class="pg-about-value-card">

                        <div class="pg-about-value-icon">
                            <i class="bi bi-gem"></i>
                        </div>

                        <span>
                            02
                        </span>

                        <h3>
                            Quality Focus
                        </h3>

                        <p>
                            We focus on thoughtful product presentation,
                            clear information and a consistent purchasing
                            experience.
                        </p>

                    </div>

                </div>


                {{-- CARD 3 --}}
                <div class="col-md-4">

                    <div class="pg-about-value-card">

                        <div class="pg-about-value-icon">
                            <i class="bi bi-person-check"></i>
                        </div>

                        <span>
                            03
                        </span>

                        <h3>
                            Customer First
                        </h3>

                        <p>
                            From product discovery and WhatsApp ordering to order
                            updates and delivery, we keep the customer
                            experience at the centre.
                        </p>

                    </div>

                </div>

            </div>

        </div>
    </section>


    {{-- =====================================================
         WELLNESS FOCUS
         ===================================================== --}}

    <section class="pg-about-focus">
        <div class="container">

            <div class="pg-about-focus-grid">

                <div class="pg-about-focus-side">

                    <span>
                        OUR WELLNESS FOCUS
                    </span>

                    <h2>
                        Made For Your
                        <strong>Everyday Routine.</strong>
                    </h2>

                </div>


                <div class="pg-about-focus-content">

                    <p>
                        Purusham Gold is built around men's wellness
                        products inspired by traditional Indian herbs
                        and natural wellness practices.
                    </p>

                    <p>
                        Our range may include products featuring ingredients
                        such as Ashwagandha, Safed Musli and other selected
                        ingredients depending on the formulation.
                    </p>

                    <p>
                        Product-specific ingredients, usage instructions,
                        quantity and other relevant information are provided
                        on the respective product page and product packaging.
                    </p>

                </div>

            </div>

        </div>
    </section>


    {{-- =====================================================
         SIMPLE PROMISE
         ===================================================== --}}

    <section class="pg-about-promise">
        <div class="container">

            <div class="pg-about-promise-grid">

                <div class="pg-about-promise-card">

                    <i class="bi bi-info-circle"></i>

                    <div>

                        <strong>
                            CLEAR INFORMATION
                        </strong>

                        <span>
                            Product details and usage information
                            are provided clearly.
                        </span>

                    </div>

                </div>


                <div class="pg-about-promise-card">

                    <i class="bi bi-shield-check"></i>

                    <div>

                        <strong>
                            SECURE SHOPPING
                        </strong>

                        <span>
                            A simple and secure online ordering
                            experience.
                        </span>

                    </div>

                </div>


                <div class="pg-about-promise-card">

                    <i class="bi bi-truck"></i>

                    <div>

                        <strong>
                            RELIABLE DELIVERY
                        </strong>

                        <span>
                            Order updates and shipment tracking
                            where available.
                        </span>

                    </div>

                </div>

            </div>

        </div>
    </section>


    {{-- =====================================================
         CTA
         ===================================================== --}}

    <section class="pg-about-cta">
        <div class="container">

            <div class="pg-about-cta-inner">

                <div>

                    <span>
                        PURUSHAM GOLD
                    </span>

                    <h2>
                        Make Wellness Part of Your Routine
                    </h2>

                    <p>
                        Explore our men's wellness collection and discover
                        products inspired by traditional Indian herbs and
                        natural wellness practices.
                    </p>

                </div>

                <a
                    href="{{ route('products.index') }}"
                    class="pg-about-cta-btn"
                >
                    EXPLORE PRODUCTS
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

        </div>
    </section>

</section>


<style>

/* =========================================================
   PURUSHAM GOLD — ABOUT PAGE
   ========================================================= */

.pg-about-page {
    background: #050505;
    color: #eeeeee;
}


/* =========================================================
   HERO
   ========================================================= */

.pg-about-hero {
    padding: 72px 0 62px;
    background:
        radial-gradient(
            circle at 50% 0%,
            rgba(212,175,55,.09),
            transparent 48%
        ),
        #050505;
    border-bottom: 1px solid rgba(212,175,55,.14);
}

.pg-about-hero-inner {
    max-width: 800px;
    margin: 0 auto;
    text-align: center;
}

.pg-about-kicker {
    display: inline-block;
    margin-bottom: 12px;
    color: #d4af37;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: .20em;
}

.pg-about-hero h1 {
    margin: 0;
    color: #eeeeee;
    font-size: clamp(40px, 5vw, 64px);
    line-height: 1.02;
    font-weight: 900;
    letter-spacing: -.045em;
}

.pg-about-hero h1 span {
    color: #f0cf70;
}

.pg-about-hero p {
    max-width: 600px;
    margin: 16px auto 0;
    color: #999999;
    font-size: 14px;
    line-height: 1.75;
}


/* =========================================================
   INTRO
   ========================================================= */

.pg-about-intro {
    padding: 82px 0;
}

.pg-about-intro-grid {
    display: grid;
    grid-template-columns: 1.15fr .85fr;
    gap: 70px;
    align-items: center;
}

.pg-about-label {
    display: block;
    margin-bottom: 9px;
    color: #d4af37;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: .18em;
}

.pg-about-intro-content h2 {
    margin: 0 0 20px;
    color: #eeeeee;
    font-size: 35px;
    line-height: 1.15;
    font-weight: 800;
    letter-spacing: -.03em;
}

.pg-about-intro-content h2 span {
    color: #f0cf70;
}

.pg-about-intro-content p {
    max-width: 680px;
    margin: 0 0 15px;
    color: #999999;
    font-size: 13px;
    line-height: 1.85;
}


/* =========================================================
   BRAND CARD
   ========================================================= */

.pg-about-brand-card {
    min-height: 330px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 35px;
    text-align: center;
    background:
        radial-gradient(
            circle at center,
            rgba(212,175,55,.07),
            transparent 55%
        ),
        #090909;
    border: 1px solid rgba(212,175,55,.20);
    border-radius: 8px;
}

.pg-about-brand-symbol {
    width: 150px;
    height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
    border: 1px solid rgba(212,175,55,.50);
    border-radius: 50%;
    background: #050505;
    box-shadow:
        0 0 0 8px rgba(212,175,55,.035),
        0 0 35px rgba(212,175,55,.08);
    overflow: hidden;
}

.pg-about-brand-symbol img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
    padding: 5px;
    filter: drop-shadow(0 0 12px rgba(212,175,55,.16));
}

.pg-about-brand-card > span {
    color: #f0cf70;
    font-size: 15px;
    font-weight: 900;
    letter-spacing: .10em;
}

.pg-about-brand-card > strong {
    margin-top: 5px;
    color: #777777;
    font-size: 8px;
    letter-spacing: .18em;
}

.pg-about-brand-line {
    width: 100px;
    height: 1px;
    position: relative;
    margin: 18px 0;
    background: rgba(212,175,55,.22);
    text-align: center;
}

.pg-about-brand-line i {
    position: relative;
    top: -8px;
    padding: 0 9px;
    color: #d4af37;
    background: #090909;
    font-size: 11px;
}

.pg-about-brand-card p {
    max-width: 230px;
    margin: 0;
    color: #888888;
    font-size: 10px;
    line-height: 1.7;
}


/* =========================================================
   VALUES
   ========================================================= */

.pg-about-values {
    padding: 78px 0;
    background: #080808;
    border-top: 1px solid rgba(212,175,55,.08);
    border-bottom: 1px solid rgba(212,175,55,.08);
}

.pg-about-section-heading {
    max-width: 650px;
    margin: 0 auto 42px;
    text-align: center;
}

.pg-about-section-heading > span {
    display: block;
    margin-bottom: 8px;
    color: #d4af37;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: .18em;
}

.pg-about-section-heading h2 {
    margin: 0;
    color: #f0cf70;
    font-size: 32px;
    font-weight: 800;
    letter-spacing: -.025em;
}

.pg-about-section-heading p {
    margin: 11px 0 0;
    color: #888888;
    font-size: 12px;
    line-height: 1.7;
}


/* VALUE CARD */

.pg-about-value-card {
    position: relative;
    height: 100%;
    padding: 25px 23px 27px;
    background: #0a0a0a;
    border: 1px solid rgba(212,175,55,.15);
    border-radius: 7px;
    transition:
        transform .2s ease,
        border-color .2s ease;
}

.pg-about-value-card:hover {
    transform: translateY(-3px);
    border-color: rgba(212,175,55,.38);
}

.pg-about-value-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 22px;
    color: #d4af37;
    border: 1px solid rgba(212,175,55,.25);
    border-radius: 5px;
    font-size: 15px;
}

.pg-about-value-card > span {
    position: absolute;
    top: 27px;
    right: 23px;
    color: #555555;
    font-size: 9px;
    font-weight: 900;
}

.pg-about-value-card h3 {
    margin: 0 0 9px;
    color: #f0cf70;
    font-size: 17px;
    font-weight: 800;
}

.pg-about-value-card p {
    margin: 0;
    color: #888888;
    font-size: 10px;
    line-height: 1.75;
}


/* =========================================================
   WELLNESS FOCUS
   ========================================================= */

.pg-about-focus {
    padding: 82px 0;
}

.pg-about-focus-grid {
    display: grid;
    grid-template-columns: .8fr 1.2fr;
    gap: 75px;
    align-items: center;
}

.pg-about-focus-side > span {
    display: block;
    margin-bottom: 10px;
    color: #d4af37;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: .18em;
}

.pg-about-focus-side h2 {
    margin: 0;
    color: #eeeeee;
    font-size: 34px;
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -.03em;
}

.pg-about-focus-side h2 strong {
    display: block;
    color: #f0cf70;
    font-weight: 800;
}

.pg-about-focus-content {
    padding-left: 28px;
    border-left: 1px solid rgba(212,175,55,.22);
}

.pg-about-focus-content p {
    margin: 0 0 16px;
    color: #999999;
    font-size: 13px;
    line-height: 1.85;
}

.pg-about-focus-content p:last-child {
    margin-bottom: 0;
}


/* =========================================================
   PROMISE CARDS
   ========================================================= */

.pg-about-promise {
    padding: 0 0 78px;
}

.pg-about-promise-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
}

.pg-about-promise-card {
    min-height: 78px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px;
    background: #090909;
    border: 1px solid rgba(212,175,55,.14);
    border-radius: 6px;
}

.pg-about-promise-card > i {
    width: 36px;
    height: 36px;
    min-width: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #d4af37;
    border: 1px solid rgba(212,175,55,.25);
    border-radius: 4px;
    font-size: 13px;
}

.pg-about-promise-card > div {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.pg-about-promise-card strong {
    color: #f0cf70;
    font-size: 8px;
    font-weight: 900;
    letter-spacing: .07em;
}

.pg-about-promise-card span {
    color: #777777;
    font-size: 8px;
    line-height: 1.45;
}


/* =========================================================
   CTA
   ========================================================= */

.pg-about-cta {
    padding: 0 0 78px;
}

.pg-about-cta-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
    padding: 30px;
    background:
        linear-gradient(
            135deg,
            #0a0a0a,
            #080808
        );
    border: 1px solid rgba(212,175,55,.20);
    border-radius: 8px;
}

.pg-about-cta-inner > div > span {
    display: block;
    margin-bottom: 7px;
    color: #d4af37;
    font-size: 8px;
    font-weight: 900;
    letter-spacing: .18em;
}

.pg-about-cta-inner h2 {
    margin: 0 0 7px;
    color: #f0cf70;
    font-size: 23px;
    font-weight: 800;
}

.pg-about-cta-inner p {
    max-width: 600px;
    margin: 0;
    color: #777777;
    font-size: 10px;
    line-height: 1.6;
}

.pg-about-cta-btn {
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 42px;
    padding: 10px 18px;
    color: #f0cf70;
    background: transparent;
    border: 1px solid #d4af37;
    border-radius: 5px;
    text-decoration: none;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: .07em;
    transition: all .2s ease;
}

.pg-about-cta-btn:hover {
    color: #050505;
    background: #d4af37;
}


/* =========================================================
   MOBILE
   ========================================================= */

@media (max-width: 767.98px) {

    .pg-about-hero {
        padding: 50px 0 42px;
    }

    .pg-about-hero h1 {
        font-size: 37px;
    }

    .pg-about-hero p {
        padding: 0 12px;
        font-size: 11px;
    }


    .pg-about-intro {
        padding: 55px 0;
    }

    .pg-about-intro-grid {
        grid-template-columns: 1fr;
        gap: 35px;
    }

    .pg-about-intro-content h2 {
        font-size: 27px;
    }

    .pg-about-intro-content p {
        font-size: 10px;
        line-height: 1.8;
    }


    .pg-about-brand-card {
        min-height: 275px;
        padding: 25px;
    }

     .pg-about-brand-symbol {
        width: 115px;
        height: 115px;
        margin-bottom: 16px;
    }

    .pg-about-brand-symbol img {
        padding: 4px;
    }


    .pg-about-values {
        padding: 55px 0;
    }

    .pg-about-section-heading {
        margin-bottom: 28px;
    }

    .pg-about-section-heading h2 {
        font-size: 26px;
    }

    .pg-about-section-heading p {
        font-size: 10px;
    }


    .pg-about-value-card {
        padding: 20px 18px 22px;
    }

    .pg-about-value-card h3 {
        font-size: 15px;
    }

    .pg-about-value-card p {
        font-size: 9px;
    }


    .pg-about-focus {
        padding: 55px 0;
    }

    .pg-about-focus-grid {
        grid-template-columns: 1fr;
        gap: 28px;
    }

    .pg-about-focus-side h2 {
        font-size: 27px;
    }

    .pg-about-focus-content {
        padding-left: 17px;
    }

    .pg-about-focus-content p {
        font-size: 10px;
        line-height: 1.8;
    }


    .pg-about-promise {
        padding-bottom: 55px;
    }

    .pg-about-promise-grid {
        grid-template-columns: 1fr;
    }

    .pg-about-promise-card {
        min-height: 68px;
    }


    .pg-about-cta {
        padding-bottom: 50px;
    }

    .pg-about-cta-inner {
        flex-direction: column;
        align-items: flex-start;
        padding: 21px 17px;
        gap: 17px;
    }

    .pg-about-cta-inner h2 {
        font-size: 19px;
    }

    .pg-about-cta-inner p {
        font-size: 9px;
    }

    .pg-about-cta-btn {
        width: 100%;
    }

}

</style>

@endsection
