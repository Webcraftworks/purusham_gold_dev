(function () {
    'use strict';

    if (typeof gsap === 'undefined') {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReducedMotion) {
        return;
    }

    if (typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
    }

    const introTargets = [
        '.announcement-bar',
        '.site-header',
        '.page-hero',
        '.pg-hero:not(#homeHeroCarousel)',
        '.pg-about-hero',
        '.pg-order-hero',
        '.product-hero',
        '.account-back-wrap'
    ].join(', ');

    const sectionTargets = [
        'main > section:not(#homeHeroCarousel)',
        'main > .container > section',
        '.pg-about-intro',
        '.pg-about-brand-card',
        '.pg-order-process',
        '.pg-products',
        '.pg-reviews',
        '.pg-blog-home',
        '.products-page',
        '.checkout-page',
        '.auth-section',
        '.legal-page',
        '.product-section',
        '.shop-section',
        '.account-section'
    ].join(', ');

    const cardTargets = [
        '.card',
        '.product-card',
        '.product-item',
        '.blog-card',
        '.testimonial-card',
        '.review-card',
        '.pg-product-card',
        '.pg-review-card',
        '.pg-blog-card',
        '.info-card',
        '.order-step',
        '.contact-card',
        '.account-card',
        '.auth-card',
        '.checkout-card',
        '.checkout-summary-card',
        '.pg-order-timeline-item',
        '.pg-footer-links'
    ].join(', ');

    gsap.from(introTargets, {
        autoAlpha: 0,
        y: 18,
        duration: 0.7,
        stagger: 0.08,
        ease: 'power2.out',
        clearProps: 'all'
    });

    gsap.utils.toArray(sectionTargets).forEach(function (section) {
        if (typeof ScrollTrigger === 'undefined') {
            gsap.from(section, {
                autoAlpha: 0,
                y: 28,
                duration: 0.7,
                ease: 'power2.out',
                clearProps: 'all'
            });
            return;
        }

        gsap.from(section, {
            autoAlpha: 0,
            y: 28,
            duration: 0.75,
            ease: 'power2.out',
            clearProps: 'all',
            scrollTrigger: {
                trigger: section,
                start: 'top 88%',
                once: true
            }
        });
    });

    gsap.utils.toArray(cardTargets).forEach(function (cardGroup) {
        if (cardGroup.closest('main') === null && !cardGroup.closest('.site-footer')) {
            return;
        }

        if (typeof ScrollTrigger === 'undefined') {
            gsap.from(cardGroup, {
                autoAlpha: 0,
                y: 20,
                duration: 0.55,
                ease: 'power2.out',
                clearProps: 'all'
            });
            return;
        }

        gsap.from(cardGroup, {
            autoAlpha: 0,
            y: 20,
            duration: 0.55,
            ease: 'power2.out',
            clearProps: 'all',
            scrollTrigger: {
                trigger: cardGroup,
                start: 'top 92%',
                once: true
            }
        });
    });

    gsap.utils.toArray('main h1:not(#homeHeroCarousel h1), main h2:not(#homeHeroCarousel h2), main h3:not(#homeHeroCarousel h3)').forEach(function (heading) {
        if (heading.closest('.pdp')) {
            return;
        }

        gsap.from(heading, {
            autoAlpha: 0,
            y: 14,
            duration: 0.55,
            ease: 'power2.out',
            clearProps: 'all',
            scrollTrigger: typeof ScrollTrigger !== 'undefined' ? {
                trigger: heading,
                start: 'top 90%',
                once: true
            } : undefined
        });
    });

    const heroTimeline = gsap.timeline({ defaults: { ease: 'power3.out' } });
    heroTimeline
        .from('.pg-hero:not(#homeHeroCarousel) .pg-hero-content', { x: -70, autoAlpha: 0, duration: 0.9 }, 0.05)
        .from('.pg-hero-visual', { x: 70, scale: 0.82, autoAlpha: 0, duration: 1.1 }, 0.1)
        .from('.pg-hero:not(#homeHeroCarousel) .pg-hero-trust div, .pg-hero:not(#homeHeroCarousel) .pg-hero-actions a', { y: 20, autoAlpha: 0, stagger: 0.08, duration: 0.5 }, 0.4)
        .from('.pg-orbit-outer, .pg-orbit-middle', { scale: 0.7, rotation: -35, autoAlpha: 0, stagger: 0.12, duration: 1.2 }, 0.2);

    gsap.to('.pg-orbit-outer', {
        rotation: 360,
        duration: 24,
        ease: 'none',
        repeat: -1
    });

    gsap.to('.pg-orbit-middle', {
        rotation: -360,
        duration: 18,
        ease: 'none',
        repeat: -1
    });

    const interactiveCards = gsap.utils.toArray(
        '.pg-product-card, .pg-review-card, .pg-blog-card, .product-card, .info-card, .order-step, .contact-card, .account-card'
    );

    interactiveCards.forEach(function (card) {
        card.addEventListener('mouseenter', function () {
            gsap.to(card, {
                y: -9,
                rotationX: 1.5,
                rotationY: -1.5,
                duration: 0.35,
                ease: 'power2.out',
                overwrite: 'auto'
            });
        });

        card.addEventListener('mouseleave', function () {
            gsap.to(card, {
                y: 0,
                rotationX: 0,
                rotationY: 0,
                duration: 0.45,
                ease: 'power2.out',
                overwrite: 'auto'
            });
        });
    });

    const navbar = document.querySelector('.site-header .navbar');
    if (navbar && typeof ScrollTrigger !== 'undefined') {
        gsap.fromTo(navbar, { y: 0 }, {
            y: -4,
            ease: 'none',
            scrollTrigger: {
                trigger: document.documentElement,
                start: 'top top',
                end: '+=180',
                scrub: true
            }
        });
    }

    const progressBar = document.createElement('div');
    progressBar.setAttribute('aria-hidden', 'true');
    progressBar.style.cssText = [
        'position: fixed',
        'top: 0',
        'left: 0',
        'width: 0',
        'height: 3px',
        'z-index: 10000',
        'pointer-events: none',
        'background: linear-gradient(90deg, #7a3048, #d4af37, #f0cf70)',
        'transform-origin: left center'
    ].join(';');
    document.body.appendChild(progressBar);

    if (typeof ScrollTrigger !== 'undefined') {
        gsap.to(progressBar, {
            width: '100%',
            ease: 'none',
            scrollTrigger: {
                trigger: document.documentElement,
                start: 'top top',
                end: 'bottom bottom',
                scrub: 0.2
            }
        });
    }

    gsap.utils.toArray(cardTargets).forEach(function (card) {
        const content = card.querySelectorAll('h2, h3, h4, p, .btn, a, img');

        if (!content.length || typeof ScrollTrigger === 'undefined') {
            return;
        }

        gsap.from(content, {
            autoAlpha: 0,
            y: 12,
            duration: 0.45,
            stagger: 0.06,
            ease: 'power2.out',
            clearProps: 'all',
            scrollTrigger: {
                trigger: card,
                start: 'top 90%',
                once: true
            }
        });
    });

    if (window.innerWidth > 767 && typeof ScrollTrigger !== 'undefined') {
        gsap.utils.toArray('.page-hero, .pg-about-hero, .pg-order-hero, .product-hero').forEach(function (hero) {
            gsap.to(hero, {
                backgroundPositionY: '18%',
                ease: 'none',
                scrollTrigger: {
                    trigger: hero,
                    start: 'top top',
                    end: 'bottom top',
                    scrub: true
                }
            });
        });

        gsap.utils.toArray('main img:not(.site-logo)').forEach(function (image) {
            gsap.fromTo(image, { y: 12 }, {
                y: -12,
                ease: 'none',
                scrollTrigger: {
                    trigger: image,
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: true
                }
            });
        });
    }

    window.addEventListener('load', function () {
        if (typeof ScrollTrigger !== 'undefined') {
            ScrollTrigger.refresh();
        }
    }, { once: true });
})();
