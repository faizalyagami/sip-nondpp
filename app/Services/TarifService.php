<?php

namespace App\Services;

use App\Models\TarifMataKuliah;
use Illuminate\Support\Facades\DB;

class TarifService
{
    public function __construct(private AuditService $audit) {}

    public function create(array $data): TarifMataKuliah
    {
        return DB::transaction(function () use ($data) {
            // Cegah duplikat tarif untuk MK + tahun akademik yang sama
            $exists = TarifMataKuliah::where('mata_kuliah_id', $data['mata_kuliah_id'])
                ->where('tahun_akademik_id', $data['tahun_akademik_id'])
                ->exists();
            if ($exists) {
                throw new \RuntimeException('Tarif untuk mata kuliah dan tahun akademik ini sudah ada.');
            }
            $data['tarif_akhir'] = max(0, (float) $data['tarif_normal'] - (float) ($data['diskon'] ?? 0));
            $tarif = TarifMataKuliah::create($data);
            $this->audit->log('tarif.create', TarifMataKuliah::class, $tarif->id, null, $tarif->toArray());
            return $tarif;
        });
    }

    public function update(TarifMataKuliah $tarif, array $data): TarifMataKuliah
    {
        return DB::transaction(function () use ($tarif, $data) {
            // Tarif yang sudah dipakai pada tagihan TIDAK boleh berubah retroaktif.
            // Snapshot sudah tersimpan di tagihan_details, tetapi master tarif juga dikunci
            // jika sudah pernah digunakan (aturan bisnis: tarif master immutable setelah dipakai).
            $sudahDipakai = $tarif->mataKuliah
                ->tagihans()
                ->where('tahun_akademik_id', $tarif->tahun_akademik_id)
                ->exists();

            if ($sudahDipakai) {
                // Hanya izinkan nonaktifkan atau tanggal berlaku; nominal dikunci
                $nominalBerubah = (float) $data['tarif_normal'] !== (float) $tarif->tarif_normal
                    || (float) ($data['diskon'] ?? 0) !== (float) $tarif->diskon;
                if ($nominalBerubah) {
                    throw new \RuntimeException('Tarif sudah digunakan pada tagihan. Nominal tidak dapat diubah; buat tarif baru untuk periode lain.');
                }
            }

            $lama = $tarif->toArray();
            $data['tarif_akhir'] = max(0, (float) $data['tarif_normal'] - (float) ($data['diskon'] ?? 0));
            $tarif->update($data);
            $this->audit->log('tarif.update', TarifMataKuliah::class, $tarif->id, $lama, $tarif->toArray());
            return $tarif->fresh();
        });
    }

    public function delete(TarifMataKuliah $tarif): void
    {
        $sudahDipakai = $tarif->mataKuliah
            ->tagihans()
            ->where('tahun_akademik_id', $tarif->tahun_akademik_id)
            ->exists();
        if ($sudahDipakai) {
            throw new \RuntimeException('Tarif sudah digunakan pada tagihan dan tidak dapat dihapus.');
        }
        DB::transaction(function () use ($tarif) {
            $lama = $tarif->toArray();
            $tarif->delete();
            $this->audit->log('tarif.delete', TarifMataKuliah::class, $tarif->id, $lama, null);
        });
    }
}
