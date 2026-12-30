<?php

namespace App\Services;

use App\Enums\StatusPembayaran;
use App\Enums\StatusTagihan;
use App\Models\{Pembayaran, PembayaranVerification, PembayaranHistory, Tagihan};
use Illuminate\Support\Facades\DB;

class VerifikasiPembayaranService
{
    public function __construct(
        private AuditService $audit,
        private TagihanService $tagihanService
    ) {}

    public function setujui(Pembayaran $pembayaran, ?string $catatan = null): Pembayaran
    {
        return DB::transaction(function () use ($pembayaran, $catatan) {
            $pembayaran = Pembayaran::where('id', $pembayaran->id)->lockForUpdate()->firstOrFail();

            if ($pembayaran->status->value !== StatusPembayaran::MENUNGGU_VERIFIKASI->value) {
                throw new \RuntimeException('Pembayaran sudah diproses sebelumnya.');
            }

            $tagihan = Tagihan::where('id', $pembayaran->tagihan_id)->lockForUpdate()->firstOrFail();

            // Validasi ulang nominal vs sisa (race condition: dua transaksi menunggu)
            $sisa = (float) $tagihan->sisa_tagihan;
            if ((float) $pembayaran->nominal > $sisa) {
                throw new \RuntimeException('Nominal pembayaran melebihi sisa tagihan saat verifikasi (sisa Rp ' . number_format($sisa, 0, ',', '.') . ').');
            }

            $dari = $pembayaran->status->value;
            $pembayaran->update(['status' => StatusPembayaran::BERHASIL->value]);

            PembayaranVerification::create([
                'pembayaran_id' => $pembayaran->id,
                'admin_id'      => auth()->id(),
                'aksi'          => 'verify',
                'catatan'       => $catatan,
                'verified_at'   => now(),
            ]);

            PembayaranHistory::create([
                'pembayaran_id' => $pembayaran->id,
                'status_dari'   => $dari,
                'status_ke'     => StatusPembayaran::BERHASIL->value,
                'keterangan'    => $catatan ?? 'Pembayaran diverifikasi',
                'changed_by'    => auth()->id(),
            ]);

            // Hitung ulang tagihan (lunas / sebagian)
            $tagihanBaru = $this->tagihanService->recalculate($tagihan);

            $this->audit->log(
                'pembayaran.verify',
                Pembayaran::class,
                $pembayaran->id,
                ['status' => $dari],
                ['status' => StatusPembayaran::BERHASIL->value, 'tagihan_status' => $tagihanBaru->status->value]
            );

            return $pembayaran->fresh();
        });
    }

    public function tolak(Pembayaran $pembayaran, string $alasan): Pembayaran
    {
        if (trim($alasan) === '') {
            throw new \RuntimeException('Alasan penolakan wajib diisi.');
        }
        return DB::transaction(function () use ($pembayaran, $alasan) {
            $pembayaran = Pembayaran::where('id', $pembayaran->id)->lockForUpdate()->firstOrFail();

            if ($pembayaran->status->value !== StatusPembayaran::MENUNGGU_VERIFIKASI->value) {
                throw new \RuntimeException('Pembayaran sudah diproses sebelumnya.');
            }

            $dari = $pembayaran->status->value;
            $pembayaran->update(['status' => StatusPembayaran::DITOLAK->value]);

            PembayaranVerification::create([
                'pembayaran_id' => $pembayaran->id,
                'admin_id'      => auth()->id(),
                'aksi'          => 'reject',
                'catatan'       => $alasan,
                'verified_at'   => now(),
            ]);

            PembayaranHistory::create([
                'pembayaran_id' => $pembayaran->id,
                'status_dari'   => $dari,
                'status_ke'     => StatusPembayaran::DITOLAK->value,
                'keterangan'    => $alasan,
                'changed_by'    => auth()->id(),
            ]);

            // Ditolak tidak mengubah saldo. Recalculate tetap untuk update status menunggu_verifikasi→belum
            $this->tagihanService->recalculate($pembayaran->tagihan);

            $this->audit->log(
                'pembayaran.reject',
                Pembayaran::class,
                $pembayaran->id,
                ['status' => $dari],
                ['status' => StatusPembayaran::DITOLAK->value, 'alasan' => $alasan]
            );

            return $pembayaran->fresh();
        });
    }
}
