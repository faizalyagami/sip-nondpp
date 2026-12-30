<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTarifRequest;
use App\Models\{TarifMataKuliah, MataKuliah, TahunAkademik};
use App\Services\TarifService;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    public function __construct(private TarifService $service) {}

    public function index(Request $request)
    {
        $tarifs = TarifMataKuliah::with(['mataKuliah.programStudi', 'tahunAkademik'])
            ->when($request->mata_kuliah_id, fn($q, $v) => $q->where('mata_kuliah_id', $v))
            ->when($request->tahun_akademik_id, fn($q, $v) => $q->where('tahun_akademik_id', $v))
            ->orderByDesc('created_at')
            ->paginate(15)->withQueryString();

        $mataKuliahs = MataKuliah::orderBy('kode')->get();
        $tahunAkademiks = TahunAkademik::orderByDesc('tahun')->get();
        return view('admin.tarif.index', compact('tarifs', 'mataKuliahs', 'tahunAkademiks'));
    }

    public function create()
    {
        return view('admin.tarif.form', [
            'tarif' => null,
            'mataKuliahs' => MataKuliah::where('is_active', true)->orderBy('kode')->get(),
            'tahunAkademiks' => TahunAkademik::orderByDesc('tahun')->get(),
        ]);
    }

    public function store(StoreTarifRequest $request)
    {
        try {
            $this->service->create($request->validated() + ['is_active' => $request->boolean('is_active', true)]);
            return redirect()->route('admin.tarif.index')->with('success', 'Tarif ditambahkan.');
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function edit(TarifMataKuliah $tarif)
    {
        return view('admin.tarif.form', [
            'tarif' => $tarif,
            'mataKuliahs' => MataKuliah::orderBy('kode')->get(),
            'tahunAkademiks' => TahunAkademik::orderByDesc('tahun')->get(),
        ]);
    }

    public function update(StoreTarifRequest $request, TarifMataKuliah $tarif)
    {
        try {
            $this->service->update($tarif, $request->validated() + ['is_active' => $request->boolean('is_active', true)]);
            return redirect()->route('admin.tarif.index')->with('success', 'Tarif diperbarui.');
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function destroy(TarifMataKuliah $tarif)
    {
        try {
            $this->service->delete($tarif);
            return back()->with('success', 'Tarif dihapus.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
