{{-- resources/views/admin/mata_kuliah/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Data Mata Kuliah')
@section('breadcrumb', 'Master Data / Mata Kuliah')

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-3">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm"
                        placeholder="Cari kode / nama...">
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
                    <select name="jenis_pembayaran" class="form-select form-select-sm">
                        <option value="">Semua Jenis</option>
                        @foreach (['non_dpp', 'praktikum', 'seminar', 'lainnya'] as $j)
                            <option value="{{ $j }}" @selected(request('jenis_pembayaran') == $j)>
                                {{ ucfirst(str_replace('_', ' ', $j)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="1" @selected(request('status') === '1')>Aktif</option>
                        <option value="0" @selected(request('status') === '0')>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-sm btn-dark">Filter</button>
                    <a href="{{ route('admin.mata-kuliah.index') }}" class="btn btn-sm btn-light">Reset</a>
                </div>
            </form>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="tw-text-sm tw-text-slate-500">Total: {{ $mataKuliahs->total() }} mata kuliah</div>
                <a href="{{ route('admin.mata-kuliah.create') }}" class="btn btn-sm btn-dark">
                    <i data-lucide="plus" class="tw-w-4 tw-h-4"></i> Tambah
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle tw-text-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Prodi</th>
                            <th>SKS</th>
                            <th>Jenis</th>
                            <th>Tarif Default</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mataKuliahs as $mk)
                            <tr>
                                <td class="tw-font-mono tw-text-xs">{{ $mk->kode }}</td>
                                <td>{{ $mk->nama }}</td>
                                <td>{{ $mk->programStudi?->nama }}</td>
                                <td>{{ $mk->sks }}</td>
                                <td><span
                                        class="badge bg-light text-dark">{{ ucfirst(str_replace('_', ' ', $mk->jenis_pembayaran)) }}</span>
                                </td>
                                <td>Rp {{ number_format($mk->tarif_default, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge bg-{{ $mk->is_active ? 'success' : 'secondary' }}">
                                        {{ $mk->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.mata-kuliah.edit', $mk) }}" class="btn btn-sm btn-light"><i
                                            data-lucide="pencil" class="tw-w-4 tw-h-4"></i></a>
                                    <button type="button" class="btn btn-sm btn-light text-danger"
                                        onclick="confirmDelete('{{ route('admin.mata-kuliah.destroy', $mk) }}', '{{ $mk->nama }}')">
                                        <i data-lucide="trash-2" class="tw-w-4 tw-h-4"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center tw-text-slate-500 tw-py-4">Belum ada mata kuliah.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $mataKuliahs->links() }}
        </div>
    </div>

    <form id="deleteForm" method="POST" style="display:none">@csrf @method('DELETE')</form>
@endsection

@push('scripts')
    <script>
        function confirmDelete(url, nama) {
            Swal.fire({
                title: 'Hapus mata kuliah?',
                text: `${nama} akan dihapus.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Hapus',
                confirmButtonColor: '#dc2626',
                cancelButtonText: 'Batal'
            }).then((r) => {
                if (r.isConfirmed) {
                    const f = document.getElementById('deleteForm');
                    f.action = url;
                    f.submit();
                }
            });
        }
    </script>
@endpush
