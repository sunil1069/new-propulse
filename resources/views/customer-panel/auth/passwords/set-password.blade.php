@extends('layouts.auth', ['title' => 'Set Password'])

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

                <h2 class="fw-bold text-uppercase text-center fs-18">Customer Set Password</h2>
                @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                <div class="px-4">
                       
                   <form method="POST" action="{{route('customer.set-password.submit')}}">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" id="password" name="password"
                                class="form-control bg-light bg-opacity-50 border-light py-2 @error('password') is-invalid @enderror"
                                 autocomplete="current-password" >
								 @error('password')
                                    <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
                                @enderror
                        </div>
                        <input type="hidden" name="token" value="{{$token}}">
                             <div class="mb-3">
                            <label class="form-label" for="password">Password Confirmation</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-control bg-light bg-opacity-50 border-light py-2 @error('password_confirmation') is-invalid @enderror"
                                 autocomplete="password confirmation" >
								 @error('password_confirmation')
                                    <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
                                @enderror
                        </div>

                        <div class="mb-1 text-center d-grid">
                            <button class="btn btn-danger py-2 fw-medium" type="submit">Set Password</button>
                        </div>
                    </form>

                 

                  
                </div> <!-- end col -->
            </div> <!-- end card-body -->
        </div> <!-- end card -->

       
    </div>
@endsection
