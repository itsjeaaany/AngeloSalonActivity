@extends('layouts.app')

@section('title', 'Payment Details')

@section('page-title', 'Payment Details')

@section('content')
<div style="max-width: 900px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="color: #e2e8f0; margin: 0;"><i class="fas fa-receipt"></i> Payment #{{ $payment->id }}</h2>
        <a href="{{ route('payments.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Payments
        </a>
    </div>

    <!-- Payment Summary Card -->
    <div style="background: linear-gradient(135deg, #1a2332 0%, #151b28 100%); border: 1px solid #2a3f5f; border-radius: 12px; padding: 30px; margin-bottom: 30px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; margin-bottom: 30px;">
            <div style="text-align: center;">
                <div style="color: #a0aec0; font-size: 0.9rem; margin-bottom: 5px;">Payment Amount</div>
                <div style="color: #22c55e; font-size: 2rem; font-weight: 700;">PHP {{ number_format($payment->amount, 2) }}</div>
            </div>
            <div style="text-align: center;">
                <div style="color: #a0aec0; font-size: 0.9rem; margin-bottom: 5px;">Payment Status</div>
                <div>
                    @if($payment->status === 'paid')
                        <span style="background: rgba(34, 197, 94, 0.2); color: #22c55e; padding: 8px 16px; border-radius: 20px; font-weight: 600; font-size: 0.9rem;">Paid</span>
                    @elseif($payment->status === 'unpaid')
                        <span style="background: rgba(239, 68, 68, 0.2); color: #ef4444; padding: 8px 16px; border-radius: 20px; font-weight: 600; font-size: 0.9rem;">Unpaid</span>
                    @elseif($payment->status === 'failed')
                        <span style="background: rgba(239, 68, 68, 0.2); color: #ef4444; padding: 8px 16px; border-radius: 20px; font-weight: 600; font-size: 0.9rem;">Failed</span>
                    @elseif($payment->status === 'refunded')
                        <span style="background: rgba(168, 85, 247, 0.2); color: #a855f7; padding: 8px 16px; border-radius: 20px; font-weight: 600; font-size: 0.9rem;">Refunded</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Appointment Details -->
    <div style="background: linear-gradient(135deg, #1a2332 0%, #151b28 100%); border: 1px solid #2a3f5f; border-radius: 12px; padding: 30px; margin-bottom: 30px;">
        <h5 style="color: #e2e8f0; font-weight: 700; margin-bottom: 20px;"><i class="fas fa-calendar-alt"></i> Appointment Details</h5>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
            <div>
                <h6 style="color: #a0aec0; font-weight: 600; margin-bottom: 10px;">Customer Information</h6>
                <div style="margin-bottom: 8px;"><strong style="color: #e2e8f0;">Name:</strong> <span style="color: #cbd5e1;">{{ $payment->appointment->customer_name }}</span></div>
                <div style="margin-bottom: 8px;"><strong style="color: #e2e8f0;">Email:</strong> <span style="color: #cbd5e1;">{{ $payment->appointment->customer_email }}</span></div>
                <div style="margin-bottom: 8px;"><strong style="color: #e2e8f0;">Phone:</strong> <span style="color: #cbd5e1;">{{ $payment->appointment->customer_phone }}</span></div>
            </div>
            <div>
                <h6 style="color: #a0aec0; font-weight: 600; margin-bottom: 10px;">Service Information</h6>
                <div style="margin-bottom: 8px;"><strong style="color: #e2e8f0;">Service:</strong> <span style="color: #cbd5e1;">{{ $payment->appointment->service_names }}</span></div>
                <div style="margin-bottom: 8px;"><strong style="color: #e2e8f0;">Date & Time:</strong> <span style="color: #cbd5e1;">{{ $payment->appointment->appointment_date->format('M d, Y H:i') }}</span></div>
                <div style="margin-bottom: 8px;"><strong style="color: #e2e8f0;">Status:</strong>
                    @if($payment->appointment->status === 'confirmed')
                        <span style="background: rgba(34, 197, 94, 0.2); color: #22c55e; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem;">Confirmed</span>
                    @elseif($payment->appointment->status === 'pending')
                        <span style="background: rgba(251, 191, 36, 0.2); color: #fbbf24; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem;">Pending</span>
                    @elseif($payment->appointment->status === 'completed')
                        <span style="background: rgba(59, 130, 246, 0.2); color: #3b82f6; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem;">Completed</span>
                    @elseif($payment->appointment->status === 'cancelled')
                        <span style="background: rgba(239, 68, 68, 0.2); color: #ef4444; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem;">Cancelled</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Information -->
    <div style="background: linear-gradient(135deg, #1a2332 0%, #151b28 100%); border: 1px solid #2a3f5f; border-radius: 12px; padding: 30px;">
        <h5 style="color: #e2e8f0; font-weight: 700; margin-bottom: 20px;"><i class="fas fa-credit-card"></i> Payment Information</h5>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
            <div>
                <div style="margin-bottom: 15px;">
                    <strong style="color: #e2e8f0;">Payment Method:</strong><br>
                    <span style="color: #cbd5e1;">{{ $payment->payment_method ?? 'Not specified' }}</span>
                </div>
                <div style="margin-bottom: 15px;">
                    <strong style="color: #e2e8f0;">Payment Date:</strong><br>
                    <span style="color: #cbd5e1;">{{ $payment->payment_date ? $payment->payment_date->format('M d, Y H:i') : 'Not paid yet' }}</span>
                </div>
            </div>
            <div>
                <div style="margin-bottom: 15px;">
                    <strong style="color: #e2e8f0;">Notes:</strong><br>
                    <span style="color: #cbd5e1;">{{ $payment->notes ?? 'No notes' }}</span>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 30px;">
            <a href="{{ route('payments.edit', $payment) }}" class="btn btn-warning" style="flex: 1;">
                <i class="fas fa-edit"></i> Edit Payment
            </a>
            <a href="{{ route('payments.index') }}" class="btn btn-secondary" style="flex: 1;">
                <i class="fas fa-arrow-left"></i> Back to Payments
            </a>
        </div>
    </div>
</div>
@endsection
