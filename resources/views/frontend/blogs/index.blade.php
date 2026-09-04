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
@endsection
