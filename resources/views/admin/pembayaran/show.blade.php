@extends('layouts.admin')
@section('title', 'Detail Pembayaran')
@section('breadcrumb', 'Transaksi / Riwayat Pembayaran / ' . $pembayaran->no_transaksi)

@section('content')
    @include('admin._partials.flash')
    <div class="card">
        <div class="card-body">
            <table class="table table-borderless tw-text-sm tw-mb-0">
                <tr>
                    <td class="tw-text-slate-500" style="width:180px">No Transaksi</td>
                    <td class="tw-font-mono">{{ $pembayaran->no_transaksi }}</td>
                </tr>
                <tr>
                    <td class="tw-text-slate-500">Mahasiswa</td>
                    <td>{{ $pembayaran->mahasiswa?->nama_lengkap }} ({{ $pembayaran->mahasiswa?->npm }})</td>
                </tr>
                <tr>
                    <td class="tw-text-slate-500">Tagihan</td>
                    <td>{{ $pembayaran->tagihan?->no_tagihan }} — {{ $pembayaran->tagihan?->mataKuliah?->nama }}</td>
                </tr>
                <tr>
                    <td class="tw-text-slate-500">Nominal</td>
                    <td class="tw-font-bold">Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="tw-text-slate-500">Metode</td>
                    <td>{{ $pembayaran->metode->label() }}</td>
                </tr>
                <tr>
                    <td class="tw-text-slate-500">Tanggal</td>
                    <td>{{ $pembayaran->tanggal_pembayaran?->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td class="tw-text-slate-500">Status</td>
                    <td><span
                            class="badge bg-{{ match ($pembayaran->status->value) {
                                'berhasil' => 'success',
                                'menunggu_verifikasi' => 'warning',
                                'ditolak' => 'danger',
                                'dibatalkan' => 'secondary',
                            } }}">{{ $pembayaran->status->label() }}</span>
                    </td>
                </tr>
            </table>
            <hr>
            <h6 class="tw-font-semibold tw-mb-2">Riwayat Verifikasi</h6>
            @forelse ($pembayaran->verifications as $v)
                <div class="tw-border-l-2 tw-border-slate-300 tw-pl-3 tw-mb-2">
                    <div class="tw-text-xs tw-text-slate-500">{{ $v->verified_at?->format('d M Y H:i') }} —
                        {{ $v->admin?->name }}</div>
                    <div class="tw-text-sm">Aksi: <strong>{{ $v->aksi }}</strong></div>
                    <div class="tw-text-xs tw-text-slate-600">{{ $v->catatan }}</div>
                </div>
            @empty
                <div class="tw-text-sm tw-text-slate-500">Belum ada verifikasi.</div>
            @endforelse
        </div>
    </div>
@endsection
