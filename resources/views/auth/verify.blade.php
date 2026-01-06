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

                <h2 class="fw-bold text-uppercase text-center fs-18">Verify Your Email Address</h2>
                 @if (session('resent'))
                        <div class="alert alert-success" role="alert">
                            {{ __('A fresh verification link has been sent to your email address.') }}
                        </div>
                    @endif
					 {{ __('Before proceeding, please check your email for a verification link.') }}
                    {{ __('If you did not receive the email') }},
                <div class="px-4">
                       
                   <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                        @csrf

                        <div class="mb-1 text-center d-grid">
                            <button class="btn btn-danger py-2 fw-medium" type="submit">click here to request another</button>
                        </div>
                    </form>

                  
                   
                </div> <!-- end col -->
            </div> <!-- end card-body -->
        </div> <!-- end card -->

        
    </div>
@endsection
