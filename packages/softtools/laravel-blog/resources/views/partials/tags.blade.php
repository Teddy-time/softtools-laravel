<div class="blog-tags" aria-label="{{ __('blog::blog.tags') }}">
    @foreach ($tags as $tag)
        <a href="{{ $tag->url() }}" class="blog-tag" rel="tag">#{{ $tag->name }}</a>
    @endforeach
</div>
