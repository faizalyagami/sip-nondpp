@extends('layouts.admin')
@section('title', 'Buat Tagihan')
@section('breadcrumb', 'Transaksi / Tagihan / Buat')

@section('content')
    @include('admin._partials.flash')
    <form method="POST" action="{{ route('admin.tagihan.store') }}">
        @csrf
        <div class="card">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Mahasiswa <span class="text-danger">*</span></label>
                        <select name="mahasiswa_ids[]" multiple size="8"
                            class="form-select @error('mahasiswa_ids') is-invalid @enderror" required>
                            @foreach ($mahasiswas as $m)
                                <option value="{{ $m->id }}" @selected(in_array($m->id, old('mahasiswa_ids', [])))>{{ $m->npm }} —
                                    {{ $m->nama_lengkap }}</option>
                            @endforeach
                        </select>
                        <div class="form-text tw-text-xs">Pilih satu atau banyak (Ctrl/Cmd).</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Mata Kuliah <span class="text-danger">*</span></label>
                        <select name="mata_kuliah_ids[]" multiple size="8"
                            class="form-select @error('mata_kuliah_ids') is-invalid @enderror" required>
                            @foreach ($mataKuliahs as $mk)
                                <option value="{{ $mk->id }}" @selected(in_array($mk->id, old('mata_kuliah_ids', [])))>{{ $mk->kode }} —
                                    {{ $mk->nama }} ({{ $mk->programStudi?->nama }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tahun Akademik <span class="text-danger">*</span></label>
                        <select name="tahun_akademik_id"
                            class="form-select @error('tahun_akademik_id') is-invalid @enderror" required>
                            <option value="">-- Pilih --</option>
                            @foreach ($tahunAkademiks as $ta)
                                <option value="{{ $ta->id }}" @selected(old('tahun_akademik_id') == $ta->id)>{{ $ta->tahun }}
                                    {{ $ta->semester->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Tagihan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_tagihan"
                            value="{{ old('tanggal_tagihan', now()->format('Y-m-d')) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jatuh Tempo <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_jatuh_tempo"
                            value="{{ old('tanggal_jatuh_tempo', now()->addDays(14)->format('Y-m-d')) }}"
                            class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Diskon (opsional)</label>
                        <input type="number" step="0.01" name="diskon" value="{{ old('diskon', 0) }}"
                            class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Biaya Tambahan (opsional)</label>
                        <input type="number" step="0.01" name="biaya_tambahan" value="{{ old('biaya_tambahan', 0) }}"
                            class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Catatan</label>
                        <input type="text" name="catatan" value="{{ old('catatan') }}" class="form-control">
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('admin.tagihan.index') }}" class="btn btn-light">Batal</a>
                <button class="btn btn-dark">Buat Tagihan</button>
            </div>
        </div>
    </form>
@endsection
