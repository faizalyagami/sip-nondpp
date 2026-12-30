<?php

namespace App\Models;

use App\Enums\StatusTagihan;
use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $fillable = [
        'no_tagihan',
        'mahasiswa_id',
        'mata_kuliah_id',
        'tahun_akademik_id',
        'semester',
        'total_tagihan',
        'total_dibayar',
        'sisa_tagihan',
        'tanggal_tagihan',
        'tanggal_jatuh_tempo',
        'status',
        'no_va_bsi',
        'is_penagihan_ulang',
        'catatan',
        'created_by'
    ];
    protected $casts = [
        'status' => StatusTagihan::class,
        'semester' => \App\Enums\Semester::class,
        'tanggal_tagihan' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'total_tagihan' => 'decimal:2',
        'total_dibayar' => 'decimal:2',
        'sisa_tagihan' => 'decimal:2',
        'is_penagihan_ulang' => 'boolean',
    ];
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }
    public function tahunAkademik()
    {
        return $this->belongsTo(TahunAkademik::class);
    }
    public function details()
    {
        return $this->hasMany(TagihanDetail::class);
    }
    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }
    public function pembayaranBerhasil()
    {
        return $this->hasMany(Pembayaran::class)->where('status', 'berhasil');
    }
    public function pembayaranMenunggu()
    {
        return $this->hasMany(Pembayaran::class)->where('status', 'menunggu_verifikasi');
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
