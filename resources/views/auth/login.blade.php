<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Rekayasa Web - SI UNPAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background-image: url('{{ asset('images/unpam-campus.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
        }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.18);
            z-index: 0;
        }
        .login-box {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.86);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 10px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.28);
            padding: 2.25rem 2rem 1.75rem;
        }
        .login-title {
            color: #2563eb;
            font-weight: 600;
            text-align: center;
            margin-bottom: 1.5rem;
            font-size: 1.55rem;
        }
        .form-control {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 0.6rem 0.85rem;
            border-radius: 6px;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
        }
        .btn-login {
            background-color: #0d6efd;
            border-color: #0d6efd;
            font-weight: 500;
            padding: 0.6rem;
            border-radius: 6px;
        }
        .login-footer {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.82rem;
            color: #1e293b;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2 class="login-title">Login</h2>

        @if ($errors->any())
            <div class="alert alert-danger small py-2 mb-3" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success small py-2 mb-3" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" novalidate>
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label small text-secondary mb-1">Username</label>
                <input type="text"
                       class="form-control @error('username') is-invalid @enderror"
                       id="username"
                       name="username"
                       value="{{ old('username') }}"
                       required
                       autofocus>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label small text-secondary mb-1">Password</label>
                <input type="password"
                       class="form-control @error('password') is-invalid @enderror"
                       id="password"
                       name="password"
                       required>
            </div>

            <button type="submit" class="btn btn-primary btn-login w-100">
                Login
            </button>
        </form>

        <div class="login-footer">
            Rekayasa Web | SI UNPAM
            <div class="mt-1">
                <a href="{{ route('home') }}" class="text-decoration-none small text-primary">Kembali ke Halaman Publik</a>
            </div>
        </div>
    </div>
</body>
</html>
