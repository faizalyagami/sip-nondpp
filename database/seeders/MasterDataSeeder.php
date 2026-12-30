<?php

namespace Database\Seeders;

use App\Models\{Fakultas, ProgramStudi, MataKuliah, TahunAkademik, TarifMataKuliah};
use App\Enums\Semester;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $f1 = Fakultas::firstOrCreate(['kode' => 'FT'], ['nama' => 'Fakultas Teknik']);
        $f2 = Fakultas::firstOrCreate(['kode' => 'FE'], ['nama' => 'Fakultas Ekonomi']);
        $p1 = ProgramStudi::firstOrCreate(['kode' => 'TI'], ['fakultas_id' => $f1->id, 'nama' => 'Teknik Informatika', 'jenjang' => 'S1']);
        $p2 = ProgramStudi::firstOrCreate(['kode' => 'SI'], ['fakultas_id' => $f1->id, 'nama' => 'Sistem Informasi', 'jenjang' => 'S1']);
        $p3 = ProgramStudi::firstOrCreate(['kode' => 'AK'], ['fakultas_id' => $f2->id, 'nama' => 'Akuntansi', 'jenjang' => 'S1']);

        $ta = TahunAkademik::firstOrCreate(
            ['tahun' => '2024/2025', 'semester' => Semester::GANJIL],
            ['tanggal_mulai' => '2024-09-01', 'tanggal_berakhir' => '2025-01-31', 'is_active' => true]
        );

        $mks = [
            [$p1, 'TI101', 'Algoritma & Pemrograman', 3, 750000],
            [$p1, 'TI102', 'Basis Data', 3, 800000],
            [$p2, 'SI101', 'Analisis Sistem', 3, 700000],
            [$p3, 'AK101', 'Akuntansi Keuangan Menengah', 3, 850000],
        ];
        foreach ($mks as [$ps, $kode, $nama, $sks, $tarif]) {
            $mk = MataKuliah::firstOrCreate(['kode' => $kode], [
                'program_studi_id' => $ps->id,
                'nama' => $nama,
                'sks' => $sks,
                'jenis_pembayaran' => 'non_dpp',
                'tarif_default' => $tarif,
                'is_active' => true,
            ]);
            TarifMataKuliah::firstOrCreate(
                ['mata_kuliah_id' => $mk->id, 'tahun_akademik_id' => $ta->id],
                ['tarif_normal' => $tarif, 'diskon' => 0, 'tarif_akhir' => $tarif, 'tanggal_berlaku' => now(), 'is_active' => true]
            );
        }
    }
}
