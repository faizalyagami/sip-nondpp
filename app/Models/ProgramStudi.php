<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProgramStudi extends Model
{
    use SoftDeletes;
    protected $fillable = ['fakultas_id', 'kode', 'nama', 'jenjang'];
    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class);
    }
    public function mahasiswas()
    {
        return $this->hasMany(Mahasiswa::class);
    }
    public function mataKuliahs()
    {
        return $this->hasMany(MataKuliah::class);
    }
}
