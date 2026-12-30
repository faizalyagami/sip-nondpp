@extends('layouts.admin')
@section('title', 'Pembayaran Ditolak')
@section('breadcrumb', 'Laporan / Ditolak')
@section('content')
    @include('admin._partials.flash')
    <div class="card">
        <div class="card-body">
            @include('admin.laporan._filter', [
                'exportUrl' => route('admin.laporan.export-ditolak'),
                'pdfUrl' => null,
            ])
            <div class="table-responsive">
                <table class="table table-hover tw-text-sm">
                    <thead class="table-light">
                        <tr>
                            <th>No Transaksi</th>
                            <th>Mahasiswa</th>
                            <th>Mata Kuliah</th>
                            <th class="text-end">Nominal</th>
                            <th>Tanggal</th>
                            <th>Alasan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $p)
                            <tr>
                                <td class="tw-font-mono tw-text-xs">{{ $p->no_transaksi }}</td>
                                <td>{{ $p->mahasiswa?->nama_lengkap }} ({{ $p->mahasiswa?->npm }})</td>
                                <td>{{ $p->tagihan?->mataKuliah?->nama }}</td>
                                <td class="text-end">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                                <td>{{ $p->tanggal_pembayaran?->format('d M Y') }}</td>
                                <td class="tw-text-xs tw-text-slate-600">{{ $p->verifications->last()?->catatan ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center tw-text-slate-500 tw-py-4">Tidak ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
