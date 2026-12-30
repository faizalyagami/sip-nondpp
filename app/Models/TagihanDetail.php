<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TagihanDetail extends Model
{
    protected $fillable = ['tagihan_id', 'tarif_normal', 'diskon', 'biaya_tambahan', 'subtotal', 'keterangan'];
    protected $casts = ['tarif_normal' => 'decimal:2', 'diskon' => 'decimal:2', 'biaya_tambahan' => 'decimal:2', 'subtotal' => 'decimal:2'];
    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }
}
