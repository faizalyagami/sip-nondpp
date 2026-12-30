@extends('layouts.admin')
@section('title', 'Dashboard')
@section('breadcrumb', 'Ringkasan Keuangan Non-DPP')

@section('content')
    @include('admin._partials.flash')

    {{-- Summary Cards --}}
    <div class="row g-3 tw-mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="tw-flex tw-justify-between tw-items-start">
                        <div>
                            <div class="tw-text-xs tw-text-slate-500 tw-uppercase tw-tracking-wide">Total Mahasiswa</div>
                            <div class="tw-text-2xl tw-font-bold tw-mt-1">{{ $ringkasan['total_mahasiswa'] }}</div>
                        </div>
                        <div class="tw-w-10 tw-h-10 tw-rounded-lg tw-bg-blue-50 tw-flex tw-items-center tw-justify-center">
                            <i data-lucide="users" class="tw-w-5 tw-h-5 tw-text-blue-600"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="tw-flex tw-justify-between tw-items-start">
                        <div>
                            <div class="tw-text-xs tw-text-slate-500 tw-uppercase tw-tracking-wide">Total Tagihan</div>
                            <div class="tw-text-2xl tw-font-bold tw-mt-1">{{ $ringkasan['total_tagihan'] }}</div>
                            <div class="tw-text-xs tw-text-slate-500">Rp
                                {{ number_format($ringkasan['total_nominal_tagihan'], 0, ',', '.') }}</div>
                        </div>
                        <div
                            class="tw-w-10 tw-h-10 tw-rounded-lg tw-bg-slate-100 tw-flex tw-items-center tw-justify-center">
                            <i data-lucide="file-text" class="tw-w-5 tw-h-5 tw-text-slate-600"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="tw-flex tw-justify-between tw-items-start">
                        <div>
                            <div class="tw-text-xs tw-text-slate-500 tw-uppercase tw-tracking-wide">Belum Lunas</div>
                            <div class="tw-text-2xl tw-font-bold tw-mt-1">{{ $ringkasan['belum_dibayar'] }}</div>
                        </div>
                        <div class="tw-w-10 tw-h-10 tw-rounded-lg tw-bg-amber-50 tw-flex tw-items-center tw-justify-center">
                            <i data-lucide="alert-circle" class="tw-w-5 tw-h-5 tw-text-amber-600"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="tw-flex tw-justify-between tw-items-start">
                        <div>
                            <div class="tw-text-xs tw-text-slate-500 tw-uppercase tw-tracking-wide">Menunggu Verifikasi
                            </div>
                            <div class="tw-text-2xl tw-font-bold tw-mt-1">{{ $ringkasan['menunggu_verifikasi'] }}</div>
                        </div>
                        <div
                            class="tw-w-10 tw-h-10 tw-rounded-lg tw-bg-yellow-50 tw-flex tw-items-center tw-justify-center">
                            <i data-lucide="clock" class="tw-w-5 tw-h-5 tw-text-yellow-600"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="tw-flex tw-justify-between tw-items-start">
                        <div>
                            <div class="tw-text-xs tw-text-slate-500 tw-uppercase tw-tracking-wide">Pembayaran Berhasil
                            </div>
                            <div class="tw-text-2xl tw-font-bold tw-mt-1">{{ $ringkasan['pembayaran_berhasil'] }}</div>
                        </div>
                        <div class="tw-w-10 tw-h-10 tw-rounded-lg tw-bg-green-50 tw-flex tw-items-center tw-justify-center">
                            <i data-lucide="check-circle" class="tw-w-5 tw-h-5 tw-text-green-600"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="tw-flex tw-justify-between tw-items-start">
                        <div>
                            <div class="tw-text-xs tw-text-slate-500 tw-uppercase tw-tracking-wide">Total Nominal Masuk
                            </div>
                            <div class="tw-text-lg tw-font-bold tw-mt-1">Rp
                                {{ number_format($ringkasan['total_nominal_berhasil'], 0, ',', '.') }}</div>
                        </div>
                        <div class="tw-w-10 tw-h-10 tw-rounded-lg tw-bg-teal-50 tw-flex tw-items-center tw-justify-center">
                            <i data-lucide="wallet" class="tw-w-5 tw-h-5 tw-text-teal-600"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="tw-flex tw-justify-between tw-items-start">
                        <div>
                            <div class="tw-text-xs tw-text-slate-500 tw-uppercase tw-tracking-wide">Total Piutang</div>
                            <div class="tw-text-lg tw-font-bold tw-mt-1 tw-text-red-600">Rp
                                {{ number_format($ringkasan['total_piutang'], 0, ',', '.') }}</div>
                        </div>
                        <div class="tw-w-10 tw-h-10 tw-rounded-lg tw-bg-red-50 tw-flex tw-items-center tw-justify-center">
                            <i data-lucide="trending-down" class="tw-w-5 tw-h-5 tw-text-red-600"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik --}}
    <div class="row g-3 tw-mb-4">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-body">
                    <h6 class="tw-font-semibold tw-mb-3">Pembayaran per Bulan (6 Bulan Terakhir)</h6>
                    <div style="height:300px"><canvas id="chartPembayaran"></canvas></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="tw-font-semibold tw-mb-3">Status Tagihan</h6>
                    <div style="height:300px"><canvas id="chartStatus"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 tw-mb-4">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <h6 class="tw-font-semibold tw-mb-3">Pendapatan per Semester</h6>
                    <div style="height:260px"><canvas id="chartSemester"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="row g-3">
        <div class="col-xl-7">
            <div class="card">
                <div class="card-body">
                    <h6 class="tw-font-semibold tw-mb-3">Transaksi Terbaru</h6>
                    <div class="table-responsive">
                        <table class="table table-sm tw-text-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>No Transaksi</th>
                                    <th>Mahasiswa</th>
                                    <th class="text-end">Nominal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transaksiTerbaru as $t)
                                    <tr>
                                        <td class="tw-font-mono tw-text-xs">{{ $t->no_transaksi }}</td>
                                        <td>{{ $t->mahasiswa?->nama_lengkap }}</td>
                                        <td class="text-end">Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                                        <td><span
                                                class="badge bg-{{ match ($t->status->value) {
                                                    'berhasil' => 'success',
                                                    'menunggu_verifikasi' => 'warning',
                                                    'ditolak' => 'danger',
                                                    'dibatalkan' => 'secondary',
                                                } }}">{{ $t->status->label() }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center tw-text-slate-500">Belum ada transaksi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card">
                <div class="card-body">
                    <h6 class="tw-font-semibold tw-mb-3">Tagihan Belum Lunas</h6>
                    @forelse ($tagihanBelumLunas as $t)
                        <div class="tw-border-b tw-border-slate-100 tw-py-2 tw-flex tw-justify-between tw-items-center">
                            <div>
                                <div class="tw-text-sm tw-font-medium">{{ $t->mahasiswa?->nama_lengkap }}</div>
                                <div class="tw-text-xs tw-text-slate-500">{{ $t->mataKuliah?->nama }}</div>
                            </div>
                            <div class="tw-text-right">
                                <div class="tw-text-sm tw-font-semibold tw-text-red-600">Rp
                                    {{ number_format($t->sisa_tagihan, 0, ',', '.') }}</div>
                                <span class="badge bg-warning">{{ $t->status->label() }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="tw-text-sm tw-text-slate-500">Semua tagihan lunas 🎉</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Data dari server
            const pembayaran = @json($grafikPembayaran);
            const statusData = @json($grafikStatus);
            const semesterData = @json($grafikSemester);

            new Chart(document.getElementById('chartPembayaran'), {
                type: 'line',
                data: {
                    labels: pembayaran.labels,
                    datasets: [{
                        label: 'Total Pembayaran (Rp)',
                        data: pembayaran.data,
                        borderColor: '#0E7490',
                        backgroundColor: 'rgba(14,116,144,.1)',
                        tension: .3,
                        fill: true,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: v => 'Rp ' + (v / 1000000).toFixed(1) + 'jt'
                            }
                        }
                    }
                }
            });

            new Chart(document.getElementById('chartStatus'), {
                type: 'doughnut',
                data: {
                    labels: statusData.labels,
                    datasets: [{
                        data: statusData.data,
                        backgroundColor: ['#16A34A', '#0E7490', '#64748B', '#F59E0B', '#DC2626',
                            '#94A3B8'
                        ],
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            new Chart(document.getElementById('chartSemester'), {
                type: 'bar',
                data: {
                    labels: semesterData.labels,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: semesterData.data,
                        backgroundColor: '#0E7490',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: v => 'Rp ' + (v / 1000000).toFixed(1) + 'jt'
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
