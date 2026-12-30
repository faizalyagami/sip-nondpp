<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTagihanRequest;
use App\Models\{Tagihan, Mahasiswa, MataKuliah, TahunAkademik};
use App\Services\TagihanService;
use Illuminate\Http\Request;

class TagihanController extends Controller
{
    public function __construct(private TagihanService $service) {}

    public function index(Request $request)
    {
        $tagihans = Tagihan::with(['mahasiswa', 'mataKuliah', 'tahunAkademik'])
            ->when($request->q, fn($q, $s) => $q->where('no_tagihan', 'like', "%$s%")
                ->orWhereHas('mahasiswa', fn($qq) => $qq->where('npm', 'like', "%$s%")->orWhere('nama_lengkap', 'like', "%$s%")))
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->when($request->tahun_akademik_id, fn($q, $v) => $q->where('tahun_akademik_id', $v))
            ->orderByDesc('id')->paginate(15)->withQueryString();

        $tahunAkademiks = TahunAkademik::orderByDesc('tahun')->get();
        return view('admin.tagihan.index', compact('tagihans', 'tahunAkademiks'));
    }

    public function create()
    {
        return view('admin.tagihan.form', [
            'mahasiswas'     => Mahasiswa::orderBy('nama_lengkap')->get(),
            'mataKuliahs'    => MataKuliah::where('is_active', true)->with('programStudi')->orderBy('kode')->get(),
            'tahunAkademiks' => TahunAkademik::orderByDesc('tahun')->get(),
        ]);
    }

    public function store(StoreTagihanRequest $request)
    {
        $data = $request->validated();
        $res = $this->service->buatMassal(
            $data['mahasiswa_ids'],
            $data['mata_kuliah_ids'],
            $data['tahun_akademik_id'],
            [
                'tanggal_tagihan'     => $data['tanggal_tagihan'],
                'tanggal_jatuh_tempo' => $data['tanggal_jatuh_tempo'],
                'diskon'              => $data['diskon'] ?? 0,
                'biaya_tambahan'      => $data['biaya_tambahan'] ?? 0,
                'catatan'             => $data['catatan'] ?? null,
            ]
        );
        $msg = "Tagihan dibuat: {$res['berhasil']} berhasil, {$res['dilewati']} dilewati (duplikat).";
        if ($res['error']) $msg .= ' Error: ' . count($res['error']) . ' item.';
        return redirect()->route('admin.tagihan.index')
            ->with('success', $msg)
            ->with('tagihan_errors', $res['error']);
    }

    public function show(Tagihan $tagihan)
    {
        $tagihan->load(['mahasiswa.programStudi', 'mataKuliah', 'tahunAkademik', 'details', 'pembayarans.verifications.admin', 'creator']);
        return view('admin.tagihan.show', compact('tagihan'));
    }

    public function batalkan(Tagihan $tagihan)
    {
        $tagihan->update(['status' => \App\Enums\StatusTagihan::DIBATALKAN->value]);
        return back()->with('success', 'Tagihan dibatalkan.');
    }
}
