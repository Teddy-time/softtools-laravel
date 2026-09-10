<!DOCTYPE html>
<html lang="en">

<head>

    @include('partials.title-meta')
    @yield('css')
    @include('partials.head-css')

</head>

<body>

    @yield('content')


    @include('partials.back-to-top')

    @include('partials.script-file')

    @paddleJS

    @stack('scripts')

</body>

</html>
