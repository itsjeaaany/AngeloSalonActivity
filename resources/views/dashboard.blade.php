@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('content')
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <!-- Services Card -->
    <div class="stat-card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h5>Total Services</h5>
                <div class="value">{{ \App\Models\Service::count() }}</div>
            </div>
            <div style="font-size: 2.5rem; color: #6366f1; opacity: 0.3;">
                <i class="fas fa-cut"></i>
            </div>
        </div>
    </div>

    <!-- Appointments Card -->
    <div class="stat-card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h5>Total Appointments</h5>
                <div class="value">{{ \App\Models\Appointment::count() }}</div>
            </div>
            <div style="font-size: 2.5rem; color: #22c55e; opacity: 0.3;">
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>
    </div>

    <!-- Payments Card -->
    <div class="stat-card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h5>Total Payments</h5>
                <div class="value">{{ \App\Models\Payment::count() }}</div>
            </div>
            <div style="font-size: 2.5rem; color: #f59e0b; opacity: 0.3;">
                <i class="fas fa-credit-card"></i>
            </div>
        </div>
    </div>

    <!-- Revenue Card -->
    <div class="stat-card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h5>Total Revenue</h5>
                <div class="value">PHP {{ number_format(\App\Models\Payment::where('status', 'paid')->sum('amount'), 0) }}</div>
            </div>
            <div style="font-size: 2.5rem; color: #ef4444; opacity: 0.3;">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 25px;">
    <!-- Recent Appointments -->
    <div>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin: 0; color: #e2e8f0; font-weight: 700;">
                <i class="fas fa-calendar-check"></i> Recent Appointments
            </h3>
            <a href="{{ route('appointments.index') }}" style="color: #6366f1; text-decoration: none; font-weight: 600; font-size: 0.9rem;">
                View All →
            </a>
        </div>
        
        <div class="table-container">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Appointment::latest()->take(5)->get() as $appointment)
                        <tr>
                            <td style="font-weight: 600;">{{ $appointment->customer_name }}</td>
                            <td>{{ $appointment->service->name }}</td>
                            <td>
                                <span class="badge badge-{{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: #a0aec0;">
                                <i class="fas fa-inbox"></i> No appointments yet
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pending Payments -->
    <div>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin: 0; color: #e2e8f0; font-weight: 700;">
                <i class="fas fa-hourglass-half"></i> Pending Payments
            </h3>
            <a href="{{ route('payments.index') }}" style="color: #6366f1; text-decoration: none; font-weight: 600; font-size: 0.9rem;">
                View All →
            </a>
        </div>
        
        <div class="table-container">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Payment::where('status', 'unpaid')->latest()->take(5)->get() as $payment)
                        <tr>
                            <td style="font-weight: 600;">{{ $payment->appointment->customer_name }}</td>
                            <td>PHP {{ number_format($payment->amount, 2) }}</td>
                            <td>
                                <span class="badge badge-unpaid">Unpaid</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: #a0aec0;">
                                <i class="fas fa-check-circle"></i> No pending payments
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div style="margin-top: 30px; padding: 20px; background: rgba(99, 102, 241, 0.1); border: 1px solid #2a3f5f; border-radius: 12px;">
    <div style="display: flex; align-items: center; gap: 15px;">
        <div style="font-size: 1.5rem; color: #6366f1;">
            <i class="fas fa-lightbulb"></i>
        </div>
        <div>
            <h5 style="margin: 0 0 5px 0; color: #e2e8f0; font-weight: 700;">Quick Tips</h5>
            <p style="margin: 0; color: #a0aec0; font-size: 0.9rem;">
                Use the sidebar navigation to manage services, appointments, and payments. All data syncs automatically to keep your business running smoothly.
            </p>
        </div>
    </div>
</div>
@endsection
