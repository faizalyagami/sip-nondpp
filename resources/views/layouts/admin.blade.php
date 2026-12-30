{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SIP Non-DPP</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap"
        rel="stylesheet">

    {{-- Bootstrap 5 CSS (CDN, cepat & stabil) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Vite: Tailwind + JS (Bootstrap JS, Alpine, Swal, Lucide, Chart) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body>
    {{-- Root Alpine untuk state sidebar --}}
    <div x-data="{ collapsed: false, mobileOpen: false }" class="tw-flex tw-min-h-screen">

        {{-- Backdrop mobile --}}
        <div x-show="mobileOpen" x-transition.opacity @click="mobileOpen = false" class="sidebar-backdrop d-lg-none"
            style="display:none"></div>

        {{-- SIDEBAR --}}
        <aside class="app-sidebar tw-flex tw-flex-col tw-px-3 tw-py-4"
            :class="{ 'collapsed': collapsed, 'mobile-open': mobileOpen }">

            {{-- Brand --}}
            <div class="tw-flex tw-items-center tw-justify-between tw-px-2 tw-mb-6">
                <div class="tw-flex tw-items-center tw-gap-2">
                    <div
                        class="tw-w-8 tw-h-8 tw-rounded-lg tw-bg-teal-600 tw-flex tw-items-center tw-justify-center tw-text-white tw-font-bold tw-text-sm">
                        NP</div>
                    <span class="brand-text tw-text-white tw-font-bold tw-text-base tw-whitespace-nowrap">SIP
                        Non-DPP</span>
                </div>
                <button type="button" @click="collapsed = !collapsed"
                    class="tw-text-slate-400 hover:tw-text-white d-none d-lg-inline-flex" aria-label="Toggle sidebar">
                    <i data-lucide="panel-left-close" class="tw-w-5 tw-h-5"></i>
                </button>
            </div>

            {{-- Navigation --}}
            <nav class="tw-flex-1 tw-space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                    class="tw-flex tw-items-center tw-gap-3 tw-px-3 tw-py-2 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-dashboard" class="tw-w-5 tw-h-5 tw-flex-shrink-0"></i>
                    <span class="nav-label">Dashboard</span>
                </a>
                <a href="{{ route('admin.mahasiswa.index') }}"
                    class="tw-flex tw-items-center tw-gap-3 tw-px-3 tw-py-2 {{ request()->routeIs('admin.mahasiswa.*') ? 'active' : '' }}">
                    <i data-lucide="users" class="tw-w-5 tw-h-5 tw-flex-shrink-0"></i>
                    <span class="nav-label">Mahasiswa</span>
                </a>
                <a href="{{ route('admin.mata-kuliah.index') }}"
                    class="tw-flex tw-items-center tw-gap-3 tw-px-3 tw-py-2 {{ request()->routeIs('admin.mata-kuliah.*') ? 'active' : '' }}">
                    <i data-lucide="book-open" class="tw-w-5 tw-h-5 tw-flex-shrink-0"></i>
                    <span class="nav-label">Mata Kuliah</span>
                </a>
                <a href="{{ route('admin.tahun-akademik.index') }}"
                    class="tw-flex tw-items-center tw-gap-3 tw-px-3 tw-py-2 {{ request()->routeIs('admin.tahun-akademik.*') ? 'active' : '' }}">
                    <i data-lucide="calendar" class="tw-w-5 tw-h-5 tw-flex-shrink-0"></i>
                    <span class="nav-label">Tahun Akademik</span>
                </a>
                <a href="{{ route('admin.tarif.index') }}"
                    class="tw-flex tw-items-center tw-gap-3 tw-px-3 tw-py-2 {{ request()->routeIs('admin.tarif.*') ? 'active' : '' }}">
                    <i data-lucide="tags" class="tw-w-5 tw-h-5 tw-flex-shrink-0"></i>
                    <span class="nav-label">Tarif</span>
                </a>
                <a href="{{ route('admin.perwalian.index') }}"
                    class="tw-flex tw-items-center tw-gap-3 tw-px-3 tw-py-2 {{ request()->routeIs('admin.perwalian.*') ? 'active' : '' }}">
                    <i data-lucide="user-check" class="tw-w-5 tw-h-5 tw-flex-shrink-0"></i>
                    <span class="nav-label">Perwalian</span>
                </a>
                <a href="{{ route('admin.tagihan.index') }}"
                    class="tw-flex tw-items-center tw-gap-3 tw-px-3 tw-py-2 {{ request()->routeIs('admin.tagihan.*') ? 'active' : '' }}">
                    <i data-lucide="file-text" class="tw-w-5 tw-h-5 tw-flex-shrink-0"></i>
                    <span class="nav-label">Tagihan</span>
                </a>
                <a href="{{ route('admin.verifikasi.index') }}"
                    class="tw-flex tw-items-center tw-gap-3 tw-px-3 tw-py-2 {{ request()->routeIs('admin.verifikasi.*') ? 'active' : '' }}">
                    <i data-lucide="check-circle" class="tw-w-5 tw-h-5 tw-flex-shrink-0"></i>
                    <span class="nav-label">Verifikasi</span>
                </a>
                <a href="{{ route('admin.pembayaran.index') }}"
                    class="tw-flex tw-items-center tw-gap-3 tw-px-3 tw-py-2 {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
                    <i data-lucide="receipt" class="tw-w-5 tw-h-5 tw-flex-shrink-0"></i>
                    <span class="nav-label">Riwayat Pembayaran</span>
                </a>
                <a href="{{ route('admin.laporan.index') }}"
                    class="tw-flex tw-items-center tw-gap-3 tw-px-3 tw-py-2 {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                    <i data-lucide="bar-chart-3" class="tw-w-5 tw-h-5 tw-flex-shrink-0"></i>
                    <span class="nav-label">Laporan</span>
                </a>
                {{-- Menu Phase 4-5 --}}
            </nav>

            <div class="tw-mt-4 tw-pt-4 tw-border-t tw-border-white/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="tw-flex tw-items-center tw-gap-3 tw-px-3 tw-py-2 tw-w-full tw-text-slate-400 hover:tw-text-white hover:tw-bg-white/5 tw-rounded-lg">
                        <i data-lucide="log-out" class="tw-w-5 tw-h-5 tw-flex-shrink-0"></i>
                        <span class="nav-label">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN AREA --}}
        <div class="tw-flex-1 tw-min-w-0 tw-flex tw-flex-col">

            {{-- TOPBAR --}}
            <header
                class="tw-bg-white tw-border-b tw-border-slate-200 tw-px-4 md:tw-px-6 tw-py-3 tw-flex tw-items-center tw-justify-between tw-sticky tw-top-0 tw-z-30">
                <div class="tw-flex tw-items-center tw-gap-3">
                    <button type="button" @click="mobileOpen = !mobileOpen"
                        class="d-lg-none tw-text-slate-600 hover:tw-text-slate-900">
                        <i data-lucide="menu" class="tw-w-6 tw-h-6"></i>
                    </button>
                    <div>
                        <h1 class="tw-text-lg md:tw-text-xl tw-font-semibold tw-text-slate-900 tw-m-0">
                            @yield('title', 'Dashboard')
                        </h1>
                        <p class="tw-text-xs md:tw-text-sm tw-text-slate-500 tw-m-0">
                            @yield('breadcrumb', '')
                        </p>
                    </div>
                </div>

                <div class="tw-flex tw-items-center tw-gap-3">
                    {{-- Notifikasi --}}
                    <button type="button" class="btn btn-sm btn-light position-relative" title="Notifikasi">
                        <i data-lucide="bell" class="tw-w-4 tw-h-4"></i>
                    </button>

                    {{-- Profil --}}
                    <div class="tw-flex tw-items-center tw-gap-2">
                        <div
                            class="tw-w-8 tw-h-8 tw-rounded-full tw-bg-teal-600 tw-text-white tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-semibold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="tw-hidden md:tw-block">
                            <div class="tw-text-sm tw-font-medium tw-leading-tight">{{ auth()->user()->name }}</div>
                            <div class="tw-text-xs tw-text-slate-500 tw-leading-tight">
                                {{ auth()->user()->getRoleNames()->first() }}</div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- CONTENT --}}
            <main class="tw-flex-1 tw-p-4 md:tw-p-6">
                @yield('content')
            </main>
        </div>
    </div>
    <form id="deleteForm" method="POST" style="display:none">
        @csrf
        @method('DELETE')
    </form>
    @stack('scripts')
</body>

</html>
