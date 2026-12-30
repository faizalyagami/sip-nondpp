@extends('layouts.admin')
@section('title', 'Perwalian Mata Kuliah')
@section('breadcrumb', 'Transaksi / Perwalian')

@section('content')
    @include('admin._partials.flash')

    @if (session('tagihan_errors'))
        <div class="alert alert-warning">
            <strong>Sebagian tagihan gagal dibuat:</strong>
            <ul class="tw-mb-0 tw-mt-1 tw-pl-4">
                @foreach (session('tagihan_errors') as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            {{-- Filter --}}
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm"
                        placeholder="Cari NPM / Nama...">
                </div>
                <div class="col-md-3">
                    <select name="tahun_akademik_id" class="form-select form-select-sm">
                        <option value="">Semua Periode</option>
                        @foreach ($tahunAkademiks as $ta)
                            <option value="{{ $ta->id }}" @selected(request('tahun_akademik_id') == $ta->id)>
                                {{ $ta->tahun }} {{ $ta->semester->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-sm btn-dark">Filter</button>
                    <a href="{{ route('admin.perwalian.index') }}" class="btn btn-sm btn-light">Reset</a>
                </div>
            </form>

            {{-- Action bar + Modal Generate --}}
            <div class="d-flex justify-content-between align-items-center mb-3" x-data="{ openGenerate: false }">
                <div class="tw-text-sm tw-text-slate-500">Total: {{ $perwalians->total() }} perwalian</div>

                <div class="d-flex gap-2">
                    @can('manage-perwalian')
                        <button type="button" class="btn btn-sm btn-outline-primary" @click="openGenerate = true">
                            <i data-lucide="file-plus" class="tw-w-4 tw-h-4"></i> Buat Tagihan dari Perwalian
                        </button>
                        <a href="{{ route('admin.perwalian.create') }}" class="btn btn-sm btn-dark">
                            <i data-lucide="plus" class="tw-w-4 tw-h-4"></i> Tambah Perwalian
                        </a>
                    @endcan
                </div>

                {{-- Modal Generate Tagihan --}}
                @can('manage-perwalian')
                    <div x-show="openGenerate" x-cloak
                        class="tw-fixed tw-inset-0 tw-z-50 tw-flex tw-items-center tw-justify-center tw-bg-slate-900/50"
                        @click.self="openGenerate = false">
                        <div class="tw-bg-white tw-rounded-xl tw-p-6 tw-w-full" style="max-width:480px">
                            <h6 class="tw-font-semibold tw-mb-3">Generate Tagihan dari Perwalian</h6>
                            <form method="POST" action="{{ route('admin.perwalian.generate-tagihan') }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Tahun Akademik <span class="text-danger">*</span></label>
                                    <select name="tahun_akademik_id" class="form-select" required>
                                        <option value="">-- Pilih --</option>
                                        @foreach ($tahunAkademiks as $ta)
                                            <option value="{{ $ta->id }}" @selected(request('tahun_akademik_id') == $ta->id)>
                                                {{ $ta->tahun }} {{ $ta->semester->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Mahasiswa (opsional)</label>
                                    <select name="mahasiswa_id" class="form-select">
                                        <option value="">Semua Mahasiswa</option>
                                        @foreach ($mahasiswas as $m)
                                            <option value="{{ $m->id }}">{{ $m->npm }} — {{ $m->nama_lengkap }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text tw-text-xs">Kosongkan untuk semua mahasiswa pada periode terpilih.
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Jatuh Tempo <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_jatuh_tempo"
                                        value="{{ now()->addDays(14)->format('Y-m-d') }}" class="form-control" required>
                                </div>
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-light" @click="openGenerate = false">Batal</button>
                                    <button type="submit" class="btn btn-dark">Generate</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endcan
            </div>

            {{-- Tabel --}}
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
                                    @can('manage-perwalian')
                                        <button type="button" class="btn btn-sm btn-light text-danger"
                                            onclick="confirmDelete('{{ route('admin.perwalian.destroy', $p) }}','perwalian ini')">
                                            <i data-lucide="trash-2" class="tw-w-4 tw-h-4"></i>
                                        </button>
                                    @endcan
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
