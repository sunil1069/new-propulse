@extends('layouts.app', ['title' => 'Login'])

@section('content')
<div class="container">
    <h3>Select Account</h3>
    <p>Multiple accounts are linked to this email. Please choose one:</p>

    <form method="POST" action="{{ route('login.choose-account') }}">
        @csrf

        <div class="mb-3">
            <label for="user_id" class="form-label">Account</label>
            <select name="user_id" id="user_id" class="form-control" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">
                        {{-- show parent name if exists, otherwise the user name --}}
                        {{ optional($user->parent)->name ?? $user->name }}
                        (User ID: {{ $user->id }})
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Continue</button>
    </form>
</div>
@endsection
