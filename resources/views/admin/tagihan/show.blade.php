@extends('layouts.admin')
@section('title', 'Detail Tagihan')
@section('breadcrumb', 'Transaksi / Tagihan / ' . $tagihan->no_tagihan)

@section('content')
    @include('admin._partials.flash')
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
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
                    <table class="table table-borderless tw-text-sm tw-mb-0">
                        <tr>
                            <td class="tw-text-slate-500" style="width:180px">Mahasiswa</td>
                            <td>{{ $tagihan->mahasiswa?->nama_lengkap }} ({{ $tagihan->mahasiswa?->npm }})</td>
                        </tr>
                        <tr>
                            <td class="tw-text-slate-500">Mata Kuliah</td>
                            <td>{{ $tagihan->mataKuliah?->kode }} — {{ $tagihan->mataKuliah?->nama }}</td>
                        </tr>
                        <tr>
                            <td class="tw-text-slate-500">Periode</td>
                            <td>{{ $tagihan->tahunAkademik?->tahun }} {{ $tagihan->semester?->label() }}</td>
                        </tr>
                        <tr>
                            <td class="tw-text-slate-500">Tanggal Tagihan</td>
                            <td>{{ $tagihan->tanggal_tagihan?->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <td class="tw-text-slate-500">Jatuh Tempo</td>
                            <td>{{ $tagihan->tanggal_jatuh_tempo?->format('d M Y') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="card tw-mt-3">
                <div class="card-body">
                    <h6 class="tw-font-semibold tw-mb-3">Detail Tarif (Snapshot)</h6>
                    <table class="table tw-text-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Tarif Normal</th>
                                <th>Diskon</th>
                                <th>Biaya Tambahan</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tagihan->details as $d)
                                <tr>
                                    <td>Rp {{ number_format($d->tarif_normal, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($d->diskon, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($d->biaya_tambahan, 0, ',', '.') }}</td>
                                    <td class="text-end tw-font-semibold">Rp {{ number_format($d->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end tw-font-semibold">Total</td>
                                <td class="text-end tw-font-bold">Rp
                                    {{ number_format($tagihan->total_tagihan, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end">Sudah Dibayar</td>
                                <td class="text-end">Rp {{ number_format($tagihan->total_dibayar, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end tw-font-semibold">Sisa</td>
                                <td class="text-end tw-font-bold tw-text-danger">Rp
                                    {{ number_format($tagihan->sisa_tagihan, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="tw-font-semibold tw-mb-3">Transaksi Pembayaran</h6>
                    @forelse ($tagihan->pembayarans as $p)
                        <div class="tw-border tw-rounded-lg tw-p-3 tw-mb-2">
                            <div class="tw-flex tw-justify-between tw-items-start">
                                <div>
                                    <div class="tw-font-mono tw-text-xs">{{ $p->no_transaksi }}</div>
                                    <div class="tw-text-sm">{{ $p->metode->label() }}</div>
                                    <div class="tw-text-xs tw-text-slate-500">
                                        {{ $p->tanggal_pembayaran?->format('d M Y') }}</div>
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
                        </div>
                    @empty
                        <div class="tw-text-sm tw-text-slate-500">Belum ada transaksi.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
