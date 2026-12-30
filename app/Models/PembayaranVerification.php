<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranVerification extends Model
{
    protected $fillable = ['pembayaran_id', 'admin_id', 'aksi', 'catatan', 'verified_at'];
    protected $casts = ['verified_at' => 'datetime'];
    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class);
    }
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
