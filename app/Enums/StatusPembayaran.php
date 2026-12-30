<?php

namespace App\Enums;

enum StatusPembayaran: string
{
    case MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';
    case BERHASIL = 'berhasil';
    case DITOLAK = 'ditolak';
    case DIBATALKAN = 'dibatalkan';
    public function label(): string
    {
        return match ($this) {
            self::MENUNGGU_VERIFIKASI => 'Menunggu Verifikasi',
            self::BERHASIL => 'Berhasil',
            self::DITOLAK => 'Ditolak',
            self::DIBATALKAN => 'Dibatalkan',
        };
    }
}
