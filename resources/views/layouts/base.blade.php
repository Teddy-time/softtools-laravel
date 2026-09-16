<!DOCTYPE html>
<html lang="en">

<head>

    @include('partials.title-meta')
    @yield('css')
    @include('partials.head-css')

</head>

<body>

    @yield('content')

    @if (config('extension.under_verification'))
        @include('partials.extension-verification-modal')
    @endif

    @include('partials.back-to-top')

    @include('partials.script-file')

    @paddleJS

    @stack('scripts')

</body>

</html>
