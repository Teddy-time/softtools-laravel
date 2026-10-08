{{-- Every blog page extends this view. It places the page in the configured layout. --}}
@extends(app(\SoftTools\Blog\Support\Layout::class)->view())

@php($blogLayout = app(\SoftTools\Blog\Support\Layout::class))

@foreach ($blogLayout->hostSections($meta) as $blogSection => $blogValue)
    @section($blogSection, $blogValue)
@endforeach

@push($blogLayout->headStack())
    @if ($blogStylesheet = $blogLayout->stylesheetUrl())
        <link rel="stylesheet" href="{{ $blogStylesheet }}">
    @else
        <style>{!! $blogLayout->inlineStylesheet() !!}</style>
    @endif
    @if ($blogTheme = $blogLayout->themeStyle())
        <style>{!! $blogTheme !!}</style>
    @endif
@endpush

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
