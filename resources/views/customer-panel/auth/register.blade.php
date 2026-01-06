@extends('layouts.auth', ['title' => 'Sign Up'])

@section('content')
    <div class="col-xl-5">
        <div class="card auth-card">
            <div class="card-body px-3 py-5">
                <div class="mx-auto mb-4 text-center auth-logo">
                    <a href="#" class="logo-dark">
                        <img src="{{asset('images/logo-dark.png" height="32" alt="logo dark">
                    </a>

                    <a href="#" class="logo-light">
                        <img src="{{asset('images/logo-light.png')}}" height="28" alt="logo light">
                    </a>
                </div>

                <h2 class="fw-bold text-uppercase text-center fs-18">Free Account</h2>
                <p class="text-muted text-center mt-1 mb-4">New to our platform? Sign up now! It only takes a minute.</p>

                <div class="px-4">
                        
                    <form method="POST" action="{{ route('register') }}" class="authentication-form">
					@csrf
                        <div class="mb-3">
                            <label class="form-label" for="name">Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                class="form-control bg-light bg-opacity-50 border-light py-2" 
								placeholder="Enter your name"  autocomplete="name" autofocus>
								@error('name')
                                    <span class="invalid-feedback d-block" role="alert">
                                        {{ $message }}
                                    </span>
                                @enderror
						</div>
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" id="email" name="email"
                                class="form-control bg-light bg-opacity-50 border-light py-2"
                                placeholder="Enter your email" value="{{ old('email') }}"  autocomplete="email">
								@error('email')
                                    <span class="invalid-feedback d-block" role="alert">
                                        {{ $message }}
                                    </span>
                                @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" id="password" name="password"
                                class="form-control bg-light bg-opacity-50 border-light py-2"
                                placeholder="Enter your password">
								@error('password')
                                    <span class="invalid-feedback d-block" role="alert">
                                        {{ $message }}
                                    </span>
                                @enderror
                        </div>
						<div class="mb-3">
                            <label class="form-label" for="password">Confirm Password</label>
                            <input type="password" id="password-confirm" name="password_confirmation"
                                class="form-control bg-light bg-opacity-50 border-light py-2"
                                placeholder="Enter your confirm password" autocomplete="new-password">
								
                        </div>
						
                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="checkbox-signin">
                                <label class="form-check-label" for="checkbox-signin">I accept Terms and Condition</label>
                            </div>
                        </div>

                        <div class="mb-1 text-center d-grid">
                            <button class="btn btn-danger py-2" type="submit">Create Account</button>
                        </div>
                    </form>
                    <p class="mt-3 fw-semibold no-span">OR sign with</p>

                    <div class="text-center">
                        <a href="javascript:void(0);" class="btn btn-outline-light shadow-none"><i
                                class='bx bxl-google fs-20'></i></a>
                        <a href="javascript:void(0);" class="btn btn-outline-light shadow-none"><i
                                class='bx bxl-facebook fs-20'></i></a>
                        <a href="javascript:void(0);" class="btn btn-outline-light shadow-none"><i
                                class='bx bxl-github fs-20'></i></a>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end card-body -->
        </div> <!-- end card -->

        <p class="mb-0 text-center text-white">I already have an account <a href="{{ route('second', ['auth', 'login']) }}"
                class="text-reset text-unline-dashed fw-bold ms-1">Sign In</a></p>
    </div> <!-- end col -->
@endsection
