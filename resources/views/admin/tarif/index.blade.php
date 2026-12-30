{{-- resources/views/admin/tarif/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Tarif Mata Kuliah')
@section('breadcrumb', 'Master Data / Tarif')

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-4">
                    <select name="mata_kuliah_id" class="form-select form-select-sm">
                        <option value="">Semua Mata Kuliah</option>
                        @foreach ($mataKuliahs as $mk)
                            <option value="{{ $mk->id }}" @selected(request('mata_kuliah_id') == $mk->id)>{{ $mk->kode }} —
                                {{ $mk->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="tahun_akademik_id" class="form-select form-select-sm">
                        <option value="">Semua Tahun Akademik</option>
                        @foreach ($tahunAkademiks as $ta)
                            <option value="{{ $ta->id }}" @selected(request('tahun_akademik_id') == $ta->id)>{{ $ta->tahun }}
                                {{ $ta->semester->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-sm btn-dark">Filter</button>
                    <a href="{{ route('admin.tarif.index') }}" class="btn btn-sm btn-light">Reset</a>
                </div>
            </form>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="tw-text-sm tw-text-slate-500">Total: {{ $tarifs->total() }} tarif</div>
                <a href="{{ route('admin.tarif.create') }}" class="btn btn-sm btn-dark">
                    <i data-lucide="plus" class="tw-w-4 tw-h-4"></i> Tambah Tarif
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle tw-text-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Mata Kuliah</th>
                            <th>Tahun Akademik</th>
                            <th class="text-end">Tarif Normal</th>
                            <th class="text-end">Diskon</th>
                            <th class="text-end">Tarif Akhir</th>
                            <th>Berlaku</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tarifs as $t)
                            <tr>
                                <td>
                                    <div class="tw-font-medium">{{ $t->mataKuliah?->nama }}</div>
                                    <div class="tw-text-xs tw-text-slate-500">{{ $t->mataKuliah?->kode }}</div>
                                </td>
                                <td>{{ $t->tahunAkademik?->tahun }} {{ $t->tahunAkademik?->semester?->label() }}</td>
                                <td class="text-end">Rp {{ number_format($t->tarif_normal, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($t->diskon, 0, ',', '.') }}</td>
                                <td class="text-end tw-font-semibold">Rp {{ number_format($t->tarif_akhir, 0, ',', '.') }}
                                </td>
                                <td>{{ $t->tanggal_berlaku?->format('d M Y') }}</td>
                                <td>
                                    <span
                                        class="badge bg-{{ $t->is_active ? 'success' : 'secondary' }}">{{ $t->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.tarif.edit', $t) }}" class="btn btn-sm btn-light"><i
                                            data-lucide="pencil" class="tw-w-4 tw-h-4"></i></a>
                                    <button type="button" class="btn btn-sm btn-light text-danger"
                                        onclick="confirmDelete('{{ route('admin.tarif.destroy', $t) }}', 'tarif {{ $t->mataKuliah?->nama }}')">
                                        <i data-lucide="trash-2" class="tw-w-4 tw-h-4"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center tw-text-slate-500 tw-py-4">Belum ada tarif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $tarifs->links() }}
        </div>
    </div>

    <form id="deleteForm" method="POST" style="display:none">@csrf @method('DELETE')</form>
@endsection

@push('scripts')
    <script>
        function confirmDelete(url, nama) {
            Swal.fire({
                title: 'Hapus tarif?',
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
