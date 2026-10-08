<aside class="blog-author-box" aria-label="{{ __('blog::blog.about_author') }}">
    @if ($avatar = $author->avatarUrl())
        <img src="{{ $avatar }}" alt="" width="64" height="64" class="blog-avatar is-large" loading="lazy">
    @endif
    <div>
        <p class="blog-author-box__label">{{ __('blog::blog.about_author') }}</p>
        <p class="blog-author-box__name">
            <a href="{{ $author->url() }}" rel="author">{{ $author->name }}</a>
            @if ($author->job_title)
                <span class="blog-author-box__role">{{ $author->job_title }}</span>
            @endif
        </p>
        <p class="blog-author-box__bio">{{ $author->bio }}</p>
        @if ($links = $author->profileUrls())
            @include('blog::partials.profile-links', ['links' => $links])
        @endif
    </div>
</aside>
