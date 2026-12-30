@extends('layouts.admin')
@section('title', 'Perwalian Mata Kuliah')
@section('breadcrumb', 'Transaksi / Perwalian')

@section('content')
    @include('admin._partials.flash')
    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-4"><input type="text" name="q" value="{{ request('q') }}"
                        class="form-control form-control-sm" placeholder="Cari NPM / Nama..."></div>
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
                    <a href="{{ route('admin.perwalian.index') }}" class="btn btn-sm btn-light">Reset</a>
                </div>
            </form>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="tw-text-sm tw-text-slate-500">Total: {{ $perwalians->total() }} perwalian</div>
                <a href="{{ route('admin.perwalian.create') }}" class="btn btn-sm btn-dark"><i data-lucide="plus"
                        class="tw-w-4 tw-h-4"></i> Tambah Perwalian</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle tw-text-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Mahasiswa</th>
                            <th>Mata Kuliah</th>
                            <th>Periode</th>
                            <th>Diwalikan Oleh</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($perwalians as $p)
                            <tr>
                                <td>
                                    <div class="tw-font-medium">{{ $p->mahasiswa?->nama_lengkap }}</div>
                                    <div class="tw-text-xs tw-text-slate-500">{{ $p->mahasiswa?->npm }}</div>
                                </td>
                                <td>{{ $p->mataKuliah?->nama }}</td>
                                <td>{{ $p->tahunAkademik?->tahun }} {{ $p->tahunAkademik?->semester?->label() }}</td>
                                <td>{{ $p->admin?->name }}</td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-light text-danger"
                                        onclick="confirmDelete('{{ route('admin.perwalian.destroy', $p) }}','perwalian ini')"><i
                                            data-lucide="trash-2" class="tw-w-4 tw-h-4"></i></button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center tw-text-slate-500 tw-py-4">Belum ada perwalian.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $perwalians->links() }}
        </div>
    </div>
@endsection
