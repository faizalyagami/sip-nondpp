<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\{
    DashboardController as AdminDashboardController,
    MahasiswaController,
    MataKuliahController,
    TahunAkademikController,
    TarifController,
    PerwalianController,
    TagihanController,
    VerifikasiController,
    PembayaranController as AdminPembayaranController,
    LaporanController,
    BeasiswaController
};
use App\Http\Controllers\Mahasiswa\{
    DashboardController as MhsDashboardController,
    TagihanController as MhsTagihanController,
    PembayaranController as MhsPembayaranController
};

// ===== ROOT → role-aware redirect =====
Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->hasRole('mahasiswa')
            ? redirect()->route('mahasiswa.dashboard')
            : redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
})->name('home');

// ===== AUTH =====
Route::get('/login', [LoginController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware(['guest', 'throttle:login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ===== ADMIN =====
Route::middleware(['auth', 'role:super_admin,admin_keuangan'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Mahasiswa
    Route::get('mahasiswa/import', [MahasiswaController::class, 'importForm'])->name('mahasiswa.import.form');
    Route::post('mahasiswa/import', [MahasiswaController::class, 'import'])->name('mahasiswa.import');
    Route::get('mahasiswa/template', [MahasiswaController::class, 'template'])->name('mahasiswa.template');
    Route::get('mahasiswa/export', [MahasiswaController::class, 'export'])->name('mahasiswa.export');
    Route::resource('mahasiswa', MahasiswaController::class);

    // Mata Kuliah
    Route::resource('mata-kuliah', MataKuliahController::class)->parameters(['mata-kuliah' => 'mataKuliah']);

    // Tahun Akademik
    Route::post('tahun-akademik/{tahunAkademik}/activate', [TahunAkademikController::class, 'activate'])->name('tahun-akademik.activate');
    Route::resource('tahun-akademik', TahunAkademikController::class)->parameters(['tahun-akademik' => 'tahunAkademik']);

    // Tarif
    Route::resource('tarif', TarifController::class)->parameters(['tarif' => 'tarif']);

    // Perwalian
    Route::get('perwalian', [PerwalianController::class, 'index'])->name('perwalian.index');
    Route::get('perwalian/create', [PerwalianController::class, 'create'])->name('perwalian.create');
    Route::post('perwalian', [PerwalianController::class, 'store'])->name('perwalian.store');
    Route::delete('perwalian/{perwalian}', [PerwalianController::class, 'destroy'])->name('perwalian.destroy');
    Route::post('perwalian/generate-tagihan', [PerwalianController::class, 'generateTagihan'])
        ->name('perwalian.generate-tagihan');

    // Tagihan
    Route::get('tagihan', [TagihanController::class, 'index'])->name('tagihan.index');
    Route::get('tagihan/create', [TagihanController::class, 'create'])->name('tagihan.create');
    Route::post('tagihan', [TagihanController::class, 'store'])->name('tagihan.store');
    Route::get('tagihan/{tagihan}', [TagihanController::class, 'show'])->name('tagihan.show');
    Route::post('tagihan/{tagihan}/batalkan', [TagihanController::class, 'batalkan'])->name('tagihan.batalkan');
    Route::post('tagihan/{tagihan}/aktifkan-va', [TagihanController::class, 'aktifkanVa'])->name('tagihan.aktifkan-va');

    // Verifikasi
    Route::get('verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::get('verifikasi/{pembayaran}', [VerifikasiController::class, 'show'])->name('verifikasi.show');
    Route::post('verifikasi/{pembayaran}/setujui', [VerifikasiController::class, 'setujui'])->name('verifikasi.setujui');
    Route::post('verifikasi/{pembayaran}/tolak', [VerifikasiController::class, 'tolak'])->name('verifikasi.tolak');
    Route::get('verifikasi/{pembayaran}/bukti', [VerifikasiController::class, 'bukti'])->name('verifikasi.bukti');
    Route::get('verifikasi/{pembayaran}/bukti-pdf', [VerifikasiController::class, 'cetakBukti'])->name('verifikasi.bukti-pdf');

    // Riwayat Pembayaran (Admin)
    Route::get('pembayaran', [AdminPembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('pembayaran/{pembayaran}', [AdminPembayaranController::class, 'show'])->name('pembayaran.show');

    // Laporan
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('tagihan', [LaporanController::class, 'tagihan'])->name('tagihan');
        Route::get('lunas', [LaporanController::class, 'lunas'])->name('lunas');
        Route::get('belum-lunas', [LaporanController::class, 'belumLunas'])->name('belum-lunas');
        Route::get('menunggu-verifikasi', [LaporanController::class, 'menungguVerifikasi'])->name('menunggu-verifikasi');
        Route::get('ditolak', [LaporanController::class, 'ditolak'])->name('ditolak');
        Route::get('pendapatan-mk', [LaporanController::class, 'pendapatanMataKuliah'])->name('pendapatan-mk');
        Route::get('pendapatan-prodi', [LaporanController::class, 'pendapatanProdi'])->name('pendapatan-prodi');
        Route::get('pendapatan-semester', [LaporanController::class, 'pendapatanSemester'])->name('pendapatan-semester');
        Route::get('piutang', [LaporanController::class, 'piutang'])->name('piutang');

        Route::get('export/tagihan', [LaporanController::class, 'exportTagihan'])->name('export-tagihan');
        Route::get('export/lunas', [LaporanController::class, 'exportLunas'])->name('export-lunas');
        Route::get('export/belum-lunas', [LaporanController::class, 'exportBelumLunas'])->name('export-belum-lunas');
        Route::get('export/menunggu-verifikasi', [LaporanController::class, 'exportMenungguVerifikasi'])->name('export-menunggu-verifikasi');
        Route::get('export/ditolak', [LaporanController::class, 'exportDitolak'])->name('export-ditolak');
        Route::get('export/pendapatan-mk', [LaporanController::class, 'exportPendapatanMK'])->name('export-pendapatan-mk');
        Route::get('export/pendapatan-prodi', [LaporanController::class, 'exportPendapatanProdi'])->name('export-pendapatan-prodi');
        Route::get('export/pendapatan-semester', [LaporanController::class, 'exportPendapatanSemester'])->name('export-pendapatan-semester');
        Route::get('export/piutang', [LaporanController::class, 'exportPiutang'])->name('export-piutang');

        Route::get('pdf/tagihan', [LaporanController::class, 'pdfTagihan'])->name('pdf-tagihan');
        Route::get('pdf/piutang', [LaporanController::class, 'pdfPiutang'])->name('pdf-piutang');
    });

    // Beasiswa
    Route::resource('beasiswa', BeasiswaController::class);
    Route::post('beasiswa/assign', [BeasiswaController::class, 'assign'])->name('beasiswa.assign');
});

// ===== MAHASISWA =====
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [MhsDashboardController::class, 'index'])->name('dashboard');

    Route::get('tagihan', [MhsTagihanController::class, 'index'])->name('tagihan.index');
    Route::get('tagihan/{tagihan}', [MhsTagihanController::class, 'show'])->name('tagihan.show');
    Route::get('tagihan/{tagihan}/bayar', [MhsPembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('pembayaran', [MhsPembayaranController::class, 'store'])->middleware('throttle:upload')->name('pembayaran.store');
    Route::get('pembayaran/riwayat', [MhsPembayaranController::class, 'riwayat'])->name('pembayaran.riwayat');
    Route::get('pembayaran/{pembayaran}/bukti', [MhsPembayaranController::class, 'bukti'])->name('pembayaran.bukti');
    Route::get('pembayaran/{pembayaran}/cetak', [MhsPembayaranController::class, 'cetakBukti'])->name('pembayaran.cetak');
});
