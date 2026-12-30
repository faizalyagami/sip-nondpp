<?php

namespace App\Services;

use App\Models\TahunAkademik;
use Illuminate\Support\Facades\DB;

class TahunAkademikService
{
    public function __construct(private AuditService $audit) {}

    public function create(array $data): TahunAkademik
    {
        return DB::transaction(function () use ($data) {
            if (!empty($data['is_active'])) {
                TahunAkademik::query()->update(['is_active' => false]);
            }
            $ta = TahunAkademik::create($data);
            $this->audit->log('tahun_akademik.create', TahunAkademik::class, $ta->id, null, $ta->toArray());
            return $ta;
        });
    }

    public function update(TahunAkademik $ta, array $data): TahunAkademik
    {
        return DB::transaction(function () use ($ta, $data) {
            $lama = $ta->toArray();
            if (!empty($data['is_active'])) {
                TahunAkademik::where('id', '!=', $ta->id)->update(['is_active' => false]);
            }
            $ta->update($data);
            $this->audit->log('tahun_akademik.update', TahunAkademik::class, $ta->id, $lama, $ta->toArray());
            return $ta->fresh();
        });
    }

    public function delete(TahunAkademik $ta): void
    {
        if ($ta->tagihans()->exists() || $ta->tarifs()->exists()) {
            throw new \RuntimeException('Tahun akademik masih digunakan pada tarif/tagihan.');
        }
        DB::transaction(function () use ($ta) {
            $lama = $ta->toArray();
            $ta->delete();
            $this->audit->log('tahun_akademik.delete', TahunAkademik::class, $ta->id, $lama, null);
        });
    }
}
