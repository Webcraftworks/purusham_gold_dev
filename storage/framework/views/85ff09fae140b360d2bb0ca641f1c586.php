<?php $__env->startSection('title', 'Contact Us | Purusham Gold'); ?>

<?php $__env->startSection('content'); ?>

<section class="pg-contact-page">

    
    <section class="pg-contact-hero">

        <div class="container">

            <div class="pg-contact-hero-inner">

                <span class="pg-contact-kicker">
                    GET IN TOUCH
                </span>

                <h1>
                    Contact <span>Purusham Gold</span>
                </h1>

                <p>
                    Have a question about your order, product or delivery?
                    We're here to help.
                </p>

            </div>

        </div>

    </section>


    
    <section class="pg-contact-section">

        <div class="container">

            <div class="row g-4 align-items-stretch">


                
                <div class="col-lg-5">

                    <div class="pg-contact-info">

                        <div class="pg-contact-heading">

                            <span>
                                CONTACT INFORMATION
                            </span>

                            <h2>
                                We're Here To Help
                            </h2>

                            <p>
                                Reach out to our support team for questions
                                about orders, payments, delivery or products.
                            </p>

                        </div>


                        
                        <div class="pg-contact-item">

                            <div class="pg-contact-icon">
                                <i class="bi bi-telephone"></i>
                            </div>

                            <div>

                                <span>
                                    PHONE
                                </span>

                               <strong>
                                <a href="tel:+918976453212">
                                    +91 89764 53212
                                </a>
                                </strong>

                            </div>

                        </div>


                        
                        <div class="pg-contact-item">

                            <div class="pg-contact-icon">
                                <i class="bi bi-whatsapp"></i>
                            </div>

                            <div>

                                <span>
                                    WHATSAPP
                                </span>

                                <strong>
                                    <a href="https://wa.me/918976453212"
                                        target="_blank"
                                        rel="noopener noreferrer">
                                            +91 89764 53212
                                    </a>
                                </strong>

                            </div>

                        </div>


                        
                        <div class="pg-contact-item">

                            <div class="pg-contact-icon">
                                <i class="bi bi-envelope"></i>
                            </div>

                            <div>

                                <span>
                                    EMAIL
                                </span>

                                <strong>
                                    <a href="mailto:support@purushamgold.com">
                                    support@purushamgold.com,
                                </a>

                                <a href="mailto:purushamgold@gmail.com">
                                    purushamgold@gmail.com
                                </a>
                                </strong>

                            </div>

                        </div>


                        
                        <div class="pg-contact-item">

                            <div class="pg-contact-icon">
                                <i class="bi bi-geo-alt"></i>
                            </div>

                            <div>

                                <span>
                                    BUSINESS ADDRESS
                                </span>

                                <strong class="pg-contact-address">
                                    The Mall Road,<br>
                                    Shimla, District Shimla,<br>
                                    Himachal Pradesh - 171001,<br>
                                    India
                                </strong>

                            </div>

                        </div>


                        <div class="pg-contact-note">

                            <i class="bi bi-clock"></i>

                            <span>
                                Our support team will assist you with
                                your queries as soon as possible.
                            </span>

                        </div>

                    </div>

                </div>


                
                <div class="col-lg-7">

                    <div class="pg-contact-form-card">

                        <div class="pg-contact-form-heading">

                            <span>
                                SEND US A MESSAGE
                            </span>

                            <h2>
                                How Can We Help?
                            </h2>

                            <p>
                                Fill in the details below and our team
                                will get back to you.
                            </p>

                        </div>


                        <form
                            id="contactForm"
                            method="POST"
                            action="<?php echo e(route('contact.enquiry.store')); ?>"
                        >

                            <?php echo csrf_field(); ?>

                            <div class="row g-3">


                                
                                <div class="col-md-6">

                                    <label for="contactName">
                                        Name
                                    </label>

                                    <input
                                        type="text"
                                        id="contactName"
                                        name="name"
                                        class="form-control"
                                        placeholder="Your Name"
                                        required
                                    >

                                </div>


                                
                                <div class="col-md-6">

                                    <label for="contactMobile">
                                        Mobile
                                    </label>

                                    <input
                                        type="text"
                                        id="contactMobile"
                                        name="mobile"
                                        class="form-control"
                                        placeholder="Mobile Number"
                                        required
                                    >

                                </div>


                                
                                <div class="col-md-6">

                                    <label for="contactEmail">
                                        Email
                                    </label>

                                    <input
                                        type="email"
                                        id="contactEmail"
                                        name="email"
                                        class="form-control"
                                        placeholder="Email Address"
                                        required
                                    >

                                </div>


                                
                                <div class="col-md-6">

                                    <label for="contactSubject">
                                        Subject
                                    </label>

                                    <input
                                        type="text"
                                        id="contactSubject"
                                        name="subject"
                                        class="form-control"
                                        placeholder="Order / Product / Other"
                                    >

                                </div>


                                
                                <div class="col-12">

                                    <label for="contactMessage">
                                        Message
                                    </label>

                                    <textarea
                                        id="contactMessage"
                                        name="message"
                                        rows="6"
                                        class="form-control"
                                        placeholder="Tell us how we can help..."
                                        required
                                    ></textarea>

                                </div>


                                
                                <div class="col-12">

                                    <button
                                        type="submit"
                                        class="pg-contact-submit"
                                    >
                                        SEND ENQUIRY
                                        <i class="bi bi-arrow-right"></i>
                                    </button>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </section>


    
    <section class="pg-contact-help">

        <div class="container">

            <div class="pg-contact-help-heading">

                <span>
                    NEED QUICK HELP?
                </span>

                <h2>
                    We're Just A Message Away
                </h2>

            </div>


            <div class="row g-3 justify-content-center">


                <div class="col-md-4">

                    <div class="pg-contact-help-card">

                        <i class="bi bi-bag-check"></i>

                        <div>

                            <strong>
                                ORDER SUPPORT
                            </strong>

                            <span>
                                Questions about an existing order?
                            </span>

                        </div>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="pg-contact-help-card">

                        <i class="bi bi-truck"></i>

                        <div>

                            <strong>
                                DELIVERY SUPPORT
                            </strong>

                            <span>
                                Need help with your shipment?
                            </span>

                        </div>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="pg-contact-help-card">

                        <i class="bi bi-question-circle"></i>

                        <div>

                            <strong>
                                PRODUCT QUESTIONS
                            </strong>

                            <span>
                                Need information before ordering?
                            </span>

                        </div>

                    </div>

                </div>


            </div>

        </div>

    </section>


