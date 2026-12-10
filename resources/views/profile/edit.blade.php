@extends('layout.app')

@section('title', 'Settings | ZETSE')

@section('content')

<div class="mb-4 text-center mx-auto" style="max-width:640px">
    <h3 class="fw-bold mb-2">Settings</h3>
    <p class="text-secondary small mb-0">Manage your profile and password.</p>
</div>

<div class="mx-auto" style="max-width:640px">

    @if (session('status') === 'profile-updated')
        <div class="alert alert-success rounded-3">Profile updated.</div>
    @endif
    @if (session('status') === 'password-updated')
        <div class="alert alert-success rounded-3">Password updated.</div>
    @endif

    {{-- Profile --}}
    <div class="content-card p-4 mb-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-person me-2"></i>Profile Information</h6>
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label class="form-label fw-semibold small">Name</label>
                <input type="text" name="name" class="form-control rounded-3" value="{{ old('name', $user->name) }}" required>
                @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold small">Email</label>
                <input type="email" name="email" class="form-control rounded-3" value="{{ old('email', $user->email) }}" required>
                @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <button class="btn btn-primary px-4">
                <i class="bi bi-check-lg me-1"></i> Save
            </button>
        </form>
    </div>

    {{-- Password --}}
    <div class="content-card p-4 mb-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-lock me-2"></i>Update Password</h6>
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold small">Current Password</label>
                <input type="password" name="current_password" class="form-control rounded-3" required>
                @error('current_password', 'updatePassword') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">New Password</label>
                <input type="password" name="password" class="form-control rounded-3" required>
                @error('password', 'updatePassword') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold small">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control rounded-3" required>
            </div>

            <button class="btn btn-primary px-4">
                <i class="bi bi-check-lg me-1"></i> Save
            </button>
        </form>
    </div>

    {{-- Delete --}}
    <div class="content-card p-4 mb-4" style="border:1px solid #fecaca">
        <h6 class="fw-bold mb-2 text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Delete Account</h6>
        <p class="text-secondary small">Once deleted, all your data is permanently removed.</p>
        <form method="POST" action="{{ route('profile.destroy') }}"
              onsubmit="return confirm('Delete your account for good?')">
            @csrf
            @method('DELETE')

            <div class="mb-3">
                <input type="password" name="password" class="form-control rounded-3" placeholder="Password" required>
                @error('password', 'userDeletion') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <button class="btn btn-danger px-4">
                <i class="bi bi-trash me-1"></i> Delete Account
            </button>
        </form>
    </div>

</div>

@endsection
