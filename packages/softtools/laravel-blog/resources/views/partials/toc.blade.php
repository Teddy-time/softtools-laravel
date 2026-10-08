<nav class="blog-toc" aria-labelledby="blog-toc-title">
    <p id="blog-toc-title" class="blog-toc__title">{{ __('blog::blog.on_this_page') }}</p>
    <ol>
        @foreach ($toc as $heading)
            <li class="blog-toc__item is-level-{{ $heading['level'] }}">
                <a href="#{{ $heading['id'] }}">{{ $heading['text'] }}</a>
            </li>
        @endforeach
    </ol>
</nav>
