<?php

namespace App\Enums;

enum DistributionMethod: string
{
    case Equal = 'equal';
    case ShareRatio = 'share_ratio';
    case Block = 'block';
    case Consumption = 'consumption';

    public function label(): string
    {
        return match ($this) {
            self::Equal => 'Eşit',
            self::ShareRatio => 'Arsa Payı',
            self::Block => 'Blok',
            self::Consumption => 'Tüketim',
        };
    }
}
