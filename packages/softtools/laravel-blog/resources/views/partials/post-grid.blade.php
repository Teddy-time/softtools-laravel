@if ($posts->isEmpty())
    <p class="blog-empty">{{ $empty ?? __('blog::blog.no_posts') }}</p>
@else
    <div class="blog-grid">
        @foreach ($posts as $post)
            @include('blog::partials.card', ['post' => $post, 'eager' => $loop->first && $posts->onFirstPage()])
        @endforeach
    </div>

    {{ $posts->links('blog::partials.pagination') }}
@endif
