<?php

namespace App\Enums;

enum AccountType: string
{
    case Unit = 'unit';
    case Bank = 'bank';
    case Revenue = 'revenue';
    case Expense = 'expense';
    case Clearing = 'clearing';

    public function label(): string
    {
        return match ($this) {
            self::Unit => 'Daire Cari',
            self::Bank => 'Banka',
            self::Revenue => 'Gelir',
            self::Expense => 'Gider',
            self::Clearing => 'Ara Hesap',
        };
    }
}
