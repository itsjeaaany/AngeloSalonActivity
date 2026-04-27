@extends('layouts.app')

@section('title', 'Login')

@section('content')
<h3 style="color: #e2e8f0; margin-bottom: 30px; text-align: center; font-weight: 700;">Sign In to Your Account</h3>

<form action="{{ route('login') }}" method="POST">
    @csrf
    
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
        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Enter your password" required>
        @error('password')
            <div class="invalid-feedback d-block" style="color: #ef4444;">
                <i class="fas fa-exclamation-circle"></i> {{ $message }}
            </div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary w-100" style="padding: 12px; font-size: 1rem; font-weight: 600; margin-top: 10px;">
        <i class="fas fa-sign-in-alt"></i> Sign In
    </button>
</form>
@endsection
