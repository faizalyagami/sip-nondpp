<?php

namespace App\Services;

use App\Enums\StatusPembayaran;
use App\Enums\StatusTagihan;
use App\Models\{Pembayaran, Tagihan, PembayaranHistory};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PembayaranService
{
    public function __construct(
        private AuditService $audit,
        private TagihanService $tagihanService
    ) {}

    /**
     * Mahasiswa / admin membuat pengajuan pembayaran (status: menunggu_verifikasi).
     * TIDAK mengubah saldo tagihan. Saldo baru berubah setelah verifikasi.
     */
    public function ajukan(Tagihan $tagihan, array $data): Pembayaran
    {
        return DB::transaction(function () use ($tagihan, $data) {
            $tagihan = Tagihan::where('id', $tagihan->id)->lockForUpdate()->firstOrFail();

            if (in_array($tagihan->status->value, [StatusTagihan::DIBATALKAN->value, StatusTagihan::LUNAS->value])) {
                throw new \RuntimeException('Tagihan tidak dapat dibayar (sudah lunas/dibatalkan).');
            }

            $nominal = (float) $data['nominal'];
            $sisa    = (float) $tagihan->sisa_tagihan;

            if ($nominal <= 0) throw new \RuntimeException('Nominal pembayaran harus lebih dari 0.');
            if ($nominal > $sisa) {
                throw new \RuntimeException('Nominal melebihi sisa tagihan (Rp ' . number_format($sisa, 0, ',', '.') . ').');
            }

            // Cegah dobel pengajuan menunggu untuk nominal yang sama? Boleh cicilan, jadi tidak diblokir.

            $pembayaran = Pembayaran::create([
                'no_transaksi'      => $this->generateNoTransaksi(),
                'tagihan_id'        => $tagihan->id,
                'mahasiswa_id'      => $tagihan->mahasiswa_id,
                'tanggal_pembayaran' => $data['tanggal_pembayaran'] ?? now()->toDateString(),
                'metode'            => $data['metode'],
                'nominal'           => $nominal,
                'no_referensi'      => $data['no_referensi'] ?? null,
                'catatan'           => $data['catatan'] ?? null,
                'bukti_pembayaran'  => $data['bukti_pembayaran'] ?? null,
                'status'            => StatusPembayaran::MENUNGGU_VERIFIKASI->value,
                'created_by'        => auth()->id(),
            ]);

            PembayaranHistory::create([
                'pembayaran_id' => $pembayaran->id,
                'status_dari'   => null,
                'status_ke'     => StatusPembayaran::MENUNGGU_VERIFIKASI->value,
                'keterangan'    => 'Pengajuan pembayaran dibuat',
                'changed_by'    => auth()->id(),
            ]);

            // Status tagihan: jika belum ada pembayaran berhasil & tidak lunas → menunggu_verifikasi
            $this->tagihanService->recalculate($tagihan);

            $this->audit->log('pembayaran.ajukan', Pembayaran::class, $pembayaran->id, null, $pembayaran->toArray());
            return $pembayaran;
        });
    }

    public function generateNoTransaksi(): string
    {
        $prefix = 'TRX-' . now()->format('Ymd') . '-';
        $last = Pembayaran::where('no_transaksi', 'like', $prefix . '%')->orderByDesc('id')->value('no_transaksi');
        $seq = $last ? ((int) Str::afterLast($last, '-')) + 1 : 1;
        return $prefix . str_pad($seq, 5, '0', STR_PAD_LEFT);
    }
}
