<?php

namespace App\Enums;

enum LedgerSide: string
{
    case Debit = 'debit';
    case Credit = 'credit';

    public function label(): string
    {
        return match ($this) {
            self::Debit => 'Borç',
            self::Credit => 'Alacak',
        };
    }
}
