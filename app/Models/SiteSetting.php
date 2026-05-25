<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name', 'address', 'phone', 'email', 'bank_iban', 'tax_office', 'tax_number',
        'default_dues_amount', 'currency', 'meta',
    ];

    protected function casts(): array
    {
        return [
            'default_dues_amount' => 'decimal:2',
            'meta' => 'array',
        ];
    }
}
