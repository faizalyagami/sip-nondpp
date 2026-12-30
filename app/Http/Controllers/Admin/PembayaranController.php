<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $pembayarans = Pembayaran::with(['tagihan.mataKuliah', 'mahasiswa'])
            ->when($request->q, fn($q, $s) => $q->where('no_transaksi', 'like', "%$s%")
                ->orWhereHas('mahasiswa', fn($qq) => $qq->where('npm', 'like', "%$s%")->orWhere('nama_lengkap', 'like', "%$s%")))
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->when($request->metode, fn($q, $v) => $q->where('metode', $v))
            ->when($request->dari, fn($q, $v) => $q->whereDate('tanggal_pembayaran', '>=', $v))
            ->when($request->sampai, fn($q, $v) => $q->whereDate('tanggal_pembayaran', '<=', $v))
            ->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.pembayaran.index', compact('pembayarans'));
    }

    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load(['tagihan.mataKuliah', 'mahasiswa', 'verifications.admin', 'histories.user']);
        return view('admin.pembayaran.show', compact('pembayaran'));
    }
}
