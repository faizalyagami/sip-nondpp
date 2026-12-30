{{-- resources/views/admin/tarif/form.blade.php --}}
@extends('layouts.admin')
@section('title', $tarif ? 'Edit Tarif' : 'Tambah Tarif')
@section('breadcrumb', 'Master Data / Tarif / ' . ($tarif ? 'Edit' : 'Tambah'))

@section('content')
    @include('admin._partials.flash')

    <form method="POST" action="{{ $tarif ? route('admin.tarif.update', $tarif) : route('admin.tarif.store') }}">
        @csrf
        @if ($tarif)
            @method('PUT')
        @endif
        <div class="card">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Mata Kuliah <span class="text-danger">*</span></label>
                        <select name="mata_kuliah_id" class="form-select @error('mata_kuliah_id') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih --</option>
                            @foreach ($mataKuliahs as $mk)
                                <option value="{{ $mk->id }}" @selected(old('mata_kuliah_id', $tarif?->mata_kuliah_id) == $mk->id)>
                                    {{ $mk->kode }} — {{ $mk->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('mata_kuliah_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tahun Akademik <span class="text-danger">*</span></label>
                        <select name="tahun_akademik_id"
                            class="form-select @error('tahun_akademik_id') is-invalid @enderror" required>
                            <option value="">-- Pilih --</option>
                            @foreach ($tahunAkademiks as $ta)
                                <option value="{{ $ta->id }}" @selected(old('tahun_akademik_id', $tarif?->tahun_akademik_id) == $ta->id)>
                                    {{ $ta->tahun }} {{ $ta->semester->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('tahun_akademik_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tarif Normal (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="tarif_normal" id="tarif_normal"
                            value="{{ old('tarif_normal', $tarif?->tarif_normal ?? 0) }}"
                            class="form-control @error('tarif_normal') is-invalid @enderror" required>
                        @error('tarif_normal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Diskon (Rp)</label>
                        <input type="number" step="0.01" name="diskon" id="diskon"
                            value="{{ old('diskon', $tarif?->diskon ?? 0) }}"
                            class="form-control @error('diskon') is-invalid @enderror">
                        @error('diskon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tarif Akhir (Rp)</label>
                        <input type="text" id="tarif_akhir" class="form-control" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Berlaku <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_berlaku"
                            value="{{ old('tanggal_berlaku', $tarif?->tanggal_berlaku?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                            class="form-control @error('tanggal_berlaku') is-invalid @enderror" required>
                        @error('tanggal_berlaku')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1" @selected(old('is_active', $tarif?->is_active ?? true) == 1)>Aktif</option>
                            <option value="0" @selected(old('is_active', $tarif?->is_active ?? true) == 0)>Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="alert alert-info tw-text-xs tw-mt-3 tw-mb-0">
                    <i data-lucide="info" class="tw-w-3 tw-h-3"></i>
                    Tarif yang sudah dipakai pada tagihan tidak dapat diubah nominalnya (snapshot tersimpan di tagihan).
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('admin.tarif.index') }}" class="btn btn-light">Batal</a>
                <button class="btn btn-dark">{{ $tarif ? 'Simpan Perubahan' : 'Simpan' }}</button>
            </div>
        </div>
    </form>
@endsection

<form method="POST" action="{{ $tarif ? route('admin.tarif.update', $tarif) : route('admin.tarif.store') }}"
    x-data="{
        normal: {{ (float) old('tarif_normal', $tarif?->tarif_normal ?? 0) }},
        diskon: {{ (float) old('diskon', $tarif?->diskon ?? 0) }},
        get akhir() { return Math.max(0, (Number(this.normal) || 0) - (Number(this.diskon) || 0)); }
    }">
