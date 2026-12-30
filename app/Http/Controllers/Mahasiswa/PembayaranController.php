<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePembayaranRequest;
use App\Models\{Pembayaran, Tagihan};
use App\Services\PembayaranService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Gate, Storage};

class PembayaranController extends Controller
{
    public function __construct(private PembayaranService $service) {}

    public function create(Tagihan $tagihan)
    {
        Gate::authorize('view', $tagihan);
        if (in_array($tagihan->status->value, ['lunas', 'dibatalkan'])) {
            return redirect()->route('mahasiswa.tagihan.show', $tagihan)->with('error', 'Tagihan sudah lunas/dibatalkan.');
        }
        $tagihan->load(['mahasiswa', 'mataKuliah', 'tahunAkademik']);
        return view('mahasiswa.pembayaran.create', compact('tagihan'));
    }

    public function store(StorePembayaranRequest $request)
    {
        $tagihan = Tagihan::findOrFail($request->tagihan_id);
        Gate::authorize('view', $tagihan);

        $data = $request->validated();
        $buktiPath = null;
        if ($request->hasFile('bukti')) {
            $buktiPath = $request->file('bukti')->store('bukti-pembayaran/' . now()->format('Y/m'), 'private');
        }
        $data['bukti_pembayaran'] = $buktiPath;

        try {
            $pembayaran = $this->service->ajukan($tagihan, $data);
            return redirect()->route('mahasiswa.tagihan.show', $tagihan)
                ->with('success', 'Pengajuan pembayaran berhasil. Menunggu verifikasi admin.');
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function riwayat(Request $request)
    {
        $mahasiswa = auth()->user()->mahasiswa;
        $pembayarans = Pembayaran::with(['tagihan.mataKuliah'])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->orderByDesc('id')->paginate(10);

        return view('mahasiswa.pembayaran.riwayat', compact('pembayarans'));
    }

    public function bukti(Pembayaran $pembayaran)
    {
        Gate::authorize('view', $pembayaran);
        if (!$pembayaran->bukti_pembayaran || !Storage::disk('private')->exists($pembayaran->bukti_pembayaran)) abort(404);
        return Storage::disk('private')->response($pembayaran->bukti_pembayaran);
    }

    public function cetakBukti(\App\Models\Pembayaran $pembayaran)
    {
        \Illuminate\Support\Facades\Gate::authorize('view', $pembayaran);
        if ($pembayaran->status->value !== 'berhasil') {
            return back()->with('error', 'Bukti pembayaran hanya dapat dicetak setelah diverifikasi.');
        }
        $pembayaran->load(['mahasiswa.programStudi', 'tagihan.mataKuliah', 'tagihan.tahunAkademik']);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.bukti-pembayaran', compact('pembayaran'))
            ->setPaper('a5', 'portrait');
        return $pdf->download('bukti-' . $pembayaran->no_transaksi . '.pdf');
    }
}
