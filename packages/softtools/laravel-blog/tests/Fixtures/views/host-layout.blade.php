<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('page_title') - Host Site</title>
    <meta name="description" content="@yield('page_description')">
    @hasSection('page_canonical')
        <link rel="canonical" href="@yield('page_canonical')">
    @endif
    @stack('host_head')
</head>
<body>
    <div id="host-shell">
        @yield('main')
    </div>
    @stack('host_scripts')
</body>
</html>
