<?php // app/Models/Pembayaran.php
namespace App\Models;

use App\Enums\MetodePembayaran;
use App\Enums\StatusPembayaran;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'no_transaksi',
        'tagihan_id',
        'mahasiswa_id',
        'tanggal_pembayaran',
        'metode',
        'nominal',
        'no_referensi',
        'catatan',
        'bukti_pembayaran',
        'status',
        'created_by'
    ];
    protected $casts = ['status' => StatusPembayaran::class, 'metode' => MetodePembayaran::class, 'tanggal_pembayaran' => 'date', 'nominal' => 'decimal:2'];
    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
    public function verifications()
    {
        return $this->hasMany(PembayaranVerification::class);
    }
    public function histories()
    {
        return $this->hasMany(PembayaranHistory::class);
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
