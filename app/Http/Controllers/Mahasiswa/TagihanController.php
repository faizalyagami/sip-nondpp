<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TagihanController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswa = auth()->user()->mahasiswa;
        abort_if(!$mahasiswa, 403, 'Data mahasiswa tidak ditemukan.');

        $tagihans = Tagihan::with(['mataKuliah', 'tahunAkademik'])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->orderByDesc('id')->paginate(10)->withQueryString();

        return view('mahasiswa.tagihan.index', compact('mahasiswa', 'tagihans'));
    }

    public function show(Tagihan $tagihan)
    {
        Gate::authorize('view', $tagihan);
        $tagihan->load(['mahasiswa', 'mataKuliah', 'tahunAkademik', 'details', 'pembayarans.verifications.admin']);
        return view('mahasiswa.tagihan.show', compact('tagihan'));
    }
}
