@if ($meta->publishedTime)
    <meta property="article:published_time" content="{{ $meta->publishedTime }}">
@endif
@if ($meta->modifiedTime)
    <meta property="article:modified_time" content="{{ $meta->modifiedTime }}">
@endif
@if ($meta->section)
    <meta property="article:section" content="{{ $meta->section }}">
@endif
@foreach ($meta->tags as $blogMetaTag)
    <meta property="article:tag" content="{{ $blogMetaTag }}">
@endforeach
