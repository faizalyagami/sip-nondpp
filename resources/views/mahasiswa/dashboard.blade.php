@extends('layouts.mahasiswa')
@section('title', 'Dashboard')

@section('content')
    @include('admin._partials.flash')

    {{-- Kartu identitas --}}
    <div class="card tw-mb-4">
        <div class="card-body">
            <div class="tw-flex tw-items-center tw-gap-4">
                <div
                    class="tw-w-16 tw-h-16 tw-rounded-full tw-bg-teal-600 tw-text-white tw-flex tw-items-center tw-justify-center tw-text-2xl tw-font-bold tw-flex-shrink-0">
                    {{ strtoupper(substr($mahasiswa->nama_lengkap, 0, 1)) }}
                </div>
                <div class="tw-min-w-0">
                    <h5 class="tw-font-semibold tw-mb-1 tw-truncate">{{ $mahasiswa->nama_lengkap }}</h5>
                    <div class="tw-text-sm tw-text-slate-500">{{ $mahasiswa->npm }} — {{ $mahasiswa->programStudi?->nama }}
                    </div>
                    <div class="tw-text-xs tw-text-slate-500">Angkatan {{ $mahasiswa->angkatan }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 tw-mb-4">
        <div class="col-6 col-xl-3">
            <div class="card tw-h-full">
                <div class="card-body">
                    <div class="tw-text-xs tw-text-slate-500 tw-uppercase tw-tracking-wide">Total Tagihan</div>
                    <div class="tw-text-2xl tw-font-bold tw-mt-1">{{ $ringkasan['total_tagihan'] }}</div>
                    <div class="tw-text-xs tw-text-slate-500">Rp
                        {{ number_format($ringkasan['total_nominal'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card tw-h-full">
                <div class="card-body">
                    <div class="tw-text-xs tw-text-slate-500 tw-uppercase tw-tracking-wide">Sudah Dibayar</div>
                    <div class="tw-text-lg tw-font-bold tw-mt-1 tw-text-green-600">Rp
                        {{ number_format($ringkasan['total_dibayar'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card tw-h-full">
                <div class="card-body">
                    <div class="tw-text-xs tw-text-slate-500 tw-uppercase tw-tracking-wide">Sisa Belum Bayar</div>
                    <div class="tw-text-lg tw-font-bold tw-mt-1 tw-text-red-600">Rp
                        {{ number_format($ringkasan['total_sisa'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card tw-h-full">
                <div class="card-body">
                    <div class="tw-text-xs tw-text-slate-500 tw-uppercase tw-tracking-wide">Menunggu Verifikasi</div>
                    <div class="tw-text-2xl tw-font-bold tw-mt-1">{{ $ringkasan['menunggu_verifikasi'] }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="row g-3">
        <div class="col-xl-7">
            <div class="card tw-h-full">
                <div class="card-body">
                    <div class="tw-flex tw-justify-between tw-items-center tw-mb-3">
                        <h6 class="tw-font-semibold tw-m-0">Tagihan Terbaru</h6>
                        <a href="{{ route('mahasiswa.tagihan.index') }}"
                            class="tw-text-xs tw-text-teal-600 tw-no-underline">Lihat Semua →</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm tw-text-sm tw-mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No Tagihan</th>
                                    <th>Mata Kuliah</th>
                                    <th class="text-end">Sisa</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tagihanTerbaru as $t)
                                    <tr>
                                        <td class="tw-font-mono tw-text-xs">{{ $t->no_tagihan }}</td>
                                        <td>{{ $t->mataKuliah?->nama }}</td>
                                        <td class="text-end">Rp {{ number_format($t->sisa_tagihan, 0, ',', '.') }}</td>
                                        <td>
                                            <span
                                                class="badge bg-{{ match ($t->status->value) {
                                                    'lunas' => 'success',
                                                    'dibayar_sebagian' => 'info',
                                                    'menunggu_verifikasi' => 'warning',
                                                    'terlambat' => 'danger',
                                                    'dibatalkan' => 'secondary',
                                                    default => 'secondary',
                                                } }}">{{ $t->status->label() }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center tw-text-slate-500 tw-py-3">Belum ada tagihan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card tw-h-full">
                <div class="card-body">
                    <div class="tw-flex tw-justify-between tw-items-center tw-mb-3">
                        <h6 class="tw-font-semibold tw-m-0">Riwayat Pembayaran</h6>
                        <a href="{{ route('mahasiswa.pembayaran.riwayat') }}"
                            class="tw-text-xs tw-text-teal-600 tw-no-underline">Lihat Semua →</a>
                    </div>
                    @forelse ($pembayaranTerbaru as $p)
                        <div class="tw-border-b tw-border-slate-100 tw-py-2 tw-flex tw-justify-between tw-gap-2">
                            <div class="tw-min-w-0">
                                <div class="tw-text-sm tw-font-medium tw-truncate">{{ $p->tagihan?->mataKuliah?->nama }}
                                </div>
                                <div class="tw-text-xs tw-text-slate-500 tw-font-mono">{{ $p->no_transaksi }}</div>
                            </div>
                            <div class="tw-text-right tw-flex-shrink-0">
                                <div class="tw-text-sm tw-font-semibold">Rp {{ number_format($p->nominal, 0, ',', '.') }}
                                </div>
                                <span
                                    class="badge bg-{{ match ($p->status->value) {
                                        'berhasil' => 'success',
                                        'menunggu_verifikasi' => 'warning',
                                        'ditolak' => 'danger',
                                        'dibatalkan' => 'secondary',
                                    } }}">{{ $p->status->label() }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="tw-text-sm tw-text-slate-500">Belum ada pembayaran.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
