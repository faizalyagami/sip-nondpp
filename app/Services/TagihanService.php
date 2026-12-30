<?php

namespace App\Services;

use App\Enums\StatusTagihan;
use App\Enums\Semester;
use App\Models\{Tagihan, TagihanDetail, TarifMataKuliah, PerwalianMataKuliah, Mahasiswa, TahunAkademik};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TagihanService
{
    public function __construct(private AuditService $audit) {}

    /**
     * Buat tagihan individual dari perwalian (snapshot tarif).
     */
    public function buatIndividual(Mahasiswa $mahasiswa, int $mataKuliahId, int $tahunAkademikId, array $opsi = []): Tagihan
    {
        return DB::transaction(function () use ($mahasiswa, $mataKuliahId, $tahunAkademikId, $opsi) {
            $ta = TahunAkademik::findOrFail($tahunAkademikId);
            $semester = $ta->semester->value;

            // Cek duplikat: mahasiswa + MK + TA + semester (kecuali penagihan ulang eksplisit)
            $duplikat = Tagihan::where([
                'mahasiswa_id'        => $mahasiswa->id,
                'mata_kuliah_id'      => $mataKuliahId,
                'tahun_akademik_id'   => $tahunAkademikId,
                'semester'            => $semester,
                'is_penagihan_ulang'  => false,
            ])->whereNotIn('status', [StatusTagihan::DIBATALKAN->value])->exists();

            if ($duplikat) {
                throw new \RuntimeException('Tagihan untuk mahasiswa, mata kuliah, dan periode ini sudah ada.');
            }

            // Ambil tarif aktif periode ini
            $tarif = TarifMataKuliah::where('mata_kuliah_id', $mataKuliahId)
                ->where('tahun_akademik_id', $tahunAkademikId)
                ->where('is_active', true)
                ->first();

            if (!$tarif) {
                throw new \RuntimeException('Tarif untuk mata kuliah pada periode ini belum diatur.');
            }

            $diskon        = (float) ($opsi['diskon'] ?? $tarif->diskon ?? 0);
            $biayaTambahan = (float) ($opsi['biaya_tambahan'] ?? 0);
            $subtotal      = max(0, (float) $tarif->tarif_normal - $diskon + $biayaTambahan);

            $tagihan = Tagihan::create([
                'no_tagihan'         => $this->generateNoTagihan(),
                'mahasiswa_id'       => $mahasiswa->id,
                'mata_kuliah_id'     => $mataKuliahId,
                'tahun_akademik_id'  => $tahunAkademikId,
                'semester'           => $semester,
                'total_tagihan'      => $subtotal,
                'total_dibayar'      => 0,
                'sisa_tagihan'       => $subtotal,
                'tanggal_tagihan'    => $opsi['tanggal_tagihan'] ?? now()->toDateString(),
                'tanggal_jatuh_tempo' => $opsi['tanggal_jatuh_tempo'] ?? now()->addDays(14)->toDateString(),
                'status'             => $opsi['status'] ?? StatusTagihan::BELUM_DIBAYAR->value,
                'no_va_bsi'          => $this->generateVaBsi(),
                'is_penagihan_ulang' => (bool) ($opsi['is_penagihan_ulang'] ?? false),
                'catatan'            => $opsi['catatan'] ?? null,
                'created_by'         => auth()->id(),
            ]);

            // Snapshot tarif
            TagihanDetail::create([
                'tagihan_id'      => $tagihan->id,
                'tarif_normal'    => $tarif->tarif_normal,
                'diskon'          => $diskon,
                'biaya_tambahan'  => $biayaTambahan,
                'subtotal'        => $subtotal,
                'keterangan'      => 'Snapshot tarif ' . $ta->tahun . ' ' . $ta->semester->label(),
            ]);

            $this->audit->log('tagihan.create', Tagihan::class, $tagihan->id, null, $tagihan->toArray());
            return $tagihan;
        });
    }

    /**
     * Buat tagihan massal dari filter mahasiswa + daftar mata kuliah.
     * Mengembalikan ringkasan hasil (berhasil, dilewati, error).
     */
    public function buatMassal(array $mahasiswaIds, array $mataKuliahIds, int $tahunAkademikId, array $opsi = []): array
    {
        $hasil = ['berhasil' => 0, 'dilewati' => 0, 'error' => []];

        foreach ($mahasiswaIds as $mid) {
            $mahasiswa = Mahasiswa::find($mid);
            if (!$mahasiswa) {
                $hasil['error'][] = "Mahasiswa ID $mid tidak ditemukan";
                continue;
            }

            foreach ($mataKuliahIds as $mkid) {
                try {
                    $this->buatIndividual($mahasiswa, $mkid, $tahunAkademikId, $opsi);
                    $hasil['berhasil']++;
                } catch (\RuntimeException $e) {
                    if (str_contains($e->getMessage(), 'sudah ada')) {
                        $hasil['dilewati']++;
                    } else {
                        $hasil['error'][] = "{$mahasiswa->npm} / MK $mkid: " . $e->getMessage();
                    }
                }
            }
        }
        return $hasil;
    }

    /**
     * Hitung ulang status tagihan berdasarkan transaksi berhasil.
     * Dipanggil dari VerifikasiPembayaranService setelah verifikasi.
     */
    public function recalculate(Tagihan $tagihan): Tagihan
    {
        return DB::transaction(function () use ($tagihan) {
            $tagihan = Tagihan::where('id', $tagihan->id)->lockForUpdate()->firstOrFail();

            if (in_array($tagihan->status->value, [StatusTagihan::DIBATALKAN->value])) {
                return $tagihan;
            }

            $totalBayar = (float) $tagihan->pembayarans()
                ->where('status', 'berhasil')
                ->sum('nominal');

            $total     = (float) $tagihan->total_tagihan;
            $sisa      = max(0, $total - $totalBayar);
            $adaTunggu = $tagihan->pembayarans()->where('status', 'menunggu_verifikasi')->exists();

            if ($totalBayar <= 0) {
                if ($adaTunggu) {
                    $status = StatusTagihan::MENUNGGU_VERIFIKASI;
                } elseif ($tagihan->tanggal_jatuh_tempo && now()->gt($tagihan->tanggal_jatuh_tempo)) {
                    $status = StatusTagihan::TERLAMBAT;
                } else {
                    $status = StatusTagihan::BELUM_DIBAYAR;
                }
            } elseif ($sisa > 0) {
                $status = StatusTagihan::DIBAYAR_SEBAGIAN;
            } else {
                $status = StatusTagihan::LUNAS;
            }

            $tagihan->update([
                'total_dibayar' => $totalBayar,
                'sisa_tagihan'  => $sisa,
                'status'        => $status->value,
            ]);

            return $tagihan->fresh();
        });
    }

    public function generateNoTagihan(): string
    {
        $prefix = 'TGH-' . now()->format('Ym') . '-';
        $last = Tagihan::where('no_tagihan', 'like', $prefix . '%')->orderByDesc('id')->value('no_tagihan');
        $seq = $last ? ((int) Str::afterLast($last, '-')) + 1 : 1;
        return $prefix . str_pad($seq, 5, '0', STR_PAD_LEFT);
    }

    private function generateVaBsi(): string
    {
        // Stub VA: 10 digit unik. Integrasi API bank sesungguhnya di luar cakupan.
        return '8808' . str_pad((string) random_int(1, 99999999), 8, '0', STR_PAD_LEFT);
    }
}
