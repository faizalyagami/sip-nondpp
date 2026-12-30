<?php

namespace App\Models;

use App\Enums\Semester;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TahunAkademik extends Model
{
    use SoftDeletes;
    protected $fillable = ['tahun', 'semester', 'tanggal_mulai', 'tanggal_berakhir', 'is_active'];
    protected $casts = ['semester' => Semester::class, 'is_active' => 'boolean', 'tanggal_mulai' => 'date', 'tanggal_berakhir' => 'date'];
    public function tarifs()
    {
        return $this->hasMany(TarifMataKuliah::class);
    }
    public function tagihans()
    {
        return $this->hasMany(Tagihan::class);
    }
    public static function aktif(): ?self
    {
        return static::where('is_active', true)->first();
    }
}
