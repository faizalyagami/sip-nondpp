<?php

namespace App\Services;

use App\Models\{Tagihan, Pembayaran, Mahasiswa, MataKuliah, TahunAkademik};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanKeuanganService
{
    /**
     * Filter dasar yang dipakai semua laporan.
     */
    private function filterTagihan(Request $request)
    {
        return Tagihan::query()
            ->when($request->tahun_akademik_id, fn($q, $v) => $q->where('tahun_akademik_id', $v))
            ->when($request->semester, fn($q, $v) => $q->where('semester', $v))
            ->when($request->program_studi_id, fn($q, $v) => $q->whereHas('mahasiswa', fn($qq) => $qq->where('program_studi_id', $v)))
            ->when($request->mata_kuliah_id, fn($q, $v) => $q->where('mata_kuliah_id', $v))
            ->when($request->dari, fn($q, $v) => $q->whereDate('tanggal_tagihan', '>=', $v))
            ->when($request->sampai, fn($q, $v) => $q->whereDate('tanggal_tagihan', '<=', $v));
    }

    private function filterPembayaran(Request $request)
    {
        return Pembayaran::query()
            ->when($request->tahun_akademik_id, fn($q, $v) => $q->whereHas('tagihan', fn($qq) => $qq->where('tahun_akademik_id', $v)))
            ->when($request->semester, fn($q, $v) => $q->whereHas('tagihan', fn($qq) => $qq->where('semester', $v)))
            ->when($request->program_studi_id, fn($q, $v) => $q->whereHas('mahasiswa', fn($qq) => $qq->where('program_studi_id', $v)))
            ->when($request->mata_kuliah_id, fn($q, $v) => $q->whereHas('tagihan', fn($qq) => $qq->where('mata_kuliah_id', $v)))
            ->when($request->dari, fn($q, $v) => $q->whereDate('tanggal_pembayaran', '>=', $v))
            ->when($request->sampai, fn($q, $v) => $q->whereDate('tanggal_pembayaran', '<=', $v));
    }

    public function laporanTagihan(Request $r)
    {
        return $this->filterTagihan($r)->with(['mahasiswa.programStudi', 'mataKuliah', 'tahunAkademik'])
            ->orderByDesc('id')->get();
    }

    public function laporanLunas(Request $r)
    {
        return $this->filterTagihan($r)->where('status', 'lunas')
            ->with(['mahasiswa.programStudi', 'mataKuliah', 'tahunAkademik'])->orderByDesc('id')->get();
    }

    public function laporanBelumLunas(Request $r)
    {
        return $this->filterTagihan($r)->whereIn('status', ['belum_dibayar', 'dibayar_sebagian', 'terlambat'])
            ->with(['mahasiswa.programStudi', 'mataKuliah', 'tahunAkademik'])->orderByDesc('id')->get();
    }

    public function laporanMenungguVerifikasi(Request $r)
    {
        return $this->filterPembayaran($r)->where('status', 'menunggu_verifikasi')
            ->with(['mahasiswa.programStudi', 'tagihan.mataKuliah'])->orderByDesc('id')->get();
    }

    public function laporanDitolak(Request $r)
    {
        return $this->filterPembayaran($r)->where('status', 'ditolak')
            ->with(['mahasiswa.programStudi', 'tagihan.mataKuliah', 'verifications.admin'])->orderByDesc('id')->get();
    }

    public function laporanPendapatanPerMataKuliah(Request $r)
    {
        return $this->filterPembayaran($r)
            ->where('status', 'berhasil')
            ->with(['tagihan.mataKuliah'])
            ->get()
            ->groupBy(fn($p) => $p->tagihan?->mata_kuliah_id)
            ->map(function ($group) {
                $mk = $group->first()->tagihan?->mataKuliah;
                return (object) [
                    'mata_kuliah' => $mk?->nama,
                    'kode'        => $mk?->kode,
                    'transaksi'   => $group->count(),
                    'total'       => (float) $group->sum('nominal'),
                ];
            })
            ->values();
    }

    public function laporanPendapatanPerProgramStudi(Request $r)
    {
        return $this->filterPembayaran($r)
            ->where('status', 'berhasil')
            ->with(['mahasiswa.programStudi'])
            ->get()
            ->groupBy(fn($p) => $p->mahasiswa?->program_studi_id)
            ->map(function ($group) {
                $ps = $group->first()->mahasiswa?->programStudi;
                return (object) [
                    'program_studi' => $ps?->nama,
                    'kode'          => $ps?->kode,
                    'transaksi'     => $group->count(),
                    'total'         => (float) $group->sum('nominal'),
                ];
            })
            ->values();
    }

    public function laporanPendapatanPerSemester(Request $r)
    {
        return $this->filterPembayaran($r)
            ->where('status', 'berhasil')
            ->with(['tagihan.tahunAkademik'])
            ->get()
            ->groupBy(fn($p) => $p->tagihan?->tahun_akademik_id)
            ->map(function ($group) {
                $ta = $group->first()->tagihan?->tahunAkademik;
                return (object) [
                    'tahun_akademik' => $ta ? $ta->tahun . ' ' . $ta->semester?->label() : '-',
                    'transaksi'      => $group->count(),
                    'total'          => (float) $group->sum('nominal'),
                ];
            })
            ->values();
    }

    public function laporanPiutang(Request $r)
    {
        // Sisa tagihan yang belum lunas
        return $this->filterTagihan($r)
            ->whereIn('status', ['belum_dibayar', 'dibayar_sebagian', 'terlambat'])
            ->where('sisa_tagihan', '>', 0)
            ->with(['mahasiswa.programStudi', 'mataKuliah', 'tahunAkademik'])
            ->orderByDesc('sisa_tagihan')->get();
    }

    // ===== DASHBOARD =====

    public function ringkasanAdmin(): array
    {
        return [
            'total_mahasiswa'       => Mahasiswa::count(),
            'total_tagihan'         => Tagihan::count(),
            'total_nominal_tagihan' => (float) Tagihan::sum('total_tagihan'),
            'belum_dibayar'         => Tagihan::whereIn('status', ['belum_dibayar', 'dibayar_sebagian', 'terlambat'])->count(),
            'menunggu_verifikasi'   => Pembayaran::where('status', 'menunggu_verifikasi')->count(),
            'pembayaran_berhasil'   => Pembayaran::where('status', 'berhasil')->count(),
            'total_nominal_berhasil' => (float) Pembayaran::where('status', 'berhasil')->sum('nominal'),
            'total_piutang'         => (float) Tagihan::whereIn('status', ['belum_dibayar', 'dibayar_sebagian', 'terlambat'])->sum('sisa_tagihan'),
        ];
    }

    public function grafikPembayaranPerBulan(int $bulan = 6): array
    {
        $start = now()->subMonths($bulan - 1)->startOfMonth();
        $rows = Pembayaran::where('status', 'berhasil')
            ->where('tanggal_pembayaran', '>=', $start)
            ->selectRaw("DATE_FORMAT(tanggal_pembayaran,'%Y-%m') as ym, SUM(nominal) as total, COUNT(*) as jml")
            ->groupBy('ym')->orderBy('ym')->get();

        $labels = [];
        $data = [];
        $counts = [];
        for ($i = 0; $i < $bulan; $i++) {
            $d = now()->subMonths($bulan - 1 - $i);
            $ym = $d->format('Y-m');
            $labels[] = $d->translatedFormat('M Y');
            $row = $rows->firstWhere('ym', $ym);
            $data[] = $row ? (float) $row->total : 0;
            $counts[] = $row ? (int) $row->jml : 0;
        }
        return ['labels' => $labels, 'data' => $data, 'counts' => $counts];
    }

    public function grafikStatusPembayaran(): array
    {
        $statuses = ['lunas', 'dibayar_sebagian', 'belum_dibayar', 'menunggu_verifikasi', 'terlambat', 'dibatalkan'];
        $labels = [];
        $data = [];
        foreach ($statuses as $s) {
            $labels[] = \App\Enums\StatusTagihan::from($s)->label();
            $data[] = Tagihan::where('status', $s)->count();
        }
        return ['labels' => $labels, 'data' => $data];
    }

    public function grafikPendapatanPerSemester(): array
    {
        $rows = Pembayaran::where('status', 'berhasil')
            ->with(['tagihan.tahunAkademik'])->get()
            ->groupBy(fn($p) => $p->tagihan?->tahun_akademik_id);

        $labels = [];
        $data = [];
        foreach ($rows as $taId => $group) {
            $ta = $group->first()->tagihan?->tahunAkademik;
            $labels[] = $ta ? $ta->tahun . ' ' . $ta->semester->label() : '-';
            $data[] = (float) $group->sum('nominal');
        }
        return ['labels' => $labels, 'data' => $data];
    }

    public function transaksiTerbaru(int $limit = 8)
    {
        return Pembayaran::with(['mahasiswa', 'tagihan.mataKuliah'])->orderByDesc('id')->limit($limit)->get();
    }

    public function tagihanBelumLunas(int $limit = 8)
    {
        return Tagihan::with(['mahasiswa', 'mataKuliah'])
            ->whereIn('status', ['belum_dibayar', 'dibayar_sebagian', 'terlambat'])
            ->orderByDesc('sisa_tagihan')->limit($limit)->get();
    }

    public function ringkasanMahasiswa(Mahasiswa $m): array
    {
        return [
            'total_tagihan'       => $m->tagihans()->count(),
            'total_nominal'       => (float) $m->tagihans()->sum('total_tagihan'),
            'total_dibayar'       => (float) $m->tagihans()->sum('total_dibayar'),
            'total_sisa'          => (float) $m->tagihans()->sum('sisa_tagihan'),
            'menunggu_verifikasi' => $m->pembayarans()->where('status', 'menunggu_verifikasi')->count(),
            'belum_lunas'         => $m->tagihans()->whereIn('status', ['belum_dibayar', 'dibayar_sebagian', 'terlambat'])->count(),
        ];
    }
}
