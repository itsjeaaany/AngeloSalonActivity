@extends('layouts.app')

@section('title', 'Edit Appointment')

@section('page-title', 'Edit Appointment')

@section('content')
<div style="max-width: 700px;">
    <div style="background: linear-gradient(135deg, #1a2332 0%, #151b28 100%); border: 1px solid #2a3f5f; border-radius: 12px; padding: 30px;">
        <form action="{{ route('appointments.update', $appointment) }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- Service Selection -->
            <div style="margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #2a3f5f;">
                <h5 style="color: #e2e8f0; font-weight: 700; margin-bottom: 15px;"><i class="fas fa-spa"></i> Service Selection</h5>
                <div class="mb-4">
                    <label for="service_ids" class="form-label"><i class="fas fa-list"></i> Select Service(s) <span style="color: #ef4444;">*</span></label>
                    @php
                        $selectedServiceIds = old('service_ids', $appointment->service_ids ?? [$appointment->service_id]);
                    @endphp
                    <select class="form-select @error('service_ids') is-invalid @enderror" id="service_ids" name="service_ids[]" multiple size="6" required>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" {{ in_array($service->id, (array)$selectedServiceIds) ? 'selected' : '' }}>
                                {{ $service->name }} - PHP {{ number_format($service->price, 2) }} ({{ $service->duration }} mins)
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Hold Ctrl / Command to select multiple services.</small>
                    @error('service_ids')
                        <div class="invalid-feedback d-block" style="color: #ef4444;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Customer Information -->
            <div style="margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #2a3f5f;">
                <h5 style="color: #e2e8f0; font-weight: 700; margin-bottom: 15px;"><i class="fas fa-user"></i> Customer Information</h5>
                <div class="mb-4">
                    <label for="customer_name" class="form-label">Full Name <span style="color: #ef4444;">*</span></label>
                    <input type="text" class="form-control @error('customer_name') is-invalid @enderror" id="customer_name" name="customer_name" value="{{ old('customer_name', $appointment->customer_name) }}" required>
                    @error('customer_name')
                        <div class="invalid-feedback d-block" style="color: #ef4444;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="customer_phone" class="form-label"><i class="fas fa-phone"></i> Phone Number <span style="color: #ef4444;">*</span></label>
                    <input type="tel" class="form-control @error('customer_phone') is-invalid @enderror" id="customer_phone" name="customer_phone" value="{{ old('customer_phone', $appointment->customer_phone) }}" required>
                    @error('customer_phone')
                        <div class="invalid-feedback d-block" style="color: #ef4444;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="customer_email" class="form-label"><i class="fas fa-envelope"></i> Email Address <span style="color: #ef4444;">*</span></label>
                    <input type="email" class="form-control @error('customer_email') is-invalid @enderror" id="customer_email" name="customer_email" value="{{ old('customer_email', $appointment->customer_email) }}" required>
                    @error('customer_email')
                        <div class="invalid-feedback d-block" style="color: #ef4444;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Schedule -->
            <div style="margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #2a3f5f;">
                <h5 style="color: #e2e8f0; font-weight: 700; margin-bottom: 15px;"><i class="fas fa-calendar-alt"></i> Appointment Schedule</h5>
                <div class="mb-4">
                    <label for="appointment_date" class="form-label">Date & Time <span style="color: #ef4444;">*</span></label>
                    <input type="datetime-local" class="form-control @error('appointment_date') is-invalid @enderror" id="appointment_date" name="appointment_date" value="{{ old('appointment_date', $appointment->appointment_date->format('Y-m-d\TH:i')) }}" required>
                    @error('appointment_date')
                        <div class="invalid-feedback d-block" style="color: #ef4444;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Status -->
            <div class="mb-4">
                <h5 style="color: #e2e8f0; font-weight: 700; margin-bottom: 15px;"><i class="fas fa-calendar-check"></i> Appointment Status</h5>
                <label for="status" class="form-label">Status <span style="color: #ef4444;">*</span></label>
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                    <option value="pending" {{ old('status', $appointment->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ old('status', $appointment->status) === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="completed" {{ old('status', $appointment->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ old('status', $appointment->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                @error('status')
                    <div class="invalid-feedback d-block" style="color: #ef4444;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; margin-top: 30px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <i class="fas fa-save"></i> Update Appointment
                </button>
                <a href="{{ route('appointments.index') }}" class="btn btn-secondary" style="flex: 1; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
