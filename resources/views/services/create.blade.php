@extends('layouts.app')

@section('title', 'Add New Service')

@section('page-title', 'Add New Service')

@section('content')
<div style="max-width: 600px;">
    <div style="background: linear-gradient(135deg, #1a2332 0%, #151b28 100%); border: 1px solid #2a3f5f; border-radius: 12px; padding: 30px;">
        <form action="{{ route('services.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="name" class="form-label"><i class="fas fa-tag"></i> Service Name <span style="color: #ef4444;">*</span></label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="e.g., Manicure, Pedicure, Haircut" required>
                @error('name')
                    <div class="invalid-feedback d-block" style="color: #ef4444;">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="price" class="form-label"><i class="fas fa-dollar-sign"></i> Price (PHP) <span style="color: #ef4444;">*</span></label>
                <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}" placeholder="500.00" required>
                @error('price')
                    <div class="invalid-feedback d-block" style="color: #ef4444;">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="duration" class="form-label"><i class="fas fa-hourglass"></i> Duration (minutes) <span style="color: #ef4444;">*</span></label>
                <input type="number" class="form-control @error('duration') is-invalid @enderror" id="duration" name="duration" value="{{ old('duration') }}" placeholder="30" required>
                @error('duration')
                    <div class="invalid-feedback d-block" style="color: #ef4444;">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="form-label"><i class="fas fa-align-left"></i> Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Add a description for this service...">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback d-block" style="color: #ef4444;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <i class="fas fa-save"></i> Save Service
                </button>
                <a href="{{ route('services.index') }}" class="btn btn-secondary" style="flex: 1; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
