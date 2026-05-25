<?php

namespace App\Enums;

enum ChargeRunStatus: string
{
    case Draft = 'draft';
    case Posted = 'posted';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Taslak',
            self::Posted => 'Kesinleşti',
            self::Cancelled => 'İptal',
        };
    }
}
