@extends('layouts.guest')

@section('title', 'Verify Email')

@section('content')
    <div class="eyebrow text-uppercase fw-bold small text-primary">Email Verification</div>
    <h1 class="mt-2 mb-2">Verify your account email</h1>
    <p class="text-muted mb-4">Before you continue, confirm your email address using the verification link we sent.</p>

    @if(session('status') === 'verification-link-sent')
        <div class="guest-status mb-3">
            A fresh verification link has been sent to your email address.
        </div>
    @endif

    <div class="d-grid gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-envelope-circle-check me-2"></i>Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary w-100">
                <i class="fas fa-right-from-bracket me-2"></i>Sign Out
            </button>
        </form>
    </div>
@endsection
