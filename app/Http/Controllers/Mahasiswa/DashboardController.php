<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Services\LaporanKeuanganService;

class DashboardController extends Controller
{
    public function __construct(private LaporanKeuanganService $laporan) {}

    public function index()
    {
        $mahasiswa = auth()->user()->mahasiswa;
        abort_if(!$mahasiswa, 403);

        $ringkasan = $this->laporan->ringkasanMahasiswa($mahasiswa);
        $tagihanTerbaru = Tagihan::with(['mataKuliah', 'tahunAkademik'])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->orderByDesc('id')->limit(6)->get();
        $pembayaranTerbaru = $mahasiswa->pembayarans()
            ->with(['tagihan.mataKuliah'])->orderByDesc('id')->limit(6)->get();

        return view('mahasiswa.dashboard', compact('mahasiswa', 'ringkasan', 'tagihanTerbaru', 'pembayaranTerbaru'));
    }
}
