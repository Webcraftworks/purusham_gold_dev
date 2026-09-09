@extends('layouts.frontend.app')

@section('title', $blog->meta_title ?: $blog->title . ' | Purusham Gold')
@section('meta_description', $blog->meta_description ?: $blog->excerpt)
@section('meta_keywords', $blog->meta_keywords)
@section('og_title', $blog->og_title ?: $blog->meta_title ?: $blog->title)
@section('og_description', $blog->og_description ?: $blog->meta_description ?: $blog->excerpt)
@section('og_image', $blog->og_image ? asset('storage/' . ltrim($blog->og_image, '/')) : '')
@section('canonical_url', $blog->canonical_url ?: url()->current())
@section('robots', $blog->robots ?: 'index,follow')


@section('content')

<style>
    /* =========================================================
       PURUSHAM GOLD - MODERN BLOG ARTICLE
    ========================================================= */

    .pg-modern-blog {
        background: #0c0b09 !important;
        padding: 70px 0 90px !important;
        color: #d5d0c8 !important;
    }

    .pg-modern-blog .pg-blog-container {
        width: 100% !important;
        max-width: 1080px !important;
        margin: 0 auto !important;
        padding: 0 20px !important;
    }

    /* ---------- Header ---------- */

    .pg-modern-blog-header {
        max-width: 900px !important;
        margin: 0 auto 42px !important;
        text-align: center !important;
    }

    .pg-modern-blog-category {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        margin-bottom: 18px !important;
        padding: 7px 15px !important;
        border: 1px solid rgba(225, 177, 67, .35) !important;
        border-radius: 50px !important;
        color: #e7b84d !important;
        background: rgba(225, 177, 67, .06) !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        letter-spacing: 1.5px !important;
        text-transform: uppercase !important;
    }

    .pg-modern-blog-title {
        margin: 0 0 18px !important;
        padding: 0 !important;
        color: #f4efe6 !important;
        font-size: clamp(32px, 5vw, 54px) !important;
        line-height: 1.12 !important;
        font-weight: 600 !important;
        letter-spacing: -1px !important;
    }

    .pg-modern-blog-date {
        margin: 0 !important;
        padding: 0 !important;
        color: #8f8a82 !important;
        font-size: 14px !important;
        line-height: 1.5 !important;
    }

    .pg-modern-blog-date span {
        color: #c7c0b5 !important;
    }

    .pg-modern-blog-date .dot {
        display: inline-block !important;
        margin: 0 8px !important;
        color: #e7b84d !important;
    }


    /* ---------- Main Card ---------- */

    .pg-modern-blog-card {
        max-width: 980px !important;
        margin: 0 auto !important;
        padding: 0 !important;
        overflow: hidden !important;
        background: #12110e !important;
        border: 1px solid rgba(231, 184, 77, .18) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 70px rgba(0, 0, 0, .35) !important;
    }


    /* ---------- Featured Image ---------- */

    .pg-modern-blog-image-wrap {
        width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
        background: #090806 !important;
    }

    .pg-modern-blog-image {
        display: block !important;
        width: 100% !important;
        height: auto !important;
        max-height: 540px !important;
        object-fit: cover !important;
        margin: 0 !important;
        padding: 0 !important;
    }


    /* ---------- Article Body ---------- */

    .pg-modern-blog-body {
        max-width: 850px !important;
        margin: 0 auto !important;
        padding: 48px 50px 55px !important;
    }


    /* Excerpt */

    .pg-modern-blog-excerpt {
        margin: 0 0 34px !important;
        padding: 0 0 30px !important;
        border-bottom: 1px solid rgba(255, 255, 255, .08) !important;

        color: #aaa49b !important;
        font-size: 19px !important;
        line-height: 1.75 !important;
        font-weight: 400 !important;
    }


    /* =========================================================
       CKEDITOR CONTENT
       IMPORTANT: !important used to override old blog CSS
    ========================================================= */

    .pg-modern-blog-content {
        color: #cbc5bc !important;
        font-size: 17px !important;
        line-height: 1.75 !important;
        font-weight: 400 !important;
    }


    /* Paragraph */

    .pg-modern-blog-content p {
        display: block !important;

        margin: 0 0 18px !important;
        padding: 0 !important;

        color: #cbc5bc !important;
        font-size: 17px !important;
        line-height: 1.75 !important;
        font-weight: 400 !important;
    }


    /* Headings */

    .pg-modern-blog-content h2 {
        display: block !important;

        margin: 38px 0 14px !important;
        padding: 0 !important;

        color: #e8b84b !important;
        font-size: 29px !important;
        line-height: 1.25 !important;
        font-weight: 600 !important;
        letter-spacing: -.3px !important;
    }

    .pg-modern-blog-content h2:first-child {
        margin-top: 0 !important;
    }


    /* Lists */

    .pg-modern-blog-content ul,
    .pg-modern-blog-content ol {
        display: block !important;

        margin: 8px 0 22px !important;
        padding: 0 0 0 25px !important;

        color: #cbc5bc !important;
        font-size: 17px !important;
        line-height: 1.65 !important;
    }


    .pg-modern-blog-content li {
        margin: 0 0 7px !important;
        padding: 0 !important;

        color: #cbc5bc !important;
        font-size: 17px !important;
        line-height: 1.65 !important;
    }

    .pg-modern-blog-content li:last-child {
        margin-bottom: 0 !important;
    }


    /* Links */

    .pg-modern-blog-content a {
        color: #e8b84b !important;
        text-decoration: none !important;
        font-weight: 500 !important;
        border-bottom: 1px solid rgba(232, 184, 75, .35) !important;
        transition: all .2s ease !important;
    }

    .pg-modern-blog-content a:hover {
        color: #f6d37d !important;
        border-bottom-color: #e8b84b !important;
    }


    /* Strong */

    .pg-modern-blog-content strong {
        color: #e8b84b !important;
        font-weight: 600 !important;
    }


    /* ---------- Bottom Navigation ---------- */

    .pg-modern-blog-footer {
        max-width: 850px !important;
        margin: 0 auto !important;
        padding: 0 50px 48px !important;
    }

    .pg-modern-blog-back {
        display: inline-flex !important;
        align-items: center !important;
        gap: 9px !important;

        padding: 11px 18px !important;

        border: 1px solid rgba(232, 184, 75, .35) !important;
        border-radius: 8px !important;

        color: #e8b84b !important;
        background: rgba(232, 184, 75, .04) !important;

        font-size: 14px !important;
        font-weight: 500 !important;
        text-decoration: none !important;

        transition: all .2s ease !important;
    }

    .pg-modern-blog-back:hover {
        color: #0c0b09 !important;
        background: #e8b84b !important;
        border-color: #e8b84b !important;
    }


    /* =========================================================
       MOBILE
    ========================================================= */

    @media (max-width: 767px) {

        .pg-modern-blog {
            padding: 45px 0 60px !important;
        }

        .pg-modern-blog .pg-blog-container {
            padding: 0 14px !important;
        }

        .pg-modern-blog-header {
            margin-bottom: 30px !important;
        }

        .pg-modern-blog-title {
            font-size: 32px !important;
            line-height: 1.15 !important;
            letter-spacing: -.5px !important;
        }

        .pg-modern-blog-card {
            border-radius: 12px !important;
        }

        .pg-modern-blog-image {
            max-height: 330px !important;
        }

        .pg-modern-blog-body {
            padding: 30px 22px 35px !important;
        }

        .pg-modern-blog-excerpt {
            font-size: 17px !important;
            line-height: 1.65 !important;
            margin-bottom: 25px !important;
            padding-bottom: 23px !important;
        }

        .pg-modern-blog-content {
            font-size: 16px !important;
            line-height: 1.7 !important;
        }

        .pg-modern-blog-content p {
            font-size: 16px !important;
            line-height: 1.7 !important;
            margin-bottom: 16px !important;
        }

        .pg-modern-blog-content h2 {
            margin-top: 30px !important;
            margin-bottom: 11px !important;
            font-size: 24px !important;
            line-height: 1.3 !important;
        }

        .pg-modern-blog-content ul,
        .pg-modern-blog-content ol {
            margin-top: 7px !important;
            margin-bottom: 19px !important;
            padding-left: 22px !important;
        }

        .pg-modern-blog-content li {
            font-size: 16px !important;
            line-height: 1.6 !important;
            margin-bottom: 6px !important;
        }

        .pg-modern-blog-footer {
            padding: 0 22px 30px !important;
        }
    }
