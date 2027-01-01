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

<div class="pdp home">
    <article class="container home-narrow">

        <nav class="pdp-breadcrumb" aria-label="{{ __('Breadcrumb') }}">
            <a href="{{ route('blogs.index') }}"><i class="bi bi-chevron-left"></i> {{ __('All articles') }}</a>
        </nav>

        <header class="page-intro blog-intro">
            <h1>{{ $blog->title }}</h1>
            <p><time datetime="{{ $blog->published_at?->toDateString() }}">{{ $blog->published_at?->format('d M Y') }}</time></p>
        </header>

        @if($blog->featured_image)
            <img src="{{ asset('storage/' . ltrim($blog->featured_image, '/')) }}" alt="" class="blog-photo">
        @endif

        <div class="legal-text blog-text">
            {!! $blog->content !!}
        </div>

        <div class="legal-help">
            <h2>{{ __('Want to know more?') }}</h2>
            <p>{{ __('Ask us about our products on WhatsApp.') }}</p>
            <a href="{{ \App\Support\WhatsAppOrder::url('Hi Purusham Gold, I have a question.') }}" target="_blank" rel="noopener" class="btn btn-whatsapp">
                <i class="bi bi-whatsapp"></i> {{ __('Chat on WhatsApp') }}
            </a>
        </div>

    </article>
</div>

@endsection

@push('styles')
@foreach(['product', 'home'] as $sheet)
<link rel="stylesheet" href="{{ asset("assets/frontend/css/{$sheet}.css") }}?v={{ filemtime(public_path("assets/frontend/css/{$sheet}.css")) }}">
@endforeach
@endpush
