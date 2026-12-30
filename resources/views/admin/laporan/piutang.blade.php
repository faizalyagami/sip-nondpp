@extends('layouts.admin')
@section('title', 'Laporan Piutang Mahasiswa')
@section('breadcrumb', 'Laporan / Piutang Mahasiswa')
@section('content')
    @include('admin._partials.flash')
    <div class="card">
        <div class="card-body">
            @include('admin.laporan._filter', [
                'exportUrl' => route('admin.laporan.export-piutang'),
                'pdfUrl' => route('admin.laporan.pdf-piutang'),
            ])
            <div class="table-responsive">
                <table class="table table-hover tw-text-sm">
                    <thead class="table-light">
                        <tr>
                            <th>No Tagihan</th>
                            <th>NPM</th>
                            <th>Mahasiswa</th>
                            <th>Prodi</th>
                            <th>Mata Kuliah</th>
                            <th>Jatuh Tempo</th>
                            <th class="text-end">Sisa</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $t)
                            <tr>
                                <td class="tw-font-mono tw-text-xs">{{ $t->no_tagihan }}</td>
                                <td>{{ $t->mahasiswa?->npm }}</td>
                                <td>{{ $t->mahasiswa?->nama_lengkap }}</td>
                                <td>{{ $t->mahasiswa?->programStudi?->nama }}</td>
                                <td>{{ $t->mataKuliah?->nama }}</td>
                                <td>{{ $t->tanggal_jatuh_tempo?->format('d M Y') }}</td>
                                <td class="text-end tw-font-semibold tw-text-red-600">Rp
                                    {{ number_format($t->sisa_tagihan, 0, ',', '.') }}</td>
                                <td><span class="badge bg-danger">{{ $t->status->label() }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center tw-text-slate-500 tw-py-4">Tidak ada piutang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($data->count() > 0)
                        <tfoot>
                            <tr class="tw-bg-slate-50 tw-font-bold">
                                <td colspan="6" class="text-end">TOTAL PIUTANG</td>
                                <td class="text-end tw-text-red-600">Rp
                                    {{ number_format($data->sum('sisa_tagihan'), 0, ',', '.') }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
@endsection
