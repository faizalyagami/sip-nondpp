<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\{FromCollection, WithHeadings, WithMapping};

class PembayaranExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private Collection $pembayarans) {}
    public function collection()
    {
        return $this->pembayarans;
    }
    public function headings(): array
    {
        return ['No Transaksi', 'No Tagihan', 'NPM', 'Mahasiswa', 'Mata Kuliah', 'Tanggal', 'Metode', 'Nominal', 'No Referensi', 'Status'];
    }
    public function map($p): array
    {
        return [
            $p->no_transaksi,
            $p->tagihan?->no_tagihan,
            $p->mahasiswa?->npm,
            $p->mahasiswa?->nama_lengkap,
            $p->tagihan?->mataKuliah?->nama,
            $p->tanggal_pembayaran?->format('Y-m-d'),
            $p->metode->label(),
            $p->nominal,
            $p->no_referensi,
            $p->status->label(),
        ];
    }
}
