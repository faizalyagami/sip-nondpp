<?php

namespace App\Services;

use App\Models\MataKuliah;
use Illuminate\Support\Facades\DB;

class MataKuliahService
{
    public function __construct(private AuditService $audit) {}

    public function create(array $data): MataKuliah
    {
        return DB::transaction(function () use ($data) {
            $mk = MataKuliah::create($data);
            $this->audit->log('mata_kuliah.create', MataKuliah::class, $mk->id, null, $mk->toArray());
            return $mk;
        });
    }

    public function update(MataKuliah $mk, array $data): MataKuliah
    {
        return DB::transaction(function () use ($mk, $data) {
            $lama = $mk->toArray();
            $mk->update($data);
            $this->audit->log('mata_kuliah.update', MataKuliah::class, $mk->id, $lama, $mk->toArray());
            return $mk->fresh();
        });
    }

    public function delete(MataKuliah $mk): void
    {
        if ($mk->tagihans()->exists()) {
            throw new \RuntimeException('Mata kuliah memiliki tagihan. Tidak dapat dihapus.');
        }
        DB::transaction(function () use ($mk) {
            $lama = $mk->toArray();
            $mk->delete();
            $this->audit->log('mata_kuliah.delete', MataKuliah::class, $mk->id, $lama, null);
        });
    }
}
