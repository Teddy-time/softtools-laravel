@php($blogLayout = app(\SoftTools\Blog\Support\Layout::class))
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $meta->title }} | {{ $blogLayout->siteName() }}</title>
    @stack($blogLayout->headStack())
    @if ($blogLayout->schemaStack() !== $blogLayout->headStack())
        @stack($blogLayout->schemaStack())
    @endif
</head>
<body class="blog-standalone">
    @yield($blogLayout->contentSection())
</body>
</html>
