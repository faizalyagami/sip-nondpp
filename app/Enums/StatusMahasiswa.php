<?php

namespace App\Enums;

enum StatusMahasiswa: string
{
    case AKTIF = 'aktif';
    case CUTI = 'cuti';
    case LULUS = 'lulus';
    case NONAKTIF = 'nonaktif';
    public function label(): string
    {
        return match ($this) {
            self::AKTIF => 'Aktif',
            self::CUTI => 'Cuti',
            self::LULUS => 'Lulus',
            self::NONAKTIF => 'Nonaktif',
        };
    }
}
