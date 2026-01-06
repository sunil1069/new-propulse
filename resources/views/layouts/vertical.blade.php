<!DOCTYPE html>
<html lang="en" @yield('html_attribute')>

<head>

    @include('layouts.partials/title-meta', ['title' => $title])
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    @include('layouts.partials/head-css')
    <link href="{{ asset('/assets/stylesheet/icon.css') }}" rel="stylesheet">
    <link href="{{ asset('/assets/stylesheet/custom-style.css') }}" rel="stylesheet">
</head>

<body @yield('body_attribute')>

<div class="wrapper">

    @include("layouts.partials/topbar")
    @include("layouts.partials/main-nav")

    <div class="page-content">

        <div class="container-fluid">
           
            
            @include("layouts.partials/page-title",['title' => $title])
			@include("layouts.partials/message")
			
            @yield('content')
			{{ $slot ?? '' }}
        </div>

        @include("layouts.partials/footer")

        @yield('modal')
    </div>

</div>

@include("layouts.partials/right-sidebar")
@include('layouts.partials/footer-scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
jQuery.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content'),
            
        }
    });

jQuery(".cancelBtn").click(function(){
  location.reload();
});
	</script>
 @yield('after-scripts')
</body>

</html>
