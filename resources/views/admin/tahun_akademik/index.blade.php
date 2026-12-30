@extends('layouts.admin')
@section('title', 'Tahun Akademik')
@section('breadcrumb', 'Master Data / Tahun Akademik')

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="tw-text-sm tw-text-slate-500">Total: {{ $tahunAkademiks->total() }} periode</div>
                <a href="{{ route('admin.tahun-akademik.create') }}" class="btn btn-sm btn-dark">
                    <i data-lucide="plus" class="tw-w-4 tw-h-4"></i> Tambah Periode
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle tw-text-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Tahun</th>
                            <th>Semester</th>
                            <th>Mulai</th>
                            <th>Berakhir</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tahunAkademiks as $ta)
                            <tr>
                                <td class="tw-font-semibold">{{ $ta->tahun }}</td>
                                <td>{{ $ta->semester->label() }}</td>
                                <td>{{ $ta->tanggal_mulai?->format('d M Y') }}</td>
                                <td>{{ $ta->tanggal_berakhir?->format('d M Y') }}</td>
                                <td>
                                    @if ($ta->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if (!$ta->is_active)
                                        <form method="POST" action="{{ route('admin.tahun-akademik.activate', $ta) }}"
                                            class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-success" title="Aktifkan">
                                                <i data-lucide="check-circle" class="tw-w-4 tw-h-4"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.tahun-akademik.edit', $ta) }}" class="btn btn-sm btn-light">
                                        <i data-lucide="pencil" class="tw-w-4 tw-h-4"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-light text-danger"
                                        onclick="confirmDelete('{{ route('admin.tahun-akademik.destroy', $ta) }}', '{{ $ta->tahun }} {{ $ta->semester->label() }}')">
                                        <i data-lucide="trash-2" class="tw-w-4 tw-h-4"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center tw-text-slate-500 tw-py-4">Belum ada periode akademik.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $tahunAkademiks->links() }}
        </div>
    </div>
@endsection
