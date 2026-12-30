@extends('layouts.mahasiswa')
@section('title', 'Tagihan Saya')
@section('content')
    @include('admin._partials.flash')
    <div class="card">
        <div class="card-body">
            <h5 class="tw-font-semibold tw-mb-3">Tagihan Mata Kuliah Non-DPP</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle tw-text-sm">
                    <thead class="table-light">
                        <tr>
                            <th>No Tagihan</th>
                            <th>Mata Kuliah</th>
                            <th>Periode</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Sisa</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tagihans as $t)
                            <tr>
                                <td class="tw-font-mono tw-text-xs">{{ $t->no_tagihan }}</td>
                                <td>{{ $t->mataKuliah?->nama }}</td>
                                <td>{{ $t->tahunAkademik?->tahun }} {{ $t->semester?->label() }}</td>
                                <td class="text-end">Rp {{ number_format($t->total_tagihan, 0, ',', '.') }}</td>
                                <td class="text-end tw-font-semibold">Rp {{ number_format($t->sisa_tagihan, 0, ',', '.') }}
                                </td>
                                <td><span
                                        class="badge bg-{{ match ($t->status->value) {
                                            'lunas' => 'success',
                                            'dibayar_sebagian' => 'info',
                                            'menunggu_verifikasi' => 'warning',
                                            'terlambat' => 'danger',
                                            'dibatalkan' => 'secondary',
                                            default => 'secondary',
                                        } }}">{{ $t->status->label() }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('mahasiswa.tagihan.show', $t) }}"
                                        class="btn btn-sm btn-light">Detail</a>
                                    @if (!in_array($t->status->value, ['lunas', 'dibatalkan']))
                                        <a href="{{ route('mahasiswa.pembayaran.create', $t) }}"
                                            class="btn btn-sm btn-dark">Bayar</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center tw-text-slate-500 tw-py-4">Belum ada tagihan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $tagihans->links() }}
        </div>
    </div>
@endsection
