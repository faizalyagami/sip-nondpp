{{-- resources/views/admin/mahasiswa/show.blade.php --}}
@extends('layouts.admin')
@section('title', 'Detail Mahasiswa')
@section('breadcrumb', 'Master Data / Mahasiswa / ' . $mahasiswa->nama_lengkap)

@section('content')
    @include('admin._partials.flash')

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body tw-text-center">
                    <div
                        class="tw-w-16 tw-h-16 tw-rounded-full tw-bg-teal-600 tw-text-white tw-mx-auto tw-flex tw-items-center tw-justify-center tw-text-xl tw-font-bold tw-mb-3">
                        {{ strtoupper(substr($mahasiswa->nama_lengkap, 0, 1)) }}
                    </div>
                    <h5 class="tw-font-semibold tw-mb-1">{{ $mahasiswa->nama_lengkap }}</h5>
                    <p class="tw-text-slate-500 tw-text-sm">{{ $mahasiswa->npm }}</p>
                    <span
                        class="badge bg-{{ match ($mahasiswa->status->value) {
                            'aktif' => 'success',
                            'cuti' => 'warning',
                            'lulus' => 'info',
                            default => 'secondary',
                        } }}">{{ $mahasiswa->status->label() }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h6 class="tw-font-semibold tw-mb-3">Informasi Akademik</h6>
                    <table class="table table-borderless tw-text-sm tw-mb-0">
                        <tr>
                            <td class="tw-text-slate-500" style="width:200px">Program Studi</td>
                            <td>{{ $mahasiswa->programStudi?->nama }}</td>
                        </tr>
                        <tr>
                            <td class="tw-text-slate-500">Fakultas</td>
                            <td>{{ $mahasiswa->programStudi?->fakultas?->nama }}</td>
                        </tr>
                        <tr>
                            <td class="tw-text-slate-500">Angkatan</td>
                            <td>{{ $mahasiswa->angkatan }}</td>
                        </tr>
                        <tr>
                            <td class="tw-text-slate-500">Email</td>
                            <td>{{ $mahasiswa->email ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="tw-text-slate-500">No HP</td>
                            <td>{{ $mahasiswa->no_hp ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="card tw-mt-3">
                <div class="card-body">
                    <h6 class="tw-font-semibold tw-mb-3">Ringkasan Keuangan</h6>
                    <div class="row g-3 tw-text-sm">
                        <div class="col-md-4">
                            <div class="tw-text-slate-500">Total Tagihan</div>
                            <div class="tw-font-semibold">{{ $mahasiswa->tagihans->count() }} tagihan</div>
                        </div>
                        <div class="col-md-4">
                            <div class="tw-text-slate-500">Total Pembayaran</div>
                            <div class="tw-font-semibold">{{ $mahasiswa->pembayarans->count() }} transaksi</div>
                        </div>
                        <div class="col-md-4">
                            <div class="tw-text-slate-500">Status</div>
                            <div class="tw-font-semibold">{{ $mahasiswa->status->label() }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tw-mt-3 tw-flex tw-gap-2">
                <a href="{{ route('admin.mahasiswa.edit', $mahasiswa) }}" class="btn btn-sm btn-dark">Edit</a>
                <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-sm btn-light">Kembali</a>
            </div>
        </div>
    </div>
@endsection
