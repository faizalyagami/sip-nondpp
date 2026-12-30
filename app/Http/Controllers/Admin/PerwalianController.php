<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePerwalianRequest;
use App\Models\{Mahasiswa, MataKuliah, TahunAkademik, PerwalianMataKuliah};
use App\Services\PerwalianService;
use Illuminate\Http\Request;

class PerwalianController extends Controller
{
    public function __construct(private PerwalianService $service) {}

    public function index(Request $request)
    {
        $perwalians = PerwalianMataKuliah::with(['mahasiswa', 'mataKuliah', 'tahunAkademik', 'admin'])
            ->when($request->tahun_akademik_id, fn($q, $v) => $q->where('tahun_akademik_id', $v))
            ->when($request->q, fn($q, $s) => $q->whereHas('mahasiswa', fn($qq) => $qq->where('npm', 'like', "%$s%")->orWhere('nama_lengkap', 'like', "%$s%")))
            ->orderByDesc('id')->paginate(15)->withQueryString();

        $tahunAkademiks = TahunAkademik::orderByDesc('tahun')->get();
        return view('admin.perwalian.index', compact('perwalians', 'tahunAkademiks'));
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
}
