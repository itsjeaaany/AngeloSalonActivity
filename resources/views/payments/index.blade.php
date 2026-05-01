@extends('layouts.app')

@section('title', 'Payments')

@section('page-title', 'Payments')

@section('content')
<div class="section-header">
    <h2><i class="fas fa-credit-card"></i> Payments</h2>
    <div style="display: flex; gap: 10px;">
        <div style="padding: 8px 16px; background: rgba(34, 197, 94, 0.2); border-radius: 6px; color: #22c55e; font-weight: 600; font-size: 0.9rem;">
            <i class="fas fa-check-circle"></i> Paid: PHP {{ number_format(\App\Models\Payment::where('status', 'paid')->sum('amount'), 0) }}
        </div>
        <div style="padding: 8px 16px; background: rgba(239, 68, 68, 0.2); border-radius: 6px; color: #ef4444; font-weight: 600; font-size: 0.9rem;">
            <i class="fas fa-exclamation-circle"></i> Unpaid: PHP {{ number_format(\App\Models\Payment::where('status', 'unpaid')->sum('amount'), 0) }}
        </div>
    </div>
</div>

@if ($payments->isEmpty())
    <div style="background: linear-gradient(135deg, #1a2332 0%, #151b28 100%); border: 1px solid #2a3f5f; border-radius: 12px; padding: 60px 20px; text-align: center;">
        <div style="font-size: 3rem; color: #6366f1; margin-bottom: 20px;">
            <i class="fas fa-inbox"></i>
        </div>
        <h3 style="color: #e2e8f0; margin-bottom: 10px;">No Payments Yet</h3>
        <p style="color: #a0aec0; margin-bottom: 20px;">Payments are auto-created when you book appointments.</p>
    </div>
@else
    <div class="table-container">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th><i class="fas fa-user"></i> Customer</th>
                    <th><i class="fas fa-spa"></i> Service</th>
                    <th><i class="fas fa-money-bill-wave"></i> Amount</th>
                    <th><i class="fas fa-credit-card"></i> Method</th>
                    <th><i class="fas fa-check-circle"></i> Status</th>
                    <th><i class="fas fa-calendar"></i> Date</th>
                    <th><i class="fas fa-cog"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($payments as $payment)
                    <tr>
                        <td><strong>{{ $payment->appointment->customer_name }}</strong></td>
                        <td>{{ $payment->appointment->service_names }}</td>
                        <td style="color: #22c55e; font-weight: 600;">PHP {{ number_format($payment->amount, 2) }}</td>
                        <td style="color: #cbd5e1; font-size: 0.9rem;">{{ $payment->payment_method ?? '—' }}</td>
                        <td>
                            <span class="badge badge-{{ $payment->status }}">{{ ucfirst($payment->status) }}</span>
                        </td>
                        <td style="font-size: 0.9rem; color: #cbd5e1;">
                            @if ($payment->payment_date)
                                {{ $payment->payment_date->format('M d, Y') }}
                            @else
                                <span style="color: #a0aec0;">—</span>
                            @endif
                        </td>
                        <td>
                            @if($payment->status === 'unpaid')
                                <form action="{{ route('payments.mark-paid', $payment) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm" style="padding: 6px 12px; font-size: 0.85rem; margin-right: 5px;" onclick="return confirm('Confirm payment as paid?')">
                                        <i class="fas fa-check"></i> Mark Paid
                                    </button>
                                </form>
                            @elseif($payment->status === 'paid')
                                <form action="{{ route('payments.mark-unpaid', $payment) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-warning btn-sm" style="padding: 6px 12px; font-size: 0.85rem; margin-right: 5px;" onclick="return confirm('Mark payment as unpaid?')">
                                        <i class="fas fa-undo"></i> Mark Unpaid
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('payments.show', $payment) }}" class="btn btn-primary btn-sm" style="padding: 6px 12px; font-size: 0.85rem;">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <a href="{{ route('payments.edit', $payment) }}" class="btn btn-success btn-sm" style="padding: 6px 12px; font-size: 0.85rem;">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('payments.destroy', $payment) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" style="padding: 6px 12px; font-size: 0.85rem;" onclick="return confirm('Are you sure you want to delete this payment?')">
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
