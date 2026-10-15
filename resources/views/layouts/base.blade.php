@php($seo = \App\Support\Seo::forView($__env))
<!DOCTYPE html>
<html lang="{{ $seo->language() }}">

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
