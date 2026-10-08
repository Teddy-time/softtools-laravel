<div class="blog-preview-banner" role="status">
    <strong>{{ __('blog::blog.preview.title') }}</strong>
    <span>
        @if ($post->published_at)
            {{ __('blog::blog.preview.scheduled', ['date' => $post->published_at->translatedFormat('j M Y, H:i')]) }}
        @else
            {{ __('blog::blog.preview.draft') }}
        @endif
    </span>
    @if ($editUrl)
        <a href="{{ $editUrl }}">{{ __('blog::blog.preview.edit') }}</a>
    @endif
</div>
