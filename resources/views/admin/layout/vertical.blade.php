<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.partials.title-meta', ['title' => $title ?? 'Admin'])
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    @include('layouts.partials.head-css')
    <link href="{{ asset('/assets/stylesheet/icon.css') }}" rel="stylesheet">
    <link href="{{ asset('/assets/stylesheet/custom-style.css') }}" rel="stylesheet">
</head>

<body>

<div class="wrapper">


    @include('admin.layout.partials.topbar')

    @include('admin.layout.partials.sidebar')

    <div class="page-content">
        <div class="container-fluid">
            
            @include('admin.layout.partials.page-title', ['title' => $title ?? 'Admin'])
            @include('layouts.partials.message')

            @yield('content')
        </div>

        @include('admin.layout.partials.footer')
    </div>

</div>


@include('admin.layout.partials.footer-scripts')

@yield('after-scripts')
</body>
</html>
