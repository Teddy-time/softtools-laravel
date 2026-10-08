@php
    // Inline @section values are already HTML-escaped by Blade.
    $seoTitle = trim($__env->yieldContent('title'));
    $seoFullTitle = ($seoTitle !== '' ? $seoTitle.' | ' : '').e(config('seo.site_name'));
    $seoDescription = trim($__env->yieldContent('meta_description')) ?: e(config('seo.default_description'));
    $seoRobots = trim($__env->yieldContent('robots')) ?: 'index,follow';
    $seoBaseUrl = rtrim(config('app.url'), '/');
    $seoCanonical = html_entity_decode(trim($__env->yieldContent('canonical')), ENT_QUOTES | ENT_HTML5)
        ?: $seoBaseUrl.'/'.(request()->path() === '/' ? '' : request()->path());
    $seoImagePath = trim($__env->yieldContent('og_image')) ?: config('seo.default_image');
    $seoImageAlt = trim($__env->yieldContent('og_image_alt')) ?: e(config('seo.default_image_alt'));
    $seoImage = str_starts_with($seoImagePath, 'http') ? $seoImagePath : $seoBaseUrl.$seoImagePath;
@endphp
<!DOCTYPE html>
<html lang="en">

<head>

    @include('partials.title-meta')
    @include('partials.google-tag')
    <x-ad-pixels />
    @stack('head')
    @yield('css')
    @include('partials.head-css')
    @include('partials.structured-data')

</head>

<body>

    @yield('content')

    @if (config('extension.under_verification'))
        @include('partials.extension-verification-modal')
    @endif

    @include('partials.back-to-top')

    @include('partials.script-file')

    @if (in_array('paddle', config('payments.providers', []), true))
        @paddleJS
    @endif

    @stack('scripts')

</body>

</html>
