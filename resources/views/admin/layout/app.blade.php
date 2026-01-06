<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Panel</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Common CSS --}}
      @include('admin.layout.partials.head-css')
      <link href="{{ asset('assets/stylesheet/icon.css') }}" rel="stylesheet">
<link href="{{ asset('assets/stylesheet/custom-style.css') }}" rel="stylesheet">
     
</head>
<body>

<div id="layout-wrapper">

    @include('admin.layout.partials.topbar')
    @include('admin.layout.partials.sidebar')

    <div class="main-content">
        <div class="page-content">
            @yield('content')
        </div>

        @include('admin.layout.partials.footer')
    </div>

</div>

{{-- Common JS --}}

</body>
</html>