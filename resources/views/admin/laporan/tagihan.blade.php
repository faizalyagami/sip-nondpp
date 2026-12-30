@extends('layouts.admin')
@section('title', 'Laporan Seluruh Tagihan')
@section('breadcrumb', 'Laporan / Seluruh Tagihan')

@section('content')
    @include('admin._partials.flash')
    <div class="card">
        <div class="card-body">
            @include('admin.laporan._filter', [
                'exportUrl' => route('admin.laporan.export-tagihan'),
                'pdfUrl' => route('admin.laporan.pdf-tagihan'),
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
                            <th>Periode</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Dibayar</th>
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
                                <td>{{ $t->tahunAkademik?->tahun }} {{ $t->semester?->label() }}</td>
                                <td class="text-end">Rp {{ number_format($t->total_tagihan, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($t->total_dibayar, 0, ',', '.') }}</td>
                                <td class="text-end tw-font-semibold">Rp {{ number_format($t->sisa_tagihan, 0, ',', '.') }}
                                </td>
                                <td><span class="badge bg-secondary">{{ $t->status->label() }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center tw-text-slate-500 tw-py-4">Tidak ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($data->count() > 0)
                        <tfoot>
                            <tr class="tw-bg-slate-50 tw-font-bold">
                                <td colspan="6" class="text-end">TOTAL</td>
                                <td class="text-end">Rp {{ number_format($data->sum('total_tagihan'), 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($data->sum('total_dibayar'), 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($data->sum('sisa_tagihan'), 0, ',', '.') }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
@endsection
