<?php

namespace App\Imports;

use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Services\MahasiswaService;
use Maatwebsite\Excel\Concerns\{ToCollection, WithHeadingRow};
use Illuminate\Support\Collection;

class MahasiswaImport implements ToCollection, WithHeadingRow
{
    public int $berhasil = 0;
    public array $gagal = [];

    public function __construct(private MahasiswaService $service) {}

    public function collection(Collection $rows): void
    {
        foreach ($rows as $i => $row) {
            $baris = $i + 2; // +1 header +1 index
            try {
                $ps = ProgramStudi::where('kode', trim((string)($row['kode_prodi'] ?? '')))->first();
                if (!$ps) throw new \RuntimeException("Kode prodi '{$row['kode_prodi']}' tidak ditemukan.");

                $npm = trim((string)($row['npm'] ?? ''));
                if (!$npm) throw new \RuntimeException('NPM kosong.');
                if (Mahasiswa::where('npm', $npm)->exists()) throw new \RuntimeException("NPM $npm sudah ada.");

                $this->service->create([
                    'npm'              => $npm,
                    'nama_lengkap'     => trim((string)($row['nama_lengkap'] ?? '')),
                    'program_studi_id' => $ps->id,
                    'angkatan'         => (int)($row['angkatan'] ?? now()->year),
                    'email'            => trim((string)($row['email'] ?? '')) ?: null,
                    'no_hp'            => trim((string)($row['no_hp'] ?? '')) ?: null,
                    'status'           => in_array($row['status'] ?? 'aktif', ['aktif', 'cuti', 'lulus', 'nonaktif']) ? $row['status'] : 'aktif',
                ]);
                $this->berhasil++;
            } catch (\Throwable $e) {
                $this->gagal[] = "Baris $baris: " . $e->getMessage();
            }
        }
    }
}
