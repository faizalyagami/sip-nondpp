<?php

namespace App\Enums;

enum MetodePembayaran: string
{
    case TRANSFER_BANK = 'transfer_bank';
    case TUNAI = 'tunai';
    public function label(): string
    {
        return match ($this) {
            self::TRANSFER_BANK => 'Transfer Bank (BSI)',
            self::TUNAI => 'Tunai (Keuangan)',
        };
    }
}
