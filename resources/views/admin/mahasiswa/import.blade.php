{{-- resources/views/admin/mahasiswa/import.blade.php --}}
@extends('layouts.admin')
@section('title', 'Import Mahasiswa')
@section('breadcrumb', 'Master Data / Mahasiswa / Import')

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <div class="card-body">
            <h5 class="tw-font-semibold tw-mb-2">Import Data Mahasiswa dari Excel/CSV</h5>
            <p class="tw-text-sm tw-text-slate-500">
                Gunakan template agar format sesuai. Kolom: <code>npm, nama_lengkap, kode_prodi, angkatan, email, no_hp,
                    status</code>.
            </p>
            <a href="{{ route('admin.mahasiswa.template') }}" class="btn btn-sm btn-outline-secondary tw-mb-4">
                <i data-lucide="file-down" class="tw-w-4 tw-h-4"></i> Unduh Template CSV
            </a>

            <form method="POST" action="{{ route('admin.mahasiswa.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">File Excel/CSV <span class="text-danger">*</span></label>
                    <input type="file" name="file" accept=".xlsx,.xls,.csv"
                        class="form-control @error('file') is-invalid @enderror" required>
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button class="btn btn-dark">Import</button>
                <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-light">Kembali</a>
            </form>

            @if (session('import_errors'))
                <div class="alert alert-warning tw-mt-4">
                    <strong>Baris yang gagal:</strong>
                    <ul class="tw-mb-0 tw-mt-1 tw-pl-4">
                        @foreach (session('import_errors') as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
@endsection
