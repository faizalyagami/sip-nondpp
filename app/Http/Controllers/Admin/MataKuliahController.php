<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMataKuliahRequest;
use App\Models\{MataKuliah, ProgramStudi};
use App\Services\MataKuliahService;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function __construct(private MataKuliahService $service) {}

    public function index(Request $request)
    {
        $query = MataKuliah::with('programStudi')
            ->when($request->q, fn($q, $s) => $q->where(
                fn($qq) => $qq->where('kode', 'like', "%$s%")->orWhere('nama', 'like', "%$s%")
            ))
            ->when($request->program_studi_id, fn($q, $v) => $q->where('program_studi_id', $v))
            ->when($request->jenis_pembayaran, fn($q, $v) => $q->where('jenis_pembayaran', $v))
            ->when($request->status !== null && $request->status !== '', fn($q) => $q->where('is_active', $request->status === '1'))
            ->orderBy('kode');

        $mataKuliahs = $query->paginate(15)->withQueryString();
        $programStudis = ProgramStudi::orderBy('nama')->get();
        return view('admin.mata_kuliah.index', compact('mataKuliahs', 'programStudis'));
    }

    public function create()
    {
        $programStudis = ProgramStudi::with('fakultas')->orderBy('nama')->get();
        return view('admin.mata_kuliah.form', ['mataKuliah' => null, 'programStudis' => $programStudis]);
    }

    public function store(StoreMataKuliahRequest $request)
    {
        $this->service->create($request->validated());
        return redirect()->route('admin.mata-kuliah.index')->with('success', 'Mata kuliah ditambahkan.');
    }

    public function edit(MataKuliah $mataKuliah)
    {
        $programStudis = ProgramStudi::with('fakultas')->orderBy('nama')->get();
        return view('admin.mata_kuliah.form', compact('mataKuliah', 'programStudis'));
    }

    public function update(StoreMataKuliahRequest $request, MataKuliah $mataKuliah)
    {
        $this->service->update($mataKuliah, $request->validated());
        return redirect()->route('admin.mata-kuliah.index')->with('success', 'Mata kuliah diperbarui.');
    }

    public function destroy(MataKuliah $mataKuliah)
    {
        try {
            $this->service->delete($mataKuliah);
            return back()->with('success', 'Mata kuliah dihapus.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
