@extends('layouts.admin')
@section('title', 'Tambah Perwalian')
@section('breadcrumb', 'Transaksi / Perwalian / Tambah')

@section('content')
    @include('admin._partials.flash')
    <form method="POST" action="{{ route('admin.perwalian.store') }}">
        @csrf
        <div class="card">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Tahun Akademik <span class="text-danger">*</span></label>
                        <select name="tahun_akademik_id" class="form-select @error('tahun_akademik_id') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih --</option>
                            @foreach ($tahunAkademiks as $ta)
                                <option value="{{ $ta->id }}" @selected(old('tahun_akademik_id') == $ta->id)>{{ $ta->tahun }}
                                    {{ $ta->semester->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Pilih Mahasiswa <span class="text-danger">*</span></label>
                        <select name="mahasiswa_ids[]" multiple size="8"
                            class="form-select @error('mahasiswa_ids') is-invalid @enderror" required>
                            @foreach ($mahasiswas as $m)
                                <option value="{{ $m->id }}" @selected(in_array($m->id, old('mahasiswa_ids', [])))>{{ $m->npm }} —
                                    {{ $m->nama_lengkap }}</option>
                            @endforeach
                        </select>
                        <div class="form-text tw-text-xs">Tahan Ctrl/Cmd untuk memilih lebih dari satu.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Pilih Mata Kuliah <span class="text-danger">*</span></label>
                        <select name="mata_kuliah_ids[]" multiple size="8"
                            class="form-select @error('mata_kuliah_ids') is-invalid @enderror" required>
                            @foreach ($mataKuliahs as $mk)
                                <option value="{{ $mk->id }}" @selected(in_array($mk->id, old('mata_kuliah_ids', [])))>{{ $mk->kode }} —
                                    {{ $mk->nama }}</option>
                            @endforeach
                        </select>
                        <div class="form-text tw-text-xs">Tahan Ctrl/Cmd untuk memilih lebih dari satu.</div>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('admin.perwalian.index') }}" class="btn btn-light">Batal</a>
                <button class="btn btn-dark">Simpan Perwalian</button>
            </div>
        </div>
    </form>
@endsection
