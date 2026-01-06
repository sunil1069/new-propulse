@extends('layouts.vertical', ['title' =>  __('messages.change_password.title'), 'subTitle' => 'add new password'])
@section('content')
<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-10">
        <form action="{{ url('change-password') }}" method="POST">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">{{ __('messages.change_password.heading') }}</h4>
                </div>
               <div class="card-body">
    <div class="form-group mt-1 position-relative">
        <label>{{ __('messages.change_password.current_password') }} </label>
        <input class="form-control" type="password" name="current_password" id="current_password" />
        <i class="iconoir-eye fs-18 toggle-password" data-toggle="#current_password" style="position:absolute; top: 29px; right: 15px; cursor: pointer;"></i>
        <input type="hidden" name="user_id" value="{{ auth()->user()->id }}" />
        @error('current_password')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group mt-3 position-relative">
        <label>{{ __('messages.change_password.new_password') }}</label>
        <input class="form-control" type="password" name="new_password" id="new_password" />
        <i class="iconoir-eye fs-18 toggle-password" data-toggle="#new_password" style="position:absolute; top: 29px; right: 15px; cursor: pointer;"></i>
        @error('new_password')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group mt-3 position-relative">
        <label>{{ __('messages.change_password.confirm_password') }}</label>
        <input class="form-control" type="password" name="new_password_confirmation" id="new_password_confirmation" />
        <i class="iconoir-eye fs-18 toggle-password" data-toggle="#new_password_confirmation" style="position:absolute; top: 29px; right: 15px; cursor: pointer;"></i>
        @error('new_password_confirmation')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>


            <div class="mb-3 rounded">
                <div class="row justify-content-end g-2">
                    <div class="col-lg-4">
                        <button type="submit" class="btn btn-outline-primary w-100">{{ __('messages.change_password.button') }} </button>
                    </div>
                    <div class="col-lg-2">
                        <a href="#" class="btn btn-danger w-100 cancelBtn">{{ __('messages.change_password.cancel') }}</a>
                    </div>
                </div>
            </div>
            
        </form>
    </div>
</div>

@endsection
@section('after-script')
<script>
    document.querySelectorAll('.toggle-password').forEach(icon => {
        icon.addEventListener('click', function () {
            const input = document.querySelector(this.getAttribute('data-toggle'));
            const isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');

            // Toggle between eye and eye-closed icon
            this.classList.toggle('iconoir-eye');
            this.classList.toggle('iconoir-eye-closed');
        });
    });
</script>
@endsection