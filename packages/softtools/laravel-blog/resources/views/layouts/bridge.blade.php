{{-- Every blog page extends this view. It places the page in the configured layout. --}}
@extends(app(\SoftTools\Blog\Support\Layout::class)->view())

@php($blogLayout = app(\SoftTools\Blog\Support\Layout::class))

@foreach ($blogLayout->hostSections($meta) as $blogSection => $blogValue)
    @section($blogSection, $blogValue)
@endforeach

@push($blogLayout->headStack())
    @if ($blogLayout->rendersMetaTags())
        @include('blog::partials.head-meta', ['meta' => $meta, 'siteName' => $blogLayout->siteName()])
    @endif
    @if ($meta->isArticle())
        @include('blog::partials.article-meta', ['meta' => $meta])
    @endif
    @if (\Illuminate\Support\Facades\Route::has('blog.feed'))
        <link rel="alternate" type="application/rss+xml" title="{{ config('blog.index.title', 'Blog') }} | {{ $blogLayout->siteName() }}" href="{{ route('blog.feed') }}">
    @endif
    @if ($blogStylesheet = $blogLayout->stylesheetUrl())
        <link rel="stylesheet" href="{{ $blogStylesheet }}">
    @else
        <style>{!! $blogLayout->inlineStylesheet() !!}</style>
    @endif
    @if ($blogTheme = $blogLayout->themeStyle())
        <style>{!! $blogTheme !!}</style>
    @endif
@endpush

@if ($meta->schema)
    @push($blogLayout->schemaStack())
        <script type="application/ld+json">{!! \SoftTools\Blog\Support\StructuredData::encode($meta->schema) !!}</script>
    @endpush
@endif

@section($blogLayout->contentSection())
    @if ($blogLayout->header())
        @include($blogLayout->header())
    @endif

    <div class="blog">
        <div class="blog-container">
            @yield('blog')
        </div>
    </div>

    @if ($blogLayout->footer())
        @include($blogLayout->footer())
    @endif
@endsection
