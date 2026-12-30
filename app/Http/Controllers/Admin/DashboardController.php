<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\LaporanKeuanganService;

class DashboardController extends Controller
{
    public function __construct(private LaporanKeuanganService $laporan) {}

    public function index()
    {
        $ringkasan = $this->laporan->ringkasanAdmin();
        $grafikPembayaran = $this->laporan->grafikPembayaranPerBulan(6);
        $grafikStatus = $this->laporan->grafikStatusPembayaran();
        $grafikSemester = $this->laporan->grafikPendapatanPerSemester();
        $transaksiTerbaru = $this->laporan->transaksiTerbaru(8);
        $tagihanBelumLunas = $this->laporan->tagihanBelumLunas(8);

        return view('admin.dashboard', compact(
            'ringkasan',
            'grafikPembayaran',
            'grafikStatus',
            'grafikSemester',
            'transaksiTerbaru',
            'tagihanBelumLunas'
        ));
    }
}
