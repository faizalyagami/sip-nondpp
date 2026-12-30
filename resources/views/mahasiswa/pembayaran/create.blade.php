@extends('layouts.mahasiswa')
@section('title', 'Konfirmasi Pembayaran')
@section('content')
    @include('admin._partials.flash')
    <div class="card">
        <div class="card-body">
            <h5 class="tw-font-semibold tw-mb-3">Konfirmasi Pembayaran</h5>
            <div class="alert alert-info tw-text-sm">
                Tagihan: <strong>{{ $tagihan->no_tagihan }}</strong> — {{ $tagihan->mataKuliah?->nama }}<br>
                Sisa tagihan: <strong>Rp {{ number_format($tagihan->sisa_tagihan, 0, ',', '.') }}</strong>
            </div>
            <form method="POST" action="{{ route('mahasiswa.pembayaran.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="tagihan_id" value="{{ $tagihan->id }}">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Pembayaran <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_pembayaran"
                            value="{{ old('tanggal_pembayaran', now()->format('Y-m-d')) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Metode <span class="text-danger">*</span></label>
                        <select name="metode" class="form-select" required>
                            @foreach (\App\Enums\MetodePembayaran::cases() as $m)
                                <option value="{{ $m->value }}" @selected(old('metode') == $m->value)>{{ $m->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="nominal"
                            value="{{ old('nominal', $tagihan->sisa_tagihan) }}" max="{{ $tagihan->sisa_tagihan }}"
                            class="form-control" required>
                        <div class="form-text tw-text-xs">Boleh cicilan, tidak boleh melebihi sisa tagihan.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No Referensi (opsional)</label>
                        <input type="text" name="no_referensi" value="{{ old('no_referensi') }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Upload Bukti Pembayaran</label>
                        <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" class="form-control">
                        <div class="form-text tw-text-xs">Maks 5MB. JPG/PNG/PDF.</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2">{{ old('catatan') }}</textarea>
                    </div>
                </div>
                <div class="tw-mt-4 tw-flex tw-gap-2">
                    <a href="{{ route('mahasiswa.tagihan.show', $tagihan) }}" class="btn btn-light">Batal</a>
                    <button class="btn btn-dark">Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
