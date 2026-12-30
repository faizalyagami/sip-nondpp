@extends('layouts.admin')
@section('title', 'Riwayat Pembayaran')
@section('breadcrumb', 'Transaksi / Riwayat Pembayaran')

@section('content')
    @include('admin._partials.flash')
    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-3"><input type="text" name="q" value="{{ request('q') }}"
                        class="form-control form-control-sm" placeholder="No Transaksi / NPM / Nama..."></div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        @foreach (\App\Enums\StatusPembayaran::cases() as $s)
                            <option value="{{ $s->value }}" @selected(request('status') == $s->value)>{{ $s->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="metode" class="form-select form-select-sm">
                        <option value="">Semua Metode</option>
                        @foreach (\App\Enums\MetodePembayaran::cases() as $m)
                            <option value="{{ $m->value }}" @selected(request('metode') == $m->value)>{{ $m->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2"><input type="date" name="dari" value="{{ request('dari') }}"
                        class="form-control form-control-sm"></div>
                <div class="col-md-2"><input type="date" name="sampai" value="{{ request('sampai') }}"
                        class="form-control form-control-sm"></div>
                <div class="col-md-1"><button class="btn btn-sm btn-dark w-100">Filter</button></div>
            </form>
            <div class="table-responsive">
                <table class="table table-hover align-middle tw-text-sm">
                    <thead class="table-light">
                        <tr>
                            <th>No Transaksi</th>
                            <th>Mahasiswa</th>
                            <th>Tagihan</th>
                            <th class="text-end">Nominal</th>
                            <th>Metode</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pembayarans as $p)
                            <tr>
                                <td class="tw-font-mono tw-text-xs">{{ $p->no_transaksi }}</td>
                                <td>{{ $p->mahasiswa?->nama_lengkap }} ({{ $p->mahasiswa?->npm }})</td>
                                <td class="tw-font-mono tw-text-xs">{{ $p->tagihan?->no_tagihan }}</td>
                                <td class="text-end tw-font-semibold">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                                <td>{{ $p->metode->label() }}</td>
                                <td>{{ $p->tanggal_pembayaran?->format('d M Y') }}</td>
                                <td><span
                                        class="badge bg-{{ match ($p->status->value) {
                                            'berhasil' => 'success',
                                            'menunggu_verifikasi' => 'warning',
                                            'ditolak' => 'danger',
                                            'dibatalkan' => 'secondary',
                                        } }}">{{ $p->status->label() }}</span>
                                </td>
                                <td class="text-end"><a href="{{ route('admin.pembayaran.show', $p) }}"
                                        class="btn btn-sm btn-light"><i data-lucide="eye" class="tw-w-4 tw-h-4"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center tw-text-slate-500 tw-py-4">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $pembayarans->links() }}
        </div>
    </div>
@endsection
