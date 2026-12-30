@extends('layouts.admin')
@section('title', 'Laporan Keuangan')
@section('breadcrumb', 'Laporan / Index')

@section('content')
    <div class="row g-3">
        @php
            $menus = [
                [
                    'route' => 'admin.laporan.tagihan',
                    'title' => 'Seluruh Tagihan',
                    'desc' => 'Semua tagihan yang tercatat',
                    'icon' => 'file-text',
                    'color' => 'slate',
                ],
                [
                    'route' => 'admin.laporan.lunas',
                    'title' => 'Pembayaran Lunas',
                    'desc' => 'Tagihan yang sudah lunas',
                    'icon' => 'check-circle',
                    'color' => 'green',
                ],
                [
                    'route' => 'admin.laporan.belum-lunas',
                    'title' => 'Belum Lunas',
                    'desc' => 'Tagihan yang belum lunas',
                    'icon' => 'alert-circle',
                    'color' => 'amber',
                ],
                [
                    'route' => 'admin.laporan.menunggu-verifikasi',
                    'title' => 'Menunggu Verifikasi',
                    'desc' => 'Pembayaran belum diverifikasi',
                    'icon' => 'clock',
                    'color' => 'yellow',
                ],
                [
                    'route' => 'admin.laporan.ditolak',
                    'title' => 'Pembayaran Ditolak',
                    'desc' => 'Transaksi yang ditolak',
                    'icon' => 'x-circle',
                    'color' => 'red',
                ],
                [
                    'route' => 'admin.laporan.pendapatan-mk',
                    'title' => 'Pendapatan per Mata Kuliah',
                    'desc' => 'Rekap pendapatan per MK',
                    'icon' => 'book-open',
                    'color' => 'teal',
                ],
                [
                    'route' => 'admin.laporan.pendapatan-prodi',
                    'title' => 'Pendapatan per Prodi',
                    'desc' => 'Rekap pendapatan per prodi',
                    'icon' => 'graduation-cap',
                    'color' => 'blue',
                ],
                [
                    'route' => 'admin.laporan.pendapatan-semester',
                    'title' => 'Pendapatan per Semester',
                    'desc' => 'Rekap pendapatan per semester',
                    'icon' => 'calendar',
                    'color' => 'indigo',
                ],
                [
                    'route' => 'admin.laporan.piutang',
                    'title' => 'Piutang Mahasiswa',
                    'desc' => 'Sisa tagihan belum dibayar',
                    'icon' => 'trending-down',
                    'color' => 'rose',
                ],
            ];
        @endphp
        @foreach ($menus as $m)
            <div class="col-md-6 col-xl-4">
                <a href="{{ route($m['route']) }}" class="tw-no-underline">
                    <div class="card tw-h-full hover:tw-shadow-md tw-transition">
                        <div class="card-body">
                            <div class="tw-flex tw-items-start tw-gap-3">
                                <div
                                    class="tw-w-10 tw-h-10 tw-rounded-lg tw-bg-{{ $m['color'] }}-50 tw-flex tw-items-center tw-justify-center tw-flex-shrink-0">
                                    <i data-lucide="{{ $m['icon'] }}"
                                        class="tw-w-5 tw-h-5 tw-text-{{ $m['color'] }}-600"></i>
                                </div>
                                <div>
                                    <div class="tw-font-semibold tw-text-slate-900">{{ $m['title'] }}</div>
                                    <div class="tw-text-xs tw-text-slate-500 tw-mt-1">{{ $m['desc'] }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endsection
