<article class="pg-blog-card">

    <a href="{{ route('blogs.show', $blog->slug) }}" class="pg-blog-card-image">

        @if($blog->featured_image)

            <img
                src="{{ asset('storage/' . ltrim($blog->featured_image, '/')) }}"
                alt="{{ $blog->title }}"
                loading="lazy"
            >

        @else

            <div class="pg-blog-card-placeholder">
                <i class="bi bi-journal-richtext"></i>
            </div>

        @endif

    </a>

    <div class="pg-blog-card-content">

        <div class="pg-blog-meta">

            <span>
                {{ $blog->category?->name ?? 'Wellness' }}
            </span>

            <time datetime="{{ $blog->published_at?->toDateString() }}">
                {{ $blog->published_at?->format('d M Y') }}
            </time>

        </div>

        <h3>
            <a href="{{ route('blogs.show', $blog->slug) }}">
                {{ $blog->title }}
            </a>
        </h3>

        <p>
            {{ \Illuminate\Support\Str::limit($blog->excerpt ?: strip_tags($blog->content), 120) }}
        </p>

        <a
            href="{{ route('blogs.show', $blog->slug) }}"
            class="pg-blog-read-link"
        >
            Read Article
            <i class="bi bi-arrow-up-right"></i>
        </a>

    </div>

</article>