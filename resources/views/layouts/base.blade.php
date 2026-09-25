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

    @if (in_array('paddle', config('payments.providers', []), true))
        @paddleJS
    @endif

    @stack('scripts')

</body>

</html>
