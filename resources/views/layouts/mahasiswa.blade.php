<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SIP Non-DPP</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body>
    <nav class="tw-bg-slate-900 tw-text-white tw-px-4 md:tw-px-6 tw-py-3 tw-sticky tw-top-0 tw-z-30">
        <div class="tw-max-w-6xl tw-mx-auto tw-flex tw-items-center tw-justify-between tw-gap-4">
            {{-- Brand --}}
            <a href="{{ route('mahasiswa.dashboard') }}"
                class="tw-flex tw-items-center tw-gap-2 tw-text-white tw-no-underline">
                <div
                    class="tw-w-8 tw-h-8 tw-rounded-lg tw-bg-teal-600 tw-flex tw-items-center tw-justify-center tw-font-bold tw-text-sm">
                    NP</div>
                <span class="tw-font-semibold tw-hidden sm:tw-inline">SIP Non-DPP</span>
            </a>

            {{-- Navigasi utama (pill) --}}
            <div class="tw-flex tw-items-center tw-gap-1">
                <a href="{{ route('mahasiswa.dashboard') }}"
                    class="tw-px-3 tw-py-1.5 tw-rounded-md tw-text-sm tw-no-underline tw-transition
                      {{ request()->routeIs('mahasiswa.dashboard') ? 'tw-bg-white tw-text-slate-900 tw-font-semibold' : 'tw-text-slate-300 hover:tw-bg-white/10 hover:tw-text-white' }}">
                    Dashboard
                </a>
                <a href="{{ route('mahasiswa.tagihan.index') }}"
                    class="tw-px-3 tw-py-1.5 tw-rounded-md tw-text-sm tw-no-underline tw-transition
                      {{ request()->routeIs('mahasiswa.tagihan.*') ? 'tw-bg-white tw-text-slate-900 tw-font-semibold' : 'tw-text-slate-300 hover:tw-bg-white/10 hover:tw-text-white' }}">
                    Tagihan
                </a>
                <a href="{{ route('mahasiswa.pembayaran.riwayat') }}"
                    class="tw-px-3 tw-py-1.5 tw-rounded-md tw-text-sm tw-no-underline tw-transition
                      {{ request()->routeIs('mahasiswa.pembayaran.*') ? 'tw-bg-white tw-text-slate-900 tw-font-semibold' : 'tw-text-slate-300 hover:tw-bg-white/10 hover:tw-text-white' }}">
                    Riwayat
                </a>
            </div>

            {{-- Profil & logout --}}
            <div class="tw-flex tw-items-center tw-gap-3">
                <div class="tw-flex tw-items-center tw-gap-2">
                    <div
                        class="tw-w-8 tw-h-8 tw-rounded-full tw-bg-teal-600 tw-text-white tw-flex tw-items-center tw-justify-center tw-text-xs tw-font-semibold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span class="tw-text-sm tw-hidden md:tw-inline">{{ auth()->user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="tw-m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light tw-whitespace-nowrap">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="tw-p-4 md:tw-p-6 tw-max-w-6xl tw-mx-auto">
        @yield('content')
    </main>

    @stack('scripts')
</body>

</html>