</section>


<style>

/* =========================================================
   PURUSHAM GOLD
   CONTACT PAGE
   ========================================================= */

.pg-contact-page {
    background: #050505;
    color: #eeeeee;
}


/* =========================================================
   HERO
   ========================================================= */

.pg-contact-hero {
    padding: 70px 0 60px;
    background:
        radial-gradient(
            circle at 50% 0%,
            rgba(212,175,55,.09),
            transparent 48%
        ),
        #050505;
    border-bottom: 1px solid rgba(212,175,55,.14);
}

.pg-contact-hero-inner {
    max-width: 760px;
    margin: 0 auto;
    text-align: center;
}

.pg-contact-kicker {
    display: inline-block;
    margin-bottom: 12px;
    color: #d4af37;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: .20em;
}

.pg-contact-hero h1 {
    margin: 0;
    color: #eeeeee;
    font-size: clamp(40px, 5vw, 62px);
    line-height: 1;
    font-weight: 900;
    letter-spacing: -.04em;
}

.pg-contact-hero h1 span {
    color: #f0cf70;
}

.pg-contact-hero p {
    max-width: 570px;
    margin: 16px auto 0;
    color: #999999;
    font-size: 14px;
    line-height: 1.7;
}


/* =========================================================
   MAIN SECTION
   ========================================================= */

.pg-contact-section {
    padding: 75px 0;
}


/* =========================================================
   LEFT CONTACT INFO
   ========================================================= */

.pg-contact-info {
    height: 100%;
    padding: 30px;
    background:
        linear-gradient(
            145deg,
            #0a0a0a,
            #080808
        );
    border: 1px solid rgba(212,175,55,.18);
    border-radius: 8px;
}


