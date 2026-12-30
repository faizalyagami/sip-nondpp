{{-- resources/views/admin/mahasiswa/form.blade.php --}}
@extends('layouts.admin')
@section('title', $mahasiswa ? 'Edit Mahasiswa' : 'Tambah Mahasiswa')
@section('breadcrumb', 'Master Data / Mahasiswa / ' . ($mahasiswa ? 'Edit' : 'Tambah'))

@section('content')
    @include('admin._partials.flash')

    <form method="POST"
        action="{{ $mahasiswa ? route('admin.mahasiswa.update', $mahasiswa) : route('admin.mahasiswa.store') }}">
        @csrf
        @if ($mahasiswa)
            @method('PUT')
        @endif

        <div class="card">
            <div class="card-body">
                <h5 class="tw-font-semibold tw-mb-4">Informasi Mahasiswa</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">NPM <span class="text-danger">*</span></label>
                        <input type="text" name="npm" value="{{ old('npm', $mahasiswa?->npm) }}"
                            class="form-control @error('npm') is-invalid @enderror" required>
                        @error('npm')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lengkap"
                            value="{{ old('nama_lengkap', $mahasiswa?->nama_lengkap) }}"
                            class="form-control @error('nama_lengkap') is-invalid @enderror" required>
                        @error('nama_lengkap')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Program Studi <span class="text-danger">*</span></label>
                        <select name="program_studi_id" class="form-select @error('program_studi_id') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih --</option>
                            @foreach ($programStudis as $ps)
                                <option value="{{ $ps->id }}" @selected(old('program_studi_id', $mahasiswa?->program_studi_id) == $ps->id)>
                                    {{ $ps->nama }} ({{ $ps->fakultas?->nama }})
                                </option>
                            @endforeach
                        </select>
                        @error('program_studi_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Angkatan <span class="text-danger">*</span></label>
                        <input type="number" name="angkatan"
                            value="{{ old('angkatan', $mahasiswa?->angkatan ?? now()->year) }}"
                            class="form-control @error('angkatan') is-invalid @enderror" required>
                        @error('angkatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach (\App\Enums\StatusMahasiswa::cases() as $s)
                                <option value="{{ $s->value }}" @selected(old('status', $mahasiswa?->status?->value ?? 'aktif') == $s->value)>{{ $s->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $mahasiswa?->email) }}"
                            class="form-control @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nomor HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $mahasiswa?->no_hp) }}"
                            class="form-control @error('no_hp') is-invalid @enderror">
                        @error('no_hp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @if (!$mahasiswa)
                        <div class="col-md-6">
                            <label class="form-label">Password <span class="tw-text-xs tw-text-slate-400">(opsional, default
                                    = NPM)</span></label>
                            <input type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-light">Batal</a>
                <button class="btn btn-dark">{{ $mahasiswa ? 'Simpan Perubahan' : 'Simpan' }}</button>
            </div>
        </div>
    </form>
@endsection
