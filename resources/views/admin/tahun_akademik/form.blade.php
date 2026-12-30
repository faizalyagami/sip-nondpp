{{-- resources/views/admin/tahun_akademik/form.blade.php --}}
@extends('layouts.admin')
@section('title', $tahunAkademik ? 'Edit Tahun Akademik' : 'Tambah Tahun Akademik')
@section('breadcrumb', 'Master Data / Tahun Akademik / ' . ($tahunAkademik ? 'Edit' : 'Tambah'))

@section('content')
    @include('admin._partials.flash')

    <form method="POST"
        action="{{ $tahunAkademik ? route('admin.tahun-akademik.update', $tahunAkademik) : route('admin.tahun-akademik.store') }}">
        @csrf
        @if ($tahunAkademik)
            @method('PUT')
        @endif

        <div class="card">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Tahun Akademik <span class="text-danger">*</span></label>
                        <input type="text" name="tahun" value="{{ old('tahun', $tahunAkademik?->tahun) }}"
                            placeholder="2024/2025" class="form-control @error('tahun') is-invalid @enderror" required>
                        @error('tahun')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Semester <span class="text-danger">*</span></label>
                        <select name="semester" class="form-select @error('semester') is-invalid @enderror" required>
                            @foreach (\App\Enums\Semester::cases() as $s)
                                <option value="{{ $s->value }}" @selected(old('semester', $tahunAkademik?->semester?->value) == $s->value)>{{ $s->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('semester')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <div class="form-check tw-mt-2">
                            <input type="checkbox" name="is_active" value="1" id="isActive" class="form-check-input"
                                @checked(old('is_active', $tahunAkademik?->is_active))>
                            <label for="isActive" class="form-check-label tw-text-sm">Jadikan periode aktif</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_mulai"
                            value="{{ old('tanggal_mulai', $tahunAkademik?->tanggal_mulai?->format('Y-m-d')) }}"
                            class="form-control @error('tanggal_mulai') is-invalid @enderror" required>
                        @error('tanggal_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Berakhir <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_berakhir"
                            value="{{ old('tanggal_berakhir', $tahunAkademik?->tanggal_berakhir?->format('Y-m-d')) }}"
                            class="form-control @error('tanggal_berakhir') is-invalid @enderror" required>
                        @error('tanggal_berakhir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('admin.tahun-akademik.index') }}" class="btn btn-light">Batal</a>
                <button class="btn btn-dark">{{ $tahunAkademik ? 'Simpan Perubahan' : 'Simpan' }}</button>
            </div>
        </div>
    </form>
@endsection
