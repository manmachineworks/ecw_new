<article class="blog-card">
    @if($article->image)
        <a href="{{ route('blog.show', $article->slug) }}" tabindex="-1" aria-hidden="true"><img src="{{ $article->image->url }}" srcset="{{ $article->image->srcset }}" sizes="(max-width: 767px) 100vw, (max-width: 1023px) 50vw, 400px" alt="{{ $article->image->alt }}" width="{{ $article->image->width }}" height="{{ $article->image->height }}" loading="lazy" decoding="async"></a>
    @endif
    <div class="blog-kicker">{{ $article->categories->where('is_active', true)->first()?->name ?? 'Car care insights' }}</div>
    <h2><a href="{{ route('blog.show', $article->slug) }}">{{ $article->title }}</a></h2>
    <p>{{ $article->excerpt }}</p>
    <p class="blog-meta"><time datetime="{{ $article->published_at->toAtomString() }}">{{ $article->published_at->format('d M Y') }}</time> · {{ $article->reading_minutes }} min read</p>
    <a class="blog-read" href="{{ route('blog.show', $article->slug) }}" aria-label="Read {{ $article->title }}">Read article <span aria-hidden="true">↗</span></a>
</article>
