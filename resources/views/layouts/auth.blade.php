<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.partials/title-meta', ['title' => $title])
    @include('layouts.partials/head-css')
    <link href="{{ asset('/assets/stylesheet/custom-style.css') }}" rel="stylesheet">
</head>

<body>

    <div class="loginWrap account-pages">
        <div class="loginPageRightSide">
            @yield('content')
        </div>
        <!-- <div class="container">
            <div class="row justify-content-center">
                
            </div>
        </div> -->
    </div>

    @include('layouts.partials/footer-scripts')
    
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
jQuery.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content'),
            
        }
    });


	</script>
 @yield('after-scripts')
</body>

</html>
