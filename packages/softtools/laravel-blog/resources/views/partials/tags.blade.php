<div class="blog-tags" aria-label="{{ __('blog::blog.tags') }}">
    @foreach ($tags as $tag)
        <span class="blog-tag">#{{ $tag->name }}</span>
    @endforeach
</div>
