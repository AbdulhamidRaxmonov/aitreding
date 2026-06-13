<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — TradeBuddy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0F1117 0%, #1A1D2E 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
        .login-card {
            background: #1E2130; border: 1px solid rgba(255,255,255,.08);
            border-radius: 1.25rem; padding: 2.5rem;
            width: 100%; max-width: 420px; color: #fff;
        }
        .login-card .logo { color: #6C63FF; font-size: 2.5rem; }
        .login-card h4 { font-weight: 700; }
        .form-control {
            background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1);
            color: #fff; border-radius: .75rem;
        }
        .form-control:focus {
            background: rgba(255,255,255,.1); color: #fff;
            border-color: #6C63FF; box-shadow: 0 0 0 .2rem rgba(108,99,255,.25);
        }
        .form-control::placeholder { color: rgba(255,255,255,.35); }
        .btn-primary { background: #6C63FF; border: none; border-radius: .75rem; padding: .75rem; }
        .btn-primary:hover { background: #5a52d5; }
        .alert-danger { border-radius: .75rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <div class="logo"><i class="bi bi-graph-up-arrow"></i></div>
            <h4 class="mt-2">TradeBuddy Admin</h4>
            <p class="text-muted small">Sign in to manage the platform</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2 small">
                <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small text-muted">Email Address</label>
                <input type="email" name="email" class="form-control"
                       placeholder="admin@tradebuddy.ai" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label small text-muted">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-600">
                <i class="bi bi-shield-lock me-2"></i>Sign In
            </button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
