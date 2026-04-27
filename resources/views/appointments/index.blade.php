@extends('layouts.app')

@section('title', 'Appointments')

@section('page-title', 'Appointments')

@section('content')
<div class="section-header">
    <h2><i class="fas fa-calendar-alt"></i> Appointments</h2>
    <a href="{{ route('appointments.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> New Appointment
    </a>
</div>

@if ($appointments->isEmpty())
    <div style="background: linear-gradient(135deg, #1a2332 0%, #151b28 100%); border: 1px solid #2a3f5f; border-radius: 12px; padding: 60px 20px; text-align: center;">
        <div style="font-size: 3rem; color: #6366f1; margin-bottom: 20px;">
            <i class="fas fa-inbox"></i>
        </div>
        <h3 style="color: #e2e8f0; margin-bottom: 10px;">No Appointments Yet</h3>
        <p style="color: #a0aec0; margin-bottom: 20px;">Start by creating your first appointment booking.</p>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create First Appointment
        </a>
    </div>
@else
    <div class="table-container">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th><i class="fas fa-user"></i> Customer</th>
                    <th><i class="fas fa-spa"></i> Service</th>
                    <th><i class="fas fa-clock"></i> Date & Time</th>
                    <th><i class="fas fa-phone"></i> Contact</th>
                    <th><i class="fas fa-calendar-check"></i> Appointment</th>
                    <th><i class="fas fa-receipt"></i> Payment</th>
                    <th><i class="fas fa-cog"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($appointments as $appointment)
                    <tr>
                        <td><strong>{{ $appointment->customer_name }}</strong></td>
                        <td>{{ $appointment->service->name }}</td>
                        <td style="font-size: 0.9rem;">{{ $appointment->appointment_date->format('Y m, d H:i') }}</td>
                        <td style="font-size: 0.85rem; color: #cbd5e1;">
                            <div>{{ $appointment->customer_phone }}</div>
                            <div>{{ $appointment->customer_email }}</div>
                        </td>
                        <td>
                            <span class="badge badge-{{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span>
                        </td>
                        <td>
                            @if ($appointment->payment)
                                <span class="badge badge-{{ $appointment->payment->status }}">{{ ucfirst($appointment->payment->status) }}</span>
                            @else
                                <span class="badge" style="background: rgba(107, 114, 128, 0.2); color: #9ca3af;">No Payment</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-success btn-sm" style="padding: 6px 12px; font-size: 0.85rem;">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('appointments.destroy', $appointment) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" style="padding: 6px 12px; font-size: 0.85rem;" onclick="return confirm('Are you sure you want to delete this appointment?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
