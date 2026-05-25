<?php

namespace App\Enums;

enum ChargeRunType: string
{
    case Dues = 'dues';
    case Heating = 'heating';
    case Extra = 'extra';

    public function label(): string
    {
        return match ($this) {
            self::Dues => 'Aidat',
            self::Heating => 'Isınma',
            self::Extra => 'Ek Gider',
        };
    }
}
