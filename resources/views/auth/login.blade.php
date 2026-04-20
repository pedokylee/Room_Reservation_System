@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <div class="eyebrow text-uppercase fw-bold small text-primary">Access Portal</div>
    <h1 class="mt-2 mb-2">Welcome back</h1>
    <p class="text-muted mb-4">Sign in to manage reservations, approvals, check-ins, and room schedules.</p>

    @if(session('status'))
        <div class="guest-status mb-3">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <label for="password" class="form-label">Password</label>
                <a href="{{ route('password.request') }}" class="small text-decoration-none">Forgot password?</a>
            </div>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">
            <i class="fas fa-right-to-bracket me-2"></i>Sign In
        </button>
    </form>

    <div class="guest-links">
        <div>Need an account? <a href="{{ route('register') }}">Create one</a></div>
        <div class="mt-3 small">
            Demo access: admin@example.com, observer@example.com, or user@example.com with password password
        </div>
    </div>
@endsection
