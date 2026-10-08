<article class="blog-card">
    @if ($image = $post->featuredImageUrl())
        <a href="{{ $post->url() }}" class="blog-card__image" tabindex="-1" aria-hidden="true">
            <img src="{{ $image }}" alt="{{ $post->featured_image_alt }}" width="1200" height="630"
                 @if (! ($eager ?? false)) loading="lazy" @endif decoding="async">
        </a>
    @endif
    <div class="blog-card__body">
        @if ($post->category?->url())
            <a href="{{ $post->category->url() }}" class="blog-card__category">{{ $post->category->name }}</a>
        @elseif ($post->category)
            <span class="blog-card__category">{{ $post->category->name }}</span>
        @endif
        <h2 class="blog-card__title">
            <a href="{{ $post->url() }}">{{ $post->title }}</a>
        </h2>
        <p class="blog-card__summary">{{ $post->summary() }}</p>
        @include('blog::partials.post-meta', ['post' => $post, 'withAuthor' => false])
    </div>
</article>
