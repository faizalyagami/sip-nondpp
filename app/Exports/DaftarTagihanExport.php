<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\{FromCollection, WithHeadings, WithMapping};

class DaftarTagihanExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private Collection $tagihans) {}
    public function collection()
    {
        return $this->tagihans;
    }
    public function headings(): array
    {
        return ['No Tagihan', 'NPM', 'Mahasiswa', 'Prodi', 'Mata Kuliah', 'Periode', 'Total', 'Dibayar', 'Sisa', 'Status', 'Jatuh Tempo'];
    }
    public function map($t): array
    {
        return [
            $t->no_tagihan,
            $t->mahasiswa?->npm,
            $t->mahasiswa?->nama_lengkap,
            $t->mahasiswa?->programStudi?->nama,
            $t->mataKuliah?->nama,
            $t->tahunAkademik?->tahun . ' ' . $t->semester?->label(),
            $t->total_tagihan,
            $t->total_dibayar,
            $t->sisa_tagihan,
            $t->status->label(),
            $t->tanggal_jatuh_tempo?->format('Y-m-d'),
        ];
    }
}