</style>


{{-- =========================================================
     MODERN BLOG
========================================================= --}}

<section class="pg-modern-blog">

    <div class="pg-blog-container">

        {{-- BLOG HEADER --}}
        <div class="pg-modern-blog-header">

            <div class="pg-modern-blog-category">
                <span>✦</span>
                {{ $blog->category?->name ?? 'Wellness' }}
            </div>

            <h1 class="pg-modern-blog-title">
                {{ $blog->title }}
            </h1>

            <p class="pg-modern-blog-date">
                <span>Purusham Gold</span>

                <span class="dot">•</span>

                <time datetime="{{ $blog->published_at?->toDateString() }}">
                    {{ $blog->published_at?->format('d M Y') }}
                </time>
            </p>

        </div>


        {{-- ARTICLE CARD --}}
        <article class="pg-modern-blog-card">

            {{-- FEATURED IMAGE --}}
            @if($blog->featured_image)

                <div class="pg-modern-blog-image-wrap">

                    <img
                        src="{{ asset('storage/' . ltrim($blog->featured_image, '/')) }}"
                        alt="{{ $blog->title }}"
                        class="pg-modern-blog-image"
                    >

                </div>

            @endif


            {{-- ARTICLE CONTENT --}}
            <div class="pg-modern-blog-body">

                {{-- EXCERPT --}}
                @if($blog->excerpt)

                    <p class="pg-modern-blog-excerpt">
                        {{ $blog->excerpt }}
                    </p>

                @endif


                {{-- CKEDITOR CONTENT --}}
                <div class="pg-modern-blog-content">
                    {!! $blog->content !!}
                </div>

            </div>


            {{-- FOOTER --}}
            <div class="pg-modern-blog-footer">

                <a
                    href="{{ route('blogs.index') }}"
                    class="pg-modern-blog-back"
                >
                    <i class="bi bi-arrow-left"></i>
                    Back to Blogs
                </a>

            </div>

        </article>

    </div>

</section>

@endsection