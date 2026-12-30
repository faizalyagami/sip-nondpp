@extends('layouts.admin')
@section('title', 'Detail Verifikasi')
@section('breadcrumb', 'Transaksi / Verifikasi / ' . $pembayaran->no_transaksi)

@section('content')
    @include('admin._partials.flash')
    <div class="row g-4">
        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <h5 class="tw-font-semibold tw-mb-3">Informasi Pembayaran</h5>
                    <table class="table table-borderless tw-text-sm tw-mb-0">
                        <tr>
                            <td class="tw-text-slate-500" style="width:180px">No Transaksi</td>
                            <td class="tw-font-mono">{{ $pembayaran->no_transaksi }}</td>
                        </tr>
                        <tr>
                            <td class="tw-text-slate-500">Mahasiswa</td>
                            <td>{{ $pembayaran->mahasiswa?->nama_lengkap }} ({{ $pembayaran->mahasiswa?->npm }})</td>
                        </tr>
                        <tr>
                            <td class="tw-text-slate-500">Tagihan</td>
                            <td>{{ $pembayaran->tagihan?->no_tagihan }} — {{ $pembayaran->tagihan?->mataKuliah?->nama }}
                            </td>
                        </tr>
                        <tr>
                            <td class="tw-text-slate-500">Nominal</td>
                            <td class="tw-font-bold">Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="tw-text-slate-500">Metode</td>
                            <td>{{ $pembayaran->metode->label() }}</td>
                        </tr>
                        <tr>
                            <td class="tw-text-slate-500">Tanggal</td>
                            <td>{{ $pembayaran->tanggal_pembayaran?->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <td class="tw-text-slate-500">No Referensi</td>
                            <td>{{ $pembayaran->no_referensi ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="tw-text-slate-500">Catatan</td>
                            <td>{{ $pembayaran->catatan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="tw-text-slate-500">Status</td>
                            <td><span class="badge bg-warning">{{ $pembayaran->status->label() }}</span></td>
                        </tr>
                    </table>
                </div>
            </div>
            @if ($pembayaran->bukti_pembayaran)
                <div class="card tw-mt-3">
                    <div class="card-body">
                        <h6 class="tw-font-semibold tw-mb-2">Bukti Pembayaran</h6>
                        <a href="{{ route('admin.verifikasi.bukti', $pembayaran) }}" target="_blank"
                            class="btn btn-sm btn-outline-secondary">
                            <i data-lucide="external-link" class="tw-w-4 tw-h-4"></i> Buka Bukti
                        </a>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-md-5">
            <div class="card" x-data="{ mode: 'none' }">
                <div class="card-body">
                    <h6 class="tw-font-semibold tw-mb-3">Aksi Verifikasi</h6>
                    <form method="POST" action="{{ route('admin.verifikasi.setujui', $pembayaran) }}" class="mb-3">
                        @csrf
                        <label class="form-label tw-text-sm">Catatan Verifikasi (opsional)</label>
                        <textarea name="catatan" class="form-control mb-2" rows="2"></textarea>
                        <button type="submit" class="btn btn-success w-100"
                            onclick="event.preventDefault(); Swal.fire({title:'Setujui pembayaran?',text:'Tagihan akan diperbarui.',icon:'question',showCancelButton:true,confirmButtonText:'Setujui',cancelButtonText:'Batal'}).then(r=>{if(r.isConfirmed) this.form.submit();})">
                            <i data-lucide="check" class="tw-w-4 tw-h-4"></i> Setujui Pembayaran
                        </button>
                    </form>
                    <hr>
                    <form method="POST" action="{{ route('admin.verifikasi.tolak', $pembayaran) }}">
                        @csrf
                        <label class="form-label tw-text-sm">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="alasan" class="form-control mb-2" rows="2" required></textarea>
                        <button type="submit" class="btn btn-danger w-100"
                            onclick="event.preventDefault(); Swal.fire({title:'Tolak pembayaran?',text:'Alasan wajib diisi.',icon:'warning',showCancelButton:true,confirmButtonText:'Tolak',confirmButtonColor:'#dc2626',cancelButtonText:'Batal'}).then(r=>{if(r.isConfirmed) this.form.submit();})">
                            <i data-lucide="x" class="tw-w-4 tw-h-4"></i> Tolak Pembayaran
                        </button>
                    </form>
                </div>
            </div>
            <div class="card tw-mt-3">
                <div class="card-body">
                    <h6 class="tw-font-semibold tw-mb-3">Riwayat Status</h6>
                    @forelse ($pembayaran->histories as $h)
                        <div class="tw-border-l-2 tw-border-slate-300 tw-pl-3 tw-mb-2">
                            <div class="tw-text-xs tw-text-slate-500">{{ $h->created_at->format('d M Y H:i') }}</div>
                            <div class="tw-text-sm">{{ $h->status_dari ?? '-' }} → {{ $h->status_ke }}</div>
                            <div class="tw-text-xs tw-text-slate-600">{{ $h->keterangan }}</div>
                        </div>
                    @empty
                        <div class="tw-text-sm tw-text-slate-500">Belum ada riwayat.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
