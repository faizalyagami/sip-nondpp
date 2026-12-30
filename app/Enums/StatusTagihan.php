<?php

namespace App\Enums;

enum StatusTagihan: string
{
    case DRAFT = 'draft';
    case BELUM_DIBAYAR = 'belum_dibayar';
    case MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';
    case DIBAYAR_SEBAGIAN = 'dibayar_sebagian';
    case LUNAS = 'lunas';
    case TERLAMBAT = 'terlambat';
    case DIBATALKAN = 'dibatalkan';
    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::BELUM_DIBAYAR => 'Belum Dibayar',
            self::MENUNGGU_VERIFIKASI => 'Menunggu Verifikasi',
            self::DIBAYAR_SEBAGIAN => 'Dibayar Sebagian',
            self::LUNAS => 'Lunas',
            self::TERLAMBAT => 'Terlambat',
            self::DIBATALKAN => 'Dibatalkan',
        };
    }
}
