@extends('layouts.auth', ['title' => 'Login'])

@section('content')
    <div class="col-xl-5">
        <div class="card auth-card">
            <div class="card-body px-3 py-5">
                <div class="mx-auto mb-4 text-center auth-logo">
                    <a href="{{ route('any', 'index') }}" class="logo-dark">
                        <img src="/images/logo-dark.png" height="32" alt="logo dark">
                    </a>

                    <a href="{{ route('any', 'index') }}" class="logo-light">
                        <img src="/images/logo-light.png" height="28" alt="logo light">
                    </a>
                </div>

                <h2 class="fw-bold text-uppercase text-center fs-18">Confirm Password</h2>
                <p class="text-muted text-center mt-1 mb-4">Please confirm your password before continuing.</p>

                <div class="px-4">
                       
                    <form method="POST" action="{{ route('password.confirm') }}" class="authentication-form">
					 @csrf
                       
                        <div class="mb-3">
						
                            <label class="form-label" for="example-password">Password</label>
                            <input type="password" id="password"
                                class="form-control bg-light bg-opacity-50 border-light py-2"
                                placeholder="Enter your password" name="password">
								@error('password')
									<span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
								@enderror
                        </div>
                       

                        <div class="mb-1 text-center d-grid">
                            <button class="btn btn-danger py-2 fw-medium" type="submit">Confirm Password</button>
                        </div>
                    </form>

                  
                   
                </div> <!-- end col -->
            </div> <!-- end card-body -->
        </div> <!-- end card -->

        
    </div>
@endsection
