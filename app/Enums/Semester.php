<?php

namespace App\Enums;

enum Semester: string
{
    case GANJIL = 'ganjil';
    case GENAP = 'genap';
    case PENDEK = 'pendek';
    public function label(): string
    {
        return match ($this) {
            self::GANJIL => 'Ganjil',
            self::GENAP => 'Genap',
            self::PENDEK => 'Pendek',
        };
    }
}
