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
        </div>
    </div>
</div>
    <div class="col-xl-5">
        <div class="card auth-card">
            <div class="card-body px-3 py-5">
                <div class="mx-auto mb-4 text-center auth-logo">
                    <a href="#" class="logo-dark">
                        <img src="/images/logo-dark.png" height="32" alt="logo dark">
                    </a>

                    <a href="#" class="logo-light">
                        <img src="/images/logo-light.png" height="28" alt="logo light">
                    </a>
                </div>

                <h2 class="fw-bold text-uppercase text-center fs-18">Reset Passwords</h2>
               

                <div class="px-4">
                       
                    <form method="POST" action="{{ route('password.update') }}" class="authentication-form">
					 @csrf
					 <input type="hidden" name="token" value="{{ request()->route('token') }}">
                        <div class="mb-3">
                            <label class="form-label" for="example-email">Email</label>
                            <input type="email" id="email" name="email"
                                class="form-control bg-light bg-opacity-50 border-light py-2"
                                placeholder="Enter your email"  value="{{ old('email') }}">
								 @error('email')
                                    <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
                                @enderror
                        </div>
                        <div class="mb-3">
						
                            <label class="form-label" for="example-password">Password</label>
                            <input type="password" id="password"
                                class="form-control bg-light bg-opacity-50 border-light py-2"
                                placeholder="Enter your password" name="password">
								@error('password')
									<span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
								@enderror
                        </div>
						<div class="mb-3">
						
                            <label class="form-label" for="password-confirm">Confirm Password</label>
                            <input type="password" id="password-confirm"
                                class="form-control bg-light bg-opacity-50 border-light py-2"
                                placeholder="Enter your password" name="password_confirmation">
								
                        </div>
                       

                        <div class="mb-1 text-center d-grid">
                            <button class="btn btn-danger py-2 fw-medium" type="submit">Reset Password</button>
                        </div>
                    </form>

                   

                   
                </div> <!-- end col -->
            </div> <!-- end card-body -->
        </div> <!-- end card -->

        
    </div>
@endsection
