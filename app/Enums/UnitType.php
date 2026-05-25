<?php

namespace App\Enums;

enum UnitType: string
{
    case Apartment = 'apartment';
    case Shop = 'shop';

    public function label(): string
    {
        return match ($this) {
            self::Apartment => 'Daire',
            self::Shop => 'Dükkan',
        };
    }
}
