@extends('blog::layouts.bridge')

@section('blog')
    @if ($preview ?? false)
        @include('blog::partials.preview-banner', ['post' => $post, 'editUrl' => $editUrl ?? null])
    @endif

    <article class="blog-article">
        <nav class="blog-breadcrumb" aria-label="{{ __('blog::blog.breadcrumb') }}">
            <a href="{{ route('blog.index') }}">{{ config('blog.index.title', __('blog::blog.blog')) }}</a>
            @if ($post->category)
                <span aria-hidden="true">/</span>
                @if ($post->category->url())
                    <a href="{{ $post->category->url() }}">{{ $post->category->name }}</a>
                @else
                    <span>{{ $post->category->name }}</span>
                @endif
            @endif
        </nav>

        <header class="blog-article__header">
            <h1 class="blog-article__title">{{ $post->title }}</h1>
            @if ($post->excerpt)
                <p class="blog-lead">{{ $post->excerpt }}</p>
            @endif
            @include('blog::partials.post-meta', ['post' => $post, 'withUpdated' => true])
        </header>

        @if ($image = $post->featuredImageUrl())
            <figure class="blog-figure">
                <img src="{{ $image }}" alt="{{ $post->featured_image_alt }}" width="1200" height="630" fetchpriority="high" decoding="async">
            </figure>
        @endif

        @php($toc = $post->tableOfContents())

        <div @class(['blog-article__layout', 'has-toc' => count($toc) >= 2])>
            @if (count($toc) >= 2)
                @include('blog::partials.toc', ['toc' => $toc])
            @endif

            <div class="blog-article__main">
                <div class="blog-prose">
                    {!! $post->html() !!}
                </div>

                @if ($faq = $post->faqItems())
                    @include('blog::partials.faq', ['items' => $faq])
                @endif

                @if ($post->tags->isNotEmpty())
                    @include('blog::partials.tags', ['tags' => $post->tags])
                @endif

                @if ($post->author && $post->author->bio)
                    @include('blog::partials.author-box', ['author' => $post->author])
                @endif
            </div>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="blog-related" aria-labelledby="blog-related-title">
            <h2 id="blog-related-title" class="blog-section-title">{{ __('blog::blog.related') }}</h2>
            <div class="blog-grid">
                @foreach ($related as $relatedPost)
                    @include('blog::partials.card', ['post' => $relatedPost])
                @endforeach
            </div>
        </section>
    @endif
@endsection
