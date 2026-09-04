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
 {{-- HERO --}}
<section class="page-hero">
    <div class="container">
        <div class="pg-faq-hero-inner">

            <span class="pg-faq-kicker">
                PURUSHAM GOLD
            </span>

            <h1 style="font-size: 2rem;">{{ $blog->title }}</h1>

            <p>
                <span>{{ $blog->category?->name ?? 'Wellness' }}</span>
                <time datetime="{{ $blog->published_at?->toDateString() }}">
                    {{ $blog->published_at?->format('d M Y') }}
                </time>
            </p>

        </div>
    </div>
</section>
<section class="pg-blog-article">
    <div class="container">
        <div class="pg-blog-article-wrap">
            <div class="pg-blog-article-meta mb-3">
                <span>{{ $blog->category?->name ?? 'Wellness' }}</span>
                <time datetime="{{ $blog->published_at?->toDateString() }}">
                    {{ $blog->published_at?->format('d M Y') }}
                </time>
            </div>

            @if($blog->featured_image)
                <img
                    src="{{ asset('storage/' . ltrim($blog->featured_image, '/')) }}"
                    alt="{{ $blog->title }}"
                    class="pg-blog-article-image"
                >
            @endif

            @if($blog->excerpt)
                <p class="pg-blog-article-excerpt">{{ $blog->excerpt }}</p>
            @endif

            <div class="pg-blog-article-content">
                {!! $blog->content!!}
            </div>

            <a href="{{ route('blogs.index') }}" class="btn btn-gold mt-4">
                <i class="bi bi-arrow-left"></i> Back to Blogs
            </a>
        </div>
    </div>
</section>
@endsection
