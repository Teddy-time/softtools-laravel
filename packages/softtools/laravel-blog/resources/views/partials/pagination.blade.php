@if ($paginator->hasPages())
    <nav class="blog-pagination" aria-label="{{ __('blog::blog.pagination') }}">
        @if ($paginator->onFirstPage())
            <span class="blog-pagination__link is-disabled">{{ __('blog::blog.previous') }}</span>
        @else
            <a class="blog-pagination__link" href="{{ $paginator->previousPageUrl() }}" rel="prev">{{ __('blog::blog.previous') }}</a>
        @endif

        <span class="blog-pagination__status">{{ __('blog::blog.page_of', ['page' => $paginator->currentPage(), 'pages' => $paginator->lastPage()]) }}</span>

        @if ($paginator->hasMorePages())
            <a class="blog-pagination__link" href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('blog::blog.next') }}</a>
        @else
            <span class="blog-pagination__link is-disabled">{{ __('blog::blog.next') }}</span>
        @endif
    </nav>
@endif
