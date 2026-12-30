<?php

namespace App\Models;

use App\Enums\StatusMahasiswa;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mahasiswa extends Model
{
    use SoftDeletes;
    protected $fillable = ['user_id', 'program_studi_id', 'npm', 'nama_lengkap', 'email', 'no_hp', 'angkatan', 'status'];
    protected $casts = ['status' => StatusMahasiswa::class, 'angkatan' => 'integer'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class);
    }
    public function tagihans()
    {
        return $this->hasMany(Tagihan::class);
    }
    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }
    public function perwalians()
    {
        return $this->hasMany(PerwalianMataKuliah::class);
    }
}
