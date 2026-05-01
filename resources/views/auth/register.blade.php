@extends('layouts.app')

@section('title', 'Register')

@section('content')
<h3>Create Your Salon Account</h3>
<p class="auth-form-text">Register now to start managing services, bookings, and payments with a beautiful dashboard.</p>

<form action="{{ route('register') }}" method="POST">
    @csrf
    
    <div class="mb-4">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Enter your full name" required>
        @error('name')
            <div class="invalid-feedback d-block" style="color: #ef4444;">
                <i class="fas fa-exclamation-circle"></i> {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required>
        @error('email')
            <div class="invalid-feedback d-block" style="color: #ef4444;">
                <i class="fas fa-exclamation-circle"></i> {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Enter password (min 6 characters)" required>
        @error('password')
            <div class="invalid-feedback d-block" style="color: #ef4444;">
                <i class="fas fa-exclamation-circle"></i> {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm password" required>
    </div>

    <button type="submit" class="btn btn-primary auth-submit-btn w-100 mt-3">
        <i class="fas fa-user-plus"></i> Create Account
    </button>
</form>
@endsection
