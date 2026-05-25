<?php

namespace App\Enums;

enum DistributionMethod: string
{
    case Equal = 'equal';
    case ShareRatio = 'share_ratio';
    case NetM2 = 'net_m2';
    case Consumption = 'consumption';

    public function label(): string
    {
        return match ($this) {
            self::Equal => 'Eşit',
            self::ShareRatio => 'Arsa Payı',
            self::NetM2 => 'Net m²',
            self::Consumption => 'Tüketim',
        };
    }
}
