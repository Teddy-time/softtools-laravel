<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('page_title') - Host Site</title>
    <meta name="description" content="@yield('page_description')">
    @stack('host_head')
</head>
<body>
    <div id="host-shell">
        @yield('main')
    </div>
</body>
</html>
