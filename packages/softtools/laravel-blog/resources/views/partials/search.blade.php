<form class="blog-search" role="search" method="get" action="{{ route('blog.index') }}">
    <label for="blog-search-input" class="blog-sr-only">{{ __('blog::blog.search_label') }}</label>
    <input id="blog-search-input" type="search" name="q" value="{{ $search }}" maxlength="100"
           placeholder="{{ __('blog::blog.search_placeholder') }}">
    <button type="submit">{{ __('blog::blog.search_button') }}</button>
</form>
