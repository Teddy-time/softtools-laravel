<p class="blog-meta">
    @if (($withAuthor ?? true) && $post->author)
        <span class="blog-meta__author">
            @if ($avatar = $post->author->avatarUrl())
                <img src="{{ $avatar }}" alt="" width="32" height="32" class="blog-avatar" loading="lazy">
            @endif
            <a href="{{ $post->author->url() }}" rel="author">{{ __('blog::blog.by', ['name' => $post->author->name]) }}</a>
        </span>
    @endif
    @if ($post->published_at)
        <time datetime="{{ $post->published_at->toAtomString() }}">{{ $post->published_at->translatedFormat('j M Y') }}</time>
    @endif
    @if (($withUpdated ?? false) && $post->published_at && $post->updated_at->gt($post->published_at->copy()->addDay()))
        <span>{{ __('blog::blog.updated', ['date' => $post->updated_at->translatedFormat('j M Y')]) }}</span>
    @endif
    <span>{{ __('blog::blog.reading_time', ['minutes' => $post->readingTime()]) }}</span>
</p>
