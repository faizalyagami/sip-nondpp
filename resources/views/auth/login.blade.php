{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — SIP Non-DPP</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- TIDAK memakai @vite di halaman login agar tidak pernah hang --}}
    <style>
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            background: #F8FAFC;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            border: 1px solid #E2E8F0;
            border-radius: .75rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .06);
            background: #fff;
        }

        .login-brand {
            width: 48px;
            height: 48px;
            border-radius: .75rem;
            background: #0F172A;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin: 0 auto 0.75rem;
        }
    </style>
</head>

<body>
    <div class="login-card p-4">
        <div class="text-center mb-4">
            <div class="login-brand">NP</div>
            <h4 class="fw-semibold mb-1">SIP Non-DPP</h4>
            <p class="text-muted small mb-0">Sistem Pembayaran Mata Kuliah Non-DPP</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger small">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label small">Email / NPM</label>
                <input type="text" name="identifier" value="{{ old('identifier') }}" class="form-control" required
                    autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label small">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-dark w-100">Masuk</button>
        </form>

        <p class="text-muted small text-center mt-4 mb-0">
            Demo: superadmin@example.com / password
        </p>
    </div>
</body>

</html>
