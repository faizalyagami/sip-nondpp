<?php

namespace App\Services;

use App\Models\{PerwalianMataKuliah, Mahasiswa};
use Illuminate\Support\Facades\DB;

class PerwalianService
{
    public function __construct(private AuditService $audit) {}

    /**
     * Walikan daftar MK ke satu mahasiswa. Duplikat di-skip.
     */
    public function walikan(Mahasiswa $mahasiswa, array $mataKuliahIds, int $tahunAkademikId): array
    {
        return DB::transaction(function () use ($mahasiswa, $mataKuliahIds, $tahunAkademikId) {
            $baru = 0;
            $skip = 0;
            foreach ($mataKuliahIds as $mkid) {
                $exists = PerwalianMataKuliah::where([
                    'mahasiswa_id' => $mahasiswa->id,
                    'mata_kuliah_id' => $mkid,
                    'tahun_akademik_id' => $tahunAkademikId,
                ])->exists();
                if ($exists) {
                    $skip++;
                    continue;
                }

                $pw = PerwalianMataKuliah::create([
                    'mahasiswa_id' => $mahasiswa->id,
                    'mata_kuliah_id' => $mkid,
                    'tahun_akademik_id' => $tahunAkademikId,
                    'diwalikan_oleh' => auth()->id(),
                ]);
                $this->audit->log('perwalian.create', PerwalianMataKuliah::class, $pw->id, null, $pw->toArray());
                $baru++;
            }
            return ['baru' => $baru, 'dilewati' => $skip];
        });
    }
}
