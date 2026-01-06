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
                <h4>Forgot your password?</h4>
                <p>A link will be sent to your email to help reset password.</p>
            </div>

             <form method="POST" action="{{ route('password.email') }}" class="authentication-form">
                 @csrf
                    <div class="form-group formLabelUp">
                        <label  for="example-email">{{ __('messages.reset_pasd_email.email') }}</label>
                        <input type="email" id="email" name="email" placeholder="{{ __('messages.reset_pasd_email.email_placeholder') }}"  value="{{ old('email') }}">
                             @error('email')
                                <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
                            @enderror
                    </div>
                    
                    

                    <div class="mb-1 text-center d-grid">
                        <button class="btn btn-dark" type="submit">{{ __('messages.reset_pasd_email.reset_btn_link') }}</button>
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
                <div class="mx-auto mb-4 text-center auth-logo">
                   
                    <a href="#" class="logo-dark">
                       
                        <img src="{{ asset('/public-assets/images/japan-BNB-logo.png') }}" class="logo-lg" alt="logo dark">
                    </a>

                    <a href="#" class="logo-light">
                        <img src="{{asset('images/logo-light.png')}}" height="28" alt="logo light">
                    </a>
                </div>

                <h2 class="fw-bold text-uppercase text-center fs-18">{{ __('messages.reset_pasd_email.heading') }}</h2>
                @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                <div class="px-4">
                       
                   

                   

                  
                </div> 
            </div> 
        </div> 

       
    </div> -->
@endsection

