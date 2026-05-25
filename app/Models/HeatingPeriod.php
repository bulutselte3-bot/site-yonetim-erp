<?php

namespace App\Models;

use App\Enums\DistributionMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HeatingPeriod extends Model
{
    protected $fillable = [
        'year', 'month_from', 'month_to', 'label', 'total_cost', 'unit_price',
        'distribution_method', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'total_cost' => 'decimal:2',
            'unit_price' => 'decimal:4',
            'distribution_method' => DistributionMethod::class,
        ];
    }

    public function readings(): HasMany
    {
        return $this->hasMany(HeatingUnitReading::class);
    }
}
