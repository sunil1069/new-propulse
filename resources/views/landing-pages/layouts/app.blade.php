<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('title', 'Japan BNB')</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/stylesheet/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/stylesheet/custom-style.css') }}">
</head>
<body>
    <div class="mainWrapper">
        @include('landing-pages.layouts.header')
        @yield('content')
        @include('landing-pages.layouts.footer')
    </div>
    @yield('after-scripts')
</body>
</html>