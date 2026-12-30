<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePerwalianRequest;
use App\Models\{Mahasiswa, MataKuliah, TahunAkademik, PerwalianMataKuliah};
use App\Services\{PerwalianService, TagihanService};
use Illuminate\Http\Request;

class PerwalianController extends Controller
{
    public function __construct(
        private PerwalianService $service,
        private TagihanService $tagihanService
    ) {}

    public function index(Request $request)
    {
        $perwalians = PerwalianMataKuliah::with(['mahasiswa', 'mataKuliah', 'tahunAkademik', 'admin'])
            ->when($request->tahun_akademik_id, fn($q, $v) => $q->where('tahun_akademik_id', $v))
            ->when($request->q, fn($q, $s) => $q->whereHas('mahasiswa', fn($qq) => $qq->where('npm', 'like', "%$s%")->orWhere('nama_lengkap', 'like', "%$s%")))
            ->orderByDesc('id')->paginate(15)->withQueryString();

        $tahunAkademiks = TahunAkademik::orderByDesc('tahun')->get();
        $mahasiswas = Mahasiswa::orderBy('nama_lengkap')->get();

        return view('admin.perwalian.index', compact('perwalians', 'tahunAkademiks', 'mahasiswas'));
    }

    public function create()
    {
        return view('admin.perwalian.form', [
            'mahasiswas'    => Mahasiswa::orderBy('nama_lengkap')->get(),
            'mataKuliahs'   => MataKuliah::where('is_active', true)->orderBy('kode')->get(),
            'tahunAkademiks' => TahunAkademik::orderByDesc('tahun')->get(),
        ]);
    }

    public function store(StorePerwalianRequest $request)
    {
        $data = $request->validated();
        $baru = 0;
        $skip = 0;
        foreach ($data['mahasiswa_ids'] as $mid) {
            $mhs = Mahasiswa::find($mid);
            if (!$mhs) continue;
            $res = $this->service->walikan($mhs, $data['mata_kuliah_ids'], $data['tahun_akademik_id']);
            $baru += $res['baru'];
            $skip += $res['dilewati'];
        }
        return redirect()->route('admin.perwalian.index')
            ->with('success', "Perwalian selesai: {$baru} baru, {$skip} dilewati (duplikat).");
    }

    public function destroy(PerwalianMataKuliah $perwalian)
    {
        $perwalian->delete();
        return back()->with('success', 'Perwalian dihapus.');
    }

    /**
     * Generate tagihan untuk semua perwalian pada periode tertentu.
     * Opsional: batasi ke satu mahasiswa.
     */
    public function generateTagihan(Request $request)
    {
        $data = $request->validate([
            'tahun_akademik_id'    => ['required', 'exists:tahun_akademiks,id'],
            'mahasiswa_id'         => ['nullable', 'exists:mahasiswas,id'],
            'tanggal_jatuh_tempo'  => ['required', 'date'],
        ]);

        $query = PerwalianMataKuliah::with(['mahasiswa', 'mataKuliah'])
            ->where('tahun_akademik_id', $data['tahun_akademik_id']);

        if (!empty($data['mahasiswa_id'])) {
            $query->where('mahasiswa_id', $data['mahasiswa_id']);
        }

        $perwalians = $query->get();

        $berhasil = 0;
        $dilewati = 0;
        $error = [];

        foreach ($perwalians as $pw) {
            try {
                $this->tagihanService->buatIndividual(
                    $pw->mahasiswa,
                    $pw->mata_kuliah_id,
                    $pw->tahun_akademik_id,
                    [
                        'tanggal_tagihan'     => now()->toDateString(),
                        'tanggal_jatuh_tempo' => $data['tanggal_jatuh_tempo'],
                    ]
                );
                $berhasil++;
            } catch (\RuntimeException $e) {
                if (str_contains($e->getMessage(), 'sudah ada')) {
                    $dilewati++;
                } else {
                    $error[] = "{$pw->mahasiswa->npm} / {$pw->mataKuliah->nama}: {$e->getMessage()}";
                }
            }
        }

        $msg = "Generate tagihan selesai: {$berhasil} berhasil, {$dilewati} dilewati (duplikat).";
        if ($error) $msg .= ' Error: ' . count($error) . ' item.';

        return redirect()->route('admin.perwalian.index')
            ->with('success', $msg)
            ->with('tagihan_errors', $error);
    }
}
