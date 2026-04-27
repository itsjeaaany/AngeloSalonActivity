<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Angelo Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #0f1419;
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar-wrapper {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(135deg, #1a2332 0%, #0f1419 100%);
            border-right: 1px solid #2a3f5f;
            padding: 30px 20px;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 40px;
            padding: 15px;
            background: rgba(99, 102, 241, 0.1);
            border-radius: 12px;
            border: 1px solid rgba(99, 102, 241, 0.3);
        }

        .sidebar-brand h5 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 8px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 14px 16px;
            color: #a0aec0;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .sidebar-menu a i {
            width: 20px;
            text-align: center;
            margin-right: 12px;
            font-size: 1.1rem;
        }

        .sidebar-menu a:hover {
            background: rgba(99, 102, 241, 0.15);
            color: #6366f1;
            padding-left: 20px;
        }

        .sidebar-menu a.active {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: #fff;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .sidebar-footer {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
        }

        .logout-btn {
            width: 100%;
            padding: 12px 16px;
            background: rgba(220, 53, 69, 0.1);
            color: #ff6b6b;
            border: 1px solid rgba(220, 53, 69, 0.3);
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-weight: 600;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: rgba(220, 53, 69, 0.2);
            border-color: rgba(220, 53, 69, 0.5);
            color: #ff8787;
        }

        /* Main Content Styling */
        .main-wrapper {
            margin-left: 260px;
            flex: 1;
            background-color: #0f1419;
        }

        .top-bar {
            background: linear-gradient(135deg, #1a2332 0%, #151b28 100%);
            padding: 20px 30px;
            border-bottom: 1px solid #2a3f5f;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-bar h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 0.95rem;
        }

        /* Content Area */
        .content-wrapper {
            padding: 30px;
            max-width: 1400px;
            width: 100%;
        }

        /* Alerts */
        .alert {
            border: none;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
            border-left: 4px solid #22c55e;
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.1);
            color: #ff6b6b;
            border-left: 4px solid #ff6b6b;
        }

        /* Tables */
        .table-container {
            background: linear-gradient(135deg, #1a2332 0%, #151b28 100%);
            border: 1px solid #2a3f5f;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        .table {
            margin: 0;
            color: #a0aec0;
        }

        .table thead {
            background: rgba(99, 102, 241, 0.1);
            border-bottom: 2px solid #2a3f5f;
        }

        .table thead th {
            color: #000000;
            font-weight: 700;
            padding: 18px 20px;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            border: none;
        }

        .table tbody td {
            padding: 16px 20px;
            vertical-align: middle;
            border-color: #2a3f5f;
            color: #000000;
        }

        .table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #2a3f5f;
        }

        .table tbody tr:hover {
            background: rgba(99, 102, 241, 0.08);
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.4);
            color: #050505;
        }

        .btn-success {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            border: none;
            border-radius: 6px;
            padding: 8px 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            color: #fff;
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            border: none;
            border-radius: 6px;
            padding: 8px 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            color: #fff;
        }

        .btn-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            border: none;
            border-radius: 6px;
            padding: 8px 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: #fff;
        }

        .btn-warning:hover {
            transform: translateY(-2px);
            color: #fff;
        }

        /* Section Header */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .section-header h2 {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
        }

        /* Cards */
        .stat-card {
            background: linear-gradient(135deg, #1a2332 0%, #151b28 100%);
            border: 1px solid #2a3f5f;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            border-color: #6366f1;
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.2);
        }

        .stat-card h5 {
            color: #a0aec0;
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-card .value {
            color: #e2e8f0;
            font-size: 2rem;
            font-weight: 700;
        }

        /* Form Styling */
        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid #2a3f5f;
            color: #e2e8f0;
            border-radius: 8px;
            padding: 12px 16px;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(99, 102, 241, 0.1);
            border-color: #6366f1;
            color: #e2e8f0;
            box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
        }

        .form-label {
            color: #cbd5e1;
            font-weight: 600;
            margin-bottom: 8px;
        }

        /* Badge Styling */
        .badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .badge-pending {
            background: rgba(251, 191, 36, 0.2);
            color: #fbbf24;
        }

        .badge-confirmed {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
        }

        .badge-completed {
            background: rgba(34, 211, 238, 0.2);
            color: #22d3ee;
        }

        .badge-cancelled {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
        }

        .badge-unpaid {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
        }

        .badge-paid {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar-wrapper {
                width: 200px;
            }

            .main-wrapper {
                margin-left: 200px;
            }

            .content-wrapper {
                padding: 20px;
            }

            .section-header {
                flex-direction: column;
                gap: 15px;
            }
        }

        @media (max-width: 576px) {
            .sidebar-wrapper {
                width: 180px;
            }

            .main-wrapper {
                margin-left: 180px;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    @if(auth()->check())
    <!-- Sidebar -->
    <div class="sidebar-wrapper">
        <div class="sidebar-brand">
            <h5><i class="fas fa-spa"></i> Angelo Salon</h5>
        </div>

        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('dashboard') }}" class="@if(request()->route()->getName() === 'dashboard') active @endif">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('services.index') }}" class="@if(str_contains(request()->route()->getName(), 'services')) active @endif">
                    <i class="fas fa-cut"></i> Services
                </a>
            </li>
            <li>
                <a href="{{ route('appointments.index') }}" class="@if(str_contains(request()->route()->getName(), 'appointments')) active @endif">
                    <i class="fas fa-calendar-alt"></i> Appointments
                </a>
            </li>
            <li>
                <a href="{{ route('payments.index') }}" class="@if(str_contains(request()->route()->getName(), 'payments')) active @endif">
                    <i class="fas fa-credit-card"></i> Payments
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-wrapper">
        <div class="top-bar">
            <div>
                <h1>@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="user-info">
                <span>Welcome, <strong>{{ auth()->user()->name }}</strong></span>
            </div>
        </div>

        <div class="content-wrapper">
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Errors:</strong>
                    <ul class="mb-0" style="margin-top: 10px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
    @else
    <!-- Auth Pages (Login/Register) - Full Width Dark Theme -->
    <div style="min-height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 20px;">
        <div style="width: 100%; max-width: 420px;">
            <!-- Logo -->
            <div style="text-align: center; margin-bottom: 40px;">
                <h1 style="font-size: 2.5rem; font-weight: 700; color: #fff; margin-bottom: 10px;">
                    <i class="fas fa-spa"></i> Angelo Salon
                </h1>
                <p style="color: #a0aec0; font-size: 1rem;">Professional Beauty Management</p>
            </div>

            <!-- Form Container -->
            <div style="background: linear-gradient(135deg, #1a2332 0%, #151b28 100%); border: 1px solid #2a3f5f; border-radius: 12px; padding: 40px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><i class="fas fa-exclamation-circle"></i> Errors:</strong>
                        <ul class="mb-0" style="margin-top: 10px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>

            <!-- Footer Link -->
            <div style="text-align: center; margin-top: 30px; color: #a0aec0; font-size: 0.9rem;">
                @if(request()->route()->getName() === 'register')
                    Already have an account? <a href="{{ route('login') }}" style="color: #6366f1; text-decoration: none; font-weight: 600;">Login here</a>
                @else
                    Don't have an account? <a href="{{ route('register') }}" style="color: #6366f1; text-decoration: none; font-weight: 600;">Register here</a>
                @endif
            </div>
        </div>
    </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
