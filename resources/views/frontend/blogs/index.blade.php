@extends('layouts.frontend.app')

@section('title', 'Blogs | Purusham Gold')

@section('content')
 {{-- HERO --}}
    <section class="page-hero">
        <div class="container">
            <div class="pg-faq-hero-inner">

                <span class="pg-faq-kicker">
                   PURUSHAM GOLD JOURNAL
                </span>

                <h1>Wellness Insights</h1>

                <p>
                    Practical herbal wellness knowledge for your everyday vitality.
                </p>

            </div>
        </div>
    </section>
<section class="pg-blog-page">
    <div class="container">

        <div class="row g-4">
            @forelse($blogs as $blog)
                <div class="col-12 col-md-6 col-lg-4">
                    @include('frontend.blogs.partials.card', compact('blog'))
                </div>
            @empty
                <div class="col-12">
                    <div class="pg-blog-empty">No published articles yet.</div>
                </div>
            @endforelse
        </div>

        @if($blogs->hasPages())
            <div class="pg-blog-pagination">
                {{ $blogs->links() }}
            </div>
        @endif
    </div>
</section>
<style>
    /* =========================================
   BLOG CARD - NO IMAGE CROPPING
========================================= */

.pg-blog-card {
    overflow: hidden;
}

.pg-blog-card-image {
    display: block !important;
    width: 100% !important;
    height: auto !important;
    min-height: 0 !important;
    aspect-ratio: auto !important;
    overflow: hidden !important;
    background: #11100d !important;
}

.pg-blog-card-image img {
    display: block !important;
    width: 100% !important;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;

    object-fit: contain !important;
    object-position: center !important;

    margin: 0 !important;
    padding: 0 !important;

    transition: transform .35s ease;
}

/* Hover */
.pg-blog-card:hover .pg-blog-card-image img {
    transform: scale(1.02);
}
</style>
@endsection
