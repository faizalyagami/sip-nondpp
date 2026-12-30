<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranHistory extends Model
{
    protected $fillable = ['pembayaran_id', 'status_dari', 'status_ke', 'keterangan', 'changed_by'];
    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
