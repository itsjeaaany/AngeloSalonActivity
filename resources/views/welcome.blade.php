@extends('layouts.app')

@section('title', 'Welcome - Angelo Salon')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 text-center">
        <h1 class="display-4 fw-bold mb-4">Welcome to Angelo Salon</h1>
        <p class="fs-5 text-muted mb-4">Professional Salon Management System</p>

        <div class="alert alert-info mb-4">
            <p class="mb-0">Manage your salon services, appointments, and payments all in one place.</p>
        </div>

        @auth
            <div class="btn-group" role="group">
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Go to Dashboard</a>
            </div>
        @else
            <div class="btn-group gap-2" role="group">
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Login</a>
                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">Register</a>
            </div>
        @endauth

        <hr class="my-5">

        <div class="row mt-5">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">✨ Service Management</h5>
                        <p class="card-text">Add, edit, and manage salon services with pricing and duration details.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">📅 Appointment Booking</h5>
                        <p class="card-text">Create and manage customer appointments with flexible scheduling.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">💳 Payment Processing</h5>
                        <p class="card-text">Track and manage payment transactions and payment history.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
