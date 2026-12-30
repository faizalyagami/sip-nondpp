{{-- resources/views/admin/mata_kuliah/form.blade.php --}}
@extends('layouts.admin')
@section('title', $mataKuliah ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah')
@section('breadcrumb', 'Master Data / Mata Kuliah / ' . ($mataKuliah ? 'Edit' : 'Tambah'))

@section('content')
    @include('admin._partials.flash')

    <form method="POST"
        action="{{ $mataKuliah ? route('admin.mata-kuliah.update', $mataKuliah) : route('admin.mata-kuliah.store') }}">
        @csrf
        @if ($mataKuliah)
            @method('PUT')
        @endif
        <div class="card">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Kode <span class="text-danger">*</span></label>
                        <input type="text" name="kode" value="{{ old('kode', $mataKuliah?->kode) }}"
                            class="form-control @error('kode') is-invalid @enderror" required>
                        @error('kode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Nama Mata Kuliah <span class="text-danger">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama', $mataKuliah?->nama) }}"
                            class="form-control @error('nama') is-invalid @enderror" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Program Studi <span class="text-danger">*</span></label>
                        <select name="program_studi_id" class="form-select @error('program_studi_id') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih --</option>
                            @foreach ($programStudis as $ps)
                                <option value="{{ $ps->id }}" @selected(old('program_studi_id', $mataKuliah?->program_studi_id) == $ps->id)>{{ $ps->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('program_studi_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">SKS <span class="text-danger">*</span></label>
                        <input type="number" name="sks" value="{{ old('sks', $mataKuliah?->sks ?? 2) }}"
                            class="form-control @error('sks') is-invalid @enderror" required>
                        @error('sks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jenis Pembayaran <span class="text-danger">*</span></label>
                        <select name="jenis_pembayaran" class="form-select @error('jenis_pembayaran') is-invalid @enderror"
                            required>
                            @foreach (['non_dpp', 'praktikum', 'seminar', 'lainnya'] as $j)
                                <option value="{{ $j }}" @selected(old('jenis_pembayaran', $mataKuliah?->jenis_pembayaran ?? 'non_dpp') == $j)>
                                    {{ ucfirst(str_replace('_', ' ', $j)) }}</option>
                            @endforeach
                        </select>
                        @error('jenis_pembayaran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tarif Default (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="tarif_default"
                            value="{{ old('tarif_default', $mataKuliah?->tarif_default ?? 0) }}"
                            class="form-control @error('tarif_default') is-invalid @enderror" required>
                        @error('tarif_default')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1" @selected(old('is_active', $mataKuliah?->is_active ?? true) == 1)>Aktif</option>
                            <option value="0" @selected(old('is_active', $mataKuliah?->is_active ?? true) == 0)>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $mataKuliah?->deskripsi) }}</textarea>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('admin.mata-kuliah.index') }}" class="btn btn-light">Batal</a>
                <button class="btn btn-dark">{{ $mataKuliah ? 'Simpan Perubahan' : 'Simpan' }}</button>
            </div>
        </div>
    </form>
@endsection
