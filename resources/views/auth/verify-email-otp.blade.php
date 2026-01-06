<form method="POST" action="{{ route('verify.email') }}">
    @csrf

    <label>Enter OTP sent to your email</label>
    <input type="text" name="otp" class="form-control" required>

    @error('otp')
        <div class="text-danger">{{ $message }}</div>
    @enderror

    <button type="submit" class="btn btn-primary mt-3">Verify Email</button>
</form>
