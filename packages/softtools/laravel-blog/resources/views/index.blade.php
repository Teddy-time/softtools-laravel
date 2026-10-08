@extends('blog::layouts.bridge')

@section('blog')
    <header class="blog-hero">
        <h1 class="blog-hero__title">{{ $heading }}</h1>
        @if ($intro)
            <p class="blog-hero__intro">{{ $intro }}</p>
        @endif
    </header>

    @include('blog::partials.post-grid', ['posts' => $posts])
@endsection
