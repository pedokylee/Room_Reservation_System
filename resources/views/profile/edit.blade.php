@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <section class="page-hero">
        <div>
            <div class="page-eyebrow">Account Settings</div>
            <h1 class="page-title">Manage your profile and security settings.</h1>
            <p class="page-copy">
                Update your contact details, change your password, and control account access from one secure page.
            </p>
        </div>
        <div class="hero-panel">
            <div class="hero-mini-card">
                <span>Current role</span>
                <strong>{{ ucfirst($user->role) }}</strong>
            </div>
            <div class="hero-mini-card">
                <span>Email verified</span>
                <strong>{{ $user->email_verified_at ? 'Yes' : 'No' }}</strong>
            </div>
        </div>
    </section>

    <div class="content-grid">
        <div>
            <div class="panel-card form-card">
                <div class="panel-heading">
                    <div>
                        <div class="panel-title">Profile information</div>
                        <span class="panel-subtitle">Keep your account identity and contact details up to date.</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="action-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-floppy-disk me-2"></i>Save Profile
                        </button>
                    </div>
                </form>
            </div>

            <div class="panel-card form-card section-spacer">
                <div class="panel-heading">
                    <div>
                        <div class="panel-title">Update password</div>
                        <span class="panel-subtitle">Use your current password to confirm the change.</span>
                    </div>
                </div>

                @if(session('status') === 'password-updated')
                    <div class="rrs-alert rrs-alert-success mb-3">
                        <i class="fas fa-circle-check mt-1"></i>
                        <div>Password updated successfully.</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="current_password" class="form-label">Current password</label>
                            <input type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" id="current_password" name="current_password" required autocomplete="current-password">
                            @error('current_password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label">New password</label>
                            <input type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" id="password" name="password" required autocomplete="new-password">
                            @error('password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Confirm password</label>
                            <input type="password" class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                            @error('password_confirmation', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="action-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-key me-2"></i>Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div>
            <div class="panel-card">
                <div class="panel-heading">
                    <div>
                        <div class="panel-title">Account overview</div>
                        <span class="panel-subtitle">Reference details for this signed-in account.</span>
                    </div>
                </div>

                <table class="detail-table">
                    <tr>
                        <th>Name</th>
                        <td>{{ $user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th>Role</th>
                        <td>{{ ucfirst($user->role) }}</td>
                    </tr>
                    <tr>
                        <th>Verified</th>
                        <td>{{ $user->email_verified_at ? $user->email_verified_at->format('M d, Y g:i A') : 'Not verified yet' }}</td>
                    </tr>
                </table>
            </div>

            <div class="panel-card section-spacer">
                <div class="panel-heading">
                    <div>
                        <div class="panel-title text-danger">Delete account</div>
                        <span class="panel-subtitle">This permanently removes your reservations and account access.</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('DELETE')

                    <div class="mb-3">
                        <label for="delete_password" class="form-label">Confirm password</label>
                        <input type="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror" id="delete_password" name="password" required>
                        @error('password', 'userDeletion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Delete your account permanently?');">
                        <i class="fas fa-trash me-2"></i>Delete Account
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
