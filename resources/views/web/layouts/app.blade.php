<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('description', 'Dream Capture')">
    <title>@yield('title', 'Dream Capture')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Common styles for all "new-" pages --}}
    <link rel="stylesheet" href="{{ asset('css/web/common/common.css') }}">

    @yield('styles')
</head>
<body>
    @include('web.partials.new-navbar')

    @yield('content')

    @include('web.partials.new-footer')
    @include('web.partials.new-scripts')

    @yield('scripts')
</body>
</html>
