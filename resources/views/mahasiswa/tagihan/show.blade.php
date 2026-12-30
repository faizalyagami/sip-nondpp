@extends('layouts.mahasiswa')
@section('title', 'Detail Tagihan')
@section('content')
    @include('admin._partials.flash')
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-3">
                <div>
                    <h5 class="tw-font-semibold tw-mb-1">{{ $tagihan->no_tagihan }}</h5>
                    <span
                        class="badge bg-{{ match ($tagihan->status->value) {
                            'lunas' => 'success',
                            'dibayar_sebagian' => 'info',
                            'menunggu_verifikasi' => 'warning',
                            'terlambat' => 'danger',
                            'dibatalkan' => 'secondary',
                            default => 'secondary',
                        } }}">{{ $tagihan->status->label() }}</span>
                </div>
                <div class="tw-text-right">
                    <div class="tw-text-xs tw-text-slate-500">Virtual Account BSI</div>
                    <div class="tw-font-mono tw-font-semibold">{{ $tagihan->no_va_bsi ?? '-' }}</div>
                </div>
            </div>
            <table class="table table-borderless tw-text-sm">
                <tr>
                    <td class="tw-text-slate-500" style="width:180px">Mata Kuliah</td>
                    <td>{{ $tagihan->mataKuliah?->kode }} — {{ $tagihan->mataKuliah?->nama }}</td>
                </tr>
                <tr>
                    <td class="tw-text-slate-500">Periode</td>
                    <td>{{ $tagihan->tahunAkademik?->tahun }} {{ $tagihan->semester?->label() }}</td>
                </tr>
                <tr>
                    <td class="tw-text-slate-500">Jatuh Tempo</td>
                    <td>{{ $tagihan->tanggal_jatuh_tempo?->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td class="tw-text-slate-500">Total Tagihan</td>
                    <td class="tw-font-semibold">Rp {{ number_format($tagihan->total_tagihan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="tw-text-slate-500">Sudah Dibayar</td>
                    <td>Rp {{ number_format($tagihan->total_dibayar, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="tw-text-slate-500">Sisa</td>
                    <td class="tw-font-bold tw-text-danger">Rp {{ number_format($tagihan->sisa_tagihan, 0, ',', '.') }}
                    </td>
                </tr>
            </table>
            <hr>
            <h6 class="tw-font-semibold tw-mb-2">Riwayat Pembayaran</h6>
            @forelse ($tagihan->pembayarans as $p)
                <div class="tw-border tw-rounded-lg tw-p-3 tw-mb-2 tw-flex tw-justify-between">
                    <div>
                        <div class="tw-font-mono tw-text-xs">{{ $p->no_transaksi }}</div>
                        <div class="tw-text-sm">{{ $p->metode->label() }} — {{ $p->tanggal_pembayaran?->format('d M Y') }}
                        </div>
                    </div>
                    <div class="tw-text-right">
                        <div class="tw-font-semibold">Rp {{ number_format($p->nominal, 0, ',', '.') }}</div>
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
            @if (!in_array($tagihan->status->value, ['lunas', 'dibatalkan']))
                <a href="{{ route('mahasiswa.pembayaran.create', $tagihan) }}" class="btn btn-dark tw-mt-3">Konfirmasi
                    Pembayaran</a>
            @endif
        </div>
    </div>
@endsection
