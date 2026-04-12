<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('description', 'Dream Capture')">
    <title>@yield('title', 'Dream Capture')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('web/dc-logo.jpeg') }}?v=5">
    <link rel="shortcut icon" href="{{ asset('web/dc-logo.jpeg') }}?v=5">
    <link rel="apple-touch-icon" href="{{ asset('web/dc-logo.jpeg') }}?v=5">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/web/common.css') }}">

    @yield('styles')
</head>
<body>
    @include('web.navbar')

    @yield('content')

    @include('web.footer')

    <script src="{{ asset('js/web/common.js') }}"></script>
    @yield('scripts')

</body>
</html>
