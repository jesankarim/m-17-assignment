<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'My Website')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ time() }}">

    @stack('styles')
</head>
<body>

    @include('test.components.nav')
    @include('test.components.header')

    <main>
        @yield('content')
    </main>

    @include('test.components.footer')

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

   
</body>
</html>
