@extends('layouts.app')

@section('title', 'Edit Payment')

@section('page-title', 'Edit Payment')

@section('content')
<div style="max-width: 700px;">
    <div style="background: linear-gradient(135deg, #1a2332 0%, #151b28 100%); border: 1px solid #2a3f5f; border-radius: 12px; padding: 30px;">
        <!-- Payment Info -->
        <div style="background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.3); border-radius: 8px; padding: 20px; margin-bottom: 30px;">
            <h6 style="color: #6366f1; font-weight: 700; margin-bottom: 15px;"><i class="fas fa-info-circle"></i> Payment Information</h6>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div>
                    <span style="color: #a0aec0; font-size: 0.9rem;">Customer:</span><br>
                    <strong style="color: #e2e8f0;">{{ $payment->appointment->customer_name }}</strong>
                </div>
                <div>
                    <span style="color: #a0aec0; font-size: 0.9rem;">Service:</span><br>
                    <strong style="color: #e2e8f0;">{{ $payment->appointment->service->name }}</strong>
                </div>
                <div>
                    <span style="color: #a0aec0; font-size: 0.9rem;">Amount:</span><br>
                    <strong style="color: #22c55e; font-size: 1.1rem;">PHP {{ number_format($payment->amount, 2) }}</strong>
                </div>
            </div>
        </div>

        <form action="{{ route('payments.update', $payment) }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- Payment Status -->
            <div style="margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #2a3f5f;">
                <h5 style="color: #e2e8f0; font-weight: 700; margin-bottom: 15px;"><i class="fas fa-check-circle"></i> Payment Status</h5>
                <div class="mb-4">
                    <label for="status" class="form-label">Status <span style="color: #ef4444;">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="unpaid" {{ old('status', $payment->status) === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="paid" {{ old('status', $payment->status) === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="failed" {{ old('status', $payment->status) === 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="refunded" {{ old('status', $payment->status) === 'refunded' ? 'selected' : '' }}>Refunded</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback d-block" style="color: #ef4444;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Payment Details -->
            <div style="margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #2a3f5f;">
                <h5 style="color: #e2e8f0; font-weight: 700; margin-bottom: 15px;"><i class="fas fa-credit-card"></i> Payment Details</h5>
                <div class="mb-4">
                    <label for="payment_method" class="form-label"><i class="fas fa-money-bill-wave"></i> Payment Method</label>
                    <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method">
                        <option value="">-- Select a method --</option>
                        <option value="Cash" {{ old('payment_method', $payment->payment_method) === 'Cash' ? 'selected' : '' }}>Cash</option>
                        <option value="Credit Card" {{ old('payment_method', $payment->payment_method) === 'Credit Card' ? 'selected' : '' }}>Credit Card</option>
                        <option value="Debit Card" {{ old('payment_method', $payment->payment_method) === 'Debit Card' ? 'selected' : '' }}>Debit Card</option>
                        <option value="GCash" {{ old('payment_method', $payment->payment_method) === 'GCash' ? 'selected' : '' }}>GCash</option>
                        <option value="PayMaya" {{ old('payment_method', $payment->payment_method) === 'PayMaya' ? 'selected' : '' }}>PayMaya</option>
                        <option value="Bank Transfer" {{ old('payment_method', $payment->payment_method) === 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        <option value="Other" {{ old('payment_method', $payment->payment_method) === 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('payment_method')
                        <div class="invalid-feedback d-block" style="color: #ef4444;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="payment_date" class="form-label"><i class="fas fa-calendar"></i> Payment Date</label>
                    <input type="datetime-local" class="form-control @error('payment_date') is-invalid @enderror" id="payment_date" name="payment_date" value="{{ old('payment_date', $payment->payment_date ? $payment->payment_date->format('Y-m-d\TH:i') : '') }}">
                    <small style="color: #a0aec0; font-size: 0.85rem;">Only required if status is 'Paid'</small>
                    @error('payment_date')
                        <div class="invalid-feedback d-block" style="color: #ef4444;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Notes -->
            <div class="mb-4">
                <h5 style="color: #e2e8f0; font-weight: 700; margin-bottom: 15px;"><i class="fas fa-sticky-note"></i> Notes</h5>
                <label for="notes" class="form-label">Additional Notes</label>
                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="4" placeholder="Add any additional notes...">{{ old('notes', $payment->notes) }}</textarea>
                @error('notes')
                    <div class="invalid-feedback d-block" style="color: #ef4444;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; margin-top: 30px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <i class="fas fa-save"></i> Update Payment
                </button>
                <a href="{{ route('payments.index') }}" class="btn btn-secondary" style="flex: 1; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
</div>
@endsection