.pg-contact-heading > span,
.pg-contact-form-heading > span {
    display: block;
    margin-bottom: 8px;
    color: #d4af37;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: .18em;
}


.pg-contact-heading h2,
.pg-contact-form-heading h2 {
    margin: 0;
    color: #f0cf70;
    font-size: 28px;
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -.025em;
}


.pg-contact-heading p {
    margin: 12px 0 28px;
    color: #8d8d8d;
    font-size: 12px;
    line-height: 1.75;
}


/* =========================================================
   CONTACT ITEMS
   ========================================================= */

.pg-contact-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 15px 0;
    border-top: 1px solid rgba(255,255,255,.06);
}


.pg-contact-item:last-of-type {
    border-bottom: 1px solid rgba(255,255,255,.06);
}


.pg-contact-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #d4af37;
    background: #050505;
    border: 1px solid rgba(212,175,55,.25);
    border-radius: 5px;
    font-size: 15px;
}


.pg-contact-item > div:last-child {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 4px;
}


.pg-contact-item > div:last-child > span {
    color: #777777;
    font-size: 8px;
    font-weight: 900;
    letter-spacing: .14em;
}


.pg-contact-item strong {
    color: #eeeeee;
    font-size: 11px;
    line-height: 1.45;
    font-weight: 700;
}


.pg-contact-address {
    max-width: 310px;
}


/* =========================================================
   CONTACT NOTE
   ========================================================= */

.pg-contact-note {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    margin-top: 20px;
    padding: 12px 13px;
    background: rgba(212,175,55,.045);
    border: 1px solid rgba(212,175,55,.12);
    border-radius: 5px;
}


.pg-contact-note i {
    margin-top: 1px;
    color: #d4af37;
    font-size: 12px;
}


.pg-contact-note span {
    color: #777777;
    font-size: 8px;
    line-height: 1.6;
}


/* =========================================================
   FORM CARD
   ========================================================= */

.pg-contact-form-card {
    height: 100%;
    padding: 30px;
    background: #090909;
    border: 1px solid rgba(212,175,55,.18);
    border-radius: 8px;
}


.pg-contact-form-heading {
    margin-bottom: 25px;
}


.pg-contact-form-heading p {
    margin: 10px 0 0;
    color: #858585;
    font-size: 11px;
    line-height: 1.6;
}


/* =========================================================
   FORM
   ========================================================= */

.pg-contact-form-card label {
    display: block;
    margin-bottom: 7px;
    color: #eeeeee;
    font-size: 9px;
    font-weight: 800;
}


.pg-contact-form-card .form-control {
    min-height: 44px;
    padding: 10px 13px;
    color: #eeeeee;
    background: #050505;
    border: 1px solid rgba(255,255,255,.10);
    border-radius: 5px;
    font-size: 11px;
    box-shadow: none;
}


.pg-contact-form-card textarea.form-control {
    min-height: 130px;
    resize: vertical;
}


.pg-contact-form-card .form-control::placeholder {
    color: #555555;
}


.pg-contact-form-card .form-control:focus {
    color: #eeeeee;
    background: #050505;
    border-color: rgba(212,175,55,.60);
    box-shadow: 0 0 0 3px rgba(212,175,55,.06);
}


/* =========================================================
   SUBMIT
   ========================================================= */

.pg-contact-submit {
    min-height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 11px 20px;
    color: #f0cf70;
    background: transparent;
    border: 1px solid #d4af37;
    border-radius: 5px;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: .08em;
    transition: all .2s ease;
}


.pg-contact-submit:hover {
    color: #050505;
    background: #d4af37;
}


.pg-contact-submit:disabled {
    opacity: .65;
    cursor: not-allowed;
}


/* =========================================================
   QUICK HELP
   ========================================================= */

.pg-contact-help {
    padding: 0 0 75px;
}


.pg-contact-help-heading {
    margin-bottom: 30px;
    text-align: center;
}


.pg-contact-help-heading span {
    display: block;
    margin-bottom: 8px;
    color: #d4af37;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: .18em;
}


.pg-contact-help-heading h2 {
    margin: 0;
    color: #eeeeee;
    font-size: 25px;
    font-weight: 800;
}


