<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{!! $seoFullTitle !!}</title>
<meta name="description" content="{!! $seoDescription !!}">
<meta name="robots" content="{{ $seoRobots }}">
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
<meta property="og:type" content="{{ trim($__env->yieldContent('og_type')) ?: 'website' }}">
<meta property="og:site_name" content="{{ config('seo.site_name') }}">
<meta property="og:locale" content="en_US">
<meta property="og:title" content="{!! $seoFullTitle !!}">
<meta property="og:description" content="{!! $seoDescription !!}">
<meta property="og:url" content="{{ $seoCanonical }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ config('seo.default_image_alt') }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{!! $seoFullTitle !!}">
<meta name="twitter:description" content="{!! $seoDescription !!}">
<meta name="twitter:image" content="{{ $seoImage }}">
<meta name="twitter:image:alt" content="{{ config('seo.default_image_alt') }}">

<!-- favicon -->
<link href="/images/favicon.ico" rel="icon">
<link href="/images/apple-touch-icon.png" rel="apple-touch-icon" sizes="180x180">
