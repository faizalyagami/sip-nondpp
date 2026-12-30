@extends('layouts.admin')
@section('title', 'Pendapatan per Mata Kuliah')
@section('breadcrumb', 'Laporan / Pendapatan per Mata Kuliah')
@section('content')
    @include('admin._partials.flash')
    <div class="card">
        <div class="card-body">
            @include('admin.laporan._filter', [
                'exportUrl' => route('admin.laporan.export-pendapatan-mk'),
                'pdfUrl' => null,
            ])
            <div class="table-responsive">
                <table class="table table-hover tw-text-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Mata Kuliah</th>
                            <th class="text-end">Jml Transaksi</th>
                            <th class="text-end">Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $r)
                            <tr>
                                <td class="tw-font-mono tw-text-xs">{{ $r->kode }}</td>
                                <td>{{ $r->mata_kuliah }}</td>
                                <td class="text-end">{{ $r->transaksi }}</td>
                                <td class="text-end tw-font-semibold">Rp {{ number_format($r->total, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center tw-text-slate-500 tw-py-4">Tidak ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
