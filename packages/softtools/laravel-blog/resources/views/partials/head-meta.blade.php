@php
    $blogMetaTitle = $meta->title.' | '.$siteName;
    $blogMetaImage = $meta->image ? url($meta->image) : null;
@endphp
@if ($meta->description)
    <meta name="description" content="{{ $meta->description }}">
@endif
<meta name="robots" content="{{ $meta->robots }}">
@if ($meta->canonical)
    <link rel="canonical" href="{{ $meta->canonical }}">
@endif
<meta property="og:type" content="{{ $meta->type }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $blogMetaTitle }}">
@if ($meta->description)
    <meta property="og:description" content="{{ $meta->description }}">
@endif
@if ($meta->canonical)
    <meta property="og:url" content="{{ $meta->canonical }}">
@endif
@if ($blogMetaImage)
    <meta property="og:image" content="{{ $blogMetaImage }}">
    @if ($meta->imageAlt)
        <meta property="og:image:alt" content="{{ $meta->imageAlt }}">
    @endif
@endif
<meta name="twitter:card" content="{{ $blogMetaImage ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $blogMetaTitle }}">
@if ($meta->description)
    <meta name="twitter:description" content="{{ $meta->description }}">
@endif
@if ($blogMetaImage)
    <meta name="twitter:image" content="{{ $blogMetaImage }}">
@endif
