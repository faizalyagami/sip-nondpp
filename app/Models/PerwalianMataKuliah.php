<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerwalianMataKuliah extends Model
{
    protected $fillable = ['mahasiswa_id', 'mata_kuliah_id', 'tahun_akademik_id', 'diwalikan_oleh'];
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
    public function admin()
    {
        return $this->belongsTo(User::class, 'diwalikan_oleh');
    }
}
