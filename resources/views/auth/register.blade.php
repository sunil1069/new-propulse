@extends('layouts.auth', ['title' => 'Sign Up'])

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
                    <h4>{{ __('messages.register.heading') }}</h4>
                    <p>{{ __('messages.register.sub_heading') }}</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="authentication-form" id="registerForm">
                    @csrf

                    {{-- Row 1: Name + Email --}}
                        <div class="form-group formLabelUp">
                            <label for="name">{{ __('messages.register.name') }}</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="{{ __('messages.register.name_placeholder') }}" autocomplete="name" autofocus />
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="form-group formLabelUp">
                            <label for="email">{{ __('messages.register.email') }}</label>
                            <input type="email" id="email" name="email" placeholder="{{ __('messages.register.email_placeholder') }}" value="{{ old('email') }}" autocomplete="email">
                            <div class="invalid-feedback"></div>
                        </div>
                    

                    {{-- Row 2: Password + Confirm Password --}}
                    
                    <div class="form-group formLabelUp">
                        <label for="password">{{ __('messages.register.password') }}</label>
                        <input type="password" id="password" name="password" placeholder="{{ __('messages.register.password_placeholder') }}">
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group formLabelUp">
                        <label for="password-confirm">{{ __('messages.register.confrmpassword') }}</label>
                        <input type="password" id="password-confirm" name="password_confirmation" placeholder="{{ __('messages.register.conform_pass_placeholder') }}" autocomplete="new-password">
                    </div>
                    

                    {{-- Row 3: City + Zip Code --}}
                    
                    <div class="form-group formLabelUp">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" placeholder="Enter your city" value="{{ old('city') }}">
                    </div>

                    <div class="form-group formLabelUp">
                        <label  for="zip_code">Zip Code</label>
                        <input type="text" id="zip_code" name="zip_code" placeholder="Enter zip code" value="{{ old('zip_code') }}">
                    </div>
                    

                    {{-- Row 4: Office Address + Country --}}
                    
                    <div class="form-group formLabelUp">
                        <label  for="office_address">Office Address</label>
                        <input type="text" id="office_address" name="office_address" placeholder="Enter office address" value="{{ old('office_address') }}">
                    </div>

                    <div class="form-group formLabelUp">
                        <label  for="country">Country</label>
                        <input type="text" id="country" name="country" placeholder="Enter country" value="{{ old('country') }}">
                    </div>
                    

                    {{-- Terms Checkbox --}}
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="checkbox-signin">
                            <label class="form-check-label" for="checkbox-signin">
                                {{ __('messages.register.term_condition') }}
                            </label>
                        </div>
                    </div>

                    <input type="hidden" name="user_type" value="host">

                    {{-- Submit Button --}}
                    <div class="mb-1 text-center d-grid">
                        <button class="btn btn-dark" type="submit">{{ __('messages.register.button') }}</button>
                    </div>
                </form>

                <p class="mb-0 text-center registerLik mt-4 ">
                    {{ __('messages.register.have_an_account') }}
                    <a href="{{ url('login') }}" class="text-reset text-unline-dashed fw-bold ms-1">
                        {{ __('messages.register.sign_in') }}
                    </a>
                </p>

            </div>
        </div>
</div>
<!-- <div class="col-xl-5">
    <div class="card auth-card">
        <div class="card-body px-3 py-5">
            

            <div class="px-4">
                
            </div>
        </div>
    </div>

    
</div> -->

<!-- <div class="mx-auto mb-4 text-center auth-logo">
                <img src="{{ asset('/public-assets/images/japan-BNB-logo.png') }}" class="logo-lg" alt="logo dark">
            </div>

            <h2 class="fw-bold text-uppercase text-center fs-18">{{ __('messages.register.heading') }}</h2>
            <p class="text-muted text-center mt-1 mb-4">
                {{ __('messages.register.sub_heading') }}
            </p> -->
 <!-- end col -->
@endsection
@section('after-scripts')
<script>
 $('#registerForm').on('submit', function (e) {
        e.preventDefault(); 
        let formData = $('#registerForm').serialize();
        let urls = $(this).attr('action');  
       // alert(urls);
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
                if (response.redirect_url) {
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