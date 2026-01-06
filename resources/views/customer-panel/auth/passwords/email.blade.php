@extends('layouts.auth', ['title' => 'Login'])

@section('content')
    <div class="col-xl-5">
        <div class="card auth-card">
            <div class="card-body px-3 py-5">
                <div class="mx-auto mb-4 text-center auth-logo">
                    <a href="#" class="logo-dark">
                        <img src="{{asset('images/logo-dark.png')}}" height="32" alt="logo dark">
                    </a>

                    <a href="#" class="logo-light">
                        <img src="{{asset('images/logo-light.png')}}" height="28" alt="logo light">
                    </a>
                </div>

                <h2 class="fw-bold text-uppercase text-center fs-18">Reset Password</h2>
                @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                <div class="px-4">
                       
                    <form method="POST" action="{{ route('customer.forgot-password.submit') }}" class="authentication-form">
					 @csrf
                        <div class="mb-3">
                            <label class="form-label" for="example-email">Email Address</label>
                            <input type="email" id="email" name="email"
                                class="form-control bg-light bg-opacity-50 border-light py-2"
                                placeholder="Enter your email"  value="{{ old('email') }}">
								 @error('email')
                                    <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
                                @enderror
                        </div>
                        
                        

                        <div class="mb-1 text-center d-grid">
                            <button class="btn btn-danger py-2 fw-medium" type="submit">Send Password Reset Link</button>
                        </div>
                    </form>

                   

                  
                </div> <!-- end col -->
            </div> <!-- end card-body -->
        </div> <!-- end card -->

       
    </div>
@endsection

