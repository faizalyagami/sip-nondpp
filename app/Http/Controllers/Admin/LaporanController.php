<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\DaftarTagihanExport;
use App\Services\LaporanKeuanganService;
use App\Models\{TahunAkademik, ProgramStudi, MataKuliah};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function __construct(private LaporanKeuanganService $service) {}

    private function filterOptions(): array
    {
        return [
            'tahunAkademiks' => TahunAkademik::orderByDesc('tahun')->get(),
            'programStudis'  => ProgramStudi::orderBy('nama')->get(),
            'mataKuliahs'    => MataKuliah::orderBy('kode')->get(),
        ];
    }

    public function index()
    {
        return view('admin.laporan.index', $this->filterOptions());
    }

    public function tagihan(Request $r)
    {
        return view('admin.laporan.tagihan', array_merge(
            $this->filterOptions(),
            ['data' => $this->service->laporanTagihan($r)]
        ));
    }

    public function lunas(Request $r)
    {
        return view('admin.laporan.lunas', array_merge(
            $this->filterOptions(),
            ['data' => $this->service->laporanLunas($r)]
        ));
    }

    public function belumLunas(Request $r)
    {
        return view('admin.laporan.belum_lunas', array_merge(
            $this->filterOptions(),
            ['data' => $this->service->laporanBelumLunas($r)]
        ));
    }

    public function menungguVerifikasi(Request $r)
    {
        return view('admin.laporan.menunggu_verifikasi', array_merge(
            $this->filterOptions(),
            ['data' => $this->service->laporanMenungguVerifikasi($r)]
        ));
    }

    public function ditolak(Request $r)
    {
        return view('admin.laporan.ditolak', array_merge(
            $this->filterOptions(),
            ['data' => $this->service->laporanDitolak($r)]
        ));
    }

    public function pendapatanMataKuliah(Request $r)
    {
        return view('admin.laporan.pendapatan_mk', array_merge(
            $this->filterOptions(),
            ['data' => $this->service->laporanPendapatanPerMataKuliah($r)]
        ));
    }

    public function pendapatanProdi(Request $r)
    {
        return view('admin.laporan.pendapatan_prodi', array_merge(
            $this->filterOptions(),
            ['data' => $this->service->laporanPendapatanPerProgramStudi($r)]
        ));
    }

    public function pendapatanSemester(Request $r)
    {
        return view('admin.laporan.pendapatan_semester', array_merge(
            $this->filterOptions(),
            ['data' => $this->service->laporanPendapatanPerSemester($r)]
        ));
    }

    public function piutang(Request $r)
    {
        return view('admin.laporan.piutang', array_merge(
            $this->filterOptions(),
            ['data' => $this->service->laporanPiutang($r)]
        ));
    }

    // ===== EXPORT EXCEL =====

    public function exportTagihan(Request $r)
    {
        return Excel::download(new DaftarTagihanExport($this->service->laporanTagihan($r)), 'laporan-tagihan-' . now()->format('YmdHis') . '.xlsx');
    }

    public function exportLunas(Request $r)
    {
        return Excel::download(new DaftarTagihanExport($this->service->laporanLunas($r)), 'laporan-lunas-' . now()->format('YmdHis') . '.xlsx');
    }

    public function exportBelumLunas(Request $r)
    {
        return Excel::download(new DaftarTagihanExport($this->service->laporanBelumLunas($r)), 'laporan-belum-lunas-' . now()->format('YmdHis') . '.xlsx');
    }

    public function exportMenungguVerifikasi(Request $r)
    {
        return Excel::download(new \App\Exports\PembayaranExport($this->service->laporanMenungguVerifikasi($r)), 'laporan-menunggu-' . now()->format('YmdHis') . '.xlsx');
    }

    public function exportDitolak(Request $r)
    {
        return Excel::download(new \App\Exports\PembayaranExport($this->service->laporanDitolak($r)), 'laporan-ditolak-' . now()->format('YmdHis') . '.xlsx');
    }

    public function exportPendapatanMK(Request $r)
    {
        return Excel::download(new \App\Exports\PendapatanExport($this->service->laporanPendapatanPerMataKuliah($r), 'mata_kuliah'), 'pendapatan-mk-' . now()->format('YmdHis') . '.xlsx');
    }

    public function exportPendapatanProdi(Request $r)
    {
        return Excel::download(new \App\Exports\PendapatanExport($this->service->laporanPendapatanPerProgramStudi($r), 'program_studi'), 'pendapatan-prodi-' . now()->format('YmdHis') . '.xlsx');
    }

    public function exportPendapatanSemester(Request $r)
    {
        return Excel::download(new \App\Exports\PendapatanExport($this->service->laporanPendapatanPerSemester($r), 'tahun_akademik'), 'pendapatan-semester-' . now()->format('YmdHis') . '.xlsx');
    }

    public function exportPiutang(Request $r)
    {
        return Excel::download(new DaftarTagihanExport($this->service->laporanPiutang($r)), 'laporan-piutang-' . now()->format('YmdHis') . '.xlsx');
    }

    // ===== PDF =====

    public function pdfTagihan(Request $r)
    {
        $data = $this->service->laporanTagihan($r);
        return $this->renderPdf('Laporan Seluruh Tagihan', $data, 'tagihan');
    }

    public function pdfPiutang(Request $r)
    {
        $data = $this->service->laporanPiutang($r);
        return $this->renderPdf('Laporan Piutang Mahasiswa', $data, 'tagihan');
    }

    private function renderPdf(string $judul, $data, string $type)
    {
        $headings = $type === 'tagihan'
            ? ['No Tagihan', 'NPM', 'Mahasiswa', 'Prodi', 'Mata Kuliah', 'Periode', 'Total', 'Dibayar', 'Sisa', 'Status']
            : [];
        $rows = $data->map(fn($t) => [
            $t->no_tagihan,
            $t->mahasiswa?->npm,
            $t->mahasiswa?->nama_lengkap,
            $t->mahasiswa?->programStudi?->nama,
            $t->mataKuliah?->nama,
            $t->tahunAkademik?->tahun . ' ' . $t->semester?->label(),
            number_format($t->total_tagihan, 0, ',', '.'),
            number_format($t->total_dibayar, 0, ',', '.'),
            number_format($t->sisa_tagihan, 0, ',', '.'),
            $t->status->label(),
        ]);
        $numericColumns = [6 => true, 7 => true, 8 => true];
        $totalRow = [
            '',
            '',
            '',
            '',
            '',
            'TOTAL',
            number_format($data->sum('total_tagihan'), 0, ',', '.'),
            number_format($data->sum('total_dibayar'), 0, ',', '.'),
            number_format($data->sum('sisa_tagihan'), 0, ',', '.'),
            ''
        ];
        $pdf = Pdf::loadView('pdf.laporan', compact('judul', 'headings', 'rows', 'numericColumns', 'totalRow'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('laporan-' . now()->format('YmdHis') . '.pdf');
    }
}
