<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Pembayaran, Tagihan};
use App\Services\VerifikasiPembayaranService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VerifikasiController extends Controller
{
    public function __construct(private VerifikasiPembayaranService $service) {}

    public function index(Request $request)
    {
        $pembayarans = Pembayaran::with(['tagihan.mataKuliah', 'mahasiswa', 'creator'])
            ->where('status', 'menunggu_verifikasi')
            ->when($request->q, fn($q, $s) => $q->where('no_transaksi', 'like', "%$s%")
                ->orWhereHas('mahasiswa', fn($qq) => $qq->where('npm', 'like', "%$s%")->orWhere('nama_lengkap', 'like', "%$s%")))
            ->orderBy('tanggal_pembayaran')->paginate(15)->withQueryString();

        return view('admin.verifikasi.index', compact('pembayarans'));
    }

    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load(['tagihan.mataKuliah', 'mahasiswa', 'verifications.admin', 'histories.user']);
        return view('admin.verifikasi.show', compact('pembayaran'));
    }

    public function setujui(Request $request, Pembayaran $pembayaran)
    {
        $request->validate(['catatan' => ['nullable', 'string', 'max:500']]);
        try {
            $this->service->setujui($pembayaran, $request->catatan);
            return redirect()->route('admin.verifikasi.index')->with('success', 'Pembayaran diverifikasi. Status tagihan diperbarui.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function tolak(Request $request, Pembayaran $pembayaran)
    {
        $request->validate(['alasan' => ['required', 'string', 'max:500']], [
            'alasan.required' => 'Alasan penolakan wajib diisi.',
        ]);
        try {
            $this->service->tolak($pembayaran, $request->alasan);
            return redirect()->route('admin.verifikasi.index')->with('success', 'Pembayaran ditolak.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function bukti(Pembayaran $pembayaran)
    {
        // Proteksi akses bukti pembayaran (private storage)
        if (!auth()->user()->hasAnyRole(['super_admin', 'admin_keuangan', 'mahasiswa'])) abort(403);
        if (auth()->user()->hasRole('mahasiswa') && $pembayaran->mahasiswa_id !== auth()->user()->mahasiswa?->id) abort(403);
        if (!$pembayaran->bukti_pembayaran || !Storage::disk('private')->exists($pembayaran->bukti_pembayaran)) abort(404);

        return Storage::disk('private')->response($pembayaran->bukti_pembayaran);
    }

    public function cetakBukti(\App\Models\Pembayaran $pembayaran)
    {
        $pembayaran->load(['mahasiswa.programStudi', 'tagihan.mataKuliah', 'tagihan.tahunAkademik']);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.bukti-pembayaran', compact('pembayaran'))
            ->setPaper('a5', 'portrait');
        return $pdf->download('bukti-' . $pembayaran->no_transaksi . '.pdf');
    }
}
