<p class="blog-author-links">
    @foreach ($links as $link)
        <a href="{{ $link }}" rel="me noopener" target="_blank">{{ parse_url($link, PHP_URL_HOST) ?: $link }}</a>
    @endforeach
</p>
