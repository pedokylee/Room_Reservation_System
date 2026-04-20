@extends('layouts.guest')

@section('title', 'Confirm Password')

@section('content')
    <div class="eyebrow text-uppercase fw-bold small text-primary">Secure Action</div>
    <h1 class="mt-2 mb-2">Confirm your password</h1>
    <p class="text-muted mb-4">This extra confirmation protects account changes and sensitive actions.</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="mb-3">
            <label for="password" class="form-label">Current password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">
            <i class="fas fa-shield-halved me-2"></i>Confirm
        </button>
    </form>
@endsection
