<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\{FromQuery, WithHeadings, WithMapping};

class MahasiswaExport implements FromQuery, WithHeadings, WithMapping
{
    public function __construct(private array $filter = []) {}

    public function query()
    {
        return Mahasiswa::query()
            ->with(['programStudi.fakultas'])
            ->when($this->filter['q'] ?? null, fn($q, $s) => $q->where(
                fn($qq) => $qq->where('npm', 'like', "%$s%")->orWhere('nama_lengkap', 'like', "%$s%")
            ))
            ->when($this->filter['program_studi_id'] ?? null, fn($q, $v) => $q->where('program_studi_id', $v))
            ->when($this->filter['angkatan'] ?? null, fn($q, $v) => $q->where('angkatan', $v))
            ->when($this->filter['status'] ?? null, fn($q, $v) => $q->where('status', $v))
            ->orderBy('npm');
    }

    public function headings(): array
    {
        return ['NPM', 'Nama Lengkap', 'Program Studi', 'Fakultas', 'Angkatan', 'Email', 'No HP', 'Status'];
    }

    public function map($m): array
    {
        return [
            $m->npm,
            $m->nama_lengkap,
            $m->programStudi?->nama,
            $m->programStudi?->fakultas?->nama,
            $m->angkatan,
            $m->email,
            $m->no_hp,
            $m->status?->label(),
        ];
    }
}
