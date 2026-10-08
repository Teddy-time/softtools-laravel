@extends('blog::layouts.bridge')

@section('blog')
    <header class="blog-hero">
        @if ($author?->avatarUrl())
            <img src="{{ $author->avatarUrl() }}" alt="" width="96" height="96" class="blog-avatar is-hero">
        @endif
        @if ($eyebrow)
            <p class="blog-hero__eyebrow">{{ $eyebrow }}</p>
        @endif
        <h1 class="blog-hero__title">{{ $heading }}</h1>
        @if ($author?->job_title)
            <p class="blog-hero__role">{{ $author->job_title }}</p>
        @endif
        @if ($intro ?? $author?->bio)
            <p class="blog-hero__intro">{{ $intro ?? $author->bio }}</p>
        @endif
        @if ($author && $links = $author->profileUrls())
            @include('blog::partials.profile-links', ['links' => $links])
        @endif
        @if (config('blog.search', true) && ($search !== '' || request()->routeIs('blog.index')))
            @include('blog::partials.search', ['search' => $search])
        @endif
    </header>

    @include('blog::partials.post-grid', ['posts' => $posts, 'empty' => $search !== '' ? __('blog::blog.no_results') : null])
@endsection
