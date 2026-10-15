@php
    $seoFullTitle = $seo->fullTitle();
    $seoDescription = $seo->description();
    $seoCanonical = $seo->canonical();
    $seoImage = $seo->image();
    $seoImageAlt = $seo->imageAlt();
@endphp
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{!! $seoFullTitle !!}</title>
<meta name="description" content="{!! $seoDescription !!}">
<meta name="robots" content="{{ $seo->robots() }}">
<link rel="canonical" href="{{ $seoCanonical }}">
<meta name="author" content="{{ config('seo.publisher') }}">
<meta name="theme-color" content="{{ config('seo.theme_color') }}">

@if (config('seo.google_site_verification'))
<meta name="google-site-verification" content="{{ config('seo.google_site_verification') }}">
@endif
@if (config('seo.bing_site_verification'))
<meta name="msvalidate.01" content="{{ config('seo.bing_site_verification') }}">
@endif

<!-- Open Graph / Twitter -->
<meta property="og:type" content="{{ $seo->type() }}">
<meta property="og:site_name" content="{{ config('seo.site_name') }}">
<meta property="og:locale" content="{{ $seo->locale() }}">
<meta property="og:title" content="{!! $seoFullTitle !!}">
<meta property="og:description" content="{!! $seoDescription !!}">
<meta property="og:url" content="{{ $seoCanonical }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{!! $seoImageAlt !!}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{!! $seoFullTitle !!}">
<meta name="twitter:description" content="{!! $seoDescription !!}">
<meta name="twitter:image" content="{{ $seoImage }}">
<meta name="twitter:image:alt" content="{!! $seoImageAlt !!}">

<!-- favicon -->
@if (config('seo.favicon'))
<link href="{{ config('seo.favicon') }}" rel="icon">
@endif
@if (config('seo.apple_touch_icon'))
<link href="{{ config('seo.apple_touch_icon') }}" rel="apple-touch-icon" sizes="180x180">
@endif
