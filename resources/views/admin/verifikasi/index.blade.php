@extends('layouts.admin')
@section('title', 'Verifikasi Pembayaran')
@section('breadcrumb', 'Transaksi / Verifikasi')

@section('content')
    @include('admin._partials.flash')
    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-4"><input type="text" name="q" value="{{ request('q') }}"
                        class="form-control form-control-sm" placeholder="No Transaksi / NPM / Nama..."></div>
                <div class="col-md-2"><button class="btn btn-sm btn-dark">Cari</button></div>
            </form>
            <div class="table-responsive">
                <table class="table table-hover align-middle tw-text-sm">
                    <thead class="table-light">
                        <tr>
                            <th>No Transaksi</th>
                            <th>Mahasiswa</th>
                            <th>Mata Kuliah</th>
                            <th class="text-end">Nominal</th>
                            <th>Metode</th>
                            <th>Tanggal</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pembayarans as $p)
                            <tr>
                                <td class="tw-font-mono tw-text-xs">{{ $p->no_transaksi }}</td>
                                <td>
                                    <div class="tw-font-medium">{{ $p->mahasiswa?->nama_lengkap }}</div>
                                    <div class="tw-text-xs tw-text-slate-500">{{ $p->mahasiswa?->npm }}</div>
                                </td>
                                <td>{{ $p->tagihan?->mataKuliah?->nama }}</td>
                                <td class="text-end tw-font-semibold">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                                <td>{{ $p->metode->label() }}</td>
                                <td>{{ $p->tanggal_pembayaran?->format('d M Y') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.verifikasi.show', $p) }}"
                                        class="btn btn-sm btn-dark">Verifikasi</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center tw-text-slate-500 tw-py-4">Tidak ada pembayaran
                                    menunggu verifikasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $pembayarans->links() }}
        </div>
    </div>
@endsection
