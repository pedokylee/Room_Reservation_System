@extends('layouts.guest')

@section('title', 'Forgot Password')

@section('content')
    <div class="eyebrow text-uppercase fw-bold small text-primary">Password Recovery</div>
    <h1 class="mt-2 mb-2">Reset your password</h1>
    <p class="text-muted mb-4">Enter your account email and we will send a password reset link.</p>

    @if(session('status'))
        <div class="guest-status mb-3">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">
            <i class="fas fa-paper-plane me-2"></i>Send Reset Link
        </button>
    </form>

    <div class="guest-links">
        Remembered it? <a href="{{ route('login') }}">Back to sign in</a>
    </div>
@endsection
