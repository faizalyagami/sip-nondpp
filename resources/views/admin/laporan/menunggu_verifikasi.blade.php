{{-- resources/views/admin/laporan/menunggu_verifikasi.blade.php --}}
@extends('layouts.admin')
@section('title', 'Pembayaran Menunggu Verifikasi')
@section('breadcrumb', 'Laporan / Menunggu Verifikasi')

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <div class="card-body">
            @include('admin.laporan._filter', [
                'exportUrl' => route('admin.laporan.export-menunggu-verifikasi'),
                'pdfUrl' => null,
            ])

            <div class="table-responsive">
                <table class="table table-hover tw-text-sm">
                    <thead class="table-light">
                        <tr>
                            <th>No Transaksi</th>
                            <th>Mahasiswa</th>
                            <th>Mata Kuliah</th>
                            <th>Metode</th>
                            <th class="text-end">Nominal</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $p)
                            <tr>
                                <td class="tw-font-mono tw-text-xs">{{ $p->no_transaksi }}</td>
                                <td>{{ $p->mahasiswa?->nama_lengkap }} ({{ $p->mahasiswa?->npm }})</td>
                                <td>{{ $p->tagihan?->mataKuliah?->nama }}</td>
                                <td>{{ $p->metode->label() }}</td>
                                <td class="text-end tw-font-semibold">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                                <td>{{ $p->tanggal_pembayaran?->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center tw-text-slate-500 tw-py-4">Tidak ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($data->count() > 0)
                        <tfoot>
                            <tr class="tw-bg-slate-50 tw-font-bold">
                                <td colspan="4" class="text-end">TOTAL</td>
                                <td class="text-end">Rp {{ number_format($data->sum('nominal'), 0, ',', '.') }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
@endsection