/* =========================================================
   HELP CARDS
   ========================================================= */

.pg-contact-help-card {
    min-height: 74px;
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 14px 16px;
    background: #090909;
    border: 1px solid rgba(212,175,55,.14);
    border-radius: 6px;
    transition:
        border-color .2s ease,
        transform .2s ease;
}


.pg-contact-help-card:hover {
    border-color: rgba(212,175,55,.38);
    transform: translateY(-2px);
}


.pg-contact-help-card > i {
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


.pg-contact-help-card > div {
    display: flex;
    flex-direction: column;
    gap: 4px;
}


.pg-contact-help-card strong {
    color: #f0cf70;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: .07em;
}


.pg-contact-help-card span {
    color: #777777;
    font-size: 8px;
}


/* =========================================================
   MOBILE
   ========================================================= */

@media (max-width: 767.98px) {

    .pg-contact-hero {
        padding: 50px 0 42px;
    }

    .pg-contact-hero h1 {
        font-size: 37px;
    }

    .pg-contact-hero p {
        padding: 0 15px;
        font-size: 11px;
    }


    .pg-contact-section {
        padding: 50px 0;
    }


    .pg-contact-info,
    .pg-contact-form-card {
        padding: 21px 17px;
        border-radius: 6px;
    }


    .pg-contact-heading h2,
    .pg-contact-form-heading h2 {
        font-size: 23px;
    }


    .pg-contact-heading p {
        font-size: 10px;
        margin-bottom: 20px;
    }


    .pg-contact-item {
        padding: 12px 0;
        gap: 10px;
    }


    .pg-contact-icon {
        width: 36px;
        height: 36px;
        min-width: 36px;
        font-size: 13px;
    }


    .pg-contact-item > div:last-child > span {
        font-size: 7px;
    }


    .pg-contact-item strong {
        font-size: 9px;
    }


    .pg-contact-address {
        max-width: 240px;
    }


    .pg-contact-note {
        margin-top: 15px;
        padding: 10px;
    }


    .pg-contact-note span {
        font-size: 7px;
    }


    .pg-contact-form-heading {
        margin-bottom: 20px;
    }


    .pg-contact-form-heading p {
        font-size: 9px;
    }


    .pg-contact-form-card label {
        font-size: 8px;
    }


    .pg-contact-form-card .form-control {
        min-height: 41px;
        font-size: 10px;
    }


    .pg-contact-form-card textarea.form-control {
        min-height: 115px;
    }


    .pg-contact-submit {
        width: 100%;
        min-height: 42px;
        font-size: 8px;
    }


    .pg-contact-help {
        padding-bottom: 50px;
    }


    .pg-contact-help-heading {
        margin-bottom: 20px;
    }


    .pg-contact-help-heading h2 {
        font-size: 21px;
    }


    .pg-contact-help-card {
        min-height: 65px;
        padding: 11px;
    }


    .pg-contact-help-card > i {
        width: 32px;
        height: 32px;
        min-width: 32px;
        font-size: 11px;
    }


    .pg-contact-help-card strong {
        font-size: 8px;
    }


    .pg-contact-help-card span {
        font-size: 7px;
    }

}

</style>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>

<script>

$('#contactForm').on('submit', function (e) {

    e.preventDefault();

    const form = $(this);
    const button = form.find('button[type="submit"]');

    button
        .prop('disabled', true)
        .html(
            '<span class="spinner-border spinner-border-sm me-2"></span> Sending...'
        );

    $.ajax({

        url: form.attr('action'),

        type: 'POST',

        data: form.serialize(),

        success: function (response) {

            if (response.success) {

                showToast(
                    'success',
                    response.message
                );

                form[0].reset();

            } else {

                showToast(
                    'error',
                    response.message || 'Unable to send enquiry.'
                );

            }

        },

        error: function (xhr) {

            showToast(
                'error',
                xhr.responseJSON?.message ||
                'Unable to send enquiry.'
            );

        },

        complete: function () {

            button
                .prop('disabled', false)
                .html(
                    'SEND ENQUIRY <i class="bi bi-arrow-right"></i>'
                );

        }

    });

});

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views/frontend/pages/contact.blade.php ENDPATH**/ ?>