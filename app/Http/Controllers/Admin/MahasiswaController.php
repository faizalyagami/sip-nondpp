<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMahasiswaRequest;
use App\Imports\MahasiswaImport;
use App\Exports\MahasiswaExport;
use App\Models\{Mahasiswa, ProgramStudi};
use App\Services\MahasiswaService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class MahasiswaController extends Controller
{
    public function __construct(private MahasiswaService $service) {}

    public function index(Request $request)
    {
        $query = Mahasiswa::with(['programStudi.fakultas'])
            ->when($request->q, fn($q, $s) => $q->where(
                fn($qq) => $qq->where('npm', 'like', "%$s%")->orWhere('nama_lengkap', 'like', "%$s%")
            ))
            ->when($request->program_studi_id, fn($q, $v) => $q->where('program_studi_id', $v))
            ->when($request->angkatan, fn($q, $v) => $q->where('angkatan', $v))
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->orderBy('npm');

        $mahasiswas = $query->paginate(15)->withQueryString();
        $programStudis = ProgramStudi::with('fakultas')->orderBy('nama')->get();
        $angkatans = Mahasiswa::distinct()->orderByDesc('angkatan')->pluck('angkatan');

        return view('admin.mahasiswa.index', compact('mahasiswas', 'programStudis', 'angkatans'));
    }

    public function create()
    {
        $programStudis = ProgramStudi::with('fakultas')->orderBy('nama')->get();
        return view('admin.mahasiswa.form', ['mahasiswa' => null, 'programStudis' => $programStudis]);
    }

    public function store(StoreMahasiswaRequest $request)
    {
        $this->service->create($request->validated());
        return redirect()->route('admin.mahasiswa.index')->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    public function show(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load(['programStudi.fakultas', 'tagihans.mataKuliah', 'pembayarans']);
        return view('admin.mahasiswa.show', compact('mahasiswa'));
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $programStudis = ProgramStudi::with('fakultas')->orderBy('nama')->get();
        return view('admin.mahasiswa.form', compact('mahasiswa', 'programStudis'));
    }

    public function update(StoreMahasiswaRequest $request, Mahasiswa $mahasiswa)
    {
        $this->service->update($mahasiswa, $request->validated());
        return redirect()->route('admin.mahasiswa.index')->with('success', 'Data mahasiswa diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        try {
            $this->service->delete($mahasiswa);
            return back()->with('success', 'Mahasiswa dihapus.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function export(Request $request)
    {
        $filter = $request->only(['q', 'program_studi_id', 'angkatan', 'status']);
        return Excel::download(new MahasiswaExport($filter), 'mahasiswa-' . now()->format('YmdHis') . '.xlsx');
    }

    public function importForm()
    {
        return view('admin.mahasiswa.import');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv']]);
        $import = new MahasiswaImport($this->service);
        Excel::import($import, $request->file('file'));
        $msg = "Berhasil import {$import->berhasil} mahasiswa.";
        if ($import->gagal) {
            $msg .= ' Gagal: ' . count($import->gagal) . ' baris.';
            return back()->with('success', $msg)->with('import_errors', $import->gagal);
        }
        return back()->with('success', $msg);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            echo "npm,nama_lengkap,kode_prodi,angkatan,email,no_hp,status\n";
            echo "2025001,Contoh Mahasiswa,TI,2025,contoh@student.example.com,08123456789,aktif\n";
        }, 'template-mahasiswa.csv', ['Content-Type' => 'text/csv']);
    }
}
