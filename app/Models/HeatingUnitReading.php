<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HeatingUnitReading extends Model
{
    protected $fillable = [
        'heating_period_id', 'unit_id', 'previous_index', 'current_index',
        'consumption', 'share_amount',
    ];

    protected function casts(): array
    {
        return [
            'previous_index' => 'decimal:2',
            'current_index' => 'decimal:2',
            'consumption' => 'decimal:2',
            'share_amount' => 'decimal:2',
        ];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(HeatingPeriod::class, 'heating_period_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
