@extends('layouts.frontend.app')

@section('title', __('Blogs | Purusham Gold'))

@section('content')

<div class="pdp home">
    <div class="container">

        <div class="page-intro">
            <h1>{{ __('Wellness guide') }}</h1>
            <p>{{ __('Short, practical reads for your daily routine.') }}</p>
        </div>

        @if($blogs->count())
            <div class="blog-list">
                @foreach($blogs as $blog)
                    <a href="{{ route('blogs.show', $blog->slug) }}">
                        @if($blog->featured_image)
                            <img src="{{ asset('storage/' . ltrim($blog->featured_image, '/')) }}" alt="" loading="lazy">
                        @endif
                        <strong>{{ $blog->title }}</strong>
                        <span>{{ \Illuminate\Support\Str::limit($blog->excerpt ?: strip_tags($blog->content), 110) }}</span>
                        <time datetime="{{ $blog->published_at?->toDateString() }}">{{ $blog->published_at?->format('d M Y') }}</time>
                    </a>
                @endforeach
            </div>
        @else
            <p>{{ __('No articles yet.') }}</p>
        @endif

        @if($blogs->hasPages())
            <nav class="blog-pages" aria-label="{{ __('Blog pages') }}">
                @if($blogs->previousPageUrl())
                    <a href="{{ $blogs->previousPageUrl() }}" class="home-link"><i class="bi bi-arrow-left"></i> {{ __('Newer') }}</a>
                @endif
                @if($blogs->nextPageUrl())
                    <a href="{{ $blogs->nextPageUrl() }}" class="home-link">{{ __('Older') }} <i class="bi bi-arrow-right"></i></a>
                @endif
            </nav>
        @endif

    </div>
</div>

@endsection

@push('styles')
@foreach(['product', 'home'] as $sheet)
<link rel="stylesheet" href="{{ asset("assets/frontend/css/{$sheet}.css") }}?v={{ filemtime(public_path("assets/frontend/css/{$sheet}.css")) }}">
@endforeach
@endpush
