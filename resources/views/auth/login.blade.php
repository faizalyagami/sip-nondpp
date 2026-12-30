{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — SIP Non-DPP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="tw-min-h-screen tw-flex tw-items-center tw-justify-center tw-p-4">
    <div class="card tw-w-full" style="max-width:400px;" x-data="{ showPass: false }">
        <div class="card-body tw-p-6">
            <div class="tw-text-center tw-mb-6">
                <div
                    class="tw-w-12 tw-h-12 tw-rounded-xl tw-bg-slate-900 tw-mx-auto tw-flex tw-items-center tw-justify-center tw-text-white tw-font-bold tw-mb-3">
                    NP</div>
                <h4 class="tw-font-semibold tw-mb-1">SIP Non-DPP</h4>
                <p class="tw-text-slate-500 tw-text-sm tw-mb-0">Sistem Pembayaran Mata Kuliah Non-DPP</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger tw-text-sm">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label tw-text-sm">Email / NPM</label>
                    <input type="text" name="identifier" value="{{ old('identifier') }}" class="form-control"
                        required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label tw-text-sm">Password</label>
                    <div class="position-relative">
                        <input :type="showPass ? 'text' : 'password'" name="password" class="form-control pe-5"
                            required>
                        <button type="button" @click="showPass = !showPass"
                            class="btn btn-sm btn-link position-absolute top-50 end-0 translate-middle-y tw-text-slate-400 tw-no-underline"
                            tabindex="-1">
                            <i data-lucide="eye" class="tw-w-4 tw-h-4" x-show="!showPass"></i>
                            <i data-lucide="eye-off" class="tw-w-4 tw-h-4" x-show="showPass"></i>
                        </button>
                    </div>
                </div>
                <button class="btn btn-dark w-100">Masuk</button>
            </form>
            <p class="tw-text-xs tw-text-slate-500 tw-text-center tw-mt-4 tw-mb-0">
                Demo: superadmin@example.com / password
            </p>
        </div>
    </div>
</body>

</html>
