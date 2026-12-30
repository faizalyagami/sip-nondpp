<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MataKuliah extends Model
{
    use SoftDeletes;
    protected $fillable = ['program_studi_id', 'kode', 'nama', 'sks', 'jenis_pembayaran', 'tarif_default', 'deskripsi', 'is_active'];
    protected $casts = ['is_active' => 'boolean', 'sks' => 'integer', 'tarif_default' => 'decimal:2'];
    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class);
    }
    public function tarifs()
    {
        return $this->hasMany(TarifMataKuliah::class);
    }
    public function tagihans()
    {
        return $this->hasMany(Tagihan::class);
    }
}
