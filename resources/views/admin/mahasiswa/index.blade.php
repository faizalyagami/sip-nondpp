{{-- resources/views/admin/mahasiswa/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Data Mahasiswa')
@section('breadcrumb', 'Master Data / Mahasiswa')

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <div class="card-body">
            {{-- Toolbar --}}
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-3">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm"
                        placeholder="Cari NPM / Nama...">
                </div>
                <div class="col-md-2">
                    <select name="program_studi_id" class="form-select form-select-sm">
                        <option value="">Semua Prodi</option>
                        @foreach ($programStudis as $ps)
                            <option value="{{ $ps->id }}" @selected(request('program_studi_id') == $ps->id)>{{ $ps->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="angkatan" class="form-select form-select-sm">
                        <option value="">Semua Angkatan</option>
                        @foreach ($angkatans as $a)
                            <option value="{{ $a }}" @selected(request('angkatan') == $a)>{{ $a }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        @foreach (\App\Enums\StatusMahasiswa::cases() as $s)
                            <option value="{{ $s->value }}" @selected(request('status') == $s->value)>{{ $s->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-sm btn-dark">Filter</button>
                    <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-sm btn-light">Reset</a>
                </div>
            </form>

            {{-- Action bar --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="tw-text-sm tw-text-slate-500">Total: {{ $mahasiswas->total() }} mahasiswa</div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.mahasiswa.export', request()->query()) }}"
                        class="btn btn-sm btn-outline-success">
                        <i data-lucide="download" class="tw-w-4 tw-h-4"></i> Export Excel
                    </a>
                    <a href="{{ route('admin.mahasiswa.import.form') }}" class="btn btn-sm btn-outline-primary">
                        <i data-lucide="upload" class="tw-w-4 tw-h-4"></i> Import
                    </a>
                    <a href="{{ route('admin.mahasiswa.create') }}" class="btn btn-sm btn-dark">
                        <i data-lucide="plus" class="tw-w-4 tw-h-4"></i> Tambah
                    </a>
                </div>
            </div>

            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle tw-text-sm">
                    <thead class="table-light">
                        <tr>
                            <th>NPM</th>
                            <th>Nama Lengkap</th>
                            <th>Prodi</th>
                            <th>Fakultas</th>
                            <th>Angkatan</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mahasiswas as $m)
                            <tr>
                                <td class="tw-font-mono tw-text-xs">{{ $m->npm }}</td>
                                <td>{{ $m->nama_lengkap }}</td>
                                <td>{{ $m->programStudi?->nama }}</td>
                                <td class="tw-text-slate-500">{{ $m->programStudi?->fakultas?->nama }}</td>
                                <td>{{ $m->angkatan }}</td>
                                <td>
                                    <span
                                        class="badge bg-{{ match ($m->status->value) {
                                            'aktif' => 'success',
                                            'cuti' => 'warning',
                                            'lulus' => 'info',
                                            default => 'secondary',
                                        } }}">{{ $m->status->label() }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.mahasiswa.show', $m) }}" class="btn btn-sm btn-light"
                                        title="Detail"><i data-lucide="eye" class="tw-w-4 tw-h-4"></i></a>
                                    <a href="{{ route('admin.mahasiswa.edit', $m) }}" class="btn btn-sm btn-light"
                                        title="Edit"><i data-lucide="pencil" class="tw-w-4 tw-h-4"></i></a>
                                    <button type="button" class="btn btn-sm btn-light text-danger"
                                        onclick="confirmDelete('{{ route('admin.mahasiswa.destroy', $m) }}', '{{ $m->nama_lengkap }}')"
                                        title="Hapus">
                                        <i data-lucide="trash-2" class="tw-w-4 tw-h-4"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center tw-text-slate-500 tw-py-4">Belum ada data mahasiswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $mahasiswas->links() }}
        </div>
    </div>

    {{-- Hidden delete form --}}
    <form id="deleteForm" method="POST" style="display:none">
        @csrf @method('DELETE')
    </form>
@endsection

@push('scripts')
    <script>
        function confirmDelete(url, nama) {
            Swal.fire({
                title: 'Hapus mahasiswa?',
                text: `Data ${nama} akan dihapus.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Hapus',
                confirmButtonColor: '#dc2626',
                cancelButtonText: 'Batal'
            }).then((res) => {
                if (res.isConfirmed) {
                    const f = document.getElementById('deleteForm');
                    f.action = url;
                    f.submit();
                }
            });
        }
    </script>
@endpush
