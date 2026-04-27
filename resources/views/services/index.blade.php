@extends('layouts.app')

@section('title', 'Services')

@section('page-title', 'Services')

@section('content')
<div class="section-header">
    <h2><i class="fas fa-cut"></i> Services</h2>
    <a href="{{ route('services.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Service
    </a>
</div>

@if ($services->isEmpty())
    <div style="background: linear-gradient(135deg, #1a2332 0%, #151b28 100%); border: 1px solid #2a3f5f; border-radius: 12px; padding: 60px 20px; text-align: center;">
        <div style="font-size: 3rem; color: #6366f1; margin-bottom: 20px;">
            <i class="fas fa-inbox"></i>
        </div>
        <h3 style="color: #e2e8f0; margin-bottom: 10px;">No Services Yet</h3>
        <p style="color: #a0aec0; margin-bottom: 20px;">Get started by creating your first salon service.</p>
        <a href="{{ route('services.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create First Service
        </a>
    </div>
@else
    <div class="table-container">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th><i class="fas fa-tag"></i> Name</th>
                    <th><i class="fas fa-dollar-sign"></i> Price</th>
                    <th><i class="fas fa-hourglass"></i> Duration</th>
                    <th><i class="fas fa-align-left"></i> Description</th>
                    <th><i class="fas fa-cog"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($services as $service)
                    <tr>
                        <td><strong>{{ $service->name }}</strong></td>
                        <td><span style="color: #22c55e; font-weight: 600;">PHP {{ number_format($service->price, 2) }}</span></td>
                        <td>{{ $service->duration }} <small style="color: #a0aec0;">mins</small></td>
                        <td style="color: #cbd5e1; font-size: 0.9rem;">{{ Str::limit($service->description, 40) }}</td>
                        <td>
                            <a href="{{ route('services.edit', $service) }}" class="btn btn-success btn-sm" style="padding: 6px 12px; font-size: 0.85rem;">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('services.destroy', $service) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" style="padding: 6px 12px; font-size: 0.85rem;" onclick="return confirm('Are you sure you want to delete this service?')">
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
