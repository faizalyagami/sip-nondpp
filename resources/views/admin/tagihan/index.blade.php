@extends('layouts.admin')
@section('title', 'Daftar Tagihan')
@section('breadcrumb', 'Transaksi / Tagihan')

@section('content')
    @include('admin._partials.flash')
    @if (session('tagihan_errors'))
        <div class="alert alert-warning">
            <strong>Error:</strong>
            <ul class="tw-mb-0 tw-pl-4">
                @foreach (session('tagihan_errors') as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-3"><input type="text" name="q" value="{{ request('q') }}"
                        class="form-control form-control-sm" placeholder="No Tagihan / NPM / Nama..."></div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        @foreach (\App\Enums\StatusTagihan::cases() as $s)
                            <option value="{{ $s->value }}" @selected(request('status') == $s->value)>{{ $s->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="tahun_akademik_id" class="form-select form-select-sm">
                        <option value="">Semua Periode</option>
                        @foreach ($tahunAkademiks as $ta)
                            <option value="{{ $ta->id }}" @selected(request('tahun_akademik_id') == $ta->id)>{{ $ta->tahun }}
                                {{ $ta->semester->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-sm btn-dark">Filter</button>
                    <a href="{{ route('admin.tagihan.index') }}" class="btn btn-sm btn-light">Reset</a>
                </div>
            </form>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="tw-text-sm tw-text-slate-500">Total: {{ $tagihans->total() }} tagihan</div>
                <a href="{{ route('admin.tagihan.create') }}" class="btn btn-sm btn-dark"><i data-lucide="plus"
                        class="tw-w-4 tw-h-4"></i> Buat Tagihan</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle tw-text-sm">
                    <thead class="table-light">
                        <tr>
                            <th>No Tagihan</th>
                            <th>Mahasiswa</th>
                            <th>Mata Kuliah</th>
                            <th>Periode</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Dibayar</th>
                            <th class="text-end">Sisa</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tagihans as $t)
                            <tr>
                                <td class="tw-font-mono tw-text-xs">{{ $t->no_tagihan }}</td>
                                <td>
                                    <div class="tw-font-medium">{{ $t->mahasiswa?->nama_lengkap }}</div>
                                    <div class="tw-text-xs tw-text-slate-500">{{ $t->mahasiswa?->npm }}</div>
                                </td>
                                <td>{{ $t->mataKuliah?->nama }}</td>
                                <td>{{ $t->tahunAkademik?->tahun }} {{ $t->semester?->label() }}</td>
                                <td class="text-end">Rp {{ number_format($t->total_tagihan, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($t->total_dibayar, 0, ',', '.') }}</td>
                                <td class="text-end tw-font-semibold">Rp {{ number_format($t->sisa_tagihan, 0, ',', '.') }}
                                </td>
                                <td><span
                                        class="badge bg-{{ match ($t->status->value) {
                                            'lunas' => 'success',
                                            'dibayar_sebagian' => 'info',
                                            'menunggu_verifikasi' => 'warning',
                                            'terlambat' => 'danger',
                                            'dibatalkan' => 'secondary',
                                            'draft' => 'light text-dark',
                                            default => 'secondary',
                                        } }}">{{ $t->status->label() }}</span>
                                </td>
                                <td class="text-end"><a href="{{ route('admin.tagihan.show', $t) }}"
                                        class="btn btn-sm btn-light"><i data-lucide="eye" class="tw-w-4 tw-h-4"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center tw-text-slate-500 tw-py-4">Belum ada tagihan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $tagihans->links() }}
        </div>
    </div>
@endsection
