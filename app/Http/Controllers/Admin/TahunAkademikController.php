<?php // app/Http/Controllers/Admin/TahunAkademikController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTahunAkademikRequest;
use App\Models\TahunAkademik;
use App\Services\TahunAkademikService;

class TahunAkademikController extends Controller
{
    public function __construct(private TahunAkademikService $service) {}

    public function index()
    {
        $tahunAkademiks = TahunAkademik::orderByDesc('tahun')
            ->orderBy('semester')
            ->paginate(10);
        return view('admin.tahun_akademik.index', compact('tahunAkademiks'));
    }

    public function create()
    {
        return view('admin.tahun_akademik.form', ['tahunAkademik' => null]);
    }

    public function store(StoreTahunAkademikRequest $request)
    {
        $this->service->create($request->validated() + ['is_active' => $request->boolean('is_active')]);
        return redirect()->route('admin.tahun-akademik.index')->with('success', 'Tahun akademik ditambahkan.');
    }

    public function edit(TahunAkademik $tahunAkademik)
    {
        return view('admin.tahun_akademik.form', compact('tahunAkademik'));
    }

    public function update(StoreTahunAkademikRequest $request, TahunAkademik $tahunAkademik)
    {
        $this->service->update($tahunAkademik, $request->validated() + ['is_active' => $request->boolean('is_active')]);
        return redirect()->route('admin.tahun-akademik.index')->with('success', 'Tahun akademik diperbarui.');
    }

    public function destroy(TahunAkademik $tahunAkademik)
    {
        try {
            $this->service->delete($tahunAkademik);
            return back()->with('success', 'Tahun akademik dihapus.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function activate(TahunAkademik $tahunAkademik)
    {
        $this->service->update($tahunAkademik, ['is_active' => true]);
        return back()->with('success', 'Tahun akademik diaktifkan.');
    }
}
