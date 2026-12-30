<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TarifMataKuliah extends Model
{
    use SoftDeletes;
    protected $fillable = ['mata_kuliah_id', 'tahun_akademik_id', 'tarif_normal', 'diskon', 'tarif_akhir', 'tanggal_berlaku', 'is_active'];
    protected $casts = ['tarif_normal' => 'decimal:2', 'diskon' => 'decimal:2', 'tarif_akhir' => 'decimal:2', 'is_active' => 'boolean', 'tanggal_berlaku' => 'date'];
    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }
    public function tahunAkademik()
    {
        return $this->belongsTo(TahunAkademik::class);
    }
}
