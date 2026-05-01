@extends('layouts.app')

@section('title', 'Welcome - Angelo Salon')

@section('content')
<div class="welcome-content">
    <div class="welcome-hero">
        <div class="welcome-hero-copy">
            <h1 class="display-4 fw-bold mb-3">Welcome to Angelo Salon</h1>
            <p class="fs-5 text-muted mb-4">Professional Salon Management System for salon owners who want fast booking, payments, and service control.</p>

            <div class="welcome-actions mb-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Go to Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg me-3">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">Register</a>
                @endauth
            </div>

            <div class="alert alert-info mb-0">
                <p class="mb-0">Manage your salon services, appointments, and payments all in one place with a modern landscape interface.</p>
            </div>
        </div>

        <div class="welcome-hero-features">
            <div class="feature-card">
                <h5> Service Management</h5>
                <p>Add, edit, and manage salon services with pricing and duration details.</p>
            </div>
            <div class="feature-card">
                <h5> Appointment Booking</h5>
                <p>Create and manage customer appointments with flexible scheduling.</p>
            </div>
            <div class="feature-card">
                <h5> Payment Processing</h5>
                <p>Track and manage payment transactions and payment history.</p>
            </div>
        </div>
    </div>
</div>
@endsection
