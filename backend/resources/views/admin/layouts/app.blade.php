<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — TradeBuddy Admin</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --sidebar-width: 260px;
            --primary: #6C63FF;
            --success: #00C853;
            --danger: #D50000;
            --warning: #FFD740;
            --dark-bg: #0F1117;
            --sidebar-bg: #1A1D2E;
            --card-bg: #1E2130;
        }
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            color: #fff; z-index: 1000;
            overflow-y: auto;
            transition: transform .3s;
        }
        .sidebar .brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .sidebar .brand h4 { color: var(--primary); font-weight: 700; margin: 0; }
        .sidebar .brand small { color: rgba(255,255,255,.4); font-size: .75rem; }
        .sidebar .nav-link {
            color: rgba(255,255,255,.65);
            padding: .6rem 1.25rem;
            border-radius: .5rem;
            margin: .1rem .75rem;
            display: flex; align-items: center; gap: .75rem;
            transition: all .2s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(108,99,255,.15);
            color: #fff;
        }
        .sidebar .nav-link i { font-size: 1.1rem; width: 1.2rem; }
        .sidebar .nav-section {
            font-size: .7rem; font-weight: 600; letter-spacing: .08em;
            color: rgba(255,255,255,.3); text-transform: uppercase;
            padding: 1rem 1.25rem .25rem;
        }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar {
            background: #fff; border-bottom: 1px solid #e5e7eb;
            padding: .875rem 1.5rem;
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 100;
        }
        .topbar .page-title { font-weight: 600; font-size: 1.1rem; margin: 0; }
        .page-body { padding: 1.5rem; }
        .stat-card {
            background: #fff; border-radius: 1rem;
            padding: 1.25rem; border: 1px solid #e5e7eb;
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 4px 20px rgba(0,0,0,.08); }
        .stat-icon {
            width: 3rem; height: 3rem; border-radius: .75rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem;
        }
        .badge-buy   { background: rgba(0,200,83,.15); color: #00C853; }
        .badge-sell  { background: rgba(213,0,0,.15); color: #D50000; }
        .badge-active { background: rgba(0,200,83,.15); color: #00C853; }
        .badge-premium { background: rgba(108,99,255,.15); color: var(--primary); }
        .table th { font-size: .8rem; font-weight: 600; text-transform: uppercase;
                    letter-spacing: .05em; color: #6b7280; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: #5a52d5; border-color: #5a52d5; }
        .alert { border-radius: .75rem; }
        .card { border-radius: 1rem; border: 1px solid #e5e7eb; }
        .card-header { border-radius: 1rem 1rem 0 0 !important; font-weight: 600; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="brand">
        <h4><i class="bi bi-graph-up-arrow"></i> TradeBuddy</h4>
        <small>Admin Panel</small>
    </div>

    <nav class="mt-2">
        <div class="nav-section">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard*') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-section">Management</div>
        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Users
        </a>
        <a href="{{ route('admin.subscriptions.index') }}" class="nav-link {{ request()->routeIs('admin.subscriptions*') ? 'active' : '' }}">
            <i class="bi bi-credit-card"></i> Subscriptions
        </a>
        <a href="{{ route('admin.plans.index') }}" class="nav-link {{ request()->routeIs('admin.plans*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Plans
        </a>

        <div class="nav-section">Trading</div>
        <a href="{{ route('admin.signals.index') }}" class="nav-link {{ request()->routeIs('admin.signals*') ? 'active' : '' }}">
            <i class="bi bi-activity"></i> Signals
        </a>
        <a href="{{ route('admin.analyses.index') }}" class="nav-link {{ request()->routeIs('admin.analyses*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i> Analyses
        </a>

        <div class="nav-section">Communication</div>
        <a href="{{ route('admin.notifications.index') }}" class="nav-link {{ request()->routeIs('admin.notifications*') ? 'active' : '' }}">
            <i class="bi bi-bell"></i> Push Notifications
        </a>

        <div class="nav-section">System</div>
        <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i> Settings
        </a>

        <div class="mt-4 px-3 pb-4">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </div>
    </nav>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-light d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list fs-5"></i>
            </button>
            <h5 class="page-title">@yield('title', 'Dashboard')</h5>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted small">{{ Auth::user()->name }}</span>
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                 style="width:34px;height:34px;font-size:.85rem;font-weight:700;">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
        </div>
    </div>

    <div class="page-body">
        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
