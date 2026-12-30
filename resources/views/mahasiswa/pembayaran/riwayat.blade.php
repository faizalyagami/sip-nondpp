@extends('layouts.mahasiswa')
@section('title', 'Riwayat Pembayaran')

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <div class="card-body">
            <h5 class="tw-font-semibold tw-mb-3">Riwayat Pembayaran</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle tw-text-sm">
                    <thead class="table-light">
                        <tr>
                            <th class="text-nowrap">No Transaksi</th>
                            <th>Mata Kuliah</th>
                            <th class="text-end text-nowrap">Nominal</th>
                            <th class="text-center">Metode</th>
                            <th class="text-center text-nowrap">Tanggal</th>
                            <th class="text-center">Status</th>
                            <th class="text-center text-nowrap">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pembayarans as $p)
                            <tr>
                                <td class="tw-font-mono tw-text-xs text-nowrap">
                                    {{ $p->no_transaksi }}
                                </td>

                                <td>
                                    {{ $p->tagihan?->mataKuliah?->nama ?? '-' }}
                                </td>

                                <td class="text-end tw-font-semibold text-nowrap">
                                    Rp {{ number_format($p->nominal, 0, ',', '.') }}
                                </td>

                                <td class="text-center text-nowrap">
                                    {{ $p->metode->label() }}
                                </td>

                                <td class="text-center text-nowrap">
                                    {{ $p->tanggal_pembayaran?->format('d M Y') ?? '-' }}
                                </td>

                                <td class="text-center">
                                    <span
                                        class="badge bg-{{ match ($p->status->value) {
                                            'berhasil' => 'success',
                                            'menunggu_verifikasi' => 'warning',
                                            'ditolak' => 'danger',
                                            'dibatalkan' => 'secondary',
                                            default => 'secondary',
                                        } }}">
                                        {{ $p->status->label() }}
                                    </span>
                                </td>

                                <td class="text-center text-nowrap">
                                    <div class="d-flex justify-content-center gap-1">
                                        @if ($p->bukti_pembayaran)
                                            <a href="{{ route('mahasiswa.pembayaran.bukti', $p) }}" target="_blank"
                                                class="btn btn-sm btn-light">
                                                Lihat Bukti
                                            </a>
                                        @endif

                                        @if ($p->status->value === 'berhasil')
                                            <a href="{{ route('mahasiswa.pembayaran.cetak', $p) }}" target="_blank"
                                                class="btn btn-sm btn-outline-primary">
                                                Cetak PDF
                                            </a>
                                        @endif

                                        @if (!$p->bukti_pembayaran && $p->status->value !== 'berhasil')
                                            —
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center tw-text-slate-500 tw-py-4">
                                    Belum ada pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $pembayarans->links() }}
        </div>
    </div>
@endsection
