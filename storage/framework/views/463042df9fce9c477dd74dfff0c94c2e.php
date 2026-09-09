<?php $__env->startSection('title', '404 | Page Not Found | Purusham Gold'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .pg-error-page {
        position: relative;
        min-height: calc(100vh - 140px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 70px 20px;
        overflow: hidden;
        background:
            radial-gradient(circle at 50% 42%, rgba(212,175,55,.08), transparent 30%),
            #050505;
    }

    .pg-error-glow {
        position: absolute;
        width: 520px;
        height: 520px;
        border: 1px solid rgba(212,175,55,.10);
        border-radius: 50%;
        box-shadow:
            0 0 80px rgba(212,175,55,.05),
            inset 0 0 80px rgba(212,175,55,.025);
        pointer-events: none;
    }

    .pg-error-glow::before {
        content: "";
        position: absolute;
        inset: 55px;
        border: 1px solid rgba(212,175,55,.08);
        border-radius: 50%;
    }

    .pg-error-glow::after {
        content: "";
        position: absolute;
        inset: 110px;
        border: 1px solid rgba(212,175,55,.06);
        border-radius: 50%;
    }

    .pg-error-card {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 650px;
        padding: 45px 30px;
        text-align: center;
    }

    .pg-error-logo {
        width: 88px;
        height: 88px;
        margin: 0 auto 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(212,175,55,.45);
        border-radius: 50%;
        background: #050505;
        box-shadow:
            0 0 0 8px rgba(212,175,55,.025),
            0 0 35px rgba(212,175,55,.08);
        overflow: hidden;
    }

    .pg-error-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 5px;
        display: block;
        filter: drop-shadow(0 0 12px rgba(212,175,55,.16));
    }

    .pg-error-kicker {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
        color: #d4af37;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: .22em;
        text-transform: uppercase;
    }

    .pg-error-kicker span {
        width: 28px;
        height: 1px;
        background: #d4af37;
        opacity: .65;
    }

    .pg-error-number {
        margin: 0;
        color: #f0cf70;
        font-size: clamp(105px, 18vw, 190px);
        line-height: .78;
        font-weight: 900;
        letter-spacing: -.08em;
        text-shadow: 0 0 45px rgba(212,175,55,.08);
    }

    .pg-error-title {
        margin: 28px 0 12px;
        color: #eeeeee;
        font-size: clamp(24px, 4vw, 34px);
        line-height: 1.1;
        font-weight: 800;
        letter-spacing: -.025em;
    }

    .pg-error-text {
        max-width: 480px;
        margin: 0 auto;
        color: #999999;
        font-size: 13px;
        line-height: 1.8;
    }

    .pg-error-actions {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        margin-top: 30px;
        flex-wrap: wrap;
    }

    .pg-error-btn {
        min-height: 46px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 22px;
        border: 1px solid #d4af37;
        border-radius: 5px;
        color: #d4af37;
        background: transparent;
        text-decoration: none;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: .08em;
        text-transform: uppercase;
        transition: all .25s ease;
    }

    .pg-error-btn:hover {
        color: #050505;
        background: #d4af37;
        border-color: #d4af37;
        transform: translateY(-2px);
    }

    .pg-error-btn.secondary {
        border-color: rgba(255,255,255,.22);
        color: #dddddd;
    }

    .pg-error-btn.secondary:hover {
        color: #050505;
        background: #eeeeee;
        border-color: #eeeeee;
    }

    .pg-error-bottom {
        margin-top: 38px;
        color: #666666;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .pg-error-bottom strong {
        color: #d4af37;
        font-weight: 900;
    }

    @media (max-width: 575px) {

        .pg-error-page {
            min-height: calc(100vh - 110px);
            padding: 45px 15px;
        }

        .pg-error-glow {
            width: 360px;
            height: 360px;
        }

        .pg-error-card {
            padding: 30px 15px;
        }

        .pg-error-logo {
            width: 72px;
            height: 72px;
            margin-bottom: 20px;
        }

        .pg-error-number {
            font-size: 115px;
        }

        .pg-error-title {
            margin-top: 24px;
            font-size: 25px;
        }

        .pg-error-text {
            font-size: 12px;
            line-height: 1.7;
        }

        .pg-error-actions {
            flex-direction: column;
            width: 100%;
        }

        .pg-error-btn {
            width: 100%;
            max-width: 260px;
        }
    }
</style>

<section class="pg-error-page">

    <div class="pg-error-glow"></div>

    <div class="pg-error-card">

        <div class="pg-error-logo">
            <img
                src="<?php echo e(asset('assets/frontend/images/favicon.png')); ?>"
                alt="Purusham Gold"
            >
        </div>

        <div class="pg-error-kicker">
            <span></span>
            PURUSHAM GOLD
            <span></span>
        </div>

        <div class="pg-error-number">
            404
        </div>

        <h1 class="pg-error-title">
            Page Not Found
        </h1>

        <p class="pg-error-text">
            The page you're looking for doesn't exist or may have been moved.
            Let's get you back to Purusham Gold.
        </p>

        <div class="pg-error-actions">

            <a href="<?php echo e(route('home')); ?>" class="pg-error-btn">
                <i class="bi bi-house"></i>
                Back to Home
            </a>

            <a href="<?php echo e(route('products.index')); ?>" class="pg-error-btn secondary">
                <i class="bi bi-bag"></i>
                Shop Now
            </a>

        </div>

        <div class="pg-error-bottom">
            Premium Herbal Wellness &nbsp;•&nbsp;
            <strong>Purusham Gold</strong>
        </div>

    </div>

</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\errors\404.blade.php ENDPATH**/ ?>