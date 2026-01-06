@extends('layouts.auth', ['title' => 'Login'])

@section('content')
    <div class="loginPageContBlock">
        <div class="loginPageContHead">
            <a href="{{ url('home') }}" class="logo-dark">
                <img src="{{ asset('/public-assets/images/japan-BNB-logo.png') }}" class="logo-lg" alt="logo dark">
            </a>
        </div>

        <div class="loginPageContBodyBlock">
            <div class="loginPageContBody">

            <div class="loginSecTitle">
                <h4>Welcome To Japanbnb</h4>
                <p>Please sign-in to your account and start the adventure</p>
            </div>

            <form method="POST" action="{{ route('admin.login') }}" class="authentication-form" id="loginForm">
                 @csrf
                    <div class="form-group formLabelUp">
                        <label for="example-email">{{ __('messages.login.email')}}</label>
                        <input type="email" id="email" name="email"  placeholder="{{ __('messages.login.email_placeholder') }}"  value="{{ old('email') }}">
                             <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-group formLabelUp">
                        <label for="example-password">{{ __('messages.login.password')}}</label>
                        <input type="password" id="password" placeholder="{{ __('messages.login.email_placeholder') }} " name="password">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="forGotLinksWrap">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="checkbox-signin">
                            <label class="form-check-label" for="checkbox-signin">{{__('messages.login.remember')}}</label>
                        </div>
                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="ms-1">{{ __('messages.login.reset_password')}}</a>
                            @endif
                    </div>
                    <input type="hidden" name="user_type" value="admin">
                    <div class="mb-1 text-center d-grid">
                        <button class="btn btn-dark" type="submit">{{__('messages.login.sign_in')}}</button>
                    </div>
                </form>

                    <p class="mb-0 registerLik mt-4 text-center">Don't have an account yet? 
                        <!-- {{__('messages.login.sign_up_text')}}  -->
                        <a href="{{ route('register') }}" class="ms-1">{{__('messages.login.sign_up_btn')}}</a></p>
            </div>

        </div>
        <!-- <div class="card auth-card">
            <div class="card-body px-3 py-5">
                <div class="mx-auto mb-4 text-center auth-logo">
                   

                    <a href="#" class="logo-light">
                        <img src="{{asset('images/logo-light.png')}}" height="28" alt="logo light">
                    </a>
                </div>

                <h2 class="fw-bold text-uppercase text-center fs-18">{{ __('messages.login.heading') }}</h2>
                <p class="text-muted text-center mt-1 mb-4">{{ __('messages.login.sub_heading') }}</p>

                <div class="px-4">
                      
                    
					
                </div>

                 
            </div> 
        </div>  -->

        <!--
        <p class="mt-3 fw-semibold no-span">OR sign with</p>

        <div class="text-center">
            <a href="javascript:void(0);" class="btn btn-outline-light shadow-none"><i
                    class='bx bxl-google fs-20'></i></a>
            <a href="javascript:void(0);" class="btn btn-outline-light shadow-none"><i
                    class='bx bxl-facebook fs-20'></i></a>
            <a href="javascript:void(0);" class="btn btn-outline-light shadow-none"><i
                    class='bx bxl-github fs-20'></i></a>
        </div>--->

        
    </div>
@endsection
@section('after-scripts')
<script>
 $('#loginForm').on('submit', function (e) {
        e.preventDefault(); 
        let formData = $('#loginForm').serialize();
		
        $('.has-danger').next().children().children().css({"border": ""});
		$('.is-invalid').removeClass("is-invalid");
		$('.invalid-feedback').html("");
		$('.has-danger').removeClass("has-danger");
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            success: function (response) {
                    console.log(response);
                if(response.status == 'success'){
					
					window.location.href = response.redirect_url;
					
				}
            },
            error: function (data) {
				if (data.status === 422) {			
					var errors = [];
					errors = data.responseJSON.errors
					$.each(errors, function(key, value) {				   
						$('#' + key).parent().addClass('has-danger');
						$('#' + key).addClass('is-invalid');
						$('#' + key).parent('.has-danger').find('.invalid-feedback').html(value);
						$('#' + key).next().children().children().css({
							"border": "1px solid #f86c6b"
						});
					})
				}
			}
        });
    });
	</script>
	@endsection